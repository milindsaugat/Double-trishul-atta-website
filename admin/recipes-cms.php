<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — MASTER RECIPES CMS & DETAIL PAGE STUDIO
 * Section-Based Architecture (Hero Banner, Recipes Directory, Detail Studio, Chef Secrets, Order CTA)
 * 100% Direct On-Page Editable Fields Styled Exactly Like Frontend Sections (Zero Popups / Modals)
 * Full Dynamic MySQL Synchronization + Interactive Image Upload Dropzones & Instant Storage Management
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Recipes CMS & Studio";
$admin_current = 'recipes-cms.php';

// 1. Fetch all recipes from MySQL
$recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC");
$total_recipes = count($recipes);

// 2. Fetch Recipes Hero from site_settings
$rec_hero_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'recipes_sec_hero'");
$rec_hero = !empty($rec_hero_setting['setting_value']) ? json_decode($rec_hero_setting['setting_value'], true) : [
    'eyebrow' => 'Double Trishul Master Kitchen',
    'tagline' => 'घर का स्वाद, डबल त्रिशूल के साथ',
    'title_1' => 'NOURISHING',
    'title_2' => 'TRADITIONAL RECIPES.',
    'desc' => 'Simple, wholesome, and delicious Indian home recipes crafted with our cold stone-ground Chakki Atta, pure Chana Besan, and unpolished dals.',
    'bg_image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
];

// 3. Fetch Master Chef Secrets
$rec_secrets_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'recipes_sec_secrets'");
$rec_secrets = !empty($rec_secrets_setting['setting_value']) ? json_decode($rec_secrets_setting['setting_value'], true) : [
    's1_title' => 'Dough Resting for Soft Rotis',
    's1_desc' => 'Always let whole wheat dough rest covered with a moist muslin cloth for 15 minutes to allow gluten to relax naturally.',
    's2_title' => 'Lump-Free Besan Batter Aeration',
    's2_desc' => 'Whisk Double Trishul Besan with warm water in one continuous direction for 3 minutes for ultra-crisp chillas and dhoklas.',
    's3_title' => 'Slow Simmering Unpolished Dals',
    's3_desc' => 'Cook unpolished desi chana & toor dal on medium heat with a pinch of turmeric and rock salt to extract full earthy aroma.'
];

