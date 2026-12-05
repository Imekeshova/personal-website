/*
 * Takes the report screenshots into docs/screenshots/final-*.png from a running site.
 * Usage: BASE=http://localhost:8080 node scripts/screenshots.js   (or BASE=https://your.freedev.app)
 */
'use strict';
const { chromium, devices } = require('playwright');
const path = require('path');
const OUT = path.resolve(__dirname, '..', 'docs', 'screenshots');
const BASE = process.env.BASE || 'http://localhost:8080';
const settle = 3800; // opening animation + reveals

(async () => {
  const b = await chromium.launch();
  const shot = async (name, url, opts = {}, after) => {
    const ctx = await b.newContext({ viewport: { width: 1440, height: 900 }, deviceScaleFactor: 1, ...opts });
    if (opts.theme) await ctx.addInitScript((t) => { try { localStorage.setItem('theme', t); } catch (e) {} }, opts.theme);
    const p = await ctx.newPage();
    await p.goto(BASE + url);
    await p.waitForTimeout(settle);
    if (after) await after(p);
    await p.screenshot({ path: path.join(OUT, `final-${name}.png`) });
    await ctx.close();
    console.log('  final-' + name);
  };
  const reveal = (id) => async (p) => {
    await p.evaluate((i) => document.getElementById(i).scrollIntoView({ behavior: 'instant' }), id);
    await p.waitForTimeout(2200);
  };
  await shot('01-desktop-kk-hero', '/kk/');
  await shot('02-desktop-ru-hero', '/ru/');
  await shot('03-desktop-en-hero-light', '/en/', { theme: 'light' });
  await shot('04-desktop-ru-courses', '/ru/', {}, reveal('subjects'));
  await shot('05-desktop-en-projects', '/en/', {}, reveal('projects'));
  await shot('06-desktop-kk-interests', '/kk/', {}, reveal('interests'));
  await shot('07-desktop-ru-contact', '/ru/', {}, reveal('contact'));
  await shot('08-desktop-ru-form-errors', '/ru/', {}, async (p) => {
    await reveal('contact')(p);
    await p.fill('#f-email', 'not-an-email');
    await p.click('.contact-form button[type="submit"]');
    await p.waitForTimeout(600);
  });
  await shot('09-desktop-ru-privacy', '/ru/privacy/');
  await shot('10-desktop-ru-404', '/ru/no-such-page');
  await shot('11-mobile-kk-hero', '/kk/', { ...devices['iPhone 13'] });
  await shot('12-mobile-ru-menu', '/ru/', { ...devices['iPhone 13'] }, async (p) => { await p.tap('.nav-toggle'); await p.waitForTimeout(900); });
  await shot('13-desktop-kk-education', '/kk/', {}, reveal('education'));
  await shot('14-desktop-en-future-light', '/en/', { theme: 'light' }, reveal('plans'));
  await shot('15-mobile-ru-projects-light', '/ru/', { ...devices['iPhone 13'], theme: 'light' }, reveal('projects'));
  await b.close();
})().catch((e) => { console.error(e); process.exit(1); });
