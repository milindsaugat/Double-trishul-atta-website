<?php
/**
 * Double Trishul Foods — Master Tab-Wise Operations & Section CMS Dashboard
 * Clean Luxury Theme with Modular Tab Editors for All Website Sections
 * Uses admin.css design system — NO public site CSS leakage
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Master Admin Suite & Section CMS";

// 1. Fetch Metrics & Counts
$total_products  = db_count('products');
$total_recipes   = db_count('recipes');
$total_inquiries = db_count('inquiries');
$new_inquiries   = db_count('inquiries', "status = 'new'");

// 2. Fetch Products
$products = db_fetch_all("SELECT * FROM `products` ORDER BY `sort_order` ASC, `id` ASC");
if (empty($products)) $products = [];

// 3. Fetch Recipes
$recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC");
if (empty($recipes)) $recipes = [];
$all_recipe_categories = get_master_recipe_categories();

// 4. Fetch Inquiries
$inquiries = db_fetch_all("SELECT * FROM `inquiries` ORDER BY `id` DESC LIMIT 20");
if (empty($inquiries)) $inquiries = [];

// 5. Fetch Custom Hero Slides
$hero_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'home_hero_slides'");
$hero_slides = !empty($hero_setting['setting_value']) ? json_decode($hero_setting['setting_value'], true) : null;
if (empty($hero_slides)) {
    $hero_slides = [
        [
            'eyebrow' => '100% Traditional Stone Chakki Ground',
            'tagline' => 'हर रोटी में शुद्धता और नरमी का अटूट विश्वास',
            'title_1' => 'PURE WHEAT,',
            'title_2' => 'PURE TRUST.',
            'desc' => 'Cold stone-ground from handpicked golden MP grains at slow RPM to preserve natural wheat germ, essential dietary fiber, and long-lasting softness.'
        ]
    ];
}

// 6. Fetch Active Administrator Account
$admin_user_id = $_SESSION['admin_id'] ?? 1;
$current_admin_user = db_fetch_one("SELECT * FROM `admin_users` WHERE `id` = :id", ['id' => $admin_user_id]);
if (!$current_admin_user && !empty($_SESSION['admin_username'])) {
    $current_admin_user = db_fetch_one("SELECT * FROM `admin_users` WHERE `username` = :u", ['u' => $_SESSION['admin_username']]);
}
if (!$current_admin_user) {
    $current_admin_user = db_fetch_one("SELECT * FROM `admin_users` ORDER BY `id` ASC LIMIT 1");
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <!-- ========================================================================
       MAIN TAB-WISE CONTENT AREA
       ======================================================================== -->
  <div class="dt-admin-main">
    
    <!-- Topbar Header -->
    <header class="dt-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="dt-icon-btn d-lg-none" id="sidebarToggle">
          <i class="ri-menu-2-line"></i>
        </button>
        <div>
          <h4 class="mb-0" style="font-family: var(--font-display); font-size: 1.1rem; font-weight: 700; color: #1A1715;" id="currentTabTitle">📊 Operations Dashboard & Section CMS</h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Double Trishul Agra Heritage Milling System</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <div class="dt-topbar-clock" id="adminClock">
          <i class="ri-time-line" style="color: var(--dt-red);"></i>
          <span>Loading Agra time...</span>
        </div>
        <a href="../index.php" target="_blank" class="dt-action-btn">
          <i class="ri-external-link-line"></i> Live Site
        </a>
        <a href="logout.php" class="dt-action-btn" style="border-color: rgba(239, 68, 68, 0.3); color: #EF4444;" title="Sign out of Admin Session">
          <i class="ri-logout-box-r-line"></i> Logout
        </a>
      </div>
    </header>

    <!-- Main Content Tab Container -->
    <main class="dt-admin-content">

      <!-- Toast Feedback -->
      <div class="alert alert-success alert-dismissible fade show d-none" id="tabAlert" role="alert" style="border-radius: var(--radius-card); border: 1.5px solid #86EFAC;">
        <i class="ri-checkbox-circle-fill me-2"></i> <span id="tabAlertText">Action completed successfully!</span>
        <button type="button" class="btn-close" onclick="hideTabAlert()"></button>
      </div>

      <!-- ====================================================================
           TAB 1: OVERVIEW & KPIS
           ==================================================================== -->
      <div class="dt-tab-pane active" id="tab-overview">
        
        <!-- Welcome Banner -->
        <div class="dt-admin-welcome-banner">
          <div class="row align-items-center g-3">
            <div class="col-lg-8">
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold); border-color: var(--dt-gold);">
                <i class="ri-shield-star-fill"></i> Double Trishul Master Operations
              </span>
              <h1 class="dt-welcome-title mt-2">Namaste, Operations Team! 👋</h1>
              <p class="dt-welcome-sub">Manage all website sections, product SKUs, recipes, and leads from this unified control suite.</p>
            </div>
            <div class="col-lg-4 text-lg-end">
              <div class="d-inline-flex gap-2">
                <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="switchTab('tab-products'); setTimeout(openAddProductModal, 300);">
                  <i class="ri-add-line"></i> + New Product
                </button>
                <button class="dt-action-btn" onclick="switchTab('tab-recipes'); setTimeout(openAddRecipeModal, 300);">
                  <i class="ri-restaurant-fill"></i> + New Recipe
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- 4 KPI Metric Cards -->
        <div class="row g-3 mb-4">
          <div class="col-md-3 col-6">
            <div class="dt-metric-card">
              <div class="dt-metric-header">
                <div class="dt-metric-icon-box"><i class="ti ti-wheat"></i></div>
                <span class="dt-metric-trend up"><i class="ri-arrow-up-s-fill"></i> 100%</span>
              </div>
              <div class="dt-metric-value"><?php echo $total_products; ?></div>
              <p class="dt-metric-title">Live Products</p>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="dt-metric-card">
              <div class="dt-metric-header">
                <div class="dt-metric-icon-box is-red"><i class="ri-restaurant-fill"></i></div>
              </div>
              <div class="dt-metric-value"><?php echo $total_recipes; ?></div>
              <p class="dt-metric-title">Live Recipes</p>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="dt-metric-card">
              <div class="dt-metric-header">
                <div class="dt-metric-icon-box is-blue"><i class="ri-mail-unread-line"></i></div>
                <?php if ($new_inquiries > 0): ?>
                  <span class="dt-metric-trend" style="background: #FEE2E2; color: #991B1B;"><?php echo $new_inquiries; ?> New</span>
                <?php endif; ?>
              </div>
              <div class="dt-metric-value"><?php echo $total_inquiries; ?></div>
              <p class="dt-metric-title">Customer Leads</p>
            </div>
          </div>
          <div class="col-md-3 col-6">
            <div class="dt-metric-card">
              <div class="dt-metric-header">
                <div class="dt-metric-icon-box is-green"><i class="ri-temp-cold-line"></i></div>
                <span class="dt-metric-trend up"><i class="ri-checkbox-circle-fill"></i> Optimal</span>
              </div>
              <div class="dt-metric-value">&lt; 42°C</div>
              <p class="dt-metric-title">Cold Milling Temp</p>
            </div>
          </div>
        </div>

        <!-- Recent Inquiries Quick Preview -->
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <h3 class="dt-admin-card-title"><i class="ri-mail-line" style="color: var(--dt-red);"></i> Recent Customer Inquiries</h3>
            <button class="dt-action-btn" onclick="switchTab('tab-inquiries')">View All Inquiries →</button>
          </div>
          <div class="dt-admin-card-body" style="padding: 0;">
            <div class="dt-table-responsive">
              <table class="dt-admin-table">
                <thead>
                  <tr>
                    <th>Customer Name</th>
                    <th>Phone Number</th>
                    <th>Type</th>
                    <th>Date</th>
                    <th style="text-align: right;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($inquiries)): ?>
                    <tr><td colspan="5" style="text-align: center; padding: 2rem; color: #7A7167;">No inquiries received yet.</td></tr>
                  <?php else: ?>
                    <?php foreach (array_slice($inquiries, 0, 5) as $inq): ?>
                    <tr>
                      <td>
                        <div class="dt-client-cell">
                          <div class="dt-client-avatar"><?php echo strtoupper(substr($inq['full_name'], 0, 1)); ?></div>
                          <div>
                            <div class="dt-client-name"><?php echo htmlspecialchars($inq['full_name']); ?></div>
                          </div>
                        </div>
                      </td>
                      <td><a href="tel:<?php echo htmlspecialchars($inq['phone']); ?>" style="color: var(--dt-red); font-weight: 700; text-decoration: none; font-size: 0.85rem;"><i class="ri-phone-fill"></i> <?php echo htmlspecialchars($inq['phone']); ?></a></td>
                      <td><span class="dt-badge is-progress"><?php echo htmlspecialchars($inq['inquiry_type']); ?></span></td>
                      <td style="color: #7A7167; font-size: 0.825rem;"><?php echo date('d M, Y', strtotime($inq['created_at'])); ?></td>
                      <td style="text-align: right;">
                        <a href="tel:<?php echo htmlspecialchars($inq['phone']); ?>" class="dt-action-btn" style="background: rgba(34,197,94,0.1); color: #15803D; border-color: rgba(34,197,94,0.3);"><i class="ri-phone-line"></i> Call</a>
                      </td>
                    </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

      </div>

      <!-- ====================================================================
           TAB 2: PRODUCTS CATALOG (CRUD)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-products">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-store-2-fill"></i> Products Catalog Manager</span>
              <h3 class="dt-admin-card-title mt-2">Manage Products (Create, Read, Update, Delete)</h3>
            </div>
            <div class="d-flex gap-2">
              <a href="products-cms.php" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red); text-decoration: none;">
                <i class="ri-external-link-line"></i> Open Full Products Studio →
              </a>
            </div>
          </div>
          <div class="dt-admin-card-body" style="padding: 0;">
            <div class="dt-table-responsive">
              <table class="dt-admin-table">
                <thead>
                  <tr>
                    <th>Product & Hindi Title</th>
                    <th>Category</th>
                    <th>MRP Price</th>
                    <th>Sizes</th>
                    <th>Status</th>
                    <th style="text-align: right;">CRUD Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($products)): ?>
                    <tr><td colspan="6" style="text-align: center; padding: 2rem; color: #7A7167;">No products added yet. Click "+ Add New Product" to begin.</td></tr>
                  <?php else: ?>
                    <?php foreach ($products as $p): ?>
                      <?php 
                        $sizesArr = !empty($p['sizes_json']) ? json_decode($p['sizes_json'], true) : [];
                        $sizesStr = is_array($sizesArr) ? implode(', ', $sizesArr) : $p['sizes_json'];
                        $pricesArr = !empty($p['prices_json']) ? json_decode($p['prices_json'], true) : [];
                        $priceStr = !empty($pricesArr['MRP']) ? $pricesArr['MRP'] : (!empty($pricesArr) ? reset($pricesArr) : '—');
                      ?>
                      <tr id="tab-product-row-<?php echo $p['id']; ?>">
                        <td>
                          <div class="dt-client-cell">
                            <div class="dt-metric-icon-box" style="width: 40px; height: 40px; border-radius: 10px; font-size: 1.1rem;">
                              <i class="<?php echo htmlspecialchars($p['icon'] ?: 'ti ti-wheat'); ?>"></i>
                            </div>
                            <div>
                              <div class="dt-client-name"><?php echo htmlspecialchars($p['title']); ?></div>
                              <div class="dt-client-sub" style="color: var(--dt-red);"><?php echo htmlspecialchars($p['hindi_title']); ?></div>
                            </div>
                          </div>
                        </td>
                        <td><span class="dt-badge is-sortex"><?php echo htmlspecialchars($p['category']); ?></span></td>
                        <td><strong style="color: #1A1715; font-family: var(--font-num);"><?php echo htmlspecialchars($priceStr); ?></strong></td>
                        <td style="color: #7A7167; font-size: 0.825rem;"><?php echo htmlspecialchars($sizesStr); ?></td>
                        <td><span class="dt-badge is-completed"><i class="ri-checkbox-circle-fill"></i> In Stock</span></td>
                        <td style="text-align: right;">
                          <a href="products-cms.php?edit=<?php echo $p['id']; ?>" class="dt-action-btn" style="text-decoration: none;">
                            <i class="ri-edit-line" style="color: var(--dt-gold);"></i> Edit in Studio
                          </a>
                          <button class="dt-action-btn" style="color: var(--dt-red); border-color: rgba(184,29,36,0.3);" onclick="deleteProduct(<?php echo $p['id']; ?>, '<?php echo addslashes($p['title']); ?>')">
                            <i class="ri-delete-bin-line"></i> Delete
                          </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 3: RECIPES MANAGER (Studio Link)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-recipes">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-restaurant-fill"></i> Heritage Kitchen Recipes</span>
              <h3 class="dt-admin-card-title mt-2">Manage Recipes (Create, Read, Update, Delete & Detail Pages)</h3>
            </div>
            <a href="recipes-cms.php" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red); text-decoration: none;">
              <i class="ri-external-link-line"></i> Open Full Recipes Studio →
            </a>
          </div>
          <div class="dt-admin-card-body">
            <div class="row g-4">
              <?php if (empty($recipes)): ?>
                <div class="col-12">
                  <div style="text-align: center; padding: 3rem; color: #7A7167;">
                    <i class="ri-restaurant-line" style="font-size: 3rem; color: var(--dt-gold); opacity: 0.5;"></i>
                    <p style="margin-top: 1rem;">No recipes added yet.</p>
                    <a href="recipes-cms.php" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; text-decoration: none;">+ Add Recipe in Studio</a>
                  </div>
                </div>
              <?php else: ?>
                <?php foreach ($recipes as $r): ?>
                  <div class="col-lg-4 col-md-6" id="tab-recipe-card-<?php echo $r['id']; ?>">
                    <div class="dt-admin-card" style="margin-bottom: 0; transition: transform 0.2s ease;">
                      <div style="height: 180px; overflow: hidden; position: relative;">
                        <img src="<?php echo htmlspecialchars(admin_img_src($r['image_url'])); ?>" alt="<?php echo htmlspecialchars($r['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <span class="dt-badge is-new" style="position: absolute; top: 12px; left: 12px; background: rgba(0,0,0,0.7); color: #FFF; border: none;"><?php echo htmlspecialchars($r['time_text']); ?></span>
                      </div>
                      <div class="dt-admin-card-body" style="padding: 1rem 1.25rem;">
                        <span class="dt-badge is-progress" style="margin-bottom: 0.5rem;"><?php echo htmlspecialchars($r['category']); ?></span>
                        <h5 style="font-family: var(--font-display); font-size: 1.05rem; font-weight: 700; color: #1A1715; margin: 0.25rem 0 0.15rem;"><?php echo htmlspecialchars($r['title']); ?></h5>
                        <div style="color: var(--dt-red); font-size: 0.8rem; font-weight: 600; margin-bottom: 0.5rem;"><?php echo htmlspecialchars($r['hindi_title']); ?></div>
                        <p style="color: #7A7167; font-size: 0.825rem; margin-bottom: 0.75rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($r['description']); ?></p>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px dashed var(--dt-gold-border); padding-top: 0.75rem;">
                          <span style="font-size: 0.8rem; color: #7A7167;"><i class="ri-restaurant-line" style="color: #16A34A;"></i> <?php echo htmlspecialchars($r['servings']); ?></span>
                          <div>
                            <a href="recipes-cms.php" class="dt-action-btn" style="padding: 0.25rem 0.65rem; text-decoration: none;"><i class="ri-edit-line" style="color: var(--dt-gold);"></i> Edit in Studio</a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                <?php endforeach; ?>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 4: HERO SLIDER EDITOR (CMS)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-hero">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-slideshow-3-line"></i> Hero Section Settings</span>
              <h3 class="dt-admin-card-title mt-2">Edit Home Page Hero Slider Content</h3>
            </div>
          </div>
          <div class="dt-admin-card-body">
            <form onsubmit="handleHeroSave(event)">
              <div class="row g-3">
                <div class="col-md-6">
                  <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Slide 1 Eyebrow Tag *</label>
                  <input type="text" class="form-control rounded-3" id="tabHeroEyebrow" value="<?php echo htmlspecialchars($hero_slides[0]['eyebrow']); ?>" required>
                </div>
                <div class="col-md-6">
                  <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Slide 1 Hindi Tagline (हिंदी) *</label>
                  <input type="text" class="form-control rounded-3" id="tabHeroTagline" value="<?php echo htmlspecialchars($hero_slides[0]['tagline']); ?>" required>
                </div>
                <div class="col-md-6">
                  <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Headline Part 1 *</label>
                  <input type="text" class="form-control rounded-3" id="tabHeroTitle1" value="<?php echo htmlspecialchars($hero_slides[0]['title_1']); ?>" required>
                </div>
                <div class="col-md-6">
                  <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Headline Part 2 (Red Accent) *</label>
                  <input type="text" class="form-control rounded-3" id="tabHeroTitle2" value="<?php echo htmlspecialchars($hero_slides[0]['title_2']); ?>" required>
                </div>
                <div class="col-12">
                  <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Description Paragraph *</label>
                  <textarea class="form-control rounded-3" id="tabHeroDesc" rows="3" required><?php echo htmlspecialchars($hero_slides[0]['desc']); ?></textarea>
                </div>
              </div>
              <div style="margin-top: 1.5rem;">
                <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red); padding: 0.5rem 1.25rem; font-size: 0.85rem;" id="saveHeroBtn">
                  <i class="ri-save-line"></i> Save Hero Slider Settings
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 5: HERITAGE & MILL STATS (CMS)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-heritage">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-government-line"></i> Heritage & Mill Operations</span>
              <h3 class="dt-admin-card-title mt-2">Agra Plants & Traditional Milling Parameters</h3>
            </div>
          </div>
          <div class="dt-admin-card-body">
            <div class="row g-3">
              <div class="col-md-6">
                <div style="padding: 1.25rem; background: var(--admin-bg); border-radius: 12px; border: 1px dashed var(--dt-gold-border);">
                  <strong style="color: #1A1715; display: block; margin-bottom: 0.25rem;">Agra Processing Units</strong>
                  <span style="color: #7A7167; font-size: 0.85rem;">Unit 1A: Rambagh, Agra | Unit 1B: Kuberpur, Agra</span>
                </div>
              </div>
              <div class="col-md-6">
                <div style="padding: 1.25rem; background: rgba(34,197,94,0.05); border-radius: 12px; border: 1px dashed rgba(34,197,94,0.3);">
                  <strong style="color: #15803D; display: block; margin-bottom: 0.25rem;">Cold Stone Milling Limit: &lt; 42°C</strong>
                  <span style="color: #7A7167; font-size: 0.85rem;">Protects wheat germ vitamins and natural grain sweetness</span>
                </div>
              </div>
              <div class="col-md-6">
                <div style="padding: 1.25rem; background: var(--dt-red-light); border-radius: 12px; border: 1px dashed rgba(184,29,36,0.2);">
                  <strong style="color: var(--dt-red); display: block; margin-bottom: 0.25rem;">Heritage Since: Agra Legacy Brand</strong>
                  <span style="color: #7A7167; font-size: 0.85rem;">Trusted by 50,000+ Agra families across generations</span>
                </div>
              </div>
              <div class="col-md-6">
                <div style="padding: 1.25rem; background: var(--dt-gold-light); border-radius: 12px; border: 1px dashed var(--dt-gold-border);">
                  <strong style="color: var(--dt-gold-dark); display: block; margin-bottom: 0.25rem;">FSSAI Certified Operations</strong>
                  <span style="color: #7A7167; font-size: 0.85rem;">Full compliance with ISO & FSSAI food safety standards</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 6: HOMEMAKER REVIEWS (CMS)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-testimonials">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-star-smile-line"></i> Customer Testimonials</span>
              <h3 class="dt-admin-card-title mt-2">Agra Homemaker Reviews (50,000+ Kitchens)</h3>
            </div>
          </div>
          <div class="dt-admin-card-body">
            <div class="row g-3">
              <div class="col-md-4">
                <div class="dt-admin-card" style="margin-bottom: 0;">
                  <div class="dt-admin-card-body">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                      <div class="dt-client-avatar">SA</div>
                      <div>
                        <div class="dt-client-name">Mrs. Sunita Agarwal</div>
                        <div class="dt-client-sub" style="color: var(--dt-red);">Kamla Nagar, Agra</div>
                      </div>
                    </div>
                    <div style="color: var(--dt-gold); margin-bottom: 0.5rem; font-size: 0.85rem;">★★★★★</div>
                    <p style="color: #7A7167; font-size: 0.85rem; margin: 0;">"Pichhle 5 saal se Double Trishul Chakki Atta use kar rahe hain. Rotiyan raat tak bilkul naram rehti hain."</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="dt-admin-card" style="margin-bottom: 0;">
                  <div class="dt-admin-card-body">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                      <div class="dt-client-avatar">RS</div>
                      <div>
                        <div class="dt-client-name">Mrs. Rekha Sharma</div>
                        <div class="dt-client-sub" style="color: var(--dt-red);">Dayalbagh, Agra</div>
                      </div>
                    </div>
                    <div style="color: var(--dt-gold); margin-bottom: 0.5rem; font-size: 0.85rem;">★★★★★</div>
                    <p style="color: #7A7167; font-size: 0.85rem; margin: 0;">"Double Trishul Chana Besan ki kadhi aur pakore lajawab bante hain. 100% shuddh aur swadisht."</p>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="dt-admin-card" style="margin-bottom: 0;">
                  <div class="dt-admin-card-body">
                    <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
                      <div class="dt-client-avatar">MG</div>
                      <div>
                        <div class="dt-client-name">Dr. Manish Goyal</div>
                        <div class="dt-client-sub" style="color: var(--dt-red);">Sanjay Place, Agra</div>
                      </div>
                    </div>
                    <div style="color: var(--dt-gold); margin-bottom: 0.5rem; font-size: 0.85rem;">★★★★★</div>
                    <p style="color: #7A7167; font-size: 0.85rem; margin: 0;">"Unpolished Chana Dal banate hi desi khushboo aati hai. Pure authentic taste."</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 7: FAQS MANAGER (CMS)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-faqs">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-questionnaire-line"></i> FAQ Manager</span>
              <h3 class="dt-admin-card-title mt-2">Frequently Asked Purity Questions</h3>
            </div>
          </div>
          <div class="dt-admin-card-body" style="padding: 0;">
            <div style="border-bottom: 1px solid rgba(200,157,66,0.15); padding: 1.25rem 1.5rem;">
              <strong style="color: #1A1715; display: block; margin-bottom: 0.35rem;">Q1: What makes Double Trishul Chakki Atta different?</strong>
              <p style="color: #7A7167; font-size: 0.85rem; margin: 0;">Slow cold stone grinding below 42°C preserves 100% wheat germ and wholesome bran with zero preservatives.</p>
            </div>
            <div style="border-bottom: 1px solid rgba(200,157,66,0.15); padding: 1.25rem 1.5rem;">
              <strong style="color: #1A1715; display: block; margin-bottom: 0.35rem;">Q2: Is home delivery available in Agra?</strong>
              <p style="color: #7A7167; font-size: 0.85rem; margin: 0;">Yes, direct home delivery and wholesale retail supply are available across Kamla Nagar, Dayalbagh, Sanjay Place, and Bodla.</p>
            </div>
            <div style="padding: 1.25rem 1.5rem;">
              <strong style="color: #1A1715; display: block; margin-bottom: 0.35rem;">Q3: Is Double Trishul Chana Besan 100% pure Bengal Gram?</strong>
              <p style="color: #7A7167; font-size: 0.85rem; margin: 0;">Guaranteed 100% pure de-husked Bengal Gram with zero pea flour mixing.</p>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 8: CUSTOMER INQUIRIES (CRM)
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-inquiries">
        <div class="dt-admin-card">
          <div class="dt-admin-card-header d-flex justify-content-between align-items-center">
            <div>
              <span class="dt-badge is-new"><i class="ri-customer-service-2-fill"></i> Lead CRM</span>
              <h3 class="dt-admin-card-title mt-2">Customer Leads & Direct Enquiries</h3>
            </div>
            <?php if (!empty($inquiries)): ?>
            <button class="dt-action-btn" style="background: rgba(220,38,38,0.1); color: #DC2626; border-color: rgba(220,38,38,0.3);" onclick="deleteAllInquiries(this)">
              <i class="ri-delete-bin-line"></i> Delete All
            </button>
            <?php endif; ?>
          </div>
          <div class="dt-admin-card-body" style="padding: 0;">
            <div class="dt-table-responsive">
              <table class="dt-admin-table">
                <thead>
                  <tr>
                    <th>Customer Name</th>
                    <th>Phone Number</th>
                    <th>Inquiry Type</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th style="text-align: right;">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if (empty($inquiries)): ?>
                    <tr><td colspan="6" style="text-align: center; padding: 2rem; color: #7A7167;">No inquiries received yet.</td></tr>
                  <?php else: ?>
                    <?php foreach ($inquiries as $inq): ?>
                      <tr>
                        <td>
                          <div class="dt-client-cell">
                            <div class="dt-client-avatar"><?php echo strtoupper(substr($inq['full_name'], 0, 1)); ?></div>
                            <div>
                              <div class="dt-client-name"><?php echo htmlspecialchars($inq['full_name']); ?></div>
                              <div class="dt-client-sub"><?php echo htmlspecialchars($inq['location'] ?? 'Agra, UP'); ?></div>
                            </div>
                          </div>
                        </td>
                        <td><a href="tel:<?php echo htmlspecialchars($inq['phone']); ?>" style="color: var(--dt-red); font-weight: 700; text-decoration: none; font-size: 0.85rem;"><i class="ri-phone-fill"></i> <?php echo htmlspecialchars($inq['phone']); ?></a></td>
                        <td><span class="dt-badge is-progress"><?php echo htmlspecialchars($inq['inquiry_type']); ?></span></td>
                        <td style="max-width: 220px;">
                          <span class="msg-short" style="color: #7A7167; font-size: 0.825rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;"><?php echo htmlspecialchars($inq['message']); ?></span>
                          <span class="msg-full d-none" style="color: #4A4641; font-size: 0.825rem; white-space: pre-wrap; display: block; margin-top: 5px; padding: 10px; background: #F8F9FA; border-radius: 6px; border-left: 2px solid var(--dt-gold);"><?php echo htmlspecialchars($inq['message']); ?></span>
                        </td>
                        <td style="color: #7A7167; font-size: 0.825rem;"><?php echo date('d M, Y', strtotime($inq['created_at'])); ?></td>
                        <td style="text-align: right; white-space: nowrap;">
                          <button type="button" class="dt-action-btn me-1" style="background: rgba(14, 165, 233, 0.1); color: #0284C7; border-color: rgba(14, 165, 233, 0.3); padding: 0.25rem 0.6rem;" onclick="toggleInquiryMsg(this)">
                            <i class="ri-eye-line"></i> View
                          </button>
                          <a href="tel:<?php echo htmlspecialchars($inq['phone']); ?>" class="dt-action-btn me-1" style="background: rgba(34,197,94,0.1); color: #15803D; border-color: rgba(34,197,94,0.3); padding: 0.25rem 0.6rem;">
                            <i class="ri-phone-line"></i> Call
                          </a>
                          <button type="button" class="dt-action-btn" style="background: rgba(220,38,38,0.1); color: #DC2626; border-color: rgba(220,38,38,0.3); padding: 0.25rem 0.6rem;" onclick="deleteInquiry(<?php echo $inq['id']; ?>, this)">
                            <i class="ri-delete-bin-line"></i>
                          </button>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 9: SITE & CONTACT SETTINGS
           ==================================================================== -->
      <div class="dt-tab-pane" id="tab-settings">

        <!-- CARD 1: Administrator Profile & Security Credentials -->
        <div class="dt-admin-card mb-4" style="border: 1px solid rgba(200, 157, 66, 0.25); box-shadow: 0 4px 20px rgba(0,0,0,0.04);">
          <div class="dt-admin-card-header" style="background: linear-gradient(135deg, #FAF7F2 0%, #FFFFFF 100%); border-bottom: 1px solid rgba(200, 157, 66, 0.2);">
            <div>
              <span class="dt-badge is-brand" style="background: rgba(184, 29, 36, 0.1); color: var(--dt-red); border-color: rgba(184, 29, 36, 0.3);">
                <i class="ri-shield-user-fill"></i> Security & Access Credentials
              </span>
              <h3 class="dt-admin-card-title mt-2">Admin Profile & Security Settings</h3>
              <p class="text-muted small mb-0">Update your sign-in username, official email address, and security password.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
              <span class="badge" style="background: rgba(200, 157, 66, 0.15); color: var(--dt-gold-dark); border: 1px solid var(--dt-gold); font-size: 0.75rem; padding: 0.4rem 0.75rem; font-weight: 700;">
                <i class="ri-shield-check-line me-1"></i> Role: <?php echo strtoupper(htmlspecialchars($current_admin_user['role'] ?? 'SUPERADMIN')); ?>
              </span>
            </div>
          </div>

          <div class="dt-admin-card-body p-4">
            <!-- Inline Alert for Profile Save -->
            <div class="alert d-none mb-3" id="profileAlert" role="alert" style="border-radius: 10px; font-size: 0.875rem;"></div>

            <form id="adminProfileForm" onsubmit="saveAdminProfile(event)" autocomplete="off">
              
              <!-- Section 1: Username & Email -->
              <div class="mb-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                  <i class="ri-user-settings-line text-danger fs-5"></i>
                  <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">1. Sign-In Username & Official Email</h6>
                </div>
                <div class="row g-3">
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-dark mb-1">Username *</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-user-3-line"></i></span>
                      <input type="text" class="form-control border-start-0" id="profUsername" name="username" value="<?php echo htmlspecialchars($current_admin_user['username'] ?? 'admin'); ?>" required placeholder="e.g. admin" autocomplete="off" style="font-weight: 600;">
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Unique identifier used to sign in to the operations suite.</small>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-dark mb-1">Official Email Address *</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-mail-line"></i></span>
                      <input type="email" class="form-control border-start-0" id="profEmail" name="email" value="<?php echo htmlspecialchars($current_admin_user['email'] ?? 'admin@doubletrishulatta.com'); ?>" required placeholder="e.g. admin@doubletrishulatta.com" autocomplete="off" style="font-weight: 600;">
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Used for system notifications and alternative sign-in.</small>
                  </div>

                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-dark mb-1">Display Name / Title</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-id-card-line"></i></span>
                      <input type="text" class="form-control border-start-0" id="profFullName" name="full_name" value="<?php echo htmlspecialchars($current_admin_user['full_name'] ?? 'Double Trishul Admin'); ?>" placeholder="e.g. Double Trishul Admin">
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Shown on greeting banners and system audit activity.</small>
                  </div>
                </div>
              </div>

              <hr style="border-top: 1px dashed rgba(200, 157, 66, 0.3); margin: 1.5rem 0;">

              <!-- Section 2: Password Change with Eye Toggle on Every Field -->
              <div class="mb-4">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                  <div class="d-flex align-items-center gap-2">
                    <i class="ri-lock-password-line text-danger fs-5"></i>
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">2. Change Security Password</h6>
                  </div>
                  <span class="badge bg-light text-muted border fw-normal" style="font-size: 0.72rem;">Leave fields blank to keep current password</span>
                </div>
                <p class="text-muted small mb-3">To update your password, enter your current password followed by your new password.</p>

                <div class="row g-3">
                  <!-- Current Password with Eye Button -->
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-dark mb-1">Current Password</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-key-line"></i></span>
                      <input type="password" class="form-control border-start-0 border-end-0" id="profCurrentPassword" name="current_password" placeholder="Enter current password" autocomplete="current-password">
                      <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('profCurrentPassword', this)" title="Show / Hide Password" style="border-color: #dee2e6;">
                        <i class="ri-eye-line"></i>
                      </button>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Required only if changing password.</small>
                  </div>

                  <!-- New Password with Eye Button -->
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-dark mb-1">New Password</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-lock-2-line"></i></span>
                      <input type="password" class="form-control border-start-0 border-end-0" id="profNewPassword" name="new_password" placeholder="Enter new password" autocomplete="new-password">
                      <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('profNewPassword', this)" title="Show / Hide Password" style="border-color: #dee2e6;">
                        <i class="ri-eye-line"></i>
                      </button>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Minimum 5 characters with letters & numbers.</small>
                  </div>

                  <!-- Confirm New Password with Eye Button -->
                  <div class="col-md-4">
                    <label class="form-label fw-bold small text-dark mb-1">Confirm New Password</label>
                    <div class="input-group">
                      <span class="input-group-text bg-light border-end-0 text-muted"><i class="ri-check-double-line"></i></span>
                      <input type="password" class="form-control border-start-0 border-end-0" id="profConfirmPassword" name="confirm_password" placeholder="Re-enter new password" autocomplete="new-password">
                      <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePasswordVisibility('profConfirmPassword', this)" title="Show / Hide Password" style="border-color: #dee2e6;">
                        <i class="ri-eye-line"></i>
                      </button>
                    </div>
                    <small class="text-muted d-block mt-1" style="font-size: 0.73rem;">Must match new password exactly.</small>
                  </div>
                </div>
              </div>

              <!-- Save Action Button -->
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 pt-3 border-top">
                <div class="d-flex align-items-center gap-2 text-muted small">
                  <i class="ri-shield-flash-line text-warning fs-5"></i>
                  <span>Credentials are encrypted with secure bcrypt and synchronized immediately to MySQL.</span>
                </div>
                <button type="submit" class="dt-action-btn" id="saveProfileSubmitBtn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red); font-weight: 700; padding: 0.65rem 1.4rem;">
                  <i class="ri-save-3-line"></i> 💾 Update Credentials & Security
                </button>
              </div>

            </form>
          </div>
        </div>

        <!-- CARD 2: Agra Office & Universal Contact Configuration -->
        <div class="dt-admin-card">
          <div class="dt-admin-card-header">
            <div>
              <span class="dt-badge is-new" style="background: rgba(200,157,66,0.15); color: var(--dt-gold-dark); border-color: var(--dt-gold);"><i class="ri-settings-4-line"></i> Site Settings</span>
              <h3 class="dt-admin-card-title mt-2">Agra Office & Universal Contact Configuration</h3>
            </div>
            <a href="contact-cms.php" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
              <i class="ri-edit-line"></i> Edit in Contact Page CMS ↗
            </a>
          </div>
          <div class="dt-admin-card-body">
            <?php $univ = get_site_contact(); ?>
            <div class="row g-3">
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Primary Direct Desk Line (Universal)</label>
                <input type="text" class="form-control rounded-3" value="<?php echo htmlspecialchars($univ['phone_primary']); ?>" readonly style="background: #FAF8F5; font-weight: 600;">
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Toll-Free Helpline</label>
                <input type="text" class="form-control rounded-3" value="<?php echo htmlspecialchars($univ['phone_tollfree']); ?>" readonly style="background: #FAF8F5; font-weight: 600;">
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Support Email</label>
                <input type="text" class="form-control rounded-3" value="<?php echo htmlspecialchars($univ['email_primary']); ?>" readonly style="background: #FAF8F5; font-weight: 600;">
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">General Info Email</label>
                <input type="text" class="form-control rounded-3" value="<?php echo htmlspecialchars($univ['email_info']); ?>" readonly style="background: #FAF8F5; font-weight: 600;">
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Agra Head Office - Unit 1(A)</label>
                <textarea class="form-control rounded-3" rows="2" readonly style="background: #FAF8F5; font-size: 0.85rem;"><?php echo htmlspecialchars($univ['address_headoffice']); ?></textarea>
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Agra Manufacturing - Unit 1(B)</label>
                <textarea class="form-control rounded-3" rows="2" readonly style="background: #FAF8F5; font-size: 0.85rem;"><?php echo htmlspecialchars($univ['address_mfg']); ?></textarea>
              </div>
            </div>
            <div class="alert alert-warning mt-4 mb-0 d-flex align-items-center gap-2" style="font-size: 0.825rem; border-radius: 10px; background: #FFFBEB; border: 1px solid #FDE68A; color: #92400E;">
              <i class="ri-information-line fs-5"></i>
              <span><strong>Universal Sync Active:</strong> Any update made in <a href="contact-cms.php" class="fw-bold text-decoration-underline" style="color: #92400E;">Contact Page CMS</a> immediately updates Navbar, Master Footer, CTA banners, and contact cards across the entire website.</span>
            </div>
          </div>
        </div>
      </div>

  <!-- ========================================================================
       PRODUCT MODAL (FULL MYSQL CRUD)
       ======================================================================== -->
  <div class="modal fade" id="productCrudModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content" style="border-radius: var(--radius-card); border: 1.5px dashed var(--dt-gold-border); box-shadow: var(--shadow-lg);">
        <div class="modal-header" style="padding: 1.25rem 1.5rem; border-bottom: 1.5px dashed var(--dt-gold-border); background: #FCFAF6;">
          <h5 class="dt-admin-card-title" id="productModalTitle"><i class="ri-store-2-fill" style="color: var(--dt-red);"></i> Add New Product</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="productCrudForm" onsubmit="handleProductFormSubmit(event)">
          <div class="modal-body" style="padding: 1.5rem;">
            <input type="hidden" id="crudProductId" name="id" value="">
            <input type="hidden" id="crudAction" name="action" value="create">
            <div class="row g-3">
              <div class="col-md-7">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Product Title (English) *</label>
                <input type="text" class="form-control rounded-3" id="crudTitle" name="title" required>
              </div>
              <div class="col-md-5">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Category *</label>
                <select class="form-select rounded-3" id="crudCategory" name="category">
                  <option value="Chakki Atta">Chakki Atta</option>
                  <option value="Special Atta">Special Atta</option>
                  <option value="Pure Besan">Pure Besan</option>
                  <option value="Unpolished Dals">Unpolished Dals</option>
                  <option value="Dalia & Suji">Dalia & Suji</option>
                </select>
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Hindi Title (हिंदी नाम) *</label>
                <input type="text" class="form-control rounded-3" id="crudHindiTitle" name="hindi_title" required>
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Badge / Tag</label>
                <input type="text" class="form-control rounded-3" id="crudBadge" name="badge">
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">MRP / Price *</label>
                <input type="text" class="form-control rounded-3" id="crudPrice" name="price" required>
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Pack Sizes (Comma separated)</label>
                <input type="text" class="form-control rounded-3" id="crudSizes" name="sizes">
              </div>
              <div class="col-12">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Description *</label>
                <textarea class="form-control rounded-3" id="crudDescription" name="description" rows="3" required></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer" style="padding: 1rem 1.5rem; border-top: 1.5px dashed var(--dt-gold-border); justify-content: space-between;">
            <button type="button" class="dt-action-btn" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" id="saveProductBtn"><i class="ri-save-line"></i> Save Product</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ========================================================================
       RECIPE MODAL (FULL MYSQL CRUD)
       ======================================================================== -->
  <div class="modal fade" id="recipeCrudModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content" style="border-radius: var(--radius-card); border: 1.5px dashed var(--dt-gold-border); box-shadow: var(--shadow-lg);">
        <div class="modal-header" style="padding: 1.25rem 1.5rem; border-bottom: 1.5px dashed var(--dt-gold-border); background: #FCFAF6;">
          <h5 class="dt-admin-card-title" id="recipeModalTitle"><i class="ri-restaurant-fill" style="color: var(--dt-red);"></i> Add New Recipe</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="recipeCrudForm" onsubmit="handleRecipeFormSubmit(event)">
          <div class="modal-body" style="padding: 1.5rem;">
            <input type="hidden" id="crudRecipeId" name="id" value="">
            <input type="hidden" id="crudRecipeAction" name="action" value="create">
            <div class="row g-3">
              <div class="col-md-7">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Recipe Title (English) *</label>
                <input type="text" class="form-control rounded-3" id="crudRecipeTitle" name="title" required>
              </div>
              <div class="col-md-5">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Category *</label>
                <select class="form-select rounded-3" id="crudRecipeCategory" name="category">
                  <?php foreach ($all_recipe_categories as $m_cat): ?>
                    <option value="<?php echo htmlspecialchars($m_cat); ?>"><?php echo htmlspecialchars($m_cat); ?></option>
                  <?php endforeach; ?>
                </select>

              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Hindi Title (हिंदी नाम) *</label>
                <input type="text" class="form-control rounded-3" id="crudRecipeHindiTitle" name="hindi_title" required>
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Cook Time</label>
                <input type="text" class="form-control rounded-3" id="crudRecipeTime" name="time_text" placeholder="Cook time (20 Mins)">
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Difficulty</label>
                <select class="form-select rounded-3" id="crudRecipeDifficulty" name="difficulty">
                  <option value="Easy Level">Easy Level</option>
                  <option value="Medium Level">Medium Level</option>
                  <option value="Advanced Level">Advanced Level</option>
                </select>
              </div>
              <div class="col-md-6">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Servings</label>
                <input type="text" class="form-control rounded-3" id="crudRecipeServings" name="servings" placeholder="Number of servings">
              </div>
              <div class="col-12">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Image URL *</label>
                <input type="url" class="form-control rounded-3" id="crudRecipeImg" name="image_url" required>
              </div>
              <div class="col-12">
                <label style="font-size: 0.8rem; font-weight: 700; color: #2D2721; margin-bottom: 0.35rem; display: block;">Description *</label>
                <textarea class="form-control rounded-3" id="crudRecipeDescription" name="description" rows="3" required></textarea>
              </div>
            </div>
          </div>
          <div class="modal-footer" style="padding: 1rem 1.5rem; border-top: 1.5px dashed var(--dt-gold-border); justify-content: space-between;">
            <button type="button" class="dt-action-btn" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" id="saveRecipeBtn"><i class="ri-save-line"></i> Save Recipe</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</main>

  <style>
    .dt-tab-pane {
      display: none;
    }
    .dt-tab-pane.active {
      display: block;
      animation: fadeInTab 0.3s ease;
    }
    @keyframes fadeInTab {
      from { opacity: 0; transform: translateY(6px); }
      to { opacity: 1; transform: translateY(0); }
    }
    /* Form controls inside admin */
    .dt-admin-content .form-control,
    .dt-admin-content .form-select {
      border: 1.5px dashed var(--dt-gold-border);
      font-size: 0.875rem;
      padding: 0.55rem 0.85rem;
    }
    .dt-admin-content .form-control:focus,
    .dt-admin-content .form-select:focus {
      border-color: var(--dt-red);
      box-shadow: 0 0 0 3px var(--dt-red-light);
    }
  </style>

  <!-- JavaScript Modules -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Live Clock
    function updateClock() {
      const now = new Date();
      const clock = document.getElementById('adminClock');
      if (clock) {
        clock.innerHTML = `<i class="ri-time-line" style="color: var(--dt-red);"></i> <span>Agra: ${now.toLocaleTimeString('en-IN')}</span>`;
      }
    }
    setInterval(updateClock, 1000);
    updateClock();

    // Tab Switcher — using sidebar dt-sidebar-link[data-tab]
    function switchTab(tabId) {
      document.querySelectorAll('.dt-tab-pane').forEach(el => el.classList.remove('active'));
      document.querySelectorAll('.dt-sidebar-link[data-tab]').forEach(el => el.classList.remove('active'));

      const targetPane = document.getElementById(tabId);
      if (targetPane) targetPane.classList.add('active');

      const targetLink = document.querySelector(`.dt-sidebar-link[data-tab="${tabId}"]`);
      if (targetLink) targetLink.classList.add('active');

      // Update Title
      const titles = {
        'tab-overview': '📊 Operations Dashboard & Section CMS',
        'tab-products': '🌾 Products Catalog (MySQL CRUD)',
        'tab-recipes': '🍲 Heritage Recipes Manager (MySQL CRUD)',
        'tab-hero': '🖼️ Hero Slider & Taglines Editor',
        'tab-heritage': '🏛️ Heritage & Mill Operations',
        'tab-testimonials': '⭐ Homemaker Testimonials Manager',
        'tab-faqs': '❓ FAQs Accordion Editor',
        'tab-inquiries': '📬 Customer Leads & Inquiries CRM',
        'tab-settings': '⚙️ General Site & Contact Configuration'
      };
      if (titles[tabId]) {
        document.getElementById('currentTabTitle').textContent = titles[tabId];
      }
    }

    document.querySelectorAll('.dt-sidebar-link[data-tab]').forEach(link => {
      link.addEventListener('click', () => {
        const tab = link.getAttribute('data-tab');
        if (tab) switchTab(tab);
      });
    });

    // Handle URL ?tab= parameter
    const urlParams = new URLSearchParams(window.location.search);
    const initialTab = urlParams.get('tab');
    if (initialTab) {
      const fullTabId = initialTab.startsWith('tab-') ? initialTab : 'tab-' + initialTab;
      switchTab(fullTabId);
    }

    // Mobile sidebar toggle
    const sidebarToggle = document.getElementById('sidebarToggle');
    if (sidebarToggle) {
      sidebarToggle.addEventListener('click', () => {
        document.getElementById('adminSidebar').classList.toggle('show');
      });
    }

    // Alert feedback
    function showTabAlert(msg) {
      const el = document.getElementById('tabAlert');
      document.getElementById('tabAlertText').textContent = msg;
      el.classList.remove('d-none');
      setTimeout(() => { el.classList.add('d-none'); }, 4000);
    }
    function hideTabAlert() {
      document.getElementById('tabAlert').classList.add('d-none');
    }

    // ==========================================
    // PRODUCT CRUD
    // ==========================================
    let productModal = null;
    function getProductModal() {
      if (!productModal) productModal = new bootstrap.Modal(document.getElementById('productCrudModal'));
      return productModal;
    }

    function openAddProductModal() {
      document.getElementById('productModalTitle').innerHTML = `<i class="ri-store-2-fill" style="color: var(--dt-red);"></i> Add New Product`;
      document.getElementById('crudAction').value = 'create';
      document.getElementById('crudProductId').value = '';
      document.getElementById('productCrudForm').reset();
      getProductModal().show();
    }

    async function openEditProductModal(id) {
      document.getElementById('productModalTitle').innerHTML = `<i class="ri-edit-line" style="color: var(--dt-red);"></i> Edit Product (ID #${id})`;
      document.getElementById('crudAction').value = 'update';
      document.getElementById('crudProductId').value = id;

      try {
        const res = await fetch(`api/manage-product.php?action=get&id=${id}`);
        const data = await res.json();
        if (data.success && data.product) {
          const p = data.product;
          document.getElementById('crudTitle').value = p.title || '';
          document.getElementById('crudHindiTitle').value = p.hindi_title || '';
          document.getElementById('crudCategory').value = p.category || 'Chakki Atta';
          document.getElementById('crudBadge').value = p.badge || '';
          document.getElementById('crudDescription').value = p.description || '';

          try {
            const sizes = JSON.parse(p.sizes_json);
            document.getElementById('crudSizes').value = Array.isArray(sizes) ? sizes.join(', ') : p.sizes_json;
          } catch(e) {
            document.getElementById('crudSizes').value = p.sizes_json || '';
          }

          try {
            const prices = JSON.parse(p.prices_json);
            document.getElementById('crudPrice').value = prices.MRP || '';
          } catch(e) {
            document.getElementById('crudPrice').value = '';
          }

          getProductModal().show();
        }
      } catch(err) {
        alert('Network error fetching product');
      }
    }

    async function handleProductFormSubmit(e) {
      e.preventDefault();
      const form = document.getElementById('productCrudForm');
      const formData = new FormData(form);
      const btn = document.getElementById('saveProductBtn');
      btn.disabled = true;
      btn.innerHTML = `<i class="ri-loader-4-line ri-spin"></i> Saving...`;

      try {
        const res = await fetch('api/manage-product.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
          getProductModal().hide();
          showTabAlert(result.message);
          setTimeout(() => { window.location.reload(); }, 700);
        } else {
          alert('Error: ' + result.message);
        }
      } catch(err) {
        alert('Failed to communicate with MySQL database.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = `<i class="ri-save-line"></i> Save Product`;
      }
    }

    async function deleteProduct(id, title) {
      if (!confirm(`Are you sure you want to delete '${title}' from MySQL database?`)) return;
      try {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);
        const res = await fetch('api/manage-product.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
          showTabAlert(`Product '${title}' deleted successfully.`);
          const row = document.getElementById(`tab-product-row-${id}`);
          if (row) row.remove();
        }
      } catch(err) {
        alert('Failed to delete product.');
      }
    }

    // ==========================================
    // RECIPE CRUD
    // ==========================================
    let recipeModal = null;
    function getRecipeModal() {
      if (!recipeModal) recipeModal = new bootstrap.Modal(document.getElementById('recipeCrudModal'));
      return recipeModal;
    }

    function openAddRecipeModal() {
      document.getElementById('recipeModalTitle').innerHTML = `<i class="ri-restaurant-fill" style="color: var(--dt-red);"></i> Add New Recipe`;
      document.getElementById('crudRecipeAction').value = 'create';
      document.getElementById('crudRecipeForm').reset();
      document.getElementById('crudRecipeImg').value = '';
      getRecipeModal().show();
    }

    async function openEditRecipeModal(id) {
      document.getElementById('recipeModalTitle').innerHTML = `<i class="ri-edit-line" style="color: var(--dt-red);"></i> Edit Recipe (ID #${id})`;
      document.getElementById('crudRecipeAction').value = 'update';
      document.getElementById('crudRecipeId').value = id;

      try {
        const res = await fetch(`api/manage-recipe.php?action=get&id=${id}`);
        const data = await res.json();
        if (data.success && data.recipe) {
          const r = data.recipe;
          document.getElementById('crudRecipeTitle').value = r.title || '';
          document.getElementById('crudRecipeHindiTitle').value = r.hindi_title || '';
          document.getElementById('crudRecipeCategory').value = r.category || 'Rotis & Breads';
          document.getElementById('crudRecipeTime').value = r.time_text || '20 Mins';
          document.getElementById('crudRecipeDifficulty').value = r.difficulty || 'Easy Level';
          document.getElementById('crudRecipeServings').value = r.servings || '4 Servings';
          document.getElementById('crudRecipeImg').value = r.image_url || '';
          document.getElementById('crudRecipeDescription').value = r.description || '';
          getRecipeModal().show();
        }
      } catch(err) {
        alert('Network error fetching recipe');
      }
    }

    async function handleRecipeFormSubmit(e) {
      e.preventDefault();
      const form = document.getElementById('recipeCrudForm');
      const formData = new FormData(form);
      const btn = document.getElementById('saveRecipeBtn');
      btn.disabled = true;
      btn.innerHTML = `<i class="ri-loader-4-line ri-spin"></i> Saving...`;

      try {
        const res = await fetch('api/manage-recipe.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
          getRecipeModal().hide();
          showTabAlert(result.message);
          setTimeout(() => { window.location.reload(); }, 700);
        } else {
          alert('Error: ' + result.message);
        }
      } catch(err) {
        alert('Failed to save recipe.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = `<i class="ri-save-line"></i> Save Recipe`;
      }
    }

    async function deleteRecipe(id, title) {
      if (!confirm(`Are you sure you want to delete '${title}' from recipes?`)) return;
      try {
        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);
        const res = await fetch('api/manage-recipe.php', { method: 'POST', body: formData });
        const result = await res.json();
        if (result.success) {
          showTabAlert(`Recipe '${title}' removed.`);
          const card = document.getElementById(`tab-recipe-card-${id}`);
          if (card) card.remove();
        }
      } catch(err) {
        alert('Failed to delete recipe.');
      }
    }

    // ==========================================
    // INQUIRIES ACTIONS
    // ==========================================
    function toggleInquiryMsg(btn) {
      const tr = btn.closest('tr');
      const short = tr.querySelector('.msg-short');
      const full = tr.querySelector('.msg-full');
      if (short.classList.contains('d-none')) {
        short.classList.remove('d-none');
        full.classList.add('d-none');
        btn.innerHTML = '<i class="ri-eye-line"></i> View';
      } else {
        short.classList.add('d-none');
        full.classList.remove('d-none');
        btn.innerHTML = '<i class="ri-eye-off-line"></i> Hide';
      }
    }

    async function deleteInquiry(id, btn) {
      if (!confirm("Are you sure you want to permanently delete this inquiry?")) return;
      const origHtml = btn.innerHTML;
      btn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i>';
      btn.disabled = true;
      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'delete_inquiry', id: id })
        });
        const result = await res.json();
        if (result.success) {
          showTabAlert('Inquiry deleted successfully.');
          btn.closest('tr').remove();
        } else {
          alert('Error: ' + result.message);
          btn.innerHTML = origHtml;
          btn.disabled = false;
        }
      } catch(err) {
        alert('Failed to delete inquiry.');
        btn.innerHTML = origHtml;
        btn.disabled = false;
      }
    }

    async function deleteAllInquiries(btn) {
      if (!confirm("WARNING: Are you sure you want to permanently delete ALL inquiries? This action cannot be undone.")) return;
      const origHtml = btn.innerHTML;
      btn.innerHTML = '<i class="ri-loader-4-line ri-spin"></i>';
      btn.disabled = true;
      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ action: 'delete_all_inquiries' })
        });
        const result = await res.json();
        if (result.success) {
          showTabAlert('All inquiries deleted successfully.');
          setTimeout(() => { window.location.reload(); }, 700);
        } else {
          alert('Error: ' + result.message);
          btn.innerHTML = origHtml;
          btn.disabled = false;
        }
      } catch(err) {
        alert('Failed to delete inquiries.');
        btn.innerHTML = origHtml;
        btn.disabled = false;
      }
    }

    // ==========================================
    // HERO SLIDER SAVE
    // ==========================================
    async function handleHeroSave(e) {
      e.preventDefault();
      const heroData = [{
        eyebrow: document.getElementById('tabHeroEyebrow').value,
        tagline: document.getElementById('tabHeroTagline').value,
        title_1: document.getElementById('tabHeroTitle1').value,
        title_2: document.getElementById('tabHeroTitle2').value,
        desc: document.getElementById('tabHeroDesc').value,
        bg: 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
      }];

      const btn = document.getElementById('saveHeroBtn');
      btn.disabled = true;
      btn.innerHTML = `<i class="ri-loader-4-line ri-spin"></i> Saving...`;

      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: 'home_hero_slides',
            value: heroData,
            description: 'Custom Home Hero Slides'
          })
        });
        const data = await res.json();
        if (data.success) {
          showTabAlert('Hero Slider settings saved to MySQL database!');
        }
      } catch(err) {
        alert('Error saving hero slider.');
      } finally {
        btn.disabled = false;
        btn.innerHTML = `<i class="ri-save-line"></i> Save Hero Slider Settings`;
      }
    }

    // Global Password Visibility Toggle (for all password fields)
    function togglePasswordVisibility(fieldId, btn) {
      const field = document.getElementById(fieldId);
      if (!field) return;
      const isPassword = field.getAttribute('type') === 'password';
      field.setAttribute('type', isPassword ? 'text' : 'password');
      const icon = btn.querySelector('i');
      if (icon) {
        icon.className = isPassword ? 'ri-eye-off-line' : 'ri-eye-line';
      }
    }

    // Save Admin Profile & Security Credentials
    async function saveAdminProfile(e) {
      e.preventDefault();
      const alertBox = document.getElementById('profileAlert');
      const btn = document.getElementById('saveProfileSubmitBtn');

      const username = document.getElementById('profUsername').value.trim();
      const email = document.getElementById('profEmail').value.trim();
      const fullName = document.getElementById('profFullName').value.trim();
      const curPassword = document.getElementById('profCurrentPassword').value;
      const newPassword = document.getElementById('profNewPassword').value;
      const confirmPassword = document.getElementById('profConfirmPassword').value;

      if (!username) {
        alert('Username cannot be empty.');
        return;
      }

      if (!email) {
        alert('Email address cannot be empty.');
        return;
      }

      if (newPassword || confirmPassword || curPassword) {
        if (!curPassword) {
          alert('Please enter your current password to authorize password update.');
          document.getElementById('profCurrentPassword').focus();
          return;
        }
        if (newPassword.length < 5) {
          alert('New password must be at least 5 characters.');
          document.getElementById('profNewPassword').focus();
          return;
        }
        if (newPassword !== confirmPassword) {
          alert('New password and confirm password do not match.');
          document.getElementById('profConfirmPassword').focus();
          return;
        }
      }

      btn.disabled = true;
      const origHtml = btn.innerHTML;
      btn.innerHTML = `<span class="spinner-border spinner-border-sm me-1"></span> Saving...`;
      alertBox.className = 'alert d-none mb-3';

      try {
        const res = await fetch('api/manage-admin-profile.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            username: username,
            email: email,
            full_name: fullName,
            current_password: curPassword,
            new_password: newPassword,
            confirm_password: confirmPassword
          })
        });

        const data = await res.json();
        if (data.success) {
          alertBox.className = 'alert alert-success d-flex align-items-center gap-2 mb-3';
          alertBox.style.background = '#ECFDF5';
          alertBox.style.border = '1px solid #A7F3D0';
          alertBox.style.color = '#065F46';
          alertBox.innerHTML = `<i class="ri-checkbox-circle-fill fs-5"></i> <strong>Success!</strong> ${data.message}`;

          // Clear password fields
          document.getElementById('profCurrentPassword').value = '';
          document.getElementById('profNewPassword').value = '';
          document.getElementById('profConfirmPassword').value = '';

          showTabAlert(data.message);
        } else {
          alertBox.className = 'alert alert-danger d-flex align-items-center gap-2 mb-3';
          alertBox.style.background = '#FEF2F2';
          alertBox.style.border = '1px solid #FECACA';
          alertBox.style.color = '#991B1B';
          alertBox.innerHTML = `<i class="ri-error-warning-fill fs-5"></i> <strong>Error:</strong> ${data.message || 'Failed to update profile.'}`;
        }
      } catch (err) {
        console.error(err);
        alertBox.className = 'alert alert-danger d-flex align-items-center gap-2 mb-3';
        alertBox.innerHTML = `<i class="ri-error-warning-fill fs-5"></i> Network error while updating profile.`;
      } finally {
        btn.disabled = false;
        btn.innerHTML = origHtml;
      }
    }
  </script>

<?php
include 'includes/footer.php';
?>
