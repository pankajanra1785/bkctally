<?php
declare(strict_types=1);

PostAuctionService::ensureSchema();

$vehicleId = (int) (get('vehicle_id', 0) ?: post('vehicle_id', 0));
$formActionUrl = 'index.php?page=post_auction_action&vehicle_id=' . $vehicleId;

$vehicle = $vehicleId
    ? Db::fetch(
        'SELECT v.*, a.auction_name, a.business_type, a.terms_conditions,
                s.seller_name
         FROM vehicles v
         LEFT JOIN auctions a ON a.id = v.auction_id
         LEFT JOIN sellers s ON s.id = v.seller_id
         WHERE v.id = ?',
        [$vehicleId]
    )
    : null;

if (!$vehicle) {
    flash('error', 'Vehicle not found');
    redirect('index.php?page=post_auctions');
}

BidService::refreshStats($vehicleId);

$needsSync = empty($vehicle['post_status']) || (string) $vehicle['post_status'] === '';
if ($needsSync) {
    $isEnded = in_array((string) $vehicle['status'], ['ended', 'sold', 'hold'], true);
    $pastEnd = !empty($vehicle['end_date']) && strtotime((string) $vehicle['end_date']) < time();
    if ($isEnded || $pastEnd) {
        if (!$isEnded) {
            Db::update('vehicles', ['status' => 'ended'], 'id = :id', ['id' => $vehicleId]);
        }
        PostAuctionService::syncEndedVehicle($vehicleId);
        $vehicle = Db::fetch(
            'SELECT v.*, a.auction_name, a.business_type, a.terms_conditions,
                    s.seller_name
             FROM vehicles v
             LEFT JOIN auctions a ON a.id = v.auction_id
             LEFT JOIN sellers s ON s.id = v.seller_id
             WHERE v.id = ?',
            [$vehicleId]
        ) ?: $vehicle;
    }
}

$stats = Db::fetch('SELECT * FROM auction_vehicle_stats WHERE vehicle_id = ?', [$vehicleId]) ?: [];
$topBids = Db::fetchAll(
    'SELECT b.*, p.participant_name, p.registered_mobile, p.email AS buyer_email FROM bids b
     JOIN participants p ON p.id = b.participant_id
     WHERE b.vehicle_id = ? ORDER BY b.amount DESC, b.id ASC LIMIT 10',
    [$vehicleId]
);
$winner = !empty($stats['winner_id']) ? Db::fetch('SELECT * FROM participants WHERE id = ?', [$stats['winner_id']]) : null;
$showQuote = (int) get('quote', 0);
$showPublish = (int) get('publish_modal', 0);
$quote = Db::fetch('SELECT * FROM quotes WHERE vehicle_id = ? ORDER BY id DESC LIMIT 1', [$vehicleId]);
$lastAction = Db::fetch('SELECT * FROM post_auction_actions WHERE vehicle_id = ? ORDER BY id DESC LIMIT 1', [$vehicleId]);
$statuses = PostAuctionService::statuses();

/**
 * CarDekho-style Normal Quote HTML (client-critical template).
 */
