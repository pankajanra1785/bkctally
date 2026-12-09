<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/Db.php';

/**
 * Phase-1/2 hosting readiness: indexes + image thumb column.
 */
class SchemaOptimizeService
{
    public static function ensure(): void
    {
        try {
            $pdo = Db::conn();
        } catch (Throwable $e) {
            return;
        }

        $col = $pdo->query("SHOW COLUMNS FROM vehicle_images LIKE 'thumb_path'")->fetch();
        if (!$col) {
            try {
                $pdo->exec("ALTER TABLE vehicle_images ADD COLUMN thumb_path VARCHAR(255) NULL AFTER file_path");
            } catch (Throwable $e) {
                // ignore
            }
        }

        self::ensureIndex($pdo, 'vehicles', 'idx_veh_auction_status', 'auction_id, status');
        self::ensureIndex($pdo, 'vehicles', 'idx_veh_status_end', 'status, end_date');
        self::ensureIndex($pdo, 'vehicle_images', 'idx_img_veh_default', 'vehicle_id, is_default, sort_order');
        self::ensureIndex($pdo, 'bids', 'idx_bid_veh_created', 'vehicle_id, created_at');
    }

    private static function ensureIndex(PDO $pdo, string $table, string $name, string $cols): void
    {
        try {
            $stmt = $pdo->query("SHOW INDEX FROM `{$table}` WHERE Key_name = " . $pdo->quote($name));
            $row = $stmt ? $stmt->fetch() : false;
            if ($row) {
                return;
            }
            $pdo->exec("CREATE INDEX `{$name}` ON `{$table}` ({$cols})");
        } catch (Throwable $e) {
            // index may exist or table missing during install
        }
    }
}
