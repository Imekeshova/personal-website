# T3. Software design

## 1. Sitemap

```
/                      → 302 redirect to /kk/, /ru/ or /en/ (Accept-Language, default kk)
├── /kk/   /ru/   /en/           Home (one page, 7 sections)
│     ├── #about                  01 About me (hero)
│     ├── #education              02 Education
│     ├── #subjects               03 Courses
│     ├── #projects               04 Projects
│     ├── #interests              05 Interests (4 tabs)
│     ├── #plans                  06 Plans
│     └── #contact                07 Contact (GitHub + form)
├── /kk/privacy/  /ru/privacy/  /en/privacy/     Privacy statement
├── POST /{lang}/contact          Form handler → 303 redirect back to /{lang}/#contact
└── anything else                 404 page (language from URL prefix if present)
```

## 2. Low-fidelity wireframes

Desktop (≥ 860 px):

```
┌────────────────────────────────────────────────────────────────────────┐
│ ✦ MI   About Education Courses Projects Interests Plans Contact │kk ru en│ ☾ │
├────────────────────────────────────────────────────────────────────────┤
│  01 · About                                    .   ✦                   │
│  Hi, I'm                                    ╭───────────╮              │
│  MALIKA Imekeshova   (accent gradient)     (  ── ✦ ──   )  orbit art    │
│  Information Systems · KBTU                  ╰───────────╯     glow ◐   │
│  Intro paragraph                                                        │
│  [ See projects ]  ( Write to me )                                      │
│  smaller paragraphs (about me)                                          │
├────────────────────────────────────────────────────────────────────────┤
│  02 · Education                                                         │
│  ┌ timeline ─────────────────┐  ┌ favourite course card ─────────────┐ │
│  │ 2024 — now  KBTU, IS, 3rd  │  │ Software Engineering …            │ │
│  │ School     Kokshetau       │  └────────────────────────────────────┘ │
│  └────────────────────────────┘                                         │
├────────────────────────────────────────────────────────────────────────┤
│  03 · Courses     [card] [card]                                         │
│                   [card] [card]                                         │
├────────────────────────────────────────────────────────────────────────┤
│  04 · Projects    [ project card: tag, title, text, tech, links ] ×3    │
├────────────────────────────────────────────────────────────────────────┤
│  05 · Interests 🦋   (Football) (Formula 1) (Music) (Films)             │
│                       ┌ panel text ───────────────────────────────┐    │
├────────────────────────────────────────────────────────────────────────┤
│  06 · Plans       [ QA & testing ]  [ Cybersecurity ]                  │
├────────────────────────────────────────────────────────────────────────┤
│  07 · Contact  ☄    text + GitHub link   │  form: name / e-mail / msg   │
├────────────────────────────────────────────────────────────────────────┤
│ © 2026 …  · Privacy · AI note                              Back to top ↑ │
└────────────────────────────────────────────────────────────────────────┘
```

Mobile (< 860 px):

```
┌──────────────────────────┐
│ ✦ MI      kk ru en ☾  ☰ │  ← ☰ opens vertical nav
├──────────────────────────┤
│ 01 · About               │
│ Hi, I'm                  │
│ MALIKA                   │
│ Imekeshova               │
│ IS · KBTU                │
│ intro…                   │
│ [ See projects ]         │
│ ( Write to me )          │
│      ╭─────╮ orbit art   │
│      ( ─✦─ ) (smaller)   │
├──────────────────────────┤
│ cards in one column      │
│ tabs scroll horizontally │
│ form fields full width   │
└──────────────────────────┘
```

## 3. Architecture

Classic server-rendered PHP site with a front controller. No framework, no database for content.

```
Browser ──HTTPS──► Apache (.htaccess: force HTTPS, block /app /content, front controller)
                        │
                        ▼
                   index.php ──► app/router.php  resolve_route(path, method)
                        │            │
                        │            ├─ home / privacy / 404 ─► app/view.php render(template, data)
                        │            │                              ├─ app/i18n.php load_content(lang) ◄─ content/{kk,ru,en}.json
                        │            │                              └─ app/templates/*.php
                        │            └─ POST contact ─► app/contact.php validate → save (PDO) ─► MySQL
                        └─ app/security.php: CSP nonce, security headers, session, CSRF
Static: assets/css/style.css, assets/js/main.js, assets/img/favicon.svg
```

### Page / component structure

| Component | File | Responsibility |
|---|---|---|
| Front controller | `public/index.php` | Entry point; error handling; dispatch |
| Router | `public/app/router.php` | Pure function: URL + method → route array (unit-tested) |
| i18n | `public/app/i18n.php` | Load JSON content, detect language, URLs for alternates |
| Security | `public/app/security.php` | Headers, CSP nonce, secure session cookie, CSRF |
| Contact | `public/app/contact.php` | Normalize, validate, rate-limit, store messages |
| View | `public/app/view.php` | Escaping helper `e()`, template rendering |
| Layout | `public/app/templates/layout.php` | `<head>`, header, nav, language switcher, theme toggle, footer |
| Pages | `home.php`, `privacy.php`, `notfound.php` | Page bodies |
| Content | `public/content/*.json` | All texts per language (separate from presentation) |
| Styles | `public/assets/css/style.css` | Design tokens for dark/light themes, layout, components |
| Behaviour | `public/assets/js/main.js` | Theme toggle, menu, tabs, form validation, sparkle cursor, reveal |

### Navigation

Sticky header with 7 anchor links (`/{lang}/#section`, so they also work from the privacy and 404
pages). Below 860 px the links collapse behind a menu button (`aria-expanded`). Without JavaScript
the nav is always visible (progressive enhancement). Each section has `scroll-margin-top` so the
sticky header does not cover headings. A skip link jumps to `<main>`.

