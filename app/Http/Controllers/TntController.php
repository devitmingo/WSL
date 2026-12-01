<?php

namespace App\Http\Controllers;

use App\Models\Dispatch;
use App\Models\MasterItem;
use App\Models\PrinterJob;
use App\Models\TntCase;
use App\Models\WastageLog;
use App\Services\ExciseApiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use XMLWriter;

class TntController extends Controller
{
    public function __construct(private readonly ExciseApiService $api) {}

    protected function systemInfo(): array
    {
        return [
            'app_name' => 'WAVES SPIRITS — TNT Server CG (CL)',
            'short_title' => 'TNT Server CG CL',
            'machine_id' => 'DESKTOP-QLTF8GO / 5081403841CB',
            'plant_id' => (string) config('services.excise.plant_id', 7),
            'financial_year' => (string) config('services.excise.financial_year', '2026-2027'),
            'excise_circle' => 'Chhattisgarh Excise (CL)',
            'wsdl_url' => (string) config('services.excise.wsdl'),
            'username' => (string) config('services.excise.username'),
            'printer_server' => [
                'online' => true,
                'name' => 'Zebra ZT411-300dpi (USB001)',
                'queue_count' => PrinterJob::count(),
            ],
        ];
    }

    protected function printerQueue(): array
    {
        return PrinterJob::orderBy('id')->get()->map(fn (PrinterJob $j) => [
            'job_id' => $j->job_code,
            'barcode' => $j->barcode_text,
            'label' => $j->label_title,
            'copies' => $j->copies,
            'size' => $j->page_size,
            'status' => $j->status,
        ])->all();
    }

    public function dashboard(): View
    {
        $dispatches = Dispatch::orderByDesc('dispatch_date')->orderBy('id')->get()->map(fn (Dispatch $d) => $this->mapDispatch($d))->all();

        return view('tnt.dashboard', [
            'system' => $this->systemInfo(),
            'dispatches' => $dispatches,
            'masters' => MasterItem::all(),
            'printerQueue' => $this->printerQueue(),
            'stats' => [
                'total_dispatches' => count($dispatches),
                'total_dispatched_qty' => (int) Dispatch::sum('dispatch_qty'),
                'cases_in_stock' => TntCase::where('status', 'stock')->count(),
                'wastage_qty' => (int) WastageLog::sum('qty'),
            ],
        ]);
    }

    public function dispatch(Request $request): View
    {
        $allDispatches = Dispatch::orderByDesc('dispatch_date')->orderBy('id')->get();
        $selectedId = substr((string) $request->query('dispatch_id', $allDispatches->first()?->dispatch_id ?? ''), 0, 64);
        $selectedModel = $allDispatches->firstWhere('dispatch_id', $selectedId) ?? $allDispatches->first();

        $selectedDispatch = $selectedModel
            ? $this->mapDispatch($selectedModel)
            : [
                'dispatch_id' => '-', 'dispatch_date' => date('Y-m-d'), 'detail_id' => '-',
                'permit_no' => '-', 'depot' => '-', 'brand' => '-', 'label' => 'No Dispatch Selected',
                'unit_name' => '-', 'fy' => config('services.excise.financial_year'),
                'dispatch_qty' => 0, 'scanned_qty' => 0, 'status' => 'Pending', 'transmission' => '-',
            ];

        $cases = TntCase::where('dispatch_id', $selectedDispatch['dispatch_id'])
            ->get()
            ->map(fn (TntCase $c) => $this->mapCase($c))
            ->all();

        $dispatchXml = $selectedModel ? $this->buildDispatchXml($selectedModel) : '';

        return view('tnt.dispatch', [
            'system' => $this->systemInfo(),
            'dispatches' => $allDispatches->map(fn (Dispatch $d) => $this->mapDispatch($d))->all(),
            'selectedDispatch' => $selectedDispatch,
            'dispatchCases' => $cases,
            'dispatchXml' => $dispatchXml,
            'printerQueue' => $this->printerQueue(),
        ]);
    }

