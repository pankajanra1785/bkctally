<?php
declare(strict_types=1);

$id = (int) get('id', 0);
$tab = (string) get('tab', 'basic');
$staff = Db::fetchAll('SELECT * FROM staff WHERE is_active = 1 ORDER BY name');
$states = Db::fetchAll('SELECT name FROM states ORDER BY name');
$docTypes = [
    'pan' => 'Pan Card',
    'address_proof' => 'Address Proof',
    'photo_id' => 'Photo Id Proof',
    'bank_proof' => 'Bank Account Proof',
    'empanelment' => 'Empanelment Form',
    'gst' => 'GST Document',
    'police' => 'Police Verification',
    'poo' => 'Poo Document',
];

function ensure_wallet(int $pid): void
{
    $w = Db::fetch('SELECT participant_id FROM participant_wallets WHERE participant_id = ?', [$pid]);
    if (!$w) {
        Db::insert('participant_wallets', ['participant_id' => $pid]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = post('form_action');

    if ($action === 'save_basic') {
        $data = [
            'participant_name' => trim((string) post('participant_name')),
            'visible_name' => trim((string) post('visible_name')),
            'use_visible_name' => checkbox_int('use_visible_name'),
            'participant_type' => (string) post('participant_type', 'Buyer'),
            'user_type' => (string) post('user_type', 'Non-Employee'),
            'user_id_code' => trim((string) post('user_id_code')),
            'participant_client' => (string) post('participant_client', 'Gaadi Experts'),
            'entity_type' => (string) post('entity_type', 'Individual'),
            'pan_no' => (string) post('pan_no'),
            'pan_registered_name' => (string) post('pan_registered_name'),
            'pan_status' => (string) post('pan_status'),
            'aadhaar_seeding_status' => (string) post('aadhaar_seeding_status'),
            'contact_person_name' => (string) post('contact_person_name'),
            'contact_mobile' => (string) post('contact_mobile'),
            'registered_mobile' => (string) post('registered_mobile'),
            'email' => (string) post('email'),
            'buyer_eligible_business' => (string) post('buyer_eligible_business'),
            'buyer_type' => (string) post('buyer_type'),
            'relationship_manager_id' => post('relationship_manager_id') !== '' ? (int) post('relationship_manager_id') : null,
            'acquired_by_id' => post('acquired_by_id') !== '' ? (int) post('acquired_by_id') : null,
            'gcd_code' => (string) post('gcd_code'),
            'oracle_customer_account' => (string) post('oracle_customer_account'),
            'oracle_customer_number' => (string) post('oracle_customer_number'),
            'otp_verification' => (string) post('otp_verification', 'Disabled'),
            'start_date' => parse_dt((string) post('start_date')),
            'expiry_date' => parse_dt((string) post('expiry_date')),
            'pcc_verified' => checkbox_int('pcc_verified'),
            'comment' => (string) post('comment'),
            'gst_registered' => (string) post('gst_registered', 'NO'),
            'permanent_address' => (string) post('permanent_address'),
            'permanent_pincode' => (string) post('permanent_pincode'),
            'permanent_state' => (string) post('permanent_state'),
            'permanent_city' => (string) post('permanent_city'),
            'office_same_as_permanent' => checkbox_int('office_same_as_permanent'),
            'office_address' => (string) post('office_address'),
            'office_pincode' => (string) post('office_pincode'),
            'office_state' => (string) post('office_state'),
            'office_city' => (string) post('office_city'),
            'city' => (string) post('permanent_city'),
            'status' => (string) post('status', 'Active'),
        ];
        if (post('password')) {
            $data['password'] = password_hash((string) post('password'), PASSWORD_DEFAULT);
        }
        if (!empty($data['office_same_as_permanent'])) {
            $data['office_address'] = $data['permanent_address'];
            $data['office_pincode'] = $data['permanent_pincode'];
            $data['office_state'] = $data['permanent_state'];
            $data['office_city'] = $data['permanent_city'];
        }
        if ($id) {
            Db::update('participants', $data, 'id = :id', ['id' => $id]);
            flash('success', 'Participant updated');
        } else {
            if (empty($data['user_id_code'])) {
                $data['user_id_code'] = 'AP' . date('y') . random_int(100000, 999999);
            }
            $data['created_by'] = $admin['id'];
            $data['gcd_code'] = $data['gcd_code'] ?: ('GCD' . random_int(100000, 999999));
            $id = Db::insert('participants', $data);
            ensure_wallet($id);
            flash('success', 'Participant created');
        }
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=basic');
    }

    if ($action === 'upload_doc' && $id) {
        $type = (string) post('doc_type');
        $desc = (string) post('description');
        $path = upload_file($_FILES['doc_file'] ?? [], 'docs');
        if ($path && isset($docTypes[$type])) {
            $ex = Db::fetch('SELECT id, file_path FROM participant_documents WHERE participant_id = ? AND doc_type = ?', [$id, $type]);
            if ($ex) {
                if ($ex['file_path'] && is_file(base_path($ex['file_path']))) {
                    @unlink(base_path($ex['file_path']));
                }
                Db::update('participant_documents', ['file_path' => $path, 'description' => $desc], 'id = :id', ['id' => $ex['id']]);
            } else {
                Db::insert('participant_documents', [
                    'participant_id' => $id,
                    'doc_type' => $type,
                    'file_path' => $path,
                    'description' => $desc,
                ]);
            }
            flash('success', 'Document uploaded');
        } else {
            flash('error', 'Upload failed');
        }
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=documents');
    }

    if ($action === 'delete_doc' && $id) {
        $docId = (int) post('doc_id');
        $doc = Db::fetch('SELECT * FROM participant_documents WHERE id = ? AND participant_id = ?', [$docId, $id]);
        if ($doc) {
            if ($doc['file_path'] && is_file(base_path($doc['file_path']))) {
                @unlink(base_path($doc['file_path']));
            }
            Db::query('DELETE FROM participant_documents WHERE id = ?', [$docId]);
        }
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=documents');
    }

    if ($action === 'add_transaction' && $id) {
        ensure_wallet($id);
        $amount = (float) post('amount');
        $type = (string) post('txn_type', 'Credit');
        $desc = (string) post('description');
        $wallet = Db::fetch('SELECT * FROM participant_wallets WHERE participant_id = ?', [$id]);
        $bal = (float) $wallet['wallet_balance'];
        $bal = strtolower($type) === 'debit' ? $bal - $amount : $bal + $amount;
        Db::update('participant_wallets', ['wallet_balance' => $bal], 'participant_id = :id', ['id' => $id]);
        Db::insert('wallet_transactions', [
            'participant_id' => $id,
            'txn_date' => date('Y-m-d H:i:s'),
            'txn_type' => $type,
            'amount' => $amount,
            'description' => $desc,
            'outstanding_balance' => $bal,
            'status' => 'Completed',
            'added_by' => $admin['id'],
        ]);
        flash('success', 'Transaction added');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=transactions');
    }

    if ($action === 'update_buying_limit' && $id) {
        ensure_wallet($id);
        Db::update('participant_wallets', [
            'initial_buying_limit' => (float) post('initial_buying_limit'),
            'current_buying_limit' => (float) post('current_buying_limit'),
            'used_buying_limit' => (float) post('used_buying_limit'),
        ], 'participant_id = :id', ['id' => $id]);
        flash('success', 'Buying limit updated');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=transactions');
    }

    if ($action === 'toggle_view_only' && $id) {
        Db::update('participants', [
            'enable_view_only' => checkbox_int('enable_view_only'),
            'view_only_label' => (string) post('view_only_label', 'Bank'),
        ], 'id = :id', ['id' => $id]);
        flash('success', 'View only updated');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=transactions');
    }

    if ($action === 'assign_groups' && $id) {
        $gids = $_POST['group_ids'] ?? [];
        Db::query('DELETE FROM group_participants WHERE participant_id = ?', [$id]);
        if (is_array($gids)) {
            foreach ($gids as $gid) {
                Db::insert('group_participants', ['group_id' => (int) $gid, 'participant_id' => $id]);
            }
        }
        flash('success', 'Groups assigned');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=groups');
    }

    if ($action === 'save_account' && $id) {
        Db::insert('accounts', [
            'participant_id' => $id,
            'account_holder' => (string) post('account_holder'),
            'bank_name' => (string) post('bank_name'),
            'account_number' => (string) post('account_number'),
            'ifsc' => (string) post('ifsc'),
            'branch' => (string) post('branch'),
            'is_primary' => checkbox_int('is_primary'),
        ]);
        flash('success', 'Account saved');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=accounts');
    }

    if ($action === 'add_refund' && $id) {
        Db::insert('refunds', [
            'participant_id' => $id,
            'amount' => (float) post('amount'),
            'reason' => (string) post('reason'),
            'status' => 'Pending',
        ]);
        flash('success', 'Refund request added');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=refunds');
    }

    if ($action === 'save_prefs' && $id) {
        $json = json_encode($_POST['prefs'] ?? []);
        $ex = Db::fetch('SELECT participant_id FROM participant_preferences WHERE participant_id = ?', [$id]);
        if ($ex) {
            Db::update('participant_preferences', ['preferences_json' => $json], 'participant_id = :id', ['id' => $id]);
        } else {
            Db::insert('participant_preferences', ['participant_id' => $id, 'preferences_json' => $json]);
        }
        flash('success', 'Preferences saved');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=preferences');
    }

    if ($action === 'add_seller_blacklist' && $id) {
        Db::insert('seller_blacklist', [
            'participant_id' => $id,
            'seller_name' => (string) post('seller_name'),
            'reason' => (string) post('reason'),
            'created_by' => $admin['id'],
        ]);
        flash('success', 'Seller blacklist added');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=seller_blacklist');
    }

    if ($action === 'add_auction_blacklist' && $id) {
        Db::insert('auction_blacklist', [
            'participant_id' => $id,
            'auction_id' => post('auction_id') !== '' ? (int) post('auction_id') : null,
            'reason' => (string) post('reason'),
            'created_by' => $admin['id'],
        ]);
        flash('success', 'Auction blacklist added');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=auction_blacklist');
    }

    if ($action === 'add_address' && $id) {
        Db::insert('participant_addresses', [
            'participant_id' => $id,
            'address_type' => (string) post('address_type', 'Other'),
            'address' => (string) post('address'),
            'pincode' => (string) post('pincode'),
            'state' => (string) post('state'),
            'city' => (string) post('city'),
            'is_default' => checkbox_int('is_default'),
        ]);
        flash('success', 'Address added');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=addresses');
    }

    if ($action === 'add_comm' && $id) {
        Db::insert('communication_logs', [
            'participant_id' => $id,
            'channel' => (string) post('channel', 'email'),
            'subject' => (string) post('subject'),
            'body' => (string) post('body'),
            'status' => 'logged',
            'created_by' => $admin['id'],
        ]);
        flash('success', 'Communication logged');
        redirect('index.php?page=participant_edit&id=' . $id . '&tab=communication');
    }

    if ($action === 'toggle_lock' && $id) {
        $p = Db::fetch('SELECT is_locked FROM participants WHERE id = ?', [$id]);
        Db::update('participants', ['is_locked' => $p['is_locked'] ? 0 : 1], 'id = :id', ['id' => $id]);
        flash('success', 'Lock status updated');
        redirect('index.php?page=participant_edit&id=' . $id);
    }
}

$p = $id ? Db::fetch('SELECT * FROM participants WHERE id = ?', [$id]) : null;
if ($id && !$p) {
    flash('error', 'Participant not found');
    redirect('index.php?page=participants');
}
if ($id) {
    ensure_wallet($id);
}

$docs = $id ? Db::fetchAll('SELECT * FROM participant_documents WHERE participant_id = ?', [$id]) : [];
$docsByType = [];
foreach ($docs as $d) {
    $docsByType[$d['doc_type']] = $d;
}
$wallet = $id ? Db::fetch('SELECT * FROM participant_wallets WHERE participant_id = ?', [$id]) : null;
$txns = $id ? Db::fetchAll('SELECT t.*, u.name AS added_by_name FROM wallet_transactions t LEFT JOIN users u ON u.id = t.added_by WHERE participant_id = ? ORDER BY id DESC', [$id]) : [];
$fees = $id ? Db::fetchAll('SELECT * FROM fee_history WHERE participant_id = ? ORDER BY id DESC', [$id]) : [];
$deposits = $id ? Db::fetchAll('SELECT * FROM deposit_history WHERE participant_id = ? ORDER BY id DESC', [$id]) : [];
$groups = Db::fetchAll('SELECT g.*, (SELECT COUNT(*) FROM group_participants gp WHERE gp.group_id = g.id) AS participant_count FROM buyer_groups g ORDER BY g.id');
$myGroups = $id ? array_column(Db::fetchAll('SELECT group_id FROM group_participants WHERE participant_id = ?', [$id]), 'group_id') : [];
$accounts = $id ? Db::fetchAll('SELECT * FROM accounts WHERE participant_id = ?', [$id]) : [];
$refunds = $id ? Db::fetchAll('SELECT * FROM refunds WHERE participant_id = ? ORDER BY id DESC', [$id]) : [];
$prefs = $id ? Db::fetch('SELECT * FROM participant_preferences WHERE participant_id = ?', [$id]) : null;
$sellerBl = $id ? Db::fetchAll('SELECT * FROM seller_blacklist WHERE participant_id = ?', [$id]) : [];
$auctionBl = $id ? Db::fetchAll('SELECT ab.*, a.auction_name FROM auction_blacklist ab LEFT JOIN auctions a ON a.id = ab.auction_id WHERE participant_id = ?', [$id]) : [];
$addresses = $id ? Db::fetchAll('SELECT * FROM participant_addresses WHERE participant_id = ?', [$id]) : [];
$comms = $id ? Db::fetchAll('SELECT * FROM communication_logs WHERE participant_id = ? ORDER BY id DESC', [$id]) : [];
$auctionsList = Db::fetchAll('SELECT id, auction_name FROM auctions ORDER BY id DESC LIMIT 100');
$bidStats = $id ? Db::fetch(
    'SELECT COUNT(*) AS total_bid_count,
      COALESCE(SUM(CASE WHEN a.business_type = "Bank" THEN b.amount ELSE 0 END),0) AS gmv_bank,
      COALESCE(SUM(CASE WHEN a.business_type = "Insurance" THEN b.amount ELSE 0 END),0) AS gmv_ins,
      COALESCE(AVG(b.amount),0) AS avg_win
     FROM bids b
     INNER JOIN vehicles v ON v.id = b.vehicle_id
     LEFT JOIN auctions a ON a.id = v.auction_id
     INNER JOIN auction_vehicle_stats st ON st.vehicle_id = v.id AND st.winner_id = b.participant_id AND st.winner_bid = b.amount
     WHERE b.participant_id = ?',
    [$id]
) : null;

$subTab = (string) get('sub', 'wallet');

admin_render('participant_edit', compact(
    'admin', 'page', 'p', 'id', 'tab', 'staff', 'states', 'docTypes', 'docsByType',
    'wallet', 'txns', 'fees', 'deposits', 'groups', 'myGroups', 'accounts', 'refunds',
    'prefs', 'sellerBl', 'auctionBl', 'addresses', 'comms', 'auctionsList', 'bidStats', 'subTab'
) + [
    'page' => 'participants',
    'pageTitle' => 'Manage Participants',
]);
