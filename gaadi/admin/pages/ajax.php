<?php
declare(strict_types=1);

$action = (string) get('action', '');
header('Content-Type: application/json');

if ($action === 'cities') {
    $stateId = (int) get('state_id', 0);
    $cities = $stateId ? Db::fetchAll('SELECT id, name FROM cities WHERE state_id = ? ORDER BY name', [$stateId]) : [];
    json_response(['cities' => $cities]);
}

if ($action === 'live_stats') {
    $ids = array_filter(array_map('intval', explode(',', (string) get('ids', ''))));
    if (!$ids) {
        json_response(['rows' => []]);
    }
    $in = implode(',', array_fill(0, count($ids), '?'));
    $rows = Db::fetchAll(
        "SELECT v.id, v.end_date, st.highest_bid, st.winner_bid, st.bid_count, st.bidder_count
         FROM vehicles v LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id
         WHERE v.id IN ($in)",
        $ids
    );
    json_response(['rows' => $rows]);
}

if ($action === 'group_search') {
    $where = ['1=1'];
    $params = [];
    foreach (['group_name' => 'group_name', 'vehicle_type' => 'vehicle_type', 'business' => 'business', 'region' => 'region', 'state' => 'state', 'city' => 'city'] as $getKey => $col) {
        $val = trim((string) get($getKey, ''));
        if ($val !== '') {
            $where[] = "$col LIKE ?";
            $params[] = '%' . $val . '%';
        }
    }
    // map insurance filter to business
    $ins = trim((string) get('insurance', ''));
    if ($ins !== '') {
        $where[] = 'business LIKE ?';
        $params[] = '%' . $ins . '%';
    }
    $rows = Db::fetchAll(
        'SELECT g.*, (SELECT COUNT(*) FROM group_participants gp WHERE gp.group_id = g.id) AS participant_count
         FROM buyer_groups g WHERE ' . implode(' AND ', $where) . ' ORDER BY g.id',
        $params
    );
    json_response(['groups' => $rows]);
}

json_response(['ok' => false, 'error' => 'Unknown action'], 400);
