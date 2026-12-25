# 📋 WEBSITE STRUCTURE — Double Trishul Foods
**All Pages · All Sections · Complete Blueprint**
*Reference Design: Nilkanth Foods India (structure reference, NOT visual clone)*
*Brand: Double Trishul Atta, Besan, Dal — Informational Website*

---

## GLOBAL COMPONENTS

---

### 🔝 NAVBAR (All Pages — Fixed)

**Type:** Floating Rounded Pill Navbar
**Position:** Fixed top, 15px gap, horizontally centered

```
┌────────────────────────────────────────────────────────────────────────────────────────┐
│  [🔱 Logo Left]   Home   Products   Our Story   Recipes   Contact   [Enquire]  [🔱 Badge]   │
└────────────────────────────────────────────────────────────────────────────────────────┘
    Warm white bg, backdrop blur, dual-color links, gold border
```

### 🌟 KEY UPGRADED HOME SECTIONS (`index.html` — Color-Graphy Architecture)
1. **Hero Slider**: Golden wheat fields, family phulkas, and unpolished pulses with razor-sharp 3px progress lines.
2. **4-Pillar Trust Bar**: Farm sourced, Cold stone chakki, Zero chemicals, Fresh Agra supply.
3. **Signature Staples**: `bg-white` parent section -> **Warm Wheat Cards (`#FAF7F2`)** with dashed golden borders.
4. **Heritage Craftsmanship**: `bg-canvas-alt` parent section -> **Pure White Image & Craft Boxes (`#FFFFFF`)**.
5. **Anatomy of a Pure Grain**: `bg-white` parent section -> **Warm Wheat Cards (`#FAF7F2`)** with percentage badges.
6. **Agra Heritage Pledge**: `bg-canvas-alt` parent section -> **Pure White Purity Pledge Box (`#FFFFFF`)**.
7. **The Golden Difference**: `bg-white` parent section -> **Warm Wheat Quality Cards (`#FAF7F2`)**.
8. **Farm to Table Journey**: `bg-canvas-alt` parent section -> **Pure White Craft Steps (`#FFFFFF`)**.
9. **Stats & Trust Numbers**: `bg-white` parent section -> **Royal Heritage Crimson Accent Cards (`#B81D24`)** with white numbers.
10. **Brand Owners / Leadership**: `bg-canvas-alt` parent section -> **Pure White Owner Cards (`#FFFFFF`)**.
11. **Cook with Double Trishul**: `bg-white` parent section -> **Warm Wheat Recipe Cards (`#FAF7F2`)**.
12. **Voices of Agra Households**: `bg-canvas-alt` parent section -> **Pure White Review Cards (`#FFFFFF`)** with top-right controls.
13. **Frequently Asked Questions**: `bg-white` parent section -> **Warm Wheat Accordions (`#FAF7F2`)**.
14. **Direct Order CTA Banner**: `bg-canvas-alt` parent section -> **Pure White CTA Box (`#FFFFFF`)**.
15. **Warm Light Luxury Footer**: `bg-canvas-alt` light sand linen footer with original logo and crimson icons.

---

### 📞 CONTACT & VISUAL GALLERY (`contact.html` & `gallery.html`)
- **`contact.html`**: 
  - 4 Support Channels: Phone Support (`+919319143401`, `18008916864`), Email Support (`Customercare@doubletrishulatta.com`, `Info@Doubletrishul.com`), WhatsApp Chat (`+919319143401`), Office Visit (`Agra, Uttar Pradesh`).
  - Dual Agra Locations & Map: Head Office Unit 1(A) Rambagh (`11/39 B, Sitanagar, Rambagh, Agra 282006`) and Manufacturing Unit 1(B) Kuberpur (`Bhagupur, Kuberpur, Agra 283202`) + Interactive Google Maps embed.
  - Fast response inquiry and bulk supply message form.
- **`gallery.html`**: Minimalist visual showcase with 5 category filter tabs (`All Photos`, `Milling Facilities`, `MP Farm Fields`, `Events & Meets`, `Products Range`), where each card strictly contains **ONLY** the Image frame and Event / Photo Name.

---

### 🔱 GLOBAL DESIGN & SHELL ARCHITECTURE
- **Floating Pill Header (`.dt-navbar`)**:
  - Main Brand Logo: `48px` height.
  - Left-to-right filling red line hover effect on all `.dt-nav-link` items using `transform-origin: left`.
  - Right Action Layout: **`[ 45 Years Badge (42px) ]` -> `[ Slim Enquire Now Button ]` -> `[ Mobile Menu Toggle ]`**.
