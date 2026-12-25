<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — UNIVERSAL V2 HEADER, BRANDS DROPDOWN,
 *    FULL-WIDTH 2-PART PRODUCTS MEGA MENU (STANDARD vs PREMIUM) & MOBILE DRAWER
 * Shared identically by home-2.php, about-2.php, products-2.php & all future v2 pages.
 */
require_once __DIR__ . '/v2-nav-data.php';

$v2_active = $v2_active ?? 'home';
$v2_contact = $site_contact ?? (function_exists('get_site_contact') ? get_site_contact() : [
    'phone_primary'       => '+91 93191 43401',
    'phone_primary_clean' => '+919319143401',
]);

$v2_ranges = v2_get_nav_ranges();
$v2_std_products = $v2_ranges['standard'];
$v2_prm_products = $v2_ranges['premium'];
$v2_std_count = count($v2_std_products);
$v2_prm_count = count($v2_prm_products);

$v2_nav_css_ver = is_file(__DIR__ . '/../assets/css/v2-nav.css') ? filemtime(__DIR__ . '/../assets/css/v2-nav.css') : time();
$v2_nav_js_ver  = is_file(__DIR__ . '/../assets/js/v2-nav.js')   ? filemtime(__DIR__ . '/../assets/js/v2-nav.js')   : time();

