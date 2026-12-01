<!-- 1. Get Dispatch / Import Dispatch Modal (Screenshot 1) -->
<div x-show="importModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div @click.outside="importModalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-200">
        <div class="bg-waves-600 text-white px-5 py-3.5 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-base">Get Dispatch — Import Dispatch</h3>
                <p class="text-xs text-waves-100">Fetch dispatch permit from CG Excise Portal or upload XML</p>
            </div>
            <button @click="importModalOpen = false" class="text-waves-100 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <form method="POST" action="{{ route('tnt.dispatch.import') }}" enctype="multipart/form-data" class="p-6 space-y-4">
            @csrf
            @if(session('import_error'))
                <div class="rounded-lg bg-rose-50 border border-rose-200 text-rose-700 px-3 py-2 text-xs font-medium">
                    {{ session('import_error') }}
                </div>
            @endif
            <div class="grid grid-cols-3 items-start gap-3">
                <label class="text-sm font-medium text-slate-700 pt-2">Financial Year</label>
                <div class="col-span-2">
                    <input type="text" name="financial_year" x-model="importForm.fy" class="w-full rounded-lg border {{ $errors->has('financial_year') ? 'border-rose-500' : 'border-slate-300' }} px-3 py-2 text-sm focus:border-waves-600 focus:ring-2 focus:ring-waves-600/20 outline-none">
                    @error('financial_year')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-3 items-start gap-3">
                <label class="text-sm font-medium text-slate-700 pt-2">Dispatch ID</label>
                <div class="col-span-2">
                    <input type="number" name="dispatch_id" x-model="importForm.dispatchId" placeholder="e.g. 1001" class="w-full rounded-lg border {{ $errors->has('dispatch_id') ? 'border-rose-500' : 'border-slate-300' }} px-3 py-2 text-sm focus:border-waves-600 focus:ring-2 focus:ring-waves-600/20 outline-none">
                    @error('dispatch_id')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>
            <div class="grid grid-cols-3 items-start gap-3">
                <label class="text-sm font-medium text-slate-700 pt-2">Dispatch Date</label>
                <div class="col-span-2">
                    <input type="date" name="dispatch_date" x-model="importForm.dispatchDate" class="w-full rounded-lg border {{ $errors->has('dispatch_date') ? 'border-rose-500' : 'border-slate-300' }} px-3 py-2 text-sm focus:border-waves-600 focus:ring-2 focus:ring-waves-600/20 outline-none">
                    @error('dispatch_date')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end pt-1">
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    Get Dispatch (API)
                </button>
            </div>

            <div class="relative flex py-2 items-center">
                <div class="flex-grow border-t border-slate-200"></div>
                <span class="flex-shrink mx-3 text-xs font-semibold uppercase tracking-wider text-spirits-500">Or Upload XML</span>
                <div class="flex-grow border-t border-slate-200"></div>
            </div>

            <div class="grid grid-cols-3 items-start gap-3">
                <label class="text-sm font-medium text-slate-700 pt-2">Upload XML</label>
                <div class="col-span-2">
                    <label class="flex items-center justify-between rounded-lg border border-dashed {{ $errors->has('xml_file') ? 'border-rose-500' : 'border-slate-300' }} bg-slate-50 px-3 py-2 text-xs text-slate-600 cursor-pointer hover:border-waves-500">
                        <span x-text="importForm.xmlFileName || 'Choose dispatch .xml file...'" class="truncate"></span>
                        <span class="px-2 py-0.5 rounded bg-white border border-slate-200 font-semibold text-slate-700">Browse</span>
                        <input type="file" name="xml_file" accept=".xml" class="hidden" @change="importForm.xmlFileName = $event.target.files[0]?.name || ''">
                    </label>
                    @error('xml_file')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" @click="importModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 cursor-pointer">Cancel</button>
                <button type="submit"
                        class="px-4 py-2 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                    Submit
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 2. Create Barcode Modal (Screenshot 3) -->
<div x-show="barcodeModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div @click.outside="barcodeModalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden border border-slate-200">
        <div class="bg-waves-600 text-white px-5 py-3.5 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-base">Create Barcode</h3>
                <p class="text-xs text-waves-100">Case label thermal barcode generator (Code 128)</p>
            </div>
            <button @click="barcodeModalOpen = false" class="text-waves-100 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <div class="p-6 space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Barcode Text</label>
                    <input type="text" x-model="barcode.text" class="w-full font-mono rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-waves-600 outline-none">
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Bar width</label>
                        <input type="number" min="1" max="5" x-model="barcode.barWidth" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Height</label>
                        <input type="number" min="40" max="200" x-model="barcode.height" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Top (in)</label>
                        <input type="text" x-model="barcode.top" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Left (in)</label>
                        <input type="text" x-model="barcode.left" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Start From</label>
                    <input type="number" x-model="barcode.startFrom" class="w-full font-mono rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">No Of Labels</label>
                    <input type="number" min="1" x-model="barcode.noOfLabels" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Page Width (in)</label>
                    <input type="text" x-model="barcode.pageWidth" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                </div>

                <div class="flex items-end gap-3">
                    <div class="flex-1">
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Page Height (in)</label>
                        <input type="text" x-model="barcode.pageHeight" class="w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                    </div>
                    <label class="inline-flex items-center gap-2 pb-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" x-model="barcode.preview" class="rounded text-waves-600 focus:ring-waves-600">
                        Preview
                    </label>
                </div>
            </div>

            <!-- Live SVG Barcode Preview -->
            <div x-show="barcode.preview" class="rounded-xl border border-slate-300 bg-white p-5 flex flex-col items-center justify-center shadow-inner">
                <div x-html="barcodeSvg" class="w-full flex justify-center"></div>
                <div class="mt-2 font-mono text-sm font-semibold tracking-widest text-slate-800" x-text="resolvedBarcode"></div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-slate-100">
                <span class="text-xs text-slate-500">Output: <span class="font-mono font-semibold text-slate-700" x-text="barcode.noOfLabels + ' label(s) @ ' + barcode.pageWidth + 'x' + barcode.pageHeight + ' in'"></span></span>
                <form method="POST" action="{{ route('tnt.printer.print') }}" class="flex gap-2">
                    @csrf
                    <input type="hidden" name="barcode_text" :value="resolvedBarcode">
                    <input type="hidden" name="copies" :value="barcode.noOfLabels">
                    <input type="hidden" name="page_size" :value="barcode.pageWidth + ' x ' + barcode.pageHeight + ' in'">
                    <button type="button" @click="barcodeModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50 cursor-pointer">Close</button>
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold shadow-sm transition cursor-pointer">
                        Print
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- 3. XML Viewer Modal (F10) -->
<div x-show="xmlModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div @click.outside="xmlModalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl overflow-hidden border border-slate-200">
        <div class="bg-waves-600 text-white px-5 py-3.5 flex items-center justify-between">
            <h3 class="font-semibold text-base">XML Viewer — Excise Dispatch Payload</h3>
            <button @click="xmlModalOpen = false" class="text-waves-100 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-5">
            @php
                $activeDispatchId = $selectedDispatch['dispatch_id'] ?? ($dispatches[0]['dispatch_id'] ?? '1001');
                $previewXml = $dispatchXml ?? null;
                if (! $previewXml) {
                    $firstDispatch = \App\Models\Dispatch::where('dispatch_id', $activeDispatchId)->first() ?? \App\Models\Dispatch::first();
                    $previewXml = $firstDispatch
                        ? app(\App\Http\Controllers\TntController::class)->exportXml(new \Illuminate\Http\Request(['dispatch_id' => $firstDispatch->dispatch_id]))->getContent()
                        : '<ExciseDispatch />';
                }
            @endphp
            <pre class="bg-slate-900 text-emerald-300 font-mono text-xs p-4 rounded-xl overflow-auto max-h-96 leading-relaxed">{{ $previewXml }}</pre>
            <div class="flex justify-end gap-2 mt-4">
                <a href="{{ route('tnt.dispatch.xml', ['dispatch_id' => $activeDispatchId]) }}" class="px-4 py-2 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold">Download XML</a>
                <button @click="xmlModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium cursor-pointer">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- 4. Printer Server Queue Drawer -->