- **Global Footer (`.dt-footer`)**:
  - Double Trishul official brand branding + quick links + verified Agra facility addresses (Unit 1A Rambagh, Unit 1B Kuberpur) + phone numbers `+919319143401 / 18008916864`.

---

### 📖 ABOUT US PAGE (`about-us.html` — Double Trishul Atta Journey)
- **Inner Hero**: 100% Home-identical visual banner with signature warm-wheat `.hero-overlay`, golden wheat background photo, crisp dark display title, crimson Hindi tagline, top frosted pill breadcrumbs badge (`Home > About Us`), and standalone primary CTA button.
- **Infinite Marquee Ticker**: Smooth running trust ticker under hero banner.
- **Section 1: The Genesis of Double Trishul Atta (`bg-white`)**: Clean `[ HERITAGE MILLING FACILITY PHOTO ]` frame + drop-cap origin story.
- **Section 2: Standalone Mission & Vision Manifesto (`bg-canvas-alt`)**: 2 large pure white cards for Mission (हमारा संकल्प) and Vision (हमारी दृष्टि) with 3 pillars each.
- **Section 3: 390px Viewport-Fitted Pinned Timeline Sequence (`bg-white`)**: Compact ~510px total section height ensures 100% full on-screen visibility (Title, Subtitle, Photo Frame, and Milestone Cards) without bottom cutoff; left photo frame stays rock-solid and anchored while right milestone cards slide in from the right with glowing red beacon activation, seamlessly unpinning to next section.
- **Section 4: Four Cornerstones of Uncompromised Purity (`bg-canvas-alt`)**: 4 pure white cards (100% Sharbati Grain, <42°C Cold Milling, Whole Germ & Bran, Zero Bleach).
- **Section 5: Direct Farmer Network & MP Sourcing (`bg-white`)**: Ethical partnership with 1,200+ farmers across Sehore & Vidisha with 3 warm wheat benefit cards.
- **Section 6: Advanced In-House Testing & Quality Lab (`bg-canvas-alt`)**: 3 pure white cards on Gluten/Moisture check, Sortex optical cameras, and Zero-Touch automation.
- **Section 7: Meet Our Visionary Brand Owners & Leadership (`bg-white`)**: 3 warm wheat founder cards with portrait frames (Shri Ramavtar Agarwal, Shri Sanjay Goyal, Shri Amit Sharma).
- **Section 8: Community Commitment & Agra Kitchen Trust (`bg-canvas-alt`)**: 3 pure white cards on 50,000+ Daily Family Thalis, Temple Annadana Kitchens, and Zero-Waste Sustainable Milling.
- **Section 9: Direct Order & Wholesale CTA Banner (`bg-white`)**: Full container wide luxury banner box with 3 action buttons.

### 🛍️ PRODUCTS CATALOG PAGE (`products.html` — Full E-Commerce Catalog)
- **Inner Hero**: 100% Home-identical visual banner with signature warm-wheat `.hero-overlay`, golden wheat background photo, frosted pill breadcrumbs badge (`Home > Products Catalog`), crimson Hindi tagline, and quick browse CTA.
- **Featured Deals & Bestsellers Slider**: 4-card Swiper carousel for trending staples.
- **Category Filter Tabs**: 5 instant filtering tabs (*All Products [16]*, *Atta & Flours [5]*, *Besan & Sattu [3]*, *Pure Dals [5]*, *Speciality Staples [3]*).
- **16-Product E-Commerce Catalog in 3-Column Grid (`col-lg-4 col-md-6 col-12`)**:
  - Purity & discount badges (`Save ₹30`, `Best Seller ⭐`, `Triple Sortex`).
  - Interactive weight selector buttons (`500g | 1kg | 2kg | 5kg | 10kg | 26kg`) with live dynamic price updates.
  - Dual CTAs: `View Details` (`product-detail.html?product=...`) + `Order Now` (Instant WhatsApp pre-filled order).
- **Dynamic 12-Item Pagination**: Page 1 displays 12 products (4 rows × 3 cols), Page 2 displays remaining products, with `[Prev]`, `[1]`, `[2]`, `[Next]` buttons and live counter (`Showing 1–12 of 16 Pure Staples`).
- **Wholesale & Direct Order CTA Banner**: Prominent dispatch CTA box for Agra families and distributors.

