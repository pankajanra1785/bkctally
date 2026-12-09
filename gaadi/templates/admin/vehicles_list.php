<?php
$f = $filters;
$base = rtrim((string) config('base_url'), '/');
?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Vehicles</h1>
    <div class="breadcrumb"><a href="index.php">Home</a> / Vehicles</div>
  </div>
  <div>
    <a class="btn btn-orange" href="index.php?page=vehicle_edit">+ Add Vehicle</a>
    <a class="btn" href="index.php?page=live_board">Live Board</a>
  </div>
</div>

<form class="panel" method="get">
  <input type="hidden" name="page" value="vehicles">
  <div class="form-grid form-grid-5">
    <div class="form-group">
      <label>Business Type</label>
      <select class="form-control" name="business">
        <option value="">All</option>
        <?php foreach (['Insurance','Bank'] as $b): ?>
          <option value="<?= $b ?>" <?= $f['business']===$b?'selected':'' ?>><?= $b ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Live Vehicle</label>
      <select class="form-control" name="live">
        <option value="">All</option>
        <option value="1" <?= $f['liveOnly']?'selected':'' ?>>Live only</option>
      </select>
    </div>
    <div class="form-group span-2">
      <label>Select any Auction</label>
      <select class="form-control" name="auction_id">
        <option value="0">All Auctions</option>
        <?php foreach ($auctions as $a): ?>
          <option value="<?= (int)$a['id'] ?>" <?= $f['auctionId']==(int)$a['id']?'selected':'' ?>><?= e($a['auction_name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Search Vehicle By</label>
      <select class="form-control" name="search_by">
        <?php foreach (['reg_no'=>'Reg No','vid'=>'VID','make'=>'Make','seller'=>'Seller'] as $k=>$lab): ?>
          <option value="<?= $k ?>" <?= $f['searchBy']===$k?'selected':'' ?>><?= $lab ?></option>
        <?php endforeach; ?>
      </select>
    </div>
  </div>
  <div class="toolbar mt-16">
    <input class="form-control" style="max-width:240px" name="q" value="<?= e($f['q']) ?>" placeholder="Search">
    <label><input type="checkbox" name="with_images" <?= $f['withImages']?'checked':'' ?>> With Images</label>
    <label><input type="checkbox" name="no_bid" <?= $f['noBid']?'checked':'' ?>> Vehicles With No Bid</label>
    <button class="btn btn-orange" type="submit">Submit</button>
    <a class="btn" href="index.php?page=vehicles">Reset</a>
    <div class="spacer"></div>
    <select class="form-control" name="per_page" style="width:90px" onchange="this.form.submit()">
      <?php foreach ([20,50,100,200] as $n): ?>
        <option <?= $f['perPage']===$n?'selected':'' ?>><?= $n ?></option>
      <?php endforeach; ?>
    </select>
  </div>
</form>

<p>Showing <?= $pager['offset']+1 ?> to <?= min($pager['offset']+$pager['per_page'], $pager['total']) ?> of <?= $pager['total'] ?> entries</p>

<div class="panel table-wrap">
<table class="data-table">
  <thead>
    <tr>
      <th>S.No</th><th></th><th>VID</th><th>MMV &amp; Mfg. Year</th><th>Odometer / Repo</th>
      <th>Business / Reg / Claim</th><th>Seller</th><th>Time</th>
      <th>Highest Bid</th><th>Winner Bid</th><th>R / E / B</th>
      <th>Bids</th><th>Bidders</th><th>RC</th><th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $i => $r):
    $vidUrl = 'index.php?page=vehicle_edit&id=' . (int) $r['id'];
    $postUrl = 'index.php?page=post_auction_action&vehicle_id=' . (int) $r['id'];
    $pubUrl = e($base) . '/public/index.php?page=vehicle&id=' . (int) $r['id'];
    ?>
    <tr class="row-clickable" data-href="<?= e($vidUrl) ?>">
      <td><?= $pager['offset'] + $i + 1 ?></td>
      <td style="width:52px">
        <?php if (!empty($r['thumb'])): ?>
          <img src="<?= e(media_url($r['thumb'])) ?>" alt="" style="width:44px;height:44px;object-fit:cover;border-radius:4px;display:block;background:#eee">
        <?php else: ?>
          <span style="display:block;width:44px;height:44px;background:#eee;border-radius:4px"></span>
        <?php endif; ?>
      </td>
      <td><a class="link-name" href="<?= e($vidUrl) ?>"><?= e($r['public_vid'] ?: ('#' . (int) $r['id'])) ?></a></td>
      <td>
        <a class="link-name" href="<?= e($vidUrl) ?>"><?= e(vehicle_title($r)) ?></a>
        <span class="text-muted"> <?= e((string) $r['make_year']) ?></span>
      </td>
      <td><?= e($r['odometer'] ?: 'N/A') ?> | <?= e(date_fmt($r['repo_date']) ?: 'N/A') ?></td>
      <td>
        <?= e($r['business_type'] ?: 'N/A') ?><br>
        <a class="link-name" href="<?= e($vidUrl) ?>"><?= e($r['reg_no'] ?: '-') ?></a><br>
        <?= e($r['claim_no']) ?>
      </td>
      <td><?= e($r['seller_name'] ?: '-') ?><?= $r['seller_mobile'] ? ' | ' . e($r['seller_mobile']) : '' ?></td>
      <td>
        <?php if ($r['end_date']): ?>
          <a class="link-muted" href="<?= e($vidUrl) ?>"><span class="text-orange" data-countdown="<?= e(date('c', strtotime($r['end_date']))) ?>"><?= e(dt_fmt($r['end_date'])) ?></span></a>
        <?php else: ?>N/A<?php endif; ?>
      </td>
      <td class="text-orange"><?= number_format((float) $r['highest_bid'], 0) ?></td>
      <td class="text-green"><?= number_format((float) $r['winner_bid'], 0) ?></td>
      <td><?= number_format((float) $r['reserve_price'], 0) ?> / <?= number_format((float) $r['expected_price'], 0) ?> / <?= number_format((float) $r['base_price'], 0) ?></td>
      <td class="text-orange"><?= (int) $r['bid_count'] ?></td>
      <td class="text-orange"><?= (int) $r['bidder_count'] ?></td>
      <td><?= e($r['rc_available'] ?: 'N/A') ?></td>
      <td class="action-icons" onclick="event.stopPropagation()">
        <a href="<?= e($vidUrl) ?>" title="Edit / Full Details">✎</a>
        <a href="<?= e($postUrl) ?>" title="Post Auction">✔</a>
        <a href="<?= $pubUrl ?>" target="_blank" title="Public View">👁</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="15">No data available in table.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<div class="toolbar">
  <?php if ($pager['page'] > 1): ?>
    <a class="btn" href="?page=vehicles&p=<?= $pager['page']-1 ?>&<?= http_build_query(array_diff_key($_GET, ['page'=>1,'p'=>1])) ?>">Previous</a>
  <?php endif; ?>
  <?php if ($pager['page'] < $pager['pages']): ?>
    <a class="btn" href="?page=vehicles&p=<?= $pager['page']+1 ?>&<?= http_build_query(array_diff_key($_GET, ['page'=>1,'p'=>1])) ?>">Next</a>
  <?php endif; ?>
</div>
