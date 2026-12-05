# T1. Requirements baseline and Agile plan

Project: personal website of Malika Imekeshova (KBTU, Information Systems, 3rd year)
Course: Software Engineering — TSIS #01 "Vibe-Coded Personal Website"
Status: baseline v1.0 (approved items are marked in the backlog)

## 1. Vision

A small, fast, three-language (Kazakh / Russian / English) personal website that presents my
education at KBTU, completed courses, projects, interests and future plans. It must look calm and
minimal (dark "night sky" theme with lavender light and white sparkles), work on phones and
desktops, and publish only information I chose to make public.

## 2. Target audience and user goals

| Audience | What they want | What the site gives them |
|---|---|---|
| Course teacher / teaching assistants | Check that every requirement of TSIS #01 is met | Clear sections, 3 languages, privacy page, link to repository and docs |
| Classmates and project teammates | See what I worked on, find my GitHub | Projects with roles, technologies and links |
| Potential internship mentors (QA / security / backend) | Understand my interests and skills quickly | Short intro, courses, projects, plans, contact form |
| Kazakh-, Russian- or English-speaking visitors | Read everything in their own language | Language switcher on every page, full translations |

## 3. Scope

In scope:
- One-page home with 7 sections: About → Education → Courses → Projects → Interests → Plans → Contact.
- Separate privacy page and a custom 404 page.
- Kazakh, Russian and English versions with their own URLs (`/kk/`, `/ru/`, `/en/`).
- Dark theme (default) and light theme with a toggle.
- Contact form with server-side validation that stores messages privately (MySQL on classic hosting,
  a private Vercel Blob store on Vercel).
- Deployment to a free subdomain over HTTPS (planned: InfinityFree; final: Vercel Hobby, decision D7).

## 4. Constraints

- Free hosting only. Planned host InfinityFree: Apache + PHP 8 + MySQL; no Node.js on the server, no PHP
  `mail()`, no SSH, no cron. Final host Vercel Hobby: serverless PHP, no shared disk, no `mail()`. Nothing
  may be bought (hosting, domain, AI subscriptions).
- Deadline: 06.12.2026 23:59:59. One-person project.
- No private identifiers, home address, phone number, grades or documents may be published.
- All text must be truthful; AI-generated wording must be reviewed by me.

## 5. Exclusions (explicitly out of scope)

- Login / authentication and private photo area (optional in the brief; excluded — see design decision D3).
- Blog, comments, CMS/admin panel, analytics, ads, third-party cookies, newsletters.
- Additional languages beyond kk/ru/en.
- Sending e-mail notifications (not supported by free hosting).

## 6. Risks

| ID | Risk | Probability | Impact | Mitigation |
|---|---|---|---|---|
| R-01 | Oversharing personal data | Medium | High | Content classification in `02-content-privacy-ethics.md`; review before each release |
| R-02 | Wrong or unnatural Kazakh translation | Medium | High | Author reviews every Kazakh string; key-parity automated test |
| R-03 | InfinityFree specifics (HTTPS proxy, `.htaccess`, DB host) break routing | Medium | Medium | Front controller in PHP, no dependency on server rewrites beyond one rule; deployed-site checklist |
| R-04 | AI invents facts (fabricated claims) | Medium | High | Only facts from my questionnaire; "no fabricated claims" rule in `AGENTS.md`; review step |
| R-05 | Spam through contact form | High | Low | CSRF token, honeypot, time trap, rate limit, server validation |
| R-06 | Secrets (DB password) leak to Git | Low | High | `config.php` is git-ignored, only `config.example.php` is committed |
| R-07 | Design too similar to a classmate's website | Low | Very high | Own palette, own SVG art, own layout and texts; nothing copied |

## 7. Functional requirements

