# Reflection (400–600 words)

> **Draft written with the AI assistant from the project log — the author must rewrite it in her own
> words before submission.** Word count of this draft: ~520.

At the start I gave the assistant the full assignment and asked it to explain what was really being
assessed. The answer changed how I saw the task: the website was only one of eight deliverables, and
the rest was evidence — requirements, privacy decisions, diagrams, tests, an AI log and a review. So
the first prompt was not "make me a website" but a questionnaire with my real facts, and the first
commits were requirements and design documents, not code.

The biggest change between the first prompt and the launch was the visual design. The first working
version (tag v0.1) was correct but looked generic: cards in boxes, a menu bar, borders between
sections. Over five design iterations I pushed it towards what I actually wanted: one continuous black
sky with violet light, glowing headings, a plasma orb instead of a stock icon, butterflies only in the
margins, an opening animation and text that appears with a blur. I used reference prompts from a
library of animated sites, but only as inspiration for techniques — the blueprint grid with
bracketed notes, word-by-word text, a framed contact card — because copying someone else's site
(including a classmate's) would break the rules and would not represent me.

What I verified myself: every fact on the site comes from my questionnaire; I removed what I did not
want public (phone, school number, grades); I read the Kazakh texts; and I checked the deployed site
on my phone. Automated checks verified much more than I could by hand: 46 unit tests (routing,
language detection, validation, CSRF, SQL injection) and 29 browser tests (three languages, keyboard
use, reduced motion, 404, security headers, responsiveness from 320 to 1920 px), plus axe for
accessibility and an HTML validator.

The most useful lesson was that the tests found real defects that looked fine in screenshots. The
"Send" button sometimes ignored the click because a validation message moved it during the click.
The menu scrolled sections 148 px too low because two offsets were added together. Switching the
language sent visitors to the end of the page because an old #hash was reused, and the theme reset
because storage was blocked in the preview. Each defect is recorded with its cause, fix and retest.
I also learned to reject AI output: some suggestions in the agentic review were not applied, with
reasons recorded in the review table.

Remaining limitations: the free hosting cannot send e-mail, so I read messages in phpMyAdmin; the
90-day deletion is manual; Firefox and Safari were checked by hand only; and performance on weak
phones depends on the GPU even though only cheap transform and opacity animations are used.

The next improvement would be a small, protected admin page to read and delete messages instead of
phpMyAdmin — with a real threat model, not a cosmetic login — and a Lighthouse check of the deployed
site in CI. I would also replace the hand-written Kazakh review with feedback from a native speaker.
