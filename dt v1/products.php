<?php
require_once 'includes/db.php';

$page_title = "Products Catalog — Double Trishul Atta, Besan & Pure Dals | Agra";
$page_desc = "Explore Double Trishul's complete FMCG range of stone-ground chakki atta, sortex-cleaned besan, specialty maida, granular sooji, poha, pasta, vermicelli, soya chunks, and unpolished pulses.";
$page_keywords = "double trishul atta, chakki fresh atta, mp sharbati atta, chana besan, unpolished dals, agra staples";

$catalog_css_ver = file_exists(__DIR__ . '/assets/css/products-catalog.css') ? filemtime(__DIR__ . '/assets/css/products-catalog.css') : time();
$extra_css = '<link rel="stylesheet" href="assets/css/products-catalog.css?v=' . $catalog_css_ver . '">';

// Fetch all active products dynamically from MySQL
$db_products = db_fetch_all("SELECT * FROM `products` WHERE `status` != 'out_of_stock' ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC");
if (empty($db_products)) {
    $db_products = db_fetch_all("SELECT * FROM `products` ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC");
}

/**
 * Resolve any DB product into a structured catalog sidebar category key dynamically.
 */
if (!function_exists('dt_resolve_catalog_sidebar_key')) {
    function dt_resolve_catalog_sidebar_key(array $prod): string {
        $c = strtolower(trim((string)($prod['category'] ?? '')));
        $t = strtolower(trim((string)($prod['title'] ?? '')));

        if (strpos($c, 'pasta') !== false || strpos($c, 'macaroni') !== false || strpos($c, 'vermicelli') !== false ||
            strpos($t, 'pasta') !== false || strpos($t, 'macaroni') !== false || strpos($t, 'vermicelli') !== false) {
            return 'pasta_vermicelli';
        }
        if (strpos($c, 'atta') !== false || strpos($t, 'atta') !== false) {
            return 'atta';
        }
        if (strpos($c, 'maida') !== false || strpos($t, 'maida') !== false) {
            return 'maida';
        }
        if (strpos($c, 'besan') !== false || strpos($t, 'besan') !== false) {
            return 'besan';
        }
        if (strpos($c, 'sooji') !== false || strpos($c, 'suji') !== false || strpos($c, 'rawa') !== false || strpos($c, 'rava') !== false ||
            strpos($c, 'daliya') !== false || strpos($c, 'dalia') !== false ||
            strpos($t, 'sooji') !== false || strpos($t, 'suji') !== false || strpos($t, 'rawa') !== false || strpos($t, 'rava') !== false ||
            strpos($t, 'daliya') !== false || strpos($t, 'dalia') !== false) {
            return 'sooji_rawa';
        }
        if (strpos($c, 'poha') !== false || strpos($t, 'poha') !== false) {
            return 'poha';
        }
        if (strpos($c, 'soya') !== false || strpos($t, 'soya') !== false) {
            return 'soya';
        }
        return 'pulses';
    }
}

$catalog_taxonomy = [
    'atta' => [
        'title' => 'Whole Wheat Atta',
        'seo'   => 'Cold stone-milled Chakki Atta, royal MP Sharbati Wheat Flour, and Special Tandoori Atta crafted for natural nutrition and soft rotis.',
        'items' => [],
    ],
    'maida' => [
        'title' => 'Maida',
        'seo'   => 'Fine-textured Maida, Halwai Maida, and Patent Maida milled for crisp snacks, artisanal sweets, and uniform bakery results.',
        'items' => [],
    ],
    'besan' => [
        'title' => 'Besan',
        'seo'   => 'Sortex-cleaned pure Chana Dal Besan milled in Barik, Fine, Mota, and Dardara grades with authentic roasted aroma.',
        'items' => [],
    ],
    'sooji_rawa' => [
        'title' => 'Sooji & Rawa',
        'seo'   => 'Uniformly granulated Sooji, golden Kesari Rawa, and whole wheat Daliya for fluffy upma, idlis, halwa, and nourishing daily meals.',
        'items' => [],
    ],
    'poha' => [
        'title' => 'Poha',
        'seo'   => 'Crisp, clean-sorted Regular Poha and Premium Poha double-screened for uniform flattening and fluffy home-cooked taste.',
        'items' => [],
    ],
    'pulses' => [
        'title' => 'Pulses & Dals',
        'seo'   => 'Unpolished farm-sourced Indian pulses and cereals cleaned naturally without artificial glaze for authentic flavor.',
        'items' => [],
    ],
    'soya' => [
        'title' => 'Soya Products',
        'seo'   => 'Protein-rich Soya Chunks, Mini Soya Chunks, and Soya Granules offering tender bite and dependable daily plant protein.',
        'items' => [],
    ],
    'pasta_vermicelli' => [
        'title' => 'Pasta & Vermicelli',
        'seo'   => '100% Durum Wheat Pasta, Macaroni, and roasted Vermicelli crafted for clean non-sticky cooking in snacks and traditional desserts.',
        'items' => [],
    ],
];

