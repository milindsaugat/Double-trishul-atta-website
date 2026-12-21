# ⚙️ TRD — Technical Requirements Document
**Project:** Double Trishul Foods — Brand Website
**Stack:** HTML5 + CSS3 + Bootstrap 5 + Vanilla JS + GSAP + AOS
**Type:** Static Informational Website (No Backend, No Ecommerce)
**Author:** Pikachu — BCA, Uttam Group of Institutions, Agra

---

## 1. TECH STACK DECISION

### Core Stack
| Layer | Technology | Reason |
|-------|-----------|--------|
| Markup | HTML5 (semantic) | SEO, accessibility, structure |
| Styling | CSS3 + Bootstrap 5.3 | Responsive grid + custom design system |
| Interactivity | Vanilla JavaScript (ES6+) | No framework bloat for static site |
| Animation | GSAP 3.12 + AOS 2.3 | Scroll animations + timeline control |
| Slider | Swiper.js 11 | Hero slider + product carousel |
| Icons | Tabler + Remix + Heroicons + Lucide + Ionicons + Iconscout | Per-section icon mapping |
| Fonts | Google Fonts | Playfair Display, DM Sans, Space Grotesk, Tiro Devanagari Hindi |

### Why NOT React/Vue?
- No dynamic data, no state management needed
- Pure HTML is faster, more SEO-friendly for informational brand site
- Easier to maintain by non-technical team
- Serves directly from any static host (Netlify, GitHub Pages, Hostinger)

---

## 2. FILE STRUCTURE

```
double-trishul/
├── index.html                  ← Home
├── products.html               ← Products listing
├── product-detail.html         ← Single product page
├── our-story.html              ← Brand story
├── leadership.html             ← Brand owners
├── recipes.html                ← Recipe grid
├── contact.html                ← Contact + WhatsApp
├── 404.html                    ← Error page
│
├── assets/
│   ├── css/
│   │   ├── variables.css       ← CSS custom properties (tokens)
│   │   ├── base.css            ← Reset + typography
│   │   ├── components.css      ← Navbar, cards, buttons, badges
│   │   ├── animations.css      ← Custom keyframes, transitions
│   │   ├── layout.css          ← Section-specific layouts
│   │   └── responsive.css      ← Media queries
│   │
│   ├── js/
│   │   ├── main.js             ← Init all modules
│   │   ├── navbar.js           ← Sticky, scroll behavior, hamburger
│   │   ├── hero-slider.js      ← Swiper hero init
│   │   ├── animations.js       ← GSAP + AOS configs
│   │   ├── counter.js          ← Count-up animation for stats
│   │   └── utils.js            ← Shared helpers
│   │
│   ├── img/
│   │   ├── logo/
│   │   │   ├── logo.png        ← Primary logo
│   │   │   └── logo-white.svg  ← White variant for dark sections
│   │   ├── placeholder/
│   │   │   ├── hero-1.jpg      ← Placeholder hero slides
│   │   │   ├── product-atta.jpg
│   │   │   ├── product-besan.jpg
│   │   │   ├── product-dal.jpg
│   │   │   ├── team-1.jpg
│   │   │   ├── team-2.jpg
│   │   │   └── team-3.jpg
│   │   └── icons/
│   │       └── grain-texture.svg
│   │
│   └── fonts/                  ← Self-hosted fallback (optional)
│
├── components/                 ← Reusable HTML snippets (for reference)
│   ├── navbar.html
│   ├── footer.html
│   └── product-card.html
│
└── README.md
```

---

## 3. CDN DEPENDENCIES

```html
<!-- Bootstrap 5.3 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- AOS Scroll Animation -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,700&family=DM+Sans:wght@300;400;500;600;700&family=Space+Grotesk:wght@700&family=Tiro+Devanagari+Hindi&display=swap" rel="stylesheet">

<!-- Remixicon -->
<link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">

<!-- Lucide Icons (JS) -->
<script src="https://unpkg.com/lucide@latest"></script>

<!-- Ionicons -->
<script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>

<!-- Tabler Icons (via CSS) -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

<!-- GSAP -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

<!-- AOS JS -->
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
```

---

## 4. CSS ARCHITECTURE

