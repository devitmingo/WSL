@extends('layouts.app')

@section('title', 'Hologram Wastage Report — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Hologram Wastage Report</h1>
            <p class="text-sm text-slate-500">Audit log of damaged, jammed, or scanner-rejected excise hologram serials</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('tnt.export.csv', 'wastage-report') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">CSV</a>
            <a href="{{ route('tnt.export.json', 'wastage-report') }}" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">JSON</a>
            <button onclick="window.print()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs cursor-pointer">HTML / Print</button>
        </div>
    </div>

    <!-- Filter Bar (Matches Screenshot 6) -->
    <form method="GET" action="{{ route('tnt.reports.wastage') }}" class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">From Date</label>
                <input type="date" name="from" value="{{ $from ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">To Date</label>
                <input type="date" name="to" value="{{ $to ?? '' }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="flex-1 px-4 py-2 rounded-xl bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                    Search
                </button>
                <a href="{{ route('tnt.reports.wastage') }}" class="px-3.5 py-2 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-sm font-semibold">
                    Reset
                </a>
            </div>
        </div>
    </form>

    <!-- Log New Wastage Form -->
    <details class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5">
        <summary class="text-sm font-semibold text-waves-700 cursor-pointer select-none">+ Log Hologram Wastage Entry</summary>
        <form method="POST" action="{{ route('tnt.reports.wastage.store') }}" class="mt-4 grid grid-cols-1 sm:grid-cols-4 gap-3 text-sm">
            @csrf
            <input type="date" name="wastage_date" value="{{ date('Y-m-d') }}" class="rounded-xl border border-slate-300 px-3 py-2">
            <input type="text" name="roll_no" placeholder="Roll No (e.g. ML-ROLL-26-890)" required class="rounded-xl border border-slate-300 px-3 py-2 font-mono">
            <input type="text" name="series_from" placeholder="Series From (e.g. ML0123534001)" required class="rounded-xl border border-slate-300 px-3 py-2 font-mono">
            <input type="text" name="series_to" placeholder="Series To (e.g. ML0123534010)" required class="rounded-xl border border-slate-300 px-3 py-2 font-mono">
            <input type="number" name="qty" placeholder="Qty" min="1" required class="rounded-xl border border-slate-300 px-3 py-2">
            <input type="text" name="production_line" placeholder="Line (e.g. Line 01)" required class="rounded-xl border border-slate-300 px-3 py-2">
            <input type="text" name="reason" placeholder="Reason (e.g. Roll Tear)" required class="rounded-xl border border-slate-300 px-3 py-2">
            <div class="flex gap-2">
                <input type="text" name="operator_name" placeholder="Operator" required class="w-full rounded-xl border border-slate-300 px-3 py-2">
                <button type="submit" class="px-4 py-2 rounded-xl bg-waves-600 hover:bg-waves-700 text-white font-semibold shrink-0 cursor-pointer">Save</button>
            </div>
        </form>
    </details>

    <!-- Wastage Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Log ID</th>
                        <th class="px-4 py-3 font-semibold">Date</th>
                        <th class="px-4 py-3 font-semibold">Hologram Roll</th>
                        <th class="px-4 py-3 font-semibold">Serial Range</th>
                        <th class="px-4 py-3 font-semibold">Production Line</th>
                        <th class="px-4 py-3 font-semibold">Reason</th>
                        <th class="px-4 py-3 font-semibold">Operator</th>
                        <th class="px-4 py-3 font-semibold text-right">Wastage Qty</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach($logs as $log)
                        <tr class="hover:bg-waves-50/40">
                            <td class="px-4 py-3 font-mono font-semibold text-waves-700">{{ $log['id'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $log['date'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $log['roll_no'] }}</td>
                            <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $log['series_from'] }} – {{ $log['series_to'] }}</td>
                            <td class="px-4 py-3 text-slate-700">{{ $log['line'] }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-50 text-amber-800 border border-amber-200">{{ $log['reason'] }}</span>
                            </td>
                            <td class="px-4 py-3 text-slate-600">{{ $log['operator'] }}</td>
                            <td class="px-4 py-3 text-right font-bold text-rose-600">{{ $log['qty'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="bg-waves-600 text-white px-5 py-3 flex items-center justify-between text-sm font-semibold">
            <span>Total Hologram Wastage :</span>
            <span class="font-mono text-lg">{{ number_format($totalWastage) }} Units</span>
        </div>
    </div>
</div>
@endsection
