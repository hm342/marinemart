# MarineMart — Local WordPress Setup Guide (Windows 11)

This guide walks you through setting up a local WordPress + WooCommerce + Elementor environment on your Windows 11 machine. Follow these steps in order.

---

## Option 1: LocalWP (Recommended)

LocalWP is built specifically for WordPress and is the easiest path on Windows.

### Step 1: Download and Install LocalWP
1. Go to https://localwp.com/
2. Click "Download for Windows"
3. Run the installer and follow the prompts
4. Launch LocalWP when installation completes

### Step 2: Create a New Site
1. In LocalWP, click the **+** (Create a new site) button
2. Select "Create a new site"
3. Enter site name: `marinemart`
4. Choose "Preferred" setup (this gives you PHP 8.1+, MySQL 8.0+, Nginx/Apache)
5. WordPress admin:
   - Username: `admin` (or your choice)
   - Password: create a strong password — **save this somewhere safe**
   - Email: your email address
6. Click "Add Site"
7. Wait for LocalWP to provision the site (may take 1-2 minutes)

### Step 3: Access Your Local Site
- Site URL: `http://marinemart.local` (LocalWP provides this automatically)
- WordPress admin: `http://marinemart.local/wp-admin/`
- LocalWP will show you the admin username and password — note them down

### Step 4: Enable Local SSL (Optional but Recommended)
1. In LocalWP, click on your `marinemart` site
2. Go to the "SSL" tab
3. Toggle SSL to "On"
4. LocalWP will generate a local SSL certificate
5. Your site is now available at `https://marinemart.local`

---

## Option 2: XAMPP (Fallback if LocalWP doesn't work)

### Step 1: Download and Install XAMPP
1. Go to https://www.apachefriends.org/
2. Download XAMPP for Windows (PHP 8.1+ version)
3. Run the installer
4. During component selection, ensure **Apache**, **MySQL**, and **PHP** are checked
5. Complete the installation

### Step 2: Start Apache and MySQL
1. Open XAMPP Control Panel
2. Click "Start" next to Apache
3. Click "Start" next to MySQL
4. Both should show green (running)

### Step 3: Create a Database
1. Open your browser and go to `http://localhost/phpmyadmin/`
2. Click "New" in the left sidebar
3. Database name: `marinemart`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

### Step 4: Install WordPress
1. Download WordPress from https://wordpress.org/download/
2. Extract the zip file
3. Copy the `wordpress` folder to `C:\xampp\htdocs\marinemart\`
4. Rename `wp-config-sample.php` to `wp-config.php`
5. Edit `wp-config.php` with your database details:
   ```php
   define( 'DB_NAME', 'marinemart' );
   define( 'DB_USER', 'root' );
   define( 'DB_PASSWORD', '' );  // XAMPP MySQL root password is empty by default
   define( 'DB_HOST', 'localhost' );
   define( 'DB_CHARSET', 'utf8mb4' );
   define( 'DB_COLLATE', '' );
   ```
6. Save the file
7. Go to `http://localhost/marinemart/wp-admin/install.php`
8. Complete the WordPress installation form

---

## Step 3: Install Required Plugins (Either Method)

Once WordPress is installed locally, log in to `wp-admin` and install:

### Essential Plugins
1. **Elementor Website Builder** — Plugins > Add New > Search "Elementor" > Install > Activate
2. **WooCommerce** — Plugins > Add New > Search "WooCommerce" > Install > Activate
   - WooCommerce will launch a setup wizard — you can skip most steps and configure later per the plan
3. **Hello Elementor Theme** — Appearance > Themes > Add New > Search "Hello Elementor" > Install > Activate

### Recommended Plugins
4. **All-in-One WP Migration** — For backup and later export to live site
5. **Better Search Replace** — For URL search-and-replace during migration
6. **WP-Optimize** — Database cleanup
7. **Contact Form 7** or **WPForms Lite** — Contact page form

---

## Step 4: Import the Elementor Template Kit

Your template kit files are in: `C:\Users\hm901\Desktop\marinemart/templates/`

### Import Order (Important)
1. **global.json** first — sets colors and typography site-wide
2. **header.json** — site header
3. **footer.json** — site footer
4. Page templates: `home-01.json`, `shop.json`, `about.json`, `contact.json`, `gallery.json`, `news.json`, `faq.json`