| ID | Requirement | Priority |
|---|---|---|
| FR-01 | The home page shows my name, programme, a short introduction and two call-to-action buttons (Projects, Contact). | Must |
| FR-02 | The site provides complete Kazakh, Russian and English versions under `/kk/`, `/ru/`, `/en/`; the root URL `/` redirects to the best language from the browser's `Accept-Language` (default Kazakh). | Must |
| FR-03 | A language switcher (Қазақша / Русский / English) is present in the header of every page and opens the same page (and same section) in the chosen language. | Must |
| FR-04 | The Education section shows KBTU, the major (Information Systems), year of study and previous school. | Must |
| FR-05 | The Courses section lists at least 4 completed courses with an accurate one-paragraph description each. | Must |
| FR-06 | The Projects section shows each project with description, my role (where relevant), technologies and links that are safe to publish; external links open in a new tab with `rel="noopener noreferrer"`. | Must |
| FR-07 | The Interests section shows all interests at once as a simple list (title + one line): languages, soft skills, walks, films, restaurants, football, Formula 1, music. No tabs or clicking. | Must |
| FR-08 | The "Future" section ("В будущем" / "Болашақта") describes future study / career directions (QA and testing, cybersecurity). | Must |
| FR-09 | The Contact section shows professional links (GitHub, LinkedIn) and a contact form (name, e-mail, message) that validates input on the client and on the server and stores valid messages in the database. | Must |
| FR-10 | The form shows translated validation and status messages (success, invalid field, expired session, rate limit, service unavailable). | Must |
| FR-11 | A privacy page explains what data the site stores, why, for how long, and states that texts were prepared with an AI assistant and reviewed by the author. | Must |
| FR-12 | A visitor can switch between dark (default) and light themes; the choice is remembered in the browser. | Should |
| FR-13 | Unknown URLs show a translated 404 page with links back to the home page in all languages. | Should |
| FR-14 | Decorative animations (atom-like plasma sphere, drifting violet light, a few glassy butterflies, sparkle cursor, opening animation, reveals) are disabled or frozen when the user prefers reduced motion. | Could |

## 8. Non-functional requirements

| ID | Category | Requirement | How it is measured |
|---|---|---|---|
| NFR-01 | Responsiveness | Layout works without horizontal scrolling from 320 px to 1920 px width; navigation is usable on phones (menu button). | Playwright at 360, 768, 1280 px: `scrollWidth <= innerWidth` |
| NFR-02 | Usability | Any section is reachable in ≤ 2 clicks/taps from any page; language switch keeps the current section. | Manual test + e2e test |
| NFR-03 | Accessibility | WCAG 2.1 AA: semantic landmarks, one `h1`, skip link, visible focus, alt text / `aria-hidden` for decoration, contrast ≥ 4.5:1 for text, correct `lang` attribute. | axe-core: 0 serious/critical violations; manual keyboard test |
| NFR-04 | Privacy | No phone, address, ID numbers, grades or documents; no analytics, ads or third-party cookies; IP stored only as salted hash; messages deleted within 90 days. | Content review checklist; grep test for phone patterns; network test: only same-origin requests |
| NFR-05 | Security | HTTPS only; Content-Security-Policy with nonce; output escaping; prepared SQL statements; CSRF protection; secrets outside Git; internal folders not web-accessible. | Header test, 403 test for `/app/` and `/content/`, code review |
| NFR-06 | Performance | No frameworks; at most one self-hosted variable web font; total page weight < 200 KB; continuous animations use only `transform`/`opacity` (and SVG dash offsets on the hero sphere); one-time reveals may use a short blur (review R-7); Lighthouse Performance ≥ 90 on mobile. | Transfer size measured in e2e test |
| NFR-07 | Maintainability | Content stored in one JSON file per language, separate from templates and CSS; all three files have identical key structure; README and AGENTS.md explain structure and commands. | Automated key-parity test |
| NFR-08 | Compatibility / i18n | UTF-8 everywhere; Kazakh letters (ә ғ қ ң ө ұ ү һ і) render correctly; works in Chromium, Firefox and WebKit (Safari). | Chromium e2e + iPhone/Pixel emulation (T-28); Firefox and Safari checked manually (M-03); deployed-site check |
| NFR-09 | Dependability | Failure of the database never breaks the page: the form shows a friendly "temporarily unavailable" message; errors are logged, not displayed. | Test with DB disabled |

## 9. User stories and acceptance criteria

