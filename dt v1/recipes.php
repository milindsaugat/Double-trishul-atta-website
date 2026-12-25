<?php
require_once __DIR__ . '/includes/db.php';

$page_title = "Nourishing Recipes — Double Trishul Foods | Agra";
$page_desc = "Explore delicious authentic North Indian recipes made with Double Trishul Chakki Atta, Chana Besan, and pure unpolished pulses. Step-by-step guides and chef tips.";
$page_keywords = "Double Trishul Recipes, Besan Chilla, Soft Phulka Roti, Dal Tadka, Besan Ladoo, Aloo Paratha, Moong Halwa, Agra Food";

// Fetch all recipes from MySQL
$all_recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC");

// Fetch master recipe categories
$master_recipe_categories = get_master_recipe_categories();

// Category counting
$cat_counts = [
    'all' => count($all_recipes)
];
foreach ($master_recipe_categories as $mc) {
    $cat_counts[$mc] = 0;
}
foreach ($all_recipes as $rc) {
    $c = trim($rc['category'] ?? '');
    if (isset($cat_counts[$c])) {
        $cat_counts[$c]++;
    } else {
        $cat_counts[$c] = 1;
        if (!in_array($c, $master_recipe_categories) && !empty($c)) {
            $master_recipe_categories[] = $c;
        }
    }
}


