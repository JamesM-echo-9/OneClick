# OneClick Plugin v1.0.2 - Release Notes

**Release Date**: January 24, 2026  
**Package**: `oneclick-1.0.2.tar.gz`  
**GLPI Compatibility**: >= 11.0.0

## 🐛 Bug Fixes

### Critical Fix: Plugin Update Hook
This release addresses a critical issue discovered in v1.0.1 where the plugin would be automatically deactivated by GLPI when upgrading from a previous version.

**Problem**: 
- When upgrading from v1.0.1 to a newer version, GLPI detected the version change and deactivated the plugin
- Error message: "Plugin 'oneclick' version changed. It has been deactivated as its update process has to be launched"
- Users were unable to access the OneClick dashboard after upgrade

**Solution**:
- Added the missing `plugin_oneclick_update()` function in `hook.php`
- This function handles database schema migrations during version upgrades
- Plugin now updates smoothly without requiring manual reinstallation

## 📦 What's Included

### Updated Files
- `hook.php` - Added update hook function
- `README.md` - Updated version history
- `CHANGELOG.md` - New comprehensive changelog file
- `docs/OneClick_Description.md` - Updated with version information

### Package Contents
```
oneclick/
├── CHANGELOG.md          (NEW)
├── README.md             (UPDATED)
├── INSTALL.md
├── setup.php
├── hook.php              (UPDATED - Critical Fix)
├── plugin.png
├── OneClick.png
├── manifest.xml
├── inc/
│   ├── dashboard.class.php
│   ├── profile.class.php
│   ├── template.class.php
│   └── templategroup.class.php
├── front/
│   ├── dashboard.php
│   ├── create.php
│   ├── pluginoneclicktemplate.php
│   ├── pluginoneclicktemplate.form.php
│   ├── pluginoneclicktemplategroup.form.php
│   ├── pluginoneclickprofile.form.php
│   └── template.form.php
└── docs/
    ├── OneClick_Description.md  (UPDATED)
    ├── ADMIN_GUIDE.md
    └── OPERATOR_GUIDE.md
```

## 🔄 Upgrade Instructions

### For New Installations
1. Extract `oneclick-1.0.2.tar.gz` to `/var/www/html/glpi/plugins/`
2. Set permissions: `chown -R www-data:www-data /var/www/html/glpi/plugins/oneclick`
3. Navigate to **Setup > Plugins** in GLPI
4. Click **Install** then **Activate**
5. Configure profile rights in **Administration > Profiles**

### For Existing v1.0.1 Users
1. **Backup your data** (recommended)
2. Extract `oneclick-1.0.2.tar.gz` to `/var/www/html/glpi/plugins/` (overwrite existing)
3. Navigate to **Setup > Plugins** in GLPI
4. The plugin will show as "Needs Update"
5. Click **Update** button
6. The update hook will run automatically
7. Plugin will be re-activated

**Important**: All your existing templates, groups assignments, and profile rights will be preserved during the update.

## ✅ Verification

After installation/upgrade, verify:
- [ ] Plugin shows as "Active" in **Setup > Plugins**
- [ ] Version displays as "1.0.2"
- [ ] **Assistance > OneClick Dashboard** is accessible (for Operators)
- [ ] **Administration > OneClick Admin** is accessible (for Admins)
- [ ] Existing templates are visible and functional
- [ ] No errors in `/var/log/glpi/php-errors.log`

## 📋 Technical Details

### Database Changes
No database schema changes in this version. The update hook ensures all tables from v1.0.0/v1.0.1 are present:
- `glpi_plugin_oneclick_templates`
- `glpi_plugin_oneclick_templates_groups`
- `glpi_plugin_oneclick_profiles`

### Code Changes
**hook.php** (Lines 95-157):
```php
/**
 * Update hook
 *
 * @param string $current_version Current version of the plugin
 * @return boolean
 */
function plugin_oneclick_update($current_version) {
   // Ensures all tables and fields exist
   // Runs migration for any missing schema elements
   // Returns true on success
}
```

## 🆘 Troubleshooting

### Issue: Plugin still shows "Needs Update" after clicking Update
**Solution**: 
1. Check `/var/log/glpi/php-errors.log` for errors
2. Verify file permissions: `ls -la /var/www/html/glpi/plugins/oneclick/`
3. Ensure database user has CREATE/ALTER permissions
4. Try: Disable plugin → Re-enable plugin

### Issue: "An unexpected error occurred" on dashboard
**Solution**:
1. Clear GLPI cache: **Setup > General > System > Clear cache**
2. Log out and log back in
3. Verify profile rights are still configured
4. Check browser console (F12) for JavaScript errors

## 📞 Support

For issues or questions:
- Review the comprehensive **README.md** included in the package
- Check **CHANGELOG.md** for detailed version history
- Review GLPI logs: `/var/log/glpi/php-errors.log`
- Contact: contactus@echo-9.org

## 📄 License
GPLv3+ - See LICENSE file for details

---

**Developed by Echo-9**  
Copyright © 2025-2026 Echo-9  
https://www.echo-9.org
