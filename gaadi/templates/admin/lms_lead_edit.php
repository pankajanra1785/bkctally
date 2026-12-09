<?php
$l = $lead ?: [];
?>
<div class="page-actions">
  <div>
    <h1 class="page-title"><?= $id ? e($l['lead_name']) : 'Add Lead' ?></h1>
    <div class="breadcrumb">
      <a href="index.php">Home</a> /
      <a href="index.php?page=lms_leads">LMS / Newly Generated Leads</a> /
      <?= $id ? 'Lead #' . (int) $id : 'New' ?>
    </div>
  </div>
  <div>
    <a class="btn" href="index.php?page=lms_leads">Back to Leads</a>
    <?php if ($id && empty($l['participant_id'])): ?>
      <form method="post" action="<?= e($formUrl) ?>" style="display:inline" onsubmit="return confirm('Convert this lead to an onboarded buyer?')">
        <?= csrf_field() ?>
        <input type="hidden" name="form_action" value="convert">
        <button class="btn btn-orange" type="submit">Convert to Buyer</button>
      </form>
    <?php elseif (!empty($l['participant_id'])): ?>
      <a class="btn btn-orange" href="index.php?page=participant_edit&id=<?= (int) $l['participant_id'] ?>">Open Buyer Profile</a>
    <?php endif; ?>
  </div>
</div>

<?php if ($id): ?>
<div class="panel" style="display:flex;flex-wrap:wrap;gap:18px;align-items:center">
  <div><div style="font-size:12px;color:#777">Status</div><div class="status-active" style="font-size:18px"><?= e($l['status']) ?></div></div>
  <div><div style="font-size:12px;color:#777">Source</div><div><?= e($l['source']) ?></div></div>
  <div><div style="font-size:12px;color:#777">Assigned</div><div><?= e($l['assignee_name'] ?: 'Unassigned') ?></div></div>
  <div><div style="font-size:12px;color:#777">Created</div><div><?= e(dt_fmt($l['created_at'])) ?></div></div>
  <?php if (!empty($l['user_id_code'])): ?>
    <div><div style="font-size:12px;color:#777">Buyer Code</div><div><a class="link-name" href="index.php?page=participant_edit&id=<?= (int) $l['participant_id'] ?>"><?= e($l['user_id_code']) ?></a></div></div>
  <?php endif; ?>
</div>
<?php endif; ?>

<div class="form-grid form-grid-2">
  <div class="panel">
    <h3 style="margin-top:0">Lead Details</h3>
    <form method="post" action="<?= e($formUrl) ?>">
      <?= csrf_field() ?>
      <input type="hidden" name="form_action" value="save">
      <div class="form-grid form-grid-2">
        <div class="form-group"><label>Lead Name *</label><input class="form-control" name="lead_name" required value="<?= e($l['lead_name'] ?? '') ?>"></div>
        <div class="form-group"><label>Mobile *</label><input class="form-control" name="mobile" required value="<?= e($l['mobile'] ?? '') ?>"></div>
        <div class="form-group"><label>Email</label><input class="form-control" name="email" value="<?= e($l['email'] ?? '') ?>"></div>
        <div class="form-group"><label>City</label><input class="form-control" name="city" value="<?= e($l['city'] ?? '') ?>"></div>
        <div class="form-group"><label>State</label><input class="form-control" name="state" value="<?= e($l['state'] ?? '') ?>"></div>
        <div class="form-group"><label>Business Interest</label>
          <select class="form-control" name="business_interest">
            <?php foreach (['Insurance', 'Bank', 'Both'] as $opt): ?>
              <option <?= ($l['business_interest'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Source</label>
          <select class="form-control" name="source">
            <?php foreach ($sources as $s): ?>
              <option <?= ($l['source'] ?? '') === $s ? 'selected' : '' ?>><?= e($s) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Status</label>
          <select class="form-control" name="status">
            <?php foreach ($statuses as $k => $lab): if ($k === 'all') continue; ?>
              <option value="<?= e($k) ?>" <?= ($l['status'] ?? 'New') === $k ? 'selected' : '' ?>><?= e($lab) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Buyer Type</label>
          <select class="form-control" name="buyer_type">
            <?php foreach (['Momentary Buyers', 'Regular Buyers', 'RVSF'] as $opt): ?>
              <option <?= ($l['buyer_type'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Assign To</label>
          <select class="form-control" name="assigned_to">
            <option value="">Unassigned</option>
            <?php foreach ($staff as $s): ?>
              <option value="<?= (int) $s['id'] ?>" <?= (int) ($l['assigned_to'] ?? 0) === (int) $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group span-2"><label>Vehicle Interest</label><input class="form-control" name="vehicle_interest" value="<?= e($l['vehicle_interest'] ?? '') ?>"></div>
        <div class="form-group span-2"><label>Comments</label><textarea class="form-control" name="comments"><?= e($l['comments'] ?? '') ?></textarea></div>
      </div>
      <button class="btn btn-orange mt-16" type="submit">Save Lead</button>
    </form>
  </div>

  <div class="panel">
    <h3 style="margin-top:0">Follow-ups</h3>
    <?php if ($id): ?>
      <form method="post" action="<?= e($formUrl) ?>" class="mb-16">
        <?= csrf_field() ?>
        <input type="hidden" name="form_action" value="add_followup">
        <div class="form-group"><label>Note</label><textarea class="form-control" name="note" required placeholder="Call feedback / next action"></textarea></div>
        <div class="form-grid form-grid-2">
          <div class="form-group"><label>Next Follow-up</label><input class="form-control" name="next_followup_at" placeholder="dd/mm/yyyy HH:mm:ss"></div>
          <div class="form-group"><label>Set Status</label>
            <select class="form-control" name="set_status">
              <?php foreach (['Contacted', 'Follow-up', 'Qualified', 'Lost'] as $st): ?>
                <option <?= ($l['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <button class="btn btn-orange mt-16" type="submit">Add Follow-up</button>
      </form>
      <?php foreach ($followups as $fu): ?>
        <div style="border-top:1px solid #eee;padding:10px 0;font-size:12px">
          <div><?= e($fu['note']) ?></div>
          <div style="color:#888;margin-top:4px">
            <?= e($fu['uname'] ?: 'Admin') ?> · <?= e(dt_fmt($fu['created_at'])) ?>
            <?php if ($fu['next_followup_at']): ?> · Next: <?= e(dt_fmt($fu['next_followup_at'])) ?><?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (!$followups): ?><p style="color:#888">No follow-ups yet.</p><?php endif; ?>
    <?php else: ?>
      <p style="color:#888">Save the lead first to add follow-ups.</p>
    <?php endif; ?>
  </div>
</div>
