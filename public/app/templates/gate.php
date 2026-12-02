<?php
/** Entry page at "/": choose a language, then fly through the nebula portal into the site.
 *  @var array $c @var string $lang (suggested by Accept-Language) @var array $all contents of kk/ru/en */
?>
    <section class="gate" aria-labelledby="gate-name">
      <div class="gate-nebula" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
      <div class="gate-stars" aria-hidden="true"></div>
      <div class="gate-inner">
        <p class="gate-hello reveal"><?php foreach (SUPPORTED_LANGS as $i => $code): ?><?= $i ? ' · ' : '' ?><span lang="<?= e($code) ?>"><?= e($all[$code]['gate']['hello']) ?></span><?php endforeach; ?></p>
        <div class="name-stage">
<?php require APP_DIR . '/templates/trail.php'; ?>
<?= render_template('name', ['first' => $c['hero']['first_name'], 'last' => $c['hero']['last_name'], 'tag' => 'h1', 'id' => 'gate-name']) ?>
        </div>
        <nav class="gate-langs reveal" aria-label="<?= e($c['ui']['lang_label']) ?>">
          <ul>
<?php foreach (SUPPORTED_LANGS as $code): ?>
            <li><a class="gate-lang<?= $code === $lang ? ' is-suggested' : '' ?>" href="<?= e(page_path($code, 'home')) ?>" lang="<?= e($code) ?>" hreflang="<?= e($code) ?>" data-warp>
              <span class="gate-lang-name"><?= e(LANG_NAMES[$code]) ?></span>
              <span class="gate-lang-hint"><?= e($all[$code]['gate']['choose']) ?></span>
            </a></li>
<?php endforeach; ?>
          </ul>
        </nav>
      </div>
    </section>
