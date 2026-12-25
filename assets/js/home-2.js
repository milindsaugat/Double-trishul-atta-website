/**
 * Double Trishul Foods — Home Page 2 Lightweight 60fps Interactive Controller
 * - Zero scroll-jank / zero forced reflow loops
 * - Sticky header state toggle
 * - Native <dialog> mobile drawer
 * - Accessible WAI-ARIA Tabs (Why Double Trishul)
 * - Smooth GPU-composited one-card-at-a-time Product Slider (← / → arrows, gentle 3.6s auto-slide,
 *   zero edge blur, zero dots, zero pause button, instant All / Everyday / Premium filtering)
 * - Smooth Recipes Carousel + WCAG Pause/Play control
 * - Reviews Switcher + WCAG Pause/Play control
 */

(() => {
  'use strict';

  const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  const PAUSE_ICON = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="6" y="4" width="4" height="16"/><rect x="14" y="4" width="4" height="16"/></svg>';
  const PLAY_ICON = '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="6 4 20 12 6 20 6 4"/></svg>';

  if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
    lucide.createIcons();
  }

  // 1. Lightweight rAF-coalesced Sticky Header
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

  // 2b. Synchronized Full-Width Hero Slider (controller-free: always auto-scrolls every 4.2s + mouse drag, touch swipe & trackpad wheel)
  const heroRoot = document.getElementById('h2HeroSlider');
  const heroShell = document.getElementById('h2-hero');
  const heroTrack = document.getElementById('h2HeroSlides');
  if (heroRoot) {
    const heroSlides = Array.from(heroRoot.querySelectorAll('.h2-hero-slide'));
    const heroCopies = Array.from(document.querySelectorAll('[data-hero-copy]'));
    const HERO_INTERVAL = 4200;

    if (heroSlides.length > 1) {
      let hIdx = 0;
      let hDragging = false;
      let hTimer = null;
      let wheelCooldown = false;

      const goHero = (nextIdx) => {
        hIdx = (nextIdx + heroSlides.length) % heroSlides.length;
        heroSlides.forEach((s, i) => {
          const active = i === hIdx;
          s.classList.toggle('is-active', active);
          s.setAttribute('aria-hidden', String(!active));
        });
        heroCopies.forEach((c, i) => {
          const active = i === hIdx;
          c.classList.toggle('is-active', active);
          c.setAttribute('aria-hidden', String(!active));
          c.querySelectorAll('a, button').forEach((el) => {
            if (active) el.removeAttribute('tabindex');
            else el.setAttribute('tabindex', '-1');
          });
        });
      };

      const restartHeroTimer = () => {
        clearInterval(hTimer);
        if (!hDragging && !document.hidden) {
          hTimer = setInterval(() => goHero(hIdx + 1), HERO_INTERVAL);
        }
      };

      const dragTarget = heroShell || heroRoot;
      let startX = 0;
      let startY = 0;
      let lastX = 0;
      let pointerId = null;
      let tracking = false;
      let pointerType = 'mouse';

      // Prevent native ghost image dragging so mouse-drag works smoothly
      dragTarget.addEventListener('dragstart', (e) => e.preventDefault());

      const finishDrag = (endX) => {
        if (!tracking) return;
        const wasDragging = hDragging;
        const dx = endX - startX;
        tracking = false;
        hDragging = false;
        if (wasDragging) dragTarget.classList.remove('is-dragging');
        if (Math.abs(dx) >= 42 && (pointerType === 'mouse' || wasDragging)) {
          goHero(dx < 0 ? hIdx + 1 : hIdx - 1);
        }
        pointerId = null;
        if (wasDragging || pointerType === 'mouse') restartHeroTimer();
      };

      // Pointer Events: mouse drags immediately; touch/pen never hijacks vertical page scroll
      dragTarget.addEventListener('pointerdown', (e) => {
        if (e.pointerType === 'mouse' && e.button !== 0) return;
        if (e.target.closest('a, button')) return;
        tracking = true;
        pointerType = e.pointerType || 'mouse';
        pointerId = e.pointerId;
        startX = e.clientX;
        startY = e.clientY;
        lastX = e.clientX;
        if (pointerType === 'mouse') {
          hDragging = true;
          dragTarget.classList.add('is-dragging');
          clearInterval(hTimer);
          if (typeof dragTarget.setPointerCapture === 'function') {
            try { dragTarget.setPointerCapture(e.pointerId); } catch (_) {}
          }
        }
      }, { passive: true });

      dragTarget.addEventListener('pointermove', (e) => {
        if (!tracking || e.pointerId !== pointerId) return;
        lastX = e.clientX;
        if (!hDragging && pointerType !== 'mouse') {
          const dx = Math.abs(e.clientX - startX);
          const dy = Math.abs(e.clientY - startY);
          if (dy > 10 && dy >= dx) {
            // Vertical scroll intent: hand right back to native compositor scrolling
            tracking = false;
            pointerId = null;
            return;
          }
          if (dx > 12 && dx > dy * 1.2) {
            hDragging = true;
            dragTarget.classList.add('is-dragging');
            clearInterval(hTimer);
          }
        }
      }, { passive: true });

      dragTarget.addEventListener('pointerup', (e) => {
        if (e.pointerId !== pointerId) return;
        finishDrag(e.clientX);
      }, { passive: true });

      dragTarget.addEventListener('pointercancel', () => finishDrag(lastX), { passive: true });

      // Horizontal mouse-wheel / trackpad two-finger swipe (never blocks vertical scrolling)
      dragTarget.addEventListener('wheel', (e) => {
        if (wheelCooldown) return;
        if (Math.abs(e.deltaX) > Math.abs(e.deltaY) && Math.abs(e.deltaX) > 22) {
          wheelCooldown = true;
          goHero(e.deltaX > 0 ? hIdx + 1 : hIdx - 1);
          restartHeroTimer();
          setTimeout(() => { wheelCooldown = false; }, 650);
        }
      }, { passive: true });

      // Keyboard Left/Right navigation when hero is focused
      dragTarget.addEventListener('keydown', (e) => {
        if (e.key === 'ArrowRight') { goHero(hIdx + 1); restartHeroTimer(); }
        else if (e.key === 'ArrowLeft') { goHero(hIdx - 1); restartHeroTimer(); }
      });

      document.addEventListener('visibilitychange', restartHeroTimer);
      restartHeroTimer();
    }
  }

  // 3. Accessible Why Double Trishul Tabs
  const tablist = document.getElementById('h2CraftTablist');
  if (tablist) {
    const tabs = Array.from(tablist.querySelectorAll('[role="tab"]'));
    const panels = Array.from(document.querySelectorAll('#h2CraftPanels [role="tabpanel"]'));

    const activateTab = (nextTab, moveFocus = false) => {
      if (!nextTab) return;
      const targetId = nextTab.getAttribute('data-panel');
      tabs.forEach((t) => {
        const isSelected = t === nextTab;
        t.setAttribute('aria-selected', String(isSelected));
        t.setAttribute('tabindex', isSelected ? '0' : '-1');
      });
      panels.forEach((p) => {
        const isActive = p.id === targetId;
        if (isActive) {
          p.removeAttribute('hidden');
          p.setAttribute('tabindex', '0');
        } else {
          p.setAttribute('hidden', 'until-found');
          p.removeAttribute('tabindex');
        }
      });
      nextTab.scrollIntoView({ block: 'nearest', inline: 'nearest' });
      if (moveFocus) nextTab.focus();
    };

    tabs.forEach((tab, idx) => {
      tab.addEventListener('click', () => activateTab(tab, false));
      tab.addEventListener('keydown', (e) => {
        let nextIdx = null;
        if (e.key === 'ArrowRight') nextIdx = (idx + 1) % tabs.length;
        else if (e.key === 'ArrowLeft') nextIdx = (idx - 1 + tabs.length) % tabs.length;
        else if (e.key === 'Home') nextIdx = 0;
        else if (e.key === 'End') nextIdx = tabs.length - 1;
        if (nextIdx !== null) {
          e.preventDefault();
          activateTab(tabs[nextIdx], true);
        }
      });
    });

    panels.forEach((panel) => {
      panel.addEventListener('beforematch', () => {
        const matchTab = tabs.find((t) => t.getAttribute('data-panel') === panel.id);
        if (matchTab) activateTab(matchTab, false);
      });
    });
  }

  // 4. Smooth One-Card-At-A-Time GPU Product Slider (← / → arrows, gentle 3.6s auto-slide, ZERO blur/dots)
  const prodCarousel = document.getElementById('h2ProductCarousel');
  const prodTrack = document.getElementById('h2ProdStepTrack');
  const prodPrev = document.getElementById('h2ProdPrev');
  const prodNext = document.getElementById('h2ProdNext');
  const filterBtns = Array.from(document.querySelectorAll('.h2-filter-pill[data-range-filter]'));

  if (prodCarousel && prodTrack) {
    const masterSlides = Array.from(prodTrack.children).map((el) => el.cloneNode(true));
    let activeCount = masterSlides.length;
    let currentIdx = 0;
    let isBusy = false;
    let isHovered = false;
    let autoTimer = null;

    const getStepPx = () => {
      const first = prodTrack.children[0];
      if (!first) return 0;
      const gap = parseFloat(window.getComputedStyle(prodTrack).gap) || 20;
      return first.getBoundingClientRect().width + gap;
    };

    const setTrackX = (idx, animate = true) => {
      const step = getStepPx();
      if (animate && !reducedMotion) prodTrack.classList.add('is-animating');
      else prodTrack.classList.remove('is-animating');
      prodTrack.style.transform = `translate3d(${-(idx * step).toFixed(2)}px, 0, 0)`;
    };

    const buildTrack = (mode) => {
      const matched = masterSlides.filter((el) => mode === 'all' || el.getAttribute('data-range') === mode);
      activeCount = matched.length;
      currentIdx = 0;
      isBusy = false;

      prodTrack.classList.remove('is-animating');
      prodTrack.innerHTML = '';

      // Primary items
      matched.forEach((node) => prodTrack.appendChild(node.cloneNode(true)));

      // Append 4 leading clones for seamless forward wrap-around with zero snap jump
      if (!reducedMotion && matched.length > 1) {
        const cloneCount = Math.min(4, matched.length);
        for (let i = 0; i < cloneCount; i++) {
          const dup = matched[i].cloneNode(true);
          dup.setAttribute('aria-hidden', 'true');
          dup.querySelectorAll('a').forEach((a) => a.setAttribute('tabindex', '-1'));
          prodTrack.appendChild(dup);
        }
      }

      setTrackX(0, false);
      restartAuto();
    };

    const stepNext = () => {
      if (isBusy || activeCount <= 1) return;
      isBusy = true;
      currentIdx += 1;
      setTrackX(currentIdx, true);

      if (currentIdx >= activeCount) {
        setTimeout(() => {
          currentIdx = 0;
          setTrackX(0, false);
          isBusy = false;
        }, reducedMotion ? 0 : 640);
      } else {
        setTimeout(() => { isBusy = false; }, reducedMotion ? 0 : 640);
      }
    };

    const stepPrev = () => {
      if (isBusy || activeCount <= 1) return;
      isBusy = true;
      if (currentIdx <= 0) {
        // Jump silently to the matching cloned end, then glide backward smoothly
        currentIdx = activeCount;
        setTrackX(currentIdx, false);
        requestAnimationFrame(() => {
          requestAnimationFrame(() => {
            currentIdx = activeCount - 1;
            setTrackX(currentIdx, true);
            setTimeout(() => { isBusy = false; }, reducedMotion ? 0 : 640);
          });
        });
      } else {
        currentIdx -= 1;
        setTrackX(currentIdx, true);
        setTimeout(() => { isBusy = false; }, reducedMotion ? 0 : 640);
      }
    };

    const restartAuto = () => {
      clearInterval(autoTimer);
      if (!reducedMotion && !isHovered && !document.hidden && activeCount > 1) {
        autoTimer = setInterval(stepNext, 3600);
      }
    };

    if (prodPrev) prodPrev.addEventListener('click', () => { stepPrev(); restartAuto(); });
    if (prodNext) prodNext.addEventListener('click', () => { stepNext(); restartAuto(); });

    prodCarousel.addEventListener('mouseenter', () => { isHovered = true; clearInterval(autoTimer); });
    prodCarousel.addEventListener('mouseleave', () => { isHovered = false; restartAuto(); });
    prodCarousel.addEventListener('focusin', () => { isHovered = true; clearInterval(autoTimer); });
    prodCarousel.addEventListener('focusout', () => { isHovered = false; restartAuto(); });
    document.addEventListener('visibilitychange', restartAuto);

    let resizeTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => setTrackX(currentIdx, false), 120);
    }, { passive: true });

    filterBtns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const mode = btn.getAttribute('data-range-filter') || 'all';
        filterBtns.forEach((b) => {
          const active = b === btn;
          b.classList.toggle('is-active', active);
          b.setAttribute('aria-pressed', String(active));
        });
        buildTrack(mode);
      });
    });

    buildTrack('all');
  }

  // 5. Featured Recipes Carousel (arrows only: smooth auto-slide, pauses on hover/focus, zero dots/pause button)
  const recipeRoot = document.getElementById('h2RecipeCarousel');
  if (recipeRoot) {
    const track = recipeRoot.querySelector('.h2-carousel-track');
    const prevBtn = recipeRoot.querySelector('[data-direction="previous"]');
    const nextBtn = recipeRoot.querySelector('[data-direction="next"]');
    const slides = track ? Array.from(track.querySelectorAll('.h2-recipe-slide')) : [];

    if (track && slides.length > 0) {
      const intervalMs = 4000;
      let isHovered = false;
      let currentIdx = 0;
      let timerId = null;

      const goToSlide = (targetIdx) => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        const nextIdx = ((targetIdx % slides.length) + slides.length) % slides.length;
        const offset = Math.min(maxScroll, Math.max(0, slides[nextIdx].offsetLeft - track.offsetLeft));
        currentIdx = nextIdx;
        track.scrollTo({ left: offset, behavior: reducedMotion ? 'auto' : 'smooth' });
      };

      const stepNext = () => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        if (maxScroll <= 8) return;
        if (track.scrollLeft >= maxScroll - 16) goToSlide(0);
        else goToSlide(currentIdx + 1);
      };

      const restartTimer = () => {
        clearInterval(timerId);
        if (!reducedMotion && !isHovered && !document.hidden) {
          timerId = setInterval(stepNext, intervalMs);
        }
      };

      if (prevBtn) prevBtn.addEventListener('click', () => { goToSlide(currentIdx - 1); restartTimer(); });
      if (nextBtn) nextBtn.addEventListener('click', () => { stepNext(); restartTimer(); });

      recipeRoot.addEventListener('mouseenter', () => { isHovered = true; clearInterval(timerId); });
      recipeRoot.addEventListener('mouseleave', () => { isHovered = false; restartTimer(); });
      recipeRoot.addEventListener('focusin', () => { isHovered = true; clearInterval(timerId); });
      recipeRoot.addEventListener('focusout', () => { isHovered = false; restartTimer(); });
      document.addEventListener('visibilitychange', restartTimer);

      restartTimer();
    }
  }

  // 6. Testimonial Review Switcher (WCAG 2.2.2 Pause / Play)
  const quoteCard = document.getElementById('h2QuoteCard');
  if (quoteCard && window.H2_QUOTES && window.H2_QUOTES.length > 0) {
    const quotes = window.H2_QUOTES;
    const textEl = document.getElementById('h2QuoteText');
    const authorEl = document.getElementById('h2QuoteAuthor');
    const roleEl = document.getElementById('h2QuoteRole');
    const prevQ = document.getElementById('h2QuotePrev');
    const nextQ = document.getElementById('h2QuoteNext');
    const toggleBtn = document.getElementById('h2QuoteToggle');
    const dotsWrap = document.getElementById('h2QuoteDots');

    let qIdx = 0;
    let isPlaying = !reducedMotion;
    let timerId = null;
    const dotBtns = [];

    if (dotsWrap) {
      quotes.forEach((q, i) => {
        const dot = document.createElement('button');
        dot.type = 'button';
        dot.className = 'h2-quote-dot';
        dot.setAttribute('aria-label', `Read review ${i + 1} from ${q.author}`);
        dot.setAttribute('aria-current', i === 0 ? 'true' : 'false');
        dot.addEventListener('click', () => { showQuote(i); resetTimer(); });
        dotsWrap.appendChild(dot);
        dotBtns.push(dot);
      });
    }

    const showQuote = (idx) => {
      qIdx = (idx + quotes.length) % quotes.length;
      const item = quotes[qIdx];
      if (textEl) {
        textEl.style.opacity = '0.25';
        setTimeout(() => {
          textEl.textContent = `“${item.text}”`;
          if (authorEl) authorEl.textContent = item.author;
          if (roleEl) roleEl.textContent = item.role;
          textEl.style.opacity = '1';
        }, reducedMotion ? 0 : 120);
      }
      dotBtns.forEach((d, i) => d.setAttribute('aria-current', i === qIdx ? 'true' : 'false'));
    };

    const syncToggleIcon = () => {
      if (!toggleBtn) return;
      toggleBtn.setAttribute('aria-label', isPlaying ? 'Pause reviews rotation' : 'Play reviews rotation');
      toggleBtn.innerHTML = isPlaying ? PAUSE_ICON : PLAY_ICON;
    };

    const resetTimer = () => {
      clearInterval(timerId);
      if (isPlaying && quotes.length > 1) {
        timerId = setInterval(() => showQuote(qIdx + 1), 6000);
      }
    };

    if (prevQ) prevQ.addEventListener('click', () => { showQuote(qIdx - 1); resetTimer(); });
    if (nextQ) nextQ.addEventListener('click', () => { showQuote(qIdx + 1); resetTimer(); });
    if (toggleBtn) {
      toggleBtn.addEventListener('click', () => {
        isPlaying = !isPlaying;
        syncToggleIcon();
        resetTimer();
      });
    }

    syncToggleIcon();
    resetTimer();
  }
})();
