<?php
$base = rtrim((string) config('base_url'), '/');
$f = $filters;
$ids = array_map(fn($r) => (int)$r['id'], $rows);
?>
<div class="page-actions">
  <div>
    <h1 class="page-title"><?= e($pageTitle) ?></h1>
    <div class="breadcrumb">
      <?php if ($auction): ?>
        <a href="index.php?page=auction_edit&id=<?= (int)$auctionId ?>">Edit Vehicle Details</a>
        · End Date : <?= e(dt_fmt($auction['end_date'] ?? null)) ?>
        · Format : <?= e($auction['format'] ?? '') ?>
        · Active Bidders : <?= (int)$activeBidders ?>
      <?php else: ?>
        Home / Live Board
      <?php endif; ?>
    </div>
  </div>
</div>

<form method="get" class="panel">
  <input type="hidden" name="page" value="live_board">
  <input type="hidden" name="auction_id" value="<?= (int)$auctionId ?>">
  <div class="form-grid form-grid-5">
    <div class="form-group"><label>Make</label>
      <select class="form-control" name="make"><option value="">All</option>
        <?php foreach ($makes as $m): ?><option <?= $f['make']===$m['make']?'selected':'' ?>><?= e($m['make']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>Model</label><input class="form-control" name="model" value="<?= e($f['model']) ?>"></div>
    <div class="form-group"><label>Mfg. Year</label><input class="form-control" name="make_year" value="<?= e($f['make_year']) ?>"></div>
    <div class="form-group"><label>Zone</label>
      <select class="form-control" name="zone"><option value="">All</option>
        <?php foreach ($zones as $z): ?><option <?= $f['zone']===$z?'selected':'' ?>><?= $z ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group"><label>State</label><input class="form-control" name="state" value="<?= e($f['state']) ?>"></div>
    <div class="form-group"><label>City</label><input class="form-control" name="city" value="<?= e($f['city']) ?>"></div>
    <div class="form-group"><label>Reg No</label><input class="form-control" name="reg_no" value="<?= e($f['reg_no']) ?>"></div>
    <div class="form-group"><label>Vehicle Type</label><input class="form-control" name="vehicle_type" value="<?= e($f['vehicle_type']) ?>"></div>
    <div class="form-group"><label>Search</label><input class="form-control" name="q" value="<?= e($f['q']) ?>" placeholder="Search"></div>
    <div class="form-group"><label>&nbsp;</label>
      <button class="btn btn-orange" type="submit">search</button>
      <a class="btn" href="index.php?page=live_board&auction_id=<?= (int)$auctionId ?>">reset</a>
    </div>
  </div>
</form>

<?php foreach ($rows as $r): ?>
<div class="panel live-row" data-vid="<?= (int)$r['id'] ?>" style="display:grid;grid-template-columns:200px 1fr auto;gap:14px;align-items:start">
  <div class="vehicle-thumb" style="position:relative;background:#eee">
    <?php if ($r['thumb']): ?>
      <img src="<?= e(media_url($r['thumb'])) ?>" style="width:100%;height:140px;object-fit:cover" alt="">
    <?php else: ?>
      <div style="height:140px;display:flex;align-items:center;justify-content:center;color:#999">No image</div>
    <?php endif; ?>
    <div class="photo-count" style="position:absolute;top:6px;right:6px;background:rgba(0,0,0,.6);color:#fff;padding:2px 6px;font-size:11px"><?= (int)$r['photo_count'] ?> photos</div>
    <a class="btn btn-sm" style="display:block;text-align:center;background:#444;color:#fff;border:0" href="index.php?page=vehicle_edit&id=<?= (int)$r['id'] ?>">VIEW PHOTOS</a>
  </div>
  <div>
    <h2 style="margin:0 0 6px">
      <a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int)$r['id'] ?>"><?= e(vehicle_title($r)) ?></a>
    </h2>
    <div class="meta-line" style="color:#666;margin-bottom:8px">
      <?= e($r['city'] ?: 'N/A') ?> |
      <a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int)$r['id'] ?>"><?= e($r['public_vid']) ?></a> |
      RC: <?= e($r['rc_available'] ?: 'N/A') ?> | Reg Date: <?= e(date_fmt($r['reg_date'])) ?>
    </div>
    <div class="form-grid form-grid-3" style="font-size:13px">
      <div>📅 Year: <?= e((string)$r['make_year']) ?><br>🛣 Odo: <?= e($r['odometer'] ?: 'N/A') ?></div>
      <div>🔢 Reg: <a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int)$r['id'] ?>"><?= e($r['reg_no']) ?></a><br>👤 Ownership: <?= e($r['ownership'] ?: 'N/A') ?></div>
      <div>⛽ <?= e($r['fuel_type'] ?: 'N/A') ?><br>⚙ <?= e($r['transmission'] ?: 'N/A') ?></div>
    </div>
    <div class="action-bar" style="margin-top:10px;display:flex;gap:6px;flex-wrap:wrap">
      <a class="btn btn-orange btn-sm" href="index.php?page=vehicle_edit&id=<?= (int)$r['id'] ?>">Vehicle Details</a>
      <a class="btn btn-sm" href="index.php?page=vehicle_edit&id=<?= (int)$r['id'] ?>">Edit Vehicle Details</a>
      <a class="btn btn-sm" href="index.php?page=post_auction_action&vehicle_id=<?= (int)$r['id'] ?>">Post Auction</a>
      <?php if (!empty($r['hot_deal'])): ?><span class="btn btn-sm" style="background:#f15a24;color:#fff">Hot Deal</span><?php endif; ?>
    </div>
  </div>
  <div style="text-align:right;min-width:130px">
    <div class="text-orange js-timer" data-countdown="<?= $r['end_date'] ? e(date('c', strtotime($r['end_date']))) : '' ?>">—</div>
    <div>Highest: <strong class="text-orange js-high"><?= number_format((float)$r['highest_bid'],0) ?></strong></div>
    <div>Winner: <strong class="text-green js-win"><?= number_format((float)$r['winner_bid'],0) ?></strong></div>
    <div>Bids: <strong class="text-orange js-bids"><?= (int)$r['bid_count'] ?></strong> / Bidders: <strong class="text-orange js-bidders"><?= (int)$r['bidder_count'] ?></strong></div>
    <input type="checkbox" style="margin-top:8px">
  </div>
</div>
<?php endforeach; ?>
<?php if (!$rows): ?><div class="panel">No live vehicles found.</div><?php endif; ?>

<script>
(function(){
  const ids = <?= json_encode(array_values($ids)) ?>;
  if (!ids.length) return;
  async function poll(){
    try {
      const res = await fetch('index.php?page=ajax&action=live_stats&ids=' + ids.join(','));
      const data = await res.json();
      (data.rows||[]).forEach(row => {
        const el = document.querySelector('.live-row[data-vid="'+row.id+'"]');
        if (!el) return;
        el.querySelector('.js-high').textContent = Number(row.highest_bid||0).toLocaleString('en-IN');
        el.querySelector('.js-win').textContent = Number(row.winner_bid||0).toLocaleString('en-IN');
        el.querySelector('.js-bids').textContent = row.bid_count||0;
        el.querySelector('.js-bidders').textContent = row.bidder_count||0;
        if (row.end_date) el.querySelector('.js-timer').setAttribute('data-countdown', new Date(row.end_date.replace(' ','T')).toISOString());
      });
    } catch(e) {}
  }
  setInterval(poll, 8000);
})();
</script>
