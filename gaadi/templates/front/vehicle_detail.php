<?php
$base = rtrim((string) config('base_url'), '/');
$buyer = Auth::buyer();
$imgs = $images ?: [];
$main = $imgs[0]['file_path'] ?? null;
$galleryUrls = array_map(fn($i) => media_url($i['file_path']), $imgs);
?>
<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap">
  <div>
    <h1 class="page-title"><?= e(vehicle_title($v)) ?></h1>
    <div class="breadcrumb">Home / <?= e($v['auction_name'] ?? 'Auction') ?> / <?= e(vehicle_title($v)) ?></div>
  </div>
  <div>Vehicle End Date: <strong><?= e(dt_fmt($v['end_date'])) ?></strong></div>
</div>

<div class="detail-layout">
  <div>
    <div class="gallery-main" id="galleryMain">
      <?php if ($main): ?>
        <img id="mainImg" src="<?= e(media_url($main)) ?>" alt="">
      <?php else: ?>
        <div style="color:#aaa">No images</div>
      <?php endif; ?>
      <?php if (count($imgs) > 1): ?>
        <button class="gallery-nav prev" type="button" onclick="navImg(-1)">‹</button>
        <button class="gallery-nav next" type="button" onclick="navImg(1)">›</button>
      <?php endif; ?>
    </div>
    <div class="thumbs" id="thumbs">
      <?php foreach ($imgs as $i => $img): ?>
        <img class="<?= $i===0?'active':'' ?>" src="<?= e(media_url($img['thumb_path'] ?: $img['file_path'])) ?>" onclick="setImg(<?= $i ?>)" alt="">
      <?php endforeach; ?>
    </div>
    <div class="download-links">
      <a href="#">Download All Images</a>
      <a href="#">Download All Images In PDF</a>
    </div>
  </div>
  <div class="side-panel">
    <div class="vid">Vehicle ID: <?= e($v['public_vid']) ?></div>
    <div class="spec">
      <div class="item">📅 <?= e((string)$v['make_year']) ?></div>
      <div class="item">⛽ <?= e($v['fuel_type'] ?: 'N/A') ?></div>
      <div class="item">👤 <?= e($v['ownership'] ?: 'N/A') ?></div>
      <div class="item">📍 <?= e($v['city'] ?: 'N/A') ?></div>
      <div class="item">🛣 <?= e($v['odometer'] ?: 'N/A') ?></div>
      <div class="item">⚙ <?= e($v['transmission'] ?: 'N/A') ?></div>
      <div class="item" style="grid-column:span 2">🔢 <?= e($v['reg_no']) ?></div>
    </div>
    <div class="contact-box">
      <h4>Contact</h4>
      <div>👤 <?= e($v['cd_contact_name'] ?: 'N/A') ?></div>
      <div>☎ <?= e($v['cd_contact_no'] ?: 'N/A') ?></div>
    </div>
    <div class="notes">
      <?= e(mb_strimwidth((string)$v['summary'], 0, 160, '...')) ?>
      <?php if (!empty($v['show_tnc'])): ?> · <a href="#" onclick="alert(document.getElementById('tnc').innerText);return false;">Show T&amp;C</a><?php endif; ?>
    </div>
    <div id="tnc" style="display:none"><?= e($v['terms_conditions'] ?? '') ?></div>

    <div class="bid-box">
      <div>Time left: <span class="timer" data-countdown="<?= $v['end_date']?e(date('c',strtotime($v['end_date']))):'' ?>">—</span></div>
      <div>Highest Bid: <strong style="color:#f15a24"><?= number_format((float)($stats['highest_bid']??0),2) ?></strong></div>
      <div>Total Bids: <?= (int)($stats['bid_count']??0) ?></div>
      <?php if ($buyer && $v['status']==='live'): ?>
        <form method="post" action="index.php?page=place_bid">
          <?= csrf_field() ?>
          <input type="hidden" name="vehicle_id" value="<?= (int)$v['id'] ?>">
          <input class="form-control" name="amount" type="number" step="0.01" placeholder="Enter bid amount" required>
          <button class="btn btn-orange" style="width:100%" type="submit">Place Bid</button>
        </form>
        <?php if ($myBids): ?>
          <div style="margin-top:10px;font-size:12px">Your recent bids:
            <?php foreach ($myBids as $b): ?> ₹<?= number_format((float)$b['amount'],0) ?><?php endforeach; ?>
          </div>
        <?php endif; ?>
      <?php elseif (!$buyer): ?>
        <p><a class="btn btn-orange" href="index.php?page=login">Login to Bid</a></p>
      <?php else: ?>
        <p>Bidding closed for this vehicle.</p>
      <?php endif; ?>
    </div>
  </div>
</div>
<script>
const imgs = <?= json_encode(array_values($galleryUrls)) ?>;
let idx = 0;
function setImg(i){ if(!imgs.length) return; idx=i; document.getElementById('mainImg').src=imgs[idx];
  document.querySelectorAll('#thumbs img').forEach((el,n)=>el.classList.toggle('active', n===idx)); }
function navImg(d){ if(!imgs.length) return; idx=(idx+d+imgs.length)%imgs.length; setImg(idx); }
</script>
