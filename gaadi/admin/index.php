<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once base_path('app/services/BidService.php');
require_once base_path('app/services/ExcelImportService.php');
require_once base_path('app/services/MailService.php');
require_once base_path('app/services/PostAuctionService.php');
require_once base_path('app/services/LmsService.php');
require_once base_path('app/services/MediaService.php');
require_once base_path('app/services/ImageService.php');

$admin = Auth::requireAdmin();
$page = (string) get('page', 'auctions');

switch ($page) {
    case 'dashboard':
        $stats = [
            'auctions' => (int) (Db::fetch('SELECT COUNT(*) c FROM auctions')['c'] ?? 0),
            'vehicles' => (int) (Db::fetch('SELECT COUNT(*) c FROM vehicles')['c'] ?? 0),
            'live' => (int) (Db::fetch("SELECT COUNT(*) c FROM vehicles WHERE status='live'")['c'] ?? 0),
            'participants' => (int) (Db::fetch('SELECT COUNT(*) c FROM participants')['c'] ?? 0),
            'bids' => (int) (Db::fetch('SELECT COUNT(*) c FROM bids')['c'] ?? 0),
        ];
        admin_render('dashboard', compact('admin', 'page', 'stats') + ['pageTitle' => 'Dashboard']);
        break;

    case 'auctions':
        require __DIR__ . '/pages/auctions.php';
        break;
    case 'auction_edit':
        require __DIR__ . '/pages/auction_edit.php';
        break;
    case 'vehicles':
        require __DIR__ . '/pages/vehicles.php';
        break;
    case 'vehicle_edit':
        require __DIR__ . '/pages/vehicle_edit.php';
        break;
    case 'live_board':
        require __DIR__ . '/pages/live_board.php';
        break;
    case 'participants':
        require __DIR__ . '/pages/participants.php';
        break;
    case 'participant_edit':
        require __DIR__ . '/pages/participant_edit.php';
        break;
    case 'masters':
        require __DIR__ . '/pages/masters.php';
        break;
    case 'inventory_upload':
        require __DIR__ . '/pages/inventory_upload.php';
        break;
    case 'post_auctions':
        require __DIR__ . '/pages/post_auctions.php';
        break;
    case 'post_auction_action':
        require __DIR__ . '/pages/post_auction_action.php';
        break;
    case 'lms_leads':
        require __DIR__ . '/pages/lms_leads.php';
        break;
    case 'lms_lead_edit':
        require __DIR__ . '/pages/lms_lead_edit.php';
        break;
    case 'lms_onboarded':
        require __DIR__ . '/pages/lms_onboarded.php';
        break;
    case 'ajax':
        require __DIR__ . '/pages/ajax.php';
        break;
    default:
        flash('error', 'Page not found');
        redirect('index.php');
}
