/**
 * 🔱 DOUBLE TRISHUL FOODS — SMOOTH SCROLL & CAROUSEL INITIALIZATIONS
 */

function initAnimations() {
  // Initialize AOS Animation Engine
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 600,
      easing: 'ease-out-cubic',
      once: true,
      offset: 30
    });
  }

  // 1. Initialize Testimonials Swiper with Top Right Navigation
  const testSwiperEl = document.querySelector('.dt-testimonial-swiper');
  if (testSwiperEl && typeof Swiper !== 'undefined') {
    new Swiper('.dt-testimonial-swiper', {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: true,
      speed: 500,
      autoHeight: false,
      autoplay: {
        delay: 4500,
        disableOnInteraction: false,
        pauseOnMouseEnter: true,
      },
      pagination: {
        el: '.testimonial-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.testimonial-next',
        prevEl: '.testimonial-prev',
      },
      breakpoints: {
        768: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        1024: {
          slidesPerView: 3,
          spaceBetween: 24,
        }
      }
    });
  }

  // 2. Initialize Home Products Swiper with Tab Filters & Responsive Breakpoints
  const homeProdSwiperEl = document.querySelector('.dt-home-product-swiper');
  if (homeProdSwiperEl && typeof Swiper !== 'undefined') {
    const swiperWrapper = homeProdSwiperEl.querySelector('.swiper-wrapper');
    const allOriginalSlides = Array.from(swiperWrapper ? swiperWrapper.children : []);

    const swiperConfig = {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: false,
      speed: 400,
      autoHeight: false,
      navigation: {
        nextEl: '.home-prod-next',
        prevEl: '.home-prod-prev',
      },
      pagination: {
        el: '.home-prod-pagination',
        clickable: true,
      },
      breakpoints: {
        768: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        992: {
          slidesPerView: 3,
          spaceBetween: 24,
        },
        1200: {
          slidesPerView: 3,
          spaceBetween: 24,
        }
      }
    };

    let homeSwiper = new Swiper('.dt-home-product-swiper', swiperConfig);

    // Home Page Tab Filtering for Slider (Dynamic Rebuild for Clean Swiper Calculations)
    const tabPills = document.querySelectorAll('.dt-home-tab-pill');
    tabPills.forEach(pill => {
      pill.addEventListener('click', () => {
        tabPills.forEach(p => p.classList.remove('active'));
        pill.classList.add('active');
        const cat = pill.getAttribute('data-category');

        if (homeSwiper && typeof homeSwiper.destroy === 'function' && !homeSwiper.destroyed) {
          homeSwiper.destroy(true, true);
        }

        if (swiperWrapper) {
          swiperWrapper.innerHTML = '';
          allOriginalSlides.forEach(slide => {
            const itemCat = slide.getAttribute('data-category');
            const itemTier = slide.getAttribute('data-tier');
            
            let matches = false;
            if (cat === 'all') {
              matches = true;
            } else if (cat === 'regular') {
              matches = (itemTier === 'regular');
            } else if (cat === 'premium') {
              matches = (itemTier === 'premium');
            } else if (cat === 'atta') {
              matches = (itemCat === 'atta');
            } else if (cat === 'sooji_maida') {
              matches = (itemCat === 'sooji_maida');
            } else if (cat === 'besan') {
              matches = (itemCat === 'besan');
            } else if (cat === 'staples') {
              matches = (itemCat === 'staples');
            } else {
              matches = (itemCat === cat);
            }

            if (matches) {
              swiperWrapper.appendChild(slide);
            }
          });
        }

        homeSwiper = new Swiper('.dt-home-product-swiper', swiperConfig);
      });
    });
  }

  // 3. Initialize Products Page Deals Swiper (if present)
  const productSwiperEl = document.querySelector('.dt-product-swiper');
  if (productSwiperEl && typeof Swiper !== 'undefined') {
    new Swiper('.dt-product-swiper', {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: true,
      speed: 400,
      autoplay: {
        delay: 4000,
        disableOnInteraction: false,
      },
      pagination: {
        el: '.product-pagination',
        clickable: true,
      },
      navigation: {
        nextEl: '.product-next',
        prevEl: '.product-prev',
      },
    });
  }

  // 4. Initialize Home Recipes Swiper with Responsive Breakpoints
  const homeRecipeSwiperEl = document.querySelector('.dt-home-recipe-swiper');
  if (homeRecipeSwiperEl && typeof Swiper !== 'undefined') {
    new Swiper('.dt-home-recipe-swiper', {
      slidesPerView: 1,
      spaceBetween: 16,
      loop: false,
      speed: 400,
      autoHeight: false,
      navigation: {
        nextEl: '.home-recipe-next',
        prevEl: '.home-recipe-prev',
      },
      pagination: {
        el: '.home-recipe-pagination',
        clickable: true,
      },
      breakpoints: {
        768: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        992: {
          slidesPerView: 3,
          spaceBetween: 24,
        }
      }
    });
  }

  // 5. Lightweight IntersectionObserver for Manufacturing & Quality Reveal
  const mqSection = document.getElementById('manufacturing-quality');
  if (mqSection) {
    const revealEls = mqSection.querySelectorAll('.dt-mq-reveal');
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || !('IntersectionObserver' in window)) {
      revealEls.forEach(el => el.classList.add('is-visible'));
    } else {
      mqSection.classList.add('dt-mq-js');
      const mqObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

      revealEls.forEach(el => mqObserver.observe(el));
    }
  }

  // 5b. Brand Heritage Section Reveal (Left Image, Upward Copy, Sequential Strip)
  const heritageSection = document.getElementById('heritage-pledge');
  if (heritageSection) {
    const herTargets = heritageSection.querySelectorAll('.dt-heritage-reveal-left, .dt-heritage-reveal-up, .dt-heritage-reveal-strip');
    const prefersReducedHer = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedHer || !('IntersectionObserver' in window)) {
      herTargets.forEach(el => el.classList.add('is-visible'));
    } else {
      heritageSection.classList.add('dt-heritage-js');
      const herObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.14, rootMargin: '0px 0px -24px 0px' });

      herTargets.forEach(el => herObserver.observe(el));
    }
  }

  // 5c. Premium Products Horizontal Slider (Wheel -> Right-to-Left + Drag + Entrance Reveal)
  const premSection = document.getElementById('premium-collection');
  if (premSection) {
    const premReveals = premSection.querySelectorAll('.dt-prem-reveal');
    const prefersReducedPrem = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReducedPrem || !('IntersectionObserver' in window)) {
      premReveals.forEach(el => el.classList.add('is-visible'));
    } else {
      premSection.classList.add('dt-prem-js');
      const premObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.12, rootMargin: '0px 0px -24px 0px' });

      premReveals.forEach(el => premObserver.observe(el));
    }

    const premScrollTrack = document.getElementById('dtPremScrollTrack');
    const premStickyStage = document.getElementById('dtPremStickyStage');
    const premTrack = document.getElementById('dtPremiumSliderTrack');

    if (premScrollTrack && premStickyStage && premTrack && !prefersReducedPrem) {
      const premCards = Array.from(premTrack.querySelectorAll('.dt-prem-card'));
      const totalCards = premCards.length;

      if (totalCards > 0) {
        premSection.classList.add('dt-prem-sticky-ready');

        let startX = 0;
        let endX = 0;
        let stepAnchorsX = [];
        let targetX = 0;
        let renderedX = 0;
        let rafId = null;

        const computeScrollBounds = () => {
          const vw = window.innerWidth;
          const vh = window.innerHeight || document.documentElement.clientHeight || 760;
          const isMobile = vw < 768;
          const firstCardWidth = premCards[0].offsetWidth || 280;
          const lastCardWidth = premCards[totalCards - 1].offsetWidth || 280;
          const trackWidth = premTrack.scrollWidth || (totalCards * firstCardWidth);
          const desktopPad = Math.max(48, Math.min(110, Math.round(vw * 0.08)));

          // Start on the right side so Card 1 enters cleanly from right and each scroll pulls next card from right
          startX = isMobile
            ? Math.round(vw - firstCardWidth * 0.90)
            : Math.round(vw - firstCardWidth - desktopPad);

          endX = isMobile
            ? Math.round(vw - trackWidth - Math.max(16, (vw - lastCardWidth) / 2))
            : Math.round(vw - trackWidth - desktopPad);

          const totalTravel = Math.max(160, startX - endX);
          stepAnchorsX = [];
          for (let i = 0; i < totalCards; i++) {
            const frac = totalCards > 1 ? i / (totalCards - 1) : 0;
            stepAnchorsX.push(startX - frac * totalTravel);
          }

          const stepScrollPx = isMobile ? 190 : 230;
          const travelPx = Math.max(1, totalCards - 1) * stepScrollPx;
          premScrollTrack.style.minHeight = `${Math.round(vh + travelPx)}px`;
        };

        // Smooth step cadence with a gentle pause plateau after each card scroll
        const mapProgressToFloatIdx = (progress) => {
          if (totalCards <= 1) return 0;
          const u = progress * (totalCards - 1);
          const k = Math.min(totalCards - 2, Math.floor(u));
          const frac = u - k;
          const dwellStart = k === 0 ? 0.03 : 0.24;
          const dwellEnd = 0.74;

          if (frac <= dwellStart) return k;
          if (frac >= dwellEnd) return k + 1;

          const t = (frac - dwellStart) / (dwellEnd - dwellStart);
          const eased = t < 0.5
            ? 4 * t * t * t
            : 1 - Math.pow(-2 * t + 2, 3) / 2;
          return k + eased;
        };

        const getTargetXFromScroll = () => {
          const rect = premScrollTrack.getBoundingClientRect();
          const vh = window.innerHeight || document.documentElement.clientHeight || 760;
          const maxScroll = Math.max(1, premScrollTrack.offsetHeight - vh);
          const scrolled = Math.min(maxScroll, Math.max(0, -rect.top));
          const progress = scrolled / maxScroll;

          const floatIdx = mapProgressToFloatIdx(progress);
          const lo = Math.floor(floatIdx);
          const hi = Math.min(totalCards - 1, lo + 1);
          const frac = floatIdx - lo;
          return stepAnchorsX[lo] * (1 - frac) + stepAnchorsX[hi] * frac;
        };

        const applyTrackTransform = (currentX) => {
          premTrack.style.transform = `translate3d(${currentX}px, 0, 0)`;
        };

        const tickRender = () => {
          const diff = targetX - renderedX;
          if (Math.abs(diff) < 0.35) {
            renderedX = targetX;
            applyTrackTransform(renderedX);
            rafId = null;
            return;
          }

          renderedX += diff * 0.13;
          applyTrackTransform(renderedX);
          rafId = requestAnimationFrame(tickRender);
        };

        const onScrollUpdate = () => {
          targetX = getTargetXFromScroll();
          if (!rafId) {
            rafId = requestAnimationFrame(tickRender);
          }
        };

        const onResize = () => {
          computeScrollBounds();
          targetX = getTargetXFromScroll();
          renderedX = targetX;
          applyTrackTransform(renderedX);
        };

        computeScrollBounds();
        targetX = getTargetXFromScroll();
        renderedX = targetX;
        applyTrackTransform(renderedX);

        window.addEventListener('scroll', onScrollUpdate, { passive: true });
        window.addEventListener('resize', onResize, { passive: true });
      }
    }
  }

  // 6. Sticky Grid Bidirectional Scroll Reveal (Forward + Revert on Scroll Back)
  const catSection = document.querySelector('.dt-category-section');
  if (catSection) {
    const catTrack = catSection.querySelector('.dt-category-scroll-track');
    const catStage = catSection.querySelector('.dt-category-sticky-stage');
    const catHeader = catSection.querySelector('.dt-category-header');
    const catItems = Array.from(catSection.querySelectorAll('.dt-category-item'));
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (prefersReduced || !('IntersectionObserver' in window)) {
      catSection.classList.remove('dt-cat-anim-ready');
      if (catHeader) catHeader.classList.add('is-revealed');
      catItems.forEach(item => item.classList.add('is-revealed'));
    } else {
      catSection.classList.add('dt-cat-anim-ready');
      void catSection.offsetHeight;

      // 6a. Heading reveal & revert when scrolled above
      if (catHeader) {
        const headerObserver = new IntersectionObserver((entries) => {
          entries.forEach(entry => {
            if (entry.isIntersecting || entry.boundingClientRect.top < 0) {
              requestAnimationFrame(() => {
                requestAnimationFrame(() => catHeader.classList.add('is-revealed'));
              });
            } else {
              catHeader.classList.remove('is-revealed');
            }
          });
        }, { threshold: 0.15 });
        headerObserver.observe(catHeader);
      }

      // 6b. Reveal 1 Card at a time scrolling down, and Revert 1-by-1 scrolling back up
      let revealedCount = 0;
      let targetCount = 0;
      let queueTimer = null;
      let lastStepTime = 0;
      const FORWARD_PAUSE_MS = 380;
      const REVERT_PAUSE_MS = 180;

      const revealOneForward = () => {
        if (revealedCount >= catItems.length) return;
        const item = catItems[revealedCount];
        revealedCount++;
        lastStepTime = Date.now();
        requestAnimationFrame(() => {
          requestAnimationFrame(() => item.classList.add('is-revealed'));
        });
      };

      const revertOneBackward = () => {
        if (revealedCount <= 0) return;
        revealedCount--;
        const item = catItems[revealedCount];
        lastStepTime = Date.now();
        item.classList.remove('is-revealed');
      };

      const processQueue = () => {
        if (revealedCount === targetCount) {
          queueTimer = null;
          return;
        }
        const isForward = targetCount > revealedCount;
        const pauseMs = isForward ? FORWARD_PAUSE_MS : REVERT_PAUSE_MS;
        const elapsed = Date.now() - lastStepTime;

        if (elapsed >= pauseMs) {
          if (isForward) {
            revealOneForward();
          } else {
            revertOneBackward();
          }
          if (revealedCount !== targetCount) {
            queueTimer = setTimeout(processQueue, pauseMs);
          } else {
            queueTimer = null;
          }
        } else {
          queueTimer = setTimeout(processQueue, pauseMs - elapsed);
        }
      };

      const STICKY_EXTRA_SCROLL = 1600;
      let lastMinHeight = '';

      const evaluateStickyScroll = () => {
        if (!catTrack || !catStage) return;
        const vh = window.innerHeight || document.documentElement.clientHeight;
        const isStickyMode = window.innerWidth >= 768 && vh >= 600;
        let desiredCount = 0;

        if (!isStickyMode) {
          catTrack.style.minHeight = '';
          catStage.style.top = '';
          lastMinHeight = '';
          catItems.forEach((item, i) => {
            const r = item.getBoundingClientRect();
            if (r.top <= vh * 0.72 || r.bottom < 0) {
              desiredCount = i + 1;
            }
          });
        } else {
          const stageH = catStage.offsetHeight;
          const nextMinH = `${stageH + STICKY_EXTRA_SCROLL}px`;
          if (lastMinHeight !== nextMinH) {
            catTrack.style.minHeight = nextMinH;
            lastMinHeight = nextMinH;
          }

          const overflowY = Math.max(0, stageH - vh);
          const trackRect = catTrack.getBoundingClientRect();
          const scrollableSpan = Math.max(1, catTrack.offsetHeight - vh);
          const scrolledIntoTrack = Math.max(0, -trackRect.top);
          const progress = Math.min(1, scrolledIntoTrack / scrollableSpan);

          // Hold Row 1 at top (0px) for Cards 1-3, then smoothly scroll down to Row 2 for Cards 4-6
          if (overflowY > 0) {
            const panT = Math.max(0, Math.min(1, (progress - 0.24) / 0.18));
            catStage.style.top = `${(-panT * overflowY).toFixed(1)}px`;
          } else {
            catStage.style.top = '0px';
          }

          if (trackRect.top <= 90) {
            // Card 1 appears as soon as grid band reaches below navbar; 2-3 hold Row 1; 4-6 reveal after gentle scroll
            desiredCount = 1;
            const thresholds = [0.00, 0.08, 0.16, 0.40, 0.54, 0.68];

            for (let i = 1; i < catItems.length; i++) {
              if (progress >= (thresholds[i] ?? 0.68)) {
                desiredCount = i + 1;
              }
            }
          } else {
            // Scrolled back above the grid stage -> revert all cards
            desiredCount = 0;
          }
        }

        if (desiredCount !== targetCount) {
          targetCount = desiredCount;
          if (!queueTimer) {
            processQueue();
          }
        }
      };

      window.addEventListener('scroll', evaluateStickyScroll, { passive: true });
      window.addEventListener('resize', evaluateStickyScroll, { passive: true });
      evaluateStickyScroll();
    }
  }

  // 7. Connected Deep-Red Heritage Statistics Banner (Run Once + Reduced-Motion Safe)
  const statsSection = document.getElementById('stats');
  if (statsSection) {
    const statItems = Array.from(statsSection.querySelectorAll('.dt-trust-banner-item'));
    const statNums = Array.from(statsSection.querySelectorAll('.dt-trust-stat-num'));
    const prefersReducedStats = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let statsAnimated = false;

    const formatStatNum = (val, useComma) => {
      return useComma ? Math.round(val).toLocaleString('en-US') : String(Math.round(val));
    };

    const runStatsCounterOnce = () => {
      if (statsAnimated) return;
      statsAnimated = true;

      statItems.forEach((item) => item.classList.add('is-visible'));

      if (prefersReducedStats) {
        statNums.forEach((el) => {
          const target = parseInt(el.getAttribute('data-count-target') || '0', 10);
          const useComma = el.getAttribute('data-count-comma') === '1';
          el.textContent = formatStatNum(target, useComma);
        });
        return;
      }

      const durationMs = 1350;
      const startTime = performance.now();

      const animateStep = (now) => {
        const elapsed = now - startTime;
        const t = Math.min(1, elapsed / durationMs);
        const eased = 1 - Math.pow(1 - t, 3);

        statNums.forEach((el) => {
          const target = parseInt(el.getAttribute('data-count-target') || '0', 10);
          const useComma = el.getAttribute('data-count-comma') === '1';
          el.textContent = formatStatNum(target * eased, useComma);
        });

        if (t < 1) {
          requestAnimationFrame(animateStep);
        }
      };

      requestAnimationFrame(animateStep);
    };

    if (prefersReducedStats || !('IntersectionObserver' in window)) {
      statNums.forEach((el) => {
        const target = parseInt(el.getAttribute('data-count-target') || '0', 10);
        const useComma = el.getAttribute('data-count-comma') === '1';
        el.textContent = formatStatNum(target, useComma);
      });
      statItems.forEach((item) => item.classList.add('is-visible'));
    } else {
      statsSection.classList.add('dt-trust-stats-js');
      statNums.forEach((el) => { el.textContent = '0'; });

      const statsObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            runStatsCounterOnce();
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.22 });

      statsObserver.observe(statsSection);
    }
  }
}
