# Stage 1 — security foundation, GLPI-native UI, compliance baseline (`oneclick`)

**Status:** Stage 1 complete in code/docs — Waves A–E done (E3/E4 host sign-off via checklist)  
**Saved:** 2026-07-30  
**Plugin version:** 1.1.0  

## Goal

Make the OneClick GLPI plugin **safe to operate**, **visually native to GLPI** (default / user-selected theme), **aligned with its scope**, and **compliance-ready** for Context A before any further feature work.

OneClick already delivers the core product idea (admin templates → group assignment → one-click ticket creation). Stage 1 closes the gaps that block a trustworthy v1: broken/missing authorisation, schema drift, a later “modern” custom look that fights the host theme, missing compliance artifacts, and the highest-risk OWASP issues in plugin-owned code.

**Compliance stance (Stage 1):** This is a **plugin / extension for GLPI** ([compliance/compliance-guidance.md](compliance/compliance-guidance.md) **Context A**). Host-fulfilled requirements are **`[ADOPT]`** (auth, session, TLS, DPO/breach/RoPA process, base UI chrome **and theme**). Behaviour and data the plugin introduces are **`[OWN]`** (input validation, feature authorisation, plugin data minimisation/purpose/storage, any remaining custom UI a11y, tests/docs for plugin code). There is **no AI system** → EU AI Act is **`[N/A]`**.

**Product intent (unchanged):** Helpdesk operators create common tickets from pre-defined templates in one click; admins CRUD templates and assign them to groups; visibility is group- and entity-scoped; rights are Operator vs Admin.

**UI intent (Stage 1):** Revert the custom card/grid “modern” dashboard (and related hard-coded chrome) so the plugin **looks and behaves like standard GLPI**, following the **active GLPI theme** (colours, buttons, tables, modals, spacing). Prefer host components and classes over plugin-owned CSS.

---

## Current baseline (what already exists)

| Area | State |
|------|--------|
| Template CRUD + Simple/Complex form + preview | Present |
| Group ↔ template assignment | Present |
| Operator dashboard + create flow | Present (authz incomplete; **custom card CSS**) |
| Profile rights (Operator bit 1 / Admin bit 2) | Present (custom table; session cache) |
| Entity + recursive fields on templates | Present |
| Docs (README, INSTALL, admin/operator guides) | Present |
| Packaging (`manifest.xml`, GPLv3 LICENSE) | Present (version **1.0.1**) |
| Compliance context line / `COMPLIANCE.md` | **Missing** |
| Automated tests | **Missing** |
| Plugin-owned audit of template/ticket actions | **Missing** (scope asked for it) |
| Install schema includes `is_active` | **Missing** (runtime ALTER in form) |
| Theme-native operator UI | **Missing** (hard-coded white cards, shadows, grid) |

---

## Issues identified (review findings)

### Critical — security / authorisation `[OWN]`

| ID | Issue | Where | Why it matters |
|----|--------|-------|----------------|
| **S1** | **Ticket create has no Operator check, no group membership check, no active/entity check** | `front/create.php` | Any logged-in GLPI user who can POST `template_id` can create tickets from any template. Broken access control (OWASP). |
| **S2** | **Dashboard rights check is a no-op** | `front/dashboard.php` | Condition never denies; page is effectively open to any session that can load the URL. |
| **S3** | **Admin list page gates on Profile UPDATE, not OneClick Admin** | `front/pluginoneclicktemplate.php` | Wrong capability: profile editors get in; OneClick Admins without profile UPDATE may be blocked. |
| **S4** | **Dashboard menu always advertised** | `PluginOneclickDashboard::getMenuContent()` | Menu entry is not gated on Operator right (unlike template admin menu logic). |
| **S5** | **Preview modal builds HTML from unsanitised field values** | `PluginOneclickTemplate::showForm` JS `previewTemplate()` | Stored/reflected XSS risk when title/description contain markup. |
| **S6** | **Template name echoed without escaping on dashboard** | `dashboard.php` card title | XSS if an admin stores HTML/JS in template name. |
| **S7** | **Exception stack traces rendered to the browser** | `pluginoneclicktemplategroup.form.php` | Information disclosure; hostile for production. |

### High — correctness / schema / rights / UI theme

