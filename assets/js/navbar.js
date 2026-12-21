/**
 * 🔱 DOUBLE TRISHUL FOODS — NAVBAR LOGIC
 * Features:
 * - Solid Clean Luxury Floating Pill Navbar
 * - Smart Scroll Hide on Scroll & Return on Scroll Stop (Debounced)
 * - Immediate Return on Scroll Up
 * - Mobile Fullscreen Drawer with Lock & Smooth Touch
 */

function initNavbar() {
  const navbarWrapper = document.querySelector('.dt-navbar-wrapper');
  const navbar = document.querySelector('.dt-navbar');
  const navToggle = document.querySelector('.dt-nav-toggle');
  const mobileOverlay = document.querySelector('.dt-mobile-overlay');
  const mobileClose = document.querySelector('.dt-mobile-close');
  const mobileLinks = document.querySelectorAll('a.dt-mobile-link');

  // Desktop Dropdown Controllers (Products & Premium)
  const megaTriggers = Array.from(document.querySelectorAll('.dt-nav-mega-trigger[data-mega-target]'));
  const megaPanels = megaTriggers
    .map(t => ({ trigger: t, panel: document.getElementById(t.getAttribute('data-mega-target')) }))
    .filter(item => Boolean(item.panel));

  let activePair = null;
  let hoverCloseTimer = null;
  let openedViaHoverAt = 0;

  function isDesktopViewport() {
    return window.innerWidth >= 992;
  }

  function isAnyMegaOpen() {
    return activePair !== null;
  }

  function closeAllMegaMenus() {
    clearTimeout(hoverCloseTimer);
    megaPanels.forEach(({ trigger, panel }) => {
      panel.classList.remove('is-open');
      panel.setAttribute('aria-hidden', 'true');
      trigger.setAttribute('aria-expanded', 'false');
      trigger.classList.remove('is-mega-open');
    });
    activePair = null;
  }

  function openMegaMenu(pair, byHover = false) {
    if (!pair || !isDesktopViewport()) return;
    clearTimeout(hoverCloseTimer);

    if (activePair && activePair !== pair) {
      activePair.panel.classList.remove('is-open');
      activePair.panel.setAttribute('aria-hidden', 'true');
      activePair.trigger.setAttribute('aria-expanded', 'false');
      activePair.trigger.classList.remove('is-mega-open');
    }

    if (byHover && activePair !== pair) {
      openedViaHoverAt = Date.now();
    }

    pair.panel.classList.add('is-open');
    pair.panel.setAttribute('aria-hidden', 'false');
    pair.trigger.setAttribute('aria-expanded', 'true');
    pair.trigger.classList.add('is-mega-open');
    activePair = pair;

    if (navbarWrapper) navbarWrapper.classList.remove('nav-hidden');
  }

  function scheduleMegaClose() {
    clearTimeout(hoverCloseTimer);
    hoverCloseTimer = setTimeout(closeAllMegaMenus, 160);
  }

  function escapeHtml(str) {
    return String(str || '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
  }

  function renderProductTileHtml(p, isMobile) {
    const clsItem = isMobile ? 'dt-mob-mega-item' : 'dt-mega-item';
    const clsThumb = isMobile ? 'dt-mob-mega-thumb' : 'dt-mega-thumb';
    const clsName = isMobile ? 'dt-mob-mega-name' : 'dt-mega-name';
    const arrowHtml = isMobile ? '' : '<i class="ri-arrow-right-s-line dt-mega-row-arrow" aria-hidden="true"></i>';
    const imgHtml = p.image_url
      ? `<img src="${escapeHtml(p.image_url)}" alt="${escapeHtml(p.title)}" loading="lazy" decoding="async">`
      : `<span class="dt-mega-thumb-fallback"><i class="ri-shopping-bag-3-line"></i></span>`;
    return `<a href="${escapeHtml(p.url)}" class="${clsItem}"><span class="${clsThumb}">${imgHtml}</span><span class="${clsName}">${escapeHtml(p.title)}</span>${arrowHtml}</a>`;
  }

  async function refreshMegaMenuFromApi() {
    try {
      const res = await fetch('api/mega-menu-products.php', { headers: { Accept: 'application/json' } });
      const data = await res.json();
      if (!res.ok || !data.success) return;

      const normDesktop = document.getElementById('dtMegaNormalGrid');
      const premDesktop = document.getElementById('dtMegaPremiumGrid');
      const normMob = document.getElementById('dtMobNormalGrid');
      const premMob = document.getElementById('dtMobPremiumGrid');

      if (normDesktop) normDesktop.innerHTML = data.normal.map(p => renderProductTileHtml(p, false)).join('');
      if (premDesktop) premDesktop.innerHTML = data.premium.map(p => renderProductTileHtml(p, false)).join('');
      if (normMob) normMob.innerHTML = data.normal.map(p => renderProductTileHtml(p, true)).join('');
      if (premMob) premMob.innerHTML = data.premium.map(p => renderProductTileHtml(p, true)).join('');
    } catch (_) {
      // Retain existing fallback error UI
    }
  }

  if (megaPanels.length > 0) {
    megaPanels.forEach(pair => {
      pair.trigger.addEventListener('mouseenter', () => {
        if (isDesktopViewport()) openMegaMenu(pair, true);
      });
      pair.trigger.addEventListener('mouseleave', () => {
        if (isDesktopViewport()) scheduleMegaClose();
      });

      pair.panel.addEventListener('mouseenter', () => {
        if (isDesktopViewport()) clearTimeout(hoverCloseTimer);
      });
      pair.panel.addEventListener('mouseleave', () => {
        if (isDesktopViewport()) scheduleMegaClose();
      });

      pair.trigger.addEventListener('click', (e) => {
        if (!isDesktopViewport()) return;
        const canHover = window.matchMedia('(hover: hover)').matches;
        if (!canHover && activePair !== pair) {
          e.preventDefault();
          openMegaMenu(pair, false);
        }
      });
    });

    // Close when clicking outside navbar/dropdown
    document.addEventListener('click', (e) => {
      if (!isAnyMegaOpen()) return;
      if (navbarWrapper && navbarWrapper.contains(e.target)) return;
      closeAllMegaMenus();
    });

    // Close on Escape key
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && isAnyMegaOpen()) {
        const prevTrigger = activePair.trigger;
        closeAllMegaMenus();
        if (prevTrigger) prevTrigger.focus();
      }
    });

    window.addEventListener('resize', () => {
      if (!isDesktopViewport() && isAnyMegaOpen()) {
        closeAllMegaMenus();
      }
    }, { passive: true });
  }

  document.querySelectorAll('[data-mega-retry]').forEach(btn => {
    btn.addEventListener('click', refreshMegaMenuFromApi);
  });

  let lastScrollY = window.scrollY;
  let scrollStopTimer = null;
  const hideThreshold = 70;

  window.addEventListener('scroll', () => {
    const currentScrollY = window.scrollY;

    if (navbar) {
      if (currentScrollY > 40) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }

    if ((mobileOverlay && mobileOverlay.classList.contains('active')) || isAnyMegaOpen()) {
      return;
    }

    if (navbarWrapper) {
      if (currentScrollY > hideThreshold && currentScrollY > lastScrollY + 5) {
        navbarWrapper.classList.add('nav-hidden');
      } else if (currentScrollY < lastScrollY - 5 || currentScrollY <= hideThreshold) {
        navbarWrapper.classList.remove('nav-hidden');
      }
    }

    lastScrollY = currentScrollY;

    clearTimeout(scrollStopTimer);
    scrollStopTimer = setTimeout(() => {
      if (navbarWrapper) {
        navbarWrapper.classList.remove('nav-hidden');
      }
    }, 220);
  }, { passive: true });

  // Mobile Drawer Controls
  const mobileBackdrop = document.querySelector('.dt-mobile-backdrop');

  function openMobileMenu() {
    closeAllMegaMenus();
    if (mobileOverlay) {
      mobileOverlay.classList.add('active');
      mobileOverlay.setAttribute('aria-hidden', 'false');
    }
    if (mobileBackdrop) {
      mobileBackdrop.classList.add('active');
      mobileBackdrop.setAttribute('aria-hidden', 'false');
    }
    document.body.style.overflow = 'hidden';
    if (window.dtLenis && typeof window.dtLenis.stop === 'function') {
      window.dtLenis.stop();
    }
    if (navbarWrapper) navbarWrapper.classList.add('nav-hidden');
  }

  function closeMobileMenu() {
    if (mobileOverlay) {
      mobileOverlay.classList.remove('active');
      mobileOverlay.setAttribute('aria-hidden', 'true');
    }
    if (mobileBackdrop) {
      mobileBackdrop.classList.remove('active');
      mobileBackdrop.setAttribute('aria-hidden', 'true');
    }
    document.body.style.overflow = '';
    if (window.dtLenis && typeof window.dtLenis.start === 'function') {
      window.dtLenis.start();
    }
    if (navbarWrapper) navbarWrapper.classList.remove('nav-hidden');
  }

  if (navToggle && !navToggle.dataset.mobBound) {
    navToggle.dataset.mobBound = 'true';
    navToggle.addEventListener('click', openMobileMenu);
  }
  if (mobileClose && !mobileClose.dataset.mobBound) {
    mobileClose.dataset.mobBound = 'true';
    mobileClose.addEventListener('click', closeMobileMenu);
  }
  if (mobileBackdrop && !mobileBackdrop.dataset.mobBound) {
    mobileBackdrop.dataset.mobBound = 'true';
    mobileBackdrop.addEventListener('click', closeMobileMenu);
  }

  mobileLinks.forEach(link => {
    if (!link.dataset.mobBound) {
      link.dataset.mobBound = 'true';
      link.addEventListener('click', closeMobileMenu);
    }
  });
  if (mobileOverlay && !mobileOverlay.dataset.mobDelegateBound) {
    mobileOverlay.dataset.mobDelegateBound = 'true';
    mobileOverlay.addEventListener('click', (e) => {
      if (e.target.closest('.dt-mob-mega-item, .dt-mob-all-link')) {
        closeMobileMenu();
      }
    });
  }

  // Mobile Expandable Accordions (Products & Premium)
  const accToggles = Array.from(document.querySelectorAll('.dt-mobile-acc-toggle'));
  accToggles.forEach(btn => {
    if (btn.dataset.accBound) return;
    btn.dataset.accBound = 'true';
    btn.addEventListener('click', (e) => {
      e.preventDefault();
      e.stopPropagation();
      const targetId = btn.getAttribute('aria-controls');
      const panel = targetId ? document.getElementById(targetId) : null;
      if (!panel) return;

      const isCurrentlyExpanded = btn.getAttribute('aria-expanded') === 'true';
      const nextExpanded = !isCurrentlyExpanded;

      // Collapse sibling accordion so mobile menu stays tidy and accessible
      if (nextExpanded) {
        accToggles.forEach(otherBtn => {
          if (otherBtn === btn) return;
          const otherId = otherBtn.getAttribute('aria-controls');
          const otherPanel = otherId ? document.getElementById(otherId) : null;
          otherBtn.setAttribute('aria-expanded', 'false');
          if (otherPanel) {
            otherPanel.hidden = true;
            otherPanel.classList.remove('is-open');
          }
        });
      }

      btn.setAttribute('aria-expanded', String(nextExpanded));
      panel.hidden = !nextExpanded;
      panel.classList.toggle('is-open', nextExpanded);
    });
  });

  if (typeof DTUtils !== 'undefined' && typeof DTUtils.setActiveNavLink === 'function') {
    DTUtils.setActiveNavLink();
  }
}
