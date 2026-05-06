# Afro-Kimono WordPress Theme - Setup Instructions

## Pre-Installation Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- WooCommerce plugin
- Active internet connection for fonts and icons

---

## Step-by-Step Installation

### Phase 1: Theme Installation (5 minutes)

1. **Prepare the theme folder**
   ```
   1. Ensure the theme folder is named: afro-kimono-theme
   2. Compress to: afro-kimono-theme.zip
   ```

2. **Upload via WordPress Admin**
   ```
   Dashboard → Appearance → Themes → Add New → Upload Theme
   ```

3. **Activate the theme**
   ```
   Click "Install Now" → "Activate"
   ```

4. **Verify installation**
   ```
   Check Appearance → Themes
   You should see "Afro-Kimono" as active theme
   ```

---

### Phase 2: Plugin Installation (10 minutes)

**Required:**
1. **WooCommerce**
   - Dashboard → Plugins → Add New
   - Search "WooCommerce"
   - Install → Activate
   - Run setup wizard

2. **Optional but Recommended:**
   - Contact Form 7 (for contact forms)
   - Yoast SEO (for SEO optimization)
   - Mailchimp for WordPress (for newsletter)
   - WP Super Cache (for performance)

---

### Phase 3: Theme Configuration (15 minutes)

1. **Access Customizer**
   ```
   Appearance → Customize
   ```

2. **Update Site Identity**
   - Site Title: "Afro‑Kimono"
   - Tagline: "Handcrafted African Wear Rooted in Heritage and Color."
   - Upload Logo (recommended size: 200x50px)

3. **Configure Theme Options**
   - Look for "Afro-Kimono Options" section
   - Fill in all fields:
     - Homepage Tagline
     - Founder Name: Billy Kimono
     - WhatsApp: +254 758 415 360
     - Instagram: Afro‑Kimono
     - Facebook: Afro‑Kimono
     - TikTok: Afro‑Kimono

4. **Publish Changes**
   - Click "Publish" button

---

### Phase 4: Create Essential Pages (20 minutes)

Create these pages as drafts first, then customize:

1. **Homepage (Front Page)**
   - Pages → Add New
   - Title: "Home" (or leave blank)
   - This auto-displays via front-page.php

2. **Shop**
   - Pages → Add New
   - Title: "Shop"
   - Note: WooCommerce handles this

3. **Gallery**
   - Pages → Add New
   - Title: "Gallery"
   - Add shortcode: `[gallery]`

4. **Blog**
   - Pages → Add New
   - Title: "Blog"
   - Add description if desired

5. **Contact**
   - Pages → Add New
   - Title: "Contact"
   - Add contact form

6. **About**
   - Pages → Add New
   - Title: "About"
   - Add company story

---

### Phase 5: Create Navigation Menu (10 minutes)

1. **Create Main Menu**
   ```
   Appearance → Menus → Create New Menu
   Menu Name: "Main Menu"
   ```

2. **Add Menu Items**
   - Home (Link to: /)
   - Shop (Link to: /shop)
   - Gallery (Link to: /gallery)
   - Blog (Link to: /blog)
   - Contact (Link to: /contact)

3. **Set Menu Location**
   - Check "Display location" → Primary Menu
   - Click Save Menu

4. **Test Menu**
   - Visit homepage
   - Verify menu displays correctly

---

### Phase 6: Add Testimonials (10 minutes)

1. **Add First Testimonial**
   ```
   Dashboard → Testimonials → Add New
   ```

2. **Fill in Details**
   - Content: "Wearing Afro‑Kimono makes me feel powerful and connected to my roots."
   - Testimonial Details Box:
     - Author Name: Amina
     - Location: Nairobi
   - Publish

3. **Repeat for Others**
   - Thandi, Johannesburg: "The colors and patterns tell our African story beautifully."
   - Mariam, Lagos: "It's more than fashion; it's heritage I can wear."

---

### Phase 7: Set Up WooCommerce (15 minutes)

1. **Complete WooCommerce Setup**
   ```
   WooCommerce → Settings
   ```

2. **Configure:**
   - General
   - Products
   - Tax
   - Shipping
   - Payments

3. **Create Product Categories**
   ```
   Products → Categories → Add New
   ```
   - Kimonos
   - Accessories
   - Limited Edition
   - Collections

---

### Phase 8: Add Products (30+ minutes)

1. **Add First Product**
   ```
   Products → Add New
   ```

2. **Fill in Product Details**
   - Product name
   - Product description (detailed)
   - Set price
   - Upload product image (500x500px minimum)
   - Set category
   - Set stock quantity

3. **Add More Products**
   - Repeat for all items in inventory
   - Include variations if needed (sizes, colors)

---

### Phase 9: Add Gallery Items (20+ minutes)

1. **Add Gallery Images**
   ```
   Dashboard → Gallery → Add New
   ```

2. **For Each Image**
   - Title: Descriptive name
   - Upload featured image (1200x1200px minimum)
   - Add description (optional)
   - Set category
   - Publish

3. **Recommended: Add 10-15 Images**

---

### Phase 10: Create Blog Posts (30+ minutes)

1. **Add First Blog Post**
   ```
   Posts → Add New
   ```