### Language-switching mechanism

- Language is part of the URL path (`/kk/`, `/ru/`, `/en/`) — every language version is a real,
  shareable, indexable page.
- `index.php` reads the first path segment; the router validates it against `['kk','ru','en']`.
- The server renders the whole page from `content/{lang}.json` and sets `<html lang>`,
  `<title>`, `<meta name="description">`, `og:locale`, and `<link rel="alternate" hreflang>`.
- The switcher links point to the same page in other languages; a small script appends the current
  `#hash`, so the visitor stays in the same section. The current language has `aria-current="true"`
  and `lang` attributes on each link so screen readers pronounce the names correctly.
- `/` redirects using `Accept-Language` (q-values respected, `kz` treated as `kk`).

### Storage approach

| Data | Where | Why |
|---|---|---|
| Site texts | JSON files in the repository | Versioned in Git, reviewed like code, no DB needed |
| Contact messages | MySQL table `contact_messages` (InfinityFree) via PDO prepared statements | The only dynamic data; hosting provides MySQL |
| Theme preference | `localStorage` (`theme`) | Per-visitor convenience, no server state |
| CSRF token, form timestamp, rate-limit time, flash messages | PHP session (cookie `mi_sid`, HttpOnly, Secure, SameSite=Lax) | Form protection |
| DB credentials | `public/app/config.php` (git-ignored, web access denied) | Secrets outside Git |

## 4. Design decisions and trade-offs

**D1. Server-rendered PHP with JSON content instead of a JS framework (React/Vue) or a static
generator.**
- Pros: InfinityFree runs PHP natively (no build step, no Node on the server); every language
  version is real HTML (good for SEO, no-JS users and screen readers); content is separated from
  presentation; tiny page weight.
- Cons: Templates are less component-oriented than React; no hot reload; PHP must be learned for the
  defence. Accepted because the site is small and hosting constraints dominate.

**D2. Language in the URL path (`/ru/`) instead of a cookie or JavaScript toggle on one URL.**
- Pros: shareable links in a specific language; correct `lang`/metadata per page; works without JS;
  search engines index each language (`hreflang`).
- Cons: three URLs to test; requires a rewrite rule in `.htaccess`. Mitigated by a single
  front-controller rule and automated tests for all three paths.

**D3. No authentication.**
- The brief makes authentication optional and gives no credit for cosmetic logins. A real login
  would require password storage, brute-force protection, session hardening and a threat model for
  a site that has nothing private to protect.
- Trade-off: no private gallery; in exchange the attack surface is only the contact form, which is
  protected with CSRF, honeypot, time trap, rate limit, validation and prepared statements.

**D4. Contact form with database storage instead of `mailto:` or a third-party form service.**
- Pros: the author's e-mail stays private; no third-party processor of visitors' data; testable
  validation.
- Cons: the author must read messages in phpMyAdmin (free hosting cannot send e-mail). Accepted.

**D5. Hand-made SVG/CSS decoration and system fonts instead of images, icon fonts or CSS frameworks.**
- Pros: originality (no copied assets), no licences to track, < 150 KB page, themeable via CSS
  variables, crisp on any screen.
- Cons: more manual CSS; less pixel-identical typography across OSes. Accepted for minimalism.

## 5. Reuse and licences

| Reused component | Where | Licence |
|---|---|---|
| PHP 8 standard library (PDO, sessions, `random_bytes`, `hash_hmac`) | server | PHP License |
| Apache `mod_rewrite` | hosting | Apache 2.0 |
| Playwright (tests only, not deployed) | `tests/` | Apache 2.0 |
| axe-core (tests only, not deployed) | `tests/` | MPL 2.0 |
| html-validate (tests only, not deployed) | `tests/` | MIT |

No third-party code, fonts, icons or images are deployed. Project code: MIT (see `LICENSE`).
Site texts: © Malika Imekeshova, all rights reserved.

## 6. Visual design system

Mood: night sky, lavender light, white glints (inspired by a music poster and space/butterfly mood
board; nothing copied). Minimal layout: lots of dark space, one bright glow at the top right, one
weaker cold glow at the bottom left.

| Token | Dark (default) | Light |
|---|---|---|
| `--bg` page | `#0C0C10` | `#F8F7FC` |
| `--surface` header/sections | `#13131D` | `#F0EEF8` |
| `--card` | `#1C1C2A` | `#FFFFFF` |
| `--card-hover` | `#252538` | `#F3F0FF` |
| `--text` | `#F7F6FF` | `#1B1926` |
| `--muted` | `#C1BED2` | `#615D72` |
| `--line` | `#38374C` | `#DCD8E9` |
| `--input-line` | `#77748D` | `#89829C` |
| `--link` | `#BCB5FF` | `#6047A8` |
| `--btn` / `--btn-text` | `#B8AFFF` / `#171426` | `#624AA8` / `#FFFFFF` |
| `--btn-hover` | `#CDC6FF` | `#503992` |
| `--focus` | `#D8D3FF` | `#7054C2` |
| `--glow` | `#A49BFF` | `#C5BAFF` |
| `--sparkle` / halo | `#FFFFFF` / `#B8AFFF66` | `#FFFFFF` / `#8068C280` |

Typography: system stack `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`
(supports Kazakh Cyrillic). H1 `clamp(40px, 6vw, 80px)`/600/-0.04em; section titles 28–40 px;
body 16–18 px / 1.55; cards: radius 20 px, 1 px border.
