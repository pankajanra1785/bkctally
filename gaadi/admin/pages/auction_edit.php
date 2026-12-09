<?php
declare(strict_types=1);

$id = (int) get('id', 0);
$tab = (string) get('tab', 'basic');
$auction = $id ? Db::fetch('SELECT * FROM auctions WHERE id = ?', [$id]) : null;

$states = Db::fetchAll('SELECT * FROM states ORDER BY name');
$staff = Db::fetchAll('SELECT * FROM staff WHERE is_active = 1 ORDER BY name');
$vehicleTypes = ['Bike', 'Car', 'Commercial Vehicle', 'Commercial Equipment', 'Farm Equipments'];

ExcelImportService::ensureInventoryUploadsTable();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = post('form_action', 'save_basic');

    if ($action === 'save_basic') {
        $types = $_POST['vehicle_types'] ?? [];
        if (!is_array($types)) {
            $types = [$types];
        }
        $data = [
            'auction_name' => trim((string) post('auction_name')),
            'business_type' => (string) post('business_type', 'Insurance'),
            'auction_type' => (string) post('auction_type', 'Online'),
            'format' => (string) post('format', 'Close'),
            'auction_close_type' => (string) post('auction_close_type', 'Hide Rank'),
            'vehicle_types' => implode(', ', $types),
            'region' => (string) post('region'),
            'state_id' => post('state_id') !== '' ? (int) post('state_id') : null,
            'city_id' => post('city_id') !== '' ? (int) post('city_id') : null,
            'client_name' => (string) post('client_name', 'Gaadi Experts'),
            'auction_tl_id' => post('auction_tl_id') !== '' ? (int) post('auction_tl_id') : null,
            'bid_limit' => (int) post('bid_limit', 20),
            'block_auctions' => post('block_auctions') === 'Yes' ? 1 : 0,
            'terms_conditions' => (string) post('terms_conditions'),
            'show_reg_no' => checkbox_int('show_reg_no'),
            'show_vehicle_download' => checkbox_int('show_vehicle_download'),
            'show_tnc' => checkbox_int('show_tnc'),
            'show_chassis_no' => checkbox_int('show_chassis_no'),
            'show_engine_no' => checkbox_int('show_engine_no'),
            'show_gst' => checkbox_int('show_gst'),
            'auto_bid' => checkbox_int('auto_bid'),
            'extend_for_less_bid' => checkbox_int('extend_for_less_bid'),
            'show_without_login' => checkbox_int('show_without_login'),
            'view_only' => checkbox_int('view_only'),
            'only_pcc_buyers' => checkbox_int('only_pcc_buyers'),
            'allow_all_participants' => checkbox_int('allow_all_participants'),
            'freeze_base_price' => checkbox_int('freeze_base_price'),
            'status' => (string) post('status', 'draft'),
        ];
        if ($id && $auction) {
            Db::update('auctions', $data, 'id = :id', ['id' => $id]);
            flash('success', 'Auction updated');
        } else {
            $data['created_by'] = $admin['id'];
            $id = Db::insert('auctions', $data);
            flash('success', 'Auction created');
        }
        redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
    }

    if ($action === 'upload_inventory_xls' && $id) {
        if (empty($_FILES['inventory_file']['tmp_name'])) {
            flash('error', 'Please choose an Excel/CSV inventory file.');
            redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
        }
        $name = (string) $_FILES['inventory_file']['name'];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        if (!in_array($ext, ['xls', 'xlsx', 'csv', 'txt'], true)) {
            flash('error', 'Only .xls, .xlsx or .csv files are allowed.');
            redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
        }
        $destDir = base_path('storage/imports');
        if (!is_dir($destDir)) {
            mkdir($destDir, 0755, true);
        }
        $dest = $destDir . '/' . date('YmdHis') . '_a' . $id . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
        if (!move_uploaded_file($_FILES['inventory_file']['tmp_name'], $dest)) {
            flash('error', 'Could not save uploaded file.');
            redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
        }
        try {
            $rows = ExcelImportService::parseFile($dest);
            $result = ExcelImportService::import($rows, $id, (int) $admin['id']);
            Db::insert('inventory_uploads', [
                'auction_id' => $id,
                'original_name' => $name,
                'file_path' => 'storage/imports/' . basename($dest),
                'row_count' => (int) $result['total'],
                'created_by' => $admin['id'],
            ]);
            $msg = 'Imported ' . (int) $result['imported'] . ' new, updated ' . (int) $result['updated'] . ' vehicles.';
            if ($result['errors']) {
                $msg .= ' ' . count($result['errors']) . ' row errors.';
            }
            flash('success', $msg);
            if ($result['errors']) {
                flash('error', implode(' | ', array_slice($result['errors'], 0, 5)));
            }
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
        redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
    }

    if ($action === 'upload_images_by_identifier' && $id) {
        $identifier = trim((string) post('image_identifier'));
        if ($identifier === '') {
            flash('error', 'Image Identifier is required.');
            redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
        }
        $vehicle = Db::fetch(
            'SELECT * FROM vehicles WHERE auction_id = ? AND (image_identifier = ? OR reg_no = ?) LIMIT 1',
            [$id, $identifier, $identifier]
        );
        if (!$vehicle) {
            flash('error', 'No vehicle found for Image Identifier: ' . $identifier);
            redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
        }
        $files = $_FILES['images'] ?? null;
        $uploaded = 0;
        if ($files && is_array($files['name'])) {
            $safe = preg_replace('/[^a-zA-Z0-9._-]/', '_', $identifier);
            $count = count($files['name']);
            for ($i = 0; $i < $count; $i++) {
                if (($files['error'][$i] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
                    continue;
                }
                $one = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i],
                ];
                if (!MediaService::canAddPhoto((int) $vehicle['id'])) {
                    break;
                }
                $res = MediaService::uploadVehicleImage($one, 'vehicles/' . $safe);
                if ($res) {
                    $existingCount = (int) (Db::fetch(
                        'SELECT COUNT(*) c FROM vehicle_images WHERE vehicle_id = ?',
                        [$vehicle['id']]
                    )['c'] ?? 0);
                    Db::insert('vehicle_images', [
                        'vehicle_id' => (int) $vehicle['id'],
                        'file_path' => $res['file_path'],
                        'thumb_path' => $res['thumb_path'],
                        'sort_order' => $existingCount,
                        'is_default' => $existingCount === 0 ? 1 : 0,
                        'tag' => $identifier,
                    ]);
                    $uploaded++;
                }
            }
        }
        flash($uploaded ? 'success' : 'error', $uploaded ? "Uploaded $uploaded image(s) for $identifier (max " . ImageService::maxPhotosPerVehicle() . "/vehicle)" : 'No images uploaded (check limit/size/type)');
        redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory#img-' . rawurlencode($identifier));
    }

    if ($action === 'remove_image' && $id) {
        $imgId = (int) post('image_id');
        $img = Db::fetch(
            'SELECT vi.* FROM vehicle_images vi
             INNER JOIN vehicles v ON v.id = vi.vehicle_id
             WHERE vi.id = ? AND v.auction_id = ?',
            [$imgId, $id]
        );
        if ($img) {
            MediaService::deleteImageRow($img);
            Db::query('DELETE FROM vehicle_images WHERE id = ?', [$imgId]);
            flash('success', 'Image removed');
        }
        redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
    }

    if ($action === 'detach_vehicle' && $id) {
        Db::update('vehicles', ['auction_id' => null], 'id = :id', ['id' => (int) post('vehicle_id')]);
        flash('success', 'Vehicle removed from auction');
        redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
    }

    if ($action === 'attach_vehicles' && $id) {
        $ids = $_POST['vehicle_ids'] ?? [];
        if (is_array($ids)) {
            foreach ($ids as $vid) {
                Db::update('vehicles', ['auction_id' => $id], 'id = :id', ['id' => (int) $vid]);
            }
        }
        flash('success', 'Vehicles attached');
        redirect('index.php?page=auction_edit&id=' . $id . '&tab=inventory');
    }
}

