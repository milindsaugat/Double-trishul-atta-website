<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — RECIPE DETAILS (100% Dynamic MySQL Integration)
 */
require_once __DIR__ . '/includes/db.php';

$query_param = isset($_GET['recipe']) ? trim($_GET['recipe']) : (isset($_GET['slug']) ? trim($_GET['slug']) : (isset($_GET['id']) ? (int)$_GET['id'] : ''));

$current_recipe = null;
if (!empty($query_param)) {
    if (is_numeric($query_param)) {
        $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE `id` = :id LIMIT 1", ['id' => (int)$query_param]);
    } else {
        $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE `slug` = :slug LIMIT 1", ['slug' => $query_param]);
        if (!$current_recipe) {
            $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE LOWER(`slug`) = LOWER(:slug) LIMIT 1", ['slug' => $query_param]);
        }
        if (!$current_recipe) {
            $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE REPLACE(LOWER(`slug`), '-', '') = REPLACE(LOWER(:slug), '-', '') LIMIT 1", ['slug' => $query_param]);
        }
    }
}

// Fallback to first active recipe if not found
if (!$current_recipe) {
    $current_recipe = db_fetch_one("SELECT * FROM `recipes` ORDER BY `id` ASC LIMIT 1");
}

// If database has no recipes at all, fallback to safe defaults
if (!$current_recipe) {
    $current_recipe = [
        'id' => 1,
        'slug' => 'phulka',
        'title' => 'Mastering the Double Trishul Soft Roti',
        'hindi_title' => 'गरमा-गरम फूली हुई नरम फुल्का रोटी',
        'category' => 'Rotis & Breads',
        'badge' => '100% WHOLE WHEAT',
        'prep_time' => '10 mins',
        'cook_time' => '10 mins',
        'time_text' => '20 Mins',
        'servings' => '4 (makes 8–10 rotis)',
        'difficulty' => 'Easy Level',
        'fiber' => '4g',
        'protein' => '6g',
        'calories' => '120 kcal',
        'image_url' => 'https://images.unsplash.com/photo-1565557623262-b51c2513a641?q=80&w=1200&auto=format&fit=crop',
        'description' => 'Learn the secret to hydration and hand-kneading that make every roti puff with ease using freshly stone-ground wheat flour.',
        'ingredients_json' => json_encode(['2 cups Double Trishul Whole Wheat Chakki Atta', '3/4 cup lukewarm water', '1 tsp Desi Ghee & salt to taste']),
        'steps_json' => json_encode(['Mix flour with water and knead for 6-7 minutes.', 'Rest dough under damp cloth for 15 minutes.', 'Roll into thin circles and toast on hot tawa until puffed!']),
        'chef_tip' => 'Kneading with lukewarm water and resting under a damp cloth creates exceptionally soft rotis.'
    ];
}

// Decode and sanitize Ingredients (remove accidental header rows, split item vs qty cleanly)
$raw_ingredients = !empty($current_recipe['ingredients_json']) ? json_decode($current_recipe['ingredients_json'], true) : [];
if (!is_array($raw_ingredients)) $raw_ingredients = [];
$ingredients = [];
foreach ($raw_ingredients as $ing) {
    if (is_array($ing)) {
        $name = trim((string)($ing['item'] ?? ''));
        $qty  = trim((string)($ing['qty'] ?? ''));
    } else {
        $line = trim((string)$ing);
        if ($line === '' || preg_match('/^Ingredient\s+Quantity$/i', $line)) continue;
        if (strpos($line, ' — ') !== false) {
            list($name, $qty) = explode(' — ', $line, 2);
        } elseif (preg_match('/^(.+?)(?:\t|\s{2,})(.+)$/u', $line, $m)) {
            $name = trim($m[1]);
            $qty  = trim($m[2]);
        } else {
            $name = $line;
            $qty  = '';
        }
    }
    if (trim($name) !== '') {
        $ingredients[] = ['name' => trim($name), 'qty' => trim($qty)];
    }
}

