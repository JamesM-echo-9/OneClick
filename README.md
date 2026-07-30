# OneClick Plugin for GLPI

Compliance Context: Plugin for GLPI 11+ (GLPI Marketplace)

## Overview
The OneClick plugin enables rapid ticket creation through pre-defined templates. Designed for helpdesk operators, it allows one-click ticket logging with prepopulated data, reducing the time needed to document common incidents.

## Features
- **Template Management**: Create reusable ticket templates with predefined fields
- **Simple/Complex Views**: Toggle between basic and advanced template configuration
- **Preview Feature**: See how tickets will look before saving templates
- **Multi-Entity Support**: Assign templates to specific entities or all entities
- **Group-Based Access**: Control template visibility by group membership
- **Role-Based Permissions**: Separate Admin and Operator rights
- **GLPI-native UI**: Operator and admin screens follow the active GLPI theme

## Requirements
- GLPI >= 11.0.0 (`^11.0` marketplace constraint)
- PHP >= 8.2
- MySQL/MariaDB

## Installation

The plugin folder on the server must be named **`oneclick`** (lowercase, matching the plugin key). Prefer a **GitHub Release** `.tar.gz` or the **GLPI Marketplace** once listed. Full steps: [INSTALL.md](INSTALL.md).

**Marketplace descriptor (public):**  
https://raw.githubusercontent.com/JamesM-echo-9/OneClick/main/oneclick.xml

### Option A: Release archive (production)

