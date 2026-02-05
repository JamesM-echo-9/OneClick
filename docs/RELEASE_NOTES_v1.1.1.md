# OneClick Plugin v1.1.1 - Release Notes

**Release Date**: January 26, 2026  
**Package**: `oneclick-1.1.1.tar.gz`  
**GLPI Compatibility**: >= 11.0.0

## 🎉 New Feature: Comprehensive Automated Tests

This release introduces a full test suite using PHPUnit, ensuring stability and reliability for all core OneClick features.

## ✨ What's New

### 1. Default Status Logic
- **Tickets**: Now default to **CLOSED** status for quick logging of completed maintenance or incidents.
- **Changes**: Now default to **ACCEPTED** status for standardized, pre-approved changes.
- **Behavior**: When a Ticket is created with CLOSED status, users are automatically redirected back to the OneClick Dashboard for their next task.

### 2. UI & UX Improvements
- **Consolidated Views**: Removed the Simple/Complex toggle. Users now have immediate access to all fields for both Ticket and Change templates.
- **Improved Labels**: The Groups tab has been renamed to *"Assign a group or groups who can use this template"* to be more intuitive for new administrators.
- **Clear Headings**: Added distinct "Ticket Template" and "Change Template" headings to the administration views.

### 3. Automated Test Suite
- **18 Test Cases**: Covering Default Statuses, Redirect Behavior, and Template CRUD operations.
- **Infrastructure**: Added `composer.json` and `phpunit.xml` to support standardized testing environments.

### 4. Bug Fixes
- **Form Layout**: Resolved a visual bug where the "Add" and "Cancel" buttons were detached from the form fields.

## 🔧 Technical Details

### Changes Made
- **UI Architecture**: Modified `front/create.php`, `front/createchange.php`, and `inc/*.class.php` to remove the Simple/Complex toggle and always show all fields.
- **Redirect Logic**: Standardized the redirection flow in `front/create.php` based on the template's final status.
- **Test Infrastructure**: Created `tests/` directory with `bootstrap.php` and specialized test cases.

## 📦 What's Included

### New & Updated Files
- `tests/` - New automated test suite
- `composer.json` - Test dependencies
- `phpunit.xml` - PHPUnit configuration
- `setup.php` - Version bumped to 1.1.1
- `CHANGELOG.md` - v1.1.1 entries added
- `README.md` - Updated documentation and license

## 🚀 Installation Instructions

### Update via GLPI (Recommended)

1. **Upload New Version**: Place the `oneclick` folder in your GLPI `plugins/` directory.
2. **Setup > Plugins**: Find OneClick and click **Update**.
3. **Finish**: Enjoy the improved UI and refreshed default statuses!

## 📞 Support

**Developer**: Echo-9  
**Email**: contactus@echo-9.org  
**Website**: https://www.echo-9.org  
**GitHub**: https://github.com/JamesM-echo-9/OneClick

## 📄 License

GPLv3+ - See LICENSE file for details

---

**Version 1.1.1 focuses on stabilization, UI clarity, and long-term maintainability through automated testing.** 🧪
