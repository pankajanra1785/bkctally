<?php
declare(strict_types=1);

$root = __DIR__;
$lockFile = $root . '/storage/installed.lock';
$configFile = $root . '/config/config.php';
$error = '';
$success = false;
$steps = [];

if (is_file($lockFile) && is_file($configFile)) {
    header('Location: admin/login.php');
    exit;
}

function check_requirements(): array
{
    $checks = [];
    $checks[] = ['PHP >= 8.0', version_compare(PHP_VERSION, '8.0.0', '>='), PHP_VERSION];
    $checks[] = ['PDO MySQL', extension_loaded('pdo_mysql'), extension_loaded('pdo_mysql') ? 'OK' : 'Missing'];
    $checks[] = ['MBString', extension_loaded('mbstring'), extension_loaded('mbstring') ? 'OK' : 'Missing'];
    $checks[] = ['Fileinfo', extension_loaded('fileinfo'), extension_loaded('fileinfo') ? 'OK' : 'Missing'];
    $checks[] = ['GD or Imagick', extension_loaded('gd') || extension_loaded('imagick'), (extension_loaded('gd') || extension_loaded('imagick')) ? 'OK' : 'Optional'];
    $writable = ['config', 'storage', 'uploads', 'uploads/vehicles', 'uploads/docs'];
    foreach ($writable as $d) {
        $path = __DIR__ . '/' . $d;
        if (!is_dir($path)) {
            @mkdir($path, 0755, true);
        }
        $ok = is_dir($path) && is_writable($path);
        $checks[] = ["Writable: $d", $ok, $ok ? 'Writable' : 'Not writable'];
    }
    return $checks;
}

