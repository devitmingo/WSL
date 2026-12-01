<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use SimpleXMLElement;
use SoapClient;
use Throwable;

class ExciseApiService
{
    public function passwordHash(): string
    {
        return hash('sha512', (string) config('services.excise.password'));
    }

    public function getMasterData(int $supplierId, string $financialYear): array
    {
        try {
            $client = $this->client();
            $response = $client->GetMasterData([
                'SupplierId' => $supplierId,
                'FinancialYear' => $financialYear,
                'LoginName' => config('services.excise.username'),
                'Password' => $this->passwordHash(),
            ]);

            $rawXml = $response->GetMasterDataResult->any ?? '';

            return $this->parseMasterDiffgram($rawXml, $supplierId, $financialYear);
        } catch (Throwable $e) {
            Log::error('Excise API GetMasterData failed', [
                'supplier_id' => $supplierId,
                'fy' => $financialYear,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'rows' => [],
                'message' => 'Unable to reach CG Excise Master API. Please verify network/VPN connectivity and try again.',
                'raw_xml' => '',
            ];
        }
    }

    public function getDispatch(int $dispatchId, string $dispatchDate, string $financialYear): array
    {
        try {
            $client = $this->client();
            $response = $client->GetDispatch([
                'DispacthID' => $dispatchId,
                'DispatchDate' => $dispatchDate,
                'FinancialYear' => $financialYear,
                'LoginName' => config('services.excise.username'),
                'Password' => $this->passwordHash(),
            ]);

            $rawXml = $response->GetDispatchResult->any ?? '';

            return $this->parseDispatchDiffgram($rawXml, $dispatchId, $dispatchDate, $financialYear);
        } catch (Throwable $e) {
            Log::error('Excise API GetDispatch failed', [
                'dispatch_id' => $dispatchId,
                'fy' => $financialYear,
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'rows' => [],
                'message' => 'Unable to fetch dispatch from CG Excise API. Please try again later.',
                'raw_xml' => '',
            ];
        }
    }

    public function putDispatchNote(string $datasetXml): array
    {
        try {
            $client = $this->client();
            $response = $client->PutDispatchNote([
                'PutDispatchDetail_DataSet' => ['any' => $datasetXml],
                'loginname' => config('services.excise.username'),
                'Password' => $this->passwordHash(),
            ]);

            return [
                'ok' => true,
                'message' => strip_tags((string) ($response->PutDispatchNoteResult ?? 'Submitted')),
            ];
        } catch (Throwable $e) {
            Log::error('Excise API PutDispatchNote failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'message' => 'Unable to transmit dispatch to CG Excise API. Please try again later.',
            ];
        }
    }

    /**
     * 16-digit Case Serial: XXXX (Plant ID) + DDMMYY + XXXXXX (Daily Serial).
     */
    public function formatCaseSerial(int $plantId, string $dateYmd, int $serial): string
    {
        $plant = str_pad((string) $plantId, 4, '0', STR_PAD_LEFT);
        $dmy = date('dmy', strtotime($dateYmd));
        $seq = str_pad((string) $serial, 6, '0', STR_PAD_LEFT);

        return $plant.$dmy.$seq;
    }

    /**
     * 12-char Hologram No: ML (Masala) or PL (Plain) + 10-digit numeric.
     */
    public function formatHologramNo(string $brandName, int $numericPart): string
    {
        $prefix = str_contains(strtolower($brandName), 'plain') ? 'PL' : 'ML';

        return $prefix.str_pad((string) $numericPart, 10, '0', STR_PAD_LEFT);
    }

    protected function client(): SoapClient
    {
        return new SoapClient(config('services.excise.wsdl'), [
            'location' => config('services.excise.endpoint'),
            'trace' => false,
            'exceptions' => true,
            'connection_timeout' => 15,
            'cache_wsdl' => WSDL_CACHE_NONE,
        ]);
    }

    protected function loadSafeXml(string $rawXml): ?SimpleXMLElement
    {
        if (trim($rawXml) === '') {
            return null;
        }

        // Prevent XXE / external entity network access
        $xml = @simplexml_load_string(
            $rawXml,
            SimpleXMLElement::class,
            LIBXML_NONET | LIBXML_NOCDATA | LIBXML_NOBLANKS
        );

        return $xml instanceof SimpleXMLElement ? $xml : null;
    }

    protected function parseMasterDiffgram(string $rawXml, int $supplierId, string $financialYear): array
    {
        $xml = $this->loadSafeXml($rawXml);
        if (! $xml instanceof SimpleXMLElement) {
            return ['ok' => false, 'rows' => [], 'message' => 'Invalid or empty XML received from Excise API', 'raw_xml' => ''];
        }

        $messages = $xml->xpath('//*[local-name()="Message"]');
        if (! empty($messages)) {
            return [
                'ok' => false,
                'rows' => [],
                'message' => strip_tags((string) $messages[0]),
                'raw_xml' => '',
            ];
        }

        $nodes = $xml->xpath('//*[local-name()="MasterData"]/*[local-name()="MasterData"]') ?: [];
        $rows = [];
        foreach ($nodes as $node) {
            $rows[] = [
                'supplier_id' => (int) ($node->SupplierId ?? $supplierId),
                'supplier_name' => (string) ($node->SupplierName ?? 'Test Supplier'),
                'supplier_reg_no' => (string) ($node->SupplierRegistrationNo ?? '107'),
                'brand_id' => isset($node->BrandId) ? (int) $node->BrandId : null,
                'brand_name' => (string) ($node->BrandName ?? 'Masala'),
                'label_id' => isset($node->LabelId) ? (int) $node->LabelId : null,
                'label_name' => (string) ($node->LabelName ?? ''),
                'label_code' => (string) ($node->LabelCode ?? ''),
                'unit_id' => isset($node->UnitId) ? (int) $node->UnitId : null,
                'unit_name' => (string) ($node->UnitName ?? '750ML'),
                'unit_order' => (int) ($node->UnitOrder ?? 1),
                'no_of_bottles' => (int) ($node->NoOfBottles ?? $node->BottlePerCase ?? 12),
                'financial_year' => (string) ($node->FinancialYear ?? $financialYear),
                'is_active' => true,
            ];
        }

        return [
            'ok' => count($rows) > 0,
            'rows' => $rows,
            'message' => count($rows) > 0
                ? 'Synced '.count($rows).' master record(s) from Excise CL API.'
                : 'No master records returned.',
            'raw_xml' => $rawXml,
        ];
    }

    protected function parseDispatchDiffgram(string $rawXml, int $dispatchId, string $dispatchDate, string $financialYear): array
    {
        $xml = $this->loadSafeXml($rawXml);
        if (! $xml instanceof SimpleXMLElement) {
            return ['ok' => false, 'rows' => [], 'message' => 'Invalid or empty XML received from Excise API', 'raw_xml' => ''];
        }

        $messages = $xml->xpath('//*[local-name()="Message"]');
        if (! empty($messages)) {
            return [
                'ok' => false,
                'rows' => [],
                'message' => strip_tags((string) $messages[0]),
                'raw_xml' => '',
            ];
        }

        $nodes = $xml->xpath('//*[local-name()="DispatchDetail" or local-name()="Table"]') ?: [];
        $rows = [];
        foreach ($nodes as $node) {
            $parsedDate = strtotime((string) ($node->DispatchDate ?? $dispatchDate));
            $rows[] = [
                'dispatch_id' => (string) ($node->DispatchId ?? $node->DispacthID ?? $dispatchId),
                'dispatch_date' => date('Y-m-d', $parsedDate ?: time()),
                'detail_id' => (string) ($node->DetailID ?? $node->DetailId ?? 'DTL-'.$dispatchId),
                'permit_no' => (string) ($node->PermitNo ?? 'CG/CL/'.$dispatchId),
                'depot' => (string) ($node->DepotName ?? $node->UnitName ?? 'CG CL Excise Depot'),
                'brand_name' => (string) ($node->BrandName ?? 'Masala'),
                'label_name' => (string) ($node->LabelName ?? 'TEST MASALA'),
                'unit_name' => (string) ($node->UnitName ?? '750ML'),
                'financial_year' => (string) ($node->FinancialYear ?? $financialYear),
                'dispatch_qty' => (int) ($node->DispatchQty ?? $node->Qty ?? 0),
                'raw_payload' => $rawXml,
            ];
        }

        return [
            'ok' => count($rows) > 0,
            'rows' => $rows,
            'message' => count($rows) > 0
                ? 'Imported '.count($rows).' dispatch record(s) from Excise CL API.'
                : 'No dispatch records found for ID '.$dispatchId,
            'raw_xml' => $rawXml,
        ];
    }
}
