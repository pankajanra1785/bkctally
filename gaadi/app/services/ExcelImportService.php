<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Db.php';
require_once dirname(__DIR__) . '/helpers.php';
require_once dirname(__DIR__) . '/lib/SimpleXls.php';
require_once dirname(__DIR__) . '/lib/SimpleXlsx.php';

/**
 * Inventory Excel/CSV importer (CarDekho-style template).
 * Native .xls / .xlsx / .csv — no Python required.
 */
class ExcelImportService
{
    public static function headerMap(): array
    {
        return [
            'Start Date' => 'start_date',
            'End Date' => 'end_date',
            'ACR date & time' => 'acr_datetime',
            'Intimation Date' => 'intimation_date',
            'Bid Sheet Send Date' => 'bid_sheet_send_date',
            'Contact Person Email' => 'contact_person_email',
            'Contact Person Name' => 'contact_person_name',
            'Contact Person No' => 'contact_person_no',
            'ACR CC Email' => 'acr_cc_email',
            'Reg No' => 'reg_no',
            'ACR subject line' => 'acr_subject',
            'Engine No' => 'engine_no',
            'Chassis No' => 'chassis_no',
            'Claim No' => 'claim_no',
            'Seller ID' => 'seller_id',
            'Enable Vahan' => 'enable_vahan',
            'Auto Extend' => 'auto_extend',
            'Auto Extend Time Interval' => 'auto_extend_interval',
            'Auto Extend Time' => 'auto_extend_time',
            'Auto Extent Time Counter' => 'auto_extend_cycles',
            'Bid Limit' => 'bid_limit',
            'Seller Email' => 'seller_email',
            'Yard Name' => 'yard_name',
            'State' => 'state',
            'City' => 'city',
            'Zone' => 'zone',
            'CD Contact Person Name' => 'cd_contact_name',
            'CD Contact Person No' => 'cd_contact_no',
            'CD Contact Person Email' => 'cd_contact_email',
            'Other Manager' => 'other_manager',
            'BD Regional Head' => 'bd_regional_head',
            'Image Identifier' => 'image_identifier',
            'Yard Location' => 'yard_location',
            'Ageing' => 'ageing',
            'Reserve Price' => 'reserve_price',
            'Expected Price' => 'expected_price',
            'Vehicle Type' => 'vehicle_type',
            'Make' => 'make',
            'Model' => 'model',
            'Variant' => 'variant',
            'Specification' => 'specification',
            'Luxary Vehicle' => 'luxury_vehicle',
            'Shape' => 'shape',
            'Make Year' => 'make_year',
            'Make Month' => 'make_month',
            'Fuel Type' => 'fuel_type',
            'Color' => 'color',
            'Odometer' => 'odometer',
            'RC Available' => 'rc_available',
            'Ownership' => 'ownership',
            'Reg Date' => 'reg_date',
            'Reg Type' => 'reg_type',
            'Tax Validity Date' => 'tax_validity_date',
            'Tax Amount Pending' => 'tax_amount_pending',
            'Transmission' => 'transmission',
            'Permit Expiry Date' => 'permit_expiry_date',
            'Fitness Expiry Date' => 'fitness_expiry_date',
            'Flood Infected' => 'flood_infected',
            'Hypothecated' => 'hypothecated',
            'Bank Name' => 'bank_name',
            'IDV Value' => 'idv_value',
            'Taxi Type' => 'taxi_type',
            'Insured Name' => 'insured_name',
            'Surveyor Name' => 'surveyor_name',
            'Superdari Status' => 'superdari_status',
            'Theft Recovery' => 'theft_recovery',
            'Transit Vehicle' => 'transit_vehicle',
            'Owner Type' => 'owner_type',
            'Loan Paid Off' => 'loan_paid_off',
            'Vehicle Condition' => 'vehicle_condition',
            'Permit Type' => 'permit_type',
            'Summary' => 'summary',
            'Customer Name' => 'customer_name',
            'Customer Phone' => 'customer_phone',
            'Post Auction Manager' => 'post_auction_manager',
            'Increment Type' => 'increment_type',
            'Increment Amount' => 'increment_amount',
            'Acknowledgement Date' => 'acknowledgement_date',
            'Cardekho TL' => 'cardekho_tl',
            'Base Price' => 'base_price',
            'Pre Approved Price' => 'pre_approved_price',
            'Rc Fuel Endorsement' => 'rc_fuel_endorsement',
            'Repo Date' => 'repo_date',
            'VID' => 'public_vid',
            'Last RTO Reg Date' => 'last_rto_reg_date',
            'Last RTO Reg Location' => 'last_rto_reg_location',
            'Wheels' => 'wheels',
            'Tonnage' => 'tonnage',
            'Faremeter' => 'faremeter',
            'Emission gas' => 'emission_gas',
            'Power Steering' => 'power_steering',
            'Door Count' => 'door_count',
            'Climate Control' => 'climate_control',
            'Octroi Paid' => 'octroi_paid',
            'Odometer Tampered' => 'odometer_tampered',
            'CE Name' => 'ce_name',
            'No Claim Bonus' => 'no_claim_bonus',
            'No Claim Percent' => 'no_claim_percent',
            'Contact Person Type' => 'contact_person_type',
            'Refurbishment Cost' => 'refurbishment_cost',
            'Lot ID' => 'lot_id',
            'Loan Agreement No' => 'loan_agreement_no',
            'Bank NOC' => 'bank_noc',
            'Hypothecated Amount' => 'hypothecated_amount',
            'Price Index Price' => 'price_index_price',
            'Delivery Days' => 'delivery_days',
            'lifiting days after approval' => 'lifting_days_after_approval',
            'Payment Terms' => 'payment_terms',
            'Internal Remarks' => 'internal_remarks',
            'Listing Remarks' => 'listing_remarks',
            'Buyer Commission Amount' => 'buyer_commission_amount',
            'Buyer Source Commission Type' => 'buyer_source_commission_type',
            'Buyer Source Commission Amount' => 'buyer_source_commission_amount',
            'Repair Liability' => 'repair_liability',
            'Seller Fee' => 'seller_fee',
            'Seller Fee Remarks' => 'seller_fee_remarks',
            'Seller Commision Type' => 'seller_commission_type',
            'Seller Commission Amount' => 'seller_commission_amount',
            'Buyer Commision Type' => 'buyer_commission_type',
        ];
    }

