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

  // 2. Mobile Sidebar Toggle
  const sidebarToggle = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('adminSidebar');
  if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', () => {
      sidebar.classList.toggle('show');
    });
  }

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
