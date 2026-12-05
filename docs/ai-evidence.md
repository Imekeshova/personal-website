# 03 · AI Evidence — prompts, results and evaluation

Generated from `docs/evidence/prompts.json` (the PDF is built by `scripts/build-report.js`). Prompts are written in a clean, reusable form; results are what the assistant actually produced.

## 1. Understand the assignment

2026-12-02 · Planning · Claude Code

**Prompt**

> I'm attaching the assignment brief (PDF). Read it and explain in detail everything that has to be done and submitted so that nothing can be marked down: the assessed tasks, the deliverables and file names, the grading criteria and the definition of done. Then suggest the order in which we should work.

**Result.** A breakdown of the eight assessed tasks and the four-file submission package, with what each task needs as evidence (requirements, privacy, UML, tests, AI log, review, deployment).

**My evaluation.** Useful. It showed me that the website is only one of eight assessed tasks and that most of the grade is evidence (requirements, privacy, UML, tests, AI log, review, deployment). I compared the breakdown with the slides myself. The prompt it proposed was long; I answered with my own reference and facts instead.

## 2. Design direction and real facts

2026-12-02 · Planning (design direction) · Claude Code

**Prompt**

> I want a minimalist personal website that is my own, not a copy of any existing site. Visual direction: dark theme by default with a near-black background, cool lavender and a few white highlights, and a transition from deep shadow to light. The light theme keeps the same direction of light with a pearl-lilac background. Before writing any content, ask me for the real facts you need: education, subjects, projects, interests, plans and contacts.

**Result.** A questionnaire of 12 blocks for my real data and a colour palette with tokens for both themes. No content was invented.

**My evaluation.** Correct reaction: it did not copy any existing website and asked me for my real facts in a questionnaire instead of inventing content.

## 3. First working version from my content

2026-12-02 · Implementation + testing + debugging · Claude Code

**Prompt**

> Build the site with this structure: About → Education → Subjects → Projects → Interests → Plans → Contacts. Show skills through subjects and projects. Put a Kazakh / Russian / English switch at the top. Use the text below for the Russian version and translate it for the other two languages. Keep the design minimalist and use the attached mood board. Work inside the repository, follow AGENTS.md, write automated tests and fix every defect they find.
> 
> [content of all seven sections + mood-board image]

**Result.** Version v0.1: PHP site in three languages with the contact form, unit and end-to-end tests; three real defects (D-01…D-03) found by the tests and fixed.

**My evaluation.** First usable output (tag v0.1): all eight tasks were started, the site worked in three languages and automated tests found and fixed three real defects (D-01…D-03). But the look was generic — I called it 'AI slop' in the next message. I checked every fact against what I had written; the school was first shown without the number.

## 4. Preview the site

2026-12-02 · Deployment (preview) · Claude Code

**Prompt**

> Open the site so that I can look at it in a browser.

**Result.** A private preview link, which I used for all later design reviews.

**My evaluation.** The cloud session cannot open a browser on my computer; it published a private preview link instead. That worked and I used it for all later reviews.

## 5. From generic to one continuous page

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> The current design looks generic. Rework it into one continuous page: no cards or boxes, no borders between the header, sections and footer, glowing highlighted headings, smooth transitions, and an animated background whose colours come from my mood-board pictures. It must stay minimalist.

**Result.** One continuous night-sky page without boxes, with glowing titles and a darker background.

**My evaluation.** Much closer to what I wanted (no boxes, glowing titles, darker sky), but the top navigation bar, the size of the colour spots and missing mouse effects still did not match my references — corrected in the next prompts.

## 6. Moving gradient and quieter navigation

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> Make the background a slowly shifting black-and-lilac gradient. Replace the top tabs with a quieter navigation and add a subtle animation that reacts to the mouse.

**Result.** Side-rail navigation, black edges, mouse-reactive light. Tests found a menu flash on phones (D-05), which was fixed.

**My evaluation.** Navigation moved to a side rail and the edges became black — accepted. A defect (menu flash on phones, D-05) was found by the tests, not by me.