$count_all = count($db_products);
$count_normal = 0;
$count_premium = 0;
$enriched_products = [];

foreach ($db_products as $order_idx => $prod) {
    $is_prem = !empty($prod['is_premium']);
    if ($is_prem) {
        $count_premium++;
    } else {
        $count_normal++;
    }

    $sidebar_key = dt_resolve_catalog_sidebar_key($prod);
    $legacy_group = function_exists('dt_get_product_category_group') ? dt_get_product_category_group($prod) : $sidebar_key;
    $prod_slug = trim((string)($prod['slug'] ?? ''));
    if ($prod_slug === '') {
        $prod_slug = 'product-' . intval($prod['id']);
    }

    // Subcategory entry built strictly from real database product records
    if (isset($catalog_taxonomy[$sidebar_key])) {
        $catalog_taxonomy[$sidebar_key]['items'][] = [
            'id'    => intval($prod['id']),
            'slug'  => $prod_slug,
            'title' => trim((string)$prod['title']),
            'range' => $is_prem ? 'premium' : 'normal',
        ];
    }

    $img_raw = trim((string)($prod['image_url'] ?? ''));
    $img_exists = false;
    if ($img_raw !== '') {
        if (strpos($img_raw, 'http://') === 0 || strpos($img_raw, 'https://') === 0) {
            $img_exists = true;
        } else {
            $img_exists = file_exists(__DIR__ . '/' . ltrim($img_raw, '/'));
        }
    }

    $prod['_order'] = $order_idx;
    $prod['_sidebar_key'] = $sidebar_key;
    $prod['_legacy_group'] = $legacy_group;
    $prod['_tier'] = $is_prem ? 'premium' : 'normal';
    $prod['_detail_url'] = !empty($prod['slug']) ? (string)$prod['slug'] : ('product-detail.php?id=' . intval($prod['id']));
    $prod['_img_valid'] = $img_exists;
    $enriched_products[] = $prod;
}

// Normalize initial URL parameters safely (preserving homepage & navbar links)
$req_cat_raw = strtolower(trim((string)($_GET['category'] ?? 'all')));
$req_range_raw = strtolower(trim((string)($_GET['range'] ?? 'all')));
$req_sub_raw = strtolower(trim((string)($_GET['sub'] ?? '')));

$initial_cat = 'all';
$initial_range = in_array($req_range_raw, ['normal', 'regular', 'premium'], true)
    ? ($req_range_raw === 'regular' ? 'normal' : $req_range_raw)
    : 'all';
$initial_sub = $req_sub_raw;

if ($req_cat_raw === 'premium') {
    $initial_range = 'premium';
    $initial_cat = 'all';
} elseif ($req_cat_raw === 'regular' || $req_cat_raw === 'normal') {
    $initial_range = 'normal';
    $initial_cat = 'all';
} elseif ($req_cat_raw === 'suji_rawa_daliya' || $req_cat_raw === 'sooji_maida' || $req_cat_raw === 'sooji_rawa') {
    $initial_cat = 'sooji_rawa';
} elseif ($req_cat_raw === 'poha_pulses') {
    $initial_cat = 'poha_pulses';
} elseif ($req_cat_raw === 'staples') {
    $initial_cat = 'pulses';
} elseif (isset($catalog_taxonomy[$req_cat_raw])) {
    $initial_cat = $req_cat_raw;
}