$v2_compare_brands_url = ($v2_active === 'home') ? '#h2-brands' : (($v2_active === 'about') ? '#a2-brands' : './#h2-brands');
$v2_recipes_url = 'recipes';
$v2_quality_url = 'food-quality';
?>
  <link rel="stylesheet" href="assets/css/v2-nav.css?v=<?php echo $v2_nav_css_ver; ?>">

  <!-- ========================================================================
       UNIVERSAL RED & WHITE STICKY NAVBAR
       Includes: Brands Dropdown + Full-Width 2-Part Products Mega Dropdown
       ======================================================================== -->
  <header class="h2-header" id="h2Header">
    <div class="h2-container h2-nav-inner">
      <a href="./" class="h2-brand-lockup" aria-label="Double Trishul Foods Home">
        <img src="assets/img/logo/logo.png" alt="Double Trishul" height="44">
        <span class="h2-brand-sep" aria-hidden="true"></span>
        <img src="assets/img/logo/logo-45y.png" alt="45 Years of Trust" class="h2-brand-seal" height="38">
      </a>

      <nav aria-label="Primary Navigation">
        <ul class="h2-nav-links">
          <li>
            <a href="./"<?php echo $v2_active === 'home' ? ' class="is-active" aria-current="page"' : ''; ?>>Home</a>
          </li>
          <li>
            <a href="about-us"<?php echo $v2_active === 'about' ? ' class="is-active" aria-current="page"' : ''; ?>>About Us</a>
          </li>

          <!-- BRANDS DROPDOWN (Double Trishul Standard vs Premium) -->
          <li class="v2-nav-item">
            <button type="button"
                    class="v2-nav-trigger<?php echo $v2_active === 'brands' ? ' is-active' : ''; ?>"
                    aria-expanded="false"
                    aria-haspopup="true">
              <span>Brands</span>
              <svg class="v2-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="v2-dropdown-panel" role="menu" aria-label="Our Brand Ranges">
              <a href="products?range=normal#catalog" class="v2-brand-dd-card" role="menuitem">
                <span class="v2-brand-dd-logo">
                  <img src="assets/img/logo/logo.png" alt="Double Trishul">
                </span>
                <span>
                  <span class="v2-brand-dd-title">Double Trishul</span>
                  <span class="v2-brand-dd-sub">Standard Range · <?php echo (int)$v2_std_count; ?> Products</span>
                </span>
              </a>
              <a href="products?range=premium#catalog" class="v2-brand-dd-card is-premium" role="menuitem">
                <span class="v2-brand-dd-logo is-premium">
                  <img src="assets/img/logo/logo-premium.png" alt="Double Trishul Premium">
                </span>
                <span>
                  <span class="v2-brand-dd-title">Double Trishul Premium</span>
                  <span class="v2-brand-dd-sub">Premium Range · <?php echo (int)$v2_prm_count; ?> Products</span>
                </span>
              </a>
              <div class="v2-brand-dd-foot">
                <a href="<?php echo htmlspecialchars($v2_compare_brands_url); ?>" class="v2-brand-dd-all" role="menuitem">
                  <span>Compare Both Ranges</span>
                  <span aria-hidden="true">→</span>
                </a>
                <a href="products" class="v2-brand-dd-sub" style="margin:0; font-weight:600;" role="menuitem">All <?php echo (int)($v2_std_count + $v2_prm_count); ?></a>
              </div>
            </div>
          </li>

          <!-- PRODUCTS FULL-WIDTH 2-PART MEGA DROPDOWN (Left: Standard Only · Right: Premium Only) -->
          <li class="v2-nav-item has-mega">
            <button type="button"
                    class="v2-nav-trigger<?php echo $v2_active === 'products' ? ' is-active' : ''; ?>"
                    aria-expanded="false"
                    aria-haspopup="true">
              <span>Products</span>
              <svg class="v2-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="v2-mega-panel" aria-label="Products by Range">
              <div class="v2-mega-grid">
                <!-- LEFT HALF: STANDARD RANGE ONLY -->
                <div class="v2-mega-col is-standard">
                  <div class="v2-mega-head">
                    <div class="v2-mega-brand">
                      <img src="assets/img/logo/logo.png" alt="Double Trishul" class="v2-mega-logo" height="40">
                      <div>
                        <h3 class="v2-mega-title">Standard Range</h3>
                        <span class="v2-mega-sub"><?php echo (int)$v2_std_count; ?> products · Atta, Maida, Sooji &amp; Bran Dalia</span>
                      </div>
                    </div>
                    <a href="products?range=normal#catalog" class="v2-mega-view-all">
                      <span>View All Standard</span>
                      <span aria-hidden="true">→</span>
                    </a>
                  </div>
                  <div class="v2-mega-list">
                    <?php foreach ($v2_std_products as $sp):
                      $sp_img  = $sp['image_url'] !== '' ? $sp['image_url'] : 'assets/img/logo/logo.png';
                    ?>
                      <a href="products?range=normal#catalog" class="v2-mega-item">
                        <span class="v2-mega-thumb">
                          <img src="<?php echo htmlspecialchars($sp_img); ?>" alt="" width="44" height="52" loading="lazy">
                        </span>
                        <span class="v2-mega-text">
                          <span class="v2-mega-name"><?php echo htmlspecialchars($sp['nav_title'] ?? $sp['title']); ?></span>
                          <span class="v2-mega-cat"><?php echo htmlspecialchars($sp['category']); ?></span>
                        </span>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>

                <!-- RIGHT HALF: PREMIUM RANGE ONLY -->
                <div class="v2-mega-col is-premium">
                  <div class="v2-mega-head">
                    <div class="v2-mega-brand">
                      <span class="v2-mega-logo-badge">
                        <img src="assets/img/logo/logo-premium.png" alt="Double Trishul Premium" height="36">
                      </span>
                      <div>
                        <h3 class="v2-mega-title">Premium Range</h3>
                        <span class="v2-mega-sub"><?php echo (int)$v2_prm_count; ?> products · Sharbati, Besan, Poha, Pulses, Soya &amp; Pasta</span>
                      </div>
                    </div>
                    <a href="products?range=premium#catalog" class="v2-mega-view-all">
                      <span>View All Premium</span>
                      <span aria-hidden="true">→</span>
                    </a>
                  </div>
                  <div class="v2-mega-list">
                    <?php foreach ($v2_prm_products as $pp):
                      $pp_img  = $pp['image_url'] !== '' ? $pp['image_url'] : 'assets/img/logo/logo-premium.png';
                    ?>
                      <a href="products?range=premium#catalog" class="v2-mega-item">
                        <span class="v2-mega-thumb">
                          <img src="<?php echo htmlspecialchars($pp_img); ?>" alt="" width="44" height="52" loading="lazy">
                        </span>
                        <span class="v2-mega-text">
                          <span class="v2-mega-name"><?php echo htmlspecialchars($pp['nav_title'] ?? $pp['title']); ?></span>
                          <span class="v2-mega-cat"><?php echo htmlspecialchars($pp['category']); ?></span>
                        </span>
                      </a>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            </div>
          </li>

          <li>
            <a href="<?php echo htmlspecialchars($v2_recipes_url); ?>"<?php echo $v2_active === 'recipes' ? ' class="is-active" aria-current="page"' : ''; ?>>Recipes</a>
          </li>
          <li>
            <a href="<?php echo htmlspecialchars($v2_quality_url); ?>"<?php echo $v2_active === 'quality' ? ' class="is-active" aria-current="page"' : ''; ?>>Food Quality</a>
          </li>
          <li>
            <a href="gallery"<?php echo $v2_active === 'gallery' ? ' class="is-active" aria-current="page"' : ''; ?>>Gallery</a>
          </li>
          <li>
            <a href="contact"<?php echo $v2_active === 'contact' ? ' class="is-active" aria-current="page"' : ''; ?>>Contact Us</a>
          </li>
        </ul>
      </nav>

      <div class="h2-nav-actions">
        <a href="contact" class="h2-btn h2-btn-red h2-nav-cta">
          <span>Enquire Now</span>
          <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
        </a>
        <button type="button"
                class="h2-menu-btn"
                id="h2MenuOpenBtn"
                aria-label="Open navigation menu"
                aria-expanded="false"
                aria-controls="h2MobileDrawer">
          <i data-lucide="menu" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </header>
  <div class="v2-mega-backdrop" id="v2MegaBackdrop" aria-hidden="true"></div>

  <!-- Native <dialog> Mobile Navigation Drawer (with native <details> Brands & Products accordions!) -->
  <dialog class="h2-drawer" id="h2MobileDrawer" aria-label="Mobile Navigation">
    <div class="h2-drawer-head">
      <div class="h2-brand-lockup">
        <img src="assets/img/logo/logo.png" alt="Double Trishul" height="36">
      </div>
      <button type="button" class="h2-drawer-close" id="h2MenuCloseBtn" aria-label="Close navigation menu">
        <i data-lucide="x" aria-hidden="true"></i>
      </button>
    </div>
    <nav class="h2-drawer-nav" aria-label="Mobile Links">
      <a href="./"><span>Home</span><i data-lucide="chevron-right" aria-hidden="true"></i></a>
      <a href="about-us"><span>About Us</span><i data-lucide="chevron-right" aria-hidden="true"></i></a>

      <details class="v2-m-acc">
        <summary>
          <span>Brands</span>
          <i data-lucide="chevron-right" class="v2-m-chev" width="18" height="18" aria-hidden="true"></i>
        </summary>
        <div class="v2-m-panel">
          <a href="products?range=normal#catalog" class="v2-brand-dd-card" style="padding:0.65rem; background:var(--h2-red-tint); border-color:var(--h2-red-soft); border-bottom:1px solid var(--h2-red-soft);">
            <span class="v2-brand-dd-logo"><img src="assets/img/logo/logo.png" alt="Double Trishul"></span>
            <span>
              <span class="v2-brand-dd-title">Double Trishul</span>
              <span class="v2-brand-dd-sub">Standard · <?php echo (int)$v2_std_count; ?> Products</span>
            </span>
          </a>
          <a href="products?range=premium#catalog" class="v2-brand-dd-card is-premium" style="padding:0.65rem; background:#FDF3F4; border-color:rgba(197,31,43,0.2); border-bottom:1px solid rgba(197,31,43,0.2);">
            <span class="v2-brand-dd-logo is-premium"><img src="assets/img/logo/logo-premium.png" alt="Double Trishul Premium"></span>
            <span>
              <span class="v2-brand-dd-title">Double Trishul Premium</span>
              <span class="v2-brand-dd-sub">Premium · <?php echo (int)$v2_prm_count; ?> Products</span>
            </span>
          </a>
        </div>
      </details>

      <details class="v2-m-acc">
        <summary>
          <span>Products</span>
          <i data-lucide="chevron-right" class="v2-m-chev" width="18" height="18" aria-hidden="true"></i>
        </summary>
        <div class="v2-m-panel">
          <div class="v2-m-range-tabs" role="group" aria-label="Switch mobile product range">
            <button type="button" class="v2-m-range-tab is-active" data-v2m-tab="std" aria-pressed="true">Standard (<?php echo (int)$v2_std_count; ?>)</button>
            <button type="button" class="v2-m-range-tab" data-v2m-tab="prm" aria-pressed="false">Premium (<?php echo (int)$v2_prm_count; ?>)</button>
          </div>
          <div class="v2-m-prod-list" data-v2m-panel="std">
            <?php foreach ($v2_std_products as $sp): ?>
              <a href="products?range=normal#catalog" class="v2-m-prod-link">
                <img src="<?php echo htmlspecialchars($sp['image_url']); ?>" alt="" width="34" height="40" loading="lazy">
                <span><?php echo htmlspecialchars($sp['nav_title'] ?? $sp['title']); ?></span>
              </a>
            <?php endforeach; ?>
            <a href="products?range=normal#catalog" class="v2-m-view-all">View All Standard Range →</a>
          </div>
          <div class="v2-m-prod-list" data-v2m-panel="prm" hidden>
            <?php foreach ($v2_prm_products as $pp): ?>
              <a href="products?range=premium#catalog" class="v2-m-prod-link">
                <img src="<?php echo htmlspecialchars($pp['image_url']); ?>" alt="" width="34" height="40" loading="lazy">
                <span><?php echo htmlspecialchars($pp['nav_title'] ?? $pp['title']); ?></span>
              </a>
            <?php endforeach; ?>
            <a href="products?range=premium#catalog" class="v2-m-view-all">View All Premium Range →</a>
          </div>
        </div>
      </details>

      <a href="<?php echo htmlspecialchars($v2_recipes_url); ?>"><span>Recipes</span><i data-lucide="chevron-right" aria-hidden="true"></i></a>
      <a href="<?php echo htmlspecialchars($v2_quality_url); ?>"><span>Food Quality</span><i data-lucide="chevron-right" aria-hidden="true"></i></a>
      <a href="gallery"><span>Gallery</span><i data-lucide="chevron-right" aria-hidden="true"></i></a>
      <a href="contact"><span>Contact Us</span><i data-lucide="chevron-right" aria-hidden="true"></i></a>
    </nav>
    <div class="h2-drawer-foot">
      <a href="contact" class="h2-btn h2-btn-red" style="width:100%;">
        <span>Enquire Now</span>
        <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
      </a>
      <a href="tel:<?php echo htmlspecialchars($v2_contact['phone_primary_clean']); ?>" class="h2-btn h2-btn-outline" style="width:100%;">
        <i data-lucide="phone" aria-hidden="true"></i>
        <span><?php echo htmlspecialchars($v2_contact['phone_primary']); ?></span>
      </a>
    </div>
  </dialog>

  <script src="assets/js/v2-nav.js?v=<?php echo $v2_nav_js_ver; ?>" defer></script>
