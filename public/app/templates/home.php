<?php
/** @var array $c @var string $lang @var array $flash @var string $csrf */
$nav    = array_column($c['nav'], 'label', 'id');
$num    = array_flip(array_column($c['nav'], 'id'));
$label  = fn(string $id) => sprintf('%02d', $num[$id] + 1) . ' · ' . $nav[$id];
$status = $flash['status'] ?? null;
$errors = $flash['errors'] ?? [];
$old    = $flash['old'] ?? [];
$f      = $c['contact']['form'];
$newTab = $c['ui']['new_tab'];
?>
    <!-- 01 About / hero -->
    <section class="hero section" id="about" aria-labelledby="hero-title">
      <div class="hero-glow" aria-hidden="true"></div>
      <div class="container hero-grid">
        <div class="hero-text">
          <p class="kicker"><?= e($label('about')) ?></p>
          <h1 id="hero-title">
            <span class="hero-greeting"><?= e($c['hero']['greeting']) ?></span>
            <span class="accent"><?= e($c['hero']['first_name']) ?></span>
            <?= e($c['hero']['last_name']) ?>
          </h1>
          <p class="hero-role"><?= e($c['hero']['role']) ?></p>
          <p class="hero-lead"><?= e($c['hero']['lead']) ?></p>
          <div class="hero-actions">
            <a class="btn btn-primary" href="#projects"><?= e($c['hero']['cta_primary']) ?></a>
            <a class="btn btn-secondary" href="#contact"><?= e($c['hero']['cta_secondary']) ?></a>
          </div>
        </div>

        <div class="hero-art" aria-hidden="true">
          <svg class="orbit" viewBox="0 0 400 400" focusable="false">
            <defs>
              <radialGradient id="orbit-core" cx="50%" cy="50%" r="50%">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.95"/>
                <stop offset="18%" stop-color="#D8D3FF" stop-opacity="0.55"/>
                <stop offset="55%" stop-color="#A49BFF" stop-opacity="0.16"/>
                <stop offset="100%" stop-color="#A49BFF" stop-opacity="0"/>
              </radialGradient>
              <linearGradient id="orbit-ring" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.9"/>
                <stop offset="45%" stop-color="#B8AFFF" stop-opacity="0.55"/>
                <stop offset="100%" stop-color="#B8AFFF" stop-opacity="0.08"/>
              </linearGradient>
              <filter id="orbit-blur" x="-50%" y="-50%" width="200%" height="200%">
                <feGaussianBlur stdDeviation="4"/>
              </filter>
            </defs>
            <circle cx="200" cy="200" r="150" fill="url(#orbit-core)"/>
            <g class="orbit-rings" fill="none" stroke="url(#orbit-ring)" stroke-width="1.4">
              <ellipse cx="200" cy="200" rx="150" ry="132" transform="rotate(-18 200 200)"/>
              <ellipse cx="200" cy="200" rx="160" ry="112" transform="rotate(32 200 200)"/>
              <ellipse cx="200" cy="200" rx="122" ry="150" transform="rotate(-62 200 200)" stroke-opacity="0.6"/>
            </g>
            <g class="orbit-dots" fill="#FFFFFF">
              <circle cx="331" cy="128" r="3"/><circle cx="331" cy="128" r="7" filter="url(#orbit-blur)" fill="#D8D3FF"/>
              <circle cx="88" cy="296" r="2.4"/><circle cx="88" cy="296" r="6" filter="url(#orbit-blur)" fill="#D8D3FF"/>
              <circle cx="248" cy="346" r="1.8"/>
            </g>
            <g class="orbit-star">
              <path d="M200 112 C204 178 222 196 288 200 C222 204 204 222 200 288 C196 222 178 204 112 200 C178 196 196 178 200 112 Z"
                    fill="#D8D3FF" opacity="0.55" filter="url(#orbit-blur)"/>
              <path d="M200 122 C203 182 218 197 278 200 C218 203 203 218 200 278 C197 218 182 203 122 200 C182 197 197 182 200 122 Z"
                    fill="#FFFFFF"/>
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

    <!-- 02 Education -->
    <section class="section" id="education" aria-labelledby="education-title">
      <div class="container">
        <p class="kicker"><?= e($label('education')) ?></p>
        <h2 class="section-title" id="education-title"><?= e($c['education']['title']) ?></h2>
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
          <article class="card card-feature reveal">
            <p class="card-label"><?= e($c['education']['favourite']['label']) ?></p>
            <h3><?= e($c['education']['favourite']['title']) ?></h3>
            <p><?= e($c['education']['favourite']['text']) ?></p>
          </article>
        </div>
      </div>
    </section>

    <!-- 03 Courses -->
    <section class="section" id="subjects" aria-labelledby="subjects-title">
      <div class="container">
        <p class="kicker"><?= e($label('subjects')) ?></p>
        <h2 class="section-title" id="subjects-title"><?= e($c['subjects']['title']) ?></h2>
        <p class="section-intro muted"><?= e($c['subjects']['intro']) ?></p>
        <ul class="card-grid">
<?php foreach ($c['subjects']['items'] as $i => $item): ?>
          <li class="card reveal">
            <span class="card-index" aria-hidden="true"><?= sprintf('%02d', $i + 1) ?></span>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- 04 Projects -->
    <section class="section" id="projects" aria-labelledby="projects-title">
      <div class="container">
        <p class="kicker"><?= e($label('projects')) ?></p>
        <h2 class="section-title" id="projects-title"><?= e($c['projects']['title']) ?></h2>
        <div class="projects">
