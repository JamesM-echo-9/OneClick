# OneClick Plugin v1.1.5 - Administrator Guide

## Table of Contents
1. [Initial Setup](#initial-setup)
2. [Profile Configuration](#profile-configuration)
3. [Template Management](#template-management)
4. [Group Assignment](#group-assignment)
5. [Entity Configuration](#entity-configuration)
6. [Maintenance](#maintenance)

## Initial Setup

### Post-Installation Configuration

After installing and activating the plugin:

#### 1. Configure Profile Rights
```
Administration > Profiles > [Select Profile]
```

**For Administrator Profiles** (Super-Admin, Admin):
- ☑ **Admin** - Access to template management
- ☑ **Operator** - Access to dashboard (optional)

**For Operator Profiles** (Technician, Operator):
- ☑ **Operator** - Access to dashboard only

**Critical**: Users must **log out and log back in** after rights are granted.

#### 2. Verify Menu Access
- **Administrators** should see: **Administration > OneClick Admin** (now has Ticket and Change menu items)
- **Operators** should see: **Assistance > OneClick Dashboard** (now with tabs)

If menus don't appear:
1. Verify profile rights are saved
2. Log out completely
3. Clear browser cache (Ctrl+F5)
4. Log back in

## Profile Configuration

### Understanding Rights

| Right | Value | Access |
|-------|-------|--------|
| Operator | 1 | Dashboard only |
| Admin | 2 | Template management only |
| Both | 3 | Full access |

### Recommended Profile Setup

```
Super-Admin:     Admin + Operator (3)
Admin:           Admin + Operator (3)
Technician:      Operator only (1)
Hotliner:        Operator only (1)
Observer:        None (0)
Self-Service:    None (0)
```

### Granting Rights

1. Navigate to **Administration > Profiles**
2. Click on profile name (e.g., "Technician")
3. Scroll to **OneClick** section
4. Check appropriate boxes:
   - **Operator**: For dashboard access
   - **Admin**: For template management
5. Click **Save**
6. Inform users to log out/in

## Template Management

### Creating Effective Templates

#### Template Naming Convention
Use clear, action-oriented names:
- ✅ "Password Reset Request"
- ✅ "New User Account Setup"
- ✅ "Printer Offline - Floor 3"
- ❌ "Template 1"
- ❌ "Test"

#### Simple View (Recommended for Most Templates)

**Required Fields:**
- **Template Name**: Clear, descriptive name
- **Entity**: Target entity for tickets
- **Category**: ITIL category (create via Setup > Dropdowns if needed)
- **Priority**: Default priority (3 = Medium recommended)
- **Ticket Title**: What appears as ticket name
- **Description**: Detailed ticket content

**Optional Fields:**
- **Child entities**: Enable for recursive entity access
- **Assigned to**: Default user assignment

**Example Template:**
```
Template Name: Password Reset Request
Entity: Root entity
Child entities: Yes
Category: Access Management > Password
Priority: 3 (Medium)
Ticket Title: Password reset required
Description: User requires password reset for domain account.
Assigned to: (Leave empty for auto-assignment)
```

#### Change Templates (Standard Changes)

Change templates include specific fields for Change Management:

- **Analysis Impact**: Describe predicted organizational/technical impact
- **Control List**: Verification steps before deployment
- **Deployment Plan**: Step-by-step rollout instructions
- **Backup Plan**: Instructions to revert changes if deployment fails
- **Checklist**: Final set of items to verify (plain text format)

**Best Practice**: Use Change templates for recurring "Standard Changes" (pre-approved, low risk) to skip the complex evaluation phase in GLPI.

#### Complex View (For Advanced Templates)

Additional fields available:
- **Urgency**: How quickly it needs attention (1-5)
- **Impact**: Business impact (1-5)
- **Type**: Incident vs Request
- **Status**: Initial status (default: Closed for quick logging)
- **Assigned Group**: Default group assignment
- **Location**: Physical location

**When to use Complex View:**
- Templates requiring specific SLA handling
- Tickets needing immediate group assignment
- Location-specific issues
- Custom status workflows

### Using the Preview Feature

Before saving a template:

1. Fill in all required fields
2. Click **"Preview Ticket"**
3. Review the preview modal:
   - Verify entity is correct
   - Check title and description
   - Confirm category and priority
4. Click **"Close"** to return to form
5. Make adjustments if needed
6. Click **"Save"**

**Preview shows exactly how the ticket or change will appear when created.**

### Template Best Practices

#### Content Guidelines
- ✅ Use clear, professional language
- ✅ Include all relevant details
- ✅ Format with bullet points for readability
- ✅ Add troubleshooting steps if applicable
- ❌ Don't use placeholder text
- ❌ Avoid overly technical jargon

#### Priority Selection
```
1 (Very low):  Cosmetic issues, feature requests
2 (Low):       Minor issues, non-urgent requests
3 (Medium):    Standard incidents, routine requests
4 (High):      Service degradation, urgent requests
5 (Very high): Service outage, critical issues
6 (Major):     Complete system failure, emergency
```

#### Category Assignment
- Always assign a category for proper reporting
- Create categories via **Setup > Dropdowns > ITIL Categories**
- Use hierarchical categories for better organization
- Example structure:
  ```
  Hardware
    ├── Desktop
    ├── Laptop
    └── Printer
  Software
    ├── Office Suite
    ├── Email
    └── VPN
  Access Management
    ├── Password
    └── Permissions
  ```

## Group Assignment

### Assigning Templates to Groups

#### Method 1: From Template (Recommended)
1. Go to **Administration > OneClick Admin**
2. Click on template name
3. Click **"Groups"** tab
4. Select group from dropdown
5. Click **"Add"**
6. Repeat for additional groups

#### Method 2: From Group
1. Go to **Administration > Groups**
2. Click on group name
3. Click **"OneClick Templates"** tab
4. View assigned templates
5. (Assignment must be done from template form)

### Group Strategy

#### Organize by Team Function
```
IT Support Team → General IT templates
Network Team → Network-specific templates
HR Team → HR-related templates
Facilities → Building/equipment templates
```

#### Organize by Location
```
Floor 1 Support → Floor 1 templates
Floor 2 Support → Floor 2 templates
Remote Team → Remote work templates
```

#### Organize by Skill Level
```
Level 1 Support → Basic templates
Level 2 Support → Advanced templates
Specialists → Expert templates
```

### Managing Group Assignments

**To view all templates for a group:**
```
Administration > Groups > [Group Name] > OneClick Templates tab
```

**To view all groups for a template:**
```
Administration > OneClick Admin > [Template Name] > Groups tab

### Viewing the audit trail

Open a template and use the **OneClick audits** tab to see who created/updated/deleted the template and who created tickets from it (with ticket links). Entries store ids only — not ticket content.

Administration > OneClick Admin > [Template Name] > OneClick audits tab
```

**To remove group assignment:**
1. Open template
2. Go to Groups tab
3. Check group to remove
4. Click **"Delete permanently"**

## Entity Configuration

### Entity-Specific Templates

**Use Case**: Different locations need different templates

**Setup:**
1. Create template
2. Set **Entity** to specific entity (e.g., "London Office")
3. Leave **Child entities** unchecked
4. Assign to groups in that entity

**Result**: Only users in London Office entity see this template

### Multi-Entity Templates

**Use Case**: Organization-wide templates

**Setup:**
1. Create template
2. Set **Entity** to "Root entity"
3. Check **Child entities**
4. Assign to appropriate groups

**Result**: Template visible across all entities (filtered by group membership)

### Entity Filtering Behavior

Templates are visible to users when:
- ✅ User's active entity matches template entity, OR
- ✅ Template has "Child entities" enabled and user is in sub-entity
- ✅ User belongs to assigned group
- ✅ User has Operator rights

**Example Scenario:**
```
Template: "VPN Access Request"
Entity: Root entity
Child entities: Yes
Assigned Groups: IT Support, Remote Workers

User A:
- Entity: London Office (child of Root)
- Group: IT Support
- Result: ✅ Can see template

User B:
- Entity: Paris Office (child of Root)
- Group: HR Team
- Result: ❌ Cannot see template (wrong group)

User C:
- Entity: Root entity
- Group: Remote Workers
- Result: ✅ Can see template
```

## Maintenance

### Regular Tasks

#### Weekly
- Review created tickets from templates
- Check for unused templates
- Verify group assignments are current

#### Monthly
- Update template descriptions as processes change
- Review and adjust priorities
- Clean up obsolete templates

#### Quarterly
- Audit profile rights
- Review entity assignments
- Update documentation

### Monitoring Usage

**Check template effectiveness:**
1. Go to **Assistance > Statistics**
2. Filter by category
3. Review ticket volume by template
4. Identify most/least used templates

**Optimize based on usage:**
- Remove rarely used templates
- Create templates for common manual tickets
- Adjust priorities based on actual urgency
- Update descriptions based on user feedback

### Troubleshooting Common Issues

#### Users Can't See Templates

**Check:**
1. Profile rights: `Administration > Profiles > [Profile] > OneClick`
2. Group membership: `Administration > Users > [User] > Groups tab`
3. Template assignment: `Administration > OneClick Admin > [Template] > Groups tab`
4. Entity access: User's active entity matches template entity

**Fix:**
- Grant Operator rights to profile
- Add user to appropriate group
- Assign template to user's group
- Adjust template entity or user's entity

#### Templates Not Creating Tickets

**Check:**
1. PHP error log: `/var/www/html/glpi/files/_log/php-errors.log`
2. Template content is valid JSON
3. Category exists and is active
4. Entity is accessible

**Fix:**
- Review error logs for specific issues
- Re-save template to regenerate JSON
- Create missing categories
- Verify entity configuration

#### Preview Not Working

**Check:**
1. Browser console for JavaScript errors (F12)
2. All required fields are filled
3. Dropdowns have valid selections

**Fix:**
- Clear browser cache
- Ensure all required fields have values
- Try different browser

### Backup and Recovery

#### Backup Templates
```sql
-- Export templates
mysqldump -u glpi -p glpi \
  glpi_plugin_oneclick_templates \
  glpi_plugin_oneclick_templates_groups \
  glpi_plugin_oneclick_profiles \
  > oneclick_backup.sql
```

#### Restore Templates
```sql
-- Import templates
mysql -u glpi -p glpi < oneclick_backup.sql
```

### Updating the Plugin

1. **Backup** current templates (see above)
2. **Deactivate** plugin: `Setup > Plugins > OneClick > Deactivate`
3. **Replace** plugin files
4. **Activate** plugin: `Setup > Plugins > OneClick > Activate`
5. **Verify** templates and rights are intact
6. **Test** template creation and ticket generation

## Advanced Configuration

### Custom Status Workflow

To create tickets in specific status:

1. Edit template in **Complex View**
2. Set **Status** field:
   - `1` = New
   - `2` = Assigned
   - `3` = Planned
   - `4` = Waiting
   - `5` = Solved
   - `6` = Closed

Default is `6` (Closed) for quick logging.

### Integration with Other Plugins

**Compatible Plugins:**
- ✅ Escalade (with compatibility fix included)
- ✅ Behaviors (with compatibility fix included)
- ✅ ITILCategoryGroups
- ✅ Order
- ✅ GDPR

**Testing New Plugins:**
1. Install new plugin
2. Test template creation
3. Test ticket generation
4. Check error logs
5. Disable if conflicts occur

## Support and Resources

### Getting Help
- Review this guide
- Check `/var/www/html/glpi/files/_log/php-errors.log`
- Test with minimal configuration
- Verify GLPI core functionality works

### Documentation Updates
Keep this guide updated when:
- Adding new template types
- Changing group structure
- Modifying entity configuration
- Updating processes
