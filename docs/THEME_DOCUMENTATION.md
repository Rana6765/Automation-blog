# WordPress Theme Documentation

## Theme Features

### Responsive Design
- Mobile-first approach
- Flexible grid layout
- Touch-friendly navigation
- Fast loading on all devices

### Navigation System
- Sticky sidebar on desktop
- Collapsible navigation on mobile
- Category filtering
- Archive browsing
- Recent posts widget

### Blog Display
- Card-based grid layout
- Featured images with overlays
- Post metadata (author, date, reading time)
- Smooth hover animations
- Category badges

### Single Post Page
- Full-width reading experience
- Large featured image
- Related posts section
- Image gallery display
- Clean typography

## Color Scheme

### Primary Colors
- **Gradient**: #667eea → #764ba2 (Purple gradient)
- **Text**: #333 (Dark gray)
- **Background**: #f8f9fa (Light gray)
- **Accent**: #667eea (Primary blue)

### Secondary Colors
- **Link Hover**: #764ba2 (Darker purple)
- **Border**: #e0e0e0 (Light border)
- **Meta Text**: #999 (Medium gray)
- **Footer**: #222 (Dark background)

### Customizing Colors

Edit `style.css`:

```css
:root {
  --color-primary: #667eea;
  --color-secondary: #764ba2;
  --color-text: #333;
  --color-light: #f8f9fa;
}

/* Update all color references */
.site-header {
  background: var(--color-primary);
}
```

## Typography

### Font Stack
```
Primary: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif
```

### Font Sizes
- **Headings (H1)**: 2rem
- **Headings (H2)**: 1.8rem
- **Headings (H3)**: 1.4rem
- **Body Text**: 1.05rem
- **Small Text**: 0.95rem

### Line Height
- **Body**: 1.6 (readable spacing)
- **Headings**: 1.2-1.4 (compact)

### Customizing Typography

Edit `style.css`:

```css
body {
  font-family: 'Your Font', sans-serif;
  font-size: 1.1rem;
  line-height: 1.7;
}
```

## Layout Structure

### Desktop Layout (>768px)
```
┌─────────────────────────────────┐
│         HEADER                  │
├────────────┬────────────────────┤
│            │                    │
│  SIDEBAR   │  MAIN CONTENT      │
│  (280px)   │  (flex)            │
│            │                    │
├────────────┴────────────────────┤
│         FOOTER                  │
└─────────────────────────────────┘
```

### Mobile Layout (<768px)
```
┌──────────────────────┐
│      HEADER          │
├──────────────────────┤
│  SIDEBAR (collapsed) │
├──────────────────────┤
│   MAIN CONTENT       │
│   (full width)       │
├──────────────────────┤
│      FOOTER          │
└──────────────────────┘
```

## Customization Guide

### Change Logo/Branding

Edit `index.php`:

```php
<div class="site-branding">
  <h1><?php bloginfo( 'name' ); ?></h1>
  <p><?php bloginfo( 'description' ); ?></p>
</div>
```

Or add custom logo in `functions.php`:

```php
// Add theme support for custom logo
add_theme_support( 'custom-logo', array(
  'height'      => 100,
  'width'       => 300,
  'flex-width'  => true,
  'flex-height' => true,
) );
```

### Add Custom Homepage

Create `home.php`:

```php
<?php
// Custom home page template
get_header();

// Your custom content here

get_footer();
?>
```

### Modify Post Grid

Edit CSS for different column layout:

```css
.posts-container {
  grid-template-columns: repeat(2, 1fr);  /* 2 columns */
  gap: 3rem;
}
```

### Change Featured Image Size

In `functions.php`:

```php
add_image_size( 'automation-blog-card', 500, 300, true );
```

Then regenerate images with plugin:
- Install "Regenerate Thumbnails" plugin
- Run on all images

### Add Custom Widgets

Register new widget area:

```php
register_sidebar( array(
  'name'          => 'Home Widget',
  'id'            => 'home-widget',
  'description'   => 'Home page widget',
  'before_widget' => '<div id="%1$s" class="widget %2$s">',
  'after_widget'  => '</div>',
) );
```

Display in template:

```php
<?php
if ( is_active_sidebar( 'home-widget' ) ) {
    dynamic_sidebar( 'home-widget' );
}
?>
```

## CSS Classes Reference