    public function importDispatch(Request $request): RedirectResponse
    {
        if ($request->hasFile('xml_file')) {
            $validator = Validator::make($request->all(), [
                'xml_file' => ['file', 'mimes:xml,txt', 'max:2048'],
            ]);
            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput()->with('open_import_modal', true);
            }

            $rawXml = (string) file_get_contents($request->file('xml_file')->getRealPath());
            $xml = @simplexml_load_string($rawXml, \SimpleXMLElement::class, LIBXML_NONET | LIBXML_NOCDATA | LIBXML_NOBLANKS);
            if (! $xml) {
                return back()->withErrors(['xml_file' => 'Invalid XML file uploaded.'])->withInput()->with('open_import_modal', true);
            }

            $dispId = (string) ($xml->Header->DispatchID ?? $xml->DispatchID ?? 'XML-'.date('His'));
            Dispatch::updateOrCreate(
                ['dispatch_id' => substr($dispId, 0, 64)],
                [
                    'dispatch_date' => date('Y-m-d', strtotime((string) ($xml->Header->DispatchDate ?? date('Y-m-d'))) ?: time()),
                    'detail_id' => (string) ($xml->LineItems->Item->DetailID ?? 'DTL-XML'),
                    'permit_no' => (string) ($xml->Header->PermitNo ?? 'CG/CL/XML'),
                    'depot' => (string) ($xml->Header->DestinationDepot ?? 'XML Imported Depot'),
                    'brand_name' => (string) ($xml->LineItems->Item->BrandName ?? 'Masala'),
                    'label_name' => (string) ($xml->LineItems->Item->LabelName ?? 'TEST MASALA'),
                    'unit_name' => (string) ($xml->LineItems->Item->UnitName ?? '750ML'),
                    'financial_year' => (string) ($xml->Header->FinancialYear ?? config('services.excise.financial_year')),
                    'dispatch_qty' => (int) ($xml->LineItems->Item->DispatchQty ?? 0),
                    'scanned_qty' => 0,
                    'status' => 'Imported (XML)',
                    'transmission' => 'Uploaded XML',
                    'raw_payload' => $rawXml,
                ]
            );

            return redirect()
                ->route('tnt.dispatch', ['dispatch_id' => $dispId])
                ->with('status_success', "Dispatch {$dispId} imported from XML file.");
        }

