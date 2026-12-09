<?php
/**
 * Daily DB backup helper — run from cron (Phase 1 hosting checklist).
 *
 * Example (Linux):
 *   15 2 * * * php /path/to/gaadi2/scripts/backup_db.php >/dev/null 2>&1
 *
 * Keeps the last 14 dumps under storage/backups/
 */
declare(strict_types=1);

$root = dirname(__DIR__);
require_once $root . '/app/helpers.php';
bootstrap_app();

if (!is_installed()) {
    fwrite(STDERR, "Not installed\n");
    exit(1);
}

$dir = base_path('storage/backups');
if (!is_dir($dir)) {
    mkdir($dir, 0755, true);
}

$host = (string) config('db_host', '127.0.0.1');
$port = (string) config('db_port', '3306');
$name = (string) config('db_name', '');
$user = (string) config('db_user', '');
$pass = (string) config('db_pass', '');
$file = $dir . '/db_' . date('Ymd_His') . '.sql';

$mysqldump = trim((string) (getenv('MYSQLDUMP_PATH') ?: 'mysqldump'));
$cmd = sprintf(
    '%s --host=%s --port=%s --user=%s %s %s > %s',
    escapeshellcmd($mysqldump),
    escapeshellarg($host),
    escapeshellarg($port),
    escapeshellarg($user),
    $pass !== '' ? '--password=' . escapeshellarg($pass) : '',
    escapeshellarg($name),
    escapeshellarg($file)
);

exec($cmd, $out, $code);
if ($code !== 0 || !is_file($file) || filesize($file) < 10) {
    // PHP fallback dump (schema+data lite)
    try {
        $pdo = Db::conn();
        $fh = fopen($file, 'wb');
        fwrite($fh, "-- AuctionPortal backup " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n");
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $table) {
            $create = $pdo->query('SHOW CREATE TABLE `' . str_replace('`', '``', $table) . '`')->fetch(PDO::FETCH_NUM);
            fwrite($fh, "\nDROP TABLE IF EXISTS `{$table}`;\n" . $create[1] . ";\n\n");
            $rows = $pdo->query('SELECT * FROM `' . str_replace('`', '``', $table) . '`');
            while ($row = $rows->fetch(PDO::FETCH_ASSOC)) {
                $cols = array_map(fn($c) => '`' . str_replace('`', '``', $c) . '`', array_keys($row));
                $vals = [];
                foreach ($row as $v) {
                    $vals[] = $v === null ? 'NULL' : $pdo->quote((string) $v);
                }
                fwrite($fh, 'INSERT INTO `' . $table . '` (' . implode(',', $cols) . ') VALUES (' . implode(',', $vals) . ");\n");
            }
        }
        fwrite($fh, "SET FOREIGN_KEY_CHECKS=1;\n");
        fclose($fh);
        echo "Backup written (PHP fallback): $file\n";
    } catch (Throwable $e) {
        fwrite(STDERR, 'Backup failed: ' . $e->getMessage() . "\n");
        exit(1);
    }
} else {
    echo "Backup written: $file\n";
}

// retain 14 newest
$files = glob($dir . '/db_*.sql') ?: [];
usort($files, fn($a, $b) => filemtime($b) <=> filemtime($a));
foreach (array_slice($files, 14) as $old) {
    @unlink($old);
}

exit(0);