// Decode and sanitize Cooking Steps (remove header rows & duplicate numeric prefixes)
$raw_steps = !empty($current_recipe['steps_json']) ? json_decode($current_recipe['steps_json'], true) : [];
if (!is_array($raw_steps)) $raw_steps = [];
$steps = [];
foreach ($raw_steps as $st) {
    $st_title = is_array($st) ? trim((string)($st['title'] ?? '')) : '';
    $st_body  = is_array($st) ? trim((string)($st['desc'] ?? '')) : trim((string)$st);
    if ($st_body === '' || preg_match('/^Step\s+Cooking\s+Instruction$/i', $st_body)) continue;
    $st_body = preg_replace('/^(?:Step\s*\d+[\:\.\-]?\s*|\d+[\.\)]?\s+)/iu', '', $st_body);
    if (trim($st_body) !== '') {
        $steps[] = ['title' => $st_title, 'desc' => trim($st_body)];
    }
}

$page_title = $current_recipe['title'] . " Recipe — Double Trishul Foods";
$page_desc = $current_recipe['description'];
$page_keywords = "Double Trishul Recipes, " . $current_recipe['title'] . ", Agra Food";

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="dt-rd-page">
  <div class="dt-container" style="max-width: 1180px;">

    <!-- TOP ACTION BAR -->
    <div class="dt-rd-topbar">
      <a href="recipes" class="dt-rd-back-pill">
        <i class="ri-arrow-left-line" aria-hidden="true"></i>
        <span>Back to Recipes</span>
      </a>

      <button type="button" onclick="copyRecipeLink()" class="dt-rd-share-btn" id="shareBtn">
        <i class="ri-share-forward-line" aria-hidden="true"></i>
        <span>Share Recipe</span>
      </button>
    </div>

    <!-- 1. HERO RECIPE SHOWCASE CARD -->
    <section class="dt-rd-hero-card">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6">
          <div class="dt-rd-badges">
            <span class="dt-rd-cat-pill" id="recipe-cat-badge">
              <i class="ri-restaurant-line" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($current_recipe['category']); ?></span>
            </span>
            <span class="dt-rd-staple-pill" id="recipe-pure-badge">
              <?php echo htmlspecialchars($current_recipe['badge'] ?? '100% Pure'); ?>
            </span>
          </div>

          <h1 class="dt-rd-title" id="recipe-title">
            <?php echo htmlspecialchars($current_recipe['title']); ?>
          </h1>

          <?php if (!empty($current_recipe['hindi_title'])): ?>
            <p class="dt-rd-hindi" id="recipe-tagline">
              <?php echo htmlspecialchars($current_recipe['hindi_title']); ?>
            </p>
          <?php endif; ?>

          <p class="dt-rd-desc" id="recipe-desc">
            <?php echo htmlspecialchars($current_recipe['description']); ?>
          </p>

          <!-- Nutrition Strip (Per Serving) -->
          <div class="dt-rd-macros" id="recipe-macros-strip" aria-label="Per serving highlights">
            <div class="dt-rd-macro-box">
              <span class="dt-rd-macro-icon" aria-hidden="true"><i class="ri-leaf-line"></i></span>
              <div>
                <span class="dt-rd-macro-lbl">Fiber</span>
                <strong class="dt-rd-macro-val" id="macro-fiber"><?php echo htmlspecialchars($current_recipe['fiber'] ?? '3g'); ?></strong>
              </div>
            </div>

            <div class="dt-rd-macro-box">
              <span class="dt-rd-macro-icon" aria-hidden="true"><i class="ti ti-wheat"></i></span>
              <div>
                <span class="dt-rd-macro-lbl">Protein</span>
                <strong class="dt-rd-macro-val" id="macro-protein"><?php echo htmlspecialchars($current_recipe['protein'] ?? '6g'); ?></strong>
              </div>
            </div>

            <div class="dt-rd-macro-box">
              <span class="dt-rd-macro-icon" aria-hidden="true"><i class="ri-fire-line"></i></span>
              <div>
                <span class="dt-rd-macro-lbl">Calories</span>
                <strong class="dt-rd-macro-val" id="macro-calories"><?php echo htmlspecialchars($current_recipe['calories'] ?? '210 kcal'); ?></strong>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6">
          <?php if (!empty($current_recipe['image_url'])): ?>
            <div class="dt-rd-media">
              <img src="<?php echo htmlspecialchars($current_recipe['image_url']); ?>" alt="<?php echo htmlspecialchars($current_recipe['title']); ?>">
              <span class="dt-rd-media-veg">
                <span class="dt-recipe-veg-dot" aria-hidden="true"></span>
                <span>100% Pure Vegetarian</span>
              </span>
              <span class="dt-rd-media-tag">
                <?php echo htmlspecialchars($current_recipe['badge'] ?? '100% Pure'); ?>
              </span>
            </div>
          <?php else: ?>
            <div class="dt-rd-media-fallback">
              <i class="ri-restaurant-2-line text-danger" style="font-size: 3rem;"></i>
              <h4 class="mt-2 mb-1" style="font-family: var(--font-display);">Double Trishul Kitchen</h4>
              <p class="small text-muted mb-0">100% Pure Vegetarian Indian Recipe</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- 2. COOKING META STRIP -->
    <section class="dt-rd-meta-strip" aria-label="Preparation summary">
      <div class="dt-rd-meta-cell">
        <span class="dt-rd-meta-icon" aria-hidden="true"><i class="ri-time-line"></i></span>
        <div>
          <span class="dt-rd-meta-lbl">Prep Time</span>
          <span class="dt-rd-meta-val" id="meta-prep-time"><?php echo htmlspecialchars($current_recipe['prep_time'] ?? '10 mins'); ?></span>
        </div>
      </div>

      <div class="dt-rd-meta-cell">
        <span class="dt-rd-meta-icon" aria-hidden="true"><i class="ri-fire-line"></i></span>
        <div>
          <span class="dt-rd-meta-lbl">Cook Time</span>
          <span class="dt-rd-meta-val" id="meta-cook-time"><?php echo htmlspecialchars($current_recipe['cook_time'] ?? '15 mins'); ?></span>
        </div>
      </div>

      <div class="dt-rd-meta-cell">
        <span class="dt-rd-meta-icon" aria-hidden="true"><i class="ri-restaurant-line"></i></span>
        <div>
          <span class="dt-rd-meta-lbl">Servings</span>
          <span class="dt-rd-meta-val" id="meta-servings"><?php echo htmlspecialchars($current_recipe['servings'] ?? '4 Servings'); ?></span>
        </div>
      </div>

      <div class="dt-rd-meta-cell">
        <span class="dt-rd-meta-icon" aria-hidden="true"><i class="ri-bar-chart-2-line"></i></span>
        <div>
          <span class="dt-rd-meta-lbl">Difficulty</span>
          <span class="dt-rd-meta-val" id="meta-difficulty"><?php echo htmlspecialchars($current_recipe['difficulty'] ?? 'Easy Level'); ?></span>
        </div>
      </div>
    </section>

    <!-- 3. INGREDIENTS & COOKING STEPS -->
    <section class="row g-4 mb-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="dt-rd-panel h-100">
          <div class="dt-rd-panel-head">
            <div>
              <span class="dt-rd-panel-eyebrow">Checklist</span>
              <h2 class="dt-rd-panel-title">Ingredients</h2>
              <p class="dt-rd-panel-sub">Everything you need for this preparation</p>
            </div>
            <span class="dt-rd-count-chip"><?php echo count($ingredients); ?> Items</span>
          </div>

          <ul class="dt-rd-ing-list" id="recipe-ingredients-list">
            <?php foreach ($ingredients as $ing): ?>
              <li class="dt-rd-ing-row">
                <span class="dt-rd-ing-name">
                  <span class="dt-rd-ing-dot" aria-hidden="true"></span>
                  <span><?php echo htmlspecialchars($ing['name']); ?></span>
                </span>
                <?php if ($ing['qty'] !== ''): ?>
                  <span class="dt-rd-ing-qty"><?php echo htmlspecialchars($ing['qty']); ?></span>
                <?php endif; ?>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="dt-rd-panel h-100">
          <div class="dt-rd-panel-head">
            <div>
              <span class="dt-rd-panel-eyebrow">Method</span>
              <h2 class="dt-rd-panel-title">Cooking Steps</h2>
              <p class="dt-rd-panel-sub">Follow this clear step-by-step preparation guide</p>
            </div>
            <span class="dt-rd-count-chip"><?php echo count($steps); ?> Steps</span>
          </div>

          <ol class="dt-rd-steps-list" id="recipe-steps-container">
            <?php foreach ($steps as $idx => $step_item): ?>
              <li class="dt-rd-step-row">
                <span class="dt-rd-step-num"><?php echo str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT); ?></span>
                <div class="dt-rd-step-body">
                  <?php if ($step_item['title'] !== ''): ?>
                    <strong class="dt-rd-step-title"><?php echo htmlspecialchars($step_item['title']); ?></strong>
                  <?php endif; ?>
                  <p><?php echo htmlspecialchars($step_item['desc']); ?></p>
                </div>
              </li>
            <?php endforeach; ?>
          </ol>

          <?php if (!empty($current_recipe['chef_tip'])): ?>
            <div class="dt-rd-tip-box">
              <div class="dt-rd-tip-icon" aria-hidden="true">
                <i class="ri-lightbulb-flash-line"></i>
              </div>
              <div>
                <span class="dt-rd-tip-label">Chef's Technique</span>
                <p class="dt-rd-tip-text"><?php echo htmlspecialchars($current_recipe['chef_tip']); ?></p>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

  </div>
