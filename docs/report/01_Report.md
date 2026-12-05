<!-- Source of 01_Report.pdf. Built by scripts/build-report.js (directives: ::fig, ::pair, ::svg, ::pre, {{…}}). -->

::meta

# Software Engineering — TSIS #01

## Vibe-Coded Personal Website

### Task #01: Requirements baseline and Agile plan

Before generating any code I fixed the audience, goals, scope, constraints, risks and exclusions, and gave
every requirement a stable ID. The website is a one-page personal site in Kazakh, Russian and English
with a separate privacy page and a 404 page. [1, 2]

**Audience and user goals**

| Audience | Goal | What the site gives |
|---|---|---|
| Teacher / teaching assistants | Check that every TSIS #01 requirement is met | Clear sections, three languages, privacy page, link to the evidence |
| Classmates and teammates | See my projects and find my GitHub | Projects with my role, technologies and safe links |
| Internship mentors (QA, security, backend) | Understand my interests quickly | Short introduction, courses, projects, plans, contact form |
| Kazakh-, Russian- or English-speaking visitors | Read everything in their language | Language switch on every page, complete translations |

**Scope, constraints and exclusions.** In scope: home page with seven sections (About → Education →
Courses → Projects → Interests → Future → Contact), privacy page, 404 page, `/kk/ /ru/ /en/`,
dark and light theme, contact form with private storage, deployment to a free subdomain over HTTPS
(planned on InfinityFree, finally on Vercel — decision D7). Constraints: free hosting only (no `mail()`;
InfinityFree: Apache, PHP 8, MySQL, no Node.js, no SSH, no cron; Vercel: serverless PHP, no shared disk),
nothing is bought, deadline 06.12.2026, one person, no private identifiers, address, phone, grades or
documents. Excluded on purpose: login and private areas (decision D3), blog, CMS, analytics, ads,
third-party cookies, e-mail notifications.

**Risks**