### 4.1 CSS Custom Properties (variables.css)
```css
:root {
  /* Brand Colors */
  --dt-red:          #C8102E;
  --dt-red-dark:     #A00E26;
  --dt-gold:         #E8B84B;
  --dt-gold-dark:    #C49A2A;
  --dt-cream:        #FAF6EE;
  --dt-cream-alt:    #FDF3E0;
  --dt-terracotta:   #F0E0C8;
  --dt-black:        #1A1008;
  --dt-dark:         #2C1A0E;
  --dt-muted:        #7A5C3A;

  /* Gradients */
  --dt-hero-overlay: linear-gradient(135deg, rgba(26,16,8,0.72) 0%, rgba(26,16,8,0.2) 100%);
  --dt-brand-gradient: linear-gradient(90deg, #C8102E, #E8B84B);
  --dt-warm-gradient: linear-gradient(180deg, #FDF3E0, #F0D8B0);

  /* Typography */
  --font-display:    'Playfair Display', Georgia, serif;
  --font-hindi:      'Tiro Devanagari Hindi', serif;
  --font-body:       'DM Sans', system-ui, sans-serif;
  --font-stat:       'Space Grotesk', sans-serif;

  /* Spacing */
  --section-py:      120px;
  --section-py-md:   80px;
  --section-py-sm:   60px;

  /* Borders */
  --radius-card:     20px;
  --radius-card-sm:  12px;
  --radius-pill:     50px;
  --radius-full:     9999px;

  /* Shadows */
  --shadow-card:     0 8px 40px rgba(200,16,46,0.08);
  --shadow-card-hover: 0 20px 60px rgba(200,16,46,0.16);
  --shadow-navbar:   0 4px 30px rgba(26,16,8,0.12);

  /* Transitions */
  --transition-base: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  --transition-lift: transform 0.3s ease, box-shadow 0.3s ease;
}
```

### 4.2 Component Rules
```css
/* Navbar Pill */
.dt-navbar {
  position: fixed;
  top: 20px;
  left: 50%;
  transform: translateX(-50%);
  width: 92%;
  max-width: 1200px;
  border-radius: var(--radius-pill);
  background: rgba(250, 246, 238, 0.92);
  backdrop-filter: blur(16px);
  -webkit-backdrop-filter: blur(16px);
  box-shadow: var(--shadow-navbar);
  z-index: 1000;
  transition: var(--transition-base);
}

/* Product Card */
.dt-product-card {
  border-radius: var(--radius-card);
  overflow: hidden;
  box-shadow: var(--shadow-card);
  transition: var(--transition-lift);
  position: relative;
}
.dt-product-card::after {
  content: '';
  position: absolute;
  inset: 0;
  background: url('assets/img/icons/grain-texture.svg');
  opacity: 0.04;
  pointer-events: none;
}
.dt-product-card:hover {
  transform: translateY(-6px);
  box-shadow: var(--shadow-card-hover);
  border: 2px solid var(--dt-gold);
}

/* Gradient Text */
.dt-gradient-text {
  background: var(--dt-brand-gradient);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

/* Section Headings */
.dt-section-title {
  font-family: var(--font-display);
  font-weight: 900;
  line-height: 1.1;
}
.dt-section-title em {
  font-style: italic;
  color: var(--dt-gold);
  -webkit-text-fill-color: var(--dt-gold);
}
```

---

## 5. JAVASCRIPT MODULES

### 5.1 main.js
```javascript
// Initialize all modules after DOM ready
document.addEventListener('DOMContentLoaded', () => {
  initNavbar();
  initHeroSlider();
  initAnimations();
  initCounters();
  lucide.createIcons(); // Lucide icon render
});
```

### 5.2 hero-slider.js (Swiper)
```javascript
function initHeroSlider() {
  const heroSwiper = new Swiper('.hero-swiper', {
    loop: true,
    autoplay: { delay: 5000, disableOnInteraction: false },
    effect: 'fade',
    speed: 1000,
    pagination: {
      el: '.swiper-pagination',
      type: 'bullets', // custom styled as lines via CSS
      clickable: true
    },
    on: {
      slideChange: animateSlideText
    }
  });
}

function animateSlideText() {
  gsap.fromTo('.hero-content .animate-word',
    { opacity: 0, y: 30 },
    { opacity: 1, y: 0, stagger: 0.08, duration: 0.6, ease: 'power2.out' }
  );
}
```

