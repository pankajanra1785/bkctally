<?php
$sections = ['sellers'=>'Sellers','staff'=>'Staff','mmv'=>'MMV','groups'=>'Groups','cities'=>'Cities'];
?>
<div class="page-actions">
  <div><h1 class="page-title">Masters</h1><div class="breadcrumb">Home / Masters</div></div>
</div>
<div class="tabs mb-16">
  <?php foreach ($sections as $k=>$l): ?>
    <a class="<?= $section===$k?'active':'' ?>" href="index.php?page=masters&section=<?= $k ?>"><?= e($l) ?></a>
  <?php endforeach; ?>
</div>

<?php if ($section === 'sellers'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_seller">
    <div class="form-group"><label>Seller Name</label><input class="form-control" name="seller_name" required></div>
    <div class="form-group"><label>Type</label><input class="form-control" name="seller_type"></div>
    <div class="form-group"><label>Business</label><select class="form-control" name="business_type"><option>Insurance</option><option>Bank</option></select></div>
    <div class="form-group"><label>Contact</label><input class="form-control" name="contact_person"></div>
    <div class="form-group"><label>Email</label><input class="form-control" name="email"></div>
    <div class="form-group"><label>Mobile</label><input class="form-control" name="mobile"></div>
    <div class="form-group"><button class="btn btn-orange">Add Seller</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>ID</th><th>Name</th><th>Type</th><th>Business</th><th>Contact</th><th>Mobile</th></tr></thead>
  <tbody><?php foreach ($sellers as $r): ?>
    <tr class="row-clickable" data-href="index.php?page=masters&section=sellers">
      <td><?= (int) $r['id'] ?></td>
      <td><a class="link-name" href="index.php?page=masters&section=sellers"><?= e($r['seller_name']) ?></a></td>
      <td><?= e($r['seller_type']) ?></td>
      <td><?= e($r['business_type']) ?></td>
      <td><?= e($r['contact_person']) ?></td>
      <td><?= e($r['mobile']) ?></td>
    </tr>
  <?php endforeach; ?></tbody></table>
</div>
<?php elseif ($section === 'staff'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_staff">
    <div class="form-group"><label>Name</label><input class="form-control" name="name" required></div>
    <div class="form-group"><label>Email</label><input class="form-control" name="email"></div>
    <div class="form-group"><label>Mobile</label><input class="form-control" name="mobile"></div>
    <div class="form-group"><label>Role</label><input class="form-control" name="role_label"></div>
    <div class="form-group"><label>Zone</label><input class="form-control" name="zone"></div>
    <div class="form-group"><button class="btn btn-orange">Add Staff</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Mobile</th><th>Role</th><th>Zone</th></tr></thead>
  <tbody><?php foreach ($staffRows as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= e($r['name']) ?></td><td><?= e($r['email']) ?></td><td><?= e($r['mobile']) ?></td><td><?= e($r['role_label']) ?></td><td><?= e($r['zone']) ?></td></tr><?php endforeach; ?></tbody></table>
</div>
<?php elseif ($section === 'mmv'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_mmv">
    <div class="form-group"><label>Make</label><input class="form-control" name="make" required></div>
    <div class="form-group"><label>Model</label><input class="form-control" name="model" required></div>
    <div class="form-group"><label>Variant</label><input class="form-control" name="variant"></div>
    <div class="form-group"><label>Vehicle Type</label><input class="form-control" name="vehicle_type"></div>
    <div class="form-group"><button class="btn btn-orange">Add MMV</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>Make</th><th>Model</th><th>Variant</th><th>Type</th></tr></thead>
  <tbody><?php foreach ($mmv as $r): ?><tr><td><?= e($r['make']) ?></td><td><?= e($r['model']) ?></td><td><?= e($r['variant']) ?></td><td><?= e($r['vehicle_type']) ?></td></tr><?php endforeach; ?></tbody></table>
</div>
<?php elseif ($section === 'groups'): ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_group">
    <div class="form-group"><label>Group Name</label><input class="form-control" name="group_name" required></div>
    <div class="form-group"><label>Business</label><select class="form-control" name="business"><option>Insurance</option><option>Bank</option></select></div>
    <div class="form-group"><label>Vehicle Type</label><input class="form-control" name="vehicle_type"></div>
    <div class="form-group"><label>Region</label><input class="form-control" name="region"></div>
    <div class="form-group"><label>State</label><input class="form-control" name="state"></div>
    <div class="form-group"><label>City</label><input class="form-control" name="city"></div>
    <div class="form-group"><label>Seller</label><input class="form-control" name="seller"></div>
    <div class="form-group"><button class="btn btn-orange">Add Group</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>ID</th><th>Name</th><th>Business</th><th>Type</th><th>Region</th></tr></thead>
  <tbody><?php foreach ($groups as $r): ?><tr><td><?= (int)$r['id'] ?></td><td><?= e($r['group_name']) ?></td><td><?= e($r['business']) ?></td><td><?= e($r['vehicle_type']) ?></td><td><?= e($r['region']) ?></td></tr><?php endforeach; ?></tbody></table>
</div>
<?php else: ?>
<div class="panel">
  <form method="post" class="form-grid form-grid-3"><?= csrf_field() ?><input type="hidden" name="form_action" value="add_city">
    <div class="form-group"><label>State</label>
      <select class="form-control" name="state_id"><?php foreach ($states as $s): ?><option value="<?= (int)$s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select>
    </div>
    <div class="form-group"><label>City</label><input class="form-control" name="name" required></div>
    <div class="form-group"><button class="btn btn-orange">Add City</button></div>
  </form>
  <table class="data-table mt-16"><thead><tr><th>City</th><th>State</th></tr></thead>
  <tbody><?php foreach ($cities as $r): ?><tr><td><?= e($r['name']) ?></td><td><?= e($r['state_name']) ?></td></tr><?php endforeach; ?></tbody></table>
</div>
<?php endif; ?>
