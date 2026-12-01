<?php

namespace App\Services;

class TntDataService
{
    public function systemInfo(): array
    {
        return [
            'app_name' => 'WAVES SPIRITS — TNT Server CG (FL)',
            'short_title' => 'TNT Server CG FL',
            'machine_id' => 'DESKTOP-QLTF8GO / 5081403841CB',
            'plant_id' => '662',
            'financial_year' => '2026-2027',
            'excise_circle' => 'Chhattisgarh Excise (FL)',
            'current_date' => '2026-09-15',
            'printer_server' => [
                'online' => true,
                'name' => 'Zebra ZT411-300dpi (USB001)',
                'queue_count' => 3,
            ],
        ];
    }

    public function masters(): array
    {
        return [
            ['brand' => 'Whisky', 'label' => 'PARTY SPECIAL', 'unit' => '750ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '804', 'unit_order' => 2, 'bottles' => 12, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'PARTY SPECIAL', 'unit' => '375ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '804', 'unit_order' => 6, 'bottles' => 24, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'PARTY SPECIAL', 'unit' => '180ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '804', 'unit_order' => 12, 'bottles' => 48, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'PARTY SPECIAL DELUXE', 'unit' => '750ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '805', 'unit_order' => 2, 'bottles' => 12, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'PARTY SPECIAL DELUXE', 'unit' => '375ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '805', 'unit_order' => 6, 'bottles' => 24, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'PARTY SPECIAL DELUXE', 'unit' => '180ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '805', 'unit_order' => 12, 'bottles' => 48, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'DISCOVERY ULTRA', 'unit' => '750ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '806', 'unit_order' => 2, 'bottles' => 12, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'DISCOVERY ULTRA', 'unit' => '375ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '806', 'unit_order' => 6, 'bottles' => 24, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'DISCOVERY ULTRA', 'unit' => '180ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '806', 'unit_order' => 12, 'bottles' => 48, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'BESTO RARE RESERVE', 'unit' => '750ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '808', 'unit_order' => 2, 'bottles' => 12, 'fy' => '2026-2027'],
            ['brand' => 'Whisky', 'label' => 'BESTO RARE RESERVE', 'unit' => '375ML', 'supplier' => 'NV DISTILLERIES & BREWERIES', 'reg_no' => '145/2019', 'label_code' => '808', 'unit_order' => 6, 'bottles' => 24, 'fy' => '2026-2027'],
        ];
    }

    public function dispatches(): array
    {
        return [
            [
                'dispatch_id' => 'DSP-2627-0841',
                'dispatch_date' => '2026-09-15',
                'detail_id' => 'DTL-9012',
                'permit_no' => 'CG/FL/2026/44182',
                'depot' => 'Raipur Central Excise Depot',
                'brand' => 'Whisky',
                'label' => 'PARTY SPECIAL',
                'unit_name' => '750ML',
                'fy' => '2026-2027',
                'dispatch_qty' => 240,
                'scanned_qty' => 240,
                'status' => 'Verified',
                'transmission' => 'Pending Web/XML',
            ],
            [
                'dispatch_id' => 'DSP-2627-0842',
                'dispatch_date' => '2026-09-15',
                'detail_id' => 'DTL-9013',
                'permit_no' => 'CG/FL/2026/44195',
                'depot' => 'Bilaspur Regional Warehouse',
                'brand' => 'Whisky',
                'label' => 'DISCOVERY ULTRA',
                'unit_name' => '375ML',
                'fy' => '2026-2027',
                'dispatch_qty' => 180,
                'scanned_qty' => 180,
                'status' => 'Sent (Web)',
                'transmission' => 'Acknowledged #ACK8841',
            ],
            [
                'dispatch_id' => 'DSP-2627-0843',
                'dispatch_date' => '2026-09-14',
                'detail_id' => 'DTL-9008',
                'permit_no' => 'CG/FL/2026/44110',
                'depot' => 'Durg-Bhilai Excise Depot',
                'brand' => 'Whisky',
                'label' => 'BESTO RARE RESERVE',
                'unit_name' => '750ML',
                'fy' => '2026-2027',
                'dispatch_qty' => 120,
                'scanned_qty' => 120,
                'status' => 'Sent (XML)',
                'transmission' => 'XML Exported',
            ],
            [
                'dispatch_id' => 'DSP-2627-0844',
                'dispatch_date' => '2026-09-14',
                'detail_id' => 'DTL-9004',
                'permit_no' => 'CG/FL/2026/44092',
                'depot' => 'Korba District Warehouse',
                'brand' => 'Whisky',
                'label' => 'PARTY SPECIAL DELUXE',
                'unit_name' => '180ML',
                'fy' => '2026-2027',
                'dispatch_qty' => 300,
                'scanned_qty' => 264,
                'status' => 'In Progress',
                'transmission' => 'Scanning',
            ],
        ];
    }

