<?php
/**
 * Double Trishul Foods — Master Navbar Include
 */
$current_page = basename($_SERVER['PHP_SELF']);

// Fetch active products dynamically for Products Mega Menu (Normal Range vs Premium Range)
$nav_db_ok = function_exists('is_db_connected') ? is_db_connected() : false;
$nav_normal_products = [];
$nav_premium_products = [];

if ($nav_db_ok && function_exists('db_fetch_all')) {
    $nav_all_products = db_fetch_all(
        "SELECT `id`, `slug`, `title`, `is_premium`, `image_url`, `status`
         FROM `products`
         WHERE `status` IS NULL
            OR `status` NOT IN ('out_of_stock', 'inactive', 'draft', 'unpublished')
         ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC"
    );
    foreach ($nav_all_products as $np) {
        if ((int)($np['is_premium'] ?? 0) === 1) {
            $nav_premium_products[] = $np;
        } else {
            $nav_normal_products[] = $np;
        }
    }
}

if (!function_exists('dt_resolve_nav_product_href')) {
    function dt_resolve_nav_product_href(array $p): string {
        return !empty($p['slug']) ? (string)$p['slug'] : ('product-detail.php?id=' . intval($p['id']));
    }
}

if (!function_exists('dt_nav_product_img_valid')) {
    function dt_nav_product_img_valid(string $img): bool {
        if ($img === '') return false;
        if (strpos($img, 'http://') === 0 || strpos($img, 'https://') === 0) return true;
        return file_exists(__DIR__ . '/../' . ltrim($img, '/'));
    }
}
if (!function_exists('dt_render_nav_dropdown_items')) {
    function dt_render_nav_dropdown_items(array $items, bool $is_mobile = false): string {
        $cls_item  = $is_mobile ? 'dt-mob-mega-item' : 'dt-mega-item';
        $cls_thumb = $is_mobile ? 'dt-mob-mega-thumb' : 'dt-mega-thumb';
        $cls_name  = $is_mobile ? 'dt-mob-mega-name' : 'dt-mega-name';
        $out = '';
        foreach ($items as $p) {
            $href = dt_resolve_nav_product_href($p);
            $img  = trim((string)($p['image_url'] ?? ''));
            $ok   = dt_nav_product_img_valid($img);
            $title_esc = htmlspecialchars((string)($p['title'] ?? ''));
            $href_esc  = htmlspecialchars($href);

            $thumb_inner = $ok
                ? '<img src="' . htmlspecialchars($img) . '" alt="' . $title_esc . '" loading="lazy" decoding="async" onerror="this.style.display=\'none\';this.nextElementSibling.style.display=\'flex\';">'
                  . '<span class="dt-mega-thumb-fallback" style="display:none;"><i class="ri-shopping-bag-3-line"></i></span>'
                : '<span class="dt-mega-thumb-fallback"><i class="ri-shopping-bag-3-line"></i></span>';

            $arrow = $is_mobile ? '' : '<i class="ri-arrow-right-s-line dt-mega-row-arrow" aria-hidden="true"></i>';
            $out .= '<a href="' . $href_esc . '" class="' . $cls_item . '">'
                  . '<span class="' . $cls_thumb . '">' . $thumb_inner . '</span>'
                  . '<span class="' . $cls_name . '">' . $title_esc . '</span>'
                  . $arrow
                  . '</a>';
        }
        return $out;
    }
}
?>
  <!-- ========================================================================
       FLOATING PILL NAVBAR (Products & Red Premium Range Dropdowns)
       ======================================================================== -->
  <header class="dt-navbar-wrapper">
    <nav class="dt-navbar" aria-label="Main Navigation">
      <!-- Left Logo -->
      <a href="./" class="dt-nav-logo" title="Double Trishul Home">
        <img src="assets/img/logo/logo.png" alt="Double Trishul Logo" height="54" style="height: 54px; width: auto;">
      </a>

      <!-- Center Nav Links -->
      <ul class="dt-nav-menu">
        <li><a href="./" class="dt-nav-link <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>">Home</a></li>
        <li><a href="about-us" class="dt-nav-link <?php echo ($current_page == 'about-us.php' || $current_page == 'our-story.php') ? 'active' : ''; ?>">About Us</a></li>
        <li class="dt-nav-has-mega">
          <a href="products?range=normal#catalog"
             class="dt-nav-link dt-nav-mega-trigger <?php echo ($current_page == 'products.php' || $current_page == 'product-detail.php') ? 'active' : ''; ?>"
             id="dtProductsTrigger"
             data-mega-target="dtProductsMegaMenu"
             aria-expanded="false"
             aria-controls="dtProductsMegaMenu"
             aria-haspopup="true">
            <span>Products</span>
            <i class="ri-arrow-down-s-line dt-nav-caret" aria-hidden="true"></i>
          </a>
        </li>
        <li class="dt-nav-has-mega">
          <a href="products?range=premium#catalog"
             class="dt-nav-link dt-nav-mega-trigger dt-nav-premium-link"
             id="dtPremiumTrigger"
             data-mega-target="dtPremiumMegaMenu"
             aria-expanded="false"
             aria-controls="dtPremiumMegaMenu"
             aria-haspopup="true">
            <i class="ri-vip-crown-2-fill dt-nav-prem-icon" aria-hidden="true"></i>
            <span>Premium</span>
            <i class="ri-arrow-down-s-line dt-nav-caret" aria-hidden="true"></i>
          </a>
        </li>
        <li><a href="recipes" class="dt-nav-link <?php echo ($current_page == 'recipes.php' || $current_page == 'recipe-detail.php') ? 'active' : ''; ?>">Recipes</a></li>
        <li><a href="food-quality" class="dt-nav-link <?php echo ($current_page == 'food-quality.php') ? 'active' : ''; ?>">Food Quality</a></li>
        <li><a href="gallery" class="dt-nav-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">Gallery</a></li>
        <li><a href="contact" class="dt-nav-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">Contact</a></li>
      </ul>

      <!-- Right Actions & Secondary Logo -->
      <div class="dt-nav-right">
        <a href="./" class="dt-nav-badge d-none d-lg-block" title="Double Trishul 45 Years of Trust">
          <img src="assets/img/logo/logo-45y.png" alt="Double Trishul 45Y" height="48" style="height: 48px; width: auto;">
        </a>
        <a href="contact" class="dt-btn dt-btn-primary dt-btn-nav dt-btn-shimmer d-none d-md-inline-flex">
          <span>Enquire Now</span>
          <i class="ri-arrow-right-line"></i>
        </a>
        <button class="dt-nav-toggle" aria-label="Toggle Mobile Navigation">
          <i class="ri-menu-3-line"></i>
        </button>
      </div>
    </nav>

    <!-- Navbar-Matched Dropdown Positioner (Normal Products & Premium Products) -->
    <div class="dt-mega-positioner">
      <div class="dt-mega-stage">
      <!-- 1. Products (Normal Range) Dropdown -->
      <div class="dt-mega-dropdown" id="dtProductsMegaMenu" role="region" aria-label="Products Menu" aria-hidden="true">
        <div class="dt-mega-inner">
          <div class="dt-mega-col-head">
            <h3 class="dt-mega-col-title">
              <span class="dt-mega-dot is-gold" aria-hidden="true"></span>
              <span>Products — Normal Range</span>
            </h3>
            <a href="products" class="dt-mega-head-link">
              <span>View All Products</span>
              <i class="ri-arrow-right-line" aria-hidden="true"></i>
            </a>
          </div>
          <?php if (!$nav_db_ok): ?>
            <div class="dt-mega-state is-error">
              <i class="ri-error-warning-line" aria-hidden="true"></i>
              <span>Unable to load products right now.</span>
              <button type="button" class="dt-mega-retry-btn" data-mega-retry>Retry</button>
            </div>
          <?php elseif (empty($nav_normal_products)): ?>
            <div class="dt-mega-empty">No Normal Range products available.</div>
          <?php else: ?>
            <div class="dt-mega-list-grid" id="dtMegaNormalGrid">
              <?php echo dt_render_nav_dropdown_items($nav_normal_products, false); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- 2. Premium Range Dropdown -->
      <div class="dt-mega-dropdown is-premium-panel" id="dtPremiumMegaMenu" role="region" aria-label="Premium Range Menu" aria-hidden="true">
        <div class="dt-mega-inner">
          <div class="dt-mega-col-head is-premium-head">
            <h3 class="dt-mega-col-title is-premium-title">
              <i class="ri-vip-crown-2-fill dt-prem-crown-icon" aria-hidden="true"></i>
              <span>Premium Range</span>
            </h3>
            <a href="products?range=premium#catalog" class="dt-mega-head-link is-premium-link">
              <span>Explore Premium</span>
              <i class="ri-arrow-right-line" aria-hidden="true"></i>
            </a>
          </div>
          <?php if (!$nav_db_ok): ?>
            <div class="dt-mega-state is-error">
              <i class="ri-error-warning-line" aria-hidden="true"></i>
              <span>Unable to load premium products right now.</span>
              <button type="button" class="dt-mega-retry-btn" data-mega-retry>Retry</button>
            </div>
          <?php elseif (empty($nav_premium_products)): ?>
            <div class="dt-mega-empty">No Premium Range products available.</div>
          <?php else: ?>
            <div class="dt-mega-list-grid" id="dtMegaPremiumGrid">
              <?php echo dt_render_nav_dropdown_items($nav_premium_products, false); ?>
            </div>
          <?php endif; ?>
        </div>
      </div>
      </div>
    </div>
  </header>

  <!-- Mobile Backdrop & Right-Side Light Luxury Drawer -->
  <div class="dt-mobile-backdrop" id="dtMobileBackdrop" aria-hidden="true"></div>
  <aside class="dt-mobile-overlay" id="dtMobileDrawer" data-lenis-prevent aria-hidden="true" role="dialog" aria-label="Mobile Navigation Drawer">
    <!-- 1. Drawer Header with Both Logos & Close Button -->
    <div class="dt-drawer-header">
      <div class="dt-drawer-brand">
        <img src="assets/img/logo/logo.png" alt="Double Trishul Logo" class="dt-drawer-logo">
        <img src="assets/img/logo/logo-45y.png" alt="45 Years Trust Logo" class="dt-drawer-badge">
      </div>
      <button class="dt-mobile-close" aria-label="Close Menu">
        <i class="ri-close-line"></i>
      </button>
    </div>

    <!-- 2. Clean Navigation Links (with Products & Premium Expandable Accordions) -->
    <ul class="dt-mobile-menu">
      <li>
        <a href="./" class="dt-mobile-link <?php echo ($current_page == 'index.php' || $current_page == '') ? 'active' : ''; ?>">
          <span class="dt-mobile-link-left">
            <i class="ri-home-5-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">Home</span>
          </span>
          <i class="ri-arrow-right-s-line dt-mobile-arrow"></i>
        </a>
      </li>
      <li>
        <a href="about-us" class="dt-mobile-link <?php echo ($current_page == 'about-us.php' || $current_page == 'our-story.php') ? 'active' : ''; ?>">
          <span class="dt-mobile-link-left">
            <i class="ri-history-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">About Us</span>
          </span>
          <i class="ri-arrow-right-s-line dt-mobile-arrow"></i>
        </a>
      </li>

      <!-- Mobile Normal Products Accordion -->
      <li class="dt-mobile-prod-li">
        <button type="button"
                class="dt-mobile-link dt-mobile-acc-toggle <?php echo ($current_page == 'products.php' || $current_page == 'product-detail.php') ? 'active' : ''; ?>"
                id="dtMobileProductsToggle"
                aria-expanded="false"
                aria-controls="dtMobileProductsAccordion">
          <span class="dt-mobile-link-left">
            <i class="ri-store-2-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">Products</span>
          </span>
          <i class="ri-arrow-down-s-line dt-mobile-arrow dt-mobile-acc-caret" aria-hidden="true"></i>
        </button>
        <div class="dt-mobile-acc-panel" id="dtMobileProductsAccordion" hidden>
          <?php if (!$nav_db_ok): ?>
            <div class="dt-mob-mega-empty">Unable to load products right now.</div>
          <?php elseif (empty($nav_normal_products)): ?>
            <div class="dt-mob-mega-empty">No Normal Range products available.</div>
          <?php else: ?>
            <div class="dt-mob-mega-grid" id="dtMobNormalGrid">
              <?php echo dt_render_nav_dropdown_items($nav_normal_products, true); ?>
            </div>
            <a href="products?range=normal#catalog" class="dt-mob-all-link">View Normal Range <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          <?php endif; ?>
        </div>
      </li>

      <!-- Mobile Premium Range Accordion (Red Accent + Crown Icon) -->
      <li class="dt-mobile-prod-li">
        <button type="button"
                class="dt-mobile-link dt-mobile-acc-toggle is-premium-mob"
                id="dtMobilePremiumToggle"
                aria-expanded="false"
                aria-controls="dtMobilePremiumAccordion">
          <span class="dt-mobile-link-left">
            <i class="ri-vip-crown-2-fill dt-mobile-icon"></i>
            <span class="dt-mobile-title">Premium</span>
          </span>
          <i class="ri-arrow-down-s-line dt-mobile-arrow dt-mobile-acc-caret" aria-hidden="true"></i>
        </button>
        <div class="dt-mobile-acc-panel" id="dtMobilePremiumAccordion" hidden>
          <?php if (!$nav_db_ok): ?>
            <div class="dt-mob-mega-empty">Unable to load premium products right now.</div>
          <?php elseif (empty($nav_premium_products)): ?>
            <div class="dt-mob-mega-empty">No Premium Range products available.</div>
          <?php else: ?>
            <div class="dt-mob-mega-grid" id="dtMobPremiumGrid">
              <?php echo dt_render_nav_dropdown_items($nav_premium_products, true); ?>
            </div>
            <a href="products?range=premium#catalog" class="dt-mob-all-link">Explore Premium Range <i class="ri-arrow-right-line" aria-hidden="true"></i></a>
          <?php endif; ?>
        </div>
      </li>
      <li>
        <a href="recipes" class="dt-mobile-link <?php echo ($current_page == 'recipes.php' || $current_page == 'recipe-detail.php') ? 'active' : ''; ?>">
          <span class="dt-mobile-link-left">
            <i class="ri-restaurant-2-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">Recipes</span>
          </span>
          <i class="ri-arrow-right-s-line dt-mobile-arrow"></i>
        </a>
      </li>
      <li>
        <a href="food-quality" class="dt-mobile-link <?php echo ($current_page == 'food-quality.php') ? 'active' : ''; ?>">
          <span class="dt-mobile-link-left">
            <i class="ri-shield-check-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">Food Quality</span>
          </span>
          <i class="ri-arrow-right-s-line dt-mobile-arrow"></i>
        </a>
      </li>
      <li>
        <a href="gallery" class="dt-mobile-link <?php echo ($current_page == 'gallery.php') ? 'active' : ''; ?>">
          <span class="dt-mobile-link-left">
            <i class="ri-gallery-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">Media Gallery</span>
          </span>
          <i class="ri-arrow-right-s-line dt-mobile-arrow"></i>
        </a>
      </li>
      <li>
        <a href="contact" class="dt-mobile-link <?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>">
          <span class="dt-mobile-link-left">
            <i class="ri-mail-send-line dt-mobile-icon"></i>
            <span class="dt-mobile-title">Contact Us</span>
          </span>
          <i class="ri-arrow-right-s-line dt-mobile-arrow"></i>
        </a>
      </li>
    </ul>

    <!-- 3. Drawer Footer Action (Enquire Now Button) -->
    <div class="dt-drawer-footer">
      <a href="contact" class="dt-btn dt-btn-primary dt-btn-shimmer w-100 justify-content-center py-2" style="border-radius: 50px; font-size: 0.9rem; font-weight: 700;">
        <i class="ri-mail-send-line me-1"></i> Enquire Now
      </a>
      <div class="dt-drawer-footer-note">
        🔱 45+ Years of Tradition & Purity
      </div>
    </div>
  </aside>
