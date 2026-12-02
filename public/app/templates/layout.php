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
  <meta name="theme-color" content="#0C0C10">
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
  <link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
  <script nonce="<?= e(csp_nonce()) ?>">
    (function () {
      var d = document.documentElement, t = null;
      try { t = localStorage.getItem('theme'); } catch (e) {}
      if (t === 'light' || t === 'dark') { d.setAttribute('data-theme', t); }
    })();
  </script>
  <script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</head>
<body class="page-<?= e($page) ?>">
  <a class="skip-link" href="#main"><?= e($c['ui']['skip']) ?></a>

  <header class="site-header" id="top">
    <div class="container header-inner">
      <a class="brand" href="<?= e($homePath) ?>#about">
        <span class="brand-star" aria-hidden="true"></span>
        <span class="brand-text">MI<span class="visually-hidden"> — <?= e($c['hero']['first_name'] . ' ' . $c['hero']['last_name']) ?></span></span>
      </a>

      <nav class="site-nav" id="site-nav" aria-label="<?= e($c['ui']['nav_label']) ?>">
        <ul>
<?php foreach ($c['nav'] as $item): ?>
          <li><a href="<?= e($homePath . '#' . $item['id']) ?>" data-section="<?= e($item['id']) ?>"><?= e($item['label']) ?></a></li>
<?php endforeach; ?>
        </ul>
      </nav>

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

        <button class="icon-btn nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false">
          <span class="visually-hidden"><?= e($c['ui']['menu']) ?></span>
          <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M4 7h16M4 12h16M4 17h10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
        </button>
      </div>
    </div>
  </header>

  <main id="main" tabindex="-1">
<?= $body ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <div>
        <p>© 2026 <?= e($c['hero']['first_name'] . ' ' . $c['hero']['last_name']) ?> · <?= e($c['footer']['made']) ?></p>
        <p class="muted small"><?= e($c['footer']['ai_note']) ?></p>
      </div>
      <ul class="footer-links">
        <li><a href="<?= e(page_path($lang, 'privacy')) ?>"><?= e($c['footer']['privacy']) ?></a></li>
        <li><a href="#top"><?= e($c['ui']['back_to_top']) ?> <span aria-hidden="true">↑</span></a></li>
      </ul>
    </div>
  </footer>
</body>
</html>
