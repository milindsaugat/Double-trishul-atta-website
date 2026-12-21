/**
 * Double Trishul Foods — Product Catalogue & Detail Module
 * Handles dynamic category + range + subcategory filtering, A-Z / Z-A / Featured sorting,
 * pagination (Previous / Page Numbers / Next), removable filter chips, accessible <dialog>
 * mobile filter drawer, and product detail tabs/image switching.
 */

function initCatalogPagination() {
  const catalogGrid = document.getElementById('catalogGrid');
  if (!catalogGrid) return;

  const cards = Array.from(catalogGrid.querySelectorAll('.dt-filter-item'));
  if (!cards.length) return;

  const ITEMS_PER_PAGE = 12;
  const headingEl = document.getElementById('catalogCategoryHeading');
  const descEl = document.getElementById('catalogCategorySeoDesc');
  const countEl = document.getElementById('catalogPaginationInfo');
  const chipsEl = document.getElementById('catalogActiveChips');
  const emptyEl = document.getElementById('catalogEmptyState');
  const paginationEl = document.getElementById('catalogPaginationControls');
  const sortSelect = document.getElementById('catalogSortSelect');
  const mobileBadge = document.getElementById('dtMobileFilterBadge');

  let meta = { categories: {}, initial: { category: 'all', range: 'all', sub: '' } };
  const metaNode = document.getElementById('dtCatalogMetaJson');
  if (metaNode) {
    try {
      meta = JSON.parse(metaNode.textContent || '{}');
    } catch (_) {}
  }

  let state = {
    category: (meta.initial && meta.initial.category) || 'all',
    range: (meta.initial && meta.initial.range) || 'all',
    sub: (meta.initial && meta.initial.sub) || '',
    sort: 'featured',
    page: 1,
  };

  function parseQueryFromLocation() {
    const params = new URLSearchParams(window.location.search);
    const catParam = (params.get('category') || 'all').toLowerCase().trim();
    const rangeParam = (params.get('range') || '').toLowerCase().trim();
    const subParam = (params.get('sub') || '').toLowerCase().trim();

    let nextCat = 'all';
    let nextRange = 'all';

    if (rangeParam === 'normal' || rangeParam === 'regular') nextRange = 'normal';
    else if (rangeParam === 'premium') nextRange = 'premium';

    if (catParam === 'premium') {
      nextRange = 'premium';
      nextCat = 'all';
    } else if (catParam === 'regular' || catParam === 'normal') {
      nextRange = 'normal';
      nextCat = 'all';
    } else if (catParam === 'suji_rawa_daliya' || catParam === 'sooji_maida' || catParam === 'sooji_rawa') {
      nextCat = 'sooji_rawa';
    } else if (catParam === 'staples') {
      nextCat = 'pulses';
    } else if (catParam) {
      nextCat = catParam;
    }

    state.category = nextCat;
    state.range = nextRange;
    state.sub = subParam;
    state.page = Math.max(1, parseInt(params.get('page') || '1', 10) || 1);
  }

  function syncUrlWithState(pushHistory) {
    const url = new URL(window.location.href);
    const params = new URLSearchParams();

    if (state.category !== 'all') {
      params.set('category', state.category);
    }
    if (state.range !== 'all') {
      params.set('range', state.range);
    }
    if (state.sub) {
      params.set('sub', state.sub);
    }
    if (state.page > 1) {
      params.set('page', String(state.page));
    }

    const q = params.toString();
    const nextUrl = url.pathname + (q ? '?' + q : '') + (window.location.hash || '');
    const fn = pushHistory ? 'pushState' : 'replaceState';
    try {
      window.history[fn]({ ...state }, '', nextUrl);
    } catch (_) {}
  }

  function matchesFilters(card) {
    const tier = (card.getAttribute('data-tier') || '').toLowerCase();
    const sCat = (card.getAttribute('data-category') || '').toLowerCase();
    const legacy = (card.getAttribute('data-cat-group') || '').toLowerCase();
    const slug = (card.getAttribute('data-slug') || '').toLowerCase();

    if (state.range !== 'all' && tier !== state.range) {
      return false;
    }
    if (state.sub && slug !== state.sub) {
      return false;
    }
    if (state.category !== 'all') {
      if (state.category === 'poha_pulses') {
        if (!['poha', 'pulses', 'soya'].includes(sCat)) return false;
      } else if (sCat !== state.category && legacy !== state.category) {
        return false;
      }
    }
    return true;
  }

  function getSortedFilteredCards() {
    const filtered = cards.filter(matchesFilters);
    filtered.sort((a, b) => {
      if (state.sort === 'az') {
        return (a.getAttribute('data-title') || '').localeCompare(b.getAttribute('data-title') || '');
      }
      if (state.sort === 'za') {
        return (b.getAttribute('data-title') || '').localeCompare(a.getAttribute('data-title') || '');
      }
      return (parseInt(a.getAttribute('data-order') || '0', 10) || 0) -
             (parseInt(b.getAttribute('data-order') || '0', 10) || 0);
    });
    return filtered;
  }

  function syncSidebarAndAccordions() {
    document.querySelectorAll('[data-filter-range]').forEach((btn) => {
      const r = btn.getAttribute('data-filter-range');
      const active = r === state.range;
      btn.classList.toggle('is-active', active);
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });

    document.querySelectorAll('[data-filter-cat]').forEach((link) => {
      const c = link.getAttribute('data-filter-cat') || 'all';
      const sub = link.getAttribute('data-filter-sub') || '';
      const active = state.sub
        ? (c === state.category && sub === state.sub)
        : (c === state.category && sub === '');
      link.classList.toggle('is-active', active);
    });

    document.querySelectorAll('details[data-acc-cat]').forEach((det) => {
      const c = det.getAttribute('data-acc-cat');
      const isActive = c === state.category;
      det.classList.toggle('is-cat-active', isActive);
      if (isActive && !det.open) {
        det.open = true;
      }
    });

    const hasActiveFilter = state.category !== 'all' || state.range !== 'all' || state.sub !== '';
    document.querySelectorAll('[data-filter-clear]').forEach((btn) => {
      btn.hidden = !hasActiveFilter;
    });

    if (mobileBadge) {
      let activeCount = 0;
      if (state.category !== 'all') activeCount++;
      if (state.range !== 'all') activeCount++;
      if (state.sub) activeCount++;
      mobileBadge.textContent = String(activeCount);
      mobileBadge.hidden = activeCount === 0;
    }
  }

  function syncHeaderAndChips(filteredCount, shownStart, shownEnd) {
    const catInfo = (meta.categories && meta.categories[state.category]) ||
                    (meta.categories && meta.categories.all) ||
                    { title: 'All Double Trishul Products', desc: '' };

    let title = catInfo.title;
    let desc = catInfo.desc;

    if (state.sub) {
      const match = cards.find((c) => (c.getAttribute('data-slug') || '') === state.sub);
      if (match) {
        const titleLink = match.querySelector('.dt-cat-card-title a');
        if (titleLink) title = titleLink.textContent.trim();
      }
    } else if (state.range !== 'all') {
      const rangePrefix = state.range === 'premium' ? 'Premium Range' : 'Normal Range';
      title = state.category === 'all' ? `${rangePrefix} Products` : `${catInfo.title} — ${rangePrefix}`;
    }

    if (headingEl) headingEl.textContent = title;
    if (descEl && desc) descEl.textContent = desc;

    if (countEl) {
      if (filteredCount === 0) {
        countEl.textContent = '0 products found';
      } else if (shownStart === 1 && shownEnd === filteredCount) {
        countEl.textContent = `Showing ${filteredCount} ${filteredCount === 1 ? 'product' : 'products'}`;
      } else {
        countEl.textContent = `Showing ${shownStart}–${shownEnd} of ${filteredCount} products`;
      }
    }

    if (chipsEl) {
      chipsEl.innerHTML = '';
      const chips = [];

      if (state.range !== 'all') {
        chips.push({
          label: state.range === 'premium' ? 'Range: Premium' : 'Range: Normal',
          clear: () => { state.range = 'all'; state.page = 1; applyAndRender(true, true); },
        });
      }
      if (state.category !== 'all') {
        chips.push({
          label: `Category: ${catInfo.title}`,
          clear: () => { state.category = 'all'; state.sub = ''; state.page = 1; applyAndRender(true, true); },
        });
      }
      if (state.sub) {
        const match = cards.find((c) => (c.getAttribute('data-slug') || '') === state.sub);
        const subName = match?.querySelector('.dt-cat-card-title a')?.textContent.trim() || state.sub;
        chips.push({
          label: `Product: ${subName}`,
          clear: () => { state.sub = ''; state.page = 1; applyAndRender(true, true); },
        });
      }

      chipsEl.hidden = chips.length === 0;
      chips.forEach((ch) => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'dt-filter-chip';
        btn.innerHTML = `<span>${ch.label}</span><i class="ri-close-line" aria-hidden="true"></i>`;
        btn.addEventListener('click', ch.clear);
        chipsEl.appendChild(btn);
      });
    }
  }

  function renderPagination(totalPages) {
    if (!paginationEl) return;
    paginationEl.innerHTML = '';
    if (totalPages <= 1) return;

    const prevBtn = document.createElement('button');
    prevBtn.type = 'button';
    prevBtn.className = 'dt-pg-btn';
    prevBtn.disabled = state.page <= 1;
    prevBtn.innerHTML = '<i class="ri-arrow-left-s-line" aria-hidden="true"></i><span>Previous</span>';
    prevBtn.addEventListener('click', () => {
      state.page = Math.max(1, state.page - 1);
      applyAndRender(true, true);
    });
    paginationEl.appendChild(prevBtn);

    for (let p = 1; p <= totalPages; p++) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = `dt-pg-btn ${p === state.page ? 'is-active' : ''}`;
      btn.textContent = String(p);
      if (p === state.page) btn.setAttribute('aria-current', 'page');
      btn.addEventListener('click', () => {
        state.page = p;
        applyAndRender(true, true);
      });
      paginationEl.appendChild(btn);
    }

    const nextBtn = document.createElement('button');
    nextBtn.type = 'button';
    nextBtn.className = 'dt-pg-btn';
    nextBtn.disabled = state.page >= totalPages;
    nextBtn.innerHTML = '<span>Next</span><i class="ri-arrow-right-s-line" aria-hidden="true"></i>';
    nextBtn.addEventListener('click', () => {
      state.page = Math.min(totalPages, state.page + 1);
      applyAndRender(true, true);
    });
    paginationEl.appendChild(nextBtn);
  }

  function applyAndRender(pushHistory = false, scrollToCatalog = false) {
    const filtered = getSortedFilteredCards();
    const totalPages = Math.max(1, Math.ceil(filtered.length / ITEMS_PER_PAGE));
    if (state.page > totalPages) state.page = totalPages;
    if (state.page < 1) state.page = 1;

    const startIdx = (state.page - 1) * ITEMS_PER_PAGE;
    const endIdx = startIdx + ITEMS_PER_PAGE;

    cards.forEach((card) => card.classList.add('is-hidden'));

    // Reorder DOM nodes to match current sort order and reveal active page slice
    const frag = document.createDocumentFragment();
    filtered.forEach((card, idx) => {
      if (idx >= startIdx && idx < endIdx) {
        card.classList.remove('is-hidden');
      }
      frag.appendChild(card);
    });
    // Append remaining hidden cards cleanly after filtered nodes
    cards.forEach((card) => {
      if (!filtered.includes(card)) {
        frag.appendChild(card);
      }
    });
    catalogGrid.appendChild(frag);

    if (emptyEl) {
      emptyEl.hidden = filtered.length > 0;
    }

    const shownStart = filtered.length === 0 ? 0 : startIdx + 1;
    const shownEnd = Math.min(endIdx, filtered.length);

    syncSidebarAndAccordions();
    syncHeaderAndChips(filtered.length, shownStart, shownEnd);
    renderPagination(totalPages);
    syncUrlWithState(pushHistory);

    if (scrollToCatalog) {
      const target = document.getElementById('catalog');
      if (target) {
        const rect = target.getBoundingClientRect();
        if (rect.top < 80 || rect.top > window.innerHeight * 0.65) {
          const y = Math.max(0, Math.round(rect.top + window.scrollY - 100));
          if (window.dtLenis && typeof window.dtLenis.scrollTo === 'function') {
            window.dtLenis.scrollTo(y, { duration: 0.9 });
          } else {
            window.scrollTo({ top: y, behavior: 'smooth' });
          }
        }
      }
    }
  }

  // Range filter click handlers (Desktop & Mobile Drawer synced)
  document.addEventListener('click', (event) => {
    const rangeBtn = event.target.closest('[data-filter-range]');
    if (rangeBtn) {
      state.range = rangeBtn.getAttribute('data-filter-range') || 'all';
      state.page = 1;
      applyAndRender(true, false);
      return;
    }

    const catLink = event.target.closest('[data-filter-cat]');
    if (catLink) {
      event.preventDefault();
      state.category = catLink.getAttribute('data-filter-cat') || 'all';
      state.sub = catLink.getAttribute('data-filter-sub') || '';
      state.page = 1;
      applyAndRender(true, true);
      if (typeof closeFilterDrawer === 'function') closeFilterDrawer();
      return;
    }

    const clearBtn = event.target.closest('[data-filter-clear]');
    if (clearBtn) {
      state.category = 'all';
      state.range = 'all';
      state.sub = '';
      state.page = 1;
      applyAndRender(true, false);
    }
  });

  // Expanding a category accordion also selects that category for browsing its range
  document.querySelectorAll('details[data-acc-cat] > summary').forEach((summaryEl) => {
    summaryEl.addEventListener('click', () => {
      const det = summaryEl.parentElement;
      const catKey = det.getAttribute('data-acc-cat') || 'all';
      if (!det.open) {
        state.category = catKey;
        state.sub = '';
        state.page = 1;
        requestAnimationFrame(() => applyAndRender(true, false));
      }
    });
  });

  if (sortSelect) {
    sortSelect.addEventListener('change', () => {
      state.sort = sortSelect.value || 'featured';
      state.page = 1;
      applyAndRender(false, false);
    });
  }

  window.addEventListener('popstate', () => {
    parseQueryFromLocation();
    applyAndRender(false, false);
  });

  // --------------------------------------------------------------------------
  // Mobile Slide-In Filter Drawer (<dialog> + Scroll Snap + Fallbacks)
  // --------------------------------------------------------------------------
  const drawer = document.getElementById('dtFilterDrawer');
  const openDrawerBtn = document.getElementById('dtMobileFilterOpenBtn');
  const closeDrawerBtn = document.getElementById('dtDrawerCloseBtn');
  let closeFilterDrawer = null;

  if (drawer && openDrawerBtn && closeDrawerBtn) {
    const scroller = drawer.querySelector('.dt-drawer-scroller');
    const sheet = drawer.querySelector('.dt-drawer-sheet');

    async function openDrawer() {
      if (drawer.open) return;
      drawer.showModal();
      openDrawerBtn.setAttribute('aria-expanded', 'true');

      if (!CSS.supports('scroll-initial-target', 'nearest')) {
        scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'instant' });
        await new Promise((r) => requestAnimationFrame(() => requestAnimationFrame(r)));
      }
      scroller.scrollTo({ left: 0, behavior: 'auto' });
    }

    closeFilterDrawer = function () {
      if (!drawer.open) return;
      scroller.scrollTo({ left: scroller.offsetWidth, behavior: 'auto' });
    };

    if (!CSS.supports('animation-timeline: scroll()')) {
      scroller.addEventListener('scroll', () => {
        if (!sheet.offsetWidth) return;
        const ratio = Math.max(0, Math.min(1, 1 - scroller.scrollLeft / sheet.offsetWidth));
        drawer.style.setProperty('--drawer-backdrop', String(ratio));
      });
    }

    const visibleThreshold = 1 / Math.max(1, window.innerWidth);
    const observer = new IntersectionObserver(
      (entries) => {
        const entry = entries.at(-1);
        if (!entry) return;
        if (entry.intersectionRatio < visibleThreshold && drawer.open) {
          drawer.close();
          openDrawerBtn.setAttribute('aria-expanded', 'false');
        }
      },
      { root: drawer, threshold: [visibleThreshold, 1] }
    );
    observer.observe(sheet);

    openDrawerBtn.addEventListener('click', openDrawer);
    closeDrawerBtn.addEventListener('click', closeFilterDrawer);

    drawer.addEventListener('click', (event) => {
      if (!sheet.contains(event.target)) {
        closeFilterDrawer();
      }
    });

    drawer.addEventListener('cancel', (event) => {
      if (event.cancelable) {
        event.preventDefault();
        closeFilterDrawer();
      }
    });
  }

  // Initial load render (preserves query parameters passed from Navbar or Home)
  parseQueryFromLocation();
  applyAndRender(false, false);
}