    public function cases(): array
    {
        return [
            ['case_no' => '0508011220150400', 'dispatch_id' => 'DSP-2627-0841', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'PARTY SPECIAL', 'unit' => '750ML', 'batch' => 'B26-09A', 'mfg_date' => '2026-09-12', 'bottles' => 12, 'status' => 'dispatched', 'date' => '2026-09-15'],
            ['case_no' => '0508011220150401', 'dispatch_id' => 'DSP-2627-0841', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'PARTY SPECIAL', 'unit' => '750ML', 'batch' => 'B26-09A', 'mfg_date' => '2026-09-12', 'bottles' => 12, 'status' => 'dispatched', 'date' => '2026-09-15'],
            ['case_no' => '0508011220150402', 'dispatch_id' => 'DSP-2627-0842', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'DISCOVERY ULTRA', 'unit' => '375ML', 'batch' => 'B26-09B', 'mfg_date' => '2026-09-13', 'bottles' => 24, 'status' => 'sent', 'date' => '2026-09-15'],
            ['case_no' => '0508011220150403', 'dispatch_id' => 'DSP-2627-0842', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'DISCOVERY ULTRA', 'unit' => '375ML', 'batch' => 'B26-09B', 'mfg_date' => '2026-09-13', 'bottles' => 24, 'status' => 'sent', 'date' => '2026-09-15'],
            ['case_no' => '0508011220150404', 'dispatch_id' => '-', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'PARTY SPECIAL DELUXE', 'unit' => '180ML', 'batch' => 'B26-09C', 'mfg_date' => '2026-09-14', 'bottles' => 48, 'status' => 'stock', 'date' => '2026-09-15'],
            ['case_no' => '0508011220150405', 'dispatch_id' => '-', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'PARTY SPECIAL DELUXE', 'unit' => '180ML', 'batch' => 'B26-09C', 'mfg_date' => '2026-09-14', 'bottles' => 48, 'status' => 'stock', 'date' => '2026-09-15'],
            ['case_no' => '0508011220150406', 'dispatch_id' => 'DSP-2627-0843', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'BESTO RARE RESERVE', 'unit' => '750ML', 'batch' => 'B26-08D', 'mfg_date' => '2026-09-10', 'bottles' => 12, 'status' => 'sent', 'date' => '2026-09-14'],
            ['case_no' => '0508011220150407', 'dispatch_id' => '-', 'fy' => '2026-2027', 'brand' => 'Whisky', 'label' => 'BESTO RARE RESERVE', 'unit' => '375ML', 'batch' => 'B26-09A', 'mfg_date' => '2026-09-15', 'bottles' => 24, 'status' => 'stock', 'date' => '2026-09-15'],
        ];
    }

    public function wastageLogs(): array
    {
        return [
            ['id' => 'WST-101', 'date' => '2026-09-15', 'roll_no' => 'HOLO-CG-26-884', 'series_from' => '99401201', 'series_to' => '99401218', 'qty' => 18, 'reason' => 'Applicator Jam / Roll Tear', 'line' => 'Line 02 (750ML)', 'operator' => 'R. Verma'],
            ['id' => 'WST-102', 'date' => '2026-09-15', 'roll_no' => 'HOLO-CG-26-885', 'series_from' => '99405510', 'series_to' => '99405516', 'qty' => 7, 'reason' => 'QR / Barcode Verification Reject', 'line' => 'Line 01 (375ML)', 'operator' => 'S. Patel'],
            ['id' => 'WST-103', 'date' => '2026-09-14', 'roll_no' => 'HOLO-CG-26-879', 'series_from' => '99398001', 'series_to' => '99398012', 'qty' => 12, 'reason' => 'Thermal Print Smudge', 'line' => 'Line 03 (180ML)', 'operator' => 'A. Thakur'],
        ];
    }

    public function printerQueue(): array
    {
        return [
            ['job_id' => 'PRT-401', 'barcode' => '0508011220150400', 'label' => 'PARTY SPECIAL 750ML', 'copies' => 1, 'size' => '5.00 x 2.00 in', 'status' => 'Printing'],
            ['job_id' => 'PRT-402', 'barcode' => '0508011220150401', 'label' => 'PARTY SPECIAL 750ML', 'copies' => 1, 'size' => '5.00 x 2.00 in', 'status' => 'Queued'],
            ['job_id' => 'PRT-403', 'barcode' => '0508011220150402', 'label' => 'DISCOVERY ULTRA 375ML', 'copies' => 2, 'size' => '5.00 x 2.00 in', 'status' => 'Queued'],
        ];
    }
}
