<?php
declare(strict_types=1);

$auctionId = (int) get('auction_id', 0);
$auction = $auctionId ? Db::fetch('SELECT * FROM auctions WHERE id = ?', [$auctionId]) : null;

$filters = [
    'q' => trim((string) get('q', '')),
    'make' => trim((string) get('make', '')),
    'model' => trim((string) get('model', '')),
    'make_year' => trim((string) get('make_year', '')),
    'zone' => trim((string) get('zone', '')),
    'state' => trim((string) get('state', '')),
    'city' => trim((string) get('city', '')),
    'reg_no' => trim((string) get('reg_no', '')),
    'vehicle_type' => trim((string) get('vehicle_type', '')),
];

$where = ["v.status IN ('live','ended')"];
$params = [];
if ($auctionId) {
    $where[] = 'v.auction_id = ?';
    $params[] = $auctionId;
}
if ($filters['q'] !== '') {
    $where[] = '(v.reg_no LIKE ? OR v.make LIKE ? OR v.model LIKE ? OR v.public_vid LIKE ?)';
    $params = array_merge($params, ["%{$filters['q']}%", "%{$filters['q']}%", "%{$filters['q']}%", "%{$filters['q']}%"]);
}
foreach (['make', 'model', 'zone', 'state', 'city', 'reg_no', 'vehicle_type'] as $col) {
    if ($filters[$col] !== '') {
        $where[] = "v.$col LIKE ?";
        $params[] = '%' . $filters[$col] . '%';
    }
}
if ($filters['make_year'] !== '') {
    $where[] = 'v.make_year = ?';
    $params[] = (int) $filters['make_year'];
}

$rows = Db::fetchAll(
    'SELECT v.*, st.highest_bid, st.winner_bid, st.bid_count, st.bidder_count,
      (SELECT COALESCE(vi.thumb_path, vi.file_path) FROM vehicle_images vi WHERE vi.vehicle_id = v.id ORDER BY is_default DESC, sort_order LIMIT 1) AS thumb,
      (SELECT COUNT(*) FROM vehicle_images vi2 WHERE vi2.vehicle_id = v.id) AS photo_count
     FROM vehicles v
     LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id
     WHERE ' . implode(' AND ', $where) . '
     ORDER BY v.end_date ASC, v.id DESC LIMIT 100',
    $params
);

$activeBidders = (int) (Db::fetch(
    'SELECT COUNT(DISTINCT b.participant_id) c FROM bids b INNER JOIN vehicles v ON v.id = b.vehicle_id WHERE ' .
    ($auctionId ? 'v.auction_id = ?' : '1=1'),
    $auctionId ? [$auctionId] : []
)['c'] ?? 0);

$makes = Db::fetchAll('SELECT DISTINCT make FROM vehicles WHERE make IS NOT NULL AND make != "" ORDER BY make LIMIT 200');
$zones = ['North', 'South', 'East', 'West', 'Central'];

admin_render('live_board', [
    'admin' => $admin,
    'page' => 'vehicles',
    'pageTitle' => $auction['auction_name'] ?? 'Live Auction Board',
    'auction' => $auction,
    'rows' => $rows,
    'activeBidders' => $activeBidders,
    'filters' => $filters,
    'auctionId' => $auctionId,
    'makes' => $makes,
    'zones' => $zones,
]);