### 5.3 counter.js
```javascript
function initCounters() {
  const counters = document.querySelectorAll('[data-count]');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = +entry.target.dataset.count;
        gsap.from(entry.target, {
          textContent: 0,
          duration: 2,
          snap: { textContent: 1 },
          ease: 'power1.inOut',
          onUpdate: function() {
            entry.target.textContent = Math.ceil(this.targets()[0].textContent).toLocaleString('en-IN');
          }
        });
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(c => observer.observe(c));
}
```

### 5.4 navbar.js
```javascript
function initNavbar() {
  const navbar = document.querySelector('.dt-navbar');
  window.addEventListener('scroll', () => {
    if (window.scrollY > 60) {
      navbar.classList.add('scrolled');
      // scrolled: slightly smaller, deeper shadow
    } else {
      navbar.classList.remove('scrolled');
    }
  });

  // Mobile hamburger
  const toggle = document.querySelector('.dt-nav-toggle');
  const overlay = document.querySelector('.dt-nav-overlay');
  toggle.addEventListener('click', () => {
    overlay.classList.toggle('active');
    document.body.classList.toggle('nav-open');
  });
}
```

### 5.5 animations.js (GSAP + AOS)
```javascript
function initAnimations() {
  // AOS global init
  AOS.init({
    duration: 700,
    easing: 'ease-out-cubic',
    once: true,
    offset: 80
  });

  // GSAP ScrollTrigger for hero parallax
  gsap.registerPlugin(ScrollTrigger);

  gsap.to('.hero-bg', {
    yPercent: 30,
    ease: 'none',
    scrollTrigger: {
      trigger: '.hero-section',
      start: 'top top',
      end: 'bottom top',
      scrub: true
    }
  });

  // Stagger reveal for feature cards
  gsap.fromTo('.feature-card', 
    { opacity: 0, y: 50 },
    {
      opacity: 1, y: 0, stagger: 0.15, duration: 0.7,
      scrollTrigger: {
        trigger: '.features-section',
        start: 'top 75%'
      }
    }
  );
}
```

---

## 6. PERFORMANCE STANDARDS

| Metric | Target |
|--------|--------|
| Lighthouse Performance | ≥ 90 |
| First Contentful Paint | < 1.5s |
| Largest Contentful Paint | < 2.5s |
| Total Blocking Time | < 200ms |
| Images (placeholders) | WebP format, lazy loaded |
| Font Loading | `display=swap`, preconnect |
| CSS | Single minified file in prod |
| JS | Deferred, non-blocking |

### Optimization Techniques
- All images: `loading="lazy"` + `decoding="async"`
- Hero images: `fetchpriority="high"` on first slide only
- Fonts: `<link rel="preconnect">` before stylesheet
- Critical CSS: Inline for above-the-fold content
- Bootstrap: Only import used components via custom build if needed

---

## 7. SEO STRUCTURE

```html
<!-- Every page must have: -->
<title>Double Trishul [Page] — Premium Atta, Besan & Dal | Agra</title>
<meta name="description" content="[Page-specific 150 char description]">
<meta property="og:title" content="...">
<meta property="og:image" content="assets/img/og-double-trishul.jpg">
<link rel="canonical" href="[page URL]">

<!-- Structured Data (JSON-LD) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FoodEstablishment",
  "name": "Double Trishul Foods",
  "description": "Premium atta, besan and dal brand",
  "address": { "@type": "PostalAddress", "addressLocality": "Agra" }
}
</script>
```

---

## 8. ACCESSIBILITY

- All images have descriptive `alt` text
- Color contrast ratio ≥ 4.5:1 (WCAG AA)
- Focus styles visible for keyboard navigation
- `aria-label` on icon-only buttons
- `prefers-reduced-motion` media query respected:
```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation-duration: 0.01ms !important; }
}
```
- Semantic HTML: `<header>`, `<nav>`, `<main>`, `<section>`, `<footer>`, `<article>`

---

## 9. BROWSER SUPPORT

| Browser | Min Version |
|---------|------------|
| Chrome  | 90+ |
| Firefox | 88+ |
| Safari  | 14+ |
| Edge    | 90+ |
| Mobile Chrome | Latest |
| Mobile Safari | iOS 14+ |

---

## 10. HOSTING & DEPLOYMENT

- **Recommended:** Netlify (free, HTTPS auto, CDN)
- **Alternate:** GitHub Pages (free) / Hostinger (paid, Indian hosting)
- All assets relative paths — no hardcoded URLs
- `.htaccess` for Apache redirect (custom 404 → 404.html)
- No server-side code — 100% static
