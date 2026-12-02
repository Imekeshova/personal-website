<?php /** @var array $c @var string $lang */ ?>
    <section class="section page-simple" aria-labelledby="privacy-title">
      <div class="hero-glow hero-glow-soft" aria-hidden="true"></div>
      <div class="container narrow">
        <p class="kicker"><?= e($c['privacy']['updated']) ?></p>
        <h1 id="privacy-title" class="page-title"><?= e($c['privacy']['title']) ?></h1>
<?php foreach ($c['privacy']['paragraphs'] as $p): ?>
        <p><?= e($p) ?></p>
<?php endforeach; ?>
        <p><a class="btn btn-secondary" href="<?= e(page_path($lang, 'home')) ?>"><span aria-hidden="true">←</span> <?= e($c['privacy']['back']) ?></a></p>
      </div>
    </section>
