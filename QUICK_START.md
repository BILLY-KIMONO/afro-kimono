# Afro-Kimono WordPress Theme - Quick Start Guide

## Installation in 5 Minutes

### 1. Upload Theme
```
1. Compress the `afro-kimono-theme` folder to ZIP
2. Go to WordPress Admin → Appearance → Themes
3. Click "Add New" → "Upload Theme"
4. Upload ZIP file → "Install Now" → "Activate"
```

### 2. Install Required Plugins
- WooCommerce (for shop)
- Contact Form 7 (for contact forms - optional)

### 3. Customize Theme
- Go to **Appearance → Customize**
- Find **"Afro-Kimono Options"**
- Update:
  - Homepage Tagline
  - Founder Name (Billy Kimono)
  - WhatsApp Number (+254 758 415 360)
  - Social media handles

### 4. Add Content
- Create homepage content via front-page.php
- Add testimonials (Dashboard → Testimonials)
- Add products (Products → Add New)
- Add gallery items (Dashboard → Gallery)
- Write blog posts

### 5. Launch!
- Set homepage to "Front Page"
- Create main menu
- Test on mobile
- Go live!

---

## Template Files Overview

| File | Purpose |
|------|---------|
| `style.css` | Main theme stylesheet with all styling |
| `functions.php` | Theme setup, post types, customizer options |
| `header.php` | Site header with logo, menu, branding |
| `footer.php` | Site footer with widgets, social links |
| `front-page.php` | Homepage with all sections |
| `page.php` | Generic page template |
| `single.php` | Single post template |
| `archive.php` | Archive/listing pages |
| `404.php` | Error page |
| `index.php` | Main fallback template |

---

## Color Palette

```
Gold:       #D4AF37 (Primary accent)
Maroon:     #800000 (Primary dark)
Deep Green: #2D5016 (Secondary accent)
Cream:      #F5F1E8 (Background/light)
```

---

## Key Features

✅ **WooCommerce Ready** - Full e-commerce with product showcase
✅ **Custom Post Types** - Testimonials and Gallery
✅ **Responsive Design** - Mobile-first approach
✅ **SEO Optimized** - Clean markup, fast loading
✅ **Social Media** - Direct links to all platforms
✅ **Newsletter** - Built-in signup capability
✅ **Easy Customization** - Customizer options included
✅ **Hero Banner** - Eye-catching homepage
✅ **Testimonials Carousel** - Customer reviews slider
✅ **Gallery System** - Showcase collection images

---

## Directory Structure

```
afro-kimono-theme/
├── style.css                    ← Main styles
├── functions.php                ← Theme setup
├── header.php                   ← Header
├── footer.php                   ← Footer
├── front-page.php               ← Homepage
├── page.php                     ← Pages
├── single.php                   ← Posts
├── archive.php                  ← Archives
├── single-gallery_item.php      ← Gallery item
├── archive-gallery_item.php     ← Gallery list
├── 404.php                      ← 404 error
├── index.php                    ← Fallback
├── README.md                    ← Full documentation
├── css/
│   └── woocommerce-custom.css   ← WooCommerce styles
├── js/
│   └── main.js                  ← JavaScript
├── woocommerce/                 ← WooCommerce templates
└── template-parts/              ← Template parts
```

---

## Customization Quick Fixes

### Change Colors
Edit `style.css` - Look for:
```css
:root {
  --primary-gold: #D4AF37;
  --primary-maroon: #800000;
  --primary-green: #2D5016;
  --accent-cream: #F5F1E8;
}
```

### Change Fonts
Add to Appearance → Customize → Additional CSS:
```css
h1, h2, h3, h4, h5, h6 {
  font-family: 'Your Font', serif;
}
```

### Disable Sections
Edit `front-page.php` and comment out sections you don't need.

---

## Navigation Structure

Default fallback menu includes:
- Home
- Shop
- Gallery
- Blog
- Contact

**To customize:**
1. Go to Appearance → Menus
2. Create a new menu
3. Add items
4. Set as "Primary Menu"

---

## Important Notes

⚠️ **Before Going Live:**
1. Enable HTTPS/SSL certificate
2. Set up SMTP for emails
3. Configure WooCommerce shipping & taxes
4. Set payment methods (Stripe, PayPal)
5. Install security plugin (Wordfence, Sucuri)
6. Set up backups (UpdraftPlus)
7. Optimize images
8. Test all functionality

📱 **Mobile Testing:**
- Test hero banner on mobile
- Test menu on small screens
- Check form inputs work
- Verify images load fast

🔍 **SEO Basics:**
- Add meta descriptions to pages
- Use header tags properly
- Optimize images with alt text
- Create XML sitemap
- Submit to Google Search Console

---

## Support Resources

- **WordPress Docs**: https://wordpress.org/support/
- **WooCommerce**: https://docs.woocommerce.com/
- **Theme Development**: https://developer.wordpress.org/themes/
- **Plugin Directory**: https://wordpress.org/plugins/

---

## Contact

**Afro-Kimono**
📞 WhatsApp: +254 758 415 360
📱 Instagram: @Afro‑Kimono
👥 Facebook: /Afro‑Kimono
🎵 TikTok: @Afro‑Kimono

---

**Theme Version**: 1.0.0
**Created**: May 2026
**License**: GPL v2 or later