</main>

<style>
.dt-rd-page {
  background: linear-gradient(180deg, #FAF5EB 0%, #FCFAF7 100%);
  min-height: 100vh;
  padding: 126px 0 72px;
}

.dt-rd-topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 1rem;
  flex-wrap: wrap;
  margin-bottom: 1.5rem;
}

.dt-rd-back-pill,
.dt-rd-share-btn {
  display: inline-flex;
  align-items: center;
  gap: 0.45rem;
  padding: 0.52rem 1.05rem;
  border-radius: 999px;
  background-color: #FFFFFF;
  border: 1.5px dashed rgba(198, 154, 50, 0.52);
  color: #382A22;
  font-family: var(--font-body);
  font-size: 0.82rem;
  font-weight: 700;
  text-decoration: none;
  cursor: pointer;
  transition: border-color 200ms ease, color 200ms ease, transform 200ms ease;
}

.dt-rd-back-pill:hover,
.dt-rd-share-btn:hover {
  border-color: #C51F2B;
  color: #C51F2B;
  transform: translateY(-1px);
}

.dt-rd-hero-card {
  background-color: #FFFFFF;
  border: 1.5px dashed rgba(198, 154, 50, 0.52);
  border-radius: 24px;
  padding: 2.25rem 2.4rem;
  box-shadow: 0 16px 40px rgba(56, 42, 34, 0.06);
  margin-bottom: 1.35rem;
}

