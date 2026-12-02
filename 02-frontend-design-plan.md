# Frontend Design Plan — Frontend Designer

## Role
Frontend Designer — responsible for the visual design system (color, typography, layout) for the marine e-commerce site.

## Source Material
- Elementor template kit: ChakaKit (JSON files in /templates/)
- Reference site: https://www.phemarineindia.com/ (marine/ship business)
- Template kit global colors: primary #111111, secondary #FF4545, text #696969, accent #F7F7F7
- Template kit typography: Poppins (primary headings, 500 weight), Roboto Slab (secondary), Rubik (body text, 15px, line-height 1.9)
- Button style: Poppins 600, uppercase, 14px

## Subject Matter
Marine / ship equipment e-commerce. Products include marine supplies, ship spare parts, navigation & communication gear, safety equipment, engine parts, deck equipment, and accessories. Audience: ship owners, marine contractors, port authorities, boat owners. Primary job: browse and purchase marine equipment online.

## Design Direction: "Maritime Industrial"
Avoid AI-generated defaults (no warm cream #F4F1EA, no terracotta #D97757, no SaaS-card kit, no all-caps labels, no tracked-out eyebrows). Instead, build a distinctive marine identity inspired by nautical materials: deep navy, oxidized metal, salt-washed textures, clean signal-style typography.

---

## Design System

### Color Palette (6 named hex values)
| Name | Hex | Role |
|---|---|---|
| Deep Navy | #0B1F3A | Primary background, header/footer |
| Ocean Blue | #1D4E89 | Primary buttons, active links, accents |
| Foam White | #E8F1F8 | Card backgrounds, section alternation |
| Slate Gray | #4A5A6A | Body text, secondary text |
| Coral Signal | #E4572E | Sale badges, alerts, CTAs (single accent) |
| Steel Gray | #8A97A5 | Borders, dividers, muted text |

Rationale: Deep navy reads as maritime authority without being black. Ocean blue is the single interactive color. Coral signal is used sparingly for urgency (sale, out of stock). Foam white keeps product cards clean.

### Typography
- **Display/Headings:** Poppins (from kit), weights 500–700. One family only for headings — no second display face.
- **Body:** Rubik (from kit), 15px, line-height 1.9 (from kit). Highly legible for product descriptions.
- **Buttons:** Poppins 600, 14px, uppercase (per kit), letter-spacing 0.5px.
- **Small data (price, SKU):** Rubik 14px, regular — not monospace (avoids AI default).

Type scale (following The Elements of Typographic Style):
- H1: 48px / 1.1
- H2: 36px / 1.15
- H3: 28px / 1.2
- H4: 22px / 1.25
- Body: 15px / 1.9
- Small: 13px / 1.5

Line length: max 75 characters for body text (serif-adjacent Rubik allows slightly longer).

### Layout Concept
Content is left-aligned (never justified for web readability). Center alignment reserved for hero headline and primary CTA only.

**Wireframe — Homepage:**
```
+------------------------------------------------------------------+
| [Logo]  [Marine Equipment] [Ship Parts] [Safety] [Contact] [Cart]|
+------------------------------------------------------------------+
|                                                                  |
|          MARINE EQUIPMENT BUILT FOR THE OPEN WATER               |
|          [Shop Now]                                              |
|                                                                  |
+------------------------------------------------------------------+
|  Featured Categories (grid of 6, image + label)                  |
+------------------------------------------------------------------+
|  New Arrivals (product carousel, 4 per row)                      |
+------------------------------------------------------------------+
|  Trust / Certifications (logos row)                              |
+------------------------------------------------------------------+
|  Newsletter (simple, one field + button)                         |
+------------------------------------------------------------------+
|  Footer: links, contact, social, copyright                       |
+------------------------------------------------------------------+
```

**Wireframe — Product Category Page:**
```
+------------------------------------------------------------------+
| [Header]                                                         |
+------------------------------------------------------------------+
| [Category Title]   [Sort: Default]   [Filter: Price, Type]       |
+------------------------------------------------------------------+
|  [Product Card] [Product Card] [Product Card] [Product Card]     |
|  (image, title, price, add-to-cart)  x 4 columns                 |
+------------------------------------------------------------------+
|  [Pagination]                                                    |
+------------------------------------------------------------------+
| [Footer]                                                         |
+------------------------------------------------------------------+
```

**Wireframe — Product Detail Page:**
```
+------------------------------------------------------------------+
| [Header]                                                         |
+------------------------------------------------------------------+
| [Main Image] [Thumbnail Gallery]                                 |
|                                                                  |
| [Title]              [Price] [Add to Cart]                       |
| [SKU] [Stock Status]                                             |
|                                                                  |
| [Description] [Specifications] [Reviews] (tabs)                  |
+------------------------------------------------------------------+
| [Related Products]                                               |
+------------------------------------------------------------------+
| [Footer]                                                         |
+------------------------------------------------------------------+
```

### Design Principles
1. **One memorable element:** The hero uses a single dramatic marine photograph (ship deck or equipment close-up) with overlay text — not a slider, not a gradient wash.
2. **No numbered markers (01/02/03) unless content is a sequence.** Category grids and feature sections use unnumbered cards.
3. **No all-caps labels except buttons** (per kit button style). Section headings use sentence case.
4. **No AI default tropes:** no warm cream background, no terracotta accent, no monospace data labels, no "→" on links, no hairline newspaper rules, no soft grey shadows under every card.
5. **Motion:** One page-load fade-in on the hero only. Hover transitions on product cards and buttons only. No scatter effects.
6. **Accessibility:** Keyboard focus visible, color contrast meets WCAG AA (navy text on white, white text on navy), reduced-motion respected.
7. **Responsive:** Mobile-first. Product grid: 1 column mobile, 2 column tablet, 4 column desktop.

### What I Changed From Kit Defaults
- Kit primary color #111111 (near-black) → Deep Navy #0B1F3A (more distinctive, less "generic dark mode")
- Kit secondary #FF4545 (bright red) → Coral Signal #E4572E (less aggressive, more nautical signal-flag feel)
- Kit accent #F7F7F7 (off-white) → Foam White #E8F1F8 (slightly cooler, marine feel)
- Kit Poppins uppercase everywhere → Uppercase reserved for buttons only; headings use sentence case for readability

---

## Next Step
Template Specialist imports the kit JSON files and applies this design system. WordPress Developer maps pages to templates. WooCommerce Expert configures product display to match this design.
