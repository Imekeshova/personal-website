# T6. Testing, security and quality improvement

## 1. Test approach

| Level | Tool | What | Command |
|---|---|---|---|
| Unit | Plain PHP script | Router, language detection, content parity and privacy scan, escaping, validation, contact handler with SQLite | `php tests/unit.php` |
| End-to-end | Playwright (Chromium) | Real browser against the PHP dev server: navigation, 3 languages, form, themes, responsive, 404 | `npm test` |
| Accessibility | axe-core 4.10 inside Playwright | WCAG 2.0/2.1 A+AA + best practices, 5 pages × 2 themes | part of `npm test` (T-22) |
| Markup | html-validate 8 | HTML of home (kk/ru/en), privacy, 404 | `npm run validate` |
| Security | Playwright + fetch | Headers, CSRF, XSS, access to internal files, SQL injection (unit) | part of both suites |
| Manual | People | Real devices, Firefox/Safari, readability of translations, deployed site | checklist §5, §6 |

Environment of the automated run: Linux, PHP 8.3.6, Node 22, Chromium (Playwright), 02.12.2026.
Firefox and Safari engines were not available in the automated environment → covered by manual test M-03.

## 2. Automated results summary

- Unit tests: **58 / 58 passed** (incl. review regressions R-1, R-3, R-4, R-8 and, from iteration 10, the Vercel Blob store and the encrypted session cookie)
- End-to-end tests: **29 / 29 passed** (re-run in iteration 9; axe also at 390 px) (raw output: `tests/artifacts/e2e-results.json`)
- axe-core: **0 violations** of any impact on 10 page/theme combinations
- html-validate: **0 errors** after fix D-03
- Page weight `/ru/`: **62 KB** in 3 requests (HTML + CSS + JS), 1 origin, no third-party requests

## 3. Requirements traceability (acceptance criterion → test → result)

| AC | Requirement(s) | Test(s) | Result |
|---|---|---|---|
| AC-01 | FR-01 | T-02 home shows name, role, intro, 2 buttons | PASS |
| AC-02 | FR-02 | T-01 root redirect by Accept-Language; unit: 6 detect_lang cases | PASS |
| AC-03 | FR-02, FR-03 | T-04 `/en/#projects` → Қазақша → `/kk/#projects`, `lang=kk`; T-05 all three languages | PASS |
| AC-04 | FR-03 | T-06 privacy page ru → en stays on privacy | PASS |
| AC-05 | FR-04 | T-07 KBTU + 2024 in each language | PASS |
| AC-06 | FR-05 | T-07 ≥ 4 courses in each language | PASS |
| AC-07 | FR-06 | T-08 new tab + `rel="noopener noreferrer"` + https + technologies | PASS |
| AC-08 | FR-07 | T-10 all eight interests visible as a list | PASS |
| AC-09 | FR-07 | T-11 JS disabled: all interests + nav visible | PASS |
| AC-10 | FR-09, FR-10 | T-12 client errors (kk), focus first invalid; T-13 server errors without JS | PASS (after D-01) |
| AC-11 | FR-09, FR-10 | T-14 valid message stored, success shown; unit: stored row, CSRF rotation | PASS |
| AC-12 | FR-10, NFR-09 | T-15 DB down → friendly message, text kept, no stack trace | PASS |
| AC-13 | FR-10, NFR-05 | T-16 forged CSRF → nothing stored; unit: CSRF, honeypot, time trap, rate limit | PASS |
| AC-14 | NFR-01 | T-17 no horizontal scroll 320–1920 px; T-18 mobile menu; T-28 iPhone 13 / Pixel 7 | PASS |
| AC-15 | FR-12 | T-19 theme switch persists after reload, label updates | PASS |
| AC-16 | FR-14 | T-20 reduced motion: 0 sparkles, no animation; normal: ≤ 5 sparkles | PASS |
| AC-17 | FR-11 | T-06 privacy page reachable from footer, mentions 90 days | PASS |
| AC-18 | FR-13 | T-21 `/ru/abc` → 404 Russian page, `noindex`, link home | PASS |
| — | NFR-03 | T-22 axe; T-23 skip link + keyboard | PASS |
| — | NFR-04 | unit: no phone / e-mail / IIN / placeholders in content; T-27 no third-party requests | PASS |
| — | NFR-05 | T-24 headers, T-25 403 for internals, T-26 XSS, unit: SQL injection | PASS |
| — | NFR-06 | T-27 62 KB, 1 origin | PASS |
| — | NFR-07 | unit: identical JSON key structure kk/ru/en, no empty strings | PASS |
| — | NFR-08 | T-05 UTF-8 + Kazakh letters; T-28 devices; M-03 Firefox/Safari | PASS (Chromium) / manual pending |
| DoD | No broken links / assets | T-09 all internal URLs → 200; D-01 … D-03 fixed | PASS |

