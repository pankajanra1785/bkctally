<?php
$base = rtrim((string) config('base_url'), '/');
$tabs = [
  'basic' => 'Basic Details',
  'documents' => 'Documents',
  'transactions' => 'Transactions',
  'accounts' => 'Accounts',
  'refunds' => 'Refunds',
  'groups' => 'Groups',
  'preferences' => 'Preferences',
  'seller_blacklist' => 'Seller Blacklist',
  'auction_blacklist' => 'Auction Blacklist',
  'communication' => 'Communication History',
  'addresses' => 'User Addresses',
];
$pp = $p ?: [];
$v = fn($k, $d = '') => e((string)($pp[$k] ?? $d));
?>
<div class="page-actions">
  <div>
    <h1 class="page-title">Manage Participants<?= $p ? ' - '.e($p['participant_name']) : '' ?></h1>
    <div class="breadcrumb">Home / Manage Participants</div>
  </div>
  <a class="btn" href="index.php?page=participants">🔗 View Participants</a>
</div>

<?php if ($id): ?>
<div class="tabs mb-16">
  <?php foreach ($tabs as $k => $label): ?>
    <a class="<?= $tab===$k?'active':'' ?>" href="index.php?page=participant_edit&id=<?= (int)$id ?>&tab=<?= $k ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if ($tab === 'basic' || !$id): ?>
