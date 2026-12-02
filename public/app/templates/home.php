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
      <div class="container hero-grid">
        <div class="hero-text">
          <p class="hero-greeting reveal"><?= e($c['hero']['greeting']) ?></p>
          <h1 id="hero-title" class="glow-text reveal">
            <span class="name-line"><?= e($c['hero']['first_name']) ?></span>
            <span class="name-line"><?= e($c['hero']['last_name']) ?></span>
          </h1>
          <p class="hero-role reveal"><span class="pill"><?= e($c['hero']['role']) ?></span></p>
          <p class="hero-lead reveal"><?= e($c['hero']['lead']) ?></p>
          <div class="hero-actions reveal">
            <a class="btn btn-primary" href="#projects"><?= e($c['hero']['cta_primary']) ?></a>
            <a class="btn btn-secondary" href="#contact"><?= e($c['hero']['cta_secondary']) ?></a>
          </div>
        </div>

        <div class="hero-art" aria-hidden="true">
          <svg class="orbit" viewBox="0 0 400 400" focusable="false">
            <defs>
              <radialGradient id="orbit-core" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity=".9"/>
                <stop offset="14%" stop-color="#D9CCFF" stop-opacity=".5"/>
                <stop offset="45%" stop-color="#7B5CFF" stop-opacity=".18"/>
                <stop offset="100%" stop-color="#7B5CFF" stop-opacity="0"/>
              </radialGradient>
              <linearGradient id="orbit-ring" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity=".95"/>
                <stop offset="50%" stop-color="#B9A8FF" stop-opacity=".6"/>
                <stop offset="100%" stop-color="#7B5CFF" stop-opacity=".1"/>
              </linearGradient>
              <filter id="orbit-blur" x="-50%" y="-50%" width="200%" height="200%">
                <feGaussianBlur stdDeviation="5"/>
              </filter>
            </defs>
            <circle cx="200" cy="200" r="170" fill="url(#orbit-core)"/>
            <g class="orbit-rings" fill="none" stroke="url(#orbit-ring)" stroke-width="1.6">
              <ellipse cx="200" cy="200" rx="150" ry="138" transform="rotate(-18 200 200)"/>
              <ellipse cx="200" cy="200" rx="158" ry="118" transform="rotate(34 200 200)"/>
              <ellipse cx="200" cy="200" rx="126" ry="152" transform="rotate(-64 200 200)" stroke-opacity=".55"/>
            </g>
            <g class="orbit-dots">
              <circle cx="333" cy="126" r="9" fill="#D9CCFF" filter="url(#orbit-blur)"/><circle cx="333" cy="126" r="3.2" fill="#FFFFFF"/>
              <circle cx="86" cy="296" r="8" fill="#D9CCFF" filter="url(#orbit-blur)"/><circle cx="86" cy="296" r="2.6" fill="#FFFFFF"/>
              <circle cx="250" cy="347" r="2" fill="#FFFFFF"/>
            </g>
            <g class="orbit-star">
              <path d="M200 70 C204 182 216 196 330 200 C216 204 204 218 200 330 C196 218 184 204 70 200 C184 196 196 182 200 70 Z" fill="#D9CCFF" opacity=".6" filter="url(#orbit-blur)"/>
              <path d="M200 84 C203 184 214 197 316 200 C214 203 203 214 200 316 C197 214 186 203 84 200 C186 197 197 186 200 84 Z" fill="#FFFFFF"/>
              <circle cx="200" cy="200" r="7" fill="#FFFFFF"/>
            </g>
          </svg>
          <span class="spark spark-1"></span>
          <span class="spark spark-2"></span>
          <span class="spark spark-3"></span>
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
        <h2 class="section-title glow-text reveal" id="education-title"><?= e($c['education']['title']) ?></h2>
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
          <blockquote class="favourite reveal">
            <p class="fav-label"><?= e($c['education']['favourite']['label']) ?> · <strong><?= e($c['education']['favourite']['title']) ?></strong></p>
            <p><?= e($c['education']['favourite']['text']) ?></p>
          </blockquote>
        </div>
      </div>
    </section>

    <!-- Courses -->
    <section class="section" id="subjects" aria-labelledby="subjects-title">
      <div class="container">
        <h2 class="section-title glow-text reveal" id="subjects-title"><?= e($c['subjects']['title']) ?></h2>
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
        <h2 class="section-title glow-text reveal" id="projects-title"><?= e($c['projects']['title']) ?></h2>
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
        <h2 class="section-title glow-text reveal" id="interests-title"><?= e($c['interests']['title']) ?></h2>
        <div class="tabs reveal" data-tabs>
          <div class="tab-list" role="tablist" aria-label="<?= e($c['interests']['tabs_label']) ?>" hidden>
