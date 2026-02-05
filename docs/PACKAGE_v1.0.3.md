# OneClick Plugin v1.0.3 - Package Information

## Package Details

**Filename**: `oneclick-1.0.3.tar.gz`  
**Location**: `/var/www/html/glpi/plugins/oneclick-1.0.3.tar.gz`  
**Size**: 538 KB  
**Files**: 25 files  
**Build Date**: 2026-01-24 10:52 UTC

## Checksums

### MD5
```
5f386ba22a63d1fa20955bc95806cfc7  oneclick-1.0.3.tar.gz
```

### SHA-256
```
e9288514b1ba212c20a9d68f3fb89bc1336e13b4388281e02d43b6a138984789  oneclick-1.0.3.tar.gz
```

## Version Information

- **Plugin Version**: 1.0.3
- **Release Date**: January 24, 2026
- **Previous Version**: 1.0.2
- **GLPI Compatibility**: >= 11.0.0
- **PHP Requirement**: >= 8.1

## Changes from v1.0.2

### New Feature: Auto-Configuration
- **Added**: Automatic Super-Admin profile rights assignment
- **Modified**: `hook.php` - Added auto-configuration logic in install and update functions
- **Impact**: Super-Admin gets full access (Operator + Admin) automatically on install/update

### Documentation Updates
- **Updated**: `setup.php` - Version bumped to 1.0.3
- **Updated**: `CHANGELOG.md` - v1.0.3 entry added with detailed changes
- **Updated**: `README.md` - Version history updated
- **Updated**: `docs/OneClick_Description.md` - Version and recent updates section
- **Added**: `docs/RELEASE_NOTES_v1.0.3.md` - Comprehensive release notes

## File Manifest

```
oneclick/
├── CHANGELOG.md                              (UPDATED)
├── INSTALL.md
├── OneClick.png
├── README.md                                 (UPDATED)
├── docs/
│   ├── ADMIN_GUIDE.md
│   ├── OPERATOR_GUIDE.md
│   ├── OneClick_Description.md               (UPDATED)
│   ├── RELEASE_NOTES_v1.0.2.md
│   └── RELEASE_NOTES_v1.0.3.md              (NEW)
├── front/
│   ├── create.php
│   ├── dashboard.php
│   ├── pluginoneclickprofile.form.php
│   ├── pluginoneclicktemplate.form.php
│   ├── pluginoneclicktemplate.php
│   ├── pluginoneclicktemplategroup.form.php
│   └── template.form.php
├── hook.php                                  (UPDATED - NEW FEATURE)
├── inc/
│   ├── dashboard.class.php
│   ├── profile.class.php
│   ├── template.class.php
│   └── templategroup.class.php
├── manifest.xml
├── plugin.png
└── setup.php                                 (UPDATED)
```

## Key Changes Detail

### 1. setup.php
```php
// Line 32
define('PLUGIN_ONECLICK_VERSION', '1.0.3');  // Changed from 1.0.2
```

### 2. hook.php
**In `plugin_oneclick_install()` (lines 92-117)**:
```php
// Automatically grant Super-Admin profile full OneClick rights
// This makes initial setup easier by enabling both Admin and Operator rights
$iterator = $DB->request([
   'SELECT' => ['id'],
   'FROM'   => 'glpi_profiles',
   'WHERE'  => ['name' => 'Super-Admin']
]);

if (count($iterator)) {
   $profile = $iterator->current();
   $profile_id = $profile['id'];
   
   // Check if rights already exist for this profile
   $existing = $DB->request([
      'FROM'  => 'glpi_plugin_oneclick_profiles',
      'WHERE' => ['profiles_id' => $profile_id]
   ]);
   
   if (!count($existing)) {
      // Insert full rights (3 = Operator + Admin)
      $DB->insert('glpi_plugin_oneclick_profiles', [
         'profiles_id' => $profile_id,
         'rights'      => 3  // 1 (Operator) + 2 (Admin) = 3 (Full access)
      ]);
   }
}
```

**In `plugin_oneclick_update()` (lines 183-208)**:
- Same logic applied for updates

## Verification Steps

### 1. Package Integrity
```bash
# Verify checksums
md5sum -c <<< "5f386ba22a63d1fa20955bc95806cfc7  oneclick-1.0.3.tar.gz"
sha256sum -c <<< "e9288514b1ba212c20a9d68f3fb89bc1336e13b4388281e02d43b6a138984789  oneclick-1.0.3.tar.gz"
```

