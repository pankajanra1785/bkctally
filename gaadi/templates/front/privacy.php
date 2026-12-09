<?php $siteName = brand_name(); ?>
<div class="content-page">
  <h1 class="page-title">Privacy policy</h1>
  <div class="breadcrumb"><a href="index.php">Home</a> / Privacy</div>
  <article class="content-prose">
    <p><?= e($siteName) ?> respects buyer and staff privacy. This policy explains what we collect and why.</p>
    <h2>Information we collect</h2>
    <ul>
      <li>Registration details (name, mobile, email, KYC documents)</li>
      <li>Bidding activity, wallet ledgers and communication logs</li>
      <li>Technical logs required for security and auction integrity</li>
    </ul>
    <h2>How we use data</h2>
    <p>To operate auctions, verify buyers, prevent fraud, fulfil post-auction processes and respond to support requests.</p>
    <h2>Sharing</h2>
    <p>We may share necessary details with sellers, yards and payment partners only to complete auction transactions. We do not sell personal data.</p>
    <h2>Contact for privacy</h2>
    <p>Email <a href="mailto:<?= e(support_email()) ?>"><?= e(support_email()) ?></a> or call <a href="<?= e(support_tel_href()) ?>"><?= e(support_phone()) ?></a>.</p>
    <p>Office: <?= e(support_address()) ?></p>
  </article>
</div>