```
┌─────────────────────────────────────────────────────────────────────┐
│  [LOGO WHITE]                                                         │
│  डबल त्रिशूल                                                         │
│  "हर घर की पहली पसंद — शुद्ध स्वाद, शुद्ध सेहत"                     │
│                                                                       │
│  [Products]       [Company]      [Support]      [Connect]            │
│  Whole Wheat Atta  Our Story      Contact Us     📘 Facebook          │
│  Besan            Leadership      FAQ            📸 Instagram         │
│  Chana Dal        Recipes         Distributor    ▶️  YouTube          │
│  Moong Dal        Process         Enquiry        💬 WhatsApp          │
│  Maida                                                                │
│                                                                       │
│  ─────────────────────────────────────────────────────────────────── │
│  📍 Agra, Uttar Pradesh, India    📞 +91 XXXXX XXXXX                 │
│  ✉️  info@doubletrishul.com                                           │
│                                                                       │
│  © 2024 Double Trishul Foods. All Rights Reserved. Made in India 🇮🇳  │
└─────────────────────────────────────────────────────────────────────┘
```

**Design Notes:**
- Logo variant: White/cream version of Double Trishul logo
- Section headings: Golden `#E8B84B`, DM Sans Bold 13px, letterspaced 2px, uppercase
- Links: Muted cream `rgba(250,246,238,0.65)`, hover → white + golden underline
- Social icons: Ionicons 24px, row, hover → golden glow
- Divider: `rgba(232,184,75,0.25)` 1px line
- Copyright text: 12px, muted

---

---

## PAGE 1: HOME (index.html)

---

### SECTION 1 — HERO SLIDER

**Layout:** Full viewport height, auto-play image slider
**bg:** Placeholder gradient images behind dark overlay
**Animation:** Ken Burns zoom, fade transition between slides, staggered text entry

```
┌──────────────────────────────────────────────────────────────┐
│  [BG PLACEHOLDER IMAGE — Wheat Fields / Brand Story]          │
│  [Dark overlay gradient left-to-right]                        │
│                                                               │
│   हर रोटी में                                                 │  ← small eyebrow tag
│   ══════════════════                                          │
│                                                               │
│   PURE  WHEAT,                                                │  ← H1 display, Playfair
│   PURE  *TRUST.*                                              │     italic word = golden
│                                                               │
│   Premium Atta · Besan · Dal                                  │  ← subtitle DM Sans
│   Straight from the fields to your kitchen.                   │
│                                                               │
│   [Explore Products →]   [Our Story]                          │  ← CTAs
│                                                               │
│   ── ──── ──── ─                                              │  ← slide indicators (lines)
│   1 / 3                                                       │
└──────────────────────────────────────────────────────────────┘
```

**3 Hero Slides:**
1. Wheat fields background — "Pure Wheat, Pure *Trust.*" — Atta focus
2. Kitchen/cooking background — "आपकी रसोई का *विश्वास*" — Family focus
3. Grain/pulse background — "Nature's *Best.*  From Soil to Table" — Full product range

**Slide Indicators:** 4 thin horizontal lines, active line fills left-to-right over 5 seconds

**Elements:**
- Eyebrow: Small pill tag `हर घर की पसंद` (red pill, cream text)
- H1: Playfair Display Black 72px, cream color, italic last word golden
- Subtitle: DM Sans 18px, cream `rgba(250,246,238,0.85)`
- CTA 1: Solid red button with arrow (Heroicons `arrow-right`)
- CTA 2: Ghost button outline cream
- Slide number + line indicators bottom-left

---

### SECTION 2 — PRODUCT CATEGORIES (Quick Nav)

**Layout:** 5 horizontally scrollable pill tags + 3 featured category cards
**bg:** Cream `#FAF6EE`