<form method="post" class="panel">
  <?= csrf_field() ?><input type="hidden" name="form_action" value="save_basic">
  <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:16px">
    <div>
      <div class="form-group"><label>Participant Name</label><input class="form-control" name="participant_name" required value="<?= $v('participant_name') ?>"></div>
      <div class="form-group"><label>Visible Name</label><input class="form-control" name="visible_name" value="<?= $v('visible_name') ?>"></div>
      <div class="form-group"><label><input type="checkbox" name="use_visible_name" value="1" <?= !empty($pp['use_visible_name'])?'checked':'' ?>> Use Visible Name</label></div>
      <div class="form-group"><label>Participant Type</label><input class="form-control" name="participant_type" value="<?= $v('participant_type','Buyer') ?>"></div>
      <div class="form-group"><label>User Type</label>
        <select class="form-control" name="user_type"><option>Non-Employee</option><option <?= ($pp['user_type']??'')==='Employee'?'selected':'' ?>>Employee</option></select>
      </div>
      <div class="form-group"><label>User Id</label><input class="form-control" name="user_id_code" value="<?= $v('user_id_code') ?>" placeholder="Auto if empty"></div>
      <div class="form-group"><label>Participant Clients</label><input class="form-control" name="participant_client" value="<?= $v('participant_client','Gaadi Experts') ?>"></div>
      <div class="form-group"><label>Entity Type</label>
        <select class="form-control" name="entity_type"><?php foreach (['Individual','Company','Partnership'] as $o): ?><option <?= ($pp['entity_type']??'Individual')===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
      </div>
      <div class="form-group"><label>PAN No.</label><input class="form-control" name="pan_no" value="<?= $v('pan_no') ?>"></div>
      <div class="form-group"><label>PAN Registered Name</label><input class="form-control" name="pan_registered_name" value="<?= $v('pan_registered_name') ?>"></div>
      <div class="form-group"><label>PAN Status</label><input class="form-control" name="pan_status" value="<?= $v('pan_status') ?>"></div>
      <div class="form-group"><label>Aadhaar Seeding Status</label><input class="form-control" name="aadhaar_seeding_status" value="<?= $v('aadhaar_seeding_status') ?>"></div>
    </div>
    <div>
      <div class="form-group"><label>Contact Person Name</label><input class="form-control" name="contact_person_name" value="<?= $v('contact_person_name') ?>"></div>
      <div class="form-group"><label>Contact Mobile Number (+91)</label><input class="form-control" name="contact_mobile" value="<?= $v('contact_mobile') ?>"></div>
      <div class="form-group"><label>Registered Mobile Number (+91)</label><input class="form-control" name="registered_mobile" value="<?= $v('registered_mobile') ?>"></div>
      <div class="form-group"><label>Email</label><input class="form-control" name="email" value="<?= $v('email') ?>"></div>
      <div class="form-group"><label>Buyer Eligible Business</label>
        <select class="form-control" name="buyer_eligible_business"><?php foreach (['Bank','Insurance','Both'] as $o): ?><option <?= ($pp['buyer_eligible_business']??'')===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
      </div>
      <div class="form-group"><label>Buyer Type</label>
        <select class="form-control" name="buyer_type"><?php foreach (['Momentary Buyers','Permanent'] as $o): ?><option <?= ($pp['buyer_type']??'Momentary Buyers')===$o?'selected':'' ?>><?= $o ?></option><?php endforeach; ?></select>
      </div>
      <div class="form-group"><label>Relationship Manager</label>
        <select class="form-control" name="relationship_manager_id"><option value="">Select</option>
          <?php foreach ($staff as $s): ?><option value="<?= (int)$s['id'] ?>" <?= ((int)($pp['relationship_manager_id']??0)===(int)$s['id'])?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Acquired By</label>
        <select class="form-control" name="acquired_by_id"><option value="">Select</option>
          <?php foreach ($staff as $s): ?><option value="<?= (int)$s['id'] ?>" <?= ((int)($pp['acquired_by_id']??0)===(int)$s['id'])?'selected':'' ?>><?= e($s['name']) ?> (<?= e($s['email']) ?>)</option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>GCD Code</label><input class="form-control" name="gcd_code" value="<?= $v('gcd_code') ?>" readonly></div>
      <div class="form-group"><label>Oracle Customer Account Number</label><input class="form-control" name="oracle_customer_account" value="<?= $v('oracle_customer_account') ?>"></div>
      <div class="form-group"><label>Oracle Customer Number</label><input class="form-control" name="oracle_customer_number" value="<?= $v('oracle_customer_number') ?>"></div>
      <div class="form-group"><label>OTP Verification</label><input class="form-control" name="otp_verification" value="<?= $v('otp_verification','Disabled') ?>" readonly></div>
      <div class="form-group"><label>Start Date</label><input class="form-control" name="start_date" value="<?= e(date_fmt($pp['start_date'] ?? null)) ?>"></div>
      <div class="form-group"><label>Expiry Date</label><input class="form-control" name="expiry_date" value="<?= e(date_fmt($pp['expiry_date'] ?? null)) ?>"></div>
      <div class="form-group"><label><input type="checkbox" name="pcc_verified" value="1" <?= !empty($pp['pcc_verified'])?'checked':'' ?>> PCC Verified</label></div>
      <div class="form-group"><label>Comment</label><input class="form-control" name="comment" value="<?= $v('comment') ?>"></div>
      <div class="form-group"><label>Login Password <?= $id?'(leave blank to keep)':'' ?></label><input class="form-control" type="password" name="password"></div>
      <div class="form-group"><label>Status</label>
        <select class="form-control" name="status">
          <?php foreach (['Active','Inactive','Incomplete (Payment Verification Pending)'] as $o): ?>
            <option <?= ($pp['status']??'Active')===$o?'selected':'' ?>><?= $o ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div>
      <h4>Permanent Address</h4>
      <div class="form-group"><label>Permanent Address</label><textarea class="form-control" id="permanent_address" name="permanent_address"><?= $v('permanent_address') ?></textarea></div>
      <div class="form-group"><label>Pin Code</label><input class="form-control" id="permanent_pincode" name="permanent_pincode" value="<?= $v('permanent_pincode') ?>"></div>
      <div class="form-group"><label>State</label>
        <select class="form-control" id="permanent_state" name="permanent_state"><option value="">Select</option>
          <?php foreach ($states as $s): ?><option <?= ($pp['permanent_state']??'')===$s['name']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>City</label><input class="form-control" id="permanent_city" name="permanent_city" value="<?= $v('permanent_city') ?>"></div>
      <h4>Office Address</h4>
      <div class="form-group"><label><input type="checkbox" id="office_same_as_permanent" name="office_same_as_permanent" value="1" <?= !isset($pp['office_same_as_permanent']) || !empty($pp['office_same_as_permanent'])?'checked':'' ?>> Office Address Same as permanent address</label></div>
      <div class="form-group"><label>Office Address</label><textarea class="form-control" id="office_address" name="office_address"><?= $v('office_address') ?></textarea></div>
      <div class="form-group"><label>Pin Code</label><input class="form-control" id="office_pincode" name="office_pincode" value="<?= $v('office_pincode') ?>"></div>
      <div class="form-group"><label>State</label><input class="form-control" id="office_state" name="office_state" value="<?= $v('office_state') ?>"></div>
      <div class="form-group"><label>City</label><input class="form-control" id="office_city" name="office_city" value="<?= $v('office_city') ?>"></div>
      <div class="gst-box mt-16">
        <h4>GST Details</h4>
        <div class="form-group"><label>GST Registered</label>
          <select class="form-control" name="gst_registered"><option <?= ($pp['gst_registered']??'NO')==='NO'?'selected':'' ?>>NO</option><option <?= ($pp['gst_registered']??'')==='YES'?'selected':'' ?>>YES</option></select>
        </div>
      </div>
    </div>
  </div>
  <div class="center mt-16">
    <button class="btn" type="reset">Clear</button>
    <button class="btn btn-orange btn-lg" type="submit">Save and Proceed</button>
  </div>
