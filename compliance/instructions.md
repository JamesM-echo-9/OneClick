# Compliance Framework — Instructions for AI

## What This Folder Is

A reusable compliance framework that any project can adopt. It contains:

| File | Purpose |
|------|---------|
| `regulations-standards.md` | Canonical list of compliance requirements (GDPR, AI Act, WCAG, OWASP, etc.) |
| `compliance-guidance.md` | Decision framework — how to tag each requirement as `[OWN]`, `[ADOPT]`, or `[N/A]` depending on project context |
| `release-readiness.md` | Pre-release checklist — licensing, audits, security hardening, sign-off |
| `audit-project-compliance.ps1` | PowerShell script that audits a project against the requirements |
| `audit-project-compliance.sh` | Bash equivalent of the audit script |
| `templates/COMPLIANCE.md` | Pre-filled skeleton with every requirement listed — ready to tag |
| `templates/LICENSE-MIT` | Standard MIT license template |
| `templates/LICENSE-APACHE-2.0` | Standard Apache 2.0 license template |
| `templates/LICENSE-PROPRIETARY.md` | Proprietary/commercial license template |
| `.github/workflows/compliance-audit.yml` | GitHub Actions workflow — runs audit on every PR |
| `hooks/pre-commit` | Git pre-commit hook — blocks commits with compliance gaps |

---

## 1. Setup Phase (Project Kick-Off)

Run this phase **once** when starting a new project or adopting the framework.

### Steps

1. Read `compliance-guidance.md` and `regulations-standards.md` in full.
2. Ask the user for the **deployment context**:
   - **Plugin / Extension** — runs inside a host app (GLPI, TopDesk, WordPress, etc.)
     - If Plugin: ask for the host application name and version.
   - **Standalone** — self-contained application.
   - **Hybrid / Microservice** — part of a larger system.
3. Copy `templates/COMPLIANCE.md` into the project root and use it as a starting point.
   Populate each Tag with `[OWN]`, `[ADOPT]`, or `[N/A]` and add a brief note.
4. Add the following line to `README.md`:
   ```
   Compliance Context: <Plugin for <Host> v<N> | Standalone | Hybrid>
   ```
5. If the project already has features built, populate `COMPLIANCE.md` reflecting the current state rather than starting from blank.

---

## 2. Development Phase (Ongoing)

Apply this during every feature change or PR.

1. Follow the **AI Decision Flow** in `compliance-guidance.md` §6:
   - Determine if the change affects a requirement tagged `[OWN]`, `[ADOPT]`, or `[N/A]`.
   - For `[OWN]` items: apply the rule from `regulations-standards.md` in the code.
   - For `[ADOPT]` items: verify the host component still supports the capability.
   - For `[N/A]` items: confirm the reason still holds.
2. Keep `COMPLIANCE.md` in sync — add new rows for features that introduce new compliance concerns.
3. Run `./compliance/audit-project-compliance.sh <project-path>` (or the `.ps1` equivalent) periodically to catch gaps early.
4. **Optional — install automation:**
   - **Pre-commit hook** — symlink or copy `compliance/hooks/pre-commit` into `.git/hooks/pre-commit` to check for gaps on every commit.
   - **CI workflow** — copy `compliance/.github/workflows/compliance-audit.yml` into your project's `.github/workflows/` directory to audit every PR.

---

## 3. Release Phase (Pre-Launch)

Run this phase when preparing a release.

1. Read `release-readiness.md`.
2. Start with **§0 — License Confirmation**:
   - Ask the user: open source or proprietary/commercial?
   - Execute the corresponding subsection (0a or 0b) — add license file, headers, update `README.md`, check dependency compatibility.
3. Walk through every subsequent section in order:
   - **§1** — Run the compliance audit script, resolve all gaps and risks.
   - **§2** — Bump version (semver), tag the release.
   - **§3** — Update `CHANGELOG.md`.
   - **§4** — Code quality gates (lint, format, types, tests, SAST, deps).
   - **§5** — Security hardening (secrets scan, CSP, rate limiting, OWASP review).
   - **§6** — Documentation review (README, API docs, ADRs).
   - **§7** — Build & CI/CD checks (reproducible build, container security).
   - **§8** — Marketplace preparation (GLPI, WordPress, etc. — run instead of or after §7 if marketplace-targeted).
   - **§9** — Observability (logging, metrics, alerts).
   - **§10** — Sign-off (smoke test, rollback plan, stakeholder approval).
   - **§11** — Post-release (publish, archive compliance artifacts).
4. If any check fails, **stop and report** the issue. Do not proceed until resolved.

---

## 4. Quick Reference

| When | Read | Do |
|------|------|----|
| Project start | `instructions.md` → `compliance-guidance.md` + `regulations-standards.md` | Set up context, generate `COMPLIANCE.md` |
| Every PR/feature | `compliance-guidance.md` §6 | Apply decision flow, keep matrix current |
| Release prep | `release-readiness.md` | Full checklist — license, audit, security, sign-off |
| Any time | `audit-project-compliance.sh` / `.ps1` | Spot-check for gaps |

---

*Copy this `compliance/` folder into any project and tell the AI:*
> *"Read `compliance/instructions.md` and follow it."*