```
┌──────────────────────────────────────────────────────────────┐
│            OUR  *PRODUCTS*                                    │
│      शुद्ध खाना, शुद्ध जिंदगी                                │
│                                                               │
│  [🌾 All] [Atta] [Besan] [Dal] [Maida] [Special]             │  ← filter pills
│                                                               │
│  ┌──────────────┐  ┌──────────────┐  ┌──────────────┐        │
│  │  [PLACEHOLDER│  │  [PLACEHOLDER│  │  [PLACEHOLDER│        │
│  │   IMG ATTA]  │  │  IMG BESAN]  │  │   IMG DAL]   │        │
│  │              │  │              │  │              │        │
│  │ Whole Wheat  │  │  Chana Besan │  │   Chana Dal  │        │
│  │    Atta      │  │              │  │              │        │
│  │              │  │              │  │              │        │
│  │ 1kg · 5kg    │  │  500g · 1kg  │  │  500g · 1kg  │        │
│  │ [Know More→] │  │ [Know More→] │  │ [Know More→] │        │
│  └──────────────┘  └──────────────┘  └──────────────┘        │
│                                                               │
│              [View All Products →]                            │
└──────────────────────────────────────────────────────────────┘
```

**Product Cards Design:**
- Ratio: Portrait 3:4, rounded 20px
- Placeholder bg: Warm wheat gradient + Tabler wheat icon centered
- Hover: Lift + golden border glow from corner
- Badge: "Best Seller" / "Pure Quality" etc. — small top-left pill badge
- Bottom: Product name (Playfair 22px), sizes, CTA link

**Product List (informational only — no cart):**
1. Whole Wheat Atta (गेहूं का आटा)
2. Maida (मैदा)
3. Chana Besan (चने का बेसन)
4. Moong Dal Besan
5. Chana Dal (चना दाल)
6. Moong Dal (मूंग दाल)
7. Urad Dal (उड़द दाल)
8. Sooji / Rava

---

### SECTION 3 — WHY DOUBLE TRISHUL (Feature Highlights)

**Layout:** Dark section `#1A1008`, 4 feature cards in 2×2 grid
**Animation:** Cards slide in from alternating sides on scroll

```
┌──────────────────────────────────────────────────────────────┐
│                    [Dark Section]                             │
│                                                               │
│        WHY  *DOUBLE  TRISHUL?*                               │
│        Decades of trust, grounded in purity                   │
│                                                               │
│  ┌─────────────────────┐  ┌─────────────────────┐            │
│  │  [Ti-wheat icon]    │  │  [Ti-shield icon]   │            │
│  │  100% Pure Grains   │  │  No Adulteration    │            │
│  │  Direct farm-       │  │  Zero chemicals,    │            │
│  │  sourced, zero      │  │  zero preservatives │            │
│  │  middlemen          │  │  guaranteed         │            │
│  └─────────────────────┘  └─────────────────────┘            │
│  ┌─────────────────────┐  ┌─────────────────────┐            │
│  │  [Ti-flame icon]    │  │  [Ti-truck icon]    │            │
│  │  Freshly Milled     │  │  Agra-Wide          │            │
│  │  Milled fresh in    │  │  Delivery           │            │
│  │  every batch,       │  │  Fast delivery to   │            │
│  │  no old stock       │  │  your doorstep      │            │
│  └─────────────────────┘  └─────────────────────┘            │
│                                                               │
│              [Explore Our Products →]                         │
└──────────────────────────────────────────────────────────────┘
```

**Icon System Here:** Tabler Icons outline, 40px, golden `#E8B84B` on dark bg
**Card Style:** `#2C1A0E` bg, 20px radius, subtle grain texture, golden top-border on hover

---

### SECTION 4 — STATS / TRUST NUMBERS

**Layout:** Full-width red section `#C8102E`, 4 stats in a row
**Animation:** Count-up on scroll entry

```
┌──────────────────────────────────────────────────────────────┐
│  [RED SECTION — Brand Pride Strip]                            │
│                                                               │
│   50,000+           45+              100%           3         │
│  परिवार             YEARS            शुद्ध           BRAND    │
│  Families Served    Experience       Pure Quality   Founders  │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

**Typography:** Space Grotesk 96px for numbers, DM Sans 14px for labels
**Color:** Numbers = White, Labels = `rgba(255,255,255,0.75)`, Dividers = `rgba(255,255,255,0.2)`

---

### SECTION 5 — OUR PROCESS (Seed to Kitchen)

**Layout:** Alternating image+text rows (like Nilkanth, but premium styled)
**bg:** Cream `#FAF6EE`
**Animation:** Left/right slide in alternating sections

