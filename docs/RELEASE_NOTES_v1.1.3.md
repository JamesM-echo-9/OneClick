# OneClick Plugin v1.1.3 - Release Notes

**Release Date**: January 26, 2026  
**Package**: `oneclick-1.1.3.tar.gz`  
**GLPI Compatibility**: >= 11.0.0

## ✨ What's New

### 1. Global Scope Fix
- **Stability**: Resolved a PHP warning regarding an undefined `$CFG_GLPI` variable in the ticket and change creation scripts (`create.php` and `createchange.php`).
- **Reliability**: Explicitly declared the global scope for `$CFG_GLPI` to ensure consistent behavior across different GLPI environments and installation methods.

## 🔧 Technical Details

### Changes Made
- **Code Fix**: Added `global $CFG_GLPI;` to `front/create.php` and `front/createchange.php` immediately after the inclusion of GLPI core files.
- **Version Management**: Bumped version to 1.1.3 in `setup.php`, `manifest.xml`, and `CHANGELOG.md`.

## 📦 What's Included

### Updated Files
- `front/create.php`
- `front/createchange.php`
- `setup.php`
- `manifest.xml`
- `CHANGELOG.md`

## 🚀 Installation Instructions

### Update via GLPI (Recommended)

1. **Upload New Version**: Place the `oneclick` folder in your GLPI `plugins/` directory.
2. **Setup > Plugins**: Find OneClick and click **Update**.
3. **Finish**: The plugin is now updated and all front-end warnings are resolved.

## 📞 Support

**Developer**: Echo-9  
**Email**: contactus@echo-9.org  
**Website**: https://www.echo-9.org  
**GitHub**: https://github.com/JamesM-echo-9/OneClick

## 📄 License

GPLv3+ - See LICENSE file for details

---

**Version 1.1.3 addresses minor environmental warnings to provide a clean and professional integration with GLPI.** 🚀
