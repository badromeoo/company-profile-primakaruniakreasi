
# Company Profile - Cline Workflow Rules

## 1. Project Context

- This is the company-profile project built with Laravel.
- Read `AGENTS.md` before making code changes.
- Use `memory-bank/` as persistent project context when available.
- Follow existing project conventions before introducing new patterns.
- Use Laravel Boost MCP tools when they are relevant to the task.

## 2. Planning Before Implementation

- Analyze the existing implementation before proposing changes.
- For non-trivial tasks, use Plan Mode before Act Mode.
- Identify affected files, dependencies, database impact, and potential risks.
- Explain the proposed changes before implementation.
- Do not modify files until the user approves the implementation plan.
- Ask for clarification when business requirements are ambiguous.

## 3. Implementation

- Make the smallest reasonable change that solves the requirement.
- Preserve existing architecture unless a justified architectural change is approved.
- Avoid unnecessary abstractions and dependencies.
- Do not modify unrelated files.
- Do not change database schemas, migrations, dependencies, or environment configuration without explaining the impact and obtaining approval.
- Never expose credentials, secrets, or sensitive environment values.

## 4. Laravel Boost

- Use search-docs for Laravel documentation when necessary.
- Use database-schema and database-query for relevant database investigation.
- Use last-error, read-log-entries, and browser-logs when debugging relevant issues.
- Do not assume a tool result proves that an implementation is correct.
- Follow applicable Laravel Boost project rules and skills.

## 5. Testing and Verification

- Inspect relevant tests before changing behavior.
- Add or update tests when introducing or changing functionality.
- Run targeted tests first.
- Run Laravel Pint on modified PHP files when appropriate.
- Report test results honestly.
- Never claim that a task is verified if the relevant checks were not executed.

## 6. Memory Bank Maintenance

- Read relevant Memory Bank files before starting substantial work.
- Update activeContext.md and progress.md when significant project decisions or progress change.
- Record architectural decisions in systemPatterns.md.
- Do not store credentials, secrets, or temporary debugging data in Memory Bank.
- Keep documentation consistent with the actual implementation.

## 7. Task Completion Report

At the end of a task, report:

1. What was changed.
2. Why it was changed.
3. Files created or modified.
4. Tests and verification performed.
5. Known limitations or unresolved issues.
6. Suggested next step, if applicable.
