/**
 * 🔱 DOUBLE TRISHUL FOODS — HERO SLIDER (Silky Smooth Swiper)
 */

function initHeroSlider() {
  const heroElement = document.querySelector('.hero-swiper');
  if (!heroElement) return;

  const indicatorItems = document.querySelectorAll('.hero-indicator-item');
  const slideCounter = document.querySelector('.hero-slide-counter');

  const heroSwiper = new Swiper('.hero-swiper', {
    loop: true,
    speed: 800,
    autoplay: {
      delay: 5000,
      disableOnInteraction: false,
    },
    effect: 'fade',
    fadeEffect: {
      crossFade: true
    },
    on: {
      init: function () {
        updateIndicators(this.realIndex);
      },
      slideChange: function () {
        updateIndicators(this.realIndex);
      }
    }
  });

  function updateIndicators(index) {
    if (indicatorItems.length) {
      indicatorItems.forEach((item, i) => {
        if (i === index) {
          item.classList.add('active');
          const bar = item.querySelector('.hero-indicator-bar');
          if (bar) {
            bar.style.animation = 'none';
            bar.offsetHeight; /* trigger reflow */
            bar.style.animation = 'heroBarProgress 5s linear forwards';
          }
        } else {
          item.classList.remove('active');
          const bar = item.querySelector('.hero-indicator-bar');
          if (bar) {
            bar.style.animation = 'none';
          }
        }
      });
    }

    if (slideCounter) {
      slideCounter.textContent = `0${index + 1} / 0${indicatorItems.length || 3}`;
    }
  }

  // Click on indicators to change slide
  indicatorItems.forEach((item, i) => {
    item.addEventListener('click', () => {
      heroSwiper.slideToLoop(i);
    });
  });
}
