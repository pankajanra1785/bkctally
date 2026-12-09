<?php
$siteName = brand_name();
$phone = support_phone();
$email = support_email();
$address = support_address();
$sent = !empty($sent);
?>
<div class="content-page">
  <h1 class="page-title">Contact <?= e($siteName) ?></h1>
  <div class="breadcrumb"><a href="index.php">Home</a> / Contact</div>

  <?php if ($sent): ?>
    <div class="alert alert-success">Thanks — your message draft is ready. If your email app did not open, write to <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>.</div>
  <?php endif; ?>

  <div class="contact-grid">
    <article class="content-prose">
      <h2>Get in touch</h2>
      <p>For auction assistance, buyer onboarding, inventory queries or post-auction support, reach our Delhi team during auction hours.</p>

      <div class="contact-card">
        <h3>Phone</h3>
        <p><a href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a></p>
        <h3>Email</h3>
        <p><a href="mailto:<?= e($email) ?>"><?= e($email) ?></a></p>
        <h3>Office address</h3>
        <p><?= e($address) ?></p>
        <p>
          <a class="btn btn-orange btn-sm" href="<?= e(support_maps_url()) ?>" target="_blank" rel="noopener">Open in Google Maps</a>
          <a class="btn btn-sm" href="mailto:<?= e($email) ?>?subject=<?= rawurlencode($siteName . ' enquiry') ?>">Email us</a>
        </p>
      </div>
    </article>

    <aside class="contact-form-wrap">
      <h2>Send a message</h2>
      <form method="post" action="index.php?page=contact" class="contact-form">
        <?= csrf_field() ?>
        <input type="hidden" name="form_action" value="contact">
        <div class="form-group">
          <label for="c_name">Your name</label>
          <input class="form-control" id="c_name" name="name" required maxlength="120" value="<?= e((string) ($_POST['name'] ?? '')) ?>">
        </div>
        <div class="form-group">
          <label for="c_phone">Mobile</label>
          <input class="form-control" id="c_phone" name="mobile" required maxlength="20" value="<?= e((string) ($_POST['mobile'] ?? '')) ?>">
        </div>
        <div class="form-group">
          <label for="c_email">Email</label>
          <input class="form-control" id="c_email" name="email" type="email" required maxlength="160" value="<?= e((string) ($_POST['email'] ?? '')) ?>">
        </div>
        <div class="form-group">
          <label for="c_msg">Message</label>
          <textarea class="form-control" id="c_msg" name="message" rows="5" required maxlength="2000"><?= e((string) ($_POST['message'] ?? '')) ?></textarea>
        </div>
        <button class="btn btn-orange" type="submit">Send via email</button>
      </form>
      <p class="contact-note">Submitting opens your email client with a pre-filled message to <?= e($email) ?>.</p>
    </aside>
  </div>
</div>
<?php if (!empty($mailtoLaunch)): ?>
<script>window.location.href = <?= json_encode($mailtoLaunch) ?>;</script>
<?php endif; ?>