// Fetch Recipes Hero Setting
$rec_hero_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'recipes_sec_hero'");
$rec_hero = !empty($rec_hero_setting['setting_value']) ? json_decode($rec_hero_setting['setting_value'], true) : [
    'title_1' => 'NOURISHING',
    'title_2' => 'TRADITIONAL RECIPES.',
    'bg_image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
];

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <!-- ========================================================================
         HERO SECTION (Matching Global Standard & Home Page Opacity)
         ======================================================================== -->
    <section class="hero-section" id="page-hero">
      <div class="hero-slide dt-page-hero-slide">
        <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($rec_hero['bg_image'] ?? 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'); ?>');"></div>
        <?php 
          $rec_title_1 = $rec_hero['title_1'] ?? 'NOURISHING';
          $rec_title_2 = $rec_hero['title_2'] ?? 'TRADITIONAL RECIPES.';
          if (!empty(trim($rec_title_1)) || !empty(trim($rec_title_2))): 
        ?>
        <div class="hero-overlay"></div>
        <div class="dt-container">
          <div class="hero-content" style="max-width: 680px;" data-aos="fade-up">
            <div class="mb-2">
              <span class="dt-section-eyebrow is-gold mb-0 d-inline-flex align-items-center gap-1">
                <i class="ri-restaurant-fill"></i> Double Trishul Master Kitchen
              </span>
            </div>
            <div class="dt-hindi-tagline mb-2">घर का स्वाद, डबल त्रिशूल के साथ</div>
            <h1 class="dt-section-title fs-1 mb-3">
              <span><?php echo htmlspecialchars($rec_title_1); ?></span> <br><span class="text-red"><?php echo htmlspecialchars($rec_title_2); ?></span>
            </h1>
            <p class="hero-desc mb-4">
              Simple, wholesome, and delicious Indian home recipes crafted with our cold stone-ground Chakki Atta, pure Chana Besan, and unpolished dals.
            </p>
            <div>
              <a href="#recipe-catalog" class="dt-btn dt-btn-primary dt-btn-shimmer">
                <span>Explore Recipes</span>
                <i class="ri-arrow-down-line"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ========================================================================
         CATEGORY FILTERS + RECIPES GRID (3-Column Layout)
         ======================================================================== -->
    <section class="section-py bg-canvas" id="recipe-catalog">
      <div class="dt-container">
        
        <!-- Filter Tabs -->
        <div class="text-center mb-5" data-aos="fade-up">
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <button class="dt-ecommerce-pill active dt-recipe-filter" data-category="all">
              <i class="ri-apps-2-line me-1"></i> All Recipes (<?php echo $cat_counts['all']; ?>)
            </button>
            <?php foreach ($master_recipe_categories as $m_cat): ?>
              <?php $c_cnt = $cat_counts[$m_cat] ?? 0; ?>
              <button class="dt-ecommerce-pill dt-recipe-filter" data-category="<?php echo htmlspecialchars($m_cat); ?>">
                <i class="<?php echo htmlspecialchars(get_recipe_category_icon($m_cat)); ?> me-1"></i> <?php echo htmlspecialchars($m_cat); ?> (<?php echo $c_cnt; ?>)
              </button>
            <?php endforeach; ?>

          </div>
        </div>

        <!-- Recipe Cards in 3-Column Grid -->
        <div class="row g-4 justify-content-center" id="recipeCardsGrid">
          
          <?php foreach ($all_recipes as $idx => $r): ?>
            <div class="col-lg-4 col-md-6 dt-recipe-item d-flex" data-category="<?php echo htmlspecialchars($r['category']); ?>" data-aos="fade-up" data-aos-delay="<?php echo (100 + ($idx % 3) * 50); ?>">
              <article class="dt-recipe-card">
                <!-- Visual Dish Image Frame -->
                <div class="dt-recipe-media">
                  <?php if (!empty($r['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($r['image_url']); ?>" alt="<?php echo htmlspecialchars($r['title']); ?>" loading="lazy">
                  <?php else: ?>
                    <div class="text-center text-muted p-3" style="position: relative; z-index: 2;">
                      <i class="ri-restaurant-line text-danger" style="font-size: 2.4rem; opacity: 0.85;"></i>
                      <div class="small fw-semibold mt-1">100% Pure Vegetarian</div>
                      <div style="font-size: 0.72rem; color: #888;">Double Trishul Kitchen</div>
                    </div>
                  <?php endif; ?>

                  <?php if (!empty($r['time_text'])): ?>
                    <span class="dt-recipe-time-pill">
                      <i class="ri-time-line" aria-hidden="true"></i>
                      <span><?php echo htmlspecialchars($r['time_text']); ?></span>
                    </span>
                  <?php endif; ?>
                  <span class="dt-recipe-ing-pill">
                    <?php echo htmlspecialchars($r['badge'] ?: '100% Pure'); ?>
                  </span>
                </div>

                <div class="dt-recipe-body">
                  <div class="dt-recipe-meta">
                    <span class="dt-recipe-cat-chip">
                      <i class="ri-restaurant-line" aria-hidden="true"></i>
                      <span><?php echo htmlspecialchars($r['category']); ?></span>
                    </span>
                    <?php if (!empty($r['servings'])): ?>
                      <span class="dt-recipe-servings">
                        <i class="ri-user-smile-line" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($r['servings']); ?></span>
                      </span>
                    <?php endif; ?>
                  </div>

                  <h3 class="dt-recipe-title"><?php echo htmlspecialchars($r['title']); ?></h3>
                  <?php if (!empty($r['hindi_title'])): ?>
                    <div class="dt-recipe-hindi"><?php echo htmlspecialchars($r['hindi_title']); ?></div>
                  <?php endif; ?>

                  <p class="dt-recipe-desc">
                    <?php echo htmlspecialchars($r['description']); ?>
                  </p>

                  <div class="dt-recipe-footer">
                    <span class="dt-recipe-veg">
                      <span class="dt-recipe-veg-dot" aria-hidden="true"></span>
                      <span>100% Pure Veg</span>
                    </span>
                    <a href="<?php echo urlencode($r['slug']); ?>" class="dt-recipe-cta-btn">
                      <span>Read Recipe</span>
                      <i class="ri-arrow-right-line" aria-hidden="true"></i>
                    </a>
                  </div>
                </div>
              </article>
            </div>
          <?php endforeach; ?>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         MASTER UNIVERSAL ORDER CTA BANNER (Synchronized Globally)
         ======================================================================== -->
    <?php include 'includes/cta-banner.php'; ?>
  </main>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const filterBtns = document.querySelectorAll('.dt-recipe-filter');
      const items = document.querySelectorAll('.dt-recipe-item');

      filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
          filterBtns.forEach(b => b.classList.remove('active'));
          btn.classList.add('active');

          const cat = btn.getAttribute('data-category');
          items.forEach(item => {
            const match = (cat === 'all' || item.getAttribute('data-category').toLowerCase() === cat.toLowerCase());
            item.classList.toggle('d-none', !match);
          });
        });
      });
    });
  </script>

<?php
include 'includes/footer.php';
?>