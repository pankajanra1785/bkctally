<?php
declare(strict_types=1);

LmsService::ensureSchema();

$q = trim((string) get('q', ''));
$business = (string) get('business', 'All');
$days = (int) get('days', 30);
if (!in_array($days, [7, 15, 30, 90, 365], true)) {
    $days = 30;
}

$where = ["(p.created_at >= DATE_SUB(NOW(), INTERVAL $days DAY) OR l.onboarded_at >= DATE_SUB(NOW(), INTERVAL $days DAY))"];
$params = [];

if ($business !== 'All') {
    $where[] = '(p.buyer_eligible_business = ? OR l.business_interest = ? OR l.business_interest = ?)';
    $params[] = $business;
    $params[] = $business;
    $params[] = 'Both';
}
if ($q !== '') {
    $where[] = '(p.participant_name LIKE ? OR p.registered_mobile LIKE ? OR p.email LIKE ? OR p.user_id_code LIKE ? OR p.city LIKE ?)';
    $like = '%' . $q . '%';
    array_push($params, $like, $like, $like, $like, $like);
}
$whereSql = implode(' AND ', $where);

$rows = Db::fetchAll(
    "SELECT p.*, l.id AS lead_id, l.source AS lead_source, l.onboarded_at,
            u.name AS created_by_name
     FROM participants p
     LEFT JOIN leads l ON l.participant_id = p.id
     LEFT JOIN users u ON u.id = p.created_by
     WHERE $whereSql
     ORDER BY COALESCE(l.onboarded_at, p.created_at) DESC, p.id DESC
     LIMIT 200",
    $params
);

admin_render('lms_onboarded', [
    'admin' => $admin,
    'page' => 'lms',
    'pageTitle' => 'Newly Onboarded Buyers',
    'rows' => $rows,
    'q' => $q,
    'business' => $business,
    'days' => $days,
]);
