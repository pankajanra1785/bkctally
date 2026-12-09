<?php $siteName = brand_name(); ?>
<div class="content-page">
  <h1 class="page-title">Terms &amp; conditions</h1>
  <div class="breadcrumb"><a href="index.php">Home</a> / Terms</div>
  <article class="content-prose">
    <p>By accessing <?= e($siteName) ?> auction portals, you agree to bid in good faith as a verified buyer and to follow seller lifting terms for each lot.</p>
    <h2>1. As-is inventory</h2>
    <p>Vehicles are offered on an as-is, where-is basis. Buyers must inspect photos, documents and yard details before bidding. <?= e($siteName) ?> does not guarantee fitness, RC transfer timelines, or hidden damages beyond disclosed information.</p>
    <h2>2. Bidding conduct</h2>
    <p>Bids once placed may be binding as per auction format. Misuse of accounts, bid manipulation or false documents may lead to suspension.</p>
    <h2>3. Payment &amp; lifting</h2>
    <p>Winners must pay within the timeline shared after auction close and lift the vehicle from the designated yard as instructed by the seller / <?= e($siteName) ?> team.</p>
    <h2>4. Platform role</h2>
    <p><?= e($siteName) ?> facilitates online auction technology and buyer coordination. Title, ownership transfer and statutory compliances remain subject to seller and RTO processes.</p>
    <h2>5. Contact</h2>
    <p>Questions: <a href="mailto:<?= e(support_email()) ?>"><?= e(support_email()) ?></a> · <a href="<?= e(support_tel_href()) ?>"><?= e(support_phone()) ?></a></p>
    <p><a href="index.php?page=privacy">Privacy policy</a> · <a href="index.php?page=contact">Contact</a></p>
  </article>
</div>
