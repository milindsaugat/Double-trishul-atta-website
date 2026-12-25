<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — RECIPES PAGE 2 (Red & White Edition)
 * Pulls live recipes from MySQL `recipes` table + CMS config `recipes2_config`.
 */
require_once __DIR__ . '/includes/db.php';

$r2_cfg = [
    'hero' => [
        'eyebrow' => 'Double Trishul Kitchen · Vegetarian Recipes',
        'title_1' => 'Everyday Meals Made',
        'title_2' => 'With Pure Staples.',
        'desc'    => 'Simple, homestyle vegetarian recipes crafted with Double Trishul Chakki Atta, Besan, Sooji, Kesari Rawa, Daliya, Poha and Soya.',
        'img'     => 'uploads/cms/h2-hero-family-spread.jpg',
    ],
    'cta' => [
        'title' => 'Stock these essentials in your kitchen or store.',
        'sub'   => 'Explore all 24 Double Trishul food products or call our Agra office directly.',
    ],
];

$site_contact = get_site_contact();
$recipes = [];

if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'recipes2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) $r2_cfg[$k] = array_replace_recursive($r2_cfg[$k], $dec[$k]);
            }
        }
    }

    $recipes = db_fetch_all("SELECT `id`, `slug`, `title`, `category`, `prep_time`, `cook_time`, `image_url` FROM `recipes` ORDER BY `id` ASC");
}

if (empty($recipes)) {
    $recipes = [
        ['slug' => 'crispy-vegetable-besan-chilla', 'title' => 'Crispy Vegetable Besan Chilla', 'category' => 'Breakfast & Snacks', 'prep_time' => '10 Mins', 'image_url' => 'uploads/cms/rec2-besan-chilla.jpg'],
        ['slug' => 'soft-fluffy-rava-idli',         'title' => 'Soft & Fluffy Rava Idli',       'category' => 'Breakfast & Snacks', 'prep_time' => '15 Mins', 'image_url' => 'uploads/cms/rec2-rava-idli.jpg'],
        ['slug' => 'healthy-masala-missi-roti',     'title' => 'Healthy Masala Missi Roti',     'category' => 'Rotis & Breads',     'prep_time' => '15 Mins', 'image_url' => 'uploads/cms/rec2-missi-roti.jpg'],
        ['slug' => 'double-trishul-poha',           'title' => 'Double Trishul Poha',           'category' => 'Breakfast & Snacks', 'prep_time' => '10 Mins', 'image_url' => 'uploads/cms/rec2-poha.jpg'],
        ['slug' => 'classic-kesari-rawa-halwa',     'title' => 'Classic Kesari Rawa Halwa',     'category' => 'Sweets & Desserts',  'prep_time' => '5 Mins',  'image_url' => 'uploads/cms/rec2-kesari-halwa.jpg'],
    ];
}

// Build dynamic categories & counts
$cat_counts = ['All' => count($recipes)];
foreach ($recipes as $rc) {
    $c = trim((string)($rc['category'] ?? 'Kitchen'));
    if ($c === '') $c = 'Kitchen';
    $cat_counts[$c] = ($cat_counts[$c] ?? 0) + 1;
}

$h2_css_ver = is_file(__DIR__ . '/assets/css/home-2.css')   ? filemtime(__DIR__ . '/assets/css/home-2.css')   : time();
$vp_css_ver = is_file(__DIR__ . '/assets/css/v2-pages.css') ? filemtime(__DIR__ . '/assets/css/v2-pages.css') : time();
$vp_js_ver  = is_file(__DIR__ . '/assets/js/v2-pages.js')   ? filemtime(__DIR__ . '/assets/js/v2-pages.js')   : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Recipes — Double Trishul Foods Agra</title>
  <meta name="description" content="Explore pure vegetarian recipes made with Double Trishul Chakki Atta, Besan, Sooji, Kesari Rawa, Daliya, Poha and Soya Chunks.">
  <meta name="theme-color" content="#C51F2B">
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/v2-pages.css?v=<?php echo $vp_css_ver; ?>">
</head>
<body class="h2-body">
  <a href="#r2-grid" class="h2-skip-link">Skip to recipes</a>

