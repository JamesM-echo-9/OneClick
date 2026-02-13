# OneClick Plugin v1.1.5 - Operator Guide

## Quick Start

OneClick allows you to create tickets or changes instantly using pre-defined templates. Instead of filling out the entire form, you simply click a button and the item is created with all the necessary information already filled in.

**Perfect for:**
- ✅ Logging common incidents quickly
- ✅ Recording routine requests
- ✅ **Standard Changes (v1.1.0+)**
- ✅ Recording resolved issues
- ✅ Capturing incidents that might otherwise be missed

## Accessing OneClick

### Finding the Dashboard

1. Log in to GLPI
2. Look for **"OneClick Dashboard"** in the left menu under **Assistance**
3. Click to open the dashboard

**Can't find it?**
- Contact your administrator to grant you Operator rights
- Make sure you're logged in with the correct profile

### Understanding the Dashboard

┌───────────────────────────────────────────────────┐
│ [ Ticket Templates ] [ Change Templates ]          │
├───────────────────────────────────────────────────┤
│                                                   │
│ Password Reset Request                            │
│                                                   │
│ User requires password reset for domain account.  │
│                                                   │
│        [Create Ticket]                            │
└───────────────────────────────────────────────────┘
```

The dashboard now features **Tabs** to switch between ticket and change templates, and a **Search Bar** to quickly find what you need. Each card displays:
- **Template name**: What type of item it creates
- **Description**: Brief overview
- **Action button**: "Create Ticket" or "Create Change"

## Creating Tickets

### Step-by-Step Process

#### 1. Choose Template Type and Template
- Select the correct tab (Tickets or Changes)
- **Use the Search Bar** to filter templates by name
- Browse available templates
- Read descriptions to ensure it matches
- Click **"Create Ticket"** or **"Create Change"** button

#### 2. Ticket is Created
- Ticket is created instantly
- You're redirected to the new ticket
- All fields are pre-filled from the template

#### 3. Review and Enhance (Optional)
- Check the ticket details
- Add any additional information if needed
- Attach files if necessary
- Add follow-up comments

**That's it!** The ticket is already created and logged.

### Example Scenarios

#### Scenario 1: Password Reset
```
User calls: "I forgot my password"

You:
1. Open OneClick Dashboard
2. Click "Password Reset Request"
3. Ticket created instantly
4. Add user's name in a follow-up
5. Done!

Time saved: 2-3 minutes per ticket
```

#### Scenario 2: Printer Offline
```
User reports: "Printer on Floor 3 is offline"

You:
1. Open OneClick Dashboard
2. Click "Printer Offline - Floor 3"
3. Ticket created with location and issue
4. Add printer model if known
5. Done!

Time saved: 1-2 minutes per ticket
```

#### Scenario 3: New User Setup
```
HR requests: "New employee starting Monday"

You:
1. Open OneClick Dashboard
2. Click "New User Account Setup"
3. Ticket created with checklist
4. Add employee details
5. Assign to IT team
6. Done!

Time saved: 3-4 minutes per ticket
```

## Understanding Template Visibility

### Why You See Certain Templates

You only see templates that are:
- ✅ Assigned to your group(s)
- ✅ In your current entity
- ✅ Active and not deleted

**Example:**
```
You are in:
- Group: IT Support Team
- Entity: London Office

You will see:
- Templates assigned to "IT Support Team"
- Templates in "London Office" or "All entities"

