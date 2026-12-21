---
name: ui-ux-master-frontend
description: Master UI/UX design framework and component library reference for Double Trishul Foods. Enforces pixel-perfect luxury Indian heritage aesthetic, golden-grain accents, responsive layout integrity, and zero design deviation.
---

# 🎨 UI/UX Master Frontend Framework & Component Skill

## Core Directive: Uncompromising Aesthetic Integrity
Double Trishul Foods features a distinctive **Bespoke Luxury Indian Heritage & Pure Grain** aesthetic.
**RULE #1**: NEVER alter, modernize into generic Bootstrap/Tailwind flat designs, or forget the website's design system.
Every page, modal, card, or element must look like it belongs to the brand's 45-year Agra milling legacy.

---

## 🎨 Master Design Tokens & Palette

| Token | Hex / CSS Variable | Purpose |
|---|---|---|
| **Royal Crimson** | `#B81D24` / `var(--dt-red)` | Primary brand color, CTA buttons, active pills, badges |
| **Wine Crimson** | `#8E1318` / `var(--dt-red-dark)` | Hover and active pressed states |
| **Rich Golden Wheat** | `#C59B27` / `var(--dt-gold)` | Accent icons, eyebrows, highlight text, seals |
| **Deep Antique Gold** | `#9E7B1A` / `var(--dt-gold-dark)` | High-contrast text on light surfaces |
| **Soft Champagne** | `#FBF6EB` / `var(--dt-gold-light)` | Soft gold badge backgrounds, icon wrappers |
| **Gold Border** | `rgba(197, 155, 39, 0.28)` / `var(--dt-gold-border)` | **Mandatory 1.5px dashed border on cards & containers** |
| **Alabaster Canvas** | `#FCFAF7` / `var(--dt-canvas)` | Ultra-light organic ivory page background |
| **Warm Pearl Sand** | `#F7F3EB` / `var(--dt-canvas-alt)` | Alternating section background & footer canvas |
| **Elevated White** | `#FFFFFF` / `var(--dt-card-bg)` | Card backgrounds, pill navbar background |
| **Charcoal Espresso** | `#2C221A` / `var(--dt-text-heading)` | Headings, primary titles |
| **Roasted Coffee** | `#4A3E34` / `var(--dt-text-body)` | Paragraphs, readable body text |
| **Warm Earth Muted** | `#7D7065` / `var(--dt-text-muted)` | Subtitles, meta tags, secondary information |

---

## 🔤 Typography Hierarchy

1. **English Display & Section Titles**: `'Plus Jakarta Sans'`, `'Marcellus'`, sans-serif
2. **Hindi Taglines & Headings**: `'Tiro Devanagari Hindi'`, serif (Always UTF-8 safe)
3. **Nutritional Stats & Counts**: `'Space Grotesk'`, sans-serif (Precision numerals)

```html
<!-- Canonical Section Header Pattern -->
<div class="text-center mb-5" data-aos="fade-up">
  <span class="dt-section-eyebrow is-gold">
    <i class="ri-sparkling-fill"></i> SECTION EYEBROW
  </span>
  <h2 class="dt-section-title">
    <span>TITLE FIRST PART</span> <span class="text-red">HIGHLIGHT PART</span>
  </h2>
  <div class="dt-hindi-tagline fs-6 mb-2">हिंदी टैगलाइन — शुद्धता और विश्वास की परंपरा</div>
  <p class="dt-section-desc max-w-600 mx-auto">Wholesome English explanatory description text.</p>
</div>
```

---

## 🧱 Signature Component Architecture

### 1. Floating Pill Navbar (`.dt-navbar-wrapper`)
- White pill container (`#FFFFFF`) with soft shadow (`0 8px 30px rgba(44, 34, 26, 0.08)`) and gold-subtle border.
- Left Logo: Double Trishul Brand Logo (height: 54px).
- Center Menu: Clean links (`Home`, `Products`, `About Us`, `Recipes`, `Gallery`, `Contact`).
- Active link: Red bottom indicator or subtle pill background.
- Right: 45 Years Heritage Seal + Primary Crimson "Enquire Now" CTA pill button.

### 2. Full-Bleed Hero Section (`.hero-section`)
- Starts at absolute `top: 0` directly behind the floating navbar (`padding-top: 0 !important;`).
- Dark cinematic gradient overlay (`.hero-overlay`) ensuring ultra-crisp readable white text.
- Text content pushed cleanly down via `.hero-content { padding-top: 5.2rem; }`.
- **Zero black boxes or gaps** — seamless full-bleed image cover.

### 3. Heritage Trust Pillars (`.dt-pillar-card`)
- Floats with negative margin (`margin-top: -48px`, `z-index: 30`) over the bottom edge of the hero banner.
- Pure white background (`#FFFFFF`) with 1.5px dashed gold border and warm shadow.
- Rounded circular icon container with Champagne gold tint (`--dt-gold-light`).

### 4. Category Filter Tabs (`.dt-ecommerce-pill`)
- Rounded pill buttons with dashed gold border.
- `.active` state: Solid Crimson fill (`#B81D24`), crisp white text, and subtle red glow shadow.
- Shows item count in parentheses: `All Products (24)`, `Chakki Atta (3)`.

### 5. Product Showcase Cards (`.dt-product-card`)
- Pure white card with 16px radius and gold dashed border.
- Image container: Clean 220px–240px frame with subtle neutral background (`#F8F5F0`).
- If image is missing: Gracefully displays centered category vector icon with warm tint.
- Tags: Top badges (`100% Chakki Fresh`, `Best Seller ⭐`).
- Hover: Smooth `-6px` lift (`var(--transition-lift)`), gold border illumination.

### 6. Universal Master Order CTA Banner (`#order-cta`)
- Unified single component included on all pages (`includes/cta-banner.php`).
- Centered truck delivery icon, gold eyebrow, dual-action buttons (Enquire Now + Direct Phone Call).

### 7. Mobile Navigation Drawer (`.dt-nav-drawer`)
- Clean white sheet (`width: 290px`, `max-width: 82vw`, `overflow: hidden`).
- Zero vertical scrollbar, clean 6 navigation links, dual logo header, footer "Enquire Now" button.
