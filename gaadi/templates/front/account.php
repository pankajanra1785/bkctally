<?php ?>
<h1 class="page-title">My Account</h1>
<div class="breadcrumb">Home / My Account</div>
<div class="panel">
  <h3><?= e($p['participant_name']) ?> (<?= e($p['user_id_code']) ?>)</h3>
  <p>Mobile: <?= e($p['registered_mobile']) ?> · Email: <?= e($p['email']) ?> · Status: <?= e($p['status']) ?></p>
  <div class="spec" style="display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-top:12px">
    <div><strong>Wallet</strong><br><?= number_format((float)($wallet['wallet_balance']??0),2) ?></div>
    <div><strong>Buying Limit</strong><br><?= number_format((float)($wallet['current_buying_limit']??0),2) ?></div>
    <div><strong>Blocked</strong><br><?= number_format((float)($wallet['blocked_amount']??0),2) ?></div>
  </div>
</div>
<div class="panel">
  <h3>My Bids</h3>
  <table style="width:100%;border-collapse:collapse">
    <thead><tr><th style="text-align:left;border-bottom:1px solid #ddd;padding:8px">Vehicle</th><th style="text-align:left;border-bottom:1px solid #ddd;padding:8px">Reg</th><th style="text-align:left;border-bottom:1px solid #ddd;padding:8px">Amount</th><th style="text-align:left;border-bottom:1px solid #ddd;padding:8px">Time</th></tr></thead>
    <tbody>
    <?php foreach ($bids as $b): ?>
      <tr>
        <td style="padding:8px;border-bottom:1px solid #eee"><a href="index.php?page=vehicle&id=<?= (int)$b['vehicle_id'] ?>"><?= e(trim($b['make'].' '.$b['model'])) ?></a></td>
        <td style="padding:8px;border-bottom:1px solid #eee"><?= e($b['reg_no']) ?></td>
        <td style="padding:8px;border-bottom:1px solid #eee">₹<?= number_format((float)$b['amount'],2) ?></td>
        <td style="padding:8px;border-bottom:1px solid #eee"><?= e(dt_fmt($b['created_at'])) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$bids): ?><tr><td colspan="4" style="padding:8px">No bids yet.</td></tr><?php endif; ?>
    </tbody>
  </table>
</div>
