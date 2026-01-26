# OneClick Plugin v1.1.2 - Release Notes

**Release Date**: January 26, 2026  
**Package**: `oneclick-1.1.2.tar.gz`  
**GLPI Compatibility**: >= 11.0.0

## ✨ What's New

### 1. Default Status Fix
- **Templates UI**: Fixed an issue where the template creation forms (Tickets and Changes) were not defaulting to the correct statuses in the UI dropdowns.
- **Tickets**: Now correctly defaults to **CLOSED** in the creation form.
- **Changes**: Now correctly defaults to **ACCEPTED** in the creation form.

### 2. Code Quality
- **Linting**: Fixed a minor type hint warning in the `showGroupTemplates` method for better compatibility with strict PHP environments.

## 🔧 Technical Details

### Changes Made
- **UI Logic**: Updated `inc/template.class.php` and `inc/changetemplate.class.php` to use the correct ITIL constants for default status values in the `showForm` methods.
- **Version Management**: Bumped version to 1.1.2 in `setup.php`, `manifest.xml`, and `CHANGELOG.md`.

## 📦 What's Included

### Updated Files
- `inc/template.class.php`
- `inc/changetemplate.class.php`
- `setup.php`
- `manifest.xml`
- `CHANGELOG.md`

## 🚀 Installation Instructions

### Update via GLPI (Recommended)

1. **Upload New Version**: Place the `oneclick` folder in your GLPI `plugins/` directory.
2. **Setup > Plugins**: Find OneClick and click **Update**.
3. **Finish**: The template creation forms will now show the correct default statuses.

## 📞 Support

**Developer**: Echo-9  
**Email**: contactus@echo-9.org  
**Website**: https://www.echo-9.org  
**GitHub**: https://github.com/JamesM-echo-9/OneClick

## 📄 License

GPLv3+ - See LICENSE file for details

---

**Version 1.1.2 ensures that the UI behavior matches the intended default status logic for all users.** 🚀
