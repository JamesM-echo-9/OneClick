# OneClick Plugin for GLPI

Compliance Context: Plugin for GLPI 12.0.x (GLPI Marketplace)

## Overview

OneClick lets helpdesk operators create **Tickets** and **Changes** from pre-defined templates in one click. Templates are managed by admins, assigned to groups, and filtered by entity and active status—so operators only see what they are entitled to use.

## Features

- **Ticket and Change templates**: Reusable ITIL content with Simple/Complex configuration (Tickets) and Change-specific fields
- **One-click create**: Operator dashboard creates a Ticket or Change from an entitled template
- **Group-based access**: Templates are visible only to members of assigned groups
- **Multi-entity support**: Entity + child-entity scoping; create paths enforce the same rules
- **Active flag**: Inactive templates are hidden from operators
- **Role-based permissions**: **Operator** (dashboard/create) and **Admin** (template CRUD)
- **Automatic Super-Admin rights**: On **Install** and **Update**, the Super-Admin profile receives Operator + Admin rights so menus appear without manual profile setup
- **Twig UI**: Dashboard, forms, and tabs render via GLPI `TemplateRenderer` (`templates/`)
- **GLPI-native look**: Uses the active GLPI theme (no custom card/glass UI)
- **Audit trail**: Template CRUD and one-click create events
- **Marketplace packaging**: Public `oneclick.xml`, release tarball extracts to `plugins/oneclick/`

## Requirements

- GLPI 12.0.0–12.0.99 (`~12.0.0` marketplace constraint; tested on 12.0.3)
- PHP >= 8.2
- MySQL/MariaDB
- Plugin directory named **`oneclick`** (lowercase)

## Installation

Prefer a **GitHub Release** `.tar.gz` or the **GLPI Marketplace** once listed. Full steps: [INSTALL.md](INSTALL.md). Uninstall checks: [docs/UNINSTALL_CHECKLIST.md](docs/UNINSTALL_CHECKLIST.md).

**Marketplace descriptor (public):**  
https://raw.githubusercontent.com/JamesM-echo-9/OneClick/main/oneclick.xml

### Option A: Release archive (production)

