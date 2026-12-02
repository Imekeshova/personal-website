<?php
/** @var array $c @var string $lang @var string $page @var string $title @var string $description @var string $body @var bool $indexable */
$base     = base_url();
$homePath = page_path($lang, 'home');
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>" data-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <meta name="description" content="<?= e($description) ?>">
  <meta name="author" content="Malika Imekeshova">
  <meta name="color-scheme" content="dark light">
  <meta name="theme-color" content="#020104">
<?php if (!$indexable): ?>
  <meta name="robots" content="noindex">
<?php else: ?>
  <link rel="canonical" href="<?= e($base . ($page === 'gate' ? '/' : page_path($lang, $page))) ?>">
<?php foreach (SUPPORTED_LANGS as $alt): ?>
  <link rel="alternate" hreflang="<?= e($alt) ?>" href="<?= e($base . page_path($alt, $page)) ?>">
<?php endforeach; ?>
  <link rel="alternate" hreflang="x-default" href="<?= e($base . '/') ?>">
<?php endif; ?>
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($title) ?>">
  <meta property="og:description" content="<?= e($description) ?>">
  <meta property="og:locale" content="<?= e($c['meta']['locale']) ?>">
  <link rel="icon" href="<?= e(asset('assets/img/favicon.svg')) ?>" type="image/svg+xml">
  <link rel="preload" href="<?= e(asset('assets/fonts/manrope-latin-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
  <link rel="preload" href="<?= e(asset('assets/fonts/manrope-cyrillic-wght-normal.woff2')) ?>" as="font" type="font/woff2" crossorigin>
  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
  <script nonce="<?= e(csp_nonce()) ?>">
    (function () {
      var d = document.documentElement, t = null, q = null;
      d.classList.add('js'); // before first paint: the mobile menu never flashes open (D-05)
      // Theme: the URL wins (carried between pages even when storage is blocked, D-06), then storage.
      try { q = new URLSearchParams(location.search).get('theme'); } catch (e) {}
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (q === 'light' || q === 'dark') { t = q; try { localStorage.setItem('theme', q); } catch (e) {} }
      if (t === 'light' || t === 'dark') { d.setAttribute('data-theme', t); }
      // Arrival through the portal (set by the gate or a language switch) replaces the opening animation.
      var arrive = false, seen = false, calm = false;
      try { calm = matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
      try { arrive = sessionStorage.getItem('arrive') === '1'; sessionStorage.removeItem('arrive'); } catch (e) {}
      if (arrive && !calm) { d.classList.add('arrive'); }
<?php if ($page === 'home'): ?>
      // Opening animation: once per visit, never with "reduce motion".
      try { seen = sessionStorage.getItem('intro') === '1'; sessionStorage.setItem('intro', '1'); } catch (e) {}
      if (!seen && !calm && !arrive) { d.classList.add('intro'); }
<?php endif; ?>
      // R-10: if main.js never runs, drop the .js styles so the navigation stays reachable.
      setTimeout(function () { if (!d.classList.contains('js-ready')) { d.classList.remove('js'); } }, 3000);
    })();
  </script>
  <script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</head>
<body class="page-<?= e($page) ?>">
  <div class="warp" aria-hidden="true"><span class="warp-nebula"></span><span class="warp-core"></span></div>
  <a class="skip-link" href="#main"><?= e($c['ui']['skip']) ?></a>

<?php if ($page === 'home'): ?>
  <!-- Opening animation (pure CSS, ends by itself even if JavaScript fails) -->
  <div class="intro-screen" aria-hidden="true">
    <svg class="intro-ring" viewBox="0 0 200 200" focusable="false">
      <ellipse cx="100" cy="100" rx="78" ry="66" transform="rotate(-18 100 100)" pathLength="1"/>
      <ellipse cx="100" cy="100" rx="82" ry="56" transform="rotate(32 100 100)" pathLength="1"/>
    </svg>
    <span class="intro-glow"></span>
    <span class="intro-star"></span>
  </div>
<?php endif; ?>

  <!-- One continuous black sky: soft violet blobs drifting on smooth paths, black edges, butterflies in the side gutters -->
  <div class="sky" aria-hidden="true">
    <div class="blobs">
<?php for ($i = 1; $i <= 5; $i++): ?>
      <div class="blob blob-<?= $i ?>"><span></span></div>
<?php endfor; ?>
    </div>
    <div class="vignette"></div>
<?php for ($i = 1; $i <= 6; $i++): ?>
    <div class="fly fly-<?= $i ?>">
      <svg class="bf" viewBox="0 0 120 100" focusable="false">
        <g class="wing wing-l">
          <path d="M58 46 C48 18 22 4 10 14 C0 24 10 44 30 50 C40 53 50 51 58 48 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".8" stroke-width="1.2"/>
          <path d="M58 52 C42 54 24 62 22 76 C21 88 36 90 46 78 C52 70 56 62 58 54 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".65" stroke-width="1.2"/>
        </g>
        <g class="wing wing-r">
          <path d="M62 46 C72 18 98 4 110 14 C120 24 110 44 90 50 C80 53 70 51 62 48 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".8" stroke-width="1.2"/>
          <path d="M62 52 C78 54 96 62 98 76 C99 88 84 90 74 78 C68 70 64 62 62 54 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".65" stroke-width="1.2"/>
        </g>
        <ellipse cx="60" cy="52" rx="2.4" ry="13" fill="#FFFFFF"/>
      </svg>
    </div>
<?php endfor; ?>
    <svg class="defs" width="0" height="0" focusable="false">
      <defs>
        <linearGradient id="bf-wing" x1="0" y1="0" x2="1" y2="1">
          <stop offset="0%" stop-color="#FFFFFF" stop-opacity=".95"/>
          <stop offset="45%" stop-color="#C9B8FF" stop-opacity=".8"/>
          <stop offset="100%" stop-color="#7B5CFF" stop-opacity=".5"/>
        </linearGradient>
      </defs>
    </svg>
  </div>
  <div class="cursor-glow" aria-hidden="true"></div>

<?php if ($page !== 'gate'): ?>
  <header class="site-header" id="top">
    <div class="container header-inner">
      <div class="header-tools">
      <nav class="lang-nav" aria-label="<?= e($c['ui']['lang_label']) ?>">
        <ul class="lang-switch">
<?php foreach (SUPPORTED_LANGS as $code): ?>
          <li><a href="<?= e(page_path($code, $page === 'notfound' ? 'home' : $page)) ?>"
                 lang="<?= e($code) ?>" hreflang="<?= e($code) ?>"
                 data-lang-link
                 <?= $code === $lang ? 'aria-current="true"' : '' ?>>
            <span class="lang-full"><?= e(LANG_NAMES[$code]) ?></span>
            <span class="lang-short" aria-hidden="true"><?= e(strtoupper($code)) ?></span>
          </a></li>
<?php endforeach; ?>
        </ul>
      </nav>

      <button class="icon-btn theme-toggle" type="button"
              data-label-light="<?= e($c['ui']['theme_to_light']) ?>"
              data-label-dark="<?= e($c['ui']['theme_to_dark']) ?>"
              aria-label="<?= e($c['ui']['theme_to_light']) ?>">
        <svg class="icon icon-sun" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4.2" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="M12 2.5v2.2M12 19.3v2.2M2.5 12h2.2M19.3 12h2.2M5.3 5.3l1.6 1.6M17.1 17.1l1.6 1.6M5.3 18.7l1.6-1.6M17.1 6.9l1.6-1.6" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
        <svg class="icon icon-moon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19.5 14.6A8 8 0 0 1 9.4 4.5a8 8 0 1 0 10.1 10.1Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M17 3.5l.5 1.5 1.5.5-1.5.5-.5 1.5-.5-1.5-1.5-.5 1.5-.5z" fill="currentColor"/></svg>
      </button>
      </div>
    </div>
  </header>

  <!-- Section navigation: a quiet rail of dots on the right (desktop) / a floating button + overlay (phones) -->
  <nav class="site-nav" id="site-nav" aria-label="<?= e($c['ui']['nav_label']) ?>">
    <ul>
<?php foreach ($c['nav'] as $n => $item): ?>
      <li><a href="<?= e($homePath . '#' . $item['id']) ?>" data-section="<?= e($item['id']) ?>"><span class="nav-label"><span class="nav-num" aria-hidden="true"><?= sprintf('%02d', $n + 1) ?></span><?= e($item['label']) ?></span><span class="nav-dot" aria-hidden="true"></span></a></li>
<?php endforeach; ?>
    </ul>
  </nav>
  <button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false">
    <span class="visually-hidden"><?= e($c['ui']['menu']) ?></span>
    <span class="burger" aria-hidden="true"><span></span><span></span></span>
  </button>
<?php endif; ?>

  <main id="main" tabindex="-1">
<?= $body ?>
  </main>

<?php if ($page !== 'gate'): ?>
  <footer class="site-footer">
    <div class="container footer-rule" aria-hidden="true"></div>
    <div class="container footer-inner">
      <div>
        <p>© 2026 <?= e($c['hero']['first_name'] . ' ' . $c['hero']['last_name']) ?> · <?= e($c['footer']['made']) ?></p>
        <p class="small"><?= e($c['footer']['ai_note']) ?></p>
      </div>
      <ul class="footer-links">
        <li><a href="<?= e(page_path($lang, 'privacy')) ?>"><?= e($c['footer']['privacy']) ?></a></li>
        <li><a href="#top"><?= e($c['ui']['back_to_top']) ?> <span aria-hidden="true">↑</span></a></li>
      </ul>
    </div>
  </footer>
<?php endif; ?>
</body>
</html>