if (!function_exists('build_quote_html')) {
function build_quote_html(array $vehicle, float $win, float $r1, float $r2, string $rc, array $contacts = []): string
{
    $site = htmlspecialchars((string) setting('site_name', 'Gaadi Experts'));
    $title = htmlspecialchars(vehicle_title($vehicle));
    $reg = htmlspecialchars((string) ($vehicle['reg_no'] ?? ''));
    $rcSafe = htmlspecialchars($rc !== '' ? $rc : 'N/A');
    $bd = htmlspecialchars((string) ($contacts['bd'] ?? $vehicle['bd_manager'] ?? 'N/A'));
    $exec = htmlspecialchars((string) ($contacts['executive'] ?? $vehicle['executive'] ?? 'N/A'));
    $tl = htmlspecialchars((string) ($contacts['tl'] ?? $vehicle['cardekho_tl'] ?? 'N/A'));
    $rh = htmlspecialchars((string) ($contacts['rh'] ?? $vehicle['bd_regional_head'] ?? 'N/A'));
    $bdMob = htmlspecialchars((string) ($contacts['bd_mobile'] ?? setting('support_phone', '+91-9310083800')));
    $execMob = htmlspecialchars((string) ($contacts['exec_mobile'] ?? ''));
    $tlMob = htmlspecialchars((string) ($contacts['tl_mobile'] ?? ''));
    $rhMob = htmlspecialchars((string) ($contacts['rh_mobile'] ?? ''));

    return '<div class="quote-letter" style="font-family:Segoe UI,Arial,sans-serif;padding:8px 4px;color:#333;line-height:1.55">'
        . '<p>Dear Sir/Madam,<br>Greetings from ' . $site . ' Auctions,</p>'
        . '<p>Auction for the subject vehicle (<strong>' . $title . '</strong>, Reg: <strong>' . $reg . '</strong>) '
        . 'has been completed based on the photographs and information provided. Please find the quote as under:</p>'
        . '<table class="quote-table" border="1" cellpadding="10" cellspacing="0" style="border-collapse:collapse;width:100%;max-width:520px;margin:16px 0;border-color:#ccc">'
        . '<tr><td style="width:55%;background:#fafafa"><strong>RC Book Status</strong></td><td style="text-align:right">' . $rcSafe . '</td></tr>'
        . '<tr><td style="background:#fafafa"><strong>Winning Bid Amount</strong></td><td style="text-align:right">' . number_format($win, 2, '.', '') . '</td></tr>'
        . '<tr><td style="background:#fafafa"><strong>Runner 1 Bid Amount</strong></td><td style="text-align:right">' . number_format($r1, 2, '.', '') . '</td></tr>'
        . '<tr><td style="background:#fafafa"><strong>Runner 2 Bid Amount</strong></td><td style="text-align:right">' . number_format($r2, 2, '.', '') . '</td></tr>'
        . '<tr><td style="background:#fafafa"><strong>Quote Validity</strong></td><td style="text-align:right">90 Days</td></tr>'
        . '</table>'
        . '<p>Kindly approve the same. Thanking you for the opportunity given to us.</p>'
        . '<p>For any clarification, please contact:<br>'
        . 'BD Manager: ' . $bd . ($bdMob ? ' (' . $bdMob . ')' : '') . '<br>'
        . 'Executive: ' . $exec . ($execMob ? ' (' . $execMob . ')' : '') . '<br>'
        . 'Team Leader: ' . $tl . ($tlMob ? ' (' . $tlMob . ')' : '') . '<br>'
        . 'Business Development Regional Head: ' . $rh . ($rhMob ? ' (' . $rhMob . ')' : '')
        . '</p>'
        . '<p class="quote-rvsf" style="color:#f15a24;text-decoration:underline;font-size:13px;margin-top:18px">'
        . '*The above rate is from a non RVSF buyer. In case you need rate from RVSF buyer, do let us know on the same mail.'
        . '</p>'
        . '</div>';
}
} // end function_exists build_quote_html

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        verify_csrf();
        $action = (string) post('form_action', '');

        if ($action === 'set_post_status') {
            $st = (string) post('post_status');
            if (!isset($statuses[$st]) || $st === 'all') {
                flash('error', 'Invalid status');
            } else {
                PostAuctionService::setStatus($vehicleId, $st);
                flash('success', 'Status updated to ' . $statuses[$st]);
            }
            redirect($formActionUrl);
        }

        if ($action === 'save_next_step') {
            $finalBid = (float) post('final_bid');
            $finalBidder = (int) post('final_bidder_id');
            $adj = (float) post('adjustment_percent');
            $calcRaw = post('calculated_amount');
            $calc = $calcRaw !== null && $calcRaw !== ''
                ? (float) $calcRaw
                : ($finalBid * (1 + $adj / 100));
            $fee = (float) post('transaction_fee');
            $qc = (string) post('qc_status', 'QC Done');
            $actionType = (string) post('action_type', 'Schedule ACR');
            $publish = !empty(post('publish')) || $actionType === 'Publish bid to seller';

            $data = [
                'vehicle_id' => $vehicleId,
                'qc_status' => $qc,
                'action_type' => $actionType,
                'highest_bid' => (float) ($stats['highest_bid'] ?? 0),
                'final_bid' => $finalBid,
                'final_bidder_id' => $finalBidder ?: null,
                'adjustment_percent' => $adj,
                'calculated_amount' => $calc,
                'transaction_fee' => $fee,
                'action_date' => parse_dt((string) post('action_date')) ?: date('Y-m-d'),
                'approved_date' => parse_dt((string) post('approved_date')),
                'approved_by' => (string) post('approved_by'),
                'template_name' => (string) post('template_name', 'Normal Quote'),
                'acr_scheduled_at' => parse_dt((string) post('acr_scheduled_at')),
                'email_to' => (string) post('email_to'),
                'email_cc' => (string) post('email_cc'),
                'email_subject' => (string) post('email_subject'),
                'seller_comments' => (string) post('seller_comments'),
                'internal_comments' => (string) post('internal_comments'),
                'mail_status' => (stripos($actionType, 'not') !== false || stripos($actionType, "don't") !== false) ? 'skipped' : 'pending',
                'published' => 0,
                'created_by' => (int) ($admin['id'] ?? 0) ?: null,
            ];
            $paaId = Db::insert('post_auction_actions', $data);

            if ($qc === 'QC Hold') {
                PostAuctionService::setStatus($vehicleId, 'qc_hold');
            } else {
                PostAuctionService::setStatus($vehicleId, 'approval_pending', ['qc_status' => 'QC Done']);
            }

            $runner1 = $topBids[1]['amount'] ?? 0;
            $runner2 = $topBids[2]['amount'] ?? 0;
            $html = build_quote_html(
                $vehicle,
                $finalBid,
                (float) $runner1,
                (float) $runner2,
                (string) ($vehicle['rc_available'] ?? '')
            );
            Db::insert('quotes', [
                'vehicle_id' => $vehicleId,
                'post_action_id' => $paaId,
                'template_name' => $data['template_name'],
                'winning_bid' => $finalBid,
                'runner1_bid' => $runner1,
                'runner2_bid' => $runner2,
                'rc_book_status' => $vehicle['rc_available'] ?? null,
                'html_content' => $html,
                'created_by' => (int) ($admin['id'] ?? 0) ?: null,
            ]);

            // Generate Template / OK → open Normal Quote; if publish flagged open publish modal
            $redir = $formActionUrl . '&quote=1';
            if ($publish) {
                $redir .= '&publish_modal=1';
            }
            flash('success', 'Next step saved. Review Normal Quote.');
            redirect($redir);
        }

        if ($action === 'publish_quote') {
            $q = Db::fetch('SELECT * FROM quotes WHERE vehicle_id = ? ORDER BY id DESC LIMIT 1', [$vehicleId]);
            $paa = Db::fetch('SELECT * FROM post_auction_actions WHERE vehicle_id = ? ORDER BY id DESC LIMIT 1', [$vehicleId]);
            if (!$q) {
                flash('error', 'No quote to publish. Use Choose Next Step first.');
                redirect($formActionUrl);
            }
            $to = (string) ($paa['email_to'] ?? $vehicle['seller_email'] ?? $vehicle['contact_person_email'] ?? '');
            $cc = (string) ($paa['email_cc'] ?? $vehicle['acr_cc_email'] ?? '');
            $subject = (string) ($paa['email_subject'] ?? ('Quote for ' . vehicle_title($vehicle) . ' / ' . $vehicle['reg_no']));
            if ($to !== '') {
                MailService::send($to, $subject, (string) $q['html_content'], $cc);
            }
            if ($paa) {
                Db::update('post_auction_actions', [
                    'published' => 1,
                    'mail_status' => $to !== '' ? 'sent' : 'pending',
                ], 'id = :id', ['id' => (int) $paa['id']]);
            }
            PostAuctionService::setStatus($vehicleId, 'bid_approved', ['qc_status' => 'QC Done']);
            Db::insert('followups', [
                'vehicle_id' => $vehicleId,
                'note' => 'Published Normal Quote to seller' . ($to ? ' (' . $to . ')' : ''),
                'created_by' => (int) ($admin['id'] ?? 0) ?: null,
            ]);
            flash('success', 'Quote published to seller');
            redirect($formActionUrl . '&quote=1');
        }

        if ($action === 'add_followup') {
            $note = trim((string) post('note'));
            if ($note === '') {
                flash('error', 'Follow up note is required');
            } else {
                Db::insert('followups', [
                    'vehicle_id' => $vehicleId,
                    'note' => $note,
                    'created_by' => (int) ($admin['id'] ?? 0) ?: null,
                ]);
                flash('success', 'Follow up added');
            }
            redirect($formActionUrl);
        }

        if ($action === 'share_payment_detail') {
            $link = trim((string) post('payment_link', ''));
            $note = trim((string) post('payment_note', 'Payment details shared with buyer'));
            if ($winner && !empty($winner['email'])) {
                $body = '<p>Dear ' . e($winner['participant_name']) . ',</p>'
                    . '<p>Payment details for vehicle <strong>' . e(vehicle_title($vehicle)) . '</strong> (Reg: ' . e($vehicle['reg_no']) . ').</p>'
                    . ($link ? '<p>Payment link: <a href="' . e($link) . '">' . e($link) . '</a></p>' : '')
                    . '<p>' . e($note) . '</p>';
                MailService::send((string) $winner['email'], 'Payment details — ' . vehicle_title($vehicle), $body);
            }
            PostAuctionService::setStatus($vehicleId, 'payment_detail_shared');
            Db::insert('followups', [
                'vehicle_id' => $vehicleId,
                'note' => 'Payment detail shared' . ($link ? ': ' . $link : ''),
                'created_by' => (int) ($admin['id'] ?? 0) ?: null,
            ]);
            flash('success', 'Payment detail shared');
            redirect($formActionUrl);
        }

        flash('error', 'Unknown action: ' . $action);
        redirect($formActionUrl);
    } catch (Throwable $e) {
        flash('error', 'Action failed: ' . $e->getMessage());
        redirect($formActionUrl);
    }
}

