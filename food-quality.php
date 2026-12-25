<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — DETAILED FOOD QUALITY & SOURCING (Red & White v2 Edition)
 * 10-section editorial architecture covering the entire 8-category portfolio (Standard + Premium).
 * Design System: home-2.css + v2-pages.css + v2-header.php + v2-footer.php
 * Zero unverified certifications/stats · Zero WhatsApp · DM Sans + Inter · Lucide Icons
 * Live CMS: admin/quality2-cms.php (site_settings key: quality2_config)
 */
require_once __DIR__ . '/includes/db.php';

function q2_default_config(): array {
    return [
        'hero' => [
            'eyebrow' => 'Food Quality & Sourcing · Agra',
            'title_1' => 'Clean Ingredients.',
            'title_2' => 'Dependable Quality.',
            'desc'    => 'Every Double Trishul pack — from Chakki Atta and Besan to Sooji, Poha, Pulses, Soya and Pasta — goes through careful selection, cleaning, grinding and sealed packing at our Agra facilities.',
            'img'     => 'uploads/cms/fq2-hero.jpg',
        ],
        'philosophy' => [
            'eyebrow' => 'Our Quality Approach',
            'title_1' => 'Good Food Begins',
            'title_2' => 'Before Milling.',
            'desc'    => 'Consistent taste in the kitchen starts with sound raw materials. We inspect wheat, chana dal, rice flakes, pulses and raw grains carefully at arrival and keep our processing areas clean and orderly.',
            'img'     => 'uploads/cms/fq2-sourcing-grains.jpg',
            'points'  => [
                'Visual inspection of raw material lots for cleanliness and soundness',
                'Separate handling across flours, pulses, snacks and dry pasta categories',
                'Scheduled batch checks for texture, fineness and dry storage readiness',
                'Steady supply discipline across Rambagh and Kuberpur units in Agra',
            ],
        ],
        'stages_head' => [
            'eyebrow' => '6-Stage Process',
            'title_1' => 'From Raw Grain To',
            'title_2' => 'Sealed Pack.',
            'desc'    => 'A clear, repeatable workflow helps maintain consistent colour, aroma and cooking texture across every batch.',
        ],
        'stages' => [
            ['icon' => 'wheat',         'title' => 'Raw Material Selection',   'desc' => 'We source wheat, chana dal, pulses, soya and rice flakes from dependable supply partners and review each incoming lot.'],
            ['icon' => 'filter',        'title' => 'Cleaning & Destoning',     'desc' => 'Multi-step screening helps remove husk, dust, chaff and uneven particles before further processing.'],
            ['icon' => 'droplets',      'title' => 'Moisture Preparation',     'desc' => 'Grains are conditioned to balanced dryness so milling stays uniform and finished flours store cleanly.'],
            ['icon' => 'cog',           'title' => 'Controlled Milling',       'desc' => 'Grinding settings are matched to each product — soft Chakki Atta, fine Barik Besan, coarse Mota Besan or even Sooji.'],
            ['icon' => 'scan-search',   'title' => 'Texture & Visual Checks',  'desc' => 'Samples are checked for natural aroma, colour, particle fineness and cooking consistency during production.'],
            ['icon' => 'package-check', 'title' => 'Clean Sealed Packing',     'desc' => 'Finished products are filled into clean, moisture-resistant packs and checked for tight sealing before dispatch.'],
        ],
        'categories_head' => [
            'eyebrow' => 'Across All 8 Categories',
            'title_1' => 'Checks Tailored To',
            'title_2' => 'Every Food Type.',
            'desc'    => 'Different kitchen staples need different textures. Here is what our team focuses on across both ranges.',
        ],
        'categories' => [
            [
                'icon' => 'wheat', 'tag' => 'Standard Range', 'title' => 'Atta & Flours',
                'desc' => 'Chakki Atta, Sharbati Atta, Tandoori Atta, Maida, Halwai Maida and Patent Maida.',
                'checks' => ['Soft dough absorption', 'Consistent flour fineness', 'Clean natural colour', 'Fresh sealed aroma'],
            ],
            [
                'icon' => 'sparkles', 'tag' => 'Standard & Premium', 'title' => 'Chana Besan',
                'desc' => 'Regular Besan, Barik Besan, Mota Besan and Dardara Besan for snacks, kadhi and sweets.',
                'checks' => ['Uniform grind texture', 'Natural golden colour', 'Lump-free sifted finish', 'Zero dust or husk'],
            ],
            [
                'icon' => 'sun', 'tag' => 'Standard & Premium', 'title' => 'Sooji, Rawa & Daliya',
                'desc' => 'Sooji, Special Sooji, Kesari Rawa and Whole Wheat Daliya.',
                'checks' => ['Even granular sizing', 'Low surface dust', 'Quick even roasting', 'Balanced dryness'],
            ],
            [
                'icon' => 'utensils', 'tag' => 'Standard & Premium', 'title' => 'Poha, Pulses, Soya & Pasta',
                'desc' => 'Poha, Premium Poha, Pulses & Cereals, Soya Chunks/Granules, Pasta, Macaroni and Vermicelli.',
                'checks' => ['Clean whole flakes & shapes', 'Sorted uniform size', 'Intact dry packing', 'Steady cooking hold'],
            ],
        ],
        'lab' => [
            'eyebrow' => 'In-Process Inspection',
            'title_1' => 'Checked At Every',
            'title_2' => 'Key Stage.',
            'desc'    => 'Rather than relying only on final packing, our Agra team tracks cleanliness, grain condition, fineness and seal strength as batches move forward.',
            'img'     => 'uploads/cms/fq2-lab-testing.jpg',
            'metrics' => [
                ['title' => 'Appearance & Aroma',   'sub' => 'Natural colour and clean grain scent'],
                ['title' => 'Fineness & Grading',   'sub' => 'Matched to atta, besan or rawa type'],
                ['title' => 'Dryness Check',        'sub' => 'Supports lump-free shelf storage'],
                ['title' => 'Seal Integrity',       'sub' => 'Tightly sealed before carton loading'],
            ],
        ],
        'packing' => [
            'eyebrow' => 'Packaging & Freshness',
            'title_1' => 'Packed Clean To',
            'title_2' => 'Protect Freshness.',
            'desc'    => 'Good food deserves dependable protection after milling. Our moisture-resistant, tightly sealed packs help keep kitchen staples clean from our unit to retail shelves and home pantries.',
            'img'     => 'uploads/cms/fq2-clean-packing.jpg',
            'points'  => [
                'Moisture-resistant food-grade outer packing helps guard against humidity',
                'Heat-sealed seams help prevent dust entry and accidental spills',
                'Clear front labeling makes Standard and Premium ranges easy to identify',
                'Dry pallet stacking protects packs during warehouse holding and transit',
            ],
        ],
        'hygiene_head' => [
            'eyebrow' => 'Facility Discipline',
            'title_1' => 'Clean Handling,',
            'title_2' => 'Start To Dispatch.',
            'desc'    => 'Consistent everyday habits across our Rambagh and Kuberpur operations support clean food handling.',
        ],
        'hygiene' => [
            ['icon' => 'shield-check', 'title' => 'Clean Work Zones',    'desc' => 'Processing floors, hoppers and packing stations follow routine dry-cleaning schedules.'],
            ['icon' => 'warehouse',    'title' => 'Dry Sheltered Space', 'desc' => 'Finished packs are stored off the floor in dry, shaded warehouse bays away from dampness.'],
            ['icon' => 'refresh-cw',   'title' => 'First-In Rotation',   'desc' => 'Regular dispatch rotation keeps fresh batches moving steadily to shops and distributors.'],
            ['icon' => 'truck',        'title' => 'Careful Transit',     'desc' => 'Covered loading and neat stacking help avoid torn pouches during regional delivery.'],
        ],
        'tips_head' => [
            'eyebrow' => 'Home Kitchen Guide',
            'title_1' => 'Simple Ways To Keep',
            'title_2' => 'Staples Fresh.',
            'desc'    => 'A few easy kitchen habits protect flavour and texture after you open a pack.',
        ],
        'tips' => [
            ['icon' => 'archive',     'title' => 'Airtight Jars',      'desc' => 'Transfer atta, besan, sooji and poha into dry, airtight steel or glass containers.'],
            ['icon' => 'sun-dim',     'title' => 'Cool, Dry Shelf',    'desc' => 'Keep packs away from direct sunlight, sink splashes and stove steam.'],
            ['icon' => 'droplet-off', 'title' => 'Always Dry Spoon',   'desc' => 'Use a clean, dry spoon for flours, daliya, pulses and soya to avoid clumping.'],
            ['icon' => 'clock',       'title' => 'Use Oldest First',   'desc' => 'Finish opened packs before opening new ones for steady everyday freshness.'],
        ],
        'cta' => [
            'title' => 'Questions about quality or bulk supply?',
            'sub'   => 'Call our Agra office directly or send us a message anytime.',
        ],
    ];
}