<?php foreach ($c['interests']['items'] as $i => $item): ?>
            <button class="tab" type="button" role="tab" id="tab-<?= e($item['id']) ?>"
                    aria-controls="panel-<?= e($item['id']) ?>"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                    tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= e($item['label']) ?></button>
<?php endforeach; ?>
          </div>
<?php foreach ($c['interests']['items'] as $item): ?>
          <div class="tab-panel" id="panel-<?= e($item['id']) ?>" role="tabpanel" aria-labelledby="tab-<?= e($item['id']) ?>" tabindex="0">
            <h3 class="tab-panel-title"><?= e($item['label']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- Plans -->
    <section class="section" id="plans" aria-labelledby="plans-title">
      <div class="container">
        <h2 class="section-title glow-text reveal" id="plans-title"><?= e($c['plans']['title']) ?></h2>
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
      <div class="container contact-grid">
        <div>
          <h2 class="section-title glow-text reveal" id="contact-title"><?= e($c['contact']['title']) ?></h2>
          <p class="contact-lead reveal"><?= e($c['contact']['lead']) ?></p>
          <p><a class="btn btn-secondary btn-github" href="https://github.com/Imekeshova" target="_blank" rel="noopener noreferrer">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2.2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.18-3.37-1.18-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.04 1.53 1.04.9 1.53 2.35 1.09 2.92.83.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.95 0-1.09.39-1.98 1.03-2.68-.1-.26-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.5 9.5 0 0 1 5 0c1.91-1.3 2.75-1.02 2.75-1.02.55 1.38.2 2.39.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.85-2.34 4.7-4.57 4.94.36.31.68.92.68 1.86v2.75c0 .27.18.58.69.48A10 10 0 0 0 12 2.2Z"/></svg>
            <?= e($c['contact']['github_label']) ?><span class="visually-hidden"> <?= e($newTab) ?></span>
          </a></p>
        </div>

        <form class="glass contact-form reveal" method="post" action="/<?= e($lang) ?>/contact" novalidate
              data-err-name="<?= e($c['contact']['errors']['name']) ?>"
              data-err-email="<?= e($c['contact']['errors']['email']) ?>"
              data-err-message="<?= e($c['contact']['errors']['message']) ?>"
              data-err-summary="<?= e($c['contact']['status']['invalid']) ?>">
          <h3><?= e($c['contact']['form_title']) ?></h3>
          <p class="muted small"><?= e($f['required_hint']) ?></p>

          <div class="form-status <?= $status === 'sent' ? 'is-success' : ($status ? 'is-error' : '') ?>"
               role="<?= $status && $status !== 'sent' ? 'alert' : 'status' ?>" aria-live="polite" data-form-status><?= $status ? e($c['contact']['status'][$status]) : '' ?></div>

          <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
          <div class="hp" aria-hidden="true">
            <label for="website"><?= e($f['honeypot']) ?></label>
            <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
          </div>

<?php
$fields = [
    ['name', 'text', 'name', 80],
    ['email', 'email', 'email', 254],
];
foreach ($fields as [$field, $type, $autocomplete, $max]):
    $hasError = isset($errors[$field]);
?>
          <div class="field<?= $hasError ? ' has-error' : '' ?>">
            <label for="f-<?= $field ?>"><?= e($f[$field]) ?></label>
            <input id="f-<?= $field ?>" name="<?= $field ?>" type="<?= $type ?>" autocomplete="<?= $autocomplete ?>"
                   required maxlength="<?= $max ?>" <?= $field === 'name' ? 'minlength="2"' : '' ?>
                   value="<?= e($old[$field] ?? '') ?>"
                   aria-describedby="err-<?= $field ?>"<?= $hasError ? ' aria-invalid="true"' : '' ?>>
            <p class="field-error" id="err-<?= $field ?>"><?= $hasError ? e($c['contact']['errors'][$field]) : '' ?></p>
          </div>
<?php endforeach; ?>
<?php $hasError = isset($errors['message']); ?>
          <div class="field<?= $hasError ? ' has-error' : '' ?>">
            <label for="f-message"><?= e($f['message']) ?></label>
            <textarea id="f-message" name="message" rows="5" required minlength="10" maxlength="2000"
                      aria-describedby="err-message"<?= $hasError ? ' aria-invalid="true"' : '' ?>><?= e($old['message'] ?? '') ?></textarea>
            <p class="field-error" id="err-message"><?= $hasError ? e($c['contact']['errors']['message']) : '' ?></p>
          </div>

          <p class="consent small muted"><?= e($f['consent_before']) ?> <a href="<?= e(page_path($lang, 'privacy')) ?>"><?= e($f['consent_link']) ?></a><?= $f['consent_after'] === '.' ? '.' : ' ' . e($f['consent_after']) ?></p>
          <button class="btn btn-primary" type="submit"><?= e($f['submit']) ?></button>
        </form>
      </div>
    </section>