**US-01 — Quick introduction.** As a teacher, I want to see who the author is on the first screen, so that I immediately understand whose site it is.
- AC-01: **Given** I open `/ru/`, **when** the page loads, **then** I see the name "Малика Имекешова", the programme "Информационные системы · КБТУ", an introduction and buttons "Смотреть проекты" and "Написать мне". (FR-01)
- AC-02: **Given** I open `/`, **when** my browser prefers Russian, **then** I am redirected to `/ru/`; **when** it prefers an unsupported language, **then** I am redirected to `/kk/`. (FR-02)

**US-02 — Reading in my language.** As a Kazakh-speaking visitor, I want to switch the whole site to Kazakh from any page without losing my place.
- AC-03: **Given** I am on `/en/#projects`, **when** I click "Қазақша", **then** `/kk/#projects` opens, `<html lang="kk">`, and the title, navigation, buttons and section texts are in Kazakh. (FR-02, FR-03)
- AC-04: **Given** I am on the privacy page in Russian, **when** I click "English", **then** the English privacy page opens. (FR-03)

**US-03 — Understanding education and courses.** As a mentor, I want to see where and what the author studies.
- AC-05: **Given** the home page, **when** I open "Education", **then** I see KBTU, Information Systems, the 3rd year since 2024 and the previous school. (FR-04)
- AC-06: **Given** the Courses section, **when** it is displayed, **then** at least 4 courses with descriptions are shown in each language. (FR-05)

**US-04 — Checking projects.** As a classmate, I want to open the author's projects and repositories.
- AC-07: **Given** the Projects section, **when** I click a project link, **then** it opens in a new tab and the link has `rel="noopener noreferrer"`; every project shows technologies. (FR-06)

**US-05 — Browsing interests.** As a visitor, I want to see all of the author's interests at a glance without clicking.
- AC-08: **Given** the Interests section in any language, **when** it is displayed, **then** all eight interests (languages, soft skills, walks, films, restaurants, football, Formula 1, music) are visible at once as a list, without tabs or clicking. (FR-07)
- AC-09: **Given** JavaScript is disabled, **when** I open the Interests section, **then** all eight interest texts and the navigation are readable. (FR-07)

**US-06 — Contacting the author.** As a visitor, I want to send a message without seeing the author's e-mail address.
- AC-10: **Given** the contact form, **when** I submit it with an empty name, an invalid e-mail and a 3-character message, **then** the form is not sent and three translated error messages are shown next to the fields, with focus on the first invalid field. (FR-09, FR-10)
- AC-11: **Given** valid data, **when** I submit the form, **then** the message is stored in the database and a translated success message is shown. (FR-09, FR-10)
- AC-12: **Given** the database is unavailable, **when** I submit valid data, **then** I see "form is temporarily unavailable", my text is preserved and no technical error is displayed. (FR-10, NFR-09)
- AC-13: **Given** a POST without a valid CSRF token, **when** it reaches the server, **then** nothing is stored and the "session expired" message is shown. (FR-10, NFR-05)

**US-07 — Comfortable viewing.** As a phone user at night, I want a readable layout and a theme I prefer.
- AC-14: **Given** a 360 px wide screen, **when** I open any page, **then** there is no horizontal scroll and the menu button opens the navigation. (NFR-01)
- AC-15: **Given** the dark theme, **when** I press the theme button, **then** the light theme is applied and stays after reload. (FR-12)
- AC-16: **Given** "reduce motion" is enabled in the OS, **when** I move the mouse, **then** no sparkles or orbit animation are shown. (FR-14)

**US-08 — Trust and privacy.** As a visitor, I want to know what happens to my data.
- AC-17: **Given** any page, **when** I click "Privacy" in the footer, **then** a page in the same language explains stored data, retention (90 days), cookies and AI assistance. (FR-11)
- AC-18: **Given** an unknown URL such as `/ru/abc`, **when** I open it, **then** I get HTTP 404 and a Russian 404 page with a link home. (FR-13)

## 10. Prioritized backlog (MoSCoW)