```
┌──────────────────────────────────────────────────────────────┐
│        FROM  FIELD  TO  *KITCHEN*                            │
│        हमारी प्रक्रिया — पारदर्शी और शुद्ध                   │
│                                                               │
│  [PLACEHOLDER IMG]      01. Sourcing                         │
│  Wheat field            Direct from farms in MP & UP          │
│  landscape              Heritage grain varieties               │
│                         selected by experts                   │
│                                                               │
│              02. Cleaning     [PLACEHOLDER IMG]              │
│              Triple-cleaned   Modern facility                  │
│              stone-free       interior                         │
│              grain prep                                       │
│                                                               │
│  [PLACEHOLDER IMG]      03. Milling                          │
│  Mill interior          Traditional stone + modern            │
│                         hygiene — best of both                │
│                                                               │
│              04. Packaging    [PLACEHOLDER IMG]              │
│              Sealed fresh     Product bag                      │
│              airtight bags    placeholder                      │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

**Step Numbers:** Large `01 02 03 04` in background as decorative element, Playfair 200px, red `rgba(200,16,46,0.06)`
**Placeholder style:** Warm gradient + process icon (Lucide/Tabler) centered

---

### SECTION 6 — LEADERSHIP (Brand Owners)

**Layout:** 3-column card layout — **3 brand founders/owners**
**bg:** Rich black `#1A1008`

```
┌──────────────────────────────────────────────────────────────┐
│  [Dark Section]                                               │
│                                                               │
│       MEET  THE  *VISIONARIES*                               │
│       The family behind your daily atta                       │
│                                                               │
│  ┌──────────────────┐ ┌──────────────────┐ ┌──────────────────┐│
│  │  [Avatar Circle  │ │  [Avatar Circle  │ │  [Avatar Circle  ││
│  │   Placeholder]   │ │   Placeholder]   │ │   Placeholder]   ││
│  │                  │ │                  │ │                  ││
│  │  Owner Name 1    │ │  Owner Name 2    │ │  Owner Name 3    ││
│  │  Co-Founder &    │ │  Co-Founder &    │ │  Director —      ││
│  │  Director        │ │  Operations Head │ │  Quality & Ops   ││
│  │                  │ │                  │ │                  ││
│  │  "Quality quote  │ │  "Vision quote   │ │  "Promise quote  ││
│  │   from them"     │ │   from them"     │ │   from them"     ││
│  └──────────────────┘ └──────────────────┘ └──────────────────┘│
│                                                               │
│               [Our Full Story →]                              │
└──────────────────────────────────────────────────────────────┘
```

**Avatar Placeholder:** Circle, 160px diameter, gradient bg (red→gold), white person icon (Tabler `ti-user` 64px), 4px golden ring border
**Card bg:** `#2C1A0E`, 20px radius, cream text
**Quote:** Italic Playfair, 16px, golden color, `"` marks styled large

---

### SECTION 7 — TESTIMONIALS

**Layout:** Horizontal Swiper slider, 3 visible on desktop, 1 on mobile
**bg:** Cream `#FAF6EE`

```
┌──────────────────────────────────────────────────────────────┐
│                                                               │
│      FAMILIES  LOVE  *US*                                    │
│      हमारे ग्राहक कहते हैं                                    │
│                                                               │
│  ◁   ┌──────────────────────────────┐   ▷                   │
│      │  ⭐⭐⭐⭐⭐                     │                        │
│      │                              │                        │
│      │  "Amazing quality atta.      │                        │
│      │  My family has been using    │                        │
│      │  Double Trishul for years."  │                        │
│      │                              │                        │
│      │  [Avatar] Sunita Devi        │                        │
│      │          Homemaker, Agra     │                        │
│      └──────────────────────────────┘                        │
│                                                               │
│                    ● ○ ○ ○ ○                                  │
└──────────────────────────────────────────────────────────────┘
```

**Card Design:** White bg, 20px radius, red left-accent bar (4px), shadow
**Stars:** Golden filled `★★★★★`
**Quote marks:** Large decorative `"` in red `rgba(200,16,46,0.12)`, background

---

### SECTION 8 — CTA / NEWSLETTER / CONTACT STRIP

**Layout:** Full-width red+golden gradient section
**bg:** Gradient `135deg, #C8102E, #A00E26`

