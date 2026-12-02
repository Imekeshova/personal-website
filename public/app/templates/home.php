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
      <div class="container hero-grid">
        <div class="hero-text">
          <p class="hero-greeting reveal"><?= e($c['hero']['greeting']) ?></p>
          <h1 id="hero-title" class="hero-name glow reveal-title">
            <span class="line"><span class="line-inner"><?= e($c['hero']['first_name']) ?></span></span>
            <span class="line"><span class="line-inner"><?= e($c['hero']['last_name']) ?></span></span>
          </h1>
          <p class="hero-role reveal"><span class="pill"><?= e($c['hero']['role']) ?></span></p>
          <p class="hero-lead" data-words><?= e($c['hero']['lead']) ?></p>
          <div class="hero-actions reveal">
            <a class="btn btn-primary" href="#projects"><span class="btn-star" aria-hidden="true">✦</span><?= e($c['hero']['cta_primary']) ?></a>
            <a class="btn btn-secondary" href="#contact"><?= e($c['hero']['cta_secondary']) ?></a>
          </div>
        </div>

        <div class="hero-visual">
          <div class="hero-art" aria-hidden="true">
            <svg class="atom" viewBox="0 0 400 400" focusable="false">
              <defs>
                <radialGradient id="atom-core">
                  <stop offset="0%" stop-color="#FFFFFF"/>
                  <stop offset="12%" stop-color="#F4EEFF" stop-opacity=".95"/>
                  <stop offset="32%" stop-color="#C9B6FF" stop-opacity=".55"/>
                  <stop offset="62%" stop-color="#7B5CFF" stop-opacity=".18"/>
                  <stop offset="100%" stop-color="#5C3CE0" stop-opacity="0"/>
                </radialGradient>
                <radialGradient id="atom-disk" cx="50%" cy="50%" r="50%">
                  <stop offset="0%" stop-color="#9C86FF" stop-opacity=".45"/>
                  <stop offset="55%" stop-color="#5B42C8" stop-opacity=".2"/>
                  <stop offset="100%" stop-color="#2A1A66" stop-opacity="0"/>
                </radialGradient>
                <linearGradient id="atom-ring" x1="0" y1="0" x2="1" y2="0">
                  <stop offset="0%" stop-color="#B9A8FF" stop-opacity=".15"/>
                  <stop offset="35%" stop-color="#E6DDFF" stop-opacity=".9"/>
                  <stop offset="60%" stop-color="#FFFFFF"/>
                  <stop offset="100%" stop-color="#9B86FF" stop-opacity=".25"/>
                </linearGradient>
                <linearGradient id="atom-chroma" x1="0" y1="0" x2="1" y2="1">
                  <stop offset="0%" stop-color="#FF8FB1" stop-opacity="0"/>
                  <stop offset="30%" stop-color="#FFB38A" stop-opacity=".45"/>
                  <stop offset="50%" stop-color="#9BF0C8" stop-opacity=".4"/>
                  <stop offset="70%" stop-color="#8FB8FF" stop-opacity=".45"/>
                  <stop offset="100%" stop-color="#B98FFF" stop-opacity="0"/>
                </linearGradient>
              </defs>

              <!-- swirling disk -->
              <ellipse cx="200" cy="208" rx="196" ry="62" fill="url(#atom-disk)"/>
              <g class="atom-disk" fill="none" stroke="#C9B6FF" stroke-linecap="round">
                <ellipse class="flow-slow" cx="200" cy="206" rx="190" ry="54" stroke-opacity=".22" stroke-width="1.4" stroke-dasharray="90 160"/>
                <ellipse class="flow-slow rev" cx="200" cy="210" rx="168" ry="44" stroke-opacity=".18" stroke-width="1" stroke-dasharray="60 120"/>
                <ellipse class="flow-slow" cx="200" cy="204" rx="140" ry="36" stroke-opacity=".2" stroke-width="1.6" stroke-dasharray="40 110"/>
                <ellipse class="flow-slow rev" cx="200" cy="212" rx="198" ry="66" stroke-opacity=".1" stroke-width="5" stroke-dasharray="120 200"/>
              </g>

              <!-- two crossing rings of light -->
