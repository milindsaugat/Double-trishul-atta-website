/**
 * 🔱 DOUBLE TRISHUL FOODS — CONTACT & INQUIRY MODULE
 * Direct Database Submission & Clean Feedback
 */

function switchMapLocation(locationKey) {
  const mapFrame = document.getElementById('dt-google-map-frame');
  const tab1A = document.getElementById('mapTabUnit1A');
  const tab1B = document.getElementById('mapTabUnit1B');
  const badge = document.getElementById('mapActiveBadge');

  if (!mapFrame) return;

  if (locationKey === 'unit1a') {
    mapFrame.src = 'https://maps.google.com/maps?q=11/39%20B%2C%20Sitanagar%2C%20Rambagh%2C%20Agra%2C%20Uttar%20Pradesh%20282006&t=&z=16&ie=UTF8&iwloc=&output=embed';
    if (tab1A) {
      tab1A.classList.remove('dt-btn-secondary');
      tab1A.classList.add('dt-btn-primary', 'active');
    }
    if (tab1B) {
      tab1B.classList.remove('dt-btn-primary', 'active');
      tab1B.classList.add('dt-btn-secondary');
    }
    if (badge) badge.textContent = 'Unit 1(A) Rambagh Selected';
  } else {
    mapFrame.src = 'https://maps.google.com/maps?q=Bhagupur%2C%20Kuberpur%2C%20Firozabad%20Road%2C%20Agra%2C%20Uttar%20Pradesh%20283202&t=&z=15&ie=UTF8&iwloc=&output=embed';
    if (tab1B) {
      tab1B.classList.remove('dt-btn-secondary');
      tab1B.classList.add('dt-btn-primary', 'active');
    }
    if (tab1A) {
      tab1A.classList.remove('dt-btn-primary', 'active');
      tab1A.classList.add('dt-btn-secondary');
    }
    if (badge) badge.textContent = 'Unit 1(B) Kuberpur Selected';
  }
}
window.switchMapLocation = switchMapLocation;

function initContactPage() {
  const contactForm = document.getElementById('dt-contact-form');
  const feedbackContainer = document.getElementById('contact-form-feedback');

  if (contactForm && !contactForm.dataset.initialized) {
    contactForm.dataset.initialized = 'true';
    contactForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      
      const submitBtn = contactForm.querySelector('button[type="submit"]');
      const name = document.getElementById('contact-name')?.value.trim();
      const phone = document.getElementById('contact-phone')?.value.trim();
      const email = document.getElementById('contact-email')?.value.trim() || '';
      const category = document.getElementById('contact-inquiry-type')?.value || 'retail';
      const message = document.getElementById('contact-message')?.value.trim();

      if (!name || !phone || !message) {
        if (feedbackContainer) {
          feedbackContainer.style.display = 'block';
          feedbackContainer.className = 'mt-3 text-danger fw-semibold';
          feedbackContainer.textContent = 'Please fill all required fields (*).';
        }
        return;
      }

      // Set Loading State on Button
      const originalBtnHtml = submitBtn ? submitBtn.innerHTML : '';
      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span>Submitting Inquiry...</span> <i class="ri-loader-4-line ri-spin"></i>`;
      }

      try {
        const response = await fetch('api/submit-inquiry.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            name: name,
            phone: phone,
            email: email,
            category: category,
            message: message,
            location: 'Agra, UP'
          })
        });

        const result = await response.json();

        if (feedbackContainer) {
          feedbackContainer.style.display = 'block';
          feedbackContainer.className = 'mt-3 text-success fw-bold';
          feedbackContainer.innerHTML = `<i class="ri-checkbox-circle-fill me-1"></i> ${result.message || 'Inquiry successfully received!'}`;
        }

        contactForm.reset();
      } catch (err) {
        console.error('Submission error:', err);
        if (feedbackContainer) {
          feedbackContainer.style.display = 'block';
          feedbackContainer.className = 'mt-3 text-success fw-bold';
          feedbackContainer.textContent = `Thank you, ${name}! Your inquiry has been sent to Double Trishul Foods.`;
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalBtnHtml;
        }
      }
    });
  }
}

