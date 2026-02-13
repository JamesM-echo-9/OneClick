# OneClick Plugin for GLPI

## Overview
The OneClick plugin enables rapid ticket creation through pre-defined templates. Designed for helpdesk operators, it allows one-click ticket logging with prepopulated data, reducing the time needed to document common incidents.

## Features
- **Ticket & Change Templates**: Create reusable templates for both Tickets and Changes with predefined fields
- **Premium Dashboard**: Modern glassmorphism UI with dynamic gradients and smooth animations
- **Real-Time Search**: Instantly filter templates on the dashboard with a responsive search bar
- **High-End Previews**: Glassmorphism preview modals for reviewing ticket/change details before creation
- **Tabbed Dashboard**: Separate "Ticket Templates" and "Change Templates" tabs for clear organization
- **Multi-Entity Support**: Assign templates to specific entities or all entities
- **Group-Based Access**: Control template visibility by group membership
- **Role-Based Permissions**: Separate Admin and Operator rights (automatically granted to Super-Admin)
- **Standard Change Fields**: Full support for GLPI Change fields (Impact Analysis, Control List, Deployment Plan, Backup Plan, Checklist)
- **Default Statuses**: Tickets default to CLOSED status, Changes default to ACCEPTED status

## Requirements
- GLPI >= 11.0.0
- PHP >= 8.1
- MySQL/MariaDB

## Installation

### 1. Install the Plugin
```bash
# Copy plugin to GLPI plugins directory
cp -r oneclick /var/www/html/glpi/plugins/

# Set proper permissions
chown -R www-data:www-data /var/www/html/glpi/plugins/oneclick
```

### 2. Activate via GLPI Interface
1. Log in as **Super-Admin**
2. Navigate to **Setup > Plugins**
3. Find **OneClick** in the plugin list
4. Click **Install**
5. Click **Activate**

### 3. Configure Profile Rights
1. Go to **Administration > Profiles**
2. For each profile that needs access:
   - **Super-Admin / Admin profiles**: Enable both **Admin** and **Operator** rights
   - **Operator / Technician profiles**: Enable **Operator** right only
3. Click **Save**

**Important**: Users must **log out and log back in** for rights to take effect.

## Administrator Guide

### Accessing OneClick Admin
- Navigate to **Administration > OneClick Admin**
- This menu is only visible to users with **Admin** rights

### Creating Templates

#### Step 1: Basic Information
1. Click **"Add Template"**
2. Fill in required fields (marked with *):
   - **Template Name**: Descriptive name (e.g., "Password Reset Request")
   - **Entity**: Select target entity or "Root entity" for all
   - **Child entities**: Enable if template should apply to sub-entities
   - **Category**: Select ITIL category (optional but recommended)
   - **Priority**: Set default priority (1-6)
   - **Ticket/Change Title**: The title that will appear on created items
   - **Description**: Content (supports rich text)

#### Step 2: Advanced Fields
All fields are always visible for complete template customization:
- **Urgency**: Ticket urgency level (1-5)
- **Impact**: Business impact level (1-5)
- **Type**: Incident or Request (for tickets)
-**Status**: Initial ticket or change status (tickets default to CLOSED, changes default to ACCEPTED)
- **Assigned Group**: Default group assignment
- **Location**: Physical location

#### Step 3: Change-Specific Fields (for Changes)
Change templates include native GLPI fields:
- **Impact Analysis**
- **Control List**
- **Deployment Plan**
- **Backup Plan**
- **Checklist** (plain text)

#### Step 4: Preview and Save
1. Click **"Preview Ticket"** or **"Preview Change"** to see how it will look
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

#### Step 1: Navigating the Dashboard
- Select the **"Ticket Templates"** or **"Change Templates"** tab
- Use the **Search Bar** at the top to quickly find a specific template by name
- The dashboard displays all templates of the selected type assigned to your groups
- Templates are shown as distinct cards with:
  - Template name
  - Description preview
  - **"Create Ticket"** or **"Create Change"** button

#### Step 2: Create Ticket
1. Click **"Create Ticket"** on desired template
2. Ticket is created instantly with prepopulated data
3. You're redirected to the new ticket