1. Download `oneclick-X.Y.Z.tar.gz` from [Releases](https://github.com/JamesM-echo-9/OneClick/releases)
2. Extract under `glpi/plugins/` so you get `plugins/oneclick/setup.php`
3. **Setup → Plugins → Install → Activate**
4. **Log out and back in** once

### Option B: Git clone (developers)

```bash
cd /var/www/html/glpi/plugins
git clone https://github.com/JamesM-echo-9/OneClick.git oneclick
chown -R www-data:www-data oneclick
```

Use **`oneclick`**, not `OneClick`. A mixed-case folder name can break menus and URLs on Linux.

### Option C: Copy from a checkout

```bash
cp -r /path/to/OneClick /var/www/html/glpi/plugins/oneclick
chown -R www-data:www-data /var/www/html/glpi/plugins/oneclick
```

### Option D: No shell access

1. Download the Release archive or repository ZIP.
2. Extract so **`setup.php` is at the root** of the folder under `plugins/` (not nested `OneClick/OneClick/`).
3. Rename the folder to **`oneclick`**, then Install/Activate in **Setup → Plugins**.

### Activate in GLPI

1. Log in as **Super-Admin**
2. **Setup → Plugins** → find **OneClick**
3. **Install** (if needed) → **Activate**
4. After an upgrade, click **Update** when offered (runs migrations and re-applies Super-Admin rights)

### Profile rights (what happens automatically)

**On first install**, if the Super-Admin profile has no OneClick rights row yet, OneClick grants both:

- **Access OneClick (Operator)** — Assistance → OneClick Dashboard  
- **Admin OneClick** — Administration → OneClick Admin  

An existing rights row is left unchanged, including if an administrator set both rights to No. After install or update, **log out and back in** once so menus refresh.

### Other profiles (manual)

1. **Administration → Profiles → [profile] → OneClick** tab  
2. Enable rights as needed:
   - Admins / managers: **Admin** + **Operator**
   - Technicians / operators: **Operator** only  
3. **Save**, then have users **log out and back in**

## Administrator Guide

### Accessing OneClick Admin

- **Administration → OneClick Admin** (requires **Admin** right)
- Manage Ticket templates here; Change templates use the same admin area / related forms

### Creating a Ticket template

1. Click **Add Template**
2. Toggle **Simple View** / **Complex View** as needed
3. Required / common fields:
   - **Template Name**, **Entity**, **Child entities**, **Active**
   - **Category**, **Priority**, **Ticket Title**, **Description**
4. Complex view adds urgency, impact, type, status, assigned group, location, etc.
5. Use **Preview Ticket**, then **Save**
6. Open the **Groups** tab and assign one or more groups that may use the template

### Creating a Change template

Same pattern as Ticket templates, with Change-specific content (impact analysis, control list, deployment/backup plans, checklist, Change status defaults, etc.). Assign groups on the Change template **Groups** tab.

### Assigning templates to groups

**From the template**

1. Open the template → **Groups** tab  
2. Select a group → **Add**

**From the group**

1. **Administration → Groups** → open a group  
2. **OneClick Templates** / Change templates tabs list assignments

### Managing templates

- Edit: open from the admin list, change fields, **Save**
- Soft-delete: select rows → **Actions** → **Put in trashbin**
- **Active**: turn off to hide from the operator dashboard without deleting
- **Audit** tab (on Ticket templates, Admin right): recent create/update/delete and one-click events

### Entity behaviour

Templates are filtered by the user’s active entity (and recursion settings) **and** group membership. Create endpoints enforce the same checks server-side.

## Operator Guide

### Dashboard

- **Assistance → OneClick Dashboard** (requires **Operator** or **Admin**)
- Two tables (GLPI-native theme):
  - **Available Ticket Templates** → **Create Ticket**
  - **Available Change Templates** → **Create Change**

### Creating from a template

1. Click **Create Ticket** or **Create Change** on a row  
2. The item is created with the template content  
3. You are redirected to the new Ticket or Change  

You only see a template if you are in an assigned group, the template is **active**, your entity matches, and your profile has Operator (or Admin) rights.

**If the list is empty**

- Confirm group membership and group ↔ template links  
- Confirm entity and that the template is **Active**  
- Confirm Operator rights (Super-Admin should already have them after install/update)

## Troubleshooting

### Menus missing after install

1. Confirm directory is **`plugins/oneclick`** (lowercase).  
2. **Setup → Plugins → Update** OneClick (re-runs install migration and **grants Super-Admin Operator + Admin**).  
3. **Log out and log in** again.  
4. If still missing, check **Administration → Profiles → Super-Admin → OneClick** (both rights should be Yes).  
5. Hard-refresh the browser if needed (Ctrl+F5).

### “No templates assigned to your groups” / “You do not belong to any group”

1. User must be in at least one GLPI group.  
2. That group must be linked on the template **Groups** tab.  
3. Template must be **Active** and entity-visible.

### Cannot save template / create Ticket or Change

1. Fill required fields (`*`).  
2. Ensure ITIL category / entity dropdowns are valid.  
3. Confirm Ticket or Change **CREATE** rights in GLPI core for the user.  
4. Check `files/_log/php-errors.log`.

### Preview issues

1. Hard-refresh; check browser console (F12).  
2. Preview scripts load from `js/ticket_form.js` / `js/change_form.js`.

### Plugin conflicts

OneClick includes compatibility shims for common cases (e.g. Escalade / Behaviors class alias). Disable recent plugins and check PHP logs if something breaks after another install.

## Database schema

| Table | Purpose |
|-------|---------|
| `glpi_plugin_oneclick_templates` | Ticket templates |
| `glpi_plugin_oneclick_templates_groups` | Ticket template ↔ group |
| `glpi_plugin_oneclick_changetemplates` | Change templates |
| `glpi_plugin_oneclick_changetemplategroups` | Change template ↔ group |
| `glpi_plugin_oneclick_profiles` | Operator/Admin rights per GLPI profile |
| `glpi_plugin_oneclick_audits` | Audit events |

Install/update uses GLPI `Migration` (`addField` / `addKey`) after a minimal table bootstrap. Uninstall drops all of the tables above.

Ticket template `content` is JSON, for example:

```json
{
  "name": "Ticket title",
  "content": "Ticket description",
  "itilcategories_id": 5,
  "priority": 3,
  "urgency": 3,
  "impact": 3,
  "type": 1,
  "status": 5,
  "_users_id_assign": 2,
  "_groups_id_assign": 3,
  "locations_id": 1
}
```

## Best practices

- Clear template names; keep descriptions accurate  
- Prefer group-scoped templates over “everyone”  
- Use **Active** to retire templates without deleting history  
- Test in the target entity before wide rollout  
- Grant Operator only to roles that should create; Admin for template authors  

## Development

```bash
# Authorisation smoke tests (no GLPI required)
composer test
# or: php tests/run_authz_tests.php

# PSR-12 lint
composer phpcs
# local fallback: php tools/phpcs.phar
```

CI (`.github/workflows/ci.yml`) runs phpcs + authz tests on push/PR. Releases (`.github/workflows/release.yml`) build `oneclick-X.Y.Z.tar.gz` with top-level folder `oneclick/`.

## Support

When reporting issues, include GLPI version, plugin version, PHP error logs, and steps to reproduce.

- Issues: https://github.com/JamesM-echo-9/OneClick/issues  
- [CHANGELOG.md](CHANGELOG.md) · [INSTALL.md](INSTALL.md)  
- Source-only: [COMPLIANCE.md](https://github.com/JamesM-echo-9/OneClick/blob/main/COMPLIANCE.md)

## Version history (summary)

| Version | Highlights |
|---------|------------|
| **1.2.3** | Review fixes: audit XSS, no test password in the package, admin-only group tabs |
| **1.2.2** | Marketplace `oneclick.xml`; release packages as `oneclick/` |
| **1.2.1** | Migration-centric schema; PSR-12 phpcs + CI |
| **1.2.0** | Twig UI for dashboard, forms, tabs |
| **1.1.2** | Change-path authz parity; Change tables on install; marketplace matrix |
| **1.1.1** | **Auto Super-Admin Operator + Admin rights** on install/update; lowercase `oneclick` docs |
| **1.1.0** | Stage 1 authz, `is_active`, theme-native UI, audit, tests |
| **1.0.0** | Initial Ticket templates, groups, preview |

See [CHANGELOG.md](CHANGELOG.md) for full detail.

## License

**GPLv3+** — confirmed for GLPI Marketplace distribution (2026-07-30). See [`LICENSE`](LICENSE).

## Credits

Echo-9 — https://www.echo-9.org  
Built for GLPI 12.0.x.
