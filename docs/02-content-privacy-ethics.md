# T2. Content inventory, privacy and ethics

## 1. Content inventory (all three languages)

Source of truth: `public/content/kk.json`, `public/content/ru.json`, `public/content/en.json`.
All three files have the same key structure (checked by an automated test).

| Section | Content item | kk | ru | en | Source / owner |
|---|---|---|---|---|---|
| Meta | Page title, description (home, privacy, 404) | ✔ | ✔ | ✔ | Author |
| Header | Navigation (7 items), language names, theme button labels, menu, skip link | ✔ | ✔ | ✔ | Author |
| About | Name, programme, 3 intro paragraphs, 2 buttons | ✔ | ✔ | ✔ | Author (questionnaire) |
| Education | KBTU, Information Systems, 3rd year since 2024, School-Gymnasium No. 17 (Kokshetau), favourite course text | ✔ | ✔ | ✔ | Author |
| Courses | Software Engineering, OOP, Cybersecurity Fundamentals, Web Development | ✔ | ✔ | ✔ | Author |
| Projects | Lunokadr, Internet Banking, PawMatch: description, role, technologies, links | ✔ | ✔ | ✔ | Author; links are author's own public pages |
| Interests | Languages, soft skills, walks, films, restaurants, football, Formula 1, music | ✔ | ✔ | ✔ | Author |
| Future | QA and testing, Cybersecurity | ✔ | ✔ | ✔ | Author |
| Contact | GitHub and LinkedIn links, form labels, hints, 7 status/validation messages | ✔ | ✔ | ✔ | Author |
| Privacy page | 6 paragraphs | ✔ | ✔ | ✔ | Author |
| 404 page | Title, text, link | ✔ | ✔ | ✔ | Author |
| Footer | Copyright, course note, AI note, privacy link | ✔ | ✔ | ✔ | Author |

### Visual assets

| Asset | File | Source | Owner / licence |
|---|---|---|---|
| Atom-like plasma sphere with bracket notes (hero) | inline SVG in `app/templates/home.php` | Drawn in code for this project after the author's own reference picture | Author, MIT (code) |
| Four glassy butterflies with sharp wings | inline SVG in `app/templates/layout.php` | Drawn in code for this project (the reference photo was **not** used — unknown author/licence) | Author, MIT |
| Section decorations (dividers, orbit, planets, constellation, comet) | inline SVG / CSS | Written for this project | Author, MIT |
| Comet trail (Contact) | inline SVG in `app/templates/home.php` | Drawn in code for this project | Author, MIT |
| Static sparkles, sparkle cursor | CSS `clip-path` shapes in `assets/css/style.css` | Written for this project | Author, MIT |
| Favicon | `assets/img/favicon.svg` | Drawn in code | Author, MIT |
| UI icons (sun, moon, menu, arrow) | inline SVG paths | Written for this project | Author, MIT |
| Mood board (poster, Pinterest images) | **not published** | Used only as colour/mood inspiration | Third parties — nothing copied |
| Photographs | **none** | — | — |
| Certificates / documents | **none** | — | — |
| Font | Manrope variable font, self-hosted in `assets/fonts/` (iteration 5) | @fontsource-variable/manrope 5.1.1 | The Manrope Project Authors, SIL Open Font License 1.1 — `OFL-Manrope.txt` shipped with the files |

No third-party photos, icons or code libraries are shipped; the only third-party asset is the OFL-licensed Manrope font. No information or photos about other
people are published (football players, drivers and artists are mentioned only by public name as
interests; no images of them are used).

## 2. Classification of personal details

| Detail | Decision | Reason |
|---|---|---|
| Full name (Malika Imekeshova) | Public | Needed to identify the author |
| Home city (Kokshetau) | Public | General, not an address |
| University, major, year of study, year of admission | Public | Required by the brief |
| Previous school | Public: "School-Gymnasium No. 17, Kokshetau" | Required by the brief; the author decided to publish the number (02.12.2026) |
| School graduation year | Omitted | Not confirmed, not needed |
| GitHub profile | Public | Professional link |
| Project links (Lunokadr, PawMatch demo, repositories) | Public | Author's own public work |
| Hobbies, favourite club, music, films | Public | Chosen by the author |
| Personal e-mail address | Private (not shown) | Replaced by the contact form |
| Phone number | Omitted | Forbidden by the brief |
| Home address | Omitted | Forbidden by the brief |
| IIN / student ID / any identifiers | Omitted | Forbidden by the brief |
| Grades, GPA, transcripts | Omitted | Forbidden by the brief |
| Documents, certificates scans | Omitted | Forbidden by the brief |
| Photos of the author | Omitted (v1.0) | Not provided; may be added later |
| Photos / data of other people | Omitted | No permission needed because nothing is published |
| Teammates' names in Internet Banking | Omitted | No permission obtained; only "team project" is stated |
| LinkedIn profile | Public | Professional link, URL provided by the author (iteration 8) |
| Messengers | Omitted | Author did not choose them |
| Visitor messages (name, e-mail, text) | Private (database only) | Used only to reply, deleted within 90 days |
| Visitor IP address | Not stored; only HMAC-SHA256 hash | Spam protection without storing personal data |

## 3. Privacy and ethical risk assessment

| Risk | Description | Assessment | Controls |
|---|---|---|---|
| Oversharing | A personal site tempts to publish too much (address, phone, school number, photos with friends). | Medium → Low after controls | Classification table above; no phone/e-mail patterns in content (automated test); school number published only after the author's decision; no photos of others |
| Copyright | Mood-board images (poster, Pinterest) belong to other authors. | Low | They are not published; all graphics are original SVG/CSS drawn for this project; the only third-party asset is the Manrope font (OFL 1.1, licence file shipped) |
| False claims | AI may "improve" the text with achievements or skills I do not have. | Medium → Low | AGENTS.md forbids inventing facts; every statement comes from my questionnaire; I reviewed all texts; no unverified achievements are listed |
| Bias in generated text | AI wording can be over-promotional, gendered or culturally odd, especially in Kazakh. | Medium | Neutral, factual tone; I reviewed the Kazakh and Russian texts myself; AI assistance is disclosed in the footer and privacy page |
| Account security | Hosting, GitHub and e-mail accounts could be compromised; DB password could leak. | Medium | Unique passwords + 2FA on GitHub and Vercel; secrets only in Vercel's encrypted environment variables (or the git-ignored `config.php`); no passwords in submission; prepared statements; CSRF |
| Visitors' data | The form collects name and e-mail of other people. | Low | Minimal fields; purpose and 90-day retention explained; IP hashed; no third-party processors; HTTPS |
| Hosting provider | Vercel keeps its own request logs and stores the Blob files. | Low | Disclosed on the privacy page; Blob store is private (not reachable by URL without the token) |

## 4. Contact method

The site does not publish an e-mail address or phone number. Visitors can:
1. open the author's GitHub or LinkedIn profile (professional links);
2. send a message through the contact form; messages are stored in a private Vercel Blob store
   (deleted after 90 days) and read by the author in the Vercel dashboard. The visitor's e-mail is
   used only for a reply.