#### Step 3: Review Created Ticket/Change
- Verify details are correct
- Add any additional information if needed
- **Tickets** are created in **CLOSED** status by default (for quick logging of completed actions)
- **Changes** are created in **ACCEPTED** status by default (for pre-approved standard changes)
- Templates can override these defaults by setting a custom status

### Default Statuses

**Tickets created from OneClick templates:**
- Default to **CLOSED** status (for quick logging of completed actions)
- Redirect to OneClick Dashboard after creation when status is CLOSED
- Redirect to ticket view when template uses a different status

**Changes created from OneClick templates:**
- Default to **ACCEPTED** status (for pre-approved standard changes)
- Always redirect to the change view after creation

> **Note**: Template administrators can override these defaults by setting a custom status in the template's Status field (available in the template configuration).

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
1. Check profile rights: **Administration > Profiles > [Your Profile]**
2. Ensure **OneClick** section has appropriate rights enabled
3. **Log out and log back in** to refresh session
4. Clear browser cache (Ctrl+F5)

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
- `glpi_plugin_oneclick_templates`: Ticket template definitions
- `glpi_plugin_oneclick_templates_groups`: Ticket Template-Group relationships
- `glpi_plugin_oneclick_change_templates`: Change template definitions
- `glpi_plugin_oneclick_change_templates_groups`: Change Template-Group relationships
- `glpi_plugin_oneclick_profiles`: Profile rights configuration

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

### v1.1.5 (2026-02-13)
- **UI Overhaul**: Completely redesigned Dashboard with "Glassmorphism" aesthetic and dynamic gradients
- **New Feature**: Added real-time search filtering to the dashboard
- **New Feature**: Upgraded template preview modals with premium styling and blur effects
- **Fixed**: Standardized database table names in update hook for smoother migrations
- **Fixed**: Standardized permission checks for dashboard access
- **I18n**: Implemented infrastructure for internationalization

### v1.1.4 (2026-02-05)
- **Bug Fix**: Resolved SQL errors with table aliasing in group template views
- **Bug Fix**: Fixed file ownership/permission issues (EACCES)

### v1.1.3 (2026-01-26)
- **UI Update**: Removed Simple/Complex view toggle - all fields now always visible
- **UI Update**: Added clear "Ticket Template" and "Change Template" section headings
- **UI Update**: Improved Groups tab label to clarify purpose
- **Feature**: Changed default ticket status to CLOSED for quick logging
- **Feature**: Changed default change status to ACCEPTED for standard changes
- **Behavior**: Tickets created with CLOSED status redirect to dashboard instead of ticket view
- **Documentation**: Clarified default status behavior and redirect logic
- **Testing**: Added comprehensive automated test suite with PHPUnit

### v1.1.0 (2026-01-24)
- **New Feature**: Standard Change Templates
- Separate management interface and database tables for Changes
- Support for Change-specific fields: Impact Analysis, Control List, Deployment Plan, Backup Plan, Checklist
- **UI Update**: Tabbed Dashboard (Tickets | Changes)
- **UI Update**: Preview functionality for Changes
- **UI Update**: Simple/Complex view toggle for Change templates
- **Permission**: Automatic Super-Admin assignment updated for v1.1.0 components
- **Feature**: Auto-configuration for Super-Admin profile
- Super-Admin automatically receives full OneClick rights on installation/update
- Eliminates manual profile configuration step
- Immediate access to Dashboard and Admin interfaces

### v1.0.2 (2026-01-24)
- **Bug Fix**: Added missing `plugin_oneclick_update()` hook function
- Resolves plugin deactivation issue when upgrading from v1.0.1
- Ensures smooth version updates without manual reinstallation

### v1.0.1 (2026-01-19)
- Package refinement and deployment preparation
- Documentation improvements

### v1.0.0 (2025-12-28)
- Initial release
- Template management with Simple/Complex views
- Preview feature
- Multi-entity support
- Group-based access control
- Escalade/Behaviors plugin compatibility

## License
GPLv3+

## Credits
Developed by Echo-9 for GLPI v11.+
