# Changelog

All notable changes to the OneClick plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

### Changed
- Require GLPI 12.0.0–12.0.99 only (drop GLPI 11); marketplace constraint `~12.0.0`, tested on 12.0.3
- GLPI 12 compatibility: `AccessDeniedHttpException` instead of `Html::displayRightError()`, typed `$rightname`, hardcoded `/plugins/oneclick` web paths

## [1.2.3] - 2026-09-14

### Security
- Escape audit user names in Twig (remove `|raw`)
- Remove hardcoded test database password; read `ONECLICK_TEST_DB_PASSWORD` from the environment
- Exclude `tests/` from the release archive
- Restrict group template tabs to OneClick admins and the caller's entities
- Grant Super-Admin rights only via `Profile::getSuperAdminProfilesId()` and never overwrite an existing rights row
- Check profile rights writes with `$profile->check()` before add/update
- Parse preview HTML with `DOMParser` instead of `innerHTML`
- Allowlist table names in the install `CREATE TABLE` bootstrap

### Changed
- Relabel template delete as permanent (no trashbin column)
- Key in-progress form dumps by template id
- Clamp duration hours and minutes
- Advertise only `en_GB` and `fr_FR` until a locale catalogue exists
- Plugin version 1.2.3
- Marketplace `download_url` uses the latest GitHub Release asset (`oneclick.tar.gz`)
- Release archive omits developer docs (compliance matrix, stage plans, promotion/package notes, old release notes)

## [1.2.2] - 2026-07-30

### Added
- Marketplace descriptor `oneclick.xml` (Composer-style `^11.0`, public raw URL)
- Uninstall verification checklist (`docs/UNINSTALL_CHECKLIST.md`)

### Changed
- Release workflow packages repo root as `oneclick/` (fixes nested `OneClick/` transform)
- INSTALL/README marketplace and release-archive install paths
- Plugin version 1.2.2

## [1.2.1] - 2026-07-30

### Changed
- Install/update schema via Migration `addField`/`addKey` (minimal table bootstrap only)
- PSR-12 pass (`phpcs.xml.dist`); CI workflow runs phpcs + authz tests
- Plugin version 1.2.1

## [1.2.0] - 2026-07-30

### Changed
- Migrate plugin UI to Twig (`templates/` + `PluginOneclickView` / GLPI `TemplateRenderer`)
- Operator dashboard, profile rights, group tabs, audit tab, Ticket/Change template forms
- Move Ticket/Change preview scripts to `js/ticket_form.js` and `js/change_form.js` (DOM-safe modals)
- Plugin version 1.2.0

## [1.1.2] - 2026-07-30

### Security
- Harden Change create/admin fronts (Operator/Admin, group, entity, active, Change CREATE)
- Register Change template classes; create Change tables on install/update
- Remove runtime `ALTER` from Change template form

### Added
- Operator dashboard lists usable Change templates alongside Tickets
- Audit events for Change template CRUD and Change create
- COMPLIANCE.md GLPI Marketplace section; marketplace declared in README
- GPLv3+ confirmed for marketplace distribution

### Changed
- Plugin version 1.1.2

## [1.1.1] - 2026-07-30

### Fixed
- Restore automatic Super-Admin OneClick profile rights on install and plugin Update
- Clarify plugin directory must be `plugins/oneclick` (lowercase)

### Changed
- README/INSTALL installation options (git clone, no-shell, profile vs filesystem)

## [1.1.5] - 2026-02-13

### Fixed
- **Database**: Standardized table names in `update` hook to match `install` hook and class definitions (removing redundant underscores).
- **Permissions**: Standardized dashboard permission checks to use the plugin's internal rights system.

### Changed
- **UI**: Completely redesigned the OneClick Dashboard with a premium "Glassmorphism" aesthetic, dynamic gradients, and smooth hover animations.
- **UI**: Added a real-time search filter to the dashboard to quickly find templates.
- **UI**: Upgraded the template preview modals with high-end glassmorphism styling and blurs.
- **Internationalization**: Implemented basic `locales/` infrastructure and wrapped hardcoded UI strings in the preview modals for full translation support.

## [1.1.4] - 2026-02-05

### Fixed
- **Database**: Resolved "MySQL query error: Unknown column" and "Criteria found both inside and outside WHERE key" when viewing templates assigned to groups.
- **Permissions**: Corrected file ownership and permissions in the plugin directory to resolve EACCES issues.

## [1.1.3] - 2026-01-26

