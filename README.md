# Kanat WordPress Theme

A beautiful, modern WordPress theme for Kanat - Nature Nest website, built from Figma design with full Hebrew/RTL support.

## Features

### 🎨 Design
- Mobile-first responsive design (375px base width)
- Hebrew RTL (right-to-left) language support
- Modern color scheme (Purple #452A7A, Green #0AB285)
- Smooth animations and transitions
- High-quality typography with Google Fonts (Assistant, Poppins)

### 🔧 WordPress Integration
- Custom homepage template
- Dynamic news section (pulls from WordPress posts)
- Featured post support
- Custom logo support
- Proper theme documentation
- Internationalization ready (text domain: 'kanat')
- WordPress 5.0+ compatible

### 📱 Components
1. **Top Menu Bar** - Fixed header with logo and navigation
2. **Main Banner** - Hero section with overlay and CTA button
3. **Services Section** - 3-column services showcase
4. **About/Gallery Section** - Content with call-to-action
5. **News Section** - Dynamic blog post grid with featured article
6. **Footer** - Contact information and links
7. **Floating Action Button** - Chat/contact button
8. **Contact Bar** - Newsletter subscription area

## Installation

1. Download/clone this theme to `/wp-content/themes/kanat/`
2. Log in to WordPress Admin
3. Go to **Appearance → Themes**
4. Find "Kanat" theme and click **Activate**
5. Go to **Customizer** to add your logo
6. Create blog posts that will appear in the news section

## Theme Structure

```
kanat/
├── index.php           # Main template file
├── header.php          # Header template
├── footer.php          # Footer template
├── functions.php       # Theme functions and hooks
├── style.css           # Main stylesheet
├── js/
│   └── main.js         # JavaScript functionality
├── assets/
│   ├── images/
│   │   └── logo.svg    # Logo placeholder
│   └── fonts/          # Custom fonts (if needed)
└── README.md           # This file
```

## Customization

### Colors
Edit `:root` variables in `style.css`:
```css
:root {
    --primary: #452A7A;      /* Purple */
    --secondary: #0AB285;    /* Green */
    --white: #FFFFFF;
    --dark: #333333;
}
```

### Logo
1. Go to **Appearance → Customize**
2. Click **Site Identity**
3. Upload your logo

### Content
- **Homepage Content**: Edit `index.php` template
- **News Posts**: Add new posts via **Posts → Add New**
- **Services**: Edit service items in `index.php` (currently static)
- **Footer**: Edit contact info in `footer.php`

## Development

### Adding CSS
All styles are in `style.css`. The theme uses CSS variables for easy customization.

### Adding JavaScript
Edit `js/main.js` for theme interactions. Make sure to follow WordPress enqueue practices.

### Creating Child Theme
Create a child theme directory:
```
kanat-child/
├── style.css
└── functions.php
```

Add to `functions.php`:
```php
add_action( 'wp_enqueue_scripts', 'kanat_child_enqueue_styles' );
function kanat_child_enqueue_styles() {
    wp_enqueue_style( 'kanat-parent-style', get_template_directory_uri() . '/style.css' );
}
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers (iOS Safari, Chrome Mobile)

## Accessibility

- Semantic HTML5 markup
- ARIA labels for interactive elements
- Keyboard navigation support
- High contrast color scheme
- Proper heading hierarchy

## Performance

- Optimized CSS (minified)
- Font loading optimized (Google Fonts)
- Lazy loading support for images
- Mobile-first approach
- Efficient JavaScript

## Support

For issues, questions, or feature requests, please contact the development team.

## License

This theme is provided as-is for the Kanat project. All rights reserved.

## Changelog

### Version 1.0.0
- Initial release
- Full Figma design implementation
- WordPress integration complete
- Hebrew/RTL support
- Mobile responsive design

---

**Created for Kanat - Nature Nest**  
**Website**: https://kanat.co.il  
**Last Updated**: October 19, 2025