// Fetch dynamic catalogue intro header (Admin CMS synchronized)
$prod_cat_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'products_sec_catalog'");
$prod_cat_db = !empty($prod_cat_setting['setting_value']) ? json_decode($prod_cat_setting['setting_value'], true) : [];
$cat_default_title = !empty(trim($prod_cat_db['title'] ?? '')) ? $prod_cat_db['title'] : 'All Double Trishul Products';
$cat_default_desc  = !empty(trim($prod_cat_db['desc'] ?? '')) ? $prod_cat_db['desc'] : 'Browse Double Trishul Foods’ complete stone-milled FMCG range crafted in Agra with strict grain sorting and zero chemical preservatives.';

// Heading & SEO description defaults (updated dynamically client-side as filters change)
$seo_meta_map = [
    'all' => [
        'title' => $cat_default_title,
        'desc'  => $cat_default_desc,
    ],
    'poha_pulses' => [
        'title' => 'Poha, Pulses & Soya Staples',
        'desc'  => 'Wholesome Regular & Premium Poha, unpolished pulses, and high-protein soya products sorted for everyday kitchen cooking.',
    ],
];
foreach ($catalog_taxonomy as $k => $grp) {
    $seo_meta_map[$k] = [
        'title' => $grp['title'],
        'desc'  => $grp['seo'],
    ];
}

$active_seo = $seo_meta_map[$initial_cat] ?? $seo_meta_map['all'];
if ($initial_range === 'premium' && $initial_cat === 'all') {
    $active_seo = [
        'title' => 'Premium Range Products',
        'desc'  => 'Double Trishul’s signature reserve selection of fine Barik Besan, Durum Wheat Pasta, Kesari Rawa, Whole Wheat Daliya, Poha, and Soya staples.',
    ];
} elseif ($initial_range === 'normal' && $initial_cat === 'all') {
    $active_seo = [
        'title' => 'Normal Range Products',
        'desc'  => 'Trusted everyday kitchen staples — stone-ground Chakki Atta, Halwai Maida, Pure Besan, Sooji, and Poha packed fresh from our Agra mill.',
    ];
}