| ID | Issue | Where | Why it matters |
|----|--------|-------|----------------|
| **H1** | **`is_active` not created in `plugin_oneclick_install()`** | `hook.php` vs runtime ALTER in `showForm` | Fresh installs break dashboard query (`t.is_active = 1`) until someone opens an admin form; migrations belong in install/upgrade only. |
| **H2** | **Dashboard query ignores entity / recursive scope** | `dashboard.php` | Operators may see/create from templates outside their active entity (README claims entity filtering). |
| **H3** | **Rights cached in `$_SESSION['glpi_plugin_oneclick_rights']` with no invalidate on profile save** | `hasRight()` + profile form | Forces logout (documented workaround); profile save should clear cache. |
| **H4** | **Custom rights not registered in GLPI’s native rights system** | `glpi_plugin_oneclick_profiles` + `$rightname = 'plugin_oneclick'` | `Session::haveRight('plugin_oneclick', …)` on dashboard does not match the custom bit model → confusing and easy to get wrong. |
| **H5** | **Users with both Operator and Admin: menu overwrite** | `PluginOneclickTemplate::getMenuContent()` | Second assignment overwrites first; dual-role UX/menu placement is unclear. |
| **H6** | **Debug shim / leftover comments** | `front/template.form.php`, commented debug paths | Not ship-ready; shim exists only to paper over wrong URL. |
| **H7** | **Custom “modern” dashboard look fights the host theme** | `dashboard.php` inline `.oneclick-*` CSS; hard-coded `#fff` / greys / shadows / hover transforms; preview modal uses hard-coded white overlay | Operators see a plugin-specific skin instead of the default or user-selected GLPI theme; dark themes and brand themes will look wrong; more CSS to maintain and to audit for a11y. |

### Medium — scope / compliance / quality

| ID | Issue | Notes |
|----|--------|-------|
| **M1** | **No compliance context line in README** | Required artifact ([compliance-guidance.md](compliance/compliance-guidance.md) §5). Use `Compliance Context: Plugin for GLPI 11+`. |
| **M2** | **No `COMPLIANCE.md` matrix** | Every `regulations-standards.md` line needs `[OWN]` / `[ADOPT]` / `[N/A]` + ADOPT evidence for GLPI 11+. |
| **M3** | **No plugin audit/logging of template changes or one-click creates** | Called out in project scope §3.2; tickets themselves are in GLPI history `[ADOPT]`, but template CRUD/create-from-template is plugin-owned. |
| **M4** | **No automated tests** | Scope §5 + code-quality `[OWN]`; at least rights gate + create authorisation + group visibility. |
| **M5** | **License text mismatch** | README says GPLv2+; `LICENSE` + headers say GPLv3+. Pick one and align. |
| **M6** | **Scope doc still says QuickCalls / `quickcalls` paths & tables** | `QuickCalls_Plugin_Project_Scope.txt` is stale vs shipped OneClick naming. |
| **M7** | **No CHANGELOG** despite semver 1.0.1 | Code-quality / release hygiene. |
| **M8** | **Default create status CLOSED** | Documented for “quick logging”; confirm this remains intentional product behaviour (not a bug), and that Ticket rights still apply on `Ticket::add`. |
| **M9** | **SAR / erasure assist for plugin-owned rows** | Templates store `users_id`; group links and profile rights are org config. Stage 1 should document purpose + what is personal data; optional admin export/delete can be Stage 1 light or deferred with an explicit note in the matrix. |
| **M10** | **Accessibility of operator UI** | After theme revert, prefer **`[ADOPT]`** GLPI chrome; only remaining plugin markup needs a light WCAG check (keyboard, labels, focus). Do not invest in polishing custom card CSS that will be removed. |

### Low / N/A (document, do not over-build)

| Topic | Tag | Note |
|-------|-----|------|
| EU AI Act | `[N/A]` | No AI system, no LLM calls. |
| ePrivacy cookies / CMP / DSA | `[N/A]` / `[ADOPT]` | No plugin cookies or platform hosting role. |
| Auth, session, TLS, CSP, perimeter rate limits | `[ADOPT]` | GLPI + hosting. |
| Lawful basis, DPO, breach, RoPA, org DPAs | `[ADOPT]` | Org/process; document only. |
| International transfers | `[N/A]` | Plugin does not call external processors; tickets stay in host DB. |
| Base theme / colour / contrast | `[ADOPT]` | After Wave C, UI should inherit active GLPI theme. |

---

### Wave A — Authorisation & access control (must-fix first)

Highest operational risk. Fix before UI rewrite so create/list behaviour is correct while the dashboard markup is being replaced.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **A1** | Harden `create.php` | Require Operator (or Admin) right; verify template exists, `is_active`, entity visibility, and current user is in an assigned group; then create | Unauthorised POST cannot create tickets |
| **A2** | Harden `dashboard.php` rights + query | Deny with `Html::displayRightError()` unless Operator/Admin; filter by groups **and** active entity / recursive rules (keep listing markup for Wave C) | Only entitled templates listed |
| **A3** | Fix admin list gate | Require OneClick Admin (`hasRight(2)`), not Profile UPDATE | Admin UI matches product rights model |
| **A4** | Gate dashboard menu | `PluginOneclickDashboard::getMenuContent` only when Operator (or Admin) entitled | Menu matches rights |
| **A5** | Clarify dual-role menus | Users with both rights see both Assistance dashboard and Administration admin entry without overwrite | Both menus work when both bits set |
| **A6** | Invalidate rights session cache | Clear `$_SESSION['glpi_plugin_oneclick_rights']` on profile rights save (and document remaining logout cases if any) | Rights changes apply without tribal knowledge where possible |

