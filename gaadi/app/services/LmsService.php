<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Db.php';
require_once dirname(__DIR__) . '/helpers.php';

class LmsService
{
    public static function ensureSchema(): void
    {
        $pdo = Db::conn();
        $pdo->exec("CREATE TABLE IF NOT EXISTS leads (
          id INT AUTO_INCREMENT PRIMARY KEY,
          lead_name VARCHAR(200) NOT NULL,
          mobile VARCHAR(20) NOT NULL,
          email VARCHAR(150) NULL,
          city VARCHAR(100) NULL,
          state VARCHAR(100) NULL,
          business_interest VARCHAR(50) DEFAULT 'Insurance',
          source VARCHAR(100) DEFAULT 'Website',
          status VARCHAR(50) DEFAULT 'New',
          buyer_type VARCHAR(50) DEFAULT 'Momentary Buyers',
          assigned_to INT NULL,
          vehicle_interest TEXT NULL,
          comments TEXT NULL,
          participant_id INT NULL,
          last_followup_at DATETIME NULL,
          onboarded_at DATETIME NULL,
          created_by INT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
          KEY idx_lead_status (status),
          KEY idx_lead_mobile (mobile),
          KEY idx_lead_created (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        $pdo->exec("CREATE TABLE IF NOT EXISTS lead_followups (
          id INT AUTO_INCREMENT PRIMARY KEY,
          lead_id INT NOT NULL,
          note TEXT NOT NULL,
          next_followup_at DATETIME NULL,
          created_by INT NULL,
          created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
          KEY idx_lf_lead (lead_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

        // Seed demo leads once if empty
        $c = (int) (Db::fetch('SELECT COUNT(*) c FROM leads')['c'] ?? 0);
        if ($c === 0) {
            $demo = [
                ['Rajesh Motors', '9876543210', 'rajesh@demo.local', 'Mumbai', 'Maharashtra', 'Insurance', 'Website', 'New'],
                ['Suresh Auto Hub', '9123456780', 'suresh@demo.local', 'Pune', 'Maharashtra', 'Bank', 'Call', 'Contacted'],
                ['Karnataka Scrap Co', '9988776655', 'ksc@demo.local', 'Bengaluru', 'Karnataka', 'Insurance', 'Referral', 'Follow-up'],
                ['Delhi Salvage Traders', '9012345678', 'dst@demo.local', 'Delhi', 'Delhi', 'Both', 'App', 'Qualified'],
                ['Gujarat Fleet Buyers', '9811122233', 'gfb@demo.local', 'Ahmedabad', 'Gujarat', 'Bank', 'Walk-in', 'New'],
            ];
            foreach ($demo as $d) {
                Db::insert('leads', [
                    'lead_name' => $d[0],
                    'mobile' => $d[1],
                    'email' => $d[2],
                    'city' => $d[3],
                    'state' => $d[4],
                    'business_interest' => $d[5],
                    'source' => $d[6],
                    'status' => $d[7],
                    'buyer_type' => 'Momentary Buyers',
                    'vehicle_interest' => '4 Wheeler, Commercial',
                    'comments' => 'Demo LMS lead',
                    'created_by' => 1,
                ]);
            }
        }
    }

    public static function statuses(): array
    {
        return [
            'all' => 'All Leads',
            'New' => 'New',
            'Contacted' => 'Contacted',
            'Follow-up' => 'Follow-up',
            'Qualified' => 'Qualified',
            'Converted' => 'Converted',
            'Lost' => 'Lost',
        ];
    }

    public static function sources(): array
    {
        return ['Website', 'Call', 'Referral', 'App', 'Walk-in', 'Email', 'Other'];
    }

    public static function counts(array $filters): array
    {
        self::ensureSchema();
        [$where, $params] = self::baseWhere($filters);
        $whereSql = implode(' AND ', $where);
        $all = (int) (Db::fetch("SELECT COUNT(*) c FROM leads l WHERE $whereSql", $params)['c'] ?? 0);
        $out = ['all' => $all];
        foreach (self::statuses() as $k => $lab) {
            if ($k === 'all') {
                continue;
            }
            $out[$k] = (int) (Db::fetch(
                "SELECT COUNT(*) c FROM leads l WHERE $whereSql AND l.status = ?",
                array_merge($params, [$k])
            )['c'] ?? 0);
        }
        return $out;
    }

    public static function baseWhere(array $filters): array
    {
        $where = ['1=1'];
        $params = [];
        if (!empty($filters['business']) && $filters['business'] !== 'All') {
            $where[] = '(l.business_interest = ? OR l.business_interest = ?)';
            $params[] = $filters['business'];
            $params[] = 'Both';
        }
        if (!empty($filters['source']) && $filters['source'] !== 'All') {
            $where[] = 'l.source = ?';
            $params[] = $filters['source'];
        }
        if (!empty($filters['date_from'])) {
            $where[] = 'DATE(l.created_at) >= ?';
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[] = 'DATE(l.created_at) <= ?';
            $params[] = $filters['date_to'];
        }
        if (!empty($filters['q'])) {
            $where[] = '(l.lead_name LIKE ? OR l.mobile LIKE ? OR l.email LIKE ? OR l.city LIKE ?)';
            $like = '%' . $filters['q'] . '%';
            array_push($params, $like, $like, $like, $like);
        }
        return [$where, $params];
    }

    public static function listLeads(array $filters, string $statusKey, int $limit = 100): array
    {
        self::ensureSchema();
        [$where, $params] = self::baseWhere($filters);
        if ($statusKey !== '' && $statusKey !== 'all') {
            $where[] = 'l.status = ?';
            $params[] = $statusKey;
        }
        $whereSql = implode(' AND ', $where);
        return Db::fetchAll(
            "SELECT l.*, u.name AS assignee_name, p.user_id_code AS buyer_code
             FROM leads l
             LEFT JOIN users u ON u.id = l.assigned_to
             LEFT JOIN participants p ON p.id = l.participant_id
             WHERE $whereSql
             ORDER BY l.created_at DESC, l.id DESC
             LIMIT $limit",
            $params
        );
    }

    public static function convertToBuyer(int $leadId, int $adminId): ?int
    {
        $lead = Db::fetch('SELECT * FROM leads WHERE id = ?', [$leadId]);
        if (!$lead) {
            return null;
        }
        if (!empty($lead['participant_id'])) {
            return (int) $lead['participant_id'];
        }

        $code = 'B' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $pid = Db::insert('participants', [
            'participant_name' => $lead['lead_name'],
            'visible_name' => $lead['lead_name'],
            'participant_type' => 'Buyer',
            'user_id_code' => $code,
            'registered_mobile' => $lead['mobile'],
            'email' => $lead['email'],
            'city' => $lead['city'],
            'permanent_city' => $lead['city'],
            'permanent_state' => $lead['state'],
            'buyer_eligible_business' => $lead['business_interest'] === 'Both' ? 'Insurance' : $lead['business_interest'],
            'buyer_type' => $lead['buyer_type'] ?: 'Momentary Buyers',
            'status' => 'Active',
            'start_date' => date('Y-m-d'),
            'expiry_date' => date('Y-m-d', strtotime('+1 year')),
            'password' => password_hash('Demo@123', PASSWORD_DEFAULT),
            'created_by' => $adminId,
            'comment' => 'Onboarded from LMS lead #' . $leadId,
        ]);

        // wallet row if table exists
        try {
            Db::insert('participant_wallets', [
                'participant_id' => $pid,
                'wallet_balance' => 0,
                'security_deposit' => 0,
                'current_buying_limit' => 500000,
                'initial_buying_limit' => 500000,
            ]);
        } catch (Throwable $e) {
            // ignore
        }

        Db::update('leads', [
            'status' => 'Converted',
            'participant_id' => $pid,
            'onboarded_at' => date('Y-m-d H:i:s'),
        ], 'id = :id', ['id' => $leadId]);

        return $pid;
    }
}
