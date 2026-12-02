# WooCommerce Store Setup Plan — WooCommerce Expert

## Role
WooCommerce Expert — responsible for store configuration, product catalog, payment gateways, shipping, and tax for a marine/ship e-commerce business.

## Reference
- Reference site: https://www.phemarineindia.com/ (Indian marine/ship supply business)
- Currency: INR (Indian Rupee)
- Location: India (Asia/Kolkata timezone)

---

## Store Configuration

### General Settings
| Setting | Value |
|---|---|
| Currency | Indian Rupee (INR ₹) |
| Currency position | Before symbol (₹1,000) |
| Thousand separator | Comma |
| Decimal separator | Dot |
| Number of decimals | 2 |
| Default customer location | India |
| Store address | User's business address (to be filled) |

### Products Settings
| Setting | Value |
|---|---|
| Enable reviews | Yes |
| Rating requirement | Verified purchase only |
| Stock management | Enable |
| Low stock notification | Yes |
| Out of stock visibility | Hidden or marked |
| Product image size | 800x800px (thumbnail), 1200x1200px (gallery) |

---

## Product Categories (Marine/Ship Business)

Based on phemarineindia.com reference structure:

**Top-level categories:**
1. Marine Equipment & Supplies
2. Ship Spare Parts
3. Navigation & Communication
4. Safety Equipment
5. Engine & Mechanical Parts
6. Deck Equipment
7. Accessories

**Suggested subcategories (examples):**
- Marine Equipment & Supplies → Anchors, Fenders, Ropes, Lights
- Ship Spare Parts → Propellers, Rudders, Seals, Bearings
- Navigation & Communication → GPS, Radar, VHF Radio, Compass
- Safety Equipment → Life Jackets, Lifebuoys, Fire Extinguishers, Flares
- Engine & Mechanical Parts → Filters, Pumps, Belts, Gaskets
- Deck Equipment → Winches, Cleats, Bollards, Hatches
- Accessories → Brushes, Cleaners, Paint, Fishing Gear

---

## Product Types

| Type | Use Case | Example |
|---|---|---|
| Simple Product | Single SKU, no variations | Life jacket, VHF radio |
| Variable Product | Size/color/material variants | Marine rope (different diameters), engine oil (different grades) |
| Grouped Product | Related items sold together | Safety kit (life jacket + flare + extinguisher) |
| External/Affiliate | Products sold on another site | Large ship machinery (link to manufacturer) |

---

## Product Data Fields (per product)

- Product name
- Short description
- Full description
- Regular price (INR)
- Sale price (optional)
- SKU
- Stock quantity
- Stock status (In stock / Out of stock)
- Categories (select from above)
- Product tags
- Featured image
- Product gallery images (multiple)
- Weight (for shipping)
- Dimensions (for shipping)
- Shipping class

---

## Payment Gateways

### Phase 1 (Local Development — Test Mode)
| Gateway | Status | Notes |
|---|---|---|
| Cash on Delivery (COD) | Enabled | Very common in India; no API needed |
| Direct Bank Transfer (BACS) | Enabled | Manual payment; user enters bank details |
| Check Payments | Disabled | Not needed for Indian market |

### Phase 2 (Live Site — Later)
| Gateway | Status | Notes |
|---|---|---|
| Razorpay | Recommended | Popular Indian payment gateway |
| PayPal | Optional | International customers |
| Stripe | Optional | Credit/debit cards |

> **Note:** Payment gateway API credentials are NOT configured during local development. Test with COD and Bank Transfer only. Add Razorpay/PayPal credentials when moving to live.

---

## Shipping Configuration

### Shipping Zones
1. **Domestic (India)** — Flat rate + Free shipping above ₹5,000
2. **International** — Flat rate calculated by weight (or disable until ready)

### Shipping Methods
| Zone | Method | Rate |
|---|---|---|
| India | Flat Rate | ₹150 per order |
| India | Free Shipping | Above ₹5,000 |
| India | Local Pickup | Free (if user has a physical location) |
| International | Flat Rate | By weight (TBD) |

### Shipping Classes
- Standard (most marine equipment)
- Heavy (engine parts, anchors)
- Fragile (navigation instruments, lights)

---

## Tax Configuration (India — GST)

| Setting | Value |
|---|---|
| Enable taxes | Yes |
| Display prices | Including tax |
| Tax calculation base | Billing address |
| Shipping tax class | Based on items |
| Rounding | Round at subtotal |

### Tax Rates (GST)
| Rate | Name | Applies To |
|---|---|---|
| 5% | GST 5% | Essential marine safety items |
| 12% | GST 12% | Most marine equipment |
| 18% | GST 18% | Electronics, navigation gear |
| 28% | GST 28% | Luxury items (if any) |

> **Note:** GST registration number and HSN/SAC codes needed for Indian tax compliance. User should consult a tax advisor.

---

## WooCommerce Pages (Auto-created)
WooCommerce creates these automatically on setup:
- Shop (product archive)
- Cart
- Checkout
- My Account

Assign these pages in WooCommerce > Settings > Advanced > Page setup.

---

## Email Notifications (Local)
- New order: Admin notification
- Order completed: Customer notification
- Order cancelled: Customer notification
- Low stock: Admin notification

> **Note:** In local development, emails are captured by LocalWP mail catcher — no real emails sent. Configure SMTP when moving to live.

---

## Risks & Mitigations

| Risk | Mitigation |
|---|---|
| GST/tax rules complex | Consult Indian tax advisor before going live |
| Shipping rates inaccurate | Test with real product weights before launch |
| Payment failures on live | Test with sandbox mode first; use COD initially |
| Product images missing | Use placeholder images locally; replace with real product photos |
| Stock overselling | Enable stock management; set low stock alerts |

---

## Next Step
Developer Team installs WooCommerce and configures basic settings. Template Specialist imports product-related templates. Products can be added manually or imported via CSV once the store structure is ready.
