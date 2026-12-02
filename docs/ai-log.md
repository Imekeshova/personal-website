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
| 6 | _date_ | Review | _tool / model_ | "Review the code against requirements, security, accessibility, maintainability" (prompt #5) | Findings list | | Accepted / corrected / rejected — see `docs/05-agentic-review.md` | |
| 7 | _date_ | Refactoring | _tool / model_ | Refactor according to accepted review findings | | | | Tests re-run |
| 8 | _date_ | Deployment | _tool / model_ | Help with InfinityFree upload, final evidence, reflection draft (prompt #6) | | | | Deployed-site checks P-01…P-08 |

## My evaluation of the AI output (to complete in my own words)

- What worked well: _…_
- What I had to correct: _…_ (e.g. Kazakh wording, school detail, …)
- What I rejected and why: _…_
- What I verified myself and how: _…_
