<?php
declare(strict_types=1);

/**
 * Cron runner — schedule every minute in CyberPanel:
 * * * * * * php /home/USER/public_html/gaadi2/cron.php
 */
require_once __DIR__ . '/app/helpers.php';
bootstrap_app();
require_once base_path('app/services/BidService.php');
require_once base_path('app/services/MailService.php');
require_once base_path('app/services/PostAuctionService.php');

if (!is_installed()) {
    fwrite(STDERR, "Not installed\n");
    exit(1);
}

$closed = BidService::closeEndedVehicles();
$mails = MailService::processDueAcr();

// Activate vehicles whose start_date passed
$activated = Db::fetchAll("SELECT id FROM vehicles WHERE status='draft' AND start_date IS NOT NULL AND start_date <= NOW() AND (end_date IS NULL OR end_date > NOW())");
foreach ($activated as $r) {
    Db::update('vehicles', ['status' => 'live'], 'id = :id', ['id' => $r['id']]);
}

$msg = date('c') . " closed={$closed} acr_mails={$mails} activated=" . count($activated) . "\n";
file_put_contents(base_path('storage/cron.log'), $msg, FILE_APPEND);
echo $msg;
