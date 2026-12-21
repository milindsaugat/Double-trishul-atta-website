# 🔱 Double Trishul Foods — Flagship Brand Website

Welcome to the official web repository for **Double Trishul Foods (डबल त्रिशूल)**, an authentic heritage staple brand specializing in 100% pure stone-milled Chakki Atta, Sortex-cleaned Chana Besan, and unpolished pulses in Agra, Uttar Pradesh, India.

---

## 🌟 Brand Essence & Design Philosophy
- **Identity**: *Bold · Warm · Desi-Premium*
- **Core Colors**: Brand Crimson (`#C8102E`), Golden Wheat (`#E8B84B`), Off-White Cream (`#FAF6EE`), Rich Black (`#1A1008`)
- **Signature Aesthetics**:
  - Floating pill navbar with glassmorphic backdrop blur and symmetrical dual-trishul branding.
  - Organic grain texture overlay (`grain-texture.svg`) for tactile authentic feel.
  - Expressive typography: Playfair Display + Tiro Devanagari Hindi + DM Sans + Space Grotesk.
  - GSAP & Swiper 11 micro-interactions, Ken Burns hero zoom, and count-up statistics.

---

## 📁 Project Structure

```
double-trishul/
├── index.html                  # 1. Home Page (Hero slider, Categories, Why Us, Stats, Process, Leadership, Testimonials, CTA)
├── products.html               # 2. Products Catalog (Category filter pills, 8+ product cards, Quality strip)
├── product-detail.html         # 3. Product Deep Dive (Pack switcher, nutrition facts, culinary usage, storage)
├── our-story.html              # 4. Our Story (Drop-cap brand origin, 3 core pillars, milestone timeline 2008–2024)
├── leadership.html             # 5. Leadership (3 Founders deep-dive profiles, quotes, and culture pillars)
├── recipes.html                # 6. Nourishing Recipes (Phulka, Besan Chilla, Dal Tadka, Besan Ladoo, Aloo Paratha, Moong Halwa)
├── contact.html                # 7. Contact & Distribution (Inquiry form, instant WhatsApp redirect, Agra facility map)
├── 404.html                    # 8. Branded 404 Error Page
│
├── assets/
│   ├── css/
│   │   ├── variables.css       # Design tokens (Colors, Typography, Spacing, Shadows)
│   │   ├── base.css            # CSS Reset, typography rules, grain texture
│   │   ├── components.css      # Floating pill navbar, buttons, cards, modals, footer
│   │   ├── layout.css          # Section layouts, hero slider, stats strip, timeline
│   │   ├── animations.css      # Keyframes, shimmer, float, filter transitions
│   │   └── responsive.css      # Mobile, tablet, and wide desktop breakpoints
│   │
│   ├── js/
│   │   ├── main.js             # Master initializer
│   │   ├── navbar.js           # Scroll states, sticky shadow, mobile overlay
│   │   ├── hero-slider.js      # Swiper 11 hero slider + linear progress indicators
│   │   ├── counter.js          # GSAP + IntersectionObserver trust statistics
│   │   ├── animations.js       # AOS 2.3 & testimonial carousel orchestration
│   │   ├── products.js         # Interactive catalog filters & dynamic product loader
│   │   ├── recipes.js          # Recipe filter & interactive recipe drawer modal
│   │   ├── contact.js          # Form validation & WhatsApp integration
│   │   └── utils.js            # Shared formatting and helpers
│   │
│   ├── img/
│   │   ├── logo/               # PNG and SVG brand logo assets
│   │   └── textures/           # SVG grain noise patterns
│
├── components/                 # Reusable HTML snippets for reference
└── README.md
```

---

## 🚀 Running Locally & Deployment

### Run Locally:
You can preview this website with any static server or VS Code Live Server:
```bash
# Using Python:
python -m http.server 8080

# Using Node / npx:
npx serve .
```
Visit `http://localhost:8080` in your browser.

### Deploy to Netlify / GitHub Pages / Hostinger:
1. This is a 100% static, lightning-fast website with zero backend dependencies.
2. Drag and drop the repository folder directly into [Netlify Drop](https://app.netlify.com/drop) or push to a GitHub repository with GitHub Pages enabled.
