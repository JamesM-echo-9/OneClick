# OneClick Plugin v1.0.3 - Release Notes

**Release Date**: January 24, 2026  
**Package**: `oneclick-1.0.3.tar.gz`  
**GLPI Compatibility**: >= 11.0.0

## 🎉 New Feature: Auto-Configuration

This release introduces **automatic profile configuration** for Super-Admin users, significantly simplifying the initial installation experience.

## ✨ What's New

### Automatic Super-Admin Rights Assignment

**Problem Solved**: Previously, after installing the OneClick plugin, administrators had to manually configure profile rights before they could access the plugin features. This extra step was confusing for first-time users and added unnecessary complexity to the installation process.

**Solution**: The plugin now **automatically grants Super-Admin profile full access** (both Operator and Admin rights) during installation and updates.

### Key Benefits

| Before v1.0.3 | After v1.0.3 |
|---------------|--------------|
| ❌ Manual profile configuration required | ✅ Automatic configuration |
| ❌ No access after installation | ✅ Immediate access |
| ❌ Extra troubleshooting step | ✅ Works out of the box |
| ❌ Confusing for new users | ✅ Intuitive setup |

## 🔧 Technical Details

### Changes Made

**File Modified**: `hook.php`

**Functions Updated**:
1. `plugin_oneclick_install()` - Grants Super-Admin rights during fresh installation
2. `plugin_oneclick_update()` - Grants Super-Admin rights during plugin updates

**Rights Assigned**:
- **Operator Rights** (value: 1) - Access to OneClick Dashboard
- **Admin Rights** (value: 2) - Access to OneClick Admin
- **Combined** (value: 3) - Full access to all features

### How It Works

```php
// After creating database tables, the plugin:
1. Finds the Super-Admin profile in GLPI
2. Checks if OneClick rights already exist
3. If not, inserts rights with value 3 (Operator + Admin)
4. Safe for re-installation (won't duplicate)
```

## 📦 What's Included

### Updated Files
- `setup.php` - Version bumped to 1.0.3
- `hook.php` - Auto-configuration logic added
- `CHANGELOG.md` - Version 1.0.3 documented
- `README.md` - Version history updated
- `docs/RELEASE_NOTES_v1.0.3.md` - This file

### Complete Package Contents
All files from v1.0.2 plus the updates above:
- Core plugin files (setup.php, hook.php, manifest.xml)
- Class files (inc/*.class.php)
- Frontend files (front/*.php)
- Documentation (README.md, CHANGELOG.md, INSTALL.md)
- Guides (docs/ADMIN_GUIDE.md, docs/OPERATOR_GUIDE.md)

## 🚀 Installation Instructions

### For New Installations

1. **Extract Package**
   ```bash
   cd /var/www/html/glpi/plugins
   tar -xzf oneclick-1.0.3.tar.gz
   chown -R www-data:www-data oneclick/
   ```

2. **Install via GLPI**
   - Navigate to **Setup > Plugins**
   - Find **OneClick** in the list
   - Click **Install**
   - Click **Activate**

3. **Verify Auto-Configuration** ✨
   - Go to **Administration > Profiles > Super-Admin**
   - Click **OneClick** tab
   - Both options should show **Yes**:
     - ✅ Access OneClick (Operator): **Yes**
     - ✅ Admin OneClick: **Yes**

4. **Start Using**
   - **Assistance > OneClick Dashboard** (Operator view)
   - **Administration > OneClick Admin** (Template management)

### For Upgrades from v1.0.2 or v1.0.1

1. **Backup** (recommended)
   ```bash
   cp -r /var/www/html/glpi/plugins/oneclick /var/www/html/glpi/plugins/oneclick.backup
   ```

2. **Extract New Version**
   ```bash
   cd /var/www/html/glpi/plugins
   tar -xzf oneclick-1.0.3.tar.gz
   chown -R www-data:www-data oneclick/
   ```

3. **Update via GLPI**
   - Navigate to **Setup > Plugins**
   - Find **OneClick** (will show "Needs Update")
   - Click **Update**
   - Plugin will automatically run update hook

4. **Verify**
   - Check **Administration > Profiles > Super-Admin > OneClick**
   - Both rights should be **Yes**
   - All existing templates preserved

## ✅ What Gets Configured Automatically

After installation or update, Super-Admin profile will have:

### Operator Rights (Enabled)
- Access to **Assistance > OneClick Dashboard**
- Ability to create tickets from templates
- View templates assigned to their groups

### Admin Rights (Enabled)
- Access to **Administration > OneClick Admin**
- Create, edit, and delete templates
- Assign templates to groups
- Manage template visibility and entities

## 🔍 Verification Steps

### 1. Check Profile Rights
```
Administration > Profiles > Super-Admin > OneClick tab
```
Expected result:
- Access OneClick (Operator): **Yes** ✅
- Admin OneClick: **Yes** ✅

### 2. Test Dashboard Access
```
Assistance > OneClick Dashboard
```
Expected result: Dashboard loads (may show "No templates" if none created yet)

### 3. Test Admin Access
```
Administration > OneClick Admin
```
Expected result: Template list page loads

### 4. Check Database
```sql
SELECT p.name, op.rights 
FROM glpi_plugin_oneclick_profiles op
JOIN glpi_profiles p ON p.id = op.profiles_id
WHERE p.name = 'Super-Admin';
```
Expected result: `rights = 3`

## 📊 Upgrade Path

### From v1.0.2
- ✅ Direct upgrade supported
- ✅ Auto-configuration applies
- ✅ All data preserved
- ✅ No manual steps required

### From v1.0.1
- ✅ Direct upgrade supported
- ✅ Update hook runs correctly
- ✅ Auto-configuration applies
- ✅ All data preserved

### From v1.0.0
- ✅ Direct upgrade supported
- ✅ All migrations run
- ✅ Auto-configuration applies

## 🎯 Use Cases

### Scenario 1: Fresh Installation
**User**: First-time installer  
**Before**: Install → Activate → Configure profiles → Test  
**After**: Install → Activate → **Start using immediately** ✨

### Scenario 2: Demo/Testing
**User**: Evaluating the plugin  
**Before**: Complex setup, might give up  
**After**: Quick setup, immediate value demonstration

### Scenario 3: Production Deployment
**User**: IT Administrator  
**Before**: Document manual steps, train users  
**After**: Simplified deployment, less documentation needed

## 🐛 Known Issues

None reported for v1.0.3

## 🔄 Rollback Instructions

If you need to rollback to v1.0.2:

1. **Restore backup**
   ```bash
   rm -rf /var/www/html/glpi/plugins/oneclick
   cp -r /var/www/html/glpi/plugins/oneclick.backup /var/www/html/glpi/plugins/oneclick
   ```

2. **Or reinstall v1.0.2**
   ```bash
   cd /var/www/html/glpi/plugins
   tar -xzf oneclick-1.0.2.tar.gz
   ```

3. **Update in GLPI**
   - Setup > Plugins > OneClick > Update

**Note**: Profile rights will remain (no data loss)

## 📞 Support

**Developer**: Echo-9  
**Email**: contactus@echo-9.org  
**Website**: https://www.echo-9.org  
**GitHub**: https://github.com/JamesM-echo-9/OneClick

## 📄 License

GPLv3+ - See LICENSE file for details

---

## Summary

Version 1.0.3 makes OneClick plugin installation **effortless** by automatically configuring Super-Admin access. No more manual profile configuration - just install, activate, and start creating templates!

**Upgrade today for a better installation experience!** 🚀
