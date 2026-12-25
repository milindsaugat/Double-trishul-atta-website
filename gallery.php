<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — GALLERY PAGE 2 (Red & White Edition)
 * Pulls live `gallery_items` from site_settings (managed via gallery-cms.php)
 * with curated real local Agra facility/QC/kitchen/range fallback when empty.
 */
require_once __DIR__ . '/includes/db.php';

$g2_cfg = [
    'hero' => [
        'eyebrow' => 'Photos & Facilities · Agra',
        'title_1' => 'Inside Our World',
        'title_2' => 'In Pictures.',
        'desc'    => 'A look at our Agra facilities, quality checks, everyday Indian kitchen moments and Double Trishul product ranges.',
        'img'     => 'uploads/cms/a2-overview-facility.jpg',
    ],
    'cta' => [
        'title' => 'Want to visit our Agra office or enquire?',
        'sub'   => 'Get in touch with our Rambagh head office or Kuberpur manufacturing unit.',
    ],
];

$site_contact = get_site_contact();
$gal_items = [];

if (is_db_connected()) {
    $row_cfg = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'gallery2_config'");
    if (!empty($row_cfg['setting_value'])) {
        $dec = json_decode($row_cfg['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) $g2_cfg[$k] = array_replace_recursive($g2_cfg[$k], $dec[$k]);
            }
        }
    }

    $row_items = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'gallery_items'");
    if (!empty($row_items['setting_value'])) {
        $dec_items = json_decode($row_items['setting_value'], true);
        if (is_array($dec_items)) {
            foreach ($dec_items as $di) {
                $im = trim((string)($di['image'] ?? ''));
                if ($im !== '') {
                    $gal_items[] = [
                        'title'    => trim((string)($di['title'] ?? 'Double Trishul Foods')),
                        'category' => strtolower(trim((string)($di['category'] ?? 'facility'))),
                        'image'    => $im,
                    ];
                }
            }
        }
    }
}

// Curated verified local fallback (zero external URLs, zero missing files)
if (empty($gal_items)) {
    $gal_items = [
        ['category' => 'facility', 'title' => 'Production Supervisors — Agra Facility',        'image' => 'uploads/cms/a2-overview-facility.jpg'],
        ['category' => 'facility', 'title' => 'Double Trishul Plant Team — Rambagh & Kuberpur', 'image' => 'uploads/cms/h2-hero-brand-plant.jpg'],
        ['category' => 'quality',  'title' => 'Clean Raw Material & Grain Inspection',          'image' => 'uploads/cms/a2-quality-sourcing.jpg'],
        ['category' => 'quality',  'title' => 'Quality Control & Moisture Check Desk',          'image' => 'uploads/cms/a2-social-qc-lab.jpg'],
        ['category' => 'kitchen',  'title' => 'Soft Daily Rotis & Fresh Dough',                 'image' => 'uploads/cms/h2-craft-roti-dough.jpg'],
        ['category' => 'kitchen',  'title' => 'Everyday Indian Family Kitchen Moments',         'image' => 'uploads/cms/a2-social-family.jpg'],
        ['category' => 'kitchen',  'title' => 'Homestyle Meals Across Generations',             'image' => 'uploads/cms/h2-hero-family-spread.jpg'],
        ['category' => 'kitchen',  'title' => 'Warm Thali & Everyday Kitchen Staples',          'image' => 'uploads/cms/comm-family-trust.jpg'],
        ['category' => 'products', 'title' => 'Complete Double Trishul Range Lineup',           'image' => 'uploads/cms/h2-craft-range-packs.jpg'],
        ['category' => 'products', 'title' => 'Standard Range — Everyday Flour & Poha',         'image' => 'uploads/cms/p2-hero-standard.jpg'],
        ['category' => 'products', 'title' => 'Premium Range — Pasta, Soya & Pulses',           'image' => 'uploads/cms/p2-hero-premium.jpg'],
        ['category' => 'partners', 'title' => 'Distributor & Retail Partner Relationships',     'image' => 'uploads/cms/a2-social-partners.jpg'],
    ];
}

$cat_labels = [
    'facility' => 'Facilities',
    'quality'  => 'Quality & Sourcing',
    'kitchen'  => 'Kitchen Moments',
    'products' => 'Product Ranges',
    'partners' => 'Partners',
    'farms'    => 'Sourcing',
    'events'   => 'Events',
];

