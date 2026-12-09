<?php
$siteName = brand_name();
$phone = support_phone();
$email = support_email();
$logo = brand_logo_url();
?>
<div class="auth-stage auth-stage-buyer">
  <div class="auth-shell">
    <aside class="auth-visual" aria-hidden="false">
      <div class="auth-visual-bg"></div>
      <div class="auth-visual-scrim"></div>
      <div class="auth-visual-copy">
        <p class="auth-kicker">Buyer access</p>
        <h2 class="auth-visual-title">Your lot.<br>Your bid.<br>Your clock.</h2>
        <p class="auth-visual-sub">Sign in to inspect live inventory, place bids, and track wins across bank &amp; insurance auctions.</p>
        <ul class="auth-bullets">
          <li>Live countdown auctions</li>
          <li>Photo-backed vehicle details</li>
          <li>Secure bidding for verified dealers</li>
        </ul>
      </div>
    </aside>

    <section class="auth-panel">
      <div class="auth-panel-inner">
        <img class="auth-logo" src="<?= e($logo) ?>" alt="<?= e($siteName) ?>" width="200" height="100">
        <h1 class="auth-title">Buyer login</h1>
        <p class="auth-lead">Use your registered mobile, email, or User ID.</p>

        <?php if (!empty($error)): ?>
          <div class="auth-alert" role="alert"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" class="auth-form" autocomplete="on">
          <?= csrf_field() ?>
          <label class="auth-field">
            <span>Mobile / Email / User ID</span>
            <input class="auth-input" name="login" required autofocus placeholder="e.g. 9000000000">
          </label>
          <label class="auth-field">
            <span>Password</span>
            <input class="auth-input" type="password" name="password" required placeholder="Enter password">
          </label>
          <button class="auth-submit" type="submit">Enter auction floor</button>
        </form>

        <div class="auth-links">
          <a href="index.php?page=auctions">Browse auctions without login</a>
          <a href="index.php?page=contact">Need onboarding? Contact us</a>
        </div>

        <div class="auth-help">
          <a href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a>
          <span>·</span>
          <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
        </div>
      </div>
    </section>
  </div>
</div>
