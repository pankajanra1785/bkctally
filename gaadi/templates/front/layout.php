<?php
$siteName = brand_name();
$phone = support_phone();
$email = support_email();
$address = support_address();
$base = rtrim((string) config('base_url', ''), '/');
$asset = $base . '/assets';
$logo = brand_logo_url();
$buyer = Auth::buyer();
$isHome = (($page ?? '') === 'home') || (($pageTitle ?? '') === 'Home');
$isAuth = (($page ?? '') === 'login');
$cur = (string) ($page ?? 'home');
$navActive = static function (string $key) use ($cur): string {
    return $cur === $key ? ' is-active' : '';
};
$pageTitleFull = ($pageTitle ?? $siteName) . ' — ' . $siteName;
$metaDescription = (string) ($metaDescription ?? (
    $siteName . ' — bank & insurance vehicle auctions in India. Live salvage and repo inventory for verified dealers. Call ' . $phone . '. ' . $address
));
$canonical = $base . '/public/index.php' . ($cur !== 'home' ? ('?page=' . rawurlencode($cur)) : '');
$year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($pageTitleFull) ?></title>
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="robots" content="index,follow,max-image-preview:large">
  <meta name="author" content="<?= e($siteName) ?>">
  <meta name="geo.region" content="IN-DL">
  <meta name="geo.placename" content="Pitampura, New Delhi">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($pageTitleFull) ?>">
  <meta property="og:description" content="<?= e($metaDescription) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($logo) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitleFull) ?>">
  <meta name="twitter:description" content="<?= e($metaDescription) ?>">
  <link rel="icon" href="<?= e($logo) ?>" type="image/png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Figtree:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e($asset) ?>/css/front.css">
  <script type="application/ld+json">
  <?= json_encode([
      '@context' => 'https://schema.org',
      '@type' => 'AutoDealer',
      'name' => $siteName,
      'url' => 'https://gaadiexperts.com/',
      'logo' => $logo,
      'image' => $logo,
      'email' => $email,
      'telephone' => $phone,
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => 'Unit no.373, 3rd floor, Aggarwal Cyber Plaza 2, Netaji Subhash Place',
          'addressLocality' => 'Pitampura',
          'addressRegion' => 'Delhi',
          'postalCode' => '110034',
          'addressCountry' => 'IN',
      ],
      'areaServed' => 'IN',
      'priceRange' => '₹₹',
      'sameAs' => ['https://gaadiexperts.com/'],
      'contactPoint' => [
          '@type' => 'ContactPoint',
          'telephone' => $phone,
          'email' => $email,
          'contactType' => 'customer service',
          'areaServed' => 'IN',
          'availableLanguage' => ['en', 'hi'],
      ],
  ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>
  </script>
</head>
<body class="<?= trim(($isHome ? 'is-home' : '') . ($isAuth ? ' is-auth' : '')) ?>">
<header class="site-header">
  <div class="site-topline">
    <div class="site-topline-inner">
      <span class="site-topline-tag">Bank &amp; insurance vehicle auctions · New Delhi</span>
      <div class="site-topline-right">
        <a class="site-topline-phone" href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a>
        <a class="site-topline-mail" href="mailto:<?= e($email) ?>"><?= e($email) ?></a>
      </div>
    </div>
  </div>
  <div class="site-nav">
    <div class="site-nav-inner">
      <a class="site-logo" href="index.php" aria-label="<?= e($siteName) ?>">
        <img class="site-logo-img" src="<?= e($logo) ?>" alt="<?= e($siteName) ?> — vehicle auction platform" width="200" height="56">
      </a>
      <button type="button" class="site-nav-toggle" id="navToggle" aria-expanded="false" aria-controls="siteNavMenu" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
      <nav class="site-nav-menu" id="siteNavMenu" aria-label="Primary">
        <a class="site-nav-link<?= $navActive('home') ?>" href="index.php">Home</a>
        <a class="site-nav-link<?= $navActive('auctions') ?>" href="index.php?page=auctions">Auctions</a>
        <a class="site-nav-link<?= $navActive('vehicles') ?>" href="index.php?page=vehicles">Vehicles</a>
        <a class="site-nav-link<?= $navActive('how_it_works') ?>" href="index.php?page=how_it_works">How it works</a>
        <a class="site-nav-link<?= $navActive('contact') ?>" href="index.php?page=contact">Contact</a>
        <?php if ($buyer): ?>
          <a class="site-nav-link<?= $navActive('account') ?>" href="index.php?page=account">My Account</a>
          <a class="site-nav-cta site-nav-cta-ghost" href="index.php?page=logout">Logout</a>
        <?php else: ?>
          <a class="site-nav-cta" href="index.php?page=login">Buyer login</a>
        <?php endif; ?>
      </nav>
    </div>
  </div>
</header>
<main class="container" id="main-content">
  <?php if ($msg = flash('success')): ?><div class="alert alert-success"><?= e($msg) ?></div><?php endif; ?>
  <?php if ($msg = flash('error')): ?><div class="alert alert-error"><?= e($msg) ?></div><?php endif; ?>
  <?= $content ?? '' ?>
</main>
<footer class="site-footer" role="contentinfo">
  <div class="site-footer-seo">
    <div class="site-footer-seo-inner">
      <h2 class="site-footer-seo-title"><?= e($siteName) ?> — Bank &amp; Insurance Vehicle Auction Platform in India</h2>
      <p>
        <?= e($siteName) ?> helps verified dealers discover and bid on <strong>insurance salvage</strong> and
        <strong>bank repossessed vehicles</strong> through live online auctions. Browse
        <a href="index.php?page=auctions">live auctions</a>, inspect
        <a href="index.php?page=vehicles">vehicle inventory</a>, and place secure bids with countdown timers,
        photo galleries and transparent bid history. Based in Pitampura, New Delhi, we support buyers across India
        for accidental, repo and as-is lots with dedicated phone and email assistance.
      </p>
    </div>
  </div>

  <div class="site-footer-main">
    <div class="site-footer-brand">
      <a class="site-logo site-logo-foot" href="index.php" aria-label="<?= e($siteName) ?>">
        <img class="site-logo-img" src="<?= e($logo) ?>" alt="<?= e($siteName) ?> logo" width="180" height="50">
      </a>
      <p class="site-footer-about">
        Online marketplace for professional buyers dealing in bank repo and insurance salvage cars &amp; commercial vehicles.
      </p>
      <address class="site-footer-address">
        <strong>Registered office</strong><br>
        <?= e($address) ?>
      </address>
      <p class="site-footer-contact-lines">
        <a href="<?= e(support_tel_href()) ?>"><?= e($phone) ?></a><br>
        <a href="mailto:<?= e($email) ?>"><?= e($email) ?></a><br>
        <a href="<?= e(support_maps_url()) ?>" target="_blank" rel="noopener">Open in Google Maps</a><br>
        <a href="https://gaadiexperts.com/" target="_blank" rel="noopener">gaadiexperts.com</a>
      </p>
    </div>

    <nav class="site-footer-col" aria-label="Auction links">
      <h3>Auctions</h3>
      <a href="index.php">Home</a>
      <a href="index.php?page=auctions">All auctions</a>
      <a href="index.php?page=auctions&tab=live">Live auctions</a>
      <a href="index.php?page=auctions&tab=upcoming">Upcoming auctions</a>
      <a href="index.php?page=vehicles">All vehicles</a>
      <a href="index.php?page=how_it_works">How bidding works</a>
    </nav>

    <nav class="site-footer-col" aria-label="Buyer links">
      <h3>Buyers</h3>
      <a href="index.php?page=login">Buyer login</a>
      <?php if ($buyer): ?>
        <a href="index.php?page=account">My account &amp; wallet</a>
        <a href="index.php?page=logout">Logout</a>
      <?php else: ?>
        <a href="index.php?page=contact">Request onboarding</a>
      <?php endif; ?>
      <a href="index.php?page=faq">FAQ</a>
      <a href="index.php?page=about">About <?= e($siteName) ?></a>
      <a href="index.php?page=contact">Contact &amp; support</a>
    </nav>

    <nav class="site-footer-col" aria-label="Policies">
      <h3>Policies</h3>
      <a href="index.php?page=terms">Terms &amp; conditions</a>
      <a href="index.php?page=privacy">Privacy policy</a>
      <a href="index.php?page=faq">Buyer FAQ</a>
      <a href="mailto:<?= e($email) ?>?subject=<?= rawurlencode($siteName . ' support') ?>">Email support</a>
      <a href="<?= e(support_tel_href()) ?>">Call <?= e($phone) ?></a>
    </nav>
  </div>

  <div class="site-footer-keywords" aria-hidden="false">
    <div class="site-footer-keywords-inner">
      <span>Insurance vehicle auction</span>
      <span>Bank repo car auction</span>
      <span>Salvage car auction India</span>
      <span>Online vehicle bidding Delhi</span>
      <span>Accidental car auction</span>
      <span>Commercial vehicle auction</span>
    </div>
  </div>

  <div class="site-footer-bar">
    <span>&copy; <?= (int) $year ?> <?= e($siteName) ?>. All rights reserved. Unit 373, Aggarwal Cyber Plaza 2, NSP, Pitampura, New Delhi-110034.</span>
    <span>
      <a href="index.php?page=terms">Terms</a> ·
      <a href="index.php?page=privacy">Privacy</a> ·
      <a href="index.php?page=contact">Contact</a>
    </span>
  </div>
</footer>
<script src="<?= e($asset) ?>/js/app.js"></script>
<script>
(function () {
  var btn = document.getElementById('navToggle');
  var menu = document.getElementById('siteNavMenu');
  if (!btn || !menu) return;
  btn.addEventListener('click', function () {
    var open = menu.classList.toggle('is-open');
    btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    document.body.classList.toggle('nav-open', open);
  });
})();
</script>
<?= $scripts ?? '' ?>
</body>
</html>
