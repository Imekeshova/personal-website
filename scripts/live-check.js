/*
 * Deployed-site evidence: screenshots of the live site + a text log of HTTP checks.
 * Usage: BASE=https://personal-website-two-pi-91.vercel.app node scripts/live-check.js
 * (In the cloud build container the browser goes through the HTTPS proxy, hence the proxy/TLS options.)
 */
'use strict';
const { chromium, devices } = require('playwright');
const path = require('path');
const fs = require('fs');
const OUT = path.resolve(__dirname, '..', 'docs', 'screenshots');
const BASE = process.env.BASE;
const proxy = process.env.HTTPS_PROXY ? { server: process.env.HTTPS_PROXY } : undefined;

(async () => {
  const b = await chromium.launch({ proxy });
  const ctxOpts = (o = {}) => ({ ignoreHTTPSErrors: !!proxy, viewport: { width: 1440, height: 900 }, deviceScaleFactor: 1, ...o });
  const shot = async (name, url, o = {}, after) => {
    const ctx = await b.newContext(ctxOpts(o));
    if (o.theme) await ctx.addInitScript((t) => { try { localStorage.setItem('theme', t); } catch (e) {} }, o.theme);
    const p = await ctx.newPage();
    await p.goto(BASE + url, { waitUntil: 'networkidle' });
    await p.waitForTimeout(3800);
    if (after) await after(p);
    await p.screenshot({ path: path.join(OUT, `live-${name}.png`) });
    await ctx.close();
    console.log('  live-' + name);
  };
  await shot('01-desktop-kk', '/kk/');
  await shot('02-desktop-en-light', '/en/', { theme: 'light' });
  const { viewport, userAgent, deviceScaleFactor, isMobile, hasTouch } = devices['iPhone 13'];
  await shot('03-iphone-ru', '/ru/', { viewport, userAgent, deviceScaleFactor: 1, isMobile, hasTouch });
  await shot('04-desktop-ru-form-errors', '/ru/', {}, async (p) => {
    await p.evaluate(() => document.getElementById('contact').scrollIntoView({ behavior: 'instant' }));
    await p.waitForTimeout(1500);
    await p.fill('#f-name', 'А'); await p.fill('#f-email', 'not-an-email'); await p.fill('#f-message', 'коротко');
    await p.click('.contact-form button[type=submit]'); await p.waitForTimeout(800);
  });
  await shot('05-desktop-ru-form-sent', '/ru/', {}, async (p) => {
    await p.evaluate(() => document.getElementById('contact').scrollIntoView({ behavior: 'instant' }));
    await p.waitForTimeout(3500);
    await p.fill('#f-name', 'Проверка запуска'); await p.fill('#f-email', 'launch-check@example.com');
    await p.fill('#f-message', 'Проверка формы на опубликованном сайте (P-05). Можно удалить.');
    await Promise.all([p.waitForNavigation(), p.click('.contact-form button[type=submit]')]);
    await p.waitForTimeout(2500);
    await p.evaluate(() => document.getElementById('contact').scrollIntoView({ behavior: 'instant' }));
    await p.waitForTimeout(1500);
  });
  await shot('06-desktop-config-403', '/app/config.php');
  // asset / console check
  const ctx = await b.newContext(ctxOpts()); const p = await ctx.newPage();
  const bad = []; const errors = [];
  p.on('response', (r) => { if (r.status() >= 400) bad.push(r.status() + ' ' + r.url()); });
  p.on('console', (m) => { if (m.type() === 'error') errors.push(m.text()); });
  for (const u of ['/kk/', '/ru/', '/en/', '/ru/privacy/']) { await p.goto(BASE + u, { waitUntil: 'networkidle' }); }
  console.log('  failed responses: ' + (bad.length ? bad.join(', ') : 'none') + '; console errors: ' + (errors.length ? errors.join(' | ') : 'none'));
  await b.close();
})();