// 2. Product Information Wisdom Tabs (Milling Secret, Nutrition, Chef Tips, Storage)
function initProductInfoTabs() {
  const tabBtns = document.querySelectorAll('.dt-tab-btn');
  const tabPanes = document.querySelectorAll('.dt-tab-pane');

  tabBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      const targetTab = btn.getAttribute('data-tab');
      tabBtns.forEach(b => b.classList.remove('active'));
      tabPanes.forEach(p => {
        p.classList.remove('active');
        p.style.display = 'none';
      });

      btn.classList.add('active');
      const pane = document.getElementById(`tab-${targetTab}`);
      if (pane) {
        pane.classList.add('active');
        pane.style.display = 'block';
      }
    });
  });
}

// 3. E-Commerce Showcase Multi-Image Thumbnail Switcher (Used on product-detail.php)
window.switchProductMainImage = function(imgUrl, thumbEl) {
  const mainImg = document.getElementById('productMainDisplayImg');
  if (mainImg) {
    mainImg.style.opacity = '0.25';
    setTimeout(() => {
      mainImg.src = imgUrl;
      mainImg.style.opacity = '1';
    }, 120);
  }
  const thumbs = document.querySelectorAll('.dt-ecom-thumb');
  thumbs.forEach(t => t.classList.remove('active'));
  if (thumbEl) thumbEl.classList.add('active');
};

// 4. Initializer
document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('catalogGrid')) {
    initCatalogPagination();
  }
  if (document.querySelector('.dt-tab-btn')) {
    initProductInfoTabs();
  }
});
