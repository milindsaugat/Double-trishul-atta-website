<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — MASTER PRODUCT DETAIL PAGE CMS STUDIO
 * Dynamic Per-Product Detail Studio + Global Shared Sections
 * Full MySQL Synchronization + Interactive Image Dropzones & Physical File Management
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Product Detail Page Studio";
$admin_current = 'product-detail-cms.php';

// 1. Fetch all products from MySQL for quick switcher
$all_products = db_fetch_all("SELECT id, title, hindi_title, slug, category, is_premium FROM `products` ORDER BY `sort_order` ASC, `id` ASC");
$total_products = count($all_products);

// 2. Determine Active Product from ?id= or default to 1st
$active_id = isset($_GET['id']) ? intval($_GET['id']) : ($all_products[0]['id'] ?? 1);
$current_product = db_fetch_one("SELECT * FROM `products` WHERE `id` = :id", ['id' => $active_id]);

if (!$current_product && !empty($all_products)) {
    $current_product = $all_products[0];
    $active_id = $current_product['id'];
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
sort($all_categories);

// Parse Active Product Attributes
$sizes_str = '';
if (!empty($current_product['sizes_json'])) {
    $s_arr = json_decode($current_product['sizes_json'], true);
    $sizes_str = is_array($s_arr) ? implode(', ', $s_arr) : $current_product['sizes_json'];
}
$prices_arr = !empty($current_product['prices_json']) ? json_decode($current_product['prices_json'], true) : [];
$price_mrp = is_array($prices_arr) ? ($prices_arr['MRP'] ?? reset($prices_arr)) : $current_product['prices_json'];

$benefits_arr = !empty($current_product['benefits_json']) ? json_decode($current_product['benefits_json'], true) : [];
$benefits_text = is_array($benefits_arr) ? implode("\n", $benefits_arr) : $current_product['benefits_json'];

$nutrition_raw = !empty($current_product['nutrition_json']) ? json_decode($current_product['nutrition_json'], true) : [];
if (is_array($nutrition_raw) && isset($nutrition_raw['items'])) {
    $admin_nut_eyebrow = $nutrition_raw['eyebrow'] ?? 'Lab Tested Nutritional Profile';
    $admin_nut_title = $nutrition_raw['title'] ?? 'Nutritional Values (Approx. Per 100g)';
    $admin_nut_subtitle = $nutrition_raw['subtitle'] ?? 'Lab-tested values based on typical analytical results of pure unadulterated batch samples from Double Trishul slow stone chakkis.';
    $nutrition_arr = $nutrition_raw['items'];
} else {
    $admin_nut_eyebrow = 'Lab Tested Nutritional Profile';
    $admin_nut_title = 'Nutritional Values (Approx. Per 100g)';
    $admin_nut_subtitle = 'Lab-tested values based on typical analytical results of pure unadulterated batch samples from Double Trishul slow stone chakkis.';
    $nutrition_arr = is_array($nutrition_raw) ? $nutrition_raw : [];
}

$nut_lines = [];
if (is_array($nutrition_arr)) {
    foreach ($nutrition_arr as $k => $v) {
        $nut_lines[] = "$k : $v";
    }
    $nutrition_text = implode("\n", $nut_lines);
} else {
    $nutrition_text = $current_product['nutrition_json'] ?? '';
}

// Unpack current product wisdom specs
$curr_milling = !empty($current_product['milling_secret']) ? json_decode($current_product['milling_secret'], true) : null;
if (is_array($curr_milling)) {
    $admin_milling_eyebrow = $curr_milling['eyebrow'] ?? 'Cold Stone Chakki Craft';
    $admin_milling_title = $curr_milling['title'] ?? 'The Traditional Cold Milling Difference';
    $admin_milling_story = $curr_milling['story'] ?? '';
    $admin_card1_title = $curr_milling['card1_title'] ?? 'Low RPM Cold Milling (<42°C)';
    $admin_card1_desc = $curr_milling['card1_desc'] ?? 'Protects delicate essential oils, grain enzymes, and natural golden aroma from heat degradation.';
    $admin_card2_title = $curr_milling['card2_title'] ?? '100% Fiber & Grain Nutrients Intact';
    $admin_card2_desc = $curr_milling['card2_desc'] ?? 'Preserves wholesome dietary fiber and germ for easy digestion and peak everyday vitality.';
} else {
    $admin_milling_eyebrow = 'Cold Stone Chakki Craft';
    $admin_milling_title = 'The Traditional Cold Milling Difference';
    $admin_milling_story = $current_product['milling_secret'] ?? '';
    $admin_card1_title = 'Low RPM Cold Milling (<42°C)';
    $admin_card1_desc = 'Protects delicate essential oils, grain enzymes, and natural golden aroma from heat degradation.';
    $admin_card2_title = 'Wholesome Fiber & Nutrition';
    $admin_card2_desc = 'Preserves 100% natural wheat germ and dietary bran for easy digestion and peak everyday vitality.';
}

$curr_chef = !empty($current_product['chef_tip']) ? json_decode($current_product['chef_tip'], true) : null;
if (is_array($curr_chef)) {
    $admin_usage_eyebrow = $curr_chef['eyebrow'] ?? 'Culinary Applications';
    $admin_usage_title = $curr_chef['title'] ?? 'Culinary Uses & Master Chef Tips';
    $admin_chef_title = $curr_chef['tip_title'] ?? $curr_chef['title'] ?? 'Master Chef Secret Tip:';
    $admin_chef_text = $curr_chef['text'] ?? $curr_chef['tip_desc'] ?? '';
} else {
    $admin_usage_eyebrow = 'Culinary Applications';
    $admin_usage_title = 'Culinary Uses & Master Chef Tips';
    $admin_chef_title = 'Master Chef Secret Tip:';
    $admin_chef_text = $current_product['chef_tip'] ?? '';
}

$curr_storage = !empty($current_product['storage_text']) ? json_decode($current_product['storage_text'], true) : null;
if (is_array($curr_storage)) {
    $admin_storage_eyebrow = $curr_storage['eyebrow'] ?? 'Freshness Preservation';
    $admin_storage_title = $curr_storage['title'] ?? 'Storage & Shelf Life Guidance';
    $admin_storage_story = $curr_storage['story'] ?? '';
    $admin_storage_points = implode("\n", $curr_storage['points'] ?? []);
} else {
    $admin_storage_eyebrow = 'Freshness Preservation';
    $admin_storage_title = 'Storage & Shelf Life Guidance';
    $admin_storage_story = $current_product['storage_text'] ?? '';
    $admin_storage_points = "Airtight Container: Transfer contents to a clean, dry airtight steel or glass container immediately after opening.\nCool & Dry Pantry: Store in a cool, dry place away from direct sunlight, moisture, and cooking steam.\nPeak Vitality: Best consumed within 90 days from the packaging date for peak nutritional vitality.";
}

// 3. Fetch 4-Stage Milling Journey (Per-product with global fallback)
$milling_journey_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = :k", ['k' => 'product_sec_milling_journey_' . $active_id]);
if (empty($milling_journey_setting)) {
    $milling_journey_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_sec_milling_journey'");
}
$milling_journey = !empty($milling_journey_setting['setting_value']) ? json_decode($milling_journey_setting['setting_value'], true) : [
    'eyebrow' => 'From Farm to Roti',
    'title' => 'THE 4-STAGE COLD MILLING JOURNEY',
    'hindi_tagline' => 'खेत से आपकी रसोई तक — शुद्धता का 4 चरणों में प्रामाणिक सफर',
    'step1_title' => 'MP Sharbati Sourcing',
    'step1_hindi' => 'सर्वोत्तम एमपी शरबती गेहूं',
    'step1_desc' => 'Direct procurement from trusted Madhya Pradesh farmers. Selected for high natural luster and rich protein profile.',
    'step2_title' => 'Sortex Optical Cleaning',
    'step2_hindi' => '3-चरणीय सॉर्टेक्स सफाई',
    'step2_desc' => 'Advanced infrared optical cameras and destoners filter out stones, husk, dust, and immature grains with 99.9% clinical accuracy.',
    'step3_title' => '<42°C Cold Stone Chakki',
    'step3_hindi' => 'धीमी गति कोल्ड चक्की पिसाई',
    'step3_desc' => 'Natural emery stone chakkis rotating at slow RPM maintain milling temperatures below 42°C, preventing nutrient loss.',
    'step4_title' => 'Fresh-Lock Packaging',
    'step4_hindi' => 'एयरटाइट ताज़ा पैकिंग',
    'step4_desc' => 'Moisture-barrier multi-layer packaging seals in the natural grain fragrance, ensuring rotis puff up soft and aromatic.'
];

// 4. Fetch Comparison Section (Per-product with global fallback)
$comparison_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = :k", ['k' => 'product_sec_comparison_' . $active_id]);
if (empty($comparison_setting)) {
    $comparison_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_sec_comparison'");
}
$comparison = !empty($comparison_setting['setting_value']) ? json_decode($comparison_setting['setting_value'], true) : [
    'eyebrow' => 'Unadulterated Superiority',
    'title' => 'WHY DOUBLE TRISHUL BEATS INDUSTRIAL FLOURS',
    'hindi_tagline' => 'कोल्ड चक्की आटा बनाम आधुनिक इंडस्ट्रियल रोलर मिल आटा',
    'badges' => [
        ['icon' => 'ti ti-shield-check', 'value' => '100%', 'label' => 'Wheat Germ Intact', 'sublabel' => 'Natural Vitamin E & Good Oils'],
        ['icon' => 'ti ti-flame-off', 'value' => '<42°C', 'label' => 'Cold Grinding', 'sublabel' => 'Zero Heat Degradation'],
        ['icon' => 'ti ti-ban', 'value' => '0%', 'label' => 'Maida / Bleach', 'sublabel' => 'Pure Whole Grain Flour'],
        ['icon' => 'ti ti-heart-rate-monitor', 'value' => '8+ Hours', 'label' => 'Soft Rotis', 'sublabel' => 'High Water Absorption']
    ],
    'rows' => [
        ['param' => 'Milling Technology', 'dt' => 'Slow-speed Natural Stone Chakki', 'industrial' => 'High-speed Steel Roller Mills (>90°C)'],
        ['param' => 'Nutrient Retention', 'dt' => '100% Wheat Germ, Bran & Fiber Retained', 'industrial' => 'Germ stripped away for longer industrial shelf'],
        ['param' => 'Chemical Preservatives', 'dt' => '0% Added (Pure Batch)', 'industrial' => 'Benzoyl Peroxide & Anti-caking agents'],
        ['param' => 'Roti Texture', 'dt' => 'Stays soft & aromatic for 8+ hours', 'industrial' => 'Turns chewy and dry within 2 hours'],
        ['param' => 'Milling Origin', 'dt' => 'Fresh Local Agra Facilities', 'industrial' => 'Warehouse stored for months']
    ]
];

$cmp_lines = [];
if (!empty($comparison['rows']) && is_array($comparison['rows'])) {
    foreach ($comparison['rows'] as $r) {
        $cmp_lines[] = ($r['param'] ?? '') . ' | ' . ($r['dt'] ?? '') . ' | ' . ($r['industrial'] ?? '');
    }
}
$cmp_bulk_default = implode("\n", $cmp_lines);

// 5. Fetch FAQs (Per-product with legacy global fallback)
$faqs_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = :k", ['k' => 'product_sec_faqs_' . $active_id]);
if (empty($faqs_setting)) {
    $faqs_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_sec_faqs'");
}
$faqs_data = !empty($faqs_setting['setting_value']) ? json_decode($faqs_setting['setting_value'], true) : null;
$faq_prod_title = $current_product['title'] ?? 'Double Trishul Product';
$faqs_eyebrow = $faqs_data['eyebrow'] ?? 'PRODUCT QUESTIONS';
$faqs_title = $faqs_data['title'] ?? 'FREQUENTLY ASKED QUESTIONS';
$faqs_hindi = $faqs_data['hindi_tagline'] ?? 'आपके सवाल, हमारे जवाब';
$faqs_desc = $faqs_data['desc'] ?? ('Quick answers about ' . $faq_prod_title . ', packaging options, storage, and bulk enquiries.');
$faqs = $faqs_data['items'] ?? (is_array($faqs_data) && isset($faqs_data[0]) ? $faqs_data : [
    [
        'q' => 'What makes Double Trishul ' . $faq_prod_title . ' ideal for everyday cooking?',
        'a' => $faq_prod_title . ' is prepared from carefully selected ingredients using thorough cleaning and traditional milling practices to maintain natural character and consistent kitchen results.',
        'category' => 'Product Quality'
    ],
    [
        'q' => 'How should I store ' . $faq_prod_title . ' at home?',
        'a' => 'Transfer contents to a clean, dry airtight container after opening and store in a cool, dry pantry away from direct sunlight and kitchen moisture.',
        'category' => 'Packaging & Availability'
    ],
    [
        'q' => 'Is ' . $faq_prod_title . ' available in bulk packs for trade and catering buyers?',
        'a' => 'Yes. Alongside household packs, Double Trishul Foods supports retail stockists, caterers, and institutional buyers from Agra and nearby markets—send an enquiry for available bulk pack details.',
        'category' => 'Wholesale & Distribution'
    ],
    [
        'q' => 'How can I submit an order or dealership enquiry?',
        'a' => 'Use the Send an Enquiry option or call our Agra office directly at +91 93191 43401 for retail availability, distributor pricing, and bulk dispatch guidance.',
        'category' => 'Orders & Delivery'
    ]
]);

// 6. Fetch Reviews (50,000+ Agra Family Kitchens)
$reviews_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_sec_reviews'");
$reviews_data = !empty($reviews_setting['setting_value']) ? json_decode($reviews_setting['setting_value'], true) : null;
$reviews_eyebrow = $reviews_data['eyebrow'] ?? '50,000+ Agra Family Kitchens';
$reviews_title = $reviews_data['title'] ?? 'TRUSTED BY AGRA\'S HOMEMAKERS';
$reviews_hindi = $reviews_data['hindi_tagline'] ?? '"हर थाली में शुद्धता, हर बाइट में नरमी"';
$reviews = $reviews_data['items'] ?? (is_array($reviews_data) && isset($reviews_data[0]) ? $reviews_data : [
    [
        'name' => 'Sunita Agarwal',
        'location' => 'Verified Buyer · Kamla Nagar',
        'stars' => 5,
        'review' => 'Double Trishul Atta ki rotis 8 ghante baad bhi tiffin me utni hi soft rehti hain jese abhi banayi hon. Pure chakki taste!'
    ],
    [
        'name' => 'Rajeev Sharma',
        'location' => 'Verified Buyer · Sanjay Place',
        'stars' => 5,
        'review' => 'Besan aur unpolished chana dal ki quality unmatched hai. Pakode lump-free bante hain aur khushbu bilkul gaon jaisi aati hai.'
    ],
    [
        'name' => 'Chef Manoj Gupta',
        'location' => 'Agra Caterers',
        'stars' => 5,
        'review' => 'Humein hamare hotel kitchen ke liye regular bulk supply chahiye hoti hai. Inka consistency aur sortex purity sabse best hai.'
    ]
]);

// 7. Fetch Kitchen Pantry Section
$pantry_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_sec_pantry'");
$pantry = !empty($pantry_setting['setting_value']) ? json_decode($pantry_setting['setting_value'], true) : [
    'eyebrow' => 'Complete Your Kitchen Pantry',
    'title' => 'COMMONLY ORDERED TOGETHER',
    'button_text' => 'Explore All 16 Staples',
    'button_link' => 'products.php'
];

// Fetch 4 Quality Assurance Badges
$quality_pillars_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_sec_quality_pillars'");
$quality_pillars_data = !empty($quality_pillars_setting['setting_value']) ? json_decode($quality_pillars_setting['setting_value'], true) : null;
$quality_pillars_visible = isset($quality_pillars_data['visible']) ? (bool)$quality_pillars_data['visible'] : true;
$quality_pillars = $quality_pillars_data['items'] ?? [
    ['icon' => 'ri-temp-cold-line text-danger', 'title' => '<42°C Cold Milling', 'enabled' => true],
    ['icon' => 'ti ti-scan text-warning', 'title' => 'Optical Sortex Clean', 'enabled' => true],
    ['icon' => 'ri-shield-star-line text-success', 'title' => 'Zero Preservatives', 'enabled' => true],
    ['icon' => 'ri-truck-line text-danger', 'title' => 'Agra Direct Supply', 'enabled' => true]
];

// 8. Fetch Recipes for Preview
$recipes_preview = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC LIMIT 3");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <!-- ========================================================================
       MAIN PRODUCT DETAIL STUDIO CONTENT AREA
       ======================================================================== -->
  <div class="dt-admin-main">
    
    <!-- Topbar Header with Breadcrumbs & Quick Switcher -->
    <header class="dt-admin-topbar">
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <a href="products-cms.php" class="dt-action-btn" title="Back to Catalog Hub">
          <i class="ri-arrow-left-line"></i> Products Hub
        </a>
        <div>
          <h4 class="mb-0" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; color: #1A1715;">
            🌾 Editing: <?php echo htmlspecialchars($current_product['title']); ?> 
            <span class="text-danger fs-6 fw-normal">(<?php echo htmlspecialchars($current_product['hindi_title']); ?>)</span>
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Complete on-page editor for showcase, 4-stage milling, nutrition wisdom tabs, recipes, FAQs, & reviews.</span>
        </div>
      </div>

      <div class="dt-admin-top-actions d-flex align-items-center gap-2 flex-wrap">
        <!-- Quick Staple Switcher -->
        <div class="d-flex align-items-center gap-2">
          <label class="small text-muted fw-bold mb-0 d-none d-md-block">Switch Product:</label>
          <select class="form-select form-select-sm" style="width: auto; font-weight: 600; border-color: var(--dt-gold);" onchange="window.location.href='product-detail-cms.php?id=' + this.value;">
            <?php foreach ($all_products as $ap): ?>
              <option value="<?php echo $ap['id']; ?>" <?php echo ($ap['id'] == $active_id) ? 'selected' : ''; ?>>
                <?php echo (!empty($ap['is_premium']) ? '⭐ ' : '') . htmlspecialchars($ap['title']); ?> (<?php echo htmlspecialchars($ap['hindi_title']); ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <a href="../product-detail.php?product=<?php echo urlencode($current_product['slug']); ?>" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live Page ↗
        </a>
      </div>
    </header>

    <!-- Horizontal Section Tab Navigator (Strict Frontend Section Order) -->
    <nav class="dt-cms-section-nav" id="productDetailNav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="sec-product-showcase">
        <i class="ti ti-package text-danger"></i> 1. Product Showcase & Pricing
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-milling-journey">
        <i class="ri-plant-line text-warning"></i> 2. 4-Stage Cold Milling Journey
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-comparison">
        <i class="ri-scales-3-line text-danger"></i> 3. Why DT Beats Industrial Flours
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-wisdom-specs">
        <i class="ri-microscope-line text-info"></i> 4. Specification Wisdom Tabs
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-recipe-pairings">
        <i class="ri-restaurant-2-line text-danger"></i> 5. Delicious Dishes (Recipes)
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-faqs">
        <i class="ri-question-answer-line text-warning"></i> 6. Product FAQs
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-reviews">
        <i class="ri-chat-heart-line text-success"></i> 7. 50,000+ Agra Family Reviews
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-pantry">
        <i class="ri-shopping-basket-2-line text-danger"></i> 8. Complete Kitchen Pantry
      </a>
    </nav>

    <!-- Main Content Container -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           SECTION 1: PRODUCT SHOWCASE, PACKAGING PHOTO & PRICING
           ==================================================================== -->
      <div class="dt-cms-pane active" id="sec-product-showcase">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-brand"><i class="ri-store-2-fill"></i> Section 1: Product Showcase, Pack Photo & Pricing</span>
              <h3 class="dt-admin-card-title mt-2"><?php echo htmlspecialchars($current_product['title']); ?> <span class="text-danger small fw-normal">(<?php echo htmlspecialchars($current_product['hindi_title']); ?>)</span></h3>
              <p class="text-muted small mb-0">Edit hero showcase packaging image, Premium / Normal tier, ribbon badges, MRP, packaging sizes, and title copy.</p>
            </div>
            <div class="d-flex gap-2 align-items-center flex-wrap">
              <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductShowcase(<?php echo $current_product['id']; ?>)">
                <i class="ri-save-3-line"></i> 💾 Save "<?php echo htmlspecialchars($current_product['title']); ?>"
              </button>
            </div>
          </div>

          <form id="form-showcase-<?php echo $current_product['id']; ?>" onsubmit="event.preventDefault(); saveProductShowcase(<?php echo $current_product['id']; ?>);">
            <input type="hidden" name="id" value="<?php echo $current_product['id']; ?>">
            <input type="hidden" name="image_url" id="showcaseImgUrl_<?php echo $current_product['id']; ?>" value="<?php echo htmlspecialchars($current_product['image_url'] ?? ''); ?>">

            <div class="row g-4">
              <!-- Left: Pack Photo Dropzone & Quality Badges -->
              <div class="col-lg-5">
                <div class="dt-direct-card p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <span class="dt-section-eyebrow is-gold mb-3">
                    <i class="ti ti-package me-1"></i> Packaging Pack Visual & Badges
                  </span>

                  <!-- Photo Upload Dropzone -->
                  <div class="mb-3">
                    <label class="form-label fw-bold">
                      <span>Packaging Pack Photo *</span>
                      <span class="dt-field-hint">JPG/PNG (800×800)</span>
                    </label>
                    <div class="dt-upload-box" onclick="triggerFileInputDirect(this)" style="background: radial-gradient(circle at center, #FFFFFF 0%, #FAF6F0 100%);">
                      <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                      <div class="dt-upload-preview-wrap" style="height: 230px; background: transparent; border: none;">
                        <?php if (!empty($current_product['image_url'])): ?>
                          <img src="<?php echo htmlspecialchars(admin_img_src($current_product['image_url'])); ?>" class="dt-upload-preview-img prod-img-preview" alt="Pack Preview" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">
                        <?php else: ?>
                          <div class="dt-upload-placeholder">
                            <i class="ti ti-wheat text-danger" style="font-size: 3rem;"></i>
                            <span class="fw-bold mt-2 text-dark">Click or Drag & Drop Pack Photo</span>
                            <small class="text-muted">High-res packaging render</small>
                          </div>
                        <?php endif; ?>
                      </div>
                      <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleProductDirectUpload(this, <?php echo $current_product['id']; ?>)">
                      <div class="dt-upload-actions" onclick="event.stopPropagation();">
                        <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                          <i class="ri-image-add-line"></i> Choose Pack Photo
                        </button>
                        <button type="button" class="dt-btn-img-remove" onclick="clearDirectProductImage(this, <?php echo $current_product['id']; ?>)">
                          <i class="ri-close-line"></i> Remove
                        </button>
                      </div>
                    </div>
                  </div>

                  <!-- Premium vs Normal Checkbox Switch -->
                  <div class="form-check form-switch p-3 rounded mb-3" style="background: var(--dt-gold-light); border: 1px dashed var(--dt-gold);">
                    <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="is_premium_check_<?php echo $current_product['id']; ?>" name="is_premium" value="1" <?php echo (!empty($current_product['is_premium']) ? 'checked' : ''); ?> onchange="saveProductShowcase(<?php echo $current_product['id']; ?>)">
                    <label class="form-check-label fw-bold text-dark" for="is_premium_check_<?php echo $current_product['id']; ?>" style="cursor: pointer;">
                      <i class="ri-vip-crown-fill text-warning me-1"></i> ⭐ Mark as Premium Product Range
                    </label>
                    <div class="small text-muted ps-4">Displays Premium golden crown badge & lists in the Premium filter. Auto-syncs instantly on click.</div>
                  </div>

                  <div class="row g-2">
                    <div class="col-6">
                      <label class="form-label fw-bold">Ribbon Badge</label>
                      <input type="text" class="form-control" name="badge" value="<?php echo htmlspecialchars($current_product['badge']); ?>" placeholder="100% Whole Wheat">
                    </div>
                    <div class="col-6">
                      <label class="form-label fw-bold">Icon Class</label>
                      <input type="text" class="form-control" name="icon" value="<?php echo htmlspecialchars($current_product['icon']); ?>" placeholder="ti ti-wheat">
                    </div>
                  </div>

                  <!-- E-Commerce Multi-Angle Gallery Photos -->
                  <div class="mt-3 pt-3 border-top">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <label class="form-label fw-bold mb-0">
                        <i class="ri-gallery-line text-danger me-1"></i> Multi-Angle Gallery Photos
                      </label>
                      <span class="badge bg-danger-subtle text-danger" style="font-size: 0.72rem;">E-Commerce Thumbnails</span>
                    </div>
                    <p class="text-muted small mb-2" style="font-size: 0.78rem;">Upload back of pack, nutrition table, grain texture, or recipe dish shots. These appear as thumbnail switchers on the live product page.</p>

                    <div class="row g-2" id="galleryGrid_<?php echo $current_product['id']; ?>">
                      <?php
                        $gal_imgs = !empty($current_product['gallery_json']) ? json_decode($current_product['gallery_json'], true) : [];
                        if (!is_array($gal_imgs)) $gal_imgs = [];
                        for ($gi = 0; $gi < 4; $gi++):
                          $g_img = $gal_imgs[$gi] ?? '';
                      ?>
                        <div class="col-3">
                          <div class="dt-gallery-slot dt-upload-box p-0 text-center position-relative" style="height: 96px; border-radius: 10px; cursor: pointer; border: 1.5px dashed var(--dt-gold-border); background: #FAF6F0; display: flex; align-items: center; justify-content: center; overflow: hidden;" onclick="triggerFileInputDirect(this)">
                            <div class="dt-upload-spinner" style="font-size: 0.7rem;"><div class="spinner-border spinner-border-sm text-danger" style="width: 0.9rem; height: 0.9rem;"></div></div>
                            <div class="dt-upload-preview-wrap d-flex align-items-center justify-content-center" style="height: 100%; width: 100%;">
                              <?php if (!empty($g_img)): ?>
                                <img src="<?php echo htmlspecialchars(admin_img_src($g_img)); ?>" class="dt-upload-preview-img gallery-slot-img" alt="Gallery Photo <?php echo ($gi+1); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">
                              <?php else: ?>
                                <div class="dt-upload-placeholder p-1">
                                  <i class="ri-image-add-line text-danger" style="font-size: 1.25rem;"></i>
                                  <div style="font-size: 0.65rem; font-weight: 600;" class="text-muted mt-1">+ Angle <?php echo ($gi+1); ?></div>
                                </div>
                              <?php endif; ?>
                            </div>
                            <input type="hidden" class="gallery-img-val" value="<?php echo htmlspecialchars($g_img); ?>">
                            <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleGallerySlotUpload(this, <?php echo $current_product['id']; ?>, <?php echo $gi; ?>)">
                            <?php if (!empty($g_img)): ?>
                              <button type="button" class="btn btn-sm btn-danger position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; border-radius: 50%; font-size: 11px; margin: 3px; z-index: 5;" onclick="event.stopPropagation(); clearGallerySlot(this, <?php echo $gi; ?>);">
                                <i class="ri-close-line"></i>
                              </button>
                            <?php endif; ?>
                          </div>
                        </div>
                      <?php endfor; ?>
                    </div>
                  </div>

                  <!-- Hidden State Values -->
                  <input type="hidden" name="status" value="<?php echo htmlspecialchars($current_product['status'] ?? 'in_stock'); ?>">
                  <input type="hidden" name="sort_order" value="<?php echo intval($current_product['sort_order'] ?? 1); ?>">
                </div>
              </div>

              <!-- Right: Titles, Marketing Copy, Prices & Purity Guarantees -->
              <div class="col-lg-7">
                <div class="dt-direct-card p-4 mb-3" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="dt-section-eyebrow is-gold mb-0">
                      <i class="ri-store-2-line"></i> Product Specifications
                    </span>
                    <div class="d-flex align-items-center gap-1">
                      <span class="text-warning small">★★★★★</span>
                      <span class="fw-bold text-dark small">4.9</span>
                      <span class="text-muted small">(1,420+ Agra Kitchens)</span>
                    </div>
                  </div>

                  <div class="row g-3">
                    <div class="col-md-6">
                      <label class="form-label fw-bold">Product Title (English) *</label>
                      <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($current_product['title']); ?>" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700;" required>
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-bold">Hindi Title (हिंदी नाम) *</label>
                      <input type="text" class="form-control" name="hindi_title" value="<?php echo htmlspecialchars($current_product['hindi_title']); ?>" style="font-family: var(--font-hindi); color: var(--dt-red); font-weight: 700;" required>
                    </div>
                    <div class="col-md-6">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <label class="form-label fw-bold mb-0">Category *</label>
                        <div class="d-flex align-items-center gap-2">
                          <button type="button" class="btn btn-link p-0 text-decoration-none text-danger fw-bold" onclick="toggleCustomCategory(this)" style="font-size: 0.8rem;">
                            <i class="ri-add-circle-line"></i> + Add New
                          </button>
                          <span class="text-muted small">|</span>
                          <button type="button" class="btn btn-link p-0 text-decoration-none text-primary fw-bold" onclick="openCategoryManagerModal()" style="font-size: 0.8rem;">
                            <i class="ri-price-tag-3-line"></i> 🏷️ Manage All
                          </button>
                        </div>
                      </div>
                      
                      <div class="category-select-wrap">
                        <select class="form-select category-select-el" onchange="handleCategorySelectChange(this)">
                          <?php foreach ($all_categories as $cat_opt): ?>
                            <option value="<?php echo htmlspecialchars($cat_opt); ?>" <?php echo ($current_product['category'] == $cat_opt) ? 'selected' : ''; ?>>
                              <?php echo htmlspecialchars($cat_opt); ?>
                            </option>
                          <?php endforeach; ?>
                          <?php if (!in_array($current_product['category'], $all_categories) && !empty($current_product['category'])): ?>
                            <option value="<?php echo htmlspecialchars($current_product['category']); ?>" selected><?php echo htmlspecialchars($current_product['category']); ?></option>
                          <?php endif; ?>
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

                      <input type="hidden" name="category" class="category-final-val" value="<?php echo htmlspecialchars($current_product['category']); ?>">
                    </div>
                    <div class="col-md-6">
                      <label class="form-label fw-bold">
                        <span>URL Slug *</span>
                        <span class="dt-field-hint">e.g. multigrain</span>
                      </label>
                      <input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($current_product['slug']); ?>" required>
                    </div>
                    <div class="col-12">
                      <label class="form-label fw-bold">Hindi Tagline</label>
                      <input type="text" class="form-control" name="tagline" value="<?php echo htmlspecialchars($current_product['tagline']); ?>" placeholder="हर दाने में संपूर्ण शुद्धता का वादा" style="font-family: var(--font-hindi); color: var(--dt-red);">
                    </div>
                    <div class="col-12">
                      <label class="form-label fw-bold">
                        <span>Catalog Short Description *</span>
                        <span class="dt-field-hint">Shown in hero showcase</span>
                      </label>
                      <textarea class="form-control" name="description" rows="2" required style="line-height: 1.65;"><?php echo htmlspecialchars($current_product['description']); ?></textarea>
                    </div>

                    <!-- Dynamic Price Box Editor -->
                    <div class="col-12">
                      <div class="p-3 rounded-3 border d-flex align-items-center gap-3 flex-wrap" style="background: #FAF8F5; border: 1.5px dashed var(--dt-gold-border) !important;">
                        <div style="flex: 1; min-width: 140px;">
                          <label class="form-label fw-bold small mb-1">MRP / Typical Price</label>
                          <input type="text" class="form-control form-control-sm" name="prices" value="<?php echo htmlspecialchars($price_mrp); ?>" placeholder="₹420 (10kg)" style="font-family: var(--font-num); font-weight: 800; font-size: 1.15rem; color: var(--dt-red);">
                        </div>
                        <div style="flex: 2; min-width: 200px;">
                          <label class="form-label fw-bold small mb-1">Available Packaging Sizes</label>
                          <input type="text" class="form-control form-control-sm" name="sizes" value="<?php echo htmlspecialchars($sizes_str); ?>" placeholder="1 kg, 5 kg, 10 kg, 26 kg">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Purity Guarantees Card -->
                <div class="dt-direct-card p-4" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <span class="dt-section-eyebrow is-gold mb-3">
                    <i class="ri-shield-star-fill text-warning me-1"></i> Purity & Milling Guarantees
                  </span>
                  <label class="form-label fw-bold">
                    <span>Purity Guarantees List (One guarantee per line)</span>
                    <span class="dt-field-hint">Renders with red checkmarks on live page</span>
                  </label>
                  <textarea class="form-control" name="benefits" rows="4" placeholder="Cold stone milled under 42°C&#10;100% natural wheat germ and dietary bran intact&#10;Zero chemical bleaches or preservatives&#10;Fresh batch dispatch from Agra mill"><?php echo htmlspecialchars($benefits_text); ?></textarea>
                </div>
              </div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4 flex-wrap gap-2">
              <button type="button" class="dt-action-btn" style="background: #FEE2E2; color: #DC2626; border-color: #FCA5A5;" onclick="deleteProduct(<?php echo $current_product['id']; ?>, '<?php echo addslashes($current_product['title']); ?>')">
                <i class="ri-delete-bin-line"></i> Delete Product
              </button>
              <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                <i class="ri-save-3-line"></i> 💾 Save Showcase for "<?php echo htmlspecialchars($current_product['title']); ?>"
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 2: 4-STAGE COLD MILLING JOURNEY (From Farm to Roti)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-milling-journey">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-gold"><i class="ri-plant-line"></i> Section 2: 4-Stage Cold Milling Journey</span>
              <h4 class="dt-admin-card-title mt-2">"The 4-Stage Cold Milling Journey" Process Cards</h4>
              <p class="text-muted small mb-0">Shown across all product detail pages illustrating the farm-to-table cold milling process.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-gold); color: #161311; border-color: var(--dt-gold);" onclick="saveMillingJourneyGlobal()">
              <i class="ri-save-3-line"></i> 💾 Save 4-Stage Milling Journey
            </button>
          </div>

          <!-- Section Headings -->
          <div class="dt-direct-card p-3 mb-4" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label fw-bold">Section Eyebrow</label>
                <input type="text" class="form-control" id="mj_eyebrow" value="<?php echo htmlspecialchars($milling_journey['eyebrow'] ?? 'From Farm to Roti'); ?>" placeholder="From Farm to Roti">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Main Title (English)</label>
                <input type="text" class="form-control" id="mj_title" value="<?php echo htmlspecialchars($milling_journey['title'] ?? 'THE 4-STAGE COLD MILLING JOURNEY'); ?>" placeholder="THE 4-STAGE COLD MILLING JOURNEY" style="font-family: var(--font-display); font-weight: 700;">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Hindi Tagline</label>
                <input type="text" class="form-control" id="mj_hindi_tagline" value="<?php echo htmlspecialchars($milling_journey['hindi_tagline'] ?? 'खेत से आपकी रसोई तक — शुद्धता का 4 चरणों में प्रामाणिक सफर'); ?>" placeholder="खेत से आपकी रसोई तक..." style="font-family: var(--font-hindi); color: var(--dt-red);">
              </div>
            </div>
          </div>

          <!-- 4 Process Cards (01, 02, 03, 04) - Frontend Mirrored Styling -->
          <div class="row g-3">
            <div class="col-md-3">
              <div class="dt-step-process-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="dt-step-num">01</div>
                  <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;">Sourcing</span>
                </div>
                <label class="form-label fw-bold small">Step Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step1_title" value="<?php echo htmlspecialchars($milling_journey['step1_title']); ?>" style="font-family: var(--font-display); font-weight: 700;">
                <label class="form-label fw-bold small">Hindi Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step1_hindi" value="<?php echo htmlspecialchars($milling_journey['step1_hindi']); ?>" style="font-family: var(--font-hindi); color: var(--dt-red);">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="mj_step1_desc" rows="3"><?php echo htmlspecialchars($milling_journey['step1_desc']); ?></textarea>
              </div>
            </div>

            <div class="col-md-3">
              <div class="dt-step-process-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="dt-step-num">02</div>
                  <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;">Cleaning</span>
                </div>
                <label class="form-label fw-bold small">Step Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step2_title" value="<?php echo htmlspecialchars($milling_journey['step2_title']); ?>" style="font-family: var(--font-display); font-weight: 700;">
                <label class="form-label fw-bold small">Hindi Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step2_hindi" value="<?php echo htmlspecialchars($milling_journey['step2_hindi']); ?>" style="font-family: var(--font-hindi); color: var(--dt-red);">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="mj_step2_desc" rows="3"><?php echo htmlspecialchars($milling_journey['step2_desc']); ?></textarea>
              </div>
            </div>

            <div class="col-md-3">
              <div class="dt-step-process-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="dt-step-num">03</div>
                  <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;">Milling</span>
                </div>
                <label class="form-label fw-bold small">Step Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step3_title" value="<?php echo htmlspecialchars($milling_journey['step3_title']); ?>" style="font-family: var(--font-display); font-weight: 700;">
                <label class="form-label fw-bold small">Hindi Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step3_hindi" value="<?php echo htmlspecialchars($milling_journey['step3_hindi']); ?>" style="font-family: var(--font-hindi); color: var(--dt-red);">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="mj_step3_desc" rows="3"><?php echo htmlspecialchars($milling_journey['step3_desc']); ?></textarea>
              </div>
            </div>

            <div class="col-md-3">
              <div class="dt-step-process-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                  <div class="dt-step-num">04</div>
                  <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;">Packaging</span>
                </div>
                <label class="form-label fw-bold small">Step Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step4_title" value="<?php echo htmlspecialchars($milling_journey['step4_title']); ?>" style="font-family: var(--font-display); font-weight: 700;">
                <label class="form-label fw-bold small">Hindi Title</label>
                <input type="text" class="form-control form-control-sm mb-2" id="mj_step4_hindi" value="<?php echo htmlspecialchars($milling_journey['step4_hindi']); ?>" style="font-family: var(--font-hindi); color: var(--dt-red);">
                <label class="form-label fw-bold small">Description</label>
                <textarea class="form-control form-control-sm" id="mj_step4_desc" rows="3"><?php echo htmlspecialchars($milling_journey['step4_desc']); ?></textarea>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 3: WHY DOUBLE TRISHUL BEATS INDUSTRIAL FLOURS (Comparison)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-comparison">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-brand"><i class="ri-scales-3-line"></i> Section 3: Why DT Beats Industrial Flours</span>
              <h4 class="dt-admin-card-title mt-2">Purity Badges & 5-Row Comparison Table</h4>
              <p class="text-muted small mb-0">Edit the 4 purity numbers & icons and the 5 comparative specifications shown on every product page.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveComparisonGlobal()">
              <i class="ri-save-3-line"></i> 💾 Save Comparison Section
            </button>
          </div>

          <!-- Section Headings -->
          <div class="dt-direct-card p-3 mb-4" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label fw-bold">Section Eyebrow</label>
                <input type="text" class="form-control" id="cmp_eyebrow" value="<?php echo htmlspecialchars($comparison['eyebrow'] ?? 'Unadulterated Superiority'); ?>" placeholder="Unadulterated Superiority">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Main Title (English)</label>
                <input type="text" class="form-control" id="cmp_title" value="<?php echo htmlspecialchars($comparison['title'] ?? 'WHY DOUBLE TRISHUL BEATS INDUSTRIAL FLOURS'); ?>" placeholder="WHY DOUBLE TRISHUL BEATS INDUSTRIAL FLOURS" style="font-family: var(--font-display); font-weight: 700;">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Hindi Tagline</label>
                <input type="text" class="form-control" id="cmp_hindi_tagline" value="<?php echo htmlspecialchars($comparison['hindi_tagline'] ?? 'कोल्ड चक्की आटा बनाम आधुनिक इंडस्ट्रियल रोलर मिल आटा'); ?>" placeholder="कोल्ड चक्की आटा बनाम..." style="font-family: var(--font-hindi); color: var(--dt-red);">
              </div>
            </div>
          </div>

          <!-- 4 Purity Badge Cards (Frontend-Mirrored Metrics) -->
          <div class="mb-4">
            <h5 class="fw-bold text-dark small mb-3"><i class="ti ti-shield-check text-danger me-1"></i> 4 Purity Metric Cards</h5>
            <div class="row g-3">
              <?php foreach (($comparison['badges'] ?? []) as $b_idx => $badge): ?>
                <div class="col-md-3">
                  <div class="dt-purity-metric-card">
                    <div class="dt-purity-metric-icon">
                      <i class="<?php echo htmlspecialchars($badge['icon'] ?: 'ti ti-shield-check'); ?>"></i>
                    </div>
                    <div class="dt-purity-metric-val"><?php echo htmlspecialchars($badge['value']); ?></div>
                    <div class="fw-bold text-dark small mb-2"><?php echo htmlspecialchars($badge['label']); ?></div>
                    <hr class="my-2" style="border-style: dashed; border-color: var(--dt-gold-border);">
                    <div class="row g-2 text-start">
                      <div class="col-6">
                        <label class="form-label small" style="font-size: 0.65rem;">Icon Class</label>
                        <input type="text" class="form-control form-control-sm" id="cmp_badge_icon_<?php echo $b_idx; ?>" value="<?php echo htmlspecialchars($badge['icon']); ?>">
                      </div>
                      <div class="col-6">
                        <label class="form-label small" style="font-size: 0.65rem;">Value</label>
                        <input type="text" class="form-control form-control-sm" id="cmp_badge_value_<?php echo $b_idx; ?>" value="<?php echo htmlspecialchars($badge['value']); ?>">
                      </div>
                      <div class="col-6">
                        <label class="form-label small" style="font-size: 0.65rem;">Label</label>
                        <input type="text" class="form-control form-control-sm" id="cmp_badge_label_<?php echo $b_idx; ?>" value="<?php echo htmlspecialchars($badge['label']); ?>">
                      </div>
                      <div class="col-6">
                        <label class="form-label small" style="font-size: 0.65rem;">Sub-label</label>
                        <input type="text" class="form-control form-control-sm" id="cmp_badge_sublabel_<?php echo $b_idx; ?>" value="<?php echo htmlspecialchars($badge['sublabel']); ?>">
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- Comparison Table Section with Quick Paste Box + Interactive Rows -->
          <div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="fw-bold text-dark small mb-0"><i class="ri-scales-3-line text-warning me-1"></i> Comparison Table (Double Trishul vs Industrial Packets)</h5>
              <button type="button" class="btn btn-sm btn-outline-danger fw-bold" onclick="addComparisonRow('', '', '')">
                <i class="ri-add-line me-1"></i> + Add Comparison Row
              </button>
            </div>

            <!-- Quick Multi-line Paste Box -->
            <div class="dt-direct-card p-3 mb-3" style="background: #FDFBF8; border: 1.5px dashed var(--dt-gold-border);">
              <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                <label class="form-label fw-bold mb-0 text-dark small">
                  <i class="ri-file-copy-2-line text-danger me-1"></i> Quick Copy-Paste Comparison Rows (One row per line)
                </label>
                <span class="badge bg-secondary-subtle text-dark" style="font-size: 0.75rem;">Format: Parameter | Double Trishul Standard | Industrial Packets</span>
              </div>
              <textarea class="form-control" id="cmp_bulk_text" rows="5" placeholder="Milling Technology | Slow-speed Natural Stone Chakki | High-speed Steel Roller Mills (>90°C)&#10;Nutrient Retention | 100% Wheat Germ, Bran & Fiber Retained | Germ stripped away for longer shelf&#10;Chemical Preservatives | 0% Added (Pure Batch) | Benzoyl Peroxide & Anti-caking agents&#10;Cooked Texture & Freshness | Stays soft, moist & aromatic for 8+ hours | Turns chewy and dry within 2 hours&#10;Milling Origin | Fresh Local Agra Facility Dispatch | Warehouse stored for months" style="font-family: monospace; font-size: 0.85rem; line-height: 1.65;" oninput="autoSyncFromBulkText()"><?php echo htmlspecialchars($cmp_bulk_default); ?></textarea>
              <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                <small class="text-muted" style="font-size: 0.75rem;">💡 <strong>Quick Copy-Paste:</strong> Paste all comparison rows separated by pipe <code>|</code> or tab. The table below updates automatically.</small>
                <button type="button" class="btn btn-sm btn-outline-primary fw-bold" onclick="parseBulkComparisonText(true)">
                  <i class="ri-magic-line me-1"></i> Sync & Format Table Below ↓
                </button>
              </div>
            </div>

            <!-- Live Editable Comparison Table -->
            <div class="table-responsive bg-white rounded-3 border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
              <table class="dt-comparison-table mb-0" id="cmpTableBuilder">
                <thead>
                  <tr>
                    <th style="width: 5%; text-align: center;">#</th>
                    <th style="width: 25%;">Purity Parameter</th>
                    <th style="width: 32%; color: var(--dt-red);"><i class="ri-checkbox-circle-fill text-danger me-1"></i> Double Trishul Standard</th>
                    <th style="width: 32%; color: #7A7167;">Industrial Packets</th>
                    <th style="width: 6%; text-align: center;">Action</th>
                  </tr>
                </thead>
                <tbody id="cmpTableRowsBody">
                  <?php foreach (($comparison['rows'] ?? []) as $r_idx => $row): ?>
                    <tr class="cmp-table-row">
                      <td class="fw-bold text-center row-num" style="color: var(--dt-gold); font-family: var(--font-num);"><?php echo ($r_idx + 1); ?></td>
                      <td><input type="text" class="form-control form-control-sm cmp-input-param" value="<?php echo htmlspecialchars($row['param']); ?>" placeholder="Parameter" oninput="syncTableToBulkText()" style="font-weight: 600;"></td>
                      <td><input type="text" class="form-control form-control-sm cmp-input-dt" value="<?php echo htmlspecialchars($row['dt']); ?>" placeholder="Double Trishul Value" oninput="syncTableToBulkText()" style="border-color: rgba(184, 29, 36, 0.35); color: #1A1715; font-weight: 600;"></td>
                      <td><input type="text" class="form-control form-control-sm cmp-input-ind" value="<?php echo htmlspecialchars($row['industrial']); ?>" placeholder="Industrial Value" oninput="syncTableToBulkText()" style="color: #666;"></td>
                      <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger p-1" title="Delete Row" onclick="deleteComparisonRow(this)">
                          <i class="ri-delete-bin-line"></i>
                        </button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
            
            <div class="mt-2 d-flex justify-content-between align-items-center">
              <span class="small text-muted" id="cmpRowCountInfo">Total <?php echo count($comparison['rows'] ?? []); ?> comparison rows</span>
              <button type="button" class="btn btn-sm btn-outline-danger fw-bold" onclick="addComparisonRow('', '', '')">
                <i class="ri-add-line me-1"></i> + Add Comparison Row
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 4: IN-DEPTH SPECIFICATION & WISDOM TABS (For Active Product)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-wisdom-specs">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-lab"><i class="ri-microscope-line"></i> Section 4: Specification Wisdom Tabs</span>
              <h4 class="dt-admin-card-title mt-2">Nutritional Profile & Craft Story for "<?php echo htmlspecialchars($current_product['title']); ?>"</h4>
              <p class="text-muted small mb-0">Edit the 4 wisdom tabs (Cold Stone Milling Story, Lab Nutrition Table, Chef Kneading Tips, and Storage Advice).</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductWisdom(<?php echo $current_product['id']; ?>)">
              <i class="ri-save-3-line"></i> 💾 Save Wisdom Specs
            </button>
          </div>

          <form id="form-wisdom-<?php echo $current_product['id']; ?>" onsubmit="event.preventDefault(); saveProductWisdom(<?php echo $current_product['id']; ?>);">
            <input type="hidden" name="id" value="<?php echo $current_product['id']; ?>">

            <div class="row g-4">
              <!-- Tab 1: Cold Milling Story + 2 Mirrored Callout Cards -->
              <div class="col-md-6">
                <div class="dt-wisdom-admin-card p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="row g-2 mb-3">
                    <div class="col-6">
                      <label class="form-label fw-bold small"><i class="ri-price-tag-3-line text-warning me-1"></i> Tab 1 Badge / Eyebrow</label>
                      <input type="text" class="form-control form-control-sm" name="milling_eyebrow" value="<?php echo htmlspecialchars($admin_milling_eyebrow); ?>" placeholder="Cold Stone Chakki Craft">
                    </div>
                    <div class="col-6">
                      <label class="form-label fw-bold small"><i class="ri-heading text-danger me-1"></i> Tab 1 Main Title</label>
                      <input type="text" class="form-control form-control-sm fw-bold" name="milling_title" value="<?php echo htmlspecialchars($admin_milling_title); ?>" placeholder="The Traditional Cold Milling Difference">
                    </div>
                  </div>

                  <label class="form-label fw-bold">
                    <span>Traditional Milling Craft Story</span>
                    <span class="dt-field-hint">Main narrative paragraph</span>
                  </label>
                  <textarea class="form-control mb-3" name="milling_story" rows="3" placeholder="Unlike modern high-speed roller mills..."><?php echo htmlspecialchars($admin_milling_story); ?></textarea>

                  <!-- 2 Mirrored Callout Cards -->
                  <label class="form-label fw-bold small text-danger"><i class="ri-layout-grid-fill me-1"></i> 2 Highlight Callout Cards (Frontend-Mirrored)</label>
                  <div class="row g-2">
                    <div class="col-12">
                      <div class="p-3 rounded-3 border" style="background: #FAF8F5; border: 1.5px dashed var(--dt-gold-border) !important;">
                        <label class="form-label fw-bold small text-danger mb-1"><i class="ri-temp-cold-line me-1"></i> Card 1 Title</label>
                        <input type="text" class="form-control form-control-sm mb-2 fw-bold" name="milling_card1_title" value="<?php echo htmlspecialchars($admin_card1_title); ?>" placeholder="Low RPM Cold Milling (<42°C)">
                        <label class="form-label small text-muted mb-1">Card 1 Description</label>
                        <textarea class="form-control form-control-sm" name="milling_card1_desc" rows="2" placeholder="Protects delicate essential oils..."><?php echo htmlspecialchars($admin_card1_desc); ?></textarea>
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="p-3 rounded-3 border" style="background: #FAF8F5; border: 1.5px dashed var(--dt-gold-border) !important;">
                        <label class="form-label fw-bold small text-danger mb-1"><i class="ri-heart-pulse-line me-1"></i> Card 2 Title</label>
                        <input type="text" class="form-control form-control-sm mb-2 fw-bold" name="milling_card2_title" value="<?php echo htmlspecialchars($admin_card2_title); ?>" placeholder="100% Fiber & Grain Nutrients Intact">
                        <label class="form-label small text-muted mb-1">Card 2 Description</label>
                        <textarea class="form-control form-control-sm" name="milling_card2_desc" rows="2" placeholder="Preserves natural nutrients..."><?php echo htmlspecialchars($admin_card2_desc); ?></textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Tab 2: Lab Nutritional Facts Table -->
              <div class="col-md-6">
                <div class="dt-wisdom-admin-card is-lab p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="row g-2 mb-3">
                    <div class="col-6">
                      <label class="form-label fw-bold small"><i class="ri-price-tag-3-line text-primary me-1"></i> Tab 2 Badge / Eyebrow</label>
                      <input type="text" class="form-control form-control-sm" name="nut_eyebrow" value="<?php echo htmlspecialchars($admin_nut_eyebrow); ?>" placeholder="Lab Tested Nutritional Profile">
                    </div>
                    <div class="col-6">
                      <label class="form-label fw-bold small"><i class="ri-heading text-danger me-1"></i> Tab 2 Main Title</label>
                      <input type="text" class="form-control form-control-sm fw-bold" name="nut_title" value="<?php echo htmlspecialchars($admin_nut_title); ?>" placeholder="Nutritional Values (Approx. Per 100g)">
                    </div>
                    <div class="col-12">
                      <label class="form-label fw-bold small"><i class="ri-information-line text-muted me-1"></i> Tab 2 Subtitle Note</label>
                      <input type="text" class="form-control form-control-sm" name="nut_subtitle" value="<?php echo htmlspecialchars($admin_nut_subtitle); ?>" placeholder="Lab-tested values based on typical analytical results...">
                    </div>
                  </div>

                  <label class="form-label fw-bold">
                    <span>Nutrition Facts (Format: Component : Value)</span>
                    <span class="dt-field-hint">One per line</span>
                  </label>
                  <textarea class="form-control" name="nutrition" rows="8" placeholder="Energy : 364 kcal&#10;Protein : 12.1g&#10;Dietary Fiber : 11.5g&#10;Total Carbohydrates : 71.2g&#10;Total Fat : 1.7g&#10;Iron : 4.8mg" style="font-family: monospace; font-size: 0.85rem; line-height: 1.75;"><?php echo htmlspecialchars($nutrition_text); ?></textarea>
                  <small class="text-muted mt-2 d-block">💡 <strong>Format:</strong> Type each nutrient component and its value separated by a colon <code>:</code>.</small>
                </div>
              </div>

              <!-- Tab 3: Master Chef Tips + Yellow Callout Box -->
              <div class="col-md-6">
                <div class="dt-wisdom-admin-card is-chef p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="row g-2 mb-3">
                    <div class="col-6">
                      <label class="form-label fw-bold small" style="color: #92400E;"><i class="ri-price-tag-3-line me-1"></i> Tab 3 Badge / Eyebrow</label>
                      <input type="text" class="form-control form-control-sm" name="usage_eyebrow" value="<?php echo htmlspecialchars($admin_usage_eyebrow); ?>" placeholder="Culinary Applications">
                    </div>
                    <div class="col-6">
                      <label class="form-label fw-bold small" style="color: #92400E;"><i class="ri-heading me-1"></i> Tab 3 Main Title</label>
                      <input type="text" class="form-control form-control-sm fw-bold" name="usage_title" value="<?php echo htmlspecialchars($admin_usage_title); ?>" placeholder="Culinary Uses & Master Chef Tips">
                    </div>
                  </div>

                  <label class="form-label fw-bold">Culinary Applications Summary</label>
                  <textarea class="form-control mb-3" name="usage_text" rows="3" placeholder="Perfect for daily soft phulkas, parathas..."><?php echo htmlspecialchars($current_product['usage_text'] ?? ''); ?></textarea>

                  <!-- Mirrored Yellow Chef Tip Callout Box -->
                  <div class="p-3 rounded-3" style="background: #FEF3C7; border: 1.5px dashed #FCD34D !important;">
                    <label class="form-label fw-bold small mb-1" style="color: #92400E;"><i class="ri-lightbulb-flash-line text-warning me-1"></i> Master Chef Tip Title</label>
                    <input type="text" class="form-control form-control-sm mb-2 fw-bold" name="chef_tip_title" value="<?php echo htmlspecialchars($admin_chef_title); ?>" placeholder="Master Chef Roasting & Fluffing Tip:" style="color: #92400E; background: #FFFDF5; border-color: #FCD34D;">
                    
                    <label class="form-label fw-bold small mb-1" style="color: #92400E;">Master Chef Tip Guidance</label>
                    <textarea class="form-control form-control-sm" name="chef_tip_text" rows="3" placeholder="For a rich nutty aroma and perfectly non-sticky fluffy grains..." style="color: #78350F; background: #FFFDF5; border-color: #FCD34D;"><?php echo htmlspecialchars($admin_chef_text); ?></textarea>
                  </div>
                </div>
              </div>

              <!-- Tab 4: Storage & Freshness + Green Guidelines Box -->
              <div class="col-md-6">
                <div class="dt-wisdom-admin-card is-storage p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="row g-2 mb-3">
                    <div class="col-6">
                      <label class="form-label fw-bold small" style="color: #166534;"><i class="ri-price-tag-3-line me-1"></i> Tab 4 Badge / Eyebrow</label>
                      <input type="text" class="form-control form-control-sm" name="storage_eyebrow" value="<?php echo htmlspecialchars($admin_storage_eyebrow); ?>" placeholder="Freshness Preservation">
                    </div>
                    <div class="col-6">
                      <label class="form-label fw-bold small" style="color: #166534;"><i class="ri-heading me-1"></i> Tab 4 Main Title</label>
                      <input type="text" class="form-control form-control-sm fw-bold" name="storage_title" value="<?php echo htmlspecialchars($admin_storage_title); ?>" placeholder="Storage & Shelf Life Guidance">
                    </div>
                  </div>

                  <label class="form-label fw-bold">Storage Guidance & Shelf Life Narrative</label>
                  <textarea class="form-control mb-3" name="storage_story" rows="3" placeholder="Transfer immediately to a clean, dry airtight container..."><?php echo htmlspecialchars($admin_storage_story); ?></textarea>

                  <!-- Mirrored Green Guidelines Box -->
                  <div class="p-3 rounded-3" style="background: #DCFCE7; border: 1.5px dashed #86EFAC !important;">
                    <label class="form-label fw-bold small mb-1" style="color: #166534;"><i class="ri-shield-star-fill text-success me-1"></i> 3 Storage Guidelines (One per line: Title : Description)</label>
                    <textarea class="form-control form-control-sm" name="storage_points" rows="4" placeholder="Airtight Container: Transfer contents to a clean, dry airtight steel or glass container immediately after opening.&#10;Cool & Dry Pantry: Store in a cool, dry place away from direct sunlight, moisture, and cooking steam.&#10;Peak Vitality: Best consumed within 90 days from the packaging date for peak nutritional vitality." style="color: #166534; background: #F0FDF4; border-color: #86EFAC; font-size: 0.85rem; line-height: 1.6;"><?php echo htmlspecialchars($admin_storage_points); ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="text-end pt-3 border-top mt-4">
              <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                <i class="ri-save-3-line"></i> 💾 Save Wisdom Specs for "<?php echo htmlspecialchars($current_product['title']); ?>"
              </button>
            </div>
          </form>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 5: DELICIOUS DISHES YOU CAN COOK (Paired Recipes)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-recipe-pairings">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-chef"><i class="ri-restaurant-2-line"></i> Section 5: Delicious Dishes You Can Cook (Recipes)</span>
              <h4 class="dt-admin-card-title mt-2">Dynamic Paired Recipes from Master Recipe Catalog</h4>
              <p class="text-muted small mb-0">Automatically pulls active recipes from the MySQL database with step-by-step guides.</p>
            </div>
            <a href="recipe-detail-cms.php" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
              <i class="ri-external-link-line"></i> Manage All Recipes Studio ↗
            </a>
          </div>

          <div class="row g-3">
            <?php foreach ($recipes_preview as $r_idx => $r_prev): ?>
              <div class="col-md-4">
                <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;"><?php echo htmlspecialchars($r_prev['category']); ?></span>
                    <span class="badge bg-success-subtle text-success ms-auto"><?php echo htmlspecialchars($r_prev['time_text'] ?? '15 Mins'); ?></span>
                  </div>
                  <?php if (!empty($r_prev['image_url'])): ?>
                    <div style="height: 140px; border-radius: 10px; overflow: hidden; margin-bottom: 0.75rem; border: 1px solid var(--dt-gold-border);">
                      <img src="<?php echo htmlspecialchars(admin_img_src($r_prev['image_url'])); ?>" alt="<?php echo htmlspecialchars($r_prev['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                  <?php endif; ?>
                  <div class="fw-bold text-dark fs-6 mb-1" style="font-family: var(--font-display);"><?php echo htmlspecialchars($r_prev['title']); ?></div>
                  <div class="small text-danger mb-2" style="font-family: var(--font-hindi);"><?php echo htmlspecialchars($r_prev['hindi_title']); ?></div>
                  <p class="small text-muted mb-0" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; font-size: 0.8rem;">
                    <?php echo htmlspecialchars($r_prev['description']); ?>
                  </p>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 6: FREQUENTLY ASKED QUESTIONS (PRODUCT FAQS)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-faqs">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-brand"><i class="ri-question-answer-line"></i> Section 6: Frequently Asked Questions (Product FAQs)</span>
              <h4 class="dt-admin-card-title mt-2">Product Detail Accordion Q&amp;A Items</h4>
              <p class="text-muted small mb-0">Add, categorize, edit, or remove product-specific customer questions &amp; answers.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="dt-action-btn" onclick="addProductFaqCard()">
                <i class="ri-add-circle-line text-success"></i> + Add New FAQ
              </button>
              <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductFaqsGlobal()">
                <i class="ri-save-3-line"></i> Save Product FAQs
              </button>
            </div>
          </div>

          <!-- Section Headings -->
          <div class="dt-direct-card p-3 mb-4" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label fw-bold">Section Eyebrow</label>
                <input type="text" class="form-control" id="faq_eyebrow" value="<?php echo htmlspecialchars($faqs_eyebrow); ?>" placeholder="PRODUCT QUESTIONS">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Main Title (English)</label>
                <input type="text" class="form-control" id="faq_title" value="<?php echo htmlspecialchars($faqs_title); ?>" placeholder="FREQUENTLY ASKED QUESTIONS" style="font-family: var(--font-display); font-weight: 700;">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Hindi Tagline</label>
                <input type="text" class="form-control" id="faq_hindi_tagline" value="<?php echo htmlspecialchars($faqs_hindi); ?>" placeholder="आपके सवाल, हमारे जवाब" style="font-family: var(--font-hindi); color: var(--dt-red);">
              </div>
              <div class="col-12">
                <label class="form-label fw-bold">Supporting Description (Left Column)</label>
                <input type="text" class="form-control" id="faq_desc" value="<?php echo htmlspecialchars($faqs_desc); ?>" placeholder="Quick answers about this product, packaging options, and bulk enquiries.">
              </div>
            </div>
          </div>

          <div class="row g-3" id="productFaqsContainer">
            <?php
            $p_faq_cats = ['', 'Product Quality', 'Orders & Delivery', 'Wholesale & Distribution', 'Packaging & Availability', 'General Questions'];
            foreach ($faqs as $f_idx => $faq_item):
              $p_cur_cat = $faq_item['category'] ?? '';
            ?>
              <div class="col-md-6 product-faq-item">
                <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                  <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
                    <span class="badge" style="background: var(--dt-red); color: #FFF;">FAQ #<span class="pfaq-num"><?php echo ($f_idx + 1); ?></span></span>
                    <div class="d-flex align-items-center gap-2">
                      <select class="form-select form-select-sm w-auto pfaq-cat">
                        <?php foreach ($p_faq_cats as $cat_opt): ?>
                          <option value="<?php echo htmlspecialchars($cat_opt); ?>" <?php echo ($p_cur_cat === $cat_opt) ? 'selected' : ''; ?>>
                            <?php echo $cat_opt !== '' ? htmlspecialchars($cat_opt) : 'Auto / Uncategorized'; ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeProductFaqCard(this)">
                        <i class="ri-delete-bin-line"></i>
                      </button>
                    </div>
                  </div>
                  <label class="form-label fw-bold">Question</label>
                  <input type="text" class="form-control mb-2 pfaq-q" value="<?php echo htmlspecialchars($faq_item['q']); ?>" style="font-weight: 600;">
                  <label class="form-label fw-bold">Answer</label>
                  <textarea class="form-control pfaq-a" rows="4"><?php echo htmlspecialchars($faq_item['a']); ?></textarea>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 7: 50,000+ AGRA FAMILY KITCHENS (REVIEWS & TESTIMONIALS)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-reviews">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-chef"><i class="ri-chat-heart-line"></i> Section 7: 50,000+ Agra Family Kitchens (Reviews)</span>
              <h4 class="dt-admin-card-title mt-2">Trusted by Agra's Homemakers & Customer Testimonials</h4>
              <p class="text-muted small mb-0">Authentic quotes from Agra households praising roti tenderness, aroma, and commercial consistency.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: #059669; color: #FFF; border-color: #059669;" onclick="saveProductReviewsGlobal()">
              <i class="ri-save-3-line"></i> 💾 Save 50,000+ Agra Reviews
            </button>
          </div>

          <!-- Section Headings -->
          <div class="dt-direct-card p-3 mb-4" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label fw-bold">Section Eyebrow *</label>
                <input type="text" class="form-control" id="rev_eyebrow" value="<?php echo htmlspecialchars($reviews_eyebrow); ?>" placeholder="50,000+ Agra Family Kitchens">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Main Title (English) *</label>
                <input type="text" class="form-control" id="rev_title" value="<?php echo htmlspecialchars($reviews_title); ?>" placeholder="TRUSTED BY AGRA'S HOMEMAKERS" style="font-family: var(--font-display); font-weight: 700;">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Hindi Tagline</label>
                <input type="text" class="form-control" id="rev_hindi_tagline" value="<?php echo htmlspecialchars($reviews_hindi); ?>" placeholder='"हर थाली में शुद्धता, हर बाइट में नरमी"' style="font-family: var(--font-hindi); color: var(--dt-red);">
              </div>
            </div>
          </div>

          <div class="row g-3">
            <?php foreach ($reviews as $r_idx => $rev_item): ?>
              <div class="col-md-4">
                <div class="dt-review-admin-card">
                  <div class="dt-review-quote-mark">“</div>
                  <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;">Review #<?php echo ($r_idx + 1); ?></span>
                    <span class="text-warning small">★★★★★</span>
                  </div>
                  <label class="form-label fw-bold small">Customer / Chef Name</label>
                  <input type="text" class="form-control form-control-sm mb-2" id="rev_name_<?php echo $r_idx; ?>" value="<?php echo htmlspecialchars($rev_item['name']); ?>" style="font-weight: 700;">
                  
                  <label class="form-label fw-bold small">Location Badge / Role</label>
                  <input type="text" class="form-control form-control-sm mb-2" id="rev_loc_<?php echo $r_idx; ?>" value="<?php echo htmlspecialchars($rev_item['location']); ?>" placeholder="Verified Buyer · Kamla Nagar">

                  <label class="form-label fw-bold small">Review Quote</label>
                  <textarea class="form-control form-control-sm" id="rev_text_<?php echo $r_idx; ?>" rows="3"><?php echo htmlspecialchars($rev_item['review']); ?></textarea>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 8: COMPLETE YOUR KITCHEN PANTRY (COMMONLY ORDERED TOGETHER)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-pantry">
        <div class="dt-cms-section-box mb-4">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-brand"><i class="ri-shopping-basket-2-line"></i> Section 8: Complete Your Kitchen Pantry (Related Staples)</span>
              <h4 class="dt-admin-card-title mt-2">"Commonly Ordered Together" Dynamic Products Section</h4>
              <p class="text-muted small mb-0">Cross-sells other Agra stone chakki flours, unpolished pulses, and wholesome staples.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductPantryGlobal()">
              <i class="ri-save-3-line"></i> 💾 Save Kitchen Pantry Settings
            </button>
          </div>

          <!-- Section Headings -->
          <div class="dt-direct-card p-4 mb-4" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
            <div class="row g-3">
              <div class="col-md-3">
                <label class="form-label fw-bold">Section Eyebrow *</label>
                <input type="text" class="form-control" id="pantry_eyebrow" value="<?php echo htmlspecialchars($pantry['eyebrow'] ?? 'Complete Your Kitchen Pantry'); ?>" placeholder="Complete Your Kitchen Pantry">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-bold">Main Title (English) *</label>
                <input type="text" class="form-control" id="pantry_title" value="<?php echo htmlspecialchars($pantry['title'] ?? 'COMMONLY ORDERED TOGETHER'); ?>" placeholder="COMMONLY ORDERED TOGETHER" style="font-family: var(--font-display); font-weight: 700;">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-bold">Catalog Button Text</label>
                <input type="text" class="form-control" id="pantry_button_text" value="<?php echo htmlspecialchars($pantry['button_text'] ?? 'Explore All 16 Staples'); ?>" placeholder="Explore All 16 Staples">
              </div>
              <div class="col-md-3">
                <label class="form-label fw-bold">Catalog Button Link</label>
                <input type="text" class="form-control" id="pantry_button_link" value="<?php echo htmlspecialchars($pantry['button_link'] ?? 'products.php'); ?>" placeholder="products.php">
              </div>
            </div>
          </div>

          <!-- Live Dynamic Preview of Products -->
          <div class="p-3 rounded-3" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border) !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="small fw-bold text-dark"><i class="ti ti-eye text-danger me-1"></i> Live Active Catalog Preview (Dynamic from MySQL Products table):</span>
              <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;"><?php echo count($all_products); ?> Active Staples</span>
            </div>
            <div class="row g-3">
              <?php foreach (array_slice($all_products, 0, 3) as $p_demo): ?>
                <div class="col-md-4">
                  <div class="p-3 rounded-3 h-100" style="background: #FAF8F5; border: 1px solid var(--dt-gold-border) !important;">
                    <div class="d-flex align-items-center gap-2 mb-2">
                      <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700; font-size: 0.7rem;"><?php echo htmlspecialchars($p_demo['category']); ?></span>
                      <?php if (!empty($p_demo['is_premium'])): ?>
                        <span class="badge text-dark ms-auto" style="background: #FEF3C7; font-size: 0.7rem;">⭐ Premium</span>
                      <?php endif; ?>
                    </div>
                    <strong class="d-block text-dark small"><?php echo htmlspecialchars($p_demo['title']); ?></strong>
                    <span class="d-block text-danger small" style="font-size: 0.75rem; font-family: var(--font-hindi);"><?php echo htmlspecialchars($p_demo['hindi_title']); ?></span>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

        </div>
      </div>

    </main>

  <!-- Floating Toast Notification -->
  <div class="dt-cms-toast" id="cmsToast">
    <i class="ri-checkbox-circle-fill text-success fs-5"></i>
    <div>
      <div class="fw-bold" id="toastTitle">Changes Saved!</div>
      <div class="small text-white-50" id="toastMsg">Product synchronized to MySQL database.</div>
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

    // Gallery Slot Upload Handlers
    function handleGallerySlotUpload(input, productId, slotIdx) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const slotBox = input.closest('.dt-gallery-slot');
      const spinner = slotBox.querySelector('.dt-upload-spinner');
      const previewWrap = slotBox.querySelector('.dt-upload-preview-wrap');
      const hiddenVal = slotBox.querySelector('.gallery-img-val');

      spinner.style.display = 'flex';
      const formData = new FormData();
      formData.append('image', file);
      formData.append('folder', 'products');
      formData.append('prefix', 'gallery_<?php echo htmlspecialchars($current_product['slug'] ?? 'pack'); ?>_' + (slotIdx + 1));

      fetch('api/upload.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        spinner.style.display = 'none';
        const imgUrl = data.file_url || data.url || data.image_url;
        if (data.success && imgUrl) {
          const previewSrc = (imgUrl.startsWith('http') || imgUrl.startsWith('../') || imgUrl.startsWith('data:')) ? imgUrl : ('../' + imgUrl.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img gallery-slot-img" alt="Gallery Photo" style="width: 100%; height: 100%; object-fit: cover; border-radius: 8px;">`;
          if (hiddenVal) hiddenVal.value = imgUrl;

          let delBtn = slotBox.querySelector('.btn-danger');
          if (!delBtn) {
            delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'btn btn-sm btn-danger position-absolute top-0 end-0 p-0 d-flex align-items-center justify-content-center';
            delBtn.style.cssText = 'width: 20px; height: 20px; border-radius: 50%; font-size: 11px; margin: 3px; z-index: 5;';
            delBtn.innerHTML = '<i class="ri-close-line"></i>';
            delBtn.onclick = function(e) { e.stopPropagation(); clearGallerySlot(this, slotIdx); };
            slotBox.appendChild(delBtn);
          }
          showToast('Gallery Image Uploaded', `Gallery angle ${slotIdx + 1} updated! Click Save to apply.`);
        } else {
          alert('Upload failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        spinner.style.display = 'none';
        console.error(err);
        alert('Network error during gallery image upload.');
      });
    }

    function clearGallerySlot(btn, slotIdx) {
      const slotBox = btn.closest('.dt-gallery-slot');
      const previewWrap = slotBox.querySelector('.dt-upload-preview-wrap');
      const hiddenVal = slotBox.querySelector('.gallery-img-val');
      const fileInput = slotBox.querySelector('.dt-file-input');

      if (hiddenVal) hiddenVal.value = '';
      if (fileInput) fileInput.value = '';
      previewWrap.innerHTML = `
        <div class="dt-upload-placeholder p-1">
          <i class="ri-image-add-line text-danger" style="font-size: 1.25rem;"></i>
          <div style="font-size: 0.65rem; font-weight: 600;" class="text-muted mt-1">+ Angle ${slotIdx + 1}</div>
        </div>
      `;
      btn.remove();
      showToast('Photo Removed', `Gallery slot ${slotIdx + 1} cleared. Click Save to apply.`);
    }

    // Direct Image Upload Trigger
    function triggerFileInputDirect(dropzoneEl) {
      const input = dropzoneEl.querySelector('.dt-file-input');
      if (input) input.click();
    }

    function clearDirectProductImage(btn, productId) {
      const box = btn.closest('.dt-upload-box');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');
      previewWrap.innerHTML = `
        <div class="dt-upload-placeholder">
          <i class="ti ti-wheat text-danger" style="font-size: 2.5rem;"></i>
          <span>Click or Drag & Drop Pack Photo</span>
          <small class="text-muted">Square JPG/PNG (800×800)</small>
        </div>
      `;
      const urlInput = document.getElementById(`showcaseImgUrl_${productId}`);
      if (urlInput) urlInput.value = '';
      showToast('Image Removed', 'Packaging photo cleared. Click Save to finalize.');
    }

    function handleProductDirectUpload(input, productId) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const box = input.closest('.dt-upload-box');
      const spinner = box.querySelector('.dt-upload-spinner');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');

      spinner.style.display = 'flex';

      const formData = new FormData();
      formData.append('image', file);
      formData.append('folder', 'products');
      formData.append('prefix', 'product_<?php echo htmlspecialchars($current_product['slug'] ?? 'pack'); ?>');

      fetch('api/upload.php', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        spinner.style.display = 'none';
        const imgUrl = data.file_url || data.url || data.image_url;
        if (data.success && imgUrl) {
          const previewSrc = (imgUrl.startsWith('http') || imgUrl.startsWith('../') || imgUrl.startsWith('data:')) ? imgUrl : ('../' + imgUrl.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img prod-img-preview" alt="Pack Preview" style="width: 100%; height: 100%; object-fit: cover; border-radius: 10px;">`;
          const urlInput = document.getElementById(`showcaseImgUrl_${productId}`);
          if (urlInput) urlInput.value = imgUrl;
          showToast('Image Uploaded', 'Packaging pack image uploaded successfully!');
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

    // Save Section 1: Product Showcase
    function saveProductShowcase(productId) {
      const form = document.getElementById(`form-showcase-${productId}`);
      if (!form) return;

      const formData = new FormData(form);
      const imgInput = document.getElementById(`showcaseImgUrl_${productId}`);
      const isPrem = document.getElementById(`is_premium_check_${productId}`).checked ? 1 : 0;

      // Gather gallery images
      const galleryInps = form.querySelectorAll('.gallery-img-val');
      const galleryArr = [];
      galleryInps.forEach(gInp => {
        if (gInp.value && gInp.value.trim()) {
          galleryArr.push(gInp.value.trim());
        }
      });

      const payload = {
        action: 'save_product',
        id: productId,
        title: formData.get('title') ? formData.get('title').trim() : '',
        hindi_title: formData.get('hindi_title') ? formData.get('hindi_title').trim() : '',
        category: formData.get('category'),
        is_premium: isPrem,
        badge: formData.get('badge') ? formData.get('badge').trim() : '',
        icon: formData.get('icon') ? formData.get('icon').trim() : 'ti ti-wheat',
        slug: formData.get('slug') ? formData.get('slug').trim() : '',
        status: formData.get('status') || 'in_stock',
        sort_order: parseInt(formData.get('sort_order')) || 1,
        tagline: formData.get('tagline') ? formData.get('tagline').trim() : '',
        description: formData.get('description') ? formData.get('description').trim() : '',
        image_url: imgInput ? imgInput.value.trim() : '',
        gallery: galleryArr,
        sizes: formData.get('sizes') ? formData.get('sizes').trim() : '',
        prices: formData.get('prices') ? formData.get('prices').trim() : '',
        benefits: formData.get('benefits') ? formData.get('benefits').trim() : ''
      };

      if (!payload.title) {
        alert('Please enter a product title.');
        return;
      }

      fetch('api/manage-products.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        } else {
          alert('Save failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Network error while saving showcase.');
      });
    }

    // Save Section 4: Product Wisdom Specs
    function saveProductWisdom(productId) {
      const form = document.getElementById(`form-wisdom-${productId}`);
      if (!form) return;

      const formData = new FormData(form);

      const millingPayload = {
        eyebrow: formData.get('milling_eyebrow') ? formData.get('milling_eyebrow').trim() : 'Cold Stone Chakki Craft',
        title: formData.get('milling_title') ? formData.get('milling_title').trim() : 'The Traditional Cold Milling Difference',
        story: formData.get('milling_story') ? formData.get('milling_story').trim() : '',
        card1_title: formData.get('milling_card1_title') ? formData.get('milling_card1_title').trim() : 'Low RPM Cold Milling (<42°C)',
        card1_desc: formData.get('milling_card1_desc') ? formData.get('milling_card1_desc').trim() : '',
        card2_title: formData.get('milling_card2_title') ? formData.get('milling_card2_title').trim() : '100% Fiber & Grain Nutrients Intact',
        card2_desc: formData.get('milling_card2_desc') ? formData.get('milling_card2_desc').trim() : ''
      };

      const chefPayload = {
        eyebrow: formData.get('usage_eyebrow') ? formData.get('usage_eyebrow').trim() : 'Culinary Applications',
        title: formData.get('usage_title') ? formData.get('usage_title').trim() : 'Culinary Uses & Master Chef Tips',
        tip_title: formData.get('chef_tip_title') ? formData.get('chef_tip_title').trim() : 'Master Chef Secret Tip:',
        text: formData.get('chef_tip_text') ? formData.get('chef_tip_text').trim() : ''
      };

      const storagePointsRaw = formData.get('storage_points') ? formData.get('storage_points').trim().split('\n').map(l => l.trim()).filter(l => l.length > 0) : [];
      const storagePayload = {
        eyebrow: formData.get('storage_eyebrow') ? formData.get('storage_eyebrow').trim() : 'Freshness Preservation',
        title: formData.get('storage_title') ? formData.get('storage_title').trim() : 'Storage & Shelf Life Guidance',
        story: formData.get('storage_story') ? formData.get('storage_story').trim() : '',
        points: storagePointsRaw
      };

      // Nutrition Payload with structured eyebrow/title/subtitle + parsed items (Supports Markdown tables)
      const nutRaw = formData.get('nutrition') ? formData.get('nutrition').trim() : '';
      const parsedNutItems = {};
      nutRaw.split('\n').forEach(line => {
        line = line.trim();
        if (!line) return;

        // Skip markdown separator lines like | --- | --- | or |:---|---:|
        if (/^\|?\s*[-:]+\s*\|/.test(line) || /^[-:\s|]+$/.test(line)) {
          return;
        }

        let cleanLine = line;
        // If markdown style with leading/trailing pipes: | Component | Value |
        if (cleanLine.startsWith('|')) cleanLine = cleanLine.substring(1);
        if (cleanLine.endsWith('|')) cleanLine = cleanLine.substring(0, cleanLine.length - 1);

        let parts = cleanLine.split('|');
        if (parts.length < 2) {
          parts = cleanLine.split(':');
        }
        if (parts.length < 2) {
          parts = cleanLine.split('\t');
        }

        if (parts.length >= 2) {
          let k = parts[0].replace(/\*\*/g, '').replace(/\*/g, '').trim();
          let v = parts.slice(1).join(':').replace(/\*\*/g, '').replace(/\*/g, '').trim();

          const kLower = k.toLowerCase();
          // Skip header lines like "Nutrient Component" | "Value Per 100g"
          if (kLower.includes('nutrient') || kLower.includes('component')) {
            return;
          }

          if (k && v) parsedNutItems[k] = v;
        }
      });

      const nutritionPayload = {
        eyebrow: formData.get('nut_eyebrow') ? formData.get('nut_eyebrow').trim() : 'Lab Tested Nutritional Profile',
        cert_badge: '100% Pure Tested',
        title: formData.get('nut_title') ? formData.get('nut_title').trim() : 'Nutritional Values (Approx. Per 100g)',
        subtitle: formData.get('nut_subtitle') ? formData.get('nut_subtitle').trim() : 'Lab-tested values based on typical analytical results of pure unadulterated batch samples from Double Trishul slow stone chakkis.',
        items: Object.keys(parsedNutItems).length > 0 ? parsedNutItems : nutRaw
      };

      const payload = {
        action: 'save_product_wisdom',
        id: productId,
        milling_secret: millingPayload,
        nutrition: nutritionPayload,
        usage_text: formData.get('usage_text') ? formData.get('usage_text').trim() : '',
        chef_tip: chefPayload,
        storage_text: storagePayload
      };

      fetch('api/manage-products.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          window.location.reload();
        } else {
          alert('Save failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Network error while saving wisdom specs.');
      });
    }

    // Save Section 2: Milling Journey
    const currentActiveProductId = <?php echo intval($active_id); ?>;
    async function saveMillingJourneyGlobal() {

      const data = {
        eyebrow: document.getElementById('mj_eyebrow').value.trim(),
        title: document.getElementById('mj_title').value.trim(),
        hindi_tagline: document.getElementById('mj_hindi_tagline').value.trim(),
        step1_title: document.getElementById('mj_step1_title').value.trim(),
        step1_hindi: document.getElementById('mj_step1_hindi').value.trim(),
        step1_desc: document.getElementById('mj_step1_desc').value.trim(),
        step2_title: document.getElementById('mj_step2_title').value.trim(),
        step2_hindi: document.getElementById('mj_step2_hindi').value.trim(),
        step2_desc: document.getElementById('mj_step2_desc').value.trim(),
        step3_title: document.getElementById('mj_step3_title').value.trim(),
        step3_hindi: document.getElementById('mj_step3_hindi').value.trim(),
        step3_desc: document.getElementById('mj_step3_desc').value.trim(),
        step4_title: document.getElementById('mj_step4_title').value.trim(),
        step4_hindi: document.getElementById('mj_step4_hindi').value.trim(),
        step4_desc: document.getElementById('mj_step4_desc').value.trim()
      };

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: 'product_sec_milling_journey_' + currentActiveProductId,
            value: data,
            description: 'Product Detail 4-Stage Milling Journey'
          })
        });
        const resp = await res.json();
        if (resp.success) {
          showToast('Saved!', '4-Stage Milling Journey updated across product detail pages.');
        } else {
          alert('Save failed: ' + resp.message);
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving milling journey.');
      }
    }

    // ----------------------------------------------------
    // SECTION 3: COMPARISON TABLE BULK PARSER & ROW BUILDER (Supports Markdown Tables)
    // ----------------------------------------------------
    function parseBulkComparisonText(notify = false) {
      const text = document.getElementById('cmp_bulk_text').value.trim();
      const rawLines = text.split('\n').map(l => l.trim()).filter(l => l.length > 0);
      const tbody = document.getElementById('cmpTableRowsBody');
      tbody.innerHTML = '';

      let validRows = 0;

      rawLines.forEach(line => {
        // Skip markdown separator lines like | --- | --- | --- | or |:---|:---|
        if (/^\|?\s*[-:]+\s*\|/.test(line) || /^[-:\s|]+$/.test(line)) {
          return;
        }

        // Clean leading & trailing pipes if markdown style: | col1 | col2 | col3 |
        let cleanLine = line;
        if (cleanLine.startsWith('|')) cleanLine = cleanLine.substring(1);
        if (cleanLine.endsWith('|')) cleanLine = cleanLine.substring(0, cleanLine.length - 1);

        let parts = cleanLine.split('|').map(p => p.trim());
        if (parts.length < 2) {
          parts = cleanLine.split('\t').map(p => p.trim());
        }

        let param = (parts[0] || '').replace(/\*\*/g, '').replace(/\*/g, '').trim();
        let dt = (parts[1] || '').replace(/\*\*/g, '').replace(/\*/g, '').trim();
        let ind = (parts[2] || '').replace(/\*\*/g, '').replace(/\*/g, '').trim();

        // Skip header lines like "Purity Parameter" | "Double Trishul" | "Processed Cereals"
        const pLower = param.toLowerCase();
        const dtLower = dt.toLowerCase();
        if ((pLower.includes('parameter') || pLower.includes('purity')) && 
            (dtLower.includes('double trishul') || dtLower.includes('trishul') || dtLower.includes('our'))) {
          return;
        }

        if (!param && !dt && !ind) return;

        validRows++;
        appendComparisonRowToDOM(param, dt, ind, validRows);
      });

      updateComparisonRowNumbers();
      if (notify && typeof showToast === 'function') {
        showToast('Table Formatted!', `${validRows} rows parsed from Markdown table.`);
      }
    }

    let bulkSyncTimeout = null;
    function autoSyncFromBulkText() {
      clearTimeout(bulkSyncTimeout);
      bulkSyncTimeout = setTimeout(() => {
        parseBulkComparisonText(false);
      }, 500);
    }

    function syncTableToBulkText() {
      const rows = document.querySelectorAll('#cmpTableRowsBody .cmp-table-row');
      const lines = [];
      rows.forEach(r => {
        const param = r.querySelector('.cmp-input-param').value.trim();
        const dt = r.querySelector('.cmp-input-dt').value.trim();
        const ind = r.querySelector('.cmp-input-ind').value.trim();
        if (param || dt || ind) {
          lines.push(`${param} | ${dt} | ${ind}`);
        }
      });
      document.getElementById('cmp_bulk_text').value = lines.join('\n');
      updateComparisonRowNumbers();
    }

    function appendComparisonRowToDOM(param = '', dt = '', ind = '', num = 1) {
      const tbody = document.getElementById('cmpTableRowsBody');
      const tr = document.createElement('tr');
      tr.className = 'cmp-table-row';
      tr.innerHTML = `
        <td class="fw-bold text-center row-num" style="color: var(--dt-gold); font-family: var(--font-num);">${num}</td>
        <td><input type="text" class="form-control form-control-sm cmp-input-param" value="${escapeHtml(param)}" placeholder="Parameter" oninput="syncTableToBulkText()" style="font-weight: 600;"></td>
        <td><input type="text" class="form-control form-control-sm cmp-input-dt" value="${escapeHtml(dt)}" placeholder="Double Trishul Value" oninput="syncTableToBulkText()" style="border-color: rgba(184, 29, 36, 0.35); color: #1A1715; font-weight: 600;"></td>
        <td><input type="text" class="form-control form-control-sm cmp-input-ind" value="${escapeHtml(ind)}" placeholder="Industrial Value" oninput="syncTableToBulkText()" style="color: #666;"></td>
        <td class="text-center">
          <button type="button" class="btn btn-sm btn-outline-danger p-1" title="Delete Row" onclick="deleteComparisonRow(this)">
            <i class="ri-delete-bin-line"></i>
          </button>
        </td>
      `;
      tbody.appendChild(tr);
    }

    function addComparisonRow(param = '', dt = '', ind = '') {
      const rows = document.querySelectorAll('#cmpTableRowsBody .cmp-table-row');
      appendComparisonRowToDOM(param, dt, ind, rows.length + 1);
      syncTableToBulkText();
    }

    function deleteComparisonRow(btn) {
      const row = btn.closest('.cmp-table-row');
      if (row) {
        row.remove();
        updateComparisonRowNumbers();
        syncTableToBulkText();
      }
    }

    function updateComparisonRowNumbers() {
      const rows = document.querySelectorAll('#cmpTableRowsBody .cmp-table-row');
      rows.forEach((r, idx) => {
        const numEl = r.querySelector('.row-num');
        if (numEl) numEl.textContent = (idx + 1);
      });
      const countEl = document.getElementById('cmpRowCountInfo');
      if (countEl) countEl.textContent = `Total ${rows.length} comparison rows`;
    }

    function escapeHtml(str) {
      return (str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    // Save Section 3: Comparison
    async function saveComparisonGlobal() {
      const badges = [];
      for (let i = 0; i < 4; i++) {
        badges.push({
          icon: document.getElementById(`cmp_badge_icon_${i}`).value.trim(),
          value: document.getElementById(`cmp_badge_value_${i}`).value.trim(),
          label: document.getElementById(`cmp_badge_label_${i}`).value.trim(),
          sublabel: document.getElementById(`cmp_badge_sublabel_${i}`).value.trim()
        });
      }

      const rows = [];
      const trs = document.querySelectorAll('#cmpTableRowsBody .cmp-table-row');
      trs.forEach(r => {
        const param = r.querySelector('.cmp-input-param').value.trim();
        const dt = r.querySelector('.cmp-input-dt').value.trim();
        const industrial = r.querySelector('.cmp-input-ind').value.trim();
        if (param || dt || industrial) {
          rows.push({ param, dt, industrial });
        }
      });

      const payload = {
        eyebrow: document.getElementById('cmp_eyebrow').value.trim(),
        title: document.getElementById('cmp_title').value.trim(),
        hindi_tagline: document.getElementById('cmp_hindi_tagline').value.trim(),
        badges: badges,
        rows: rows
      };

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: 'product_sec_comparison_' + currentActiveProductId,
            value: payload,
            description: 'Product Detail Purity Badges & Comparison Table'
          })
        });
        const resp = await res.json();
        if (resp.success) {
          window.location.reload();
        } else {
          alert('Save failed: ' + resp.message);
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving comparison section.');
      }
    }

    function addProductFaqCard() {
      const container = document.getElementById('productFaqsContainer');
      const count = container.querySelectorAll('.product-faq-item').length + 1;
      const col = document.createElement('div');
      col.className = 'col-md-6 product-faq-item';
      col.innerHTML = `
        <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
          <div class="d-flex justify-content-between align-items-center mb-2 gap-2 flex-wrap">
            <span class="badge" style="background: var(--dt-red); color: #FFF;">FAQ #<span class="pfaq-num">${count}</span></span>
            <div class="d-flex align-items-center gap-2">
              <select class="form-select form-select-sm w-auto pfaq-cat">
                <option value="">Auto / Uncategorized</option>
                <option value="Product Quality">Product Quality</option>
                <option value="Orders &amp; Delivery">Orders &amp; Delivery</option>
                <option value="Wholesale &amp; Distribution">Wholesale &amp; Distribution</option>
                <option value="Packaging &amp; Availability">Packaging &amp; Availability</option>
                <option value="General Questions">General Questions</option>
              </select>
              <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeProductFaqCard(this)">
                <i class="ri-delete-bin-line"></i>
              </button>
            </div>
          </div>
          <label class="form-label fw-bold">Question</label>
          <input type="text" class="form-control mb-2 pfaq-q" value="" placeholder="Enter a product question..." style="font-weight: 600;">
          <label class="form-label fw-bold">Answer</label>
          <textarea class="form-control pfaq-a" rows="4" placeholder="Enter an accurate product answer..."></textarea>
        </div>
      `;
      container.appendChild(col);
      col.scrollIntoView({ behavior: 'smooth', block: 'center' });
      const qIn = col.querySelector('.pfaq-q');
      if (qIn) qIn.focus();
      showToast('FAQ Added', 'Fill question & answer, then click Save Product FAQs.');
    }

    function removeProductFaqCard(btn) {
      const card = btn.closest('.product-faq-item');
      if (card) card.remove();
      document.querySelectorAll('.product-faq-item').forEach((c, idx) => {
        const num = c.querySelector('.pfaq-num');
        if (num) num.textContent = idx + 1;
      });
    }

    // Save Section 6: FAQs (Per-Product Sync)
    async function saveProductFaqsGlobal() {
      const faqsData = [];
      document.querySelectorAll('.product-faq-item').forEach(card => {
        const qEl = card.querySelector('.pfaq-q');
        const aEl = card.querySelector('.pfaq-a');
        const cEl = card.querySelector('.pfaq-cat');
        if (!qEl || !aEl) return;
        const q = qEl.value.trim();
        const a = aEl.value.trim();
        const cat = cEl ? cEl.value.trim() : '';
        if (q && a) {
          const item = { q, a };
          if (cat) item.category = cat;
          faqsData.push(item);
        }
      });

      const payload = {
        eyebrow: document.getElementById('faq_eyebrow').value.trim(),
        title: document.getElementById('faq_title').value.trim(),
        hindi_tagline: document.getElementById('faq_hindi_tagline').value.trim(),
        desc: document.getElementById('faq_desc').value.trim(),
        items: faqsData
      };

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: 'product_sec_faqs_' + currentActiveProductId,
            value: payload,
            description: 'Product Detail FAQs (Product #' + currentActiveProductId + ')'
          })
        });
        const resp = await res.json();
        if (resp.success) {
          showToast('Saved!', 'Product FAQs synchronized to MySQL database.');
        } else {
          alert('Save failed: ' + resp.message);
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving FAQs.');
      }
    }

    // Save Section 7: Reviews
    async function saveProductReviewsGlobal() {
      const reviewsData = [
        { name: document.getElementById('rev_name_0').value.trim(), location: document.getElementById('rev_loc_0').value.trim(), stars: 5, review: document.getElementById('rev_text_0').value.trim() },
        { name: document.getElementById('rev_name_1').value.trim(), location: document.getElementById('rev_loc_1').value.trim(), stars: 5, review: document.getElementById('rev_text_1').value.trim() },
        { name: document.getElementById('rev_name_2').value.trim(), location: document.getElementById('rev_loc_2').value.trim(), stars: 5, review: document.getElementById('rev_text_2').value.trim() }
      ];

      const payload = {
        eyebrow: document.getElementById('rev_eyebrow').value.trim(),
        title: document.getElementById('rev_title').value.trim(),
        hindi_tagline: document.getElementById('rev_hindi_tagline').value.trim(),
        items: reviewsData
      };

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: 'product_sec_reviews',
            value: payload,
            description: 'Product Detail Reviews (50,000+ Agra Family Kitchens)'
          })
        });
        const resp = await res.json();
        if (resp.success) {
          showToast('Saved!', '50,000+ Agra Family Reviews synchronized to MySQL database.');
        } else {
          alert('Save failed: ' + resp.message);
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving reviews.');
      }
    }

    // Save Section 8: Kitchen Pantry
    async function saveProductPantryGlobal() {
      const payload = {
        eyebrow: document.getElementById('pantry_eyebrow').value.trim(),
        title: document.getElementById('pantry_title').value.trim(),
        button_text: document.getElementById('pantry_button_text').value.trim(),
        button_link: document.getElementById('pantry_button_link').value.trim()
      };

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: 'product_sec_pantry',
            value: payload,
            description: 'Product Detail Kitchen Pantry Cross-sell'
          })
        });
        const resp = await res.json();
        if (resp.success) {
          showToast('Saved!', 'Kitchen Pantry settings synchronized to MySQL database.');
        } else {
          alert('Save failed: ' + resp.message);
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving pantry settings.');
      }
    }

    // Delete Product
    function deleteProduct(productId, productTitle) {
      if (!confirm(`Are you sure you want to delete "${productTitle}"? This will permanently remove it and its uploaded pack photo.`)) {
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
          setTimeout(() => {
            window.location.href = 'products-cms.php';
          }, 600);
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
