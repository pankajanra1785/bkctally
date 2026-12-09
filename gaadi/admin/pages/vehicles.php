<?php
declare(strict_types=1);

$perPage = (int) get('per_page', 50);
$pageNum = max(1, (int) get('p', 1));
$auctionId = (int) get('auction_id', 0);
$searchBy = (string) get('search_by', 'reg_no');
$q = trim((string) get('q', ''));
$business = (string) get('business', '');
$liveOnly = get('live', '') === '1';
$withImages = isset($_GET['with_images']);
$noBid = isset($_GET['no_bid']);

$where = ['1=1'];
$params = [];
if ($auctionId) {
    $where[] = 'v.auction_id = ?';
    $params[] = $auctionId;
}
if ($liveOnly) {
    $where[] = "v.status = 'live'";
}
if ($business !== '') {
    $where[] = 'a.business_type = ?';
    $params[] = $business;
}
if ($q !== '') {
    $colMap = [
        'reg_no' => 'v.reg_no',
        'vid' => 'v.public_vid',
        'make' => 'v.make',
        'seller' => 's.seller_name',
    ];
    $col = $colMap[$searchBy] ?? 'v.reg_no';
    $where[] = "$col LIKE ?";
    $params[] = '%' . $q . '%';
}
if ($withImages) {
    $where[] = 'EXISTS (SELECT 1 FROM vehicle_images vi WHERE vi.vehicle_id = v.id)';
}
if ($noBid) {
    $where[] = 'COALESCE(st.bid_count,0) = 0';
}

$whereSql = implode(' AND ', $where);
$total = (int) (Db::fetch(
    "SELECT COUNT(*) c FROM vehicles v
     LEFT JOIN auctions a ON a.id = v.auction_id
     LEFT JOIN sellers s ON s.id = v.seller_id
     LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id
     WHERE $whereSql",
    $params
)['c'] ?? 0);
$pager = paginate($total, $pageNum, $perPage);

$rows = Db::fetchAll(
    "SELECT v.*, a.auction_name, a.business_type, s.seller_name, s.mobile AS seller_mobile,
            st.highest_bid, st.winner_bid, st.bid_count, st.bidder_count,
            (SELECT COALESCE(vi.thumb_path, vi.file_path) FROM vehicle_images vi WHERE vi.vehicle_id = v.id ORDER BY vi.is_default DESC, vi.sort_order ASC LIMIT 1) AS thumb,
            (SELECT COUNT(*) FROM vehicle_images vi2 WHERE vi2.vehicle_id = v.id) AS photo_count
     FROM vehicles v
     LEFT JOIN auctions a ON a.id = v.auction_id
     LEFT JOIN sellers s ON s.id = v.seller_id
     LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id
     WHERE $whereSql
     ORDER BY v.id DESC
     LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
    $params
);

$auctions = Db::fetchAll('SELECT id, auction_name FROM auctions ORDER BY id DESC LIMIT 100');

admin_render('vehicles_list', [
    'admin' => $admin,
    'page' => 'vehicles',
    'pageTitle' => 'Vehicles',
    'rows' => $rows,
    'pager' => $pager,
    'filters' => compact('auctionId', 'searchBy', 'q', 'business', 'liveOnly', 'withImages', 'noBid', 'perPage'),
    'auctions' => $auctions,
]);