1. Download `oneclick-X.Y.Z.tar.gz` from [Releases](https://github.com/JamesM-echo-9/OneClick/releases)
2. Extract under `glpi/plugins/` so you get `plugins/oneclick/setup.php`
3. **Setup → Plugins → Install → Activate**
4. Log out and back in

### Option B: Git clone (developers)

```bash
cd /var/www/html/glpi/plugins
git clone https://github.com/JamesM-echo-9/OneClick.git oneclick
chown -R www-data:www-data oneclick
```

Use the final directory name **`oneclick`**, not `OneClick`. On Linux, a folder named `OneClick` can prevent menus and URLs from working correctly.

### Option C: Copy from a checkout

```bash
cp -r /path/to/OneClick /var/www/html/glpi/plugins/oneclick
chown -R www-data:www-data /var/www/html/glpi/plugins/oneclick
```

### Option D: No shell access (Super-Admin only)

1. Download the Release archive or repository ZIP from GitHub.
2. Extract so **`setup.php` is at the root of the folder** you upload (not inside a nested `OneClick/OneClick/`).
3. In GLPI: **Setup → Plugins** — install/activate using your usual method (upload archive if enabled, or ask an administrator to place the folder as `plugins/oneclick/`).

### 1. Activate in GLPI
1. Log in as **Super-Admin**
2. Navigate to **Setup > Plugins**
3. Find **OneClick** in the plugin list
4. Click **Install** (if needed)
5. Click **Activate**
6. If you upgraded from an older copy, click **Update** when offered (runs migrations and Super-Admin rights)

**After install/update**, the **Super-Admin** profile receives **Operator + Admin** OneClick rights automatically so **Assistance → OneClick Dashboard** and **Administration → OneClick Admin** appear. Log out and back in once if menus do not show immediately.

### 2. Configure other profiles (optional)
1. Go to **Administration > Profiles**
2. Open a profile → **OneClick** tab
3. For each profile that needs access:
   - **Super-Admin / Admin profiles**: Enable both **Admin** and **Operator** rights
   - **Operator / Technician profiles**: Enable **Operator** right only
4. Click **Save**

**Important**: Users must **log out and log back in** after profile rights change.

## Administrator Guide

### Accessing OneClick Admin
- Navigate to **Administration > OneClick Admin**
- This menu is only visible to users with **Admin** rights

### Creating Templates

#### Step 1: Basic Information
1. Click **"Add Template"**
2. Toggle between **Simple View** and **Complex View** as needed
3. Fill in required fields (marked with *):
   - **Template Name**: Descriptive name (e.g., "Password Reset Request")
   - **Entity**: Select target entity or "Root entity" for all
   - **Child entities**: Enable if template should apply to sub-entities
   - **Category**: Select ITIL category (optional but recommended)
   - **Priority**: Set default priority (1-6)
   - **Ticket Title**: The title that will appear on created tickets
   - **Description**: Ticket content (supports rich text)

#### Step 2: Simple View Fields
- **Entity**: Where tickets will be created
- **Category**: ITIL category for classification
- **Priority**: Default ticket priority
- **Description**: Rich text ticket content
- **Assigned to**: Optional default assignee

#### Step 3: Complex View Additional Fields
Switch to **Complex View** for advanced options:
- **Urgency**: Ticket urgency level (1-5)
- **Impact**: Business impact level (1-5)
- **Type**: Incident or Request
- **Status**: Initial ticket status
- **Assigned Group**: Default group assignment
- **Location**: Physical location

#### Step 4: Preview and Save
1. Click **"Preview Ticket"** to see how the ticket will look
2. Review all fields in the preview modal
3. Click **"Save"** to create the template

### Assigning Templates to Groups

#### Method 1: From Template Form
1. Open an existing template
2. Click the **"Groups"** tab
3. Select group(s) from the dropdown
4. Click **"Add"**

#### Method 2: From Group Form
1. Go to **Administration > Groups**
2. Open a group
3. Click the **"OneClick Templates"** tab
4. View templates assigned to this group

### Managing Templates

#### Editing Templates
1. Go to **Administration > OneClick Admin**
2. Click on a template name
3. Modify fields as needed
4. Click **"Save"**

#### Deleting Templates
1. Select template(s) using checkboxes
2. Click **"Actions"** dropdown
3. Select **"Put in trashbin"**
4. Confirm deletion

### Entity Configuration

#### Single Entity Templates
- Set **Entity** to specific entity
- Leave **Child entities** unchecked
- Template only visible to users in that entity

#### Multi-Entity Templates
- Set **Entity** to "Root entity"
- Check **Child entities**
- Template visible across all entities

#### Entity Filtering
Templates are automatically filtered by:
- User's active entity
- User's group membership
- Template's entity assignment

## Operator Guide

### Accessing the Dashboard
- Navigate to **Assistance > OneClick Dashboard**
- This menu is visible to users with **Operator** rights

### Creating Tickets from Templates

#### Step 1: View Available Templates
- The dashboard lists templates assigned to your groups (standard GLPI table)
- Each row shows:
  - Template name
  - **Create Ticket** action

#### Step 2: Create Ticket
1. Click **"Create Ticket"** on the desired template row
2. Ticket is created instantly with prepopulated data
3. You're redirected to the new ticket

#### Step 3: Review Created Ticket
- Verify ticket details are correct
- Add any additional information if needed
- Ticket is created in **CLOSED** status by default (for quick logging)

### Understanding Template Visibility

**You will only see templates if:**
- ✅ You belong to a group assigned to the template
- ✅ You have Operator rights in your profile
- ✅ The template's entity matches your active entity

**If you don't see any templates:**
- Check with your administrator about group assignments
- Verify you're in the correct entity
- Ensure your profile has Operator rights

## Troubleshooting

### Menu Not Visible

**Problem**: OneClick menus don't appear after installation

**Solution**:
1. Confirm the plugin directory is **`plugins/oneclick`** (lowercase), not `plugins/OneClick`.
2. In **Setup → Plugins**, run **Update** on OneClick (v1.1.1+ grants Super-Admin rights automatically) or check **Administration → Profiles → Super-Admin → OneClick** tab.
3. Ensure **Operator** and/or **Admin OneClick** are enabled for your profile.
4. **Log out and log back in** to refresh session rights.
5. Clear browser cache (Ctrl+F5) if needed.

### "No templates assigned to your groups"

**Problem**: Dashboard shows this message

**Solution**:
1. Verify you belong to a group: **Administration > Users > [Your User] > Groups tab**
2. Check group has templates assigned: **Administration > Groups > [Your Group] > OneClick Templates tab**
3. Ensure template entity matches your active entity

### Template Creation Errors

**Problem**: Cannot save template

**Solution**:
1. Verify all required fields (marked with *) are filled
2. Check entity selection is valid
3. Ensure category exists (create via **Setup > Dropdowns > ITIL Categories**)
4. Review PHP error logs: `/var/www/html/glpi/files/_log/php-errors.log`

### Preview Not Working

**Problem**: Preview button shows error

**Solution**:
1. Refresh the page (Ctrl+F5)
2. Check browser console for JavaScript errors (F12 > Console)
3. Ensure all dropdown fields have valid selections
4. Try filling in all required fields before previewing

### Plugin Conflicts

**Problem**: Errors after installing other plugins

**Solution**:
1. Check `/var/www/html/glpi/files/_log/php-errors.log` for details
2. Disable recently installed plugins one by one
3. The OneClick plugin includes compatibility fixes for common plugins (Escalade, Behaviors)

## Database Schema

### Tables Created
- `glpi_plugin_oneclick_templates`: Template definitions
- `glpi_plugin_oneclick_templates_groups`: Template-Group relationships
- `glpi_plugin_oneclick_profiles`: Profile rights configuration
- `glpi_plugin_oneclick_audits`: Template change and one-click create events (user, action, template id, ticket id)

### Template Content Structure
Templates store ticket data as JSON:
```json
{
  "name": "Ticket title",
  "content": "Ticket description",
  "itilcategories_id": 5,
  "priority": 3,
  "urgency": 3,
  "impact": 3,
  "type": 1,
  "status": 5,
  "_users_id_assign": 2,
  "_groups_id_assign": 3,
  "locations_id": 1
}
```

## Best Practices

### Template Design
- ✅ Use clear, descriptive template names
- ✅ Include comprehensive descriptions
- ✅ Set appropriate default priorities
- ✅ Assign to specific groups for better organization
- ✅ Use categories for proper ticket classification

### Group Organization
- ✅ Create groups based on team structure
- ✅ Assign templates relevant to each team's work
- ✅ Review group assignments regularly
- ✅ Remove unused templates to reduce clutter

### Entity Management
- ✅ Use entity-specific templates for localized needs
- ✅ Use "All entities" for organization-wide templates
- ✅ Test templates in target entities before deployment

## Development

```bash
# Authorisation smoke tests (no GLPI required)
composer test
# or: php tests/run_authz_tests.php

# PSR-12 lint (CI uses Composer; locally you can also use tools/phpcs.phar)
composer phpcs
```

## Support

### Getting Help
- Review this documentation
- Check GLPI error logs
- Verify configuration settings
- Test with minimal setup (one template, one group)

### Reporting Issues
When reporting issues, include:
- GLPI version
- Plugin version
- PHP error logs
- Steps to reproduce
- Expected vs actual behavior

## Version History

### v1.2.2
- Marketplace `oneclick.xml`; fixed release packaging as `oneclick/`

### v1.2.1
- Migration-centric install schema; PSR-12 phpcs + CI

### v1.2.0
- Twig UI migration for marketplace readiness

### v1.1.0
- Stage 1 hardening: authorisation on create/dashboard/admin, entity + group checks
- `is_active` column in install/migration (no runtime ALTER)
- Operator UI reverted to standard GLPI table/theme; safer ticket preview
- Compliance context declaration and matrix
- Audit trail + authz CLI tests + theme/a11y checklist

### v1.0.0
- Initial release
- Template management with Simple/Complex views
- Preview feature
- Multi-entity support
- Group-based access control
- Escalade/Behaviors plugin compatibility

## License
**GPLv3+** — confirmed for GLPI Marketplace distribution (2026-07-30). See [`LICENSE`](LICENSE).

## Credits
Developed for GLPI v11.0.4  
See also [COMPLIANCE.md](COMPLIANCE.md), [CHANGELOG.md](CHANGELOG.md), and [Stage2.md](Stage2.md) (marketplace readiness).
