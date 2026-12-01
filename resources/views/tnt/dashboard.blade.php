@extends('layouts.app')

@section('title', 'Overview — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-7xl mx-auto space-y-6">
    <!-- Hero Banner with WAVES SPIRITS Theme -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#06333c] via-[#0b5d6b] to-[#137485] text-white p-6 sm:p-8 shadow-lg">
        <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/15 backdrop-blur-xs text-xs font-semibold tracking-wide text-waves-100">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    Plant ID {{ $system['plant_id'] }} • Financial Year {{ $system['financial_year'] }}
                </div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Track &amp; Trace Operations Center</h1>
                <p class="text-sm text-waves-100/90 max-w-2xl">
                    Manage Chhattisgarh Excise (FL) dispatches, case-level barcode serialization, master label catalogs, and hologram wastage compliance in one unified workspace.
                </p>
            </div>

            <div class="flex flex-wrap gap-2.5 shrink-0">
                <button @click="openImportModal()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white text-waves-800 hover:bg-waves-50 text-sm font-semibold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Get Dispatch (F1)
                </button>
                <button @click="openBarcodeModal()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-waves-900/60 hover:bg-waves-900/80 border border-white/20 text-white text-sm font-semibold transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01"/></svg>
                    Create Barcode (F6)
                </button>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-spirits-500">Active Dispatches</span>
                <span class="p-2 rounded-lg bg-waves-50 text-waves-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['total_dispatches'] }}</div>
            <div class="mt-1 text-xs text-slate-500">{{ $stats['total_dispatched_qty'] }} total cases scheduled</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-spirits-500">Cases In Stock</span>
                <span class="p-2 rounded-lg bg-emerald-50 text-emerald-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['cases_in_stock'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Ready for permit assignment</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-spirits-500">Registered SKUs</span>
                <span class="p-2 rounded-lg bg-indigo-50 text-indigo-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-bold text-slate-900">{{ count($masters) }}</div>
            <div class="mt-1 text-xs text-slate-500">NV Distilleries • Reg 145/2019</div>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold uppercase tracking-wider text-spirits-500">Hologram Wastage</span>
                <span class="p-2 rounded-lg bg-amber-50 text-amber-600">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                </span>
            </div>
            <div class="mt-3 text-3xl font-bold text-slate-900">{{ $stats['wastage_qty'] }}</div>
            <div class="mt-1 text-xs text-slate-500">Damaged/rejected holograms logged</div>
        </div>
    </div>

    <!-- Recent Dispatches & Quick Modules -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Recent Dispatches</h2>
                    <p class="text-xs text-slate-500">Click any dispatch to verify cases or transmit to Excise Web/XML</p>
                </div>
                <a href="{{ route('tnt.dispatch') }}" class="text-xs font-semibold text-waves-600 hover:text-waves-700">View All &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 font-semibold">Dispatch ID</th>
                            <th class="px-4 py-3 font-semibold">Permit No</th>
                            <th class="px-4 py-3 font-semibold">Brand / Unit</th>
                            <th class="px-4 py-3 font-semibold text-right">Qty</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($dispatches as $d)
                            <tr class="hover:bg-waves-50/40 transition">
                                <td class="px-4 py-3 font-mono font-semibold text-waves-700">
                                    <a href="{{ route('tnt.dispatch', ['dispatch_id' => $d['dispatch_id']]) }}" class="hover:underline">{{ $d['dispatch_id'] }}</a>
                                </td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $d['permit_no'] }}</td>
                                <td class="px-4 py-3">
                                    <div class="font-medium text-slate-800">{{ $d['label'] }}</div>
                                    <div class="text-xs text-slate-500">{{ $d['unit_name'] }} • {{ $d['depot'] }}</div>
                                </td>
                                <td class="px-4 py-3 text-right font-semibold text-slate-800">{{ $d['scanned_qty'] }}/{{ $d['dispatch_qty'] }}</td>
                                <td class="px-4 py-3">
                                    @php
                                        $badge = match($d['status']) {
                                            'Verified' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                            'Sent (Web)' => 'bg-waves-50 text-waves-700 border-waves-200',
                                            'Sent (XML)' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                                            default => 'bg-amber-50 text-amber-700 border-amber-200',
                                        };
                                    @endphp
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badge }}">{{ $d['status'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Quick Task Shortcuts -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs p-5 space-y-4">
            <div>
                <h2 class="font-semibold text-slate-900">Quick Task Shortcuts</h2>
                <p class="text-xs text-slate-500">Keyboard-enabled workstation actions</p>
            </div>
            <div class="space-y-2">
                <button @click="openImportModal()" class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-waves-500 hover:bg-waves-50/50 transition text-left cursor-pointer">
                    <div>
                        <div class="text-sm font-semibold text-slate-800">Get Dispatch</div>
                        <div class="text-xs text-slate-500">Import via ID or XML</div>
                    </div>
                    <kbd class="px-2 py-1 rounded bg-slate-100 font-mono text-xs font-semibold text-slate-600">F1</kbd>
                </button>
                <a href="{{ route('tnt.dispatch') }}" class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-waves-500 hover:bg-waves-50/50 transition">
                    <div>
                        <div class="text-sm font-semibold text-slate-800">Dispatch Details</div>
                        <div class="text-xs text-slate-500">Verify &amp; Send Web/XML</div>
                    </div>
                    <kbd class="px-2 py-1 rounded bg-slate-100 font-mono text-xs font-semibold text-slate-600">F2</kbd>
                </a>
                <a href="{{ route('tnt.cases') }}" class="flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-waves-500 hover:bg-waves-50/50 transition">
                    <div>
                        <div class="text-sm font-semibold text-slate-800">Find Case</div>
                        <div class="text-xs text-slate-500">Search &amp; Modify Batch</div>
                    </div>
                    <kbd class="px-2 py-1 rounded bg-slate-100 font-mono text-xs font-semibold text-slate-600">Ctrl+F</kbd>
                </a>
                <button @click="openBarcodeModal()" class="w-full flex items-center justify-between p-3 rounded-xl border border-slate-200 hover:border-waves-500 hover:bg-waves-50/50 transition text-left cursor-pointer">
                    <div>
                        <div class="text-sm font-semibold text-slate-800">Create Barcode</div>
                        <div class="text-xs text-slate-500">Print 1D Case Labels</div>
                    </div>
                    <kbd class="px-2 py-1 rounded bg-slate-100 font-mono text-xs font-semibold text-slate-600">F6</kbd>
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
