<?php
declare(strict_types=1);

LmsService::ensureSchema();

$id = (int) get('id', 0);
$lead = $id ? Db::fetch(
    'SELECT l.*, u.name AS assignee_name, p.participant_name, p.user_id_code
     FROM leads l
     LEFT JOIN users u ON u.id = l.assigned_to
     LEFT JOIN participants p ON p.id = l.participant_id
     WHERE l.id = ?',
    [$id]
) : null;

if (!$lead && $id) {
    flash('error', 'Lead not found');
    redirect('index.php?page=lms_leads');
}

$formUrl = 'index.php?page=lms_lead_edit' . ($id ? '&id=' . $id : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $action = (string) post('form_action');

        if ($action === 'save') {
            $data = [
                'lead_name' => trim((string) post('lead_name')),
                'mobile' => trim((string) post('mobile')),
                'email' => trim((string) post('email')),
                'city' => trim((string) post('city')),
                'state' => trim((string) post('state')),
                'business_interest' => (string) post('business_interest', 'Insurance'),
                'source' => (string) post('source', 'Website'),
                'status' => (string) post('status', 'New'),
                'buyer_type' => (string) post('buyer_type', 'Momentary Buyers'),
                'vehicle_interest' => trim((string) post('vehicle_interest')),
                'comments' => trim((string) post('comments')),
                'assigned_to' => (int) post('assigned_to') ?: null,
            ];
            if ($id) {
                Db::update('leads', $data, 'id = :id', ['id' => $id]);
                flash('success', 'Lead updated');
            } else {
                $data['created_by'] = (int) ($admin['id'] ?? 0) ?: null;
                $id = Db::insert('leads', $data);
                flash('success', 'Lead created');
            }
            redirect('index.php?page=lms_lead_edit&id=' . $id);
        }

        if ($action === 'add_followup' && $id) {
            $note = trim((string) post('note'));
            $next = parse_dt((string) post('next_followup_at'));
            if ($note === '') {
                flash('error', 'Follow-up note required');
            } else {
                Db::insert('lead_followups', [
                    'lead_id' => $id,
                    'note' => $note,
                    'next_followup_at' => $next,
                    'created_by' => (int) ($admin['id'] ?? 0) ?: null,
                ]);
                Db::update('leads', [
                    'last_followup_at' => date('Y-m-d H:i:s'),
                    'status' => (string) post('set_status', $lead['status'] ?? 'Follow-up'),
                ], 'id = :id', ['id' => $id]);
                flash('success', 'Follow-up saved');
            }
            redirect($formUrl);
        }

        if ($action === 'convert' && $id) {
            $pid = LmsService::convertToBuyer($id, (int) ($admin['id'] ?? 0));
            if ($pid) {
                flash('success', 'Lead converted to buyer (Participant #' . $pid . ')');
                redirect('index.php?page=participant_edit&id=' . $pid);
            }
            flash('error', 'Conversion failed');
            redirect($formUrl);
        }
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
        redirect($formUrl ?: 'index.php?page=lms_leads');
    }
}

$followups = $id
    ? Db::fetchAll(
        'SELECT f.*, u.name AS uname FROM lead_followups f
         LEFT JOIN users u ON u.id = f.created_by
         WHERE f.lead_id = ? ORDER BY f.id DESC',
        [$id]
    )
    : [];
$staff = Db::fetchAll('SELECT id, name FROM users WHERE is_active = 1 ORDER BY name');

admin_render('lms_lead_edit', [
    'admin' => $admin,
    'page' => 'lms',
    'pageTitle' => $lead ? ('Lead — ' . $lead['lead_name']) : 'Add Lead',
    'lead' => $lead,
    'id' => $id,
    'formUrl' => $formUrl,
    'followups' => $followups,
    'staff' => $staff,
    'statuses' => LmsService::statuses(),
    'sources' => LmsService::sources(),
]);
