@extends('layouts.app')

@section('title', 'Import Masters — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-7xl mx-auto space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Import Masters</h1>
            <p class="text-sm text-slate-500">Synchronize approved Brand, Label, Unit, and Supplier master records from Excise Server</p>
        </div>
        <div class="flex items-center gap-2 self-start">
            <a href="{{ route('tnt.export.csv', 'masters') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">
                Export CSV
            </a>
            <a href="{{ route('tnt.export.json', 'masters') }}" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-300 hover:bg-slate-50 text-slate-700 text-xs font-semibold shadow-xs">
                Export JSON
            </a>
        </div>
    </div>

    <!-- Plant & Financial Year Bar (Matches Screenshot 7 + Live WSDL Sync) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 space-y-4" x-data="{ plantId: '{{ $plantId }}', fy: '{{ $fy }}' }">
        <form method="GET" action="{{ route('tnt.masters') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-end">
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Plant ID (SupplierId)</label>
                <select name="plant_id" x-model="plantId"
                        class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono font-semibold bg-white">
                    @foreach($plants as $id => $name)
                        <option value="{{ $id }}" @selected((string) $plantId === (string) $id)>{{ $id }} — {{ $name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Financial Year</label>
                <input type="text" name="fy" x-model="fy" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Quick Search</label>
                <input type="text" name="q" value="{{ $search }}" placeholder="Label, code, or unit..." class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 rounded-xl border border-slate-300 bg-slate-50 hover:bg-slate-100 text-slate-700 text-sm font-semibold transition cursor-pointer">
                    Filter
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('tnt.masters.sync') }}" class="pt-3 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
            @csrf
            <input type="hidden" name="plant_id" :value="plantId">
            <input type="hidden" name="fy" :value="fy">
            <span class="text-xs text-slate-500">Live SOAP Endpoint: <span class="font-mono text-waves-700">Excise_TT_CL_WS.asmx?op=GetMasterData</span> • REST: <a href="{{ route('api.v1.masters', ['plant_id' => $plantId, 'fy' => $fy]) }}" target="_blank" class="font-mono underline text-waves-600">/api/v1/masters</a></span>
            <button type="submit" class="px-4 py-2 rounded-xl bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                Get Masters (Sync Excise API)
            </button>
        </form>
    </div>

    <!-- Masters Data Grid (Matches Screenshot 7 columns) -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500 border-b border-slate-200">
                    <tr>
                        <th class="px-4 py-3 font-semibold">BrandName</th>
                        <th class="px-4 py-3 font-semibold">LabelName</th>
                        <th class="px-4 py-3 font-semibold">UnitName</th>
                        <th class="px-4 py-3 font-semibold">SupplierName</th>
                        <th class="px-4 py-3 font-semibold">SupplierReg</th>
                        <th class="px-4 py-3 font-semibold text-right">LabelCode</th>
                        <th class="px-4 py-3 font-semibold text-right">UnitOrder</th>
                        <th class="px-4 py-3 font-semibold text-right">NoOfBottles</th>
                        <th class="px-4 py-3 font-semibold">FinancialYear</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($masters as $m)
                        <tr class="hover:bg-waves-50/50 transition">
                            <td class="px-4 py-2.5 text-slate-700">{{ $m['brand'] }}</td>
                            <td class="px-4 py-2.5 font-semibold text-slate-900">{{ $m['label'] }}</td>
                            <td class="px-4 py-2.5">
                                <span class="px-2 py-0.5 rounded bg-waves-50 text-waves-700 font-mono text-xs font-semibold">{{ $m['unit'] }}</span>
                            </td>
                            <td class="px-4 py-2.5 text-slate-600 text-xs">{{ $m['supplier'] }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs text-slate-600">{{ $m['reg_no'] }}</td>
                            <td class="px-4 py-2.5 text-right font-mono font-semibold text-slate-800">{{ $m['label_code'] }}</td>
                            <td class="px-4 py-2.5 text-right font-mono">{{ $m['unit_order'] }}</td>
                            <td class="px-4 py-2.5 text-right font-mono font-semibold text-waves-700">{{ $m['bottles'] }}</td>
                            <td class="px-4 py-2.5 font-mono text-xs text-slate-600">{{ $m['fy'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-8 text-center text-slate-500">No master records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