<?php foreach ([-28, 28] as $rot): ?>
              <g transform="rotate(<?= $rot ?> 200 200)" fill="none" stroke-linecap="round">
                <ellipse cx="200" cy="200" rx="150" ry="52" stroke="#9B86FF" stroke-opacity=".10" stroke-width="26"/>
                <ellipse cx="200" cy="200" rx="150" ry="52" stroke="#C9B6FF" stroke-opacity=".16" stroke-width="10"/>
                <ellipse cx="200" cy="200" rx="146" ry="48" stroke="url(#atom-ring)" stroke-opacity=".55" stroke-width="1.6"/>
                <ellipse cx="200" cy="200" rx="152" ry="54" stroke="url(#atom-ring)" stroke-opacity=".8" stroke-width="1.1"/>
                <ellipse cx="200" cy="200" rx="156" ry="57" stroke="url(#atom-ring)" stroke-opacity=".35" stroke-width=".8"/>
                <ellipse class="orbit-rings flow" cx="200" cy="200" rx="150" ry="52" stroke="#FFFFFF" stroke-opacity=".7" stroke-width="3.4" stroke-dasharray="70 360"/>
                <ellipse class="flow-slow" cx="200" cy="200" rx="150" ry="52" stroke="#FFFFFF" stroke-opacity=".35" stroke-width="7" stroke-dasharray="30 400"/>
              </g>
<?php endforeach; ?>
              <ellipse cx="200" cy="200" rx="150" ry="52" transform="rotate(-28 200 200)" fill="none" stroke="url(#atom-chroma)" stroke-width="5" stroke-dasharray="150 800" stroke-dashoffset="-470" opacity=".5"/>

              <!-- bright core with rays and small crackles -->
              <g class="atom-core">
                <circle cx="200" cy="200" r="128" fill="url(#atom-core)" opacity=".85"/>
                <circle cx="200" cy="200" r="64" fill="url(#atom-core)"/>
                <path class="atom-rays" d="M200 136 L202.5 197 L264 200 L202.5 203 L200 264 L197.5 203 L136 200 L197.5 197 Z" fill="#FFFFFF" opacity=".55"/>
                <path class="atom-rays ray-2" d="M200 200 L248 152 M200 200 L152 152 M200 200 L250 246 M200 200 L150 248" stroke="#FFFFFF" stroke-opacity=".5" stroke-width="1.4" stroke-linecap="round"/>
                <path class="crackle" d="M200 200 l14 -9 l7 5 l12 -11 M200 200 l-12 10 l-9 -3 l-10 12 M200 200 l6 15 l-5 9 l8 12 M200 200 l-7 -14 l6 -8 l-4 -14" fill="none" stroke="#E6DDFF" stroke-opacity=".55" stroke-width=".9"/>
                <circle cx="200" cy="200" r="22" fill="#FFFFFF" opacity=".55"/>
                <circle cx="200" cy="200" r="11" fill="#FFFFFF"/>
              </g>

              <!-- debris and specks -->
              <g class="atom-debris" fill="#3A3352">
                <path d="M122 262 l4 -2 l3 3 l-3 4 l-4 -1 z"/>
                <path d="M290 246 l3 -2 l4 2 l-1 4 l-4 1 z"/>
                <path d="M172 292 l5 -1 l2 4 l-4 3 l-3 -2 z"/>
              </g>
              <g fill="#E6DDFF">
                <circle class="speck" cx="96" cy="184" r="1.4"/><circle class="speck s2" cx="312" cy="170" r="1.2"/>
                <circle class="speck s3" cx="250" cy="282" r="1.6"/><circle class="speck" cx="140" cy="236" r="1"/>
                <circle class="speck s2" cx="276" cy="128" r="1.2"/>
              </g>
            </svg>
            <span class="spark spark-1"></span>
            <span class="spark spark-2"></span>
          </div>
          <svg class="note-lines" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" focusable="false">
            <polyline class="reveal-draw" points="17,3.6 22,3.6 24.4,29" pathLength="1"/>
            <polyline class="reveal-draw" points="28,86.6 31,86.6 24.4,71" pathLength="1"/>
            <polyline class="reveal-draw" points="62,89.5 62,84 75.6,71" pathLength="1"/>
          </svg>
          <span class="note-node note-node-1" aria-hidden="true"></span>
          <span class="note-node note-node-2" aria-hidden="true"></span>
          <span class="note-node note-node-3" aria-hidden="true"></span>
          <ul class="notes">
