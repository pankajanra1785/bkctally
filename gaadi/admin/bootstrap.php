<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/app/helpers.php';
bootstrap_app();

if (!is_installed() && basename($_SERVER['SCRIPT_NAME']) !== 'install.php') {
    header('Location: ../install.php');
    exit;
}

function admin_render(string $view, array $vars = []): void
{
    extract($vars);
    $admin = Auth::requireAdmin();
    ob_start();
    require base_path('templates/admin/' . $view . '.php');
    $content = ob_get_clean();
    require base_path('templates/admin/layout.php');
}

function admin_json_auth(): array
{
    $admin = Auth::admin();
    if (!$admin) {
        json_response(['ok' => false, 'error' => 'Unauthorized'], 401);
    }
    return $admin;
}
