<?php
/** @var array $stats */
$pageTitle = $pageTitle ?? 'Dashboard';
?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Dashboard</h1>
    <div class="breadcrumb"><a href="index.php">Home</a> / Dashboard</div>
  </div>
  <div>
    <a class="btn btn-orange" href="index.php?page=auction_edit">+ Create Auction</a>
    <a class="btn" href="index.php?page=live_board">Live Board</a>
  </div>
</div>

<div class="auc-actions" style="margin-bottom:16px">
  <a class="auc-chip auc-chip-accent" href="index.php?page=auctions">Auctions</a>
  <a class="auc-chip" href="index.php?page=vehicles">Vehicles</a>
  <a class="auc-chip" href="index.php?page=post_auctions">Post Auctions</a>
  <a class="auc-chip" href="index.php?page=participants">Participants</a>
  <a class="auc-chip" href="index.php?page=lms_leads">LMS Leads</a>
  <a class="auc-chip" href="index.php?page=lms_onboarded">Onboarded Buyers</a>
  <a class="auc-chip" href="index.php?page=inventory_upload">Inventory Upload</a>
</div>

<div class="summary-grid" style="grid-template-columns:repeat(5,1fr)">
  <a class="item" href="index.php?page=auctions" style="text-decoration:none;color:inherit">
    <div class="val"><?= (int) $stats['auctions'] ?></div>
    <div class="lbl">Auctions</div>
  </a>
  <a class="item" href="index.php?page=vehicles" style="text-decoration:none;color:inherit">
    <div class="val"><?= (int) $stats['vehicles'] ?></div>
    <div class="lbl">Vehicles</div>
  </a>
  <a class="item" href="index.php?page=live_board" style="text-decoration:none;color:inherit">
    <div class="val text-orange"><?= (int) $stats['live'] ?></div>
    <div class="lbl">Live Vehicles</div>
  </a>
  <a class="item" href="index.php?page=participants" style="text-decoration:none;color:inherit">
    <div class="val"><?= (int) $stats['participants'] ?></div>
    <div class="lbl">Participants</div>
  </a>
  <div class="item">
    <div class="val"><?= (int) $stats['bids'] ?></div>
    <div class="lbl">Bids</div>
  </div>
</div>
