# 🛡️ Design & Style Preservation Law

## 1. Absolute Design System Permanence
The visual identity of **Double Trishul Foods** is frozen and canonical. 
Under NO circumstances may any agent:
- Change the color palette (Royal Crimson `#B81D24`, Antique Gold `#C59B27`, Warm Sand `#F7F3EB`, Ivory Canvas `#FCFAF7`).
- Flatten, remove, or replace the signature **1.5px dashed gold borders** (`var(--dt-gold-border)`).
- Replace the bespoke typography (`Plus Jakarta Sans`, `Marcellus`, `Tiro Devanagari Hindi`, `Space Grotesk`) with generic sans-serif fonts.
- Introduce dark/black containers, harsh neon accents, or unbranded gradients on public website pages.
- Alter the card corner radii (`--radius-card: 16px`, `--radius-pill: 9999px`) or card shadows.

## 2. No Code Bloat or Framework Override
- Do NOT inject Tailwind, Bulma, or raw Bootstrap utilities that conflict with `assets/css/components.css`, `layout.css`, and `variables.css`.
- Always reuse existing CSS classes:
  - Buttons: `.dt-btn`, `.dt-btn-primary`, `.dt-btn-secondary`, `.dt-btn-shimmer`
  - Pills: `.dt-ecommerce-pill`
  - Cards: `.dt-product-card`, `.dt-recipe-card`, `.dt-owner-card`, `.dt-craft-step`
  - Titles & Eyebrows: `.dt-section-eyebrow`, `.dt-section-title`, `.dt-hindi-tagline`, `.dt-section-desc`

## 3. Hindi Language & Cultural Authenticity
- Double Trishul is an authentic, 45-year Agra heritage food staple brand.
- Every major section must retain its Hindi subtitle / tagline (`.dt-hindi-tagline`) in clean, poetic Devanagari script.
- Ensure all PHP files and database exports maintain `utf8mb4` encoding with `JSON_UNESCAPED_UNICODE`.
- Maintain strictly 100% Pure Vegetarian Indian cuisine representation.

## 4. No WhatsApp Integration
- Strictly enforce the brand directive: **ZERO WhatsApp links/buttons anywhere on the site**.
- Use direct `tel:` phone call actions or the interactive inquiry form (`contact.php`).
