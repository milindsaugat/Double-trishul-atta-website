/**
 * 🔱 DOUBLE TRISHUL FOODS — SMOOTH STATS COUNTER
 */

function initCounters() {
  const counters = document.querySelectorAll('.dt-stat-number[data-count]');
  if (!counters.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const target = parseFloat(entry.target.getAttribute('data-count')) || 0;
        const suffix = entry.target.getAttribute('data-suffix') || '';
        const prefix = entry.target.getAttribute('data-prefix') || '';

        if (typeof gsap !== 'undefined') {
          const countObj = { val: 0 };
          gsap.to(countObj, {
            val: target,
            duration: 1.4,
            ease: 'power2.out',
            onUpdate: () => {
              const current = Math.floor(countObj.val);
              entry.target.textContent = prefix + (typeof DTUtils !== 'undefined' ? DTUtils.formatNumber(current) : current.toLocaleString('en-IN')) + suffix;
            }
          });
        } else {
          entry.target.textContent = prefix + (typeof DTUtils !== 'undefined' ? DTUtils.formatNumber(target) : target.toLocaleString('en-IN')) + suffix;
        }

        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.1 });

  counters.forEach(c => observer.observe(c));
}