.dt-rd-badges {
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  gap: 0.55rem;
  margin-bottom: 1rem;
}

.dt-rd-cat-pill {
  display: inline-flex;
  align-items: center;
  gap: 0.35rem;
  padding: 0.34rem 0.85rem;
  border-radius: 999px;
  background-color: #FAF4E6;
  border: 1px solid rgba(198, 154, 50, 0.48);
  color: #826217;
  font-size: 0.74rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
}

.dt-rd-staple-pill {
  display: inline-flex;
  align-items: center;
  padding: 0.34rem 0.85rem;
  border-radius: 999px;
  background-color: #FFFFFF;
  border: 1px solid rgba(56, 42, 34, 0.16);
  color: #382A22;
  font-size: 0.76rem;
  font-weight: 700;
}

.dt-rd-title {
  font-family: var(--font-display);
  font-size: clamp(1.75rem, 2.6vw, 2.35rem);
  font-weight: 700;
  line-height: 1.18;
  color: #2C221A;
  margin: 0 0 0.45rem;
}

.dt-rd-hindi {
  font-family: var(--font-hindi);
  font-size: 1.1rem;
  font-weight: 600;
  color: #C51F2B;
  margin: 0 0 0.85rem;
}

.dt-rd-desc {
  font-family: var(--font-body);
  font-size: 0.96rem;
  line-height: 1.68;
  color: #5C4D43;
  margin: 0 0 1.45rem;
}

.dt-rd-macros {
  display: flex;
  flex-wrap: wrap;
  gap: 0.7rem;
}

.dt-rd-macro-box {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  padding: 0.65rem 1rem;
  border-radius: 14px;
  background-color: #FCF9F2;
  border: 1.5px dashed rgba(198, 154, 50, 0.44);
  min-width: 118px;
}