**Wave A done when:** Operator/Admin boundaries hold on every front entry point; create cannot be abused by IDOR. ✅

---

### Wave B — Schema, input safety & ship hygiene

Unblocks a correct dashboard query on fresh installs and removes XSS/info-leak before the UI rebuild embeds escaping properly.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **B1** | Install/migrate `is_active` | Add column in `plugin_oneclick_install()` / migration path; remove runtime `ALTER` from `showForm` | Fresh install works without opening admin form |
| **B2** | Escape / sanitise UI output | Escape template names wherever rendered; escape or text-encode preview field values (finish fully in Wave C if preview is rewritten) | No HTML injection from template fields |
| **B3** | Stop leaking exceptions | Replace stack-trace UI with generic error + server log | No tracebacks in browser |
| **B4** | Remove debug shim noise | Retire or clearly document `template.form.php` shim; strip dead debug comments | Plugin tree looks production-intent |
| **B5** | Confirm Ticket::add rights | Ensure create path still respects GLPI ticket create rights; document CLOSED default as intentional | Product behaviour explicit and safe |

**Wave B done when:** Schema is honest, XSS/info-leak fixes landed (or clearly owned by Wave C rewrite), no debug leftovers blocking release confidence. ✅

---

### Wave C — Revert to standard GLPI look & theme (product UX)

Replace the later “modern” custom appearance with **standard GLPI patterns** so the UI follows the **default or user-selected theme**. Do this *after* authz/schema so the new markup is built on the correct listing rules, and *before* compliance a11y notes / final tests so we do not polish throwaway CSS.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **C1** | Remove custom dashboard skin | Delete the inline `<style>` block and `.oneclick-grid` / `.oneclick-card` / hover/shadow/hard-coded colour rules in `front/dashboard.php` | No plugin-owned colour/shadow/card CSS on the operator page |
| **C2** | Rebuild operator list with GLPI chrome | Present templates using host patterns (e.g. `tab_cadre` / standard list or GLPI/Tabler structures already used elsewhere in admin UI—**no** bespoke white cards). One clear action control per template (“Create Ticket”) using normal GLPI/Bootstrap button classes **without** inline colour/width hacks unless required for layout | Dashboard looks at home in Assistance beside other GLPI pages |
| **C3** | Theme inheritance check | Verify operator + admin OneClick pages under at least two GLPI themes (e.g. default light + a dark or alternate branded theme). No hard-coded `#fff`, `#333`, fixed grey borders, or white modal panels | Colours, borders, and buttons track the active theme |
| **C4** | Native preview UX | Replace the hand-rolled fixed overlay (`background:white`, `rgba(0,0,0,0.5)`, inline table HTML) with a GLPI-friendly approach (core modal helper / `tab_cadre` preview region / equivalent). Escape all values as part of the rewrite | Preview matches GLPI dialogs; XSS from S5 closed |
| **C5** | Icon & control consistency | Prefer GLPI Tabler icons (`ti ti-*`) consistently; drop mixed Font Awesome where GLPI already provides an equivalent; keep Simple/Complex toggles as ordinary `btn` / `btn-primary` state via theme classes only | Controls look like core GLPI forms |
| **C6** | Docs / screenshots alignment | Update operator (and admin if needed) guide wording that describes “cards” or a custom grid so docs match the standard list/table UI | Docs match the theme-native UI |

**Wave C done when:** No custom modern skin remains; operator and preview UIs read as standard GLPI and follow the active theme. ✅ *(C3/E4 dual-theme visual verify still on target GLPI host)*

**Design rules for Wave C:**
- Prefer **`[ADOPT]`** host UI chrome over plugin CSS files.
- Do not introduce a new design system, gradient hero, or card marketplace look.
- Layout may stay compact (operators still need fast one-click actions) but structure and styling must be host-native.
- Any unavoidable layout CSS must use theme variables / existing utility classes—never hard-coded brand colours.

---

### Wave D — Compliance artifacts

