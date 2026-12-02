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

  /* ---------- Sparkle cursor ---------- */
  function initSparkles() {
    if (reduceMotion) return;
    var layer = document.createElement('div');
    layer.className = 'sparkle-layer';
    layer.setAttribute('aria-hidden', 'true');
    document.body.appendChild(layer);

    var MAX = 5;
    var alive = 0;
    var last = { x: 0, y: 0, t: 0 };

    function spawn(x, y, big) {
      if (alive >= MAX && !big) return;
      var s = document.createElement('span');
      var size = big ? 9 : 3 + Math.random() * 3;
      var angle = Math.random() * Math.PI * 2;
      var dist = big ? 0 : 8 + Math.random() * 14;
      s.className = 'sparkle' + (big ? ' is-big' : '');
      s.style.setProperty('--size', size.toFixed(1) + 'px');
      s.style.setProperty('--x', x + 'px');
      s.style.setProperty('--y', y + 'px');
      s.style.setProperty('--dx', (Math.cos(angle) * dist).toFixed(1) + 'px');
      s.style.setProperty('--dy', (Math.sin(angle) * dist + 6).toFixed(1) + 'px');
      s.style.setProperty('--life', (big ? 520 : 350 + Math.random() * 150).toFixed(0) + 'ms');
      alive++;
      s.addEventListener('animationend', function () { s.remove(); alive--; });
      layer.appendChild(s);
    }

    window.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      var now = performance.now();
      var dx = e.clientX - last.x, dy = e.clientY - last.y;
      if (now - last.t < 40 || dx * dx + dy * dy < 196) return; // moved at least 14px
      last = { x: e.clientX, y: e.clientY, t: now };
      spawn(e.clientX, e.clientY, false);
    }, { passive: true });

    window.addEventListener('pointerdown', function (e) {
      spawn(e.clientX, e.clientY, e.pointerType === 'mouse');
    }, { passive: true });
  }

  function init() {
    initTheme();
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