</form>
<?php endif; ?>

<?php if ($id && $tab === 'documents'): ?>
<div class="panel">
  <h3>Upload Documents</h3>
  <p>Allowed File Types: JPG | JPEG | PNG · Allowed File Size: 1M/Doc <span class="text-red">(Required Fields)</span></p>
  <div class="doc-grid">
    <?php foreach ($docTypes as $key => $label):
      $doc = $docsByType[$key] ?? null; ?>
      <div class="doc-card">
        <h4><?= e($label) ?>
          <?php if ($doc): ?>
            <form method="post" style="position:absolute;right:6px;top:4px;display:inline">
              <?= csrf_field() ?><input type="hidden" name="form_action" value="delete_doc"><input type="hidden" name="doc_id" value="<?= (int)$doc['id'] ?>">
              <button type="submit" style="border:0;background:none;color:#c00;cursor:pointer">×</button>
            </form>
          <?php endif; ?>
        </h4>
        <div class="doc-preview">
          <?php if ($doc && $doc['file_path']): ?>
            <img src="<?= e(media_url($doc['file_path'])) ?>" alt="">
          <?php else: ?>
            <div class="placeholder">📄</div>
          <?php endif; ?>
        </div>
        <form method="post" enctype="multipart/form-data" class="doc-footer">
          <?= csrf_field() ?>
          <input type="hidden" name="form_action" value="upload_doc">
          <input type="hidden" name="doc_type" value="<?= e($key) ?>">
          <label class="btn btn-sm">Browse<input type="file" name="doc_file" accept=".jpg,.jpeg,.png" style="display:none" onchange="this.form.submit()"></label>
          <input type="text" name="description" value="<?= e($doc['description'] ?? '') ?>" placeholder="Description">
        </form>
      </div>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'transactions'): ?>
