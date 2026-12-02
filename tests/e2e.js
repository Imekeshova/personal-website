/*
 * End-to-end, accessibility and security tests.  Run: npm test
 * Starts two PHP dev servers (normal DB and broken DB), drives Chromium with Playwright,
 * writes tests/artifacts/e2e-results.json and screenshots, prints a summary table.
 */
'use strict';
const { chromium } = require('playwright');
const { spawn, execFileSync } = require('child_process');
const fs = require('fs');
const path = require('path');

const ROOT = path.resolve(__dirname, '..');
const ART = path.join(__dirname, 'artifacts');
const HTML_DIR = path.join(ART, 'html');
fs.mkdirSync(HTML_DIR, { recursive: true });

const PORT = 8090, PORT_NODB = 8091;
const BASE = `http://localhost:${PORT}`;
const BASE_NODB = `http://localhost:${PORT_NODB}`;
const DB = path.join(ART, 'e2e.sqlite');

function startServer(port, config) {
  const env = { ...process.env, SITE_CONFIG: path.join(__dirname, 'fixtures', config), TEST_DB: DB };
  const p = spawn('php', ['-S', `localhost:${port}`, '-t', 'public', 'tests/dev-router.php'], { cwd: ROOT, env, stdio: 'ignore' });
  return p;
}
const sleep = (ms) => new Promise((r) => setTimeout(r, ms));
function dbCount() {
  return Number(execFileSync('php', ['-r', `echo (new PDO('sqlite:${DB}'))->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn();`]).toString());
}

const results = [];
async function test(id, name, covers, fn) {
  const started = Date.now();
  try {
    const evidence = await fn();
    results.push({ id, name, covers, result: 'PASS', evidence: evidence || '', ms: Date.now() - started });
    console.log(`  ✔ ${id} ${name}`);
  } catch (e) {
    results.push({ id, name, covers, result: 'FAIL', evidence: String(e.message || e).slice(0, 300), ms: Date.now() - started });
    console.log(`  ✘ ${id} ${name}\n      ${e.message}`);
  }
}
function assert(cond, msg) { if (!cond) throw new Error(msg); }