## 4. Executed test cases

| ID | Area | Test | Result | Evidence |
|---|---|---|---|---|
| T-01 | Navigation / i18n | Root redirects by Accept-Language | PASS | ru → 302 `/ru/`; de → 302 `/kk/` |
| T-02 | Content | Home shows name, role, intro, buttons | PASS | 0 console errors |
| T-03 | Navigation | 7 menu links scroll to their sections | PASS | after D-02 |
| T-04 | Language switching | Section kept on switch | PASS | `/kk/#projects`, `lang=kk` |
| T-04b | Language switching | Section on screen kept, stale `#hash` ignored (D-08) | PASS | `/en/#projects` |
| T-05 | Language switching | 3 versions: lang, charset, hreflang, translated UI | PASS | Kazakh letters present |
| T-06 | Language / links | Privacy page ru → en | PASS | |
| T-07 | Content | Education + ≥ 4 courses ×3 languages | PASS | |
| T-08 | Links | External links safe | PASS | 5 links |
| T-09 | Links / assets | All internal URLs 200 | PASS | 9 URLs |
| T-10 | Content / layout | Interests: 8 items visible at once as a list in kk/ru/en, no tabs | PASS | |
| T-11 | Error handling | Works without JavaScript | PASS | 390 px |
| T-12 | Forms | Client validation (kk) | PASS | `tests/artifacts/T-12-validation-kk.png` |
| T-13 | Forms | Server validation without JS | PASS | |
| T-14 | Forms | Successful submission stored | PASS | `tests/artifacts/T-14-success-ru.png` |
| T-15 | Error handling | Database down | PASS | |
| T-16 | Security | CSRF | PASS | |
| T-17 | Responsive | 320/360/768/1280/1920 px | PASS | |
| T-18 | Responsive / a11y | Floating menu: opens, closes, keyboard focus trapped inside, page behind inert (R-5) | PASS | `tests/artifacts/T-18-mobile-ru.png` |
| T-19 | Usability | Theme persistence | PASS | |
| T-20 | Accessibility | Reduced motion (normal mode: sparkle trail capped at 14) | PASS | |
| T-21 | Error handling | 404 page | PASS | |
| T-22 | Accessibility | axe-core: 5 pages × dark/light at 1280 px + dark at 390 px (R-2) | PASS | 0 serious/critical |
| T-23 | Accessibility | Skip link | PASS | |
| T-24 | Security | Headers + cookie flags | PASS | |
| T-25 | Security | Internal files blocked | PASS | 403 |
| T-26 | Security | XSS in form | PASS | |
| T-27 | Performance / privacy | Weight < 200 KB incl. font, no third parties | PASS | |
| T-28 | Browser compatibility | iPhone 13, Pixel 7 emulation | PASS | screenshots |
| D-01…D-03 | Regression | Re-run after each fix | PASS | |
| M-01…M-06 | Manual | See §5 | _to fill_ | |
| P-01…P-08 | Deployed site | See §6 | _to fill after deployment_ | |

## 5. Manual user testing (with another person)

Tester: **_name / role (e.g. classmate, KBTU)_** · Date: **_dd.12.2026_** · Device: **_phone model + browser_**
Method: the tester receives only the URL and the tasks below, thinks aloud; the author observes and
does not help. Record time, problems and quotes.

