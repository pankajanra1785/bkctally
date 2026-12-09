# WhatsApp & Call Floating Button Plugin

A WordPress plugin that adds floating WhatsApp and Call buttons to your website with full admin dashboard management.

## Plugin Information

- **Plugin Name:** WhatsApp & Call Floating Button
- **Version:** 1.0.0
- **Author:** Avirash
- **Author Website:** https://avirash.com/
- **License:** GPL v2 or later

## Features

- ✅ Floating WhatsApp and Call buttons
- ✅ Admin dashboard for easy management
- ✅ Customizable phone number
- ✅ Customizable WhatsApp message
- ✅ Multiple button positions (bottom-right, bottom-left, top-right, top-left)
- ✅ Multiple button styles (Default, Modern, Minimal)
- ✅ Responsive design
- ✅ Mobile and desktop visibility controls
- ✅ Smooth animations and hover effects
- ✅ SEO-friendly implementation
- ✅ No external dependencies

## Installation

1. Upload the plugin files to `/wp-content/plugins/whatsapp-call-floating-button/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Go to Settings > WhatsApp & Call Button to configure your settings

## Configuration

### Admin Dashboard Settings

Navigate to **Settings > WhatsApp & Call Button** in your WordPress admin dashboard to configure:

- **Phone Number:** Enter your phone number with country code (e.g., +91-7088065796)
- **WhatsApp Message:** Set the default message that will be sent when users click WhatsApp
- **Button Position:** Choose from 4 positions (bottom-right, bottom-left, top-right, top-left)
- **Button Style:** Select from 3 styles (Default, Modern, Minimal)
- **Display Options:** Control visibility on mobile and desktop devices

### Default Settings

- Phone Number: +91-7088065796
- WhatsApp Message: "Hello! I am interested in your services."
- Position: Bottom Right
- Style: Default
- Show on both mobile and desktop

## Usage

Once activated and configured, the floating buttons will automatically appear on your website. Users can:

- Click the WhatsApp button to open WhatsApp with your number and pre-filled message
- Click the Call button to initiate a phone call (on mobile devices) or show a confirmation dialog (on desktop)

## Customization

### CSS Customization

You can customize the appearance by adding CSS to your theme's `style.css` file or through the WordPress Customizer:

```css
/* Example: Change button colors */
.wcfb-whatsapp {
    background: #your-color !important;
}

.wcfb-call {
    background: #your-color !important;
}
```

### JavaScript Customization

The plugin includes JavaScript hooks for advanced customization. You can extend functionality by adding custom JavaScript to your theme.

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Internet Explorer 11+

## Mobile Support

- iOS Safari
- Android Chrome
- Samsung Internet
- Other mobile browsers

## Technical Details

- **WordPress Version:** 5.0 or higher
- **PHP Version:** 7.4 or higher
- **jQuery:** Uses WordPress bundled jQuery
- **CSS:** Vanilla CSS with modern features
- **JavaScript:** Vanilla JavaScript with jQuery

## File Structure

```
whatsapp-call-floating-button/
├── whatsapp-call-floating-button.php (Main plugin file)
├── assets/
│   ├── style.css (Plugin styles)
│   └── script.js (Plugin JavaScript)
└── README.md (This file)
```

## Changelog

### Version 1.0.0
- Initial release
- Floating WhatsApp and Call buttons
- Admin dashboard management
- Multiple positions and styles
- Responsive design
- Mobile and desktop controls

## Support

For support and customization services, visit [Avirash.com](https://avirash.com/) or contact us at support@avirash.com.

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Developed by [Avirash](https://avirash.com/) - Your trusted partner in digital transformation.

---

**Note:** This plugin is designed to be lightweight and SEO-friendly. It doesn't load external resources and follows WordPress coding standards.
