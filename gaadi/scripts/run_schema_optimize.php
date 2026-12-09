<?php
require dirname(__DIR__) . '/app/helpers.php';
bootstrap_app();
require_once base_path('app/services/SchemaOptimizeService.php');
@unlink(base_path('storage/schema_optimize.v1.lock'));
SchemaOptimizeService::ensure();
file_put_contents(base_path('storage/schema_optimize.v1.lock'), date('c'));
$cols = Db::fetchAll('SHOW COLUMNS FROM vehicle_images');
$hasThumb = false;
foreach ($cols as $c) {
    if (($c['Field'] ?? '') === 'thumb_path') {
        $hasThumb = true;
    }
}
$idx = Db::fetchAll('SHOW INDEX FROM vehicles');
$hasIdx = false;
foreach ($idx as $i) {
    if (($i['Key_name'] ?? '') === 'idx_veh_auction_status') {
        $hasIdx = true;
    }
}
echo 'thumb_path=' . ($hasThumb ? 'yes' : 'no') . ' idx=' . ($hasIdx ? 'yes' : 'no') . PHP_EOL;
