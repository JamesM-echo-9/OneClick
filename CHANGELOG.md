# Changelog

All notable changes to the OneClick plugin will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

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
