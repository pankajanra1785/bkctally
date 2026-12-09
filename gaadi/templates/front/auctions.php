<?php
$qs = [
    'page' => 'auctions',
    'business' => $business,
    'q' => $q,
    'per_page' => $perPage,
];
$tabs = [
    'live' => 'Live',
    'upcoming' => 'Upcoming',
    'all' => 'All',
];
?>
<div class="fa-page">
  <div class="fa-head">
    <div>
      <h1 class="page-title">Auctions</h1>
      <div class="breadcrumb"><a href="index.php">Home</a> / Auctions</div>
    </div>
    <a class="btn btn-orange" href="index.php?page=vehicles">All live vehicles</a>
  </div>

  <div class="fa-tabs">
    <?php foreach ($tabs as $key => $label):
      $href = 'index.php?' . http_build_query(array_merge($qs, ['tab' => $key]));
      $n = (int) ($tabCounts[$key] ?? 0);
      ?>
      <a class="fa-tab <?= $tab === $key ? 'active' : '' ?>" href="<?= e($href) ?>">
        <?= e($label) ?> <span>(<?= $n ?>)</span>
      </a>
    <?php endforeach; ?>
  </div>

  <form method="get" class="fa-filters">
    <input type="hidden" name="page" value="auctions">
    <input type="hidden" name="tab" value="<?= e($tab) ?>">
    <label class="fa-field">
      <span>Business</span>
      <select class="form-control" name="business" onchange="this.form.submit()">
        <?php foreach (['All', 'Insurance', 'Bank'] as $opt): ?>
          <option value="<?= e($opt) ?>" <?= $business === $opt ? 'selected' : '' ?>><?= e($opt) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="fa-field">
      <span>Show</span>
      <select class="form-control" name="per_page" onchange="this.form.submit()">
        <?php foreach ([25, 50, 100, 200] as $n): ?>
          <option value="<?= $n ?>" <?= (int) $perPage === $n ? 'selected' : '' ?>><?= $n ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="fa-field fa-search">
      <span>Search</span>
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Auction name, ID, region…">
    </label>
    <button class="btn btn-orange" type="submit">Search</button>
    <a class="btn" href="index.php?page=auctions&tab=<?= e(urlencode($tab)) ?>">Reset</a>
  </form>

  <div class="fa-table-wrap">
    <table class="fa-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Auction Name</th>
          <th>Business</th>
          <th>Region</th>
          <th>Format</th>
          <th>Vehicle Type</th>
          <th>End Date &amp; Time</th>
          <th>Time Left</th>
          <th>Vehicles</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
      <?php if (!$auctions): ?>
        <tr><td colspan="11" class="fa-empty">No auctions found for these filters.</td></tr>
      <?php else: foreach ($auctions as $a):
        $href = 'index.php?page=vehicles&auction_id=' . (int) $a['id'];
        $bucket = $a['_bucket'] ?? 'live';
        $vTypes = trim((string) ($a['vehicle_types'] ?? ''));
        ?>
        <tr>
          <td data-label="ID"><?= (int) $a['id'] ?></td>
          <td data-label="Name">
            <a class="fa-name" href="<?= e($href) ?>"><?= e($a['auction_name']) ?></a>
          </td>
          <td data-label="Business"><?= e($a['business_type'] ?: '-') ?></td>
          <td data-label="Region"><?= e($a['region'] ?: 'N/A') ?></td>
          <td data-label="Format"><?= e(strtolower((string) ($a['format'] ?: '-'))) ?></td>
          <td data-label="Type"><?= e($vTypes !== '' ? $vTypes : 'N/A') ?></td>
          <td data-label="End"><?= e(dt_fmt($a['end_date']) ?: '—') ?></td>
          <td data-label="Time Left">
            <?php if ($bucket === 'live' && !empty($a['end_date'])): ?>
              <span class="fa-remain" data-countdown="<?= e(date('c', strtotime((string) $a['end_date']))) ?>"><?= e($a['_remaining']) ?></span>
            <?php else: ?>
              <?= e($a['_remaining'] ?? '—') ?>
            <?php endif; ?>
          </td>
          <td data-label="Vehicles">
            <strong><?= (int) $a['live_count'] ?></strong>
            <span class="fa-muted"> / <?= (int) $a['vehicle_count'] ?></span>
          </td>
          <td data-label="Status">
            <span class="fa-badge fa-badge-<?= e($bucket) ?>"><?= e(ucfirst($bucket)) ?></span>
          </td>
          <td data-label="">
            <a class="btn btn-orange btn-sm" href="<?= e($href) ?>">View</a>
          </td>
        </tr>
      <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <div class="fa-foot">
    <div class="fa-muted">
      Showing <?= $pager['total'] ? ($pager['offset'] + 1) : 0 ?>–<?= min($pager['offset'] + $pager['per_page'], $pager['total']) ?>
      of <?= (int) $pager['total'] ?> auctions
    </div>
    <div class="fa-pager">
      <?php if ($pager['page'] > 1): ?>
        <a class="btn btn-sm" href="index.php?<?= e(http_build_query(array_merge($qs, ['tab' => $tab, 'p' => $pager['page'] - 1]))) ?>">Previous</a>
      <?php endif; ?>
      <?php
      $pages = max(1, (int) $pager['pages']);
      $start = max(1, $pager['page'] - 2);
      $end = min($pages, $pager['page'] + 2);
      for ($i = $start; $i <= $end; $i++):
        $href = 'index.php?' . http_build_query(array_merge($qs, ['tab' => $tab, 'p' => $i]));
        ?>
        <a class="fa-page-num <?= $i === (int) $pager['page'] ? 'active' : '' ?>" href="<?= e($href) ?>"><?= $i ?></a>
      <?php endfor; ?>
      <?php if ($pager['page'] < $pager['pages']): ?>
        <a class="btn btn-sm" href="index.php?<?= e(http_build_query(array_merge($qs, ['tab' => $tab, 'p' => $pager['page'] + 1]))) ?>">Next</a>
      <?php endif; ?>
    </div>
  </div>
</div>
