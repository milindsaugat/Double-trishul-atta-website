<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — RECIPE DETAIL PAGE (Red & White v2 Edition)
 * Unified design system: home-2.css + v2-pages.css + v2-header.php + v2-footer.php
 * 100% Pure Vegetarian · DM Sans + Inter · Lucide Icons · Zero WhatsApp · Zero Product Detail Links
 */
require_once __DIR__ . '/includes/db.php';

$query_param = isset($_GET['recipe']) ? trim((string)$_GET['recipe'])
    : (isset($_GET['slug']) ? trim((string)$_GET['slug'])
    : (isset($_GET['id']) ? trim((string)$_GET['id']) : ''));

$current_recipe = null;
if (is_db_connected() && $query_param !== '') {
    if (ctype_digit($query_param)) {
        $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE `id` = :id LIMIT 1", ['id' => (int)$query_param]);
    } else {
        $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE `slug` = :s LIMIT 1", ['s' => $query_param]);
        if (!$current_recipe) {
            $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE LOWER(`slug`) = LOWER(:s) LIMIT 1", ['s' => $query_param]);
        }
        if (!$current_recipe) {
            $current_recipe = db_fetch_one("SELECT * FROM `recipes` WHERE REPLACE(LOWER(`slug`), '-', '') = REPLACE(LOWER(:s), '-', '') LIMIT 1", ['s' => $query_param]);
        }
    }
}
if (!$current_recipe && is_db_connected()) {
    $current_recipe = db_fetch_one("SELECT * FROM `recipes` ORDER BY `id` ASC LIMIT 1");
}

// Safe fallback if DB unavailable
if (!$current_recipe) {
    $current_recipe = [
        'id' => 17,
        'slug' => 'double-trishul-poha',
        'title' => 'Double Trishul Poha',
        'hindi_title' => 'स्वादिष्ट कांदा पोहा',
        'category' => 'Breakfast & Snacks',
        'badge' => 'Pure Vegetarian',
        'prep_time' => '10 Mins',
        'cook_time' => '10 Mins',
        'time_text' => '20 Mins',
        'servings' => '4 Servings',
        'difficulty' => 'Easy',
        'image_url' => 'uploads/cms/rec2-poha.jpg',
        'description' => 'Light, fluffy morning poha tossed with mustard seeds, curry leaves, roasted peanuts, onions and fresh lemon.',
        'ingredients_json' => json_encode([
            ['item' => 'Double Trishul Poha', 'qty' => '2 cups'],
            ['item' => 'Finely chopped onion', 'qty' => '1 medium'],
            ['item' => 'Roasted peanuts', 'qty' => '1/4 cup'],
            ['item' => 'Mustard seeds & curry leaves', 'qty' => '1 tsp + 8–10 leaves'],
            ['item' => 'Turmeric, salt & green chilli', 'qty' => 'To taste'],
            ['item' => 'Fresh lemon juice & coriander', 'qty' => '1 tbsp + garnish'],
        ]),
        'steps_json' => json_encode([
            'Rinse Double Trishul Poha gently in a colander and let it drain for 5 minutes until soft.',
            'Heat oil in a kadhai, crackle mustard seeds, add curry leaves, green chilli and peanuts.',
            'Add chopped onion and saute until soft, then stir in turmeric and salt.',
            'Fold in the drained poha on low flame, cover for 2 minutes, finish with lemon juice and coriander.',
        ]),
        'chef_tip' => 'Sprinkle a tablespoon of water while steaming covered so every flake stays soft and separate.',
    ];
}

