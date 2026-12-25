/**
 * Double Trishul Foods — Products Page 2 Lightweight 60fps Controller
 * - Lucide icons, sticky header, native <dialog> mobile drawer
 * - Instant zero-reload filtering by Range, Category, Search & Sort
 * - Live dynamic category counts + URL query sync (history.replaceState)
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
    drawer.addEventListener('click', (e) => { if (e.target === drawer) closeDrawer(); });
    drawer.addEventListener('close', () => openBtn.setAttribute('aria-expanded', 'false'));
  }

  // 3. Live Product Catalog Filtering & Sorting
  const grid = document.getElementById('p2Grid');
  if (!grid) return;

  const cards = Array.from(grid.querySelectorAll('.p2-card'));
  const rangeBtns = Array.from(document.querySelectorAll('[data-p2-range]'));
  const catBtns = Array.from(document.querySelectorAll('[data-p2-cat]'));
  const searchInput = document.getElementById('p2SearchInput');
  const searchClear = document.getElementById('p2SearchClear');
  const sortSelect = document.getElementById('p2SortSelect');
  const resetBtns = Array.from(document.querySelectorAll('[data-p2-reset]'));
  const emptyBox = document.getElementById('p2EmptyState');
  const resTitle = document.getElementById('p2ResultsTitle');
  const resDesc = document.getElementById('p2ResultsDesc');
  const resCount = document.getElementById('p2ResultsCount');

  const metaMap = window.P2_CAT_META || {};
  const heroMap = window.P2_HEROES || {};
  const initState = window.P2_INIT || { range: 'all', category: 'all', q: '' };

  const heroSec = document.getElementById('p2-hero');
  const heroImg = document.getElementById('p2HeroImg');
  const heroEyebrow = document.getElementById('p2HeroEyebrow');
  const heroT1 = document.getElementById('p2HeroT1');
  const heroT2 = document.getElementById('p2HeroT2');
  const heroDesc = document.getElementById('p2HeroDesc');
  const heroStatCount = document.getElementById('p2HeroStatCount');
  const heroStatCats = document.getElementById('p2HeroStatCats');
  const heroStatRangeVal = document.getElementById('p2HeroStatRangeVal');
  const heroStatRangeLabel = document.getElementById('p2HeroStatRangeLabel');

  let state = {
    range: initState.range || 'all',
    category: initState.category || 'all',
    q: (initState.q || '').trim().toLowerCase(),
    sort: 'default',
  };

  const syncUrl = () => {
    try {
      const params = new URLSearchParams();
      if (state.range !== 'all') params.set('range', state.range);
      if (state.category !== 'all') params.set('category', state.category);
      if (state.q !== '') params.set('q', state.q);
      const qs = params.toString();
      const nextUrl = window.location.pathname + (qs ? `?${qs}` : '') + (window.location.hash || '');
      window.history.replaceState(null, '', nextUrl);
    } catch (_) {}
  };

  const syncHero = () => {
    const h = heroMap[state.range] || heroMap.all;
    if (!h) return;
    if (heroSec) {
      heroSec.classList.toggle('is-range-hero', !!h.fullbleed);
      heroSec.classList.toggle('is-normal', state.range === 'normal');
      heroSec.classList.toggle('is-premium', state.range === 'premium');
    }
    if (heroEyebrow) heroEyebrow.textContent = h.eyebrow || '';
    if (heroT1) heroT1.textContent = h.title_1 || '';
    if (heroT2) heroT2.textContent = h.title_2 || '';
    if (heroDesc) heroDesc.textContent = h.desc || '';
    if (heroStatCount) heroStatCount.textContent = h.count || '';
    if (heroStatCats) heroStatCats.textContent = h.cats || '';
    if (heroStatRangeVal) heroStatRangeVal.textContent = h.range_val || '';
    if (heroStatRangeLabel) heroStatRangeLabel.textContent = h.range_label || '';
    if (heroImg && h.img && heroImg.getAttribute('src') !== h.img) {
      heroImg.classList.add('is-swapping');
      const nextSrc = h.img;
      const done = () => heroImg.classList.remove('is-swapping');
      heroImg.addEventListener('load', done, { once: true });
      heroImg.addEventListener('error', done, { once: true });
      heroImg.setAttribute('src', nextSrc);
      heroImg.setAttribute('alt', h.alt || '');
    }
  };

  const KEEP_EMPTY_STD = new Set(['bran', 'daliya']);

  const updateCountsAndCats = () => {
    const byRange = cards.filter((c) => state.range === 'all' || c.dataset.range === state.range);
    const catTotals = { all: byRange.length };
    byRange.forEach((c) => {
      const k = c.dataset.cat || 'pulses';
      catTotals[k] = (catTotals[k] || 0) + 1;
    });
    if (state.range !== 'all' && state.category !== 'all' && !(state.range === 'normal' && KEEP_EMPTY_STD.has(state.category)) && (catTotals[state.category] || 0) === 0) {
      state.category = 'all';
    }
    catBtns.forEach((btn) => {
      const k = btn.dataset.p2Cat;
      const total = catTotals[k] || 0;
      const badge = btn.querySelector('.p2-cat-count');
      if (badge) badge.textContent = String(total);
      btn.hidden = (state.range !== 'all' && !(state.range === 'normal' && KEEP_EMPTY_STD.has(k)) && total === 0);
    });
  };

  const applyFilters = (writeUrl = true) => {
    updateCountsAndCats();
    syncHero();

    const q = state.q;
    let visible = [];

    cards.forEach((card) => {
      const matchRange = state.range === 'all' || card.dataset.range === state.range;
      const matchCat = state.category === 'all' || card.dataset.cat === state.category;
      const hay = (card.dataset.search || '');
      const matchQ = q === '' || hay.includes(q);
      const show = matchRange && matchCat && matchQ;
      card.hidden = !show;
      if (show) visible.push(card);
    });

    // Sort visible cards cleanly in DOM
    const sorted = cards.slice().sort((a, b) => {
      if (state.sort === 'az') return (a.dataset.title || '').localeCompare(b.dataset.title || '');
      if (state.sort === 'za') return (b.dataset.title || '').localeCompare(a.dataset.title || '');
      return (parseInt(a.dataset.order || '0', 10)) - (parseInt(b.dataset.order || '0', 10));
    });
    sorted.forEach((c) => grid.appendChild(c));

    // Sync active button states
    rangeBtns.forEach((b) => {
      const act = b.dataset.p2Range === state.range;
      b.classList.toggle('is-active', act);
      b.setAttribute('aria-pressed', String(act));
    });
    catBtns.forEach((b) => {
      const act = b.dataset.p2Cat === state.category;
      b.classList.toggle('is-active', act);
      b.setAttribute('aria-pressed', String(act));
    });
    if (searchClear) searchClear.classList.toggle('is-visible', q !== '');

    const meta = metaMap[state.category] || { title: 'All Food Products', desc: 'Complete Double Trishul range across both regular and Premium packs.' };
    if (resTitle) {
      let label = meta.title;
      if (state.range === 'normal') label += ' · Standard Range';
      else if (state.range === 'premium') label += ' · Premium Range';
      resTitle.textContent = label;
    }
    if (resDesc) {
      resDesc.textContent = q !== '' ? `Showing matches for "${q}".` : meta.desc;
    }
    if (resCount) {
      resCount.textContent = `${visible.length} ${visible.length === 1 ? 'product' : 'products'}`;
    }
    if (emptyBox) {
      emptyBox.classList.toggle('is-visible', visible.length === 0);
    }

    if (writeUrl) syncUrl();
  };

  rangeBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      state.range = btn.dataset.p2Range || 'all';
      applyFilters(true);
    });
  });

  catBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      const next = btn.dataset.p2Cat || 'all';
      // Clicking active category pill toggles back to all products in the current range
      state.category = (state.category === next) ? 'all' : next;
      applyFilters(true);
    });
  });

  if (searchInput) {
    searchInput.addEventListener('input', () => {
      state.q = searchInput.value.trim().toLowerCase();
      applyFilters(true);
    });
  }

  if (searchClear && searchInput) {
    searchClear.addEventListener('click', () => {
      searchInput.value = '';
      state.q = '';
      applyFilters(true);
      searchInput.focus();
    });
  }

  if (sortSelect) {
    sortSelect.addEventListener('change', () => {
      state.sort = sortSelect.value || 'default';
      applyFilters(false);
    });
  }

  resetBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      state.range = (state.range === 'premium') ? 'premium' : 'normal';
      state.category = 'all';
      state.q = '';
      state.sort = 'default';
      if (searchInput) searchInput.value = '';
      if (sortSelect) sortSelect.value = 'default';
      applyFilters(true);
    });
  });

  applyFilters(false);
})();