$followups = Db::fetchAll(
    'SELECT f.*, u.name AS uname FROM followups f LEFT JOIN users u ON u.id = f.created_by WHERE vehicle_id = ? ORDER BY id DESC',
    [$vehicleId]
);

$pipeline = [
    'no_bids' => ['qc_pending' => 'Start QC'],
    'qc_pending' => ['qc_hold' => 'Put QC Hold'],
    'qc_done' => ['bid_rejected' => 'Reject Bid'],
    'qc_hold' => ['qc_pending' => 'Resume QC'],
    'approval_pending' => ['bid_approved' => 'Approve Bid', 'bid_rejected' => 'Reject Bid'],
    'bid_approved' => ['payment_detail_shared' => 'Share Payment Detail'],
    'payment_detail_shared' => ['vehicle_payment_paid' => 'Mark Payment Paid', 'payment_received' => 'Payment Received'],
    'vehicle_payment_paid' => ['vehicle_delivered' => 'Mark Delivered', 'payment_received' => 'Payment Received'],
    'payment_received' => ['vehicle_delivered' => 'Mark Delivered'],
    'vehicle_delivered' => [],
    'bid_rejected' => ['qc_pending' => 'Reopen QC'],
];
$currentPost = (string) ($vehicle['post_status'] ?? '');
if ($currentPost === '' || !isset($statuses[$currentPost])) {
    $currentPost = ((int) ($stats['bid_count'] ?? 0) > 0) ? 'qc_pending' : 'no_bids';
}
$nextActions = $pipeline[$currentPost] ?? [];

// Refresh quote after possible insert redirect
$quote = Db::fetch('SELECT * FROM quotes WHERE vehicle_id = ? ORDER BY id DESC LIMIT 1', [$vehicleId]);

admin_render('post_auction_action', [
    'admin' => $admin,
    'page' => 'post_auctions',
    'pageTitle' => 'Post Auction — ' . vehicle_title($vehicle),
    'vehicle' => $vehicle,
    'vehicleId' => $vehicleId,
    'formActionUrl' => $formActionUrl,
    'stats' => $stats,
    'topBids' => $topBids,
    'winner' => $winner,
    'quote' => $quote,
    'showQuote' => $showQuote,
    'showPublish' => $showPublish,
    'followups' => $followups,
    'lastAction' => $lastAction,
    'statuses' => $statuses,
    'currentPost' => $currentPost,
    'nextActions' => $nextActions,
]);