.dt-rd-macro-icon {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background-color: #FFFFFF;
  border: 1px solid rgba(198, 154, 50, 0.36);
  color: #C51F2B;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1rem;
  flex-shrink: 0;
}

.dt-rd-macro-lbl {
  display: block;
  font-size: 0.66rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: #826217;
}

.dt-rd-macro-val {
  font-family: var(--font-body);
  font-size: 0.92rem;
  font-weight: 700;
  color: #2C221A;
}

.dt-rd-media {
  position: relative;
  border-radius: 20px;
  overflow: hidden;
  border: 1.5px dashed rgba(198, 154, 50, 0.48);
  background-color: #FAF4E6;
  aspect-ratio: 4 / 3;
}

.dt-rd-media img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.dt-rd-media-veg {
  position: absolute;
  bottom: 14px;
  left: 14px;
  display: inline-flex;
  align-items: center;
  gap: 0.42rem;
  padding: 0.38rem 0.85rem;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.94);
  color: #2C221A;
  font-size: 0.75rem;
  font-weight: 700;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.14);
}

.dt-rd-media-tag {
  position: absolute;
  top: 14px;
  right: 14px;
  padding: 0.42rem 0.95rem;
  border-radius: 999px;
  background-color: #C51F2B;
  color: #FFFFFF;
  font-size: 0.76rem;
  font-weight: 700;
  box-shadow: 0 6px 16px rgba(197, 31, 43, 0.32);
}

.dt-rd-media-fallback {
  min-height: 300px;
  border-radius: 20px;
  border: 1.5px dashed rgba(198, 154, 50, 0.48);
  background-color: #FAF4E6;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  text-align: center;
  padding: 2rem;
}

.dt-rd-meta-strip {
  display: grid;
  grid-template-columns: repeat(4, minmax(0, 1fr));
  gap: 1rem;
  background-color: #FFFFFF;
  border: 1.5px dashed rgba(198, 154, 50, 0.5);
  border-radius: 18px;
  padding: 1.15rem 1.5rem;
  box-shadow: 0 8px 24px rgba(56, 42, 34, 0.04);
  margin-bottom: 1.5rem;
}

.dt-rd-meta-cell {
  display: flex;
  align-items: center;
  gap: 0.78rem;
}

.dt-rd-meta-cell:not(:last-child) {
  border-right: 1px dashed rgba(198, 154, 50, 0.35);
  padding-right: 1rem;
}

.dt-rd-meta-icon {
  width: 40px;
  height: 40px;
  border-radius: 12px;
  background-color: #FAF4E6;
  border: 1px solid rgba(198, 154, 50, 0.4);
  color: #C51F2B;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.1rem;
  flex-shrink: 0;
}

.dt-rd-meta-lbl {
  display: block;
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: #826217;
}

.dt-rd-meta-val {
  font-size: 0.94rem;
  font-weight: 700;
  color: #2C221A;
}

.dt-rd-panel {
  background-color: #FFFFFF;
  border: 1.5px dashed rgba(198, 154, 50, 0.5);
  border-radius: 22px;
  padding: 2rem;
  box-shadow: 0 10px 28px rgba(56, 42, 34, 0.045);
}

.dt-rd-panel-head {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 1rem;
  padding-bottom: 1.1rem;
  margin-bottom: 1.25rem;
  border-bottom: 1.5px dashed rgba(198, 154, 50, 0.35);
}

.dt-rd-panel-eyebrow {
  display: block;
  font-size: 0.7rem;
  font-weight: 700;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  color: #C51F2B;
  margin-bottom: 0.18rem;
}

.dt-rd-panel-title {
  font-family: var(--font-display);
  font-size: 1.45rem;
  font-weight: 700;
  color: #2C221A;
  margin: 0 0 0.2rem;
}

.dt-rd-panel-sub {
  font-size: 0.85rem;
  color: #7A6A5E;
  margin: 0;
}

.dt-rd-count-chip {
  padding: 0.34rem 0.78rem;
  border-radius: 999px;
  background-color: #FAF4E6;
  border: 1px solid rgba(198, 154, 50, 0.44);
  color: #826217;
  font-size: 0.74rem;
  font-weight: 700;
  white-space: nowrap;
}

