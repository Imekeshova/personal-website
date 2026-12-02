# Malika Imekeshova — personal website

Three-language (Қазақша / Русский / English) personal website built for **Software Engineering —
TSIS #01 "Vibe-Coded Personal Website"** (KBTU). Dark "night sky" design with lavender light, white
sparkles and hand-drawn SVG decoration; light theme available.

- **Live site:** https://_____.freedev.app _(fill in after deployment)_
- **Stack:** PHP 8 (no framework) · HTML5 · CSS · vanilla JS · MySQL (contact form only)
- **Hosting:** InfinityFree free plan + free subdomain + HTTPS
- **AI tool:** Claude Code (model claude-opus-5-5) — see `docs/ai-log.md`

## Features
- Entry page `/`: choose Қазақша / Русский / English → portal transition into the site
- Sections: About → Education → Courses → Projects → Interests → Future → Contact; privacy page; 404 page
- Hero: outlined name lit by the pointer, light trail with butterflies flying along it
- Language in the URL (`/kk/`, `/ru/`, `/en/`), switcher on every page keeps the current section,
  correct `lang`, titles, descriptions and `hreflang`
- Contact form with client + server validation, CSRF, honeypot, rate limit, storage in MySQL
- Dark/light theme, sparkle cursor, reveal animations — all disabled with "reduce motion"
- Works without JavaScript; WCAG 2.1 AA checked with axe-core; ~62 KB per page; no third-party requests

## Repository structure
```
public/                 ← upload the contents to InfinityFree htdocs/
  index.php             front controller
  .htaccess             HTTPS redirect, deny internals, rewrite to index.php
  app/                  router, i18n, security, contact, view, templates/, config.example.php
  content/              kk.json, ru.json, en.json — all texts (content separated from presentation)
  assets/               css/style.css, js/main.js, img/favicon.svg
sql/                    schema.mysql.sql (hosting), schema.sqlite.sql (local tests)
docs/                   requirements, ethics, design, diagrams (*.puml), testing, AI log, review, deployment
tests/                  unit.php, e2e.js (Playwright + axe), dev-router.php, fixtures/
scripts/                dev.sh (local server), release.sh (zip for htdocs)
AGENTS.md               instructions for AI coding agents (scope, commands, conventions, acceptance)
```

## Run locally
Requirements: PHP ≥ 8.1 with `pdo_sqlite`; for tests also Node ≥ 18 and Playwright's Chromium.
```
scripts/dev.sh            # http://localhost:8080 with a local SQLite database
php tests/unit.php        # 50 unit tests
npm install && npm test   # 29 end-to-end / accessibility / security tests
npm run validate          # HTML validation of pages saved by the e2e run
scripts/release.sh v1.0   # dist/htdocs-v1.0.zip for upload
node scripts/screenshots.js && node scripts/build-report.js   # report PDFs into dist/submission/
```

## Deployment
See `docs/06-deployment.md` (InfinityFree account, MySQL table, `config.php`, HTTPS, checks).
`public/app/config.php` holds the database password **on the server only** — it is git-ignored.

## Documentation (for the report)
| File | Task |
|---|---|
| `docs/01-requirements.md` | T1 requirements, user stories, backlog, iterations |
| `docs/02-content-privacy-ethics.md` | T2 content inventory, privacy classification, risk assessment |
| `docs/03-design.md`, `docs/diagrams/*.puml` | T3 sitemap, wireframes, architecture, decisions, UML |
| `docs/04-testing.md` | T6 traceability, test cases, defects, security review |
| `docs/ai-log.md`, `docs/05-agentic-review.md` | T7 AI workflow and agentic review |
| `docs/06-deployment.md` | T8 deployment and launch evidence |

UML diagrams are PlantUML sources; render them at <https://www.plantuml.com/plantuml> or with the
VS Code PlantUML extension.

## Licence
Code: MIT (see `LICENSE`). Texts and personal information: © 2026 Malika Imekeshova, all rights reserved.
All graphics are original SVG/CSS made for this project; no third-party assets are shipped.
