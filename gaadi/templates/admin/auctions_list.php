<?php
/** @var array $rows */
/** @var array $counts */
$qsBase = [
    'page' => 'auctions',
    'business' => $business,
    'q' => $q,
    'per_page' => $perPage,
];
$tabs = [
    'live' => 'Live',
    'upcoming' => 'Upcoming',
    'uploading' => 'Uploading',
    'expired' => 'Expired',
];
?>
<div class="auc-page">
  <div class="page-actions">
    <div>
      <h1 class="page-title">Auctions</h1>
      <div class="breadcrumb"><a href="index.php">Home</a> / Auctions</div>
    </div>
  </div>

  <div class="auc-actions">
    <a class="auc-chip" href="index.php?page=vehicles">Move Vehicles</a>
    <a class="auc-chip" href="index.php?page=vehicles">Edit Vehicle Details</a>
    <a class="auc-chip" href="index.php?page=live_board">Download PPT</a>
    <a class="auc-chip" href="index.php?page=inventory_upload">Upload Image</a>
    <a class="auc-chip" href="index.php?page=inventory_upload">Upload Go-Digit Images</a>
    <a class="auc-chip" href="index.php?page=inventory_upload">Upload Royal Sundaram Images</a>
  </div>
  <div class="auc-actions">
    <a class="auc-chip" href="index.php?page=participants">Vehicle Winning Limit</a>
    <a class="auc-chip" href="index.php?page=auction_edit">Create/Edit Bulk Auction</a>
    <a class="auc-chip auc-chip-accent" href="index.php?page=auction_edit"><span class="auc-plus">+</span> Add Auction</a>
    <a class="auc-chip" href="index.php?page=auctions&tab=uploading">Find/Edit Auction in bulk</a>
    <a class="auc-chip" href="index.php?page=masters">Auto Bucket Creation</a>
  </div>

  <div class="auc-status-tabs">
    <?php foreach ($tabs as $key => $label):
      $href = 'index.php?' . http_build_query(array_merge($qsBase, ['tab' => $key]));
      $n = (int) ($counts[$key] ?? 0);
      $countTxt = $n > 0 ? ' ( ' . $n . ' )' : ' ( )';
      ?>
      <a class="auc-status-tab <?= $tab === $key ? 'active' : '' ?>" href="<?= e($href) ?>">
        <?= e($label) ?><?= e($countTxt) ?>
      </a>
    <?php endforeach; ?>
  </div>

  <div class="auc-table-bar">
    <form method="get" class="auc-table-bar-form">
      <input type="hidden" name="page" value="auctions">
      <input type="hidden" name="tab" value="<?= e($tab) ?>">
      <select class="form-control auc-select" name="business" onchange="this.form.submit()">
        <?php foreach (['Insurance', 'Bank', 'All'] as $opt): ?>
          <option value="<?= e($opt) ?>" <?= $business === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
        <?php endforeach; ?>
      </select>
      <label class="auc-show">Show
        <select class="form-control auc-select-sm" name="per_page" onchange="this.form.submit()">
          <?php foreach ([25, 50, 100, 200] as $n): ?>
            <option value="<?= $n ?>" <?= (int) $perPage === $n ? 'selected' : '' ?>><?= $n ?></option>
          <?php endforeach; ?>
        </select>
        Entries
      </label>
      <div class="spacer"></div>
      <label class="auc-search">Search:
        <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="">
      </label>
      <button class="btn btn-orange btn-sm" type="submit">Go</button>
    </form>
  </div>

  <div class="panel auc-panel table-wrap">
    <table class="data-table auc-table">
      <thead>
        <tr>
          <th>Bucket ID</th>
          <th>Name</th>
          <th>Region</th>
          <th>Type</th>
          <th>Client</th>
          <th>Format</th>
          <th>Vehicle Type</th>
          <th>End Date &amp; Time</th>
          <th>Time Remaining</th>
          <th>Vehicles Left</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$rows): ?>
        <tr><td colspan="11" class="auc-empty">No auctions in this tab.</td></tr>
      <?php else: foreach ($rows as $r):
        $aid = (int) $r['id'];
        $editUrl = 'index.php?page=auction_edit&id=' . $aid;
        $invUrl = $editUrl . '&tab=inventory';
        $vehUrl = 'index.php?page=vehicles&auction_id=' . $aid;
        $liveUrl = 'index.php?page=live_board&auction_id=' . $aid;
        $left = (int) ($r['vehicles_left'] ?? 0);
        $totalV = (int) ($r['vehicle_count'] ?? 0);
        $vTypes = trim((string) ($r['vehicle_types'] ?? ''));
        if ($vTypes === '') {
            $vTypes = 'N/A';
        }
        ?>
        <tr class="row-clickable" data-href="<?= e($editUrl) ?>">
          <td>
            <a class="link-name" href="<?= e($editUrl) ?>"><?= $aid ?></a>
          </td>
          <td>
            <a class="link-name" href="<?= e($editUrl) ?>"><?= e($r['auction_name']) ?></a>
          </td>
          <td><?= e($r['region'] ?: 'N/A') ?></td>
          <td><?= e($r['business_type'] ?: '-') ?></td>
          <td><?= e($r['client_name'] ?: 'Gaadi Experts') ?></td>
          <td><?= e(strtolower((string) ($r['format'] ?: '-'))) ?></td>
          <td>
            <a class="link-name" href="<?= e($vehUrl) ?>"><?= e($vTypes) ?></a>
          </td>
          <td>
            <a class="link-muted" href="<?= e($liveUrl) ?>"><?= e(dt_fmt($r['end_date']) ?: '-') ?></a>
          </td>
          <td>
            <?php if (!empty($r['end_date']) && $tab === 'live'): ?>
              <a class="link-muted" href="<?= e($liveUrl) ?>">
                <span class="auc-remain" data-countdown="<?= e(date('c', strtotime((string) $r['end_date']))) ?>"><?= e($r['_remaining'] ?? '-') ?></span>
              </a>
            <?php else: ?>
              <?= e($r['_remaining'] ?? '-') ?>
            <?php endif; ?>
          </td>
          <td>
            <a class="link-name" href="<?= e($vehUrl) ?>"><?= sprintf('%02d of %02d', $left, $totalV) ?></a>
          </td>
          <td onclick="event.stopPropagation()">
            <div class="auc-icon-row">
              <a class="auc-icon" title="Edit Auction" href="<?= e($editUrl) ?>">✎</a>
              <a class="auc-icon" title="Add Inventory" href="<?= e($invUrl) ?>">▣</a>
              <a class="auc-icon" title="Vehicles" href="<?= e($vehUrl) ?>">▤</a>
              <a class="auc-icon" title="Live Board / View" href="<?= e($liveUrl) ?>">◎</a>
              <a class="auc-icon" title="Participants" href="index.php?page=participants">✉</a>
              <a class="auc-icon" title="Inventory Download" href="<?= e($invUrl) ?>">⇩</a>
            </div>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($total > $perPage):
    $pages = (int) ceil($total / $perPage);
    ?>
    <div class="auc-pager">
      <?php for ($i = 1; $i <= $pages; $i++):
        $href = 'index.php?' . http_build_query(array_merge($qsBase, ['tab' => $tab, 'p' => $i]));
        ?>
        <a class="<?= $i === (int) $pageNum ? 'active' : '' ?>" href="<?= e($href) ?>"><?= $i ?></a>
      <?php endfor; ?>
    </div>
  <?php endif; ?>
</div>