```
┌──────────────────────────────────────────────────────────────┐
│  [Red Gradient Section]                                       │
│                                                               │
│    ORDER FRESH  *DAILY*                                      │
│    हर दिन ताज़ा — सीधे आपके घर                               │
│                                                               │
│    डबल त्रिशूल प्रोडक्ट्स अब Agra में होम डिलीवरी के साथ     │
│                                                               │
│    [📞 Call Now]    [💬 WhatsApp Order]    [✉️ Get Updates]   │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

**Buttons:** White filled with red text, golden on hover
**Icons:** Heroicons phone, Ionicons WhatsApp logo, Remix mail

---

---

## PAGE 2: PRODUCTS (products.html)

---

### SECTION 1 — PAGE HERO / BANNER

```
┌──────────────────────────────────────────────────────────────┐
│  [PLACEHOLDER BG — Product Arrangement]                       │
│  Dark overlay                                                 │
│                                                               │
│  OUR  *PRODUCTS*                                             │
│  हमारे प्रोडक्ट्स                                             │
│  Pure. Fresh. Trusted by 50,000+ families.                   │
│                                                               │
│  [Home]  /  [Products]   ← breadcrumb                        │
└──────────────────────────────────────────────────────────────┘
```

---

### SECTION 2 — CATEGORY FILTER + PRODUCT GRID

```
┌──────────────────────────────────────────────────────────────┐
│                                                               │
│  [All Products] [Atta & Maida] [Besan] [Dal] [Special]       │  ← Filter pills
│                                                               │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐            │
│  │[HOLDER] │ │[HOLDER] │ │[HOLDER] │ │[HOLDER] │            │
│  │         │ │         │ │         │ │         │            │
│  │ Product │ │ Product │ │ Product │ │ Product │            │
│  │  Name   │ │  Name   │ │  Name   │ │  Name   │            │
│  │  Sizes  │ │  Sizes  │ │  Sizes  │ │  Sizes  │            │
│  │[Details]│ │[Details]│ │[Details]│ │[Details]│            │
│  └─────────┘ └─────────┘ └─────────┘ └─────────┘            │
│                                                               │
│  ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐            │
│  │[HOLDER] │ │[HOLDER] │ │[HOLDER] │ │[HOLDER] │            │
│  └─────────┘ └─────────┘ └─────────┘ └─────────┘            │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

**Grid:** 4 columns desktop, 2 tablet, 1 mobile
**Card Design:**
- Portrait ratio 3:4
- Placeholder: Warm gradient + category icon (Tabler)
- Badge top-left: "100% Pure" / "Stone Ground" / "Farm Direct" etc.
- Category label: Small pill tag (Atta / Besan / Dal)
- Product name: Playfair Bold 22px
- Available sizes: Small tags row (500g / 1kg / 5kg / 10kg)
- CTA: "View Details →" — Red text link with arrow icon

**Filter JS:** Vanilla JS, data-category attribute filtering with smooth fade

---

### SECTION 3 — QUALITY ASSURANCE STRIP

```
┌──────────────────────────────────────────────────────────────┐
│  [Dark strip, 1 row, 4 icons+text]                            │
│                                                               │
│  🌾 Farm Sourced   🔬 Lab Tested   🚫 No Preservatives   🏆 ISI Certified │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

---

---

## PAGE 3: PRODUCT DETAIL (product-detail.html)

---

### SECTION 1 — PRODUCT HERO (Split Layout)

```
┌──────────────────────────────────────────────────────────────┐
│                                                               │
│   [LARGE PLACEHOLDER]          Product Name                  │
│   Product Image Area           (e.g., Whole Wheat Atta)      │
│   Warm gradient bg +           ════════════════════          │
│   wheat icon centered           ⭐⭐⭐⭐⭐  (4.9/5)           │
│   Border: 2px golden dashed                                  │
│                                Available Sizes:              │
│                                [500g] [1kg] [2kg] [5kg]      │
│                                (pill size selector)          │
│                                                               │
│                                [✓] 100% Pure Grain           │
│                                [✓] No Preservatives          │
│                                [✓] Freshly Milled            │
│                                [✓] Direct Farm Sourced       │
│                                                               │
│                                [📞 Enquire Now]              │
│                                [💬 WhatsApp Us]              │
│                                                               │
└──────────────────────────────────────────────────────────────┘
```

---

### SECTION 2 — PRODUCT DESCRIPTION + SPECS

```
Tabs: [Overview] [Nutritional Info] [How to Use] [Storage]

Overview:
  Long description of product, heritage, quality story

Nutritional Info:
  Table: Calories / Protein / Fat / Carbs / Fiber per 100g

How to Use:
  Step-based usage with icons

Storage:
  Tips with icons (Tabler: container, fridge, sun-off)
