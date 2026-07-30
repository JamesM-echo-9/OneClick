# Release Readiness Checklist

This document guides final release preparation. An AI or release manager should walk
through each section in order. Every item must be resolved before the release ships.

---

## 0. License Confirmation

**Action**: Confirm the licensing model before proceeding.

- [ ] Ask the user: *"Should this project use **open source** or **proprietary/commercial** licensing?"*
- [ ] Based on the answer, jump to §0a (Open Source) or §0b (Proprietary).

### 0a. Open Source License

- [ ] Choose an OSI-approved license:
      - **MIT** — Permissive, maximises adoption.
      - **Apache 2.0** — Permissive with patent grant; recommended for projects
        accepting contributions.
      - **GPL v3** — Copyleft; derivative works must also be GPL.
      - **LGPL v3** — Copyleft with library exception.
      - **AGPL v3** — Copyleft; network use counts as distribution.
- [ ] Add the chosen `LICENSE` file to the repository root (copy the standard template).
- [ ] Update `README.md` with a "License" section referencing the `LICENSE` file.
- [ ] If using Apache 2.0, add a `NOTICE` file if required.
- [ ] Scan all dependencies (including transitive) for license compatibility:
      - Permissive + Apache 2.0: compatible with everything.
      - GPL/AGPL: may restrict distribution; flag for review.
- [ ] Add a `LICENSE-DEPS.md` or use an SPDX SBOM to document third-party licenses.
- [ ] Ensure `package.json` (or equivalent) has a `license` field set.
- [ ] Add standard OSS badges to `README.md` (license, CI, coverage).

### 0b. Proprietary / Commercial License

- [ ] Add a proprietary `LICENSE` file to the repository root (template below).
- [ ] Update `README.md` with "All Rights Reserved" or a commercial license notice.
- [ ] Ensure `package.json` (or equivalent) has `"license": "UNLICENSED"` or
      `"license": "SEE LICENSE IN LICENSE"`.
- [ ] Add proprietary license header to every source file (or a repo-level notice).
- [ ] Verify no GPL/AGPL dependencies are linked (they can force source disclosure).
- [ ] If distributing to customers, prepare a separate `EULA.md` or click-wrap
      license acceptance flow.
- [ ] Mark the repository as `Private` unless a public trial / open-core model is
      intended.

#### Proprietary License Template

```
Copyright (c) [Year] [Company Name]. All rights reserved.

This software and its source code are proprietary and confidential.
Unauthorised copying, transfer, or use of this software, via any
medium, is strictly prohibited without prior written permission from
[Company Name].
```

---

## 1. Compliance Audit

- [ ] Run the compliance audit tool against the project:
      - PowerShell: `./compliance/audit-project-compliance.ps1 -ProjectPath .`
      - Bash: `./compliance/audit-project-compliance.sh .`
- [ ] Review the generated `audit-report.md`.
- [ ] Resolve all **Gaps** — every canonical requirement must be tagged `[OWN]`,
      `[ADOPT]`, or `[N/A]`.
- [ ] Resolve all **Risks** — missing notes for `[ADOPT]` or `[N/A]` tags.
- [ ] Verify the `Compliance Context:` line exists in `README.md`.
- [ ] Verify `COMPLIANCE.md` exists with the full compliance matrix.
- [ ] Update `COMPLIANCE.md` with any new features introduced since the last audit.

---

## 2. Versioning