2. **Write Post**
   - Title: "Welcome to Afro-Kimono"
   - Content: Engaging introduction
   - Featured image
   - Category: General
   - Publish

3. **Add More Posts**
   - "The Story Behind Our Heritage Collection"
   - "How to Style Your Afro-Kimono"
   - "African Textile Traditions"
   - "Spotlight: Billy Kimono - Our Founder"

---

### Phase 11: Set Homepage Display (5 minutes)

1. **Configure Homepage**
   ```
   Settings → Reading
   ```

2. **Set:**
   - Homepage displays: A static page
   - Homepage: Select front-page (or create blank "Home")

3. **Save Changes**

---

### Phase 12: Newsletter Setup (10 minutes)

#### Option A: Mailchimp Integration

1. **Install Mailchimp Plugin**
   - Plugins → Add New
   - Search "Mailchimp for WordPress"
   - Install → Activate

2. **Connect Mailchimp**
   - Get API key from Mailchimp account
   - Enter in plugin settings
   - Create/select email list

3. **Test Newsletter Form**
   - Go to homepage
   - Test newsletter signup

#### Option B: Contact Form 7

1. **Create Contact Form**
   ```
   Contact → Add New
   ```

2. **Add Email Field**
   - Configure form
   - Set mail recipients
   - Save

---

### Phase 13: SEO Configuration (15 minutes)

1. **Install Yoast SEO**
   - Plugins → Add New → Search "Yoast SEO"
   - Install → Activate

2. **Configure Yoast**
   - Go through setup wizard
   - Set focus keywords per page
   - Optimize meta descriptions

3. **Keywords to Use**
   - African kimono fashion
   - Handcrafted African wear
   - Afro heritage clothing
   - Best kimono in Africa

---

### Phase 14: Performance Optimization (10 minutes)

1. **Install Cache Plugin**
   - Install "WP Super Cache"
   - Enable caching

2. **Optimize Images**
   - Compress images before uploading
   - Use WebP format when possible
   - Add descriptive alt text

3. **Enable GZIP**
   - Ask your hosting provider to enable GZIP

---

### Phase 15: Security & Backup (10 minutes)

1. **Install Security Plugin**
   - Plugins → Add New → "Wordfence"
   - Install → Activate → Configure

2. **Set Up Backups**
   - Plugins → Add New → "UpdraftPlus"
   - Install → Configure backup schedule

3. **Enable HTTPS**
   - Request SSL certificate from host
   - Configure in WordPress

---

### Phase 16: Final Testing (20 minutes)

**Test on Desktop:**
- [ ] All pages load correctly
- [ ] Menu works properly
- [ ] Products display correctly
- [ ] Contact form submits
- [ ] Newsletter signup works
- [ ] Social links work
- [ ] Images load fast

**Test on Mobile:**
- [ ] Menu toggle works
- [ ] Text is readable
- [ ] Images scale properly
- [ ] Forms are usable
- [ ] Testimonials display

**Test E-Commerce:**
- [ ] Add product to cart
- [ ] View cart
- [ ] Test checkout process
- [ ] Verify payment method
- [ ] Check confirmation email

---

## Troubleshooting Common Issues

### Hero Banner Not Showing
```
Solution: Set featured image for homepage
Dashboard → Pages → Home → Featured Image
```

### Menu Not Displaying
```
Solution: Assign menu to Primary Location
Appearance → Menus → Select menu → Display location
```

### Products Not Showing in Shop
```
Solution: 
1. Verify WooCommerce is activated
2. Check product visibility settings
3. Refresh product pages
```

### Images Look Blurry
```
Solution: Upload larger images (1200x1200px minimum)
Compress images before uploading
```

### Slow Loading
```
Solution:
1. Enable caching (WP Super Cache)
2. Compress images
3. Optimize database
4. Enable GZIP
```

### Contact Form Not Working
```
Solution:
1. Install Contact Form 7
2. Create a form
3. Add shortcode to Contact page
4. Verify email configuration
```

---

## Maintenance Checklist

**Weekly:**
- [ ] Check for new comments
- [ ] Review contact form submissions
- [ ] Monitor orders (if applicable)

**Monthly:**
- [ ] Check for plugin updates
- [ ] Review WordPress security
- [ ] Analyze traffic in Google Analytics
- [ ] Create content backup

**Quarterly:**
- [ ] Review site performance
- [ ] Update product inventory
- [ ] Post new blog content
- [ ] Engage with social media

---

## Important Files Explained

| File | Purpose |
|------|---------|
| **style.css** | All visual styling and layout |
| **functions.php** | Theme functionality and setup |
| **front-page.php** | Homepage layout |
| **header.php** | Site header with menu |
| **footer.php** | Site footer |
| **README.md** | Full documentation |

---

## Next Steps After Setup

1. ✅ Set up Google Analytics
2. ✅ Submit sitemap to Google Search Console
3. ✅ Set up social media sharing
4. ✅ Create email marketing list
5. ✅ Plan content calendar
6. ✅ Start content marketing
7. ✅ Engage with customers

---

## Support Contacts

- **WordPress Help**: https://wordpress.org/support/
- **WooCommerce Docs**: https://docs.woocommerce.com/
- **Theme Issues**: Check README.md

---

**Installation Complete!**
🎉 Your Afro-Kimono WordPress site is ready to go!
