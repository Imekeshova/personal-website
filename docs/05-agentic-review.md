# T7. Agentic code review

**Status: to be done (prompt #5).** The brief requires the *author* to verify every important finding
and decide. Fill this file after the review session.

Reviewer agent: _tool / model_ · Date: _dd.12.2026_ · Commit reviewed: `_hash_`
Prompt (exact text in `03_AI_Evidence.pdf`):
> Review the repository against docs/01-requirements.md (FR/NFR/AC), security (OWASP basics: XSS,
> CSRF, SQLi, secrets, headers), accessibility (WCAG 2.1 AA) and maintainability. For each finding
> give: file:line, severity, evidence, suggested fix. Do not change code yet.

## Findings and decisions (need ≥ 3 accepted, ≥ 1 corrected, ≥ 1 rejected)

| # | Finding (agent) | Severity | My verification (how I checked) | Decision | Reason / evidence | Commit |
|---|---|---|---|---|---|---|
| R-1 | | | | Accepted | | |
| R-2 | | | | Accepted | | |
| R-3 | | | | Accepted | | |
| R-4 | | | | Corrected (accepted in a different form) | | |
| R-5 | | | | Rejected | | |

After applying the accepted changes: `php tests/unit.php` → _/_, `npm test` → _/_.
