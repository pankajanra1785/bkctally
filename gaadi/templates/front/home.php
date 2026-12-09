<?php
$siteName = brand_name();
$phone = support_phone();
$buyer = Auth::buyer();
$liveTotal = 0;
$openCount = count($auctions);
foreach ($auctions as $a) {
    $liveTotal += (int) ($a['live_count'] ?? 0);
}
?>
<div class="home">
  <section class="home-hero">
    <div class="home-hero-bg" aria-hidden="true"></div>
    <div class="home-hero-scrim" aria-hidden="true"></div>
    <div class="home-hero-inner">
      <p class="home-brand"><?= e($siteName) ?></p>
      <h1 class="home-headline">Bank &amp; insurance vehicles.<br>Bid with clarity.</h1>
      <p class="home-sub">Live salvage auctions for verified dealers — inspect, bid, and win from one place.</p>
      <div class="home-cta">
        <a class="home-btn home-btn-primary" href="index.php?page=auctions">Browse live auctions</a>
        <?php if ($buyer): ?>
          <a class="home-btn home-btn-ghost" href="index.php?page=vehicles">View vehicles</a>
        <?php else: ?>
          <a class="home-btn home-btn-ghost" href="index.php?page=login">Buyer login</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <section class="home-section home-how">
    <div class="home-wrap">
      <h2 class="home-h2">How buying works</h2>
      <p class="home-lead">Three steps from listing to lot — built for professional buyers.</p>
      <ol class="home-steps">
        <li>
          <span class="home-step-num">01</span>
          <strong>Register &amp; verify</strong>
          <p>Complete KYC once. Get buying limit and access to insurance &amp; bank auctions.</p>
        </li>
        <li>
          <span class="home-step-num">02</span>
          <strong>Inspect the inventory</strong>
          <p>Photos, RC status, location, and specs — filter by auction, make, or region.</p>
        </li>
        <li>
          <span class="home-step-num">03</span>
          <strong>Place your bid</strong>
          <p>Live countdown, highest bid updates, and secure checkout after you win.</p>
        </li>
      </ol>
    </div>
  </section>

  <section class="home-section home-live">
    <div class="home-wrap">
      <div class="home-live-head">
        <div>
          <p class="home-kicker">Now running</p>
          <h2 class="home-h2">Live &amp; open auctions</h2>
          <p class="home-lead"><?= (int) $liveTotal ?> vehicles live across <?= (int) $openCount ?> auction<?= $openCount === 1 ? '' : 's' ?>.</p>
        </div>
        <a class="home-text-link" href="index.php?page=auctions">Full auction board →</a>
      </div>

      <?php if ($auctions): ?>
        <div class="home-live-panel">
          <div class="home-live-panel-bar">
            <span class="home-live-pulse" aria-hidden="true"></span>
            <strong><?= (int) $openCount ?> open</strong>
            <span class="home-live-panel-hint">Scroll the list · click a row to enter</span>
          </div>
          <div class="home-auction-scroll" tabindex="0" role="region" aria-label="Open auctions list">
            <div class="home-auction-cols" aria-hidden="true">
              <span>Auction</span>
              <span>Type</span>
              <span>Live lots</span>
              <span>Ends in</span>
              <span></span>
            </div>
            <div class="home-auction-list">
              <?php foreach ($auctions as $a):
                $liveN = (int) ($a['live_count'] ?? 0);
                $end = $a['end_date'] ?? null;
                $isLive = $liveN > 0;
                ?>
                <a class="home-auction" href="index.php?page=vehicles&auction_id=<?= (int) $a['id'] ?>">
                  <div class="home-auction-main">
                    <h3><?= e($a['auction_name']) ?></h3>
                    <p><?= e($a['region'] ?: 'All India') ?><?= !empty($a['format']) ? ' · ' . e($a['format']) : '' ?></p>
                  </div>
                  <div class="home-auction-type">
                    <span class="home-pill"><?= e($a['business_type'] ?: 'Auction') ?></span>
                  </div>
                  <div class="home-auction-lots">
                    <span class="home-live-count <?= $isLive ? 'is-hot' : '' ?>"><?= $liveN ?></span>
                    <span class="home-lots-label">live</span>
                  </div>
                  <div class="home-auction-time">
                    <?php if ($end): ?>
                      <span class="home-countdown" data-countdown="<?= e(date('c', strtotime((string) $end))) ?>">—</span>
                    <?php else: ?>
                      <span class="home-countdown is-muted">Open</span>
                    <?php endif; ?>
                  </div>
                  <div class="home-auction-meta">
                    <span class="home-auction-go">Enter</span>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
          <?php if ($openCount > 5): ?>
            <div class="home-live-panel-foot">
              Showing all <?= (int) $openCount ?> open auctions in a scrollable list.
              <a href="index.php?page=auctions">Open filters &amp; search →</a>
            </div>
          <?php endif; ?>
        </div>
      <?php else: ?>
        <p class="home-empty">No auctions are open right now. Check back soon or call <?= e($phone) ?>.</p>
      <?php endif; ?>
    </div>
  </section>

  <section class="home-section home-trust">
    <div class="home-wrap home-trust-grid">
      <div>
        <h2 class="home-h2">Built for serious buyers</h2>
        <p class="home-lead">Salvage and repo inventory from insurance and banking partners — with transparent bidding.</p>
      </div>
      <ul class="home-trust-list">
        <li>Insurance &amp; bank sourced lots</li>
        <li>Photo-backed vehicle details</li>
        <li>Real-time bid &amp; countdown</li>
        <li>Dedicated buyer support: <?= e($phone) ?></li>
      </ul>
    </div>
  </section>

  <section class="home-band">
    <div class="home-wrap home-band-inner">
      <h2>Ready to bid?</h2>
      <p>Log in with your buyer account or ask your relationship manager to onboard you.</p>
      <div class="home-cta">
        <a class="home-btn home-btn-primary" href="index.php?page=login">Buyer login</a>
        <a class="home-btn home-btn-ghost" href="index.php?page=vehicles">Browse vehicles</a>
      </div>
    </div>
  </section>
</div>
