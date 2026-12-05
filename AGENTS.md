# AGENTS.md — instructions for AI coding agents

## Scope
Personal website of Malika Imekeshova (KBTU, Information Systems) for Software Engineering TSIS #01.
Three languages (kk, ru, en), dark/light themes, contact form, privacy page, 404 page.
Hosting: Vercel Hobby with the community PHP runtime `vercel-php` (serverless: no shared disk, no `mail()`),
contact messages in a private Vercel Blob store. The same code also runs on Apache + MySQL (InfinityFree).
Out of scope: authentication, CMS, analytics, ads, third-party scripts/fonts/CDNs, blog.

## Repository map
- `vercel.json`, `api/index.php`, `api/config.vercel.php` — Vercel entry point and env-based config
- `public/` — the site (on Apache hosting: the contents of `htdocs/`)
  - `index.php` — front controller (all page requests)
  - `.htaccess` — HTTPS redirect, deny `app/` and `content/`, rewrite to `index.php`
  - `app/` — PHP code: `router.php`, `i18n.php`, `security.php`, `contact.php`, `view.php`,
    `templates/`, `config.example.php` (copy to git-ignored `config.php`)
  - `content/{kk,ru,en}.json` — ALL user-visible text; identical key structure in every file
  - `assets/css/style.css`, `assets/js/main.js`, `assets/img/`
- `sql/schema.mysql.sql` — database table for contact messages (MySQL mode only)
- `docs/` — requirements, ethics, design, UML (`docs/diagrams/*.puml`), testing, AI log, review, deployment
- `tests/` — PHP unit tests, Playwright end-to-end tests, router for the PHP dev server
- `scripts/` — dev server, release packaging

## Commands
- Run locally: `scripts/dev.sh` → http://localhost:8080 (PHP built-in server + SQLite test DB)
- Unit tests: `php tests/unit.php`
- End-to-end + accessibility tests: `npm install && npm test` (needs the dev server running or starts it)
- HTML validation: `npm run validate`
- Release zip for htdocs: `scripts/release.sh` → `dist/htdocs-<version>.zip`

## Conventions
- Never hard-code user-visible text in templates or JS — add a key to all three JSON files.
- Kazakh text must use proper Kazakh letters (ә ғ қ ң ө ұ ү һ і); the author reviews every string.
- Escape every value in templates with `e()`. Never echo raw request data.
- SQL only through PDO prepared statements.
- No inline `<script>` without the CSP nonce, no `style="…"` attributes (CSP forbids them).
- No external requests (CDN, fonts, analytics). Decoration = hand-made SVG/CSS, `aria-hidden="true"`.
- Animations must respect `prefers-reduced-motion`.
- Small, meaningful commits in English, imperative mood ("Add contact form validation").

## Hard rules
- Do NOT invent facts about the author (achievements, grades, skills, dates). Use only `content/*.json`
  facts approved by the author. Ask if something is missing.
- Do NOT publish phone numbers, addresses, ID numbers, grades, documents or other people's data.
- Do NOT commit secrets. `public/app/config.php` is git-ignored.

## Acceptance criteria
The release is accepted when: all AC-01…AC-18 in `docs/01-requirements.md` pass (see traceability in
`docs/04-testing.md`), `php tests/unit.php` and `npm test` are green, axe reports 0 serious/critical
violations, and the deployed HTTPS site passes the checklist in `docs/06-deployment.md`.
