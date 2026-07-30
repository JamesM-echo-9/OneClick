# OneClick Plugin v1.1.5 - Installation Instructions

## Repository layout

**The repository root is the GLPI plugin folder.** After cloning, the directory under `plugins/` must be named **`oneclick`** (lowercase):

```bash
cd /var/www/html/glpi/plugins
git clone https://github.com/JamesM-echo-9/OneClick.git oneclick
```

If you already cloned into `plugins/OneClick/`, rename it:

```bash
mv OneClick oneclick
```

`setup.php` must sit directly under `plugins/oneclick/`, not under `plugins/OneClick/OneClick/`.

## Quick Install

### Method 1: GLPI Web Interface (Recommended)
1. Download `glpi-oneclick-1.0.0.tar.gz`
2. Log in to GLPI as Super-Admin
3. Go to **Setup > Plugins**
4. Click **"Install plugin from file"** (or upload button)
5. Select the `glpi-oneclick-1.0.0.tar.gz` file
6. Click **Install**
7. Click **Activate**

### Method 2: Manual Installation
```bash
# Extract to plugins directory
cd /var/www/html/glpi/plugins
tar -xzf /path/to/glpi-oneclick-1.0.0.tar.gz

# Set permissions
chown -R www-data:www-data oneclick
chmod -R 755 oneclick

# Activate via GLPI UI
# Setup > Plugins > OneClick > Install > Activate
```

## Post-Installation

### 1. Configure Profile Rights
```
Administration > Profiles > [Select Profile]
```
- **Administrators**: Enable "Admin" and "Operator"
- **Operators**: Enable "Operator" only

### 2. Verify Installation
- **Admins** should see: **Administration > OneClick Admin**
- **Operators** should see: **Assistance > OneClick Dashboard**

### 3. Create First Template
1. Go to **Administration > OneClick Admin**
2. Click **"Add Template"**
3. Fill in required fields
4. Assign to a group
5. Test from dashboard

## Package Contents

```
oneclick/
├── README.md              # Complete documentation
├── ADMIN_GUIDE.md         # Administrator guide
├── OPERATOR_GUIDE.md      # Operator guide
├── INSTALL.md             # This file
├── setup.php              # Plugin configuration
├── hook.php               # Installation hooks
├── inc/                   # PHP classes
│   ├── template.class.php
│   ├── dashboard.class.php
│   ├── profile.class.php
│   └── templategroup.class.php
└── front/                 # Frontend pages
    ├── pluginoneclicktemplate.php
    ├── pluginoneclicktemplate.form.php
    ├── dashboard.php
    └── create.php
```

## Requirements
- GLPI >= 11.0.0
- PHP >= 8.1
- MySQL/MariaDB

## Support
- Review README.md for complete documentation
- Check ADMIN_GUIDE.md for setup details
- Share OPERATOR_GUIDE.md with users

## Version
OneClick v1.1.5 for GLPI 11.0.0+
