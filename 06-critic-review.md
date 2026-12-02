# Critic / Quality Audit — MarineMart Pre-Phase-0 Review

**Role:** Critic / Quality Reviewer — auditing all 6 team plans for contradictions, PHP 8.5 / WordPress 7.1.5 / Elementor compatibility risks, UX/business gaps, and security hygiene.

**Verdict:** Live credentials have been scrubbed from workspace docs; resolve all cross-team items below via the canonical [00-FINAL-CONSOLIDATED-PLAN.md](00-FINAL-CONSOLIDATED-PLAN.md) before starting Phase 0.

---

## 1. Cross-Team Contradictions Resolved

| # | Issue | Resolution Locked |
|---|---|---|
| 1 | `_inquiry_mode` enum mismatch (`standard \| hybrid \| quote_only` vs `cart \| rfq \| hybrid`) | Standardize strictly on **`standard \| hybrid \| quote_only`** across PHP hooks, CSV headers, and docs. |
| 2 | Color token mismatch (`#D14320` / `#F2F5F8` vs `#E4572E` / `#E8F1F8`) | Lock **`#D14320`** (4.63:1 WCAG AA on `#FFFFFF`) and **`#F2F5F8`** globally; replace `#E4572E`, `#E8F1F8`, `#4BC871`, `#FF4545`, `#FBB71C` after kit import. |
| 3 | Primary Header Nav bloat | Keep top nav minimal like `phemarineindia.com`: **`Home \| About Us \| Our Products (/shop/) \| Contact Us`** + Search & Mini-Cart; move `Gallery`, `FAQ`, `News`, `My Account`, `Request Quote` to Offcanvas & Footer. |
| 4 | ShopEngine vs Native WooCommerce | **Reject ShopEngine** for MVP. Use **Native WooCommerce + Hello Elementor child CSS + `marinemart-b2b.php` hooks** for Archive, Single Product specs table, Cart, and Checkout. |
| 5 | `/news/` Reading Settings vs Single Post view | Leave `Posts page` unassigned so `/news/` renders `news.json` (after removing `"a-c-heater-control"` filter), and style `single-post` layout in child CSS. |
| 6 | `.gitignore` `docs/` rule | Fixed `.gitignore` to track `!docs/`, `!templates/`, `!screenshots/` and ignore `backups/*` and `exports/*` (keeping `.gitkeep`). |

---

## 2. High-Priority Technical & Compatibility Risks

1. **PHP 8.5.12 + Legacy Kit Add-ons (`themesflat-addons-for-elementor`, `metform`):** Activate the 5 core plugins one-by-one while tailing `wp-content/debug.log`. Keep custom PHP strictly **PHP 8.2+ compatible** for Hostinger parity. If `themesflat-addons-for-elementor` throws fatals on PHP 8.5.12, switch XAMPP PHP to 8.2/8.3 or replace only the failing widget.
2. **XAMPP `php.ini` Broken Defaults:** Currently `gd`, `intl`, `sodium`, and `zip` are commented out, `display_errors = On` (which breaks Elementor/WooCommerce JSON AJAX), and `max_input_vars` defaults to `1000`. All must be fixed in Phase 0, plus `curl.cainfo` HTTPS check.
3. **Kit Import & External `themesflat.co` Hotlinking:** Use `Template Kit Import` temporarily during Phase 4 (then delete), rebuild missing MetForm & Offcanvas IDs, and verify zero `themesflat.co` URLs remain in `_elementor_data`.
4. **Subdirectory Migration (`http://localhost/marinemart`):** Future migration to Hostinger root requires serialization-safe `wp search-replace`, `wp elementor replace-urls`, `wp elementor flush-css`, WooCommerce lookup table regeneration, and permalink flush.
5. **Workspace Code Sync:** Keep custom child theme CSS & `marinemart-b2b.php` versioned in the workspace and synced to `C:\xampp\htdocs\marinemart\wp-content\`.

---

## 3. Business, WooCommerce & UX Improvements

1. **Part-Number Search (`_sku` & `_mpn`):** Extend WP/Woo search via `posts_join` / `posts_search` so engineers searching `7W-2743` or `MBC 5100` find exact matches immediately.
2. **Free Shipping `heavy-freight` Bug:** WooCommerce's built-in Free Shipping does not exclude `heavy-freight`; add a `woocommerce_package_rates` filter to block Free Shipping whenever a `heavy-freight` item is in the cart.
3. **Gujarat Base State & Multi-Rate GST:** Set WooCommerce store state to **Gujarat (`IN:GJ`)** for `9% CGST + 9% SGST` intrastate vs `18% IGST` interstate; support multi-slab tax classes + dynamic GST suffix; validate 15-char `GSTIN` and print `Company`, `GSTIN`, `Vessel/IMO`, and `PO Ref` on Admin Orders & Emails.
4. **Pre-Filled RFQ Context:** Clicking **Request Quote** on a product must auto-fill Product Name, SKU, and MPN into the MetForm RFQ form.
5. **Authentic Condition Transparency & SEO Guard:** Label local placeholder hardware photos clearly until real yard photos replace them; set `blog_public = 0` locally (`Discourage search engines`) and prepare a 301 redirect map before future live launch.
