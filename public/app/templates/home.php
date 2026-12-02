<?php
/** @var array $c @var string $lang @var array $flash @var string $csrf */
$status = $flash['status'] ?? null;
$errors = $flash['errors'] ?? [];
$old    = $flash['old'] ?? [];
$f      = $c['contact']['form'];
$newTab = $c['ui']['new_tab'];
?>
    <!-- About / hero -->
    <section class="hero section" id="about" aria-labelledby="hero-title">
      <div class="blueprint" aria-hidden="true">
<?php foreach (['12%', '50%', '88%'] as $i => $x): ?>
        <span class="bp-v" data-x="<?= $i ?>"></span>
<?php endforeach; ?>
<?php foreach (['30%', '74%'] as $i => $y): ?>
        <span class="bp-h" data-y="<?= $i ?>"></span>
<?php endforeach; ?>
<?php for ($r = 0; $r < 2; $r++): for ($col = 0; $col < 3; $col++): ?>
        <span class="bp-plus" data-x="<?= $col ?>" data-y="<?= $r ?>"></span>
<?php endfor; endfor; ?>
      </div>
      <div class="container hero-center">
        <p class="hero-greeting reveal"><?= e($c['hero']['greeting']) ?></p>
        <div class="name-stage">
<?php require APP_DIR . '/templates/trail.php'; ?>
<?= render_template('name', ['first' => $c['hero']['first_name'], 'last' => $c['hero']['last_name'], 'tag' => 'h1', 'id' => 'hero-title']) ?>
        </div>
        <p class="hero-role reveal"><span class="pill"><?= e($c['hero']['role']) ?></span></p>
        <p class="hero-lead" data-words><?= e($c['hero']['lead']) ?></p>
        <div class="hero-actions reveal">
          <a class="btn btn-primary" href="#projects"><span class="btn-star" aria-hidden="true">✦</span><?= e($c['hero']['cta_primary']) ?></a>
          <a class="btn btn-secondary" href="#contact"><?= e($c['hero']['cta_secondary']) ?></a>
        </div>
      </div>

      <div class="container">
        <div class="about-more reveal">
<?php foreach ($c['hero']['more'] as $p): ?>
          <p><?= e($p) ?></p>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Education -->
    <section class="section" id="education" aria-labelledby="education-title">
      <div class="container">
        <h2 class="section-title glow reveal-title" id="education-title"><span class="line"><span class="line-inner"><?= e($c['education']['title']) ?></span></span></h2>
        <div class="edu-grid">
          <ol class="timeline reveal">
<?php foreach ($c['education']['items'] as $item): ?>
            <li>
              <span class="timeline-period"><?= e($item['period']) ?></span>
              <h3><?= e($item['title']) ?></h3>
              <p class="muted"><?= e($item['subtitle']) ?></p>
            </li>
<?php endforeach; ?>
          </ol>
          <div class="favourite reveal">
            <p class="fav-label"><?= e($c['education']['favourite']['label']) ?> · <strong><?= e($c['education']['favourite']['title']) ?></strong></p>
            <p><?= e($c['education']['favourite']['text']) ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- Courses -->
    <section class="section" id="subjects" aria-labelledby="subjects-title">
      <div class="container">
        <h2 class="section-title glow reveal-title" id="subjects-title"><span class="line"><span class="line-inner"><?= e($c['subjects']['title']) ?></span></span></h2>
        <p class="section-intro muted reveal"><?= e($c['subjects']['intro']) ?></p>
        <ol class="course-list">
<?php foreach ($c['subjects']['items'] as $i => $item): ?>
          <li class="course reveal">
            <span class="course-num" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
            <div>
              <h3><?= e($item['title']) ?></h3>
              <p><?= e($item['text']) ?></p>
            </div>
          </li>
<?php endforeach; ?>
        </ol>
      </div>
    </section>

    <!-- Projects -->
    <section class="section" id="projects" aria-labelledby="projects-title">
      <div class="container">
        <h2 class="section-title glow reveal-title" id="projects-title"><span class="line"><span class="line-inner"><?= e($c['projects']['title']) ?></span></span></h2>
        <div class="projects">
