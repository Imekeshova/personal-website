# T3. Software design

## 1. Sitemap

```
/                      → 302 redirect to /kk/, /ru/ or /en/ (Accept-Language, default kk)
├── /kk/   /ru/   /en/           Home (one page, 7 sections)
│     ├── #about                  01 About me (hero)
│     ├── #education              02 Education
│     ├── #subjects               03 Courses
│     ├── #projects               04 Projects
│     ├── #interests              05 Interests (list of 8)
│     ├── #plans                  06 Future ("В будущем")
│     └── #contact                07 Contact (GitHub, LinkedIn + form)
├── /kk/privacy/  /ru/privacy/  /en/privacy/     Privacy statement
├── POST /{lang}/contact          Form handler → 303 redirect back to /{lang}/#contact
└── anything else                 404 page (language from URL prefix if present)
```

## 2. Low-fidelity wireframes

These are the wireframes approved before coding (checkpoint #02). The final layout keeps the same
section order and content blocks; the visual changes of iterations 3–9 are listed in §§6–12.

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
│ interests as one list    │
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
                        │            └─ POST contact ─► app/contact.php validate → save ─► MessageStore: Vercel Blob (private) | MySQL via PDO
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
| Behaviour | `public/assets/js/main.js` | Theme toggle, mobile menu with focus trap, active section, form validation, sparkle cursor, reveal |

### Navigation

Final version: a quiet rail of numbered section dots on the right (desktop) with 7 anchor links
(`/{lang}/#section`, so they also work from the privacy and 404 pages); on phones the same links open
from a floating menu button (`aria-expanded`, focus trap). Languages and theme sit in a small fixed
capsule in the top-right corner (first version: a sticky header, replaced in iteration 6). Without JavaScript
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
| Contact messages | Vercel: private Blob store, one JSON file per message with a 90-day TTL. Apache hosting: MySQL table `contact_messages` via PDO prepared statements | The only dynamic data; one `MessageStore` interface, two implementations |
| Theme preference | `localStorage` (`theme`) | Per-visitor convenience, no server state |
| CSRF token, form timestamp, rate-limit time, flash messages | PHP session: on Vercel one encrypted cookie `mi_s` (libsodium), on Apache a session file (`mi_sid`); HttpOnly, Secure, SameSite=Lax | Form protection |
| Secrets (Blob token, IP salt, session key; DB password in MySQL mode) | Vercel environment variables / `public/app/config.php` (git-ignored, web access denied) | Secrets outside Git |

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
- Cons: the author must read messages in the hosting dashboard (Vercel Blob browser; phpMyAdmin in
  MySQL mode) — free hosting cannot send e-mail. Accepted.

**D5. Hand-made SVG/CSS decoration instead of images, icon fonts or CSS frameworks** (fonts: see D6).
- Pros: originality (no copied assets), no licences to track, < 150 KB page, themeable via CSS
  variables, crisp on any screen.
- Cons: more manual CSS; less pixel-identical typography across OSes. Accepted for minimalism.

**D7. Hosting: Vercel Hobby instead of the planned InfinityFree (iteration 10).**
- Pros: deploys automatically from the GitHub repository, HTTPS out of the box, no browser-check page
  for visitors, deployment history with logs and one-click rollback.
- Cons: Vercel has no native PHP and no shared disk — the community runtime `vercel-php` is used, form
  messages go to a private Blob store and the session lives in an encrypted cookie. The extra code is
  covered by 7 unit tests; the MySQL path was kept, so the site still runs on InfinityFree unchanged.

## 5. Reuse and licences

| Reused component | Where | Licence |
|---|---|---|
| PHP 8 standard library (PDO, sessions, `random_bytes`, `hash_hmac`) | server | PHP License |
| Apache `mod_rewrite` | hosting | Apache 2.0 |
| Playwright (tests only, not deployed) | `tests/` | Apache 2.0 |
| axe-core (tests only, not deployed) | `tests/` | MPL 2.0 |
| html-validate (tests only, not deployed) | `tests/` | MIT |
| Manrope variable font (latin, cyrillic, cyrillic-ext subsets; via @fontsource-variable/manrope 5.1.1) | `public/assets/fonts/` | SIL Open Font License 1.1 (`OFL-Manrope.txt` shipped next to the files) |

Apart from the Manrope font (OFL 1.1), no third-party code, icons or images are deployed. Project code: MIT (see `LICENSE`).
Site texts: © Malika Imekeshova, all rights reserved.

## 6. Visual design system (iteration 2 — after the author's feedback)

Author's feedback on the first version: "looks like AI slop — too many boxes, borders between parts,
cursor sparkles hardly visible; make it darker, one continuous page, glowing lettering like the poster,
colours that slowly shift, small flying butterflies, smooth transitions".

Changes:
- **One continuous sky** behind the whole page (`.sky`, fixed): near-black ground, three large colour
  glows (violet, cold blue, lilac — sampled from the poster, nebula and orb images) that slowly drift
  and cross-fade; two twinkling star fields; four small glass butterflies flying across with flapping wings.
- **No section borders**, transparent header (frosted only after scrolling), footer on the same sky.
- **Glowing titles** like the poster lettering: white → lavender gradient fill + soft violet bloom.
- **Fewer boxes**: courses as a numbered two-column list, projects as name + text columns, plans and
  interests as plain text; the contact form is the only glass panel.
- **Cursor**: trail of up to 14 white stars and round glints with violet halo + a soft light that
  follows the mouse; one burst per click / tap.
- **Transitions**: sections fade and rise in (1.1 s ease-out, staggered), the intro appears word by word,
  buttons glow on hover. Everything above is switched off with `prefers-reduced-motion`.

| Token | Dark (default) | Light ("lilac dawn") |
|---|---|---|
| `--bg` page | `#050409` night black | `#F3F0FB` |
| `--bg-2` sky top | `#0B0918` indigo night | `#E9E3FA` |
| `--text` | `#F4F1FF` | `#17132A` |
| `--muted` | `#B6B0CC` | `#4F4968` |
| `--link` | `#C9B8FF` | `#5536B0` |
| `--btn` / text | `#B9A8FF` / `#12091F` | `#5B3FC4` / `#FFFFFF` |
| glow colours | violet `#7B5CFF`, blue `#5C78FF`, lilac `#C996FF` | softer versions |
| title fill | `#FFFFFF → #E6DDFF → #A996FF` + violet bloom | `#2A1A66 → #7457D6` |

Typography: system stack `-apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif`
(supports Kazakh Cyrillic). Name in the hero `clamp(54px, 9vw, 128px)`/600/-0.05em; section titles
34–60 px; body 17 px / 1.6. Performance rule: only `transform` and `opacity` are animated
(no animated blur filters), so the moving sky stays smooth on phones.

## 7. Iteration 3 — after the author's second feedback

Feedback: "remove the menu bar at the top, put navigation somewhere else, blended into the background;
the background must be really black with black edges, slowly shifting violet haze, no small star dots;
butterflies must never fly over the text; something should react to the mouse; everything very smooth".

| Change | How | Why / trade-off |
|---|---|---|
| Navigation moved out of the header | Desktop ≥ 1240 px: fixed rail of 7 dots on the right edge, labels slide in on hover (active label always shown only ≥ 1500 px so it never touches text). Smaller screens: floating round glass button bottom-right → full-screen overlay menu with staggered fade. | Page reads as one surface; trade-off: labels are hidden until hover on mid-size laptops (dots + `aria-label` on the nav keep it accessible, links keep their text for screen readers). |
| Header | Only the star mark, languages (text with glow on the current one) and the theme icon; no bar, not sticky. | Nothing sits between the sky and the content. |
| Background | Base `#020104`, four large violet/lilac radial wisps that drift, rotate and fade in and out over 40–64 s; radial vignette that always ends in pure black at the edges; star dots removed. | Only `transform`/`opacity` are animated → smooth on phones. |
| Mouse | The haze field and the hero orbit follow the pointer with eased parallax (factor 0.045 per frame, 3D tilt up to 8°); soft light under the cursor; sparkle trail. Off for touch and reduced motion. | — |
| Butterflies | 3 butterflies fly only in the empty side gutters (centre of the gutter), the right one only below the navigation rail; hidden below 1400 px where the gutters are too narrow. | Measured: 0 overlaps with the content column or the rail in 240 samples at 1440 and 1920 px. |

## 8. Iteration 4 — flowing gradient

Feedback: "the gradient background should float beautifully". The CSS wisps faded in and out too
slowly and at times nothing moved. Replaced by a canvas "liquid" gradient (`initFlow` in `main.js`):
five colour blobs (violet, lilac, indigo, orchid, blue) travel along looping sine paths (periods
≈ 13–28 s), breathe in size, blend with `screen` and follow the mouse slightly; drawn at 1/6 of the
screen resolution (soft, ~60 fps, pauses in hidden tabs, static frame with reduced motion; the CSS
wisps remain as the no-JS fallback). Readability check: the brightest background behind the hero
paragraph over 30 s was measured at 75/255 → text contrast ≥ 5.1:1 (muted text raised to `#D0CBE2`,
plus a soft dark text shadow).

## 9. Iteration 5 — opening animation, typography, smoother sky

Feedback: "blobs too big, make them smaller and smoother; add an opening animation; remove the 'MI'
mark; theme resets to dark after changing the language; text appearance is too simple; FPS drops;
interests must not be tabs; Formula 1 text is too short; nicer font".

| Change | Implementation |
|---|---|
| Opening animation | Home page, once per visit (sessionStorage), never with reduced motion: black screen → star scales and spins in with a glow → two orbit rings draw themselves (`stroke-dashoffset`) → star zooms out while the screen fades (≈ 2.5 s). Pure CSS, so it ends by itself even if JS fails; `pointer-events: none`, `aria-hidden`. Hero content starts revealing as the screen opens. |
| Text appearance | Titles: each line slides up out of a mask (1.3 s, expo-out). Paragraphs and items: fade + rise + un-blur (1.1 s). Items inside a section are staggered by 90 ms (`--d` set by JS). |
| Background | Canvas removed. Five smaller CSS blobs (20–34 vmax). Each blob moves on X and its child on Y with different periods (15–31 s, `alternate ease-in-out`), which gives smooth never-stopping Lissajous paths. Softer falloff (3-stop radial gradient). |
| Performance | Only `transform`/`opacity` animate. Removed per-frame canvas redraw and all animated SVG `feGaussianBlur` filters (orbit dots, star glow, butterflies, sparkles); the orbit is now two layers (rings rotate, core pulses). Parallax writes `transform` to 2 elements instead of updating CSS variables on `<html>` (which restyled the whole page every frame). Headless measurement: frame time p95 16.8 ms, same as an empty page. |
| Typography | Manrope (variable, 200–800), self-hosted, supports all Kazakh letters; hero name 800 weight, titles 700. |
| Header | "MI" mark removed; only languages and theme toggle remain. |
| Interests | Four items in a 2×2 grid, no tabs; Formula 1 text extended with the author's own words ("my favourite sport"), texts now 167–259 characters. |

**D6. Self-hosted web font instead of the system font stack.** The author asked for a typeface closer
to the reference sites. Trade-off: +41 KB (3 woff2 subsets) and a possible font swap on first load
(`font-display: swap`, two subsets preloaded). NFR-06 budget raised from 150 KB to 200 KB; still no
third-party requests (privacy, CSP `font-src 'self'`).

## 10. Iteration 6 — inspired by reference prompts, not copied

The author shared three prompt texts from an animated-site library (a fintech hero with a blueprint
grid and annotated nodes, a space-travel landing with word-by-word blur text and liquid glass, and a
CTA card with moving smoke) plus screen recordings and a new mood board (plasma sphere, galaxy swirl,
prismatic burst). Their brands, copy, videos and layouts were **not** reused; only techniques were
adapted to this site's own content. A classmate's site with a sticky left sidebar was also reviewed —
its layout was deliberately **not** adopted, because the brief fails both authors of very similar sites.

| Idea taken | How it is used here |
|---|---|
| Blueprint grid with plus marks | Faint 3×2 grid on the first screen that wipes in on load |
| Bracketed annotations + elbow connectors to square nodes | Three notes around the orb — `[ BACKEND ]`, `[ QA ]`, `[ SECURITY ]` (translated) — each a one-line summary of the author's own interests; lines draw themselves; desktop only |
| Glowing object as the hero (mood board) | CSS plasma orb: dark violet sphere, two fine "vein" layers turning in opposite directions, breathing core, glint and dust, inside the orbit rings |
| Word-by-word blur text | The hero lead paragraph reveals word by word (30 ms stagger) |
| Numbered navigation, ✦ CTA glyph | `01–07` in the rail, ✦ in primary buttons |
| Framed CTA with moving smoke | Contact section in a card with a gradient border and a slowly moving violet nebula inside |

Language switcher: now a small fixed capsule in the top-right corner (no bar), transparent at the top
and glass after scrolling. Before, it sat only at the top of the page, so switching language from a
section was impossible (and an old `#hash` sent the visitor to the wrong place — D-08).

## 11. Iteration 7 — a rejected draft and the final hero

**Draft (rejected by the author).** Following her request, an entry page with a language choice and a
"fly through the portal" transition, an outlined interactive name instead of the sphere and a light
trail with butterflies were built. On seeing it the author rejected it ("not at all what I imagined")
and asked to return to the version with the sphere. The draft is kept on the local branch
`draft-iteration-7`, so the decision is traceable and reversible; nothing from it was kept except
non-visual work (content list, review fixes).

**Final changes in this iteration:**

| Change | Implementation |
|---|---|
| Atom-like plasma sphere (from the author's new picture) | One SVG: bright core with a soft bloom, gentle four-point rays and faint crackles; two crossing rings made of a bundle of soft strands with energy flowing along them (`stroke-dashoffset`); a swirling disk of dashed ellipses; a faint chromatic tint on one ring; small debris and specks. The three bracketed notes now point to points computed on the rings. |
| Glassy butterflies | Side-view butterfly (near wings with veins, a darker far wing, glowing thin body, antennae, soft radial glow); only four on the page, 30–42 % opacity, very slow paths (70–92 s) with a gentle bob; two on phones; none with reduced motion. |
| Interests | Simple two-column list "title + one line", eight items from the author's words. |
| Future | Section and navigation renamed (ru *В будущем*, kk *Болашақта*, en *Future*). |
| Links | Contact links come from `content/*.json` (`contact.links`); LinkedIn added in iteration 8 once the author sent her profile URL. |
| Review fixes | R-1 … R-14 as decided in `05-agentic-review.md`. |

## 12. Iteration 8 — sharp butterflies, smaller name, richer sections

The author's feedback: butterflies must have **sharp** wings ("I hate round ones"), the hero name was a
little too big, the LinkedIn profile URL was provided, and "only the first screen is beautiful — the
other sections look plain". Goal: carry the visual language of the hero (glow, orbits, stars, comet)
into sections 2–7 without adding cards or clutter.

| Section | Before | After (iteration 8) |
|---|---|---|
| All butterflies | Rounded wing lobes | Pointed, swept wings (forewing ends in a sharp tip, hindwing in a tail); same glassy gradients, veins and slow flap |
| Hero | Name `clamp(52px, 8vw, 112px)` | `clamp(44px, 7vw, 98px)` |
| Every section 02–07 | Title only | A thin glowing divider with a pulsing four-point star between sections. (Giant outlined numbers behind the titles were tried and removed in iteration 9 at the author's request; the numbers stay only in the side navigation.) |
| Education | Timeline + quote line | Timeline nodes pulse; favourite course in a glass panel with a slowly rotating orbit |
| Subjects | Plain numbers | Numbers in small glowing "orbit" badges (tilt on hover); a constellation drawn in the empty corner when the section appears |
| Projects | Text columns | Each project has its own small planet with a ring (three hues); a dashed orbit line joins them |
| Interests | Plain list | Twinkling star bullets and fading gradient separators |
| Future | Two text blocks | Star markers joined by a comet trail that draws itself between the two plans |

Constraints kept: decorations are pure CSS/inline SVG (no images, page still < 200 KB); continuous
animations use only transform/opacity; all of them stop with `prefers-reduced-motion`; decorative
elements are `aria-hidden`; the comet and the constellation are hidden on phones to keep the layout calm.
