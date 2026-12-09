<?php
$f = $filters;
$queryBase = [
    'page' => 'lms_leads',
    'business' => $f['business'],
    'source' => $f['source'],
    'q' => $f['q'],
    'date_range' => $f['dateRange'],
];
$cardOrder = ['all', 'New', 'Contacted', 'Follow-up', 'Qualified', 'Converted', 'Lost'];
?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Newly Generated Leads</h1>
    <div class="breadcrumb"><a href="index.php">Home</a> / LMS / Newly Generated Leads</div>
  </div>
  <div>
    <button class="btn btn-orange" type="button" onclick="openPamModal('modalAddLead')">+ Add Lead</button>
    <a class="btn" href="index.php?page=lms_onboarded">Onboarded Buyers</a>
  </div>
</div>

<form method="get" class="panel pam-filters">
  <input type="hidden" name="page" value="lms_leads">
  <input type="hidden" name="status" value="<?= e($f['statusKey']) ?>">
  <div class="form-grid form-grid-5">
    <div class="form-group">
      <label>Business</label>
      <select class="form-control" name="business">
        <?php foreach (['All', 'Insurance', 'Bank'] as $opt): ?>
          <option <?= $f['business'] === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Source</label>
      <select class="form-control" name="source">
        <option>All</option>
        <?php foreach ($sources as $s): ?>
          <option <?= $f['source'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Date Range</label>
      <input class="form-control" name="date_range" value="<?= e($f['dateRange']) ?>" placeholder="dd/mm/yyyy - dd/mm/yyyy">
    </div>
    <div class="form-group">
      <label>Search</label>
      <input class="form-control" name="q" value="<?= e($f['q']) ?>" placeholder="Name / mobile / city">
    </div>
    <div class="form-group">
      <label>&nbsp;</label>
      <button class="btn btn-orange" type="submit">Apply</button>
    </div>
  </div>
</form>

<div class="lms-cards">
  <?php foreach ($cardOrder as $key):
    if (!isset($statuses[$key])) {
        continue;
    }
    $href = 'index.php?' . http_build_query(array_merge($queryBase, ['status' => $key]));
    ?>
    <a class="lms-card <?= $f['statusKey'] === $key ? 'active' : '' ?>" href="<?= e($href) ?>">
      <div class="lms-num"><?= (int) ($counts[$key] ?? 0) ?></div>
      <div class="lms-label"><?= e($statuses[$key]) ?></div>
    </a>
  <?php endforeach; ?>
</div>

<div class="panel mt-16">
  <div class="toolbar">
    <h3 style="margin:0"><?= e($statuses[$f['statusKey']] ?? 'Leads') ?> (<?= count($rows) ?>)</h3>
    <div class="spacer"></div>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Sr</th>
          <th>Lead Name</th>
          <th>Mobile</th>
          <th>Email</th>
          <th>City / State</th>
          <th>Business</th>
          <th>Source</th>
          <th>Status</th>
          <th>Assigned</th>
          <th>Created</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($rows as $i => $r):
        $url = 'index.php?page=lms_lead_edit&id=' . (int) $r['id'];
        ?>
        <tr class="row-clickable" data-href="<?= e($url) ?>">
          <td><?= $i + 1 ?></td>
          <td><a class="link-name" href="<?= e($url) ?>"><?= e($r['lead_name']) ?></a></td>
          <td><a class="link-name" href="tel:<?= e($r['mobile']) ?>"><?= e($r['mobile']) ?></a></td>
          <td><?= e($r['email'] ?: '-') ?></td>
          <td><?= e(trim(($r['city'] ?: '-') . ' / ' . ($r['state'] ?: '-'))) ?></td>
          <td><?= e($r['business_interest']) ?></td>
          <td><?= e($r['source']) ?></td>
          <td><span class="status-active"><?= e($r['status']) ?></span></td>
          <td><?= e($r['assignee_name'] ?: '-') ?></td>
          <td><?= e(dt_fmt($r['created_at'])) ?></td>
          <td onclick="event.stopPropagation()">
            <a class="btn btn-orange btn-sm" href="<?= e($url) ?>">Open</a>
            <?php if ($r['participant_id']): ?>
              <a class="btn btn-sm" href="index.php?page=participant_edit&id=<?= (int) $r['participant_id'] ?>">Buyer</a>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$rows): ?>
        <tr><td colspan="11">No leads found for selected filters.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<div class="modal-backdrop" id="modalAddLead">
  <div class="modal" style="max-width:720px">
    <div class="modal-header">Add New Lead <button type="button" class="close" onclick="closePamModal(this)">&times;</button></div>
    <form method="post" class="modal-body">
      <?= csrf_field() ?>
      <input type="hidden" name="form_action" value="add_lead">
      <div class="form-grid form-grid-2">
        <div class="form-group"><label>Lead Name *</label><input class="form-control" name="lead_name" required></div>
        <div class="form-group"><label>Mobile *</label><input class="form-control" name="mobile" required></div>
        <div class="form-group"><label>Email</label><input class="form-control" name="email" type="email"></div>
        <div class="form-group"><label>City</label><input class="form-control" name="city"></div>
        <div class="form-group"><label>State</label><input class="form-control" name="state"></div>
        <div class="form-group"><label>Business Interest</label>
          <select class="form-control" name="business_interest"><option>Insurance</option><option>Bank</option><option>Both</option></select>
        </div>
        <div class="form-group"><label>Source</label>
          <select class="form-control" name="source"><?php foreach ($sources as $s): ?><option><?= e($s) ?></option><?php endforeach; ?></select>
        </div>
        <div class="form-group"><label>Assign To</label>
          <select class="form-control" name="assigned_to"><option value="">Unassigned</option>
            <?php foreach ($staff as $s): ?><option value="<?= (int) $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group span-2"><label>Vehicle Interest</label><input class="form-control" name="vehicle_interest" placeholder="4 Wheeler, 2 Wheeler..."></div>
        <div class="form-group span-2"><label>Comments</label><textarea class="form-control" name="comments"></textarea></div>
      </div>
      <div class="modal-footer">
        <button class="btn" type="button" onclick="closePamModal(this)">Cancel</button>
        <button class="btn btn-orange" type="submit">Save Lead</button>
      </div>
    </form>
  </div>
</div>

<script>
function openPamModal(id){ var m=document.getElementById(id); if(m) m.classList.add('show'); }
function closePamModal(el){ var m=el&&el.closest?el.closest('.modal-backdrop'):null; if(m) m.classList.remove('show'); }
</script>
