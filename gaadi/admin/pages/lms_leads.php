<?php
declare(strict_types=1);

LmsService::ensureSchema();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) post('form_action');
    if ($action === 'add_lead') {
        Db::insert('leads', [
            'lead_name' => trim((string) post('lead_name')),
            'mobile' => trim((string) post('mobile')),
            'email' => trim((string) post('email')),
            'city' => trim((string) post('city')),
            'state' => trim((string) post('state')),
            'business_interest' => (string) post('business_interest', 'Insurance'),
            'source' => (string) post('source', 'Website'),
            'status' => 'New',
            'buyer_type' => (string) post('buyer_type', 'Momentary Buyers'),
            'vehicle_interest' => trim((string) post('vehicle_interest')),
            'comments' => trim((string) post('comments')),
            'assigned_to' => (int) post('assigned_to') ?: null,
            'created_by' => (int) ($admin['id'] ?? 0) ?: null,
        ]);
        flash('success', 'Lead created');
        redirect('index.php?page=lms_leads');
    }
}

$statusKey = (string) get('status', 'all');
$business = (string) get('business', 'All');
$source = (string) get('source', 'All');
$q = trim((string) get('q', ''));
$dateRange = trim((string) get('date_range', ''));

$dateFrom = date('Y-m-d', strtotime('-30 days'));
$dateTo = date('Y-m-d');
if ($dateRange !== '' && str_contains($dateRange, ' - ')) {
    [$df, $dt] = array_map('trim', explode(' - ', $dateRange, 2));
    $parsedFrom = parse_dt($df);
    $parsedTo = parse_dt($dt);
    if ($parsedFrom) {
        $dateFrom = substr($parsedFrom, 0, 10);
    }
    if ($parsedTo) {
        $dateTo = substr($parsedTo, 0, 10);
    }
}
$dateRange = date('d/m/Y', strtotime($dateFrom)) . ' - ' . date('d/m/Y', strtotime($dateTo));

$filters = [
    'business' => $business,
    'source' => $source,
    'q' => $q,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
];

$statuses = LmsService::statuses();
if (!isset($statuses[$statusKey])) {
    $statusKey = 'all';
}
$counts = LmsService::counts($filters);
$rows = LmsService::listLeads($filters, $statusKey, 200);
$staff = Db::fetchAll('SELECT id, name FROM users WHERE is_active = 1 ORDER BY name');

admin_render('lms_leads', [
    'admin' => $admin,
    'page' => 'lms',
    'pageTitle' => 'Newly Generated Leads',
    'filters' => compact('business', 'source', 'q', 'dateRange', 'statusKey'),
    'statuses' => $statuses,
    'counts' => $counts,
    'rows' => $rows,
    'sources' => LmsService::sources(),
    'staff' => $staff,
]);
