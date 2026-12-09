<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/helpers.php';
bootstrap_app();
require_once base_path('app/services/BidService.php');

if (!is_installed()) {
    header('Location: ../install.php');
    exit;
}

function front_render(string $view, array $vars = []): void
{
    extract($vars);
    ob_start();
    require base_path('templates/front/' . $view . '.php');
    $content = ob_get_clean();
    require base_path('templates/front/layout.php');
}

$page = (string) get('page', 'home');

if ($page === 'logout') {
    Auth::logoutBuyer();
    flash('success', 'Logged out');
    redirect('index.php');
}

if ($page === 'login') {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        if (Auth::attemptBuyer(trim((string) post('login')), (string) post('password'))) {
            redirect('index.php?page=auctions');
        }
        $error = 'Invalid login credentials';
    }
    front_render('login', ['page' => 'login', 'pageTitle' => 'Buyer Login', 'error' => $error]);
    exit;
}

if ($page === 'place_bid' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $buyer = Auth::requireBuyer();
    verify_csrf();
    $vid = (int) post('vehicle_id');
    $amount = (float) post('amount');
    $res = BidService::placeBid($vid, (int) $buyer['id'], $amount);
    if ($res['ok']) {
        flash('success', 'Bid placed successfully');
    } else {
        flash('error', $res['error'] ?? 'Bid failed');
    }
    redirect('index.php?page=vehicle&id=' . $vid);
}

if ($page === 'home') {
    $auctions = Db::fetchAll(
        "SELECT a.*,
                (SELECT COUNT(*) FROM vehicles v WHERE v.auction_id=a.id AND v.status='live') AS live_count,
                (SELECT COUNT(*) FROM vehicles v2 WHERE v2.auction_id=a.id) AS vehicle_count
         FROM auctions a
         WHERE a.status IN ('active','draft')
         ORDER BY live_count DESC, a.end_date ASC, a.id DESC"
    );
    front_render('home', [
        'page' => 'home',
        'pageTitle' => 'Home',
        'auctions' => $auctions,
    ]);
    exit;
}