    /** Columns shown in ADD INVENTORY preview table */
    public static function importantColumns(): array
    {
        return [
            'image_identifier' => 'Image Identifier',
            'reg_no' => 'Reg No',
            'make' => 'Make',
            'model' => 'Model',
            'variant' => 'Variant',
            'vehicle_type' => 'Vehicle Type',
            'zone' => 'Zone',
            'state' => 'State',
            'city' => 'City',
            'yard_name' => 'Yard',
            'start_date' => 'Start Date',
            'end_date' => 'End Date',
            'reserve_price' => 'Reserve',
            'base_price' => 'Base',
            'expected_price' => 'Expected',
            'increment_amount' => 'Increment',
            'bid_limit' => 'Bid Limit',
            'status' => 'Status',
        ];
    }

    public static function parseFile(string $path): array
    {
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($ext === 'csv' || $ext === 'txt') {
            return self::matrixToAssoc(self::readCsvMatrix($path));
        }

        $head = file_get_contents($path, false, null, 0, 200);
        if ($head !== false && (str_contains($head, '<?xml') || str_contains($head, 'Spreadsheet'))) {
            return self::matrixToAssoc(self::readSpreadsheetMlMatrix($path));
        }

        if ($ext === 'xlsx' || ($head !== false && str_starts_with($head, 'PK'))) {
            $xlsx = SimpleXlsx::parse($path);
            return self::matrixToAssoc($xlsx->rows());
        }

        if ($ext === 'xls') {
            try {
                $xls = SimpleXls::parse($path);
                return self::matrixToAssoc($xls->rows());
            } catch (RuntimeException $e) {
                if ($e->getMessage() === 'XML_SPREADSHEET') {
                    return self::matrixToAssoc(self::readSpreadsheetMlMatrix($path));
                }
                throw new RuntimeException('Could not read Excel file: ' . $e->getMessage());
            }
        }

        throw new RuntimeException('Unsupported file type. Upload .xls, .xlsx or .csv inventory template.');
    }

