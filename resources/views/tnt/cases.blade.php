@extends('layouts.app')

@section('title', 'Find Case — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Find Case</h1>
            <p class="text-sm text-slate-500">Search, filter, shift, and manage serialized liquor cases across batches</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tnt.export.csv', 'cases') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">
                Export CSV
            </a>
            <a href="{{ route('tnt.export.json', 'cases') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">
                Export JSON
            </a>
            <button onclick="window.print()" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs cursor-pointer">
                Print / HTML
            </button>
        </div>
    </div>

    <!-- Filter & Action Panel (Matches Screenshot 2) -->
    <form method="GET" action="{{ route('tnt.cases') }}" class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">From Date</label>
                <input type="date" name="from" value="2026-09-15" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">To Date</label>
                <input type="date" name="to" value="2026-09-15" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Financial Year</label>
                <input type="text" name="fy" value="2026-2027" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Dispatch ID</label>
                <input type="text" name="dispatch_id" value="{{ $filters['dispatchId'] }}" placeholder="DSP-2627-..." class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Case No</label>
                <input type="text" name="case_no" value="{{ $filters['caseNo'] }}" placeholder="0508011220..." class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Brand / Label</label>
                <input type="text" name="brand" value="{{ $filters['brand'] }}" placeholder="PARTY SPECIAL" class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs">
            </div>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 pt-3 border-t border-slate-100">
            <div class="flex flex-wrap items-center gap-4 text-xs font-medium text-slate-700">
                <span class="font-semibold text-slate-500 uppercase tracking-wider">Status:</span>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="radio" name="status" value="dispatched" @checked($filters['status'] === 'dispatched') class="text-waves-600"> Dispatched
                </label>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="radio" name="status" value="stock" @checked($filters['status'] === 'stock') class="text-waves-600"> Stock
                </label>
                <label class="inline-flex items-center gap-1.5 cursor-pointer">
                    <input type="radio" name="status" value="both" @checked($filters['status'] === 'both') class="text-waves-600"> Both
                </label>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <button type="submit" class="px-4 py-1.5 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-xs font-semibold shadow-xs cursor-pointer">Apply Filter</button>
                <a href="{{ route('tnt.cases') }}" class="px-3 py-1.5 rounded-lg border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold">Reset</a>
            </div>
        </div>

        <!-- Case Action Buttons (Screenshot 2) -->
        <div class="flex flex-wrap items-center gap-2 pt-3 border-t border-slate-100">
            <button type="button" onclick="submitCaseAction('delete')" class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Delete Option</button>
            <button type="button" onclick="submitCaseAction('shift')" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer">Shift Option</button>
            <button type="button" onclick="submitCaseAction('stock')" class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-50 text-slate-700 text-xs font-semibold cursor-pointer">Get In Stock Option</button>
            <button type="button" onclick="submitCaseAction('modify_batch')" class="px-3 py-1.5 rounded-lg border border-waves-200 bg-waves-50 hover:bg-waves-100 text-waves-700 text-xs font-semibold cursor-pointer">Modify MFG/Batch</button>
        </div>
    </form>

    <!-- Results Grid -->
    <form id="casesBulkForm" method="POST" action="{{ route('tnt.cases.action') }}" class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden" x-data="{ selected: [] }">
        @csrf
        <input type="hidden" name="action" id="casesBulkAction" value="stock">
        <input type="hidden" name="target_dispatch_id" id="casesBulkTargetDispatch" value="1001">
        <input type="hidden" name="batch_no" id="casesBulkBatch" value="CL26-09Z">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 w-10">
                            <input type="checkbox" @change="selected = $event.target.checked ? {{ json_encode(array_column($cases, 'case_no')) }} : []" class="rounded text-waves-600">
                        </th>
                        <th class="px-4 py-3 font-semibold">Case No (16-Digit)</th>
                        <th class="px-4 py-3 font-semibold">Hologram No</th>
                        <th class="px-4 py-3 font-semibold">Dispatch ID</th>
                        <th class="px-4 py-3 font-semibold">Brand</th>
                        <th class="px-4 py-3 font-semibold">Label</th>
                        <th class="px-4 py-3 font-semibold">Unit</th>
                        <th class="px-4 py-3 font-semibold">Batch</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($cases as $case)
                        @php
                            $rowTint = match($case['status']) {
                                'dispatched' => 'bg-emerald-50/40',
                                'sent' => 'bg-rose-50/40',
                                default => '',
                            };
                            $pill = match($case['status']) {
                                'dispatched' => 'bg-emerald-100 text-emerald-800',
                                'sent' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                            $labelText = match($case['status']) {
                                'dispatched' => 'Dispatched',
                                'sent' => 'Dispatch Sent',
                                default => 'Not Dispatched',
                            };
                        @endphp
                        <tr class="hover:bg-waves-50/60 {{ $rowTint }}">
                            <td class="px-4 py-3"><input type="checkbox" name="case_nos[]" value="{{ $case['case_no'] }}" x-model="selected" class="rounded text-waves-600"></td>
                            <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $case['case_no'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold text-waves-700">{{ $case['hologram_no'] ?? '-' }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-waves-700">{{ $case['dispatch_id'] }}</td>
                            <td class="px-4 py-3">{{ $case['brand'] }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $case['label'] }}</td>
                            <td class="px-4 py-3">{{ $case['unit'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $case['batch'] }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $pill }}">{{ $labelText }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-10 text-center text-slate-500">No cases match the selected filters.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Legend Footer (Matches Screenshot 2 bottom legend) -->
        <div class="px-5 py-3 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-4 text-xs">
            <div class="flex flex-wrap items-center gap-5">
                <span class="inline-flex items-center gap-2 font-medium text-slate-700">
                    <span class="w-3 h-3 rounded bg-slate-200 border border-slate-300"></span> Not Dispatched
                </span>
                <span class="inline-flex items-center gap-2 font-medium text-slate-700">
                    <span class="w-3 h-3 rounded bg-emerald-500"></span> Dispatched
                </span>
                <span class="inline-flex items-center gap-2 font-medium text-slate-700">
                    <span class="w-3 h-3 rounded bg-rose-500"></span> Dispatch Sent
                </span>
            </div>
            <div class="font-semibold text-slate-800">
                Total: <span class="font-mono text-waves-700">{{ count($cases) }}</span> / {{ $allCount }} cases
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
async function submitCaseAction(action) {
    const checked = document.querySelectorAll('#casesBulkForm input[name="case_nos[]"]:checked');
    if (checked.length === 0) {
        await Swal.fire({
            icon: 'warning',
            title: 'No Cases Selected',
            text: 'Please select at least one case row first.',
            confirmButtonColor: '#0b5d6b',
        });
        return;
    }

    if (action === 'delete') {
        const res = await Swal.fire({
            icon: 'warning',
            title: 'Delete Selected Cases?',
            text: `You are about to delete ${checked.length} selected case(s).`,
            showCancelButton: true,
            confirmButtonText: 'Yes, Delete',
            confirmButtonColor: '#e11d48',
            cancelButtonColor: '#64748b',
        });
        if (!res.isConfirmed) return;
    }

    if (action === 'shift') {
        const res = await Swal.fire({
            title: 'Shift Cases to Dispatch',
            input: 'text',
            inputLabel: 'Enter target Dispatch ID',
            inputValue: '1001',
            showCancelButton: true,
            confirmButtonText: 'Shift Cases',
            confirmButtonColor: '#0b5d6b',
            cancelButtonColor: '#64748b',
            inputValidator: (value) => !value?.trim() ? 'Dispatch ID is required' : null,
        });
        if (!res.isConfirmed) return;
        document.getElementById('casesBulkTargetDispatch').value = res.value.trim();
    }

    if (action === 'modify_batch') {
        const res = await Swal.fire({
            title: 'Modify Batch Number',
            input: 'text',
            inputLabel: 'Enter new Batch No',
            inputValue: 'CL26-09Z',
            showCancelButton: true,
            confirmButtonText: 'Update Batch',
            confirmButtonColor: '#0b5d6b',
            cancelButtonColor: '#64748b',
            inputValidator: (value) => !value?.trim() ? 'Batch No is required' : null,
        });
        if (!res.isConfirmed) return;
        document.getElementById('casesBulkBatch').value = res.value.trim();
    }

    document.getElementById('casesBulkAction').value = action;
    document.getElementById('casesBulkForm').submit();
}
</script>
@endpush
