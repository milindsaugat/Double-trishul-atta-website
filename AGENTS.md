# 🔱 Double Trishul Foods — Universal Agent Memory & Master Directive

> **Immutable Project Rules for All AI Agents**
> **Scope**: Double Trishul Foods (डबल त्रिशूल) — Agra Heritage Chakki Atta, Besan & Dals

---

## 1. 🛡️ Design & Style Permanence (NEVER CHANGE)
- **Do NOT Change or Forget the Website Design System**: The existing aesthetic, colors, fonts, margins, radii, and layouts are 100% locked.
- **Master Palette**:
  - Royal Crimson: `#B81D24` (`--dt-red`)
  - Antique Imperial Gold: `#C59B27` (`--dt-gold`)
  - Alabaster Organic Canvas: `#FCFAF7` (`--dt-canvas`)
  - Warm Pearl Sand: `#F7F3EB` (`--dt-canvas-alt`)
  - Charcoal Espresso Text: `#2C221A` (`--dt-text-heading`)
- **Card Borders**: Mandatory **1.5px dashed gold borders** (`var(--dt-gold-border)`) on cards, tables, inputs, and category pills.
- **Typography**:
  - English: `Plus Jakarta Sans`, `Marcellus`, `Space Grotesk`
  - Hindi: `Tiro Devanagari Hindi` (Preserve poetic Devanagari taglines in all sections)
- **Zero WhatsApp**: Strictly no WhatsApp buttons or icons anywhere on the site (use `tel:` direct calls or inquiry forms).
- **100% Pure Vegetarian**: Exclusively pure vegetarian Indian staple food representation.

---

## 2. ⚡ High-Speed PHP Execution Standards
- **Zero Time-Taking Process**: Work efficiently, avoid incremental guesswork, and execute tasks rapidly with instant precision.
- **Batch Verification**: Always verify pages using the local PHP CLI suite to ensure 0 fatal errors, 0 warnings, and 0 parse errors.
- **Safe Database Queries**: Use prepared PDO statements via `db_query()`, `db_fetch_one()`, and `db_fetch_all()`.
- **Environment Agnostic**: Works seamlessly across local XAMPP (`127.0.0.1:3306`, root, empty password, `double_trishul_db`) and Hostinger Cloud.
- **Missing Asset Resiliency**: Never display broken image elements. When image files are missing, automatically fall back to the themed vector icon or fetch from `https://doubletrishulatta.com/uploads/cms/`.
- **Mandatory Full Admin CMS Sync (ALWAYS)**: Whenever ANY content, heading, copy, field, icon, image, product, or recipe is changed on any public page, ALWAYS synchronize the corresponding `admin/*.php` CMS file in the exact same turn (tab titles, section headers, PHP fallback defaults, form inputs including icon/text/image fields, and JS save payloads), update the live MySQL database (`site_settings`/tables), and export `database/setup.sql` — never leave Admin CMS out of sync with the frontend.
- **1-Click Live DB Migration Sync**: After every database, CMS, product, recipe, or image-path change, automatically export the latest live local MySQL snapshot into `database/setup.sql` (verified via `dt_execute_sql_dump`) and list updated files/folders for server deployment.

---

## 3. 🎨 UI/UX Component Reference
- **Floating Pill Navbar**: `.dt-navbar` with dual logos (Double Trishul + 45 Years Seal) and right-side "Enquire Now" crimson pill.
- **Hero Swiper**: Full-bleed background from `top: 0` with dark gradient overlay and clean `5.2rem` text padding.
- **Overlapping Pillar Cards**: `.dt-pillar-card` overlapping hero banner with `-48px` negative margin.
- **Category Filter Tabs**: `.dt-ecommerce-pill` with crimson active state and item counts.
- **Product & Recipe Cards**: Elevated white surface, 16px radius, dashed gold border, and `-6px` lift transition.
- **Order CTA Banner**: Master universal banner (`includes/cta-banner.php`) synchronized across all public pages.
- **Admin CMS Dashboard**: Horizontal section tabs (`.dt-cms-section-nav`), zero popup modals, and direct inline image upload dropzones (`.dt-upload-box`).
