<?php

namespace Tests\Feature;

use App\Models\Dispatch;
use App\Models\TntCase;
use App\Services\ExciseApiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->partialMock(ExciseApiService::class, function ($m) {
            $m->shouldReceive('getMasterData')->andReturn(['ok' => false, 'rows' => [], 'message' => 'Offline']);
        });

        $this->seed();
    }

    public function test_security_headers_are_applied_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertHeader('X-Frame-Options', 'DENY');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $this->assertStringContainsString("frame-ancestors 'none'", (string) $response->headers->get('Content-Security-Policy'));
    }

    public function test_input_validation_blocks_malformed_dispatch_and_master_requests(): void
    {
        $this->post('/dispatch/import', [
            'financial_year' => 'bad-fy',
            'dispatch_id' => 'not-an-int',
            'dispatch_date' => '15-09-2026',
        ])->assertSessionHasErrors(['financial_year', 'dispatch_id', 'dispatch_date']);

        $this->post('/masters/sync', [
            'plant_id' => -5,
            'fy' => '../../etc/passwd',
        ])->assertSessionHasErrors(['plant_id', 'fy']);
    }

    public function test_csv_formula_injection_is_neutralized(): void
    {
        TntCase::create([
            'case_no' => '0007150926999999',
            'hologram_no' => 'ML0000000001',
            'dispatch_id' => '1001',
            'financial_year' => '2026-2027',
            'brand_name' => 'Masala',
            'label_name' => '=CMD|calc',
            'unit_name' => '750ML',
            'batch_no' => '+SUM(1,2)',
            'mfg_date' => '2026-09-15',
            'bottles' => 12,
            'status' => 'stock',
            'case_date' => '2026-09-15',
        ]);

        $response = $this->get('/export/cases/csv');
        $response->assertStatus(200);
        $content = $response->streamedContent();

        $this->assertStringContainsString("'=CMD|calc", $content);
        $this->assertStringContainsString("'+SUM(1,2)", $content);
    }

    public function test_xml_export_escapes_special_characters_against_xml_injection(): void
    {
        Dispatch::create([
            'dispatch_id' => '9999',
            'dispatch_date' => '2026-09-15',
            'detail_id' => 'DTL-9999',
            'permit_no' => 'CG/CL/9999',
            'depot' => 'Raipur <Depot> & "Test"',
            'brand_name' => 'Masala',
            'label_name' => 'TEST MASALA',
            'unit_name' => '750ML',
            'financial_year' => '2026-2027',
            'dispatch_qty' => 10,
            'scanned_qty' => 10,
            'status' => 'Verified',
            'transmission' => 'Pending',
        ]);

        $response = $this->get('/dispatch/xml?dispatch_id=9999');
        $response->assertStatus(200);
        $response->assertSee('&lt;Depot&gt; &amp;', false);
    }

    public function test_invalid_export_route_is_rejected(): void
    {
        $this->get('/export/users/csv')->assertStatus(404);
    }
}
