/*
 * Personal website — progressive enhancement.
 * The page works without this file. It adds: theme toggle (kept across pages), mobile menu,
 * language links that keep the section, active section in the rail, form validation,
 * staggered text reveal, mouse parallax and a sparkle cursor.
 * Animation rule: only transform/opacity change per frame, so the browser composites on the GPU.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  root.classList.add('js');
  root.classList.add('js-ready'); // reveal animations only once this script really runs

  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var currentSection = null; // id of the section on screen right now (D-08)
  var finePointer = window.matchMedia && window.matchMedia('(pointer: fine)').matches;

  function storageSet(key, value) {
    try { window.localStorage.setItem(key, value); } catch (e) { /* blocked: the URL carries it */ }
  }

  /* ---------- Theme toggle ---------- */
  function initTheme() {
    var btn = document.querySelector('.theme-toggle');
    if (!btn) return;
    var meta = document.querySelector('meta[name="theme-color"]');

    function apply(theme) {
      root.setAttribute('data-theme', theme);
      btn.setAttribute('aria-label', theme === 'dark' ? btn.dataset.labelLight : btn.dataset.labelDark);
      if (meta) meta.setAttribute('content', theme === 'dark' ? '#020104' : '#F4F1FB');
    }
    apply(root.getAttribute('data-theme') === 'light' ? 'light' : 'dark');
    btn.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      apply(next);
      storageSet('theme', next);
    });
  }

  /* ---------- Internal links keep the theme (D-06) and language links keep the section ---------- */
  function initLinks() {
    document.addEventListener('click', function (e) {
      var a = e.target.closest && e.target.closest('a[href]');
      if (!a || a.target === '_blank') return;
      var href = a.getAttribute('href');
      if (!href || href.charAt(0) === '#' || /^(mailto:|tel:|https?:)/i.test(href)) return;
      var url;
      try { url = new URL(href, window.location.href); } catch (err) { return; }
      if (url.origin !== window.location.origin) return;
      // D-08: keep the section that is on screen now — not a stale #hash from an earlier click
      if (a.hasAttribute('data-lang-link') && !url.hash) {
        url.hash = currentSection && currentSection !== 'about' ? '#' + currentSection : '';
      }
      if (root.getAttribute('data-theme') === 'light') url.searchParams.set('theme', 'light');
      else if (url.searchParams.get('theme') === 'light') url.searchParams.set('theme', 'dark');
      a.setAttribute('href', url.pathname + url.search + url.hash);

      // Fly through the portal before a language change (gate buttons and the corner switcher)
      var plain = e.button === 0 && !e.metaKey && !e.ctrlKey && !e.shiftKey && !e.altKey;
      if (plain && !reduceMotion && (a.hasAttribute('data-warp') || a.hasAttribute('data-lang-link'))) {
        e.preventDefault();
        try { sessionStorage.setItem('arrive', '1'); } catch (err) { /* arrival animation is optional */ }
        root.classList.add('warping');
        var target = a.href;
        setTimeout(function () { window.location.href = target; }, 720);
      }
    });
    // Coming back with the browser's back button restores the page from cache: undo the warp
    window.addEventListener('pageshow', function (ev) { if (ev.persisted) root.classList.remove('warping', 'arrive'); });
  }

  /* ---------- Mobile menu ---------- */
  function initMenu() {
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');
    if (!toggle || !nav) return;

    var behind = document.querySelectorAll('main, .site-header, .site-footer');
    function setOpen(open) {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.classList.toggle('menu-open', open);
      behind.forEach(function (el) { if (open) el.setAttribute('inert', ''); else el.removeAttribute('inert'); });
      if (open) { var first = nav.querySelector('a'); if (first) first.focus(); }
    }
    // keep Tab inside the open menu: links + the toggle button
    document.addEventListener('keydown', function (e) {
      if (e.key !== 'Tab' || toggle.getAttribute('aria-expanded') !== 'true') return;
      var items = Array.prototype.slice.call(nav.querySelectorAll('a')).concat(toggle);
      var i = items.indexOf(document.activeElement);
      var next = e.shiftKey ? (i <= 0 ? items.length - 1 : i - 1) : (i === items.length - 1 ? 0 : i + 1);
      e.preventDefault();
      items[next].focus();
    });
    toggle.addEventListener('click', function () {
      setOpen(toggle.getAttribute('aria-expanded') !== 'true');
    });
    nav.addEventListener('click', function (e) {
      if (e.target.closest('a')) setOpen(false);
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
        setOpen(false);
        toggle.focus();
      }
    });
  }

  /* ---------- Active section in the navigation rail ---------- */
  function initActiveNav() {
    var links = document.querySelectorAll('.site-nav a[data-section]');
    if (!links.length || !('IntersectionObserver' in window)) return;
    var map = {};
    links.forEach(function (a) { map[a.dataset.section] = a; });
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        links.forEach(function (a) { a.classList.remove('is-active'); a.removeAttribute('aria-current'); });
        currentSection = entry.target.id;
        var link = map[entry.target.id];
        if (link) { link.classList.add('is-active'); link.setAttribute('aria-current', 'location'); }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(map).forEach(function (id) {
      var section = document.getElementById(id);
      if (section) observer.observe(section);
    });
  }

  /* ---------- Contact form validation (same rules as app/contact.php) ---------- */
  function initForm() {
    var form = document.querySelector('.contact-form');
    if (!form) return;
    var status = form.querySelector('[data-form-status]');
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    // Limits come from the PHP constants via data-* (R-6); Array.from counts code points like mb_strlen.
    var lim = function (k) { return parseInt(form.getAttribute('data-' + k), 10); };
    var len = function (v) { return Array.from(v).length; };
    var rules = {
      name: function (v) { v = v.trim().replace(/\s+/g, ' '); return len(v) >= lim('name-min') && len(v) <= lim('name-max'); },
      email: function (v) { v = v.trim(); return len(v) <= lim('email-max') && emailRe.test(v); }, // server (FILTER_VALIDATE_EMAIL) stays authoritative
      message: function (v) { v = v.trim(); return len(v) >= lim('message-min') && len(v) <= lim('message-max'); }
    };

    function setError(name, invalid) {
      var input = form.elements[name];
      var box = document.getElementById('err-' + name);
      input.closest('.field').classList.toggle('has-error', invalid);
      if (invalid) input.setAttribute('aria-invalid', 'true'); else input.removeAttribute('aria-invalid');
      box.textContent = invalid ? form.getAttribute('data-err-' + name) : '';
    }

    // Errors appear only after the first submit attempt. Showing them on blur moved the
    // submit button while it was being clicked, so the click was lost (defect D-01).
    var attempted = false;

    Object.keys(rules).forEach(function (name) {
      var input = form.elements[name];
      input.addEventListener('blur', function () {
        if (attempted) setError(name, !rules[name](input.value));
      });
      input.addEventListener('input', function () {
        if (input.getAttribute('aria-invalid') === 'true' && rules[name](input.value)) setError(name, false);
      });
    });

    if (status.hasAttribute('data-server-status')) {
      var bad = form.querySelector('[aria-invalid="true"]');
      attempted = true;
      setTimeout(function () { (bad || status).focus({ preventScroll: false }); }, 400);
    }

    form.addEventListener('submit', function (e) {
      attempted = true;
      var firstInvalid = null;
      Object.keys(rules).forEach(function (name) {
        var invalid = !rules[name](form.elements[name].value);
        setError(name, invalid);
        if (invalid && !firstInvalid) firstInvalid = form.elements[name];
      });
      if (firstInvalid) {
        e.preventDefault();
        status.className = 'form-status is-error';
        status.setAttribute('role', 'alert');
        status.textContent = form.getAttribute('data-err-summary');
        firstInvalid.focus();
      } else {
        form.querySelector('[type="submit"]').disabled = true; // prevent double submission
      }
    });
  }

  /* ---------- Staggered reveal: titles slide out of a mask, text fades in from blur ---------- */
  function initReveal() {
    // split [data-words] paragraphs into word spans (text stays readable for screen readers)
    document.querySelectorAll('[data-words]').forEach(function (p) {
      var words = p.textContent.trim().split(/\s+/);
      p.textContent = '';
      words.forEach(function (word, i) {
        var span = document.createElement('span');
        span.className = 'w';
        span.textContent = word;
        span.style.setProperty('--wd', (0.25 + i * 0.03).toFixed(2) + 's');
        p.appendChild(span);
        if (i < words.length - 1) p.appendChild(document.createTextNode(' '));
      });
    });
    var items = Array.prototype.slice.call(document.querySelectorAll('.reveal, .reveal-title, .reveal-draw, [data-words]'));
    if (reduceMotion || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    // delay grows with the order inside each section, so a section unfolds top to bottom
    var counters = new Map();
    items.forEach(function (el) {
      var group = el.closest('section') || document.body;
      var n = counters.get(group) || 0;
      counters.set(group, n + 1);
      el.style.setProperty('--d', Math.min(n * 0.09, 0.6).toFixed(2) + 's');
    });
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -10% 0px' });
    items.forEach(function (el) { observer.observe(el); });
  }

  /* ---------- Outlined name: a soft light follows the pointer and fills the letters ---------- */
  function initGlowName() {
    var names = document.querySelectorAll('[data-glow-name]');
    if (!names.length) return;
    var fills = [];
    names.forEach(function (n) { fills = fills.concat(Array.prototype.slice.call(n.querySelectorAll('.nm-fill'))); });
    var pos = { x: -999, y: -999 }, goal = { x: -999, y: -999 }, running = false, lastMove = 0, visible = true;
    var stage = names[0];

    function paint() {
      fills.forEach(function (f) {
        var r = f.getBoundingClientRect();
        f.style.setProperty('--lx', (pos.x - r.left).toFixed(1) + 'px');
        f.style.setProperty('--ly', (pos.y - r.top).toFixed(1) + 'px');
      });
    }
    function step(now) {
      if (!visible) { running = false; return; }
      if (now - lastMove > 2200 || !finePointer) {
        // idle / touch: the light wanders slowly along the name on its own
        var r = stage.getBoundingClientRect(), t = now / 1000;
        goal.x = r.left + r.width * (0.5 + 0.42 * Math.sin(t * 0.45));
        goal.y = r.top + r.height * (0.5 + 0.32 * Math.sin(t * 0.83 + 1));
      }
      if (pos.x < -900) { pos.x = goal.x; pos.y = goal.y; }
      pos.x += (goal.x - pos.x) * 0.08;
      pos.y += (goal.y - pos.y) * 0.08;
      paint();
      requestAnimationFrame(step);
    }
    function kick() { if (!running && visible) { running = true; requestAnimationFrame(step); } }

    if (reduceMotion) {           // a still, centred glow instead of motion
      var r0 = stage.getBoundingClientRect();
      pos.x = r0.left + r0.width / 2; pos.y = r0.top + r0.height / 2; paint();
      return;
    }
    window.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      goal.x = e.clientX; goal.y = e.clientY; lastMove = performance.now(); kick();
    }, { passive: true });
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0].isIntersecting; if (visible) kick();
      }).observe(stage);
    }
    kick();
  }

  /* ---------- Mouse parallax: blobs and the hero star follow the pointer softly ---------- */
  function initParallax() {
    if (reduceMotion || !finePointer) return;
    var blobs = document.querySelector('.blobs');
    var cur = { x: 0, y: 0 }, goal = { x: 0, y: 0 }, running = false;

    function step() {
      cur.x += (goal.x - cur.x) * 0.05;
      cur.y += (goal.y - cur.y) * 0.05;
      if (blobs) blobs.style.transform = 'translate3d(' + (cur.x * -30).toFixed(2) + 'px,' + (cur.y * -24).toFixed(2) + 'px,0)';
      if (Math.abs(goal.x - cur.x) > 0.0008 || Math.abs(goal.y - cur.y) > 0.0008) {
        requestAnimationFrame(step);
      } else {
        running = false;
      }
    }
    function kick() { if (!running) { running = true; requestAnimationFrame(step); } }
    window.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      goal.x = (e.clientX / window.innerWidth) * 2 - 1;
      goal.y = (e.clientY / window.innerHeight) * 2 - 1;
      kick();
    }, { passive: true });
    document.addEventListener('mouseleave', function () { goal.x = 0; goal.y = 0; kick(); });
  }

  /* ---------- Sparkle cursor + soft light under the mouse ---------- */
  function initSparkles() {
    if (reduceMotion) return;
    var layer = document.createElement('div');
    layer.className = 'sparkle-layer';
    layer.setAttribute('aria-hidden', 'true');
    document.body.appendChild(layer);

    var glow = document.querySelector('.cursor-glow');
    var MAX = 14;
    var alive = 0;
    var last = { x: -100, y: -100, t: 0 };
    var target = null, frame = 0;

    function spawn(x, y, big) {
      if (alive >= MAX && !big) return;
      var s = document.createElement('span');
      var dot = !big && Math.random() < 0.35;
      var size = big ? 12 : (dot ? 3 + Math.random() * 2 : 5 + Math.random() * 5);
      var angle = Math.random() * Math.PI * 2;
      var dist = big ? 0 : 10 + Math.random() * 22;
      s.className = 'sparkle' + (big ? ' is-big' : '') + (dot ? ' is-dot' : '');
      s.style.setProperty('--size', size.toFixed(1) + 'px');
      s.style.setProperty('--x', x + 'px');
      s.style.setProperty('--y', y + 'px');
      s.style.setProperty('--dx', (Math.cos(angle) * dist).toFixed(1) + 'px');
      s.style.setProperty('--dy', (Math.sin(angle) * dist + 14).toFixed(1) + 'px');
      s.style.setProperty('--life', (big ? 650 : 600 + Math.random() * 400).toFixed(0) + 'ms');
      alive++;
      s.addEventListener('animationend', function () { s.remove(); alive--; });
      layer.appendChild(s);
    }

    function moveGlow() {
      frame = 0;
      if (glow && target) glow.style.transform = 'translate3d(' + target.x + 'px,' + target.y + 'px,0)';
    }

    window.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      target = { x: e.clientX, y: e.clientY };
      if (glow) { glow.classList.add('is-on'); if (!frame) frame = requestAnimationFrame(moveGlow); }
      var now = performance.now();
      var dx = e.clientX - last.x, dy = e.clientY - last.y;
      if (now - last.t < 28 || dx * dx + dy * dy < 100) return;
      last = { x: e.clientX, y: e.clientY, t: now };
      spawn(e.clientX, e.clientY, false);
      if (Math.random() < 0.4) spawn(e.clientX + (Math.random() - 0.5) * 12, e.clientY + (Math.random() - 0.5) * 12, false);
    }, { passive: true });

    document.addEventListener('mouseleave', function () { if (glow) glow.classList.remove('is-on'); });

    window.addEventListener('pointerdown', function (e) {
      spawn(e.clientX, e.clientY, true);
      if (e.pointerType !== 'mouse') {
        for (var i = 0; i < 3; i++) spawn(e.clientX, e.clientY, false);
      }
    }, { passive: true });
  }

  function initHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;
    function update() { header.classList.toggle('is-scrolled', window.scrollY > 40); }
    update();
    window.addEventListener('scroll', update, { passive: true });
  }

  function enableSmoothScroll() {
    window.addEventListener('load', function () {
      setTimeout(function () { root.classList.add('smooth'); }, 300);
    });
  }

  function pauseSvgMotion() {
    if (!reduceMotion) return;
    document.querySelectorAll('svg.trail').forEach(function (svg) { if (svg.pauseAnimations) { svg.pauseAnimations(); svg.setCurrentTime(0); } });
  }

  function init() {
    enableSmoothScroll();
    initHeader();
    initTheme();
    initLinks();
    initMenu();
    initActiveNav();
    initForm();
    initReveal();
    initGlowName();
    pauseSvgMotion();
    initParallax();
    initSparkles();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