if ($page === 'auctions') {
    $tab = (string) get('tab', 'live');
    if (!in_array($tab, ['live', 'upcoming', 'all'], true)) {
        $tab = 'live';
    }
    $business = (string) get('business', 'All');
    $q = trim((string) get('q', ''));
    $perPage = (int) get('per_page', 50);
    if (!in_array($perPage, [25, 50, 100, 200], true)) {
        $perPage = 50;
    }
    $pageNum = max(1, (int) get('p', 1));

    $where = ["a.status IN ('active','draft')"];
    $params = [];

    if ($business !== '' && strcasecmp($business, 'All') !== 0) {
        $where[] = 'a.business_type = ?';
        $params[] = $business;
    }
    if ($q !== '') {
        $where[] = '(a.auction_name LIKE ? OR a.client_name LIKE ? OR a.region LIKE ? OR CAST(a.id AS CHAR) LIKE ?)';
        $like = '%' . $q . '%';
        array_push($params, $like, $like, $like, $like);
    }

    // Time-bucket filters (scalable for many auctions)
    if ($tab === 'live') {
        $where[] = "(
            (a.end_date IS NULL OR a.end_date >= NOW())
            AND (a.start_date IS NULL OR a.start_date <= NOW())
            AND a.status = 'active'
        )";
    } elseif ($tab === 'upcoming') {
        $where[] = '(a.start_date IS NOT NULL AND a.start_date > NOW())';
    }

    $whereSql = implode(' AND ', $where);

    $countSql = "SELECT COUNT(*) c FROM auctions a WHERE $whereSql";
    $total = (int) (Db::fetch($countSql, $params)['c'] ?? 0);
    $pager = paginate($total, $pageNum, $perPage);

    // Tab counts (lightweight, same business/search filters without tab)
    $baseWhere = ["a.status IN ('active','draft')"];
    $baseParams = [];
    if ($business !== '' && strcasecmp($business, 'All') !== 0) {
        $baseWhere[] = 'a.business_type = ?';
        $baseParams[] = $business;
    }
    if ($q !== '') {
        $baseWhere[] = '(a.auction_name LIKE ? OR a.client_name LIKE ? OR a.region LIKE ? OR CAST(a.id AS CHAR) LIKE ?)';
        $like = '%' . $q . '%';
        array_push($baseParams, $like, $like, $like, $like);
    }
    $baseSql = implode(' AND ', $baseWhere);
    $tabCounts = [
        'all' => (int) (Db::fetch("SELECT COUNT(*) c FROM auctions a WHERE $baseSql", $baseParams)['c'] ?? 0),
        'live' => (int) (Db::fetch(
            "SELECT COUNT(*) c FROM auctions a WHERE $baseSql
             AND (a.end_date IS NULL OR a.end_date >= NOW())
             AND (a.start_date IS NULL OR a.start_date <= NOW())
             AND a.status = 'active'",
            $baseParams
        )['c'] ?? 0),
        'upcoming' => (int) (Db::fetch(
            "SELECT COUNT(*) c FROM auctions a WHERE $baseSql AND a.start_date IS NOT NULL AND a.start_date > NOW()",
            $baseParams
        )['c'] ?? 0),
    ];

    $auctions = Db::fetchAll(
        "SELECT a.*,
            (SELECT COUNT(*) FROM vehicles v WHERE v.auction_id = a.id) AS vehicle_count,
            (SELECT COUNT(*) FROM vehicles v WHERE v.auction_id = a.id AND v.status = 'live') AS live_count
         FROM auctions a
         WHERE $whereSql
         ORDER BY
            CASE WHEN a.end_date IS NULL THEN 1 ELSE 0 END,
            a.end_date ASC,
            a.id DESC
         LIMIT {$pager['per_page']} OFFSET {$pager['offset']}",
        $params
    );

    // Remaining time labels
    foreach ($auctions as &$a) {
        $end = !empty($a['end_date']) ? strtotime((string) $a['end_date']) : false;
        $start = !empty($a['start_date']) ? strtotime((string) $a['start_date']) : false;
        $now = time();
        if ($start && $start > $now) {
            $a['_bucket'] = 'upcoming';
            $diff = $start - $now;
        } elseif ($end && $end < $now) {
            $a['_bucket'] = 'ended';
            $diff = 0;
        } else {
            $a['_bucket'] = 'live';
            $diff = $end ? max(0, $end - $now) : 0;
        }
        if ($diff <= 0) {
            $a['_remaining'] = $a['_bucket'] === 'ended' ? 'Ended' : '—';
        } else {
            $d = intdiv($diff, 86400);
            $h = intdiv($diff % 86400, 3600);
            $m = intdiv($diff % 3600, 60);
            $a['_remaining'] = $d > 0 ? sprintf('%02dd %02dh', $d, $h) : sprintf('%02dh %02dm', $h, $m);
        }
    }
    unset($a);

    front_render('auctions', [
        'page' => 'auctions',
        'pageTitle' => 'Auctions',
        'auctions' => $auctions,
        'tab' => $tab,
        'business' => $business,
        'q' => $q,
        'perPage' => $perPage,
        'pager' => $pager,
        'tabCounts' => $tabCounts,
    ]);
    exit;
}

if ($page === 'vehicles') {
    $auctionId = (int) get('auction_id', 0);
    $auction = $auctionId ? Db::fetch('SELECT * FROM auctions WHERE id = ?', [$auctionId]) : null;
    $where = ["v.status = 'live'"];
    $params = [];
    if ($auctionId) {
        $where[] = 'v.auction_id = ?';
        $params[] = $auctionId;
    }
    $q = trim((string) get('q', ''));
    if ($q !== '') {
        $where[] = '(v.make LIKE ? OR v.model LIKE ? OR v.reg_no LIKE ?)';
        $params[] = "%$q%";
        $params[] = "%$q%";
        $params[] = "%$q%";
    }
    $rows = Db::fetchAll(
        'SELECT v.*, st.highest_bid, st.bid_count,
          (SELECT COALESCE(vi.thumb_path, vi.file_path) FROM vehicle_images vi WHERE vi.vehicle_id=v.id ORDER BY is_default DESC, sort_order LIMIT 1) AS thumb,
          (SELECT COUNT(*) FROM vehicle_images vi2 WHERE vi2.vehicle_id=v.id) AS photo_count
         FROM vehicles v
         LEFT JOIN auction_vehicle_stats st ON st.vehicle_id=v.id
         WHERE ' . implode(' AND ', $where) . '
         ORDER BY v.end_date ASC LIMIT 50',
        $params
    );
    front_render('vehicles', [
        'pageTitle' => $auction['auction_name'] ?? 'Live Vehicles',
        'auction' => $auction,
        'rows' => $rows,
        'q' => $q,
        'auctionId' => $auctionId,
    ]);
    exit;
}