$auction = $id ? Db::fetch('SELECT * FROM auctions WHERE id = ?', [$id]) : null;
$attached = $id ? Db::fetchAll(
    'SELECT v.*,
      (SELECT COUNT(*) FROM vehicle_images vi WHERE vi.vehicle_id = v.id) AS photo_count
     FROM vehicles v WHERE v.auction_id = ? ORDER BY v.id DESC',
    [$id]
) : [];
$available = Db::fetchAll('SELECT id, public_vid, make, model, reg_no FROM vehicles WHERE auction_id IS NULL OR auction_id = 0 ORDER BY id DESC LIMIT 200');
$lastUpload = $id ? Db::fetch(
    'SELECT * FROM inventory_uploads WHERE auction_id = ? ORDER BY id DESC LIMIT 1',
    [$id]
) : null;
$importantCols = ExcelImportService::importantColumns();

// Group vehicles by image identifier for image upload panel
$byIdentifier = [];
foreach ($attached as $v) {
    $key = trim((string) ($v['image_identifier'] ?: $v['reg_no'] ?: ('VID-' . $v['public_vid'])));
    if (!isset($byIdentifier[$key])) {
        $byIdentifier[$key] = $v;
        $byIdentifier[$key]['_images'] = Db::fetchAll(
            'SELECT * FROM vehicle_images WHERE vehicle_id = ? ORDER BY sort_order, id',
            [$v['id']]
        );
    }
}

$cities = [];
if ($auction && $auction['state_id']) {
    $cities = Db::fetchAll('SELECT * FROM cities WHERE state_id = ? ORDER BY name', [$auction['state_id']]);
}

admin_render('auction_edit', [
    'admin' => $admin,
    'page' => 'auctions',
    'pageTitle' => $auction ? 'Edit Auction' : 'Setup Auction',
    'auction' => $auction,
    'id' => $id,
    'tab' => $tab,
    'states' => $states,
    'cities' => $cities,
    'staff' => $staff,
    'vehicleTypes' => $vehicleTypes,
    'attached' => $attached,
    'available' => $available,
    'lastUpload' => $lastUpload,
    'importantCols' => $importantCols,
    'byIdentifier' => $byIdentifier,
]);