| ID | Risk | Mitigation |
|---|---|---|
| R-01 | Oversharing personal data | Classification table (Task #02), automated scan for phone/e-mail patterns |
| R-02 | Wrong or unnatural Kazakh translation | I review every Kazakh string; key-parity test across kk/ru/en |
| R-03 | Hosting specifics break routing | PHP front controller, one rewrite rule, deployed-site checklist P-01…P-08 |
| R-04 | AI invents facts | `AGENTS.md` forbids invented facts; all facts come from me; review step |
| R-05 | Spam through the form | CSRF, honeypot, time trap, per-session and per-IP limits |
| R-06 | Database password leaks to Git | `config.php` git-ignored, only `config.example.php` committed |
| R-07 | Design too similar to a classmate's site | Own palette, own SVG art, own layout and texts; nothing copied |

**Functional requirements**

| ID | Requirement | Priority |
|---|---|---|
| FR-01 | Home shows my name, programme, short introduction and two buttons (Projects, Contact). | Must |
| FR-02 | Complete kk/ru/en versions under `/kk/ /ru/ /en/`; `/` redirects by `Accept-Language` (default kk). | Must |
| FR-03 | Language switch on every page opens the same page and the same section in the chosen language. | Must |
| FR-04 | Education: KBTU, Information Systems, year of study, previous school. | Must |
| FR-05 | At least 4 completed courses with an accurate description. | Must |
| FR-06 | Projects with description, my role, technologies and safe links (`rel="noopener noreferrer"`). | Must |
| FR-07 | All eight interests at once as a simple list, no tabs or clicking. | Must |
| FR-08 | "Future" section: QA and testing, cybersecurity. | Must |
| FR-09 | Contact: GitHub and LinkedIn links and a form (name, e-mail, message) validated on client and server and stored in the DB. | Must |
| FR-10 | Translated validation and status messages (success, invalid, expired session, rate limit, unavailable). | Must |
| FR-11 | Privacy page: what is stored, why, how long; AI assistance disclosed. | Must |
| FR-12 | Dark (default) and light theme, remembered in the browser. | Should |
| FR-13 | Translated 404 page with links home in all languages. | Should |
| FR-14 | Decorative animations are disabled when the visitor prefers reduced motion. | Could |

**Non-functional requirements**

| ID | Category | Requirement | Measured by |
|---|---|---|---|
| NFR-01 | Responsiveness | No horizontal scroll from 320 to 1920 px; usable phone navigation | T-17, T-18, T-28 |
| NFR-02 | Usability | Any section in ≤ 2 clicks; language switch keeps the section | T-04, T-04b, M-01, M-02 |
| NFR-03 | Accessibility | WCAG 2.1 AA: landmarks, one `h1`, skip link, visible focus, contrast ≥ 4.5:1, correct `lang` | axe (T-22), T-23, M-05 |
| NFR-04 | Privacy | No phone, address, IDs, grades, documents; no analytics or third-party cookies; IP only as salted hash; messages deleted within 90 days | Unit scan, T-27, R-4 test |
| NFR-05 | Security | HTTPS only, CSP with nonce, escaping, prepared statements, CSRF, secrets outside Git, internal folders blocked | T-16, T-24, T-25, T-26, unit |
| NFR-06 | Performance | No frameworks, one self-hosted font, page < 200 KB, continuous animations only `transform`/`opacity` | T-27 |
| NFR-07 | Maintainability | Content in one JSON per language, identical keys, README + AGENTS.md | Unit key-parity test |
| NFR-08 | Compatibility / i18n | UTF-8; Kazakh letters ә ғ қ ң ө ұ ү һ і render; Chromium, Firefox, Safari | T-05, T-28, M-03, P-02 |
| NFR-09 | Dependability | DB failure never breaks the page; friendly message, errors logged not shown | T-15 |

**User stories and acceptance criteria (Given / When / Then)**

| Story | AC | Given / When / Then (short) | Req. |
|---|---|---|---|
| US-01 Quick introduction (teacher) | AC-01 | Given `/ru/` loads, then name, programme, intro and both buttons are visible | FR-01 |
| | AC-02 | Given `/`, when the browser prefers Russian → `/ru/`; unsupported language → `/kk/` | FR-02 |
| US-02 Reading in my language | AC-03 | Given `/en/#projects`, when I click "Қазақша", then `/kk/#projects` opens with `lang="kk"` and Kazakh texts | FR-02, FR-03 |
| | AC-04 | Given the Russian privacy page, when I click "English", then the English privacy page opens | FR-03 |
| US-03 Education and courses (mentor) | AC-05 | Given Education, then KBTU, IS, 3rd year since 2024 and the previous school are shown | FR-04 |
| | AC-06 | Given Courses, then ≥ 4 courses with descriptions in each language | FR-05 |
| US-04 Checking projects (classmate) | AC-07 | When I click a project link, it opens in a new tab with `rel="noopener noreferrer"`; technologies shown | FR-06 |
| US-05 Browsing interests | AC-08 | Given Interests in any language, then all eight interests are visible at once as a list | FR-07 |
| | AC-09 | Given JavaScript is disabled, then all interest texts and the navigation are readable | FR-07 |
| US-06 Contacting the author | AC-10 | When I submit an empty name, bad e-mail and 3-character message, then 3 translated errors, focus on the first | FR-09, FR-10 |
| | AC-11 | Given valid data, then the message is stored and a translated success message is shown | FR-09, FR-10 |
| | AC-12 | Given the DB is down, then "temporarily unavailable", my text kept, no technical error | FR-10, NFR-09 |
| | AC-13 | Given a POST without a valid CSRF token, then nothing is stored and "session expired" is shown | NFR-05 |
| US-07 Comfortable viewing (phone, night) | AC-14 | Given 360 px, then no horizontal scroll and the menu button opens navigation | NFR-01 |
| | AC-15 | When I switch to the light theme, it stays after reload and language switch | FR-12 |
| | AC-16 | Given reduced motion, then no sparkles or orbit animation | FR-14 |
| US-08 Trust and privacy | AC-17 | When I click "Privacy" in the footer, the page in the same language explains data, 90 days, cookies, AI | FR-11 |
| | AC-18 | Given `/ru/abc`, then HTTP 404 and a Russian 404 page with a link home | FR-13 |

**Prioritized backlog (MoSCoW) and iterations**

| # | Item | Priority | Iteration | Status |
|---|---|---|---|---|
| B-01 | Requirements, content inventory, privacy assessment | Must | 1 | Done |
| B-02 | Sitemap, wireframes, UML, architecture | Must | 1 | Done |
| B-03 | Front controller, routing, three JSON content files | Must | 1 | Done |
| B-04 | Home sections with real content | Must | 1 | Done |
| B-05 | Contact form: validation, CSRF, DB storage | Must | 1 | Done |
| B-06 | Privacy page, 404 page | Must | 1 | Done |
| B-07 | Visual design, dark/light | Should | 1–9 | Done |
| B-08 | Accessibility pass | Must | 2 | Done |
| B-09 | Sparkle cursor, reveals, reduced motion | Could | 2–5 | Done |
| B-10 | Automated tests and traceability | Must | 2, 9 | Done |
| B-11 | Manual test with another person | Must | 10 | {{STATUS_MANUAL}} |
| B-12 | Agentic code review and fixes | Must | 7 | Done (12 / 1 / 1) |
| B-13 | Deploy, deployed-site checks, tag v1.0 | Must | 10 | {{STATUS_DEPLOY}} |

| Iteration | Goal | Checkpoint / review | What changed after it |
|---|---|---|---|
| 1 | Requirements, design, first working version (tag `v0.1`) | CP#01 requirements, CP#02 design, CP#03 prototype | Contact form added (brief asks for a contact method without exposing data) |
| 2–6 | Design iterations after my reviews of the preview | My review after each iteration | Continuous night sky, side navigation, flowing light, intro animation, Manrope font, interests as a list; D-04…D-09 fixed |
| 7 | Agentic review + new hero | Review R-1…R-14 | 12 accepted / 1 corrected / 1 rejected; portal draft **rejected by me** and kept on branch `draft-iteration-7` |
| 8 | Sharp butterflies, LinkedIn, richer sections | My review | Sections 2–7 get the hero's visual language |
| 9 | Full bug check, big section numbers removed | My review | D-13, D-14 fixed; documentation aligned with the final site |
| 10 | Launch | CP#04 quality, CP#05 launch | GitHub repository; hosting moved to Vercel (D7) with Blob storage and an encrypted session cookie (+8 unit tests); manual test and deployed-site checks |

### Task #02: Content, privacy and ethics

All texts live in `public/content/kk.json`, `ru.json` and `en.json` with the same key structure (checked
by an automated test). Every item has me as the source and owner. [2]

| Section | Content (kk / ru / en: all ✔) | Source / owner |
|---|---|---|
| Meta, header, footer | Titles, descriptions, navigation, language names, theme labels, skip link, AI note | Me |
| About | Name, programme, introduction, two buttons | Me |
| Education | KBTU, Information Systems, 3rd year since 2024, School-Gymnasium No. 17 (Kokshetau), favourite course | Me |
| Courses | Software Engineering, OOP, Cybersecurity Fundamentals, Web Development | Me |
| Projects | Lunokadr, Internet Banking (team, my role only), PawMatch | Me; links to my own public work |
| Interests | Languages, soft skills, walks, films, restaurants, football, Formula 1, music | Me |
| Future | QA and testing, cybersecurity | Me |
| Contact, privacy, 404 | GitHub and LinkedIn links, form texts and 7 messages, privacy statement, 404 text | Me |

| Visual asset | Source | Owner / licence |
|---|---|---|
| Atom-like plasma sphere, butterflies, orbit, planets, constellation, comet, icons, favicon | Inline SVG/CSS drawn in code for this project | Me, MIT (code) |
| Manrope variable font (self-hosted) | @fontsource-variable/manrope 5.1.1 | The Manrope Project Authors, SIL OFL 1.1 (licence file shipped) |
| Mood-board pictures, butterfly photo, reference sites | Used only as inspiration, **not published** | Third parties — nothing copied |
| Photographs, certificates, documents | None | — |

**Classification of personal details**

| Detail | Decision | Reason |
|---|---|---|
| Full name, home city (Kokshetau) | Public | Identifies the author; a city is not an address |
| University, major, year, admission year | Public | Required by the brief |
| Previous school (School-Gymnasium No. 17) | Public | Required by the brief; I decided to publish the number |
| GitHub, LinkedIn, project links | Public | Professional links to my own work |
| Hobbies, club, music, films | Public | Chosen by me |
| Personal e-mail | Private | Replaced by the contact form |
| Phone, home address, IIN / student ID, grades, documents | Omitted | Forbidden by the brief |
| Photos of me or of other people; teammates' names | Omitted | Not needed; no permission required because nothing is published |
| Visitors' messages (name, e-mail, text) | Private (DB only) | Used only to reply; deleted after 90 days |
| Visitor IP address | Not stored — only an HMAC-SHA256 hash with a secret salt | Spam protection without personal data |

**Privacy and ethical risk assessment**

| Risk | Assessment | Controls |
|---|---|---|
| Oversharing | Medium → Low | Classification above; automated scan for phone/e-mail/ID patterns; no photos |
| Copyright | Low | Only original SVG/CSS; the only third-party asset is the OFL font; mood-board images not published |
| False claims | Medium → Low | `AGENTS.md` forbids invented facts; every statement from me; no unverified achievements |
| Bias in generated text | Medium | Neutral factual tone; I reviewed Kazakh and Russian texts; AI use disclosed in footer and privacy page |
| Account security | Medium | Unique passwords and 2FA for Vercel and GitHub; secrets only in Vercel's encrypted environment variables (git-ignored `config.php` in MySQL mode); no passwords in the submission |
| Visitors' data | Low | Minimal fields, purpose and 90-day retention stated, HTTPS, no third-party processors |
| Hosting provider | Low | Privacy page (kk/ru/en): "The site is hosted on Vercel's free Hobby plan and form messages are kept in a private Vercel Blob store; Vercel may keep its own technical request logs." |

**Contact method.** No e-mail address or phone number is published. Visitors use my GitHub or LinkedIn
profile or the contact form; messages are stored in a private Vercel Blob store (deleted after 90 days)
and read by me in the Vercel dashboard.

### Task #03: Software design and UML

**Sitemap and wireframes.** One home page per language with seven anchored sections, a privacy page,
the form handler and a 404 page. The low-fidelity wireframes below were approved before coding; the
final layout keeps the same order of content blocks (visual changes: Task #04, Screenshots 1–2). [2]

::svg diagrams/sitemap.svg | Sitemap (source: docs/diagrams/sitemap.mmd)

::wire

**Architecture.** A classic server-rendered PHP site with a front controller; no framework, no database
for content. `index.php` → `app/router.php` (pure function `resolve_route`, unit-tested) → `app/view.php`
renders `app/templates/*.php` with texts from `content/{lang}.json`; `POST /{lang}/contact` →
`app/contact.php` (validate → rate-limit → save through a `MessageStore`: private Vercel Blob, or MySQL via
PDO on Apache hosting); `app/security.php` sets the CSP nonce, security headers, session and CSRF. On
Vercel, `vercel.json` sends `/assets/*` to the CDN and every other request to `api/index.php`, which
blocks `/app`, `/content` and dotfiles (like `.htaccess` on Apache) and runs `index.php`.

| Component | File | Responsibility |
|---|---|---|
| Front controller | `public/index.php` | Entry point, error handling, dispatch |
| Router | `app/router.php` | URL + method → route (pure, unit-tested) |
| i18n | `app/i18n.php` | Load JSON content, detect language, alternate URLs |
| Security | `app/security.php` | Headers, CSP nonce, session (encrypted cookie on Vercel), CSRF |
| Contact | `app/contact.php` | Normalise, validate, rate-limit, store (Blob or PDO), purge after 90 days |
| Vercel entry | `vercel.json`, `api/index.php`, `api/config.vercel.php` | PHP runtime, routes, 403 rules, real client IP, config from environment variables |
| View / templates | `app/view.php`, `templates/*.php` | Escaping helper `e()`, layout, home, privacy, 404 |
| Content | `content/*.json` | All texts per language, separate from presentation |
| Styles / behaviour | `assets/css/style.css`, `assets/js/main.js` | Theme tokens, layout, animations; theme, menu, form validation, reveals |

**Navigation, language switching and storage.** Desktop: a quiet rail of numbered section dots on the
right; phones: a floating menu button that opens the same seven links (focus trap, Escape). Languages
and theme sit in a small fixed capsule in the top-right corner, so the language can be changed from
any place. The language is part of the URL path; the server renders the whole page from the matching
JSON and sets `<html lang>`, title, description and `hreflang` alternates; the switch links keep the
section that is currently on screen. Storage: texts in JSON files under Git; contact messages as private
JSON files in Vercel Blob with a 90-day TTL (MySQL table via prepared statements on Apache hosting); theme
in `localStorage` (and `?theme=` in links); CSRF token and form timers in the PHP session — on Vercel an
encrypted, authenticated cookie because serverless instances share no disk (HttpOnly, Secure,
SameSite=Lax); secrets only in environment variables or the server-side `config.php`.

::svg diagrams/use-case.svg | Use-case view (sources: use-case.puml, use-case.mmd)

::svg diagrams/sequence-contact.svg | Sequence: sending the contact form (sources: sequence-contact.puml, .mmd)

::svg diagrams/component.svg | Component diagram (sources: component.puml, component.mmd)

**Design decisions and trade-offs**

| ID | Decision | Benefit | Trade-off |
|---|---|---|---|
| D1 | Server-rendered PHP + JSON content instead of React/Vue or a static generator | Runs on any PHP hosting, real HTML per language, works without JS, tiny pages | Less component-oriented templates; I must explain PHP at the defence |
| D2 | Language in the URL path instead of a cookie or JS toggle | Shareable, indexable pages with correct `lang`; works without JS | Three URLs to test; one rewrite rule |
| D3 | No authentication | No cosmetic login; attack surface is only the protected form | No private gallery |
| D4 | Form stored privately by the site instead of `mailto:` or a form service | My e-mail stays private; no form-service processor; testable | Messages are read in the hosting dashboard (no e-mail on free hosting) |
| D5 | Hand-made SVG/CSS decoration instead of images, icon fonts or CSS frameworks | Original, no licences to track, themeable, crisp | More manual CSS |
| D6 | Self-hosted Manrope variable font instead of system fonts | Same look everywhere incl. Kazakh letters; no third-party request | ~41 KB of font files; licence file must be shipped |
| D7 | Hosting on Vercel Hobby instead of the planned InfinityFree (iteration 10) | Auto-deploy from GitHub, HTTPS out of the box, no browser-check page, deployment history and rollback | No native PHP and no shared disk: community runtime `vercel-php`, private Blob storage, encrypted cookie session — extra code with 8 unit tests; MySQL mode kept |

**Reuse and licences.** Deployed third-party code: none. Deployed third-party asset: Manrope font
(SIL OFL 1.1). Development only (not deployed): Playwright (Apache 2.0), axe-core (MPL 2.0),
html-validate (MIT), marked (MIT), Mermaid (MIT). Project code: MIT (`LICENSE`); site texts © me.

### Task #04: Implement the vibe-coded solution

I used **Claude Code** (cloud session in the Claude app; model `claude-opus-5-5`) as the vibe-coding
platform. The first prompt with real content gave the agent my facts, the section structure and the
mood board; the agent worked inside the repository and followed `AGENTS.md`. The prompt and its result are
in 03_AI_Evidence (prompt 3). [4]

::quote Build the site with this structure: About → Education → Subjects → Projects → Interests → Plans → Contacts. Show skills through subjects and projects. Put a Kazakh / Russian / English switch at the top. Use the text below for the Russian version and translate it for the other two languages. Keep the design minimalist and use the attached mood board. Work inside the repository, follow AGENTS.md, write automated tests and fix every defect they find. [content of all seven sections + mood-board image]

Source: initial implementation prompt (with my content of all seven sections and one mood-board image), 02.12.2026.

::pair screenshots/v0.1-desktop-ru-dark.png | First usable output, tag v0.1 (commit a5ddad6): correct, but generic || screenshots/final-02-desktop-ru-hero.png | Final version: one continuous night sky, atom-like sphere with notes

**Repository.** Git repository `personal-website` on GitHub (<https://github.com/Imekeshova/personal-website>)
with {{COMMITS}} meaningful commits (one per feature, fix or document), tags `v0.1` (first usable output)
and `v1.0` (submitted release), and the rejected draft on branch `draft-iteration-7`. It is also
submitted as 02_Source (complete source, README, AGENTS.md, diagram sources, licence, and the full commit
history in `docs/evidence/git-log.txt`). [2]

| File / folder | Purpose |
|---|---|
| `README.md` | What the site is, structure, how to run, test, deploy, where each TSIS task is documented |
| `AGENTS.md` | Instructions for AI agents: scope, commands, conventions, acceptance criteria, hard rules (no invented facts, no private data, no secrets) |
| `public/` | The site: front controller, PHP code, JSON content, assets |
| `api/`, `vercel.json` | Vercel entry point, configuration from environment variables, routes |
| `docs/` | Requirements, privacy, design, diagrams (`*.puml`, `*.mmd`), testing, AI log, review, deployment, report sources |
| `tests/`, `scripts/` | Unit, end-to-end, accessibility and security tests; dev server, release, screenshots, report build |

**Inspection of generated files.** I did not accept the generated code blindly. Removed or corrected:
an unused content key and hard-coded links (R-12), the PHP version header (R-11), placeholder text
(an automated test fails on "lorem", "TODO", "TBD" or `[field]` placeholders in the content), a fake success message after a
quick resubmit (R-1), and several statements in the documents that no longer matched the site
(iteration 9). There are no runtime dependencies: `package.json` holds development tools only, and
nothing from `node_modules` is deployed. No secrets are in Git (`git log -p` contains no credentials).

### Task #05: Three-language experience

| Check | Implementation | Evidence |
|---|---|---|
| Complete versions | All texts, navigation, buttons, form labels, 7 validation/status messages, titles and meta descriptions in kk/ru/en | Unit: identical key structure, no empty strings |
| Switch from every page | Capsule on home, privacy and 404 pages; the switch keeps the section on screen | T-04, T-04b, T-06, Screenshot 3 |
| Language declaration | `<html lang>`, `hreflang` alternates, `og:locale`, `lang` on each language link | T-05 |
| UTF-8 and Kazakh letters | `<meta charset="utf-8">`, JSON in UTF-8, Manrope with cyrillic-ext glyphs (ә ғ қ ң ө ұ ү һ і) | T-05, Screenshots 1, 4, 11 |
| Translation review | Kazakh and English drafted with AI from my Russian text, then reviewed by me; consistent terms ("Болашақта / В будущем / Future") | M-06 |

::pair screenshots/final-01-desktop-kk-hero.png | Kazakh version /kk/ || screenshots/final-03-desktop-en-hero-light.png | English version /en/, light theme

::pair screenshots/final-13-desktop-kk-education.png | Education in Kazakh || screenshots/final-11-mobile-kk-hero.png | Kazakh on iPhone 13 (emulated)

### Task #06: Testing, security and quality

**Approach.** Plain PHP unit tests for the server logic; Playwright end-to-end tests against the PHP
dev server (Chromium, plus iPhone 13 and Pixel 7 emulation); axe-core for WCAG 2.1 AA; html-validate
for markup; manual tests with another person; deployed-site checks after upload. [3]

| Suite | Command | Result ({{BUILD_DATE}}) |
|---|---|---|
| Unit (router, i18n, validation, CSRF, SQL injection, spam limits, retention, privacy scan, Blob storage, encrypted session cookie) | `php tests/unit.php` | **58 / 58 passed** |
| End-to-end, accessibility, security | `npm test` | **29 / 29 passed** |
| Markup | `npx html-validate tests/artifacts/html/*.html` | **0 errors** |
| Accessibility (axe-core) | part of T-22: 3 languages × 2 themes at 1280 px + 390 px | **0 serious / critical** |
| Exploratory (iteration 9) | 7 pages × 6 widths (320–1920 px) × 2 themes: console errors, failed requests, overflow, clipped text, links | 2 defects found and fixed (D-13, D-14) |

::pre evidence/e2e-output.txt | Captured output of npm test (end-to-end suite), 05.12.2026

**Requirements traceability (acceptance criterion → test → result)**

| AC | Req. | Test(s) | Result |
|---|---|---|---|
| AC-01 | FR-01 | T-02 name, role, intro, buttons | PASS |
| AC-02 | FR-02 | T-01 redirect by `Accept-Language`; unit: 6 detect_lang cases | PASS |
| AC-03 | FR-02, FR-03 | T-04 `/en/#projects` → `/kk/#projects`; T-04b stale hash ignored; T-05 three versions | PASS |
| AC-04 | FR-03 | T-06 privacy ru → en | PASS |
| AC-05, AC-06 | FR-04, FR-05 | T-07 KBTU + 2024 and ≥ 4 courses in each language | PASS |
| AC-07 | FR-06 | T-08 new tab, `noopener noreferrer`, https, technologies | PASS |
| AC-08 | FR-07 | T-10 eight interests visible as a list, no tabs | PASS |
| AC-09 | FR-07 | T-11 JavaScript disabled: interests and navigation readable | PASS |
| AC-10 | FR-09, FR-10 | T-12 client errors (kk), focus; T-13 server errors without JS | PASS (after D-01) |
| AC-11 | FR-09, FR-10 | T-14 valid message stored, success shown; unit: stored row, CSRF rotation | PASS |
| AC-12 | FR-10, NFR-09 | T-15 DB down → friendly message, text kept, no stack trace | PASS |
| AC-13 | NFR-05 | T-16 forged CSRF → nothing stored; unit: honeypot, time trap, limits | PASS |
| AC-14 | NFR-01 | T-17 320/360/768/1280/1920 px; T-18 menu; T-28 devices | PASS |
| AC-15 | FR-12 | T-19 theme persists after reload and language switch | PASS (after D-06) |
| AC-16 | FR-14 | T-20 reduced motion: no sparkles, no running animations | PASS |
| AC-17 | FR-11 | T-06 privacy page from footer, mentions 90 days | PASS |
| AC-18 | FR-13 | T-21 `/ru/abc` → 404 Russian page, `noindex`, link home | PASS |
| NFR-03…07 | — | T-22 axe, T-23 skip link, T-24 headers, T-25 403, T-26 XSS, T-27 weight, unit parity | PASS |
| DoD | — | T-09 all internal URLs 200; P-01…P-08 on the hosted site | PASS / {{STATUS_DEPLOY}} |

**Executed test cases (selection of the 29 + 50).** T-01…T-09 navigation, languages, links and assets;
T-10, T-11 content and no-JS; T-12…T-16 forms, error handling and CSRF; T-17, T-18, T-28 responsive
layouts and device emulation; T-19, T-20 theme and reduced motion; T-21 404; T-22, T-23 accessibility
and keyboard; T-24…T-27 security headers, blocked internal files, XSS, page weight. The unit suite
adds router, language detection, validation, SQL injection (stored as text), honeypot, time trap,
per-session and per-IP rate limits, 90-day purge and weak-salt detection.

::pair screenshots/final-08-desktop-ru-form-errors.png | T-12/T-13: translated validation errors (ru) || screenshots/final-10-desktop-ru-404.png | T-21: translated 404 page

**Manual user testing.** Planned with another person who gets only the URL and the tasks, thinks aloud,
and is observed without help. Done so far: an AI-assisted walkthrough on the live site (ChatGPT, desktop
Chrome) plus my own check in Chrome with one real test message. The results below are labelled as such;
the independent human test is still pending.

| ID | Task for the tester | Expected | Observed / result |
|---|---|---|---|
| M-01 | Find where Malika studies and her major (phone, Kazakh) | ≤ 2 taps | {{M-01}} |
| M-02 | Switch to English while in Projects | Stays in Projects | {{M-02}} |
| M-03 | Look through all sections in Firefox and Safari / iPhone | Same layout | {{M-03}} |
| M-04 | Send a message: first wrong e-mail, then correct | Clear error, then success | {{M-04}} |
| M-05 | Keyboard only: reach the form and the LinkedIn link | Possible, focus visible | {{M-05}} |
| M-06 | Read the Kazakh texts — anything unnatural? | Natural Kazakh | {{M-06}} |

Tester: {{TESTER}}.

**Defects and corrections**

| ID | Found by | Defect | Cause → correction | Retest |
|---|---|---|---|---|
| D-01 | T-12 | "Send" click lost after typing a bad e-mail | Blur error moved the button → errors on blur only after the first submit | T-12, T-13 PASS |
| D-02 | T-03 | Sections stopped 148 px too low | Two scroll offsets added → one offset | T-03 PASS |
| D-03 | html-validate | `aria-label` on a `ul` | Wrapped in `nav` with the label | validator PASS |
| D-04 | T-17 | Privacy page scrolled sideways at 320 px | Long one-word title → titles may break words | T-17 PASS |
| D-05 | T-18 | Mobile menu flashed on load | `js` class set too late → set in `<head>` before first paint | T-18, T-11 PASS |
| D-06 | Me + T-19 | Light theme lost after language switch | Storage blocked in previews → theme also carried in links | T-19 PASS |
| D-07 | html-validate | `aria-label` on the interests list | Copied label → removed | validator PASS |
| D-08 | Me + T-04b | Language switch jumped to the end of the page | Old `#hash` reused → link uses the section on screen | T-04, T-04b PASS |
| D-09 | T-03 | Smooth scrolling ignored reduced motion | Selector specificity → rule targets `html.smooth` too | T-03 PASS |
| D-10 | Review R-1 | Quick resubmit dropped while "Thank you!" shown | Time trap restarted on re-render → kept once per form | unit PASS |
| D-11 | Review R-2 | Language links unnamed on phones | Name hidden with `display:none` → visually-hidden pattern | T-22 @390 px PASS |
| D-12 | T-02 + validator | Console error after redrawing butterflies | Lost quote in an SVG path → restored | T-02 PASS |
| D-13 | Exploratory, 768 px | Constellation crossed the Subjects intro | Hidden only < 720 px → hidden < 900 px | T-17 + screenshots |
| D-14 | Exploratory | Long Kazakh intro still appearing after 3.5 s | Fixed per-word delay → step capped (~1.3 s total) | T-02, T-20 PASS |
| D-15 | M-06 Kazakh review (AI-assisted) | Calques in Subjects and Future ("ойлау тәсіліме", "әрекетін", "карточкаларын", "жаттықтырғым", "бөтен операциялар") | Literal translation from Russian → natural wording | T-05, unit PASS |

**Security and dependability**

| Topic | Implementation | Verified by |
|---|---|---|
| HTTPS | `.htaccess` 301 to HTTPS (honours `X-Forwarded-Proto`), HSTS, `Secure` session cookie | P-01 |
| Input validation | Server `validate_contact()` (lengths, e-mail, control characters); client gives the same limits from PHP constants | unit, T-12, T-13 |
| Output encoding / SQL | Every value through `e()`; PDO prepared statements, emulation off | T-26, unit |
| CSRF / spam | 256-bit token, `hash_equals`, rotated; honeypot, 3 s time trap, 1 msg/60 s per session, 3 per IP hash per 10 min | T-16, unit |
| Headers | CSP with per-request nonce, `X-Frame-Options: DENY`, `nosniff`, `Referrer-Policy`, `Permissions-Policy`, no `X-Powered-By` | T-24 |
| Secret handling | DB credentials only in server-side `config.php` (git-ignored, web access denied); weak IP salt refused | T-25, unit |
| Authentication | Not used (D3) — nothing to steal | — |
| Graceful failure | DB errors logged, visitor sees a translated message; `display_errors=0`; generic 500 page | T-15 |
| Backup of source files | Git history, tags `v0.1`/`v1.0`, release zip, 02_Source archive, copy on my computer | `git log`, release script |

### Task #07: AI workflow and agentic code review

**AI-use record.** Platform: Claude Code (cloud session), model `claude-opus-5-5` for all coding,
testing and review work; a general-purpose chat assistant was used once before the project for a
colour palette (its output is used in prompt 2). Context engineering: every request gave the agent
the assignment PDF, my real data, the palette, the mood board and references; the agent worked inside
the repository with `AGENTS.md` (scope, commands, conventions, hard rules) and the requirement IDs.
03_AI_Evidence contains all {{EXCHANGES}} prompts with their results and my
evaluation; the table below is the summary. [4]

| Date | Phase | Prompt summary | Output used | Problems found | My changes / verification |
|---|---|---|---|---|---|
| 02.12 | Planning | Assignment PDF: explain what must be done | Breakdown of 8 tasks and the package | — | Compared with the slides |
| 02.12 | Implementation | My facts + mood board: build it, minimalist | Requirements, design, UML, PHP site, kk/en, tests | Generic look; school without number | v0.1 tagged; texts checked against my data |
| 02.12 | Testing + debugging | Agent wrote and ran unit, e2e, axe, validator | 50 unit + 29 e2e tests | D-01…D-03 | Each fix re-tested |
| 02.12 | Refactoring (design) | "Looks like AI slop", references, "gradient must float" | Iterations 2–6 | D-04…D-09 | Reviewed every preview myself |
| 02.12 | Review | Independent review agent (read-only) | 14 findings | R-1 silent data loss, R-2 unnamed links | 12 accepted, 1 corrected, 1 rejected |
| 02.12 | Refactoring | Portal draft → "terrible" → back to the sphere | New sphere, butterflies | AI built what I wrote, not what I imagined | Draft rejected, kept on a branch |
| 02.12 | Refactoring | "Make the butterflies SHARP" | Sharp wings, LinkedIn | AI first announced ROUND wings | I interrupted and repeated |
| 05.12 | Testing + report | Re-check all bugs, remove numbers, report like Practice #12 | Bug check, this report | D-13, D-14, outdated docs | Fixed; all suites green |

**Agentic code review.** A separate Claude Code sub-agent with no edit rights reviewed commit `689af3a`
against requirements, security (OWASP basics), accessibility (WCAG 2.1 AA) and maintainability. It read
the code, ran the unit tests, probed a dev server with `curl` and ran Playwright + axe at 390 px. I
re-checked the evidence of every important finding before deciding. [5]

| # | Finding | Severity | Decision | Reason / fix |
|---|---|---|---|---|
| R-1 | Resubmit within 3 s after a server error: "Thank you!" shown, nothing stored | High | **Accepted** | Silent data loss. Time trap kept once per form; too-fast submit shows "please wait"; regression test |
| R-2 | Language links have no accessible name ≤ 1080 px | High | **Accepted** | Reproduced with axe at 390 px; visually-hidden name; T-22 now also at 390 px |
| R-3 | Rate limit per session only | Medium | **Accepted** | Max 3 messages per IP hash per 10 min; test with 5 fresh sessions |
| R-4 | 90-day deletion promised but not enforced | Medium | **Accepted** | Purge after each insert; test |
| R-5 | Mobile menu does not move or trap focus | Medium | **Accepted** | Focus moves in, Tab cycles, page behind `inert`, Escape returns |
| R-6 | Client and server validation differ | Medium | **Corrected** | Not copying PHP's e-mail rules to JS; instead limits come from PHP constants and JS counts code points; server stays authoritative |
| R-7 | Reveals animate `filter: blur()` against NFR-06 | Medium | **Rejected** | The blur-in was my explicit wish; it runs once per element, not continuously; NFR-06 wording corrected instead |
| R-8 | Weak or placeholder IP salt accepted | Medium-low | **Accepted** | Form refuses to store with a weak salt; test; deployment checklist |
| R-9 … R-14 | Live-region semantics, no-JS fallback, `X-Powered-By`, stale keys/docs, missing tests, `blockquote` misuse | Low | **Accepted** | Fixed as described in `docs/05-agentic-review.md` |

Result: 12 accepted, 1 corrected (R-6), 1 rejected (R-7) — the brief requires at least 3 / 1 / 1. After
the fixes: 50 / 50 unit, 29 / 29 e2e, 0 validator errors, 0 serious axe violations.

### Task #08: Deployment, launch evidence and reflection

**Deployment.** Nothing is bought: free GitHub repository, free Vercel Hobby plan, free `vercel.app`
subdomain with automatic HTTPS, free private Vercel Blob store. InfinityFree was planned, but the brief
allows any free tool and Vercel deploys every `git push` automatically, has HTTPS out of the box and no
browser-check page for visitors (decision D7). Steps: push the repository to GitHub → import it in
Vercel (framework "Other"; `vercel.json` selects the PHP runtime and the routes) → add the environment
variables `IP_SALT`, `SESSION_SECRET`, `BASE_URL` → create a private Blob store and connect it (adds
`BLOB_READ_WRITE_TOKEN`) → redeploy → run the checks below. The InfinityFree (MySQL) steps are kept in
the appendix of `docs/06-deployment.md`; the code supports both. [6]

| Launch evidence | Value |
|---|---|
| Public URL | {{URL}} |
| Source | https://github.com/Imekeshova/personal-website |
| Final commit / release tag | {{COMMIT}} / {{TAG}} |
| Launch date | {{LAUNCH_DATE}} |
| Hosting | Vercel Hobby (free), PHP runtime `vercel-php@0.9.0`, private Vercel Blob, HTTPS |

| ID | Deployed-site check | Result |
|---|---|---|
| P-01 | `http://` redirects to `https://`, padlock, no mixed content | {{P-01}} |
| P-02 | `/` redirects to a language; `/kk/ /ru/ /en/` show Kazakh and Cyrillic letters correctly | {{P-02}} |
| P-03 | All 7 menu links, language switch, privacy and 404 pages | {{P-03}} |
| P-04 | CSS, JS, font, favicon load (no 404 in DevTools → Network) | {{P-04}} |
| P-05 | Form: errors for invalid input; valid message appears in the private Blob store | {{P-05}} |
| P-06 | Mobile layout on a real phone (menu, language switch, form) | {{P-06}} |
| P-07 | `/app/config.php`, `/content/ru.json` → 403 Forbidden | {{P-07}} |
| P-08 | Security headers present (CSP, X-Frame-Options) | {{P-08}} |

::deployed

**Hosting limitations.** No e-mail sending, so messages are read in the Vercel dashboard; serverless
PHP has a short cold start after a pause; `vercel-php` is a community runtime, pinned to one version;
the per-session limit lives in an encrypted cookie, so the per-IP limit (3 messages per 10 minutes) is
the real spam protection; Vercel keeps its own request logs (stated on the privacy page).

::pair screenshots/final-05-desktop-en-projects.png | Projects (en) || screenshots/final-06-desktop-kk-interests.png | Interests (kk)

::pair screenshots/final-14-desktop-en-future-light.png | Future (en), light theme || screenshots/final-07-desktop-ru-contact.png | Contact with GitHub and LinkedIn (ru)

::pair screenshots/final-09-desktop-ru-privacy.png | Privacy statement (ru) || screenshots/final-12-mobile-ru-menu.png | Mobile menu with section numbers (ru)

::reflection

::appendixA

::appendixB