```

---

### SECTION 3 — RELATED PRODUCTS

4 cards of similar/complementary products (same card design as products grid)

---

### SECTION 4 — WHY CHOOSE THIS (Feature Grid)

3 feature blocks specific to the product category

---

---

## PAGE 4: OUR STORY (our-story.html)

---

### SECTION 1 — STORY HERO

```
Full-width banner with placeholder (family/founders image)
Large headline: "A Story of *Purity*" 
Subtitle: Hindi tagline
Breadcrumb: Home / Our Story
```

---

### SECTION 2 — BRAND ORIGIN (Long-form with drop cap)

```
┌──────────────────────────────────────────────────────────────┐
│                                                               │
│   [PLACEHOLDER — vintage feel,    THE BEGINNING              │
│    sepia-toned gradient]          ════════════               │
│                                                               │
│                                   D ata saal pehle...        │
│                                   (drop cap D, oversized      │
│                                    Playfair 120px, red)       │
│                                                               │
│                                   Brand story paragraphs,    │
│                                   DM Sans 17px, generous     │
│                                   line-height                │
└──────────────────────────────────────────────────────────────┘
```

---

### SECTION 3 — BRAND VALUES (3 Pillars)

```
3 large icon + title + paragraph blocks, horizontal on desktop, stacked mobile:
[🌾 Purity]   [🤝 Trust]   [❤️ Family First]
```

---

### SECTION 4 — MILESTONE TIMELINE

```
Horizontal scrolling timeline (mobile: vertical):

  2008 ──── 2012 ──── 2016 ──── 2020 ──── 2024
  Founded   First     10,000    Regional  50,000+
            Retail    Families  Expansion Families
```

---

### SECTION 5 — LEADERSHIP (Same component as Home Section 6)

Repeated here with more copy — full bios visible

---

---

## PAGE 5: LEADERSHIP (leadership.html)

---

### SECTION 1 — HERO

```
Dark hero banner
"THE PEOPLE BEHIND *DOUBLE TRISHUL*"
"हमारी टीम — हमारी ताकत"
Subtle grain texture overlay
```

---

### SECTION 2 — FOUNDER PROFILES (3 leaders, featured layout)

**Layout:** Each founder gets alternating full-width split section

```
FOUNDER 1:
┌─────────────────────────────────────────────┐
│  [LARGE PLACEHOLDER AVATAR]    Name          │
│  160px+ circle, golden ring    Role Title    │
│                                ════════      │
│                                Longer bio    │
│                                paragraph     │
│                                              │
│                                "Their vision │
│                                 quote here"  │
│                                              │
│                                [ri-linkedin  │
│                                 icon link]   │
└─────────────────────────────────────────────┘

FOUNDER 2: (image on right)
FOUNDER 3: (image on left again)
```

---

### SECTION 3 — TEAM VALUES / CULTURE STRIP

4 short value pillars with icons + 1-line text

---

---

## PAGE 6: RECIPES (recipes.html)

---

### SECTION 1 — RECIPES HERO

```
Warm cream hero
"NOURISHING *RECIPES*"
"हमारे आटे से बने पकवान"
Category filter pills: [All] [Roti] [Snacks] [Sweets] [Special]
```

---

### SECTION 2 — RECIPE GRID

```
3-column grid (desktop), 2 (tablet), 1 (mobile)

