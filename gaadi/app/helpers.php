<?php
declare(strict_types=1);

function base_path(string $path = ''): string
{
    return dirname(__DIR__) . ($path ? DIRECTORY_SEPARATOR . ltrim($path, '/\\') : '');
}

function config(?string $key = null, $default = null)
{
    static $cfg = null;
    if ($cfg === null) {
        $file = base_path('config/config.php');
        if (!is_file($file)) {
            return $default;
        }
        $cfg = require $file;
    }
    if ($key === null) {
        return $cfg;
    }
    return $cfg[$key] ?? $default;
}

function is_installed(): bool
{
    return is_file(base_path('storage/installed.lock')) && is_file(base_path('config/config.php'));
}

function e(?string $v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function flash(string $key, ?string $message = null): ?string
{
    Auth::startSession();
    if ($message !== null) {
        $_SESSION['_flash'][$key] = $message;
        return null;
    }
    $msg = $_SESSION['_flash'][$key] ?? null;
    unset($_SESSION['_flash'][$key]);
    return $msg;
}

function csrf_token(): string
{
    Auth::startSession();
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    Auth::startSession();
    $token = $_POST['_csrf'] ?? '';
    if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
        http_response_code(419);
        exit('Invalid CSRF token');
    }
}

function setting(string $key, $default = null)
{
    static $cache = [];
    if (!isset($cache[$key])) {
        try {
            $row = Db::fetch('SELECT setting_value FROM settings WHERE setting_key = ?', [$key]);
            $cache[$key] = $row['setting_value'] ?? $default;
        } catch (Throwable $e) {
            return $default;
        }
    }
    return $cache[$key] ?? $default;
}

function money($n): string
{
    return '₹ ' . number_format((float) $n, 2);
}

function dt_fmt(?string $dt, string $format = 'd-m-Y H:i:s'): string
{
    if (!$dt) {
        return '';
    }
    $t = strtotime($dt);
    return $t ? date($format, $t) : $dt;
}

function date_fmt(?string $dt): string
{
    return dt_fmt($dt, 'd-m-Y');
}

function parse_dt(?string $v): ?string
{
    if ($v === null || trim($v) === '') {
        return null;
    }
    $v = trim($v);
    $formats = ['d-m-Y H:i:s', 'd/m/Y H:i:s', 'Y-m-d H:i:s', 'Y/m/d H:i:s', 'd-m-Y', 'd/m/Y', 'Y-m-d', 'Y/m/d'];
    foreach ($formats as $f) {
        $d = DateTime::createFromFormat($f, $v);
        if ($d) {
            return $d->format(strlen($f) > 10 ? 'Y-m-d H:i:s' : 'Y-m-d');
        }
    }
    $t = strtotime($v);
    return $t ? date('Y-m-d H:i:s', $t) : null;
}

function random_vid(int $len = 8): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $out = '';
    for ($i = 0; $i < $len; $i++) {
        $out .= $chars[random_int(0, strlen($chars) - 1)];
    }
    return $out;
}

function vehicle_title(array $v): string
{
    $parts = array_filter([
        $v['make'] ?? '',
        $v['model'] ?? '',
        $v['variant'] ?? '',
        $v['specification'] ?? '',
    ]);
    return trim(implode(' ', $parts)) ?: 'Vehicle';
}

function upload_file(array $file, string $subdir, array $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp']): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if ($ext === 'jpeg') {
        $ext = 'jpg';
    }
    if (!in_array($ext, $allowed, true)) {
        return null;
    }
    require_once base_path('app/services/StorageService.php');
    $imageExts = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $isVehiclePhoto = str_starts_with(trim($subdir, '/'), 'vehicles');
    if ($isVehiclePhoto && in_array($ext, $imageExts, true)) {
        require_once base_path('app/services/MediaService.php');
        $res = MediaService::uploadVehicleImage($file, $subdir);
        return $res['file_path'] ?? null;
    }
    $tmp = (string) ($file['tmp_name'] ?? '');
    if ($tmp === '' || (!is_uploaded_file($tmp) && !is_file($tmp))) {
        return null;
    }
    $local = sys_get_temp_dir() . '/ap_doc_' . bin2hex(random_bytes(6)) . '.' . $ext;
    if (is_uploaded_file($tmp)) {
        if (!@move_uploaded_file($tmp, $local)) {
            return null;
        }
    } elseif (!@copy($tmp, $local)) {
        return null;
    }
    $name = date('YmdHis') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    return StorageService::putFile($local, $subdir, $name);
}

/**
 * Public URL for uploads (local base_url or CDN when R2/S3 enabled).
 */
function media_url(?string $path): string
{
    if (!$path) {
        return '';
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    require_once base_path('app/services/StorageService.php');
    return StorageService::url($path);
}

/** Brand logo URL (Gaadi Experts). */
function brand_logo_url(): string
{
    $base = rtrim((string) config('base_url', ''), '/');
    // Cache-bust so updated transparent logo shows after hard refresh
    $file = base_path('assets/img/logo-gaadi-experts.png');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return $base . '/assets/img/logo-gaadi-experts.png?v=' . $v;
}

function brand_name(): string
{
    return (string) setting('site_name', config('site_name', 'Gaadi Experts'));
}

function support_phone(): string
{
    return (string) setting('support_phone', '+91-9310083800');
}

function support_email(): string
{
    return (string) setting('support_email', 'auction@gaadiexperts.com');
}

function support_address(): string
{
    return (string) setting(
        'support_address',
        'Unit no.373, 3rd floor, Aggarwal Cyber Plaza 2, Netaji Subhash Place, Pitampura, New Delhi-110034'
    );
}

function support_tel_href(): string
{
    return 'tel:' . preg_replace('/[^\d+]/', '', support_phone());
}

function support_maps_url(): string
{
    return 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode(support_address());
}

function asset_url(string $path): string
{
    if (str_starts_with(ltrim($path, '/'), 'uploads/')) {
        return media_url($path);
    }
    $base = rtrim((string) config('base_url', ''), '/');
    return $base . '/' . ltrim($path, '/');
}

function post(string $key, $default = null)
{
    return $_POST[$key] ?? $default;
}

function get(string $key, $default = null)
{
    return $_GET[$key] ?? $default;
}

function checkbox_int($name): int
{
    return isset($_POST[$name]) ? 1 : 0;
}

function json_response(array $data, int $code = 200): void
{
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function paginate(int $total, int $page, int $perPage): array
{
    $pages = max(1, (int) ceil($total / max(1, $perPage)));
    $page = max(1, min($page, $pages));
    return [
        'total' => $total,
        'page' => $page,
        'per_page' => $perPage,
        'pages' => $pages,
        'offset' => ($page - 1) * $perPage,
    ];
}

function require_installed(): void
{
    if (!is_installed()) {
        header('Location: ../install.php');
        exit;
    }
}

function bootstrap_app(): void
{
    require_once base_path('app/Db.php');
    require_once base_path('app/Auth.php');
    if (is_installed()) {
        $tz = config('timezone', 'Asia/Kolkata');
        date_default_timezone_set($tz);
        $lock = base_path('storage/schema_optimize.v1.lock');
        if (!is_file($lock)) {
            require_once base_path('app/services/SchemaOptimizeService.php');
            SchemaOptimizeService::ensure();
            @file_put_contents($lock, date('c'));
        }
    }
    Auth::startSession();
}