// 4. Fetch Order CTA
$site_contact = get_site_contact();
$rec_cta_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'home_sec_cta'");
$rec_cta = !empty($rec_cta_setting['setting_value']) ? json_decode($rec_cta_setting['setting_value'], true) : [
    'eyebrow' => 'Agra Heritage Direct Dispatch',
    'title_1' => 'BRING HOME 100% PURE AGRA HERITAGE',
    'title_2' => 'CHAKKI FRESHNESS TODAY',
    'tagline' => 'हर दाने में शुद्धता और परिवार के उत्तम स्वास्थ्य का भरोसा',
    'desc' => 'Order direct fresh milled flour and unpolished dals for your kitchen.',
    'phone' => $site_contact['phone_primary']
];

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <!-- ========================================================================
       MAIN ADMIN RECIPES CMS CONTENT AREA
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
            🍲 Recipes Page CMS & Studio
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Manage recipe hero, 6+ kitchen guides, ingredients, steps, and cooking secrets.</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="openStudioRecipe('new')">
          <i class="ri-add-line"></i> + Add New Recipe
        </button>
        <a href="../recipes.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live Recipes ↗
        </a>
        <a href="index.php" class="dt-action-btn">
          <i class="ri-dashboard-3-line"></i> Dashboard
        </a>
      </div>
    </header>

    <!-- Horizontal Sticky Section Tab Navigator -->
    <nav class="dt-cms-section-nav" id="cmsSectionNav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="sec-rec-hero">
        <i class="ri-image-2-line text-danger"></i> 1. Hero Banner
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-rec-catalog">
        <i class="ri-restaurant-fill text-warning"></i> 2. Heritage Recipes (<?php echo $total_recipes; ?>)
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-rec-studio">
        <i class="ri-edit-box-line text-danger"></i> 3. Recipe Detail Studio
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-rec-secrets">
        <i class="ri-lightbulb-flash-line text-warning"></i> 4. Master Chef Secrets
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-rec-cta">
        <i class="ri-phone-fill text-danger"></i> 5. Order Ingredients CTA
      </a>
    </nav>

    <!-- Main Content Tab Container -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           SECTION 1: RECIPES HERO BANNER
           ==================================================================== -->
      <div class="dt-cms-pane active" id="sec-rec-hero">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-image-2-line"></i> Section 1: Hero Banner</span>
              <h3 class="dt-admin-card-title mt-2">Recipes Page Header Banner & Value Proposition</h3>
              <p class="text-muted small mb-0">Edit top headline, Hindi tagline, background imagery, and value copy on recipes.php.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveRecipesHeroSection()">
              <i class="ri-save-3-line"></i> 💾 Save Recipes Hero Banner
            </button>
          </div>

          <div class="row g-4">
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <span class="badge bg-danger mb-3"><i class="ri-text me-1"></i> Headings & Hindi Tagline</span>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Eyebrow Badge Tag *</label>
                    <input type="text" class="form-control" id="recHeroEyebrow" value="<?php echo htmlspecialchars($rec_hero['eyebrow']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline (हिंदी टैगलाइन) *</label>
                    <input type="text" class="form-control" id="recHeroTagline" value="<?php echo htmlspecialchars($rec_hero['tagline']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1 *</label>
                    <input type="text" class="form-control" id="recHeroTitle1" value="<?php echo htmlspecialchars($rec_hero['title_1']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="recHeroTitle2" value="<?php echo htmlspecialchars($rec_hero['title_2']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Description Paragraph *</label>
                    <textarea class="form-control" id="recHeroDesc" rows="3" required><?php echo htmlspecialchars($rec_hero['desc']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <span class="badge bg-warning text-dark mb-3"><i class="ri-image-fill me-1"></i> Grand Hero Background Photo</span>
                <input type="hidden" id="recHeroBgUrl" value="<?php echo htmlspecialchars($rec_hero['bg_image']); ?>">
                
                <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                  <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($rec_hero['bg_image'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($rec_hero['bg_image'])); ?>" class="dt-upload-preview-img" alt="Hero Background">
                    <?php else: ?>
                      <div class="dt-upload-placeholder">
                        <i class="ri-image-line text-danger" style="font-size: 2.5rem;"></i>
                        <span>Click or Drag & Drop Hero Background</span>
                        <small class="text-muted">High-res landscape image (1920×700)</small>
                      </div>
                    <?php endif; ?>
                  </div>
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleRecHeroBgUpload(this)">
                  <div class="dt-upload-actions" onclick="event.stopPropagation();">
                    <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                      <i class="ri-image-add-line"></i> Choose Image
                    </button>
                    <button type="button" class="dt-btn-img-remove" onclick="clearRecHeroBgImage(this)">
                      <i class="ri-close-line"></i> Remove
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-4 pt-3 border-top">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveRecipesHeroSection()">
              <i class="ri-save-3-line"></i> 💾 Save Recipes Hero Banner
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 2: RECIPES DIRECTORY GRID
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-rec-catalog">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-restaurant-fill"></i> Section 2: Recipes Catalog</span>
              <h3 class="dt-admin-card-title mt-2">Active Heritage Recipes & Live Detail Pages</h3>
              <p class="text-muted small mb-0">Click "Open in Studio" on any recipe to edit ingredients, step-by-step instructions, and chef tips.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="openStudioRecipe('new')">
              <i class="ri-add-circle-line"></i> + Create New Recipe
            </button>
          </div>

          <!-- Filter & Search Toolbar -->
          <div class="row g-3 align-items-center justify-content-between mb-4">
            <div class="col-lg-7">
              <div class="d-flex gap-2 flex-wrap" id="recipeCategoryFilterBar">
                <button class="dt-action-btn active" onclick="filterRecipes('all', this)">
                  All Recipes (<?php echo $total_recipes; ?>)
                </button>
                <button class="dt-action-btn" onclick="filterRecipes('Rotis & Breads', this)">
                  <i class="ti ti-bread"></i> Rotis & Breads
                </button>
                <button class="dt-action-btn" onclick="filterRecipes('Breakfast & Snacks', this)">
                  <i class="ti ti-cookie"></i> Breakfast & Snacks
                </button>
                <button class="dt-action-btn" onclick="filterRecipes('Dals & Curries', this)">
                  <i class="ti ti-soup"></i> Dals & Curries
                </button>
                <button class="dt-action-btn" onclick="filterRecipes('Sweets & Desserts', this)">
                  <i class="ti ti-cake"></i> Sweets & Desserts
                </button>
              </div>
            </div>
            <div class="col-lg-5">
              <div class="input-group">
                <span class="input-group-text bg-white" style="border: 1.5px dashed var(--dt-gold-border); border-right: none; color: #7A7167;"><i class="ri-search-line"></i></span>
                <input type="text" class="form-control" id="recipeSearchInput" placeholder="Search recipe by title, hindi name, or category..." onkeyup="searchRecipeCards()" style="border: 1.5px dashed var(--dt-gold-border); border-left: none;">
              </div>
            </div>
          </div>

          <!-- Recipe Cards Grid -->
          <div class="row g-4" id="recipeGridCards">
            <?php foreach ($recipes as $r): ?>
              <div class="col-lg-4 col-md-6 recipe-card-item" data-category="<?php echo htmlspecialchars($r['category']); ?>" data-title="<?php echo strtolower(htmlspecialchars($r['title'] . ' ' . $r['hindi_title'])); ?>" id="recipe-card-<?php echo $r['id']; ?>">
                <div class="dt-recipe-admin-card">
                  <div style="height: 210px; position: relative; overflow: hidden; background: #F8F5F0; display: flex; align-items: center; justify-content: center;">
                    <?php if (!empty($r['image_url'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($r['image_url'])); ?>" alt="<?php echo htmlspecialchars($r['title']); ?>" style="width: 100%; height: 100%; object-fit: cover;">
                    <?php else: ?>
                      <div class="text-center text-muted p-3">
                        <i class="ri-restaurant-line text-danger" style="font-size: 2.5rem; opacity: 0.85;"></i>
                        <div class="small fw-semibold mt-1">No Dish Photo Uploaded</div>
                        <div style="font-size: 0.72rem; color: #888;">Upload in Recipe Studio</div>
                      </div>
                    <?php endif; ?>

                    <span class="badge position-absolute top-0 start-0 m-2 shadow-sm" style="background: rgba(22,19,17,0.85); color: #FFF; font-size: 0.725rem;">
                      <i class="ri-time-line text-warning me-1"></i> <?php echo htmlspecialchars($r['time_text']); ?>
                    </span>
                    <span class="badge position-absolute top-0 end-0 m-2 shadow-sm" style="background: var(--dt-red); color: #FFF; font-size: 0.725rem;">
                      <?php echo htmlspecialchars($r['badge'] ?: '100% Pure'); ?>
                    </span>
                  </div>

                  <div class="p-3 d-flex flex-column flex-grow-1">
                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                      <span class="dt-badge is-progress" style="font-size: 0.7rem;"><?php echo htmlspecialchars($r['category']); ?></span>
                      <span class="small text-muted fw-bold"><i class="ri-user-smile-line text-success"></i> <?php echo htmlspecialchars($r['servings']); ?></span>
                    </div>

                    <h5 class="fw-bold mb-1" style="font-family: var(--font-display); font-size: 1.05rem; color: #1A1715;">
                      <?php echo htmlspecialchars($r['title']); ?>
                    </h5>
                    <div class="dt-hindi-tagline small text-danger mb-2" style="font-size: 0.825rem;">
                      <?php echo htmlspecialchars($r['hindi_title']); ?>
                    </div>

                    <p class="small text-muted mb-3" style="min-height: 38px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                      <?php echo htmlspecialchars($r['description']); ?>
                    </p>

                    <div class="d-flex align-items-center justify-content-between pt-2 border-top mt-auto gap-2">
                      <button type="button" class="dt-action-btn w-100 justify-content-center" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold); font-size: 0.775rem;" onclick="openStudioRecipe(<?php echo $r['id']; ?>)">
                        <i class="ri-edit-2-line"></i> Open in Studio
                      </button>
                      <a href="../recipe-detail.php?recipe=<?php echo urlencode($r['slug']); ?>" target="_blank" class="dt-icon-btn" title="View Live Page" style="border-radius: 8px;">
                        <i class="ri-external-link-line"></i>
                      </a>
                      <button type="button" class="dt-icon-btn text-danger" title="Delete Recipe" style="border-radius: 8px;" onclick="deleteRecipe(<?php echo $r['id']; ?>, '<?php echo addslashes($r['title']); ?>')">
                        <i class="ri-delete-bin-line"></i>
                      </button>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>

        </div>
      </div>

      <!-- ====================================================================
           SECTION 3: RECIPE DETAIL STUDIO (Comprehensive In-Depth Editor)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-rec-studio">
        <div class="dt-cms-section-box">
          
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-edit-box-fill"></i> Section 3: Recipe Detail Studio</span>
              <h3 class="dt-admin-card-title mt-2">Recipe Ingredients, Step-by-Step & Chef Notes Studio</h3>
              <p class="text-muted small mb-0">Select any recipe below to edit photo, ingredients, instructions, and chef secret pro tips.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="openStudioRecipe('new')">
              <i class="ri-add-circle-line"></i> + Create New Recipe
            </button>
          </div>

          <!-- Recipe Selector Bar -->
          <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4 p-3 rounded-3" style="background: var(--dt-gold-light); border: 1.5px dashed var(--dt-gold);">
            <div class="d-flex align-items-center gap-2 flex-wrap">
              <span class="fw-bold text-dark"><i class="ri-sound-module-line text-danger me-1"></i> Active Studio Recipe:</span>
              <select class="form-select" id="studioRecipeSelector" onchange="switchStudioRecipe(this.value)" style="min-width: 320px; font-weight: 700; border-color: var(--dt-gold);">
                <?php foreach ($recipes as $idx => $r): ?>
                  <option value="<?php echo $r['id']; ?>"><?php echo ($idx + 1) . '. ' . htmlspecialchars($r['title']) . ' (' . htmlspecialchars($r['hindi_title']) . ')'; ?></option>
                <?php endforeach; ?>
                <option value="new" style="color: var(--dt-red); font-weight: 800;">➕ + Add New Recipe</option>
              </select>
            </div>
            <div class="d-flex gap-2 align-items-center">
              <button type="button" class="dt-action-btn" onclick="document.querySelector('.dt-cms-tab-btn[data-target=\'sec-rec-catalog\']').click();">
                <i class="ri-arrow-left-line"></i> Back to Recipes
              </button>
            </div>
          </div>

          <!-- Studio Forms Container: 1 Pane per Recipe + 1 New Recipe Pane -->
          <div id="studioRecipeFormsWrapper">
            
            <?php foreach ($recipes as $idx => $r): ?>
              <?php
                $ing_arr = !empty($r['ingredients_json']) ? json_decode($r['ingredients_json'], true) : [];
                $ing_lines = [];
                if (is_array($ing_arr)) {
                    foreach ($ing_arr as $it) {
                        if (is_array($it)) {
                            $ing_lines[] = (!empty($it['qty']) ? $it['qty'] . ' ' : '') . ($it['item'] ?? '');
                        } else {
                            $ing_lines[] = (string)$it;
                        }
                    }
                }
                $ing_text = !empty($ing_lines) ? implode("\n", $ing_lines) : ($r['ingredients_json'] ?? '');

                $step_arr = !empty($r['steps_json']) ? json_decode($r['steps_json'], true) : [];
                $step_lines = [];
                if (is_array($step_arr)) {
                    foreach ($step_arr as $st) {
                        if (is_array($st)) {
                            $step_lines[] = (!empty($st['title']) ? $st['title'] . ': ' : '') . ($st['desc'] ?? '');
                        } else {
                            $step_lines[] = (string)$st;
                        }
                    }
                }
                $step_text = !empty($step_lines) ? implode("\n", $step_lines) : ($r['steps_json'] ?? '');

                $nut_lines = [];
                if (!empty($r['calories'])) $nut_lines[] = "Calories : " . $r['calories'];
                if (!empty($r['protein'])) $nut_lines[] = "Protein : " . $r['protein'];
                if (!empty($r['fiber'])) $nut_lines[] = "Dietary Fiber : " . $r['fiber'];
                if (empty($nut_lines) && !empty($r['nutrition_json'])) {
                    $nut_arr = json_decode($r['nutrition_json'], true);
                    if (is_array($nut_arr)) {
                        foreach ($nut_arr as $k => $v) { $nut_lines[] = "$k : $v"; }
                    }
                }
                $nut_text = implode("\n", $nut_lines);
                $chef_tip_val = $r['chef_tip'] ?? $r['pro_tip'] ?? '';
              ?>
              <div class="studio-recipe-editor" id="studio-recipe-editor-<?php echo $r['id']; ?>" style="<?php echo ($idx === 0) ? 'display: block;' : 'display: none;'; ?>">
                <form id="form-recipe-<?php echo $r['id']; ?>" onsubmit="event.preventDefault(); saveRecipeForm(<?php echo $r['id']; ?>);">
                  <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                  <input type="hidden" name="image_url" id="recipeImgUrl_<?php echo $r['id']; ?>" value="<?php echo htmlspecialchars($r['image_url'] ?? ''); ?>">

                  <div class="row g-4">
                    
                    <!-- Left Column: Photo & Meta -->
                    <div class="col-lg-5">
                      <div class="dt-direct-card p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                          <strong class="text-dark"><i class="ri-image-line text-danger me-1"></i> Dish Photo & Timing</strong>
                          <span class="badge bg-danger"><?php echo htmlspecialchars($r['badge'] ?: '100% Pure'); ?></span>
                        </div>

                        <!-- Photo Upload Dropzone -->
                        <div class="mb-3">
                          <label class="form-label">Appetizing Recipe Photo (Upload / Preview) *</label>
                          <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                            <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                            <div class="dt-upload-preview-wrap">
                              <?php if (!empty($r['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars(admin_img_src($r['image_url'])); ?>" class="dt-upload-preview-img recipe-img-preview" alt="Dish Preview" style="object-fit: cover; border-radius: 10px;">
                              <?php else: ?>
                                <div class="dt-upload-placeholder">
                                  <i class="ri-restaurant-2-line text-danger" style="font-size: 2.5rem;"></i>
                                  <span>Click or Drag & Drop Dish Photo</span>
                                  <small class="text-muted">High resolution JPG/PNG</small>
                                </div>
                              <?php endif; ?>
                            </div>
                            <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleRecipeDirectUpload(this, <?php echo $r['id']; ?>)">
                            <div class="dt-upload-actions" onclick="event.stopPropagation();">
                              <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                                <i class="ri-image-add-line"></i> Choose Photo
                              </button>
                              <button type="button" class="dt-btn-img-remove" onclick="clearDirectRecipeImage(this, <?php echo $r['id']; ?>)">
                                <i class="ri-close-line"></i> Remove
                              </button>
                            </div>
                          </div>
                        </div>

                        <!-- Timings & Servings -->
                        <div class="row g-2 mb-3">
                          <div class="col-4">
                            <label class="form-label">Prep Time</label>
                            <input type="text" class="form-control" name="prep_time" value="<?php echo htmlspecialchars($r['prep_time']); ?>" placeholder="10 Mins">
                          </div>
                          <div class="col-4">
                            <label class="form-label">Cook Time</label>
                            <input type="text" class="form-control" name="cook_time" value="<?php echo htmlspecialchars($r['cook_time']); ?>" placeholder="15 Mins">
                          </div>
                          <div class="col-4">
                            <label class="form-label">Total Time Tag</label>
                            <input type="text" class="form-control" name="time_text" value="<?php echo htmlspecialchars($r['time_text']); ?>" placeholder="25 Mins">
                          </div>
                        </div>

                        <div class="row g-2">
                          <div class="col-6">
                            <label class="form-label">Servings (e.g. 4 Servings)</label>
                            <input type="text" class="form-control" name="servings" value="<?php echo htmlspecialchars($r['servings']); ?>">
                          </div>
                          <div class="col-6">
                            <label class="form-label">Difficulty Level</label>
                            <select class="form-select" name="difficulty">
                              <option value="Easy Level" <?php echo (stripos($r['difficulty'], 'easy') !== false) ? 'selected' : ''; ?>>Easy Level</option>
                              <option value="Medium Level" <?php echo (stripos($r['difficulty'], 'medium') !== false) ? 'selected' : ''; ?>>Medium Level</option>
                              <option value="Chef Level" <?php echo (stripos($r['difficulty'], 'chef') !== false) ? 'selected' : ''; ?>>Chef Level</option>
                            </select>
                          </div>
                        </div>

                        <div class="row g-2 mt-2">
                          <div class="col-8">
                            <label class="form-label">URL Slug *</label>
                            <input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($r['slug']); ?>" required>
                          </div>
                          <div class="col-4">
                            <label class="form-label">Featured</label>
                            <select class="form-select" name="is_featured">
                              <option value="1" <?php echo ($r['is_featured'] == 1) ? 'selected' : ''; ?>>Yes (Home)</option>
                              <option value="0" <?php echo ($r['is_featured'] == 0) ? 'selected' : ''; ?>>No</option>
                            </select>
                          </div>
                        </div>

                      </div>
                    </div>

                    <!-- Right Column: Ingredients & Steps -->
                    <div class="col-lg-7">
                      
                      <div class="dt-direct-card p-4 mb-4">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label">Recipe Title (English) *</label>
                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($r['title']); ?>" required>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Hindi Title (हिंदी नाम) *</label>
                            <input type="text" class="form-control" name="hindi_title" value="<?php echo htmlspecialchars($r['hindi_title']); ?>" required>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <?php
                              $adm_rec_cats = ['Rotis & Breads', 'Breakfast & Snacks', 'Dals & Curries', 'Dinner', 'Sweets & Desserts'];
                              if (!empty($r['category']) && !in_array($r['category'], $adm_rec_cats, true)) {
                                  $adm_rec_cats[] = $r['category'];
                              }
                            ?>
                            <select class="form-select" name="category">
                              <?php foreach ($adm_rec_cats as $arc): ?>
                                <option value="<?php echo htmlspecialchars($arc); ?>" <?php echo ($r['category'] == $arc) ? 'selected' : ''; ?>><?php echo htmlspecialchars($arc); ?></option>
                              <?php endforeach; ?>
                            </select>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Hero Tag Badge</label>
                            <input type="text" class="form-control" name="badge" value="<?php echo htmlspecialchars($r['badge']); ?>" placeholder="100% Whole Wheat">
                          </div>
                          <div class="col-12">
                            <label class="form-label">Short Description *</label>
                            <textarea class="form-control" name="description" rows="2" required><?php echo htmlspecialchars($r['description']); ?></textarea>
                          </div>
                        </div>
                      </div>

                      <!-- Ingredients & Steps -->
                      <div class="dt-direct-card p-4 mb-4">
                        <div class="row g-3">
                          <div class="col-md-6">
                            <label class="form-label">Ingredients List (One ingredient per line)</label>
                            <textarea class="form-control" name="ingredients" rows="6"><?php echo htmlspecialchars($ing_text); ?></textarea>
                          </div>
                          <div class="col-md-6">
                            <label class="form-label">Cooking Instructions / Steps (One step per line)</label>
                            <textarea class="form-control" name="steps" rows="6"><?php echo htmlspecialchars($step_text); ?></textarea>
                          </div>
                        </div>
                      </div>

                      <!-- Chef Tips & Nutrition -->
                      <div class="dt-direct-card p-4">
                        <div class="row g-3">
                          <div class="col-12">
                            <label class="form-label">Master Chef Pro Tip</label>
                            <textarea class="form-control" name="pro_tip" rows="2"><?php echo htmlspecialchars($chef_tip_val); ?></textarea>
                          </div>
                          <div class="col-12">
                            <label class="form-label">Nutrition Facts (Format: Calories : 180 kcal)</label>
                            <textarea class="form-control" name="nutrition" rows="2"><?php echo htmlspecialchars($nut_text); ?></textarea>
                          </div>
                        </div>
                      </div>

                    </div>

                  </div>

                  <!-- Bottom Actions Bar -->
                  <div class="d-flex justify-content-between align-items-center pt-4 border-top mt-4 flex-wrap gap-2">
                    <button type="button" class="dt-action-btn" style="background: #FEE2E2; color: #DC2626; border-color: #FCA5A5;" onclick="deleteRecipe(<?php echo $r['id']; ?>, '<?php echo addslashes($r['title']); ?>')">
                      <i class="ri-delete-bin-line"></i> Delete Recipe
                    </button>
                    <div class="d-flex gap-2">
                      <a href="../recipe-detail.php?recipe=<?php echo urlencode($r['slug']); ?>" target="_blank" class="dt-action-btn">
                        <i class="ri-external-link-line"></i> View Live Recipe ↗
                      </a>
                      <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                        <i class="ri-save-3-line"></i> 💾 Save "<?php echo htmlspecialchars($r['title']); ?>"
                      </button>
                    </div>
                  </div>
                </form>
              </div>
            <?php endforeach; ?>

            <!-- New Recipe Form -->
            <div class="studio-recipe-editor" id="studio-recipe-editor-new" style="display: none;">
              <form id="form-recipe-0" onsubmit="event.preventDefault(); saveRecipeForm(0);">
                <input type="hidden" name="id" value="0">
                <input type="hidden" name="image_url" id="recipeImgUrl_0" value="">

                <div class="row g-4">
                  
                  <div class="col-lg-5">
                    <div class="dt-direct-card p-4">
                      <div class="mb-3">
                        <label class="form-label">Recipe Dish Photo (Upload / Preview) *</label>
                        <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                          <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                          <div class="dt-upload-preview-wrap">
                            <div class="dt-upload-placeholder">
                              <i class="ri-restaurant-2-line text-danger" style="font-size: 2.5rem;"></i>
                              <span>Click or Drag & Drop Dish Photo</span>
                            </div>
                          </div>
                          <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleRecipeDirectUpload(this, 0)">
                          <div class="dt-upload-actions" onclick="event.stopPropagation();">
                            <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                              <i class="ri-image-add-line"></i> Choose Photo
                            </button>
                            <button type="button" class="dt-btn-img-remove" onclick="clearDirectRecipeImage(this, 0)">
                              <i class="ri-close-line"></i> Remove
                            </button>
                          </div>
                        </div>
                      </div>

                      <div class="row g-2 mb-3">
                        <div class="col-4">
                          <label class="form-label">Prep Time</label>
                          <input type="text" class="form-control" name="prep_time" placeholder="10 Mins">
                        </div>
                        <div class="col-4">
                          <label class="form-label">Cook Time</label>
                          <input type="text" class="form-control" name="cook_time" placeholder="15 Mins">
                        </div>
                        <div class="col-4">
                          <label class="form-label">Total Time</label>
                          <input type="text" class="form-control" name="time_text" value="25 Mins">
                        </div>
                      </div>

                      <div class="row g-2">
                        <div class="col-6">
                          <label class="form-label">Servings</label>
                          <input type="text" class="form-control" name="servings" value="4 Servings">
                        </div>
                        <div class="col-6">
                          <label class="form-label">Difficulty</label>
                          <select class="form-select" name="difficulty">
                            <option value="Easy">Easy</option>
                            <option value="Medium">Medium</option>
                            <option value="Chef Level">Chef Level</option>
                          </select>
                        </div>
                      </div>

                      <div class="row g-2 mt-2">
                        <div class="col-8">
                          <label class="form-label">URL Slug (Auto if blank)</label>
                          <input type="text" class="form-control" name="slug" placeholder="e.g. crispy-chilla">
                        </div>
                        <div class="col-4">
                          <label class="form-label">Featured</label>
                          <select class="form-select" name="is_featured">
                            <option value="1">Yes (Home)</option>
                            <option value="0">No</option>
                          </select>
                        </div>
                      </div>
                    </div>
                  </div>

                  <div class="col-lg-7">
                    <div class="dt-direct-card p-4 mb-4">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label">Recipe Title (English) *</label>
                          <input type="text" class="form-control" name="title" placeholder="e.g. Crispy Desi Besan Chilla" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Hindi Title (हिंदी नाम) *</label>
                          <input type="text" class="form-control" name="hindi_title" placeholder="e.g. क्रिस्पी देसी बेसन चीला" required>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Category *</label>
                          <select class="form-select" name="category">
                            <option value="Rotis & Breads">Rotis & Breads</option>
                            <option value="Breakfast & Snacks">Breakfast & Snacks</option>
                            <option value="Dals & Curries">Dals & Curries</option>
                            <option value="Sweets & Desserts">Sweets & Desserts</option>
                          </select>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Hero Badge Tag</label>
                          <input type="text" class="form-control" name="badge" value="100% Pure Besan">
                        </div>
                        <div class="col-12">
                          <label class="form-label">Short Description *</label>
                          <textarea class="form-control" name="description" rows="2" placeholder="Savory spiced Indian gram flour pancakes filled with fresh vegetables." required></textarea>
                        </div>
                      </div>
                    </div>

                    <div class="dt-direct-card p-4 mb-4">
                      <div class="row g-3">
                        <div class="col-md-6">
                          <label class="form-label">Ingredients List (One per line)</label>
                          <textarea class="form-control" name="ingredients" rows="5">1 cup Double Trishul Besan&#10;1 finely chopped Onion&#10;1 chopped Green Chili&#10;1/2 tsp Ajwain&#10;Salt to taste</textarea>
                        </div>
                        <div class="col-md-6">
                          <label class="form-label">Cooking Instructions (One step per line)</label>
                          <textarea class="form-control" name="steps" rows="5">Mix besan with water to make a smooth pouring batter.&#10;Add chopped onions, green chilies, ajwain, and salt.&#10;Heat a tawa, pour a ladle of batter, and cook till crisp golden on both sides.</textarea>
                        </div>
                      </div>
                    </div>

                    <div class="dt-direct-card p-4">
                      <div class="row g-3">
                        <div class="col-12">
                          <label class="form-label">Master Chef Pro Tip</label>
                          <textarea class="form-control" name="pro_tip" rows="2">Rest batter for 5 minutes before cooking for maximum crispiness.</textarea>
                        </div>
                      </div>
                    </div>
                  </div>

                </div>

                <div class="text-end mt-4 pt-3 border-top">
                  <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                    <i class="ri-save-3-line"></i> 💾 Publish New Recipe
                  </button>
                </div>
              </form>
            </div>

          </div>

        </div>
      </div>

      <!-- ====================================================================
           SECTION 4: MASTER CHEF SECRETS & COOKING TIPS
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-rec-secrets">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-chef"><i class="ri-lightbulb-flash-fill"></i> Section 4: Cooking Secrets</span>
              <h3 class="dt-admin-card-title mt-2">Kitchen Knowledge & Culinary Secrets</h3>
              <p class="text-muted small mb-0">Edit traditional culinary tips and dough kneading guides displayed to homemakers.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveRecipesSecretsSection()">
              <i class="ri-save-3-line"></i> 💾 Save Cooking Secrets
            </button>
          </div>

          <div class="row g-4">
            <div class="col-md-4">
              <div class="dt-wisdom-admin-card is-chef p-4 h-100">
                <span class="dt-section-eyebrow mb-3" style="background: #FEF3C7; color: #92400E; border-color: #FCD34D;">
                  <i class="ti ti-bread me-1"></i> Tip 1: Rotis & Dough Hydration
                </span>
                <div class="mb-3">
                  <label class="form-label fw-bold">Tip Title *</label>
                  <input type="text" class="form-control" id="s1Title" value="<?php echo htmlspecialchars($rec_secrets['s1_title']); ?>" required style="font-family: var(--font-display); font-weight: 700;">
                </div>
                <div>
                  <label class="form-label fw-bold">Tip Description *</label>
                  <textarea class="form-control" id="s1Desc" rows="4" required style="line-height: 1.65;"><?php echo htmlspecialchars($rec_secrets['s1_desc']); ?></textarea>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="dt-wisdom-admin-card p-4 h-100">
                <span class="dt-section-eyebrow is-gold mb-3">
                  <i class="ti ti-cookie me-1"></i> Tip 2: Besan Aeration
                </span>
                <div class="mb-3">
                  <label class="form-label fw-bold">Tip Title *</label>
                  <input type="text" class="form-control" id="s2Title" value="<?php echo htmlspecialchars($rec_secrets['s2_title']); ?>" required style="font-family: var(--font-display); font-weight: 700;">
                </div>
                <div>
                  <label class="form-label fw-bold">Tip Description *</label>
                  <textarea class="form-control" id="s2Desc" rows="4" required style="line-height: 1.65;"><?php echo htmlspecialchars($rec_secrets['s2_desc']); ?></textarea>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="dt-wisdom-admin-card is-storage p-4 h-100">
                <span class="dt-section-eyebrow mb-3" style="background: #DCFCE7; color: #166534; border-color: #86EFAC;">
                  <i class="ti ti-soup me-1"></i> Tip 3: Dal Simmering
                </span>
                <div class="mb-3">
                  <label class="form-label fw-bold">Tip Title *</label>
                  <input type="text" class="form-control" id="s3Title" value="<?php echo htmlspecialchars($rec_secrets['s3_title']); ?>" required style="font-family: var(--font-display); font-weight: 700;">
                </div>
                <div>
                  <label class="form-label fw-bold">Tip Description *</label>
                  <textarea class="form-control" id="s3Desc" rows="4" required style="line-height: 1.65;"><?php echo htmlspecialchars($rec_secrets['s3_desc']); ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-4 pt-3 border-top">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveRecipesSecretsSection()">
              <i class="ri-save-3-line"></i> 💾 Save Cooking Secrets
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 5: GLOBAL UNIVERSAL CTA BANNER
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-rec-cta">
        <?php include __DIR__ . '/includes/global-cta-editor.php'; ?>
      </div>

    </main>

  <!-- Floating Toast Notification -->
  <div class="dt-cms-toast" id="cmsToast">
    <i class="ri-checkbox-circle-fill text-success fs-5"></i>
    <div>
      <div class="fw-bold" id="toastTitle">Changes Saved!</div>
      <div class="small text-white-50" id="toastMsg">Recipe synchronized to MySQL database.</div>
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

    // Switch Studio to specific recipe
    function openStudioRecipe(recipeId) {
      const studioTabBtn = document.querySelector('.dt-cms-tab-btn[data-target="sec-rec-studio"]');
      if (studioTabBtn) studioTabBtn.click();

      const selector = document.getElementById('studioRecipeSelector');
      if (selector) selector.value = recipeId;

      switchStudioRecipe(recipeId);
    }

    function switchStudioRecipe(recipeId) {
      document.querySelectorAll('.studio-recipe-editor').forEach(el => {
        el.style.display = 'none';
      });

      const targetForm = (recipeId === 'new' || recipeId === 0) 
        ? document.getElementById('studio-recipe-editor-new') 
        : document.getElementById(`studio-recipe-editor-${recipeId}`);

      if (targetForm) {
        targetForm.style.display = 'block';
        targetForm.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
    }

    // Category Filtering in Directory
    function filterRecipes(category, btn) {
      document.querySelectorAll('#recipeCategoryFilterBar .dt-action-btn').forEach(b => {
        b.classList.remove('active');
      });
      btn.classList.add('active');

      const cards = document.querySelectorAll('.recipe-card-item');
      cards.forEach(c => {
        const itemCat = c.getAttribute('data-category');
        if (category === 'all' || itemCat === category) {
          c.style.display = 'block';
        } else {
          c.style.display = 'none';
        }
      });
    }

    function searchRecipeCards() {
      const query = document.getElementById('recipeSearchInput').value.toLowerCase().trim();
      const cards = document.querySelectorAll('.recipe-card-item');
      cards.forEach(c => {
        const title = c.getAttribute('data-title') || '';
        if (!query || title.includes(query)) {
          c.style.display = 'block';
        } else {
          c.style.display = 'none';
        }
      });
    }

    function triggerFileInputDirect(dropzoneEl) {
      const input = dropzoneEl.querySelector('.dt-file-input');
      if (input) input.click();
    }

    function clearDirectRecipeImage(btn, recipeId) {
      const box = btn.closest('.dt-upload-box');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');
      previewWrap.innerHTML = `
        <div class="dt-upload-placeholder">
          <i class="ri-restaurant-2-line text-danger" style="font-size: 2.5rem;"></i>
          <span>Click or Drag & Drop Dish Photo</span>
        </div>
      `;
      document.getElementById(`recipeImgUrl_${recipeId}`).value = '';
      showToast('Image Removed', 'Recipe photo cleared. Click Save to finalize.');
    }

    function handleRecipeDirectUpload(input, recipeId) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const box = input.closest('.dt-upload-box');
      const spinner = box.querySelector('.dt-upload-spinner');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');

      spinner.style.display = 'flex';

      const formData = new FormData();
      formData.append('image', file);
      formData.append('folder', 'recipes');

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
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img recipe-img-preview" alt="Dish Preview" style="object-fit: cover; border-radius: 10px;">`;
          document.getElementById(`recipeImgUrl_${recipeId}`).value = imgUrl;
          showToast('Image Uploaded', 'Recipe dish photo uploaded successfully!');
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

    function handleRecHeroBgUpload(input) {
      if (!input.files || !input.files[0]) return;
      const file = input.files[0];
      const box = input.closest('.dt-upload-box');
      const spinner = box.querySelector('.dt-upload-spinner');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');

      spinner.style.display = 'flex';

      const formData = new FormData();
      formData.append('image', file);
      formData.append('folder', 'cms');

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
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="Hero Background">`;
          document.getElementById('recHeroBgUrl').value = imgUrl;
          showToast('Background Uploaded', 'Hero background photo uploaded successfully!');
        } else {
          alert('Upload failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        spinner.style.display = 'none';
        console.error(err);
        alert('Network error during background upload.');
      });
    }

    function clearRecHeroBgImage(btn) {
      const box = btn.closest('.dt-upload-box');
      const previewWrap = box.querySelector('.dt-upload-preview-wrap');
      previewWrap.innerHTML = `
        <div class="dt-upload-placeholder">
          <i class="ri-image-line text-danger" style="font-size: 2.5rem;"></i>
          <span>Click or Drag & Drop Hero Background</span>
        </div>
      `;
      document.getElementById('recHeroBgUrl').value = '';
      showToast('Image Cleared', 'Hero background cleared.');
    }

    async function saveCmsSetting(key, value, description) {
      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: key,
            value: value,
            description: description
          })
        });
        const data = await res.json();
        if (data.success) {
          showToast('Saved Successfully!', `${description} synchronized to MySQL database.`);
          return true;
        } else {
          alert('Save failed: ' + data.message);
          return false;
        }
      } catch (err) {
        console.error(err);
        alert('Network error while saving settings.');
        return false;
      }
    }

    async function saveRecipesHeroSection() {
      const data = {
        eyebrow: document.getElementById('recHeroEyebrow').value.trim(),
        tagline: document.getElementById('recHeroTagline').value.trim(),
        title_1: document.getElementById('recHeroTitle1').value.trim(),
        title_2: document.getElementById('recHeroTitle2').value.trim(),
        desc: document.getElementById('recHeroDesc').value.trim(),
        bg_image: document.getElementById('recHeroBgUrl').value.trim()
      };
      await saveCmsSetting('recipes_sec_hero', data, 'Recipes Page Hero Banner');
    }

    async function saveRecipesSecretsSection() {
      const data = {
        s1_title: document.getElementById('s1Title').value.trim(),
        s1_desc: document.getElementById('s1Desc').value.trim(),
        s2_title: document.getElementById('s2Title').value.trim(),
        s2_desc: document.getElementById('s2Desc').value.trim(),
        s3_title: document.getElementById('s3Title').value.trim(),
        s3_desc: document.getElementById('s3Desc').value.trim()
      };
      await saveCmsSetting('recipes_sec_secrets', data, 'Recipes Master Chef Secrets');
    }

    // Global CTA saver provided by admin/includes/global-cta-editor.php

    function saveRecipeForm(recipeId) {
      const form = document.getElementById(`form-recipe-${recipeId}`);
      if (!form) return;

      const formData = new FormData(form);
      const payload = {
        action: 'save_recipe',
        id: parseInt(formData.get('id')) || 0,
        title: formData.get('title') ? formData.get('title').trim() : '',
        hindi_title: formData.get('hindi_title') ? formData.get('hindi_title').trim() : '',
        category: formData.get('category'),
        badge: formData.get('badge') ? formData.get('badge').trim() : '100% Pure',
        slug: formData.get('slug') ? formData.get('slug').trim() : '',
        prep_time: formData.get('prep_time') ? formData.get('prep_time').trim() : '10 Mins',
        cook_time: formData.get('cook_time') ? formData.get('cook_time').trim() : '15 Mins',
        time_text: formData.get('time_text') ? formData.get('time_text').trim() : '25 Mins',
        servings: formData.get('servings') ? formData.get('servings').trim() : '4 Servings',
        difficulty: formData.get('difficulty') || 'Easy',
        is_featured: parseInt(formData.get('is_featured')) || 0,
        description: formData.get('description') ? formData.get('description').trim() : '',
        image_url: document.getElementById(`recipeImgUrl_${recipeId}`).value.trim(),
        ingredients: formData.get('ingredients') ? formData.get('ingredients').trim() : '',
        steps: formData.get('steps') ? formData.get('steps').trim() : '',
        pro_tip: formData.get('pro_tip') ? formData.get('pro_tip').trim() : '',
        nutrition: formData.get('nutrition') ? formData.get('nutrition').trim() : ''
      };

      if (!payload.title) {
        alert('Please enter a recipe title.');
        return;
      }

      fetch('api/manage-recipes.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast('Changes Saved!', `"${payload.title}" synchronized to MySQL database.`);
          setTimeout(() => {
            window.location.reload();
          }, 700);
        } else {
          alert('Save failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Network error while saving recipe.');
      });
    }

    function deleteRecipe(recipeId, recipeTitle) {
      if (!confirm(`Are you sure you want to permanently delete "${recipeTitle}"?`)) {
        return;
      }

      fetch('api/manage-recipes.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'delete_recipe', id: recipeId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast('Recipe Deleted', `"${recipeTitle}" removed permanently.`);
          setTimeout(() => {
            window.location.reload();
          }, 600);
        } else {
          alert('Delete failed: ' + (data.message || 'Unknown error'));
        }
      })
      .catch(err => {
        console.error(err);
        alert('Network error while deleting recipe.');
      });
    }

    function showToast(title, msg) {
      const toast = document.getElementById('cmsToast');
      document.getElementById('toastTitle').textContent = title;
      document.getElementById('toastMsg').textContent = msg;
      toast.style.display = 'flex';
      setTimeout(() => {
        toast.style.display = 'none';
      }, 3500);
    }
  </script>

<?php
include 'includes/footer.php';
?>
