<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dispatch;
use App\Models\MasterItem;
use App\Models\TntCase;
use App\Models\WastageLog;
use App\Services\ExciseApiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TntApiController extends Controller
{
    public function __construct(private readonly ExciseApiService $api) {}

    public function masters(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plant_id' => ['nullable', 'integer', 'min:1', 'max:999999'],
            'fy' => ['nullable', 'regex:/^\d{4}-\d{4}$/'],
            'sync' => ['nullable', 'boolean'],
        ]);

        $plantId = (int) ($validated['plant_id'] ?? config('services.excise.plant_id', 7));
        $fy = (string) ($validated['fy'] ?? config('services.excise.financial_year', '2026-2027'));

        if (! empty($validated['sync'])) {
            $result = $this->api->getMasterData($plantId, $fy);
            if ($result['ok']) {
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
            }
        }

        $items = MasterItem::where('supplier_id', $plantId)
            ->where('financial_year', $fy)
            ->orderBy('label_code')
            ->orderBy('unit_order')
            ->get();

        return response()->json([
            'ok' => true,
            'plant_id' => $plantId,
            'financial_year' => $fy,
            'count' => $items->count(),
            'data' => $items,
        ]);
    }

    public function syncMasters(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'plant_id' => ['required', 'integer', 'min:1', 'max:999999'],
            'fy' => ['required', 'regex:/^\d{4}-\d{4}$/'],
        ]);

        $result = $this->api->getMasterData((int) $validated['plant_id'], $validated['fy']);
        if (! $result['ok']) {
            return response()->json([
                'ok' => false,
                'message' => $result['message'],
                'data' => [],
            ], 422);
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

        return response()->json([
            'ok' => true,
            'message' => $result['message'],
            'count' => count($result['rows']),
            'data' => $result['rows'],
        ]);
    }

    public function dispatches(Request $request): JsonResponse
    {
        $dispatches = Dispatch::orderByDesc('dispatch_date')->get();

        return response()->json([
            'ok' => true,
            'count' => $dispatches->count(),
            'data' => $dispatches,
        ]);
    }

    public function importDispatch(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'dispatch_id' => ['required', 'integer', 'min:1', 'max:999999999'],
            'dispatch_date' => ['required', 'date_format:Y-m-d'],
            'financial_year' => ['required', 'regex:/^\d{4}-\d{4}$/'],
        ]);

        $result = $this->api->getDispatch(
            (int) $validated['dispatch_id'],
            $validated['dispatch_date'],
            $validated['financial_year']
        );

        if (! $result['ok']) {
            return response()->json(['ok' => false, 'message' => $result['message'], 'data' => []], 422);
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

        return response()->json([
            'ok' => true,
            'message' => $result['message'],
            'count' => count($result['rows']),
            'data' => $result['rows'],
        ]);
    }

    public function cases(Request $request): JsonResponse
    {
        $cases = TntCase::orderBy('id')->get();

        return response()->json([
            'ok' => true,
            'count' => $cases->count(),
            'data' => $cases,
        ]);
    }

    public function export(string $type): JsonResponse
    {
        $data = match ($type) {
            'masters' => MasterItem::all(),
            'dispatches', 'dispatch-report' => Dispatch::all(),
            'cases' => TntCase::all(),
            'wastage', 'wastage-report' => WastageLog::all(),
            default => abort(404),
        };

        return response()->json([
            'exported_at' => now()->toIso8601String(),
            'type' => $type,
            'count' => $data->count(),
            'data' => $data,
        ]);
    }
}
