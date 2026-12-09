<?php
$siteName = brand_name();
$phone = support_phone();
$email = support_email();
?>
<div class="content-page">
  <h1 class="page-title">FAQ</h1>
  <div class="breadcrumb"><a href="index.php">Home</a> / FAQ</div>
  <article class="content-prose faq-list">
    <details open>
      <summary>Who can bid on <?= e($siteName) ?>?</summary>
      <p>Verified professional buyers / dealers with completed KYC and active buying limit.</p>
    </details>
    <details>
      <summary>Where can I see live auctions?</summary>
      <p>Open <a href="index.php?page=auctions">Auctions</a> for Live / Upcoming tabs, or go to <a href="index.php?page=vehicles">Vehicles</a>.</p>
    </details>
    <details>
      <summary>How do I log in?</summary>
      <p>Use <a href="index.php?page=login">Buyer login</a> with your registered mobile, email or user ID.</p>
    </details>
    <details>
      <summary>Are vehicles sold as-is?</summary>
      <p>Yes. Inspect photos and lot details carefully. See our <a href="index.php?page=terms">Terms</a>.</p>
    </details>
    <details>
      <summary>How do I contact support?</summary>
      <p>Call <a href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a> or email <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a>. Full office details on the <a href="index.php?page=contact">Contact</a> page.</p>
    </details>
  </article>
</div>