You won't see:
- Templates for other groups (HR, Facilities)
- Templates in other entities (Paris Office)
```

### Switching Entities

If you work across multiple entities:

1. Click your name (top right)
2. Select **"Select entity"**
3. Choose different entity
4. Return to OneClick Dashboard
5. Available templates will update

## Tips and Best Practices

### When to Use OneClick

**✅ Good Use Cases:**
- Recurring incidents
- Standard requests
- Quick logging of resolved issues
- Common problems with known solutions

**❌ Not Ideal For:**
- Complex, unique issues
- Tickets requiring extensive customization
- Issues not matching any template
- Emergencies requiring immediate escalation

### Making the Most of Templates

#### Add Relevant Details
Even though the template pre-fills information, you can still add:
- Specific user names
- Asset tags or serial numbers
- Exact error messages
- Additional context

#### Use Follow-ups
After creating a ticket:
1. Open the ticket
2. Add a follow-up with specific details
3. Attach screenshots if helpful
4. Update status if needed

#### Choose the Right Template
- Read descriptions carefully
- Pick the closest match
- If unsure, create a manual ticket instead

### Keyboard Shortcuts

Speed up your workflow:
- `Ctrl + F5`: Refresh dashboard
- `Ctrl + Click`: Open ticket in new tab
- `Alt + ←`: Go back to dashboard

## Troubleshooting

### "No templates assigned to your groups"

**What it means:**
No templates are available for your group(s) in your current entity.

**What to do:**
1. Check you're in the correct entity
2. Contact your administrator to:
   - Verify your group membership
   - Request templates for your group
   - Confirm entity assignment

### Template Missing

**If a template you used before is gone:**
- It may have been deleted by an administrator
- It may have been reassigned to different groups
- Your group membership may have changed

**What to do:**
- Contact your administrator
- Ask about the specific template
- Request it be reassigned if needed

### Can't Create Tickets

**If clicking "Create Ticket" doesn't work:**
1. Refresh the page (Ctrl + F5)
2. Try a different browser
3. Clear browser cache
4. Contact your administrator

**If tickets are created but with errors:**
- Check the ticket for details
- Note any error messages
- Report to your administrator

### Dashboard Not Visible

**If you can't see "OneClick Dashboard" in the menu:**
1. Verify you're logged in
2. Check you have the correct profile
3. Contact your administrator to grant Operator rights
4. Log out and log back in

## Frequently Asked Questions

### Can I edit a template?
No, only administrators can create and edit templates. If you need changes, contact your administrator.

### Can I create my own templates?
Not as an Operator. Template creation requires Admin rights. Suggest new templates to your administrator.

### What happens to tickets I create?
They're logged in GLPI like any other ticket. They can be:
- Assigned to technicians
- Tracked and updated
- Reported on
- Closed when resolved

### Are OneClick tickets different from regular tickets?
No, they're identical. OneClick just speeds up the creation process by pre-filling information.

### Can I use OneClick on mobile?
Yes, if you access GLPI via mobile browser. The dashboard is responsive and works on mobile devices.

### How many templates can I have?
There's no limit. You'll see all templates assigned to your groups.

### Can I delete a ticket I created?
Follow your organization's normal ticket deletion policy. OneClick doesn't change ticket permissions.

### What if I click the wrong template?
You can:
- Close the ticket immediately
- Update the ticket to correct information
- Create a new ticket with the right template

### Can I see who created a template?
Templates show who created them in the template details (visible to administrators).

### Do templates work offline?
No, you need an active connection to GLPI to use OneClick.

## Getting Help

### If You Need Assistance

**For template-related questions:**
- Contact your GLPI administrator
- Ask about specific templates
- Request new templates
- Report issues with existing templates

**For technical issues:**
- Clear browser cache
- Try different browser
- Check internet connection
- Contact IT support

### Providing Feedback

Help improve OneClick by:
- Suggesting new templates
- Reporting confusing descriptions
- Identifying missing templates
- Sharing time-saving ideas

**Contact your administrator with:**
- Template name
- What works well
- What could be improved
- Ideas for new templates

## Best Practices Summary

### Do's
- ✅ Read template descriptions before clicking
- ✅ Add specific details after creation
- ✅ Use templates for common issues
- ✅ Keep dashboard bookmarked for quick access
- ✅ Report issues to your administrator

### Don'ts
- ❌ Don't use templates for complex unique issues
- ❌ Don't create duplicate tickets
- ❌ Don't ignore ticket details - review after creation
- ❌ Don't use templates if you're unsure
- ❌ Don't forget to add user-specific information

## Quick Reference Card

```
┌────────────────────────────────────────┐
│     OneClick Quick Reference           │
├────────────────────────────────────────┤
│                                        │
│ Access:                                │
│ Assistance > OneClick Dashboard        │
│                                        │
│ Create Ticket:                         │
│ 1. Choose template                     │
│ 2. Click "Create Ticket"               │
│ 3. Review and enhance                  │
│                                        │
│ Need Help?                             │
│ Contact your administrator             │
│                                        │
│ Can't See Templates?                   │
│ - Check entity selection               │
│ - Verify group membership              │
│ - Confirm Operator rights              │
│                                        │
└────────────────────────────────────────┘
```

---

**Remember**: OneClick is designed to save you time. Use it for routine tickets and focus your energy on complex issues that need your expertise!