<?php
  $v2_active = 'recipes';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="r2-main">
    <!-- 1. HERO -->
    <section class="vp-hero" id="r2-hero" aria-labelledby="r2-hero-title">
      <?php if (is_file(__DIR__ . '/' . ltrim($r2_cfg['hero']['img'], '/'))): ?>
        <div class="vp-hero-media is-wide is-right" aria-hidden="true">
          <img src="<?php echo htmlspecialchars($r2_cfg['hero']['img']); ?>"
               alt="Indian family enjoying pure vegetarian homestyle meals"
               width="1600" height="900" fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>
      <div class="vp-hero-wrap h2-hero-edge-wrap">
        <div class="vp-hero-copy">
          <span class="h2-eyebrow vp-hero-eyebrow">
            <i data-lucide="utensils" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($r2_cfg['hero']['eyebrow']); ?></span>
          </span>
          <h1 class="vp-hero-title" id="r2-hero-title">
            <span><?php echo htmlspecialchars($r2_cfg['hero']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($r2_cfg['hero']['title_2']); ?></span>
          </h1>
          <p class="vp-hero-desc"><?php echo htmlspecialchars($r2_cfg['hero']['desc']); ?></p>
          <div class="vp-hero-stats">
            <div class="h2-fact"><span class="h2-fact-val"><?php echo count($recipes); ?></span><span class="h2-fact-label">Recipes</span></div>
            <div class="h2-fact"><span class="h2-fact-val"><?php echo max(1, count($cat_counts) - 1); ?></span><span class="h2-fact-label">Categories</span></div>
            <div class="h2-fact"><span class="h2-fact-val">Pure Veg</span><span class="h2-fact-label">Home Kitchen</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. FILTERABLE RECIPES GRID -->
    <section class="vp-sec is-tint" id="r2-grid">
      <div class="h2-container">
        <div class="vp-filter-bar" role="group" aria-label="Filter recipes by category" data-vp-filter-group="recipes">
          <?php foreach ($cat_counts as $c_label => $c_num):
            $c_key = ($c_label === 'All') ? 'all' : strtolower(preg_replace('/[^a-z0-9]+/i', '-', $c_label));
          ?>
            <button type="button"
                    class="vp-pill<?php echo $c_key === 'all' ? ' is-active' : ''; ?>"
                    data-vp-cat="<?php echo htmlspecialchars($c_key); ?>"
                    aria-pressed="<?php echo $c_key === 'all' ? 'true' : 'false'; ?>">
              <span><?php echo htmlspecialchars($c_label === 'All' ? 'All Recipes' : $c_label); ?></span>
              <span class="vp-pill-num"><?php echo (int)$c_num; ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="vp-grid-3">
          <?php foreach ($recipes as $rc):
            $c_label = trim((string)($rc['category'] ?? 'Kitchen')) ?: 'Kitchen';
            $c_key = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $c_label));
            $href = !empty($rc['slug']) ? $rc['slug'] : 'recipes';
            $img = trim((string)($rc['image_url'] ?? ''));
            $time_lbl = trim((string)($rc['prep_time'] ?? ''));
            if ($time_lbl === '') $time_lbl = trim((string)($rc['cook_time'] ?? '15 Mins'));
          ?>
            <article class="vp-recipe-card" data-vp-item="recipes" data-cat="<?php echo htmlspecialchars($c_key); ?>">
              <a href="<?php echo htmlspecialchars($href); ?>" class="vp-recipe-media" aria-label="View recipe <?php echo htmlspecialchars($rc['title']); ?>">
                <?php if ($img !== '' && is_file(__DIR__ . '/' . ltrim($img, '/'))): ?>
                  <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($rc['title']); ?>" width="600" height="450" loading="lazy" decoding="async">
                <?php endif; ?>
                <?php if ($time_lbl !== ''): ?>
                  <span class="vp-recipe-time">
                    <i data-lucide="clock" width="12" height="12" aria-hidden="true"></i>
                    <span><?php echo htmlspecialchars($time_lbl); ?></span>
                  </span>
                <?php endif; ?>
              </a>
              <div class="vp-recipe-body">
                <span class="vp-recipe-cat"><?php echo htmlspecialchars($c_label); ?></span>
                <h2 class="vp-recipe-title">
                  <a href="<?php echo htmlspecialchars($href); ?>"><?php echo htmlspecialchars($rc['title']); ?></a>
                </h2>
                <a href="<?php echo htmlspecialchars($href); ?>" class="vp-recipe-foot">
                  <span>View Full Recipe</span>
                  <i data-lucide="arrow-right" width="15" height="15" aria-hidden="true"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>

        <div class="vp-empty" data-vp-empty="recipes">
          <p style="margin:0; color:var(--h2-ink-soft);">No recipes found in this category.</p>
        </div>
      </div>
    </section>

    <!-- 3. CTA -->
    <section class="vp-cta-wrap" aria-label="Products Call to Action">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Made With Double Trishul</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($r2_cfg['cta']['title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($r2_cfg['cta']['sub']); ?></p>
          </div>
          <div class="h2-cta-actions">
            <a href="products" class="h2-btn h2-btn-white"><span>Explore Products</span><i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i></a>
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
