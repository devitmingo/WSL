@extends('layouts.app')

@section('title', 'Dispatch Details — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">
    <!-- Page Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dispatch Details</h1>
            <p class="text-sm text-slate-500">Verify scanned case barcodes and transmit permits to CG Excise Server</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <button @click="openImportModal()" class="px-3.5 py-2 rounded-xl bg-waves-600 hover:bg-waves-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                + Import Dispatch (F1)
            </button>
            <button @click="openXmlModal()" class="px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold transition cursor-pointer">
                XML Viewer (F10)
            </button>
        </div>
    </div>

    <!-- Control Card (Matches Screenshot 1) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
            <div class="lg:col-span-5 relative"
                 x-data="{
                     open: false,
                     search: '',
                     items: {{ json_encode(array_map(fn($d) => [
                         'id' => $d['dispatch_id'],
                         'label' => $d['dispatch_id'].' — '.$d['label'].' ('.$d['unit_name'].') • '.$d['permit_no'],
                         'depot' => $d['depot'],
                     ], $dispatches)) }},
                     get filtered() {
                         if (!this.search.trim()) return this.items;
                         const q = this.search.toLowerCase();
                         return this.items.filter(i => i.label.toLowerCase().includes(q) || (i.depot || '').toLowerCase().includes(q));
                     }
                 }"
                 @click.outside="open = false">
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Select Dispatch</label>
                <button type="button" @click="open = !open; $nextTick(() => { if (open) $refs.dispatchSearch.focus(); })"
                        class="w-full flex items-center justify-between rounded-xl border border-slate-300 px-3 py-2 text-sm font-medium bg-white hover:border-waves-500 focus:border-waves-600 outline-none text-left cursor-pointer">
                    <span class="truncate">{{ $selectedDispatch['dispatch_id'] }} — {{ $selectedDispatch['label'] }} ({{ $selectedDispatch['unit_name'] }}) • {{ $selectedDispatch['permit_no'] }}</span>
                    <svg class="w-4 h-4 text-slate-400 shrink-0 ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>

                <div x-show="open" x-cloak x-transition
                     class="absolute left-0 right-0 mt-1.5 rounded-xl bg-white shadow-xl border border-slate-200 z-40 overflow-hidden">
                    <div class="p-2 border-b border-slate-100 bg-slate-50">
                        <input x-ref="dispatchSearch" type="text" x-model="search"
                               placeholder="Search Dispatch ID, label, unit, or permit..."
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs focus:border-waves-600 outline-none">
                    </div>
                    <div class="max-h-60 overflow-y-auto waves-scroll divide-y divide-slate-100">
                        <template x-for="item in filtered" :key="item.id">
                            <a :href="'{{ route('tnt.dispatch') }}?dispatch_id=' + encodeURIComponent(item.id)"
                               class="block px-3.5 py-2.5 text-xs hover:bg-waves-50 hover:text-waves-700 transition {{ '' }}"
                               :class="item.id === '{{ $selectedDispatch['dispatch_id'] }}' ? 'bg-waves-50 font-semibold text-waves-700' : 'text-slate-700'">
                                <div x-text="item.label"></div>
                                <div class="text-[11px] text-slate-400" x-text="item.depot"></div>
                            </a>
                        </template>
                        <div x-show="filtered.length === 0" class="px-3.5 py-4 text-center text-xs text-slate-400">
                            No matching dispatches found.
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-wrap gap-2 lg:justify-end">
                <form method="POST" action="{{ route('tnt.dispatch.update-fy', $selectedDispatch['dispatch_id']) }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition cursor-pointer">
                        Update Financial Year
                    </button>
                </form>
                <form method="POST" action="{{ route('tnt.dispatch.verify', $selectedDispatch['dispatch_id']) }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                        Verify Dispatched Data
                    </button>
                </form>
            </div>
        </div>

        <!-- Selected Dispatch Summary Strip -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-3 border-t border-slate-100 text-sm">
            <div class="p-3 rounded-xl bg-waves-50/70 border border-waves-100">
                <div class="text-[11px] font-semibold uppercase text-waves-700">Destination Depot</div>
                <div class="font-semibold text-slate-800 mt-0.5 truncate">{{ $selectedDispatch['depot'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                <div class="text-[11px] font-semibold uppercase text-slate-500">Dispatch Date</div>
                <div class="font-mono font-semibold text-slate-800 mt-0.5">{{ $selectedDispatch['dispatch_date'] }}</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                <div class="text-[11px] font-semibold uppercase text-slate-500">Scanned / Target Qty</div>
                <div class="font-mono font-semibold text-slate-800 mt-0.5">{{ $selectedDispatch['scanned_qty'] }} / {{ $selectedDispatch['dispatch_qty'] }} Cases</div>
            </div>
            <div class="p-3 rounded-xl bg-slate-50 border border-slate-200/70">
                <div class="text-[11px] font-semibold uppercase text-slate-500">Transmission</div>
                <div class="font-semibold text-waves-700 mt-0.5">{{ $selectedDispatch['transmission'] }}</div>
            </div>
        </div>
    </div>

    <!-- Cases Table -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden" x-data="{ selectedCases: [] }">
        <form id="dispatchCasesForm" method="POST" action="{{ route('tnt.dispatch.cases-action', $selectedDispatch['dispatch_id']) }}">
            @csrf
            <input type="hidden" name="action" id="dispatchCasesAction" value="reset_selected">
            <div class="px-5 py-3.5 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-semibold text-slate-900 text-sm">Assigned Cases ({{ count($dispatchCases) }} shown)</h2>
                <span class="text-xs font-mono text-slate-500">Detail ID: {{ $selectedDispatch['detail_id'] }}</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3 w-10">
                                <input type="checkbox"
                                       @change="selectedCases = $event.target.checked ? {{ json_encode(array_column($dispatchCases, 'case_no')) }} : []"
                                       class="rounded text-waves-600">
                            </th>
                            <th class="px-4 py-3 font-semibold">Case No</th>
                            <th class="px-4 py-3 font-semibold">Brand &amp; Label</th>
                            <th class="px-4 py-3 font-semibold">Unit</th>
                            <th class="px-4 py-3 font-semibold">Batch</th>
                            <th class="px-4 py-3 font-semibold">Mfg Date</th>
                            <th class="px-4 py-3 font-semibold text-right">Bottles</th>
                            <th class="px-4 py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dispatchCases as $case)
                            <tr class="hover:bg-waves-50/40">
                                <td class="px-4 py-3">
                                    <input type="checkbox" name="case_nos[]" value="{{ $case['case_no'] }}" x-model="selectedCases" class="rounded text-waves-600">
                                </td>
                                <td class="px-4 py-3 font-mono font-semibold text-slate-800">{{ $case['case_no'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="font-medium text-slate-800">{{ $case['label'] }}</span>
                                    <span class="text-xs text-slate-500 ml-1">({{ $case['brand'] }})</span>
                                </td>
                                <td class="px-4 py-3 font-medium">{{ $case['unit'] }}</td>
                                <td class="px-4 py-3 font-mono text-xs">{{ $case['batch'] }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-600">{{ $case['mfg_date'] }}</td>
                                <td class="px-4 py-3 text-right font-semibold">{{ $case['bottles'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $case['status'] === 'sent' ? 'bg-waves-100 text-waves-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ ucfirst($case['status']) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">No scanned cases linked to this dispatch yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>

        <!-- Bottom Action Bar (Matches Screenshot 1 footer buttons) -->
        <div class="px-5 py-3.5 bg-slate-50 border-t border-slate-200 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button" onclick="document.getElementById('dispatchCasesAction').value='delete'; document.getElementById('dispatchCasesForm').submit();"
                        class="px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">Delete</button>
                <button type="button" onclick="document.getElementById('dispatchCasesAction').value='reset'; document.getElementById('dispatchCasesForm').submit();"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Reset</button>
                <button type="button" onclick="document.getElementById('dispatchCasesAction').value='reset_selected'; document.getElementById('dispatchCasesForm').submit();"
                        class="px-3 py-1.5 rounded-lg border border-slate-300 bg-white hover:bg-slate-100 text-slate-700 text-xs font-semibold cursor-pointer">Reset Selected</button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="flex items-center gap-2 mr-2">
                    <span class="text-xs font-semibold text-slate-600">Permit No.:</span>
                    <input type="text" value="{{ $selectedDispatch['permit_no'] }}" class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-mono font-semibold text-slate-800 w-40">
                </div>
                <form method="POST" action="{{ route('tnt.dispatch.send-web', $selectedDispatch['dispatch_id']) }}" class="inline">
                    @csrf
                    <button type="submit"
                            class="px-4 py-1.5 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-xs font-semibold shadow-xs transition cursor-pointer">
                        Send (Web)
                    </button>
                </form>
                <a href="{{ route('tnt.dispatch.xml', ['dispatch_id' => $selectedDispatch['dispatch_id']]) }}"
                   class="px-4 py-1.5 rounded-lg bg-spirits-600 hover:bg-spirits-700 text-white text-xs font-semibold shadow-xs transition">
                    Send (XML)
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