Write the matrix against the **post–Wave C** UI stance (theme `[ADOPT]`) so notes stay accurate.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **D1** | Compliance context line | Add to `README.md` (top): `Compliance Context: Plugin for GLPI 11+` | Line present and accurate |
| **D2** | Compliance matrix | Create `COMPLIANCE.md` mapping every `regulations-standards.md` item → `[OWN]` / `[ADOPT]` / `[N/A]` + short note; ADOPT rows cite GLPI 11+; accessibility row notes theme-native UI after Wave C | Matrix complete for shipped behaviour |
| **D3** | Align license & version docs | Resolve GPLv2+ vs GPLv3+; add `CHANGELOG.md` entry for current 1.0.1 baseline (+ Stage 1 work when tagged) | Docs consistent |
| **D4** | Refresh scope naming | Update or supersede QuickCalls naming in scope notes so Stage plans use OneClick / `oneclick` only | No conflicting product names in active plans |
| **D5** | Purpose / data note | In `COMPLIANCE.md`: templates store config + `users_id` (author); tickets are host data; retention follows host unless plugin audit table added | Purpose limitation documented |

**Wave D done when:** Required compliance artifacts exist and naming/license are coherent with the hardened, theme-native plugin. ✅

---

### Wave E — Observability, tests & light a11y verify

Last: behaviour is stable, UI is native, matrix exists—then prove it with audit, tests, and a short a11y pass on remaining plugin markup.

| # | Activity | Detail | Exit criteria |
|---|----------|--------|---------------|
| **E1** | Plugin audit trail (light) | Log template create/update/delete and one-click ticket creation (who, template id, ticket id, timestamp) — GLPI logs or small plugin table | Admins can answer “who fired this template?” |
| **E2** | Critical-path tests | Automated tests (or GLPI-compatible PHPUnit) for: rights bits, create authorisation, group visibility | Failures catch authz regressions |
| **E3** | Theme-native a11y spot-check | Keyboard path for create action, focus visible, control labels; confirm contrast comes from theme (no plugin colour overrides left) | Basic WCAG 2.2 AA for remaining plugin-owned markup |
| **E4** | Dual-theme regression | Re-check Wave C themes after audit/UI tweaks | Still theme-correct |

**Wave E done when:** Minimal audit + tests + a11y/theme verification support a Stage 1 exit toward a real v1.x tag. ✅  
*(Host dual-theme / a11y sign-off: complete [docs/THEME_A11Y_CHECKLIST.md](docs/THEME_A11Y_CHECKLIST.md) on GLPI.)*

---

## Suggested execution sequence

1. **A1–A3** Create + dashboard + admin gates (highest risk)  
2. **A4–A6** Menu gating + dual-role + session cache  
3. **B1** `is_active` install/migration (needed for correct listing/create checks)  
4. **B2–B5** Escaping (interim), exception leak, shim cleanup, CLOSED-default confirmation  
5. **C1–C3** Strip custom skin; rebuild operator UI; theme inheritance check  
6. **C4–C6** Native preview, icon consistency, docs wording  
7. **D1–D5** Compliance context, matrix, license/CHANGELOG/scope, purpose notes  
8. **E1–E4** Audit, tests, a11y + dual-theme regression  
9. Tag a Stage-1-complete build (e.g. **1.1.0**) after Waves **A–C** minimum; **D–E** should land in the same tag when practical  

## Dependency map

```mermaid
flowchart TD
  Scope[Product scope: one-click templates] --> A[Wave A: Authorisation]
  A --> B[Wave B: Schema / safety]
  B --> C[Wave C: GLPI-native UI / theme]
  C --> D[Wave D: Compliance artifacts]
  A --> E[Wave E: Audit / tests / a11y]
  C --> E
  D --> E
  E --> V1[Stage 1 complete → trustworthy release]
```

**Why this order:** Security and schema first (correct behaviour), then UI rebuild on that foundation (avoid restyling broken pages / polishing doomed CSS), then compliance docs that describe the final theme stance, then verification.

---

## Explicitly out of Stage 1

- AI / LLM features of any kind  
- New template field types beyond current Simple/Complex set  
- Setup wizard for admin assignment (nice-to-have from old scope)  
- Full org DPIA / DPO appointment / host-wide accessibility statement  
- Full CI/CD / container hardening (adopt org pipeline; plugin owns minimal tests in E2)  
- Renaming plugin technical id or rewriting as Twig-only UI  
- Designing a new OneClick visual brand or custom component library  

---

## Reference docs (this repo only)

- [QuickCalls_Plugin_Project_Scope.txt](QuickCalls_Plugin_Project_Scope.txt) *(historical scope; naming stale)*  
- [compliance/compliance-guidance.md](compliance/compliance-guidance.md)  
- [compliance/regulations-standards.md](compliance/regulations-standards.md)  
- [README.md](README.md)  
- [INSTALL.md](INSTALL.md)  
- [docs/ADMIN_GUIDE.md](docs/ADMIN_GUIDE.md)  
- [docs/OPERATOR_GUIDE.md](docs/OPERATOR_GUIDE.md)  
- `COMPLIANCE.md` *(create in D2)*  
