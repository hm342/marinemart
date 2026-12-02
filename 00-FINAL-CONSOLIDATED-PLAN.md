# MarineMart — Master Multi-Agent Local Build Plan (XAMPP + WordPress 7.1.5 + WooCommerce + Elementor)

**Project:** Marine / Ship Spare Parts, Automation & Plate Heat Exchanger (PHE) E-Commerce Store (Local Development Only)
**Reference Site:** `https://www.phemarineindia.com/` (categories, product structure & industrial B2B/B2C positioning)
**Live Site:** Hostinger site **strictly untouched** during local build. Credentials are **never** stored in project files, Git, or agent memory.
**Template Kit:** `Chakta` Elementor Template Kit (`c:\Users\hm901\Desktop\marinemart\templates\`, `manifest.json`, `screenshots/`)
**Local Runtime:** Windows XAMPP (`C:\xampp\htdocs\marinemart` from `C:\xampp\htdocs\wordpress-7.1.5.zip`, PHP `8.5.12`, MySQL database `marinemart`)
**Date:** 2026-12-01

---

## Multi-Agent Team & Separate Memories

Seven independent subagent roles planned and cross-audited this build:

| Role | Responsibility | Plan Document |
|---|---|---|
| **Senior Software Developer** | XAMPP runtime, `php.ini`, WP-CLI, `wp-config.php`, backups, migration | [01-senior-dev-local-setup-plan.md](01-senior-dev-local-setup-plan.md) |
| **Frontend Designer** | Maritime Industrial design tokens, WCAG AA contrast, page/card UX | [02-frontend-design-plan.md](02-frontend-design-plan.md) |
| **WordPress Developer** | Hello Elementor, 5-plugin stack from `manifest.json`, pages, nav, mail | [03-wordpress-architecture-plan.md](03-wordpress-architecture-plan.md) |
| **WooCommerce Expert** | 7-parent / 26-sub taxonomy, attributes, `_mpn`/`_hsn_code`, hybrid B2C/RFQ, GST | [04-woocommerce-store-plan.md](04-woocommerce-store-plan.md) |
| **Template Specialist** | Chakta kit audit, strict import order, auto-to-marine & kit bug fixes | [05-template-kit-adaptation-plan.md](05-template-kit-adaptation-plan.md) |
| **Critic / Quality Reviewer** | Cross-team contradiction audit, PHP 8.5 risks, security & UX gaps | [06-critic-review.md](06-critic-review.md) |
| **Developer Team Lead** | Phase 0–7 XAMPP execution runbook & verification gates | Consolidated in Section 6 below |

---

## 1. Local XAMPP Infrastructure (Senior Software Developer)

- **Site Root & URL:** `C:\xampp\htdocs\marinemart` served at **`http://localhost/marinemart`** (`http://marinemart.local` kept as optional VirtualHost contingency only). WordPress `7.1.5` is already extracted; MySQL database `marinemart` already exists.
- **Required `C:\xampp\php\php.ini` Fixes (Before Phase 1):**
  - Uncomment extensions: `extension=gd`, `extension=intl`, `extension=sodium`, `extension=zip`
  - Error safety: `display_errors = Off`, `display_startup_errors = Off`, `log_errors = On`, `error_reporting = E_ALL & ~E_DEPRECATED` (so PHP 8.5 notices never break Elementor/WooCommerce JSON AJAX)
  - Limits & cache: `memory_limit = 512M`, `max_execution_time = 300`, `upload_max_filesize = 64M`, `post_max_size = 64M`, `max_input_vars = 5000`, `date.timezone = "Asia/Kolkata"`, `opcache.enable = 1`, `opcache.revalidate_freq = 0`
  - Verify `curl.cainfo` / `openssl.cafile` works over HTTPS for WP-CLI & plugin installs.
- **`wp-config.php` Standards:** `DB_HOST = '127.0.0.1'`, `$table_prefix = 'mm_'`, `WP_ENVIRONMENT_TYPE = 'local'`, `WP_DEBUG = true`, `WP_DEBUG_LOG = true`, `WP_DEBUG_DISPLAY = false`, `DISALLOW_FILE_EDIT = true`, `WP_MEMORY_LIMIT = '256M'`, `WP_MAX_MEMORY_LIMIT = '512M'`. Custom code (`hello-elementor-child` + `mu-plugins/marinemart-b2b.php`) should be written **PHP 8.2+ compatible** for Hostinger live parity.
- **Backups:** Paired MySQL dump + `wp-content` zip in `backups/` at **T0** (post-baseline), **T1** (post-kit), **T2** (pre-CSV), and **T3** (pre-migration freeze).

---

## 2. Design System: "Maritime Industrial" (Frontend Designer)

Calibrated for Alang/Bhavnagar marine procurement credibility and WCAG AA contrast (`>= 4.5:1`), mapped directly to `templates/global.json`:

| Role | Token Name | Hex | Usage |
|---|---|---|---|
| `primary` | **Deep Hull Navy** | `#0B1F3A` | Top bar, dark footer, headings, nav links, button hover |
| `secondary` | **Signal Buoy** | `#D14320` | Primary CTAs (`4.63:1` AA on `#FFFFFF`), active states, urgent tags |
| `text` | **Slate Ink** | `#475569` | Body copy, descriptions, spec table values (`7.57:1` AA) |
| `accent` | **Steel Mist** | `#F2F5F8` | Card image frames, alternating spec rows, offcanvas drawer |
| Custom | **Pure White** | `#FFFFFF` | Header bar, page background, primary CTA text |
| Custom | **Ocean Cobalt** | `#1B4D7E` | OEM brand strip, secondary links, focus rings (`2px solid`) |
| Custom | **Deck Hairline** | `#DCE3EA` | `1px` borders on cards, search input, tables |
| Custom | **Harbor Silver** | `#B8C4D0` | Muted text on `#0B1F3A` dark backgrounds |
| Custom | **Tested Green** | `#15803D` | `In Stock` / `Hydro-Tested` badges |

- **Typography:** Unified on **2 fonts only** — `Poppins` (headings/UI/buttons) and `Rubik` (body `15px`, prices, SKUs, spec tables with `font-variant-numeric: tabular-nums`). Drop `Roboto Slab` and `DM Sans`.
- **Geometry:** `container_width: 1200px`, `button_border_radius: 6px`, `card_border_radius: 8px`, `18px` line icons. Replace all Chakta auto-parts/car photos with marine & PHE visuals.

---

## 3. WordPress Architecture (WordPress Developer)

- **Theme:** `Hello Elementor` (latest WP.org) + lightweight `hello-elementor-child` CSS / `mu-plugins/marinemart-b2b.php` for WooCommerce hooks and single-post styling.
- **Exact 5 Core Plugins (from `manifest.json`, latest WP.org versions):**
  1. `WooCommerce`
  2. `Elementor` (Free — `"elementor_pro_required": false` across all 16 templates)
  3. `Themesflat Addons For Elementor`
  4. `ElementsKit Lite` (provides Header & Footer Builder without Elementor Pro + offcanvas)
  5. `MetForm`
- **Explicitly Excluded for MVP:** Elementor Pro, Envato Elements (retired), Essential Addons, Contact Form 7, WPForms, ShopEngine, YITH plugins.
- **Temporary Importer:** `Template Kit Import` (activated only during Phase 4 kit import, then deactivated and deleted).
- **Navigation & Pages:**
  - **Top Header Nav:** `Home` (`/`) | `About Us` (`/about-us/`) | `Our Products` (`/shop/`) | `Contact Us` (`/contact-us/`) + Search (`_sku`/`_mpn`-aware) + Mini-Cart.
  - **Offcanvas & Footer Links:** `Gallery` (`/gallery/`), `FAQ` (`/faq/`), `News` (`/news/`), `Cart` (`/cart/`), `Checkout` (`/checkout/`), `My Account` (`/my-account/`), Legal pages (`Privacy Policy`, `Terms & Conditions`, `Shipping & Returns`).
- **Settings:** Permalinks `/%postname%/`; Reading static homepage = `Home`, **Posts page = unassigned** (so `/news/` renders `news.json` Elementor layout); `blog_public = 0` locally (`Discourage search engines`).
- **Local Email:** `WP Mail Logging` plugin (or Mailpit on `127.0.0.1:1025`).

---

## 4. WooCommerce Marine & PHE Store (WooCommerce Expert)

- **Clean 2-Level Taxonomy (7 Parents / 26 Sub-categories)** consolidating `phemarineindia.com`'s ~40 flat categories:
  1. **Marine Automation & Instrumentation** (`pressure-temperature-switches`, `pressure-level-transmitters`, `speed-limit-switches`, `signal-amplifiers`, `alarm-monitoring-panels`, `boiler-burner-controllers`)
  2. **Hydraulic & Pneumatic Valves** (`solenoid-valves`, `hydraulic-directional-valves`, `pneumatic-actuators`, `shuttle-check-relief-valves`, `valve-coils-kits`)
  3. **Pumps & Motors** (`hydraulic-pumps-motors`, `centrifugal-gear-pumps`, `marine-electric-motors`, `pump-spares-seals`)
  4. **Heat Exchangers & Fresh Water Systems** (`plate-heat-exchangers`, `phe-plates-gaskets`, `fresh-water-generators`, `oil-coolers`)
  5. **Marine Engines & Power Generation** (`marine-engines`, `marine-diesel-generators`, `engine-spares`, `turbochargers-fuel-systems`)
  6. **Marine Electrical & Electronics** (`control-pcbs`, `relay-boxes-boards`, `voltage-regulators-avr`, `power-supplies-chargers`)
  7. **Marine Metals & Industrial Surplus** (`titanium-scrap`, `non-ferrous-surplus`)
- **8 Global Filterable Attributes:** `pa_oem_brand`, `pa_condition`, `pa_vessel_application`, `pa_voltage`, `pa_pressure_range`, `pa_port_connection`, `pa_signal_output`, `pa_material`.
- **Custom Product Metas:** `_mpn`, `_hsn_code`, `_class_approval`, `_inquiry_mode` (`standard` | `hybrid` | `quote_only`).
- **Hybrid B2C + B2B Flow:**
  - `standard` / `hybrid`: WooCommerce Add-to-Cart + pre-filled **WhatsApp / Bulk RFQ** CTA.
  - `quote_only`: Hides Add-to-Cart, shows `"Price on Request"` + **Request Quote** (auto-fills Product, SKU, MPN in MetForm) + **WhatsApp Inquiry**.
  - **Search Upgrade (`marinemart-b2b.php`):** Extend WP/Woo search to match `_sku`, `_mpn`, and `pa_oem_brand`.
- **India Localization & GST:** Currency `INR ₹`, store base **Gujarat (`IN:GJ`)**, prices entered & shown excl. tax with dynamic WooCommerce tax suffix, tax classes (`Standard 18%`, `GST 12%`, `GST 28%`, `Zero Rated / Export`) — `9% CGST + 9% SGST` for Gujarat, `18% IGST` interstate. Checkout B2B fields (`Company`, validated `GSTIN`, `Vessel/IMO`, `PO Ref`) saved to order meta and printed on Admin & Emails.
- **Shipping & Payments:** Shipping classes `standard-parcel`, `medium-machinery`, `fragile-instrument`, `heavy-freight` (PHP filter removes Free Shipping whenever `heavy-freight` is in cart). Local payments: `COD` + `BACS` (Razorpay/International added only at live launch).

---

## 5. Template Kit Adaptation (`Chakta` → `MarineMart`)

- **Strict Import Order:** `global.json` → Embedded Forms/Sections (`chaka-form-faq`, `chaka-form-newsleters-home-02`, `chaka-tab-testimonials-box-01`, `chaka-tab-gallery-box-all`) → `header.json` & `footer.json` (via ElementsKit Header/Footer Builder) → Seed WooCommerce products & blog posts → Pages (`home-01.json` primary + 4-col `elementskit-icon-box` trust strip from `home-02.json`, `shop.json`, `about.json`, `contact.json`, `faq.json`, `gallery.json`, `news.json`).
- **Mandatory Kit Bug Fixes:**
  - Re-bind broken MetForm & Header Offcanvas IDs after import.
  - Replace hardcoded `#FF4545`, `#4BC871`, `#FBB71C` widget colors with `#D14320`, `#15803D`, `#1B4D7E`.
  - Remove `news.json`'s `"a-c-heater-control"` category filter; style `single-post` typography in child CSS.
  - Replace all `themesflat.co` external image URLs, automotive copy, and web-design placeholder FAQ/About text; verify zero `themesflat.co` URLs remain in `_elementor_data`.
  - **WooCommerce Template Bridge (No ShopEngine for MVP):** Use native WooCommerce Archive, Single Product, Cart (`[woocommerce_cart]`), Checkout (`[woocommerce_checkout]`), and My Account templates styled with `hello-elementor-child` CSS + `marinemart-b2b.php` hooks (also ensuring `tf-mini-cart` cart fragments sync cleanly).

---

## 6. Phased Execution Runbook & Verification Gates

1. **Phase 0 — XAMPP Hardening & WP-CLI:** Fix `php.ini` (`gd`, `intl`, `sodium`, `zip`, `display_errors=Off`, `max_input_vars=5000`, OPcache, `curl.cainfo`), restart Apache, install `wp-cli`, verify `marinemart` DB & `http://localhost/`.
2. **Phase 1 — WP 7.1.5 Install:** Create `wp-config.php`, run `wp core install` at `http://localhost/marinemart`, set permalinks `/%postname%/`, `blog_public=0`, install `wp-mail-logging`.
3. **Phase 2 — Theme & 5 Plugins + T0 Backup:** Activate `hello-elementor`, install & activate the 5 plugins **one-by-one** while tailing `debug.log` (confirm PHP 8.5.12 compatibility), capture **Backup T0**.
4. **Phase 3 — Maritime Industrial Design Tokens:** Import `global.json`, apply `#0B1F3A` / `#D14320` / `#475569` / `#F2F5F8` + Poppins/Rubik + `6px` buttons + `1200px` container.
5. **Phase 4 — Kit Import, Bug Fixes & Assets + T1 Backup:** Import kit in strict order, fix MetForm/Offcanvas/hex/news-slug/copy bugs, swap automotive images, delete `template-kit-import`, capture **Backup T1**.
6. **Phase 5 — WooCommerce Store, `marinemart-b2b.php`, Native Templates + T2 Backup:** Configure India/Gujarat GST, shipping classes + `heavy-freight` filter, 7/26 taxonomy, 8 attributes, `_mpn`/`_hsn_code`/`_class_approval`/`_inquiry_mode`, `_sku`/`_mpn` search, B2B checkout fields, Cart/Checkout shortcode check for `tf-mini-cart`, capture **Backup T2**.
7. **Phase 6 — CSV Catalog Import & Hybrid RFQ/WhatsApp:** Dry-run 5 SKUs then full catalog import, verify `standard | hybrid | quote_only` rendering & spec tables.
8. **Phase 7 — E2E QA & T3 Backup:** Test B2C checkout (CGST+SGST, IGST, `heavy-freight`, COD/BACS), RFQ/WhatsApp, MetForm mail logs, 375px/768px/1440px responsive views, zero `debug.log` errors, capture **Backup T3**.

---

## 7. Open Confirmations Before Starting Phase 0

1. **WhatsApp & Business Contact Details:** Confirm WhatsApp inquiry number (`+91...`), Bhavnagar/Alang address, and business email for Footer/Contact/RFQ.
2. **Product Photos & CSV:** Do you already have a product CSV/Excel sheet and hardware photos, or should we seed 10–15 sample `phemarineindia.com`-style products with placeholder tags (`[Sample Hardware Image]`) first?
3. **Local Admin Username/Email:** Confirm local WordPress admin login preference (separate from live Hostinger credentials).
