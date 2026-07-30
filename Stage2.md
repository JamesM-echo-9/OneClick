# Stage 2 — GLPI Marketplace readiness & release compliance (`oneclick`)

**Status:** In progress — Waves A–E done (1.2.2); Wave F remaining  
**Depends on:** [Stage1.md](Stage1.md) complete (security / theme-native UI / baseline matrix)  
**Saved:** 2026-07-30  
**Current plugin version:** 1.2.2  
**License:** GPLv3+ confirmed (2026-07-30) for GLPI Marketplace distribution  

## Goal

Prepare OneClick for submission to the **[GLPI Marketplace](https://plugins.glpi-project.org)** and close compliance gaps introduced by the updated framework in `compliance/` ([instructions.md](compliance/instructions.md), [release-readiness.md](compliance/release-readiness.md) §8, [regulations-standards.md](compliance/regulations-standards.md) §Host Platform Requirements).

Stage 1 made the plugin **safe and usable**. Stage 2 makes it **marketplace-acceptable**: Twig UI, no raw SQL, phpcs/PSR-12, complete matrix (including marketplace rows), consistent release packaging, and the same authorisation bar on **Change** templates as on Tickets.

**Compliance stance (Stage 2):** Context A — **Plugin for GLPI 11+**, targeting the **GLPI Marketplace**. Marketplace requirements are **`[OWN]`** and **cannot be adopted or waived** ([compliance-guidance.md](compliance/compliance-guidance.md) §1 Marketplace note).

**License:** **GPLv3+** confirmed with product owner (2026-07-30). Keep `LICENSE`, headers, `manifest.xml`, and README aligned.

---

## Marketplace gap summary (current vs required)

| Marketplace requirement | Current state | Severity |
|-------------------------|---------------|----------|
| Twig for all UI | Plugin `templates/` + `PluginOneclickView`; dashboard/forms/tabs migrated (1.2.0). Residual: CommonDBTM form chrome via core helpers | **Done (C)** |
| No raw SQL / ORM only | Install uses Migration `addField`/`addKey` + minimal id-only CREATE bootstrap (1.2.1); no runtime DDL; DML via `$DB->request` / CommonDBTM | **Done (D)** |
| phpcs / PSR-12 / GLPI standards | `phpcs.xml.dist` (PSR-12 + GLPI exclusions); CI on push/PR | **Done (D)** |
| Session + rights on every `front/` / `ajax/` | Ticket + Change fronts hardened (1.1.2) | **Done (B)** |
| `setup.php` / `hook.php` / XML metadata | Change classes/tables registered in 1.1.2; XML still needs Composer-style constraints | **Medium** |
| Directory name `oneclick` | Documented; preprod must stay lowercase | **Medium** (ops) |
| Public release archive + public XML | Release workflow packages `oneclick/`; `oneclick.xml` on `main` with `^11.0` + download_url | **Done (E)** |
| Clean uninstall | Drops Ticket + Change + audit tables; verify on preprod | **Medium** |
| `COMPLIANCE.md` marketplace section | Added in Wave A (1.1.2) | **Done (A)** |
| Compliance audit automation | Scripts in `compliance/` not wired into project CI / habit | **Medium** |
| License GPLv3+ | Confirmed 2026-07-30 | **Done (A)** |

---

### Wave A — Compliance matrix & marketplace declaration

Bring artifacts in line with the updated framework before large code moves.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **A1** | Declare marketplace target | Update README context (e.g. `Compliance Context: Plugin for GLPI 11+ (GLPI Marketplace)`) and note marketplace intent in `COMPLIANCE.md` header | Context line + matrix header accurate |
| **A2** | Add GLPI Marketplace rows to `COMPLIANCE.md` | Copy section from [templates/COMPLIANCE.md](compliance/templates/COMPLIANCE.md); tag every marketplace requirement `[OWN]` / `[N/A]` with notes reflecting **current** gaps until Waves B–E close them | Full marketplace table present |
| **A3** | Reconcile matrix with template | Align general GDPR/AI/Security rows with [templates/COMPLIANCE.md](compliance/templates/COMPLIANCE.md) granularity where useful; fix stale notes (e.g. version still saying 1.1.0 in places) | Matrix matches shipped 1.1.1+ behaviour |
| **A4** | Run compliance audit | `./compliance/audit-project-compliance.ps1 -ProjectPath .` (or `.sh`); save/review `audit-report.md`; fix Gaps/Risks or track them as Stage 2 items | Audit run documented; no unexplained Gaps |

*Note (2026-07-30): Windows `.ps1` currently fails to parse (encoding of em-dash in script). Prefer `.sh` on Linux CI or fix encoding in Wave F4.*

| **A5** | Confirm license (§0) | Confirm GPLv3+ for marketplace with James; ensure README License section + `LICENSE` + headers stay aligned | Written confirmation recorded in Stage 2 notes / PR |

**Wave A done when:** Marketplace is an explicit compliance target and the matrix lists every GLPI Marketplace requirement. ✅ (1.1.2)

---

### Wave B — Authorisation parity for Change templates (must-fix)

Stage 1 hardened **Ticket** create/dashboard/admin. **Change** flows still look like pre–Stage 1 ticket code.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **B1** | Harden `front/createchange.php` | Same bar as `create.php`: login, Operator/Admin, group + active + entity checks, Change CREATE right, audit log | Unauthorised POST cannot create Changes |
| **B2** | Harden change admin fronts | Session + `canAdminister()` on change template list/form/group form endpoints | No open admin Change CRUD |
| **B3** | Dashboard / visibility for Changes | If Changes appear on operator UI, filter by group/entity/active; empty states clear | Operators only see entitled Change templates |
| **B4** | Remove runtime `ALTER` on Change templates | Move `is_active` (and any other columns) into `plugin_oneclick_install` / update migration only | No schema changes inside `showForm` |
| **B5** | Extend authz tests | Cover Change create gates in `tests/run_authz_tests.php` (or PHPUnit) | Regression coverage for Change path |

**Wave B done when:** Change template paths meet the same security bar as Ticket paths. ✅ (1.1.2)

---

### Wave C — Twig UI migration (marketplace blocker)

[regulations-standards.md](compliance/regulations-standards.md): *“All UI rendering must use Twig templates. Inline HTML mixed into PHP files is not permitted.”*

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **C1** | Twig layout / registration | Add plugin `templates/` (and locales if needed); render via GLPI `TemplateRenderer` / approved pattern for plugins | Twig path proven with one screen |
| **C2** | Operator dashboard → Twig | Replace `front/dashboard.php` echo markup with Twig; keep CSRF/forms/theme classes | No HTML string building on dashboard |
| **C3** | Ticket template form / preview → Twig | Migrate `PluginOneclickTemplate::showForm` (+ preview) off inline HTML/JS-in-PHP where required | Admin ticket form Twig-based |
| **C4** | Profile / group / audit tabs → Twig | Migrate `profile`, `templategroup`, `audit` display helpers | Remaining ticket admin chrome Twig |
| **C5** | Change template UI → Twig | Same for Change forms, group tabs, create UX | Change UI Twig-based |
| **C6** | Ban new inline HTML | Document convention; optionally add a CI grep/fail for large `echo "<` blocks in `inc/` / `front/` | Policy + check in place |

**Wave C done when:** Marketplace Twig requirement is met for all plugin-owned screens (no substantive inline HTML UI). ✅ (1.2.0)

**Convention (C6):** New UI must go through `PluginOneclickView::display()` / `templates/`. Do not add `echo "<..."` markup in `front/` or `inc/`. GLPI dropdown/`Html::*` widgets may be captured with `PluginOneclickView::capture()` and passed into Twig as trusted HTML. Prefer CI grep in Wave D/F if regressions appear.

**Note:** This was the largest Stage 2 effort; dashboard landed first, then tabs/forms.

---

### Wave D — Database / ORM & coding standards

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **D1** | Replace raw `CREATE TABLE` strings | Prefer GLPI `Migration` helpers (`addField`, table creation APIs used by current GLPI 11 plugins) so install does not ship raw SQL strings where avoidable | Install/update passes marketplace “no raw SQL” review intent |
| **D2** | Audit remaining `$DB->query` | Eliminate runtime schema DDL; keep DML on ORM/`$DB->request` / `CommonDBTM` | Grep clean for ad-hoc DDL |
| **D3** | phpcs + GLPI ruleset | Add composer/dev tooling or document running GLPI’s phpcs; fix zero errors | `phpcs` clean on plugin tree |
| **D4** | PSR-12 / GLPI style pass | Indentation, braces, imports, naming across PHP | Consistent style; phpcs green |
| **D5** | Wire lint into CI | Add workflow job (or extend release workflow) to run phpcs + authz tests on PR | PRs cannot merge with lint/test fail |

**Wave D done when:** Coding standards and DB access match marketplace expectations. ✅ (1.2.1)

---

### Wave E — Plugin structure, packaging & marketplace metadata

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **E1** | Enrich `oneclick.xml` / `manifest.xml` | Marketplace-ready metadata: descriptions, authors, tags, **Composer-style** GLPI constraints (e.g. `^11.0`), download URL fields as required by current marketplace docs | XML validates against marketplace expectations |
| **E2** | Public XML + release archive | Host stable `.tar.gz`/`.zip` (GitHub Releases) and a **public** XML descriptor URL | Marketplace can fetch version + package |
| **E3** | Fix release packaging workflow | Update [`.github/workflows/release.yml`](.github/workflows/release.yml): repo root **is** the plugin; archive as `oneclick/` (remove obsolete `OneClick/` transform); exclude `compliance/` tooling noise if desired; exclude tests/dev only if marketplace allows | Artifact extracts to `plugins/oneclick/setup.php` |
| **E4** | Clean uninstall verification | Documented test: uninstall drops all `glpi_plugin_oneclick_*` tables; no orphan menus/config; reinstall works | Checklist signed on preprod |
| **E5** | Naming / install docs | Keep forcing lowercase `oneclick` directory; INSTALL/README marketplace section | Docs match marketplace + Stage 1 lessons |

**Wave E done when:** A stranger can download the official archive and submit/list the plugin on the marketplace structure checklist. ✅ (1.2.2 — tag `v1.2.2` / Release publishes the archive; XML live on `main`)

**E2 note:** Public XML URL is the raw file on `main`. The `download_url` becomes valid after tagging `v1.2.2` (Wave F6 / release workflow). Uninstall checklist is ready for preprod sign-off (E4).

---

### Wave F — Release readiness (framework §0–§11 subset)

Per [instructions.md](compliance/instructions.md) Release Phase and [release-readiness.md](compliance/release-readiness.md). Marketplace §8 is Waves C–E; this wave closes the rest needed to ship.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **F1** | Version & CHANGELOG truth | Reconcile CHANGELOG (still mixes 1.1.5 glassmorphism narrative with Stage 1 theme-native reality); bump to a coherent marketplace candidate (e.g. **1.2.0** after Twig) | One clear version story |
| **F2** | Secrets / OWASP spot-check | Secrets scan; re-review create/change entry points; CSRF still declared | No secrets; short security note in COMPLIANCE |
| **F3** | Docs for marketplace users | README install via marketplace/archive; link COMPLIANCE; admin/operator guides match Twig UI | Docs accurate |
| **F4** | Optional automation | Copy compliance CI workflow and/or pre-commit hook from `compliance/` into project | Audit runs on PR (optional but recommended) |
| **F5** | Preprod smoke + rollback | Install from release tarball on preprod; Ticket + Change one-click; uninstall/reinstall; document rollback | Sign-off checklist complete |
| **F6** | Tag & publish | `git tag vX.Y.Z`; GitHub Release with archive + checksums + compliance artifacts linked | Marketplace package published |

**Wave F done when:** A release candidate meets release-readiness §8 plus minimum §0–§6 / §10 for this plugin.

---

## Suggested execution sequence

1. **A1–A5** — Marketplace declaration + matrix + audit + license confirm  
2. **B1–B5** — Change-path authz (do not wait for Twig)  
3. **C1–C2** — Twig proof + dashboard  
4. **D3–D5** — phpcs early so Twig PRs stay clean  
5. **C3–C5** — Remaining Twig migrations  
6. **D1–D2** — Install/ORM cleanup  
7. **E1–E5** — XML, packaging, uninstall  
8. **F1–F6** — Version truth, docs, smoke, tag  

## Dependency map

```mermaid
flowchart TD
  S1[Stage 1 complete] --> A[Wave A: Matrix / marketplace declare]
  S1 --> B[Wave B: Change authz]
  A --> C[Wave C: Twig UI]
  B --> C
  A --> D[Wave D: phpcs / ORM]
  C --> D
  C --> E[Wave E: Package / XML]
  D --> E
  E --> F[Wave F: Release sign-off]
  B --> F
```

---

## Explicitly out of Stage 2

- New product features beyond marketplace/compliance needs (unless required for listing)  
- Full org DPIA / DPO / host-wide accessibility statement  
- Rewriting as a non-GLPI app  
- Changing license away from GPLv3+ without explicit approval  
- WordPress/TopDesk marketplace tracks  

---

## Preprod notes

- Host example: `192.168.1.1` — plugin path must remain **`/var/www/html/preprod/plugins/oneclick/`** (lowercase)  
- After each packaging change, install from the **tarball**, not only from `git clone`  
- Theme/a11y checklist from Stage 1 still applies after Twig migration  

## Reference docs

- [Stage1.md](Stage1.md)  
- [compliance/instructions.md](compliance/instructions.md)  
- [compliance/compliance-guidance.md](compliance/compliance-guidance.md)  
- [compliance/regulations-standards.md](compliance/regulations-standards.md) (§Host Platform / GLPI Marketplace)  
- [compliance/release-readiness.md](compliance/release-readiness.md) (§0 license, §8 marketplace)  
- [COMPLIANCE.md](COMPLIANCE.md)  
- [README.md](README.md)  
- [INSTALL.md](INSTALL.md)  
- [https://plugins.glpi-project.org](https://plugins.glpi-project.org)

---

## Progress log

| Date | Version | Notes |
|------|---------|-------|
| 2026-07-30 | 1.1.2 | Waves A–B: marketplace matrix, Change authz parity |
| 2026-07-30 | 1.2.0 | Wave C: Twig UI (`templates/`, dashboard, tabs, Ticket/Change forms, preview JS) |
| 2026-07-30 | 1.2.1 | Wave D: Migration schema helpers, PSR-12 phpcs, CI lint+authz |
| 2026-07-30 | 1.2.2 | Wave E: oneclick.xml, fixed release packaging, INSTALL/uninstall docs |  