### How to Import
1. In WordPress admin, go to **Elementor > Tools > Template Kits > Import Kit**
2. Or go to **Templates > Saved Templates > Import Templates**
3. Upload each JSON file one at a time in the order above
4. After importing, go to each WordPress page and edit with Elementor to apply the template

### Check for Elementor Pro Requirements
Open any JSON file in a text editor and check for `"elementor_pro_required": true`. If Pro is required, you'll need to either:
- Purchase Elementor Pro, or
- Use free alternatives for that template section

---

## Step 5: Configure WooCommerce

1. Go to **WooCommerce > Settings**
2. **General:** Currency = Indian Rupee (INR ₹), Location = India
3. **Products:** Enable stock management, set image sizes
4. **Tax:** Enable GST (consult a tax advisor for rates and HSN/SAC codes)
5. **Shipping:** Add shipping zones (India, International)
6. **Payments:** Enable Cash on Delivery (COD) and Direct Bank Transfer for testing

### Create Product Categories
- Marine Equipment & Supplies
- Ship Spare Parts
- Navigation & Communication
- Safety Equipment
- Engine & Mechanical Parts
- Deck Equipment
- Accessories

---

## Step 6: Create Pages and Menus

### Pages to Create
Home, Shop, About, Contact, Gallery, News, FAQ, Cart, Checkout, My Account

### Assign Templates
- Home page → home-01.json template
- Shop page → shop.json template
- About → about.json, Contact → contact.json, etc.

### Set Front Page
1. Go to **Settings > Reading**
2. "Your homepage displays" → "A static page"
3. Homepage: Home
4. Posts page: News

### Create Menus
**Primary Menu:** Home, Shop (with category dropdown), Gallery, About, FAQ, Contact
**Footer Menu:** Shop, About, Contact, FAQ, My Account, Cart, Checkout

---

## Step 7: Test the Site

### Checklist
- [ ] Homepage loads correctly with hero section
- [ ] Shop page displays products (add test products first)
- [ ] Add to cart works
- [ ] Checkout page loads (COD payment)
- [ ] Contact form submits
- [ ] Mobile responsive (check on phone or browser dev tools)
- [ ] Images load (replace placeholder images with real product photos)
- [ ] All links in header and footer work

---

## Step 8: Backup Before Going Live

1. Use **All-in-One WP Migration** to export your local site
2. Save the export file to `C:\Users\hm901\Desktop\marinemart/exports/`
3. When ready to go live, import this to your Hostinger account

---

## Troubleshooting

| Problem | Solution |
|---|---|
| LocalWP won't start | Check if another app uses port 80 (Skype, IIS, another XAMPP) |
| Can't access `.local` domain | Try `http://localhost:PORT` as shown in LocalWP |
| Database connection error | Verify wp-config.php database credentials |
| Template import fails | Check file size limits; import one JSON at a time |
| WooCommerce shop page blank | Assign shop page in WooCommerce > Settings > Advanced |

---

## Important Notes

- **Do NOT use your live site credentials** for the local WordPress install. Create a new local admin account.
- **Live site credentials:** Keep them only in your personal password manager and use them strictly at future migration time — never store them in project files.
- **Everything here is local only.** No changes are made to your live Hostinger site.
- **When ready to migrate:** Use serialization-safe `wp search-replace` (or All-in-One WP Migration) to update URLs from `http://localhost/marinemart` to your live domain.

---

## Files Created for You

These plan documents are in your outputs folder and can be copied to `C:\Users\hm901\Desktop\marinemart/docs/`:

- `00-FINAL-CONSOLIDATED-PLAN.md` — Complete master plan
- `01-senior-dev-local-setup-plan.md` — Infrastructure details
- `02-frontend-design-plan.md` — Design system (colors, typography, layout)
- `03-wordpress-architecture-plan.md` — WordPress architecture
- `04-woocommerce-store-plan.md` — WooCommerce store setup
- `05-template-kit-adaptation-plan.md` — Template kit import
- `06-critic-review.md` — Quality review and issues

---

**Ready to proceed?** Start with Option 1 (LocalWP) and let me know once you have WordPress running locally, or if you hit any issues during installation.