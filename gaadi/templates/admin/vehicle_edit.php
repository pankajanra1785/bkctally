<?php
$v = $vehicle ?: [];
$base = rtrim((string) config('base_url'), '/');
$val = function (string $k, $default = '') use ($v) {
    return e((string) ($v[$k] ?? $default));
};
$sel = function (string $k, string $opt) use ($v): string {
    return (($v[$k] ?? '') == $opt) ? 'selected' : '';
};
?>
<div class="page-actions">
  <div>
    <h1 class="page-title"><?= $vehicle ? e(vehicle_title($v)) : 'Add Vehicle' ?></h1>
    <div class="breadcrumb">Home / Vehicles / Edit</div>
  </div>
  <div>
    <?php if ($id): ?>
      <form method="post" style="display:inline"><?= csrf_field() ?><input type="hidden" name="form_action" value="replicate"><button class="btn" type="submit">Replicate</button></form>
      <a class="btn" href="<?= e($base) ?>/public/index.php?page=vehicle&id=<?= (int)$id ?>" target="_blank">View Front</a>
    <?php endif; ?>
    <a class="btn" href="index.php?page=vehicles">Back</a>
  </div>
</div>

<?php if ($id): ?>
<div class="panel">
  <div class="image-gallery">
    <label class="image-card add">
      <div style="font-size:36px">+</div>
      <div>Click Here to Add Image.</div>
      <form id="imgUploadForm" method="post" enctype="multipart/form-data" style="position:absolute;inset:0;opacity:0;cursor:pointer">
        <?= csrf_field() ?>
        <input type="hidden" name="form_action" value="upload_image">
        <input type="file" name="image" accept="image/*" onchange="this.form.submit()">
      </form>
    </label>
    <?php foreach ($images as $img): ?>
      <div class="image-card">
        <span class="check">✓</span>
        <img src="<?= e(media_url($img['thumb_path'] ?: $img['file_path'])) ?>" alt="">
        <input class="tag-field form-control" style="border:0;border-top:1px solid #eee;font-size:11px" value="<?= e($img['tag'] ?? '') ?>" readonly placeholder="Tag">
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="form_action" value="remove_image">
          <input type="hidden" name="image_id" value="<?= (int)$img['id'] ?>">
          <button class="remove" type="submit" style="border:0;background:none;width:100%;cursor:pointer;color:#1a73e8">Remove</button>
        </form>
      </div>
    <?php endforeach; ?>
  </div>
  <div>
    <form method="post" style="display:inline" onsubmit="return confirmDelete('Remove all images?')">
      <?= csrf_field() ?><input type="hidden" name="form_action" value="remove_all_images">
      <button class="btn btn-sm" type="submit">Remove All</button>
    </form>
    <a class="btn btn-sm" href="#" onclick="alert('Open each image or use buyer Download All on front.');return false;">Download All</a>
    <a class="btn btn-sm" href="#" onclick="var t=prompt('Tag selected images (applies note):'); if(t){ document.querySelectorAll('.image-card .tag-field').forEach(function(i){ if(!i.value) i.value=t; }); } return false;">Tag Images</a>
    <?php
      $maxPhotos = class_exists('ImageService') ? ImageService::maxPhotosPerVehicle() : 30;
    ?>
    <span style="margin-left:12px;color:#888">Photos: [ <?= count($images) ?>/<?= (int)$maxPhotos ?> ] · auto-resized to ~1280px + thumb</span>
  </div>
</div>
<p class="text-red" style="font-weight:700">VEHICLE DETAILS</p>
<?php endif; ?>

