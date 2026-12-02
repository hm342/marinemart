# MarineMart — Pre-Flight Checklist (XAMPP Local Build)

Complete each gate sequentially when executing [00-FINAL-CONSOLIDATED-PLAN.md](00-FINAL-CONSOLIDATED-PLAN.md).

## Phase 0: XAMPP Environment & Repo Hygiene
- [ ] `C:\xampp\php\php.ini` backed up (`php.ini.bak`)
- [ ] Extensions enabled: `gd`, `intl`, `sodium`, `zip`
- [ ] `display_errors = Off`, `display_startup_errors = Off`, `log_errors = On`, `error_reporting = E_ALL & ~E_DEPRECATED`
- [ ] `max_execution_time = 300`, `upload_max_filesize = 64M`, `post_max_size = 64M`, `max_input_vars = 5000`, `date.timezone = "Asia/Kolkata"`, `opcache.enable = 1`, `opcache.revalidate_freq = 0`
- [ ] Apache restarted and `curl.cainfo` HTTPS verified
- [ ] `wp-cli.phar` + `wp.bat` installed in `C:\xampp\php`
- [ ] MySQL database `marinemart` verified

## Phase 1: WordPress 7.1.5 Install
- [ ] `wp-config.php` created (`DB_HOST=127.0.0.1`, `$table_prefix=mm_`, `WP_DEBUG_LOG=true`, `WP_DEBUG_DISPLAY=false`, `DISALLOW_FILE_EDIT=true`)
- [ ] WordPress 7.1.5 installed at `http://localhost/marinemart` (local admin only, never live credentials)
- [ ] Permalinks set to `/%postname%/`; `blog_public = 0` (discourage search engines locally)
- [ ] `WP Mail Logging` (or Mailpit `127.0.0.1:1025`) active

## Phase 2: Theme & 5-Plugin Stack + Backup T0
- [ ] `Hello Elementor` theme installed and activated
- [ ] Plugins installed & activated **one-by-one** with `debug.log` tailed: `woocommerce`, `elementor`, `themesflat-addons-for-elementor`, `elementskit-lite`, `metform`
- [ ] Zero PHP 8.5.12 fatal errors in `wp-content/debug.log`
- [ ] Backup **T0** saved to `backups/`

## Phase 3: Maritime Industrial Design Tokens
- [ ] `templates/global.json` imported via Site Settings
- [ ] Colors set: `#0B1F3A` Deep Hull Navy, `#D14320` Signal Buoy, `#475569` Slate Ink, `#F2F5F8` Steel Mist, `#1B4D7E` Ocean Cobalt, `#DCE3EA` Deck Hairline, `#B8C4D0` Harbor Silver, `#15803D` Tested Green
- [ ] Fonts unified on `Poppins` + `Rubik` (`tabular-nums`); `container_width = 1200px`; button radius `6px`

## Phase 4: Chakta Kit Import, Bug Fixes & Assets + Backup T1
- [ ] Strict order: embedded MetForm/section templates → `header.json` & `footer.json` (ElementsKit Header/Footer Builder) → seed products/posts → Pages (`home-01.json` + trust strip, `shop.json`, `about.json`, `contact.json`, `faq.json`, `gallery.json`, `news.json`)
- [ ] Reading: Static Front Page = `Home`; `Posts page` = **unassigned**
- [ ] Top nav: `Home | About Us | Our Products (/shop/) | Contact Us` + Search + Mini-Cart
- [ ] Re-bound MetForm & Offcanvas IDs; replaced `#FF4545`/`#4BC871`/`#FBB71C` hex overrides; removed `"a-c-heater-control"` filter from `news.json`
- [ ] Zero `themesflat.co` image URLs or auto-parts demo copy remaining; `template-kit-import` deleted
- [ ] Backup **T1** saved to `backups/`

## Phase 5: WooCommerce Store, Hooks & Native Templates + Backup T2
- [ ] Store address India / Gujarat (`IN:GJ`), currency `INR ₹`, excl. GST display + dynamic tax suffix
- [ ] Tax classes configured (`9% CGST + 9% SGST` Gujarat, `18% IGST` interstate, multi-slab ready)
- [ ] Shipping classes created (`standard-parcel`, `medium-machinery`, `fragile-instrument`, `heavy-freight`) + `heavy-freight` Free Shipping exclusion active
- [ ] 7 Parent / 26 Sub-categories + 8 global attributes created
- [ ] `marinemart-b2b.php` active: `_mpn`, `_hsn_code`, `_class_approval`, `_inquiry_mode` (`standard | hybrid | quote_only`), `_sku`/`_mpn` search, B2B checkout fields (`Company`, `GSTIN`, `Vessel/IMO`, `PO`)
- [ ] Native WooCommerce Archive/Single Product/Cart/Checkout styled in `hello-elementor-child` CSS & verified with `tf-mini-cart`
- [ ] Backup **T2** saved to `backups/`

## Phase 6 & 7: Catalog Import, E2E QA & Backup T3
- [ ] 5-SKU dry-run then full marine/PHE CSV import verified
- [ ] `standard`, `hybrid`, and `quote_only` flows + WhatsApp + pre-filled RFQ tested
- [ ] COD & BACS checkout tested (CGST+SGST, IGST, `heavy-freight` rate check)
- [ ] Mobile (`375px`), Tablet (`768px`), Desktop (`1440px`) responsive check passed
- [ ] `debug.log` clean of Fatal/Warning entries; Backup **T3** saved to `backups/`
