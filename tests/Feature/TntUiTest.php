<?php

namespace Tests\Feature;

use App\Services\ExciseApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TntUiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $mock = $this->partialMock(ExciseApiService::class, function ($m) {
            $m->shouldReceive('getMasterData')->andReturn([
                'ok' => true,
                'rows' => [
                    [
                        'supplier_id' => 7, 'supplier_name' => 'Test Supplier', 'supplier_reg_no' => '107',
                        'brand_id' => 1, 'brand_name' => 'Masala', 'label_id' => 28, 'label_name' => 'TEST MASALA',
                        'label_code' => '28', 'unit_id' => 1, 'unit_name' => '750ML', 'unit_order' => 2,
                        'no_of_bottles' => 12, 'financial_year' => '2026-2027', 'is_active' => true,
                    ],
                ],
                'message' => 'Synced 1 master record(s)',
            ]);
        });

        $this->seed();
    }

    public function test_all_tnt_screens_render_successfully(): void
    {
        $routes = [
            '/' => 'Track &amp; Trace Operations Center',
            '/dispatch' => 'Dispatch Details',
            '/cases' => 'Find Case',
            '/masters' => 'Import Masters',
            '/reports/dispatch' => 'Dispatch Report',
            '/reports/wastage' => 'Hologram Wastage Report',
            '/settings' => 'About &amp; Settings',
        ];

        foreach ($routes as $uri => $expectedText) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertSee($expectedText, false);
            $response->assertSee('WAVES SPIRITS', false);
        }
    }

    public function test_cases_filter_by_status_works(): void
    {
        $plantPrefix = str_pad((string) config('services.excise.plant_id', 7), 4, '0', STR_PAD_LEFT);
        $response = $this->get('/cases?status=stock');
        $response->assertStatus(200);
        $response->assertSee($plantPrefix.'150926000005');
        $response->assertSee('Not Dispatched');
        $response->assertSee('2</span> / 6 cases', false);
    }

    public function test_csv_and_xml_exports_return_valid_downloads(): void
    {
        $csv = $this->get('/export/cases/csv');
        $csv->assertStatus(200);
        $csv->assertHeader('content-type', 'text/csv; charset=utf-8');

        $xml = $this->get('/dispatch/xml?dispatch_id=1001');
        $xml->assertStatus(200);
        $xml->assertHeader('content-type', 'application/xml; charset=UTF-8');
        $xml->assertSee('<Company>WAVES SPIRITS</Company>', false);

        $json = $this->get('/export/cases/json');
        $json->assertStatus(200);
        $json->assertHeader('content-type', 'application/json; charset=UTF-8');

        $apiMasters = $this->getJson('/api/v1/masters');
        $apiMasters->assertStatus(200)->assertJson(['ok' => true]);

        $apiExport = $this->getJson('/api/v1/export/cases');
        $apiExport->assertStatus(200)->assertJson(['type' => 'cases']);
    }

    public function test_excise_barcode_and_hologram_patterns_match_spec(): void
    {
        $api = app(ExciseApiService::class);

        $this->assertSame('0007150926000001', $api->formatCaseSerial(7, '2026-09-15', 1));
        $this->assertSame('ML0123533963', $api->formatHologramNo('Masala', 123533963));
        $this->assertSame('PL0184641936', $api->formatHologramNo('Plain', 184641936));
        $this->assertSame(
            'd565faaf2fc729c3e8f938898ed1e80ee47cb99d8443ca52a19f6e0c4afda7ea37c246a526f62af9befb7d7876f3652106d2841cc841b7a7557ef9dbcc895f25',
            $api->passwordHash()
        );
    }
}
