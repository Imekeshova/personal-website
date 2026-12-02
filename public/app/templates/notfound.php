<?php /** @var array $c @var string $lang */ ?>
    <section class="section page-simple page-404" aria-labelledby="nf-title">
      <div class="container narrow">
        <p class="nf-code" aria-hidden="true">4<span class="nf-star"></span>4</p>
        <h1 id="nf-title" class="page-title glow reveal-title"><span class="line"><span class="line-inner"><?= e($c['notfound']['title']) ?></span></span></h1>
        <p><?= e($c['notfound']['text']) ?></p>
        <p><a class="btn btn-primary" href="<?= e(page_path($lang, 'home')) ?>"><?= e($c['notfound']['back']) ?></a></p>
        <ul class="nf-langs">
<?php foreach (SUPPORTED_LANGS as $code): ?>
          <li><a href="<?= e(page_path($code, 'home')) ?>" lang="<?= e($code) ?>" hreflang="<?= e($code) ?>"><?= e(LANG_NAMES[$code]) ?></a></li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>
