<?php
declare(strict_types=1);

$id = (int) get('id', 0);
$vehicle = $id ? Db::fetch('SELECT * FROM vehicles WHERE id = ?', [$id]) : null;
$sellers = Db::fetchAll('SELECT * FROM sellers WHERE is_active = 1 ORDER BY seller_name');
$auctions = Db::fetchAll('SELECT id, auction_name FROM auctions ORDER BY id DESC');
$staff = Db::fetchAll('SELECT * FROM staff WHERE is_active = 1 ORDER BY name');
$mmvMakes = Db::fetchAll('SELECT DISTINCT make FROM mmv ORDER BY make');

$fields = [
    'auction_id','start_date','end_date','intimation_date','acknowledgement_date',
    'contact_person_name','contact_person_email','contact_person_no','seller_id','seller_email',
    'reg_no','engine_no','chassis_no','claim_no','rc_available','reg_date','reg_type',
    'hypothecated','bank_name','bank_noc','repo_date','loan_paid_off',
    'zone','state','city','yard_name','yard_location','branch_zone','branch_state','branch_city',
    'road_tax_validity','tax_validity_date','permit_type','permit_expiry_date','fitness_expiry_date',
    'keys_available','taxi_type','luxury_vehicle','superdari_status','transit_vehicle','theft_recovery',
    'flood_infected','towing_kilometers','parking_entry_date','per_day_parking_charges','towing_agency_name',
    'accidental','enable_vahan','vehicle_type','make','model','variant','specification','shape',
    'make_year','make_month','fuel_type','color','odometer','ownership','owner_type','transmission',
    'insured_name','surveyor_name','vehicle_condition','summary','image_identifier','lot_id',
    'cd_contact_name','cd_contact_no','cd_contact_email','other_manager','bd_regional_head','post_auction_manager','cardekho_tl',
    'increment_type','increment_amount','interval_amount','no_of_bids_limit','bid_limit',
    'base_price','reserve_price','expected_price','valuation_amount','pre_approved_price',
    'auto_extend','auto_extend_interval','auto_extend_time','auto_extend_cycles',
    'customer_name','customer_phone','status','hot_deal',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = post('form_action', 'save');

    if ($action === 'save') {
        $data = [];
        foreach ($fields as $f) {
            if (!isset($_POST[$f]) && !in_array($f, ['auto_extend','enable_vahan','hot_deal'], true)) {
                continue;
            }
            if (in_array($f, ['auto_extend','enable_vahan','hot_deal'], true)) {
                $data[$f] = checkbox_int($f);
                continue;
            }
            $val = post($f);
            if (in_array($f, ['start_date','end_date','intimation_date','acknowledgement_date','reg_date','repo_date','tax_validity_date','permit_expiry_date','fitness_expiry_date','parking_entry_date'], true)) {
                $data[$f] = parse_dt($val !== null ? (string)$val : null);
                continue;
            }
            if (in_array($f, ['auction_id','seller_id','make_year','make_month','bid_limit','no_of_bids_limit','auto_extend_interval','auto_extend_time','auto_extend_cycles'], true)) {
                $data[$f] = ($val === '' || $val === null) ? null : (str_contains($f, 'price') || str_contains($f, 'amount') ? $val : (int) $val);
                if (in_array($f, ['auction_id','seller_id'], true) && ($val === '' || $val === null)) {
                    $data[$f] = null;
                }
                continue;
            }
            $data[$f] = $val === '' ? null : $val;
        }
        // numeric money fields
        foreach (['increment_amount','interval_amount','base_price','reserve_price','expected_price','valuation_amount','pre_approved_price','per_day_parking_charges'] as $m) {
            if (isset($data[$m])) {
                $data[$m] = (float) $data[$m];
            }
        }
        if ($id && $vehicle) {
            $data['updated_by'] = $admin['id'];
            Db::update('vehicles', $data, 'id = :id', ['id' => $id]);
            flash('success', 'Vehicle updated');
        } else {
            $data['created_by'] = $admin['id'];
            $data['public_vid'] = random_vid();
            if (empty($data['status'])) {
                $data['status'] = 'draft';
            }
            $id = Db::insert('vehicles', $data);
            Db::insert('auction_vehicle_stats', ['vehicle_id' => $id]);
            flash('success', 'Vehicle created');
        }
        redirect('index.php?page=vehicle_edit&id=' . $id);
    }

    if ($action === 'upload_image' && $id) {
        if (!MediaService::canAddPhoto($id)) {
            flash('error', 'Photo limit reached (max ' . ImageService::maxPhotosPerVehicle() . ' per vehicle)');
            redirect('index.php?page=vehicle_edit&id=' . $id);
        }
        $res = MediaService::uploadVehicleImage($_FILES['image'] ?? [], 'vehicles');
        if ($res) {
            $count = (int) (Db::fetch('SELECT COUNT(*) c FROM vehicle_images WHERE vehicle_id = ?', [$id])['c'] ?? 0);
            Db::insert('vehicle_images', [
                'vehicle_id' => $id,
                'file_path' => $res['file_path'],
                'thumb_path' => $res['thumb_path'],
                'sort_order' => $count,
                'is_default' => $count === 0 ? 1 : 0,
            ]);
            flash('success', 'Image uploaded (resized + thumbnail)');
        } else {
            flash('error', 'Image upload failed (check type/size; max ~' . round(ImageService::maxUploadBytes() / 1048576, 1) . ' MB)');
        }
        redirect('index.php?page=vehicle_edit&id=' . $id);
    }

    if ($action === 'remove_image' && $id) {
        $imgId = (int) post('image_id');
        $img = Db::fetch('SELECT * FROM vehicle_images WHERE id = ? AND vehicle_id = ?', [$imgId, $id]);
        if ($img) {
            MediaService::deleteImageRow($img);
            Db::query('DELETE FROM vehicle_images WHERE id = ?', [$imgId]);
        }
        flash('success', 'Image removed');
        redirect('index.php?page=vehicle_edit&id=' . $id);
    }

    if ($action === 'remove_all_images' && $id) {
        $imgs = Db::fetchAll('SELECT * FROM vehicle_images WHERE vehicle_id = ?', [$id]);
        foreach ($imgs as $img) {
            MediaService::deleteImageRow($img);
        }
        Db::query('DELETE FROM vehicle_images WHERE vehicle_id = ?', [$id]);
        flash('success', 'All images removed');
        redirect('index.php?page=vehicle_edit&id=' . $id);
    }

    if ($action === 'replicate' && $id && $vehicle) {
        $copy = $vehicle;
        unset($copy['id'], $copy['created_at'], $copy['updated_at']);
        $copy['public_vid'] = random_vid();
        $copy['reg_no'] = ($copy['reg_no'] ?? '') . '-COPY';
        $copy['status'] = 'draft';
        $copy['created_by'] = $admin['id'];
        $newId = Db::insert('vehicles', $copy);
        Db::insert('auction_vehicle_stats', ['vehicle_id' => $newId]);
        flash('success', 'Vehicle replicated');
        redirect('index.php?page=vehicle_edit&id=' . $newId);
    }
}

$vehicle = $id ? Db::fetch('SELECT * FROM vehicles WHERE id = ?', [$id]) : null;
$images = $id ? Db::fetchAll('SELECT * FROM vehicle_images WHERE vehicle_id = ? ORDER BY sort_order, id', [$id]) : [];

admin_render('vehicle_edit', [
    'admin' => $admin,
    'page' => 'vehicles',
    'pageTitle' => $vehicle ? 'Edit Vehicle Details' : 'Add Vehicle',
    'vehicle' => $vehicle,
    'id' => $id,
    'images' => $images,
    'sellers' => $sellers,
    'auctions' => $auctions,
    'staff' => $staff,
    'mmvMakes' => $mmvMakes,
]);
