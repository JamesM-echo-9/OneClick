# OneClick Plugin for GLPI

**Version**: 1.0.3  
**Release Date**: 2026-01-24  
**GLPI Compatibility**: 12.0.0–12.0.99 (`~12.0.0`)

## Overview
The OneClick plugin simplifies the ticket creation process in GLPI by allowing administrators to create pre-defined ticket templates. These templates enable support agents and end-users to generate fully populated tickets with a single click, significantly reducing repetitive data entry and ensuring consistency across ticket fields.

## Key Features
- **Template Management**: Create, edit, and manage templates with predefined values for fields like Category, Priority, Urgency, Impact, Location, and Duration.
- **One-Click Creation**: Users can generate a ticket instantly from the simplified OneClick dashboard.
- **Entity & Group Visibility**: templates can be restricted to specific entities or user groups, ensuring the right teams see the right options.
- **Rich Text Support**: Includes a full WYSIWYG editor for ticket descriptions.
- **Active/Inactive Toggle**: Easily enable or disable templates without deleting them.

## Use Cases
- **Common Support Requests**: Perfect for recurring issues like "Password Reset", "New User Onboarding", or "Printer Jam".
- **Standardized Incidents**: Ensures critical fields (like Impact and Urgency) are always set correctly for specific incident types.
- **Team-Specific Workflows**: Create templates visible only to specific technical groups (e.g., Network Team) for complex infrastructure tickets.

## Target Audience
- **Helpdesk Agents**: To speed up ticket logging for phone or walk-up requests.
- **End Users**: To provide a simplified "Service Catalog" like experience for logging common issues.
- **GLPI Administrators**: To enforce data quality and standardization across the service desk.

## Installation
1. Extract `oneclick-1.0.3.tar.gz` to `/var/www/html/glpi/plugins/`
2. Navigate to **Setup > Plugins** in GLPI
3. Click **Install** then **Activate**
4. Configure profile rights in **Administration > Profiles**

## Recent Updates (v1.0.3)
- **New Feature**: Auto-configuration for Super-Admin profile
- Super-Admin automatically receives full OneClick rights on installation/update
- Eliminates manual profile configuration step - works immediately after activation
- See CHANGELOG.md for complete version history

## Documentation
- **README.md**: Complete installation and usage guide
- **CHANGELOG.md**: Detailed version history
- **docs/ADMIN_GUIDE.md**: Administrator documentation
- **docs/OPERATOR_GUIDE.md**: End-user documentation

