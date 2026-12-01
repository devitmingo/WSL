<?php

namespace Database\Seeders;

use App\Models\Dispatch;
use App\Models\MasterItem;
use App\Models\PrinterJob;
use App\Models\TntCase;
use App\Models\WastageLog;
use App\Services\ExciseApiService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $api = app(ExciseApiService::class);
        $plantId = (int) config('services.excise.plant_id', 7);
        $fy = (string) config('services.excise.financial_year', '2026-2027');

        // 1. Sync Master Data from live Excise CL WSDL API (with offline fallback)
        $apiResult = $api->getMasterData($plantId, $fy);
        $masterRows = $apiResult['ok'] ? $apiResult['rows'] : [
            ['supplier_id' => 7, 'supplier_name' => 'Test Supplier', 'supplier_reg_no' => '107', 'brand_id' => 1, 'brand_name' => 'Masala', 'label_id' => 28, 'label_name' => 'TEST MASALA', 'label_code' => '28', 'unit_id' => 1, 'unit_name' => '750ML', 'unit_order' => 2, 'no_of_bottles' => 12, 'financial_year' => $fy, 'is_active' => true],
            ['supplier_id' => 7, 'supplier_name' => 'Test Supplier', 'supplier_reg_no' => '107', 'brand_id' => 2, 'brand_name' => 'Plain', 'label_id' => 29, 'label_name' => 'TEST PLAIN', 'label_code' => '29', 'unit_id' => 2, 'unit_name' => '375ML', 'unit_order' => 6, 'no_of_bottles' => 24, 'financial_year' => $fy, 'is_active' => true],
        ];

        foreach ($masterRows as $row) {
            MasterItem::updateOrCreate(
                [
                    'supplier_id' => $row['supplier_id'],
                    'label_name' => $row['label_name'],
                    'unit_name' => $row['unit_name'],
                    'financial_year' => $row['financial_year'],
                ],
                $row
            );
        }

        // 2. Seed Dispatches
        $dispatches = [
            ['dispatch_id' => '1001', 'dispatch_date' => '2026-09-15', 'detail_id' => 'DTL-7001', 'permit_no' => 'CG/CL/2026/7001', 'depot' => 'Raipur CL Excise Depot', 'brand_name' => 'Masala', 'label_name' => 'TEST MASALA', 'unit_name' => '750ML', 'financial_year' => $fy, 'dispatch_qty' => 120, 'scanned_qty' => 120, 'status' => 'Verified', 'transmission' => 'Pending Web/XML'],
            ['dispatch_id' => '1002', 'dispatch_date' => '2026-09-15', 'detail_id' => 'DTL-7002', 'permit_no' => 'CG/CL/2026/7002', 'depot' => 'Bilaspur CL Warehouse', 'brand_name' => 'Plain', 'label_name' => 'TEST PLAIN', 'unit_name' => '375ML', 'financial_year' => $fy, 'dispatch_qty' => 180, 'scanned_qty' => 180, 'status' => 'Sent (Web)', 'transmission' => 'Acknowledged #CL8841'],
            ['dispatch_id' => '1003', 'dispatch_date' => '2026-09-14', 'detail_id' => 'DTL-7003', 'permit_no' => 'CG/CL/2026/7003', 'depot' => 'Durg CL Excise Depot', 'brand_name' => 'Masala', 'label_name' => 'TEST MASALA', 'unit_name' => '180ML', 'financial_year' => $fy, 'dispatch_qty' => 240, 'scanned_qty' => 240, 'status' => 'Sent (XML)', 'transmission' => 'XML Exported'],
        ];

        foreach ($dispatches as $d) {
            Dispatch::updateOrCreate(['dispatch_id' => $d['dispatch_id']], $d);
        }

        // 3. Seed Cases following exact CL API Barcode Pattern (16-digit Case Serial + 12-char ML/PL Hologram)
        $cases = [
            ['case_no' => $api->formatCaseSerial($plantId, '2026-09-15', 1), 'hologram_no' => 'ML0123533963', 'dispatch_id' => '1001', 'financial_year' => $fy, 'brand_name' => 'Masala', 'label_name' => 'TEST MASALA', 'unit_name' => '750ML', 'batch_no' => 'CL26-09A', 'mfg_date' => '2026-09-12', 'bottles' => 12, 'status' => 'dispatched', 'case_date' => '2026-09-15'],
            ['case_no' => $api->formatCaseSerial($plantId, '2026-09-15', 2), 'hologram_no' => 'ML0123533964', 'dispatch_id' => '1001', 'financial_year' => $fy, 'brand_name' => 'Masala', 'label_name' => 'TEST MASALA', 'unit_name' => '750ML', 'batch_no' => 'CL26-09A', 'mfg_date' => '2026-09-12', 'bottles' => 12, 'status' => 'dispatched', 'case_date' => '2026-09-15'],
            ['case_no' => $api->formatCaseSerial($plantId, '2026-09-15', 3), 'hologram_no' => 'PL0184641936', 'dispatch_id' => '1002', 'financial_year' => $fy, 'brand_name' => 'Plain', 'label_name' => 'TEST PLAIN', 'unit_name' => '375ML', 'batch_no' => 'CL26-09B', 'mfg_date' => '2026-09-13', 'bottles' => 24, 'status' => 'sent', 'case_date' => '2026-09-15'],
            ['case_no' => $api->formatCaseSerial($plantId, '2026-09-15', 4), 'hologram_no' => 'PL0184641937', 'dispatch_id' => '1002', 'financial_year' => $fy, 'brand_name' => 'Plain', 'label_name' => 'TEST PLAIN', 'unit_name' => '375ML', 'batch_no' => 'CL26-09B', 'mfg_date' => '2026-09-13', 'bottles' => 24, 'status' => 'sent', 'case_date' => '2026-09-15'],
            ['case_no' => $api->formatCaseSerial($plantId, '2026-09-15', 5), 'hologram_no' => 'ML0123533980', 'dispatch_id' => null, 'financial_year' => $fy, 'brand_name' => 'Masala', 'label_name' => 'TEST MASALA', 'unit_name' => '180ML', 'batch_no' => 'CL26-09C', 'mfg_date' => '2026-09-14', 'bottles' => 48, 'status' => 'stock', 'case_date' => '2026-09-15'],
            ['case_no' => $api->formatCaseSerial($plantId, '2026-09-15', 6), 'hologram_no' => 'PL0184641950', 'dispatch_id' => null, 'financial_year' => $fy, 'brand_name' => 'Plain', 'label_name' => 'TEST PLAIN', 'unit_name' => '750ML', 'batch_no' => 'CL26-09C', 'mfg_date' => '2026-09-15', 'bottles' => 12, 'status' => 'stock', 'case_date' => '2026-09-15'],
        ];

        foreach ($cases as $c) {
            TntCase::updateOrCreate(['case_no' => $c['case_no']], $c);
        }

        // 4. Seed Wastage Logs
        $wastages = [
            ['log_code' => 'WST-101', 'wastage_date' => '2026-09-15', 'roll_no' => 'ML-ROLL-26-884', 'series_from' => 'ML0123533901', 'series_to' => 'ML0123533915', 'qty' => 15, 'reason' => 'Applicator Jam / Roll Tear', 'production_line' => 'Line 01 (Masala 750ML)', 'operator_name' => 'R. Verma'],
            ['log_code' => 'WST-102', 'wastage_date' => '2026-09-15', 'roll_no' => 'PL-ROLL-26-885', 'series_from' => 'PL0184641901', 'series_to' => 'PL0184641908', 'qty' => 8, 'reason' => 'Barcode Scanner Reject', 'production_line' => 'Line 02 (Plain 375ML)', 'operator_name' => 'S. Patel'],
        ];

        foreach ($wastages as $w) {
            WastageLog::updateOrCreate(['log_code' => $w['log_code']], $w);
        }

        // 5. Seed Printer Queue
        $jobs = [
            ['job_code' => 'PRT-401', 'barcode_text' => $api->formatCaseSerial($plantId, '2026-09-15', 1), 'label_title' => 'TEST MASALA 750ML', 'copies' => 1, 'page_size' => '5.00 x 2.00 in', 'status' => 'Printing'],
            ['job_code' => 'PRT-402', 'barcode_text' => $api->formatCaseSerial($plantId, '2026-09-15', 3), 'label_title' => 'TEST PLAIN 375ML', 'copies' => 2, 'page_size' => '5.00 x 2.00 in', 'status' => 'Queued'],
        ];

        foreach ($jobs as $j) {
            PrinterJob::updateOrCreate(['job_code' => $j['job_code']], $j);
        }
    }
}
