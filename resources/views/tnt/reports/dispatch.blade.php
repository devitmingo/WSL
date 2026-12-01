@extends('layouts.app')

@section('title', 'Dispatch Report — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dispatch Report</h1>
            <p class="text-sm text-slate-500">Date-range and permit-level summary of dispatched liquor quantities</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tnt.export.csv', 'dispatch-report') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">CSV</a>
            <a href="{{ route('tnt.export.json', 'dispatch-report') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">JSON</a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs cursor-pointer">HTML / Print</button>
        </div>
    </div>

    <!-- Filter Bar (Matches Screenshot 4) -->
    <form method="GET" action="{{ route('tnt.reports.dispatch') }}" class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5">
        <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">From Date</label>
                <input type="date" name="from" value="{{ $from ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">To Date</label>
                <input type="date" name="to" value="{{ $to ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Select Dispatch</label>
                <select name="dispatch_id" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">All Dispatches</option>
                    @foreach($allDispatches as $d)
                        <option value="{{ $d['dispatch_id'] }}" @selected($selectedId === $d['dispatch_id'])>{{ $d['dispatch_id'] }} ({{ $d['label'] }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                    Search
                </button>
                <a href="{{ route('tnt.reports.dispatch') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Report Table (Matches Screenshot 4 columns & Total Bar) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Dispatch_Id</th>
                        <th class="px-4 py-3 font-semibold">Dispatch_Date</th>
                        <th class="px-4 py-3 font-semibold">DetailID</th>
                        <th class="px-4 py-3 font-semibold">Brand / Label</th>
                        <th class="px-4 py-3 font-semibold">unitName</th>
                        <th class="px-4 py-3 font-semibold">FinancialYear</th>
                        <th class="px-4 py-3 font-semibold text-right">Dispatch_Qty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($dispatches as $d)
                        <tr class="hover:bg-waves-50/40">
                            <td class="px-4 py-3 font-mono font-semibold text-waves-700">{{ $d['dispatch_id'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $d['dispatch_date'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $d['detail_id'] }}</td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $d['brand'] }} — {{ $d['label'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $d['unit_name'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs">{{ $d['fy'] }}</td>
                            <td class="px-4 py-3 text-right font-bold text-slate-900">{{ $d['dispatch_qty'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-waves-600 text-white px-5 py-3 flex items-center justify-between text-sm font-semibold">
            <span>Total Dispatched Quantity :</span>
            <span class="font-mono text-lg">{{ number_format($totalQty) }} Cases</span>
        </div>
    </div>
</div>
@endsection
