<?php
/**
 * 🔱 Double Trishul Foods — Home Page 2 CMS Editor (Red & White Edition)
 * Manages site_settings key: home2_config
 */
$admin_title = "Home Page 2 CMS — Double Trishul Foods";
require_once __DIR__ . '/../includes/db.php';

$h2_defaults = [
    'hero' => [
        'eyebrow'   => 'Agra Food Brand · 45+ Years',
        'title_1'   => 'Daily Food Essentials',
        'title_2'   => 'From Agra.',
        'desc'      => 'Clean grains, flours, besan, poha, pulses, soya and pasta supplied from our two Agra units.',
        'img'       => 'uploads/cms/h2-hero-brand-plant.jpg',
        'cta_1_txt' => 'About Our Company',
        'cta_1_url' => 'about-us',
        'cta_2_txt' => 'View All Products',
        'cta_2_url' => 'products',
        'slides'    => [
            [
                'eyebrow' => 'Double Trishul Foods · Agra',
                'title_1' => '45+ Years of Trusted',
                'title_2' => 'Food Supply.',
                'desc'    => 'From our Rambagh and Kuberpur units in Agra, we supply 24 food products to homes, sweet shops and retail stores.',
                'cta_txt' => 'About Our Company',
                'cta_url' => 'about-us',
                'bg'      => 'uploads/cms/h2-hero-brand-plant.jpg',
            ],
            [
                'eyebrow' => 'Double Trishul · Chakki Atta',
                'title_1' => 'Fresh Atta for',
                'title_2' => 'Soft Daily Rotis.',
                'desc'    => 'Ground clean in Agra so your dough stays smooth and rotis stay soft from morning to night.',
                'cta_txt' => 'Explore Atta Range',
                'cta_url' => 'products?category=atta#catalog',
                'bg'      => 'uploads/cms/slide_whatsapp-image-2026-12-21-at-12-45-25-pm-1_1797844106.jpeg',
            ],
            [
                'eyebrow' => 'Double Trishul · Daily Kitchen Packs',
                'title_1' => 'Maida, Poha & Besan',
                'title_2' => 'for Everyday Cooking.',
                'desc'    => 'From crisp snacks and hot breakfast poha to puris and sweets, all your daily packs come from one trusted brand.',
                'cta_txt' => 'Explore Everyday Range',
                'cta_url' => 'products?range=normal#catalog',
                'bg'      => 'uploads/cms/slide_whatsapp-image-2026-12-21-at-12-45-25-pm-2_1797844114.jpeg',
            ],
            [
                'eyebrow' => 'Double Trishul Premium · Poha',
                'title_1' => 'Light, Fluffy Poha',
                'title_2' => 'for Easy Mornings.',
                'desc'    => 'Clean flattened rice that cooks fast and stays soft, ready for simple family breakfasts.',
                'cta_txt' => 'Explore Premium Range',
                'cta_url' => 'products?range=premium#catalog',
                'bg'      => 'uploads/cms/slide_h3_1788948631.png',
            ],
            [
                'eyebrow' => '8 Kitchen Categories · One Name',
                'title_1' => 'More Than Atta.',
                'title_2' => 'Made for Every Meal.',
                'desc'    => 'Bring home Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya, Pasta and Vermicelli from one trusted Agra brand.',
                'cta_txt' => 'View All Products',
                'cta_url' => 'products',
                'bg'      => 'uploads/cms/h2-hero-family-spread.jpg',
            ],
        ],
    ],
    'brands' => [
        'eyebrow'      => 'Two Product Ranges',
        'title_1'      => 'Two Ranges.',
        'title_2'      => 'One Trusted Name.',
        'desc'         => 'Regular packs for daily home cooking and our Premium range for extra kitchen needs.',
        'normal_name'  => 'Double Trishul',
        'normal_sub'   => 'Everyday Range · Chakki Atta, Special Tandoori Atta, Maida varieties, Sooji & Bran Dalia',
        'normal_url'   => 'products?range=normal#catalog',
        'normal_img'   => '',
        'premium_name' => 'Double Trishul Premium',
        'premium_sub'  => 'Premium Range · Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta',
        'premium_url'  => 'products?range=premium#catalog',
        'premium_img'  => '',
    ],
    'categories' => [
        'eyebrow' => 'Full Product Range',
        'title_1' => 'Everything Your',
        'title_2' => 'Kitchen Needs.',
        'desc'    => '8 food categories supplied by Double Trishul Foods for homes, sweet shops and grocery stores.',
    ],
    'showcase' => [
        'eyebrow' => 'Our Products',
        'title_1' => 'Popular Packs',
        'title_2' => 'Across Both Ranges.',
        'desc'    => 'Check our Everyday Double Trishul packs and Double Trishul Premium line below.',
    ],
    'craft' => [
        'eyebrow' => 'Why Choose Us',
        'title_1' => 'Good Food for',
        'title_2' => 'Homes & Shops.',
        'desc'    => 'Clean grains, careful packing and steady supply from our two Agra units.',
        'tabs' => [
            [
                'label' => 'Home Cooking',
                'title' => 'Same taste and quality in every meal.',
                'text'  => 'Whether you make soft rotis, crisp besan chilla, morning poha or dal tadka, Double Trishul packs give you steady results every day.',
                'img'   => 'uploads/cms/h2-craft-family.jpg',
                'p1'    => '100% pure veg food products',
                'p2'    => 'Clean finish and even grind in every batch',
                'p3'    => 'Properly sealed packs for home storage',
            ],
            [
                'label' => 'Full Food Range',
                'title' => '8 food categories from one Agra brand.',
                'text'  => 'We make more than atta. Our full range includes Chakki Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya, Pasta and Vermicelli.',
                'img'   => 'uploads/cms/h2-craft-range-packs.jpg',
                'p1'    => 'Chakki Atta, Sharbati Atta, Tandoori Atta & Maida',
                'p2'    => 'Regular, Barik, Mota & Dardara Besan, Sooji & Daliya',
                'p3'    => 'Poha, Pulses, Soya Chunks, Pasta & Vermicelli',
            ],
            [
                'label' => 'Quality & Purity',
                'title' => 'Clean, fresh flour made for soft rotis.',
                'text'  => 'We mill selected wheat to a soft, even feel so dough mixes smoothly and makes light, soft rotis and parathas at home.',
                'img'   => 'uploads/cms/h2-craft-roti-dough.jpg',
                'p1'    => 'Soft, even texture with fresh natural aroma',
                'p2'    => 'Easy to knead into smooth dough every day',
                'p3'    => 'Milled and packed at our Rambagh & Kuberpur units, Agra',
            ],
        ],
    ],
    'recipes' => [
        'eyebrow' => 'Recipes',
        'title_1' => 'Simple Dishes Made',
        'title_2' => 'With Our Products.',
        'desc'    => 'Easy veg recipes for breakfast, lunch, dinner and sweets using Double Trishul Atta, Besan, Sooji, Poha, Soya and Daliya.',
    ],
    'trust' => [
        'eyebrow'       => 'About Our Company',
        'title_1'       => '45+ Years of Trust',
        'title_2'       => 'From Agra.',
        'desc'          => 'Based in Agra for over 45 years, Double Trishul Foods supplies flours, besan, sooji, pulses, soya and pasta to families, sweet makers and shops across UP and nearby areas.',
        'cta_title'     => 'Need bulk, retail or dealership rates?',
        'cta_sub'       => 'Call our Agra office or send an enquiry for Double Trishul and Double Trishul Premium products.',
        'quotes' => [
            ['text' => 'We have been buying Double Trishul atta, besan and sooji for our home kitchen for years. The flour makes soft rotis and every pack stays fresh.', 'author' => 'Anjali Sharma', 'role' => 'Homemaker · Agra'],
            ['text' => 'Customers at our grocery shop ask directly for Double Trishul packs. Both supply timing and product quality stay steady month after month.', 'author' => 'Rajesh Gupta', 'role' => 'Retail Store Owner · Western UP'],
            ['text' => 'The Barik Besan works well for pakodas and laddoos, and the Double Trishul Premium pasta and daliya have become regular items at home.', 'author' => 'Meenakshi Verma', 'role' => 'Home Cook · Agra'],
        ],
    ],
];

