<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — MASTER PRODUCTS CATALOG HUB
 * Section-Based Architecture (Master Catalog Grid, Hero Banner, Purity Standards, Order CTA, Add Product)
 * Direct Navigation to Product Detail CMS Studio per Product (Zero Confusion)
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Products Catalog Hub";
$admin_current = 'products-cms.php';

// 1. Fetch all products from MySQL
$products = db_fetch_all("SELECT * FROM `products` ORDER BY `sort_order` ASC, `id` ASC");
$total_products = count($products);

$count_premium = 0;
$count_regular = 0;
foreach ($products as $p) {
    if (!empty($p['is_premium'])) {
        $count_premium++;
    } else {
        $count_regular++;
    }
}

// Fetch Master Categories from site_settings or DB
$cat_row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_categories_master'");
if ($cat_row && !empty($cat_row['setting_value'])) {
    $all_categories = json_decode($cat_row['setting_value'], true);
} else {
    $db_categories_res = db_fetch_all("SELECT DISTINCT category FROM `products` WHERE category IS NOT NULL AND category != '' ORDER BY category ASC");
    $all_categories = [];
    foreach ($db_categories_res as $c_row) {
        if (!empty($c_row['category'])) $all_categories[] = trim($c_row['category']);
    }
}
if (empty($all_categories) || !is_array($all_categories)) {
    $all_categories = ['Special Atta', 'Pure Besan', 'Unpolished Dals', 'Daliya', 'Rawa', 'Speciality Staples'];
}
$all_categories = array_values(array_unique(array_filter($all_categories)));

// Count products per category
$cat_counts = [];
foreach ($products as $p_item) {
    $c_name = trim($p_item['category']);
    $cat_counts[$c_name] = ($cat_counts[$c_name] ?? 0) + 1;
}

// 2. Fetch Products Hero Section from site_settings
$prod_hero_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'products_sec_hero'");
$prod_hero = !empty($prod_hero_setting['setting_value']) ? json_decode($prod_hero_setting['setting_value'], true) : [
    'eyebrow' => '100% Traditional Stone Chakki Ground',
    'tagline' => 'दाल, बेसन एवं संपूर्ण चक्की आटा — 100% शुद्धता की गारंटी',
    'title_1' => 'PURE FLOURS &',
    'title_2' => 'UNPOLISHED DALS.',
    'desc' => 'Handpicked farm-sourced grains, cold stone-ground at slow RPM, and delivered fresh across 50,000+ Agra family kitchens and FMCG distributors.',
    'bg_image' => 'uploads/cms/dt_chatgpt-image-sep-3-2026-12-28-03-pm_1788418722.png'
];

// 2B. Fetch Products Catalog Default Header from site_settings
$prod_cat_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'products_sec_catalog'");
$prod_cat_db = !empty($prod_cat_setting['setting_value']) ? json_decode($prod_cat_setting['setting_value'], true) : [];
$prod_catalog_hdr = [
    'title' => !empty(trim($prod_cat_db['title'] ?? '')) ? $prod_cat_db['title'] : 'All Double Trishul Products',
    'desc'  => !empty(trim($prod_cat_db['desc'] ?? ''))  ? $prod_cat_db['desc']  : 'Browse Double Trishul Foods’ complete stone-milled FMCG range crafted in Agra with strict grain sorting and zero chemical preservatives.',
];

// 3. Fetch Our Quality Promise (4 Pillars) from site_settings
$prod_guarantees_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'products_sec_guarantees'");
$prod_guarantees_db = !empty($prod_guarantees_setting['setting_value']) ? json_decode($prod_guarantees_setting['setting_value'], true) : [];
$prod_guarantees = array_merge([
    'eyebrow'       => 'OUR QUALITY PROMISE',
    'title_1'       => 'QUALITY YOU CAN TRUST,',
    'title_2'       => 'IN EVERY GRAIN.',
    'hindi_tagline' => 'हर दाने की गुणवत्ता, हर रसोई का भरोसा।',
    'desc'          => 'From carefully selected ingredients to thoughtful processing, we focus on bringing quality food essentials to your everyday kitchen.',
    'p1_title'      => 'Carefully Selected Grains',
    'p1_hindi'      => 'गुणवत्ता से चुने गए अनाज',
    'p1_desc'       => 'We focus on selecting suitable grains and ingredients for consistent quality and everyday use.',
    'p2_title'      => 'Thorough Cleaning',
    'p2_hindi'      => 'बेहतर सफाई की प्रक्रिया',
    'p2_desc'       => 'Careful cleaning helps remove unwanted impurities before the processing stage.',
    'p3_title'      => 'Traditional Milling Craft',
    'p3_hindi'      => 'पारंपरिक पिसाई की कला',
    'p3_desc'       => 'Our milling approach focuses on maintaining the natural character and quality of selected grains.',
    'p4_title'      => 'Quality-Focused Packaging',
    'p4_hindi'      => 'गुणवत्ता और सुरक्षा का ध्यान',
    'p4_desc'       => 'Thoughtful packaging helps protect product quality during storage and delivery.',
], is_array($prod_guarantees_db) ? $prod_guarantees_db : []);

