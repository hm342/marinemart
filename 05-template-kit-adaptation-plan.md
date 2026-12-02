# Template Kit Adaptation Plan — Template Specialist

## Role
Template Kit Specialist — responsible for importing and adapting the ChakaKit Elementor template kit from JSON files into the local WordPress site.

## Source Material
- Template kit files in `C:\Users\hm901\Desktop\marinemart/templates/`
- Preview images in `C:\Users\hm901\Desktop\marinemart/screenshots/`
- Kit appears to be ChakaKit by themesflat (originally auto/car-themed based on placeholder text "25% Off For Auto Car Services")
- Design system from Frontend Designer plan (Maritime Industrial palette and typography)

---

## Template Inventory

| File | Title | Type | Purpose |
|---|---|---|---|
| header.json | Header | section-header | Site header (nav, logo, cart) |
| footer.json | Footer | section-footer | Site footer (links, contact, copyright) |
| home-01.json | Home | single-page | Homepage variation 1 |
| home-02.json | Home | single-page | Homepage variation 2 |
| shop.json | Shop | single-page | Product shop/archive page |
| about.json | About | single-page | Company about page |
| contact.json | Contact | single-page | Contact page |
| gallery.json | Gallery | single-page | Image gallery |
| news.json | News | single-page | Blog/news page |
| faq.json | FAQ | single-page | Frequently asked questions |
| global.json | Global Kit Styles | section-global-styles | Colors, typography, theme styles |

---

## Import Method

### Method 1: Elementor Template Kit Import (Recommended)
1. Install and activate Elementor plugin
2. Go to Elementor > Tools > Template Kits > Import Kit
3. Upload the kit as a zip file OR import individual JSON files
4. Import order matters:
   1. global.json first (establishes colors and typography)
   2. header.json and footer.json (theme parts)
   3. Page templates: home-01.json, shop.json, about.json, contact.json, gallery.json, news.json, faq.json

### Method 2: Individual Template Import
1. Go to Templates > Saved Templates > Import
2. Import each JSON file individually
3. Assign each to a WordPress page

---

## Adaptation Required (Auto/Kit → Marine Business)

The kit appears to be originally themed for automotive services. Everything needs to be re-themed for marine/ship supplies:

### Content Replacement
| Kit Placeholder | Marine Replacement |
|---|---|
| "25% Off For Auto Car Services" | "Marine Equipment for Every Voyage" |
| "great offer for every auto & cars" | "Quality ship supplies and marine gear" |
| Auto-themed slider images | Marine/ship product photos |
| Car service icons | Marine equipment icons |
| Auto-related FAQ | Shipping, returns, product warranty FAQ |

### Color Replacement (from global.json)
| Kit Color | Marine Replacement | Elementor Location |
|---|---|---|
| #111111 (primary/near-black) | #0B1F3A (Deep Navy) | Site Colors > Primary |
| #FF4545 (secondary/red) | #E4572E (Coral Signal) | Site Colors > Secondary |
| #696969 (text) | #4A5A6A (Slate Gray) | Site Colors > Text |
| #F7F7F7 (accent/off-white) | #E8F1F8 (Foam White) | Site Colors > Accent |

### Typography Replacement (from global.json)
| Kit Role | Font | Weight | Size | Marine Use |
|---|---|---|---|---|
| Primary | Poppins | 500 | 16px | Headings, navigation |
| Secondary | Roboto Slab | 400 | — | Section titles, emphasis |
| Text | Rubik | 400 | 15px | Body text, product descriptions |
| Accent | Rubik | 500 | 15px | Links, buttons |
| Button | Poppins | 600 | 14px, uppercase | CTA buttons |

### Image Replacement
Kit images reference `https://themesflat.co/chaktakit/wp-content/uploads/2023/03/...` — these are external URLs and will not work locally.

**Action:** Download or re-host all images locally. Use:
- `/screenshots/` folder images as preview references
- User's own marine product photos (to be provided)
- Placeholder images from Unsplash/source.unsplash.com for development

Images to replace:
- Background images (bg-pagetitle.jpg on every page template)
- Slider images (home-01.json flexslider)
- Product images (shop.json)
- Logo (header.json)
- Team/about images (about.json)

---

## Page Mapping

| Template JSON | WordPress Page | Notes |
|---|---|---|
| header.json | Header template part | Elementor Theme Builder or Header/Footer plugin |
| footer.json | Footer template part | Elementor Theme Builder or Header/Footer plugin |
| home-01.json | Home page | Set as static front page |
| home-02.json | Alternative home | Keep as backup layout |
| shop.json | Shop page | Assign as WooCommerce shop page |
| about.json | About page | Standard page |
| contact.json | Contact page | Add contact form shortcode |
| gallery.json | Gallery page | Product/project images |
| news.json | News/Blog page | Posts archive |
| faq.json | FAQ page | Accordion/toggle widgets |
| global.json | Site styles | Apply via Elementor Site Settings |

---

## Elementor Pro Check

Check each JSON file for `"elementor_pro_required": true`. If Pro is required:
- header.json and footer.json often need Pro for theme builder
- shop.json may need Pro for product archive widgets
- Alternative: Use free Elementor + Hello Elementor theme's built-in header/footer options

From initial review: `"elementor_pro_required": null` appears in all templates read so far, suggesting the kit works with free Elementor.

---

## Step-by-Step Import Process

1. **Install WordPress** (via LocalWP, per senior-dev plan)
2. **Install Elementor** (free version)
3. **Install Hello Elementor theme**
4. **Import global.json** — sets colors and typography site-wide
5. **Import header.json** — create header template part
6. **Import footer.json** — create footer template part
7. **Create WordPress pages** for each template
8. **Import page templates** and assign to pages
9. **Replace all placeholder content** — text, images, links
10. **Apply marine color palette** — update Elementor Site Settings
11. **Apply marine typography** — update Elementor Site Settings
12. **Set homepage and shop page** in WordPress settings
13. **Test responsive views** — mobile, tablet, desktop
14. **Test WooCommerce integration** — shop page displays products correctly

---

## Risks & Mitigations

| Risk | Mitigation |
|---|---|
| Kit requires Elementor Pro features | Use free alternatives; upgrade to Pro only if essential |
| External image URLs broken | Download images locally; replace with user's product photos |
| Template layout breaks on import | Import one at a time; verify each before continuing |
| Colors don't match marine theme | Manually update Elementor Site Settings colors |
| Responsive issues on mobile | Check Elementor responsive mode for each template |
| WooCommerce shop page doesn't use shop.json | Manually assign template to WooCommerce shop page |

---

## Next Step
Developer Team installs WordPress and Elementor. Then this plan is executed: import templates, replace content, apply marine design system.
