@extends('layouts.app')

@section('title', 'About & Settings — WAVES SPIRITS TNT Server')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">About &amp; Settings</h1>
        <p class="text-sm text-slate-500">Workstation identity, CG Excise Portal endpoint, and thermal printer configuration</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Brand Card -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 flex flex-col items-center text-center">
            <img src="{{ asset('images/waves-spirits-logo.jpg') }}" alt="WAVES SPIRITS" class="h-24 w-auto object-contain mb-4">
            <h2 class="font-bold text-slate-900 text-lg">WAVES SPIRITS</h2>
            <p class="text-xs font-mono text-waves-700 mt-1">{{ $system['app_name'] }}</p>
            <div class="mt-4 w-full pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-1">
                <div>Plant ID: <span class="font-mono font-semibold text-slate-800">{{ $system['plant_id'] }}</span></div>
                <div>Financial Year: <span class="font-mono font-semibold text-slate-800">{{ $system['financial_year'] }}</span></div>
                <div>Workstation: <span class="font-mono font-semibold text-slate-800">{{ $system['machine_id'] }}</span></div>
            </div>
        </div>

        <!-- Settings Form -->
        <form method="POST" action="{{ route('tnt.settings.save') }}" class="md:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
            @csrf
            <h3 class="font-semibold text-slate-900 border-b border-slate-100 pb-3">Server &amp; Printer Configuration</h3>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Excise Circle</label>
                    <input type="text" value="{{ $system['excise_circle'] }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm bg-slate-50" readonly>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Active Plant ID</label>
                    <input type="number" name="plant_id" value="{{ $system['plant_id'] }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">CG Excise CL WSDL URL</label>
                    <input type="text" value="{{ $system['wsdl_url'] }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono" readonly>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Default Barcode Printer</label>
                    <input type="text" name="printer_name" value="{{ $system['printer_server']['name'] }}" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm font-mono">
                </div>
            </div>

            <div class="pt-3 flex justify-end">
                <button type="submit" class="px-5 py-2 rounded-xl bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-xs transition cursor-pointer">
                    Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