$cat_counts = ['all' => count($gal_items)];
foreach ($gal_items as $gi) {
    $ck = $gi['category'] ?: 'facility';
    $cat_counts[$ck] = ($cat_counts[$ck] ?? 0) + 1;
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
  <title>Gallery — Double Trishul Foods Agra</title>
  <meta name="description" content="Explore photos of Double Trishul Foods Agra facilities, quality checks, everyday Indian kitchen moments and both product ranges.">
  <meta name="theme-color" content="#C51F2B">
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/v2-pages.css?v=<?php echo $vp_css_ver; ?>">
</head>
<body class="h2-body">
  <a href="#g2-grid" class="h2-skip-link">Skip to gallery photos</a>

<?php
  $v2_active = 'gallery';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="g2-main">
    <!-- 1. HERO -->
    <section class="vp-hero is-tall" id="g2-hero" aria-labelledby="g2-hero-title">
      <?php if (is_file(__DIR__ . '/' . ltrim($g2_cfg['hero']['img'], '/'))): ?>
        <div class="vp-hero-media is-facility" aria-hidden="true">
          <img src="<?php echo htmlspecialchars($g2_cfg['hero']['img']); ?>"
               alt="Double Trishul Foods Agra production facility"
               width="1200" height="800" fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>
      <div class="vp-hero-wrap h2-hero-edge-wrap">
        <div class="vp-hero-copy">
          <span class="h2-eyebrow vp-hero-eyebrow">
            <i data-lucide="images" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($g2_cfg['hero']['eyebrow']); ?></span>
          </span>
          <h1 class="vp-hero-title" id="g2-hero-title">
            <span><?php echo htmlspecialchars($g2_cfg['hero']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($g2_cfg['hero']['title_2']); ?></span>
          </h1>
          <p class="vp-hero-desc"><?php echo htmlspecialchars($g2_cfg['hero']['desc']); ?></p>
          <div class="vp-hero-stats">
            <div class="h2-fact"><span class="h2-fact-val"><?php echo count($gal_items); ?></span><span class="h2-fact-label">Photos</span></div>
            <div class="h2-fact"><span class="h2-fact-val"><?php echo max(1, count($cat_counts) - 1); ?></span><span class="h2-fact-label">Albums</span></div>
            <div class="h2-fact"><span class="h2-fact-val">Agra</span><span class="h2-fact-label">Rambagh &amp; Kuberpur</span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. FILTERABLE GALLERY + NATIVE <dialog> LIGHTBOX -->
    <section class="vp-sec is-tint" id="g2-grid">
      <div class="h2-container">
        <div class="vp-filter-bar" role="group" aria-label="Filter gallery photos" data-vp-filter-group="gallery">
          <?php foreach ($cat_counts as $ck => $cnum):
            $lbl = ($ck === 'all') ? 'All Photos' : ($cat_labels[$ck] ?? ucfirst($ck));
          ?>
            <button type="button"
                    class="vp-pill<?php echo $ck === 'all' ? ' is-active' : ''; ?>"
                    data-vp-cat="<?php echo htmlspecialchars($ck); ?>"
                    aria-pressed="<?php echo $ck === 'all' ? 'true' : 'false'; ?>">
              <span><?php echo htmlspecialchars($lbl); ?></span>
              <span class="vp-pill-num"><?php echo (int)$cnum; ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="vp-gal-grid">
          <?php foreach ($gal_items as $gi):
            $ck = $gi['category'] ?: 'facility';
            $lbl = $cat_labels[$ck] ?? ucfirst($ck);
            $img = $gi['image'];
            $title = $gi['title'];
            if (!preg_match('/^https?:\/\//', $img) && !is_file(__DIR__ . '/' . ltrim($img, '/'))) continue;
          ?>
            <button type="button"
                    class="vp-gal-item"
                    data-vp-item="gallery"
                    data-cat="<?php echo htmlspecialchars($ck); ?>"
                    data-img="<?php echo htmlspecialchars($img); ?>"
                    data-title="<?php echo htmlspecialchars($title); ?>"
                    aria-label="Preview <?php echo htmlspecialchars($title); ?>">
              <span class="vp-gal-media">
                <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($title); ?>" width="800" height="600" loading="lazy" decoding="async">
                <span class="vp-gal-zoom" aria-hidden="true"><i data-lucide="zoom-in" width="17" height="17"></i></span>
              </span>
              <span class="vp-gal-cap">
                <span class="vp-gal-cat"><?php echo htmlspecialchars($lbl); ?></span>
                <span class="vp-gal-title"><?php echo htmlspecialchars($title); ?></span>
              </span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="vp-empty" data-vp-empty="gallery">
          <p style="margin:0; color:var(--h2-ink-soft);">No photos found in this category.</p>
        </div>
      </div>
    </section>

    <!-- 3. CTA -->
    <section class="vp-cta-wrap" aria-label="Visit or Contact">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Double Trishul Foods · Agra</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($g2_cfg['cta']['title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($g2_cfg['cta']['sub']); ?></p>
          </div>
          <div class="h2-cta-actions">
            <a href="contact" class="h2-btn h2-btn-white"><span>Contact Us</span><i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i></a>
            <a href="products" class="h2-btn h2-btn-white-outline"><span>View Products</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>

  <!-- Native <dialog> Lightbox -->
  <dialog class="vp-lightbox" id="vpLightbox" aria-label="Photo Preview">
    <div class="vp-lb-inner">
      <button type="button" class="vp-lb-close" id="vpLbClose" aria-label="Close preview">
        <i data-lucide="x" width="22" height="22" aria-hidden="true"></i>
      </button>
      <div class="vp-lb-frame">
        <img id="vpLbImg" src="" alt="">
      </div>
      <div class="vp-lb-bar">
        <button type="button" class="vp-lb-nav" id="vpLbPrev" aria-label="Previous photo">
          <i data-lucide="chevron-left" width="22" height="22" aria-hidden="true"></i>
        </button>
        <div class="vp-lb-meta">
          <p class="vp-lb-title" id="vpLbTitle"></p>
          <span class="vp-lb-count" id="vpLbCount"></span>
        </div>
        <button type="button" class="vp-lb-nav" id="vpLbNext" aria-label="Next photo">
          <i data-lucide="chevron-right" width="22" height="22" aria-hidden="true"></i>
        </button>
      </div>
    </div>
  </dialog>

<?php include __DIR__ . '/includes/v2-footer.php'; ?>
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="assets/js/v2-pages.js?v=<?php echo $vp_js_ver; ?>" defer></script>
</body>
</html>
