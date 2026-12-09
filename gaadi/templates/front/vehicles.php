<?php
$base = rtrim((string) config('base_url'), '/');
?>
<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
  <div>
    <h1 class="page-title"><?= e($pageTitle) ?></h1>
    <div class="breadcrumb">
      Home / <?= e($auction['auction_name'] ?? 'Vehicles') ?>
      <?php if ($auction && !empty($auction['end_date'])): ?> · End Date : <?= e(dt_fmt($auction['end_date'])) ?> · Format : <?= e($auction['format']) ?><?php endif; ?>
    </div>
  </div>
  <form method="get" style="display:flex;gap:8px">
    <input type="hidden" name="page" value="vehicles">
    <input type="hidden" name="auction_id" value="<?= (int)$auctionId ?>">
    <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Search">
    <button class="btn btn-orange">search</button>
    <a class="btn" href="index.php?page=vehicles&auction_id=<?= (int)$auctionId ?>">reset</a>
  </form>
</div>

<?php foreach ($rows as $r): ?>
<div class="vehicle-row">
  <div class="vehicle-thumb">
    <?php if ($r['thumb']): ?>
      <img src="<?= e(media_url($r['thumb'])) ?>" alt="">
    <?php else: ?>
      <div style="height:160px;display:flex;align-items:center;justify-content:center;color:#999">No photo</div>
    <?php endif; ?>
    <div class="photo-count"><?= (int)$r['photo_count'] ?> photos</div>
    <a class="view-photos" href="index.php?page=vehicle&id=<?= (int)$r['id'] ?>">VIEW PHOTOS</a>
  </div>
  <div>
    <h2><?= e(vehicle_title($r)) ?></h2>
    <div class="meta-line"><?= e($r['city']?:'N/A') ?> | <?= e($r['public_vid']) ?> | RC: <?= e($r['rc_available']?:'N/A') ?> | <?= e(date_fmt($r['reg_date'])) ?></div>
    <div class="icon-grid">
      <div class="item"><span class="ico">📅</span><div>Year<br><strong><?= e((string)$r['make_year']) ?></strong></div></div>
      <div class="item"><span class="ico">🔢</span><div>Reg<br><strong><?= e($r['reg_no']) ?></strong></div></div>
      <div class="item"><span class="ico">⛽</span><div>Fuel<br><strong><?= e($r['fuel_type']?:'N/A') ?></strong></div></div>
      <div class="item"><span class="ico">🛣</span><div>Odo<br><strong><?= e($r['odometer']?:'N/A') ?></strong></div></div>
      <div class="item"><span class="ico">👤</span><div>Owner<br><strong><?= e($r['ownership']?:'N/A') ?></strong></div></div>
      <div class="item"><span class="ico">⚙</span><div>Gear<br><strong><?= e($r['transmission']?:'N/A') ?></strong></div></div>
    </div>
    <div class="action-bar">
      <a class="btn active" href="index.php?page=vehicle&id=<?= (int)$r['id'] ?>">Vehicle Details</a>
      <a class="btn" href="index.php?page=vehicle&id=<?= (int)$r['id'] ?>">View Photos</a>
    </div>
  </div>
  <div style="text-align:right">
    <div class="timer" data-countdown="<?= $r['end_date']?e(date('c',strtotime($r['end_date']))):'' ?>">—</div>
    <div>Highest: <strong style="color:#f15a24"><?= number_format((float)$r['highest_bid'],0) ?></strong></div>
    <div>Bids: <?= (int)$r['bid_count'] ?></div>
  </div>
</div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="panel">No live vehicles.</div><?php endif; ?>
