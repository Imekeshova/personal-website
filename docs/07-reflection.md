# Reflection (400–600 words)

> Draft prepared with the AI assistant from the project log and checked against the repository; the
> author reads it and changes anything that does not sound like her before submission.

At the start I gave the assistant the full assignment and asked it to explain what was really being
assessed. The answer changed how I saw the task: the website was only one of eight deliverables, and
the rest was evidence — requirements, privacy decisions, diagrams, tests, an AI log and a review. So
my first real prompt was not "make me a website" but my own facts and a mood board, and the first
commits were requirements and design documents, not code.

The biggest change between the first prompt and the launch was the visual design. The first working
version was correct but looked generic: cards in boxes, a menu bar, borders between sections. Over
nine iterations I pushed it towards what I actually wanted: one continuous black sky with violet
light, glowing headings, an atom-like plasma sphere drawn from my own picture, a few barely visible
glass butterflies with sharp wings, text that appears softly, and sections that continue the same
"space" language with orbits, planets and a comet. Not every idea worked. An entry page with a
portal transition and an outlined name was built exactly as I described it, but when I saw it I
rejected it and we returned to the sphere; the draft stays on a separate branch so the decision is
traceable. Large outlined section numbers were also tried and removed. I used reference prompts only
as inspiration, because copying another site, including a classmate's, would not represent me.

What I verified myself: every fact on the site comes from me; I decided what is public (name, city,
KBTU, School No. 17, GitHub, LinkedIn) and what is not (phone, address, grades, documents, e-mail); I
read the Kazakh and Russian texts; and I checked the deployed site on my phone. Automated checks
verified much more than I could by hand: 58 unit tests (routing, language detection, validation,
CSRF, SQL injection, spam limits, data retention) and 29 browser tests (three languages, keyboard
use, reduced motion, 404, security headers, responsiveness from 320 to 1920 px), plus axe for
accessibility and an HTML validator.

The most useful lesson was that tests found real defects that looked fine in screenshots. The "Send"
button sometimes ignored the click because a validation message moved it. Switching the language
sent visitors to the end of the page because an old #hash was reused. A lost quotation mark in a
butterfly drawing broke the page in a way I would never have noticed by eye. The agentic review
found problems I did not know about at all — for example, a message sent quickly after an error was
silently dropped while the site said "Thank you". I accepted twelve findings, corrected one and
rejected one with my reasons, and every fix got a regression test.

Remaining limitations: the free hosting cannot send e-mail, so I read messages in the Vercel
dashboard; moving to Vercel needed extra serverless code (private Blob storage, an encrypted session
cookie), covered by its own tests; automated tests ran in Chromium, while Firefox and Safari are
covered only by the manual test; and animations may be heavier on weak phones, although they use only
transform and opacity and stop when reduced motion is requested.

The next improvement would be a small protected admin page to read and delete messages instead of
the dashboard — with a real threat model, not a cosmetic login — and an automatic Lighthouse check of the
deployed site. I would also ask a native Kazakh speaker to review the Kazakh version.