(async () => {
  if (fs.existsSync(DB)) fs.unlinkSync(DB);
  execFileSync('php', ['-r', `(new PDO('sqlite:${DB}'))->exec(file_get_contents('sql/schema.sqlite.sql'));`], { cwd: ROOT });
  const servers = [startServer(PORT, 'config.test.php'), startServer(PORT_NODB, 'config.nodb.php')];
  await sleep(800);

  const browser = await chromium.launch();
  const newPage = async (opts = {}) => {
    const ctx = await browser.newContext({ viewport: { width: 1280, height: 800 }, ...opts });
    const page = await ctx.newPage();
    page.consoleErrors = [];
    page.on('console', (m) => m.type() === 'error' && page.consoleErrors.push(m.text()));
    page.on('pageerror', (e) => page.consoleErrors.push(e.message));
    return { ctx, page };
  };

  console.log('End-to-end tests (Chromium ' + browser.version() + ')');

  await test('T-01', 'Entry page "/" offers kk/ru/en and suggests the browser language; choosing flies into /ru/', 'AC-02, FR-02', async () => {
    const ru = await fetch(BASE + '/', { headers: { 'Accept-Language': 'ru-RU,ru;q=0.9' } });
    const html = await ru.text();
    assert(ru.status === 200, 'status ' + ru.status);
    assert(/<html lang="ru"/.test(html), 'gate lang');
    for (const l of ['kk', 'ru', 'en']) assert(html.includes(`href="/${l}/"`), 'missing link ' + l);
    assert(/class="gate-lang is-suggested"[^>]*href="\/ru\/"/.test(html), 'ru not suggested');
    const de = await (await fetch(BASE + '/', { headers: { 'Accept-Language': 'de-DE' } })).text();
    assert(/class="gate-lang is-suggested"[^>]*href="\/kk\/"/.test(de), 'fallback kk not suggested');
    fs.writeFileSync(path.join(HTML_DIR, 'gate.html'), html);
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/');
    await page.click('.gate-lang[lang="ru"]');
    await page.waitForURL('**/ru/');
    await page.waitForTimeout(300);
    assert(await page.getAttribute('html', 'lang') === 'ru', 'did not arrive in ru');
    await ctx.close();
    return '/ → 200 gate (ru suggested; de → kk suggested), click Русский → portal → /ru/';
  });

  await test('T-02', 'Home page shows name, role, intro and both buttons (ru)', 'AC-01, FR-01', async () => {
    const { ctx, page } = await newPage();
    const res = await page.goto(BASE + '/ru/');
    assert(res.status() === 200, 'status ' + res.status());
    const h1 = (await page.textContent('h1')).replace(/\s+/g, ' ').trim();
    assert(h1.includes('Малика') && h1.includes('Имекешова'), 'h1: ' + h1);
    assert(await page.isVisible('text=Информационные системы · КБТУ'), 'role missing');
    assert(await page.isVisible('a.btn-primary:has-text("Смотреть проекты")'), 'primary CTA');
    assert(await page.isVisible('a.btn-secondary:has-text("Написать мне")'), 'secondary CTA');
    assert(page.consoleErrors.length === 0, 'console errors: ' + page.consoleErrors.join('; '));
    fs.writeFileSync(path.join(HTML_DIR, 'ru-home.html'), await (await fetch(BASE + '/ru/')).text());
    await ctx.close();
    return 'h1 = "' + h1 + '", 0 console errors';
  });

  await test('T-03', 'Navigation: every menu link scrolls to an existing section', 'FR-01, NFR-02', async () => {
    const { ctx, page } = await newPage({ reducedMotion: 'reduce' }); // instant scroll for measurement
    await page.goto(BASE + '/en/');
    const ids = await page.$$eval('.site-nav a', (as) => as.map((a) => a.getAttribute('href').split('#')[1]));
    assert(ids.length === 7, 'nav items: ' + ids.length);
    for (const id of ids) {
      await page.click(`.site-nav a[href$="#${id}"]`);
      await page.waitForTimeout(150);
      const top = await page.$eval('#' + id, (el) => el.getBoundingClientRect().top);
      assert(Math.abs(top) < 120, `section #${id} not at top (${top})`);
    }
    await ctx.close();
    return '7/7 links: ' + ids.join(', ');
  });

  await test('T-04', 'Language switch keeps the section: /en/#projects → Қазақша → /kk/#projects', 'AC-03, FR-03', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/en/#projects');
    await page.click('.lang-switch a[lang="kk"]');
    await page.waitForURL('**/kk/#projects');
    const lang = await page.getAttribute('html', 'lang');
    const title = await page.title();
    const nav = await page.textContent('.site-nav');
    assert(lang === 'kk', 'lang=' + lang);
    assert(title.includes('Ақпараттық жүйелер'), 'title=' + title);
    assert(nav.includes('Жобалар') && nav.includes('Байланыс'), 'nav not Kazakh');
    await ctx.close();
    return 'URL /kk/#projects, lang=kk, title="' + title + '"';
  });

  await test('T-04b', 'Language switch keeps the section on screen, not a stale #hash (D-08)', 'AC-03, FR-03', async () => {
    const { ctx, page } = await newPage({ reducedMotion: 'reduce' });
    await page.goto(BASE + '/ru/');
    await page.click('.site-nav a[data-section="contact"]');           // leaves #contact in the URL
    await page.waitForTimeout(400);
    await page.evaluate(() => document.getElementById('projects').scrollIntoView());
    await page.waitForTimeout(400);
    await page.click('.lang-switch a[lang="en"]');
    await page.waitForURL('**/en/**');
    await page.waitForTimeout(500);
    const top = await page.$eval('#projects', (el) => Math.round(el.getBoundingClientRect().top));
    assert(page.url().endsWith('/en/#projects'), 'url ' + page.url());
    assert(Math.abs(top) < 80, 'projects not at top: ' + top);
    await ctx.close();
    return 'landed on /en/#projects (top ' + top + 'px) instead of the old #contact';
  });

  await test('T-05', 'All three languages: lang attr, title, description, hreflang, no foreign UI words', 'FR-02, NFR-08', async () => {
    const expect = { kk: ['Мен туралы', 'Жіберу'], ru: ['Обо мне', 'Отправить'], en: ['About', 'Send'] };
    const out = [];
    for (const l of ['kk', 'ru', 'en']) {
      const html = await (await fetch(`${BASE}/${l}/`)).text();
      fs.writeFileSync(path.join(HTML_DIR, `${l}-home.html`), html);
      assert(html.includes(`<html lang="${l}"`), l + ' lang attr');
      assert(/<meta charset="UTF-8">/i.test(html), 'charset');
      assert((html.match(/hreflang="(kk|ru|en|x-default)" href/g) || []).length === 4, l + ' hreflang');
      for (const w of expect[l]) assert(html.includes(w), `${l} missing "${w}"`);
      out.push(l + ' ✓');
    }
    const kk = await (await fetch(BASE + '/kk/')).text();
    assert(/[әғқңөұүһі]/.test(kk), 'Kazakh letters not present in HTML');
    assert(!kk.includes('Обо мне') && !kk.includes('About</a>'), 'kk page contains ru/en nav');
    return out.join(', ') + '; Kazakh letters present';
  });

  await test('T-06', 'Privacy page switches language and stays on privacy', 'AC-04, AC-17, FR-11', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/ru/');
    await page.click('.footer-links a:has-text("Конфиденциальность")');
    await page.waitForURL('**/ru/privacy/');
    assert((await page.textContent('h1')).includes('Конфиденциальность'), 'ru h1');
    assert((await page.textContent('main')).includes('90'), 'retention not mentioned');
    await page.click('.lang-switch a[lang="en"]');
    await page.waitForURL('**/en/privacy/');
    assert((await page.textContent('h1')).trim() === 'Privacy', 'en h1');
    fs.writeFileSync(path.join(HTML_DIR, 'en-privacy.html'), await (await fetch(BASE + '/en/privacy/')).text());
    await ctx.close();
    return '/ru/ → /ru/privacy/ → /en/privacy/';
  });

  await test('T-07', 'Education and courses content present in every language', 'AC-05, AC-06, FR-04, FR-05', async () => {
    const out = [];
    for (const [l, uni] of [['kk', 'ҚБТУ'], ['ru', 'КБТУ'], ['en', 'KBTU']]) {
      const { ctx, page } = await newPage();
      await page.goto(`${BASE}/${l}/`);
      const edu = await page.textContent('#education');
      assert(edu.includes(uni) && edu.includes('2024'), l + ' education');
      const courses = await page.$$('#subjects .course');
      assert(courses.length >= 4, l + ' courses ' + courses.length);
      out.push(`${l}: ${courses.length} courses`);
      await ctx.close();
    }
    return out.join('; ');
  });

  await test('T-08', 'Project links: open in new tab, rel=noopener noreferrer, https, tech listed', 'AC-07, FR-06', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/en/');
    const links = await page.$$eval('a[target="_blank"]', (as) => as.map((a) => ({ href: a.href, rel: a.rel })));
    assert(links.length >= 5, 'external links ' + links.length);
    for (const l of links) {
      assert(l.rel.includes('noopener') && l.rel.includes('noreferrer'), 'rel on ' + l.href);
      assert(l.href.startsWith('https://'), 'not https ' + l.href);
    }
    const tech = await page.$$('#projects .project-tech');
    assert(tech.length === 3, 'tech rows ' + tech.length);
    await ctx.close();
    return links.length + ' external links checked';
  });

  await test('T-09', 'Internal links and assets return 200 (no broken links / missing assets)', 'DoD, NFR-06', async () => {
    const checked = new Set();
    for (const l of ['kk', 'ru', 'en']) {
      for (const p of [`/${l}/`, `/${l}/privacy/`]) {
        const html = await (await fetch(BASE + p)).text();
        const urls = [...html.matchAll(/(?:href|src)="(\/[^"#]*)/g)].map((m) => m[1].replace(/&amp;/g, '&'));
        for (const u of urls) {
          if (checked.has(u)) continue;
          checked.add(u);
          const r = await fetch(BASE + u, { redirect: 'manual' });
          assert(r.status === 200, `${u} → ${r.status}`);
        }
      }
    }
    return checked.size + ' unique internal URLs → 200';
  });

  await test('T-10', 'Interests: all items visible at once as a list (no tabs) in every language', 'AC-08, FR-07', async () => {
    const out = [];
    for (const l of ['kk', 'ru', 'en']) {
      const { ctx, page } = await newPage({ reducedMotion: 'reduce' });
      await page.goto(`${BASE}/${l}/#interests`);
      const n = await page.$$eval('#interests .interest', (els) => els.filter((e) => e.getBoundingClientRect().height > 0 && e.querySelector('h3') && e.querySelector('p')).length);
      assert(n >= 8, l + ' items ' + n);
      assert(await page.$$eval('[role="tab"]', (t) => t.length) === 0, 'tabs still present');
      out.push(`${l}: ${n}`);
      await ctx.close();
    }
    return 'items ' + out.join('; ');
  });

  await test('T-11', 'Without JavaScript all interest texts and the nav are visible', 'AC-09, FR-07', async () => {
    const { ctx, page } = await newPage({ javaScriptEnabled: false, viewport: { width: 390, height: 844 } });
    await page.goto(BASE + '/ru/');
    for (const id of ['football', 'f1', 'music', 'films']) assert(await page.isVisible('#interest-' + id), id + ' hidden');
    assert(await page.isVisible('.site-nav a[href$="#contact"]'), 'nav hidden without JS');
    assert(await page.isVisible('#subjects .course'), 'content hidden without JS');
    await ctx.close();
    return '4/4 interests + nav visible with JS disabled (390 px)';
  });

  await test('T-12', 'Form client validation: 3 translated errors, focus on first invalid, not sent', 'AC-10, FR-10', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/kk/#contact');
    const before = dbCount();
    await page.fill('#f-email', 'not-an-email');
    await page.fill('#f-message', 'abc');
    await page.click('.contact-form button[type="submit"]');
    assert(await page.textContent('#err-name') === 'Атыңызды 2–80 таңба аралығында енгізіңіз.', 'kk name error');
    assert((await page.textContent('#err-email')).includes('email'), 'email error');
    assert((await page.textContent('#err-message')).includes('10–2000'), 'message error');
    assert(await page.evaluate(() => document.activeElement.id) === 'f-name', 'focus');
    assert(await page.getAttribute('#f-email', 'aria-invalid') === 'true', 'aria-invalid');
    assert(page.url().endsWith('/kk/#contact') && dbCount() === before, 'form was sent');
    await page.locator('.contact-form').screenshot({ path: path.join(ART, 'T-12-validation-kk.png') });
    await ctx.close();
    return 'kk errors shown, focus #f-name, nothing stored';
  });

  await test('T-13', 'Server validation without JS: invalid POST returns errors and keeps values', 'AC-10, FR-09', async () => {
    const { ctx, page } = await newPage({ javaScriptEnabled: false, reducedMotion: 'reduce' });
    await page.goto(BASE + '/en/');
    await page.waitForTimeout(3100); // time trap
    await page.fill('#f-name', 'A');
    await page.fill('#f-email', 'bad@');
    await page.fill('#f-message', 'Long enough message here');
    await page.click('.contact-form button[type="submit"]');
    await page.waitForLoadState();
    assert((await page.textContent('[data-form-status]')).includes('check the form'), 'status');
    assert((await page.textContent('#err-name')).includes('2 and 80'), 'name error');
    assert(await page.inputValue('#f-message') === 'Long enough message here', 'value not kept');
    await ctx.close();
    return 'server errors in English, message text preserved';
  });

  await test('T-14', 'Valid form submission is stored and success message is shown', 'AC-11, FR-09', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/ru/#contact');
    const before = dbCount();
    await page.waitForTimeout(3100);
    await page.fill('#f-name', 'Әсем Тест');
    await page.fill('#f-email', 'asem@example.com');
    await page.fill('#f-message', 'Сәлем! Тестовое сообщение для проверки формы.');
    await Promise.all([page.waitForNavigation(), page.click('.contact-form button[type="submit"]')]);
    const status = await page.textContent('[data-form-status]');
    assert(status.includes('Спасибо'), 'status: ' + status);
    assert(dbCount() === before + 1, 'not stored');
    assert(page.url().endsWith('/ru/#contact'), 'url ' + page.url());
    await page.locator('.contact-form').screenshot({ path: path.join(ART, 'T-14-success-ru.png') });
    await ctx.close();
    return 'row stored (Kazakh letters in name), "Спасибо!" shown';
  });

  await test('T-15', 'Database unavailable → friendly message, text preserved, no technical details', 'AC-12, NFR-09', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE_NODB + '/en/');
    await page.waitForTimeout(3100);
    await page.fill('#f-name', 'Tester');
    await page.fill('#f-email', 'tester@example.com');
    await page.fill('#f-message', 'Testing the broken database path.');
    await Promise.all([page.waitForNavigation(), page.click('.contact-form button[type="submit"]')]);
    const status = await page.textContent('[data-form-status]');
    const body = await page.textContent('body');
    assert(status.includes('temporarily unavailable'), 'status ' + status);
    assert(!/PDO|SQLSTATE|Exception|Warning/i.test(body), 'technical details leaked');
    assert(await page.inputValue('#f-message') === 'Testing the broken database path.', 'text lost');
    await ctx.close();
    return 'graceful message, no stack trace, message kept';
  });

  await test('T-16', 'POST without valid CSRF token is rejected and nothing stored', 'AC-13, NFR-05', async () => {
    const before = dbCount();
    const r = await fetch(BASE + '/ru/contact', {
      method: 'POST', redirect: 'manual',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'name=Bot&email=bot%40example.com&message=Spam+spam+spam+spam&csrf=forged',
    });
    assert(r.status === 303 && r.headers.get('location') === '/ru/#contact', 'status ' + r.status);
    assert(dbCount() === before, 'stored without CSRF');
    return '303 → /ru/#contact, 0 rows added';
  });

  await test('T-17', 'Responsive: no horizontal scroll at 320/360/768/1280/1920 px on all pages', 'AC-14, NFR-01', async () => {
    const out = [];
    for (const w of [320, 360, 768, 1280, 1920]) {
      const { ctx, page } = await newPage({ viewport: { width: w, height: 800 } });
      for (const p of ['/kk/', '/ru/privacy/', '/en/missing']) {
        await page.goto(BASE + p);
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        assert(overflow <= 0, `${w}px ${p} overflow ${overflow}px`);
      }
      out.push(w + 'px ✓');
      await ctx.close();
    }
    return out.join(' ');
  });

  await test('T-18', 'Mobile menu button opens/closes the navigation (390 px)', 'AC-14, NFR-02', async () => {
    const { ctx, page } = await newPage({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
    await page.goto(BASE + '/ru/');
    assert(await page.isHidden('.site-nav'), 'nav visible before click');
    await page.tap('.nav-toggle');
    assert(await page.getAttribute('.nav-toggle', 'aria-expanded') === 'true', 'aria-expanded');
    assert(await page.isVisible('.site-nav a[href$="#plans"]'), 'nav not opened');
    await page.tap('.site-nav a[href$="#plans"]');
    // the overlay fades out over 0.5 s by design
    await page.waitForSelector('.site-nav', { state: 'hidden', timeout: 2000 }).catch(() => { throw new Error('nav not closed after choosing'); });
    await page.screenshot({ path: path.join(ART, 'T-18-mobile-ru.png') });
    // R-5: keyboard — focus moves into the menu, Tab cycles inside, background is inert
    await page.focus('.nav-toggle');
    await page.keyboard.press('Enter');
    await page.waitForTimeout(200);
    const first = await page.evaluate(() => document.activeElement.closest('#site-nav') !== null);
    for (let i = 0; i < 9; i++) await page.keyboard.press('Tab');
    const inside = await page.evaluate(() => !!document.activeElement.closest('#site-nav, .nav-toggle'));
    const inert = await page.evaluate(() => document.querySelector('main').hasAttribute('inert'));
    assert(first && inside && inert, `focus first=${first} inside=${inside} inert=${inert}`);
    await page.keyboard.press('Escape');
    await ctx.close();
    return 'menu toggles, closes after navigation; keyboard focus trapped inside, page behind inert (R-5)';
  });

  await test('T-19', 'Theme toggle switches to light, persists after reload and across language switch', 'AC-15, FR-12', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/en/');
    assert(await page.getAttribute('html', 'data-theme') === 'dark', 'default not dark');
    const bgDark = await page.evaluate(() => getComputedStyle(document.body).backgroundColor);
    await page.click('.theme-toggle');
    await page.reload();
    assert(await page.getAttribute('html', 'data-theme') === 'light', 'not persisted');
    const bgLight = await page.evaluate(() => getComputedStyle(document.body).backgroundColor);
    assert(await page.getAttribute('.theme-toggle', 'aria-label') === 'Switch to dark theme', 'label');
    await ctx.close();
    // D-06: storage blocked (like inside a sandboxed preview) → theme must survive a language switch
    const { ctx: c2, page: p2 } = await newPage();
    await c2.addInitScript(() => { Object.defineProperty(window, 'localStorage', { get() { throw new Error('blocked'); } }); });
    await p2.goto(BASE + '/en/');
    await p2.click('.theme-toggle');
    await p2.click('.lang-switch a[lang="kk"]');
    await p2.waitForURL('**/kk/**');
    assert(await p2.getAttribute('html', 'data-theme') === 'light', 'theme lost on language switch');
    await c2.close();
    return `${bgDark} → ${bgLight}, label updated; stays light after language switch with storage blocked`;
  });

  await test('T-20', 'Reduced motion: no sparkles, no running animations', 'AC-16, FR-14', async () => {
    const { ctx, page } = await newPage({ reducedMotion: 'reduce' });
    await page.goto(BASE + '/en/');
    await page.mouse.move(100, 100); await page.mouse.move(400, 300, { steps: 10 }); await page.mouse.down(); await page.mouse.up();
    assert(await page.$$eval('.sparkle', (s) => s.length) === 0, 'sparkles created');
    const dur = await page.$eval('.blob', (el) => getComputedStyle(el).animationDuration);
    assert(await page.$eval('.trail-bf', (el) => getComputedStyle(el).display) === 'none', 'trail butterflies visible with reduced motion');
    assert(await page.$eval('.intro-screen', (el) => getComputedStyle(el).display) === 'none', 'intro shown with reduced motion');
    assert(parseFloat(dur) < 0.01, 'background still animating: ' + dur);
    const { ctx: ctx2, page: p2 } = await newPage();
    await p2.goto(BASE + '/en/');
    await p2.mouse.move(100, 100); await p2.mouse.move(500, 400, { steps: 12 });
    const n = await p2.$$eval('.sparkle', (s) => s.length);
    assert(n > 0 && n <= 16, 'sparkles with motion: ' + n); // cap 14 trail + click bursts
    await ctx.close(); await ctx2.close();
    return `reduce: 0 sparkles; normal: ${n} (cap 14)`;
  });

  await test('T-21', 'Unknown URL → HTTP 404 with translated page and link home', 'AC-18, FR-13', async () => {
    const { ctx, page } = await newPage();
    const r = await page.goto(BASE + '/ru/abc');
    assert(r.status() === 404, 'status ' + r.status());
    assert((await page.textContent('h1')).includes('Страница не найдена'), 'ru 404 text');
    assert(await page.getAttribute('meta[name="robots"]', 'content') === 'noindex', 'noindex');
    await page.click('main a.btn-primary');
    await page.waitForURL('**/ru/');
    const r2 = await fetch(BASE + '/xyz');
    assert(r2.status === 404, 'non-lang 404');
    fs.writeFileSync(path.join(HTML_DIR, 'ru-404.html'), await (await fetch(BASE + '/ru/abc')).text());
    await ctx.close();
    return '/ru/abc → 404 (ru), /xyz → 404, home link works';
  });

  await test('T-22', 'Accessibility: axe-core WCAG 2.1 AA — 0 serious/critical violations (gate + 3 langs, 2 themes, desktop + 390 px)', 'NFR-03', async () => {
    const axeSource = fs.readFileSync(require.resolve('axe-core/axe.min.js'), 'utf8');
    const out = [];
    for (const [theme, vw] of [['dark', 1280], ['light', 1280], ['dark', 390]]) {
      for (const p of ['/', '/kk/', '/ru/', '/en/', '/en/privacy/', '/kk/404']) {
        const { ctx, page } = await newPage({ reducedMotion: 'reduce', viewport: { width: vw, height: 844 } });
        await ctx.addInitScript((t) => { try { localStorage.setItem('theme', t); } catch (e) {} }, theme);
        await page.goto(BASE + p);
        await page.addScriptTag({ content: axeSource }).catch(async () => { await page.evaluate(axeSource); });
        const res = await page.evaluate(async () => await window.axe.run(document, { runOnly: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'best-practice'] }));
        const bad = res.violations.filter((v) => ['serious', 'critical'].includes(v.impact));
        assert(bad.length === 0, `${theme}@${vw} ${p}: ` + bad.map((v) => v.id + ' (' + v.nodes.length + ')').join(', '));
        out.push(`${theme}@${vw}${p}:${res.violations.length}`);
        await ctx.close();
      }
    }
    return out.length + ' page/theme/width combos (incl. gate and 390 px), 0 serious/critical. All violations: ' + out.join(' ');
  });

  await test('T-23', 'Keyboard: skip link is first focusable and moves focus to main', 'NFR-03', async () => {
    const { ctx, page } = await newPage();
    await page.goto(BASE + '/ru/');
    await page.keyboard.press('Tab');
    assert(await page.evaluate(() => document.activeElement.className) === 'skip-link', 'first tab');
    assert(await page.isVisible('.skip-link'), 'skip link not visible on focus');
    await page.keyboard.press('Enter');
    assert(await page.evaluate(() => document.activeElement.id) === 'main', 'focus not in main');
    await ctx.close();
    return 'Tab → skip link visible → Enter → #main focused';
  });

  await test('T-24', 'Security headers (CSP with nonce, nosniff, frame, referrer) and HttpOnly SameSite cookie', 'NFR-05', async () => {
    const r = await fetch(BASE + '/en/');
    const csp = r.headers.get('content-security-policy') || '';
    assert(/script-src 'self' 'nonce-[A-Za-z0-9+/=]+'/.test(csp) && csp.includes("frame-ancestors 'none'"), 'csp ' + csp);
    assert(r.headers.get('x-content-type-options') === 'nosniff', 'nosniff');
    assert(r.headers.get('x-frame-options') === 'DENY', 'xfo');
    assert(r.headers.get('referrer-policy') === 'strict-origin-when-cross-origin', 'referrer');
    const cookie = r.headers.get('set-cookie') || '';
    assert(/HttpOnly/i.test(cookie) && /SameSite=Lax/i.test(cookie), 'cookie ' + cookie);
    return 'CSP nonce, nosniff, DENY, referrer policy, cookie HttpOnly+SameSite=Lax (Secure is added on HTTPS)';
  });

  await test('T-25', 'Internal folders and source files are not web-accessible', 'NFR-05', async () => {
    const out = [];
    for (const u of ['/app/config.example.php', '/app/contact.php', '/content/ru.json', '/.htaccess', '/app/templates/home.php']) {
      const r = await fetch(BASE + u);
      assert(r.status === 403, `${u} → ${r.status}`);
      out.push(u);
    }
    return '403 for ' + out.join(', ');
  });

  await test('T-26', 'XSS: script in form input is escaped in the re-rendered form', 'NFR-05', async () => {
    const { ctx, page } = await newPage({ javaScriptEnabled: false, reducedMotion: 'reduce' });
    await page.goto(BASE + '/en/');
    await page.waitForTimeout(3100);
    await page.fill('#f-name', '"><script>window.pwned=1</script>');
    await page.fill('#f-email', 'x');
    await page.fill('#f-message', 'short');
    await page.click('.contact-form button[type="submit"]');
    await page.waitForLoadState();
    const html = await page.content();
    assert(!html.includes('<script>window.pwned'), 'unescaped script in HTML');
    assert(await page.inputValue('#f-name') === '"><script>window.pwned=1</script>', 'value not preserved literally');
    await ctx.close();
    return 'payload rendered as text inside value attribute';
  });

  await test('T-27', 'Performance: page weight < 200 KB (incl. self-hosted font), only same-origin requests', 'NFR-06, NFR-04', async () => {
    const { ctx, page } = await newPage();
    const responses = []; const hosts = new Set();
    page.on('response', (res) => { hosts.add(new URL(res.url()).host); responses.push(res); });
    await page.goto(BASE + '/ru/', { waitUntil: 'networkidle' });
    let bytes = 0;
    for (const res of responses) bytes += (await res.body()).length;
    const timing = await page.evaluate(() => Math.round(performance.getEntriesByType('navigation')[0].domContentLoadedEventEnd));
    assert(bytes < 200 * 1024, 'weight ' + bytes); // NFR-06 v2 (design decision D6)
    assert(hosts.size === 1, 'third-party hosts: ' + [...hosts].join(', '));
    await ctx.close();
    return `${(bytes / 1024).toFixed(1)} KB total in ${responses.length} requests, 1 origin, DOMContentLoaded ${timing} ms (local)`;
  });

  await test('T-28', 'Device emulation: iPhone 13 and Pixel 7 render without errors or overflow', 'NFR-08, NFR-01', async () => {
    const { devices } = require('playwright');
    const out = [];
    for (const name of ['iPhone 13', 'Pixel 7']) {
      const { ctx, page } = await newPage({ ...devices[name] });
      await page.goto(BASE + '/kk/');
      const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
      assert(overflow <= 0 && page.consoleErrors.length === 0, name + ' overflow/errors');
      await page.screenshot({ path: path.join(ART, `T-28-${name.replace(/\s/g, '-')}.png`) });
      out.push(name);
      await ctx.close();
    }
    return out.join(', ') + ' OK (Firefox/Safari engines: manual test M-03)';
  });

  await browser.close();
  servers.forEach((s) => s.kill());

  const passed = results.filter((r) => r.result === 'PASS').length;
  fs.writeFileSync(path.join(ART, 'e2e-results.json'), JSON.stringify({ date: new Date().toISOString(), browser: 'Chromium', results }, null, 2));
  console.log(`\n${passed}/${results.length} passed`);
  process.exit(passed === results.length ? 0 : 1);
})().catch((e) => { console.error(e); process.exit(1); });