<?php foreach ($c['projects']['items'] as $project): ?>
          <article class="project reveal">
            <header class="project-head">
              <h3 class="project-name"><?= e($project['name']) ?></h3>
              <p class="project-sub"><?= e($project['subtitle']) ?></p>
            </header>
            <div class="project-body">
<?php foreach ($project['paragraphs'] as $p): ?>
              <p><?= e($p) ?></p>
<?php endforeach; ?>
<?php if ($project['role'] !== ''): ?>
              <p class="project-role"><?= e($project['role']) ?></p>
<?php endif; ?>
              <p class="project-tech"><span class="muted"><?= e($c['projects']['tech_label']) ?>:</span> <?= e($project['tech']) ?></p>
              <ul class="project-links">
<?php foreach ($project['links'] as $link): ?>
                <li><a href="<?= e($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($link['label']) ?><span class="visually-hidden"> <?= e($newTab) ?></span> <span aria-hidden="true">↗</span></a></li>
<?php endforeach; ?>
              </ul>
            </div>
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Interests -->
    <section class="section" id="interests" aria-labelledby="interests-title">
      <div class="container">
        <h2 class="section-title glow reveal-title" id="interests-title"><span class="line"><span class="line-inner"><?= e($c['interests']['title']) ?></span></span></h2>
        <ul class="interest-list">