// Reusable dynamic filter renderer (Desktop Sticky Sidebar + Mobile <dialog> Drawer)
if (!function_exists('dt_render_catalog_filter_tree')) {
    function dt_render_catalog_filter_tree(
        string $scope_prefix,
        array $taxonomy,
        int $count_all,
        int $count_normal,
        int $count_premium,
        string $initial_cat,
        string $initial_range,
        string $initial_sub
    ): string {
        ob_start();
        ?>
        <div class="dt-filter-panel">
          <div class="dt-filter-top">
            <div class="dt-filter-top-title">
              <i class="ri-equalizer-line" aria-hidden="true"></i>
              <span>Filters</span>
            </div>
            <button type="button"
                    class="dt-filter-clear-btn"
                    data-filter-clear
                    <?php echo ($initial_cat === 'all' && $initial_range === 'all' && $initial_sub === '') ? 'hidden' : ''; ?>>
              Clear All
            </button>
          </div>

          <!-- Product Range Filter -->
          <div class="dt-filter-block">
            <h3 class="dt-filter-block-heading">Product Range</h3>
            <div class="dt-range-list" role="radiogroup" aria-label="Product Range Filter">
              <button type="button"
                      class="dt-range-btn <?php echo $initial_range === 'all' ? 'is-active' : ''; ?>"
                      data-filter-range="all"
                      aria-pressed="<?php echo $initial_range === 'all' ? 'true' : 'false'; ?>">
                <span class="dt-range-label">
                  <span class="dt-range-dot" aria-hidden="true"></span>
                  <span>All Ranges</span>
                </span>
                <span class="dt-filter-count"><?php echo $count_all; ?></span>
              </button>
              <button type="button"
                      class="dt-range-btn <?php echo $initial_range === 'normal' ? 'is-active' : ''; ?>"
                      data-filter-range="normal"
                      aria-pressed="<?php echo $initial_range === 'normal' ? 'true' : 'false'; ?>">
                <span class="dt-range-label">
                  <span class="dt-range-dot" aria-hidden="true"></span>
                  <span>Normal Range</span>
                </span>
                <span class="dt-filter-count"><?php echo $count_normal; ?></span>
              </button>
              <button type="button"
                      class="dt-range-btn <?php echo $initial_range === 'premium' ? 'is-active' : ''; ?>"
                      data-filter-range="premium"
                      aria-pressed="<?php echo $initial_range === 'premium' ? 'true' : 'false'; ?>">
                <span class="dt-range-label">
                  <span class="dt-range-dot" aria-hidden="true"></span>
                  <span>Premium Range</span>
                </span>
                <span class="dt-filter-count"><?php echo $count_premium; ?></span>
              </button>
            </div>
          </div>

          <!-- Dynamic Product Categories & Subcategory Accordions -->
          <div class="dt-filter-block">
            <h3 class="dt-filter-block-heading">Product Categories</h3>
            <a href="products?category=all#catalog"
               class="dt-cat-all-link <?php echo ($initial_cat === 'all' && $initial_sub === '') ? 'is-active' : ''; ?>"
               data-filter-cat="all"
               data-filter-sub="">
              <span>All Products</span>
              <span class="dt-filter-count"><?php echo $count_all; ?></span>
            </a>

            <div class="dt-cat-accordions">
              <?php foreach ($taxonomy as $cat_key => $cat_data):
                $cat_items = $cat_data['items'] ?? [];
                if (empty($cat_items)) continue;
                $cat_count = count($cat_items);
                $is_cat_open = ($initial_cat === $cat_key);
              ?>
                <details class="dt-cat-details <?php echo $is_cat_open ? 'is-cat-active' : ''; ?>"
                         data-acc-cat="<?php echo htmlspecialchars($cat_key); ?>"
                         <?php echo $is_cat_open ? 'open' : ''; ?>>
                  <summary class="dt-cat-summary">
                    <span class="dt-cat-sum-left">
                      <i class="ri-arrow-down-s-line dt-cat-chevron" aria-hidden="true"></i>
                      <span class="dt-cat-sum-name"><?php echo htmlspecialchars($cat_data['title']); ?></span>
                    </span>
                    <span class="dt-filter-count"><?php echo $cat_count; ?></span>
                  </summary>
                  <ul class="dt-cat-sublist">
                    <li>
                      <a href="products?category=<?php echo urlencode($cat_key); ?>#catalog"
                         class="dt-acc-link dt-acc-link-all <?php echo ($initial_cat === $cat_key && $initial_sub === '') ? 'is-active' : ''; ?>"
                         data-filter-cat="<?php echo htmlspecialchars($cat_key); ?>"
                         data-filter-sub="">
                        <span>All <?php echo htmlspecialchars($cat_data['title']); ?></span>
                        <span class="dt-filter-count"><?php echo $cat_count; ?></span>
                      </a>
                    </li>
                    <?php foreach ($cat_items as $sub):
                      $is_sub_active = ($initial_cat === $cat_key && $initial_sub === strtolower($sub['slug']));
                    ?>
                      <li>
                        <a href="products?category=<?php echo urlencode($cat_key); ?>&amp;sub=<?php echo urlencode($sub['slug']); ?>#catalog"
                           class="dt-acc-link <?php echo $is_sub_active ? 'is-active' : ''; ?>"
                           data-filter-cat="<?php echo htmlspecialchars($cat_key); ?>"
                           data-filter-sub="<?php echo htmlspecialchars(strtolower($sub['slug'])); ?>">
                          <span><?php echo htmlspecialchars($sub['title']); ?></span>
                        </a>
                      </li>
                    <?php endforeach; ?>
                  </ul>
                </details>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
        <?php
        return trim(ob_get_clean());
    }
}

