<?php /** Glowing light trail around the name with butterflies flying along it (decorative). */
$paths = [
  'trail-a' => 'M 610 30 C 880 50 1010 260 930 430 C 850 600 470 650 120 560',
  'trail-b' => 'M 660 12 C 950 60 1050 300 950 470 C 860 630 420 670 70 585',
  'trail-c' => 'M 560 60 C 820 80 930 270 870 410 C 800 560 480 600 190 535',
];
$flyers = [
  ['trail-a', 16, -1.5, .46], ['trail-a', 16, -9.5, .34], ['trail-b', 21, -5, .4],
  ['trail-c', 18, -13, .3], ['trail-b', 21, -16, .28],
];
$wings = '<g class="wing wing-l"><path d="M58 46 C48 18 22 4 10 14 C0 24 10 44 30 50 C40 53 50 51 58 48 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".8" stroke-width="1.6"/><path d="M58 52 C42 54 24 62 22 76 C21 88 36 90 46 78 C52 70 56 62 58 54 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".65" stroke-width="1.6"/></g>'
       . '<g class="wing wing-r"><path d="M62 46 C72 18 98 4 110 14 C120 24 110 44 90 50 C80 53 70 51 62 48 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".8" stroke-width="1.6"/><path d="M62 52 C78 54 96 62 98 76 C99 88 84 90 74 78 C68 70 64 62 62 54 Z" fill="url(#bf-wing)" stroke="#FFFFFF" stroke-opacity=".65" stroke-width="1.6"/></g>'
       . '<ellipse cx="60" cy="52" rx="2.6" ry="13" fill="#FFFFFF"/>';
?>
<svg class="trail" viewBox="0 0 1000 620" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="trail-stroke" x1="1" y1="0" x2="0" y2="1">
      <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0"/>
      <stop offset="18%" stop-color="#E6DDFF" stop-opacity=".9"/>
      <stop offset="55%" stop-color="#9B7BFF" stop-opacity=".75"/>
      <stop offset="100%" stop-color="#5C78FF" stop-opacity="0"/>
    </linearGradient>
    <radialGradient id="trail-spark"><stop offset="0%" stop-color="#FFFFFF"/><stop offset="35%" stop-color="#E6DDFF" stop-opacity=".7"/><stop offset="100%" stop-color="#B9A8FF" stop-opacity="0"/></radialGradient>
<?php foreach ($paths as $id => $d): ?>
    <path id="<?= $id ?>" d="<?= $d ?>"/>
<?php endforeach; ?>
  </defs>
  <g class="trail-glow" fill="none" stroke="url(#trail-stroke)" stroke-linecap="round">
    <use href="#trail-a" stroke-width="22" opacity=".1"/>
    <use href="#trail-b" stroke-width="12" opacity=".08"/>
  </g>
  <g class="trail-lines" fill="none" stroke="url(#trail-stroke)" stroke-linecap="round">
    <use href="#trail-a" class="trail-draw" stroke-width="1.8"/>
    <use href="#trail-b" class="trail-draw" stroke-width="1"/>
    <use href="#trail-c" class="trail-draw" stroke-width=".8" opacity=".7"/>
  </g>
  <g class="trail-sparks">
<?php foreach ([[905, 230, 9], [820, 520, 7], [380, 600, 8], [640, 34, 6], [160, 548, 5], [968, 360, 4]] as $i => [$x, $y, $r]): ?>
    <circle class="tsp tsp-<?= $i ?>" cx="<?= $x ?>" cy="<?= $y ?>" r="<?= $r ?>" fill="url(#trail-spark)"/>
<?php endforeach; ?>
  </g>
<?php foreach ($flyers as [$path, $dur, $begin, $scale]): ?>
  <g class="trail-bf" opacity="0">
    <animateMotion dur="<?= $dur ?>s" begin="<?= $begin ?>s" repeatCount="indefinite" rotate="auto"><mpath href="#<?= $path ?>"/></animateMotion>
    <animate attributeName="opacity" values="0;.95;.95;0" keyTimes="0;.08;.86;1" dur="<?= $dur ?>s" begin="<?= $begin ?>s" repeatCount="indefinite"/>
    <g transform="rotate(90) scale(<?= $scale ?>) translate(-60 -52)"><?= $wings ?></g>
  </g>
<?php endforeach; ?>
</svg>
