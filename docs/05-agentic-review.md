# T7. Agentic code review

**Reviewer:** an independent Claude Code sub-agent (general-purpose, model `claude-opus-5-5`), started
with no edit rights ("review only, do not modify files"). · **Date:** 02.12.2026 ·
**Commit reviewed:** `689af3a` (iteration 6).

**Prompt given to the reviewer (exact core):**
> Review against four areas: 1. Requirements conformance (FR/NFR/AC) — anything claimed in docs that the
> code does not actually do. 2. Security (OWASP basics): XSS/escaping, CSRF, SQL injection,
> session/cookie flags, CSP correctness, secrets handling, .htaccess access rules, open redirects,
> header injection, error disclosure, rate limiting/spam, privacy. 3. Accessibility (WCAG 2.1 AA).
> 4. Maintainability. Output findings with id, area, severity, file:line, evidence (quote or command
> output you actually observed), why it matters, suggested fix. Only report things you verified.

The reviewer read the code, ran `php tests/unit.php`, probed a dev server with `curl`, and ran one
Playwright + axe check at 390 px. It returned 14 findings and 3 strengths.

> ⚠ Author: the decisions below were proposed by the AI. Read each one, re-check the evidence column
> yourself, and change any decision you disagree with — the brief requires that **you** verify.

## Decisions

| # | Finding (reviewer) | Severity | How it was verified | Decision | Reason / evidence | Fix |
|---|---|---|---|---|---|---|
| R-1 | After the server re-renders the form (expired session / invalid field / unavailable), the 3-second time trap restarts; a person who presses *Send* again within 3 s gets "Thank you!" but nothing is stored. | high | Reviewer reproduced with curl (row count 3 → 3). New unit test reproduces it. | **Accepted** | Silent data loss with a false success message. | Time trap starts once per form (`??=`), is cleared after a successful send; a too-fast submission now shows "please wait" instead of a fake success. Tests: "R-1 resubmit 1 s after a server error is stored", "too fast → please wait". |
| R-2 | On screens ≤ 1080 px the language links have no accessible name (`.lang-full` hidden with `display:none`, `.lang-short` is `aria-hidden`). | high | axe at 390 px reported `link-name` (serious ×3); our T-22 only ran at 1280 px. | **Accepted** | Screen-reader users could not identify the language links. | Full name kept in the accessibility tree with a visually-hidden pattern; T-22 now also runs at 390 px and on the entry page — 0 violations. |
| R-3 | Rate limit is per session only; three fresh cookie sessions from one IP stored three messages in 4 s. | medium | Reviewer's curl run; new unit test with 5 fresh sessions. | **Accepted** | The `ip_hash` column existed but was not used. | Max 3 messages per IP hash per 10 minutes, checked before insert. Test: "R-3 per-IP limit: only 3 of 5 stored". |
| R-4 | The privacy page promises deletion within 90 days, but only a commented SQL line exists (no cron on InfinityFree). | medium | Read `sql/schema.mysql.sql`. | **Accepted** | A privacy promise must be enforced by the system, not by memory. | Old messages are purged after every insert. Test: "R-4 retention: message older than 90 days is purged". |
| R-5 | Opening the mobile menu does not move focus into it; Tab goes to the hero button behind the overlay. | medium | Reviewer's Playwright run at 390 px. | **Accepted** | WCAG 2.4.3 focus order; keyboard users get lost. | Focus moves to the first link, Tab cycles inside the menu, `main`/header/footer get `inert`, Escape returns focus. T-18 extended with a keyboard check. |
| R-6 | Client and server validation are not identical (JS email regex accepts addresses PHP rejects; JS counts UTF-16 units, PHP code points; limits written in three places). | medium | Reviewer listed concrete inputs (`a@b..c`, 1001 emoji). | **Corrected** — accepted in a different form | Copying PHP's `FILTER_VALIDATE_EMAIL` rules into JS would be fragile. The server stays authoritative; the client only gives fast feedback. | Limits now come from the PHP constants (`data-*`, `minlength`/`maxlength`); JS counts code points (`Array.from`). The email regex stays simple on purpose; differences are caught by the server (T-13). |
| R-7 | Reveal animations transition `filter: blur()`, contradicting the "only transform/opacity" rule in NFR-06 and the CSS comment. | medium | Read `style.css`. | **Rejected** | The blur-in text was an explicit request of the author ("make the text appear beautifully"). It runs once per element for ~1 s, not continuously; continuous animations (sky, butterflies, trail) remain transform/opacity only. Measured frame pacing equals an empty page. | Documentation corrected instead of the effect: NFR-06 and the CSS header now say "continuous animations use only transform/opacity; one-time reveals may use a short blur". |
| R-8 | A missing or placeholder `ip_salt` is accepted silently; with a known key the IP hash can be brute-forced. | medium-low | Read `contact.php`, `config.example.php`. | **Accepted** | The privacy claim depends on a secret salt. | Weak/placeholder salt → form refuses to store (logs a warning). Test: "R-8 weak salts detected". Added to the deployment checklist. |
| R-9 | `role="alert"` combined with `aria-live="polite"`; after a server-side error, focus is not moved. | low | Read `home.php`. | **Accepted** | Conflicting live-region semantics; message may not be announced. | `aria-live` removed; on a server response focus moves to the first invalid field or to the status. |
| R-10 | If `main.js` fails to load, the mobile navigation is hidden by `.js` styles and cannot be opened. | low | Read layout and CSS. | **Accepted** | Contradicts "works without JavaScript". | The head script removes `.js` after 3 s if `main.js` never set `.js-ready`. |
| R-11 | `X-Powered-By: PHP/8.3.6` is sent; CSP allows `data:` images that are never used. | low | Reviewer saw the header with curl. | **Accepted** | Version disclosure; unnecessary CSP permission. | `header_remove('X-Powered-By')` + `.htaccess` `Header unset`; `data:` removed from `img-src`. T-24 still green. |
| R-12 | Stale artefacts: unused `interests.tabs_label` key, docs still describing tabs and a sticky header, GitHub URL hard-coded in the template. | low | grep. | **Accepted** | Docs must match the code for the defence. | Key removed, links moved to `content/*.json` (`contact.links`), docs updated (design §11). |
| R-13 | Missing tests for R-1, R-3, R-4, R-5, R-2 and validation parity. | low | — | **Accepted** | — | 4 unit tests and 2 e2e checks added (50 unit / 29 e2e). |
| R-14 | "Favourite course" is wrapped in `<blockquote>` though it is not a quotation. | low | Read `home.php`. | **Accepted** | Wrong semantics for screen readers. | Changed to `<div>`. |

**Summary:** 12 accepted, 1 corrected (R-6), 1 rejected (R-7) — the brief requires ≥ 3 / ≥ 1 / ≥ 1.

**Strengths noted by the reviewer:** all template output escaped with `e()`; PDO prepared statements
with emulation off; strict nonce-based CSP with no inline styles; defence in depth for internal
folders (verified 403 for `/app/`, `/content/`, `/.git/config`); pure, unit-tested router; PRG pattern
with 303 and CSRF rotation.

After applying the changes: `php tests/unit.php` → **50 / 50**, `npm test` → **29 / 29**,
html-validate → 0 errors, axe → 0 serious/critical (now also at 390 px).
