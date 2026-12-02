# WordPress Site Architecture Plan — WordPress Developer

## Role
WordPress Developer — responsible for theme selection, plugin stack, page structure, menus, permalinks, and Elementor integration.

## Constraint
Local development only. No changes to the live site.

---

## Core Stack

| Layer | Choice | Reason |
|---|---|---|
| WordPress | 6.x latest | Stable, long-term support |
| Theme | Hello Elementor | Lightweight, built by Elementor team, no bloat |
| Page Builder | Elementor (Free) | Matches template kit format; Pro only if kit requires it |
| E-commerce | WooCommerce (Latest) | Product catalog, cart, checkout, orders |
| Template Import | Elementor Template Kits | Import ChakaKit JSON files directly |

---

## Plugins to Install (Free, unless kit requires Pro)

### Essential
1. **Elementor Website Builder** — Page building, template import
2. **WooCommerce** — Store functionality
3. **Hello Elementor Theme** — Base theme
4. **Elementor Header & Footer Builder** — Or use theme builder for custom header/footer

### Recommended
5. **WooCommerce Starter** — Helps configure store basics (currency, payment, shipping)
6. **Better Search Replace** — For URL search-replace during local-to-live migration
7. **All-in-One WP Migration** — Backup and export for moving to live host
8. **WP-Optimize** — Database cleanup, image compression
9. **Contact Form 7** or **WPForms Lite** — Contact page form

### Optional (install only if needed)
- **Elementor Pro** — Only if template kit JSON files require Pro features (check `elementor_pro_required` field in each JSON)
- **WooCommerce Product Table** — If catalog-style product listing is needed
- **YITH WooCommerce Wishlist** — If wishlist functionality desired

---

## Pages to Create

| Page | Template Source | Purpose |
|---|---|---|
| Home | home-01.json (or home-02.json) | Landing page with hero, categories, featured products |
| Shop | shop.json | Product category/archive page |
| Product (single) | WooCommerce default + Elementor product archive | Individual product detail |
| About | about.json | Company story, mission, team |
| Contact | contact.json | Contact form, address, phone, email |
| Gallery | gallery.json | Product photos, project images |
| News | news.json | Blog/posts about marine industry |
| FAQ | faq.json | Frequently asked questions |
| Cart | WooCommerce default | Shopping cart |
| Checkout | WooCommerce default | Order completion |
| My Account | WooCommerce default | User orders, details |

---

## Menu Structure

**Primary Navigation (Header):**
- Home
- Shop (with dropdown: Marine Equipment, Ship Parts, Safety Gear, Navigation, Engine Parts, Deck Equipment, Accessories)
- Gallery
- About
- FAQ
- Contact

**Footer Navigation:**
- Shop
- About
- Contact
- FAQ
- My Account
- Cart
- Checkout
- Privacy Policy
- Terms & Conditions
- Shipping & Returns

---

## Permalinks
- Structure: `/%postname%/` (Post name)
- WooCommerce product permalink: `/%product_cat%/%product_name%/` or default
- Category base: `marine-equipment` style (clean, descriptive)

---

## Elementor Integration Plan

1. Install and activate Hello Elementor theme
2. Install and activate Elementor plugin
3. Go to Elementor > Tools > Template Kits > Import
4. Import JSON files from `C:\Users\hm901\Desktop\marinemart/templates/`:
   - global.json first (sets colors, typography)
   - header.json and footer.json (theme parts)
   - home-01.json, shop.json, about.json, contact.json, gallery.json, news.json, faq.json
5. Assign imported templates to corresponding WordPress pages
6. Set homepage as static front page (Settings > Reading)
7. Set Shop page as WooCommerce shop page (WooCommerce > Settings > Products)

---

## WooCommerce Integration with Elementor
- WooCommerce shop page uses shop.json template
- Product archive styling matches kit design system
- Single product page customized with Elementor (if Pro) or WooCommerce default template
- Cart and checkout pages use WooCommerce defaults, styled to match kit colors

---

## Settings to Configure

**General:**
- Site title: MarineMart (or user's business name)
- Tagline: Marine Equipment & Ship Supplies
- Timezone: Asia/Kolkata (reference site is India-based)
- Currency: INR (Indian Rupee) — matches phemarineindia.com

**Reading:**
- Front page: Home (static)
- Posts page: News

**Permalinks:** Post name

**WooCommerce:**
- Currency: INR ₹
- Location: India
- Shipping zones: India (and international if needed)
- Tax: GST enabled

---

## Risks & Mitigations

| Risk | Mitigation |
|---|---|
| Template kit requires Elementor Pro | Check `elementor_pro_required` in each JSON; use free alternatives or upgrade later |
| Kit is auto-themed (car services) | Replace all placeholder text and images with marine content (see template specialist plan) |
| Plugin conflicts | Install one at a time, test after each |
| Image paths broken after import | Re-upload images from /screenshots/ folder or user's own marine product photos |

---

## Next Step
Developer Team installs WordPress, theme, and plugins. Template Specialist imports the kit. WooCommerce Expert configures the store.