┌─────────────────────┐
│ [PLACEHOLDER IMAGE] │   ← recipe photo placeholder
│ Category Tag        │
│ ⏱ 30 min  [Easy]   │
│                     │
│ Recipe Name         │   ← Playfair 22px
│ One line desc       │
│                     │
│ [Read Recipe →]     │
└─────────────────────┘
```

**Recipe List:**
1. Soft Phulka Roti — Whole Wheat Atta
2. Crispy Besan Chilla — Chana Besan
3. Dal Tadka — Chana Dal
4. Besan Ladoo — Chana Besan
5. Aloo Paratha — Whole Wheat Atta
6. Moong Dal Halwa — Moong Dal

---

---

## PAGE 7: CONTACT (contact.html)

---

### SECTION 1 — CONTACT HERO

```
Red gradient hero
"GET IN *TOUCH*"
"हमसे जुड़ें"
```

---

### SECTION 2 — CONTACT SPLIT (Info + Form Placeholder)

```
┌──────────────────────────────────────────────────────────────┐
│  CONTACT INFO              │  ENQUIRY FORM (HTML form)        │
│  ──────────────            │  ────────────────────────        │
│                            │                                  │
│  📍 Agra, UP, India        │  Name: [__________________]      │
│                            │                                  │
│  📞 +91 XXXXX XXXXX        │  Phone: [_________________]      │
│                            │                                  │
│  ✉️  info@...              │  Message: [_______________]      │
│                            │           [               ]      │
│  ⏰ Mon-Sat 9AM-7PM        │                                  │
│                            │  [Send Enquiry]                  │
│  [💬 WhatsApp: Order Now]  │                                  │
└──────────────────────────────────────────────────────────────┘
```

**Form note:** `<form>` static HTML — not connected to backend (informational site). Can add Formspree/Netlify forms later.

---

### SECTION 3 — MAP PLACEHOLDER

```
┌──────────────────────────────────────────────────────────────┐
│  [Google Maps Embed Placeholder]                              │
│  bg: dark gradient + map pin icon (Tabler) centered           │
│  "We're in Agra, Uttar Pradesh"                               │
│  [Open in Google Maps →]                                      │
└──────────────────────────────────────────────────────────────┘
```

---

### SECTION 4 — DISTRIBUTION ENQUIRY CTA

```
Dark section
"BECOME A *DISTRIBUTOR*"
"अपने क्षेत्र में डबल त्रिशूल का वितरक बनें"

[📞 Call for Wholesale] [💬 WhatsApp]
```

---

---

## PAGE 8: 404 ERROR (404.html)

---

```
┌──────────────────────────────────────────────────────────────┐
│                                                               │
│         [DOUBLE TRISHUL LOGO]                                │
│                                                               │
│              4  0  4                                          │
│     (Huge Playfair 200px, red-golden gradient)                │
│                                                               │
│     Oops! यह पेज नहीं मिला                                   │
│     The page you're looking for doesn't exist.               │
│                                                               │
│          [🏠 Back to Home]                                    │
│                                                               │
└──────────────────────────────────────────────────────────────┘
bg: Cream, minimal, centered
```

---

---

## PLACEHOLDER SPECIFICATIONS SUMMARY

| Location | Placeholder Content | Icon Used |
|----------|-------------------|-----------|
| Hero Slide 1 | Gradient `#E8B84B→#C8102E` | Tabler `ti-wheat` 80px |
| Hero Slide 2 | Gradient `#C8102E→#1A1008` | Tabler `ti-home-heart` 80px |
| Hero Slide 3 | Gradient `#2C1A0E→#E8B84B` | Tabler `ti-leaf` 80px |
| Atta Product | Gradient warm wheat | Tabler `ti-wheat` 60px |
| Besan Product | Gradient warm amber | Tabler `ti-grain` 60px |
| Dal Product | Gradient orange-brown | Tabler `ti-circle-dot` 60px |
| Maida Product | Gradient light cream | Tabler `ti-wind` 60px |
| Team Avatar | Gradient `#C8102E→#E8B84B` | Tabler `ti-user-circle` 64px |
| Story Image | Sepia gradient | Tabler `ti-photo` 48px |
| Process Images | Step-specific gradients | Step-relevant Tabler icon |
| Recipe Cards | Food-warm gradient | Lucide `chef-hat` 48px |
| Map Section | Dark grid gradient | Tabler `ti-map-pin` 48px |

---

## ANIMATION SEQUENCE REFERENCE

| Trigger | Animation | Duration | Library |
|---------|-----------|----------|---------|
| Page load | Logo bounce in | 0.8s | GSAP |
| Scroll to section | Fade-up children | 0.6s stagger 0.1s | AOS |
| Stats in view | Count-up numbers | 2s ease | GSAP |
| Hero slide change | Text word stagger | 0.6s | GSAP |
| Card hover | Lift + glow | 0.3s | CSS |
| Nav hover | Underline slide | 0.25s | CSS |
| Button hover | Shimmer sweep | 0.4s | CSS |
| Feature cards | Alternating slide | 0.7s | GSAP ScrollTrigger |
| Process sections | Left/right reveal | 0.8s | AOS |
| Timeline | Sequential fade | 0.4s stagger | AOS |

---

*Document prepared for: Double Trishul Foods Brand Website*
*Reference: Nilkanth Foods India (UX flow reference only)*
*Design PRD + TRD companion documents also available*
