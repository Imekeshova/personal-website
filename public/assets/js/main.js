/*
 * Personal website — progressive enhancement.
 * The page works without this file; it only adds: theme toggle, mobile menu,
 * keyboard-accessible tabs, instant form validation, language links that keep
 * the current section, active nav highlighting, reveal-on-scroll and a sparkle cursor.
 */
(function () {
  'use strict';

  var root = document.documentElement;
  root.classList.add('js');
  root.classList.add('js-ready'); // reveal animations only once this script really runs

  var pointer = { x: 0, y: 0 }; // smoothed mouse position, -1..1 (updated by initParallax)
  var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function storageGet(key) {
    try { return window.localStorage.getItem(key); } catch (e) { return null; }
  }
  function storageSet(key, value) {
    try { window.localStorage.setItem(key, value); } catch (e) { /* private mode: ignore */ }
  }

  /* ---------- Theme toggle ---------- */
  function initTheme() {
    var btn = document.querySelector('.theme-toggle');
    if (!btn) return;
    var meta = document.querySelector('meta[name="theme-color"]');

    function apply(theme) {
      root.setAttribute('data-theme', theme);
      btn.setAttribute('aria-label', theme === 'dark' ? btn.dataset.labelLight : btn.dataset.labelDark);
      if (meta) meta.setAttribute('content', theme === 'dark' ? '#0C0C10' : '#F8F7FC');
    }

    apply(root.getAttribute('data-theme') === 'light' ? 'light' : 'dark');
    btn.addEventListener('click', function () {
      var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
      apply(next);
      storageSet('theme', next);
    });
  }

  /* ---------- Mobile menu ---------- */
  function initMenu() {
    var toggle = document.querySelector('.nav-toggle');
    var nav = document.getElementById('site-nav');
    if (!toggle || !nav) return;

    function setOpen(open) {
      nav.classList.toggle('is-open', open);
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      document.body.classList.toggle('menu-open', open);
    }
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

  /* ---------- Language links keep the current section ---------- */
  function initLangLinks() {
    document.querySelectorAll('[data-lang-link]').forEach(function (link) {
      link.addEventListener('click', function () {
        var hash = window.location.hash;
        if (hash && /^#[a-z-]+$/.test(hash) && link.getAttribute('href').indexOf('#') === -1) {
          link.setAttribute('href', link.getAttribute('href') + hash);
        }
      });
    });
  }

  /* ---------- Active section in navigation ---------- */
  function initActiveNav() {
    var links = document.querySelectorAll('.site-nav a[data-section]');
    if (!links.length || !('IntersectionObserver' in window)) return;
    var map = {};
    links.forEach(function (a) { map[a.dataset.section] = a; });
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        links.forEach(function (a) { a.classList.remove('is-active'); a.removeAttribute('aria-current'); });
        var link = map[entry.target.id];
        if (link) { link.classList.add('is-active'); link.setAttribute('aria-current', 'location'); }
      });
    }, { rootMargin: '-45% 0px -50% 0px' });
    Object.keys(map).forEach(function (id) {
      var section = document.getElementById(id);
      if (section) observer.observe(section);
    });
  }

  /* ---------- Tabs (WAI-ARIA tabs pattern) ---------- */
  function initTabs() {
    document.querySelectorAll('[data-tabs]').forEach(function (wrap) {
      var list = wrap.querySelector('[role="tablist"]');
      var tabs = Array.prototype.slice.call(wrap.querySelectorAll('[role="tab"]'));
      if (!list || !tabs.length) return;

      function select(tab, focus) {
        tabs.forEach(function (t) {
          var selected = t === tab;
          t.setAttribute('aria-selected', selected ? 'true' : 'false');
          t.tabIndex = selected ? 0 : -1;
          var panel = document.getElementById(t.getAttribute('aria-controls'));
          if (panel) panel.hidden = !selected;
        });
        if (focus) tab.focus();
      }

      list.hidden = false;
      wrap.classList.add('is-ready');
      select(tabs.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0] || tabs[0], false);

      tabs.forEach(function (tab, i) {
        tab.addEventListener('click', function () { select(tab, false); });
        tab.addEventListener('keydown', function (e) {
          var next = null;
          if (e.key === 'ArrowRight') next = tabs[(i + 1) % tabs.length];
          else if (e.key === 'ArrowLeft') next = tabs[(i - 1 + tabs.length) % tabs.length];
          else if (e.key === 'Home') next = tabs[0];
          else if (e.key === 'End') next = tabs[tabs.length - 1];
          if (next) { e.preventDefault(); select(next, true); }
        });
      });
    });
  }

  /* ---------- Contact form validation (same rules as app/contact.php) ---------- */
  function initForm() {
    var form = document.querySelector('.contact-form');
    if (!form) return;
    var status = form.querySelector('[data-form-status]');
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    var rules = {
      name: function (v) { v = v.trim().replace(/\s+/g, ' '); return v.length >= 2 && v.length <= 80; },
      email: function (v) { v = v.trim(); return v.length <= 254 && emailRe.test(v); },
      message: function (v) { v = v.trim(); return v.length >= 10 && v.length <= 2000; }
    };

    function setError(name, invalid) {
      var input = form.elements[name];
      var box = document.getElementById('err-' + name);
      var field = input.closest('.field');
      field.classList.toggle('has-error', invalid);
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

  /* ---------- Reveal on scroll ---------- */
  function initReveal() {
    var items = document.querySelectorAll('.reveal');
    if (reduceMotion || !('IntersectionObserver' in window)) {
      items.forEach(function (el) { el.classList.add('is-visible'); });
      return;
    }
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          observer.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px' });
    items.forEach(function (el) { observer.observe(el); });
  }

  /* ---------- Mouse parallax: the sky and the hero art follow the pointer, smoothed ---------- */
  function initParallax() {
    if (reduceMotion || !window.matchMedia('(pointer: fine)').matches) return;
    var cur = { x: 0, y: 0 }, goal = { x: 0, y: 0 }, running = false;

    function step() {
      cur.x += (goal.x - cur.x) * 0.045;   // small factor = slow, soft follow
      cur.y += (goal.y - cur.y) * 0.045;
      pointer.x = cur.x; pointer.y = cur.y;
      root.style.setProperty('--mx', cur.x.toFixed(4));
      root.style.setProperty('--my', cur.y.toFixed(4));
      if (Math.abs(goal.x - cur.x) > 0.0005 || Math.abs(goal.y - cur.y) > 0.0005) {
        requestAnimationFrame(step);
      } else {
        running = false;
      }
    }
    window.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      goal.x = (e.clientX / window.innerWidth) * 2 - 1;
      goal.y = (e.clientY / window.innerHeight) * 2 - 1;
      if (!running) { running = true; requestAnimationFrame(step); }
    }, { passive: true });
    document.addEventListener('mouseleave', function () {
      goal.x = 0; goal.y = 0;
      if (!running) { running = true; requestAnimationFrame(step); }
    });
  }

  /* ---------- Flowing gradient background ----------
   * Five soft colour blobs travel along slow looping paths and blend additively on black,
   * like glowing liquid. Drawn on a canvas at 1/6 of the screen size and scaled up by CSS,
   * which keeps it soft and cheap. Pauses when the tab is hidden; static with reduced motion.
   */
  function initFlow() {
    var canvas = document.querySelector('.flow');
    if (!canvas || !canvas.getContext) return;
    var ctx = canvas.getContext('2d');
    if (!ctx) return;
    var SCALE = 6;
    var W = 0, H = 0, running = false, start = performance.now();

    // colour, size (share of the larger side), path radii (x, y), speeds, phases
    var BLOBS = [
      { c: [123, 92, 255],  r: .46, ax: .26, ay: .18, fx: .060, fy: .047, px: 0.0, py: 1.2 },
      { c: [150, 115, 245], r: .34, ax: .30, ay: .22, fx: .043, fy: .071, px: 2.1, py: 0.4 },
      { c: [75, 59, 214],   r: .52, ax: .22, ay: .26, fx: .052, fy: .038, px: 4.0, py: 2.6 },
      { c: [170, 105, 235], r: .28, ax: .34, ay: .16, fx: .078, fy: .055, px: 1.3, py: 3.9 },
      { c: [92, 120, 255],  r: .38, ax: .20, ay: .28, fx: .036, fy: .064, px: 5.2, py: 5.0 }
    ];

    function resize() {
      W = Math.max(2, Math.round(window.innerWidth / SCALE));
      H = Math.max(2, Math.round(window.innerHeight / SCALE));
      canvas.width = W; canvas.height = H;
      if (!running) draw((performance.now() - start) / 1000);
    }

    function draw(t) {
      var light = root.getAttribute('data-theme') === 'light';
      var big = Math.max(W, H);
      ctx.globalCompositeOperation = 'source-over';
      ctx.clearRect(0, 0, W, H);
      ctx.globalCompositeOperation = light ? 'source-over' : 'screen'; // screen never burns out to white behind text
      for (var i = 0; i < BLOBS.length; i++) {
        var b = BLOBS[i];
        var breathe = 1 + 0.12 * Math.sin(t * 0.21 + i * 1.7);
        var x = W * (0.5 + b.ax * Math.sin(t * b.fx * 6.283 + b.px)) + pointer.x * W * 0.06 * (i % 2 ? 1 : -0.6);
        var y = H * (0.48 + b.ay * Math.cos(t * b.fy * 6.283 + b.py)) + pointer.y * H * 0.06 * (i % 2 ? -0.6 : 1);
        var rad = big * b.r * breathe;
        var a = light ? 0.3 : 0.3;
        var g = ctx.createRadialGradient(x, y, 0, x, y, rad);
        var col = b.c.join(',');
        g.addColorStop(0, 'rgba(' + col + ',' + a + ')');
        g.addColorStop(0.45, 'rgba(' + col + ',' + (a * 0.45).toFixed(3) + ')');
        g.addColorStop(1, 'rgba(' + col + ',0)');
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, W, H);
      }
    }

    function frame(now) {
      if (!running) return;
      draw((now - start) / 1000);
      requestAnimationFrame(frame);
    }
    function play() {
      if (running || reduceMotion || document.hidden) return;
      running = true;
      requestAnimationFrame(frame);
    }

    resize();
    root.classList.add('has-flow');
    window.addEventListener('resize', resize, { passive: true });
    document.addEventListener('visibilitychange', function () {
      if (document.hidden) running = false; else play();
    });
    // redraw immediately when the theme changes while paused (reduced motion)
    new MutationObserver(function () { if (!running) draw((performance.now() - start) / 1000); })
      .observe(root, { attributes: true, attributeFilter: ['data-theme'] });
    play();
  }

  /* ---------- Sparkle cursor + soft glow that follows the mouse ---------- */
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
      var dot = !big && Math.random() < 0.35;          // mix of stars and tiny round glints
      var size = big ? 12 : (dot ? 2.5 + Math.random() * 2 : 5 + Math.random() * 5);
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
      if (glow && target) glow.style.transform = 'translate(' + target.x + 'px,' + target.y + 'px)';
    }

    window.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      target = { x: e.clientX, y: e.clientY };
      if (glow) { glow.classList.add('is-on'); if (!frame) frame = requestAnimationFrame(moveGlow); }
      var now = performance.now();
      var dx = e.clientX - last.x, dy = e.clientY - last.y;
      if (now - last.t < 28 || dx * dx + dy * dy < 100) return; // moved at least 10px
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

  function init() {
    initTheme();
    initParallax();
    initFlow();
    initMenu();
    initLangLinks();
    initActiveNav();
    initTabs();
    initForm();
    initReveal();
    initSparkles();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
