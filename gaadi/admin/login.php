<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (Auth::admin()) {
    redirect('index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim((string) post('email'));
    $password = (string) post('password');
    if (Auth::attemptAdmin($email, $password)) {
        redirect('index.php');
    }
    $error = 'Invalid email or password.';
}
$siteName = brand_name();
$logo = brand_logo_url();
$phone = support_phone();
$supportEmail = support_email();
$base = rtrim((string) config('base_url', ''), '/');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Login — <?= e($siteName) ?></title>
  <link rel="icon" href="<?= e($logo) ?>" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Figtree:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e($base) ?>/assets/css/admin.css">
</head>
<body class="login-page">
  <div class="admin-auth">
    <aside class="admin-auth-side">
      <div class="admin-auth-grid" aria-hidden="true"></div>
      <div class="admin-auth-side-inner">
        <img class="admin-auth-logo" src="<?= e($logo) ?>" alt="<?= e($siteName) ?>" width="220" height="110">
        <p class="admin-auth-kicker">Operations console</p>
        <h1 class="admin-auth-headline">Run auctions.<br>Control inventory.<br>Close the deal.</h1>
        <p class="admin-auth-sub">Staff access for vehicles, live board, post-auction workflow, LMS and masters.</p>
        <div class="admin-auth-meta">
          <div>
            <span class="admin-auth-meta-label">Support</span>
            <a href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a>
          </div>
          <div>
            <span class="admin-auth-meta-label">Email</span>
            <a href="mailto:<?= e($supportEmail) ?>"><?= e($supportEmail) ?></a>
          </div>
        </div>
      </div>
    </aside>

    <main class="admin-auth-main">
      <div class="admin-auth-card">
        <div class="admin-auth-card-top">
          <span class="admin-auth-badge">Admin</span>
          <span class="admin-auth-secure">Secure staff login</span>
        </div>
        <h2 class="admin-auth-card-title">Sign in</h2>
        <p class="admin-auth-card-lead">Use your staff email and password to open the control panel.</p>

        <?php if ($error): ?>
          <div class="admin-auth-alert" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="admin-auth-form" autocomplete="on">
          <?= csrf_field() ?>
          <label class="admin-auth-field">
            <span>Work email</span>
            <input class="admin-auth-input" type="email" name="email" required autofocus placeholder="you@gaadiexperts.com">
          </label>
          <label class="admin-auth-field">
            <span>Password</span>
            <input class="admin-auth-input" type="password" name="password" required placeholder="••••••••">
          </label>
          <button class="admin-auth-submit" type="submit">Open dashboard</button>
        </form>

        <p class="admin-auth-foot">
          Buyer portal?
          <a href="<?= e($base) ?>/public/index.php?page=login">Go to buyer login</a>
        </p>
      </div>
    </main>
  </div>
</body>
</html>