// Fetch dynamic products hero with intelligent fallback (Admin CMS synchronized)
$prod_hero_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'products_sec_hero'");
$prod_hero_db = !empty($prod_hero_setting['setting_value']) ? json_decode($prod_hero_setting['setting_value'], true) : [];

$prod_hero = [
    'eyebrow'  => !empty(trim($prod_hero_db['eyebrow'] ?? '')) ? $prod_hero_db['eyebrow'] : '100% Traditional Stone Chakki Ground',
    'tagline'  => !empty(trim($prod_hero_db['tagline'] ?? '')) ? $prod_hero_db['tagline'] : 'दाल, बेसन एवं संपूर्ण चक्की आटा — 100% शुद्धता की गारंटी',
    'title_1'  => !empty(trim($prod_hero_db['title_1'] ?? '')) ? $prod_hero_db['title_1'] : 'PURE FLOURS &',
    'title_2'  => !empty(trim($prod_hero_db['title_2'] ?? '')) ? $prod_hero_db['title_2'] : 'UNPOLISHED DALS.',
    'desc'     => !empty(trim($prod_hero_db['desc'] ?? '')) ? $prod_hero_db['desc'] : 'Handpicked farm-sourced grains, cold stone-ground at slow RPM, and delivered fresh across 50,000+ Agra family kitchens and FMCG distributors.',
    'bg_image' => !empty(trim($prod_hero_db['bg_image'] ?? '')) ? $prod_hero_db['bg_image'] : 'uploads/cms/dt_chatgpt-image-sep-3-2026-12-28-03-pm_1788418722.png',
];

// Fetch dynamic Our Quality Promise section (Admin CMS synchronized)
$prod_guarantees_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'products_sec_guarantees'");
$prod_guarantees_db = !empty($prod_guarantees_setting['setting_value']) ? json_decode($prod_guarantees_setting['setting_value'], true) : [];

$prod_promise = [
    'eyebrow'       => !empty(trim($prod_guarantees_db['eyebrow'] ?? '')) ? $prod_guarantees_db['eyebrow'] : 'OUR QUALITY PROMISE',
    'title_1'       => !empty(trim($prod_guarantees_db['title_1'] ?? '')) ? $prod_guarantees_db['title_1'] : 'QUALITY YOU CAN TRUST,',
    'title_2'       => !empty(trim($prod_guarantees_db['title_2'] ?? '')) ? $prod_guarantees_db['title_2'] : 'IN EVERY GRAIN.',
    'hindi_tagline' => !empty(trim($prod_guarantees_db['hindi_tagline'] ?? '')) ? $prod_guarantees_db['hindi_tagline'] : 'हर दाने की गुणवत्ता, हर रसोई का भरोसा।',
    'desc'          => !empty(trim($prod_guarantees_db['desc'] ?? '')) ? $prod_guarantees_db['desc'] : 'From carefully selected ingredients to thoughtful processing, we focus on bringing quality food essentials to your everyday kitchen.',
];

