<?php
declare(strict_types=1);

$auctions = Db::fetchAll('SELECT id, auction_name FROM auctions ORDER BY id DESC');
$result = null;
ExcelImportService::ensureInventoryUploadsTable();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $auctionId = post('auction_id') !== '' ? (int) post('auction_id') : null;
    if (empty($_FILES['file']['tmp_name'])) {
        flash('error', 'Please choose a file');
        redirect('index.php?page=inventory_upload');
    }
    $tmp = $_FILES['file']['tmp_name'];
    $name = $_FILES['file']['name'];
    $destDir = base_path('storage/imports');
    if (!is_dir($destDir)) {
        mkdir($destDir, 0755, true);
    }
    $dest = $destDir . '/' . date('YmdHis') . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
    if (!move_uploaded_file($tmp, $dest)) {
        flash('error', 'Could not store upload');
        redirect('index.php?page=inventory_upload');
    }
    try {
        $rows = ExcelImportService::parseFile($dest);
        $result = ExcelImportService::import($rows, $auctionId, (int) $admin['id']);
        Db::insert('inventory_uploads', [
            'auction_id' => $auctionId,
            'original_name' => $name,
            'file_path' => 'storage/imports/' . basename($dest),
            'row_count' => (int) $result['total'],
            'created_by' => $admin['id'],
        ]);
        flash('success', 'Imported ' . (int) $result['imported'] . ' new, updated ' . (int) $result['updated'] . ($result['errors'] ? ' with ' . count($result['errors']) . ' errors' : ''));
    } catch (Throwable $e) {
        flash('error', $e->getMessage());
        redirect('index.php?page=inventory_upload');
    }
}

admin_render('inventory_upload', [
    'admin' => $admin,
    'page' => 'inventory_upload',
    'pageTitle' => 'Inventory Upload',
    'auctions' => $auctions,
    'result' => $result,
]);