    private static function readCsvMatrix(string $path): array
    {
        $fh = fopen($path, 'r');
        if (!$fh) {
            throw new RuntimeException('Cannot open CSV file.');
        }
        $rows = [];
        while (($row = fgetcsv($fh)) !== false) {
            $rows[] = $row;
        }
        fclose($fh);
        return $rows;
    }

    private static function readSpreadsheetMlMatrix(string $path): array
    {
        $xml = @simplexml_load_file($path);
        if (!$xml) {
            throw new RuntimeException('Invalid SpreadsheetML file.');
        }
        $xml->registerXPathNamespace('ss', 'urn:schemas-microsoft-com:office:spreadsheet');
        $sheetRows = $xml->xpath('//ss:Worksheet[1]//ss:Row') ?: [];
        $matrix = [];
        foreach ($sheetRows as $row) {
            $cells = [];
            $col = 0;
            foreach ($row->Cell as $cell) {
                $attrs = $cell->attributes('urn:schemas-microsoft-com:office:spreadsheet');
                if (isset($attrs['Index'])) {
                    $col = (int) $attrs['Index'] - 1;
                }
                while (count($cells) < $col) {
                    $cells[] = '';
                }
                $cells[] = (string) ($cell->Data ?? '');
                $col++;
            }
            $matrix[] = $cells;
        }
        return $matrix;
    }

    public static function matrixToAssoc(array $rows): array
    {
        if (count($rows) < 2) {
            throw new RuntimeException('Excel file has no data rows.');
        }
        $headerIdx = 0;
        foreach ($rows as $i => $row) {
            $joined = implode('|', array_map(static fn($v) => is_scalar($v) ? (string) $v : '', $row));
            if (stripos($joined, 'Start Date') !== false && stripos($joined, 'Reg No') !== false) {
                $headerIdx = $i;
                break;
            }
            if (stripos($joined, 'Reg No') !== false && stripos($joined, 'Make') !== false) {
                $headerIdx = $i;
            }
        }
        $headers = $rows[$headerIdx];
        $hasReg = false;
        foreach ($headers as $h) {
            if (strcasecmp(trim((string) $h), 'Reg No') === 0) {
                $hasReg = true;
                break;
            }
        }
        if (!$hasReg) {
            throw new RuntimeException('Header row not found. Expected columns like "Start Date" and "Reg No".');
        }

        $out = [];
        for ($i = $headerIdx + 1; $i < count($rows); $i++) {
            $assoc = [];
            $empty = true;
            foreach ($headers as $ci => $h) {
                $h = trim((string) $h);
                if ($h === '') {
                    continue;
                }
                $val = $rows[$i][$ci] ?? '';
                if (is_string($val)) {
                    $val = trim($val);
                }
                if ($val !== '' && $val !== null) {
                    $empty = false;
                }
                $assoc[$h] = $val;
            }
            if ($empty) {
                continue;
            }
            $out[] = $assoc;
        }
        if (!$out) {
            throw new RuntimeException('No vehicle rows found under the header row.');
        }
        return $out;
    }

    public static function excelSerialToDateTime($val, bool $dateOnly = false): ?string
    {
        if ($val === null || $val === '') {
            return null;
        }
        if (is_numeric($val) && (float) $val > 20000) {
            $unix = (int) round(((float) $val - 25569) * 86400);
            return date($dateOnly ? 'Y-m-d' : 'Y-m-d H:i:s', $unix);
        }
        return parse_dt(is_string($val) ? $val : (string) $val);
    }

