<?php
/** Interactive outlined name: an outline layer + a glowing fill revealed around the pointer (main.js).
 *  @var string $first @var string $last @var string $tag @var string $id @var string $extra */
?>
<<?= $tag ?> id="<?= e($id) ?>" class="glow-name reveal-title<?= isset($extra) ? ' ' . e($extra) : '' ?>" data-glow-name>
  <span class="line"><span class="line-inner"><span class="nm-outline"><?= e($first) ?></span><span class="nm-fill" aria-hidden="true"><?= e($first) ?></span></span></span>
  <span class="line"><span class="line-inner"><span class="nm-outline"><?= e($last) ?></span><span class="nm-fill" aria-hidden="true"><?= e($last) ?></span></span></span>
</<?= $tag ?>>
