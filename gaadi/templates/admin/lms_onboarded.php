<?php ?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Newly Onboarded Buyers</h1>
    <div class="breadcrumb"><a href="index.php">Home</a> / LMS / Newly Onboarded Buyers</div>
  </div>
  <div>
    <a class="btn" href="index.php?page=lms_leads">Newly Generated Leads</a>
    <a class="btn btn-orange" href="index.php?page=participant_edit">+ Add Buyer</a>
  </div>
</div>

<form method="get" class="panel">
  <input type="hidden" name="page" value="lms_onboarded">
  <div class="form-grid form-grid-5">
    <div class="form-group">
      <label>Business</label>
      <select class="form-control" name="business">
        <?php foreach (['All', 'Insurance', 'Bank'] as $opt): ?>
          <option <?= $business === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Onboarded In</label>
      <select class="form-control" name="days">
        <?php foreach ([7 => 'Last 7 days', 15 => 'Last 15 days', 30 => 'Last 30 days', 90 => 'Last 90 days', 365 => 'Last 1 year'] as $k => $lab): ?>
          <option value="<?= $k ?>" <?= (int) $days === $k ? 'selected' : '' ?>><?= $lab ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group span-2">
      <label>Search</label>
      <input class="form-control" name="q" value="<?= e($q) ?>" placeholder="Name / mobile / buyer ID / city">
    </div>
    <div class="form-group">
      <label>&nbsp;</label>
      <button class="btn btn-orange" type="submit">Apply</button>
    </div>
  </div>
</form>

<div class="panel">
  <div class="toolbar">
    <h3 style="margin:0">Onboarded Buyers (<?= count($rows) ?>)</h3>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Sr</th>
          <th>Buyer Name</th>
          <th>User ID</th>
          <th>Mobile</th>
          <th>Email</th>
          <th>City</th>
          <th>Business</th>
          <th>Status</th>
          <th>Source</th>
          <th>Onboarded</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $i => $r):
        $url = 'index.php?page=participant_edit&id=' . (int) $r['id'];
        ?>
        <tr class="row-clickable" data-href="<?= e($url) ?>">
          <td><?= $i + 1 ?></td>
          <td><a class="link-name" href="<?= e($url) ?>"><?= e($r['participant_name']) ?></a></td>
          <td><a class="link-name" href="<?= e($url) ?>"><?= e($r['user_id_code']) ?></a></td>
          <td><a class="link-name" href="tel:<?= e($r['registered_mobile']) ?>"><?= e($r['registered_mobile']) ?></a></td>
          <td><?= e($r['email'] ?: '-') ?></td>
          <td><?= e($r['city'] ?: '-') ?></td>
          <td><?= e($r['buyer_eligible_business'] ?: '-') ?></td>
          <td><span class="status-active"><?= e($r['status']) ?></span></td>
          <td>
            <?php if (!empty($r['lead_id'])): ?>
              <a class="link-name" href="index.php?page=lms_lead_edit&id=<?= (int) $r['lead_id'] ?>"><?= e($r['lead_source'] ?: 'LMS') ?></a>
            <?php else: ?>
              Direct
            <?php endif; ?>
          </td>
          <td><?= e(dt_fmt($r['onboarded_at'] ?: $r['created_at'])) ?></td>
          <td onclick="event.stopPropagation()">
            <a class="btn btn-orange btn-sm" href="<?= e($url) ?>">Open</a>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="11">No newly onboarded buyers in this period.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