<form method="post" class="panel">
  <?= csrf_field() ?>
  <input type="hidden" name="form_action" value="save">

  <div class="section-bar">Bidding Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-5">
      <div class="form-group"><label>Start Date</label><input class="form-control" name="start_date" value="<?= e(dt_fmt($v['start_date'] ?? null, 'd-m-Y H:i:s')) ?>" placeholder="dd-mm-yyyy hh:mm:ss"></div>
      <div class="form-group"><label>End Date</label><input class="form-control" name="end_date" value="<?= e(dt_fmt($v['end_date'] ?? null, 'd-m-Y H:i:s')) ?>"></div>
      <div class="form-group"><label>Increment Type</label>
        <select class="form-control" name="increment_type">
          <?php foreach (['Fixed','Variable'] as $o): ?><option <?= $sel('increment_type',$o) ?>><?= $o ?></option><?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Increment Amount</label><input class="form-control" name="increment_amount" value="<?= $val('increment_amount','1000.00') ?>"></div>
      <div class="form-group"><label>Interval Amount</label><input class="form-control" name="interval_amount" value="<?= $val('interval_amount','0') ?>"></div>
      <div class="form-group"><label>No of bids limit</label><input class="form-control" name="no_of_bids_limit" value="<?= $val('no_of_bids_limit','20') ?>"></div>
      <div class="form-group"><label>Intimation Date</label><input class="form-control" name="intimation_date" value="<?= e(dt_fmt($v['intimation_date'] ?? null, 'd-m-Y H:i:s')) ?>"></div>
      <div class="form-group"><label>Base Price</label><input class="form-control" name="base_price" value="<?= $val('base_price','0.00') ?>"></div>
      <div class="form-group"><label>Reserve Price</label><input class="form-control" name="reserve_price" value="<?= $val('reserve_price','0.00') ?>"></div>
      <div class="form-group"><label>Expected Price</label><input class="form-control" name="expected_price" value="<?= $val('expected_price','0.00') ?>"></div>
      <div class="form-group"><label>Valuation Amount</label><input class="form-control" name="valuation_amount" value="<?= $val('valuation_amount','0.00') ?>"></div>
      <div class="form-group"><label>Bid Limit</label><input class="form-control" name="bid_limit" value="<?= $val('bid_limit','20') ?>"></div>
      <div class="form-group"><label>Auction</label>
        <select class="form-control" name="auction_id">
          <option value="">Select</option>
          <?php foreach ($auctions as $a): ?>
            <option value="<?= (int)$a['id'] ?>" <?= ((int)($v['auction_id']??0)===(int)$a['id'])?'selected':'' ?>><?= e($a['auction_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Status</label>
        <select class="form-control" name="status">
          <?php foreach (['draft','live','ended','sold','cancelled','hold'] as $o): ?>
            <option <?= $sel('status',$o) ?>><?= $o ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label><input type="checkbox" name="hot_deal" value="1" <?= !empty($v['hot_deal'])?'checked':'' ?>> Hot Deal</label></div>
    </div>
  </div>

  <div class="section-bar">Auto Increment Details <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-5">
      <div class="form-group"><label>Auto auction time increment</label><label><input type="checkbox" name="auto_extend" value="1" <?= !empty($v['auto_extend'])?'checked':'' ?>> Enable</label></div>
      <div class="form-group"><label>Increment time (in seconds)</label><input class="form-control" name="auto_extend_time" value="<?= $val('auto_extend_time','0') ?>"></div>
      <div class="form-group"><label>Triggering time interval (in seconds)</label><input class="form-control" name="auto_extend_interval" value="<?= $val('auto_extend_interval','0') ?>"></div>
      <div class="form-group"><label>Number of cycles</label><input class="form-control" name="auto_extend_cycles" value="<?= $val('auto_extend_cycles','0') ?>"></div>
    </div>
  </div>

  <div class="section-bar">Seller Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-3">
      <div class="form-group"><label>Seller Name <span class="req">*</span></label>
        <select class="form-control" name="seller_id">
          <option value="">Select</option>
          <?php foreach ($sellers as $s): ?>
            <option value="<?= (int)$s['id'] ?>" <?= ((int)($v['seller_id']??0)===(int)$s['id'])?'selected':'' ?>><?= e($s['seller_name']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Contact Person Name <span class="req">*</span></label><input class="form-control" name="contact_person_name" value="<?= $val('contact_person_name') ?>"></div>
      <div class="form-group"><label>Contact Person Email <span class="req">*</span></label><input class="form-control" name="contact_person_email" value="<?= $val('contact_person_email') ?>"></div>
      <div class="form-group"><label>Contact Person Number</label><input class="form-control" name="contact_person_no" value="<?= $val('contact_person_no') ?>"></div>
      <div class="form-group"><label>Seller Email</label><input class="form-control" name="seller_email" value="<?= $val('seller_email') ?>"></div>
      <div class="form-group"><label>Insured Name</label><input class="form-control" name="insured_name" value="<?= $val('insured_name') ?>"></div>
      <div class="form-group"><label>Surveyor Name</label><input class="form-control" name="surveyor_name" value="<?= $val('surveyor_name') ?>"></div>
      <div class="form-group"><label>Specification</label><input class="form-control" name="specification" value="<?= $val('specification') ?>"></div>
      <div class="form-group"><label>Image Identifier</label><input class="form-control" name="image_identifier" value="<?= $val('image_identifier') ?>"></div>
      <div class="form-group"><label>Lot Id/Event Id</label><input class="form-control" name="lot_id" value="<?= $val('lot_id','0') ?>"></div>
      <div class="form-group"><label>Luxury</label>
        <select class="form-control" name="luxury_vehicle"><option <?= $sel('luxury_vehicle','No') ?>>No</option><option <?= $sel('luxury_vehicle','Yes') ?>>Yes</option></select>
      </div>
    </div>
  </div>

  <div class="section-bar">Registration Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-3">
      <div class="form-group"><label>RC Available <span class="req">*</span></label>
        <select class="form-control" name="rc_available">
          <?php foreach (['','Original','Photocopy','Without Papers','Yes','No'] as $o): if($o===''){echo '<option value="">Select</option>';continue;} ?>
            <option <?= $sel('rc_available',$o) ?>><?= $o ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Registration Number <span class="req">*</span></label><input class="form-control" name="reg_no" value="<?= $val('reg_no') ?>"></div>
      <div class="form-group"><label>Registration Date</label><input class="form-control" name="reg_date" value="<?= e(date_fmt($v['reg_date'] ?? null)) ?>" placeholder="dd-mm-yyyy"></div>
      <div class="form-group"><label>Registration Type</label>
        <select class="form-control" name="reg_type">
          <?php foreach (['','Private','Commercial','Individual','Corporate','Taxi','Unregistered'] as $o): if($o===''){echo '<option value="">Select</option>';continue;} ?>
            <option <?= $sel('reg_type',$o) ?>><?= $o ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group"><label>Engine No</label><input class="form-control" name="engine_no" value="<?= $val('engine_no') ?>"></div>
      <div class="form-group"><label>Chassis No</label><input class="form-control" name="chassis_no" value="<?= $val('chassis_no') ?>"></div>
      <div class="form-group"><label>Claim No</label><input class="form-control" name="claim_no" value="<?= $val('claim_no') ?>"></div>
    </div>
  </div>

  <div class="section-bar">Hypothecation information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-3">
      <div class="form-group"><label>Car Under Hypothecation</label>
        <select class="form-control" name="hypothecated"><option value="">Select</option><option <?= $sel('hypothecated','Yes') ?>>Yes</option><option <?= $sel('hypothecated','No') ?>>No</option></select>
      </div>
      <div class="form-group"><label>Financier Name (if Applicable)</label><input class="form-control" name="bank_name" value="<?= $val('bank_name') ?>" placeholder="Bank Name"></div>
      <div class="form-group"><label>NOC Available</label>
        <select class="form-control" name="bank_noc"><option value="">Select</option><option <?= $sel('bank_noc','Yes') ?>>Yes</option><option <?= $sel('bank_noc','No') ?>>No</option></select>
      </div>
      <div class="form-group"><label>Repo Date</label><input class="form-control" name="repo_date" value="<?= e(date_fmt($v['repo_date'] ?? null)) ?>"></div>
      <div class="form-group"><label>Loan Paid Off</label>
        <select class="form-control" name="loan_paid_off"><option value="">Select</option><option <?= $sel('loan_paid_off','Yes') ?>>Yes</option><option <?= $sel('loan_paid_off','No') ?>>No</option><option <?= $sel('loan_paid_off','Not applicable') ?>>Not applicable</option></select>
        <small class="text-red">Required If hypothecated available</small>
      </div>
    </div>
  </div>

  <div class="section-bar">Location Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-5">
      <div class="form-group"><label>Zone <span class="req">*</span></label>
        <select class="form-control" name="zone"><?php foreach (['','North','South','East','West','Central'] as $o): ?><option <?= $sel('zone',$o) ?>><?= $o ?: 'Select' ?></option><?php endforeach; ?></select>
      </div>
      <div class="form-group"><label>State <span class="req">*</span></label><input class="form-control" name="state" value="<?= $val('state') ?>"></div>
      <div class="form-group"><label>City <span class="req">*</span></label><input class="form-control" name="city" value="<?= $val('city') ?>"></div>
      <div class="form-group"><label>Yard Name</label><input class="form-control" name="yard_name" value="<?= $val('yard_name') ?>"></div>
      <div class="form-group"><label>Yard Location</label><input class="form-control" name="yard_location" value="<?= $val('yard_location') ?>"></div>
    </div>
  </div>

  <div class="section-bar">Branch Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-3">
      <div class="form-group"><label>Branch Zone</label><input class="form-control" name="branch_zone" value="<?= $val('branch_zone') ?>" placeholder="Select"></div>
      <div class="form-group"><label>Branch State</label><input class="form-control" name="branch_state" value="<?= $val('branch_state') ?>" placeholder="Select Branch State"></div>
      <div class="form-group"><label>Branch City</label><input class="form-control" name="branch_city" value="<?= $val('branch_city') ?>" placeholder="Select Branch City"></div>
    </div>
  </div>

  <div class="section-bar">Tax Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-5">
      <div class="form-group"><label>Road tax validity</label><input class="form-control" name="road_tax_validity" value="<?= $val('road_tax_validity') ?>"></div>
      <div class="form-group"><label>Road Tax Expiry Date</label><input class="form-control" name="tax_validity_date" value="<?= e(date_fmt($v['tax_validity_date'] ?? null)) ?>"></div>
      <div class="form-group"><label>Permit Type</label><input class="form-control" name="permit_type" value="<?= $val('permit_type') ?>"></div>
      <div class="form-group"><label>Permit Expiry Date</label><input class="form-control" name="permit_expiry_date" value="<?= e(date_fmt($v['permit_expiry_date'] ?? null)) ?>"></div>
      <div class="form-group"><label>Fitness Expiry Date</label><input class="form-control" name="fitness_expiry_date" value="<?= e(date_fmt($v['fitness_expiry_date'] ?? null)) ?>"></div>
    </div>
  </div>

  <div class="section-bar">Additional Vehicle Information <span class="chev">▴</span></div>
  <div class="section-body">
    <div class="form-grid form-grid-5">
      <div class="form-group"><label>Keys Available</label><input class="form-control" name="keys_available" value="<?= $val('keys_available','0') ?>"></div>
      <div class="form-group"><label>Taxi Type</label><input class="form-control" name="taxi_type" value="<?= $val('taxi_type') ?>"></div>
      <div class="form-group"><label>Superdari Status</label><select class="form-control" name="superdari_status"><option <?= $sel('superdari_status','No') ?>>No</option><option <?= $sel('superdari_status','Yes') ?>>Yes</option></select></div>
      <div class="form-group"><label>Transit Vehicle</label><select class="form-control" name="transit_vehicle"><option <?= $sel('transit_vehicle','No') ?>>No</option><option <?= $sel('transit_vehicle','Yes') ?>>Yes</option></select></div>
      <div class="form-group"><label>Theft Recover</label><select class="form-control" name="theft_recovery"><option <?= $sel('theft_recovery','No') ?>>No</option><option <?= $sel('theft_recovery','Yes') ?>>Yes</option></select></div>
      <div class="form-group"><label>Acknowledgement Date</label><input class="form-control" name="acknowledgement_date" value="<?= e(dt_fmt($v['acknowledgement_date'] ?? null, 'd-m-Y')) ?>"></div>
      <div class="form-group"><label>Flood Infected</label><select class="form-control" name="flood_infected"><option <?= $sel('flood_infected','No') ?>>No</option><option <?= $sel('flood_infected','Yes') ?>>Yes</option></select></div>
      <div class="form-group"><label>towing Kilometers</label><input class="form-control" name="towing_kilometers" value="<?= $val('towing_kilometers') ?>"></div>
      <div class="form-group"><label>Parking Entry Date</label><input class="form-control" name="parking_entry_date" value="<?= e(date_fmt($v['parking_entry_date'] ?? null)) ?>"></div>
      <div class="form-group"><label>Per Day Parking Charges</label><input class="form-control" name="per_day_parking_charges" value="<?= $val('per_day_parking_charges') ?>"></div>
      <div class="form-group"><label>Towing Agency Name</label><input class="form-control" name="towing_agency_name" value="<?= $val('towing_agency_name') ?>"></div>
      <div class="form-group"><label>Accidental</label><select class="form-control" name="accidental"><option <?= $sel('accidental','No') ?>>No</option><option <?= $sel('accidental','Yes') ?>>Yes</option></select></div>
      <div class="form-group"><label>Enable Vahan</label><label><input type="checkbox" name="enable_vahan" value="1" <?= !empty($v['enable_vahan'])?'checked':'' ?>> Yes</label></div>
      <div class="form-group"><label>Vehicle Type</label><input class="form-control" name="vehicle_type" value="<?= $val('vehicle_type') ?>"></div>
      <div class="form-group"><label>Make</label><input class="form-control" name="make" list="makes" value="<?= $val('make') ?>"></div>
      <div class="form-group"><label>Model</label><input class="form-control" name="model" value="<?= $val('model') ?>"></div>
      <div class="form-group"><label>Variant</label><input class="form-control" name="variant" value="<?= $val('variant') ?>"></div>
      <div class="form-group"><label>Make Year</label><input class="form-control" name="make_year" value="<?= $val('make_year') ?>"></div>
      <div class="form-group"><label>Make Month</label><input class="form-control" name="make_month" value="<?= $val('make_month') ?>"></div>
      <div class="form-group"><label>Fuel Type</label><input class="form-control" name="fuel_type" value="<?= $val('fuel_type') ?>"></div>
      <div class="form-group"><label>Color</label><input class="form-control" name="color" value="<?= $val('color') ?>"></div>
      <div class="form-group"><label>Odometer</label><input class="form-control" name="odometer" value="<?= $val('odometer') ?>"></div>
      <div class="form-group"><label>Ownership</label><input class="form-control" name="ownership" value="<?= $val('ownership') ?>"></div>
      <div class="form-group"><label>Owner Type</label><input class="form-control" name="owner_type" value="<?= $val('owner_type') ?>"></div>
      <div class="form-group"><label>Transmission</label><select class="form-control" name="transmission"><option value="">Select</option><option <?= $sel('transmission','Manual') ?>>Manual</option><option <?= $sel('transmission','Automatic') ?>>Automatic</option></select></div>
      <div class="form-group"><label>Vehicle Condition</label><select class="form-control" name="vehicle_condition"><?php foreach (['Normal','Scrap','Demo'] as $o): ?><option <?= $sel('vehicle_condition',$o) ?>><?= $o ?></option><?php endforeach; ?></select></div>
      <div class="form-group span-2"><label>Summary / Tax details</label><textarea class="form-control" name="summary"><?= $val('summary') ?></textarea></div>
      <div class="form-group"><label>Customer Name</label><input class="form-control" name="customer_name" value="<?= $val('customer_name') ?>"></div>
      <div class="form-group"><label>Customer Phone</label><input class="form-control" name="customer_phone" value="<?= $val('customer_phone') ?>"></div>
      <div class="form-group"><label>CD Contact Person Name</label><input class="form-control" name="cd_contact_name" value="<?= $val('cd_contact_name') ?>"></div>
      <div class="form-group"><label>CD Contact Person No</label><input class="form-control" name="cd_contact_no" value="<?= $val('cd_contact_no') ?>"></div>
      <div class="form-group"><label>CD Contact Person Email</label><input class="form-control" name="cd_contact_email" value="<?= $val('cd_contact_email') ?>"></div>
      <div class="form-group"><label>Post Auction Manager</label><input class="form-control" name="post_auction_manager" value="<?= $val('post_auction_manager') ?>"></div>
      <div class="form-group"><label>Pre Approved Price</label><input class="form-control" name="pre_approved_price" value="<?= $val('pre_approved_price','0') ?>"></div>
    </div>
  </div>

  <datalist id="makes"><?php foreach ($mmvMakes as $m): ?><option value="<?= e($m['make']) ?>"><?php endforeach; ?></datalist>

  <div class="center mt-16">
    <button class="btn" type="reset">Clear</button>
    <button class="btn btn-orange btn-lg" type="submit">Save and Proceed</button>
  </div>
</form>