.dt-rd-ing-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 0.58rem;
}

.dt-rd-ing-row {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 0.75rem;
  padding: 0.72rem 0.95rem;
  border-radius: 12px;
  background-color: #FCF9F2;
  border: 1px solid rgba(198, 154, 50, 0.24);
}

.dt-rd-ing-name {
  display: flex;
  align-items: center;
  gap: 0.65rem;
  font-size: 0.91rem;
  font-weight: 600;
  color: #2C221A;
}

.dt-rd-ing-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background-color: #C51F2B;
  flex-shrink: 0;
}

.dt-rd-ing-qty {
  padding: 0.22rem 0.65rem;
  border-radius: 999px;
  background-color: #FFFFFF;
  border: 1px solid rgba(198, 154, 50, 0.4);
  color: #6B5114;
  font-size: 0.78rem;
  font-weight: 700;
  white-space: nowrap;
}

.dt-rd-steps-list {
  list-style: none;
  margin: 0;
  padding: 0;
  display: flex;
  flex-direction: column;
  gap: 1.05rem;
}

.dt-rd-step-row {
  display: flex;
  align-items: flex-start;
  gap: 0.95rem;
  padding-bottom: 1rem;
  border-bottom: 1px dashed rgba(198, 154, 50, 0.28);
}

.dt-rd-step-row:last-child {
  padding-bottom: 0;
  border-bottom: none;
}

.dt-rd-step-num {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background-color: #FAF4E6;
  border: 1.5px solid rgba(198, 154, 50, 0.55);
  color: #826217;
  font-family: var(--font-display);
  font-size: 0.82rem;
  font-weight: 700;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.dt-rd-step-body {
  font-size: 0.94rem;
  line-height: 1.68;
  color: #382A22;
}

.dt-rd-step-body p {
  margin: 0;
}

.dt-rd-step-title {
  display: block;
  color: #C51F2B;
  margin-bottom: 0.2rem;
}

.dt-rd-tip-box {
  margin-top: 1.45rem;
  padding: 1.05rem 1.2rem;
  border-radius: 16px;
  background-color: #FAF4E6;
  border: 1.5px dashed rgba(198, 154, 50, 0.62);
  display: flex;
  align-items: flex-start;
  gap: 0.88rem;
}

.dt-rd-tip-icon {
  width: 38px;
  height: 38px;
  border-radius: 10px;
  background-color: #FFFFFF;
  border: 1px solid rgba(198, 154, 50, 0.45);
  color: #C51F2B;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  font-size: 1.15rem;
  flex-shrink: 0;
}

.dt-rd-tip-label {
  display: block;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  color: #826217;
  margin-bottom: 0.2rem;
}

.dt-rd-tip-text {
  font-size: 0.88rem;
  line-height: 1.62;
  color: #4A3D34;
  margin: 0;
}

@media (max-width: 991px) {
  .dt-rd-hero-card,
  .dt-rd-panel {
    padding: 1.6rem 1.4rem;
  }

  .dt-rd-meta-strip {
    grid-template-columns: repeat(2, minmax(0, 1fr));
  }

  .dt-rd-meta-cell:nth-child(2) {
    border-right: none;
    padding-right: 0;
  }
}

@media (max-width: 575px) {
  .dt-rd-page {
    padding-top: 106px;
  }

  .dt-rd-meta-strip {
    grid-template-columns: 1fr;
  }

  .dt-rd-meta-cell:not(:last-child) {
    border-right: none;
    border-bottom: 1px dashed rgba(198, 154, 50, 0.35);
    padding-right: 0;
    padding-bottom: 0.85rem;
  }
}
</style>

<script>
function copyRecipeLink() {
  navigator.clipboard.writeText(window.location.href);
  const btn = document.getElementById('shareBtn');
  if (btn) {
    btn.innerHTML = `<i class="ri-checkbox-circle-fill" style="color:#2E7D32;"></i> <span>Link Copied</span>`;
    setTimeout(() => {
      btn.innerHTML = `<i class="ri-share-forward-line"></i> <span>Share Recipe</span>`;
    }, 2000);
  }
}
</script>

<?php
include 'includes/footer.php';
?>