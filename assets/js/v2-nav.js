/**
 * Double Trishul Foods — Universal V2 Header Dropdown & Mega Menu Controller
 * - Tracks live header height into --v2-header-h so full-width mega panel sits flush
 * - Smooth desktop hover intent (130ms close delay) + click-toggle + Escape / outside click
 * - Mobile drawer Standard / Premium tab switch inside <details> accordion
 * - Safe to include alongside home-2.js, about-2.js, products-2.js
 */
(() => {
  'use strict';

  const header = document.getElementById('h2Header');
  const backdrop = document.getElementById('v2MegaBackdrop');
  const navItems = Array.from(document.querySelectorAll('.v2-nav-item'));

  let lastHeaderH = 0;
  const syncHeaderHeight = () => {
    if (!header) return;
    const h = Math.round(header.getBoundingClientRect().height);
    if (h > 40 && h !== lastHeaderH) {
      lastHeaderH = h;
      document.documentElement.style.setProperty('--v2-header-h', `${h}px`);
    }
  };
  syncHeaderHeight();
  // Zero scroll-listener reflows: update --v2-header-h only when header box actually resizes
  if (header && 'ResizeObserver' in window) {
    const ro = new ResizeObserver(syncHeaderHeight);
    ro.observe(header);
  } else {
    let resizeRaf = 0;
    window.addEventListener('resize', () => {
      if (resizeRaf) return;
      resizeRaf = requestAnimationFrame(() => {
        resizeRaf = 0;
        syncHeaderHeight();
      });
    }, { passive: true });
    if (header) header.addEventListener('transitionend', syncHeaderHeight);
  }

  if (navItems.length > 0) {
    let closeTimer = null;

    const closeAll = () => {
      clearTimeout(closeTimer);
      navItems.forEach((item) => {
        item.classList.remove('is-open');
        const btn = item.querySelector('.v2-nav-trigger');
        if (btn) btn.setAttribute('aria-expanded', 'false');
      });
      if (backdrop) backdrop.classList.remove('is-open');
    };

    const openItem = (item) => {
      clearTimeout(closeTimer);
      syncHeaderHeight();
      navItems.forEach((other) => {
        if (other !== item) {
          other.classList.remove('is-open');
          const ob = other.querySelector('.v2-nav-trigger');
          if (ob) ob.setAttribute('aria-expanded', 'false');
        }
      });
      item.classList.add('is-open');
      const btn = item.querySelector('.v2-nav-trigger');
      if (btn) btn.setAttribute('aria-expanded', 'true');
      const isMega = item.classList.contains('has-mega');
      if (backdrop) backdrop.classList.toggle('is-open', isMega);
    };

    const scheduleClose = () => {
      clearTimeout(closeTimer);
      closeTimer = setTimeout(closeAll, 140);
    };

    navItems.forEach((item) => {
      const btn = item.querySelector('.v2-nav-trigger');
      item.addEventListener('mouseenter', () => {
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
          openItem(item);
        }
      });
      item.addEventListener('mouseleave', () => {
        if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
          scheduleClose();
        }
      });
      if (btn) {
        btn.addEventListener('click', (e) => {
          e.preventDefault();
          e.stopPropagation();
          if (item.classList.contains('is-open')) closeAll();
          else openItem(item);
        });
      }
      // Keyboard focus inside mega/dropdown stays open safely
      item.addEventListener('focusout', () => {
        setTimeout(() => {
          if (!item.contains(document.activeElement)) {
            item.classList.remove('is-open');
            if (btn) btn.setAttribute('aria-expanded', 'false');
            if (backdrop && !navItems.some((ni) => ni.classList.contains('is-open') && ni.classList.contains('has-mega'))) {
              backdrop.classList.remove('is-open');
            }
          }
        }, 40);
      });
    });

    if (backdrop) backdrop.addEventListener('click', closeAll);
    document.addEventListener('click', (e) => {
      if (!e.target.closest('.v2-nav-item')) closeAll();
    });
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeAll();
    });
  }

  // Mobile Drawer: Standard vs Premium switcher inside Products <details>
  const mTabs = Array.from(document.querySelectorAll('[data-v2m-tab]'));
  const mPanels = Array.from(document.querySelectorAll('[data-v2m-panel]'));
  if (mTabs.length > 0 && mPanels.length > 0) {
    mTabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const key = tab.getAttribute('data-v2m-tab');
        mTabs.forEach((t) => {
          const act = t === tab;
          t.classList.toggle('is-active', act);
          t.setAttribute('aria-pressed', String(act));
        });
        mPanels.forEach((p) => {
          if (p.getAttribute('data-v2m-panel') === key) p.removeAttribute('hidden');
          else p.setAttribute('hidden', '');
        });
      });
    });
  }
})();