### Layout Classes
- `.site-wrapper` - Main wrapper
- `.site-header` - Header
- `.sidebar-navigation` - Sidebar
- `.main-content` - Main content area
- `.content-wrapper` - Content container
- `.site-footer` - Footer

### Post Classes
- `.posts-container` - Grid container
- `.post-card` - Individual post card
- `.post-image` - Post featured image
- `.post-content` - Post text content
- `.post-meta` - Post metadata
- `.post-category` - Category badge
- `.post-excerpt` - Post summary

### Single Post Classes
- `.single-post-wrapper` - Post container
- `.single-post-header` - Post header
- `.single-post-title` - Post title
- `.single-post-body` - Main content
- `.single-featured-image` - Featured image
- `.post-images-gallery` - Image gallery

## Extending the Theme

### Add Child Theme

1. Create `/wp-content/themes/automation-blog-pro-child/`
2. Create `style.css`:

```css
/*
Theme Name: Automation Blog Pro - Child
Template: automation-blog-pro
Version: 1.0.0
*/

@import url('../automation-blog-pro/style.css');

/* Your custom styles */
```

3. Activate in WordPress admin

### Override Theme Files

In child theme, copy and modify:
- `functions.php` - Add child theme functions
- `style.css` - Add custom styles
- `index.php` - Override layout
- `single.php` - Override post page

### Add Custom Post Types

In `functions.php`:

```php
register_post_type( 'portfolio', array(
  'public'       => true,
  'has_archive'  => true,
  'supports'     => array( 'title', 'editor', 'thumbnail' ),
) );

// Add to sidebar
register_nav_menu( 'portfolio', 'Portfolio Menu' );
```

## Performance Optimization

### Optimize Images

1. Use WebP format when possible
2. Set proper image sizes
3. Use srcset for responsive images

Add to `functions.php`:

```php
// Lazy load images
wp_enqueue_script( 'lazyload', 'https://cdn.jsdelivr.net/npm/lazysizes@5/lazysizes.min.js' );

// Optimize image sizes
add_filter( 'wp_calculate_image_srcset_meta', '__return_false' );
```

### Minimize CSS/JS

Combine multiple stylesheets:

```php
// Combine all CSS into one
wp_enqueue_style( 'theme-all', get_stylesheet_uri() );
```

### Enable Caching

Add caching plugin:
- WP Super Cache
- W3 Total Cache
- Autoptimize

## Theme Hooks & Filters

### Available Hooks

```php
// Before header
do_action( 'before_header' );

// Before footer
do_action( 'before_footer' );

// After single post content
do_action( 'after_post_content' );

// Modify sidebar
apply_filters( 'sidebar_content', $content );
```

### Custom Hook Example

In `functions.php`:

```php
// Add custom action in index.php before </main>
add_action( 'after_main_content', function() {
  echo '<p>Custom content here!</p>';
} );
```

## Accessibility

### WCAG 2.1 Compliance

The theme includes:
- Semantic HTML5
- ARIA labels where needed
- Keyboard navigation
- Color contrast standards
- Focus indicators

### Improve Accessibility

Add skip link in header:

```php
<a href="#main-content" class="skip-link">
  <?php esc_html_e( 'Skip to main content', 'automation-blog-pro' ); ?>
</a>
```

Add to CSS:

```css
.skip-link {
  position: absolute;
  top: -40px;
}

.skip-link:focus {
  top: 0;
}
```

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- IE 11 (basic support)

For IE 11 support, add polyfills in `functions.php`.

## Troubleshooting

### Sidebar Not Showing

Check if widget area is registered:
```php
if ( is_active_sidebar( 'primary-sidebar' ) ) {
  dynamic_sidebar( 'primary-sidebar' );
}
```

### Images Not Displaying

1. Check featured image is set
2. Verify image exists in media library
3. Regenerate thumbnails plugin
4. Check file permissions on uploads folder

### Styling Not Applied

1. Clear WordPress cache
2. Hard refresh browser (Ctrl+Shift+R)
3. Check CSS file is enqueued properly
4. Check for plugin CSS conflicts
5. Use browser dev tools to inspect

### Mobile Menu Not Working

1. Check JavaScript is enabled
2. Verify menu is assigned
3. Check menu walker is correct
4. Clear browser cache

---

**Last Updated**: December 2024
**Version**: 1.0.0