// Parse & sanitize ingredients
$raw_ingredients = !empty($current_recipe['ingredients_json']) ? json_decode((string)$current_recipe['ingredients_json'], true) : [];
if (!is_array($raw_ingredients)) $raw_ingredients = [];
$ingredients = [];
foreach ($raw_ingredients as $ing) {
    if (is_array($ing)) {
        $name = trim((string)($ing['item'] ?? $ing['name'] ?? ''));
        $qty  = trim((string)($ing['qty'] ?? $ing['quantity'] ?? ''));
    } else {
        $line = trim((string)$ing);
        if ($line === '' || preg_match('/^Ingredient\s+Quantity$/i', $line)) continue;
        if (strpos($line, ' — ') !== false) {
            [$name, $qty] = explode(' — ', $line, 2);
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

// Parse & sanitize cooking steps
$raw_steps = !empty($current_recipe['steps_json']) ? json_decode((string)$current_recipe['steps_json'], true) : [];
if (!is_array($raw_steps)) $raw_steps = [];
$steps = [];
foreach ($raw_steps as $st) {
    $st_title = is_array($st) ? trim((string)($st['title'] ?? '')) : '';
    $st_body  = is_array($st) ? trim((string)($st['desc'] ?? $st['instruction'] ?? '')) : trim((string)$st);
    if ($st_body === '' || preg_match('/^Step\s+Cooking\s+Instruction$/i', $st_body)) continue;
    $st_body = preg_replace('/^(?:Step\s*\d+[\:\.\-]?\s*|\d+[\.\)]?\s+)/iu', '', $st_body);
    if (trim($st_body) !== '') {
        $steps[] = ['title' => $st_title, 'desc' => trim($st_body)];
    }
}

// Related recipes (strictly excluding current)
$related_recipes = [];
if (is_db_connected()) {
    $related_recipes = db_fetch_all(
        "SELECT `slug`, `title`, `category`, `prep_time`, `cook_time`, `image_url` FROM `recipes` WHERE `id` != :id ORDER BY `id` ASC LIMIT 3",
        ['id' => (int)($current_recipe['id'] ?? 0)]
    );
}

$rec_img = trim((string)($current_recipe['image_url'] ?? ''));
$rec_img_src = $rec_img;
if ($rec_img !== '' && strpos($rec_img, 'http') !== 0 && is_file(__DIR__ . '/' . ltrim($rec_img, '/'))) {
    $rec_img_src = $rec_img . '?v=' . filemtime(__DIR__ . '/' . ltrim($rec_img, '/'));
}

$site_contact = get_site_contact();
$h2_css_ver = is_file(__DIR__ . '/assets/css/home-2.css')   ? filemtime(__DIR__ . '/assets/css/home-2.css')   : time();
$vp_css_ver = is_file(__DIR__ . '/assets/css/v2-pages.css') ? filemtime(__DIR__ . '/assets/css/v2-pages.css') : time();
$vp_js_ver  = is_file(__DIR__ . '/assets/js/v2-pages.js')   ? filemtime(__DIR__ . '/assets/js/v2-pages.js')   : time();

$meta_stats = array_filter([
    ['icon' => 'clock',     'label' => 'Prep Time',  'val' => trim((string)($current_recipe['prep_time'] ?? ''))],
    ['icon' => 'flame',     'label' => 'Cook Time',  'val' => trim((string)($current_recipe['cook_time'] ?? ''))],
    ['icon' => 'users',     'label' => 'Servings',   'val' => trim((string)($current_recipe['servings'] ?? ''))],
    ['icon' => 'chef-hat',  'label' => 'Difficulty', 'val' => trim((string)($current_recipe['difficulty'] ?? 'Easy'))],
], static fn($m) => $m['val'] !== '');

$nutr_stats = array_filter([
    ['label' => 'Calories', 'val' => trim((string)($current_recipe['calories'] ?? ''))],
    ['label' => 'Protein',  'val' => trim((string)($current_recipe['protein'] ?? ''))],
    ['label' => 'Fiber',    'val' => trim((string)($current_recipe['fiber'] ?? ''))],
], static fn($m) => $m['val'] !== '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($current_recipe['title']); ?> Recipe — Double Trishul Foods</title>
  <meta name="description" content="<?php echo htmlspecialchars(mb_substr(trim((string)($current_recipe['description'] ?? '')), 0, 155)); ?>">
  <meta name="theme-color" content="#C51F2B">
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/v2-pages.css?v=<?php echo $vp_css_ver; ?>">
</head>
<body class="h2-body">
  <a href="#rd-body" class="h2-skip-link">Skip to recipe steps</a>

<?php
  $v2_active = 'recipes';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="rd-main">
    <!-- 1. TOP BAR + EDITORIAL HERO SPLIT -->
    <section class="rd-hero-sec">
      <div class="h2-container">
        <div class="rd-topbar">
          <a href="recipes" class="rd-back-pill">
            <i data-lucide="arrow-left" width="15" height="15" aria-hidden="true"></i>
            <span>Back to All Recipes</span>
          </a>
          <div class="rd-topbar-actions">
            <button type="button" class="rd-action-pill" id="rdPrintBtn">
              <i data-lucide="printer" width="15" height="15" aria-hidden="true"></i>
              <span>Print</span>
            </button>
            <button type="button" class="rd-action-pill" id="rdShareBtn">
              <i data-lucide="share-2" width="15" height="15" aria-hidden="true"></i>
              <span>Share Recipe</span>
            </button>
          </div>
        </div>

        <div class="rd-hero-grid">
          <div class="rd-hero-copy">
            <div class="rd-badges">
              <span class="h2-eyebrow vp-hero-eyebrow">
                <i data-lucide="utensils" width="13" height="13" aria-hidden="true"></i>
                <span><?php echo htmlspecialchars($current_recipe['category'] ?? 'Kitchen Recipe'); ?></span>
              </span>
              <span class="rd-veg-pill">Pure Vegetarian</span>
            </div>

            <h1 class="vp-hero-title rd-title"><?php echo htmlspecialchars($current_recipe['title']); ?></h1>
            <?php if (!empty($current_recipe['description'])): ?>
              <p class="vp-hero-desc rd-desc"><?php echo htmlspecialchars($current_recipe['description']); ?></p>
            <?php endif; ?>

            <?php if (!empty($meta_stats)): ?>
              <div class="rd-meta-grid" aria-label="Recipe Details">
                <?php foreach ($meta_stats as $ms): ?>
                  <div class="rd-meta-card">
                    <span class="rd-meta-icon" aria-hidden="true"><i data-lucide="<?php echo $ms['icon']; ?>" width="18" height="18"></i></span>
                    <div>
                      <span class="rd-meta-label"><?php echo htmlspecialchars($ms['label']); ?></span>
                      <strong class="rd-meta-val"><?php echo htmlspecialchars($ms['val']); ?></strong>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="vp-hero-actions">
              <a href="#rd-body" class="h2-btn h2-btn-red">
                <span>Start Cooking</span>
                <i data-lucide="arrow-down" width="16" height="16" aria-hidden="true"></i>
              </a>
              <a href="products" class="h2-btn h2-btn-outline">Browse Our Products</a>
            </div>
          </div>

          <div class="rd-hero-media">
            <?php if ($rec_img_src !== ''): ?>
              <img src="<?php echo htmlspecialchars($rec_img_src); ?>"
                   alt="<?php echo htmlspecialchars($current_recipe['title']); ?>"
                   width="1200" height="800" fetchpriority="high" decoding="async">
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. INGREDIENTS + STEP-BY-STEP METHOD -->
    <section class="vp-sec is-tint" id="rd-body">
      <div class="h2-container">
        <div class="rd-content-grid">
          <!-- Ingredients Sidebar -->
          <aside class="rd-ing-card" aria-label="Ingredients">
            <div class="rd-card-head">
              <span class="vp-icon-box" aria-hidden="true"><i data-lucide="shopping-basket" width="20" height="20"></i></span>
              <div>
                <h2 class="rd-card-h">Ingredients</h2>
                <span class="rd-card-sub">Tap to check off as you prep</span>
              </div>
            </div>

            <?php if (!empty($ingredients)): ?>
              <ul class="rd-ing-list">
                <?php foreach ($ingredients as $i => $ing): ?>
                  <li>
                    <label class="rd-ing-item">
                      <input type="checkbox" class="rd-ing-check">
                      <span class="rd-ing-name"><?php echo htmlspecialchars($ing['name']); ?></span>
                      <?php if ($ing['qty'] !== ''): ?>
                        <span class="rd-ing-qty"><?php echo htmlspecialchars($ing['qty']); ?></span>
                      <?php endif; ?>
                    </label>
                  </li>
                <?php endforeach; ?>
              </ul>
            <?php else: ?>
              <p class="vp-card-text">Ingredients list is being updated.</p>
            <?php endif; ?>

            <?php if (!empty($nutr_stats)): ?>
              <div class="rd-nutr-box">
                <span class="rd-nutr-head">Approx. Per Serving</span>
                <div class="rd-nutr-row">
                  <?php foreach ($nutr_stats as $ns): ?>
                    <div class="rd-nutr-item">
                      <strong><?php echo htmlspecialchars($ns['val']); ?></strong>
                      <span><?php echo htmlspecialchars($ns['label']); ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>
          </aside>

          <!-- Cooking Steps Column -->
          <div class="rd-steps-col">
            <div class="rd-card-head" style="margin-bottom:1.25rem;">
              <span class="vp-icon-box" aria-hidden="true"><i data-lucide="list-ordered" width="20" height="20"></i></span>
              <div>
                <h2 class="rd-card-h">How To Make It</h2>
                <span class="rd-card-sub"><?php echo count($steps); ?> simple steps</span>
              </div>
            </div>

            <?php if (!empty($steps)): ?>
              <ol class="rd-steps-list">
                <?php foreach ($steps as $idx => $st): ?>
                  <li class="rd-step-card">
                    <span class="rd-step-badge"><?php echo sprintf('%02d', $idx + 1); ?></span>
                    <div class="rd-step-body">
                      <?php if ($st['title'] !== ''): ?>
                        <h3 class="rd-step-title"><?php echo htmlspecialchars($st['title']); ?></h3>
                      <?php endif; ?>
                      <p class="rd-step-text"><?php echo htmlspecialchars($st['desc']); ?></p>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ol>
            <?php else: ?>
              <div class="vp-card"><p class="vp-card-text">Recipe method is being updated.</p></div>
            <?php endif; ?>

            <?php if (!empty($current_recipe['chef_tip'])): ?>
              <div class="rd-tip-card">
                <span class="rd-tip-icon" aria-hidden="true"><i data-lucide="lightbulb" width="20" height="20"></i></span>
                <div>
                  <h3 class="rd-tip-title">Kitchen Tip</h3>
                  <p class="rd-tip-text"><?php echo htmlspecialchars($current_recipe['chef_tip']); ?></p>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. MORE RECIPES -->
    <?php if (!empty($related_recipes)): ?>
      <section class="vp-sec is-white" id="rd-more">
        <div class="h2-container">
          <div class="rd-more-head">
            <div>
              <span class="h2-eyebrow"><i data-lucide="utensils" width="13" height="13" aria-hidden="true"></i> <span>More Recipes</span></span>
              <h2 class="h2-h2" style="margin-top:0.65rem;">Try Next In <span class="is-red">Your Kitchen.</span></h2>
            </div>
            <a href="recipes" class="h2-btn h2-btn-outline">View All Recipes</a>
          </div>
          <div class="vp-grid-3">
            <?php foreach ($related_recipes as $rr):
              $r_img = trim((string)($rr['image_url'] ?? ''));
              $r_src = ($r_img !== '' && is_file(__DIR__ . '/' . ltrim($r_img, '/'))) ? ($r_img . '?v=' . filemtime(__DIR__ . '/' . ltrim($r_img, '/'))) : $r_img;
              $r_time = trim((string)($rr['prep_time'] ?? '')) ?: trim((string)($rr['cook_time'] ?? ''));
            ?>
              <article class="vp-recipe-card">
                <a href="<?php echo htmlspecialchars($rr['slug']); ?>" class="vp-recipe-media">
                  <?php if ($r_src !== ''): ?>
                    <img src="<?php echo htmlspecialchars($r_src); ?>" alt="<?php echo htmlspecialchars($rr['title']); ?>" width="600" height="450" loading="lazy" decoding="async">
                  <?php endif; ?>
                  <?php if ($r_time !== ''): ?>
                    <span class="vp-recipe-time"><i data-lucide="clock" width="12" height="12" aria-hidden="true"></i> <span><?php echo htmlspecialchars($r_time); ?></span></span>
                  <?php endif; ?>
                </a>
                <div class="vp-recipe-body">
                  <span class="vp-recipe-cat"><?php echo htmlspecialchars($rr['category'] ?? 'Kitchen'); ?></span>
                  <h3 class="vp-recipe-title"><a href="<?php echo htmlspecialchars($rr['slug']); ?>"><?php echo htmlspecialchars($rr['title']); ?></a></h3>
                  <a href="<?php echo htmlspecialchars($rr['slug']); ?>" class="vp-recipe-foot"><span>View Full Recipe</span><i data-lucide="arrow-right" width="15" height="15" aria-hidden="true"></i></a>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <!-- 4. CTA -->
    <section class="vp-cta-wrap" aria-label="Direct Enquiry">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Double Trishul Foods · Agra</span>
            <h3 class="h2-cta-title">Explore our full food range.</h3>
            <p class="h2-cta-sub">Atta, Besan, Maida, Sooji, Kesari Rawa, Daliya, Poha, Pulses, Soya and Pasta.</p>
          </div>
          <div class="h2-cta-actions">
            <a href="products" class="h2-btn h2-btn-white"><span>Browse Products</span><i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i></a>
            <a href="contact" class="h2-btn h2-btn-white-outline"><span>Enquire Now</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/includes/v2-footer.php'; ?>
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="assets/js/v2-pages.js?v=<?php echo $vp_js_ver; ?>" defer></script>
</body>
</html>