if ($page === 'vehicle') {
    $id = (int) get('id', 0);
    $v = Db::fetch('SELECT v.*, a.auction_name, a.terms_conditions, a.show_tnc FROM vehicles v LEFT JOIN auctions a ON a.id=v.auction_id WHERE v.id=?', [$id]);
    if (!$v) {
        flash('error', 'Vehicle not found');
        redirect('index.php');
    }
    $images = Db::fetchAll('SELECT * FROM vehicle_images WHERE vehicle_id=? ORDER BY sort_order,id', [$id]);
    BidService::refreshStats($id);
    $stats = Db::fetch('SELECT * FROM auction_vehicle_stats WHERE vehicle_id=?', [$id]) ?: [];
    $myBids = [];
    if ($buyer = Auth::buyer()) {
        $myBids = Db::fetchAll('SELECT * FROM bids WHERE vehicle_id=? AND participant_id=? ORDER BY id DESC LIMIT 10', [$id, $buyer['id']]);
    }
    front_render('vehicle_detail', [
        'pageTitle' => vehicle_title($v),
        'v' => $v,
        'images' => $images,
        'stats' => $stats,
        'myBids' => $myBids,
    ]);
    exit;
}

if ($page === 'account') {
    $buyer = Auth::requireBuyer();
    $p = Db::fetch('SELECT * FROM participants WHERE id=?', [$buyer['id']]);
    $wallet = Db::fetch('SELECT * FROM participant_wallets WHERE participant_id=?', [$buyer['id']]);
    $bids = Db::fetchAll(
        'SELECT b.*, v.make, v.model, v.reg_no, v.public_vid FROM bids b JOIN vehicles v ON v.id=b.vehicle_id WHERE b.participant_id=? ORDER BY b.id DESC LIMIT 50',
        [$buyer['id']]
    );
    front_render('account', [
        'page' => 'account',
        'pageTitle' => 'My Account',
        'p' => $p,
        'wallet' => $wallet,
        'bids' => $bids,
    ]);
    exit;
}

$staticPages = [
    'about' => ['About Us', 'about'],
    'contact' => ['Contact Us', 'contact'],
    'how_it_works' => ['How It Works', 'how_it_works'],
    'terms' => ['Terms & Conditions', 'terms'],
    'privacy' => ['Privacy Policy', 'privacy'],
    'faq' => ['FAQ', 'faq'],
];

if (isset($staticPages[$page])) {
    $sent = false;
    $mailtoLaunch = null;
    if ($page === 'contact' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $name = trim((string) post('name', ''));
        $mobile = trim((string) post('mobile', ''));
        $emailFrom = trim((string) post('email', ''));
        $message = trim((string) post('message', ''));
        if ($name !== '' && $mobile !== '' && $emailFrom !== '' && $message !== '' && filter_var($emailFrom, FILTER_VALIDATE_EMAIL)) {
            $to = support_email();
            $subject = brand_name() . ' website enquiry from ' . $name;
            $body = "Name: {$name}\nMobile: {$mobile}\nEmail: {$emailFrom}\n\n{$message}\n";
            @mail($to, $subject, $body, 'From: ' . $emailFrom . "\r\nReply-To: " . $emailFrom);
            $mailtoLaunch = 'mailto:' . $to
                . '?subject=' . rawurlencode($subject)
                . '&body=' . rawurlencode($body);
            $sent = true;
            $_POST = [];
        } else {
            flash('error', 'Please fill all contact fields with a valid email.');
        }
    }
    front_render($staticPages[$page][1], [
        'page' => $page,
        'pageTitle' => $staticPages[$page][0],
        'metaDescription' => brand_name() . ' — ' . $staticPages[$page][0] . '. Bank & insurance vehicle auctions in India. Call ' . support_phone() . '.',
        'sent' => $sent,
        'mailtoLaunch' => $mailtoLaunch,
    ]);
    exit;
}

flash('error', 'Page not found');
redirect('index.php');