### Fixed
- **Global Scope**: Resolved "Undefined variable $CFG_GLPI" warning in ticket and change creation scripts.

## [1.1.2] - 2026-01-26

### Fixed
- **Default Statuses**: Resolved issue where Ticket and Change templates were not defaulting to CLOSED and ACCEPTED statuses respectively in the creation form.

## [1.1.1] - 2026-01-26

### Added
- **Automated Tests**: Established comprehensive test infrastructure with 18 test cases
- **Default Statuses**: Tickets now default to CLOSED and Changes to ACCEPTED
- **Infrastructure**: Added `composer.json` and `phpunit.xml` for standardized testing

### Changed
- **UI Consolidation**: Removed Simple/Complex toggle; both Ticket and Change templates now show all fields by default
- **Redirect Logic**: Dashboard redirect now only occurs when the template status is CLOSED
- **Labels**: Improved group assignment tab labels for better clarity ("Assign a group or groups who can use this template")

### Fixed
- **Form Layout**: Resolved issue where Add/Cancel buttons were visually detached from form fields

## [1.1.0] - 2026-01-24

### Added
- **Change Templates**: Full support for creating and managing Change templates
- **OneClick Dashboard**: Integrated Changes tab for quick creation of Change objects
- **Standardized Naming**: Database tables and fields now follow GLPI naming conventions
- **Branding**: Updated plugin card logo to meet GLPI 10 standards

### Fixed
- Resolved "Class name must be valid" crash in search views
- Standardized group management interface for both Tickets and Changes
- Corrected Tabler Icon prefixes for delete buttons

### Technical Details
- Renamed tables to `glpi_plugin_oneclick_changetemplates` and `glpi_plugin_oneclick_changetemplategroups`
- Renamed foreign key to `plugin_oneclick_changetemplates_id`
- Added rename migration logic in `hook.php` for seamless upgrades
- Optimized `getRawSearchOptions` for automatic GLPI internal mapping

### Added
- **Auto-Configuration**: Super-Admin profile now automatically receives full OneClick rights on installation
- Automatic rights assignment during plugin updates for Super-Admin profile

### Changed
- Installation process now grants Super-Admin both Operator and Admin rights by default
- Eliminates manual profile configuration step for initial setup

### Benefits
- Simplified first-time installation experience
- Immediate access to all OneClick features for administrators
- Reduces troubleshooting time for new installations
- Super-Admin can access both Dashboard and Admin interfaces immediately after activation

### Technical Details
- Modified `plugin_oneclick_install()` to automatically insert profile rights for Super-Admin
- Modified `plugin_oneclick_update()` to ensure upgrades also grant Super-Admin access
- Rights value: 3 (Operator: 1 + Admin: 2)
- Only adds rights if they don't already exist (safe for re-installation)

## [1.0.2] - 2026-01-24

### Fixed
- Added missing `plugin_oneclick_update()` hook function in `hook.php`
- Resolved plugin deactivation issue when upgrading from previous versions
- Plugin now properly handles version updates without requiring manual reinstallation

### Technical Details
- The update hook ensures database schema migrations run correctly during version upgrades
- GLPI will no longer deactivate the plugin when detecting a version change
- Update process mirrors install process to ensure all tables and fields exist

## [1.0.1] - 2026-01-19

### Changed
- Package refinement for production deployment
- Documentation improvements and clarifications
- Build process optimization

## [1.0.0] - 2025-12-28

### Added
- Initial release of OneClick plugin
- Template management system with Simple/Complex view toggle
- Live preview feature for templates before saving
- Multi-entity support with recursive entity options
- Group-based template access control
- Role-based permissions (Admin and Operator rights)
- Rich text editor for ticket descriptions
- One-click ticket creation from dashboard
- Compatibility fixes for Escalade and Behaviors plugins

### Features
- **Admin Interface**: Template creation, editing, and management
- **Operator Dashboard**: Simplified view for quick ticket creation
- **Entity Management**: Assign templates to specific entities or all entities
- **Group Assignment**: Control template visibility by group membership
- **Profile Rights**: Separate Admin and Operator permissions

### Database
- `glpi_plugin_oneclick_templates`: Template definitions
- `glpi_plugin_oneclick_templates_groups`: Template-Group relationships
- `glpi_plugin_oneclick_profiles`: Profile rights configuration

### Requirements
- GLPI >= 11.0.0
- PHP >= 8.1
- MySQL/MariaDB
