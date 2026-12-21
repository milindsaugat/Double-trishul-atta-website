/**
 * 🔱 DOUBLE TRISHUL FOODS — MAIN INITIALIZER & UNIFIED SMOOTH SCROLL
 */

function initGlobalSmoothScroll() {
  const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (prefersReduced || typeof Lenis === 'undefined') {
    return null;
  }

  const lenis = new Lenis({
    duration: 1.15,
    easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
    orientation: 'vertical',
    gestureOrientation: 'vertical',
    smoothWheel: true,
    wheelMultiplier: 0.78,
    touchMultiplier: 1.2,
    prevent: (node) => {
      if (!node) return false;
      if (document.querySelector('dialog[open], .dt-modal-overlay.active, .dt-mobile-overlay.active')) {
        return true;
      }
      return Boolean(
        node.closest('[data-lenis-prevent], .dt-modal-box, .dt-filter-drawer, .dt-nav-drawer, .dt-mobile-overlay, .dt-mobile-menu, .dt-mega-dropdown')
      );
    }
  });

  window.dtLenis = lenis;

  if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
    gsap.registerPlugin(ScrollTrigger);
    lenis.on('scroll', ScrollTrigger.update);
    gsap.ticker.add((time) => {
      lenis.raf(time * 1000);
    });
    gsap.ticker.lagSmoothing(0);
  } else {
    const raf = (time) => {
      lenis.raf(time);
      requestAnimationFrame(raf);
    };
    requestAnimationFrame(raf);
  }

  // Uniform smooth anchor scrolling for same-page #links
  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href^="#"]');
    if (!link) return;
    const hash = link.getAttribute('href');
    if (!hash || hash === '#') return;
    const target = document.querySelector(hash);
    if (!target) return;

    e.preventDefault();
    lenis.scrollTo(target, { offset: -96, duration: 1.1 });
  });

  window.addEventListener('load', () => {
    lenis.resize();
    if (typeof ScrollTrigger !== 'undefined') {
      ScrollTrigger.refresh();
    }
  });

  return lenis;
}

document.addEventListener('DOMContentLoaded', () => {
  // 0. Initialize Unified Website Smooth Scroll (Lenis + GSAP Sync)
  initGlobalSmoothScroll();

  // 1. Initialize Navbar
  if (typeof initNavbar === 'function') {
    initNavbar();
  }

  // 2. Initialize Hero Slider
  if (typeof initHeroSlider === 'function') {
    initHeroSlider();
  }

  // 3. Initialize Animations & AOS
  if (typeof initAnimations === 'function') {
    initAnimations();
  }

  // 4. Initialize Stat Counters
  if (typeof initCounters === 'function') {
    initCounters();
  }

  // 5. Initialize Product Filters & Details
  if (typeof initProductFiltering === 'function') {
    initProductFiltering();
  }
  if (typeof initProductDetailPage === 'function') {
    initProductDetailPage();
  }

  // 6. Initialize Recipes
  if (typeof initRecipesPage === 'function') {
    initRecipesPage();
  }

  // 7. Initialize Contact Forms
  if (typeof initContactPage === 'function') {
    initContactPage();
  }

  // 8. Initialize FAQ Accordions
  if (typeof DTUtils !== 'undefined' && typeof DTUtils.initFaqAccordion === 'function') {
    DTUtils.initFaqAccordion();
  }

  // 9. Render Lucide Icons if loaded
  if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
    lucide.createIcons();
  }
});
