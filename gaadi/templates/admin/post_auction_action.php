<?php
$v = $vehicle;
$highest = (float) ($stats['highest_bid'] ?? 0);
$actionUrl = $formActionUrl ?? ('index.php?page=post_auction_action&vehicle_id=' . (int) ($vehicleId ?? $v['id']));
$vid = (int) ($vehicleId ?? $v['id']);
$feeDefault = round($highest * 0.04, 2);
$txnFee = (float) ($lastAction['transaction_fee'] ?? $feeDefault);
$buyerName = $winner['participant_name'] ?? 'N/A';
$buyerMobile = $winner['registered_mobile'] ?? '';
$pam = trim((string) ($v['post_auction_manager'] ?? '')) ?: 'N/A';
$zonal = trim((string) ($v['bd_regional_head'] ?? $v['other_manager'] ?? '')) ?: 'N/A';
$tl = trim((string) ($v['cardekho_tl'] ?? '')) ?: 'N/A';
$openNext = (int) get('open_next', 0);
$statusLabel = $statuses[$currentPost] ?? $currentPost;
$statusWhen = $lastAction['created_at'] ?? $v['updated_at'] ?? $v['end_date'] ?? null;
$statusUser = 'administrator';
$sellerName = $v['seller_name'] ?? ($v['insured_name'] ?? 'N/A');
?>
<div class="paa-page">
  <!-- Info header grid (screenshot 10.38.36 PM) -->
  <div class="paa-info-grid">
    <div class="paa-kv"><div class="paa-k">Vehicle Name</div><div class="paa-v"><a class="link-name" href="index.php?page=vehicle_edit&id=<?= $vid ?>"><?= e(vehicle_title($v)) ?></a></div></div>
    <div class="paa-kv"><div class="paa-k">Registration Number</div><div class="paa-v"><a class="link-name" href="index.php?page=vehicle_edit&id=<?= $vid ?>"><?= e($v['reg_no']) ?></a></div></div>
    <div class="paa-kv"><div class="paa-k">VID</div><div class="paa-v"><a class="link-name" href="index.php?page=vehicle_edit&id=<?= $vid ?>"><?= e($v['public_vid']) ?></a></div></div>
    <div class="paa-kv"><div class="paa-k">Seller Name</div><div class="paa-v"><?= e($sellerName ?: 'N/A') ?></div></div>
    <div class="paa-kv"><div class="paa-k">Auction Name</div><div class="paa-v"><?php if (!empty($v['auction_id'])): ?><a class="link-name" href="index.php?page=auction_edit&id=<?= (int) $v['auction_id'] ?>"><?= e($v['auction_name'] ?: '-') ?></a><?php else: ?>-<?php endif; ?></div></div>
    <div class="paa-kv"><div class="paa-k">Buyer Name</div><div class="paa-v"><?php if ($winner): ?><a class="link-name" href="index.php?page=participant_edit&id=<?= (int) $winner['id'] ?>"><?= e($buyerName) ?></a><?php else: ?>N/A<?php endif; ?></div></div>
    <div class="paa-kv"><div class="paa-k">Auction End Date</div><div class="paa-v"><?= e(dt_fmt($v['end_date'])) ?></div></div>

    <div class="paa-kv"><div class="paa-k">Buyer Number</div><div class="paa-v"><?= e($buyerMobile ? '+91-' . ltrim($buyerMobile, '+91') : 'N/A') ?></div></div>
    <div class="paa-kv"><div class="paa-k">Final bid</div><div class="paa-v text-orange">₹ <?= number_format($highest, 0) ?></div></div>
    <div class="paa-kv"><div class="paa-k">Status</div><div class="paa-v status-active"><?= e($statusLabel) ?></div></div>
    <div class="paa-kv"><div class="paa-k">Transaction fee</div><div class="paa-v">₹ <?= number_format($txnFee, 0) ?></div></div>
    <div class="paa-kv"><div class="paa-k">Transaction Fee Status</div><div class="paa-v">N/A</div></div>
    <div class="paa-kv"><div class="paa-k">QC Manager</div><div class="paa-v">N/A</div></div>
    <div class="paa-kv"><div class="paa-k">Post Auction Manager</div><div class="paa-v"><?= e($pam) ?> <?php if ($pam !== 'N/A'): ?><a class="paa-viewall" href="#">View All</a><?php endif; ?></div></div>

    <div class="paa-kv"><div class="paa-k">BD Regional Head</div><div class="paa-v"><?= e(trim((string) ($v['bd_regional_head'] ?? '')) ?: 'N/A') ?></div></div>
    <div class="paa-kv"><div class="paa-k">Key Account Manager</div><div class="paa-v">N/A</div></div>
    <div class="paa-kv"><div class="paa-k">Zonal Head Manager</div><div class="paa-v"><?= e($zonal) ?></div></div>
    <div class="paa-kv"><div class="paa-k">Team Leader</div><div class="paa-v"><?= e($tl) ?></div></div>
    <div class="paa-kv"><div class="paa-k">RC Book Status</div><div class="paa-v"><?= e($v['rc_available'] ?: 'N/A') ?></div></div>
    <div class="paa-kv"><div class="paa-k">Business</div><div class="paa-v"><?= e($v['business_type'] ?: '-') ?></div></div>
    <div class="paa-kv"><div class="paa-k">Bids</div><div class="paa-v"><?= (int) ($stats['bid_count'] ?? 0) ?></div></div>
  </div>

  <div class="paa-body">
    <!-- Vertical workflow -->
    <div class="paa-flow">
      <button class="paa-flow-node" type="button" onclick="openPamModal('modalNext')">Choose Next Step</button>
      <div class="paa-flow-line"><span></span></div>
      <div class="paa-flow-node paa-flow-current"><?= e($statusLabel) ?></div>
      <?php if ($statusWhen): ?>
        <div class="paa-flow-meta">
          <span>📅 <?= e(dt_fmt($statusWhen, 'd-m-Y')) ?></span>
          <span>🕐 <?= e(dt_fmt($statusWhen, 'H:i:s')) ?></span>
          <span>👤 <?= e($statusUser) ?></span>
        </div>
      <?php endif; ?>

      <div class="paa-flow-actions">
        <?php if ($quote): ?>
          <button class="btn btn-orange btn-sm" type="button" onclick="openPamModal('modalQuote')">Normal Quote</button>
          <button class="btn btn-orange btn-sm" type="button" onclick="openPamModal('modalPublish')">Publish</button>
        <?php endif; ?>
        <?php foreach ($nextActions as $st => $label): ?>
          <?php if ($st === 'payment_detail_shared'): ?>
            <button class="btn btn-sm" type="button" onclick="openPamModal('modalPayment')"><?= e($label) ?></button>
          <?php else: ?>
            <form method="post" action="<?= e($actionUrl) ?>" style="display:inline">
              <?= csrf_field() ?>
              <input type="hidden" name="vehicle_id" value="<?= $vid ?>">
              <input type="hidden" name="form_action" value="set_post_status">
              <input type="hidden" name="post_status" value="<?= e($st) ?>">
              <button class="btn btn-sm" type="submit"><?= e($label) ?></button>
            </form>
          <?php endif; ?>
        <?php endforeach; ?>
        <a class="btn btn-sm" href="index.php?page=post_auctions&status=<?= e($currentPost) ?>">Back to List</a>
      </div>

      <?php if ($topBids): ?>
        <div class="panel" style="margin-top:20px;width:100%;max-width:520px">
          <h4 style="margin-top:0">Top Bids</h4>
          <table class="data-table">
            <thead><tr><th>#</th><th>Buyer</th><th>Amount</th></tr></thead>
            <tbody>
            <?php foreach ($topBids as $i => $b): ?>
              <tr>
                <td><?= $i + 1 ?></td>
                <td><a class="link-name" href="index.php?page=participant_edit&id=<?= (int) $b['participant_id'] ?>"><?= e($b['participant_name']) ?></a></td>
                <td>₹ <?= number_format((float) $b['amount'], 0) ?></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php endif; ?>
    </div>

    <!-- Right panel -->
    <div class="paa-side">
      <div class="paa-side-links">
        <a href="index.php?page=vehicle_edit&id=<?= $vid ?>">Uploaded Documents</a>
        <a href="#" onclick="openPamModal('modalNext'); return false;">Send Mail</a>
      </div>
      <div class="panel paa-follow">
        <div class="paa-follow-head">
          <strong>Add new follow up</strong>
          <span class="paa-plus">+</span>
        </div>
        <form method="post" action="<?= e($actionUrl) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="vehicle_id" value="<?= $vid ?>">
          <input type="hidden" name="form_action" value="add_followup">
          <textarea class="form-control" name="note" placeholder="Write your feedback" required></textarea>
          <div style="text-align:right;margin-top:10px">
            <button class="btn btn-sm" type="submit">Submit</button>
          </div>
        </form>
        <?php foreach (array_slice($followups, 0, 8) as $fu): ?>
          <div class="paa-fu-item">
            <?= e($fu['note']) ?>
            <div class="paa-fu-meta"><?= e($fu['uname'] ?: 'Admin') ?> · <?= e(dt_fmt($fu['created_at'])) ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="panel">
        <h4 style="margin-top:0">Pipeline override</h4>
        <form method="post" action="<?= e($actionUrl) ?>">
          <?= csrf_field() ?>
          <input type="hidden" name="vehicle_id" value="<?= $vid ?>">
          <input type="hidden" name="form_action" value="set_post_status">
          <select class="form-control" name="post_status" required>
            <?php foreach ($statuses as $k => $lab): if ($k === 'all') continue; ?>
              <option value="<?= e($k) ?>" <?= $currentPost === $k ? 'selected' : '' ?>><?= e($lab) ?></option>
            <?php endforeach; ?>
          </select>
          <button class="btn btn-orange btn-sm mt-16" type="submit">Update Status</button>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- ===== Choose Next Step (client-critical) ===== -->
