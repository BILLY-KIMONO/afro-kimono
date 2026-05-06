# Afro-Kimono WordPress Theme

## Overview

A beautiful, modern WordPress theme designed specifically for the Afro-Kimono brand. This theme celebrates African heritage through handcrafted kimono wear with elegant design and seamless e-commerce integration.

### Theme Features

- ✨ **Elegant Design**: Warm earthy color scheme (Gold, Maroon, Deep Green)
- 🛍️ **WooCommerce Integration**: Full e-commerce functionality for product sales
- 📸 **Gallery Section**: Custom gallery system to showcase collections
- 📝 **Blog Support**: Full-featured blog with post types and categories
- 💌 **Newsletter Integration**: Built-in newsletter signup form
- 📱 **Fully Responsive**: Mobile-friendly design that works on all devices
- 🎨 **Customizer Options**: Easy-to-use theme customizer for branding
- ⚡ **Performance Optimized**: Fast loading times and SEO-friendly
- 🎯 **Custom Post Types**: Testimonials and Gallery custom post types
- 👥 **Social Media Ready**: Direct links to WhatsApp, Instagram, Facebook, TikTok

---

## Installation

### Step 1: Upload Theme

1. Download the theme folder
2. Go to WordPress Admin → Appearance → Themes
3. Click "Add New" → "Upload Theme"
4. Upload the `afro-kimono-theme.zip` file
5. Click "Install Now" and then "Activate"

### Step 2: Required Plugins

Install and activate these plugins for full functionality:

- **WooCommerce** - For the shop/e-commerce features
- **Contact Form 7** - For contact forms (optional, default form included)
- **Elementor** - For page building (optional)
- **Mailchimp for WordPress** - For newsletter integration (optional)

### Step 3: Set Up Theme Options

1. Go to Appearance → Customize
2. Look for "Afro-Kimono Options" section
3. Configure:
   - Homepage Tagline
   - Founder Name
   - WhatsApp Number
   - Instagram Handle
   - Facebook Page
   - TikTok Handle

---

## Content Setup Guide

### 1. Homepage Hero Banner

The homepage hero banner uses:
- Default featured image: `/images/placeholder-about.jpg`
- To customize: Upload your own image (recommended: 1920x1080px)

### 2. Creating Testimonials

1. Go to Dashboard → Testimonials
2. Click "Add New Testimonial"
3. Add the customer quote in the content area
4. In the "Testimonial Details" box:
   - Enter customer name
   - Enter customer location (e.g., "Nairobi", "Lagos")
5. Publish

**Default Testimonials to Add:**
- "Wearing Afro-Kimono makes me feel powerful and connected to my roots." — Amina, Nairobi
- "The colors and patterns tell our African story beautifully." — Thandi, Johannesburg
- "It's more than fashion; it's heritage I can wear." — Mariam, Lagos

### 3. Creating Products (WooCommerce)

1. Go to Products → Add New
2. Add product details:
   - Product name
   - Product description
   - Price
   - Product image
   - Stock quantity
3. Set product category and tags
4. Publish

**Sample Product Categories to Create:**
- Kimonos
- Accessories
- Limited Edition
- Collections

### 4. Creating Gallery Items

1. Go to Dashboard → Gallery
2. Click "Add New Gallery Item"
3. Add the image title
4. Upload a high-quality image of the product/collection
5. Optionally add description
6. Assign to Gallery Category
7. Publish

**Gallery Image Recommendations:**
- Show women wearing kimonos in cultural settings
- Include market, festival, urban street scenes
- Professional photography (1200x1200px minimum)

### 5. Writing Blog Posts

1. Go to Posts → Add New
2. Create engaging content about:
   - African heritage and culture
   - Fashion tips for wearing kimonos
   - Brand stories
   - Customer features
3. Add featured image
4. Publish

### 6. Setting Up Contact Page

1. Create a new page called "Contact"
2. Add this shortcode if using Contact Form 7:
   ```
   [contact-form-7]
   ```
   (Adjust form ID based on your CF7 form)
3. Add your contact information

### 7. Newsletter Integration

#### Option A: Mailchimp (Recommended)

1. Install "Mailchimp for WordPress" plugin
2. Get your Mailchimp API key from Mailchimp dashboard
3. Add the API key in plugin settings
4. Create a list for Afro-Kimono subscribers
5. The newsletter form will automatically integrate

#### Option B: Manual Email Collection

The newsletter form collects emails. You'll need to:
- Set up email integration manually
- Use a service like Zapier to forward emails to your email service

---

