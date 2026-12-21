<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — MASTER RECIPE DETAIL PAGE CMS STUDIO
 * Complete 6-Section On-Page Editor Listing 100% of All Recipe Detail Page Sections (Zero Popups / Modals)
 * Full Dynamic MySQL Synchronization + Interactive Image Dropzones & Instant Physical File Management
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Recipe Detail Page Studio";
$admin_current = 'recipe-detail-cms.php';

// Fetch all recipes from MySQL
$recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC");
$total_recipes = count($recipes);

// Active recipe from URL parameter ?id= or default to 1st recipe
$active_id = isset($_GET['id']) ? intval($_GET['id']) : ($recipes[0]['id'] ?? 1);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <!-- ========================================================================
       MAIN RECIPE DETAIL STUDIO CONTENT AREA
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
            🍲 Recipe Detail Page Studio — All 4 Sections
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Complete on-page editor for recipe showcase, cooking timings, ingredients, steps, and chef technique.</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="switchToRecipeTab('pane-new-recipe')">
          <i class="ri-add-line"></i> + Create New Recipe
        </button>
        <a href="recipes-cms.php" class="dt-action-btn">
          <i class="ri-restaurant-fill"></i> Recipes Manager
        </a>
        <a href="../recipes.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> Live Recipes ↗
        </a>
      </div>
    </header>

    <!-- Horizontal Sticky Recipe Navigator Tabs -->
    <nav class="dt-cms-section-nav" id="recipeDetailNav">
      <?php foreach ($recipes as $idx => $r): ?>
        <?php 
          $isActive = ($r['id'] == $active_id || ($idx === 0 && empty($_GET['id'])));
        ?>
        <a href="javascript:void(0)" class="dt-cms-tab-btn <?php echo $isActive ? 'active' : ''; ?>" data-target="pane-rec-<?php echo $r['id']; ?>">
          <i class="ri-restaurant-line text-warning"></i> <?php echo ($idx + 1) . '. ' . htmlspecialchars($r['title']); ?>
        </a>
      <?php endforeach; ?>

      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="pane-new-recipe" style="border-color: var(--dt-red); color: var(--dt-red); font-weight: 800;">
        <i class="ri-add-circle-fill text-danger"></i> + Add New Recipe
      </a>
    </nav>

    <!-- Main Content Container -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           INDIVIDUAL RECIPE DETAIL STUDIOS (1 Complete On-Page Suite per Recipe)
           ==================================================================== -->
      <?php foreach ($recipes as $idx => $r): ?>
        <?php
          $isActive = ($r['id'] == $active_id || ($idx === 0 && empty($_GET['id'])));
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

          $chef_tip_val = $r['chef_tip'] ?? $r['pro_tip'] ?? '';
        ?>
        <div class="dt-cms-pane <?php echo $isActive ? 'active' : ''; ?>" id="pane-rec-<?php echo $r['id']; ?>">
          
          <form id="form-recipe-<?php echo $r['id']; ?>" onsubmit="event.preventDefault(); saveRecipeForm(<?php echo $r['id']; ?>);">
            <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
            <input type="hidden" name="image_url" id="recipeImgUrl_<?php echo $r['id']; ?>" value="<?php echo htmlspecialchars($r['image_url'] ?? ''); ?>">

            <!-- ================================================================
                 SECTION 1: HERO RECIPE SHOWCASE, DISH PHOTO & MACROS
                 ================================================================ -->
            <div class="dt-cms-section-box mb-4">
              <div class="dt-cms-section-header">
                <div>
                  <span class="dt-studio-badge is-brand"><i class="ri-restaurant-fill"></i> Section 1: Hero Showcase & Dish Visual</span>
                  <h3 class="dt-admin-card-title mt-2"><?php echo htmlspecialchars($r['title']); ?> <span class="text-danger small fw-normal">(<?php echo htmlspecialchars($r['hindi_title']); ?>)</span></h3>
                  <p class="text-muted small mb-0">Edit top headline, Hindi title, dish photograph, and 3 key macro nutrition badges.</p>
                </div>
                <div class="d-flex gap-2 align-items-center flex-wrap">
                  <a href="../recipe-detail.php?recipe=<?php echo urlencode($r['slug']); ?>" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
                    <i class="ri-external-link-line"></i> View Live Page ↗
                  </a>
                  <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                    <i class="ri-save-3-line"></i> 💾 Save "<?php echo htmlspecialchars($r['title']); ?>"
                  </button>
                </div>
              </div>

              <div class="row g-4">
                <!-- Left: Dish Photo Dropzone & 3 Macros -->
                <div class="col-lg-5">
                  <div class="dt-direct-card p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <span class="dt-section-eyebrow is-gold mb-3">
                      <i class="ri-image-line me-1"></i> Dish Photography & Macros
                    </span>

                    <div class="mb-3">
                      <label class="form-label fw-bold">
                        <span>Appetizing Recipe Photo *</span>
                        <span class="dt-field-hint">High-res JPG/PNG</span>
                      </label>
                      <div class="dt-upload-box" onclick="triggerFileInputDirect(this)" style="background: radial-gradient(circle at center, #FFFFFF 0%, #FAF6F0 100%);">
                        <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                        <div class="dt-upload-preview-wrap" style="height: 220px; background: transparent; border: none;">
                          <?php if (!empty($r['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars(admin_img_src($r['image_url'])); ?>" class="dt-upload-preview-img recipe-img-preview" alt="Dish Preview" style="object-fit: cover; border-radius: 10px;">
                          <?php else: ?>
                            <div class="dt-upload-placeholder">
                              <i class="ri-restaurant-2-line text-danger" style="font-size: 3rem;"></i>
                              <span class="fw-bold mt-2 text-dark">Click or Drag & Drop Dish Photo</span>
                              <small class="text-muted">Appetizing recipe photography</small>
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

                    <!-- 3 Macro Pills (Frontend Style) -->
                    <label class="form-label fw-bold mb-2">3 Header Macro Badges</label>
                    <div class="row g-2">
                      <div class="col-4">
                        <div class="dt-macro-pill-item">
                          <div class="dt-macro-pill-lbl">Fiber</div>
                          <input type="text" class="form-control form-control-sm text-center fw-bold mt-1" name="fiber" value="<?php echo htmlspecialchars($r['fiber'] ?? '4g'); ?>" placeholder="4g" style="color: var(--dt-red); font-family: var(--font-num);">
                        </div>
                      </div>
                      <div class="col-4">
                        <div class="dt-macro-pill-item">
                          <div class="dt-macro-pill-lbl">Protein</div>
                          <input type="text" class="form-control form-control-sm text-center fw-bold mt-1" name="protein" value="<?php echo htmlspecialchars($r['protein'] ?? '6g'); ?>" placeholder="6g" style="color: var(--dt-red); font-family: var(--font-num);">
                        </div>
                      </div>
                      <div class="col-4">
                        <div class="dt-macro-pill-item">
                          <div class="dt-macro-pill-lbl">Calories</div>
                          <input type="text" class="form-control form-control-sm text-center fw-bold mt-1" name="calories" value="<?php echo htmlspecialchars($r['calories'] ?? '120 kcal'); ?>" placeholder="120 kcal" style="color: var(--dt-red); font-family: var(--font-num);">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Right: Title, Category & Descriptions -->
                <div class="col-lg-7">
                  <div class="dt-direct-card p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                      <span class="dt-section-eyebrow is-gold mb-0">
                        <i class="ri-restaurant-line"></i> Recipe Overview
                      </span>
                      <span class="badge" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); font-weight: 700;">
                        <?php echo htmlspecialchars($r['category'] ?? 'Rotis & Breads'); ?>
                      </span>
                    </div>

                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label fw-bold">Recipe Title (English) *</label>
                        <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($r['title']); ?>" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700;" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label fw-bold">Hindi Title (हिंदी नाम) *</label>
                        <input type="text" class="form-control" name="hindi_title" value="<?php echo htmlspecialchars($r['hindi_title']); ?>" style="font-family: var(--font-hindi); color: var(--dt-red); font-weight: 700;" required>
                      </div>
                      <div class="col-md-6">
                        <label class="form-label fw-bold">Category *</label>
                        <?php
                          $rec_cat_opts = ['Rotis & Breads', 'Breakfast & Snacks', 'Dals & Curries', 'Dinner', 'Sweets & Desserts'];
                          if (!empty($r['category']) && !in_array($r['category'], $rec_cat_opts, true)) {
                              $rec_cat_opts[] = $r['category'];
                          }
                        ?>
                        <select class="form-select" name="category">
                          <?php foreach ($rec_cat_opts as $rc_opt): ?>
                            <option value="<?php echo htmlspecialchars($rc_opt); ?>" <?php echo ($r['category'] == $rc_opt) ? 'selected' : ''; ?>><?php echo htmlspecialchars($rc_opt); ?></option>
                          <?php endforeach; ?>
                        </select>
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-bold">Hero Ribbon Tag</label>
                        <input type="text" class="form-control" name="badge" value="<?php echo htmlspecialchars($r['badge']); ?>" placeholder="100% Whole Wheat">
                      </div>
                      <div class="col-md-3">
                        <label class="form-label fw-bold">
                          <span>URL Slug *</span>
                        </label>
                        <input type="text" class="form-control" name="slug" value="<?php echo htmlspecialchars($r['slug']); ?>" required placeholder="aloo-paratha">
                      </div>
                      <div class="col-12">
                        <label class="form-label fw-bold">
                          <span>Short Description *</span>
                          <span class="dt-field-hint">Featured under recipe title</span>
                        </label>
                        <textarea class="form-control" name="description" rows="3" required style="line-height: 1.65;"><?php echo htmlspecialchars($r['description']); ?></textarea>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- ================================================================
                 SECTION 2: COOKING META STRIP (TIMINGS & PORTIONS)
                 ================================================================ -->
            <div class="dt-cms-section-box mb-4">
              <div class="dt-cms-section-header">
                <div>
                  <span class="dt-studio-badge is-gold"><i class="ri-time-line"></i> Section 2: Cooking Timings & Portions</span>
                  <h4 class="dt-admin-card-title mt-2">Prep Time, Cook Time, Servings & Difficulty</h4>
                  <p class="text-muted small mb-0">Shown in the 4-column white info strip on the recipe detail page.</p>
                </div>
              </div>
              <div class="row g-3">
                <div class="col-md col-6">
                  <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <label class="form-label fw-bold"><i class="ri-time-line text-warning me-1"></i> Prep Time</label>
                    <input type="text" class="form-control" name="prep_time" value="<?php echo htmlspecialchars($r['prep_time']); ?>" placeholder="10 mins" style="font-weight: 600;">
                  </div>
                </div>
                <div class="col-md col-6">
                  <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <label class="form-label fw-bold"><i class="ri-time-line text-danger me-1"></i> Cook Time</label>
                    <input type="text" class="form-control" name="cook_time" value="<?php echo htmlspecialchars($r['cook_time']); ?>" placeholder="15 mins" style="font-weight: 600;">
                  </div>
                </div>
                <div class="col-md col-6">
                  <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <label class="form-label fw-bold"><i class="ri-timer-2-line text-danger me-1"></i> Card Total Time</label>
                    <input type="text" class="form-control" name="time_text" value="<?php echo htmlspecialchars($r['time_text'] ?? '25 Mins'); ?>" placeholder="25 Mins" style="font-weight: 600;">
                  </div>
                </div>
                <div class="col-md col-6">
                  <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <label class="form-label fw-bold"><i class="ri-restaurant-line text-warning me-1"></i> Servings</label>
                    <input type="text" class="form-control" name="servings" value="<?php echo htmlspecialchars($r['servings']); ?>" placeholder="4 Servings" style="font-weight: 600;">
                  </div>
                </div>
                <div class="col-md col-12">
                  <div class="dt-direct-card p-3 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <label class="form-label fw-bold"><i class="ri-user-star-line text-primary me-1"></i> Difficulty Level</label>
                    <select class="form-select" name="difficulty" style="font-weight: 600;">
                      <option value="Easy Level" <?php echo (stripos($r['difficulty'], 'easy') !== false) ? 'selected' : ''; ?>>Easy Level</option>
                      <option value="Medium Level" <?php echo (stripos($r['difficulty'], 'medium') !== false) ? 'selected' : ''; ?>>Medium Level</option>
                      <option value="Chef Level" <?php echo (stripos($r['difficulty'], 'chef') !== false) ? 'selected' : ''; ?>>Chef Level</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>

            <!-- ================================================================
                 SECTION 3: INGREDIENTS LIST & COOKING INSTRUCTIONS
                 ================================================================ -->
            <div class="dt-cms-section-box mb-4">
              <div class="dt-cms-section-header">
                <div>
                  <span class="dt-studio-badge is-brand"><i class="ti ti-receipt"></i> Section 3: Ingredients & Step-by-Step Instructions</span>
                  <h4 class="dt-admin-card-title mt-2">Kitchen Ingredients & Detailed Cooking Steps</h4>
                  <p class="text-muted small mb-0">Left: Ingredients list with bullet markers. Right: Numbered step-by-step method.</p>
                </div>
              </div>
              <div class="row g-4">
                <div class="col-md-5">
                  <div class="dt-direct-card p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <span class="dt-section-eyebrow is-gold mb-3">
                      <i class="ri-list-check-2 me-1"></i> Kitchen Ingredients
                    </span>
                    <label class="form-label fw-bold">
                      <span>Ingredients List (One item per line)</span>
                      <span class="dt-field-hint">e.g. 2 cups Chakki Atta</span>
                    </label>
                    <textarea class="form-control" name="ingredients" rows="8" placeholder="2 cups Double Trishul Whole Wheat Chakki Atta&#10;3/4 cup lukewarm water&#10;1/2 tsp Himalayan salt&#10;1 tsp pure Desi Ghee" style="line-height: 1.7;"><?php echo htmlspecialchars($ing_text); ?></textarea>
                  </div>
                </div>
                <div class="col-md-7">
                  <div class="dt-direct-card p-4 h-100" style="background: #FFFFFF; border: 1.5px dashed var(--dt-gold-border);">
                    <span class="dt-section-eyebrow is-gold mb-3">
                      <i class="ri-knife-line me-1"></i> Step-by-Step Cooking Steps
                    </span>
                    <label class="form-label fw-bold">
                      <span>Cooking Steps (One step per line)</span>
                      <span class="dt-field-hint">Numbered automatically</span>
                    </label>
                    <textarea class="form-control" name="steps" rows="8" placeholder="Combine Double Trishul whole wheat flour and salt in a wide parat.&#10;Gradually pour lukewarm water and knead to a soft, pliable dough.&#10;Cover with a damp muslin cloth and let rest for 15 minutes.&#10;Divide into smooth round balls, roll evenly, and cook on hot tawa until fully puffed." style="line-height: 1.7;"><?php echo htmlspecialchars($step_text); ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <!-- ================================================================
                 SECTION 4: MASTER CHEF SECRET TECHNIQUE CALLOUT
                 ================================================================ -->
            <div class="dt-cms-section-box mb-4">
              <div class="dt-cms-section-header">
                <div>
                  <span class="dt-studio-badge is-chef"><i class="ri-lightbulb-flash-line"></i> Section 4: Master Chef Secret Technique</span>
                  <h4 class="dt-admin-card-title mt-2">Chef's Secret Technique Callout Box</h4>
                  <p class="text-muted small mb-0">Golden callout box displayed directly below the cooking steps on live recipe page.</p>
                </div>
              </div>
              <div class="dt-wisdom-admin-card is-chef p-4">
                <span class="dt-section-eyebrow mb-3" style="background: #FEF3C7; color: #92400E; border-color: #FCD34D;">
                  <i class="ri-restaurant-2-line me-1"></i> Master Chef Secret Pro Tip
                </span>
                <label class="form-label fw-bold">
                  <span>Pro Technique / Dough Hydration Secret</span>
                  <span class="dt-field-hint">Appears in golden callout box</span>
                </label>
                <textarea class="form-control" name="chef_tip" rows="3" placeholder="Kneading with lukewarm water and resting under a damp cloth creates exceptionally soft rotis that stay tender all day." style="line-height: 1.65;"><?php echo htmlspecialchars($chef_tip_val); ?></textarea>
              </div>
            </div>

            <!-- ================================================================
                 BOTTOM ACTIONS BAR
                 ================================================================ -->
            <div class="d-flex justify-content-between align-items-center pt-3 border-top mt-4 flex-wrap gap-2">
              <button type="button" class="dt-action-btn" style="background: #FEE2E2; color: #DC2626; border-color: #FCA5A5;" onclick="deleteRecipe(<?php echo $r['id']; ?>, '<?php echo addslashes($r['title']); ?>')">
                <i class="ri-delete-bin-line"></i> Delete Recipe
              </button>
              <div class="d-flex gap-2">
                <a href="../recipe-detail.php?recipe=<?php echo urlencode($r['slug']); ?>" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
                  <i class="ri-external-link-line"></i> View Live Page ↗
                </a>
                <button type="submit" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                  <i class="ri-save-3-line"></i> 💾 Save All Changes for "<?php echo htmlspecialchars($r['title']); ?>"
                </button>
              </div>
            </div>

          </form>
        </div>
      <?php endforeach; ?>

      <!-- ====================================================================
           PANE NEW: CREATE NEW RECIPE PANE
           ==================================================================== -->
      <div class="dt-cms-pane" id="pane-new-recipe">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-studio-badge is-brand"><i class="ri-add-circle-fill"></i> New Recipe Studio</span>
              <h3 class="dt-admin-card-title mt-2">Create New Heritage Kitchen Recipe</h3>
              <p class="text-muted small mb-0">Fill in ingredients, step-by-step instructions, and photo to publish immediately.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveRecipeForm(0)">
              <i class="ri-save-3-line"></i> 💾 Publish New Recipe
            </button>
          </div>

          <form id="form-recipe-0" onsubmit="event.preventDefault(); saveRecipeForm(0);">
            <input type="hidden" name="id" value="0">
            <input type="hidden" name="image_url" id="recipeImgUrl_0" value="">

            <div class="row g-4">
              <div class="col-lg-5">
                <div class="dt-direct-card p-4">
                  <span class="dt-card-subtitle-badge bg-danger text-white mb-3">
                    <i class="ri-image-line me-1"></i> Dish Photo & Timings
                  </span>

                  <div class="mb-3">
                    <label class="form-label">
                      <span>Recipe Dish Photo *</span>
                      <span class="dt-field-hint">JPG/PNG</span>
                    </label>
                    <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                      <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                      <div class="dt-upload-preview-wrap" style="height: 220px;">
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
                        <option value="Easy Level">Easy Level</option>
                        <option value="Medium Level">Medium Level</option>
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
                <div class="dt-direct-card p-4 mb-3">
                  <span class="dt-card-subtitle-badge bg-warning text-dark mb-3">
                    <i class="ri-text me-1"></i> Titles & Marketing Copy
                  </span>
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

                <div class="dt-direct-card p-4 mb-3">
                  <span class="dt-card-subtitle-badge bg-danger text-white mb-3">
                    <i class="ti ti-receipt me-1"></i> Ingredients & Instructions
                  </span>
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
                      <textarea class="form-control" name="chef_tip" rows="2">Rest batter for 5 minutes before cooking for maximum crispiness.</textarea>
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

    function switchToRecipeTab(paneId) {
      const btn = document.querySelector(`.dt-cms-tab-btn[data-target="${paneId}"]`);
      if (btn) btn.click();
    }

    // Direct Image Upload Trigger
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
      formData.append('prefix', `recipe_${recipeId}`);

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
        prep_time: formData.get('prep_time') ? formData.get('prep_time').trim() : '10 mins',
        cook_time: formData.get('cook_time') ? formData.get('cook_time').trim() : '10 mins',
        time_text: formData.get('time_text') ? formData.get('time_text').trim() : '20 Mins',
        servings: formData.get('servings') ? formData.get('servings').trim() : '4 Servings',
        difficulty: formData.get('difficulty') || 'Easy Level',
        fiber: formData.get('fiber') ? formData.get('fiber').trim() : '4g',
        protein: formData.get('protein') ? formData.get('protein').trim() : '6g',
        calories: formData.get('calories') ? formData.get('calories').trim() : '120 kcal',
        is_featured: parseInt(formData.get('is_featured')) || 1,
        description: formData.get('description') ? formData.get('description').trim() : '',
        image_url: document.getElementById(`recipeImgUrl_${recipeId}`).value.trim(),
        ingredients: formData.get('ingredients') ? formData.get('ingredients').trim() : '',
        steps: formData.get('steps') ? formData.get('steps').trim() : '',
        chef_tip: formData.get('chef_tip') ? formData.get('chef_tip').trim() : ''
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
            window.location.href = 'recipe-detail-cms.php';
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
