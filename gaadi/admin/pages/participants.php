<?php
declare(strict_types=1);

$perPage = (int) get('per_page', 20);
$pageNum = max(1, (int) get('p', 1));
$searchBy = (string) get('search_by', 'user_id');
$q = trim((string) get('q', ''));

if ($_SERVER['REQUEST_METHOD'] === 'POST' && post('action') === 'bulk') {
    verify_csrf();
    // placeholder bulk
    flash('success', 'Bulk action processed');
    redirect('index.php?page=participants');
}

$where = ['1=1'];
$params = [];
if ($q !== '') {
    $map = [
        'user_id' => 'user_id_code',
        'name' => 'participant_name',
        'mobile' => 'registered_mobile',
        'city' => 'city',
    ];
    $col = $map[$searchBy] ?? 'user_id_code';
    $where[] = "$col LIKE ?";
    $params[] = '%' . $q . '%';
}
$whereSql = implode(' AND ', $where);
$total = (int) (Db::fetch("SELECT COUNT(*) c FROM participants WHERE $whereSql", $params)['c'] ?? 0);
$pager = paginate($total, $pageNum, $perPage);
$rows = Db::fetchAll(
    "SELECT p.*, u.name AS created_by_name FROM participants p
     LEFT JOIN users u ON u.id = p.created_by
     WHERE $whereSql ORDER BY p.id DESC LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
    $params
);

admin_render('participants_list', [
    'admin' => $admin,
    'page' => 'participants',
    'pageTitle' => 'Manage Participants',
    'rows' => $rows,
    'pager' => $pager,
    'searchBy' => $searchBy,
    'q' => $q,
    'perPage' => $perPage,
]);
