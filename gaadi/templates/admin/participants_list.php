<?php ?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Manage Participants</h1>
    <div class="breadcrumb"><a href="index.php">Home</a> / Manage Participants</div>
  </div>
  <div class="toolbar">
    <select class="form-control" style="width:180px"><option>Select Bulk Action</option><option>Activate</option><option>Lock</option></select>
    <a class="btn btn-orange" href="index.php?page=participant_edit">+ Add Participants</a>
  </div>
</div>
<div class="toolbar">
  <form method="get" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;width:100%">
    <input type="hidden" name="page" value="participants">
    <label>Show
      <select name="per_page" class="form-control" style="width:70px;display:inline-block" onchange="this.form.submit()">
        <?php foreach ([10,20,50,100] as $n): ?><option <?= $perPage===$n?'selected':'' ?>><?= $n ?></option><?php endforeach; ?>
      </select> Entries
    </label>
    <div class="spacer"></div>
    <label>Search By:
      <select name="search_by" class="form-control" style="width:140px;display:inline-block">
        <?php foreach (['user_id'=>'Buyer ID','name'=>'Name','mobile'=>'Mobile','city'=>'City'] as $k=>$l): ?>
          <option value="<?= $k ?>" <?= $searchBy===$k?'selected':'' ?>><?= $l ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <input class="form-control" style="width:200px" name="q" value="<?= e($q) ?>" placeholder="Search">
    <button class="btn btn-orange">Search</button>
  </form>
</div>
<div class="panel table-wrap">
<table class="data-table">
  <thead>
    <tr>
      <th>Sr. No.</th><th>Participant Details</th><th>Visible Name</th><th>Participant Type</th>
      <th>User ID</th><th>City</th><th>Buyer Type</th><th>Status</th>
      <th>Created On</th><th>Expiry Date</th><th>Created By</th><th>Action</th>
    </tr>
  </thead>
  <tbody>
  <?php foreach ($rows as $i => $r):
    $purl = 'index.php?page=participant_edit&id=' . (int) $r['id'];
    ?>
    <tr class="row-clickable" data-href="<?= e($purl) ?>">
      <td><?= $pager['offset'] + $i + 1 ?></td>
      <td>
        <a class="link-name" href="<?= e($purl) ?>"><?= e($r['participant_name']) ?></a>
        <span class="text-muted"> (<?= e($r['registered_mobile']) ?>)</span>
      </td>
      <td><a class="link-name" href="<?= e($purl) ?>"><?= e($r['visible_name'] ?: $r['participant_name']) ?></a></td>
      <td><?= e($r['participant_type']) ?></td>
      <td><a class="link-name" href="<?= e($purl) ?>"><?= e($r['user_id_code']) ?></a></td>
      <td><?= e($r['city']) ?></td>
      <td><?= e($r['buyer_type']) ?></td>
      <td>
        <?php if (stripos((string) $r['status'], 'Incomplete') !== false): ?>
          <span class="status-incomplete"><?= e($r['status']) ?></span>
        <?php else: ?>
          <span class="status-active"><?= e($r['status']) ?></span>
        <?php endif; ?>
      </td>
      <td><?= e(dt_fmt($r['created_at'], 'd/m/Y H:i:s')) ?></td>
      <td><?= e(date_fmt($r['expiry_date'])) ?></td>
      <td><?= e($r['created_by_name'] ?: '-') ?></td>
      <td class="action-icons" onclick="event.stopPropagation()">
        <a href="<?= e($purl) ?>" title="Edit / Full Details">✎</a>
        <a href="<?= e($purl) ?>&tab=transactions" title="Payment">$</a>
        <a href="<?= e($purl) ?>" title="View">👁</a>
        <a href="tel:<?= e($r['registered_mobile']) ?>" title="Contact">☎</a>
      </td>
    </tr>
  <?php endforeach; ?>
  <?php if (!$rows): ?><tr><td colspan="12">No data available in table.</td></tr><?php endif; ?>
  </tbody>
</table>
</div>
<p>Showing <?= $pager['total']? $pager['offset']+1:0 ?> to <?= min($pager['offset']+$pager['per_page'], $pager['total']) ?> of <?= $pager['total'] ?> entries</p>
