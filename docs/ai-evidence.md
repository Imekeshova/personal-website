# 03 · AI Evidence — exact prompts, responses and evaluation

Student: Malika Imekeshova · Course: Software Engineering, TSIS #01 · Session date: 02.12.2026

**Tool:** Claude Code (cloud session in the Claude desktop app) · **Model:** `claude-opus-5-5`
(shown in the session details). A second chat assistant was used once for the colour palette
(exchange 0, tool name: _fill in_).

How to read this file: each exchange shows my prompt **exactly as typed** (typos kept), the
assistant's **final reply** (tool calls such as file edits, test runs and screenshots happened in
between and are visible in the repository history and the test artifacts), and **my evaluation**.
Commit hashes refer to the `personal-website` repository.

| # | Phase | Short description |
|---|---|---|
| 0 | Design | Palette, gradients, cursor, typography (other assistant) |
| 1 | Planning | Read the assignment PDF, explain the tasks, propose prompts |
| 2 | Planning | Design direction + "I'll fill in the info" → questionnaire |
| 3 | Implementation + testing + debugging | Real content + mood board → requirements, design, code, tests, D-01…D-03 |
| 4 | Deployment preview | "Open it in the browser locally" → static preview link |
| 5 | Refactoring (design) | "Looks like AI slop" → continuous night sky, glowing titles (iteration 2) |
| 6 | Refactoring (design) | Navigation off the top, black edges, haze, parallax (iteration 3, D-05) |
| 7 | Refactoring (design) | "Gradient must float beautifully" → flowing gradient (iteration 4) |
| 8 | Debugging + refactoring | Smaller blobs, intro, FPS, theme bug, interests (iteration 5, D-06, D-07) |
| 9 | Refactoring + debugging | Reference prompts as inspiration, language-switch bug (iteration 6, D-08, D-09) |
| 10 | Review + launch preparation | "Finish it" → agentic code review, report, submission package |
| 11 | Repository hygiene | Move the site out of the Internet Banking folder; do not touch GitHub |
| 12 | Design draft (rejected) | Entry portal, outlined name, light trail, interests list |
| 13 | Rollback + new sphere | Return to the sphere version; sphere and butterflies from my pictures |
| 14 | Content + polish | Languages confirmed, soft skills, butterflies closer to the photo, light-theme titles, school No. 17 |
| 15 | Refactoring (design) | Sharp-wing butterflies, smaller name, LinkedIn |
| 16 | Refactoring (design) | Sections 2–7 made as rich as the first screen |
| 17 | Testing + debugging + report | Remove big section numbers, re-check all bugs, build the report in the format of my previous practice report |

---

## Exchange 0 — Design (other chat assistant)

**Prompt (summary — copy the exact text from that chat):** I sent a music-poster image and asked for a
palette for a dark and a light theme, gradients, a sparkle cursor and Apple-like typography.

**Output used:** a token table (dark/light), two hero gradients, a sparkle-cursor spec, font sizes. The
assistant said it could not open the reference website and chose colours from the poster only.

**My evaluation:** _fill in (what you kept, what you changed)._

---

## Exchange 1 — Planning

**Prompt (exact):**
> [attached: Lesson_14_-_Software_Engineering_-_TSIS_01.pdf]
> нам нужно создать сайт прочитай таск и сделай мне промпт чтобы я тебе сприсылаылал задание нужно выолпнит на фуллку чтобы не к чему было придраться расскажи прям подробно что нужно сделать

**Response (final reply, abridged headings kept):** The assistant read all 55 slides and returned:
a summary of the task (vibe-coded personal website on InfinityFree, kk/ru/en, desktop + mobile,
deadline 06.12.2026 23:59:59, no resubmission); the hard requirements and forbidden data; a table of
the eight assessed tasks T1–T8 with what each needs (≥8 FR, ≥6 NFR, ≥6 user stories with
Given/When/Then, ≥2 iterations; content inventory and privacy classification; sitemap, wireframes,
UML in PlantUML/Mermaid, ≥2 design decisions; saved first prompt and output, README + AGENTS.md;
complete translations; ≥12 tests, traceability, manual test with another person; ≥6 AI exchanges,
agentic review with ≥3 accepted / 1 corrected / 1 rejected; deployment, tag, 400–600-word
reflection); the four submission files and the e-mail subject format; a list of things only I can do
(real data, hosting account, manual tester, teacher checkpoints, Kazakh review, screenshots, sending);
and six ready-made prompts (planning, implementation, testing, debugging, review/refactoring,
deployment). It recommended a separate repository instead of the Internet Banking repo.

