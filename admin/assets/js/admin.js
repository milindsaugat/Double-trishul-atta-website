/**
 * Double Trishul Foods — Admin Dashboard Interactivity
 */

document.addEventListener('DOMContentLoaded', () => {
  // 1. Live Clock
  const clockEl = document.getElementById('adminClock');
  if (clockEl) {
    function updateClock() {
      const now = new Date();
      const options = { weekday: 'short', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true };
      clockEl.innerHTML = `<i class="ri-time-line text-danger"></i> ${now.toLocaleDateString('en-IN', options)}`;
    }
    updateClock();
    setInterval(updateClock, 1000);
  }

  // 2. Mobile Sidebar Toggle + Outside Click Close + Sticky Header Height Sync
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('adminSidebar');
  const topBar = document.querySelector('.dt-admin-header, .dt-admin-topbar');

  const syncAdminTopHeight = () => {
    if (!topBar) return;
    const h = Math.round(topBar.getBoundingClientRect().height);
    if (h > 40) document.documentElement.style.setProperty('--admin-top-h', `${h}px`);
  };
  syncAdminTopHeight();
  window.addEventListener('resize', syncAdminTopHeight, { passive: true });

  // Inject mobile hamburger inside .dt-admin-header pages that don't have #sidebarToggle
  let activeToggle = sidebarToggle;
  if (!activeToggle && topBar && sidebar) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'dt-icon-btn d-lg-none me-2';
    btn.id = 'sidebarToggle';
    btn.setAttribute('aria-label', 'Toggle sidebar menu');
    btn.innerHTML = '<i class="ri-menu-2-line"></i>';
    topBar.insertBefore(btn, topBar.firstChild);
    activeToggle = btn;
  }

  if (activeToggle && sidebar) {
    activeToggle.addEventListener('click', (e) => {
      e.stopPropagation();
      sidebar.classList.toggle('show');
    });
    document.addEventListener('click', (e) => {
      if (window.innerWidth <= 991 && sidebar.classList.contains('show')) {
        if (!sidebar.contains(e.target) && !activeToggle.contains(e.target)) {
          sidebar.classList.remove('show');
        }
      }
    });
  }

  // Generic inline tab switcher safeguard for any CMS page with .dt-cms-tab-btn
  document.querySelectorAll('.dt-cms-section-nav .dt-cms-tab-btn[data-target]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-target');
      const targetPane = targetId ? document.getElementById(targetId) : null;
      if (!targetPane) return;
      document.querySelectorAll('.dt-cms-section-nav .dt-cms-tab-btn').forEach((b) => b.classList.remove('active'));
      document.querySelectorAll('.dt-cms-pane').forEach((p) => p.classList.remove('active'));
      btn.classList.add('active');
      targetPane.classList.add('active');
      syncAdminTopHeight();
    });
  });

  // 3. Search Filter in Enquiries Table
  const searchInput = document.getElementById('enquirySearch');
  if (searchInput) {
    searchInput.addEventListener('input', (e) => {
      const term = e.target.value.toLowerCase();
      const rows = document.querySelectorAll('#enquiriesTableBody tr');
      rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(term) ? '' : 'none';
      });
    });
  }

  // 4. Status Filter Pills for Enquiries
  const filterBtns = document.querySelectorAll('.dt-table-filter-btn');
  if (filterBtns.length > 0) {
    filterBtns.forEach(btn => {
      btn.addEventListener('click', () => {
        filterBtns.forEach(b => b.classList.remove('active'));
        btn.classList.add('active');

        const filter = btn.getAttribute('data-status');
        const rows = document.querySelectorAll('#enquiriesTableBody tr');
        rows.forEach(row => {
          if (filter === 'all') {
            row.style.display = '';
          } else {
            const rowStatus = row.getAttribute('data-status');
            row.style.display = (rowStatus === filter) ? '' : 'none';
          }
        });
      });
    });
  }

  // 5. Initialize Charts (Weekly Milling vs Dispatches)
  const ctx = document.getElementById('millingChart');
  if (ctx && typeof Chart !== 'undefined') {
    new Chart(ctx, {
      type: 'line',
      data: {
        labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Today'],
        datasets: [
          {
            label: 'Milling Output (Quintals)',
            data: [38, 42, 45, 40, 48, 52, 43],
            borderColor: '#B81D24',
            backgroundColor: 'rgba(184, 29, 36, 0.08)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.35,
            pointBackgroundColor: '#B81D24',
            pointRadius: 4
          },
          {
            label: 'Dispatched to Depots (Quintals)',
            data: [34, 40, 42, 39, 44, 48, 38],
            borderColor: '#C89D42',
            backgroundColor: 'transparent',
            borderWidth: 2,
            borderDash: [5, 5],
            tension: 0.35,
            pointBackgroundColor: '#C89D42',
            pointRadius: 3
          }
        ]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'top',
            labels: {
              boxWidth: 12,
              font: { family: 'Plus Jakarta Sans', size: 12, weight: 600 }
            }
          },
          tooltip: {
            backgroundColor: '#161311',
            titleFont: { family: 'Plus Jakarta Sans', size: 13 },
            bodyFont: { family: 'Space Grotesk', size: 13 },
            padding: 10,
            cornerRadius: 8
          }
        },
        scales: {
          y: {
            beginAtZero: false,
            min: 20,
            grid: { color: 'rgba(200, 157, 66, 0.1)' },
            ticks: { font: { family: 'Space Grotesk' } }
          },
          x: {
            grid: { display: false },
            ticks: { font: { family: 'Plus Jakarta Sans', weight: 600 } }
          }
        }
      }
    });
  }

  // 6. Category Share Pie Chart
  const pieCtx = document.getElementById('categoryPieChart');
  if (pieCtx && typeof Chart !== 'undefined') {
    new Chart(pieCtx, {
      type: 'doughnut',
      data: {
        labels: ['Chakki Atta', 'Chana Besan', 'Pure Dals', 'Speciality Staples'],
        datasets: [{
          data: [48, 24, 18, 10],
          backgroundColor: [
            '#B81D24',
            '#C89D42',
            '#3B82F6',
            '#10B981'
          ],
          borderWidth: 0,
          hoverOffset: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'bottom',
            labels: {
              boxWidth: 10,
              font: { family: 'Plus Jakarta Sans', size: 11, weight: 600 }
            }
          }
        },
        cutout: '70%'
      }
    });
  }
});
