/**
 * Double Trishul Foods — Shared V2 Subpage Controller
 * Powers: quality-2.php, recipes-2.php, gallery-2.php, contact-2.php
 * - Lucide icons, sticky header, native <dialog> mobile drawer
 * - Filter tabs for Recipes & Gallery
 * - Native <dialog> Gallery Lightbox (Prev / Next / Arrow Keys / Escape)
 * - Live AJAX submission to api/submit-inquiry.php on Contact 2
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

  // 3. Generic Category Filter Tabs (Recipes 2 & Gallery 2)
  const filterGroups = Array.from(document.querySelectorAll('[data-vp-filter-group]'));
  filterGroups.forEach((group) => {
    const key = group.getAttribute('data-vp-filter-group');
    const items = Array.from(document.querySelectorAll(`[data-vp-item="${key}"]`));
    const btns = Array.from(group.querySelectorAll('[data-vp-cat]'));
    const emptyBox = document.querySelector(`[data-vp-empty="${key}"]`);

    btns.forEach((btn) => {
      btn.addEventListener('click', () => {
        const cat = btn.getAttribute('data-vp-cat') || 'all';
        let shown = 0;
        btns.forEach((b) => {
          const act = b === btn;
          b.classList.toggle('is-active', act);
          b.setAttribute('aria-pressed', String(act));
        });
        items.forEach((el) => {
          const ok = (cat === 'all' || el.getAttribute('data-cat') === cat);
          el.hidden = !ok;
          if (ok) shown++;
        });
        if (emptyBox) emptyBox.classList.toggle('is-visible', shown === 0);
      });
    });
  });

  // 4. Native <dialog> Gallery Lightbox (Keyboard + Touch-friendly)
  const lb = document.getElementById('vpLightbox');
  if (lb && typeof lb.showModal === 'function') {
    const lbImg = document.getElementById('vpLbImg');
    const lbTitle = document.getElementById('vpLbTitle');
    const lbCount = document.getElementById('vpLbCount');
    const lbClose = document.getElementById('vpLbClose');
    const lbPrev = document.getElementById('vpLbPrev');
    const lbNext = document.getElementById('vpLbNext');
    const allItems = Array.from(document.querySelectorAll('.vp-gal-item'));
    let activeList = allItems;
    let idx = 0;

    const renderLb = () => {
      const item = activeList[idx];
      if (!item || !lbImg) return;
      lbImg.src = item.getAttribute('data-img') || '';
      lbImg.alt = item.getAttribute('data-title') || '';
      if (lbTitle) lbTitle.textContent = item.getAttribute('data-title') || '';
      if (lbCount) lbCount.textContent = `${idx + 1} / ${activeList.length}`;
    };

    allItems.forEach((item) => {
      item.addEventListener('click', () => {
        activeList = allItems.filter((el) => !el.hidden);
        idx = Math.max(0, activeList.indexOf(item));
        renderLb();
        lb.showModal();
      });
    });

    const step = (dir) => {
      if (activeList.length === 0) return;
      idx = (idx + dir + activeList.length) % activeList.length;
      renderLb();
    };

    if (lbClose) lbClose.addEventListener('click', () => lb.close());
    if (lbPrev) lbPrev.addEventListener('click', () => step(-1));
    if (lbNext) lbNext.addEventListener('click', () => step(1));
    lb.addEventListener('click', (e) => { if (e.target === lb) lb.close(); });
    lb.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight') step(1);
      else if (e.key === 'ArrowLeft') step(-1);
    });
  }

  // 5. Contact 2 Live AJAX Form -> api/submit-inquiry.php
  const form = document.getElementById('vpContactForm');
  if (form) {
    const statusBox = document.getElementById('vpFormStatus');
    const submitBtn = document.getElementById('vpFormSubmit');

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (statusBox) {
        statusBox.className = 'vp-form-status';
        statusBox.textContent = '';
      }

      const fd = new FormData(form);
      const payload = Object.fromEntries(fd.entries());
      const origLabel = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
      }

      try {
        const res = await fetch('api/submit-inquiry.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (data && data.success) {
          if (statusBox) {
            statusBox.className = 'vp-form-status is-ok';
            statusBox.textContent = data.message || 'Thank you! Your inquiry has been received.';
          }
          form.reset();
        } else {
          throw new Error((data && data.message) || 'Could not send your inquiry. Please call us directly.');
        }
      } catch (err) {
        if (statusBox) {
          statusBox.className = 'vp-form-status is-err';
          statusBox.textContent = err.message || 'Something went wrong. Please call us directly.';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = origLabel;
          if (typeof lucide !== 'undefined' && typeof lucide.createIcons === 'function') {
            lucide.createIcons();
          }
        }
      }
    });
  }
  // 6. Recipe Detail: Ingredient checklist, Print & Share link
  document.querySelectorAll('.rd-ing-check').forEach((cb) => {
    cb.addEventListener('change', () => {
      const row = cb.closest('.rd-ing-item');
      if (row) row.classList.toggle('is-done', cb.checked);
    });
  });

  const printBtn = document.getElementById('rdPrintBtn');
  if (printBtn) printBtn.addEventListener('click', () => window.print());

  const shareBtn = document.getElementById('rdShareBtn');
  if (shareBtn) {
    shareBtn.addEventListener('click', async () => {
      try {
        await navigator.clipboard.writeText(window.location.href);
        const span = shareBtn.querySelector('span');
        if (span) {
          const prev = span.textContent;
          span.textContent = 'Link Copied!';
          setTimeout(() => { span.textContent = prev; }, 2200);
        }
      } catch (_) {}
    });
  }
})();
