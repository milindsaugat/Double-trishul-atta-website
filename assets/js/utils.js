/**
 * 🔱 DOUBLE TRISHUL FOODS — UTILITY HELPERS
 */

const DTUtils = {
  // Format numbers to Indian locale
  formatNumber: (num) => {
    return new Intl.NumberFormat('en-IN').format(num);
  },

  // WhatsApp click-to-chat builder
  buildWhatsAppUrl: (phone, message) => {
    const cleanPhone = phone.replace(/[^0-9]/g, '');
    const encodedMsg = encodeURIComponent(message);
    return `https://wa.me/${cleanPhone}?text=${encodedMsg}`;
  },

  // Clean URL handler (Production rewrite support)
  cleanBrowserUrl: () => {
    try {
      // Only rewrite if running in production server environment (not on localhost Live Server to prevent file route 404s)
      if (window.location.protocol.startsWith('http') && !window.location.hostname.includes('127.0.0.1') && !window.location.hostname.includes('localhost')) {
        const pathname = window.location.pathname;
        if (pathname.endsWith('.html')) {
          let cleanPath = pathname.replace(/\.html$/, '');
          if (cleanPath.endsWith('/index')) {
            cleanPath = cleanPath.replace(/\/index$/, '/');
          }
          const newUrl = cleanPath + window.location.search + window.location.hash;
          window.history.replaceState(null, '', newUrl);
        }
      }
    } catch (e) {
      // Graceful fallback
    }
  },

  // Set active nav link based on current path
  setActiveNavLink: () => {
    const rawPath = window.location.pathname.split('/').pop() || 'index.html';
    const cleanCurrent = rawPath.replace(/\.(html|php)$/, '') || 'index';
    const navLinks = document.querySelectorAll('.dt-nav-link, .dt-mobile-link');

    navLinks.forEach(link => {
      // Skip non-anchor accordion toggle buttons so their PHP/range active state isn't overwritten
      if (!link.hasAttribute('href')) return;
      const href = link.getAttribute('href') || '';
      const cleanHref = href.split('/').pop().replace(/\.(html|php)$/, '').split('?')[0].split('#')[0] || 'index';

      if (cleanHref === cleanCurrent || (cleanCurrent === 'index' && (cleanHref === 'index' || cleanHref === '' || cleanHref === '.'))) {
        link.classList.add('active');
      } else {
        link.classList.remove('active');
      }
    });
  },

  // FAQ Accordion Toggle (Smooth Animated Toggling)
  initFaqAccordion: () => {
    // Find all FAQ parent containers or fallback to document
    const faqLists = document.querySelectorAll('.dt-faq-list, .max-w-800');
    if (faqLists.length > 0) {
      faqLists.forEach(list => {
        const items = list.querySelectorAll('.dt-faq-item');
        items.forEach(item => {
          const header = item.querySelector('.dt-faq-header');
          if (header && !header.dataset.faqBound) {
            header.dataset.faqBound = "true";
            header.addEventListener('click', (e) => {
              e.preventDefault();
              const isOpen = item.classList.contains('active');
              // Close sibling items in this list
              items.forEach(i => {
                if (i !== item) i.classList.remove('active');
              });
              // Toggle current item
              if (isOpen) {
                item.classList.remove('active');
              } else {
                item.classList.add('active');
              }
            });
          }
        });
      });
    } else {
      const allItems = document.querySelectorAll('.dt-faq-item');
      allItems.forEach(item => {
        const header = item.querySelector('.dt-faq-header');
        if (header && !header.dataset.faqBound) {
          header.dataset.faqBound = "true";
          header.addEventListener('click', (e) => {
            e.preventDefault();
            const isOpen = item.classList.contains('active');
            allItems.forEach(i => {
              if (i !== item) i.classList.remove('active');
            });
            if (isOpen) {
              item.classList.remove('active');
            } else {
              item.classList.add('active');
            }
          });
        }
      });
    }
  }
};

document.addEventListener('DOMContentLoaded', () => {
  DTUtils.cleanBrowserUrl();
  DTUtils.setActiveNavLink();
  DTUtils.initFaqAccordion();
});
