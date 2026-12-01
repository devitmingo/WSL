<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WAVES SPIRITS — TNT Server CG (FL)')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:400,500,600" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-[#f3f6f8] text-slate-900 font-sans antialiased"
      x-data="tntShell()"
      @keydown.window="handleShortcut($event)">

<div class="h-screen overflow-hidden flex flex-col">
    <!-- Top Application Bar -->
    <header class="shrink-0 z-30 bg-[#06333c] text-white shadow-md border-b border-waves-800">
        <div class="flex items-center justify-between px-4 h-16">
            <!-- Left: Brand & Top Menu -->
            <div class="flex items-center gap-6">
                <a href="{{ route('tnt.dashboard') }}" class="flex items-center gap-3 group">
                    <div class="bg-white rounded-lg px-2 py-1 shadow-sm flex items-center">
                        <img src="{{ asset('images/waves-spirits-logo.jpg') }}" alt="WAVES SPIRITS" class="h-10 w-auto object-contain">
                    </div>
                    <div class="hidden sm:block leading-tight">
                        <div class="text-xs font-bold tracking-wider text-waves-200 uppercase">ST TNT Server CG</div>
                        <div class="text-[11px] text-waves-300/90 font-mono">Excise Track &amp; Trace (FL)</div>
                    </div>
                </a>

                <!-- Classic Desktop-style Menu Bar modernized -->
                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('tnt.masters') }}"
                       class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('tnt.masters') ? 'bg-waves-600 text-white' : 'text-waves-100 hover:bg-waves-800/80' }}">
                        Master
                    </a>

                    <!-- Task Dropdown (Matches Screenshot 5) -->
                    <div class="relative" @mouseenter="taskMenuOpen = true" @mouseleave="taskMenuOpen = false" @click.outside="taskMenuOpen = false">
                        <button @click="taskMenuOpen = true"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md transition {{ request()->routeIs('tnt.dispatch', 'tnt.cases') ? 'bg-waves-600 text-white' : 'text-waves-100 hover:bg-waves-800/80' }}">
                            <span>Task</span>
                            <svg class="w-3.5 h-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>

                        <div x-show="taskMenuOpen" x-cloak x-transition
                             class="absolute left-0 mt-1 w-64 rounded-xl bg-white text-slate-800 shadow-xl ring-1 ring-slate-900/10 py-1.5 z-50">
                            <button @click="openImportModal(); taskMenuOpen = false"
                                    class="w-full flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition">
                                <span class="font-medium">Get Dispatch</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">F1</kbd>
                            </button>
                            <a href="{{ route('tnt.dispatch') }}"
                               class="flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition">
                                <span class="font-medium">Dispatch Details</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">F2</kbd>
                            </a>
                            <a href="{{ route('tnt.cases') }}"
                               class="flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition">
                                <span class="font-medium">Find Case</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">Ctrl+F</kbd>
                            </a>
                            <button @click="openBarcodeModal(); taskMenuOpen = false"
                                    class="w-full flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition">
                                <span class="font-medium">Create Barcode</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">F6</kbd>
                            </button>
                            <div class="my-1 border-t border-slate-100"></div>
                            <button @click="openShiftModal()"
                                    class="w-full flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition cursor-pointer">
                                <span class="font-medium">Shift Dispatch</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">F8</kbd>
                            </button>
                            <a href="{{ route('tnt.dispatch.xml') }}"
                               class="flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition">
                                <span class="font-medium">Create Dispatch XML</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">F7</kbd>
                            </a>
                            <button @click="openXmlModal(); taskMenuOpen = false"
                                    class="w-full flex items-center justify-between px-3.5 py-2 text-sm hover:bg-waves-50 hover:text-waves-700 transition">
                                <span class="font-medium">XML Viewer</span>
                                <kbd class="text-[11px] font-mono px-1.5 py-0.5 rounded bg-slate-100 text-slate-500">F10</kbd>
                            </button>
                        </div>
                    </div>

                    <!-- Reports Dropdown -->
                    <div class="relative" @mouseenter="reportsMenuOpen = true" @mouseleave="reportsMenuOpen = false" @click.outside="reportsMenuOpen = false">
                        <button @click="reportsMenuOpen = true"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md transition {{ request()->routeIs('tnt.reports.*') ? 'bg-waves-600 text-white' : 'text-waves-100 hover:bg-waves-800/80' }}">
                            <span>Reports</span>
                            <svg class="w-3.5 h-3.5 opacity-75" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                        </button>
                        <div x-show="reportsMenuOpen" x-cloak x-transition
                             class="absolute left-0 mt-1 w-56 rounded-xl bg-white text-slate-800 shadow-xl ring-1 ring-slate-900/10 py-1.5 z-50">
                            <a href="{{ route('tnt.reports.dispatch') }}" class="block px-3.5 py-2 text-sm font-medium hover:bg-waves-50 hover:text-waves-700">Dispatch Report</a>
                            <a href="{{ route('tnt.reports.wastage') }}" class="block px-3.5 py-2 text-sm font-medium hover:bg-waves-50 hover:text-waves-700">Hologram Wastage Report</a>
                        </div>
                    </div>

                    <a href="{{ route('tnt.settings') }}"
                       class="px-3 py-1.5 rounded-md transition {{ request()->routeIs('tnt.settings') ? 'bg-waves-600 text-white' : 'text-waves-100 hover:bg-waves-800/80' }}">
                        About &amp; Settings
                    </a>
                </nav>
            </div>

            <!-- Right: Plant, FY & Quick Actions -->
            <div class="flex items-center gap-3">
                <div class="hidden lg:flex items-center gap-2 bg-waves-800/70 border border-waves-700/80 rounded-lg px-3 py-1 text-xs">
                    <span class="text-waves-300">Plant:</span>
                    <span class="font-semibold text-white">{{ $system['plant_id'] ?? '662' }}</span>
                    <span class="text-waves-600">|</span>
                    <span class="text-waves-300">FY:</span>
                    <span class="font-semibold text-white">{{ $system['financial_year'] ?? '2026-2027' }}</span>
                </div>

                <button @click="openImportModal()"
                        class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-waves-500 hover:bg-waves-400 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/></svg>
                    Get Dispatch
                </button>

                <button @click="openBarcodeModal()"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-white text-xs font-semibold border border-white/15 transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"/></svg>
                    <span class="hidden sm:inline">Barcode</span>
                </button>
            </div>
        </div>
    </header>

    <!-- Main Body with Left Sidebar -->
    <div class="flex-1 flex min-h-0 overflow-hidden">
        <!-- Left Navigation Rail -->
        <aside class="w-16 lg:w-60 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0 overflow-hidden">
            <div class="p-3 space-y-1 flex-1 overflow-y-auto waves-scroll">
                <div class="hidden lg:block px-3 py-2 text-[11px] font-semibold uppercase tracking-wider text-spirits-500">
                    Operations
                </div>

                <a href="{{ route('tnt.dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.dashboard') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="hidden lg:inline">Overview</span>
                </a>

                <a href="{{ route('tnt.masters') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.masters') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/></svg>
                    <span class="hidden lg:inline">Import Masters</span>
                </a>

                <a href="{{ route('tnt.dispatch') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.dispatch') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    <span class="hidden lg:inline">Dispatch Details</span>
                </a>

                <a href="{{ route('tnt.cases') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.cases') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    <span class="hidden lg:inline">Find Case</span>
                </a>

                <div class="hidden lg:block pt-4 px-3 py-2 text-[11px] font-semibold uppercase tracking-wider text-spirits-500">
                    Compliance &amp; Reports
                </div>

                <a href="{{ route('tnt.reports.dispatch') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.reports.dispatch') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    <span class="hidden lg:inline">Dispatch Report</span>
                </a>

                <a href="{{ route('tnt.reports.wastage') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.reports.wastage') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="hidden lg:inline">Wastage Report</span>
                </a>

                <a href="{{ route('tnt.settings') }}"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition {{ request()->routeIs('tnt.settings') ? 'bg-waves-600 text-white shadow-sm' : 'text-slate-600 hover:bg-waves-50 hover:text-waves-700' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span class="hidden lg:inline">About &amp; Settings</span>
                </a>
            </div>

            <!-- Brand Card in Sidebar (Pinned at bottom-left) -->
            <div class="hidden lg:block p-3 shrink-0 border-t border-slate-100 bg-white">
                <div class="rounded-xl bg-gradient-to-br from-waves-50 to-slate-50 border border-waves-200/70 p-3">
                    <div class="flex items-center gap-2 mb-1.5">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span class="text-xs font-semibold text-waves-800">CG Excise Sync Active</span>
                    </div>
                    <p class="text-[11px] text-slate-500 font-mono truncate">{{ $system['machine_id'] ?? 'DESKTOP-QLTF8GO' }}</p>
                </div>
            </div>
        </aside>

        <!-- Main Workspace Content -->
        <main class="flex-1 min-w-0 p-4 sm:p-6 overflow-y-auto waves-scroll">
            @if(session('status_success'))
                <div class="max-w-7xl mx-auto mb-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('status_success') }}</span>
                </div>
            @endif
            @if(session('status_error'))
                <div class="max-w-7xl mx-auto mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium flex items-center justify-between">
                    <span>{{ session('status_error') }}</span>
                </div>
            @endif
            @if($errors->any() && !session('open_import_modal'))
                <div class="max-w-7xl mx-auto mb-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3 text-sm font-medium">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </div>

    <!-- Bottom Status Bar (Matches Printer Server On | Off | Queue in all screenshots) -->
    <footer class="shrink-0 z-30 bg-[#06333c] text-waves-100 border-t border-waves-800 px-4 py-1.5 text-xs flex flex-wrap items-center justify-between gap-2">
        <div class="flex items-center gap-3">
            <span class="font-semibold text-white">WAVES SPIRITS</span>
            <span class="text-waves-400">•</span>
            <span class="font-mono text-[11px] text-waves-200">{{ $system['machine_id'] ?? 'DESKTOP-QLTF8GO/5081403841CB' }}</span>
        </div>

        <div class="flex items-center gap-3">
            <span class="text-waves-200 font-medium">Printer Server:</span>
            <div class="inline-flex rounded-md overflow-hidden border border-waves-700 bg-waves-900">
                <button @click="printerOnline = true; notify('Printer Server started (Zebra ZT411)')"
                        :class="printerOnline ? 'bg-emerald-600 text-white' : 'text-waves-300 hover:text-white'"
                        class="px-2.5 py-0.5 text-[11px] font-semibold transition cursor-pointer">On</button>
                <button @click="printerOnline = false; notify('Printer Server paused')"
                        :class="!printerOnline ? 'bg-rose-600 text-white' : 'text-waves-300 hover:text-white'"
                        class="px-2.5 py-0.5 text-[11px] font-semibold transition cursor-pointer">Off</button>
            </div>
            <button @click="queueModalOpen = true"
                    class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-md bg-waves-700 hover:bg-waves-600 text-white text-[11px] font-semibold transition cursor-pointer">
                <span>Queue</span>
                <span class="px-1.5 py-0.2 rounded-full bg-waves-500 text-[10px]">{{ count($printerQueue ?? []) }}</span>
            </button>
        </div>
    </footer>
</div>

@include('tnt.partials.modals')

<!-- Toast Notification -->
<div x-show="toast.show" x-cloak x-transition
     class="fixed bottom-12 right-5 z-50 flex items-center gap-2.5 bg-waves-800 text-white px-4 py-2.5 rounded-xl shadow-xl border border-waves-600 text-sm font-medium">
    <svg class="w-4 h-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
    <span x-text="toast.message"></span>
</div>

<script>
window.tntOpenImportModal = @json((bool) session('open_import_modal'));
window.tntOldImport = {
    fy: @json(old('financial_year', '2026-2027')),
    dispatchId: @json(old('dispatch_id', '')),
    dispatchDate: @json(old('dispatch_date', date('Y-m-d'))),
};
window.tntRoutes = {
    dispatch: '{{ route('tnt.dispatch') }}',
    cases: '{{ route('tnt.cases') }}',
    xml: '{{ route('tnt.dispatch.xml') }}',
};

document.addEventListener('DOMContentLoaded', () => {
    if (!window.Swal) return;
    @if(session('status_success'))
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: @json(session('status_success')),
            confirmButtonColor: '#0b5d6b',
            timer: 3000,
            timerProgressBar: true,
        });
    @elseif(session('status_error'))
        Swal.fire({
            icon: 'info',
            title: 'Notice',
            text: @json(session('status_error')),
            confirmButtonColor: '#0b5d6b',
        });
    @elseif($errors->any() && !session('open_import_modal'))
        Swal.fire({
            icon: 'warning',
            title: 'Validation Required',
            text: @json($errors->first()),
            confirmButtonColor: '#0b5d6b',
        });
    @endif
});
</script>
@stack('scripts')
</body>
</html>
