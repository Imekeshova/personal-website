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
  <link rel="canonical" href="<?= e($base . page_path($lang, $page)) ?>">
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
<?php if ($page === 'home'): ?>
      // Opening animation: once per visit, never with "reduce motion".
      var seen = false, calm = false;
      try { seen = sessionStorage.getItem('intro') === '1'; sessionStorage.setItem('intro', '1'); } catch (e) {}
      try { calm = matchMedia('(prefers-reduced-motion: reduce)').matches; } catch (e) {}
      if (!seen && !calm) { d.classList.add('intro'); }
<?php endif; ?>
      // R-10: if main.js never runs, drop the .js styles so the navigation stays reachable.
      setTimeout(function () { if (!d.classList.contains('js-ready')) { d.classList.remove('js'); } }, 3000);
    })();
  </script>
  <script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</head>
<body class="page-<?= e($page) ?>">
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
<?php for ($i = 1; $i <= 4; $i++): ?>
    <div class="fly fly-<?= $i ?>"><div class="fly-bob">
      <svg class="bf" viewBox="0 0 140 120" focusable="false">
        <circle cx="66" cy="62" r="46" fill="url(#bf-glow)"/>
        <g class="wing-far">
          <path d="M62 60 C52 42 40 32 30 34 C22 38 30 50 46 57 Z" fill="url(#bf-wing-far)"/>
        </g>
        <g class="wing-near">
          <path d="M64 60 C66 34 84 12 108 16 C122 20 118 44 98 56 C86 63 74 63 64 61 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".35" stroke-width=".8"/>
          <path d="M62 63 C78 66 98 74 98 88 C96 100 76 98 66 86 C61 79 60 70 62 63 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".3" stroke-width=".8"/>
          <path d="M66 59 C78 44 90 30 104 22 M67 60 C82 54 98 46 110 34 M65 64 C76 72 86 80 92 90" fill="none" stroke="#FFFFFF" stroke-opacity=".5" stroke-width=".6"/>
        </g>
        <circle cx="62" cy="62" r="9" fill="url(#bf-glow)"/>
        <path d="M53 68 C57 65 61 62 68 57" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round"/>
        <path d="M68 56 C72 46 76 40 84 36 M69 57 C76 50 82 48 90 46" fill="none" stroke="#FFFFFF" stroke-opacity=".7" stroke-width=".8" stroke-linecap="round"/>
      </svg>
    </div></div>
<?php endfor; ?>
    <svg class="defs" width="0" height="0" focusable="false">
      <defs>
        <linearGradient id="bf-wing" x1="0" y1="1" x2="1" y2="0">
          <stop offset="0%" stop-color="#FFFFFF" stop-opacity=".9"/>
          <stop offset="35%" stop-color="#E6DDFF" stop-opacity=".6"/>
          <stop offset="100%" stop-color="#8E7CFF" stop-opacity=".35"/>
        </linearGradient>
        <linearGradient id="bf-wing-far" x1="1" y1="0" x2="0" y2="1">
          <stop offset="0%" stop-color="#B9A8FF" stop-opacity=".45"/>
          <stop offset="100%" stop-color="#5C4CE0" stop-opacity=".2"/>
        </linearGradient>
        <radialGradient id="bf-glow">
          <stop offset="0%" stop-color="#C9B6FF" stop-opacity=".45"/>
          <stop offset="45%" stop-color="#8E74FF" stop-opacity=".14"/>
          <stop offset="100%" stop-color="#8E74FF" stop-opacity="0"/>
        </radialGradient>
      </defs>
    </svg>
  </div>
  <div class="cursor-glow" aria-hidden="true"></div>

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

  <main id="main" tabindex="-1">
<?= $body ?>
  </main>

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
</body>
</html>
