# OneClick V1.1.5 Release Notes

The OneClick plugin for GLPI has been updated to V1.1.5.

## Premium UI Overhaul

- **Glassmorphism Dashboard**: The main dashboard has been completely redesigned with a modern, glassmorphism aesthetic, featuring dynamic gradients for tickets (indigo/purple) and changes (emerald/blue).
- **Interactive Cards**: Template cards now feature smooth hover animations and subtle glowing effects.
- **Real-Time Search**: A new search bar allows operators to instantly filter templates by name.

## Enhancements

- **Premium Previews**: The template preview modal has been upgraded with a high-end glassmorphism design, including background blurs and themed headers.
- **Internationalization**: The plugin now supports translation for UI elements, including hardcoded strings in JavaScript components.

## Bug Fixes and Technical Improvements

- **Database Consistency**: Fixed an issue in `hook.php` where the update logic was using outdated table names, ensuring smoother migrations.
- **Permission Logic**: Standardized dashboard access checks to use internal plugin methods for better reliability.

## Technical Details

Affected files:
- `front/dashboard.php`
- `hook.php`
- `inc/template.class.php`
- `inc/changetemplate.class.php`
- `setup.php`
- `manifest.xml`
- `CHANGELOG.md`
- `README.md`
