# OneClick — Compliance Matrix

**Compliance Context:** Plugin for GLPI 12.0.x (GLPI Marketplace)  
**Host:** GLPI (https://glpi-project.org)  
**Marketplace target:** [GLPI Marketplace](https://plugins.glpi-project.org)  
**License:** GPLv3+ (confirmed 2026-07-30 for marketplace distribution)  
**Plugin version:** 1.2.3  
**Saved:** 2026-07-30  

Tag meanings follow [compliance/compliance-guidance.md](compliance/compliance-guidance.md):
`[OWN]` implement in plugin · `[ADOPT]` rely on host/org · `[N/A]` not applicable (with reason).

Marketplace requirements are **`[OWN]`** and cannot be waived ([compliance-guidance.md](compliance/compliance-guidance.md) §1).

## Purpose of processing (plugin-owned)

| Data | Purpose | Notes |
|------|---------|--------|
| Template definition (`name`, JSON `content`, entity, active, author `users_id`) | Let admins define reusable ticket/change presets | Configuration; `users_id` is template author |
| Template↔group links | Restrict which operators may use a template | Ticket + Change group tables; org group membership from GLPI |
| Profile rights bits | Operator vs Admin access to plugin features | Stored in `glpi_plugin_oneclick_profiles` |
| Tickets / Changes created via OneClick | Helpdesk logging | Created in GLPI `Ticket` / `Change`; retention/history **`[ADOPT]`** GLPI |
| Audit events | Trace who changed templates / created tickets from templates | `glpi_plugin_oneclick_audits`: user, action, template id, ticket id only |

Default ticket status when unset in template: **CLOSED** (intentional quick logging of already-handled work).

---

## GDPR

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Lawful basis | [ADOPT] | Org/GLPI deployment decides basis for ITSM personal data. |
| Consent | [N/A] | No consent collection; staff ITSM tool under employer control. |
| Data minimisation | [OWN] | Plugin stores template config + author id + group links + profile bits + minimal audit ids only. |
| Purpose limitation | [OWN] | Template/group/rights used only for one-click ticket creation and admin of those templates. |
| Storage limitation | [ADOPT] | Plugin rows live in GLPI DB; follow host backup/retention. No separate long-term analytics store. |
| Access & portability (SAR) | [ADOPT] / [OWN] | Tickets via GLPI. Plugin can identify templates by `users_id`; full SAR export assist deferred (Stage 1 Wave E / later). |
| Right to erasure | [ADOPT] / [OWN] | Tickets via GLPI. Deleting templates/group links is admin-controlled; dedicated erase-by-user assist deferred. |
| Right to rectification | [ADOPT] | GLPI user/ticket forms; templates editable by OneClick Admin. |
| Right to restrict processing | [ADOPT] | Org/GLPI process. |
| DPIA | [ADOPT] | Org decides; plugin is low-complexity template tooling. |
| Breach notification | [ADOPT] | Org + GLPI hosting process. |
| DPO | [ADOPT] | Org. |
| Privacy by Design & Default | [OWN] | Authorisation on create/list; entity + group scoping; no external processors. |
| International transfers | [N/A] | Plugin does not call external APIs; data stays in host DB. |
| Records of processing (RoPA) | [ADOPT] | Org maintains RoPA; this matrix documents plugin slice. |
| Data processing agreement | [ADOPT] | Org ↔ hoster/processors; plugin introduces no extra processor. |

## EU AI Act

| Requirement | Tag | Notes |
|-------------|-----|-------|
| All AI Act obligations | [N/A] | Plugin contains no AI system and does not call LLMs. |

## ePrivacy

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Cookies & tracking | [N/A] | No plugin cookies beyond GLPI session `[ADOPT]`. |
| Direct marketing | [N/A] | No marketing features. |
| Communications confidentiality | [ADOPT] | Host TLS/session. |

## Digital Services Act

| Requirement | Tag | Notes |
|-------------|-----|-------|
| DSA platform obligations | [N/A] | Not an online platform/VLOP; internal ITSM plugin. |

## Accessibility (EN 301 549 / WCAG)

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Perceivable / Operable / Understandable / Robust | [ADOPT] | Renders inside GLPI UI chrome and active theme. |
| WCAG 2.2 AA (plugin-owned markup) | [OWN] | Operator table + admin forms use GLPI/`tab_cadre`/Bootstrap modal; dashboard caption, `scope`, aria-label on create. Manual dual-theme checklist: `docs/THEME_A11Y_CHECKLIST.md`. |
| Accessibility statement | [ADOPT] | Whole GLPI deployment statement is org-owned. |
| Audit & testing | [OWN] | Light manual check after theme-native UI; deeper audits with host. |

## Security

| Requirement | Tag | Notes |
|-------------|-----|-------|
| OWASP Top 10 (plugin surface) | [OWN] | Authorisation on create/dashboard/admin; output escaping; no stack traces to browser; CSRF via GLPI forms. |
| Input validation | [OWN] | Template fields via GLPI dropdowns + JSON content; create validates rights/group/entity/active. |
| Authentication & authorisation | [ADOPT] / [OWN] | Auth/session `[ADOPT]` GLPI. Feature authz `[OWN]` Operator/Admin bits + group/entity checks. |
| Secrets management | [N/A] | No API keys/secrets in plugin. |
| Dependency scanning | [ADOPT] | Org/CI; PHP plugin with no Composer lock of its own. |
| HTTPS/TLS | [ADOPT] | Web server / GLPI. |
| CSP | [ADOPT] | Host headers. |
| Rate limiting | [ADOPT] | Perimeter/host. |
| Session management | [ADOPT] | GLPI PHP sessions. |

## Code quality

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Linting & formatting | [OWN] | Follow GLPI/PSR style in plugin PHP. |
| Type safety | [OWN] | Incremental typed helpers where practical (PHP 8.1+). |
| Testing | [OWN] | Critical-path CLI tests: `tests/run_authz_tests.php` (rights bits, create gates). |
| Static analysis | [ADOPT] / [OWN] | Prefer org SAST; plugin-owned review on authz paths. |
| Documentation | [OWN] | README, INSTALL, admin/operator guides, this matrix, Stage1.md. |
| Code review | [ADOPT] | Org process. |
| Semantic versioning / CHANGELOG | [OWN] | See CHANGELOG.md; plugin version 1.2.3. |

## DevOps & CI/CD

| Requirement | Tag | Notes |
|-------------|-----|-------|
| CI/CD, containers, observability, IaC | [ADOPT] | Org/GLPI hosting; plugin is a drop-in directory. |

## Privacy engineering

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Anonymisation | [N/A] / [ADOPT] | Not required for template config; ticket PII handled by GLPI. |
| Encryption at rest / in transit | [ADOPT] | Host DB and TLS. |
| Logging | [OWN] / [ADOPT] | Plugin audit table `glpi_plugin_oneclick_audits` (who/when/action/template/ticket id only). GLPI ticket history `[ADOPT]`. |
| Data classification | [OWN] | Templates = internal config; tickets = per org ITSM classification. |
| CMP | [N/A] | No cookie CMP in plugin. |

## Environmental / VCS / licensing

| Requirement | Tag | Notes |
|-------------|-----|-------|
| Green coding | [OWN] | Simple queries; no heavy client assets. |
| Sustainable hosting | [ADOPT] | Org. |
| Git conventions / branch protection / no secrets | [ADOPT] / [OWN] | Org git process; no secrets in plugin tree. |
| License compliance | [OWN] | GPLv3+ confirmed for marketplace; LICENSE + headers + README aligned. |
| Export controls | [N/A] | No cryptography beyond host TLS. |

---

## Host Platform Requirements — GLPI Marketplace

See [regulations-standards.md](compliance/regulations-standards.md) §GLPI Marketplace. Status reflects Stage 2 progress.

| Requirement | Tag | Notes |
|-------------|-----|-------|
| PHP-FIG PSR-12 coding standards | [OWN] | `phpcs.xml.dist` PSR-12 with GLPI-compatible exclusions (global Plugin* classes, side-effect guards, CommonDBTM snake_case hooks). |
| GLPI coding standards | [OWN] | Plugin conventions retained; style pass in 1.2.1. |
| phpcs zero linting errors | [OWN] | Zero errors locally (`php tools/phpcs.phar`); CI `.github/workflows/ci.yml` runs phpcs + authz tests. |
| No raw SQL (ORM only) | [OWN] | Install: Migration `addField`/`addKey` after minimal id-only table bootstrap (1.2.1). Runtime DML via `$DB->request` / CommonDBTM; no runtime DDL. |
| Twig templating | [OWN] | Plugin screens use `@oneclick/*.html.twig` via `PluginOneclickView` / `TemplateRenderer` (1.2.0). GLPI `showFormHeader`/`showFormButtons` and core Search remain; dropdown widgets captured into Twig. |
| Session checks on front/ajax | [OWN] | Ticket + Change fronts require login (1.1.2). |
| Rights validation on all entry points | [OWN] | Ticket hardened Stage 1; Change create/admin hardened 1.1.2. |
| setup.php (plugin_version + plugin_init) | [OWN] | Present; registers Ticket + Change classes (1.1.2). |
| hook.php (install/uninstall) | [OWN] | Present; Change tables + audits + Super-Admin rights (1.1.2); Migration-centric schema (1.2.1). |
| myplugin.xml metadata file | [OWN] | `oneclick.xml` (marketplace) + `manifest.xml`; key `oneclick`, license, authors, `~12.0.0`. |
| Clean uninstall (no orphaned data) | [OWN] | Uninstall drops all `glpi_plugin_oneclick_*` tables; checklist in docs/UNINSTALL_CHECKLIST.md (preprod sign-off). |
| Directory naming / structure | [OWN] | Key `oneclick`; INSTALL/README enforce lowercase path. |
| Public release archive | [OWN] | GitHub Releases: `oneclick-X.Y.Z.tar.gz` via fixed workflow (extracts to `oneclick/setup.php`). |
| Public XML descriptor | [OWN] | https://raw.githubusercontent.com/JamesM-echo-9/OneClick/main/oneclick.xml |
| Version constraints in XML | [OWN] | Composer-style `~12.0.0` in oneclick.xml (GLPI 12.0.0–12.0.99). |
| Naming conventions (dir, tables, FKs) | [OWN] | Key `oneclick`; tables `glpi_plugin_oneclick_*`; dir must be lowercase `oneclick`. |

---

## ADOPT evidence (host)

| Capability | Evidence |
|------------|----------|
| Authentication / session | GLPI 12.0.x login (local/LDAP/SSO); plugin uses `Session` and GLPI CSRF-compliant forms. |
| Database / encryption at rest | GLPI MariaDB/MySQL datastore and host disk encryption policy. |
| TLS | Host web server terminating HTTPS for GLPI. |
| Ticket / Change CRUD, history, retention | Core `Ticket` / `Change` itemtypes; OneClick calls `::add` only after plugin authz. |
| UI theme / base a11y | GLPI Tabler/Bootstrap theme selected by user/admin (until Twig migration still PHP chrome). |