**My evaluation:** _fill in._ (Checked against the PDF slides: _yes/no_.)

---

## Exchange 2 — Planning (design direction)

**Prompt (exact, beginning):**
> вот примерно хочу сайт как у салты https://saltanatkubiyeva.freedev.app/en ну чтобы минималтзм такой же был но нельзя у нее копировать Я бы сделала тёмную тему основной и взяла с постера сочетание почти чёрного фона, холодной лаванды и отдельных белых бликов. …
> [palette table, gradients CSS, sparkle-cursor spec and typography from exchange 0]
> … это фотка примерный ориентор просто для цвета теперь кароче надо давай я заполнмю всю инфу которую надо чтобы ты собрал готовый сайт окей?

**Response (final reply):** Accepted the design spec as the base (dark default + light, lavender and
white glints, glow at the top right, sparkle cursor, system font, 20 px cards) and promised not to copy
the classmate's structure or texts. Returned a 12-block questionnaire (basics, education, courses,
skills, projects, achievements, extracurricular, hobbies, plans, contacts, languages, project setup)
with warnings not to publish phone, address, IIN, grades/GPA or photos of other people.

**My evaluation:** _fill in._

---

## Exchange 3 — Implementation, testing, debugging

**Prompt (exact, beginning):**
> [mood board image: butterfly, nebula, orbit star, glass butterfly, comet]
> add something like this but still it should be minimalistic as website that i send you before **Структура сайта:** Обо мне → Образование → Предметы → Проекты → Интересы → Планы → Контакты. …
> [full Russian texts for the seven sections: about, education (KBTU, Information Systems, 3rd year since 2024, school-gymnasium No. 17 — not to be published), four courses, three projects (Lunokadr, Internet Banking, PawMatch), four interests, two plans, GitHub contact]

**Response (final reply, summary of what was delivered):**
- `docs/01-requirements.md` (14 FR, 9 NFR, 8 user stories, 18 acceptance criteria, risks, backlog,
  iterations), `02-content-privacy-ethics.md`, `03-design.md` (sitemap, ASCII wireframes, architecture,
  5 design decisions), three PlantUML diagrams, `AGENTS.md`, `.gitignore`, licence — commit `b7737c3`.
- PHP front controller with router, i18n (kk/ru/en JSON), security headers + CSP nonce, CSRF, contact
  form (validation, honeypot, time trap, rate limit, PDO), privacy and 404 pages, CSS and JS —
  commit `a5ddad6`, tag **v0.1 = first usable output**.
- Tests written and run: 46 unit + 28 end-to-end (Playwright, axe-core, html-validate).
- Three real defects found by the tests and fixed in separate commits: **D-01** lost submit click
  (validation on blur moved the button), **D-02** double scroll offset (148 px), **D-03** invalid
  `aria-label` on `<ul>`.
- Kazakh and English translations, deployment guide, AI log, review template, README, release script.
- Things the author must check: Kazakh texts, the generalized school line, the Lunokadr link,
  "Snegopad" and the Ferrari description.

**My evaluation:** _fill in._ (What I verified: _e.g. read all texts, compared facts with my CV_.)

---

## Exchange 4 — Preview

**Prompt (exact):**
> открой мне в барзуере локлаьно

**Response:** Explained that the site runs in the cloud container, so `localhost` cannot open in my
browser; exported a static copy of all pages (forms only validate in the copy) and published it as a
private preview link.

**My evaluation:** _fill in._

---

## Exchange 5 — Refactoring the design (iteration 2)

**Prompt (exact):**
> [poster + mood board images] ты че не видишь референсы смотри как текст подсвечен твой сайт выгдит как ии слоуп у салты вон очень краисвый хоть и минималистиный на подобии ее сделай пж  сам возьми цвета с фоток если не совдпает с тем что я скинула и анимации и переходы плавные и вообще не видно что курсов в блестках поменьше сделай вот этих карточек или блоков хз должно быть и  все как одна станица цельная не нужно границы между футтерами и хэддерами и как у салты структура и препходы и анимация фона на сайте чтобы цвета сами переливались крсиаво там чуть чут малеькие бабочки летали сайт должен быть темнее

