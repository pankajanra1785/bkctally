<?php
/** @var array $admin */
/** @var string $pageTitle */
/** @var string $content */
$siteName = brand_name();
$logo = brand_logo_url();
$base = rtrim((string) config('base_url', ''), '/');
$asset = $base . '/assets';
$p = $page ?? '';
$isAdminMenu = in_array($p, ['participants', 'participant_edit', 'masters', 'dashboard', 'live_board', 'inventory_upload'], true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitle ?? 'Admin') ?> — <?= e($siteName) ?></title>
  <link rel="icon" href="<?= e($logo) ?>" type="image/png">
  <link rel="stylesheet" href="<?= e($asset) ?>/css/admin.css">
</head>
<body>
<header class="admin-header">
  <a class="logo logo-img" href="index.php" aria-label="<?= e($siteName) ?> Admin">
    <img src="<?= e($logo) ?>" alt="<?= e($siteName) ?>" width="170" height="48">
    <span class="logo-admin-badge">Admin</span>
  </a>
  <nav class="admin-nav">
    <a href="index.php?page=vehicles" class="<?= $p === 'vehicles' ? 'active' : '' ?>">Vehicles</a>
    <a href="index.php?page=auctions" class="<?= in_array($p, ['auctions', 'auction_edit'], true) ? 'active' : '' ?>">Auctions</a>
    <a href="index.php?page=post_auctions" class="<?= in_array($p, ['post_auctions', 'post_auction_action'], true) ? 'active' : '' ?>">Post Auctions</a>
    <div class="nav-dropdown <?= $p === 'lms' ? 'active' : '' ?>">
      <button type="button" class="nav-drop-btn <?= $p === 'lms' ? 'active' : '' ?>">LMS ▾</button>
      <div class="nav-drop-menu">
        <a href="index.php?page=lms_leads">Newly Generated Leads</a>
        <a href="index.php?page=lms_onboarded">Newly Onboarded Buyers</a>
      </div>
    </div>
    <div class="nav-dropdown nav-mega <?= $isAdminMenu ? 'active' : '' ?>">
      <button type="button" class="nav-drop-btn <?= $isAdminMenu ? 'active' : '' ?>">Administrations ▾</button>
      <div class="nav-drop-menu nav-mega-menu">
        <div class="nav-mega-col">
          <a href="index.php?page=participants">Manage Participants</a>
          <a href="index.php?page=masters&section=groups">Manage Groups</a>
          <a href="index.php?page=masters&section=mmv">Manage MMV</a>
          <a href="index.php?page=masters&section=cities">Manage States</a>
          <a href="index.php?page=lms_leads">Buyer Discovery</a>
        </div>
        <div class="nav-mega-col">
          <a href="index.php?page=lms_leads">Calling</a>
          <a href="index.php?page=dashboard">Reports</a>
          <a href="index.php?page=live_board">Auction Monitoring</a>
          <a href="index.php?page=auctions&tab=expired">Expired Auction Monitoring</a>
          <a href="index.php?page=post_auctions">Communication Panel</a>
          <a href="index.php?page=masters&section=mmv">Manage OEMs</a>
        </div>
      </div>
    </div>
    <span class="user"><?= e($admin['name'] ?? '') ?></span>
    <a href="logout.php">Logout</a>
  </nav>
</header>
<main class="page-wrap">
  <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
  <?= $content ?? '' ?>
</main>
<footer class="admin-footer">
  <div class="admin-footer-brand">
    <img src="<?= e($logo) ?>" alt="" width="120" height="34">
    <div class="admin-footer-meta">
      <div>Call: <a href="<?= e(support_tel_href()) ?>"><?= e(support_phone()) ?></a> · Email: <a href="mailto:<?= e(support_email()) ?>"><?= e(support_email()) ?></a></div>
      <div><?= e(support_address()) ?></div>
    </div>
  </div>
  <div>&copy; <?= date('Y') ?> <?= e($siteName) ?>. All rights reserved. · <a href="https://gaadiexperts.com/" target="_blank" rel="noopener">gaadiexperts.com</a></div>
</footer>
<script src="<?= e($asset) ?>/js/app.js"></script>
<?= $scripts ?? '' ?>
</body>
</html>