<div class="panel">
  <h3 class="center">Account Summary</h3>
  <div class="summary-grid">
    <div class="item"><div class="val"><?= number_format((float)($wallet['wallet_balance']??0),0) ?></div><div class="lbl">Wallet Balance</div></div>
    <div class="item"><div class="val"><?= number_format((float)($wallet['security_deposit']??0),0) ?></div><div class="lbl">Security Deposit<br>NOC: <?= number_format((float)($wallet['noc_deposit']??0),0) ?> · TAV: <?= number_format((float)($wallet['tav_deposit']??0),0) ?></div></div>
    <div class="item"><div class="val"><?= number_format((float)($wallet['blocked_amount']??0),0) ?></div><div class="lbl">Blocked Amount</div></div>
    <div class="item"><div class="val"><?= number_format((float)($wallet['initial_buying_limit']??0),0) ?></div><div class="lbl">Initial Buying Limit</div></div>
    <div class="item"><div class="val"><?= number_format((float)($wallet['used_buying_limit']??0),0) ?></div><div class="lbl">Used Buying Limit</div></div>
    <div class="item"><div class="val"><?= number_format((float)($wallet['current_buying_limit']??0),0) ?></div><div class="lbl">Current Buying Limit</div></div>
  </div>
  <div class="center">
    <button class="btn btn-orange" data-modal="modalTxn">Add Transaction</button>
    <button class="btn btn-orange" data-modal="modalLimit">Update Buying Limit</button>
    <button class="btn btn-orange" data-modal="modalViewOnly">View Only Exception</button>
  </div>
  <div class="flex mt-16" style="gap:16px">
    <div class="panel flex-1">
      <label>Buyer Payment Link</label>
      <input class="form-control" value="<?= $v('payment_link') ?>" readonly>
    </div>
    <div class="panel" style="min-width:280px">
      <h4>Buyer Past Wins Information (B2B)</h4>
      <div>Total Bid Count: <?= (int)($bidStats['total_bid_count']??0) ?></div>
      <div>GMV of bank vehicles lifted: Rs. <?= number_format((float)($bidStats['gmv_bank']??0),0) ?></div>
      <div>GMV of insurance vehicles lifted: Rs. <?= number_format((float)($bidStats['gmv_ins']??0),0) ?></div>
      <div>Buyer Average Winning Amount: Rs. <?= number_format((float)($bidStats['avg_win']??0),2) ?></div>
    </div>
  </div>
  <div class="sub-tabs">
    <a class="<?= $subTab==='wallet'?'active':'' ?>" href="?page=participant_edit&id=<?= (int)$id ?>&tab=transactions&sub=wallet">Wallet Transactions</a>
    <a class="<?= $subTab==='fee'?'active':'' ?>" href="?page=participant_edit&id=<?= (int)$id ?>&tab=transactions&sub=fee">Fee History</a>
    <a class="<?= $subTab==='deposit'?'active':'' ?>" href="?page=participant_edit&id=<?= (int)$id ?>&tab=transactions&sub=deposit">Deposit History</a>
  </div>
  <div class="table-wrap">
    <?php if ($subTab === 'wallet'): ?>
    <table class="data-table">
      <thead><tr><th>Date</th><th>Type</th><th>Added By</th><th>Amount</th><th>Description</th><th>Outstanding Balance</th><th>Status</th><th>Payment Verification date</th></tr></thead>
      <tbody>
      <?php foreach ($txns as $t): ?>
        <tr>
          <td><?= e(dt_fmt($t['txn_date'])) ?></td><td><?= e($t['txn_type']) ?></td><td><?= e($t['added_by_name']) ?></td>
          <td><?= number_format((float)$t['amount'],2) ?></td><td><?= e($t['description']) ?></td>
          <td><?= number_format((float)$t['outstanding_balance'],2) ?></td><td><?= e($t['status']) ?></td>
          <td><?= e(dt_fmt($t['payment_verification_date'])) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$txns): ?><tr><td colspan="8">No data available in table.</td></tr><?php endif; ?>
      </tbody>
    </table>
    <?php elseif ($subTab === 'fee'): ?>
    <table class="data-table"><thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Description</th></tr></thead>
      <tbody><?php foreach ($fees as $t): ?><tr><td><?= e(dt_fmt($t['fee_date'])) ?></td><td><?= e($t['fee_type']) ?></td><td><?= number_format((float)$t['amount'],2) ?></td><td><?= e($t['description']) ?></td></tr><?php endforeach; ?>
      <?php if (!$fees): ?><tr><td colspan="4">No data available in table.</td></tr><?php endif; ?></tbody></table>
    <?php else: ?>
    <table class="data-table"><thead><tr><th>Date</th><th>Type</th><th>Amount</th><th>Description</th></tr></thead>
      <tbody><?php foreach ($deposits as $t): ?><tr><td><?= e(dt_fmt($t['deposit_date'])) ?></td><td><?= e($t['deposit_type']) ?></td><td><?= number_format((float)$t['amount'],2) ?></td><td><?= e($t['description']) ?></td></tr><?php endforeach; ?>
      <?php if (!$deposits): ?><tr><td colspan="4">No data available in table.</td></tr><?php endif; ?></tbody></table>
    <?php endif; ?>
  </div>