$q2 = q2_default_config();
$site_contact = get_site_contact();
$normal_count = 6;
$premium_count = 18;

if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'quality2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'philosophy', 'lab', 'packing', 'cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) {
                    $q2[$k] = array_replace_recursive($q2[$k], $dec[$k]);
                }
            }
        }
    }
    $cnt_rows = db_fetch_all("SELECT `is_premium`, COUNT(*) AS c FROM `products` WHERE `status` IS NULL OR `status` NOT IN ('out_of_stock','inactive','draft','unpublished') GROUP BY `is_premium`");
    foreach ($cnt_rows as $cr) {
        if ((int)$cr['is_premium'] === 1) $premium_count = (int)$cr['c'];
        else $normal_count = (int)$cr['c'];
    }
}

$fq_img = static function (string $p): string {
    $c = ltrim(trim($p), '/');
    return ($c !== '' && is_file(__DIR__ . '/' . $c)) ? ($c . '?v=' . filemtime(__DIR__ . '/' . $c)) : $p;
};

$h2_css_ver = is_file(__DIR__ . '/assets/css/home-2.css')   ? filemtime(__DIR__ . '/assets/css/home-2.css')   : time();
$vp_css_ver = is_file(__DIR__ . '/assets/css/v2-pages.css') ? filemtime(__DIR__ . '/assets/css/v2-pages.css') : time();
$vp_js_ver  = is_file(__DIR__ . '/assets/js/v2-pages.js')   ? filemtime(__DIR__ . '/assets/js/v2-pages.js')   : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Food Quality &amp; Sourcing — Double Trishul Foods Agra</title>
  <meta name="description" content="Explore Double Trishul Foods 6-stage quality workflow across Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya and Pasta at our Agra facilities.">
  <meta name="theme-color" content="#C51F2B">
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/v2-pages.css?v=<?php echo $vp_css_ver; ?>">
</head>
<body class="h2-body">
  <a href="#q2-stages" class="h2-skip-link">Skip to quality process</a>

