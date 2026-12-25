/**
 * Double Trishul Foods — About Page 2 Lightweight 60fps Controller
 * - Lucide monoline icons
 * - Sticky header state toggle (exact parity with home-2.php)
 * - Native <dialog> mobile drawer
 * - Lightweight IntersectionObserver timeline reveals (zero GSAP/AOS)
 */
(() => {
  'use strict';

  if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
    lucide.createIcons();
  }

  // 1. rAF-coalesced Sticky Header
  const header = document.getElementById('h2Header');
  if (header) {
    let lastScrolled = false;
    let ticking = false;
    const syncHeader = () => {
      ticking = false;
      const next = window.scrollY > 24;
      if (next !== lastScrolled) {
        lastScrolled = next;
        header.classList.toggle('is-scrolled', next);
      }
    };
    syncHeader();
    window.addEventListener('scroll', () => {
      if (!ticking) {
        ticking = true;
        requestAnimationFrame(syncHeader);
      }
    }, { passive: true });
  }

  // 2. Native <dialog> Mobile Drawer
  const drawer = document.getElementById('h2MobileDrawer');
  const openBtn = document.getElementById('h2MenuOpenBtn');
  const closeBtn = document.getElementById('h2MenuCloseBtn');

  if (drawer && openBtn && typeof drawer.showModal === 'function') {
    openBtn.addEventListener('click', () => {
      drawer.showModal();
      openBtn.setAttribute('aria-expanded', 'true');
    });

    const closeDrawer = () => {
      drawer.close();
      openBtn.setAttribute('aria-expanded', 'false');
    };

    if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
    drawer.addEventListener('click', (e) => {
      if (e.target === drawer) closeDrawer();
    });
    drawer.addEventListener('close', () => openBtn.setAttribute('aria-expanded', 'false'));
    drawer.querySelectorAll('a[href^="#"]').forEach((link) => {
      link.addEventListener('click', closeDrawer);
    });
  }

  // 3. Lightweight IntersectionObserver reveals for timeline milestones
  const tlRows = Array.from(document.querySelectorAll('.a2-tl-row'));
  if (tlRows.length > 0) {
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduced || !('IntersectionObserver' in window)) {
      tlRows.forEach((r) => r.classList.add('is-visible'));
    } else {
      const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.16, rootMargin: '0px 0px -40px 0px' });
      tlRows.forEach((r, i) => {
        if (i === 0) r.classList.add('is-visible');
        else io.observe(r);
      });
    }
  }
})();
