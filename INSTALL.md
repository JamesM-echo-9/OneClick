# OneClick — Installation

**Plugin key / directory:** `oneclick` (lowercase only)  
**Current version:** see `setup.php` / [CHANGELOG.md](CHANGELOG.md)  
**License:** GPLv3+  
**GLPI:** `~12.0.0` (12.0.0–12.0.99; tested on 12.0.3)

## Repository layout

The **repository root is the plugin**. After install you must have:

```text
…/glpi/plugins/oneclick/setup.php
…/glpi/plugins/oneclick/hook.php
…/glpi/plugins/oneclick/templates/
```

Not `plugins/OneClick/` and not a nested `OneClick/OneClick/`.

---

## Option A — GitHub Release archive (recommended for production)

1. Download `oneclick-X.Y.Z.tar.gz` from [GitHub Releases](https://github.com/JamesM-echo-9/OneClick/releases).
2. Extract into GLPI `plugins/`:

   ```bash
   cd /var/www/html/glpi/plugins
   tar -xzf /path/to/oneclick-X.Y.Z.tar.gz
   # creates ./oneclick/setup.php
   chown -R www-data:www-data oneclick
   ```

3. In GLPI: **Setup → Plugins** → **Install** → **Activate** OneClick.
4. Log out and back in once so menus refresh.

## Option B — GLPI Marketplace (when listed)

1. **Setup → Plugins → Marketplace**
2. Discover **OneClick**, install the version compatible with your GLPI 12.0.x
3. Activate, then log out/in

When a newer release is listed, **Marketplace → Update** downloads `oneclick.tar.gz` from the latest GitHub Release (not a git pull). A manual copy under `plugins/oneclick/` does not download on Setup → Plugins → Update; that button only runs the database migration.

Public marketplace descriptor (for catalog submission / marketplace fetch):

`https://raw.githubusercontent.com/JamesM-echo-9/OneClick/main/oneclick.xml`

## Option C — Git clone (developers)

```bash
cd /var/www/html/glpi/plugins
git clone https://github.com/JamesM-echo-9/OneClick.git oneclick
chown -R www-data:www-data oneclick
```

Then **Setup → Plugins → Install → Activate** (or **Update** after a pull).

## Option D — ZIP without shell

1. Download the repo ZIP or a Release `.tar.gz` / `.zip`
2. Extract so **`setup.php` is at the root of the folder** you place under `plugins/`
3. Rename the folder to **`oneclick`**
4. Install/activate in **Setup → Plugins**

---

## After install / update

- **Super-Admin** receives Operator + Admin OneClick rights automatically (install/update hook).
- Other profiles: **Administration → Profiles → [profile] → OneClick** tab.
- Menus:
  - Operators: **Assistance → OneClick Dashboard**
  - Admins: **Administration → OneClick Admin**
- After **Update**, log out/in once.

## Requirements

- GLPI 12.0.0–12.0.99 (`~12.0.0` in marketplace XML)
- PHP >= 8.2
- MySQL/MariaDB

## Package contents (release tarball)

```text
oneclick/
├── setup.php
├── hook.php
├── oneclick.xml          # Marketplace descriptor (also on main branch URL)
├── manifest.xml
├── templates/            # Twig UI
├── js/
├── front/
├── inc/
├── locales/              # if present
├── LICENSE
├── README.md
├── INSTALL.md
├── CHANGELOG.md
├── docs/ADMIN_GUIDE.md
├── docs/OPERATOR_GUIDE.md
└── docs/UNINSTALL_CHECKLIST.md
```

The release archive does **not** include developer paths: `compliance/`, `.github/`, `vendor/`, `tools/`, `tests/`, `COMPLIANCE.md`, stage plans, promotion/package notes, or old per-version release notes. Those stay in the GitHub repository.

## Uninstall

See [docs/UNINSTALL_CHECKLIST.md](docs/UNINSTALL_CHECKLIST.md).

## Support

- [README.md](README.md)
- [CHANGELOG.md](CHANGELOG.md)
- Issues: https://github.com/JamesM-echo-9/OneClick/issues