<?php
  $v2_active = 'quality';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="q2-main">
    <!-- 1. HERO BANNER (Exact .h2-hero-edge-wrap parity, zero-crop right framing) -->
    <section class="vp-hero is-tall" id="q2-hero" aria-labelledby="q2-hero-title">
      <?php if (is_file(__DIR__ . '/' . ltrim($q2['hero']['img'], '/'))): ?>
        <div class="vp-hero-media is-contain-right" aria-hidden="true">
          <img src="<?php echo htmlspecialchars($fq_img($q2['hero']['img'])); ?>"
               alt="Double Trishul Foods quality inspection and clean food ingredients"
               width="1600" height="900" fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>
      <div class="vp-hero-wrap h2-hero-edge-wrap">
        <div class="vp-hero-copy">
          <span class="h2-eyebrow vp-hero-eyebrow">
            <i data-lucide="shield-check" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($q2['hero']['eyebrow']); ?></span>
          </span>
          <h1 class="vp-hero-title" id="q2-hero-title">
            <span><?php echo htmlspecialchars($q2['hero']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($q2['hero']['title_2']); ?></span>
          </h1>
          <p class="vp-hero-desc"><?php echo htmlspecialchars($q2['hero']['desc']); ?></p>
          <div class="vp-hero-actions">
            <a href="#q2-stages" class="h2-btn h2-btn-red">
              <span>Our 6-Stage Process</span>
              <i data-lucide="arrow-down" width="16" height="16" aria-hidden="true"></i>
            </a>
            <a href="products" class="h2-btn h2-btn-outline">Explore Products</a>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. QUALITY SNAPSHOT STRIP -->
    <section class="fq-snap-sec" aria-label="Quality Overview">
      <div class="h2-container">
        <div class="fq-snap-grid">
          <div class="fq-snap-item">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="layers" width="20" height="20"></i></span>
            <div><span class="fq-snap-val">8 Categories</span><span class="fq-snap-lbl">Full kitchen food range</span></div>
          </div>
          <div class="fq-snap-item">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="check-check" width="20" height="20"></i></span>
            <div><span class="fq-snap-val">6-Stage Workflow</span><span class="fq-snap-lbl">Selection to sealed pack</span></div>
          </div>
          <div class="fq-snap-item">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="award" width="20" height="20"></i></span>
            <div><span class="fq-snap-val">2 Product Ranges</span><span class="fq-snap-lbl">Standard &amp; Premium</span></div>
          </div>
          <div class="fq-snap-item">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="map-pin" width="20" height="20"></i></span>
            <div><span class="fq-snap-val">Agra Units</span><span class="fq-snap-lbl">Rambagh &amp; Kuberpur</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- 3. QUALITY PHILOSOPHY (SPLIT) -->
    <section class="vp-sec is-tint" id="q2-philosophy">
      <div class="h2-container">
        <div class="vp-split">
          <div class="vp-split-media">
            <img src="<?php echo htmlspecialchars($fq_img($q2['philosophy']['img'])); ?>"
                 alt="Carefully selected wheat, chana dal, pulses, sooji and poha ingredients"
                 width="1000" height="750" loading="lazy" decoding="async">
          </div>
          <div>
            <span class="h2-eyebrow"><i data-lucide="wheat" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['philosophy']['eyebrow']); ?></span></span>
            <h2 class="h2-h2" style="margin-top:0.7rem;"><span><?php echo htmlspecialchars($q2['philosophy']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['philosophy']['title_2']); ?></span></h2>
            <p class="h2-lead" style="margin-top:0.75rem; max-width:54ch;"><?php echo htmlspecialchars($q2['philosophy']['desc']); ?></p>
            <ul class="vp-check-list">
              <?php foreach ($q2['philosophy']['points'] as $pt): ?>
                <li><i data-lucide="circle-check" width="18" height="18" aria-hidden="true"></i> <span><?php echo htmlspecialchars($pt); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. 6-STAGE QUALITY WORKFLOW -->
    <section class="vp-sec is-white" id="q2-stages">
      <div class="h2-container">
        <header class="vp-sec-head">
          <span class="h2-eyebrow"><i data-lucide="git-commit-horizontal" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['stages_head']['eyebrow']); ?></span></span>
          <h2 class="h2-h2"><span><?php echo htmlspecialchars($q2['stages_head']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['stages_head']['title_2']); ?></span></h2>
          <p class="h2-lead"><?php echo htmlspecialchars($q2['stages_head']['desc']); ?></p>
        </header>
        <div class="fq-stage-grid">
          <?php foreach ($q2['stages'] as $i => $st): ?>
            <article class="fq-stage-card">
              <div class="vp-card-top">
                <span class="vp-icon-box" aria-hidden="true"><i data-lucide="<?php echo htmlspecialchars($st['icon']); ?>" width="22" height="22"></i></span>
                <span class="fq-stage-badge">STEP 0<?php echo (int)($i + 1); ?></span>
              </div>
              <h3 class="vp-card-title"><?php echo htmlspecialchars($st['title']); ?></h3>
              <p class="vp-card-text"><?php echo htmlspecialchars($st['desc']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 5. CATEGORY-WISE QUALITY STANDARDS (ENTIRE PORTFOLIO) -->
    <section class="vp-sec is-tint" id="q2-categories">
      <div class="h2-container">
        <header class="vp-sec-head">
          <span class="h2-eyebrow"><i data-lucide="grid-2x2" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['categories_head']['eyebrow']); ?></span></span>
          <h2 class="h2-h2"><span><?php echo htmlspecialchars($q2['categories_head']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['categories_head']['title_2']); ?></span></h2>
          <p class="h2-lead"><?php echo htmlspecialchars($q2['categories_head']['desc']); ?></p>
        </header>
        <div class="fq-cat-grid">
          <?php foreach ($q2['categories'] as $cg): ?>
            <article class="fq-cat-card">
              <div class="fq-cat-head">
                <span class="vp-icon-box" aria-hidden="true"><i data-lucide="<?php echo htmlspecialchars($cg['icon']); ?>" width="21" height="21"></i></span>
                <div>
                  <span class="fq-cat-tag"><?php echo htmlspecialchars($cg['tag']); ?></span>
                  <h3 class="vp-card-title"><?php echo htmlspecialchars($cg['title']); ?></h3>
                </div>
              </div>
              <p class="vp-card-text"><?php echo htmlspecialchars($cg['desc']); ?></p>
              <ul class="fq-mini-list">
                <?php foreach ($cg['checks'] as $ck): ?>
                  <li><i data-lucide="check" width="15" height="15" aria-hidden="true"></i> <span><?php echo htmlspecialchars($ck); ?></span></li>
                <?php endforeach; ?>
              </ul>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 6. IN-PROCESS INSPECTION CHECKS (SPLIT) -->
    <section class="vp-sec is-white" id="q2-lab">
      <div class="h2-container">
        <div class="vp-split">
          <div>
            <span class="h2-eyebrow"><i data-lucide="microscope" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['lab']['eyebrow']); ?></span></span>
            <h2 class="h2-h2" style="margin-top:0.7rem;"><span><?php echo htmlspecialchars($q2['lab']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['lab']['title_2']); ?></span></h2>
            <p class="h2-lead" style="margin-top:0.75rem; max-width:52ch;"><?php echo htmlspecialchars($q2['lab']['desc']); ?></p>
            <div class="fq-metric-row">
              <?php foreach ($q2['lab']['metrics'] as $mt): ?>
                <div class="fq-metric-box">
                  <strong><?php echo htmlspecialchars($mt['title']); ?></strong>
                  <span><?php echo htmlspecialchars($mt['sub']); ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
          <div class="vp-split-media">
            <img src="<?php echo htmlspecialchars($fq_img($q2['lab']['img'])); ?>"
                 alt="In-process quality inspection bench at Double Trishul Foods"
                 width="1000" height="750" loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </section>

    <!-- 7. PACKAGING & FRESHNESS PROTECTION (SPLIT REVERSE) -->
    <section class="vp-sec is-tint" id="q2-packing">
      <div class="h2-container">
        <div class="vp-split fq-split-rev">
          <div>
            <span class="h2-eyebrow"><i data-lucide="package-check" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['packing']['eyebrow']); ?></span></span>
            <h2 class="h2-h2" style="margin-top:0.7rem;"><span><?php echo htmlspecialchars($q2['packing']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['packing']['title_2']); ?></span></h2>
            <p class="h2-lead" style="margin-top:0.75rem; max-width:52ch;"><?php echo htmlspecialchars($q2['packing']['desc']); ?></p>
            <ul class="vp-check-list">
              <?php foreach ($q2['packing']['points'] as $pt): ?>
                <li><i data-lucide="circle-check" width="18" height="18" aria-hidden="true"></i> <span><?php echo htmlspecialchars($pt); ?></span></li>
              <?php endforeach; ?>
            </ul>
          </div>
          <div class="vp-split-media">
            <img src="<?php echo htmlspecialchars($fq_img($q2['packing']['img'])); ?>"
                 alt="Clean sealed food-grade packaging for everyday kitchen staples"
                 width="1000" height="750" loading="lazy" decoding="async">
          </div>
        </div>
      </div>
    </section>

    <!-- 8. HYGIENE & STORAGE DISCIPLINE -->
    <section class="vp-sec is-white" id="q2-hygiene">
      <div class="h2-container">
        <header class="vp-sec-head">
          <span class="h2-eyebrow"><i data-lucide="shield" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['hygiene_head']['eyebrow']); ?></span></span>
          <h2 class="h2-h2"><span><?php echo htmlspecialchars($q2['hygiene_head']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['hygiene_head']['title_2']); ?></span></h2>
          <p class="h2-lead"><?php echo htmlspecialchars($q2['hygiene_head']['desc']); ?></p>
        </header>
        <div class="vp-grid-4">
          <?php foreach ($q2['hygiene'] as $hy): ?>
            <article class="vp-card">
              <span class="vp-icon-box" aria-hidden="true"><i data-lucide="<?php echo htmlspecialchars($hy['icon']); ?>" width="22" height="22"></i></span>
              <h3 class="vp-card-title"><?php echo htmlspecialchars($hy['title']); ?></h3>
              <p class="vp-card-text"><?php echo htmlspecialchars($hy['desc']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 9. BOTH RANGES + HOME KITCHEN TIPS -->
    <section class="vp-sec is-tint" id="q2-ranges">
      <div class="h2-container">
        <div class="vp-grid-2" style="margin-bottom:clamp(2.5rem, 4.5vw, 3.75rem);">
          <article class="vp-range-card">
            <div class="vp-range-logo-row">
              <img src="assets/img/logo/logo.png" alt="Double Trishul Standard Range" loading="lazy">
              <span class="h2-eyebrow"><?php echo (int)$normal_count; ?> Products</span>
            </div>
            <h3 class="vp-card-title">Standard Range</h3>
            <p class="vp-card-text">Chakki Atta, Special Tandoori Atta, Maida, Halwai &amp; Patent Maida, Sooji and Bran Dalia — dependable everyday packs for homes, halwais and retail stores.</p>
            <a href="products?range=normal#catalog" class="h2-btn h2-btn-outline" style="align-self:flex-start; margin-top:auto;">Explore Standard Range</a>
          </article>
          <article class="vp-range-card is-premium">
            <div class="vp-range-logo-row">
              <span class="vp-range-badge-red"><img src="assets/img/logo/logo-premium.png" alt="Double Trishul Premium Range" loading="lazy"></span>
              <span class="h2-eyebrow"><?php echo (int)$premium_count; ?> Products</span>
            </div>
            <h3 class="vp-card-title">Premium Range</h3>
            <p class="vp-card-text">Sharbati Atta, Besan, Special Sooji, Kesari Rawa, Whole Wheat Daliya, Poha, Pulses &amp; Cereals, Soya Chunks, Durum Wheat Pasta, Macaroni and Vermicelli.</p>
            <a href="products?range=premium#catalog" class="h2-btn h2-btn-red" style="align-self:flex-start; margin-top:auto;">Explore Premium Range</a>
          </article>
        </div>

        <header class="vp-sec-head">
          <span class="h2-eyebrow"><i data-lucide="sparkles" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($q2['tips_head']['eyebrow']); ?></span></span>
          <h2 class="h2-h2"><span><?php echo htmlspecialchars($q2['tips_head']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($q2['tips_head']['title_2']); ?></span></h2>
          <p class="h2-lead"><?php echo htmlspecialchars($q2['tips_head']['desc']); ?></p>
        </header>
        <div class="vp-grid-4">
          <?php foreach ($q2['tips'] as $tp): ?>
            <article class="vp-card">
              <span class="vp-icon-box" aria-hidden="true"><i data-lucide="<?php echo htmlspecialchars($tp['icon']); ?>" width="22" height="22"></i></span>
              <h3 class="vp-card-title"><?php echo htmlspecialchars($tp['title']); ?></h3>
              <p class="vp-card-text"><?php echo htmlspecialchars($tp['desc']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- 10. CTA -->
    <section class="vp-cta-wrap" aria-label="Direct Enquiry">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Direct Enquiry · Agra Office</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($q2['cta']['title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($q2['cta']['sub']); ?></p>
          </div>
          <div class="h2-cta-actions">
            <a href="contact" class="h2-btn h2-btn-white"><span>Contact Us</span><i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i></a>
            <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="h2-btn h2-btn-white-outline"><i data-lucide="phone" width="16" height="16" aria-hidden="true"></i><span><?php echo htmlspecialchars($site_contact['phone_primary']); ?></span></a>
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