**Response:** Could not open the classmate's site (network blocked). Rebuilt the look: one continuous
dark sky with drifting violet/blue/lilac glows, no section borders, transparent header, glowing
gradient titles like the poster lettering, fewer boxes (courses as a list, projects as text columns),
four small glass butterflies, a much more visible sparkle cursor and cursor light, staggered reveal
animations. Tests found **D-04** (a long title overflowed 320 px screens) — fixed. All tests green.

**My evaluation:** _fill in._

---

## Exchange 6 — Refactoring the design (iteration 3)

**Prompt (exact):**
> переливающийся градиент фон черный сиреневый  берешь анимированный сайт без единой строчки кода через Cloud-Code. Есть такая библиотека готовых промптов под анимированные сайты. Называется она Motion Site. … https://motionsites.ai/?prompt=axon и глвне убери эут тупые вклдаки сервхну сделай где нидуль в другое мсете и чтобы он единным с вофнрм и просто нажимал … чтобы бабочки, они не заходили сверху текста. … чтобы фон, он был очень черным. И вот эти вкрапинки, вот звездочки убери. … фон, он сам двигался, сам переливался … фиолетовые … плавности какие-то появлялись … по краям было все черное.

**Response:** The prompt library could not be opened (blocked). Implemented: top menu bar removed —
navigation became a rail of dots on the right (desktop) and a floating button with a full-screen menu
(phones); black background with vignette edges; slow violet haze; star dots removed; mouse parallax;
butterflies only in the side gutters (measured: 0 overlaps in 240 samples). Visual checks at six
widths found the hyphenated surname and a butterfly crossing the menu — fixed; test T-18 found
**D-05** (mobile menu flashed open on load) — fixed.

**My evaluation:** _fill in._

---

## Exchange 7 — Refactoring (iteration 4)

**Prompt (exact):**
> ваще то градиент фон должен плавать  красиво

**Response:** Replaced the slow CSS haze with a canvas "liquid" gradient of five blobs on looping paths;
measured the brightest background behind the hero text over 30 s (75/255) and raised muted text
colour so contrast stays ≥ 5:1.

**My evaluation:** _fill in._

---

## Exchange 8 — Debugging and refactoring (iteration 5)

**Prompt (exact, beginning):**
> слишком болштие пятна они должны быть меньше и планвыее я хочу такжк начаольную анимациб вот такую какуб нибдуль  https://motionsites.ai/?prompt=aurex-finance … Вот это ми убери, который в верхнем левом углу. … когда мы изменяем тему, и то есть мы сначала поменяли язык, а потом изменили тему … наша тема переключается обратно на темную. … фон … неплавный, у нас еще FPS отпадает. … появление текста, тоже анимацию измени … Где мои интересы? … почему ты их отдельно в разные вкладки сделал? … Формула-1 … мало написал. У всех должно быть одинаковый примерно объем информации. … сделать шрифт, как у салты …

**Response:** Opening animation (star, drawn orbits, screen opens, once per visit); masked line reveal
for titles and blur reveal for text; smaller CSS blobs on transform-only animations; removed the
canvas and animated SVG filters (FPS); "MI" removed; Manrope font self-hosted; interests shown
without tabs with balanced length (Formula 1 extended with my own words); **D-06** theme lost on
language switch (storage blocked) — fixed with a `?theme=` fallback and a test; **D-07** invalid
`aria-label` — fixed. Page-weight budget raised to 200 KB with a documented decision (D6).

**My evaluation:** _fill in._

---

## Exchange 9 — Inspiration from reference prompts (iteration 6)

**Prompt (exact, beginning; the three long texts were copied from a prompt library and are third-party
material — only their titles are reproduced here):**
> [mood board: plasma sphere, galaxy swirl, prismatic burst; two screen recordings] не могу коды коисровать только промпт
> [prompt 1: "LŪMEN // ÍNDEX" DeFi hero with blueprint grid, bracketed node labels and connectors]
> [prompt 2: "Cinematic Space-Travel Landing Page" with liquid glass and word-by-word blur text]
> [prompt 3: "Vexor signup CTA and footer" with a smoke-filled framed card]
> вот реальные рефересны раз тебе видно было надеюсь вдишь теперт
>
> еще баг когда переключаешь язык сайт сразу откатывает на самый конец  твоя задача щас не подделатьт те сайты а вохновиться и ридмуть что то для моего