$quality_pillars = [
    [
        'num'   => '01',
        'icon'  => 'ri-seedling-line',
        'title' => !empty(trim($prod_guarantees_db['p1_title'] ?? '')) ? $prod_guarantees_db['p1_title'] : 'Carefully Selected Grains',
        'hindi' => !empty(trim($prod_guarantees_db['p1_hindi'] ?? '')) ? $prod_guarantees_db['p1_hindi'] : 'गुणवत्ता से चुने गए अनाज',
        'desc'  => !empty(trim($prod_guarantees_db['p1_desc'] ?? ''))  ? $prod_guarantees_db['p1_desc']  : 'We focus on selecting suitable grains and ingredients for consistent quality and everyday use.',
    ],
    [
        'num'   => '02',
        'icon'  => 'ri-sparkling-line',
        'title' => !empty(trim($prod_guarantees_db['p2_title'] ?? '')) ? $prod_guarantees_db['p2_title'] : 'Thorough Cleaning',
        'hindi' => !empty(trim($prod_guarantees_db['p2_hindi'] ?? '')) ? $prod_guarantees_db['p2_hindi'] : 'बेहतर सफाई की प्रक्रिया',
        'desc'  => !empty(trim($prod_guarantees_db['p2_desc'] ?? ''))  ? $prod_guarantees_db['p2_desc']  : 'Careful cleaning helps remove unwanted impurities before the processing stage.',
    ],
    [
        'num'   => '03',
        'icon'  => 'ri-disc-line',
        'title' => !empty(trim($prod_guarantees_db['p3_title'] ?? '')) ? $prod_guarantees_db['p3_title'] : 'Traditional Milling Craft',
        'hindi' => !empty(trim($prod_guarantees_db['p3_hindi'] ?? '')) ? $prod_guarantees_db['p3_hindi'] : 'पारंपरिक पिसाई की कला',
        'desc'  => !empty(trim($prod_guarantees_db['p3_desc'] ?? ''))  ? $prod_guarantees_db['p3_desc']  : 'Our milling approach focuses on maintaining the natural character and quality of selected grains.',
    ],
    [
        'num'   => '04',
        'icon'  => 'ri-box-3-line',
        'title' => !empty(trim($prod_guarantees_db['p4_title'] ?? '')) ? $prod_guarantees_db['p4_title'] : 'Quality-Focused Packaging',
        'hindi' => !empty(trim($prod_guarantees_db['p4_hindi'] ?? '')) ? $prod_guarantees_db['p4_hindi'] : 'गुणवत्ता और सुरक्षा का ध्यान',
        'desc'  => !empty(trim($prod_guarantees_db['p4_desc'] ?? ''))  ? $prod_guarantees_db['p4_desc']  : 'Thoughtful packaging helps protect product quality during storage and delivery.',
    ],
];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
  <!-- ========================================================================
       SECTION 1: HERO BANNER (Dynamic Admin CMS — H1 Maintained)
       ======================================================================== -->
  <section class="hero-section" id="page-hero">
    <div class="hero-slide dt-page-hero-slide">
      <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($prod_hero['bg_image']); ?>');"></div>
      <?php
        $has_prod_content = !empty(trim($prod_hero['title_1'] ?? '')) || !empty(trim($prod_hero['title_2'] ?? ''));
        if ($has_prod_content):
      ?>
      <div class="hero-overlay"></div>
      <div class="dt-container">
        <div class="hero-content" style="max-width: 680px;" data-aos="fade-up">
          <div class="mb-2">
            <span class="dt-section-eyebrow is-gold mb-0 d-inline-flex align-items-center gap-1">
              <i class="ri-verified-badge-fill" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($prod_hero['eyebrow']); ?></span>
            </span>
          </div>
          <div class="dt-hindi-tagline mb-2"><?php echo htmlspecialchars($prod_hero['tagline']); ?></div>
          <h1 class="dt-section-title fs-1 mb-3">
            <span><?php echo htmlspecialchars($prod_hero['title_1']); ?></span><br>
            <span class="text-red"><?php echo htmlspecialchars($prod_hero['title_2']); ?></span>
          </h1>
          <p class="hero-desc mb-4"><?php echo htmlspecialchars($prod_hero['desc']); ?></p>
          <div>
            <a href="#catalog" class="dt-btn dt-btn-primary dt-btn-shimmer">
              <span>Browse Full Range</span>
              <i class="ri-arrow-down-line" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ========================================================================
       SECTION 2: TWO-COLUMN MODERN FMCG PRODUCT CATALOGUE
       ======================================================================== -->
  <section class="dt-cat-section" id="catalog" aria-label="Product Catalog">
    <div class="dt-cat-shell">
      <div class="dt-cat-layout">

        <!-- LEFT COLUMN: Sticky Product Filters Sidebar (Desktop >= 992px) -->
        <aside class="dt-cat-sidebar" aria-label="Product Filters">
          <?php echo dt_render_catalog_filter_tree(
              'desk',
              $catalog_taxonomy,
              $count_all,
              $count_normal,
              $count_premium,
              $initial_cat,
              $initial_range,
              $initial_sub
          ); ?>
        </aside>

        <!-- RIGHT COLUMN: Mobile Filter Trigger & Compact Product Grid -->
        <div class="dt-cat-main">

          <button type="button"
                  class="dt-mobile-filter-btn mb-3"
                  id="dtMobileFilterOpenBtn"
                  aria-expanded="false"
                  aria-controls="dtFilterDrawer">
            <i class="ri-filter-3-line" aria-hidden="true"></i>
            <span>Filters</span>
            <span class="dt-mobile-filter-badge" id="dtMobileFilterBadge" hidden>0</span>
          </button>

          <!-- Product Cards Grid (Dynamic MySQL) -->
          <div class="dt-cat-grid" id="catalogGrid">
            <?php foreach ($enriched_products as $p):
              $p_title = trim((string)$p['title']);
              $p_cat = trim((string)$p['category']);
              $p_desc = trim(strip_tags((string)($p['description'] ?? '')));
              if ($p_desc === '') {
                  $p_desc = 'Cleanly processed and packed fresh at Double Trishul Foods, Agra.';
              }
              $p_img = trim((string)($p['image_url'] ?? ''));
              $p_icon = trim((string)($p['icon'] ?? '')) ?: 'ti ti-package';
              $p_slug = trim((string)($p['slug'] ?? 'product-' . intval($p['id'])));
            ?>
              <div class="dt-cat-card-wrap dt-filter-item"
                   data-order="<?php echo intval($p['_order']); ?>"
                   data-title="<?php echo htmlspecialchars(strtolower($p_title)); ?>"
                   data-slug="<?php echo htmlspecialchars(strtolower($p_slug)); ?>"
                   data-category="<?php echo htmlspecialchars($p['_sidebar_key']); ?>"
                   data-cat-group="<?php echo htmlspecialchars($p['_legacy_group']); ?>"
                   data-raw-category="<?php echo htmlspecialchars($p_cat); ?>"
                   data-tier="<?php echo htmlspecialchars($p['_tier']); ?>">
                <article class="dt-cat-card">
                  <a href="<?php echo htmlspecialchars($p['_detail_url']); ?>" class="dt-cat-media-link">
                    <?php if ($p['_img_valid']): ?>
                      <img src="<?php echo htmlspecialchars($p_img); ?>"
                           alt="<?php echo htmlspecialchars($p_title . ' — Double Trishul ' . $p_cat); ?>"
                           loading="lazy"
                           decoding="async"
                           onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                      <div class="dt-cat-img-fallback" style="display:none;" aria-hidden="true">
                        <i class="<?php echo htmlspecialchars($p_icon); ?>"></i>
                        <span><?php echo htmlspecialchars($p_title); ?></span>
                      </div>
                    <?php else: ?>
                      <div class="dt-cat-img-fallback" aria-hidden="true">
                        <i class="<?php echo htmlspecialchars($p_icon); ?>"></i>
                        <span><?php echo htmlspecialchars($p_title); ?></span>
                      </div>
                    <?php endif; ?>
                  </a>

                  <div class="dt-cat-card-body">
                    <div class="dt-cat-card-label"><?php echo htmlspecialchars($p_cat); ?></div>
                    <h3 class="dt-cat-card-title">
                      <a href="<?php echo htmlspecialchars($p['_detail_url']); ?>">
                        <?php echo htmlspecialchars($p_title); ?>
                      </a>
                    </h3>
                    <p class="dt-cat-card-desc"><?php echo htmlspecialchars($p_desc); ?></p>
                    <a href="<?php echo htmlspecialchars($p['_detail_url']); ?>" class="dt-cat-card-cta">
                      <span>View Details</span>
                      <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </a>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>

          <!-- Empty Filter Combination State -->
          <div class="dt-cat-empty" id="catalogEmptyState" hidden>
            <div class="dt-cat-empty-icon"><i class="ri-search-eye-line" aria-hidden="true"></i></div>
            <h3>No products match this filter</h3>
            <p>Try switching product range or clearing the active category filter.</p>
            <button type="button" class="dt-btn dt-btn-primary py-2 px-4" data-filter-clear>Reset All Filters</button>
          </div>

          <!-- Pagination (Previous / Numbers / Next) -->
          <div class="dt-cat-pagination-wrap">
            <nav class="dt-cat-pagination" id="catalogPaginationControls" aria-label="Product pagination"></nav>
          </div>

        </div>
      </div>
    </div>

    <!-- Expose SEO Category Metadata for Instant Client-Side Heading & Intro Sync -->
    <script id="dtCatalogMetaJson" type="application/json"><?php echo json_encode([
        'categories' => $seo_meta_map,
        'initial'    => [
            'category' => $initial_cat,
            'range'    => $initial_range,
            'sub'      => $initial_sub,
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>

    <!-- Mobile / Tablet Slide-In Filter Drawer (<dialog> Top-Layer Navigation Drawer) -->
    <dialog class="dt-filter-drawer" id="dtFilterDrawer" aria-label="Filter Products">
      <div class="dt-drawer-scroller">
        <div class="dt-drawer-sheet">
          <div class="dt-drawer-head">
            <h2 class="dt-drawer-head-title">Filter Catalogue</h2>
            <button type="button" class="dt-drawer-close" id="dtDrawerCloseBtn" aria-label="Close filters" autofocus>
              <i class="ri-close-line" aria-hidden="true"></i>
            </button>
          </div>
          <div class="dt-drawer-body">
            <?php echo dt_render_catalog_filter_tree(
                'mob',
                $catalog_taxonomy,
                $count_all,
                $count_normal,
                $count_premium,
                $initial_cat,
                $initial_range,
                $initial_sub
            ); ?>
          </div>
        </div>
      </div>
    </dialog>
  </section>

  <!-- ========================================================================
       SECTION 3: OUR QUALITY PROMISE (4 PILLARS)
       ======================================================================== -->
  <section class="section-py dt-promise-section" id="purity-standards">
    <div class="dt-container">
      <div class="dt-promise-head text-center" data-aos="fade-up">
        <span class="dt-section-eyebrow is-gold">
          <i class="ri-shield-check-line" aria-hidden="true"></i>
          <span><?php echo htmlspecialchars($prod_promise['eyebrow']); ?></span>
        </span>
        <h2 class="dt-section-title dt-promise-title">
          <span><?php echo htmlspecialchars($prod_promise['title_1']); ?></span> <span class="text-red"><?php echo htmlspecialchars($prod_promise['title_2']); ?></span>
        </h2>
        <div class="dt-hindi-tagline dt-promise-hindi"><?php echo htmlspecialchars($prod_promise['hindi_tagline']); ?></div>
        <p class="dt-section-desc dt-promise-desc">
          <?php echo htmlspecialchars($prod_promise['desc']); ?>
        </p>
      </div>

      <div class="row g-4 align-items-stretch">
        <?php foreach ($quality_pillars as $p_idx => $pillar): ?>
        <div class="col-lg-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="<?php echo $p_idx * 80; ?>">
          <article class="dt-promise-card w-100">
            <div class="dt-promise-card-top">
              <span class="dt-promise-num"><?php echo htmlspecialchars($pillar['num']); ?></span>
              <span class="dt-promise-icon" aria-hidden="true">
                <i class="<?php echo htmlspecialchars($pillar['icon']); ?>"></i>
              </span>
            </div>
            <h3 class="dt-promise-card-title"><?php echo htmlspecialchars($pillar['title']); ?></h3>
            <div class="dt-promise-card-hindi"><?php echo htmlspecialchars($pillar['hindi']); ?></div>
            <p class="dt-promise-card-desc"><?php echo htmlspecialchars($pillar['desc']); ?></p>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- MASTER UNIVERSAL ORDER CTA BANNER -->
  <?php include 'includes/cta-banner.php'; ?>
</main>

<?php include 'includes/footer.php'; ?>