<?php foreach ($c['hero']['notes'] as $i => $note): ?>
            <li class="note note-<?= $i + 1 ?> reveal">
              <span class="note-label"><?= e($note['label']) ?></span>
              <span class="note-text"><?= e($note['text']) ?></span>
            </li>
<?php endforeach; ?>
          </ul>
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
        <span class="sec-num" aria-hidden="true">02</span>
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
          <div class="favourite glass reveal">
            <svg class="fav-orbit" viewBox="0 0 120 120" aria-hidden="true" focusable="false"><ellipse cx="60" cy="60" rx="54" ry="20" transform="rotate(-24 60 60)"/><ellipse cx="60" cy="60" rx="54" ry="20" transform="rotate(30 60 60)"/><circle cx="60" cy="60" r="5"/></svg>
            <p class="fav-label"><?= e($c['education']['favourite']['label']) ?> · <strong><?= e($c['education']['favourite']['title']) ?></strong></p>
            <p><?= e($c['education']['favourite']['text']) ?></p>
          </div>
        </div>
      </div>
    </section>

    <!-- Courses -->
    <section class="section" id="subjects" aria-labelledby="subjects-title">
      <div class="container">
        <span class="sec-num" aria-hidden="true">03</span>
        <svg class="constellation" viewBox="0 0 320 130" aria-hidden="true" focusable="false">
          <polyline class="reveal-draw" pathLength="1" points="14,96 78,58 142,74 206,28 268,46 306,104" fill="none"/>
          <circle cx="14" cy="96" r="2.2"/><circle cx="78" cy="58" r="3"/><circle cx="142" cy="74" r="2.2"/>
          <circle class="c-bright" cx="206" cy="28" r="4"/><circle cx="268" cy="46" r="2.6"/><circle cx="306" cy="104" r="2.2"/>
        </svg>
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
        <span class="sec-num" aria-hidden="true">04</span>
        <h2 class="section-title glow reveal-title" id="projects-title"><span class="line"><span class="line-inner"><?= e($c['projects']['title']) ?></span></span></h2>
        <div class="projects">
<?php foreach ($c['projects']['items'] as $pi => $project): ?>
          <article class="project reveal">
            <header class="project-head">
              <span class="planet planet-<?= $pi + 1 ?>" aria-hidden="true"><span></span></span>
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
        <span class="sec-num" aria-hidden="true">05</span>
        <h2 class="section-title glow reveal-title" id="interests-title"><span class="line"><span class="line-inner"><?= e($c['interests']['title']) ?></span></span></h2>
        <ul class="interest-list">
<?php foreach ($c['interests']['items'] as $item): ?>
          <li class="interest reveal" id="interest-<?= e($item['id']) ?>">
            <span class="int-star" aria-hidden="true"></span>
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
        <span class="sec-num" aria-hidden="true">06</span>
        <h2 class="section-title glow reveal-title" id="plans-title"><span class="line"><span class="line-inner"><?= e($c['plans']['title']) ?></span></span></h2>
        <div class="plan-wrap">
        <svg class="plan-comet" viewBox="0 0 1000 60" preserveAspectRatio="none" aria-hidden="true" focusable="false">
          <defs>
            <linearGradient id="plan-tail" x1="0" y1="0" x2="1" y2="0">
              <stop offset="0%" stop-color="#B9A8FF" stop-opacity="0"/>
              <stop offset="80%" stop-color="#C9B8FF" stop-opacity=".6"/>
              <stop offset="100%" stop-color="#FFFFFF" stop-opacity=".95"/>
            </linearGradient>
          </defs>
          <path class="reveal-draw" pathLength="1" d="M 26 30 Q 276 46 528 30" fill="none" stroke="url(#plan-tail)" stroke-width="2" stroke-linecap="round"/>
        </svg>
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
          <span class="sec-num" aria-hidden="true">07</span>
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
