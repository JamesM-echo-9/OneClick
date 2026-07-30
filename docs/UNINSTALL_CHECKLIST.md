# OneClick — Clean uninstall checklist (preprod)

Use this after each marketplace/packaging candidate. Host path must stay **`…/plugins/oneclick/`** (lowercase).

## Before uninstall

- [ ] Note current plugin version (Setup → Plugins)
- [ ] Optional: export/list OneClick templates you care about (no built-in export)
- [ ] Confirm you can reinstall from the same tarball or git tag

## Uninstall steps

1. Log in as Super-Admin
2. **Setup → Plugins** → OneClick → **Disable** (if active)
3. **Uninstall**
4. Confirm the plugin no longer appears as installed

## Database — expect these tables gone

```text
glpi_plugin_oneclick_templates
glpi_plugin_oneclick_templates_groups
glpi_plugin_oneclick_changetemplates
glpi_plugin_oneclick_changetemplategroups
glpi_plugin_oneclick_profiles
glpi_plugin_oneclick_audits
```

Quick check (adjust DB name/credentials):

```sql
SHOW TABLES LIKE 'glpi_plugin_oneclick_%';
-- expect empty result set
```

## UI / config orphans

- [ ] No **Assistance → OneClick Dashboard** menu
- [ ] No **Administration → OneClick Admin** menu
- [ ] Profile tabs no longer show OneClick rights (or show empty after reinstall)
- [ ] Filesystem: `plugins/oneclick/` removed or replaced by fresh extract (uninstall does not always delete files — remove folder manually if needed)

## Reinstall smoke

1. Extract/release or `git checkout` into `plugins/oneclick/`
2. **Install → Activate**
3. Log out/in
4. Super-Admin sees both menus
5. Create a Ticket template, assign a group, create ticket from dashboard
6. Create a Change template, create change from dashboard
7. Confirm audit tab records events

## Sign-off

| Field | Value |
|-------|--------|
| Date | |
| Host / GLPI version | |
| Plugin version / tarball | |
| Tester | |
| Result (pass/fail) | |
| Notes | |

Rollback: restore previous `plugins/oneclick/` from backup tarball and **Install/Update** if needed; restore DB dump if templates must return.