$cfg = $h2_defaults;
if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'home2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'brands', 'categories', 'showcase', 'craft', 'recipes', 'trust'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) {
                    $cfg[$k] = array_replace_recursive($cfg[$k], $dec[$k]);
                }
            }
            if (!empty($dec['hero']['slides']) && is_array($dec['hero']['slides'])) {
                $cfg['hero']['slides'] = array_values($dec['hero']['slides']);
            }
            if (isset($dec['trust']['quotes']) && is_array($dec['trust']['quotes']) && count($dec['trust']['quotes']) > 0) {
                $cfg['trust']['quotes'] = array_values($dec['trust']['quotes']);
            }
        }
    }
}

if (!function_exists('h2_admin_img_src')) {
    function h2_admin_img_src(string $p): string {
        $p = trim($p);
        if ($p === '') return '';
        if (strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0 || strpos($p, '../') === 0) return $p;
        return '../' . ltrim($p, '/');
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <div class="dt-admin-main">
    <header class="dt-admin-header">
      <div>
        <h1 class="dt-admin-page-title">Home Page CMS</h1>
        <p class="text-muted small mb-0">Upload the 2 clickable brand banners (1200×900 px, 4:3) and edit all Home Page sections, 3D-stage real-pack graphics &amp; custom Nano Banana section backgrounds.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="../" target="_blank" class="dt-action-btn"><i class="ri-external-link-line"></i> View Live Home</a>
        <button type="button" class="dt-action-btn" style="background: var(--dt-red); color:#fff; border-color: var(--dt-red);" onclick="saveHome2Config()">
          <i class="ri-save-line"></i> Save All Changes
        </button>
      </div>
    </header>

    <nav class="dt-cms-section-nav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="h2p-hero">1. Hero Section</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="h2p-brands">2. Dual Brand Banners (4:3)</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="h2p-craft">3. Why Double Trishul (3 Tabs)</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="h2p-recipes">4. Recipes Slider Heading</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="h2p-trust">5. Heritage, Reviews &amp; CTA</a>
    </nav>

    <main class="dt-admin-content">
      <!-- HERO -->
      <div class="dt-cms-pane active" id="h2p-hero">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-2">Hero Section (5 Brand &amp; Product Auto-Scrolling Slides)</h3>
          <div class="alert alert-light border border-danger-subtle small mb-3">
            <span>All <strong>5 hero slides</strong> (3 Product Pack banners + Agra Manufacturing Plant Team + Family Multi-Dish Meal) auto-scroll every <strong>4.5 seconds</strong> and pause smoothly on mouse hover. Edit any slide image or text directly below.</span>
          </div>
          <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label">Secondary Button Label (All Slides)</label><input id="h2HeroC2T" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['cta_2_txt']); ?>"></div>
            <div class="col-md-4"><label class="form-label">Secondary Button Link</label><input id="h2HeroC2U" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['cta_2_url']); ?>"></div>
            <input type="hidden" id="h2HeroEyebrow" value="<?php echo htmlspecialchars($cfg['hero']['eyebrow']); ?>">
            <input type="hidden" id="h2HeroT1" value="<?php echo htmlspecialchars($cfg['hero']['title_1']); ?>">
            <input type="hidden" id="h2HeroT2" value="<?php echo htmlspecialchars($cfg['hero']['title_2']); ?>">
            <input type="hidden" id="h2HeroDesc" value="<?php echo htmlspecialchars($cfg['hero']['desc']); ?>">
            <input type="hidden" id="h2HeroC1T" value="<?php echo htmlspecialchars($cfg['hero']['cta_1_txt']); ?>">
            <input type="hidden" id="h2HeroC1U" value="<?php echo htmlspecialchars($cfg['hero']['cta_1_url']); ?>">
            <input type="hidden" id="h2HeroImg" value="<?php echo htmlspecialchars($cfg['hero']['img']); ?>">
          </div>
          <div class="row g-4">
            <?php
              $h2_slide_labels = [
                'Slide 01 — Agra Plant & Team (Brand)',
                'Slide 02 — Chakki Atta Banner',
                'Slide 03 — Maida, Poha & Besan Banner',
                'Slide 04 — Premium Poha Banner',
                'Slide 05 — Family Kitchen Spread (Full Range)',
              ];
              for ($si = 0; $si < 5; $si++):
                $hs = $cfg['hero']['slides'][$si] ?? $h2_defaults['hero']['slides'][$si];
            ?>
            <div class="col-lg-4">
              <div class="p-3 border rounded-3 bg-light h-100 h2-hero-slide-editor" data-slide-idx="<?php echo $si; ?>">
                <strong class="d-block mb-2 text-danger"><?php echo $h2_slide_labels[$si]; ?></strong>
                <div class="dt-upload-box mb-2" onclick="this.querySelector('input[type=file]').click();" style="padding:0.45rem;">
                  <div class="dt-upload-preview-wrap mb-1" style="height:110px;">
                    <?php if (!empty($hs['bg'])): ?><img src="<?php echo htmlspecialchars(h2_admin_img_src($hs['bg'])); ?>" alt="Slide <?php echo $si + 1; ?>"><?php endif; ?>
                  </div>
                  <input type="hidden" class="h2-hs-bg" value="<?php echo htmlspecialchars($hs['bg'] ?? ''); ?>">
                  <input type="file" accept="image/*" style="display:none;" onchange="h2Upload(this, 'h2_hero_s<?php echo $si + 1; ?>')">
                  <small class="text-muted">Click image to replace (16:9)</small>
                </div>
                <label class="form-label small fw-bold mb-1">Eyebrow</label>
                <input class="form-control form-control-sm mb-2 h2-hs-eyebrow" value="<?php echo htmlspecialchars($hs['eyebrow'] ?? ''); ?>">
                <label class="form-label small fw-bold mb-1">Headline Line 1</label>
                <input class="form-control form-control-sm mb-2 h2-hs-t1" value="<?php echo htmlspecialchars($hs['title_1'] ?? ''); ?>">
                <label class="form-label small fw-bold mb-1">Headline Line 2 (Red)</label>
                <input class="form-control form-control-sm mb-2 h2-hs-t2" value="<?php echo htmlspecialchars($hs['title_2'] ?? ''); ?>">
                <label class="form-label small fw-bold mb-1">Description</label>
                <textarea class="form-control form-control-sm mb-2 h2-hs-desc" rows="3"><?php echo htmlspecialchars($hs['desc'] ?? ''); ?></textarea>
                <div class="row g-2">
                  <div class="col-6"><label class="form-label small mb-1">CTA Label</label><input class="form-control form-control-sm h2-hs-ctat" value="<?php echo htmlspecialchars($hs['cta_txt'] ?? ''); ?>"></div>
                  <div class="col-6"><label class="form-label small mb-1">CTA Link</label><input class="form-control form-control-sm h2-hs-ctau" value="<?php echo htmlspecialchars($hs['cta_url'] ?? ''); ?>"></div>
                </div>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <!-- DUAL BRAND BANNERS -->
      <div class="dt-cms-pane" id="h2p-brands">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-2">Full-Width Dual Brand Clickable Banners</h3>
          <p class="text-muted small mb-3">Leave blank to show the built-in borderless responsive 3-pack fan with official Double Trishul &amp; Double Trishul Premium logos (`assets/img/logo/logo-premium.png`). Or upload custom <strong>1200 × 900 px</strong> (4:3, ≤ 350 KB) banners anytime.</p>
          <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="h2BrEyebrow" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Heading Part 1</label><input id="h2BrT1" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Heading Part 2 (Red)</label><input id="h2BrT2" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['title_2']); ?>"></div>
            <div class="col-12"><label class="form-label">Description</label><input id="h2BrDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['desc']); ?>"></div>
          </div>
          <div class="row g-4">
            <div class="col-lg-6">
              <div class="p-3 border rounded-3 bg-light">
                <strong class="d-block mb-2 text-dark">Left Banner — Double Trishul (Everyday / Normal Range)</strong>
                <div class="dt-upload-box mb-2" onclick="this.querySelector('input[type=file]').click();">
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($cfg['brands']['normal_img'])): ?><img src="<?php echo htmlspecialchars(h2_admin_img_src($cfg['brands']['normal_img'])); ?>" alt="Normal Range"><?php else: ?><span class="text-muted small">Upload 1200×900 px (4:3) Normal Range Banner</span><?php endif; ?>
                  </div>
                  <input type="hidden" id="h2BrNormImg" value="<?php echo htmlspecialchars($cfg['brands']['normal_img']); ?>">
                  <input type="file" accept="image/*" style="display:none;" onchange="h2Upload(this, 'h2_brand_normal')">
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation(); h2Clear(this);">Remove</button>
                </div>
                <input id="h2BrNormName" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['brands']['normal_name']); ?>" placeholder="Title">
                <input id="h2BrNormSub" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['brands']['normal_sub']); ?>" placeholder="Subtitle">
                <input id="h2BrNormUrl" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['normal_url']); ?>" placeholder="URL">
              </div>
            </div>
            <div class="col-lg-6">
              <div class="p-3 border rounded-3 bg-light">
                <strong class="d-block mb-2 text-danger">Right Banner — Double Trishul Premium</strong>
                <div class="dt-upload-box mb-2" onclick="this.querySelector('input[type=file]').click();">
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($cfg['brands']['premium_img'])): ?><img src="<?php echo htmlspecialchars(h2_admin_img_src($cfg['brands']['premium_img'])); ?>" alt="Premium Range"><?php else: ?><span class="text-muted small">Upload 1200×900 px (4:3) Premium Range Banner</span><?php endif; ?>
                  </div>
                  <input type="hidden" id="h2BrPremImg" value="<?php echo htmlspecialchars($cfg['brands']['premium_img']); ?>">
                  <input type="file" accept="image/*" style="display:none;" onchange="h2Upload(this, 'h2_brand_premium')">
                  <button type="button" class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation(); h2Clear(this);">Remove</button>
                </div>
                <input id="h2BrPremName" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['brands']['premium_name']); ?>" placeholder="Title">
                <input id="h2BrPremSub" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['brands']['premium_sub']); ?>" placeholder="Subtitle">
                <input id="h2BrPremUrl" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['premium_url']); ?>" placeholder="URL">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- WHY DOUBLE TRISHUL TABS -->
      <div class="dt-cms-pane" id="h2p-craft">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Why Double Trishul (3 Interactive Tabs with Real-Pack Graphics)</h3>
          <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="h2CrEyebrow" class="form-control" value="<?php echo htmlspecialchars($cfg['craft']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title Part 1</label><input id="h2CrT1" class="form-control" value="<?php echo htmlspecialchars($cfg['craft']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title Part 2 (Red)</label><input id="h2CrT2" class="form-control" value="<?php echo htmlspecialchars($cfg['craft']['title_2']); ?>"></div>
            <div class="col-12"><label class="form-label">Description</label><input id="h2CrDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['craft']['desc']); ?>"></div>
          </div>
          <div class="row g-3">
            <?php foreach ($cfg['craft']['tabs'] as $ti => $t): ?>
              <div class="col-lg-4">
                <div class="p-3 border rounded-3 bg-light h-100">
                  <strong class="d-block mb-2">Tab 0<?php echo $ti + 1; ?></strong>
                  <div class="dt-upload-box mb-2" onclick="this.querySelector('input[type=file]').click();">
                    <div class="dt-upload-preview-wrap" style="height:120px;">
                      <?php if (!empty($t['img'])): ?><img src="<?php echo htmlspecialchars(h2_admin_img_src($t['img'])); ?>" alt="Tab"><?php else: ?><span class="text-muted small">Upload 4:3</span><?php endif; ?>
                    </div>
                    <input type="hidden" id="h2CrTabImg<?php echo $ti; ?>" value="<?php echo htmlspecialchars($t['img']); ?>">
                    <input type="file" accept="image/*" style="display:none;" onchange="h2Upload(this, 'h2_craft_<?php echo $ti; ?>')">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="event.stopPropagation(); h2Clear(this);">Remove</button>
                  </div>
                  <input id="h2CrTabLabel<?php echo $ti; ?>" class="form-control mb-1" value="<?php echo htmlspecialchars($t['label']); ?>" placeholder="Tab Label">
                  <input id="h2CrTabTitle<?php echo $ti; ?>" class="form-control mb-1" value="<?php echo htmlspecialchars($t['title']); ?>" placeholder="Heading">
                  <textarea id="h2CrTabText<?php echo $ti; ?>" class="form-control mb-1" rows="3" placeholder="Body text"><?php echo htmlspecialchars($t['text']); ?></textarea>
                  <input id="h2CrTabP1<?php echo $ti; ?>" class="form-control form-control-sm mb-1" value="<?php echo htmlspecialchars($t['p1']); ?>" placeholder="Point 1">
                  <input id="h2CrTabP2<?php echo $ti; ?>" class="form-control form-control-sm mb-1" value="<?php echo htmlspecialchars($t['p2']); ?>" placeholder="Point 2">
                  <input id="h2CrTabP3<?php echo $ti; ?>" class="form-control form-control-sm" value="<?php echo htmlspecialchars($t['p3']); ?>" placeholder="Point 3">
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- RECIPES -->
      <div class="dt-cms-pane" id="h2p-recipes">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-2">Popular Recipes Auto-Slider Section</h3>
          <p class="text-muted small mb-3">Recipe cards pull live from <a href="recipes-cms.php">Recipes Catalog</a> with smooth auto-sliding.</p>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="h2RecEyebrow" class="form-control" value="<?php echo htmlspecialchars($cfg['recipes']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title Part 1</label><input id="h2RecT1" class="form-control" value="<?php echo htmlspecialchars($cfg['recipes']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title Part 2 (Red)</label><input id="h2RecT2" class="form-control" value="<?php echo htmlspecialchars($cfg['recipes']['title_2']); ?>"></div>
            <div class="col-12"><label class="form-label">Description</label><input id="h2RecDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['recipes']['desc']); ?>"></div>
          </div>
        </div>
      </div>

      <!-- TRUST, GALLERY & CTA -->
      <div class="dt-cms-pane" id="h2p-trust">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Agra Heritage, Reviews &amp; Enquiry CTA</h3>
          <div class="row g-3 mb-4">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="h2TrEyebrow" class="form-control" value="<?php echo htmlspecialchars($cfg['trust']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title Part 1</label><input id="h2TrT1" class="form-control" value="<?php echo htmlspecialchars($cfg['trust']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title Part 2 (Red)</label><input id="h2TrT2" class="form-control" value="<?php echo htmlspecialchars($cfg['trust']['title_2']); ?>"></div>
            <div class="col-12"><label class="form-label">Company Description</label><textarea id="h2TrDesc" class="form-control" rows="2"><?php echo htmlspecialchars($cfg['trust']['desc']); ?></textarea></div>
            <div class="col-md-6"><label class="form-label fw-bold">Bottom Red CTA Title</label><input id="h2TrCtaT" class="form-control" value="<?php echo htmlspecialchars($cfg['trust']['cta_title']); ?>"></div>
            <div class="col-md-6"><label class="form-label">Bottom Red CTA Subtitle</label><input id="h2TrCtaS" class="form-control" value="<?php echo htmlspecialchars($cfg['trust']['cta_sub']); ?>"></div>
          </div>
          <div class="row g-3">
            <?php foreach ($cfg['trust']['quotes'] as $qi => $q): ?>
              <div class="col-lg-4">
                <div class="p-3 border rounded-3 bg-light h-100 h2-q-box">
                  <strong class="d-block mb-2">Review 0<?php echo $qi + 1; ?></strong>
                  <textarea class="form-control mb-2 h2-q-text" rows="3"><?php echo htmlspecialchars($q['text']); ?></textarea>
                  <input class="form-control mb-1 h2-q-author" value="<?php echo htmlspecialchars($q['author']); ?>" placeholder="Name">
                  <input class="form-control h2-q-role" value="<?php echo htmlspecialchars($q['role']); ?>" placeholder="Role / City">
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </main>

  <script>
    document.querySelectorAll('.dt-cms-tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.dt-cms-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.dt-cms-pane').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const target = document.getElementById(btn.getAttribute('data-target'));
        if (target) target.classList.add('active');
      });
    });

    async function h2Upload(input, prefix) {
      if (!input.files || !input.files[0]) return;
      const box = input.closest('.dt-upload-box');
      const hidden = box.querySelector('input[type="hidden"]');
      const wrap = box.querySelector('.dt-upload-preview-wrap');
      const fd = new FormData();
      fd.append('image', input.files[0]);
      fd.append('prefix', prefix);
      if (hidden && hidden.value) fd.append('old_image', hidden.value);
      const res = await fetch('api/upload.php', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.success) {
        hidden.value = data.url;
        wrap.innerHTML = `<img src="../${data.url.replace(/^\/+/, '')}?t=${Date.now()}" alt="Preview">`;
        await saveHome2Config(true);
      } else {
        alert(data.message || 'Upload failed');
      }
      input.value = '';
    }

    function h2Clear(btn) {
      const box = btn.closest('.dt-upload-box');
      box.querySelector('input[type="hidden"]').value = '';
      box.querySelector('.dt-upload-preview-wrap').innerHTML = '<span class="text-muted small">Blank (shows default blueprint)</span>';
    }

    async function saveHome2Config(silent = false) {
      const tabs = [0, 1, 2].map(i => ({
        label: document.getElementById(`h2CrTabLabel${i}`).value,
        title: document.getElementById(`h2CrTabTitle${i}`).value,
        text:  document.getElementById(`h2CrTabText${i}`).value,
        img:   document.getElementById(`h2CrTabImg${i}`).value,
        p1:    document.getElementById(`h2CrTabP1${i}`).value,
        p2:    document.getElementById(`h2CrTabP2${i}`).value,
        p3:    document.getElementById(`h2CrTabP3${i}`).value,
      }));
      const quotes = Array.from(document.querySelectorAll('.h2-q-box')).map(b => ({
        text:   b.querySelector('.h2-q-text').value,
        author: b.querySelector('.h2-q-author').value,
        role:   b.querySelector('.h2-q-role').value,
      }));

      const heroSlidesPayload = Array.from(document.querySelectorAll('.h2-hero-slide-editor')).map(el => ({
        eyebrow: el.querySelector('.h2-hs-eyebrow').value,
        title_1: el.querySelector('.h2-hs-t1').value,
        title_2: el.querySelector('.h2-hs-t2').value,
        desc:    el.querySelector('.h2-hs-desc').value,
        cta_txt: el.querySelector('.h2-hs-ctat').value,
        cta_url: el.querySelector('.h2-hs-ctau').value,
        bg:      el.querySelector('.h2-hs-bg').value,
      }));

      const payload = {
        hero: {
          eyebrow: document.getElementById('h2HeroEyebrow').value,
          title_1: document.getElementById('h2HeroT1').value,
          title_2: document.getElementById('h2HeroT2').value,
          desc: document.getElementById('h2HeroDesc').value,
          cta_1_txt: document.getElementById('h2HeroC1T').value,
          cta_1_url: document.getElementById('h2HeroC1U').value,
          cta_2_txt: document.getElementById('h2HeroC2T').value,
          cta_2_url: document.getElementById('h2HeroC2U').value,
          img: document.getElementById('h2HeroImg').value,
          slides: heroSlidesPayload,
        },
        brands: {
          eyebrow: document.getElementById('h2BrEyebrow').value,
          title_1: document.getElementById('h2BrT1').value,
          title_2: document.getElementById('h2BrT2').value,
          desc: document.getElementById('h2BrDesc').value,
          normal_name: document.getElementById('h2BrNormName').value,
          normal_sub: document.getElementById('h2BrNormSub').value,
          normal_url: document.getElementById('h2BrNormUrl').value,
          normal_img: document.getElementById('h2BrNormImg').value,
          premium_name: document.getElementById('h2BrPremName').value,
          premium_sub: document.getElementById('h2BrPremSub').value,
          premium_url: document.getElementById('h2BrPremUrl').value,
          premium_img: document.getElementById('h2BrPremImg').value,
        },
        craft: {
          eyebrow: document.getElementById('h2CrEyebrow').value,
          title_1: document.getElementById('h2CrT1').value,
          title_2: document.getElementById('h2CrT2').value,
          desc: document.getElementById('h2CrDesc').value,
          tabs,
        },
        recipes: {
          eyebrow: document.getElementById('h2RecEyebrow').value,
          title_1: document.getElementById('h2RecT1').value,
          title_2: document.getElementById('h2RecT2').value,
          desc: document.getElementById('h2RecDesc').value,
        },
        trust: {
          eyebrow: document.getElementById('h2TrEyebrow').value,
          title_1: document.getElementById('h2TrT1').value,
          title_2: document.getElementById('h2TrT2').value,
          desc: document.getElementById('h2TrDesc').value,
          cta_title: document.getElementById('h2TrCtaT').value,
          cta_sub: document.getElementById('h2TrCtaS').value,
          quotes,
        }
      };

      const res = await fetch('api/manage-content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'save_setting',
          key: 'home2_config',
          value: payload,
          description: 'Home Page 2 (Red & White Edition)'
        })
      });
      const data = await res.json();
      if (!silent) alert(data.success ? 'Home Page saved!' : (data.message || 'Save failed'));
    }
  </script>
<?php include 'includes/footer.php'; ?>