<div class="modal-backdrop <?= $openNext ? 'show' : '' ?>" id="modalNext">
  <div class="modal paa-modal-next">
    <div class="modal-header">Choose Next Step <button type="button" class="close" onclick="closePamModal(this)">&times;</button></div>
    <form method="post" action="<?= e($actionUrl) ?>" class="modal-body" id="formNextStep">
      <?= csrf_field() ?>
      <input type="hidden" name="vehicle_id" value="<?= $vid ?>">
      <input type="hidden" name="form_action" value="save_next_step">
      <input type="hidden" name="publish" id="publish_flag" value="0">

      <div class="paa-qc-row">
        <label class="paa-radio"><input type="radio" name="qc_status" value="QC Done" <?= $currentPost !== 'qc_hold' ? 'checked' : '' ?>> QC Done</label>
        <label class="paa-radio"><input type="radio" name="qc_status" value="QC Hold" <?= $currentPost === 'qc_hold' ? 'checked' : '' ?>> QC Hold</label>
      </div>

      <div class="paa-next-grid">
        <div class="paa-next-col">
          <div class="form-group paa-field">
            <label>Highest Bid</label>
            <input class="form-control" value="<?= e(number_format($highest, 0, '.', '')) ?>" readonly>
          </div>
          <div class="form-group paa-field">
            <label>Final Bid</label>
            <select class="form-control" id="final_bid_select" onchange="syncFinal()">
              <?php foreach ($topBids as $b): ?>
                <option value="<?= e($b['amount'] . '|' . $b['participant_id']) ?>"><?= number_format((float) $b['amount'], 0, '.', '') ?> (<?= e($b['participant_name']) ?>)</option>
              <?php endforeach; ?>
              <?php if (!$topBids): ?>
                <option value="<?= e((string) $highest) ?>|<?= (int) ($stats['winner_id'] ?? 0) ?>"><?= number_format($highest, 0, '.', '') ?></option>
              <?php endif; ?>
            </select>
            <input type="hidden" name="final_bid" id="final_bid" value="<?= e((string) $highest) ?>">
            <input type="hidden" name="final_bidder_id" id="final_bidder_id" value="<?= (int) ($stats['winner_id'] ?? 0) ?>">
          </div>
          <div class="form-group paa-field">
            <label>Adjustment Amount(%)</label>
            <input class="form-control" name="adjustment_percent" value="0.00" id="adj" oninput="calcAmt()">
          </div>
          <div class="form-group paa-field">
            <label>Calculated Amount</label>
            <input class="form-control" name="calculated_amount" id="calc_amt" value="">
          </div>
          <div class="form-group paa-field">
            <label>Transaction Fee</label>
            <input class="form-control" name="transaction_fee" value="<?= e((string) $feeDefault) ?>">
          </div>
          <div class="form-group paa-field">
            <label>Date</label>
            <input class="form-control" name="action_date" value="<?= date('d/m/Y') ?>">
          </div>
          <div class="form-group paa-field">
            <label>Approved Date</label>
            <input class="form-control" name="approved_date" placeholder="dd/mm/yyyy" value="">
          </div>
          <div class="form-group paa-field">
            <label>Approved By</label>
            <input class="form-control" name="approved_by" value="<?= e($admin['name'] ?? '') ?>">
          </div>
          <div class="form-group paa-field">
            <label>Template</label>
            <select class="form-control" name="template_name">
              <option>Normal Quote</option>
              <option>Custom Quote</option>
            </select>
          </div>
        </div>

        <div class="paa-next-col">
          <div class="paa-mail-radios">
            <label class="paa-radio"><input type="radio" name="action_type" value="Schedule ACR" checked onchange="toggleAcr()"> Schedule ACR</label>
            <label class="paa-radio"><input type="radio" name="action_type" value="Send Immediately" onchange="toggleAcr()"> Send Immediately</label>
            <label class="paa-radio"><input type="radio" name="action_type" value="Don't Send Mail" onchange="toggleAcr()"> Don't Send Mail</label>
          </div>
          <div class="paa-mail-radios" style="margin-top:8px">
            <label class="paa-radio text-orange"><input type="radio" name="action_type" value="Publish bid to seller" onchange="toggleAcr(); document.getElementById('publish_flag').value='1';"> Publish bid to seller</label>
          </div>
          <div class="form-group paa-field" id="acrWrap">
            <label>ACR Scheduled Datetime</label>
            <input class="form-control" name="acr_scheduled_at" id="acr_scheduled_at" value="<?= date('Y/m/d H:i:s', strtotime('+2 hours')) ?>">
          </div>
          <div class="form-group paa-field">
            <label>To</label>
            <input class="form-control" name="email_to" value="<?= e($v['seller_email'] ?: $v['contact_person_email']) ?>">
          </div>
          <div class="form-group paa-field">
            <label>CC</label>
            <input class="form-control" name="email_cc" value="<?= e($v['acr_cc_email']) ?>">
          </div>
          <div class="form-group paa-field">
            <label>Email Subject</label>
            <input class="form-control" name="email_subject" value="<?= e($v['acr_subject'] ?: 'Please do share quote on priority basis with rc status') ?>">
          </div>
          <div class="form-group paa-field">
            <label>Seller Comments</label>
            <textarea class="form-control" name="seller_comments" placeholder="Add Comments"></textarea>
          </div>
          <div class="form-group paa-field">
            <label>Internal Comments</label>
            <textarea class="form-control" name="internal_comments" placeholder="Add Comments"></textarea>
          </div>
        </div>
      </div>

      <div class="modal-footer">
        <button class="btn" type="submit" name="gen_only" value="1" onclick="document.getElementById('publish_flag').value='0'">Generate Template</button>
        <button class="btn" type="button" onclick="closePamModal(this)">Cancel</button>
        <button class="btn btn-orange" type="submit" onclick="if(document.querySelector('input[name=action_type][value=\'Publish bid to seller\']').checked){document.getElementById('publish_flag').value='1';}">OK</button>
      </div>
    </form>
  </div>
