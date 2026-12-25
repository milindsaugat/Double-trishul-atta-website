<?php
/**
 * Double Trishul Foods — Global Master Footer Include
 */
if (!isset($extra_scripts)) {
    $extra_scripts = "";
}
?>
  <!-- ========================================================================
       GLOBAL MASTER FOOTER (Consistent Across All Pages)
       ======================================================================== -->
  <footer class="dt-footer" id="main-footer">
    <div class="dt-container">
      <div class="row g-4 mb-5">
        
        <!-- Column 1: Brand Legacy & Identity -->
        <div class="col-lg-4 col-md-6 pe-lg-4">
          <div class="dt-footer-brand-pill">
            <a href="./" class="d-inline-block">
              <img src="assets/img/logo/logo.png" alt="Double Trishul Atta" style="height: 46px; width: auto;">
            </a>
            <img src="assets/img/logo/logo-45y.png" alt="45 Years Badge" style="height: 38px; width: auto;">
          </div>
          <div class="dt-hindi-tagline fs-6 mb-2">
            डबल त्रिशूल — शुद्धता और विश्वास का अटूट प्रतीक
          </div>
          <p class="text-muted small mb-3 dt-footer-brand-desc">
            Ground slowly on low-RPM stone chakkis in Agra. 100% natural wheat germ, sortex-cleaned pulses, zero maida, zero chemical bleaching.
          </p>
          <div class="text-uppercase fw-bold mb-2 dt-footer-follow-label">
            Follow Us
          </div>
          <div class="dt-social-links flex-wrap">
            <?php if (!empty($site_contact['facebook_url'])): ?>
              <a href="<?php echo htmlspecialchars($site_contact['facebook_url']); ?>" target="_blank" rel="noopener noreferrer" class="dt-social-btn" title="Follow on Facebook" aria-label="Follow Double Trishul on Facebook"><i class="ri-facebook-fill"></i></a>
            <?php endif; ?>
            <?php if (!empty($site_contact['instagram_url'])): ?>
              <a href="<?php echo htmlspecialchars($site_contact['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="dt-social-btn" title="Follow on Instagram" aria-label="Follow Double Trishul on Instagram"><i class="ri-instagram-line"></i></a>
            <?php endif; ?>
            <a href="tel:<?php echo htmlspecialchars($site_contact['phone_mfg_clean'] ?? '+919319145401'); ?>" class="dt-social-btn" title="Call Us" aria-label="Call Customer Care"><i class="ri-phone-fill"></i></a>
            <a href="mailto:<?php echo htmlspecialchars($site_contact['email_primary']); ?>" class="dt-social-btn" title="Email Support" aria-label="Email Support"><i class="ri-mail-fill"></i></a>
          </div>
        </div>

        <!-- Column 2: Pure Products Range -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="dt-footer-heading">Pure Staples Range</div>
          <ul class="dt-footer-links">
            <li><a href="products?range=normal#catalog">Standard Range</a></li>
            <li><a href="products?range=premium#catalog">Premium Range</a></li>
            <li><a href="products?category=atta#catalog">Atta &amp; Chakki Flours</a></li>
            <li><a href="products?category=besan#catalog">Chana Besan</a></li>
            <li><a href="products?category=sooji_rawa#catalog">Sooji, Rawa &amp; Daliya</a></li>
            <li><a href="products?category=pasta_vermicelli#catalog">Pasta &amp; Vermicelli</a></li>
            <li><a href="daliya">Whole Wheat Daliya</a></li>
            <li><a href="premium-kesari-rawa">Premium Kesari Rawa</a></li>
          </ul>
        </div>

        <!-- Column 3: Quick Links -->
        <div class="col-lg-2 col-md-6 col-6">
          <div class="dt-footer-heading">Quick Links</div>
          <ul class="dt-footer-links">
            <li><a href="./">Home</a></li>
            <li><a href="products">Products</a></li>
            <li><a href="about-us">About Us</a></li>
            <li><a href="recipes">Recipes</a></li>
            <li><a href="food-quality">Food Quality</a></li>
            <li><a href="gallery">Gallery</a></li>
            <li><a href="contact">Contact Us</a></li>
          </ul>
        </div>

        <!-- Column 4: Agra Facility & Contact (100% Universal Dynamic) -->
        <div class="col-lg-4 col-md-6">
          <div class="dt-footer-heading">Agra Facilities & Contact</div>
          
          <div class="dt-footer-contact-row">
            <i class="ri-map-pin-fill text-danger flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div>
              <strong class="text-dark">Head Office - Unit 1(A):</strong><br>
              <?php echo htmlspecialchars($site_contact['address_headoffice']); ?>
            </div>
          </div>

          <div class="dt-footer-contact-row">
            <i class="ri-building-fill text-danger flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div>
              <strong class="text-dark">Manufacturing - Unit 1(B):</strong><br>
              <?php echo htmlspecialchars($site_contact['address_mfg']); ?>
            </div>
          </div>

          <div class="dt-footer-contact-row" style="font-family: var(--font-num);">
            <i class="ri-phone-fill text-danger flex-shrink-0 mt-1" aria-hidden="true"></i>
            <div>
              <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="text-dark fw-bold text-decoration-none"><?php echo htmlspecialchars($site_contact['phone_primary']); ?></a>
              <?php if (!empty($site_contact['phone_tollfree'])): ?>
                <span class="mx-1 opacity-75">/</span> <a href="tel:<?php echo htmlspecialchars($site_contact['phone_tollfree_clean']); ?>" class="text-dark fw-bold text-decoration-none"><?php echo htmlspecialchars($site_contact['phone_tollfree']); ?></a>
              <?php endif; ?>
            </div>
          </div>

          <div class="dt-footer-contact-row mb-0">
            <i class="ri-mail-fill text-danger flex-shrink-0 mt-1" aria-hidden="true"></i>
            <a href="mailto:<?php echo htmlspecialchars($site_contact['email_primary']); ?>" class="text-dark text-decoration-none"><?php echo htmlspecialchars($site_contact['email_primary']); ?></a>
          </div>
        </div>

      </div>

      <div class="dt-footer-divider"></div>

      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 dt-footer-bottom">
        <div>
          © 2024–2026 Double Trishul Foods (Agra). All Rights Reserved.
        </div>
        <div>
          Made with <span class="text-danger">❤️</span> for Indian Households · Proudly Made in Agra, India 🇮🇳
        </div>
      </div>
    </div>
  </footer>

  <!-- Vendor Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
  <script src="https://unpkg.com/lucide@latest"></script>

  <!-- App Modules (v1 separated into dt v1/assets/js/) -->
  <script src="dt%20v1/assets/js/utils.js?v=<?php echo filemtime(__DIR__ . '/../dt v1/assets/js/utils.js'); ?>"></script>
  <script src="dt%20v1/assets/js/navbar.js?v=<?php echo filemtime(__DIR__ . '/../dt v1/assets/js/navbar.js'); ?>"></script>
  <script src="dt%20v1/assets/js/hero-slider.js"></script>
  <script src="dt%20v1/assets/js/animations.js?v=<?php echo filemtime(__DIR__ . '/../dt v1/assets/js/animations.js'); ?>"></script>
  <script src="dt%20v1/assets/js/counter.js"></script>
  <script src="dt%20v1/assets/js/products.js?v=<?php echo filemtime(__DIR__ . '/../dt v1/assets/js/products.js'); ?>"></script>
  <script src="dt%20v1/assets/js/recipes.js"></script>
  <script src="dt%20v1/assets/js/contact.js"></script>
  <script src="dt%20v1/assets/js/main.js?v=<?php echo filemtime(__DIR__ . '/../dt v1/assets/js/main.js'); ?>"></script>
  <?php echo $extra_scripts; ?>
</body>
</html>