    public static function rowToVehicle(array $row, ?int $auctionId, int $adminId): array
    {
        $map = self::headerMap();
        $data = [
            'auction_id' => $auctionId,
            'created_by' => $adminId,
            'status' => 'draft',
            'public_vid' => random_vid(),
        ];
        $yesNo = ['enable_vahan', 'auto_extend'];
        $dateTimeCols = [
            'start_date', 'end_date', 'acr_datetime', 'intimation_date', 'bid_sheet_send_date', 'acknowledgement_date',
        ];
        $dateOnlyCols = [
            'reg_date', 'tax_validity_date', 'permit_expiry_date', 'fitness_expiry_date',
            'repo_date', 'last_rto_reg_date', 'parking_entry_date',
        ];

        foreach ($map as $header => $col) {
            if (!array_key_exists($header, $row)) {
                continue;
            }
            $raw = $row[$header];
            if ($raw === null || $raw === '') {
                continue;
            }
            if (in_array($col, $yesNo, true)) {
                $val = strtolower(trim((string) $raw));
                $data[$col] = in_array($val, ['y', 'yes', '1', 'true'], true) ? 1 : 0;
                continue;
            }
            if (in_array($col, $dateTimeCols, true)) {
                $data[$col] = self::excelSerialToDateTime($raw, false);
                continue;
            }
            if (in_array($col, $dateOnlyCols, true)) {
                $data[$col] = self::excelSerialToDateTime($raw, true);
                continue;
            }
            if ($col === 'seller_id' && is_numeric($raw)) {
                $data[$col] = (int) $raw;
                continue;
            }
            if ($col === 'public_vid') {
                $v = trim((string) $raw);
                if ($v !== '' && $v !== '0') {
                    $data[$col] = $v;
                }
                continue;
            }
            $data[$col] = is_scalar($raw) ? trim((string) $raw) : '';
        }
        if (empty($data['public_vid'])) {
            $data['public_vid'] = random_vid();
        }
        if (empty($data['image_identifier']) && !empty($data['reg_no'])) {
            $data['image_identifier'] = $data['reg_no'];
        }
        return $data;
    }

    public static function import(array $rows, ?int $auctionId, int $adminId): array
    {
        $ok = 0;
        $updated = 0;
        $errors = [];
        $vehicleIds = [];
        foreach ($rows as $i => $row) {
            try {
                $data = self::rowToVehicle($row, $auctionId, $adminId);
                if (empty($data['reg_no']) && empty($data['make']) && empty($data['image_identifier'])) {
                    continue;
                }
                $existing = null;
                if ($auctionId && !empty($data['reg_no'])) {
                    $existing = Db::fetch(
                        'SELECT id FROM vehicles WHERE auction_id = ? AND reg_no = ? LIMIT 1',
                        [$auctionId, $data['reg_no']]
                    );
                }
                if (!$existing && $auctionId && !empty($data['image_identifier'])) {
                    $existing = Db::fetch(
                        'SELECT id FROM vehicles WHERE auction_id = ? AND image_identifier = ? LIMIT 1',
                        [$auctionId, $data['image_identifier']]
                    );
                }
                if (!$existing && !empty($data['reg_no'])) {
                    $existing = Db::fetch('SELECT id FROM vehicles WHERE reg_no = ? LIMIT 1', [$data['reg_no']]);
                }

                if ($existing) {
                    $id = (int) $existing['id'];
                    unset($data['public_vid'], $data['created_by']);
                    $data['updated_by'] = $adminId;
                    if ($auctionId) {
                        $data['auction_id'] = $auctionId;
                    }
                    Db::update('vehicles', $data, 'id = :id', ['id' => $id]);
                    $updated++;
                } else {
                    $id = Db::insert('vehicles', $data);
                    $stats = Db::fetch('SELECT vehicle_id FROM auction_vehicle_stats WHERE vehicle_id = ?', [$id]);
                    if (!$stats) {
                        Db::insert('auction_vehicle_stats', ['vehicle_id' => $id]);
                    }
                    $ok++;
                }
                $vehicleIds[] = $id;
            } catch (Throwable $e) {
                $errors[] = 'Row ' . ($i + 1) . ': ' . $e->getMessage();
            }
        }
        return [
            'imported' => $ok,
            'updated' => $updated,
            'errors' => $errors,
            'vehicle_ids' => $vehicleIds,
            'total' => $ok + $updated,
        ];
    }

    public static function ensureInventoryUploadsTable(): void
    {
        Db::conn()->exec(
            "CREATE TABLE IF NOT EXISTS inventory_uploads (
              id INT AUTO_INCREMENT PRIMARY KEY,
              auction_id INT NULL,
              original_name VARCHAR(255) NOT NULL,
              file_path VARCHAR(255) NOT NULL,
              row_count INT DEFAULT 0,
              created_by INT NULL,
              created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
              KEY idx_iu_auction (auction_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"
        );
    }
}
