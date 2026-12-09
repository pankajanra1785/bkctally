<?php
/** @var ?array $auction */
$a = $auction ?: [];
$selectedTypes = array_map('trim', explode(',', (string) ($a['vehicle_types'] ?? '')));
?>
<div class="page-actions">
  <div>
    <h1 class="page-title"><?= $auction ? 'Edit Auction' : 'Setup Auction' ?></h1>
    <div class="breadcrumb">Home / Manage Auction / Setup Auction</div>
  </div>
  <a class="btn" href="index.php?page=auctions">🔗 View Auction List</a>
</div>

<div class="tabs arrow-right mb-16">
  <a class="<?= $tab === 'basic' ? 'active' : '' ?>" href="index.php?page=auction_edit&id=<?= (int)$id ?>&tab=basic">Basic Details</a>
  <a class="<?= $tab === 'inventory' ? 'active' : '' ?>" href="<?= $id ? 'index.php?page=auction_edit&id='.(int)$id.'&tab=inventory' : '#' ?>" <?= $id ? '' : 'onclick="alert(\'Save basic details first\');return false;"' ?>>Add Inventory</a>
</div>

<?php if ($tab === 'basic'): ?>
<form method="post" class="panel">
  <?= csrf_field() ?>
  <input type="hidden" name="form_action" value="save_basic">
  <div class="form-grid">
    <div class="form-group">
      <label>Auction Name</label>
      <input class="form-control" name="auction_name" required value="<?= e($a['auction_name'] ?? '') ?>">
    </div>
    <div class="form-group">
      <label>Auction Business Type</label>
      <select class="form-control" name="business_type">
        <?php foreach (['Insurance','Bank','Both'] as $opt): ?>
          <option <?= ($a['business_type'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Auction Type</label>
      <select class="form-control" name="auction_type">
        <?php foreach (['Online','Offline','Hybrid'] as $opt): ?>
          <option <?= ($a['auction_type'] ?? 'Online') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Format</label>
      <select class="form-control" name="format">
        <?php foreach (['Close','Open'] as $opt): ?>
          <option <?= ($a['format'] ?? 'Close') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label>Vehicle Type</label>
      <select class="form-control" name="vehicle_types[]" multiple size="4">
        <?php foreach ($vehicleTypes as $vt): ?>
          <option value="<?= e($vt) ?>" <?= in_array($vt, $selectedTypes, true) ? 'selected' : '' ?>><?= e($vt) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Region</label>
      <select class="form-control" name="region">
        <option value="">Select Region Type</option>
        <?php foreach (['North','South','East','West','Central','All India'] as $opt): ?>
          <option <?= ($a['region'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Auction Close Type</label>
      <select class="form-control" name="auction_close_type">
        <?php foreach (['Hide Rank','Show Rank'] as $opt): ?>
          <option <?= ($a['auction_close_type'] ?? '') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Block Auctions</label>
      <select class="form-control" name="block_auctions">
        <option <?= empty($a['block_auctions']) ? 'selected' : '' ?>>No</option>
        <option <?= !empty($a['block_auctions']) ? 'selected' : '' ?>>Yes</option>
      </select>
    </div>

    <div class="form-group">
      <label>State</label>
      <select class="form-control" name="state_id" id="state_id">
        <option value="">Select</option>
        <?php foreach ($states as $s): ?>
          <option value="<?= (int)$s['id'] ?>" <?= ((int)($a['state_id'] ?? 0) === (int)$s['id']) ? 'selected' : '' ?>><?= e($s['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>City</label>
      <select class="form-control" name="city_id" id="city_id">
        <option value="">Select</option>
        <?php foreach ($cities as $c): ?>
          <option value="<?= (int)$c['id'] ?>" <?= ((int)($a['city_id'] ?? 0) === (int)$c['id']) ? 'selected' : '' ?>><?= e($c['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group">
      <label>Bid Limit</label>
      <input class="form-control" name="bid_limit" value="<?= e((string)($a['bid_limit'] ?? '20')) ?>">
    </div>
    <div class="form-group">
      <label>Status</label>
      <select class="form-control" name="status">
        <?php foreach (['draft','active','closed','cancelled'] as $opt): ?>
          <option <?= ($a['status'] ?? 'draft') === $opt ? 'selected' : '' ?>><?= $opt ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label>Client</label>
      <input class="form-control" name="client_name" value="<?= e($a['client_name'] ?? 'Gaadi Experts') ?>">
    </div>
    <div class="form-group">
      <label>Auction TL</label>
      <select class="form-control" name="auction_tl_id">
        <option value="">Select Auction TL</option>
        <?php foreach ($staff as $st): ?>
          <option value="<?= (int)$st['id'] ?>" <?= ((int)($a['auction_tl_id'] ?? 0) === (int)$st['id']) ? 'selected' : '' ?>><?= e($st['name']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="form-group span-2">
      <label>Terms &amp; Conditions</label>
      <textarea class="form-control" name="terms_conditions" rows="8"><?= e($a['terms_conditions'] ?? '') ?></textarea>
    </div>
  </div>

  <div class="checkbox-row">
    <?php
    $flags = [
      'show_reg_no' => 'Show Reg No',
      'show_vehicle_download' => 'Show Vehicle Download',
      'show_tnc' => 'Show Tnc',
      'show_chassis_no' => 'Show Chassis No',
      'show_engine_no' => 'Show Engine No',
      'show_gst' => 'Show GST',
      'auto_bid' => 'Auto Bid',
      'extend_for_less_bid' => 'Extend Auction for Less bid',
      'show_without_login' => 'Show Vehicles Without Login',
      'view_only' => 'Auction View Only',
      'only_pcc_buyers' => 'Only PCC buyers allowed',
      'allow_all_participants' => 'Allow All Participants',
      'freeze_base_price' => 'Freeze Base Price',
    ];
    $defaultsOn = ['show_reg_no','show_vehicle_download','show_tnc','show_gst'];
    foreach ($flags as $key => $label):
      $checked = array_key_exists($key, $a) ? !empty($a[$key]) : in_array($key, $defaultsOn, true);
    ?>
      <label><input type="checkbox" name="<?= $key ?>" value="1" <?= $checked ? 'checked' : '' ?>> <?= e($label) ?></label>
    <?php endforeach; ?>
  </div>

  <div class="center mt-16">
    <button class="btn btn-orange btn-lg" type="submit">Next</button>
  </div>
</form>
<?php else: ?>
<?php $base = rtrim((string) config('base_url'), '/'); ?>
<div class="panel">
  <h3 style="margin-top:0">Upload Inventory File</h3>
  <p style="color:#666;margin:4px 0 12px">Upload CarDekho-style inventory template (<strong>.xls / .xlsx / .csv</strong>). Sheet <em>my work</em> with headers like Start Date, Reg No, Image Identifier.</p>
  <form method="post" enctype="multipart/form-data" class="toolbar" style="align-items:flex-end">
    <?= csrf_field() ?>
    <input type="hidden" name="form_action" value="upload_inventory_xls">
    <div class="form-group" style="margin:0;flex:1;min-width:260px">
      <label>Inventory Excel File</label>
      <input class="form-control" type="file" name="inventory_file" accept=".xls,.xlsx,.csv,.txt" required>
    </div>
    <button class="btn btn-orange" type="submit">Upload &amp; Import</button>
  </form>
  <?php if ($lastUpload): ?>
    <p style="margin:12px 0 0;font-size:12px;color:#555">
      Last upload: <strong><?= e($lastUpload['original_name']) ?></strong>
      · <?= (int)$lastUpload['row_count'] ?> rows
      · <?= e(dt_fmt($lastUpload['created_at'])) ?>
    </p>
  <?php endif; ?>
</div>

<div class="panel">
  <div class="toolbar">
    <h3 style="margin:0">Inventory Preview (Important Columns)</h3>
    <div class="spacer"></div>
    <span style="color:#777"><?= count($attached) ?> vehicle(s) on this auction</span>
  </div>
  <div class="table-wrap">
    <table class="data-table">
      <thead>
        <tr>
          <th>Sr.</th>
          <?php foreach ($importantCols as $label): ?>
            <th><?= e($label) ?></th>
          <?php endforeach; ?>
          <th>Images</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($attached as $i => $v):
        $vehEdit = 'index.php?page=vehicle_edit&id=' . (int) $v['id'];
        ?>
        <tr class="row-clickable" data-href="<?= e($vehEdit) ?>">
          <td><?= $i + 1 ?></td>
          <?php foreach ($importantCols as $col => $label): ?>
            <td>
              <?php
              $val = $v[$col] ?? '';
              if (in_array($col, ['start_date', 'end_date'], true)) {
                  $out = dt_fmt($val ?: null);
              } elseif (str_contains($col, 'price') || $col === 'increment_amount') {
                  $out = ($val !== null && $val !== '') ? number_format((float) $val, 2) : '';
              } else {
                  $out = (string) $val;
              }
              $clickCols = ['reg_no', 'make', 'model', 'variant', 'image_identifier', 'claim_no', 'lot_id'];
              if (in_array($col, $clickCols, true) && $out !== '') {
                  echo '<a class="link-name" href="' . e($vehEdit) . '">' . e($out) . '</a>';
              } else {
                  echo e($out);
              }
              ?>
            </td>
          <?php endforeach; ?>
          <td><a class="link-name" href="<?= e($vehEdit) ?>"><?= (int) ($v['photo_count'] ?? 0) ?></a></td>
          <td class="action-icons" onclick="event.stopPropagation()">
            <a href="<?= e($vehEdit) ?>" title="Edit Vehicle">✎</a>
            <form method="post" style="display:inline" onsubmit="return confirmDelete('Remove from auction?')">
              <?= csrf_field() ?>
              <input type="hidden" name="form_action" value="detach_vehicle">
              <input type="hidden" name="vehicle_id" value="<?= (int) $v['id'] ?>">
              <button type="submit" title="Remove">🗑</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$attached): ?>
        <tr><td colspan="<?= count($importantCols) + 3 ?>">No inventory yet. Upload an Excel file above.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php if ($byIdentifier): ?>
<div class="panel">
  <h3 style="margin-top:0">Upload Images by Image Identifier</h3>
  <p style="color:#666;font-size:12px;margin:0 0 14px">Match folder / files to the <strong>Image Identifier</strong> column from Excel. Images appear on vehicle gallery and buyer front.</p>
  <?php foreach ($byIdentifier as $ident => $v): ?>
    <div class="ident-block" id="img-<?= e(rawurlencode($ident)) ?>">
      <div class="ident-head">
        <strong><a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int) $v['id'] ?>"><?= e($ident) ?></a></strong>
        <span style="color:#777;margin-left:10px">
          <a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int) $v['id'] ?>"><?= e(vehicle_title($v)) ?></a>
          · <?= e($v['reg_no']) ?> · <?= count($v['_images'] ?? []) ?> photo(s)
        </span>
      </div>
      <div class="image-gallery" style="margin:10px 0">
        <?php foreach (($v['_images'] ?? []) as $img): ?>
          <div class="image-card">
            <img src="<?= e(media_url($img['thumb_path'] ?: $img['file_path'])) ?>" alt="">
            <form method="post">
              <?= csrf_field() ?>
              <input type="hidden" name="form_action" value="remove_image">
              <input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
              <button class="remove" type="submit" style="border:0;background:none;width:100%;cursor:pointer;color:#1a73e8">Remove</button>
            </form>
          </div>
        <?php endforeach; ?>
      </div>
      <form method="post" enctype="multipart/form-data" class="toolbar">
        <?= csrf_field() ?>
        <input type="hidden" name="form_action" value="upload_images_by_identifier">
        <input type="hidden" name="image_identifier" value="<?= e($ident) ?>">
        <input class="form-control" type="file" name="images[]" accept="image/*" multiple required style="max-width:360px">
        <button class="btn btn-orange" type="submit">Upload Images</button>
      </form>
    </div>
  <?php endforeach; ?>
</div>
<?php endif; ?>

<details class="panel">
  <summary style="cursor:pointer;font-weight:700">Attach existing unassigned vehicles (optional)</summary>
  <form method="post" class="mt-16">
    <?= csrf_field() ?>
    <input type="hidden" name="form_action" value="attach_vehicles">
    <div class="table-wrap">
      <table class="data-table">
        <thead><tr><th>Select</th><th>VID</th><th>Vehicle</th><th>Reg</th></tr></thead>
        <tbody>
        <?php foreach ($available as $v): ?>
          <tr>
            <td><input type="checkbox" name="vehicle_ids[]" value="<?= (int)$v['id'] ?>"></td>
            <td><a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int)$v['id'] ?>"><?= e($v['public_vid']) ?></a></td>
            <td><a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int)$v['id'] ?>"><?= e(trim(($v['make'] ?? '').' '.($v['model'] ?? ''))) ?></a></td>
            <td><a class="link-name" href="index.php?page=vehicle_edit&id=<?= (int)$v['id'] ?>"><?= e($v['reg_no']) ?></a></td>
          </tr>
        <?php endforeach; ?>
        <?php if (!$available): ?><tr><td colspan="4">No unassigned vehicles.</td></tr><?php endif; ?>
        </tbody>
      </table>
    </div>
    <div class="center mt-16"><button class="btn btn-orange" type="submit">Attach Selected</button></div>
  </form>
</details>
<?php endif; ?>

<?php
$scripts = <<<'HTML'
<script>
document.getElementById('state_id')?.addEventListener('change', async function() {
  const id = this.value;
  const city = document.getElementById('city_id');
  city.innerHTML = '<option value="">Loading...</option>';
  const res = await fetch('index.php?page=ajax&action=cities&state_id=' + encodeURIComponent(id));
  const data = await res.json();
  city.innerHTML = '<option value="">Select</option>';
  (data.cities || []).forEach(c => {
    const o = document.createElement('option');
    o.value = c.id; o.textContent = c.name; city.appendChild(o);
  });
});
</script>
HTML;
?>
