<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — UNIVERSAL V2 FOOTER
 * Shared identically by home-2.php, about-2.php, and all future v2 pages.
 */
$v2_contact = $site_contact ?? (function_exists('get_site_contact') ? get_site_contact() : [
    'phone_primary'        => '+91 93191 43401',
    'phone_primary_clean'  => '+919319143401',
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
              <a href="<?php echo htmlspecialchars($v2_contact['facebook_url']); ?>" target="_blank" rel="noopener noreferrer" class="h2-social-btn" aria-label="Facebook">
                <i data-lucide="facebook" width="16" height="16" aria-hidden="true"></i>
              </a>
            <?php endif; ?>
            <?php if (!empty($v2_contact['instagram_url'])): ?>
              <a href="<?php echo htmlspecialchars($v2_contact['instagram_url']); ?>" target="_blank" rel="noopener noreferrer" class="h2-social-btn" aria-label="Instagram">
                <i data-lucide="instagram" width="16" height="16" aria-hidden="true"></i>
              </a>
            <?php endif; ?>
            <a href="tel:<?php echo htmlspecialchars($v2_contact['phone_primary_clean']); ?>" class="h2-social-btn" aria-label="Call Us">
              <i data-lucide="phone" width="16" height="16" aria-hidden="true"></i>
            </a>
            <a href="mailto:<?php echo htmlspecialchars($v2_contact['email_primary']); ?>" class="h2-social-btn" aria-label="Email Support">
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
            <a href="tel:<?php echo htmlspecialchars($v2_contact['phone_primary_clean']); ?>" style="color:var(--h2-red); font-weight:600;"><?php echo htmlspecialchars($v2_contact['phone_primary']); ?></a>
            <?php if (!empty($v2_contact['phone_tollfree'])): ?>
              · <a href="tel:<?php echo htmlspecialchars($v2_contact['phone_tollfree_clean']); ?>"><?php echo htmlspecialchars($v2_contact['phone_tollfree']); ?></a>
            <?php endif; ?>
          </p>
        </div>
      </div>

      <div class="h2-footer-bottom">
        <span>© <?php echo date('Y'); ?> Double Trishul Foods (Agra). All rights reserved.</span>
        <span>100% Pure Vegetarian · Made in Agra, India</span>
      </div>
    </div>
  </footer>