### 2. Extract and Verify Version
```bash
# Extract to test location
tar -xzf oneclick-1.0.3.tar.gz -C /tmp/

# Check version in setup.php
grep "PLUGIN_ONECLICK_VERSION" /tmp/oneclick/setup.php
# Expected: define('PLUGIN_ONECLICK_VERSION', '1.0.3');

# Verify auto-configuration code exists
grep "Super-Admin profile" /tmp/oneclick/hook.php
# Should return multiple matches
```

### 3. Installation Test
```bash
# Copy to GLPI plugins directory
cp oneclick-1.0.3.tar.gz /path/to/glpi/plugins/
cd /path/to/glpi/plugins/
tar -xzf oneclick-1.0.3.tar.gz
chown -R www-data:www-data oneclick/

# Then in GLPI web interface:
# Setup > Plugins > Install > Activate

# Verify auto-configuration:
# Administration > Profiles > Super-Admin > OneClick tab
# Both "Access OneClick (Operator)" and "Admin OneClick" should be "Yes"
```

## Deployment Checklist

- [x] Version number updated in `setup.php` (1.0.3)
- [x] Auto-configuration code added to `hook.php`
- [x] CHANGELOG.md updated with v1.0.3 entry
- [x] README.md version history updated
- [x] Release notes created (RELEASE_NOTES_v1.0.3.md)
- [x] OneClick_Description.md updated
- [x] Package created and verified
- [x] Checksums generated
- [x] File permissions correct
- [x] No temporary files included
- [x] All documentation updated

## Upgrade Path

### From v1.0.2
1. Backup existing installation
2. Extract v1.0.3 over existing files
3. Navigate to Setup > Plugins
4. Click "Update" button
5. Plugin automatically runs update hook
6. Super-Admin rights automatically configured
7. Verify activation successful

### From v1.0.1
Same as v1.0.2 upgrade path

### From v1.0.0
Same as v1.0.2 upgrade path

### Fresh Installation
1. Extract to plugins directory
2. Set permissions
3. Install via GLPI interface
4. **Super-Admin automatically gets full access** ✨
5. Start using immediately

## Testing Checklist

### Functional Testing
- [ ] Fresh installation grants Super-Admin rights automatically
- [ ] Update from v1.0.2 grants Super-Admin rights if missing
- [ ] Super-Admin can access Dashboard (Assistance > OneClick Dashboard)
- [ ] Super-Admin can access Admin (Administration > OneClick Admin)
- [ ] Template creation works
- [ ] Template assignment to groups works
- [ ] Ticket creation from templates works

### Database Testing
- [ ] Profile rights table entry created for Super-Admin
- [ ] Rights value is 3 (Operator + Admin)
- [ ] No duplicate entries created on re-installation

### Upgrade Testing
- [ ] Upgrade from v1.0.2 preserves existing templates
- [ ] Upgrade from v1.0.2 preserves group assignments
- [ ] Upgrade from v1.0.2 preserves other profile rights
- [ ] Update hook runs without errors

## Known Issues

None reported for v1.0.3

## Support Information

**Developer**: Echo-9  
**Email**: contactus@echo-9.org  
**Website**: https://www.echo-9.org  
**GitHub**: https://github.com/JamesM-echo-9/OneClick  
**License**: GPLv3+

## Testing Status

- [x] Package creation successful
- [x] Version verification passed
- [x] Auto-configuration code present
- [x] Checksums generated
- [x] Documentation complete
- [ ] Installation test (to be performed on dev.echodesk.org.uk)
- [ ] Auto-configuration test (to be performed on dev.echodesk.org.uk)
- [ ] Update test from v1.0.2 (to be performed on dev.echodesk.org.uk)

## Next Steps

1. **Test on dev.echodesk.org.uk**:
   - Upload `oneclick-1.0.3.tar.gz`
   - Extract to plugins directory
   - Fresh install OR update from v1.0.2
   - Verify Super-Admin auto-configuration
   - Test all functionality

2. **Production Deployment**:
   - After successful testing, deploy to production
   - Follow same upgrade procedure
   - Monitor logs for any issues

3. **Git Repository**:
   - Commit changes to GitHub
   - Create release tag v1.0.3
   - GitHub Actions will build release automatically

---

**Package Built**: 2026-01-24 10:52 UTC  
**Built By**: Automated build process  
**Status**: ✅ Ready for Testing

## Summary

Version 1.0.3 introduces **automatic Super-Admin configuration**, making the plugin immediately usable after installation without manual profile setup. This significantly improves the user experience for first-time installations and reduces support overhead.

**Key Improvement**: Install → Activate → **Start Using** (no manual configuration needed!)
