<?php
$siteName = brand_name();
$phone = support_phone();
$email = support_email();
$address = support_address();
?>
<div class="content-page">
  <h1 class="page-title">About <?= e($siteName) ?></h1>
  <div class="breadcrumb"><a href="index.php">Home</a> / About</div>

  <article class="content-prose">
    <p><strong><?= e($siteName) ?></strong> is a professional online vehicle auction platform for bank repossessed and insurance salvage vehicles across India. Dealers and verified buyers inspect inventory, place live bids, and complete post-auction formalities from one secure portal.</p>

    <h2>What we offer</h2>
    <ul>
      <li>Live &amp; upcoming bank and insurance vehicle auctions</li>
      <li>Photo-backed vehicle listings with RC, odometer, location and specs</li>
      <li>Transparent bidding with countdown timers and bid history</li>
      <li>Buyer onboarding, KYC support and dedicated assistance</li>
    </ul>

    <h2>Who we serve</h2>
    <p>Registered dealers, scrap yards, fleet operators and professional buyers looking for salvage, accidental and repo inventory sourced from insurance companies and banking partners.</p>

    <h2>Registered office</h2>
    <p>
      <?= e($address) ?><br>
      Phone: <a href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a><br>
      Email: <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><br>
      Website: <a href="https://gaadiexperts.com/" target="_blank" rel="noopener">gaadiexperts.com</a>
    </p>

    <p><a class="btn btn-orange" href="index.php?page=auctions">Browse live auctions</a>
       <a class="btn" href="index.php?page=contact">Contact us</a></p>
  </article>
</div>
