import Alpine from 'alpinejs';
import Swal from 'sweetalert2';

window.Alpine = Alpine;
window.Swal = Swal;

window.tntShell = function () {
    const oldImport = window.tntOldImport || {};

    return {
        taskMenuOpen: false,
        reportsMenuOpen: false,
        importModalOpen: Boolean(window.tntOpenImportModal),
        barcodeModalOpen: false,
        xmlModalOpen: false,
        queueModalOpen: false,
        shiftModalOpen: false,
        printerOnline: true,
        toast: { show: false, message: '', timer: null },

        importForm: {
            fy: oldImport.fy || '2026-2027',
            dispatchId: oldImport.dispatchId || '',
            dispatchDate: oldImport.dispatchDate || new Date().toISOString().slice(0, 10),
            xmlFileName: '',
        },

        barcode: {
            text: '0007150926######',
            barWidth: 2,
            height: 123,
            top: '0.20',
            left: '0.50',
            startFrom: 1,
            noOfLabels: 1,
            pageWidth: '5.00',
            pageHeight: '2.00',
            preview: true,
        },

        get resolvedBarcode() {
            const serial = String(this.barcode.startFrom || '1');
            if (this.barcode.text.includes('######')) {
                return this.barcode.text.replace('######', serial.padStart(6, '0'));
            }
            return this.barcode.text + serial;
        },

        get barcodeSvg() {
            const code = this.resolvedBarcode;
            const barScale = Math.max(1, Number(this.barcode.barWidth) || 2) * 0.85;
            const h = Math.max(40, Math.min(180, Number(this.barcode.height) || 123)) * 0.65;
            let x = 10;
            let rects = '';

            // Start guard bars
            [2, 1, 1, 2].forEach((w, idx) => {
                const width = w * barScale;
                if (idx % 2 === 0) {
                    rects += `<rect x="${x.toFixed(2)}" y="4" width="${width.toFixed(2)}" height="${h.toFixed(2)}" fill="#0f172a"/>`;
                }
                x += width + 1;
            });

            for (let i = 0; i < code.length; i++) {
                const charCode = code.charCodeAt(i);
                const widths = [
                    (charCode % 3) + 1,
                    ((charCode >> 1) % 2) + 1,
                    ((charCode >> 2) % 3) + 1,
                    ((charCode >> 3) % 2) + 1,
                ];
                widths.forEach((w, idx) => {
                    const width = w * barScale;
                    if (idx % 2 === 0) {
                        rects += `<rect x="${x.toFixed(2)}" y="4" width="${width.toFixed(2)}" height="${h.toFixed(2)}" fill="#0f172a"/>`;
                    }
                    x += width + 1.1;
                });
            }

            // Stop guard bars
            [2, 1, 2].forEach((w, idx) => {
                const width = w * barScale;
                if (idx % 2 === 0) {
                    rects += `<rect x="${x.toFixed(2)}" y="4" width="${width.toFixed(2)}" height="${h.toFixed(2)}" fill="#0f172a"/>`;
                }
                x += width + 1;
            });

            const totalWidth = (x + 10).toFixed(2);
            const totalHeight = (h + 8).toFixed(2);
            return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${totalWidth} ${totalHeight}" class="w-full max-w-md h-28">${rects}</svg>`;
        },

        openImportModal() {
            this.importModalOpen = true;
            this.taskMenuOpen = false;
        },
        openBarcodeModal() {
            this.barcodeModalOpen = true;
            this.taskMenuOpen = false;
        },
        openXmlModal() {
            this.xmlModalOpen = true;
            this.taskMenuOpen = false;
        },
        openShiftModal() {
            this.shiftModalOpen = true;
            this.taskMenuOpen = false;
        },

        notify(message) {
            clearTimeout(this.toast.timer);
            this.toast.message = message;
            this.toast.show = true;
            this.toast.timer = setTimeout(() => {
                this.toast.show = false;
            }, 3200);
        },

        handleShortcut(e) {
            const routes = window.tntRoutes || {};
            if (e.key === 'F1') { e.preventDefault(); this.openImportModal(); }
            if (e.key === 'F2' && routes.dispatch) { e.preventDefault(); window.location.href = routes.dispatch; }
            if (e.key === 'F6') { e.preventDefault(); this.openBarcodeModal(); }
            if (e.key === 'F7' && routes.xml) { e.preventDefault(); window.location.href = routes.xml; }
            if (e.key === 'F8') { e.preventDefault(); this.openShiftModal(); }
            if (e.key === 'F10') { e.preventDefault(); this.openXmlModal(); }
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'f' && routes.cases) {
                e.preventDefault();
                window.location.href = routes.cases;
            }
        },
    };
};

Alpine.start();