| # | Item | Stories / reqs | Priority | Iteration | Status |
|---|---|---|---|---|---|
| B-01 | Requirements, content inventory, privacy assessment | all | Must | 1 | Done |
| B-02 | Sitemap, wireframes, UML, architecture | all | Must | 1 | Done |
| B-03 | Front controller, routing, three JSON content files | FR-02, FR-03, NFR-07 | Must | 1 | Done |
| B-04 | Home sections (About → Contact) with real content | FR-01, FR-04–FR-08 | Must | 1 | Done |
| B-05 | Contact form: validation, CSRF, DB storage | FR-09, FR-10 | Must | 1 | Done |
| B-06 | Privacy page, 404 page | FR-11, FR-13 | Must | 1 | Done |
| B-07 | Visual design: palette, glow, SVG art, dark/light | FR-12 | Should | 1 | Done |
| B-08 | Accessibility pass (skip link, focus, ARIA) | NFR-03 | Must | 2 | Done |
| B-09 | Sparkle cursor, reveal animations, reduced motion | FR-14 | Could | 2 | Done |
| B-10 | Automated tests + traceability table | NFR-01–NFR-09 | Must | 2 | Done |
| B-11 | Manual user test with another person, fixes | all | Must | 2 | Pending (author) |
| B-12 | Agentic code review, fixes | NFR-05, NFR-07 | Must | 2 | Done (12 accepted, 1 corrected, 1 rejected) |
| B-13 | Deploy (GitHub → Vercel), deployed-site checks, tag v1.0 | DoD | Must | 2 | In progress |

## 11. Iterations and supervision checkpoints

| Iteration | Goal | Backlog | Checkpoint | What changed after the checkpoint |
|---|---|---|---|---|
| 1 (02.12) | Baseline: requirements, design, first working version on kk/ru/en | B-01 … B-07 | CP#01 requirements, CP#02 design, CP#03 prototype | _to be filled by the author after the teacher's feedback_ |
| 2 (02.12) | Redesign after author feedback: continuous night sky, glowing titles, fewer boxes | B-07, B-09 | Author review of the preview | Darker sky, no borders, poster-like lettering, butterflies (see design §6) |
| 3 (02.12) | Second author feedback: navigation off the top, black edges, haze, mouse parallax | B-07, B-09 | Author review of the preview | Side rail / floating menu, haze + vignette, parallax, butterflies only in gutters (design §7) |
| 4 (02.12) | "The gradient must float beautifully" | B-07 | Author review of the preview | Flowing violet light in the background (design §8) |
| 5 (02.12) | Third author feedback: intro animation, smaller smooth blobs, text reveal, Manrope font, interests without tabs, theme bug | B-07, B-09 | Author review of the preview | See design §9; defect D-06 fixed |
| 6 (02.12) | Reference prompts as inspiration (not copies); language-switch jump bug | B-07, B-09 | Author review of the preview | Corner capsule for languages, framed contact, D-08 fixed (design §10) |
| 7 (02.12) | Fourth author feedback + agentic review: new atom-like sphere, glassy butterflies, interests as a list, "Future"; an entry-page/portal draft was built and **rejected by the author** (kept on branch `draft-iteration-7`) | B-07, B-09, B-12 | Author review + review R-1…R-14 | Design §11; review decisions in `05-agentic-review.md` |
| 8 (02.12) | Sharp butterflies, smaller name, LinkedIn; sections 2–7 made as rich as the first screen | B-07 | Author review of the preview | Design §12 |
| 9 (05.12) | Remove big section numbers (author); full bug check at 6 widths × 2 themes × 7 pages; docs aligned with the final site | B-07, B-10 | Author review | D-13, D-14 fixed; stale wording (tabs, cron) corrected |
| 10 (05–06.12) | Launch: GitHub repository, hosting moved to Vercel (D7), manual test, deployed-site checks | B-11, B-13 | CP#04 quality, CP#05 launch | Serverless support added (Blob storage, encrypted cookie session, 8 new unit tests); hosting text on the privacy page updated |

Changes already made inside iteration 1 (own review of the AI draft):
- Added a contact form (initial plan had only a GitHub link) because the brief asks for a contact
  method that does not expose unnecessary personal data and for form testing.
- School was first shown in a generalized form ("school-gymnasium, Kokshetau"); in iteration 7 the
  author confirmed that the number may be published ("School-Gymnasium No. 17, Kokshetau").
