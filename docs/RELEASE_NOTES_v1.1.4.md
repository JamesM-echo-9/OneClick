# OneClick V1.1.4 Release Notes

The OneClick plugin for GLPI has been updated to V1.1.4.

## Bug Fixes

- **Database Queries**: Fixed malformed SQL queries that occurred when viewing OneClick templates assigned to groups. The issue was related to incorrect table aliasing and join syntax in the GLPI DB API calls.
- **File Permissions**: Resolved permission denied (EACCES) errors that prevented saving plugin files. Ownership and permissions for the plugin directory were corrected.

## Technical Details

Affected files:
- `inc/changetemplate.class.php`
- `inc/template.class.php`
- `inc/changetemplategroup.class.php`
- `inc/templategroup.class.php`
- `setup.php`
- `manifest.xml`
- `CHANGELOG.md`