</div>

<!-- ===== Normal Quote (client-critical) ===== -->
<div class="modal-backdrop <?= !empty($showQuote) && $quote ? 'show' : '' ?>" id="modalQuote">
  <div class="modal paa-modal-quote">
    <div class="modal-header">Normal Quote <button type="button" class="close" onclick="closePamModal(this)">&times;</button></div>
    <div class="modal-body">
      <?php if ($quote): ?>
        <div class="paa-quote-actions">
          <a class="text-orange" href="#" onclick="window.print();return false;">Download Template</a>
        </div>
        <div id="quotePrintArea">
          <?= $quote['html_content'] ?>
        </div>
      <?php else: ?>
        <p>No quote yet. Open <strong>Choose Next Step</strong> and click OK / Generate Template.</p>
      <?php endif; ?>
    </div>
    <div class="modal-footer">
      <button class="btn" type="button" onclick="closePamModal(this)">Cancel</button>
      <?php if ($quote): ?>
        <button class="btn btn-orange" type="button" onclick="closePamModal(document.getElementById('modalQuote')); openPamModal('modalPublish');">Publish</button>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- ===== Publish confirmation ===== -->
<div class="modal-backdrop <?= !empty($showPublish) && $quote ? 'show' : '' ?>" id="modalPublish">
  <div class="modal" style="max-width:480px">
    <div class="modal-header">Publish bid to seller <button type="button" class="close" onclick="closePamModal(this)">&times;</button></div>
    <div class="modal-body">
      <p>Publish Normal Quote for <strong><?= e(vehicle_title($v)) ?></strong> (<?= e($v['reg_no']) ?>) to seller?</p>
      <p style="font-size:12px;color:#666">
        To: <?= e($lastAction['email_to'] ?? ($v['seller_email'] ?: $v['contact_person_email'] ?: '—')) ?><br>
        Winning Bid: ₹ <?= number_format((float) ($quote['winning_bid'] ?? $highest), 2) ?>
      </p>
    </div>
    <div class="modal-footer">
      <button class="btn" type="button" onclick="closePamModal(this)">Cancel</button>
      <form method="post" action="<?= e($actionUrl) ?>" style="display:inline">
        <?= csrf_field() ?>
        <input type="hidden" name="vehicle_id" value="<?= $vid ?>">
        <input type="hidden" name="form_action" value="publish_quote">
        <button class="btn btn-orange" type="submit">Publish</button>
      </form>
    </div>
  </div>
