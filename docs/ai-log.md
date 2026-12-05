# T7. AI workflow log (AI-use record)

Vibe-coding platform / tool: **Claude Code** (cloud session in the Claude desktop app), model
**claude-opus-5-5** (shown in session details). A second general-purpose AI chat assistant was used for
the colour palette and the first draft of the Russian texts (name of that tool: _fill in_).

Full prompts and complete responses for `03_AI_Evidence.pdf` must be exported from the chat
history (copy each prompt + answer, or print the conversation to PDF). This file is the summary.

Context engineering used: each prompt to Claude Code contained the assignment PDF (all 55 slides), the
author's real data, the design spec (palette table, gradients, cursor, typography) and the mood board;
the agent worked inside the repository and followed `AGENTS.md` (scope, conventions, hard rules:
no invented facts, no private data, no secrets).

| # | Date | Phase | Tool / model | Prompt summary | Output used | Problems found | Changes made by me | Verification |
|---|---|---|---|---|---|---|---|---|
| 1 | 02.12.2026 | Planning | Claude Code / claude-opus-5-5 | Attached assignment PDF: "read the task, explain in detail what has to be done and write me prompts" | Breakdown of 8 tasks, submission package, list of things only I can do, prompt sequence | Current repo was Internet Banking, not the website | Decided to build the site in a separate folder/repo | Compared the breakdown with the PDF slides myself |
| 2 | 02.12.2026 | Design | Other AI assistant (_name_) | Poster image: "make a palette for dark + light theme, gradients, sparkle cursor, Apple-like typography" | Palette table, two gradients, cursor spec, font sizes | It could not open the reference website; values were picked from the poster only | Chose dark as default, kept palette; asked for minimalism | Contrast checked later by axe (T-22) |
| 3 | 02.12.2026 | Planning | Claude Code / claude-opus-5-5 | Sent the palette + reference: "I'll fill in all info so you can build the site" | Questionnaire with 12 blocks, privacy warnings | — | Filled the questionnaire (texts drafted with assistant #2, facts are mine) | — |
| 4 | 02.12.2026 | Implementation | Claude Code / claude-opus-5-5 | Mood board (butterfly, nebula, orbit star, comet) + full Russian content for 7 sections: "build it, minimalist" | Requirements (FR/NFR/US/AC), ethics, design, UML, PHP site, kk/en translations, tests | School number vs. brief requirement; no photo; Lunokadr link unverified | School shown as "school-gymnasium, Kokshetau" (to confirm); contact form added | Screenshots desktop/mobile, both themes; first usable output tagged `v0.1` |
| 5 | 02.12.2026 | Testing + debugging | Claude Code / claude-opus-5-5 (same session) | Agent wrote and ran unit + Playwright + axe + html-validate tests | 46 unit, 28 e2e tests; defects D-01…D-03 with root causes and fixes | D-01 lost click, D-02 scroll offset, D-03 invalid ARIA | Reviewed each fix and its commit | All tests re-run green; see `docs/04-testing.md` |
| 6 | 02.12.2026 | Review | Claude Code sub-agent / claude-opus-5-5 | Independent review against requirements, security, accessibility, maintainability (review only) | 14 findings with evidence | Real bugs: lost message after quick resubmit (R-1), unnamed language links on phones (R-2), per-session rate limit (R-3) | 12 accepted, 1 corrected, 1 rejected — `docs/05-agentic-review.md` | New unit/e2e tests; all green |
| 7 | 02.12.2026 | Refactoring + design | Claude Code / claude-opus-5-5 | Review fixes; entry page + portal + outlined name (draft) | Draft rejected by me → returned to the sphere version; new atom-like sphere and glassy butterflies from my pictures | AI built what I described but not what I imagined | Kept only content list, "Future" and review fixes | 50 unit + 29 e2e green |
| 8 | 02.12.2026 | Design | Claude Code / claude-opus-5-5 | "Sharp butterflies, smaller name, LinkedIn"; "only the first screen is beautiful" | Sharp-wing butterflies; section numbers, dividers, orbit/planet/star/comet decorations in sections 2–7 | First comet line crossed the text | Comet moved between the plan markers after screenshot review | 50 unit + 29 e2e green; screenshots desktop/390 px/light |
| 9 | 05.12.2026 | Testing + debugging + report | Claude Code / claude-opus-5-5 | "Re-check all bugs, remove the big section numbers, make the report like my practice report" | Numbers removed; exploratory check 7 pages × 6 widths × 2 themes; report in Practice #12 format | D-13, D-14; stale statements in docs | Fixed both defects; docs aligned with the final site | 50 unit + 29 e2e + html-validate + axe green |
| 10 | 05.12.2026 | Deployment | Claude Code / claude-opus-5-5 | "Upload it to GitHub and deploy it yourself — Render, Vercel or InfinityFree" | Private GitHub repository; Vercel support: `vercel.json`, `api/index.php`, private Blob message store with 90-day TTL, encrypted cookie session; docs moved to Vercel | The connector could not create a Vercel project (403), so the project import is done by me in the browser; the git proxy refused to push tags | Checked the new code against the old behaviour locally (403 rules, CSRF, single cookie); 8 new unit tests | 58 unit + 29 e2e green; deployed-site checks P-01…P-08 after import |

## My evaluation of the AI output (to complete in my own words)

- What worked well: _…_
- What I had to correct: _…_ (e.g. Kazakh wording, school detail, …)
- What I rejected and why: _…_
- What I verified myself and how: _…_
