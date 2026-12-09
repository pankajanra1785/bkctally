<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Db.php';
require_once dirname(__DIR__) . '/helpers.php';

class BidService
{
    public static function refreshStats(int $vehicleId): void
    {
        $highest = Db::fetch(
            'SELECT b.amount, b.participant_id FROM bids b WHERE b.vehicle_id = ? ORDER BY b.amount DESC, b.id ASC LIMIT 1',
            [$vehicleId]
        );
        $counts = Db::fetch(
            'SELECT COUNT(*) AS bid_count, COUNT(DISTINCT participant_id) AS bidder_count FROM bids WHERE vehicle_id = ?',
            [$vehicleId]
        );
        $exists = Db::fetch('SELECT vehicle_id FROM auction_vehicle_stats WHERE vehicle_id = ?', [$vehicleId]);
        $data = [
            'highest_bid' => (float) ($highest['amount'] ?? 0),
            'highest_bidder_id' => $highest['participant_id'] ?? null,
            'winner_bid' => (float) ($highest['amount'] ?? 0),
            'winner_id' => $highest['participant_id'] ?? null,
            'bid_count' => (int) ($counts['bid_count'] ?? 0),
            'bidder_count' => (int) ($counts['bidder_count'] ?? 0),
        ];
        if ($exists) {
            Db::update('auction_vehicle_stats', $data, 'vehicle_id = :vid', ['vid' => $vehicleId]);
        } else {
            $data['vehicle_id'] = $vehicleId;
            Db::insert('auction_vehicle_stats', $data);
        }
    }

    public static function placeBid(int $vehicleId, int $participantId, float $amount, bool $autobid = false): array
    {
        $vehicle = Db::fetch('SELECT v.*, a.bid_limit AS auction_bid_limit, a.only_pcc_buyers, a.allow_all_participants, a.status AS auction_status
            FROM vehicles v LEFT JOIN auctions a ON a.id = v.auction_id WHERE v.id = ?', [$vehicleId]);
        if (!$vehicle) {
            return ['ok' => false, 'error' => 'Vehicle not found'];
        }
        if ($vehicle['status'] !== 'live') {
            return ['ok' => false, 'error' => 'Auction not live for this vehicle'];
        }
        $now = time();
        if (!empty($vehicle['end_date']) && strtotime($vehicle['end_date']) < $now) {
            return ['ok' => false, 'error' => 'Bidding has ended'];
        }
        if (!empty($vehicle['start_date']) && strtotime($vehicle['start_date']) > $now) {
            return ['ok' => false, 'error' => 'Bidding not started'];
        }

        $participant = Db::fetch('SELECT * FROM participants WHERE id = ?', [$participantId]);
        if (!$participant || $participant['is_locked']) {
            return ['ok' => false, 'error' => 'Participant not allowed'];
        }
        if (!empty($vehicle['only_pcc_buyers']) && empty($participant['pcc_verified'])) {
            return ['ok' => false, 'error' => 'Only PCC verified buyers allowed'];
        }

        $black = Db::fetch(
            'SELECT id FROM auction_blacklist WHERE participant_id = ? AND (auction_id IS NULL OR auction_id = ?)',
            [$participantId, $vehicle['auction_id']]
        );
        if ($black) {
            return ['ok' => false, 'error' => 'You are blacklisted for this auction'];
        }

        if (empty($vehicle['allow_all_participants'])) {
            $inGroup = Db::fetch(
                'SELECT gp.participant_id FROM group_participants gp
                 INNER JOIN buyer_groups g ON g.id = gp.group_id
                 WHERE gp.participant_id = ? LIMIT 1',
                [$participantId]
            );
            // soft check: if groups exist and buyer in none, still allow unless we want strict mode
        }

        $wallet = Db::fetch('SELECT * FROM participant_wallets WHERE participant_id = ?', [$participantId]);
        if ($wallet && (float) $wallet['current_buying_limit'] > 0 && $amount > (float) $wallet['current_buying_limit']) {
            return ['ok' => false, 'error' => 'Exceeds buying limit'];
        }

        self::refreshStats($vehicleId);
        $stats = Db::fetch('SELECT * FROM auction_vehicle_stats WHERE vehicle_id = ?', [$vehicleId]) ?: [];
        $current = (float) ($stats['highest_bid'] ?? 0);
        $base = (float) ($vehicle['base_price'] ?? 0);
        $min = $current > 0 ? $current + (float) $vehicle['increment_amount'] : max($base, (float) $vehicle['increment_amount']);
        if ($amount < $min) {
            return ['ok' => false, 'error' => 'Minimum bid is ' . number_format($min, 2)];
        }

        $bidLimit = (int) ($vehicle['bid_limit'] ?: $vehicle['no_of_bids_limit'] ?: $vehicle['auction_bid_limit'] ?: 20);
        $myBids = (int) (Db::fetch(
            'SELECT COUNT(*) c FROM bids WHERE vehicle_id = ? AND participant_id = ?',
            [$vehicleId, $participantId]
        )['c'] ?? 0);
        if ($myBids >= $bidLimit) {
            return ['ok' => false, 'error' => 'Bid limit reached'];
        }

        Db::insert('bids', [
            'vehicle_id' => $vehicleId,
            'participant_id' => $participantId,
            'amount' => $amount,
            'is_autobid' => $autobid ? 1 : 0,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
        ]);

        // auto extend
        if (!empty($vehicle['auto_extend']) && !empty($vehicle['end_date'])) {
            $end = strtotime($vehicle['end_date']);
            $trigger = (int) $vehicle['auto_extend_interval'];
            $extendBy = (int) $vehicle['auto_extend_time'];
            $maxCycles = (int) $vehicle['auto_extend_cycles'];
            $used = (int) $vehicle['auto_extend_used'];
            if ($trigger > 0 && $extendBy > 0 && ($end - $now) <= $trigger && ($maxCycles === 0 || $used < $maxCycles)) {
                $newEnd = date('Y-m-d H:i:s', $end + $extendBy);
                Db::update('vehicles', [
                    'end_date' => $newEnd,
                    'auto_extend_used' => $used + 1,
                ], 'id = :id', ['id' => $vehicleId]);
            }
        }

        self::refreshStats($vehicleId);
        $stats = Db::fetch('SELECT * FROM auction_vehicle_stats WHERE vehicle_id = ?', [$vehicleId]);
        return ['ok' => true, 'stats' => $stats];
    }

    public static function closeEndedVehicles(): int
    {
        require_once __DIR__ . '/PostAuctionService.php';
        $rows = Db::fetchAll("SELECT id FROM vehicles WHERE status = 'live' AND end_date IS NOT NULL AND end_date < NOW()");
        foreach ($rows as $r) {
            Db::update('vehicles', ['status' => 'ended'], 'id = :id', ['id' => $r['id']]);
            self::refreshStats((int) $r['id']);
            PostAuctionService::syncEndedVehicle((int) $r['id']);
        }
        return count($rows);
    }
}