</div>

<div class="modal-backdrop" id="modalPayment">
  <div class="modal" style="max-width:520px">
    <div class="modal-header">Share Payment Detail <button type="button" class="close" onclick="closePamModal(this)">&times;</button></div>
    <form method="post" action="<?= e($actionUrl) ?>" class="modal-body">
      <?= csrf_field() ?>
      <input type="hidden" name="vehicle_id" value="<?= $vid ?>">
      <input type="hidden" name="form_action" value="share_payment_detail">
      <div class="form-group"><label>Payment Link</label><input class="form-control" name="payment_link" placeholder="https://..."></div>
      <div class="form-group"><label>Note</label><textarea class="form-control" name="payment_note">Payment details shared with buyer</textarea></div>
      <div class="modal-footer">
        <button class="btn" type="button" onclick="closePamModal(this)">Cancel</button>
        <button class="btn btn-orange" type="submit">Share &amp; Update Status</button>
      </div>
    </form>
  </div>
</div>

<script>
function openPamModal(id){ var m=document.getElementById(id); if(m) m.classList.add('show'); }
function closePamModal(el){
  var m = (el && el.classList && el.classList.contains('modal-backdrop')) ? el : (el && el.closest ? el.closest('.modal-backdrop') : null);
  if (!m && typeof el === 'string') m = document.getElementById(el);
  if (m) m.classList.remove('show');
}
function syncFinal(){
  var sel = document.getElementById('final_bid_select');
  if (!sel) return;
  var parts = String(sel.value || '').split('|');
  var fb = document.getElementById('final_bid');
  var fid = document.getElementById('final_bidder_id');
  if (fb) fb.value = parts[0] || 0;
  if (fid) fid.value = parts[1] || 0;
  calcAmt();
}
function calcAmt(){
  var fb = document.getElementById('final_bid');
  var adjEl = document.getElementById('adj');
  var out = document.getElementById('calc_amt');
  if (!fb || !out) return;
  var bid = parseFloat(fb.value || 0);
  var adj = parseFloat((adjEl && adjEl.value) || 0);
  if (!adj) { out.value = ''; return; }
  out.value = (bid * (1 + adj / 100)).toFixed(2);
}
function toggleAcr(){
  var wrap = document.getElementById('acrWrap');
  var checked = document.querySelector('input[name="action_type"]:checked');
  if (!wrap || !checked) return;
  var show = checked.value === 'Schedule ACR';
  wrap.style.display = show ? '' : 'none';
  var pub = document.getElementById('publish_flag');
  if (pub) pub.value = checked.value === 'Publish bid to seller' ? '1' : '0';
}
document.addEventListener('DOMContentLoaded', function(){
  syncFinal();
  toggleAcr();
  document.querySelectorAll('.modal-backdrop').forEach(function(bd){
    bd.addEventListener('click', function(e){ if (e.target === bd) bd.classList.remove('show'); });
  });
});
</script>