<?php foreach ($c['projects']['items'] as $project): ?>
          <article class="card project reveal">
            <header class="project-head">
              <h3><?= e($project['name']) ?></h3>
              <p class="project-sub"><?= e($project['subtitle']) ?></p>
            </header>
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
          </article>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 05 Interests -->
    <section class="section" id="interests" aria-labelledby="interests-title">
      <div class="container">
        <div class="title-row">
          <div>
            <p class="kicker"><?= e($label('interests')) ?></p>
            <h2 class="section-title" id="interests-title"><?= e($c['interests']['title']) ?></h2>
          </div>
          <svg class="butterfly" viewBox="0 0 120 100" aria-hidden="true" focusable="false">
            <defs>
              <linearGradient id="wing" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="#FFFFFF" stop-opacity="0.9"/>
                <stop offset="40%" stop-color="#C9C1FF" stop-opacity="0.65"/>
                <stop offset="100%" stop-color="#8E84E8" stop-opacity="0.35"/>
              </linearGradient>
            </defs>
            <g class="wing wing-left">
              <path d="M58 46 C48 18 22 4 10 14 C0 24 10 44 30 50 C40 53 50 51 58 48 Z" fill="url(#wing)" stroke="#FFFFFF" stroke-opacity="0.7" stroke-width="0.8"/>
              <path d="M58 52 C42 54 24 62 22 76 C21 88 36 90 46 78 C52 70 56 62 58 54 Z" fill="url(#wing)" stroke="#FFFFFF" stroke-opacity="0.6" stroke-width="0.8"/>
              <path d="M56 47 C44 34 30 22 16 16 M56 50 C42 46 26 44 14 36 M57 54 C46 62 36 70 30 80" fill="none" stroke="#FFFFFF" stroke-opacity="0.45" stroke-width="0.6"/>
            </g>
            <g class="wing wing-right">
              <path d="M62 46 C72 18 98 4 110 14 C120 24 110 44 90 50 C80 53 70 51 62 48 Z" fill="url(#wing)" stroke="#FFFFFF" stroke-opacity="0.7" stroke-width="0.8"/>
              <path d="M62 52 C78 54 96 62 98 76 C99 88 84 90 74 78 C68 70 64 62 62 54 Z" fill="url(#wing)" stroke="#FFFFFF" stroke-opacity="0.6" stroke-width="0.8"/>
              <path d="M64 47 C76 34 90 22 104 16 M64 50 C78 46 94 44 106 36 M63 54 C74 62 84 70 90 80" fill="none" stroke="#FFFFFF" stroke-opacity="0.45" stroke-width="0.6"/>
            </g>
            <ellipse cx="60" cy="52" rx="2.2" ry="13" fill="#FFFFFF" fill-opacity="0.9"/>
            <path d="M59 40 C56 30 52 26 47 24 M61 40 C64 30 68 26 73 24" fill="none" stroke="#FFFFFF" stroke-opacity="0.8" stroke-width="0.8" stroke-linecap="round"/>
          </svg>
        </div>

        <div class="tabs" data-tabs>
          <div class="tab-list" role="tablist" aria-label="<?= e($c['interests']['tabs_label']) ?>" hidden>
<?php foreach ($c['interests']['items'] as $i => $item): ?>
            <button class="tab" type="button" role="tab" id="tab-<?= e($item['id']) ?>"
                    aria-controls="panel-<?= e($item['id']) ?>"
                    aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                    tabindex="<?= $i === 0 ? '0' : '-1' ?>"><?= e($item['label']) ?></button>
<?php endforeach; ?>
          </div>
<?php foreach ($c['interests']['items'] as $item): ?>
          <div class="tab-panel card" id="panel-<?= e($item['id']) ?>" role="tabpanel" aria-labelledby="tab-<?= e($item['id']) ?>" tabindex="0">
            <h3 class="tab-panel-title"><?= e($item['label']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </div>
<?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 06 Plans -->
    <section class="section" id="plans" aria-labelledby="plans-title">
      <div class="container">
        <p class="kicker"><?= e($label('plans')) ?></p>
        <h2 class="section-title" id="plans-title"><?= e($c['plans']['title']) ?></h2>
        <ul class="plan-grid">
<?php foreach ($c['plans']['items'] as $item): ?>
          <li class="card plan reveal">
            <span class="plan-star" aria-hidden="true"></span>
            <h3><?= e($item['title']) ?></h3>
            <p><?= e($item['text']) ?></p>
          </li>
<?php endforeach; ?>
        </ul>
      </div>
    </section>

    <!-- 07 Contact -->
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
          <p class="kicker"><?= e($label('contact')) ?></p>
          <h2 class="section-title" id="contact-title"><?= e($c['contact']['title']) ?></h2>
          <p class="contact-lead"><?= e($c['contact']['lead']) ?></p>
          <p><a class="btn btn-secondary btn-github" href="https://github.com/Imekeshova" target="_blank" rel="noopener noreferrer">
            <svg class="icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path fill="currentColor" d="M12 2.2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.18-3.37-1.18-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.04 1.53 1.04.9 1.53 2.35 1.09 2.92.83.09-.65.35-1.09.64-1.34-2.22-.25-4.56-1.11-4.56-4.95 0-1.09.39-1.98 1.03-2.68-.1-.26-.45-1.27.1-2.65 0 0 .84-.27 2.75 1.02a9.5 9.5 0 0 1 5 0c1.91-1.3 2.75-1.02 2.75-1.02.55 1.38.2 2.39.1 2.65.64.7 1.03 1.59 1.03 2.68 0 3.85-2.34 4.7-4.57 4.94.36.31.68.92.68 1.86v2.75c0 .27.18.58.69.48A10 10 0 0 0 12 2.2Z"/></svg>
            <?= e($c['contact']['github_label']) ?><span class="visually-hidden"> <?= e($newTab) ?></span>
          </a></p>
        </div>

        <form class="card contact-form" method="post" action="/<?= e($lang) ?>/contact" novalidate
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