## 7. Floating gradient

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> The gradient background should float smoothly, not stay still.

**Result.** The background started to move; the spots were too large and the frame rate dropped, which I addressed in the next prompt.

**My evaluation.** The background started to move, but the spots were too big and the FPS dropped — I asked for smaller, smoother light in the next message.

## 8. Smaller light, intro animation, theme bug

2026-12-02 · Debugging + refactoring · Claude Code

**Prompt**

> The light spots are too big: make them smaller and smoother and keep the frame rate high. Add a short intro animation on first load (reference attached). Show interests as one list without tabs. Also check why the light theme switches back to dark after a language change.

**Result.** Smoother sky, intro animation, Manrope font, interests as one list. The theme bug (D-06) was reproduced in a test and then fixed.

**My evaluation.** Accepted: smoother sky, intro animation, Manrope font, interests as one list. The light theme that switched back to dark after a language change was a real bug (D-06); it was reproduced in a test before the fix.

## 9. Animation references

2026-12-02 · Planning (references) · Claude Code

**Prompt**

> Here are three prompts for animated landing pages and two screen recordings. Use them only as inspiration for techniques; adapt the ideas to my content and do not copy brands, texts or layouts.

**Result.** Frames extracted from the recordings and a list of usable techniques (bracket notes, word-by-word reveal, framed contact card).

**My evaluation.** I could only copy prompts, not code. The assistant could not watch videos directly and extracted frames. I interrupted it to report a more important bug.

## 10. Language switch jumps to the end

2026-12-02 · Debugging + refactoring · Claude Code

**Prompt**

> Bug: when I switch the language, the page jumps to the very end. Find the cause, add a test that reproduces it and fix it. And remember: take inspiration from the references, do not imitate them.

**Result.** Defect D-08 fixed with the new test T-04b. The references were used only for techniques.

**My evaluation.** The bug (D-08) was found and fixed with a new test (T-04b). The references were used only for techniques (bracket notes, word reveal, framed contact), not copied — this is what I asked for.

## 11. Finish the remaining work

2026-12-02 · Review + launch preparation · Claude Code

**Prompt**

> Finish the remaining work: run the code review and prepare the report.

**Result.** The review and report builder were started, but in the wrong repository folder; I stopped it in the next prompt.

**My evaluation.** It started the agentic review and the report builder, but it was working inside my Internet Banking repository folder — I stopped it immediately (next message).

## 12. Separate the projects

2026-12-02 · Repository hygiene · Claude Code

**Prompt**

> Stop. Move this website out of the Internet Banking repository into its own folder and do not touch anything related to GitHub. These are two separate projects.

**Result.** A separate repository; nothing pushed; the Internet Banking repository left clean.

**My evaluation.** Done correctly: separate repository, nothing pushed, Internet Banking left clean. It could not write to my desktop from the cloud, so it sent me a zip.

## 13. Confirm the separation

2026-12-02 · Verification · Claude Code

**Prompt**

> Confirm that nothing from this project is left in the Internet Banking repository.

**Result.** Evidence instead of a plain “yes”: git status of both repositories.

**My evaluation.** It answered with evidence (git status of both repositories), not just 'yes'.

## 14. Entry page and interests

2026-12-02 · Implementation (draft) · Claude Code

**Prompt**

> Add an entry page with a portal-like transition into the site, my name as outlined text and butterflies (see the recording). Use this text for Interests: languages, films, books and music, hiking, programming, time with friends and self-development.

**Result.** Implemented as written, but not as I imagined it; rejected in the next prompt.

**My evaluation.** It implemented what I wrote, but not what I imagined. Rejected in the next message.

## 15. Reject the draft

2026-12-02 · Review of AI output · Claude Code

**Prompt**

> This iteration is far from what I imagined. Stop and let's clarify the direction before you change anything else.

**Result.** The draft was kept on a separate branch (draft-iteration-7), and the assistant asked short, concrete questions.

**My evaluation.** Good reaction: the draft was kept on a separate branch (draft-iteration-7) and it asked short concrete questions. I answered with pictures instead.