</div>

<div class="modal-backdrop" id="modalTxn"><div class="modal"><div class="modal-header">Add Transaction <button class="close" data-close-modal>&times;</button></div>
  <form method="post" class="modal-body"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_transaction">
    <div class="form-group"><label>Type</label><select class="form-control" name="txn_type"><option>Credit</option><option>Debit</option></select></div>
    <div class="form-group"><label>Amount</label><input class="form-control" name="amount" required></div>
    <div class="form-group"><label>Description</label><input class="form-control" name="description"></div>
    <div class="modal-footer"><button class="btn" type="button" data-close-modal>Cancel</button><button class="btn btn-orange">Save</button></div>
  </form>
</div></div>
<div class="modal-backdrop" id="modalLimit"><div class="modal"><div class="modal-header">Update Buying Limit <button class="close" data-close-modal>&times;</button></div>
  <form method="post" class="modal-body"><?= csrf_field() ?><input type="hidden" name="form_action" value="update_buying_limit">
    <div class="form-group"><label>Initial</label><input class="form-control" name="initial_buying_limit" value="<?= e((string)($wallet['initial_buying_limit']??0)) ?>"></div>
    <div class="form-group"><label>Used</label><input class="form-control" name="used_buying_limit" value="<?= e((string)($wallet['used_buying_limit']??0)) ?>"></div>
    <div class="form-group"><label>Current</label><input class="form-control" name="current_buying_limit" value="<?= e((string)($wallet['current_buying_limit']??0)) ?>"></div>
    <div class="modal-footer"><button class="btn" type="button" data-close-modal>Cancel</button><button class="btn btn-orange">Save</button></div>
  </form>
</div></div>
<div class="modal-backdrop" id="modalViewOnly"><div class="modal"><div class="modal-header">View Only Exception <button class="close" data-close-modal>&times;</button></div>
  <form method="post" class="modal-body"><?= csrf_field() ?><input type="hidden" name="form_action" value="toggle_view_only">
    <div class="form-group"><label><input type="checkbox" name="enable_view_only" value="1" <?= !empty($pp['enable_view_only'])?'checked':'' ?>> Enable View Only Access</label></div>
    <div class="form-group"><label>Label</label><input class="form-control" name="view_only_label" value="<?= $v('view_only_label','Bank') ?>"></div>
    <div class="modal-footer"><button class="btn" type="button" data-close-modal>Cancel</button><button class="btn btn-orange">Save</button></div>
  </form>
</div></div>
<?php endif; ?>