| ID | Task for the tester | Expected | Observed | Pass? |
|---|---|---|---|---|
| M-01 | "Find where Malika studies and her major" (phone, Kazakh) | Found in ≤ 2 taps | | |
| M-02 | "Switch the site to English while you are in Projects" | Stays in Projects | | |
| M-03 | Open the site in Firefox and Safari (or iPhone) and look through all sections | Same layout, no broken parts | | |
| M-04 | "Send Malika a message" — first with a wrong e-mail, then correctly | Clear error, then success | | |
| M-05 | "Use only the keyboard (Tab/Enter) to reach the contact form and the LinkedIn link" | Possible, focus always visible | | |
| M-06 | "Read the Kazakh text in Courses and Plans — does anything sound unnatural?" | Natural Kazakh | | |

Tester's comments: _…_

Defects found by the tester and fixes: add rows to §7 (D-04 …).

## 6. Deployed-site checks (Vercel, HTTPS)

Run after deployment (see `docs/06-deployment.md`). URL: **https://malika-imekeshova.vercel.app**

| ID | Check | Result |
|---|---|---|
| P-01 | `http://` redirects to `https://`, padlock shown, no mixed content | |
| P-02 | `/` redirects to a language; `/kk/`, `/ru/`, `/en/` open with correct Kazakh/Cyrillic letters | |
| P-03 | All 7 menu links, language switcher on home, privacy and 404 pages | |
| P-04 | CSS, JS, favicon load (DevTools → Network: no 404) | |
| P-05 | Contact form: invalid input errors; valid message appears in the private Blob store (Vercel → Storage) | |
| P-06 | Mobile layout on a real phone (menu, language switch, form) | |
| P-07 | `/app/config.php`, `/content/ru.json` → 403 Forbidden | |
| P-08 | Security headers present (DevTools → Network → Response headers: CSP, X-Frame-Options) | |

## 7. Defect log

| ID | Found by | Description | Cause | Correction | Commit | Retest |
|---|---|---|---|---|---|---|
| D-01 | T-12 (automated) | Pressing "Send" right after typing an invalid e-mail did nothing: the click was lost. | Validation on `blur` inserted the error text, moving the submit button down between mouse-down and mouse-up. | Field errors on blur only after the first submit attempt; submit always validates all fields. | `40b6c51` | T-12, T-13 PASS |
| D-02 | T-03 (automated) | Menu links stopped 148 px below the header, leaving an empty gap. | `scroll-padding-top: 84px` on `html` **and** `scroll-margin-top: 64px` on sections were added together. | One offset equal to the header height (64 px). | `da36b09` | T-03 PASS |
| D-03 | html-validate | `aria-label` used on `<ul class="lang-switch">` (invalid ARIA). | Label on a non-landmark element. | Language switcher wrapped in `<nav aria-label="…">`. | `c6154df` | validator 0 errors, T-22 PASS |
| D-04 | T-17 (automated, after redesign) | On 320 px screens the privacy page scrolled sideways by 111 px. | The new 40 px glowing title "Конфиденциальность" is one long word wider than the screen. | Titles may break long words (`overflow-wrap: break-word; hyphens: auto; max-width: 100%`). | see git log | T-17 PASS |
| D-05 | T-18 (automated, iteration 3) | On phones the full-screen menu flashed open for ~0.5 s on page load. | The `js` class was added by the deferred script, so the overlay first rendered in its no-JS state and then faded out. | `js` class set in the `<head>` inline script before first paint; reveal animations use a separate `js-ready` class set by `main.js`, so text is never hidden if the script fails. | see git log | T-18, T-11 PASS |
| D-06 | Author (preview) + T-19 | After switching to the light theme and then changing the language, the page came back dark. | The theme was kept only in `localStorage`, which is blocked in sandboxed previews (and in some private modes). | Internal links carry `?theme=light`; the head script reads the URL first, then storage. T-19 now blocks `localStorage` and switches language. | see git log | T-19 PASS |
| D-07 | html-validate (iteration 5) | `aria-label` on the new `<ul class="interest-grid">` (same mistake as D-03). | Copied the label from the old tab list. | Removed; the section heading names the list. | see git log | validator 0 errors |
| D-08 | Author (preview) + new test T-04b | Switching the language sent the visitor to the end of the page. | The language link reused the URL `#hash` from an earlier menu click (e.g. `#contact`) even after scrolling elsewhere; the switcher also sat only at the top of the page. | Link uses the section currently on screen (tracked by IntersectionObserver); switcher is a fixed corner capsule; smooth scrolling starts only after load. | see git log | T-04, T-04b PASS |
| D-09 | T-03 (automated) | With "reduce motion" on, the page still scrolled smoothly. | `html.smooth` (added after load) had higher specificity than the reduced-motion rule. | Reduced-motion rule now targets `html, html.smooth`. | see git log | T-03 PASS |
| D-10 | Agentic review R-1 | A quick resubmit after a server error was silently dropped while "Thank you!" was shown. | Time trap restarted on every re-render. | See review R-1. | see git log | unit test PASS |
| D-11 | Agentic review R-2 | Language links had no accessible name on phones. | Full name hidden with `display:none`. | See review R-2. | see git log | T-22 @390 px PASS |
| D-12 | T-02 + html-validate (iteration 7) | Browser console error and invalid HTML after redrawing the butterflies. | A closing quote was lost in an SVG `d` attribute during the edit. | Quote restored. | see git log | T-02, validator PASS |
| D-13 | Exploratory check at 768 px (iteration 9) | The new constellation crossed the intro text of Subjects on tablets. | Hidden only below 720 px. | Hidden below 900 px. | see git log | screenshot 768/1024 px, T-17 PASS |
| D-14 | Exploratory check (iteration 9) | The long Kazakh hero text was still appearing word by word after 3.5 s. | Fixed 0.03 s step per word. | Step capped so any text finishes in about 1.3 s. | see git log | T-02, T-20 PASS |
| D-15 | Manual test | _to fill_ | | | | |