- [ ] Determine the next version using [Semantic Versioning](https://semver.org):
      - MAJOR: breaking API / backward-incompatible changes.
      - MINOR: new backwards-compatible functionality.
      - PATCH: backwards-compatible bug fixes.
- [ ] Update the version in all relevant files:
      - `package.json`, `Cargo.toml`, `pyproject.toml`, etc.
      - Any `version` constants or config files.
      - `README.md` version badge (if applicable).
- [ ] Tag the release commit: `git tag -a v<version> -m "Release v<version>"`.

---

## 3. Changelog

- [ ] Update `CHANGELOG.md` following [Keep a Changelog](https://keepachangelog.com).
- [ ] Group changes under: `Added`, `Changed`, `Deprecated`, `Removed`, `Fixed`,
      `Security`.
- [ ] Ensure the changelog covers all PRs merged since the last release.
- [ ] Move the new version to the top; leave `[Unreleased]` for future work.

---

## 4. Code Quality Gates

- [ ] **Linting** — All source files pass the project linter without warnings:
      - ESLint, Ruff, golangci-lint, etc.
- [ ] **Formatting** — All source files match the project formatter:
      - Prettier, Black, gofmt, etc.
- [ ] **Type checking** — Strict type checks pass:
      - TypeScript `--strict`, mypy, Pydantic, etc.
- [ ] **Tests** — All tests pass:
      - `npm test`, `pytest`, `cargo test`, etc.
      - Verify 80%+ coverage on critical paths (or the project's stated threshold).
- [ ] **Static analysis** — Run SAST and resolve all findings above the agreed
      severity threshold:
      - SonarQube, CodeQL, Bandit, Semgrep.
- [ ] **Dependency scan** — No known vulnerabilities in direct or transitive
      dependencies:
      - `npm audit`, `pip-audit`, `cargo audit`, Trivy, Dependabot.
      - For critical/high CVEs: patch or add a documented exception.

---

## 5. Security Hardening

- [ ] **Secrets scan** — Run a secrets scanner and confirm zero credentials in the
      repository:
      - `truffleHog`, `git-secrets`, `ggshield`.
- [ ] **Environment variables** — Verify no `.env` or secrets file is committed
      (check `.gitignore`).
- [ ] **HTTPS/TLS** — Confirm all production endpoints enforce TLS 1.2+.
- [ ] **CSP headers** — Content Security Policy is configured and does not block
      the application's legitimate resources.
- [ ] **Rate limiting** — Login, API, and public endpoints have rate limiting
      enabled.
- [ ] **Session security** — Cookies use `Secure`, `HttpOnly`, and `SameSite`
      attributes; session expiry is configured.
- [ ] **OWASP Top 10** — Review the [OWASP Top 10](https://owasp.org/www-project-top-ten/)
      against the application and verify mitigations.
- [ ] **Dependency supply chain** — Verify lock files are up to date and signed
      commits are enforced for critical dependencies.

---

## 6. Documentation

- [ ] **README.md** — Up to date, includes:
      - Project description and purpose.
      - Installation / setup instructions.
      - Usage examples.
      - Configuration reference.
      - `Compliance Context:` line (required by §5 of compliance-guidance.md).
      - License section.
      - Link to `COMPLIANCE.md`.
- [ ] **COMPLIANCE.md** — Exists and is complete (verified in §1 above).
- [ ] **API documentation** — Auto-generated or hand-written docs for all public
      endpoints/modules.
- [ ] **Architecture Decision Records (ADRs)** — Any significant decisions made
      during this release cycle are documented.
- [ ] **Environment setup** — A `CONTRIBUTING.md` or `DEVELOPMENT.md` with
      onboarding steps.
- [ ] **Deployment guide** — Steps to deploy the release (or link to CI/CD pipeline
      docs).

---

## 7. Build & CI/CD

- [ ] **CI pipeline** — The latest commit on the release branch passes:
      - Lint → Type-check → Test → Build → SAST → Dependency scan.
- [ ] **Build reproducibility** — The build is deterministic (same inputs produce
      the same artifact). Pin toolchain versions.
- [ ] **Container build** — If applicable:
      - Dockerfile uses a minimal base image (e.g., `alpine`, `distroless`).
      - Container runs as non-root user.
      - Image is scanned for vulnerabilities (Trivy, Grype).
      - Image is tagged with the release version.
- [ ] **Artifact publication** — Artifacts (npm package, Docker image, binary, etc.)
      are published to the correct registry.
- [ ] **Infrastructure as Code** — Any infrastructure changes for this release are
      versioned and reviewed.

---

## 8. Marketplace Preparation

Run this section **instead of or in addition to** §7 if the release targets a host
platform's marketplace (GLPI Marketplace, WordPress Plugin Directory, etc.).

- [ ] **Check marketplace requirements** — Read `regulations-standards.md` §Host
      Platform Requirements for the target marketplace.
- [ ] **Coding standards** — Run the platform's linter (e.g., `phpcs` for GLPI) and
      confirm zero errors.
- [ ] **No raw queries** — Verify no raw SQL exists; all database access uses the
      host's ORM (e.g., `DBmysqlIterator`, `CommonDBTM` for GLPI).
- [ ] **Templating** — Confirm all UI rendering uses the host's approved template
      engine (e.g., Twig for GLPI). No inline HTML in PHP files.
- [ ] **Access controls** — Every `front/` and `ajax/` entry point enforces session
      checks and rights validation.
- [ ] **Plugin structure** — Verify the required structural files exist and are
      correct:
      - `setup.php` with `plugin_version_*()` and `plugin_init_*()`.
      - `hook.php` with install/uninstall logic.
      - Platform metadata file (e.g., `myplugin.xml` for GLPI).
- [ ] **Clean uninstall** — Test that uninstallation drops custom tables and removes
      configuration cleanly with no orphaned data.
- [ ] **Naming conventions** — Verify directory name, DB table prefixes, and foreign
      key fields match platform conventions.
- [ ] **Public release archive** — Create `.tar.gz` or `.zip` and host it at a
      stable download URL (GitHub Releases).
- [ ] **XML descriptor** — If required, ensure the platform metadata XML is publicly
      accessible and contains correct version constraints.
- [ ] **Version constraints** — Verify Composer-style version constraints in the
      metadata file match the supported host versions (e.g., `~10.0.0`, `^11.0`).

---

## 9. Observability & Monitoring

- [ ] **Structured logging** — All services log in a structured format (JSON) with
      consistent fields.
- [ ] **Health checks** — Readiness and liveness endpoints are implemented and
      documented.
- [ ] **Metrics** — Key metrics (request rate, error rate, latency) are exported
      and dashboards are updated.
- [ ] **Alerts** — Critical SLO alerts are configured and have been tested.
- [ ] **Audit logging** — Security-relevant events (logins, privilege changes,
      data access) are logged with timestamps and actor identity.

---

## 10. Release Checklist Sign-Off

- [ ] **Smoke test** — Deploy the release artifact to a staging environment and
      run a manual or automated smoke test.
- [ ] **Rollback plan** — The release can be rolled back within [X] minutes without
      data loss. Document the rollback steps.
- [ ] **Database migrations** — All migrations are backwards-compatible or have a
      documented forward/backward plan.
- [ ] **Breaking changes** — If this is a MAJOR release, breaking changes are
      communicated to stakeholders at least one cycle in advance.
- [ ] **Stakeholder approval** — Product owner or release manager has signed off.
- [ ] **Release notes** — Publish release notes (GitHub Release, changelog, or
      internal wiki).

---

## 11. Post-Release

- [ ] Tag pushed to remote: `git push origin v<version>`.
- [ ] Release published to the distribution channel (npm, Docker Hub, GitHub
      Releases, marketplace, etc.).
- [ ] `COMPLIANCE.md` and `audit-report.md` are archived with the release (or
      linked in the release notes).
- [ ] **Dependencies** — Update `README.md` if the release changes system
      requirements.
- [ ] Schedule the next compliance audit and release review.

---

*This document is a companion to `regulations-standards.md`, `compliance-guidance.md`,
and the audit scripts in this directory. Review and update the checklist when the
release process changes.*