$requirements = check_requirements();
$canInstall = !in_array(false, array_column(array_filter($requirements, fn($c) => !str_starts_with($c[0], 'GD')), 1), true);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $canInstall) {
    $dbHost = trim($_POST['db_host'] ?? '127.0.0.1');
    $dbPort = trim($_POST['db_port'] ?? '3306');
    $dbName = trim($_POST['db_name'] ?? 'auctionportal');
    $dbUser = trim($_POST['db_user'] ?? 'root');
    $dbPass = (string) ($_POST['db_pass'] ?? '');
    $baseUrl = rtrim(trim($_POST['base_url'] ?? ''), '/');
    $adminName = trim($_POST['admin_name'] ?? 'Admin');
    $adminEmail = trim($_POST['admin_email'] ?? '');
    $adminPass = (string) ($_POST['admin_password'] ?? '');
    $timezone = trim($_POST['timezone'] ?? 'Asia/Kolkata');

    try {
        if ($adminEmail === '' || $adminPass === '') {
            throw new RuntimeException('Admin email and password are required.');
        }
        if ($baseUrl === '') {
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $baseUrl = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
        }

        $pdo = new PDO("mysql:host=$dbHost;port=$dbPort;charset=utf8mb4", $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        ]);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        $pdo->exec("USE `$dbName`");
        $steps[] = 'Database connected';

        $schema = file_get_contents($root . '/sql/schema.sql');
        $pdo->exec($schema);
        $steps[] = 'Schema created';

        $seed = file_get_contents($root . '/sql/seed.sql');
        $pdo->exec($seed);
        $steps[] = 'Seed data loaded';

        $hash = password_hash($adminPass, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
        $stmt->execute([$adminName, $adminEmail, $hash, 'super_admin']);
        $steps[] = 'Admin user created';

        $pdo->prepare('UPDATE settings SET setting_value = ? WHERE setting_key = ?')->execute(['Gaadi Experts', 'site_name']);
        $pdo->prepare('INSERT INTO settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)')
            ->execute(['timezone', $timezone]);

        $config = "<?php\nreturn " . var_export([
            'db_host' => $dbHost,
            'db_port' => $dbPort,
            'db_name' => $dbName,
            'db_user' => $dbUser,
            'db_pass' => $dbPass,
            'base_url' => $baseUrl,
            'timezone' => $timezone,
            'site_name' => 'Gaadi Experts',
            'image_max_edge' => 1280,
            'image_thumb_edge' => 480,
            'image_jpeg_quality' => 82,
            'image_prefer_webp' => true,
            'image_max_upload_bytes' => 8388608,
            'max_photos_per_vehicle' => 30,
            'storage_driver' => 'local',
            'storage_bucket' => '',
            'storage_access_key' => '',
            'storage_secret_key' => '',
            'storage_region' => 'auto',
            'storage_endpoint' => '',
            'storage_cdn_url' => '',
        ], true) . ";\n";

        if (!is_dir($root . '/config')) {
            mkdir($root . '/config', 0755, true);
        }
        if (file_put_contents($configFile, $config) === false) {
            throw new RuntimeException('Could not write config/config.php');
        }
        if (!is_dir($root . '/storage')) {
            mkdir($root . '/storage', 0755, true);
        }
        file_put_contents($lockFile, date('c') . "\n");
        @file_put_contents($root . '/uploads/.htaccess', "Options -Indexes\n");
        $steps[] = 'Config written & install locked';
        $success = true;
    } catch (Throwable $ex) {
        $error = $ex->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Install AuctionPortal</title>
  <style>
    :root { --orange:#f15a24; --dark:#2c2c2c; }
    * { box-sizing:border-box; }
    body { margin:0; font-family:Segoe UI, Arial, sans-serif; background:#f3f3f3; color:#333; }
    .wrap { max-width:720px; margin:40px auto; background:#fff; border:1px solid #ddd; padding:28px; }
    h1 { margin:0 0 8px; color:var(--dark); }
    .sub { color:#777; margin-bottom:24px; }
    label { display:block; font-size:13px; margin:12px 0 4px; font-weight:600; }
    input, select { width:100%; padding:10px; border:1px solid #ccc; border-radius:2px; }
    .grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; }
    .btn { background:var(--orange); color:#fff; border:0; padding:12px 24px; margin-top:20px; cursor:pointer; font-weight:600; }
    .req { width:100%; border-collapse:collapse; margin-bottom:20px; }
    .req td, .req th { border:1px solid #eee; padding:8px; font-size:13px; }
    .ok { color:green; } .bad { color:#c00; }
    .err { background:#fee; border:1px solid #f99; padding:12px; margin-bottom:16px; }
    .okbox { background:#eef9ee; border:1px solid #9c9; padding:16px; }
    a { color:var(--orange); }
  </style>
</head>
<body>
<div class="wrap">
  <h1>AuctionPortal Installer</h1>
  <p class="sub">One-click setup for CyberPanel / DigitalOcean / MAMP. No coding required.</p>

  <?php if ($success): ?>
    <div class="okbox">
      <strong>Installation complete.</strong>
      <ul><?php foreach ($steps as $s): ?><li><?= htmlspecialchars($s) ?></li><?php endforeach; ?></ul>
      <p><a href="admin/login.php">Go to Admin Login</a> · <a href="public/index.php">Buyer Frontend</a></p>
      <p style="color:#c00;font-size:13px;">For security, delete or rename <code>install.php</code> after install.</p>
    </div>
  <?php else: ?>
    <?php if ($error): ?><div class="err"><?= htmlspecialchars($error) ?></div><?php endif; ?>

    <h3>Server requirements</h3>
    <table class="req">
      <?php foreach ($requirements as [$label, $ok, $detail]): ?>
        <tr>
          <td><?= htmlspecialchars($label) ?></td>
          <td class="<?= $ok ? 'ok' : 'bad' ?>"><?= $ok ? 'PASS' : 'FAIL' ?> (<?= htmlspecialchars((string)$detail) ?>)</td>
        </tr>
      <?php endforeach; ?>
    </table>

    <?php if ($canInstall): ?>
    <form method="post">
      <h3>Database</h3>
      <div class="grid">
        <div><label>DB Host</label><input name="db_host" value="127.0.0.1" required></div>
        <div><label>DB Port</label><input name="db_port" value="3306" required></div>
        <div><label>DB Name</label><input name="db_name" value="auctionportal" required></div>
        <div><label>DB User</label><input name="db_user" value="root" required></div>
        <div><label>DB Password</label><input name="db_pass" type="password" value=""></div>
        <div><label>Timezone</label><input name="timezone" value="Asia/Kolkata"></div>
      </div>
      <label>Base URL (leave blank to auto-detect)</label>
      <input name="base_url" placeholder="https://yourdomain.com">
      <h3>Admin account</h3>
      <div class="grid">
        <div><label>Name</label><input name="admin_name" value="Super Admin" required></div>
        <div><label>Email</label><input name="admin_email" type="email" required></div>
        <div><label>Password</label><input name="admin_password" type="password" required></div>
      </div>
      <button class="btn" type="submit">Install AuctionPortal</button>
    </form>
    <?php else: ?>
      <p class="bad">Fix failed requirements, then refresh this page.</p>
    <?php endif; ?>
  <?php endif; ?>
</div>
</body>
</html>