Test-environment issues (not product defects): Playwright's stability check repeatedly restarted
CSS smooth scrolling on long jumps; tests that measure or click far down the page run with
`reducedMotion: 'reduce'`, which the site itself honours (instant scrolling).

## 8. Security and dependability review

| Topic | Implementation | Verified by |
|---|---|---|
| HTTPS | `.htaccess` 301 redirect to HTTPS (also honours `X-Forwarded-Proto`); HSTS header when on HTTPS; session cookie `Secure` on HTTPS | P-01 |
| Input validation | Server: `validate_contact()` length/e-mail rules, control characters stripped; client: same rules in `main.js` | unit, T-12, T-13 |
| Output encoding | Every template value through `e()` (`htmlspecialchars`, UTF-8) | T-26, unit |
| SQL | PDO prepared statements, emulation off | unit (injection string stored as text) |
| CSRF | Per-session 256-bit token, `hash_equals`, rotated after success | T-16, unit |
| Spam | Honeypot, 3 s time trap kept across re-renders (R-1), 1 message / 60 s per session, max 3 per IP hash per 10 min (R-3) | unit |
| CSP / headers | CSP with per-request nonce (no inline styles/scripts otherwise), `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy`, `Permissions-Policy` | T-24 |
| Secret handling | Vercel: Blob token, IP salt and session key only in encrypted environment variables; MySQL mode: credentials only in `public/app/config.php` — git-ignored, folder denied by `.htaccess` / `api/index.php`; `config.example.php` has placeholders | `.gitignore`, T-25, `git log -p` contains no credentials |
| Internal files | `/app/`, `/content/`, dotfiles, `*.json/*.sql/*.md` → 403 | T-25 |
| Authentication | Not used (design decision D3) — no credentials to steal on this site | — |
| Privacy | IP stored only as HMAC-SHA256 with a required secret salt (R-8); messages older than 90 days purged on each insert (R-4) | unit |
| Graceful failure | DB errors logged with `error_log`, visitor sees translated message; uncaught exceptions → generic 500 page; `display_errors=0` | T-15 |
| Backup of source files | Git history on GitHub (`Imekeshova/personal-website`) and locally, Vercel deployment history (rollback), source archive submitted as 02_Source, copy on the author's computer | `git log`, `git tag`, release script |
