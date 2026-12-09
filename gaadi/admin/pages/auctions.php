<?php
declare(strict_types=1);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('action') === 'delete') {
    verify_csrf();
    $id = (int) post('id');
    Db::query('DELETE FROM auctions WHERE id = ?', [$id]);
    flash('success', 'Auction deleted');
    redirect('index.php?page=auctions&tab=' . urlencode((string) post('tab', 'live')));
}

$tab = (string) get('tab', 'live');
$allowedTabs = ['live', 'upcoming', 'uploading', 'expired'];
if (!in_array($tab, $allowedTabs, true)) {
    $tab = 'live';
}

$business = (string) get('business', 'Insurance');
$q = trim((string) get('q', ''));
$perPage = (int) get('per_page', 100);
if (!in_array($perPage, [25, 50, 100, 200], true)) {
    $perPage = 100;
}
$pageNum = max(1, (int) get('p', 1));

/**
 * Classify auction bucket status from dates / draft flag.
 */
function auction_bucket_status(array $a): string
{
    $status = strtolower((string) ($a['status'] ?? 'draft'));
    $start = !empty($a['start_date']) ? strtotime((string) $a['start_date']) : false;
    $end = !empty($a['end_date']) ? strtotime((string) $a['end_date']) : false;
    $now = time();

    if ($status === 'cancelled' || $status === 'closed') {
        return 'expired';
    }
    if ($end && $end < $now) {
        return 'expired';
    }
    if ($start && $start > $now) {
        return 'upcoming';
    }
    if ($status === 'draft') {
        return 'uploading';
    }
    if (!$start && !$end && $status !== 'active') {
        return 'uploading';
    }
    return 'live';
}

function auction_time_remaining(?string $endDate): string
{
    if (!$endDate) {
        return '-';
    }
    $end = strtotime($endDate);
    if (!$end) {
        return '-';
    }
    $diff = $end - time();
    if ($diff <= 0) {
        return 'Ended';
    }
    $d = intdiv($diff, 86400);
    $h = intdiv($diff % 86400, 3600);
    $m = intdiv($diff % 3600, 60);
    if ($d > 0) {
        return sprintf('%02dd %02dh', $d, $h);
    }
    return sprintf('%02dh %02dm', $h, $m);
}

$sql = "SELECT a.*,
    (SELECT COUNT(*) FROM vehicles v WHERE v.auction_id = a.id) AS vehicle_count,
    (SELECT COUNT(*) FROM vehicles v WHERE v.auction_id = a.id AND v.status IN ('live','upcoming','draft')) AS vehicles_left
  FROM auctions a WHERE 1=1";
$params = [];

if ($business !== '' && strtolower($business) !== 'all') {
    $sql .= ' AND a.business_type = ?';
    $params[] = $business;
}
if ($q !== '') {
    $sql .= ' AND (a.auction_name LIKE ? OR a.client_name LIKE ? OR CAST(a.id AS CHAR) LIKE ?)';
    $like = '%' . $q . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
$sql .= ' ORDER BY a.end_date IS NULL, a.end_date DESC, a.id DESC';

$all = Db::fetchAll($sql, $params);
$counts = ['live' => 0, 'upcoming' => 0, 'uploading' => 0, 'expired' => 0];
$grouped = ['live' => [], 'upcoming' => [], 'uploading' => [], 'expired' => []];

foreach ($all as $row) {
    $bucket = auction_bucket_status($row);
    $row['_bucket'] = $bucket;
    $row['_remaining'] = auction_time_remaining($row['end_date'] ?? null);
    $counts[$bucket]++;
    $grouped[$bucket][] = $row;
}

$rows = $grouped[$tab] ?? [];
$total = count($rows);
$offset = ($pageNum - 1) * $perPage;
$pageRows = array_slice($rows, $offset, $perPage);

admin_render('auctions_list', [
    'admin' => $admin,
    'page' => 'auctions',
    'pageTitle' => 'Auctions',
    'rows' => $pageRows,
    'tab' => $tab,
    'counts' => $counts,
    'business' => $business,
    'q' => $q,
    'perPage' => $perPage,
    'pageNum' => $pageNum,
    'total' => $total,
]);