## 16. Sphere and airy butterflies

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> Go back to the previous version with the sphere. Make the sphere look like the attached picture, and add a few airy, barely visible butterflies across the page like in the photo. Not too many.

**Result.** An atom-like sphere that matched my picture; the butterflies needed two more corrections.

**My evaluation.** The sphere matched my picture well. Butterflies were still not like the photo — corrected twice later. The agentic review fixes were applied in the same iteration.

## 17. Languages, soft skills, light theme

2026-12-02 · Content + design · Claude Code

**Prompt**

> Languages: Kazakh, Russian and English. Write my soft skills from these words: responsibility, communication, enthusiasm, productivity. Make the butterflies closer to the photo. In the light theme the gradient headings do not fit; make them calmer and readable.

**Result.** Soft-skills text written from my words; readable light-theme titles. A broken SVG path was caught by the tests (D-12).

**My evaluation.** Soft skills text was written from my words and accepted; light-theme titles became calm and readable. A typo the AI made in an SVG was caught by the tests (D-12).

## 18. School number

2026-12-02 · Content (privacy decision) · Claude Code

**Prompt**

> Show my school as “School No. 17” in all three languages.

**Result.** Updated in kk/ru/en and in the privacy classification.

**My evaluation.** My decision to publish the school number; it was updated in all three languages and in the privacy classification.

## 19. Sharp butterflies (first attempt)

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> Make the butterflies’ wings sharp, make my name slightly smaller and add my LinkedIn link.

**Result.** Misunderstood: the assistant started making round, soft wings. I interrupted it.

**My evaluation.** The AI misunderstood me and announced ROUND, soft wings — the opposite of what I asked. I interrupted it and repeated the request.

## 20. Sharp butterflies (repeated)

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> The wings must be SHARP and pointed, not round. Also make my name slightly smaller and add my LinkedIn link.

**Result.** Pointed wings with tails, a smaller name, LinkedIn added in kk/ru/en.

**My evaluation.** Correct this time: pointed wings with tails, name slightly smaller, LinkedIn link added in kk/ru/en.

## 21. Same style for every section

2026-12-02 · Refactoring (design) · Claude Code

**Prompt**

> Only the first screen looks designed. Give the other sections the same visual style.

**Result.** Sections 2–7 got dividers, orbits, planets and a comet in the same style.

**My evaluation.** Sections 2–7 got the same space style (dividers, orbits, planets, comet). I later asked to remove the big section numbers — they were too much.

## 22. Re-check bugs and build the report

2026-12-05 · Testing + debugging + report · Claude Code

**Prompt**

> Any free tool may be used for deployment. Re-check the whole site for bugs, remove the big section numbers (01, 02, 03…) but keep them in the side menu, and format the report like my previous practice report (attached).

**Result.** Numbers removed, two new defects found and fixed (D-13, D-14), outdated documentation corrected, report built in my usual format.

**My evaluation.** Numbers removed, two new defects found and fixed (D-13, D-14), outdated statements in the documentation corrected, report built in my familiar format. I still have to deploy the site and do the manual test with another person myself.

## 23. Kazakh intro and removed texts

2026-12-05 · Content · Claude Code

**Prompt**

> Replace the Kazakh intro sentence about backend development with my wording (below) and remove the paragraph about concrete examples and the sentence about Internet Banking requirements in all three languages.

**Result.** Done in all three languages; tests re-run green.

**My evaluation.** Done in all three languages: the Kazakh sentence now reads as I wrote it, the paragraph about concrete examples and the sentence about Internet Banking requirements were removed. Tests re-run green. I decided myself which texts stay.

## 24. Check against the brief

2026-12-05 · Quality · Claude Code

**Prompt**

> Check the whole project against every point of the brief and list what is still missing for the maximum grade.

**Result.** A checklist against the brief and a list of what only I could do: deployment, the manual test and screenshots of the hosted site.

**My evaluation.** The assistant checked the work against every point of the brief and listed what only I can still do (upload to InfinityFree, manual test with another person, screenshots of the hosted site).
