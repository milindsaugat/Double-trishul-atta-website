<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — UNIVERSAL V2 FOOTER
 * Shared identically by home-2.php, about-2.php, and all future v2 pages.
 */
$v2_contact = $site_contact ?? (function_exists('get_site_contact') ? get_site_contact() : [
    'phone_primary'        => '1800 891 6864',
    'phone_primary_clean'  => '18008916864',
    'phone_tollfree'       => '1800 891 6864',
    'phone_tollfree_clean' => '18008916864',
    'email_primary'        => 'support@doubletrishulatta.com',
    'address_headoffice'   => '11/39 B, Sitanagar, Rambagh, Agra, Uttar Pradesh 282006',
    'address_mfg'          => 'Village Bhagupur, Kuberpur, Firozabad Road, Agra 283202',
    'facebook_url'         => '',
    'instagram_url'        => '',
]);
$v2_active = $v2_active ?? 'home';
$v2_brands_url  = ($v2_active === 'home') ? '#h2-brands' : (($v2_active === 'about') ? '#a2-brands' : './#h2-brands');
$v2_recipes_url = 'recipes';
$v2_quality_url = 'food-quality';
?>
  <!-- ========================================================================
       UNIVERSAL RED & WHITE FOOTER (Shared across Home 2, About 2 & v2 pages)
       ======================================================================== -->
  <footer class="h2-footer" id="h2-footer">
    <div class="h2-container">
      <div class="h2-footer-grid">
        <div>
          <div class="h2-brand-lockup">
            <img src="assets/img/logo/logo.png" alt="Double Trishul" height="44" loading="lazy">
            <span class="h2-brand-sep" aria-hidden="true"></span>
            <img src="assets/img/logo/logo-45y.png" alt="45 Years of Trust" height="38" loading="lazy">
          </div>
          <p class="h2-footer-desc">
            Double Trishul Foods (Agra) — supplying Chakki Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya Chunks, Pasta and Vermicelli for homes and retailers.
          </p>
          <div class="h2-footer-socials">
            <?php if (!empty($v2_contact['facebook_url'])): ?>
              <a href="<?php echo htmlspecialchars($v2_contact['facebook_url']); ?>" target="_blank" rel="noopener noreferrer" class="h2-social-btn is-brand" aria-label="Facebook" title="Follow us on Facebook">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                  <path fill="#1877F2" d="M24 12.073C24 5.405 18.627 0 12 0S0 5.405 0 12.073c0 6.026 4.388 11.02 10.125 11.927v-8.437H7.078v-3.49h3.047V9.41c0-3.025 1.792-4.697 4.533-4.697 1.312 0 2.686.236 2.686.236v2.97h-1.513c-1.491 0-1.956.931-1.956 1.886v2.268h3.328l-.532 3.49h-2.796V24C19.612 23.093 24 18.099 24 12.073z"/>
                </svg>
              </a>
            <?php endif; ?>
            <?php if (!empty($v2_contact['instagram_url'])): ?>
              <a href="<?php echo htmlspecialchars($v2_contact['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="h2-social-btn is-brand" aria-label="Instagram" title="Follow us on Instagram">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true">
                  <defs>
                    <radialGradient id="dtIgGrad" cx="30%" cy="107%" r="150%">
                      <stop offset="0%" stop-color="#FDF497"/>
                      <stop offset="5%" stop-color="#FDF497"/>
                      <stop offset="45%" stop-color="#FD5949"/>
                      <stop offset="60%" stop-color="#D6249F"/>
                      <stop offset="90%" stop-color="#285AEB"/>
                    </radialGradient>
                  </defs>
                  <path fill="url(#dtIgGrad)" d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/>
                </svg>
              </a>
            <?php endif; ?>
            <a href="tel:<?php echo htmlspecialchars($v2_contact['phone_tollfree_clean'] ?? '18008916864'); ?>" class="h2-social-btn" aria-label="Toll-Free Call" title="Toll-Free: <?php echo htmlspecialchars($v2_contact['phone_tollfree'] ?? '1800 891 6864'); ?>">
              <i data-lucide="phone" width="16" height="16" aria-hidden="true"></i>
            </a>
            <a href="mailto:<?php echo htmlspecialchars($v2_contact['email_primary']); ?>" class="h2-social-btn" aria-label="Email Support" title="Email <?php echo htmlspecialchars($v2_contact['email_primary']); ?>">
              <i data-lucide="mail" width="16" height="16" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        <div>
          <h3 class="h2-footer-h">Our Products</h3>
          <ul class="h2-footer-links">
            <li><a href="products?range=normal#catalog">Double Trishul</a></li>
            <li><a href="products?range=premium#catalog">Double Trishul Premium</a></li>
            <li><a href="products?category=atta#catalog">Whole Wheat Atta</a></li>
            <li><a href="products?category=besan#catalog">Chana Besan</a></li>
            <li><a href="products?category=sooji_rawa#catalog">Sooji &amp; Rawa</a></li>
            <li><a href="products?category=daliya#catalog">Whole Wheat Daliya</a></li>
            <li><a href="products?category=pasta_vermicelli#catalog">Pasta &amp; Vermicelli</a></li>
          </ul>
        </div>

        <div>
          <h3 class="h2-footer-h">Quick Links</h3>
          <ul class="h2-footer-links">
            <li><a href="./">Home</a></li>
            <li><a href="about-us">About Us</a></li>
            <li><a href="<?php echo htmlspecialchars($v2_brands_url); ?>">Brands</a></li>
            <li><a href="<?php echo htmlspecialchars($v2_recipes_url); ?>">Recipes</a></li>
            <li><a href="<?php echo htmlspecialchars($v2_quality_url); ?>">Food Quality</a></li>
            <li><a href="gallery">Gallery</a></li>
            <li><a href="contact">Contact Us</a></li>
          </ul>
        </div>

        <div>
          <h3 class="h2-footer-h">Agra Facilities</h3>
          <p class="h2-footer-contact">
            <strong>Head Office · Unit 1(A)</strong>
            <?php echo htmlspecialchars($v2_contact['address_headoffice']); ?>
          </p>
          <p class="h2-footer-contact">
            <strong>Manufacturing · Unit 1(B)</strong>
            <?php echo htmlspecialchars($v2_contact['address_mfg']); ?>
          </p>
          <p class="h2-footer-contact" style="font-variant-numeric: tabular-nums;">
            <?php
              $tf_num   = trim((string)($v2_contact['phone_tollfree'] ?? '1800 891 6864'));
              $tf_clean = trim((string)($v2_contact['phone_tollfree_clean'] ?? '18008916864'));
            ?>
            <strong>Toll-Free Helpline</strong>
            <a href="tel:<?php echo htmlspecialchars($tf_clean); ?>" style="color:var(--h2-red); font-weight:700;"><?php echo htmlspecialchars($tf_num); ?></a>
          </p>
        </div>
      </div>

      <div class="h2-footer-bottom">
        <span>© <?php echo date('Y'); ?> Double Trishul Foods (Agra). All rights reserved.</span>
        <span>100% Pure Vegetarian · Made in Agra, India</span>
      </div>
    </div>
  </footer>