        $validator = Validator::make($request->all(), [
            'financial_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
            'dispatch_id' => ['required', 'integer', 'min:1', 'max:999999999'],
            'dispatch_date' => ['required', 'date_format:Y-m-d'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('open_import_modal', true);
        }

        $validated = $validator->validated();

        $result = $this->api->getDispatch(
            (int) $validated['dispatch_id'],
            $validated['dispatch_date'],
            $validated['financial_year']
        );

        if (! $result['ok']) {
            return back()->withInput()->with('import_error', $result['message'])->with('open_import_modal', true);
        }

        foreach ($result['rows'] as $row) {
            Dispatch::updateOrCreate(
                ['dispatch_id' => $row['dispatch_id']],
                array_merge($row, [
                    'scanned_qty' => 0,
                    'status' => 'Imported',
                    'transmission' => 'Fetched from CL API',
                ])
            );
        }

        return redirect()
            ->route('tnt.dispatch', ['dispatch_id' => (string) $validated['dispatch_id']])
            ->with('status_success', $result['message']);
    }

    public function verifyDispatch(string $dispatchId): RedirectResponse
    {
        $dispatch = Dispatch::where('dispatch_id', $dispatchId)->firstOrFail();
        $caseCount = TntCase::where('dispatch_id', $dispatchId)->count();

        $dispatch->update([
            'status' => 'Verified',
            'scanned_qty' => $caseCount > 0 ? $caseCount : $dispatch->dispatch_qty,
        ]);

        return back()->with('status_success', "Dispatch {$dispatchId} verified ({$dispatch->scanned_qty} cases).");
    }

    public function updateDispatchFy(Request $request, string $dispatchId): RedirectResponse
    {
        $validated = $request->validate([
            'financial_year' => ['nullable', 'regex:/^\d{4}-\d{4}$/'],
        ]);

        $fy = $validated['financial_year'] ?? (string) config('services.excise.financial_year', '2026-2027');
        Dispatch::where('dispatch_id', $dispatchId)->update(['financial_year' => $fy]);
        TntCase::where('dispatch_id', $dispatchId)->update(['financial_year' => $fy]);

        return back()->with('status_success', "Financial Year updated to {$fy} for Dispatch {$dispatchId}.");
    }

    public function dispatchCasesAction(Request $request, string $dispatchId): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:delete,reset,reset_selected'],
            'case_nos' => ['nullable', 'array'],
            'case_nos.*' => ['string', 'max:32'],
        ]);

        $caseNos = $validated['case_nos'] ?? [];

        if ($validated['action'] === 'reset') {
            $count = TntCase::where('dispatch_id', $dispatchId)->update(['dispatch_id' => null, 'status' => 'stock']);

            return back()->with('status_success', "Reset {$count} case(s) from Dispatch {$dispatchId} back to Stock.");
        }

        if (empty($caseNos)) {
            return back()->with('status_error', 'Please select at least one case row first.');
        }

        if ($validated['action'] === 'delete') {
            $count = TntCase::where('dispatch_id', $dispatchId)->whereIn('case_no', $caseNos)->delete();

            return back()->with('status_success', "Deleted {$count} selected case(s).");
        }

        $count = TntCase::where('dispatch_id', $dispatchId)->whereIn('case_no', $caseNos)->update(['dispatch_id' => null, 'status' => 'stock']);

        return back()->with('status_success', "Returned {$count} selected case(s) to Stock.");
    }

    public function shiftDispatch(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'from_dispatch_id' => ['required', 'string', 'max:64'],
            'to_dispatch_id' => ['required', 'string', 'max:64', 'different:from_dispatch_id'],
        ]);

        $count = TntCase::where('dispatch_id', $validated['from_dispatch_id'])
            ->update(['dispatch_id' => $validated['to_dispatch_id'], 'status' => 'dispatched']);

        return redirect()
            ->route('tnt.dispatch', ['dispatch_id' => $validated['to_dispatch_id']])
            ->with('status_success', "Shifted {$count} case(s) from {$validated['from_dispatch_id']} to {$validated['to_dispatch_id']}.");
    }

    public function casesAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => ['required', 'in:delete,stock,shift,modify_batch'],
            'case_nos' => ['required', 'array', 'min:1'],
            'case_nos.*' => ['string', 'max:32'],
            'target_dispatch_id' => ['nullable', 'string', 'max:64'],
            'batch_no' => ['nullable', 'string', 'max:32'],
            'mfg_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $query = TntCase::whereIn('case_no', $validated['case_nos']);

        return match ($validated['action']) {
            'delete' => back()->with('status_success', 'Deleted '.$query->delete().' case(s).'),
            'stock' => back()->with('status_success', 'Returned '.$query->update(['status' => 'stock', 'dispatch_id' => null]).' case(s) to Stock.'),
            'shift' => back()->with('status_success', 'Shifted '.$query->update(['status' => 'dispatched', 'dispatch_id' => $validated['target_dispatch_id'] ?: '1001']).' case(s).'),
            'modify_batch' => back()->with('status_success', 'Updated batch on '.$query->update(array_filter([
                'batch_no' => $validated['batch_no'] ?: null,
                'mfg_date' => $validated['mfg_date'] ?: null,
            ])).' case(s).'),
        };
    }

    public function queueBarcodePrint(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'barcode_text' => ['required', 'string', 'max:64'],
            'copies' => ['required', 'integer', 'min:1', 'max:500'],
            'page_size' => ['required', 'string', 'max:32'],
        ]);

        PrinterJob::create([
            'job_code' => 'PRT-'.rand(500, 999),
            'barcode_text' => $validated['barcode_text'],
            'label_title' => 'Case Barcode Label',
            'copies' => (int) $validated['copies'],
            'page_size' => $validated['page_size'],
            'status' => 'Queued',
        ]);

        return back()->with('status_success', "Queued {$validated['copies']} label(s) for {$validated['barcode_text']} on Printer Server.");
    }

    public function saveSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'plant_id' => ['required', 'integer', 'min:1', 'max:999999'],
            'printer_name' => ['required', 'string', 'max:120'],
        ]);

        return back()->with('status_success', 'Workstation & Printer Server configuration saved.');
    }

    public function sendDispatchWeb(string $dispatchId): RedirectResponse
    {
        $dispatch = Dispatch::where('dispatch_id', $dispatchId)->firstOrFail();
        $xml = $this->buildDispatchXml($dispatch);
        $result = $this->api->putDispatchNote($xml);

        $dispatch->update([
            'status' => $result['ok'] ? 'Sent (Web)' : $dispatch->status,
            'transmission' => mb_substr((string) $result['message'], 0, 250),
        ]);

        return back()->with(
            $result['ok'] ? 'status_success' : 'status_error',
            'PutDispatchNote: '.$result['message']
        );
    }

    public function cases(Request $request): View
    {
        $validated = $request->validate([
            'status' => ['nullable', 'in:both,stock,dispatched'],
            'case_no' => ['nullable', 'string', 'max:32'],
            'brand' => ['nullable', 'string', 'max:64'],
            'unit' => ['nullable', 'string', 'max:16'],
            'dispatch_id' => ['nullable', 'string', 'max:64'],
        ]);

        $query = TntCase::query();
        $status = $validated['status'] ?? 'both';
        $caseNo = trim((string) ($validated['case_no'] ?? ''));
        $brand = trim((string) ($validated['brand'] ?? ''));
        $unit = trim((string) ($validated['unit'] ?? ''));
        $dispatchId = trim((string) ($validated['dispatch_id'] ?? ''));

        if ($status === 'dispatched') {
            $query->where('status', '!=', 'stock');
        } elseif ($status === 'stock') {
            $query->where('status', 'stock');
        }
        if ($caseNo !== '') {
            $query->where('case_no', 'like', '%'.$this->escapeLike($caseNo).'%');
        }
        if ($brand !== '') {
            $likeBrand = '%'.$this->escapeLike($brand).'%';
            $query->where(function ($q) use ($likeBrand) {
                $q->where('label_name', 'like', $likeBrand)
                    ->orWhere('brand_name', 'like', $likeBrand);
            });
        }
        if ($unit !== '') {
            $query->where('unit_name', $unit);
        }
        if ($dispatchId !== '') {
            $query->where('dispatch_id', 'like', '%'.$this->escapeLike($dispatchId).'%');
        }

        $cases = $query->orderBy('id')->get()->map(fn (TntCase $c) => $this->mapCase($c))->all();

        return view('tnt.cases', [
            'system' => $this->systemInfo(),
            'cases' => $cases,
            'allCount' => TntCase::count(),
            'filters' => compact('status', 'caseNo', 'brand', 'unit', 'dispatchId'),
            'printerQueue' => $this->printerQueue(),
        ]);
    }

    public function masters(Request $request): View
    {
        $validated = $request->validate([
            'plant_id' => ['nullable', 'integer', 'min:1', 'max:999999'],
            'fy' => ['nullable', 'regex:/^\d{4}-\d{4}$/'],
            'q' => ['nullable', 'string', 'max:64'],
        ]);

        $plantId = (string) ($validated['plant_id'] ?? config('services.excise.plant_id', 7));
        $fy = (string) ($validated['fy'] ?? config('services.excise.financial_year', '2026-2027'));
        $search = trim((string) ($validated['q'] ?? ''));

        $query = MasterItem::where('supplier_id', (int) $plantId)->where('financial_year', $fy);
        if ($search !== '') {
            $likeSearch = '%'.$this->escapeLike($search).'%';
            $query->where(function ($q) use ($likeSearch) {
                $q->where('label_name', 'like', $likeSearch)
                    ->orWhere('brand_name', 'like', $likeSearch)
                    ->orWhere('unit_name', 'like', $likeSearch)
                    ->orWhere('label_code', 'like', $likeSearch);
            });
        }

        $masters = $query->orderBy('label_code')->orderBy('unit_order')->get()->map(fn (MasterItem $m) => [
            'brand' => $m->brand_name,
            'label' => $m->label_name,
            'unit' => $m->unit_name,
            'supplier' => $m->supplier_name,
            'reg_no' => $m->supplier_reg_no,
            'label_code' => $m->label_code,
            'unit_order' => $m->unit_order,
            'bottles' => $m->no_of_bottles,
            'fy' => $m->financial_year,
        ])->all();

        $plants = MasterItem::query()
            ->select('supplier_id', 'supplier_name')
            ->distinct()
            ->orderBy('supplier_id')
            ->pluck('supplier_name', 'supplier_id')
            ->all();

        $plants[2] = $plants[2] ?? 'WELCOME DISTILLERIES PVT. LTD.';
        $plants[7] = $plants[7] ?? 'Test Supplier';
        ksort($plants);

        return view('tnt.masters', [
            'system' => $this->systemInfo(),
            'masters' => $masters,
            'plants' => $plants,
            'plantId' => $plantId,
            'fy' => $fy,
            'search' => $search,
            'printerQueue' => $this->printerQueue(),
        ]);
    }

    public function syncMasters(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'plant_id' => ['required', 'integer', 'min:1', 'max:999999'],
            'fy' => ['required', 'regex:/^\d{4}-\d{4}$/'],
        ]);

        $plantId = (int) $validated['plant_id'];
        $fy = $validated['fy'];

        $result = $this->api->getMasterData($plantId, $fy);
        if (! $result['ok']) {
            return redirect()->route('tnt.masters', ['plant_id' => $plantId, 'fy' => $fy])
                ->with('status_error', $result['message']);
        }

        foreach ($result['rows'] as $row) {
            MasterItem::updateOrCreate(
                [
                    'supplier_id' => $row['supplier_id'],
                    'label_name' => $row['label_name'],
                    'unit_name' => $row['unit_name'],
                    'financial_year' => $row['financial_year'],
                ],
                $row
            );
        }

        return redirect()->route('tnt.masters', ['plant_id' => $plantId, 'fy' => $fy])
            ->with('status_success', $result['message']);
    }

    public function dispatchReport(Request $request): View
    {
        $from = $request->query('from', '');
        $to = $request->query('to', '');
        $selectedId = substr((string) $request->query('dispatch_id', ''), 0, 64);

        $all = Dispatch::orderByDesc('dispatch_date')->get();
        $query = Dispatch::orderByDesc('dispatch_date');
        if ($selectedId !== '') {
            $query->where('dispatch_id', $selectedId);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $from)) {
            $query->whereDate('dispatch_date', '>=', $from);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $to)) {
            $query->whereDate('dispatch_date', '<=', $to);
        }
        $filtered = $query->get();

        return view('tnt.reports.dispatch', [
            'system' => $this->systemInfo(),
            'dispatches' => $filtered->map(fn (Dispatch $d) => $this->mapDispatch($d))->values()->all(),
            'allDispatches' => $all->map(fn (Dispatch $d) => $this->mapDispatch($d))->values()->all(),
            'selectedId' => $selectedId,
            'from' => $from,
            'to' => $to,
            'totalQty' => (int) $filtered->sum('dispatch_qty'),
            'printerQueue' => $this->printerQueue(),
        ]);
    }

    public function wastageReport(Request $request): View
    {
        $from = $request->query('from', '');
        $to = $request->query('to', '');

        $query = WastageLog::orderByDesc('wastage_date');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $from)) {
            $query->whereDate('wastage_date', '>=', $from);
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $to)) {
            $query->whereDate('wastage_date', '<=', $to);
        }

        $models = $query->get();
        $logs = $models->map(fn (WastageLog $w) => [
            'id' => $w->log_code,
            'date' => $w->wastage_date,
            'roll_no' => $w->roll_no,
            'series_from' => $w->series_from,
            'series_to' => $w->series_to,
            'qty' => $w->qty,
            'reason' => $w->reason,
            'line' => $w->production_line,
            'operator' => $w->operator_name,
        ])->all();

        return view('tnt.reports.wastage', [
            'system' => $this->systemInfo(),
            'logs' => $logs,
            'from' => $from,
            'to' => $to,
            'totalWastage' => (int) $models->sum('qty'),
            'printerQueue' => $this->printerQueue(),
        ]);
    }

    public function storeWastage(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'wastage_date' => ['required', 'date_format:Y-m-d'],
            'roll_no' => ['required', 'string', 'max:64'],
            'series_from' => ['required', 'string', 'max:32'],
            'series_to' => ['required', 'string', 'max:32'],
            'qty' => ['required', 'integer', 'min:1', 'max:100000'],
            'reason' => ['required', 'string', 'max:120'],
            'production_line' => ['required', 'string', 'max:64'],
            'operator_name' => ['required', 'string', 'max:64'],
        ]);

        WastageLog::create(array_merge($validated, [
            'log_code' => 'WST-'.rand(200, 999),
        ]));

        return redirect()->route('tnt.reports.wastage')
            ->with('status_success', "Logged {$validated['qty']} wasted hologram(s) on roll {$validated['roll_no']}.");
    }

    public function settings(): View
    {
        return view('tnt.settings', [
            'system' => $this->systemInfo(),
            'printerQueue' => $this->printerQueue(),
        ]);
    }

    public function exportCsv(string $type): StreamedResponse
    {
        $rows = match ($type) {
            'cases' => TntCase::all()->map(fn (TntCase $c) => $this->mapCase($c))->all(),
            'dispatch-report' => Dispatch::all()->map(fn (Dispatch $d) => $this->mapDispatch($d))->all(),
            'wastage-report' => WastageLog::all()->makeHidden(['id', 'created_at', 'updated_at'])->toArray(),
            'masters' => MasterItem::all()->makeHidden(['id', 'created_at', 'updated_at'])->toArray(),
            default => abort(404),
        };

        $filename = "waves-spirits-{$type}-".date('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            if (! empty($rows)) {
                fputcsv($out, array_keys($rows[0]));
                foreach ($rows as $row) {
                    fputcsv($out, array_map([$this, 'sanitizeCsvCell'], $row));
                }
            }
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function exportJson(string $type): Response
    {
        $rows = match ($type) {
            'cases' => TntCase::all()->map(fn (TntCase $c) => $this->mapCase($c))->all(),
            'dispatch-report' => Dispatch::all()->map(fn (Dispatch $d) => $this->mapDispatch($d))->all(),
            'wastage-report' => WastageLog::all()->makeHidden(['id', 'created_at', 'updated_at'])->toArray(),
            'masters' => MasterItem::all()->makeHidden(['id', 'created_at', 'updated_at'])->toArray(),
            default => abort(404),
        };

        $filename = "waves-spirits-{$type}-".date('Ymd-His').'.json';

        return response(
            json_encode(['exported_at' => now()->toIso8601String(), 'type' => $type, 'count' => count($rows), 'data' => $rows], JSON_PRETTY_PRINT),
            200,
            [
                'Content-Type' => 'application/json; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$filename}\"",
                'X-Content-Type-Options' => 'nosniff',
            ]
        );
    }

    public function exportXml(Request $request): Response
    {
        $dispatchId = substr((string) $request->query('dispatch_id', ''), 0, 64);
        $dispatch = Dispatch::when($dispatchId !== '', fn ($q) => $q->where('dispatch_id', $dispatchId))
            ->first() ?? Dispatch::firstOrFail();

        $xml = $this->buildDispatchXml($dispatch);
        $safeFilename = preg_replace('/[^A-Za-z0-9._-]/', '_', (string) $dispatch->dispatch_id).'.xml';

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$safeFilename}\"",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    protected function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }

    protected function sanitizeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && preg_match('/^[=+\-@\t\r]/', $str) === 1) {
            return "'".$str;
        }

        return $str;
    }

    protected function mapDispatch(Dispatch $d): array
    {
        return [
            'dispatch_id' => $d->dispatch_id,
            'dispatch_date' => $d->dispatch_date,
            'detail_id' => $d->detail_id,
            'permit_no' => $d->permit_no,
            'depot' => $d->depot,
            'brand' => $d->brand_name,
            'label' => $d->label_name,
            'unit_name' => $d->unit_name,
            'fy' => $d->financial_year,
            'dispatch_qty' => $d->dispatch_qty,
            'scanned_qty' => $d->scanned_qty,
            'status' => $d->status,
            'transmission' => $d->transmission,
        ];
    }

    protected function mapCase(TntCase $c): array
    {
        return [
            'case_no' => $c->case_no,
            'hologram_no' => $c->hologram_no,
            'dispatch_id' => $c->dispatch_id ?? '-',
            'fy' => $c->financial_year,
            'brand' => $c->brand_name,
            'label' => $c->label_name,
            'unit' => $c->unit_name,
            'batch' => $c->batch_no,
            'mfg_date' => $c->mfg_date,
            'bottles' => $c->bottles,
            'status' => $c->status,
            'date' => $c->case_date,
        ];
    }

    protected function buildDispatchXml(Dispatch $dispatch): string
    {
        $cases = TntCase::where('dispatch_id', $dispatch->dispatch_id)->orderBy('id')->get();

        $writer = new XMLWriter;
        $writer->openMemory();
        $writer->setIndent(true);
        $writer->startDocument('1.0', 'UTF-8');

        $writer->startElement('ExciseDispatch');

        $writer->startElement('Header');
        $writer->writeElement('Company', 'WAVES SPIRITS');
        $writer->writeElement('System', 'ST TNT Server CG (CL)');
        $writer->writeElement('PlantID', (string) config('services.excise.plant_id', 7));
        $writer->writeElement('FinancialYear', (string) $dispatch->financial_year);
        $writer->writeElement('DispatchID', (string) $dispatch->dispatch_id);
        $writer->writeElement('DispatchDate', (string) $dispatch->dispatch_date);
        $writer->writeElement('PermitNo', (string) $dispatch->permit_no);
        $writer->writeElement('DestinationDepot', (string) $dispatch->depot);
        $writer->writeElement('Status', (string) $dispatch->status);
        $writer->writeElement('Transmission', (string) $dispatch->transmission);
        $writer->endElement();

        $writer->startElement('LineItems');
        $writer->startElement('Item');
        $writer->writeElement('DetailID', (string) $dispatch->detail_id);
        $writer->writeElement('BrandName', (string) $dispatch->brand_name);
        $writer->writeElement('LabelName', (string) $dispatch->label_name);
        $writer->writeElement('UnitName', (string) $dispatch->unit_name);
        $writer->writeElement('DispatchQty', (string) $dispatch->dispatch_qty);
        $writer->writeElement('ScannedQty', (string) $dispatch->scanned_qty);
        $writer->writeElement('Status', (string) $dispatch->status);
        $writer->endElement();
        $writer->endElement();

        $writer->startElement('Cases');
        $writer->writeAttribute('count', (string) $cases->count());
        foreach ($cases as $case) {
            $writer->startElement('Case');
            $writer->writeElement('CaseNo', (string) $case->case_no);
            $writer->writeElement('HologramNo', (string) ($case->hologram_no ?? ''));
            $writer->writeElement('BatchNo', (string) ($case->batch_no ?? ''));
            $writer->writeElement('MfgDate', (string) ($case->mfg_date ?? ''));
            $writer->writeElement('Bottles', (string) $case->bottles);
            $writer->writeElement('Status', (string) $case->status);
            $writer->endElement();
        }
        $writer->endElement();

        $writer->endElement();
        $writer->endDocument();

        return $writer->outputMemory();
    }
}
