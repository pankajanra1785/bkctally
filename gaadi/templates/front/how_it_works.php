<?php $siteName = brand_name(); ?>
<div class="content-page">
  <h1 class="page-title">How bidding works</h1>
  <div class="breadcrumb"><a href="index.php">Home</a> / How it works</div>
  <article class="content-prose">
    <ol class="content-steps">
      <li>
        <strong>Register &amp; get verified</strong>
        <p>Create a buyer account, complete KYC and receive your buying limit from <?= e($siteName) ?>.</p>
      </li>
      <li>
        <strong>Browse auctions &amp; vehicles</strong>
        <p>Open <a href="index.php?page=auctions">Live auctions</a> or <a href="index.php?page=vehicles">Vehicles</a>. Review photos, RC status, yard location and specs.</p>
      </li>
      <li>
        <strong>Place bids before the clock ends</strong>
        <p>Enter a lot, place your bid as per increment rules, and watch the live countdown. Auto-extend may apply on late bids.</p>
      </li>
      <li>
        <strong>Win &amp; complete lifting</strong>
        <p>Winning buyers complete payment and documentation as guided by the seller and our post-auction team.</p>
      </li>
    </ol>
    <p>
      <a class="btn btn-orange" href="index.php?page=login">Buyer login</a>
      <a class="btn" href="index.php?page=contact">Need help? Contact us</a>
    </p>
  </article>
</div>
