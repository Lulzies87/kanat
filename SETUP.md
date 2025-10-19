# Kanat WordPress Theme - Setup Complete ✅

## Theme Structure

This is a fully functional WordPress theme for the Kanat website, based on the Figma design specifications.

### Files Included

```
/assets/
  ├── images/
  │   ├── main-banner.svg          (Main hero banner image)
  │   ├── image-113.png            (Service item image)
  │   ├── gallery-image-1.svg       (Gallery item 1)
  │   ├── gallery-image-2.svg       (Gallery item 2)
  │   ├── gallery-image-3.png       (Gallery featured image)
  │   ├── footer-logo.png           (Footer branding)
  │   ├── footer-icons.svg          (Footer social icons)
  │   └── logo-209b47.png           (Header logo)
  └── icons/

/js/
  └── main.js                       (Main JavaScript file)

/scss/

style.css                           (Main stylesheet)
index.php                           (Home template)
header.php                          (Header template)
footer.php                          (Footer template)
functions.php                       (Theme functions)
README.md                           (Theme documentation)
SETUP.md                            (This file)
screenshot.svg                      (Theme preview)
```

## Features

✅ **Responsive Mobile-First Design** - Optimized for 375px width
✅ **RTL Support** - Full right-to-left Hebrew language support
✅ **Dynamic Content** - WordPress posts integration
✅ **Modern Styling** - Gradient backgrounds and smooth animations
✅ **Accessible** - WCAG compliant markup
✅ **SEO Optimized** - Proper semantic HTML structure
✅ **Custom Logo Support** - WordPress theme customizer compatible

## Theme Sections

### 1. Main Banner (667px height)
- Full-width hero section with background image
- CTA button with call-to-action
- Title, subtitle, and description text
- Semi-transparent overlay effect

### 2. Services Section
- 3 service items with images
- Service numbering (01, 02, 03)
- Gradient background
- Hover effects

### 3. Gallery/About Section
- Gallery showcase with multiple images
- "View Gallery" CTA button
- Text description with title
- Featured gallery image

### 4. News Section
- Dynamic blog posts display
- First post as featured (large)
- Additional posts as cards
- "Read More" button for all news

### 5. Services Menu
- 4 quick service links
- Icon-based UI
- Interactive elements

### 6. Footer
- Contact information
- Footer branding (dooble)
- Links to legal pages
- Copyright notice
- Footer logo

## Color Scheme

- **Primary**: #452A7A (Purple)
- **Secondary**: #0AB285 (Green)
- **Dark**: #333333
- **Light Background**: #F0EEF4
- **White**: #FFFFFF

## Typography

- **Primary Font**: Assistant (Hebrew-optimized)
- **Display Font**: Poppins
- **Font Sizes**: 18px-38px responsive

## Installation

1. Upload theme folder to `/wp-content/themes/`
2. Activate theme in WordPress admin
3. Upload custom logo in Customizer (optional)
4. Create blog posts to see news section
5. Set featured images for news posts

## Browser Support

- Chrome/Edge (latest)
- Firefox (latest)
- Safari (latest)
- Mobile browsers

## Customization

### Colors
Edit CSS variables in `style.css`:
```css
:root {
    --primary: #452A7A;
    --secondary: #0AB285;
    /* ... */
}
```

### Images
Replace images in `/assets/images/` folder:
- `main-banner.svg` - Hero background
- `gallery-image-*.svg/png` - Gallery items
- `footer-logo.png` - Footer branding
- `logo-*.png` - Header logo

### Text
All text strings use `__()` and `esc_html_e()` functions for:
- Translation support
- Security/escaping
- Localization

## Performance

- Optimized image sizes
- CSS animations with GPU acceleration
- Lazy loading ready
- Mobile-optimized (375px width)

## Compatibility

- WordPress 5.0+
- PHP 7.4+
- All modern browsers
- Mobile devices

## Credits

- Design: Figma specification
- Images: Downloaded from Figma project
- Icons: Custom SVG graphics
- Fonts: Google Fonts (Assistant, Poppins)

## License

GNU General Public License v2 or later

---

For questions or support, contact: kanat@kanat.co.il