## SEO Setup

### Keywords to Target

- African kimono fashion
- Handcrafted African wear
- Afro heritage clothing
- Best kimono in Africa
- African fashion brands
- Sustainable African fashion
- Cultural fashion wear

### SEO Best Practices

1. **Page Titles**: Keep under 60 characters
2. **Meta Descriptions**: 150-160 characters
3. **Headers**: Use H1 for page title, H2/H3 for sections
4. **Images**: Add alt text to all images
5. **Keywords**: Use 1-2 keywords per page naturally

### Install Yoast SEO (Recommended)

1. Install "Yoast SEO" plugin
2. Configure basic settings
3. Set focus keyword for each page
4. Follow readability suggestions

---

## Customization

### Changing Colors

The theme uses CSS variables. To change colors:

1. Go to Appearance → Customize → Additional CSS
2. Add CSS to override colors:

```css
:root {
  --primary-gold: #your-color;
  --primary-maroon: #your-color;
  --primary-green: #your-color;
  --accent-cream: #your-color;
}
```

### Changing Fonts

1. Go to Appearance → Customize → Typography
2. Or add custom CSS for specific elements

### Adding Social Media Links

1. Go to Appearance → Customize → Afro-Kimono Options
2. Update social media handles for:
   - WhatsApp
   - Instagram
   - Facebook
   - TikTok

---

## Sidebar & Widgets

### Available Widget Areas

1. **Primary Sidebar**: For pages and posts
2. **Footer Widget 1, 2, 3**: For footer content

### To Add Widgets

1. Go to Appearance → Widgets
2. Select a widget area
3. Add widgets like:
   - Recent Posts
   - Categories
   - Product Search
   - Custom Text

---

## Footer Customization

The footer automatically displays:
- About section
- Quick links
- Contact information
- Social media links

**To modify footer content:**

1. Go to Appearance → Widgets
2. Add content to "Footer Widget 1", "Footer Widget 2", "Footer Widget 3"

---

## Mobile Responsiveness

The theme is fully responsive and tested on:
- iPhone (320px+)
- iPad (768px+)
- Desktop (1200px+)

**Test on your device:**
1. Open site on mobile
2. Check all menus work
3. Verify images display correctly
4. Test touch interactions

---

## Performance Tips

1. **Optimize Images**: Use WEBP format when possible
2. **Caching**: Install "WP Super Cache" plugin
3. **CDN**: Use Cloudflare for fast image delivery
4. **Lazy Loading**: Enabled by default for images
5. **Minify CSS/JS**: Consider "Autoptimize" plugin

---

## Troubleshooting

### Hero Banner Not Showing

- Check if featured image exists
- Upload a featured image to the homepage

### Products Not Showing

- Ensure WooCommerce is installed and activated
- Check product visibility settings
- Verify product is published

### Newsletter Form Not Working

- For Mailchimp: Verify API key is correctly entered
- For manual: Create a custom integration

### Gallery Not Displaying

- Create at least one "Gallery Item" post
- Ensure it has a featured image
- Publish and refresh homepage

---

## Support & Resources

### WordPress Documentation
- https://wordpress.org/support/
- https://developer.wordpress.org/

### WooCommerce Documentation
- https://docs.woocommerce.com/

### Theme Development
- https://developer.wordpress.org/themes/

---

## File Structure

```
afro-kimono-theme/
├── style.css                 # Main stylesheet
├── functions.php             # Theme functions
├── header.php                # Header template
├── footer.php                # Footer template
├── index.php                 # Main template
├── front-page.php            # Homepage template
├── page.php                  # Page template
├── single.php                # Single post template
├── archive.php               # Archive template
├── single-gallery_item.php   # Single gallery template
├── archive-gallery_item.php  # Gallery archive template
├── 404.php                   # 404 error page
├── css/
│   └── woocommerce-custom.css # WooCommerce styling
├── js/
│   └── main.js               # Theme JavaScript
├── woocommerce/
│   └── README.md             # WooCommerce customization guide
└── template-parts/           # Template parts directory
```

---

## Version Information

- **Theme Version**: 1.0.0
- **WordPress Requirement**: 5.0+
- **PHP Requirement**: 7.4+
- **License**: GPL v2 or later

---

## Credits

Designed and developed for Afro-Kimono by Billy Kimono.

Celebrating Africa's vibrant culture through handcrafted kimono wear.

**Website**: https://afro-kimono.com
**WhatsApp**: +254 758 415 360
**Social Media**: @Afro‑Kimono

---

**Happy crafting! 🎨✨**