<div x-show="queueModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div @click.outside="queueModalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden border border-slate-200">
        <div class="bg-[#06333c] text-white px-5 py-3.5 flex items-center justify-between">
            <div>
                <h3 class="font-semibold text-base">Printer Server Queue</h3>
                <p class="text-xs text-waves-200">{{ $system['printer_server']['name'] ?? 'Zebra ZT411-300dpi' }}</p>
            </div>
            <button @click="queueModalOpen = false" class="text-waves-200 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="p-4 divide-y divide-slate-100">
            @foreach(($printerQueue ?? []) as $job)
                <div class="py-3 flex items-center justify-between text-sm">
                    <div>
                        <div class="font-mono font-semibold text-slate-800">{{ $job['barcode'] }}</div>
                        <div class="text-xs text-slate-500">{{ $job['label'] }} • {{ $job['size'] }} ({{ $job['copies'] }} copy)</div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $job['status'] === 'Printing' ? 'bg-waves-100 text-waves-700' : 'bg-slate-100 text-slate-600' }}">
                        {{ $job['status'] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>

<!-- 5. Shift Dispatch Modal (F8) -->
<div x-show="shiftModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div @click.outside="shiftModalOpen = false" class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden border border-slate-200">
        <div class="bg-waves-600 text-white px-5 py-3.5 flex items-center justify-between">
            <h3 class="font-semibold text-base">Shift Dispatch (F8)</h3>
            <button @click="shiftModalOpen = false" class="text-waves-100 hover:text-white cursor-pointer">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
        <form method="POST" action="{{ route('tnt.dispatch.shift') }}" class="p-6 space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">From Dispatch ID</label>
                <input type="text" name="from_dispatch_id" value="1001" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">To Dispatch ID</label>
                <input type="text" name="to_dispatch_id" value="1002" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm font-mono">
            </div>
            <div class="flex justify-end gap-2 pt-2 border-t border-slate-100">
                <button type="button" @click="shiftModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium cursor-pointer">Cancel</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-waves-600 hover:bg-waves-700 text-white text-sm font-semibold cursor-pointer">Shift Cases</button>
            </div>
        </form>
    </div>
</div>