**Response:** Extracted frames from both recordings to see the references. Kept the site's own
composition (did not adopt the classmate's sticky sidebar because very similar sites fail the course);
adapted techniques: plasma orb from the mood board, blueprint grid with plus marks, bracketed notes
`[ BACKEND ] [ QA ] [ SECURITY ]` with self-drawing connectors (texts from my own interests),
word-by-word lead text, numbered rail, ✦ in buttons, framed contact card with a moving nebula.
Fixed **D-08** (language switch jumped to a stale `#hash`; switcher moved to a fixed corner capsule;
new test T-04b) and **D-09** (smooth scrolling ignored reduced motion). 29/29 + 46/46 tests green.

**My evaluation:** _fill in._

---

## Exchange 10 — Agentic review and launch preparation

**Prompt (exact):**
> до конца доделай

**Response:** Ran an independent review agent against requirements, security, accessibility and
maintainability (findings and my decisions: `docs/05-agentic-review.md`), applied accepted fixes,
rendered the diagrams, built `01_Report.pdf`, this evidence file, `04_Demo.txt` and the release zip.

**My evaluation:** _fill in._

---

## Exchange 11 — Repository hygiene

**Prompt (exact):**
> БЛЯ ВООБЩЕ УБЕРИ ЕГО БЛЯ С ПАПКИ ЭТОЙ НУЖНО ОТЛЬНАЯ ПАПКА НА РЧБОМЕ СТОЛЕ ТУДА ПЕРЕКИНЬ И НИЧЕГО НЕ ТРОГАЙ СВЗЯАННОЕ С ГИТХАБОМ БРО ПЖ УБЕРИ ЭТО НЕЛЬЗЯ ТРОГАТЬ ИНТРЕНЕТ АЬКИНГ ЭТО ДВА РАЗНЫЕ ПРОЕКТА

**Response:** Committed the site's pending files to its own local repository (no remote), moved the
folder out of the Internet Banking project, removed the only trace there (a local `.git/info/exclude`
line, never published), verified Internet Banking has no changes, and sent a zip with the full history.

**My evaluation:** _fill in._

---

## Exchange 12 — Design draft (rejected)

**Prompt (exact, beginning):**
> [light trail with butterflies; violet nebula; screen recording of a site flying through a portal] хочу чтобы такое же Interests … языки софт скиллы добавь еще гулять … ходить на примеьеры филтмов обожаю посещаь рестики Plans … напиши в будущем  еще линкедн добавим https://www.linkedin.com/feed/   вместо этой сферы хочу мое имя посередине обводку с которой можно взимадйетсвоать и чтобы везде бабочки летали … перед водом на сайт такая анимация была …

**Response:** Built an entry page with language choice and a portal transition, an outlined name lit by
the pointer, a light trail with butterflies, interests as a list, "Future"; applied the agentic review.

**Follow-up prompt (exact):**
> Блять я вижу что ты делаешь этоужасно и совсем не так как я представляла

**Response:** Stopped, saved the draft on a separate branch, asked six concrete questions.

**My evaluation:** _fill in (why it was not what I wanted)._

---

## Exchange 13 — Rollback and new sphere

**Prompt (exact):**
> [atom-like plasma picture; two glassy butterflies] верни как было со сферой но сферу сделай вот такую и по всем старнице почти псозарнчеы вот такие бабочки прям такие же воздушные и ели заметные и но крсивые и не много и не много

**Response:** Returned to the sphere version (main branch), kept only non-visual work (interests list,
"Future", review fixes), built a new atom-like sphere and four glassy, barely visible butterflies.
50 unit + 29 e2e tests green.

**My evaluation:** _fill in._

---

## Exchange 14 — Content and polish

**Prompt (exact):**
> [glassy butterfly photo] да языки казахский русский английский не знаю придумай ответственносьть коммуникабилность  интуазиазим и тд продуктвность бабочки у тебя упоротые что сделать чтобы они были как на фотке еще и еще на светлой теме не нравится заголовки градиент или окрас странный можно поменять а то не сочаетается в белой теме
>
> школа 17

**Response:** Languages marked as confirmed; soft skills written from my words (responsibility,
communication, enthusiasm, productivity) in three languages; butterflies redrawn in a 3/4 view with
deep-blue far wings, pale glassy near wings, a blurred hind wing and highlights, slower gentler
flapping (explained that the photo itself cannot be used — unknown author/licence); light-theme titles
changed to calm ink-violet without the smudgy glow; school number published. Tests caught an SVG
quote slip (D-12) before commit.

**My evaluation:** _fill in._

---

## Exchange 15 — Sharp butterflies, smaller name, LinkedIn

**Prompt (exact):**
> блять бабочки ОСТРЫМИ сдеелай заебал НЕНИАВЖУ КРГЛЫЕ БЛЯ и Малика Имекешова слишком боььшой шрифт чуть уменьши  https://www.linkedin.com/in/%D0%BC%D0%B0%D0%BB%D0%B8%D0%BA%D0%B0-%D0%B8%D0%BC%D0%B5%D0%BA%D0%B5%D1%88%D0%BE%D0%B2%D0%B0-28b261296/

**Response:** Butterfly wings redrawn with pointed tips and tails (all four butterflies share one
SVG); hero name reduced to `clamp(44px, 7vw, 98px)`; LinkedIn added to `contact.links` in all three
languages and listed as public data in the privacy inventory.

**My evaluation:** _fill in._

---

## Exchange 16 — Richer sections

**Prompt (exact):**
> мне кажется у нас только первая страница типо  about краисвая а остальные простые какие то

**Response:** Carried the hero's language into sections 2–7 without adding cards: giant outlined
section numbers, glowing dividers with a star, a glass panel with an orbit for the favourite course,
orbit badges and a constellation for subjects, a planet per project with an orbit line, twinkling
star bullets for interests, a self-drawing comet between the two future plans. Checked on desktop,
390 px and the light theme; the first comet crossed the text, so it was moved between the two star
markers. All tests re-run: 50 unit, 29 e2e, html-validate and axe green.

**My evaluation:** _fill in._

---

## Exchange 17 — Bug check, removing section numbers, report

**Prompt (exact):**
> [TSIS #01 assignment PDF + my Practice #12 report PDF as a format example] если что можно любой бестплны иснтрумент для деплоя Сайт размещён на бесплатном хостинге InfinityFree; хостинг может вести собственные технические журналы сервера. пон? пожалуйста перепроевсь все баги а также просюа убрать все большие цифры на владка 01 02 03 итд а в боковм меню где первкелбюмение они путь остаются  я надеюсь ты меня понял и нужно кажется реопрт сделать вот пример формоления примерно на эту стурктуру смотрю и отчет сделай если в таске не енпаисан отчет то не добавляй

**Response:** Confirmed that the hosting sentence is already on the privacy page in all three
languages. Removed the large outlined numbers from sections 02–07 (the numbers stay in the side
navigation). Ran an exploratory check of 7 pages × 6 widths (320–1920 px) × 2 themes for console
errors, failed requests, horizontal scroll, clipped or off-screen text and broken links, and looked at
tablet screenshots; found and fixed D-13 (constellation over the intro text at 768 px) and D-14 (long
Kazakh intro appearing too slowly). Also found that several documents no longer matched the site
(interest "tabs", four interests, system fonts, manual 90-day deletion, "GitHub remote" backup,
"three browser engines" claim) and corrected them. Built 01_Report.pdf in the structure of my
Practice #12 report (header block, Task #01–#08, numbered screenshots, Appendix A/B), because the
assignment requires 01_Report.pdf. Re-ran all tests: 50 unit, 29 e2e, html-validate, axe — all green.

**My evaluation:** _fill in._

---

## Overall evaluation (to write in my own words)

- What AI did well: _…_
- Where it was wrong or had to be corrected: _…_ (e.g. tabs I did not want, a stale-hash bug, a test
  that it broke itself and fixed, design that first looked generic)
- What I rejected: _…_ (see review R-items marked "Rejected")
- How I verified: tests in `tests/`, screenshots in `docs/screenshots/`, manual test M-01…M-06,
  deployed-site checks P-01…P-08.