// 4. Fetch Global Order CTA from site_settings (synced across site)
$site_contact = get_site_contact();
$prod_cta = function_exists('get_global_cta') ? get_global_cta() : [
    'eyebrow' => 'Agra Heritage Direct Dispatch',
    'title_1' => 'GET PURE WHOLE GRAIN',
    'title_2' => 'IN EVERY MEAL',
    'tagline' => 'घर का स्वाद, डबल त्रिशूल के साथ — 100% शुद्ध ताज़ा आटा',
    'desc' => 'Order fresh whole wheat chakki atta and pure besan directly from our Agra milling plant.',
    'phone' => $site_contact['phone_primary']
];

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <!-- ========================================================================
       MAIN ADMIN PRODUCTS CMS CONTENT AREA
       ======================================================================== -->
  <div class="dt-admin-main">
    
    <!-- Topbar Header -->
    <header class="dt-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="dt-icon-btn d-lg-none" id="sidebarToggle">
          <i class="ri-menu-2-line"></i>
        </button>
        <div>
          <h4 class="mb-0" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; color: #1A1715;">
            🌾 Products Master Catalog Hub
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Manage all <?php echo $total_products; ?> products, Premium vs Normal ranges, catalog page sections, and jump directly to single product detail studios.</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="switchToTab('sec-new-product')">
          <i class="ri-add-line"></i> + Create New Product
        </button>
        <a href="../products.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live Products ↗
        </a>
      </div>
    </header>

    <!-- Horizontal Sticky Section Tab Navigator -->
    <nav class="dt-cms-section-nav" id="cmsSectionNav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="sec-catalog">
        <i class="ri-store-2-line text-warning"></i> 1. All Products Catalog (<?php echo $total_products; ?>)
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-hero">
        <i class="ri-image-2-line text-danger"></i> 2. Hero Banner &amp; Intro
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-guarantees">
        <i class="ri-shield-check-line text-warning"></i> 3. Our Quality Promise
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-cta">
        <i class="ri-phone-fill text-danger"></i> 4. Order CTA Banner
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-new-product" style="border-color: var(--dt-red); color: var(--dt-red); font-weight: 800;">
        <i class="ri-add-circle-fill text-danger"></i> + Add New Staple
      </a>
    </nav>

    <!-- Main Content Tab Container -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           SECTION 1: MASTER CATALOG DIRECTORY & INVENTORY GRID
           ==================================================================== -->
      <div class="dt-cms-pane active" id="sec-catalog">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-store-2-fill"></i> Master Catalog Directory</span>
              <h3 class="dt-admin-card-title mt-2">Active Brand Staples & Live Inventory</h3>
              <p class="text-muted small mb-0">Click <strong>"✏️ Edit in Detail Studio"</strong> on any staple to edit all 8 sections (Showcase, 4-Stage Milling, Wisdom Specs, Nutrition, FAQs, Reviews, & Pantry).</p>
            </div>
            <div class="d-flex gap-2 align-items-center flex-wrap">
              <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="switchToTab('sec-new-product')">
                <i class="ri-add-circle-line"></i> + Create New Product
              </button>
            </div>
          </div>

          <!-- Category Pills & Tier Filters & Search -->
          <div class="row g-3 align-items-center justify-content-between mb-4">
            <div class="col-lg-8">
              <div class="d-flex gap-2 flex-wrap align-items-center" id="categoryFilterBar">
                <button class="dt-action-btn active" onclick="filterProducts('all', this)">
                  All Products (<?php echo $total_products; ?>)
                </button>
                <button class="dt-action-btn" onclick="filterProducts('premium', this)" style="border-color: #F59E0B; color: #B45309; font-weight: 700;">
                  <i class="ri-vip-crown-fill text-warning"></i> ⭐ Premium Range (<?php echo $count_premium; ?>)
                </button>
                <button class="dt-action-btn" onclick="filterProducts('regular', this)">
                  <i class="ti ti-wheat text-muted"></i> 🌾 Normal Range (<?php echo $count_regular; ?>)
                </button>
                <?php foreach ($all_categories as $cat_pill): ?>
                  <?php $c_cnt = $cat_counts[$cat_pill] ?? 0; ?>
                  <button class="dt-action-btn" onclick="filterProducts('<?php echo htmlspecialchars(addslashes($cat_pill)); ?>', this)">
                    <?php echo htmlspecialchars($cat_pill); ?> (<?php echo $c_cnt; ?>)
                  </button>
                <?php endforeach; ?>
                <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 py-1 fw-bold d-inline-flex align-items-center gap-1 shadow-sm ms-auto" onclick="openCategoryManagerModal()" style="font-size: 0.8rem; border-width: 1.5px;">
                  <i class="ri-price-tag-3-line"></i> 🏷️ Manage Categories
                </button>
              </div>
            </div>
            <div class="col-lg-4">
              <div class="input-group">
                <span class="input-group-text bg-white" style="border: 1.5px dashed var(--dt-gold-border); border-right: none; color: #7A7167;"><i class="ri-search-line"></i></span>
                <input type="text" class="form-control" id="productSearchInput" placeholder="Search by title, hindi name, category..." onkeyup="searchProductCards()" style="border: 1.5px dashed var(--dt-gold-border); border-left: none;">
              </div>
            </div>
          </div>

          <!-- 3-Column Product Cards Grid -->
          <div class="row g-4" id="catalogProductGrid">
            <?php foreach ($products as $idx => $p): ?>
              <?php
                $sizesArr = !empty($p['sizes_json']) ? json_decode($p['sizes_json'], true) : [];
                $sizes_str = is_array($sizesArr) ? implode(', ', $sizesArr) : $p['sizes_json'];
                
                $pricesArr = !empty($p['prices_json']) ? json_decode($p['prices_json'], true) : [];
                $price_mrp = is_array($pricesArr) ? ($pricesArr['MRP'] ?? reset($pricesArr)) : $p['prices_json'];

                $is_prem = !empty($p['is_premium']);
                $tier_tag = $is_prem ? 'premium' : 'regular';
              ?>
              <div class="col-lg-4 col-md-6 product-catalog-card-item" data-category="<?php echo htmlspecialchars($p['category']); ?>" data-tier="<?php echo $tier_tag; ?>" data-title="<?php echo strtolower(htmlspecialchars($p['title'] . ' ' . $p['hindi_title'])); ?>">
                <div class="dt-direct-card p-4 h-100 d-flex flex-column justify-content-between">
                  
                  <div>
                    <!-- Top Meta Badges -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <span class="badge bg-danger-subtle text-danger fw-bold">
                        <i class="<?php echo htmlspecialchars($p['icon'] ?: 'ti ti-wheat'); ?> me-1"></i> <?php echo htmlspecialchars($p['category']); ?>
                      </span>

                      <?php if ($is_prem): ?>
                        <span class="badge" style="background: linear-gradient(135deg, #F59E0B, #D97706); color: #FFF; font-weight: 700;">
                          <i class="ri-vip-crown-fill me-1"></i> ⭐ Premium Range
                        </span>
                      <?php else: ?>
                        <span class="badge bg-secondary-subtle text-dark">
                          <i class="ti ti-wheat me-1"></i> Normal Range
                        </span>
                      <?php endif; ?>
                    </div>

                    <!-- Pack Visual Frame -->
                    <div style="height: 240px; background: #F8F5F0; border-radius: 12px; display: flex; align-items: center; justify-content: center; overflow: hidden; margin-bottom: 1.25rem; border: 1.5px dashed var(--dt-gold-border); position: relative;">
                      <?php if (!empty($p['image_url'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($p['image_url'])); ?>" alt="<?php echo htmlspecialchars($p['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                      <?php else: ?>
                        <div class="text-center text-muted p-3">
                          <i class="ti ti-wheat text-danger" style="font-size: 2.8rem;"></i>
                          <div class="small fw-semibold mt-1">No Image Uploaded</div>
                          <div style="font-size: 0.72rem; color: #888;">Upload in Detail Studio</div>
                        </div>
                      <?php endif; ?>
                    </div>

                    <!-- Titles & Details -->
                    <div class="d-flex align-items-start justify-content-between gap-2 mb-1">
                      <h4 class="fw-bold text-dark fs-6 mb-0"><?php echo ($idx + 1) . '. ' . htmlspecialchars($p['title']); ?></h4>
                      <span class="badge bg-success-subtle text-success small"><?php echo htmlspecialchars($p['status'] == 'in_stock' ? 'In Stock' : $p['status']); ?></span>
                    </div>
                    <div class="text-danger small fw-bold mb-2"><?php echo htmlspecialchars($p['hindi_title']); ?></div>
                    <p class="small text-muted mb-3" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.825rem; line-height: 1.5;">
                      <?php echo htmlspecialchars($p['description']); ?>
                    </p>

                    <div class="d-flex justify-content-between align-items-center py-2 px-3 bg-light rounded-3 mb-3 border">
                      <div class="small">
                        <span class="text-muted d-block" style="font-size: 0.75rem;">MRP Price:</span>
                        <strong class="text-dark"><?php echo htmlspecialchars($price_mrp ?: '₹420 (10kg)'); ?></strong>
                      </div>
                      <div class="small text-end">
                        <span class="text-muted d-block" style="font-size: 0.75rem;">Sizes:</span>
                        <strong class="text-dark"><?php echo htmlspecialchars($sizes_str ?: '1kg, 5kg, 10kg'); ?></strong>
                      </div>
                    </div>
                  </div>

                  <!-- Actions Strip -->
                  <div class="pt-3 border-top d-flex gap-2 align-items-center flex-wrap">
                    <a href="product-detail-cms.php?id=<?php echo $p['id']; ?>" class="dt-action-btn flex-grow-1 text-center" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red); font-weight: 700;">
                      <i class="ri-edit-2-line"></i> ✏️ Edit in Detail Studio
                    </a>
                    <a href="../product-detail.php?product=<?php echo urlencode($p['slug']); ?>" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);" title="View Live Page">
                      <i class="ri-external-link-line"></i>
                    </a>
                    <button type="button" class="dt-action-btn" style="background: #FEE2E2; color: #DC2626; border-color: #FCA5A5;" onclick="deleteCatalogProduct(<?php echo $p['id']; ?>, '<?php echo addslashes($p['title']); ?>')" title="Delete Product">
                      <i class="ri-delete-bin-line"></i>
                    </button>
                  </div>

                </div>
              </div>
            <?php endforeach; ?>
          </div>

        </div>
      </div>

      <!-- ====================================================================
           SECTION 2: PRODUCTS PAGE HERO BANNER
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-hero">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-image-2-line"></i> Section 2: Products Page Hero Banner</span>
              <h3 class="dt-admin-card-title mt-2">Products Page Header Banner & Value Proposition</h3>
              <p class="text-muted small mb-0">Edit top headline, Hindi tagline, background imagery, and value copy on products.php.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductHeroSection()">
              <i class="ri-save-3-line"></i> 💾 Save Products Hero Banner
            </button>
          </div>

          <div class="row g-4">
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <span class="badge bg-danger mb-3"><i class="ri-text me-1"></i> Headings & Hindi Tagline</span>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Eyebrow Badge Tag *</label>
                    <input type="text" class="form-control" id="prodHeroEyebrow" value="<?php echo htmlspecialchars($prod_hero['eyebrow']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline (हिंदी टैगलाइन) *</label>
                    <input type="text" class="form-control" id="prodHeroTagline" value="<?php echo htmlspecialchars($prod_hero['tagline']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1 (White Text) *</label>
                    <input type="text" class="form-control" id="prodHeroTitle1" value="<?php echo htmlspecialchars($prod_hero['title_1']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="prodHeroTitle2" value="<?php echo htmlspecialchars($prod_hero['title_2']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Description Paragraph *</label>
                    <textarea class="form-control" id="prodHeroDesc" rows="3" required><?php echo htmlspecialchars($prod_hero['desc']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <span class="badge bg-warning text-dark mb-3"><i class="ri-image-fill me-1"></i> Grand Hero Background Photo</span>
                <input type="hidden" id="prodHeroBgUrl" value="<?php echo htmlspecialchars($prod_hero['bg_image']); ?>">
                
                <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                  <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($prod_hero['bg_image'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($prod_hero['bg_image'])); ?>" class="dt-upload-preview-img" alt="Hero Background">
                    <?php else: ?>
                      <div class="dt-upload-placeholder">
                        <i class="ri-image-line text-danger" style="font-size: 2.5rem;"></i>
                        <span>Click or Drag & Drop Hero Background</span>
                        <small class="text-muted">High-res landscape image (1920×700)</small>
                      </div>
                    <?php endif; ?>
                  </div>
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleHeroBgUpload(this)">
                  <div class="dt-upload-actions" onclick="event.stopPropagation();">
                    <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                      <i class="ri-image-add-line"></i> Choose Image
                    </button>
                    <button type="button" class="dt-btn-img-remove" onclick="clearHeroBgImage(this)">
                      <i class="ri-close-line"></i> Remove
                    </button>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-12">
              <div class="dt-direct-card p-4">
                <span class="badge bg-dark mb-3"><i class="ri-layout-grid-line me-1"></i> Catalogue Listing Intro Header (Above Product Grid)</span>
                <div class="row g-3">
                  <div class="col-md-5">
                    <label class="form-label fw-bold">Default Catalogue Heading (H2) *</label>
                    <input type="text" class="form-control" id="catHeadingDefault" value="<?php echo htmlspecialchars($prod_catalog_hdr['title']); ?>" required>
                  </div>
                  <div class="col-md-7">
                    <label class="form-label fw-bold">Default Catalogue SEO Description *</label>
                    <textarea class="form-control" id="catSeoDescDefault" rows="2" required><?php echo htmlspecialchars($prod_catalog_hdr['desc']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 3: OUR QUALITY PROMISE (4 PILLARS)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-guarantees">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-shield-check-line"></i> Section 3: Our Quality Promise</span>
              <h3 class="dt-admin-card-title mt-2">Quality Promise Header &amp; 4 Trust Pillars (products.php)</h3>
              <p class="text-muted small mb-0">Synchronized directly with the 4-card Quality Promise section below the product catalogue.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductGuaranteesSection()">
              <i class="ri-save-3-line"></i> 💾 Save Quality Promise
            </button>
          </div>

          <div class="dt-direct-card p-4 mb-4">
            <span class="badge bg-danger mb-3"><i class="ri-text me-1"></i> Section Header &amp; Intro Copy</span>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label fw-bold small">Section Label *</label>
                <input type="text" class="form-control" id="pgEyebrow" value="<?php echo htmlspecialchars($prod_guarantees['eyebrow']); ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold small">Heading Part 1 *</label>
                <input type="text" class="form-control" id="pgTitle1" value="<?php echo htmlspecialchars($prod_guarantees['title_1']); ?>" required>
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold small">Heading Part 2 (Red Accent) *</label>
                <input type="text" class="form-control" id="pgTitle2" value="<?php echo htmlspecialchars($prod_guarantees['title_2']); ?>" required>
              </div>
              <div class="col-md-5">
                <label class="form-label fw-bold small">Hindi Subtitle (हिंदी) *</label>
                <input type="text" class="form-control" id="pgHindi" value="<?php echo htmlspecialchars($prod_guarantees['hindi_tagline']); ?>" required>
              </div>
              <div class="col-md-7">
                <label class="form-label fw-bold small">Intro Description *</label>
                <input type="text" class="form-control" id="pgDesc" value="<?php echo htmlspecialchars($prod_guarantees['desc']); ?>" required>
              </div>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-6 col-xl-3">
              <div class="dt-direct-card p-3 h-100">
                <span class="badge bg-danger mb-2">01 · Pillar 1</span>
                <label class="form-label fw-bold small">Heading Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg1_title" value="<?php echo htmlspecialchars($prod_guarantees['p1_title']); ?>">
                <label class="form-label fw-bold small">Hindi Subtitle</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg1_hindi" value="<?php echo htmlspecialchars($prod_guarantees['p1_hindi']); ?>">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="pg1_desc" rows="3"><?php echo htmlspecialchars($prod_guarantees['p1_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-md-6 col-xl-3">
              <div class="dt-direct-card p-3 h-100">
                <span class="badge bg-warning text-dark mb-2">02 · Pillar 2</span>
                <label class="form-label fw-bold small">Heading Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg2_title" value="<?php echo htmlspecialchars($prod_guarantees['p2_title']); ?>">
                <label class="form-label fw-bold small">Hindi Subtitle</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg2_hindi" value="<?php echo htmlspecialchars($prod_guarantees['p2_hindi']); ?>">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="pg2_desc" rows="3"><?php echo htmlspecialchars($prod_guarantees['p2_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-md-6 col-xl-3">
              <div class="dt-direct-card p-3 h-100">
                <span class="badge bg-danger mb-2">03 · Pillar 3</span>
                <label class="form-label fw-bold small">Heading Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg3_title" value="<?php echo htmlspecialchars($prod_guarantees['p3_title']); ?>">
                <label class="form-label fw-bold small">Hindi Subtitle</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg3_hindi" value="<?php echo htmlspecialchars($prod_guarantees['p3_hindi']); ?>">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="pg3_desc" rows="3"><?php echo htmlspecialchars($prod_guarantees['p3_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-md-6 col-xl-3">
              <div class="dt-direct-card p-3 h-100">
                <span class="badge bg-warning text-dark mb-2">04 · Pillar 4</span>
                <label class="form-label fw-bold small">Heading Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg4_title" value="<?php echo htmlspecialchars($prod_guarantees['p4_title']); ?>">
                <label class="form-label fw-bold small">Hindi Subtitle</label>
                <input type="text" class="form-control form-control-sm mb-2" id="pg4_hindi" value="<?php echo htmlspecialchars($prod_guarantees['p4_hindi']); ?>">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="pg4_desc" rows="3"><?php echo htmlspecialchars($prod_guarantees['p4_desc']); ?></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 4: GLOBAL UNIVERSAL ORDER CTA BANNER
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-cta">
        <?php include __DIR__ . '/includes/global-cta-editor.php'; ?>
      </div>

      <!-- ====================================================================
           SECTION 5: CREATE NEW PRODUCT PANE
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-new-product">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-add-circle-fill"></i> Publish New Staple</span>
              <h3 class="dt-admin-card-title mt-2">Add New Product to Brand Catalog</h3>
              <p class="text-muted small mb-0">Fill in details and click publish. You can then edit all 8 detail sections in the Product Detail Studio.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveNewProductQuick()">
              <i class="ri-save-3-line"></i> 💾 Publish New Product
            </button>
          </div>

          <form id="formNewProductQuick" onsubmit="event.preventDefault(); saveNewProductQuick();">
            <input type="hidden" name="id" value="0">
            <input type="hidden" name="image_url" id="newProdImgUrl" value="">

            <div class="row g-4">
              <div class="col-lg-5">
                <div class="dt-direct-card p-4">
                  <span class="badge bg-danger mb-3"><i class="ti ti-package me-1"></i> Packaging Pack Photo</span>
                  
                  <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 200px;">
                      <div class="dt-upload-placeholder">
                        <i class="ti ti-wheat text-danger" style="font-size: 2.5rem;"></i>
                        <span>Click or Drag & Drop Pack Photo</span>
                      </div>
                    </div>
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleNewProductUpload(this)">
                  </div>

                  <div class="row g-2 mt-3">
                    <div class="col-6">
                      <label class="form-label fw-bold small">Available Sizes</label>
                      <input type="text" class="form-control" name="sizes" value="1 kg, 5 kg, 10 kg, 26 kg">
                    </div>
                    <div class="col-6">
                      <label class="form-label fw-bold small">MRP / Price</label>
                      <input type="text" class="form-control" name="prices" placeholder="₹420 (10kg)">
                    </div>
                  </div>

                  <div class="form-check form-switch p-3 rounded bg-light border mt-3">
                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="new_is_premium_check" name="is_premium" value="1">
                    <label class="form-check-label fw-bold text-dark" for="new_is_premium_check">
                      <i class="ri-vip-crown-fill text-warning me-1"></i> ⭐ Mark as Premium Range
                    </label>
                  </div>
                </div>
              </div>

              <div class="col-lg-7">
                <div class="dt-direct-card p-4">
                  <span class="badge bg-warning text-dark mb-3"><i class="ri-text me-1"></i> Titles & Marketing Copy</span>
                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label fw-bold">Product Title (English) *</label>
                      <input type="text" class="form-control" name="title" placeholder="e.g. MP Sharbati Gold Atta" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-bold">Hindi Title (हिंदी नाम) *</label>
                      <input type="text" class="form-control" name="hindi_title" placeholder="e.g. एमपी शरबती गोल्ड आटा" required>
                    </div>
                    <div class="col-md-6">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-bold mb-0">Category *</label>
                        <button type="button" class="btn btn-link p-0 text-decoration-none text-danger fw-bold" onclick="toggleCustomCategory(this)" style="font-size: 0.8rem;">
                          <i class="ri-add-circle-line"></i> + Add / Type New
                        </button>
                      </div>
                      
                      <div class="category-select-wrap">
                        <select class="form-select category-select-el" onchange="handleCategorySelectChange(this)">
                          <?php foreach ($all_categories as $cat_opt): ?>
                            <option value="<?php echo htmlspecialchars($cat_opt); ?>"><?php echo htmlspecialchars($cat_opt); ?></option>
                          <?php endforeach; ?>
                          <option value="__custom__">➕ Type Custom / New Category...</option>
                        </select>
                      </div>

                      <div class="category-custom-wrap mt-2" style="display: none;">
                        <div class="input-group">
                          <span class="input-group-text bg-warning-subtle text-warning-emphasis"><i class="ri-price-tag-3-line"></i></span>
                          <input type="text" class="form-control category-custom-input" placeholder="Type new category name..." oninput="syncCustomCategory(this)">
                          <button type="button" class="btn btn-outline-secondary" title="Cancel & Return to List" onclick="cancelCustomCategory(this)">
                            <i class="ri-close-line"></i>
                          </button>
                        </div>
                        <small class="text-muted" style="font-size: 0.75rem;">Type custom category name. It will be saved with this product.</small>
                      </div>

                      <input type="hidden" name="category" class="category-final-val" value="<?php echo htmlspecialchars($all_categories[0] ?? 'Chakki Atta'); ?>">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-bold">URL Slug *</label>
                      <input type="text" class="form-control" name="slug" placeholder="e.g. mp-sharbati-gold">
                    </div>
                    <div class="col-12">
                      <label class="form-label fw-bold">Hindi Tagline</label>
                      <input type="text" class="form-control" name="tagline" placeholder="हर दाने में संपूर्ण शुद्धता का वादा">
                    </div>
                    <div class="col-12">
                      <label class="form-label fw-bold">Short Description *</label>
                      <textarea class="form-control" name="description" rows="2" placeholder="Cold stone-ground from premium handpicked grains." required></textarea>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>

    </main>

  <!-- Floating Toast Notification -->
  <div class="dt-cms-toast" id="cmsToast">
    <i class="ri-checkbox-circle-fill text-success fs-5"></i>
    <div>
      <div class="fw-bold" id="toastTitle">Changes Saved!</div>
      <div class="small text-white-50" id="toastMsg">Products catalog updated successfully.</div>
    </div>
  </div>

  <!-- JavaScript Logic -->
  <script>
    // Tab switching for sticky navbar
    document.querySelectorAll('.dt-cms-tab-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const target = this.getAttribute('data-target');
        document.querySelectorAll('.dt-cms-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.dt-cms-pane').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        const pane = document.getElementById(target);
        if (pane) pane.classList.add('active');
        window.scrollTo({ top: 60, behavior: 'smooth' });
      });
    });

    function switchToTab(paneId) {
      const btn = document.querySelector(`.dt-cms-tab-btn[data-target="${paneId}"]`);
      if (btn) btn.click();
    }

    // Filter Products by Category or Tier
    function filterProducts(type, btn) {
      document.querySelectorAll('#categoryFilterBar .dt-action-btn').forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const cards = document.querySelectorAll('.product-catalog-card-item');
      cards.forEach(card => {
        const cat = card.getAttribute('data-category');
        const tier = card.getAttribute('data-tier');

        if (type === 'all') {
          card.style.display = 'block';
        } else if (type === 'premium') {
          card.style.display = (tier === 'premium') ? 'block' : 'none';
        } else if (type === 'regular') {
          card.style.display = (tier === 'regular') ? 'block' : 'none';
        } else {
          card.style.display = (cat === type) ? 'block' : 'none';
        }
      });
    }

    // Search Product Cards
    function searchProductCards() {
      const q = document.getElementById('productSearchInput').value.toLowerCase().trim();
      const cards = document.querySelectorAll('.product-catalog-card-item');
      cards.forEach(card => {
        const title = card.getAttribute('data-title') || '';
        const cat = card.getAttribute('data-category') || '';
        if (title.includes(q) || cat.toLowerCase().includes(q)) {
          card.style.display = 'block';
        } else {
          card.style.display = 'none';
        }
      });
    }

    // Category Dynamic Selector & Custom Input Handlers
    function handleCategorySelectChange(selectEl) {
      const parent = selectEl.closest('.col-md-6');
      const customWrap = parent.querySelector('.category-custom-wrap');
      const selectWrap = parent.querySelector('.category-select-wrap');
      const customInput = parent.querySelector('.category-custom-input');
      const finalVal = parent.querySelector('.category-final-val');

      if (selectEl.value === '__custom__') {
        selectWrap.style.display = 'none';
        customWrap.style.display = 'block';
        customInput.value = '';
        customInput.focus();
        if (finalVal) finalVal.value = '';
      } else {
        if (finalVal) finalVal.value = selectEl.value;
      }
    }

    function toggleCustomCategory(btn) {
      const parent = btn.closest('.col-md-6');
      const customWrap = parent.querySelector('.category-custom-wrap');
      const selectWrap = parent.querySelector('.category-select-wrap');
      const selectEl = parent.querySelector('.category-select-el');
      const customInput = parent.querySelector('.category-custom-input');
      const finalVal = parent.querySelector('.category-final-val');

      if (customWrap.style.display === 'none' || customWrap.style.display === '') {
        selectWrap.style.display = 'none';
        customWrap.style.display = 'block';
        customInput.value = (selectEl.value && selectEl.value !== '__custom__') ? selectEl.value : '';
        customInput.focus();
      } else {
        customWrap.style.display = 'none';
        selectWrap.style.display = 'block';
        if (selectEl.value === '__custom__') {
          selectEl.selectedIndex = 0;
        }
        if (finalVal) finalVal.value = selectEl.value;
      }
    }

    function cancelCustomCategory(btn) {
      const parent = btn.closest('.col-md-6');
      const customWrap = parent.querySelector('.category-custom-wrap');
      const selectWrap = parent.querySelector('.category-select-wrap');
      const selectEl = parent.querySelector('.category-select-el');
      const finalVal = parent.querySelector('.category-final-val');

      customWrap.style.display = 'none';
      selectWrap.style.display = 'block';
      if (selectEl.value === '__custom__') {
        selectEl.selectedIndex = 0;
      }
      if (finalVal) finalVal.value = selectEl.value;
    }

    function syncCustomCategory(inputEl) {
      const parent = inputEl.closest('.col-md-6');
      const finalVal = parent.querySelector('.category-final-val');
      if (finalVal) finalVal.value = inputEl.value.trim();
    }

    // Direct Image Upload Trigger
    function triggerFileInputDirect(dropzoneEl) {
      const input = dropzoneEl.querySelector('.dt-file-input');
      if (input) input.click();
    }

    function handleHeroBgUpload(input) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const box = input.closest('.dt-upload-box');
      const spinner = box.querySelector('.dt-upload-spinner');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');

      spinner.style.display = 'flex';
      const formData = new FormData();
      formData.append('image', file);
      formData.append('folder', 'cms');

      fetch('api/upload.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        spinner.style.display = 'none';
        const imgUrl = data.file_url || data.url || data.image_url;
        if (data.success && imgUrl) {
          const previewSrc = (imgUrl.startsWith('http') || imgUrl.startsWith('../') || imgUrl.startsWith('data:')) ? imgUrl : ('../' + imgUrl.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="Hero Background">`;
          document.getElementById('prodHeroBgUrl').value = imgUrl;
          showToast('Image Uploaded', 'Hero background updated successfully!');
        } else {
          alert('Upload failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        spinner.style.display = 'none';
        console.error(err);
        alert('Network error during image upload.');
      });
    }

    function clearHeroBgImage(btn) {
      const box = btn.closest('.dt-upload-box');
      box.querySelector('.dt-upload-preview-wrap').innerHTML = `
        <div class="dt-upload-placeholder">
          <i class="ri-image-line text-danger" style="font-size: 2.5rem;"></i>
          <span>Click or Drag & Drop Hero Background</span>
        </div>
      `;
      document.getElementById('prodHeroBgUrl').value = '';
      showToast('Image Removed', 'Hero background cleared.');
    }

    function handleNewProductUpload(input) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const box = input.closest('.dt-upload-box');
      const spinner = box.querySelector('.dt-upload-spinner');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');

      spinner.style.display = 'flex';
      const formData = new FormData();
      formData.append('image', file);
      formData.append('folder', 'products');

      fetch('api/upload.php', { method: 'POST', body: formData })
      .then(res => res.json())
      .then(data => {
        spinner.style.display = 'none';
        const imgUrl = data.file_url || data.url || data.image_url;
        if (data.success && imgUrl) {
          const previewSrc = (imgUrl.startsWith('http') || imgUrl.startsWith('../') || imgUrl.startsWith('data:')) ? imgUrl : ('../' + imgUrl.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="Pack Preview" style="max-height: 190px; object-fit: contain;">`;
          document.getElementById('newProdImgUrl').value = imgUrl;
          showToast('Image Uploaded', 'Packaging photo uploaded!');
        } else {
          alert('Upload failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        spinner.style.display = 'none';
        console.error(err);
        alert('Network error during image upload.');
      });
    }

    // Save Section 2: Hero Banner & Catalogue Intro Header
    async function saveProductHeroSection() {
      const heroPayload = {
        action: 'save_setting',
        key: 'products_sec_hero',
        value: {
          eyebrow: document.getElementById('prodHeroEyebrow').value.trim(),
          tagline: document.getElementById('prodHeroTagline').value.trim(),
          title_1: document.getElementById('prodHeroTitle1').value.trim(),
          title_2: document.getElementById('prodHeroTitle2').value.trim(),
          desc: document.getElementById('prodHeroDesc').value.trim(),
          bg_image: document.getElementById('prodHeroBgUrl').value.trim()
        },
        description: 'Products Page Hero Banner'
      };
      const catPayload = {
        action: 'save_setting',
        key: 'products_sec_catalog',
        value: {
          title: document.getElementById('catHeadingDefault').value.trim(),
          desc: document.getElementById('catSeoDescDefault').value.trim()
        },
        description: 'Products Catalogue Intro Header'
      };

      try {
        const [r1, r2] = await Promise.all([
          fetch('api/manage-content.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(heroPayload) }),
          fetch('api/manage-content.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(catPayload) })
        ]);
        const resp = await r1.json();
        const resp2 = await r2.json();
        if (resp.success && resp2.success) {
          showToast('Saved!', 'Products Hero & Catalogue Header updated successfully.');
        } else {
          alert('Save failed: ' + (resp.message || resp2.message));
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving hero banner.');
      }
    }

    // Save Section 3: Our Quality Promise (4 Pillars)
    async function saveProductGuaranteesSection() {
      const payload = {
        action: 'save_setting',
        key: 'products_sec_guarantees',
        value: {
          eyebrow: document.getElementById('pgEyebrow').value.trim(),
          title_1: document.getElementById('pgTitle1').value.trim(),
          title_2: document.getElementById('pgTitle2').value.trim(),
          hindi_tagline: document.getElementById('pgHindi').value.trim(),
          desc: document.getElementById('pgDesc').value.trim(),
          p1_title: document.getElementById('pg1_title').value.trim(),
          p1_hindi: document.getElementById('pg1_hindi').value.trim(),
          p1_desc: document.getElementById('pg1_desc').value.trim(),
          p2_title: document.getElementById('pg2_title').value.trim(),
          p2_hindi: document.getElementById('pg2_hindi').value.trim(),
          p2_desc: document.getElementById('pg2_desc').value.trim(),
          p3_title: document.getElementById('pg3_title').value.trim(),
          p3_hindi: document.getElementById('pg3_hindi').value.trim(),
          p3_desc: document.getElementById('pg3_desc').value.trim(),
          p4_title: document.getElementById('pg4_title').value.trim(),
          p4_hindi: document.getElementById('pg4_hindi').value.trim(),
          p4_desc: document.getElementById('pg4_desc').value.trim()
        },
        description: 'Products Page Our Quality Promise'
      };

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify(payload)
        });
        const resp = await res.json();
        if (resp.success) {
          showToast('Saved!', 'Our Quality Promise updated successfully.');
        } else {
          alert('Save failed: ' + resp.message);
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving Quality Promise.');
      }
    }

    // Global CTA saver provided cleanly by admin/includes/global-cta-editor.php

    // Save New Product Quick
    function saveNewProductQuick() {
      const form = document.getElementById('formNewProductQuick');
      const formData = new FormData(form);

      const title = formData.get('title') ? formData.get('title').trim() : '';
      if (!title) {
        alert('Please enter a product title.');
        return;
      }

      const isPrem = document.getElementById('new_is_premium_check').checked ? 1 : 0;

      const payload = {
        action: 'save_product',
        id: 0,
        title: title,
        hindi_title: formData.get('hindi_title') ? formData.get('hindi_title').trim() : '',
        category: formData.get('category'),
        is_premium: isPrem,
        slug: formData.get('slug') ? formData.get('slug').trim() : '',
        tagline: formData.get('tagline') ? formData.get('tagline').trim() : '',
        description: formData.get('description') ? formData.get('description').trim() : '',
        image_url: document.getElementById('newProdImgUrl').value.trim(),
        sizes: formData.get('sizes') ? formData.get('sizes').trim() : '',
        prices: formData.get('prices') ? formData.get('prices').trim() : '',
        badge: isPrem ? '⭐ Premium Range' : '100% Chakki Fresh'
      };

      fetch('api/manage-products.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast('Product Created!', `"${payload.title}" created. Opening Detail Studio...`);
          setTimeout(() => {
            window.location.href = `product-detail-cms.php?id=${data.product_id || ''}`;
          }, 800);
        } else {
          alert('Create failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Network error while creating product.');
      });
    }

    // Delete Product
    function deleteCatalogProduct(productId, productTitle) {
      if (!confirm(`Are you sure you want to delete "${productTitle}"? This will remove it from the catalog and delete its uploaded pack photo.`)) {
        return;
      }

      fetch('api/manage-products.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete_product', id: productId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast('Product Deleted', `"${productTitle}" removed successfully.`);
          setTimeout(() => { window.location.reload(); }, 600);
        } else {
          alert('Delete failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Network error while deleting product.');
      });
    }

    // Floating Toast Notification
    function showToast(title, msg) {
      const toast = document.getElementById('cmsToast');
      document.getElementById('toastTitle').textContent = title;
      document.getElementById('toastMsg').textContent = msg;
      toast.style.display = 'flex';
      setTimeout(() => {
        toast.style.display = 'none';
      }, 3500);
    }

    // ========================================================================
    // CATEGORY MASTER MANAGER JAVASCRIPT CONTROLLER
    // ========================================================================
    let categoryModalInstance = null;
    function getCategoryModal() {
      if (!categoryModalInstance) {
        categoryModalInstance = new bootstrap.Modal(document.getElementById('categoryManagerModal'));
      }
      return categoryModalInstance;
    }

    function openCategoryManagerModal() {
      getCategoryModal().show();
      loadCategoryManagerList();
    }

    async function loadCategoryManagerList() {
      const container = document.getElementById('categoryManagerList');
      const countBadge = document.getElementById('catCountBadge');
      container.innerHTML = '<div class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-danger me-2"></div> Loading categories...</div>';

      try {
        const res = await fetch('api/manage-categories.php?action=list');
        const data = await res.json();
        if (data.success && Array.isArray(data.categories)) {
          countBadge.textContent = `${data.categories.length} Categories`;
          if (data.categories.length === 0) {
            container.innerHTML = '<div class="text-center py-4 text-muted">No categories created yet.</div>';
            return;
          }

          let html = '';
          data.categories.forEach((cat, idx) => {
            const safeName = (cat.name || '').replace(/"/g, '&quot;');
            const safeAttr = encodeURIComponent(cat.name || '');
            const prods = Array.isArray(cat.products) ? cat.products : [];

            let prodChipsHtml = '';
            if (prods.length > 0) {
              prods.forEach(p => {
                const pTitle = (p.title || '').replace(/"/g, '&quot;');
                prodChipsHtml += `
                  <span class="badge bg-light-subtle text-dark border px-2 py-1 d-inline-flex align-items-center gap-1 shadow-2xs" style="font-size: 0.78rem; border-color: rgba(200,157,66,0.35) !important; border-radius: 6px; background: #FAF8F5;">
                    <i class="ti ti-wheat text-warning"></i>
                    <span>${pTitle}</span>
                  </span>
                `;
              });
            } else {
              prodChipsHtml = `<span class="text-muted fst-italic small" style="font-size: 0.75rem;">(No products currently assigned to this category)</span>`;
            }

            html += `
              <div class="p-3 border rounded-4 bg-white shadow-sm" id="cat-row-${idx}" style="border: 1.5px solid rgba(200,157,66,0.25) !important;">
                <!-- Category Top Row: Name, Count & Actions -->
                <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap">
                  <div class="d-flex align-items-center gap-2 flex-grow-1" id="cat-view-${idx}">
                    <span class="badge bg-warning-subtle text-dark border px-2 py-1 fw-bold rounded-pill" style="font-size: 0.75rem;">#${idx + 1}</span>
                    <strong class="text-dark fs-5 cat-name-display" style="font-family: var(--font-display); font-weight: 700;">${safeName}</strong>
                    <span class="badge ${cat.count > 0 ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-muted'} rounded-pill px-2 py-1 small fw-bold">
                      ${cat.count} Product${cat.count !== 1 ? 's' : ''}
                    </span>
                  </div>

                  <!-- Edit Form (Hidden by default) -->
                  <div class="d-none align-items-center gap-2 flex-grow-1" id="cat-edit-${idx}">
                    <input type="text" class="form-control cat-rename-input" id="cat-input-${idx}" value="${safeName}">
                    <button class="btn btn-sm btn-success px-3 fw-bold d-inline-flex align-items-center gap-1" onclick="saveRenameCategory('${safeAttr}', ${idx})">
                      <i class="ri-check-line"></i> Save
                    </button>
                    <button class="btn btn-sm btn-outline-secondary px-2" onclick="cancelRenameCategory(${idx})">
                      <i class="ri-close-line"></i>
                    </button>
                  </div>

                  <!-- Action Buttons -->
                  <div class="d-flex align-items-center gap-2" id="cat-actions-${idx}">
                    <button class="btn btn-sm btn-outline-primary px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 rounded-pill" title="Edit / Rename" onclick="startRenameCategory(${idx})">
                      <i class="ri-edit-line"></i> Rename
                    </button>
                    <button class="btn btn-sm btn-outline-danger px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 rounded-pill" title="Delete Category" onclick="deleteCategoryAction('${safeAttr}', ${cat.count})">
                      <i class="ri-delete-bin-line"></i> Delete
                    </button>
                  </div>
                </div>

                <!-- Products Mini-Chips Section -->
                <div class="mt-2 pt-2 border-top d-flex align-items-center gap-2 flex-wrap" style="border-top: 1px dashed rgba(200,157,66,0.25) !important;">
                  <small class="text-muted fw-bold d-inline-flex align-items-center gap-1" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.5px;">
                    <i class="ri-box-3-line text-danger"></i> Products:
                  </small>
                  <div class="d-flex flex-wrap gap-1 align-items-center">
                    ${prodChipsHtml}
                  </div>
                </div>
              </div>
            `;
          });
          container.innerHTML = html;
        } else {
          container.innerHTML = `<div class="alert alert-danger mb-0">${data.message || 'Failed to load categories.'}</div>`;
        }
      } catch (err) {
        container.innerHTML = `<div class="alert alert-danger mb-0">Connection error: ${err.message}</div>`;
      }
    }

    function startRenameCategory(idx) {
      document.getElementById(`cat-view-${idx}`).classList.add('d-none');
      document.getElementById(`cat-actions-${idx}`).classList.add('d-none');
      document.getElementById(`cat-edit-${idx}`).classList.remove('d-none');
      document.getElementById(`cat-edit-${idx}`).classList.add('d-flex');
      const input = document.getElementById(`cat-input-${idx}`);
      input.focus();
      input.select();
    }

    function cancelRenameCategory(idx) {
      document.getElementById(`cat-view-${idx}`).classList.remove('d-none');
      document.getElementById(`cat-actions-${idx}`).classList.remove('d-none');
      document.getElementById(`cat-edit-${idx}`).classList.add('d-none');
      document.getElementById(`cat-edit-${idx}`).classList.remove('d-flex');
    }

    async function saveRenameCategory(encodedOldName, idx) {
      const oldName = decodeURIComponent(encodedOldName);
      const input = document.getElementById(`cat-input-${idx}`);
      const newName = input.value.trim();
      if (!newName) {
        alert('Please enter a category name.');
        return;
      }
      if (newName === oldName) {
        cancelRenameCategory(idx);
        return;
      }

      try {
        const res = await fetch('api/manage-categories.php?action=rename', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ old_name: oldName, new_name: newName })
        });
        const data = await res.json();
        if (data.success) {
          showToast('Category Renamed!', `Renamed "${oldName}" to "${newName}".`);
          loadCategoryManagerList();
          setTimeout(() => location.reload(), 700);
        } else {
          alert(data.message || 'Failed to rename category.');
        }
      } catch (err) {
        alert('Error: ' + err.message);
      }
    }

    async function deleteCategoryAction(encodedName, count) {
      const name = decodeURIComponent(encodedName);
      let promptMsg = `Are you sure you want to delete category "${name}"?`;
      if (count > 0) {
        promptMsg = `⚠️ Category "${name}" is used by ${count} products!\n\nDeleting it will remove the category from the master list and reassign those products to another category.\n\nDo you want to proceed?`;
      }
      if (!confirm(promptMsg)) return;

      try {
        const res = await fetch('api/manage-categories.php?action=delete', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name: name })
        });
        const data = await res.json();
        if (data.success) {
          showToast('Category Removed', `Category "${name}" deleted.`);
          loadCategoryManagerList();
          setTimeout(() => location.reload(), 700);
        } else {
          alert(data.message || 'Failed to delete category.');
        }
      } catch (err) {
        alert('Error: ' + err.message);
      }
    }

    async function addNewCategoryFromModal() {
      const input = document.getElementById('newCategoryInput');
      const name = input.value.trim();
      if (!name) {
        alert('Please type a category name.');
        input.focus();
        return;
      }

      try {
        const res = await fetch('api/manage-categories.php?action=add', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name: name })
        });
        const data = await res.json();
        if (data.success) {
          input.value = '';
          showToast('Category Added!', `"${name}" added to master categories.`);
          loadCategoryManagerList();
          setTimeout(() => location.reload(), 700);
        } else {
          alert(data.message || 'Failed to add category.');
        }
      } catch (err) {
        alert('Error: ' + err.message);
      }
    }
  </script>

  <!-- ========================================================================
       CATEGORY MASTER MANAGER MODAL
       ======================================================================== -->
  <!-- ========================================================================
       CATEGORY MASTER MANAGER MODAL (Spacious, Wide & Scrollable)
       ======================================================================== -->
  <div class="modal fade" id="categoryManagerModal" tabindex="-1" aria-labelledby="categoryManagerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" style="max-width: 920px; width: 92vw; margin: 1.75rem auto;">
      <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden" style="max-height: 90vh;">
        
        <!-- Header -->
        <div class="modal-header text-white px-4 py-3" style="background: linear-gradient(135deg, #1E1B18 0%, #2A241F 100%); border-bottom: 3px solid var(--dt-gold);">
          <div class="d-flex align-items-center gap-3">
            <div class="p-2 rounded-3 bg-white bg-opacity-10 text-warning fs-4 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
              <i class="ri-price-tag-3-fill"></i>
            </div>
            <div>
              <h5 class="modal-title fw-bold mb-0 text-white" id="categoryManagerModalLabel" style="font-family: var(--font-display); font-size: 1.25rem;">Product Categories Master Manager</h5>
              <div class="text-white-50 small">Rename, Delete, or Add Product Categories with instant global database sync</div>
            </div>
          </div>
          <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <!-- Body -->
        <div class="modal-body p-4" style="background: #FAF7F2; overflow-y: auto;">
          <!-- 1. Add New Category Bar -->
          <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 bg-white" style="border: 1px solid rgba(200,157,66,0.2) !important;">
            <label class="fw-bold mb-2 small text-dark d-flex align-items-center gap-2" style="font-size: 0.875rem;">
              <i class="ri-add-circle-fill text-danger fs-5"></i> Create New Product Category:
            </label>
            <div class="input-group input-group-lg">
              <span class="input-group-text bg-light border" style="border-right: none; color: var(--dt-gold-dark);"><i class="ri-price-tag-3-line"></i></span>
              <input type="text" class="form-control fs-6" id="newCategoryInput" placeholder="e.g. Organic Flours, Cold Pressed Oils, Daliya & Suji..." onkeypress="if(event.key==='Enter') addNewCategoryFromModal()" style="border-left: none;">
              <button class="btn btn-danger px-4 fw-bold d-inline-flex align-items-center gap-2" onclick="addNewCategoryFromModal()" style="font-size: 0.95rem;">
                <i class="ri-add-line fs-5"></i> + Add Category
              </button>
            </div>
            <small class="text-muted mt-2 d-block" style="font-size: 0.775rem;">New categories will appear immediately across Catalog Filters, Dropdowns, and Product Studio.</small>
          </div>

          <!-- 2. Master Categories List -->
          <div class="card border-0 rounded-4 shadow-sm bg-white overflow-hidden" style="border: 1px solid rgba(200,157,66,0.2) !important;">
            <div class="p-3 px-4 bg-white border-bottom d-flex justify-content-between align-items-center">
              <div class="d-flex align-items-center gap-2">
                <i class="ri-list-check-2 text-danger fs-5"></i>
                <span class="fw-bold text-dark text-uppercase small" style="letter-spacing: 0.5px;">Active Master Product Categories</span>
              </div>
              <span class="badge bg-secondary-subtle text-dark px-3 py-1 fw-bold" id="catCountBadge">Loading...</span>
            </div>
            <div id="categoryManagerList" class="p-3 p-md-4 d-flex flex-column gap-3">
              <!-- Rendered dynamically -->
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="modal-footer bg-white px-4 py-3 border-top d-flex justify-content-between align-items-center">
          <small class="text-muted"><i class="ri-information-line text-primary me-1"></i> Renaming a category automatically updates all products belonging to it.</small>
          <button type="button" class="btn btn-secondary px-4 py-2 rounded-pill fw-bold" data-bs-dismiss="modal">Done & Close</button>
        </div>

      </div>
    </div>
  </div>

<?php
include 'includes/footer.php';
?>