<?php foreach ($c['interests']['items'] as $item): ?>
          <li class="interest reveal" id="interest-<?= e($item['id']) ?>">
            <h3><?= e($item['label']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- Plans -->
    <section class="section" id="plans" aria-labelledby="plans-title">
      <div class="container">
        <h2 class="section-title glow reveal-title" id="plans-title"><span class="line"><span class="line-inner"><?= e($c['plans']['title']) ?></span></span></h2>
        <ul class="plan-grid">
<?php foreach ($c['plans']['items'] as $item): ?>
          <li class="plan reveal">
            <span class="plan-star" aria-hidden="true"></span>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- Contact -->
    <section class="section section-contact" id="contact" aria-labelledby="contact-title">
      <svg class="comet" viewBox="0 0 420 120" aria-hidden="true" focusable="false">
        <defs>
          <linearGradient id="comet-tail" x1="0" y1="0" x2="1" y2="0">
            <stop offset="0%" stop-color="#B8AFFF" stop-opacity="0"/>
            <stop offset="70%" stop-color="#B8AFFF" stop-opacity="0.55"/>
            <stop offset="100%" stop-color="#FFFFFF" stop-opacity="0.95"/>
          </linearGradient>
          <radialGradient id="comet-head">
            <stop offset="0%" stop-color="#FFFFFF"/>
            <stop offset="45%" stop-color="#D8D3FF" stop-opacity="0.7"/>
            <stop offset="100%" stop-color="#A49BFF" stop-opacity="0"/>
          </radialGradient>
        </defs>
        <path d="M6 96 C120 92 220 70 300 48 C330 40 352 34 372 30" fill="none" stroke="url(#comet-tail)" stroke-width="2" stroke-linecap="round"/>
        <path d="M60 104 C160 96 250 76 330 50" fill="none" stroke="url(#comet-tail)" stroke-width="0.8" stroke-opacity="0.6" stroke-linecap="round"/>
        <circle cx="376" cy="29" r="20" fill="url(#comet-head)"/>
        <circle cx="376" cy="29" r="3.2" fill="#FFFFFF"/>
      </svg>
      <div class="container">
      <div class="contact-card">
      <div class="contact-nebula" aria-hidden="true"><span></span><span></span><span></span></div>
      <div class="contact-grid">
        <div>
          <h2 class="section-title glow reveal-title" id="contact-title"><span class="line"><span class="line-inner"><?= e($c['contact']['title']) ?></span></span></h2>
          <p class="contact-lead reveal"><?= e($c['contact']['lead']) ?></p>
          <ul class="contact-links reveal">
<?php foreach ($c['contact']['links'] as $link): ?>
            <li><a class="btn btn-secondary" href="<?= e($link['url']) ?>" target="_blank" rel="noopener noreferrer"><?= e($link['label']) ?><span class="visually-hidden"> <?= e($newTab) ?></span> <span aria-hidden="true">↗</span></a></li>
<?php endforeach; ?>
          </ul>
        </div>

        <form class="glass contact-form reveal" method="post" action="/<?= e($lang) ?>/contact" novalidate
              data-err-name="<?= e($c['contact']['errors']['name']) ?>"
              data-err-email="<?= e($c['contact']['errors']['email']) ?>"
              data-err-message="<?= e($c['contact']['errors']['message']) ?>"
              data-err-summary="<?= e($c['contact']['status']['invalid']) ?>"
              data-name-min="<?= CONTACT_NAME_MIN ?>" data-name-max="<?= CONTACT_NAME_MAX ?>"
              data-email-max="<?= CONTACT_EMAIL_MAX ?>"
              data-message-min="<?= CONTACT_MESSAGE_MIN ?>" data-message-max="<?= CONTACT_MESSAGE_MAX ?>">
          <h3><?= e($c['contact']['form_title']) ?></h3>
          <p class="muted small"><?= e($f['required_hint']) ?></p>

          <div class="form-status <?= $status === 'sent' ? 'is-success' : ($status ? 'is-error' : '') ?>"
               role="<?= $status && $status !== 'sent' ? 'alert' : 'status' ?>" tabindex="-1" data-form-status<?= $status ? ' data-server-status' : '' ?>><?= $status ? e($c['contact']['status'][$status]) : '' ?></div>

          <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
          <div class="hp" aria-hidden="true">
            <label for="website"><?= e($f['honeypot']) ?></label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>

<?php
$fields = [
    ['name', 'text', 'name', CONTACT_NAME_MAX],
    ['email', 'email', 'email', CONTACT_EMAIL_MAX],
];
foreach ($fields as [$field, $type, $autocomplete, $max]):
    $hasError = isset($errors[$field]);
?>
          <div class="field<?= $hasError ? ' has-error' : '' ?>">
            <label for="f-<?= $field ?>"><?= e($f[$field]) ?></label>
            <input id="f-<?= $field ?>" name="<?= $field ?>" type="<?= $type ?>" autocomplete="<?= $autocomplete ?>"
                   required maxlength="<?= $max ?>" <?= $field === 'name' ? 'minlength="' . CONTACT_NAME_MIN . '"' : '' ?>
                   value="<?= e($old[$field] ?? '') ?>"
                   aria-describedby="err-<?= $field ?>"<?= $hasError ? ' aria-invalid="true"' : '' ?>>
            <p class="field-error" id="err-<?= $field ?>"><?= $hasError ? e($c['contact']['errors'][$field]) : '' ?></p>
          </div>
<?php endforeach; ?>
<?php $hasError = isset($errors['message']); ?>
          <div class="field<?= $hasError ? ' has-error' : '' ?>">
            <label for="f-message"><?= e($f['message']) ?></label>
            <textarea id="f-message" name="message" rows="5" required minlength="<?= CONTACT_MESSAGE_MIN ?>" maxlength="<?= CONTACT_MESSAGE_MAX ?>"
                      aria-describedby="err-message"<?= $hasError ? ' aria-invalid="true"' : '' ?>><?= e($old['message'] ?? '') ?></textarea>
            <p class="field-error" id="err-message"><?= $hasError ? e($c['contact']['errors']['message']) : '' ?></p>
          </div>

          <p class="consent small muted"><?= e($f['consent_before']) ?> <a href="<?= e(page_path($lang, 'privacy')) ?>"><?= e($f['consent_link']) ?></a><?= $f['consent_after'] === '.' ? '.' : ' ' . e($f['consent_after']) ?></p>
          <button class="btn btn-primary" type="submit"><span class="btn-star" aria-hidden="true">✦</span><?= e($f['submit']) ?></button>
        </form>
      </div>
      </div>
      </div>
    </section>
