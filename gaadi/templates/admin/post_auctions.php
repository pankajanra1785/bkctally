<?php
$f = $filters;
$queryBase = [
    'page' => 'post_auctions',
    'business' => $f['business'],
    'vehicle_cat' => $f['vehicleCat'],
    'rc' => $f['rc'],
    'date_range' => $f['dateRange'],
];
// Card order matching CarDekho layout (2 columns zigzag by rows)
$cardOrder = [
    'all', 'no_bids',
    'qc_pending', 'qc_done',
    'approval_pending', 'bid_approved',
    'payment_detail_shared', 'vehicle_payment_paid',
    'vehicle_delivered', 'qc_hold',
    'bid_rejected', 'payment_received',
];
?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Post Auction Management</h1>
    <div class="breadcrumb"><a href="index.php">Home</a> / Post Auctions</div>
  </div>
</div>

<form method="get" class="panel pam-filters">
  <input type="hidden" name="page" value="post_auctions">
  <input type="hidden" name="status" value="<?= e($f['statusKey']) ?>">
  <div class="form-grid form-grid-5">
    <div class="form-group">
      <label>Business</label>
      <select class="form-control" name="business">
        <?php foreach (['Insurance', 'Bank', 'All'] as $opt): ?>
          <option <?= $f['business'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Vehicle Category</label>
      <select class="form-control" name="vehicle_cat">
        <?php foreach (['Normal Vehicles', 'Luxury Vehicles', 'All Vehicles'] as $opt): ?>
          <option <?= $f['vehicleCat'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>RC Available</label>
      <select class="form-control" name="rc">
        <?php foreach (['All', 'With RC', 'Without RC'] as $opt): ?>
          <option <?= $f['rc'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Date Range</label>
      <input class="form-control" name="date_range" value="<?= e($f['dateRange']) ?>" placeholder="dd/mm/yyyy - dd/mm/yyyy">
    </div>
    <div class="form-group">
      <label>&nbsp;</label>
      <button class="btn btn-orange" type="submit">Apply</button>
    </div>
  </div>
</form>

<div class="pam-cards">
  <?php foreach ($cardOrder as $key):
    if (!isset($statuses[$key])) {
        continue;
    }
    $active = $f['statusKey'] === $key;
    $href = 'index.php?' . http_build_query(array_merge($queryBase, ['status' => $key]));
    ?>
    <a class="pam-card <?= $active ? 'active' : '' ?>" href="<?= e($href) ?>">
      <div class="pam-num"><?= (int) ($counts[$key] ?? 0) ?></div>
      <div class="pam-label"><?= e($statuses[$key]) ?></div>
    </a>
  <?php endforeach; ?>
</div>

<div class="panel mt-16">
  <div class="toolbar">
    <h3 style="margin:0"><?= e($statuses[$f['statusKey']] ?? 'Vehicles') ?> (<?= count($rows) ?>)</h3>
    <div class="spacer"></div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Sr</th>
          <th>Vehicle</th>
          <th>Reg No</th>
          <th>Business</th>
          <th>End Date</th>
          <th>Highest / Winner</th>
          <th>Buyer</th>
          <th>Post Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $i => $r):
        $manageUrl = 'index.php?page=post_auction_action&vehicle_id=' . (int) $r['id'] . '&open_next=1';
        $vehUrl = 'index.php?page=vehicle_edit&id=' . (int) $r['id'];
        $buyerUrl = !empty($r['winner_id']) ? ('index.php?page=participant_edit&id=' . (int) $r['winner_id']) : '';
        ?>
        <tr class="row-clickable" data-href="<?= e($manageUrl) ?>">
          <td><?= $i + 1 ?></td>
          <td><a class="link-name" href="<?= e($manageUrl) ?>"><?= e(vehicle_title($r)) ?></a></td>
          <td><a class="link-name" href="<?= e($vehUrl) ?>"><?= e($r['reg_no']) ?></a></td>
          <td><?= e($r['business_type'] ?: '-') ?></td>
          <td><?= e(dt_fmt($r['end_date'])) ?></td>
          <td><?= number_format((float) $r['highest_bid'], 0) ?> / <?= number_format((float) $r['winner_bid'], 0) ?></td>
          <td>
            <?php if ($buyerUrl): ?>
              <a class="link-name" href="<?= e($buyerUrl) ?>"><?= e($r['winner_name'] ?: 'N/A') ?></a><?= !empty($r['winner_mobile']) ? ' (' . e($r['winner_mobile']) . ')' : '' ?>
            <?php else: ?>
              <?= e($r['winner_name'] ?: 'N/A') ?>
            <?php endif; ?>
          </td>
          <td><span class="status-active"><?= e($statuses[$r['post_status'] ?? ''] ?? ($r['post_status'] ?: $r['status'])) ?></span></td>
          <td onclick="event.stopPropagation()">
            <a class="btn btn-orange btn-sm" href="<?= e($manageUrl) ?>">Manage</a>
            <a class="btn btn-sm" href="<?= e($vehUrl) ?>">Vehicle</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="9">No vehicles in this status for selected filters.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
