<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Db.php';
require_once dirname(__DIR__) . '/helpers.php';

class PostAuctionService
{
    /** CarDekho-style pipeline statuses */
    public static function statuses(): array
    {
        return [
            'all' => 'All Vehicles',
            'no_bids' => 'No Bids',
            'qc_pending' => 'QC Pending',
            'qc_done' => 'QC Done',
            'approval_pending' => 'Approval Pending',
            'bid_approved' => 'Bid Approved',
            'payment_detail_shared' => 'Payment Detail Shared',
            'vehicle_payment_paid' => 'Vehicle Payment Paid',
            'vehicle_delivered' => 'Vehicle Delivered',
            'qc_hold' => 'QC Hold',
            'bid_rejected' => 'Bid Rejected',
            'payment_received' => 'Payment Received',
        ];
    }

    public static function ensureSchema(): void
    {
        $pdo = Db::conn();
        $cols = $pdo->query("SHOW COLUMNS FROM vehicles LIKE 'post_status'")->fetch();
        if (!$cols) {
            try {
                $pdo->exec("ALTER TABLE vehicles ADD COLUMN post_status VARCHAR(50) NULL DEFAULT NULL AFTER qc_status");
            } catch (Throwable $e) {
                $pdo->exec("ALTER TABLE vehicles ADD COLUMN post_status VARCHAR(50) NULL DEFAULT NULL");
            }
            try {
                $pdo->exec("ALTER TABLE vehicles ADD INDEX idx_veh_post_status (post_status)");
            } catch (Throwable $e) {
                // index may already exist
            }
        }

        $pdo->exec("CREATE TABLE IF NOT EXISTS post_auction_actions (
          id INT AUTO_INCREMENT PRIMARY KEY,
          vehicle_id INT NOT NULL,
          qc_status VARCHAR(20) DEFAULT 'QC Done',
          action_type VARCHAR(50) DEFAULT 'Schedule ACR',
          highest_bid DECIMAL(15,2) NULL,
          final_bid DECIMAL(15,2) NULL,
          final_bidder_id INT NULL,
          adjustment_percent DECIMAL(8,2) DEFAULT 0,
          calculated_amount DECIMAL(15,2) NULL,
          transaction_fee DECIMAL(15,2) NULL,
          action_date DATE NULL,
          approved_date DATE NULL,
          approved_by VARCHAR(150) NULL,
          template_name VARCHAR(100) DEFAULT 'Normal Quote',
          acr_scheduled_at DATETIME NULL,
          email_to TEXT NULL,
          email_cc TEXT NULL,
          email_subject VARCHAR(255) NULL,
          seller_comments TEXT NULL,
          internal_comments TEXT NULL,
          mail_status VARCHAR(50) DEFAULT 'pending',
          published TINYINT(1) DEFAULT 0,
          created_by INT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          KEY idx_paa_veh (vehicle_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS quotes (
          id INT AUTO_INCREMENT PRIMARY KEY,
          vehicle_id INT NOT NULL,
          post_action_id INT NULL,
          template_name VARCHAR(100) DEFAULT 'Normal Quote',
          winning_bid DECIMAL(15,2) NULL,
          runner1_bid DECIMAL(15,2) NULL,
          runner2_bid DECIMAL(15,2) NULL,
          quote_validity VARCHAR(50) DEFAULT '90 Days',
          rc_book_status VARCHAR(100) NULL,
          html_content LONGTEXT NULL,
          created_by INT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          KEY idx_quote_veh (vehicle_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS followups (
          id INT AUTO_INCREMENT PRIMARY KEY,
          vehicle_id INT NOT NULL,
          note TEXT NOT NULL,
          created_by INT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          KEY idx_fu_veh (vehicle_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public static function setStatus(int $vehicleId, string $status, array $extra = []): void
    {
        $data = array_merge(['post_status' => $status], $extra);
        if ($status === 'qc_hold') {
            $data['qc_status'] = 'QC Hold';
            $data['status'] = 'hold';
        } elseif ($status === 'qc_done') {
            $data['qc_status'] = 'QC Done';
        } elseif ($status === 'qc_pending') {
            $data['qc_status'] = 'QC Pending';
        } elseif ($status === 'vehicle_delivered' || $status === 'payment_received') {
            $data['status'] = 'sold';
        } elseif ($status === 'bid_rejected') {
            $data['status'] = 'ended';
        }
        Db::update('vehicles', $data, 'id = :id', ['id' => $vehicleId]);
    }

    public static function syncEndedVehicle(int $vehicleId): void
    {
        self::ensureSchema();
        require_once __DIR__ . '/BidService.php';
        BidService::refreshStats($vehicleId);
        $v = Db::fetch('SELECT v.*, st.bid_count FROM vehicles v LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id WHERE v.id = ?', [$vehicleId]);
        if (!$v) {
            return;
        }
        if (!empty($v['post_status'])) {
            return; // already in pipeline
        }
        $bids = (int) ($v['bid_count'] ?? 0);
        if ($bids <= 0) {
            self::setStatus($vehicleId, 'no_bids');
        } else {
            self::setStatus($vehicleId, 'qc_pending');
        }
    }

    public static function baseWhere(array $filters): array
    {
        $where = ["(v.status IN ('ended','sold','hold') OR v.post_status IS NOT NULL OR (v.status = 'live' AND v.end_date IS NOT NULL AND v.end_date < NOW()))"];
        $params = [];

        if (!empty($filters['business']) && $filters['business'] !== 'All') {
            $where[] = 'a.business_type = ?';
            $params[] = $filters['business'];
        }
        if (!empty($filters['vehicle_cat'])) {
            if ($filters['vehicle_cat'] === 'Normal Vehicles') {
                $where[] = "(v.luxury_vehicle IS NULL OR v.luxury_vehicle = '' OR v.luxury_vehicle = 'No')";
            } elseif ($filters['vehicle_cat'] === 'Luxury Vehicles') {
                $where[] = "v.luxury_vehicle = 'Yes'";
            }
        }
        if (!empty($filters['rc']) && $filters['rc'] !== 'All') {
            if ($filters['rc'] === 'With RC') {
                $where[] = "(v.rc_available IS NOT NULL AND v.rc_available != '' AND v.rc_available != 'No' AND v.rc_available != 'Without Papers')";
            } elseif ($filters['rc'] === 'Without RC') {
                $where[] = "(v.rc_available IS NULL OR v.rc_available = '' OR v.rc_available = 'No' OR v.rc_available = 'Without Papers')";
            }
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(COALESCE(v.end_date, v.updated_at)) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(COALESCE(v.end_date, v.updated_at)) <= ?';
            $params[] = $filters['date_to'];
        }
        return [$where, $params];
    }

    public static function counts(array $filters): array
    {
        self::ensureSchema();
        [$where, $params] = self::baseWhere($filters);
        $whereSql = implode(' AND ', $where);
        $join = 'FROM vehicles v LEFT JOIN auctions a ON a.id = v.auction_id LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id';

        $all = (int) (Db::fetch("SELECT COUNT(*) c $join WHERE $whereSql", $params)['c'] ?? 0);
        $counts = ['all' => $all];
        foreach (self::statuses() as $key => $label) {
            if ($key === 'all') {
                continue;
            }
            $c = (int) (Db::fetch(
                "SELECT COUNT(*) c $join WHERE $whereSql AND v.post_status = ?",
                array_merge($params, [$key])
            )['c'] ?? 0);
            $counts[$key] = $c;
        }
        return $counts;
    }

    public static function listVehicles(array $filters, string $statusKey, int $limit = 100): array
    {
        self::ensureSchema();
        [$where, $params] = self::baseWhere($filters);
        if ($statusKey !== '' && $statusKey !== 'all') {
            $where[] = 'v.post_status = ?';
            $params[] = $statusKey;
        }
        $whereSql = implode(' AND ', $where);
        return Db::fetchAll(
            "SELECT v.*, a.auction_name, a.business_type, st.highest_bid, st.winner_bid, st.winner_id, st.bid_count,
              p.participant_name AS winner_name, p.registered_mobile AS winner_mobile
             FROM vehicles v
             LEFT JOIN auctions a ON a.id = v.auction_id
             LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id
             LEFT JOIN participants p ON p.id = st.winner_id
             WHERE $whereSql
             ORDER BY v.end_date DESC, v.id DESC
             LIMIT $limit",
            $params
        );
    }
}
