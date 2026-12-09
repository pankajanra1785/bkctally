<?php
declare(strict_types=1);

PostAuctionService::ensureSchema();

// Backfill ended vehicles missing post_status
$pendingSync = Db::fetchAll(
    "SELECT v.id FROM vehicles v
     LEFT JOIN auction_vehicle_stats st ON st.vehicle_id = v.id
     WHERE v.post_status IS NULL
       AND (v.status IN ('ended','sold','hold') OR (v.status='live' AND v.end_date < NOW()))
     LIMIT 500"
);
foreach ($pendingSync as $r) {
    PostAuctionService::syncEndedVehicle((int) $r['id']);
}

$business = (string) get('business', 'Insurance');
$vehicleCat = (string) get('vehicle_cat', 'Normal Vehicles');
$rc = (string) get('rc', 'All');
$dateRange = trim((string) get('date_range', ''));
$statusKey = (string) get('status', 'all');

$dateFrom = null;
$dateTo = null;
if ($dateRange !== '' && str_contains($dateRange, ' - ')) {
    [$df, $dt] = array_map('trim', explode(' - ', $dateRange, 2));
    $dateFrom = parse_dt($df);
    $dateTo = parse_dt($dt);
    if ($dateFrom && strlen($dateFrom) > 10) {
        $dateFrom = substr($dateFrom, 0, 10);
    }
    if ($dateTo && strlen($dateTo) > 10) {
        $dateTo = substr($dateTo, 0, 10);
    }
}
if (!$dateFrom || !$dateTo) {
    $dateFrom = date('Y-m-d', strtotime('-7 days'));
    $dateTo = date('Y-m-d');
    $dateRange = date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo));
}

$filters = [
    'business' => $business,
    'vehicle_cat' => $vehicleCat,
    'rc' => $rc,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
];

$statuses = PostAuctionService::statuses();
if (!isset($statuses[$statusKey])) {
    $statusKey = 'all';
}
$counts = PostAuctionService::counts($filters);
$rows = PostAuctionService::listVehicles($filters, $statusKey, 200);

admin_render('post_auctions', [
    'admin' => $admin,
    'page' => 'post_auctions',
    'pageTitle' => 'Post Auction Management',
    'filters' => compact('business', 'vehicleCat', 'rc', 'dateRange', 'statusKey'),
    'statuses' => $statuses,
    'counts' => $counts,
    'rows' => $rows,
]);
