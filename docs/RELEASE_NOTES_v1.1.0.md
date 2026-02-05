# OneClick Plugin v1.1.0 - Release Notes

**Release Date**: January 24, 2026  
**Package**: `oneclick-1.1.0.tar.gz`  
**GLPI Compatibility**: >= 11.0.0

## 🎉 Major New Feature: Change Templates

This release introduces comprehensive support for **Change Templates**, allowing you to manage and automate the creation of Changes in GLPI with the same ease as Tickets.

## ✨ What's New

### 1. Change Template Management
- **Full CRUD Support**: Create, read, update, and delete Change templates via the OneClick Admin interface.
- **Group-Based Access**: Restrict Change template visibility to specific user groups.
- **Rich Content Support**: Templates now support all Change-specific fields including:
  - Impact analysis
  - Control list
  - Rollout plan
  - Backout plan
  - Checklists

### 2. OneClick Dashboard Integration
- **New "Changes" Tab**: A dedicated tab for Change templates on the operator dashboard.
- **One-Click Creation**: Create standardized Change objects instantly from the dashboard.

### 3. Database Stabilization (Search Fix)
- **Standardized Naming**: All tables and fields have been renamed to follow GLPI best practices (e.g., `glpi_plugin_oneclick_changetemplates`).
- **Resolved Crashes**: Fixed the "Class name must be valid" error that occurred in search views due to non-standard naming.
- **Seamless Migration**: Built-in migration logic automatically handles the renaming of existing tables during the update.

### 4. Branding & UX Improvements
- **Official Plugin Logo**: Updated to meet GLPI 10 branding standards. The blue bookmark logo now appears correctly on the plugins list page.
- **Aligned Interfaces**: The group management interface for Ticket Templates has been aligned with the improved Change Template design for a consistent user experience.
- **Corrected Icons**: Fixed Tabler Icon prefixes for delete buttons and other UI elements.

## 🔧 Technical Details

### Changes Made
- **New Classes**: `PluginOneclickChangeTemplate`, `PluginOneclickChangeTemplateGroup`
- **Updated Logic**: `hook.php` updated with migration logic and standardized table references.
- **Dashboard**: `front/dashboard.php` updated with tabbed navigation for Tickets and Changes.
- **Icons**: Corrected `ti ti-trash` to `ti-trash` and similar GLPI 10 icon standards.

## 📦 What's Included

### New & Updated Files
- `logo.png` - Updated branding asset
- `front/createchange.php` - Change creation handler
- `inc/changetemplate.class.php` - Change template model
- `setup.php` - Version bumped to 1.1.0
- `manifest.xml` - Version bumped to 1.1.0
- `CHANGELOG.md` - v1.1.0 entries added

## 🚀 Installation Instructions

### Update via GLPI (Recommended)

1. **Upload New Version**: Place the `oneclick` folder in your GLPI `plugins/` directory.
2. **Setup > Plugins**: Find OneClick and click **Update**.
3. **Automatic Migration**: The plugin will automatically rename your database tables and preserve all existing data.

> [!IMPORTANT]
> If you encounter issues with the search view after updating, please try a quick **Un-install / Re-install** cycle in the Plugins menu to ensure all internal GLPI caches are refreshed. Your data is preserved by the migration logic!

## 📞 Support

**Developer**: Echo-9  
**Email**: contactus@echo-9.org  
**Website**: https://www.echo-9.org  
**GitHub**: https://github.com/JamesM-echo-9/OneClick

## 📄 License

GPLv3+ - See LICENSE file for details

---

**Version 1.1.0 marks a significant milestone in OneClick's capability, moving beyond Tickets to provide a complete automation solution for GLPI ITIL objects.** 🚀