<?php if ($id && $tab === 'groups'): ?>
<div class="panel">
  <button class="btn btn-orange" type="button" onclick="openPamModal('modalGroups')">Assign Groups</button>
  <div class="table-wrap mt-16">
    <table class="data-table">
      <thead><tr><th>ID</th><th>Group Name</th><th>Business</th><th>Vehicle Type</th><th>Region</th></tr></thead>
      <tbody>
      <?php foreach ($groups as $g): if (!in_array($g['id'], $myGroups)): continue; endif; ?>
        <tr>
          <td><?= (int) $g['id'] ?></td>
          <td><a class="link-name" href="index.php?page=masters&section=groups"><?= e($g['group_name']) ?></a></td>
          <td><?= e($g['business']) ?></td>
          <td><?= e($g['vehicle_type'] ?: 'null') ?></td>
          <td><?= e($g['region']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<div class="modal-backdrop" id="modalGroups">
  <div class="modal ag-modal">
    <div class="modal-header">Assign Groups <button type="button" class="close" onclick="closePamModal(this)">&times;</button></div>
    <form method="post" class="modal-body">
      <?= csrf_field() ?><input type="hidden" name="form_action" value="assign_groups">
      <div class="ag-filters">
        <div class="form-group"><label>Group Name</label><input class="form-control" id="g_name" placeholder=""></div>
        <div class="form-group"><label>Vehicle Type</label>
          <select class="form-control" id="g_vtype"><option value="">All</option>
            <?php foreach (['2 Wheeler','4 Wheeler','Commercial Vehicle','Construction Equipment'] as $vt): ?>
              <option><?= $vt ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>Insurance</label>
          <select class="form-control" id="g_ins"><option value="">All</option><option>Insurance</option><option>Bank</option></select>
        </div>
        <div class="form-group"><label>Region</label>
          <select class="form-control" id="g_region"><option value="">All</option>
            <?php foreach (['North','South','East','West','Central','All India'] as $r): ?><option><?= $r ?></option><?php endforeach; ?>
          </select>
        </div>
        <div class="form-group"><label>State</label><input class="form-control" id="g_state" placeholder=""></div>
        <div class="form-group"><label>City</label><input class="form-control" id="g_city" placeholder=""></div>
        <div class="form-group"><label>&nbsp;</label><button type="button" class="btn btn-orange" id="g_search">Search</button></div>
      </div>
      <h4 class="ag-title">Group Membership</h4>
      <div class="table-wrap">
        <table class="data-table" id="g_table">
          <thead>
            <tr>
              <th>Select</th><th>ID</th><th>Group Name</th><th>Business</th>
              <th>Vechicle Type</th><th>Region</th><th>State</th><th>City</th><th>Seller</th><th>No. of Participants</th>
            </tr>
          </thead>
          <tbody>
          <?php foreach ($groups as $g): ?>
            <tr class="<?= in_array($g['id'], $myGroups) ? 'ag-selected' : '' ?>"
                data-name="<?= e(strtolower($g['group_name'])) ?>"
                data-vtype="<?= e(strtolower((string) ($g['vehicle_type'] ?? ''))) ?>"
                data-ins="<?= e(strtolower((string) ($g['business'] ?? ''))) ?>"
                data-region="<?= e(strtolower((string) ($g['region'] ?? ''))) ?>"
                data-state="<?= e(strtolower((string) ($g['state'] ?? ''))) ?>"
                data-city="<?= e(strtolower((string) ($g['city'] ?? ''))) ?>">
              <td><input type="checkbox" name="group_ids[]" value="<?= (int) $g['id'] ?>" <?= in_array($g['id'], $myGroups) ? 'checked' : '' ?>></td>
              <td><?= (int) $g['id'] ?></td>
              <td><a class="link-name" href="index.php?page=masters&section=groups"><?= e($g['group_name']) ?></a></td>
              <td><?= e($g['business']) ?></td>
              <td><?= e($g['vehicle_type'] ?: 'null') ?></td>
              <td><?= e($g['region'] ?: '') ?></td>
              <td><?= e($g['state'] ?: 'N/A') ?></td>
              <td><?= e($g['city'] ?: 'N/A') ?></td>
              <td><?= e($g['seller'] ?: 'NA') ?></td>
              <td><?= (int) $g['participant_count'] ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <div class="modal-footer">
        <button class="btn" type="button" onclick="closePamModal(this)">Cancel</button>
        <button class="btn btn-orange" type="submit">Save Groups</button>
      </div>
    </form>
  </div>
</div>
<script>
(function(){
  function filterGroups(){
    var name = (document.getElementById('g_name').value || '').toLowerCase();
    var vtype = (document.getElementById('g_vtype').value || '').toLowerCase();
    var ins = (document.getElementById('g_ins').value || '').toLowerCase();
    var region = (document.getElementById('g_region').value || '').toLowerCase();
    var state = (document.getElementById('g_state').value || '').toLowerCase();
    var city = (document.getElementById('g_city').value || '').toLowerCase();
    document.querySelectorAll('#g_table tbody tr').forEach(function(tr){
      var ok = true;
      if (name && (tr.getAttribute('data-name') || '').indexOf(name) === -1) ok = false;
      if (vtype && (tr.getAttribute('data-vtype') || '').indexOf(vtype) === -1) ok = false;
      if (ins && (tr.getAttribute('data-ins') || '').indexOf(ins) === -1) ok = false;
      if (region && (tr.getAttribute('data-region') || '').indexOf(region) === -1) ok = false;
      if (state && (tr.getAttribute('data-state') || '').indexOf(state) === -1) ok = false;
      if (city && (tr.getAttribute('data-city') || '').indexOf(city) === -1) ok = false;
      tr.style.display = ok ? '' : 'none';
    });
  }
  var btn = document.getElementById('g_search');
  if (btn) btn.addEventListener('click', filterGroups);
  ['g_name','g_vtype','g_ins','g_region','g_state','g_city'].forEach(function(id){
    var el = document.getElementById(id);
    if (el) el.addEventListener('keyup', function(e){ if (e.key === 'Enter') filterGroups(); });
  });
})();
function openPamModal(id){ var m=document.getElementById(id); if(m) m.classList.add('show'); }
function closePamModal(el){ var m=el&&el.closest?el.closest('.modal-backdrop'):null; if(m) m.classList.remove('show'); }
</script>
<?php endif; ?>

<?php if ($id && $tab === 'accounts'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="save_account">
    <div class="form-group"><label>Account Holder</label><input class="form-control" name="account_holder" required></div>
    <div class="form-group"><label>Bank Name</label><input class="form-control" name="bank_name"></div>
    <div class="form-group"><label>Account Number</label><input class="form-control" name="account_number"></div>
    <div class="form-group"><label>IFSC</label><input class="form-control" name="ifsc"></div>
    <div class="form-group"><label>Branch</label><input class="form-control" name="branch"></div>
    <div class="form-group"><label><input type="checkbox" name="is_primary" value="1"> Primary</label></div>
    <div class="form-group"><button class="btn btn-orange">Add Account</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Holder</th><th>Bank</th><th>Account</th><th>IFSC</th><th>Branch</th></tr></thead>
  <tbody><?php foreach ($accounts as $a): ?><tr><td><?= e($a['account_holder']) ?></td><td><?= e($a['bank_name']) ?></td><td><?= e($a['account_number']) ?></td><td><?= e($a['ifsc']) ?></td><td><?= e($a['branch']) ?></td></tr><?php endforeach; ?>
  <?php if (!$accounts): ?><tr><td colspan="5">No accounts</td></tr><?php endif; ?></tbody></table>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'refunds'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_refund">
    <div class="form-group"><label>Amount</label><input class="form-control" name="amount" required></div>
    <div class="form-group span-2"><label>Reason</label><input class="form-control" name="reason"></div>
    <div class="form-group"><button class="btn btn-orange">Add Refund</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Date</th><th>Amount</th><th>Reason</th><th>Status</th></tr></thead>
  <tbody><?php foreach ($refunds as $r): ?><tr><td><?= e(dt_fmt($r['created_at'])) ?></td><td><?= number_format((float)$r['amount'],2) ?></td><td><?= e($r['reason']) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?>
  <?php if (!$refunds): ?><tr><td colspan="4">No refunds</td></tr><?php endif; ?></tbody></table>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'preferences'): ?>
<?php $pj = json_decode($prefs['preferences_json'] ?? '{}', true) ?: []; ?>
<div class="panel">
  <form method="post"><?= csrf_field() ?><input type="hidden" name="form_action" value="save_prefs">
    <div class="checkbox-row">
      <label><input type="checkbox" name="prefs[email_alerts]" value="1" <?= !empty($pj['email_alerts'])?'checked':'' ?>> Email Alerts</label>
      <label><input type="checkbox" name="prefs[sms_alerts]" value="1" <?= !empty($pj['sms_alerts'])?'checked':'' ?>> SMS Alerts</label>
      <label><input type="checkbox" name="prefs[whatsapp]" value="1" <?= !empty($pj['whatsapp'])?'checked':'' ?>> WhatsApp</label>
      <label><input type="checkbox" name="prefs[bank_auctions]" value="1" <?= !empty($pj['bank_auctions'])?'checked':'' ?>> Bank Auctions</label>
      <label><input type="checkbox" name="prefs[insurance_auctions]" value="1" <?= !empty($pj['insurance_auctions'])?'checked':'' ?>> Insurance Auctions</label>
    </div>
    <button class="btn btn-orange">Save Preferences</button>
  </form>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'seller_blacklist'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_seller_blacklist">
    <div class="form-group"><label>Seller Name</label><input class="form-control" name="seller_name" required></div>
    <div class="form-group span-2"><label>Reason</label><input class="form-control" name="reason"></div>
    <div class="form-group"><button class="btn btn-orange">Add</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Seller</th><th>Reason</th><th>Date</th></tr></thead>
  <tbody><?php foreach ($sellerBl as $r): ?><tr><td><?= e($r['seller_name']) ?></td><td><?= e($r['reason']) ?></td><td><?= e(dt_fmt($r['created_at'])) ?></td></tr><?php endforeach; ?>
  <?php if (!$sellerBl): ?><tr><td colspan="3">None</td></tr><?php endif; ?></tbody></table>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'auction_blacklist'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_auction_blacklist">
    <div class="form-group"><label>Auction</label>
      <select class="form-control" name="auction_id"><option value="">All Auctions</option>
        <?php foreach ($auctionsList as $a): ?><option value="<?= (int)$a['id'] ?>"><?= e($a['auction_name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="form-group span-2"><label>Reason</label><input class="form-control" name="reason"></div>
    <div class="form-group"><button class="btn btn-orange">Add</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Auction</th><th>Reason</th><th>Date</th></tr></thead>
  <tbody><?php foreach ($auctionBl as $r): ?><tr><td><?= e($r['auction_name'] ?: 'All') ?></td><td><?= e($r['reason']) ?></td><td><?= e(dt_fmt($r['created_at'])) ?></td></tr><?php endforeach; ?>
  <?php if (!$auctionBl): ?><tr><td colspan="3">None</td></tr><?php endif; ?></tbody></table>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'communication'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-2"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_comm">
    <div class="form-group"><label>Channel</label><select class="form-control" name="channel"><option>email</option><option>sms</option><option>call</option></select></div>
    <div class="form-group"><label>Subject</label><input class="form-control" name="subject"></div>
    <div class="form-group span-2"><label>Body</label><textarea class="form-control" name="body"></textarea></div>
    <div class="form-group"><button class="btn btn-orange">Log Communication</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Date</th><th>Channel</th><th>Subject</th><th>Status</th></tr></thead>
  <tbody><?php foreach ($comms as $r): ?><tr><td><?= e(dt_fmt($r['created_at'])) ?></td><td><?= e($r['channel']) ?></td><td><?= e($r['subject']) ?></td><td><?= e($r['status']) ?></td></tr><?php endforeach; ?>
  <?php if (!$comms): ?><tr><td colspan="4">No history</td></tr><?php endif; ?></tbody></table>
</div>
<?php endif; ?>

<?php if ($id && $tab === 'addresses'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_address">
    <div class="form-group"><label>Type</label><input class="form-control" name="address_type" value="Other"></div>
    <div class="form-group span-2"><label>Address</label><textarea class="form-control" name="address"></textarea></div>
    <div class="form-group"><label>Pincode</label><input class="form-control" name="pincode"></div>
    <div class="form-group"><label>State</label><input class="form-control" name="state"></div>
    <div class="form-group"><label>City</label><input class="form-control" name="city"></div>
    <div class="form-group"><button class="btn btn-orange">Add Address</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Type</th><th>Address</th><th>City</th><th>State</th><th>Pin</th></tr></thead>
  <tbody><?php foreach ($addresses as $r): ?><tr><td><?= e($r['address_type']) ?></td><td><?= e($r['address']) ?></td><td><?= e($r['city']) ?></td><td><?= e($r['state']) ?></td><td><?= e($r['pincode']) ?></td></tr><?php endforeach; ?>
  <?php if (!$addresses): ?><tr><td colspan="5">No addresses</td></tr><?php endif; ?></tbody></table>
</div>
<?php endif; ?>
