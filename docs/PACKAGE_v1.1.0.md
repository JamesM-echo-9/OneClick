# OneClick Plugin v1.1.0 - Package Information

## Package Details

**Filename**: `oneclick-1.1.0.tar.gz`  
**GLPI Compatibility**: >= 11.0.0
**PHP Requirement**: >= 8.1
**Build Date**: 2026-01-24

## Changes from v1.0.3

### Major Enhancements
- **Change Templates**: Support for full lifecycle management of Change templates.
- **OneClick Dashboard**: New tabbed interface for both Ticket and Change templates.
- **Improved Branding**: Standardized logo naming to `logo.png` for better GLPI 10 integration.

### Stability & Fixes
- **Database Standardization**: Renamed tables and fields to match GLPI best practices.
- **Search View Fix**: Resolved critical "Class name must be valid" crash.
- **UI Alignment**: Unified Ticket and Change group management interfaces.

## File Manifest

```
oneclick/
├── CHANGELOG.md                              (UPDATED)
├── INSTALL.md
├── logo.png                                 (RENAMED)
├── README.md                                 (UPDATED)
├── docs/
│   ├── ADMIN_GUIDE.md
│   ├── OPERATOR_GUIDE.md
│   ├── OneClick_Description.md
│   ├── RELEASE_NOTES_v1.0.2.md
│   ├── RELEASE_NOTES_v1.0.3.md
│   └── RELEASE_NOTES_v1.1.0.md              (NEW)
├── front/
│   ├── create.php
│   ├── createchange.php                      (NEW)
│   ├── dashboard.php                         (UPDATED)
│   ├── pluginoneclickchangetemplate.form.php (NEW)
│   ├── pluginoneclickchangetemplate.php      (NEW)
│   ├── pluginoneclickprofile.form.php
│   ├── pluginoneclicktemplate.form.php
│   ├── pluginoneclicktemplate.php
│   ├── pluginoneclicktemplatechangegroup.form.php (NEW)
│   ├── pluginoneclicktemplategroup.form.php  (UPDATED)
│   └── template.form.php
├── hook.php                                  (UPDATED - MIGRATION LOGIC)
├── inc/
│   ├── changetemplate.class.php              (NEW)
│   ├── changetemplategroup.class.php         (NEW)
│   ├── dashboard.class.php
│   ├── profile.class.php
│   ├── template.class.php                    (UPDATED)
│   └── templategroup.class.php               (UPDATED)
├── manifest.xml                              (UPDATED)
└── setup.php                                 (UPDATED)
```

## Deployment Checklist

- [x] Version number updated in `setup.php` (1.1.0)
- [x] Database migration logic added to `hook.php`
- [x] CHANGELOG.md updated with v1.1.0 entries
- [x] Branding updated (logo.png)
- [x] Release notes created (RELEASE_NOTES_v1.1.0.md)
- [x] All PHP files standardized with license headers
- [x] No temporary files included

---

**Package Built**: 2026-01-24  
**Status**: ✅ Ready for Release
