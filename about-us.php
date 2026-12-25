<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ABOUT PAGE 2 (Red & White Editorial Edition)
 * Architecture inspired by leading Indian FMCG About flow (Pansari-style storytelling rhythm):
 *   Hero → Snapshot → Company Overview → Brand Purpose (Mission & Vision) →
 *   Key Milestones Timeline → Four Pillars → Food Quality & Sourcing →
 *   Two Brands → Leadership → Social Commitment → Direct Enquiry CTA → Footer
 * Design System: Exact parity with home-2.php (#C51F2B & #FFFFFF · DM Sans + Inter · Lucide)
 * Live CMS: Synchronized with admin/about2-cms.php (site_settings key: about2_config)
 *           plus live fallbacks to about_sec_* and home_sec_owners.
 */
require_once __DIR__ . '/includes/db.php';

function a2_default_config(): array {
    return [
        'hero' => [
            'eyebrow'   => 'Agra Food Manufacturer · 45+ Years',
            'title_1'   => 'Tradition, Quality &',
            'title_2'   => '45+ Years of Trust.',
            'desc'      => 'Rooted in Agra for over four decades, Double Trishul Foods brings dependable everyday staples — Atta, Maida, Besan, Sooji, Rawa, Daliya, Poha, Pulses, Soya and Pasta — to Indian kitchens.',
            'img'       => 'uploads/cms/about-origin-family.jpg',
            'cta_1_txt' => 'Explore Our Story',
            'cta_1_url' => '#a2-overview',
            'cta_2_txt' => 'View Products',
            'cta_2_url' => 'products#catalog',
        ],
        'snapshot' => [
            ['icon' => 'award',         'val' => '45+ Yrs',  'label' => 'Agra Heritage'],
            ['icon' => 'package',       'val' => '24',       'label' => 'Food Products'],
            ['icon' => 'layout-grid',   'val' => '8',        'label' => 'Kitchen Categories'],
            ['icon' => 'factory',       'val' => '2 Units',  'label' => 'Rambagh & Kuberpur'],
        ],
        'overview' => [
            'eyebrow' => 'Company Overview',
            'title_1' => 'A Multi-Category Brand,',
            'title_2' => 'Built on Everyday Trust.',
            'p1'      => 'Double Trishul Foods is a diversified Indian food brand from Agra supplying essential kitchen staples across homes, sweet makers and retail counters. While generations know our name, our portfolio goes well beyond flour — spanning Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya Products, Pasta and Vermicelli.',
            'p2'      => 'Across our modern Rambagh and Kuberpur facilities in Agra, dedicated teams oversee ingredient cleaning, steady processing and secure packing so every category maintains dependable quality and consistent everyday taste.',
            'img'     => 'uploads/cms/a2-overview-facility.jpg',
        ],
        'purpose' => [
            'eyebrow'       => 'Brand Purpose',
            'title_1'       => 'Our Guiding',
            'title_2'       => 'Mission & Vision.',
            'desc'          => 'The principles that shape our product quality, everyday kitchens and partnerships.',
            'mission_title' => 'Our Mission',
            'mission_desc'  => 'To bring dependable food essentials to every household through carefully selected ingredients, thoughtful processing and consistent attention to quality.',
            'mission_p1'    => 'Carefully Selected Ingredients',
            'mission_p2'    => 'Consistent Processing Standards',
            'mission_p3'    => 'Everyday Essentials for Indian Kitchens',
            'vision_title'  => 'Our Vision',
            'vision_desc'   => 'To grow as a trusted Indian FMCG food brand, reaching more families and retail partners while staying true to quality, care and responsibility.',
            'vision_p1'     => 'Growing Family Trust',
            'vision_p2'     => 'Expanding Our Product Reach',
            'vision_p3'     => 'Preserving Indian Food Values',
        ],
        'timeline' => [
            'eyebrow'    => 'Key Milestones',
            'title_1'    => 'A Journey of',
            'title_2'    => 'Growth & Trust.',
            'desc'       => 'Steady expansion from stone milling roots in Agra to a diversified Indian food portfolio.',
            'milestones' => [
                ['year' => '2008',  'location' => 'Foundry Nagar, Agra',      'icon' => 'flag',         'title' => 'Founding Milling Operations',       'desc' => 'Started our dedicated milling facility in Agra focused on delivering dependable everyday flour directly to retail consumers and families.'],
                ['year' => '2012',  'location' => 'Dedicated Besan Unit',     'icon' => 'wheat',        'title' => 'Pure Chana Besan Expansion',        'desc' => 'Added micro-sieving capabilities for Chana Besan, steadily becoming a regular choice for Agra kitchens and traditional sweet makers.'],
                ['year' => '2016',  'location' => 'Agra Retail Network',      'icon' => 'home',         'title' => 'Wider Household Presence',          'desc' => 'Built consistent distribution across Agra neighbourhoods through dependable batch quality, clean packaging and timely replenishment.'],
                ['year' => '2020',  'location' => 'Modern Cleaning Systems',  'icon' => 'scan-search',  'title' => 'Optical Cleaning Upgrade',          'desc' => 'Introduced multi-stage cleaning and optical sorting to strengthen grain cleanliness and consistency across our flours, pulses and staples.'],
                ['year' => '2024+', 'location' => 'Diversified FMCG Range',   'icon' => 'trending-up',  'title' => 'Two Ranges & Regional Growth',      'desc' => 'Expanded into 8 kitchen categories under Double Trishul and Double Trishul Premium, serving homes, retailers and distributors across UP.'],
            ],
        ],
        'pillars' => [
            'eyebrow'  => 'The Double Trishul Promise',
            'title_1'  => 'Four Pillars of',
            'title_2'  => 'Our Brand.',
            'desc'     => 'The values that define every product we bring to your kitchen.',
            'c1_icon'  => 'leaf',            'c1_title' => 'Quality Ingredients',  'c1_desc' => 'We believe every good food product begins with carefully chosen raw ingredients and close attention to quality.',
            'c2_icon'  => 'shield-check',    'c2_title' => 'Careful Processing',   'c2_desc' => 'Thoughtful processing and attention to detail help us maintain consistency across our complete product range.',
            'c3_icon'  => 'utensils',        'c3_title' => 'Everyday Variety',     'c3_desc' => 'From daily flours and besan to pulses, poha, soya and pasta, we serve diverse Indian cooking needs.',
            'c4_icon'  => 'heart-handshake', 'c4_title' => 'Trust & Commitment',   'c4_desc' => 'Our commitment is to deliver dependable food essentials with care, responsibility and consistency.',
        ],
        'quality' => [
            'eyebrow'         => 'Food Quality & Sourcing',
            'title_1'         => 'Good Food Starts',
            'title_2'         => 'With Good Grains.',
            'desc'            => 'We pick clean grains, pulses and everyday raw materials carefully so every pack — from atta and besan to poha and pasta — stays fresh and reliable.',
            'img'             => 'uploads/cms/a2-quality-sourcing.jpg',
            'card1_badge'     => 'Ingredient Check',   'card1_icon' => 'leaf',            'card1_title' => 'Clean Raw Materials',         'card1_desc' => 'We check wheat, chana dal, pulses and grains carefully before milling or packing.',
            'card2_badge'     => 'Sourcing Standards', 'card2_icon' => 'clipboard-check', 'card2_title' => 'Trusted Supply Partners',     'card2_desc' => 'We work with steady suppliers to keep ingredient quality consistent in every batch.',
            'card3_badge'     => 'Steady Stock',       'card3_icon' => 'package',         'card3_title' => 'Regular Availability',        'card3_desc' => 'Our buying and packing schedule helps keep shops and homes stocked all year.',
            'guarantee_badge' => 'Our Promise',        'guarantee_icon' => 'shield-check', 'guarantee_title' => 'Consistent Everyday Quality', 'guarantee_sub' => 'Same clean finish and dependable taste across both Double Trishul ranges.',
        ],
        'brands' => [
            'eyebrow'      => 'Our Brands',
            'title_1'      => 'Two Ranges Under',
            'title_2'      => 'One Trusted Name.',
            'desc'         => 'Explore our everyday household packs alongside our expanded Double Trishul Premium range.',
            'normal_name'  => 'Double Trishul',
            'normal_sub'   => 'Everyday Range · Chakki Atta, Special Tandoori Atta, Maida varieties, Sooji & Bran Dalia.',
            'normal_url'   => 'products?range=normal#catalog',
            'premium_name' => 'Double Trishul Premium',
            'premium_sub'  => 'Premium Range · Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta.',
            'premium_url'  => 'products?range=premium#catalog',
        ],
        'leadership' => [
            'eyebrow'      => 'Leadership',
            'title_1'      => 'Behind the Brand:',
            'title_2'      => 'Our Founders.',
            'desc'         => 'Dedicated leadership uniting traditional Indian food values with steady modern standards in Agra.',
            'owner1_name'  => 'Satish Chand Garg', 'owner1_role' => 'Brand Owner · 45 Years Experience', 'owner1_bio' => 'Leading Double Trishul Foods in Agra with 45 years of experience in grain procurement, milling and brand growth.', 'owner1_photo' => 'uploads/cms/owner-satish-chand-garg.jpg',
            'owner2_name'  => 'Piyush Garg',       'owner2_role' => 'Brand Owner · 16 Years Experience', 'owner2_bio' => "Bringing 16 years of experience in operations, product quality and supply across Double Trishul's food ranges.", 'owner2_photo' => 'uploads/cms/owner-piyush-garg.jpg',
            'owner3_name'  => 'Ashish Garg',       'owner3_role' => 'Brand Owner · 14 Years Experience', 'owner3_bio' => 'Contributing 14 years of experience in retail partnerships, distribution and business expansion.', 'owner3_photo' => 'uploads/cms/owner-ashish-garg.jpg',
        ],
        'community' => [
            'eyebrow'  => 'Social Initiatives',
            'title_1'  => 'More Than Food,',
            'title_2'  => 'A Promise of Trust.',
            'desc'     => 'From everyday kitchen essentials to products shared across generations, we believe in building lasting relationships through quality, care and responsibility.',
            'c1_img'   => 'uploads/cms/a2-social-family.jpg',   'c1_icon' => 'heart-handshake', 'c1_title' => 'Built on Family Trust', 'c1_desc' => 'We strive to bring dependable food essentials to everyday kitchens, creating trust through consistency and care.',
            'c2_img'   => 'uploads/cms/a2-social-partners.jpg', 'c2_icon' => 'users',           'c2_title' => 'Growing Together',      'c2_desc' => 'We value the relationships we build with our customers, distributors, suppliers and business partners.',
            'c3_img'   => 'uploads/cms/a2-social-qc-lab.jpg',   'c3_icon' => 'sprout',          'c3_title' => 'Mindful Practices',     'c3_desc' => 'We believe in thoughtful production practices, responsible resource use and continuous improvement.',
        ],
        'cta' => [
            'title' => 'Looking for retail, bulk or distributor supply?',
            'sub'   => 'Call our Agra office directly or send an enquiry for Double Trishul and Double Trishul Premium pack rates.',
        ],
    ];
}

function a2_asset_exists(string $path): bool {
    $p = trim($path);
    if ($p === '') return false;
    if (strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0) return true;
    return is_file(__DIR__ . '/' . ltrim($p, '/'));
}

function a2_initials(string $name): string {
    $clean = preg_replace('/^(Shri|Smt\.?|Mr\.?|Mrs\.?|Dr\.?)\s+/i', '', trim($name));
    $parts = preg_split('/\s+/', trim((string)$clean));
    if (!$parts || $parts[0] === '') return 'DT';
    $out = strtoupper(substr($parts[0], 0, 1));
    if (count($parts) > 1) $out .= strtoupper(substr(end($parts), 0, 1));
    return $out;
}

$a2 = a2_default_config();
$site_contact = get_site_contact();
$live_product_count = 24;
$a2_normal_count = 6;
$a2_premium_count = 18;

if (is_db_connected()) {
    // Live product counts for Snapshot & Full-Width Dual Brand Showcase
    $cnt_row = db_fetch_one("SELECT COUNT(*) AS c, SUM(CASE WHEN `is_premium` = 1 THEN 1 ELSE 0 END) AS prem, SUM(CASE WHEN `is_premium` = 1 THEN 0 ELSE 1 END) AS norm FROM `products` WHERE `status` IS NULL OR `status` NOT IN ('out_of_stock','inactive','draft','unpublished')");
    if (!empty($cnt_row['c'])) {
        $live_product_count = (int)$cnt_row['c'];
        $a2_premium_count = (int)($cnt_row['prem'] ?? 18);
        $a2_normal_count  = (int)($cnt_row['norm'] ?? 6);
        $a2['snapshot'][1]['val'] = (string)$live_product_count;
    }

    // Pull live Leadership photos/names from home_sec_owners if configured
    $owners_row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'home_sec_owners'");
    if (!empty($owners_row['setting_value'])) {
        $dec_own = json_decode($owners_row['setting_value'], true);
        if (is_array($dec_own)) {
            foreach (['owner1_name','owner1_role','owner1_bio','owner1_photo','owner2_name','owner2_role','owner2_bio','owner2_photo','owner3_name','owner3_role','owner3_bio','owner3_photo'] as $ok) {
                if (isset($dec_own[$ok]) && trim((string)$dec_own[$ok]) !== '') {
                    $a2['leadership'][$ok] = trim((string)$dec_own[$ok]);
                }
            }
        }
    }

    // Merge about2_config overrides saved from admin/about2-cms.php
    $row_cfg = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'about2_config'");
    if (!empty($row_cfg['setting_value'])) {
        $dec = json_decode($row_cfg['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero','overview','purpose','timeline','pillars','quality','brands','leadership','community','cta'] as $secKey) {
                if (!empty($dec[$secKey]) && is_array($dec[$secKey])) {
                    $a2[$secKey] = array_replace_recursive($a2[$secKey], $dec[$secKey]);
                }
            }
            if (!empty($dec['snapshot']) && is_array($dec['snapshot'])) {
                $a2['snapshot'] = array_values($dec['snapshot']);
            }
            if (!empty($dec['timeline']['milestones']) && is_array($dec['timeline']['milestones'])) {
                $a2['timeline']['milestones'] = array_values($dec['timeline']['milestones']);
            }
        }
    }
}

$h2_css_ver = is_file(__DIR__ . '/assets/css/home-2.css')  ? filemtime(__DIR__ . '/assets/css/home-2.css')  : time();
$a2_css_ver = is_file(__DIR__ . '/assets/css/about-2.css') ? filemtime(__DIR__ . '/assets/css/about-2.css') : time();
$a2_js_ver  = is_file(__DIR__ . '/assets/js/about-2.js')   ? filemtime(__DIR__ . '/assets/js/about-2.js')   : time();

$a2_json_ld = [
    '@context' => 'https://schema.org',
    '@type'    => 'AboutPage',
    'name'     => 'About Double Trishul Foods — Agra',
    'url'      => 'https://doubletrishulatta.com/about-us',
    'mainEntity' => [
        '@type' => 'Organization',
        'name'  => 'Double Trishul Foods',
        'url'   => 'https://doubletrishulatta.com/',
        'logo'  => 'https://doubletrishulatta.com/assets/img/logo/logo.png',
        'telephone' => $site_contact['phone_primary'],
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $site_contact['address_headoffice'],
            'addressLocality' => 'Agra',
            'addressRegion' => 'Uttar Pradesh',
            'postalCode' => '282006',
            'addressCountry' => 'IN',
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us — Double Trishul Foods Agra | 45+ Years of Trust</title>
  <meta name="description" content="Discover Double Trishul Foods (Agra): 45+ years of food heritage, mission &amp; vision, key milestones, leadership, quality standards and two ranges — Double Trishul &amp; Double Trishul Premium.">
  <meta name="theme-color" content="#C51F2B">

  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/logo/favicon.png">

  <!-- Strictly Inter & DM Sans (Exact match to home-2.php) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Shared Red & White Design System + About 2 Scoped Styles -->
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/about-2.css?v=<?php echo $a2_css_ver; ?>">

  <script type="application/ld+json"><?php echo json_encode($a2_json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</head>
<body class="h2-body">
  <a href="#a2-main" class="h2-skip-link">Skip to content</a>

<?php
  $v2_active = 'about';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="a2-main">
    <!-- ======================================================================
         1. HERO SECTION — Feathered Editorial Visual (home-2.php signature!)
         ====================================================================== -->
    <section class="a2-hero" id="a2-hero" aria-labelledby="a2-hero-title">
      <?php if (a2_asset_exists($a2['hero']['img'])): ?>
        <div class="a2-hero-media" aria-hidden="true">
          <img src="<?php echo htmlspecialchars($a2['hero']['img']); ?>"
               alt="Double Trishul Foods family kitchen with Sharbati Atta and Chana Besan"
               width="1200" height="900" fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>

      <div class="a2-hero-wrap h2-hero-edge-wrap">
        <div class="a2-hero-copy">
          <span class="h2-eyebrow a2-hero-eyebrow">
            <i data-lucide="badge-check" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['hero']['eyebrow']); ?></span>
          </span>
          <h1 class="a2-hero-title" id="a2-hero-title">
            <span><?php echo htmlspecialchars($a2['hero']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['hero']['title_2']); ?></span>
          </h1>
          <p class="a2-hero-desc"><?php echo htmlspecialchars($a2['hero']['desc']); ?></p>
          <div class="a2-hero-actions">
            <a href="<?php echo htmlspecialchars($a2['hero']['cta_1_url']); ?>" class="h2-btn h2-btn-red">
              <span><?php echo htmlspecialchars($a2['hero']['cta_1_txt']); ?></span>
              <i data-lucide="arrow-down" class="is-arrow" aria-hidden="true"></i>
            </a>
            <a href="<?php echo htmlspecialchars($a2['hero']['cta_2_url']); ?>" class="h2-btn h2-btn-outline">
              <span><?php echo htmlspecialchars($a2['hero']['cta_2_txt']); ?></span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         2. SNAPSHOT METRICS BAND (Pansari-inspired Snapshot)
         ====================================================================== -->
    <section class="a2-snapshot" aria-label="Double Trishul At a Glance">
      <div class="h2-container">
        <div class="a2-snapshot-grid">
          <?php foreach ($a2['snapshot'] as $st): ?>
            <div class="a2-stat-card">
              <div class="a2-stat-icon" aria-hidden="true">
                <i data-lucide="<?php echo htmlspecialchars($st['icon'] ?? 'award'); ?>" width="22" height="22"></i>
              </div>
              <div>
                <div class="a2-stat-val"><?php echo htmlspecialchars($st['val'] ?? ''); ?></div>
                <div class="a2-stat-label"><?php echo htmlspecialchars($st['label'] ?? ''); ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         3. COMPANY OVERVIEW (Rooted in Agra Tradition)
         ====================================================================== -->
    <section class="a2-section is-white" id="a2-overview" aria-labelledby="a2-overview-heading">
      <div class="h2-container">
        <div class="a2-overview-grid">
          <div class="a2-overview-media">
            <?php if (a2_asset_exists($a2['overview']['img'])): ?>
              <img src="<?php echo htmlspecialchars($a2['overview']['img']); ?>"
                   alt="Double Trishul Foods supervisors reviewing production standards inside our modern Agra food facility"
                   width="1200" height="900" loading="lazy" decoding="async">
            <?php endif; ?>
          </div>

          <div class="a2-overview-copy">
            <span class="h2-eyebrow">
              <i data-lucide="landmark" width="14" height="14" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($a2['overview']['eyebrow']); ?></span>
            </span>
            <h2 class="a2-h2" id="a2-overview-heading">
              <span><?php echo htmlspecialchars($a2['overview']['title_1']); ?></span>
              <span class="is-red"><?php echo htmlspecialchars($a2['overview']['title_2']); ?></span>
            </h2>
            <p><?php echo htmlspecialchars($a2['overview']['p1']); ?></p>
            <?php if (!empty(trim($a2['overview']['p2']))): ?>
              <p><?php echo htmlspecialchars($a2['overview']['p2']); ?></p>
            <?php endif; ?>
            <div class="a2-overview-tags">
              <span class="a2-mini-tag"><i data-lucide="layers" width="14" height="14" aria-hidden="true"></i> Flours &amp; Besan</span>
              <span class="a2-mini-tag"><i data-lucide="check-circle-2" width="14" height="14" aria-hidden="true"></i> Sooji, Daliya &amp; Poha</span>
              <span class="a2-mini-tag"><i data-lucide="utensils" width="14" height="14" aria-hidden="true"></i> Pulses, Soya &amp; Pasta</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         4. BRAND PURPOSE — MISSION & VISION (Dual Contrast Cards)
         ====================================================================== -->
    <section class="a2-section is-tint" id="a2-purpose" aria-labelledby="a2-purpose-heading">
      <div class="h2-container">
        <header class="a2-sec-head">
          <span class="h2-eyebrow">
            <i data-lucide="compass" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['purpose']['eyebrow']); ?></span>
          </span>
          <h2 class="a2-h2" id="a2-purpose-heading">
            <span><?php echo htmlspecialchars($a2['purpose']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['purpose']['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim($a2['purpose']['desc']))): ?>
            <p class="a2-lead"><?php echo htmlspecialchars($a2['purpose']['desc']); ?></p>
          <?php endif; ?>
        </header>

        <div class="a2-mv-grid">
          <!-- Mission -->
          <article class="a2-mv-card">
            <div class="a2-mv-head">
              <div class="a2-mv-icon" aria-hidden="true"><i data-lucide="target" width="24" height="24"></i></div>
              <div>
                <span class="a2-mv-kicker">Core Purpose</span>
                <h3 class="a2-mv-title"><?php echo htmlspecialchars($a2['purpose']['mission_title']); ?></h3>
              </div>
            </div>
            <p class="a2-mv-desc"><?php echo htmlspecialchars($a2['purpose']['mission_desc']); ?></p>
            <ul class="a2-mv-list">
              <?php foreach (['mission_p1','mission_p2','mission_p3'] as $pk):
                if (empty(trim($a2['purpose'][$pk] ?? ''))) continue; ?>
                <li>
                  <span class="a2-mv-check" aria-hidden="true"><i data-lucide="check" width="13" height="13"></i></span>
                  <span><?php echo htmlspecialchars($a2['purpose'][$pk]); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </article>

          <!-- Vision -->
          <article class="a2-mv-card is-vision">
            <div class="a2-mv-head">
              <div class="a2-mv-icon" aria-hidden="true"><i data-lucide="eye" width="24" height="24"></i></div>
              <div>
                <span class="a2-mv-kicker">Our Direction</span>
                <h3 class="a2-mv-title"><?php echo htmlspecialchars($a2['purpose']['vision_title']); ?></h3>
              </div>
            </div>
            <p class="a2-mv-desc"><?php echo htmlspecialchars($a2['purpose']['vision_desc']); ?></p>
            <ul class="a2-mv-list">
              <?php foreach (['vision_p1','vision_p2','vision_p3'] as $vk):
                if (empty(trim($a2['purpose'][$vk] ?? ''))) continue; ?>
                <li>
                  <span class="a2-mv-check" aria-hidden="true"><i data-lucide="check" width="13" height="13"></i></span>
                  <span><?php echo htmlspecialchars($a2['purpose'][$vk]); ?></span>
                </li>
              <?php endforeach; ?>
            </ul>
          </article>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         5. KEY MILESTONES TIMELINE (Clean Alternating Vertical Timeline)
         ====================================================================== -->
    <section class="a2-section is-white" id="a2-milestones" aria-labelledby="a2-milestones-heading">
      <div class="h2-container">
        <header class="a2-sec-head">
          <span class="h2-eyebrow">
            <i data-lucide="calendar-clock" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['timeline']['eyebrow']); ?></span>
          </span>
          <h2 class="a2-h2" id="a2-milestones-heading">
            <span><?php echo htmlspecialchars($a2['timeline']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['timeline']['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim($a2['timeline']['desc']))): ?>
            <p class="a2-lead"><?php echo htmlspecialchars($a2['timeline']['desc']); ?></p>
          <?php endif; ?>
        </header>

        <div class="a2-timeline">
          <?php foreach ($a2['timeline']['milestones'] as $mi => $m):
            $is_left = ($mi % 2 === 0);
          ?>
            <article class="a2-tl-row <?php echo $is_left ? 'is-left' : 'is-right'; ?>">
              <div class="a2-tl-card">
                <div class="a2-tl-mobile-meta"><?php echo htmlspecialchars($m['year']); ?><?php if (!empty($m['location'])): ?> · <?php echo htmlspecialchars($m['location']); ?><?php endif; ?></div>
                <h3 class="a2-tl-title"><?php echo htmlspecialchars($m['title']); ?></h3>
                <p class="a2-tl-desc"><?php echo htmlspecialchars($m['desc']); ?></p>
              </div>
              <div class="a2-tl-node" aria-hidden="true">
                <i data-lucide="<?php echo htmlspecialchars($m['icon'] ?? 'flag'); ?>" width="18" height="18"></i>
              </div>
              <div class="a2-tl-year-side" aria-hidden="true">
                <span class="a2-tl-year"><?php echo htmlspecialchars($m['year']); ?></span>
                <?php if (!empty($m['location'])): ?>
                  <span class="a2-tl-loc"><?php echo htmlspecialchars($m['location']); ?></span>
                <?php endif; ?>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         6. FOUR PILLARS OF OUR BRAND (Brand Values)
         ====================================================================== -->
    <section class="a2-section is-tint" id="a2-pillars" aria-labelledby="a2-pillars-heading">
      <div class="h2-container">
        <header class="a2-sec-head">
          <span class="h2-eyebrow">
            <i data-lucide="shield-check" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['pillars']['eyebrow']); ?></span>
          </span>
          <h2 class="a2-h2" id="a2-pillars-heading">
            <span><?php echo htmlspecialchars($a2['pillars']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['pillars']['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim($a2['pillars']['desc']))): ?>
            <p class="a2-lead"><?php echo htmlspecialchars($a2['pillars']['desc']); ?></p>
          <?php endif; ?>
        </header>

        <div class="a2-pillars-grid">
          <?php for ($p = 1; $p <= 4; $p++): ?>
            <article class="a2-pillar-card">
              <div class="a2-pillar-top">
                <div class="a2-pillar-icon" aria-hidden="true">
                  <i data-lucide="<?php echo htmlspecialchars($a2['pillars']["c{$p}_icon"] ?? 'leaf'); ?>" width="22" height="22"></i>
                </div>
                <span class="a2-pillar-num" aria-hidden="true">0<?php echo $p; ?></span>
              </div>
              <h3 class="a2-pillar-title"><?php echo htmlspecialchars($a2['pillars']["c{$p}_title"]); ?></h3>
              <p class="a2-pillar-desc"><?php echo htmlspecialchars($a2['pillars']["c{$p}_desc"]); ?></p>
            </article>
          <?php endfor; ?>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         7. FOOD QUALITY & RESPONSIBLE SOURCING (Unified 4-Row Panel)
         ====================================================================== -->
    <section class="a2-section is-white" id="a2-quality" aria-labelledby="a2-quality-heading">
      <div class="h2-container">
        <div class="a2-quality-grid">
          <div>
            <header class="a2-sec-head is-left" style="margin-bottom:0;">
              <span class="h2-eyebrow">
                <i data-lucide="leaf" width="14" height="14" aria-hidden="true"></i>
                <span><?php echo htmlspecialchars($a2['quality']['eyebrow']); ?></span>
              </span>
              <h2 class="a2-h2" id="a2-quality-heading">
                <span><?php echo htmlspecialchars($a2['quality']['title_1']); ?></span>
                <span class="is-red"><?php echo htmlspecialchars($a2['quality']['title_2']); ?></span>
              </h2>
              <p class="a2-lead"><?php echo htmlspecialchars($a2['quality']['desc']); ?></p>
            </header>

            <?php if (a2_asset_exists($a2['quality']['img'])): ?>
              <div class="a2-quality-photo">
                <img src="<?php echo htmlspecialchars($a2['quality']['img']); ?><?php echo strpos($a2['quality']['img'], '?') === false && is_file(__DIR__ . '/' . ltrim($a2['quality']['img'], '/')) ? ('?v=' . filemtime(__DIR__ . '/' . ltrim($a2['quality']['img'], '/'))) : ''; ?>"
                     alt="Food quality specialist inspecting wheat, chickpeas, chana dal, green moong dal and poha in stainless-steel bowls inside our modern clean grading room"
                     width="1200" height="750" loading="lazy" decoding="async">
              </div>
            <?php endif; ?>
          </div>

          <div class="a2-quality-panel">
            <?php
              $q_rows = [
                ['num' => '01', 'badge' => $a2['quality']['card1_badge'],     'icon' => $a2['quality']['card1_icon'],     'title' => $a2['quality']['card1_title'],     'desc' => $a2['quality']['card1_desc']],
                ['num' => '02', 'badge' => $a2['quality']['card2_badge'],     'icon' => $a2['quality']['card2_icon'],     'title' => $a2['quality']['card2_title'],     'desc' => $a2['quality']['card2_desc']],
                ['num' => '03', 'badge' => $a2['quality']['card3_badge'],     'icon' => $a2['quality']['card3_icon'],     'title' => $a2['quality']['card3_title'],     'desc' => $a2['quality']['card3_desc']],
                ['num' => '04', 'badge' => $a2['quality']['guarantee_badge'], 'icon' => $a2['quality']['guarantee_icon'], 'title' => $a2['quality']['guarantee_title'], 'desc' => $a2['quality']['guarantee_sub']],
              ];
              foreach ($q_rows as $qr):
            ?>
              <article class="a2-q-row">
                <div class="a2-q-icon" aria-hidden="true">
                  <i data-lucide="<?php echo htmlspecialchars($qr['icon']); ?>" width="20" height="20"></i>
                </div>
                <div style="flex:1;">
                  <div class="a2-q-top">
                    <span class="a2-q-badge"><?php echo htmlspecialchars($qr['badge']); ?></span>
                    <span class="a2-q-num" aria-hidden="true"><?php echo htmlspecialchars($qr['num']); ?></span>
                  </div>
                  <h3 class="a2-q-title"><?php echo htmlspecialchars($qr['title']); ?></h3>
                  <p class="a2-q-desc"><?php echo htmlspecialchars($qr['desc']); ?></p>
                </div>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         8. TWO BRANDS UNDER ONE NAME — FULL-WIDTH WITH LOGOS & PRODUCT PACKS
         Uses universal includes/v2-dual-brands.php (100% parity with home-2.php)
         ====================================================================== -->
    <section class="a2-section is-white" id="a2-brands" aria-labelledby="a2-brands-heading" style="padding-bottom:0; border-top:1px solid var(--h2-red-border);">
      <div class="h2-container">
        <header class="h2-brands-header" style="margin-bottom:clamp(2rem, 3.4vw, 2.75rem);">
          <div class="h2-dual-logos" aria-label="Double Trishul Brand Lockup">
            <div class="h2-logo-pill">
              <img src="assets/img/logo/logo.png" alt="Double Trishul" height="50" loading="lazy">
            </div>
            <span class="h2-dual-logos-sep" aria-hidden="true"></span>
            <div class="h2-logo-pill is-premium-logo">
              <img src="assets/img/logo/logo-premium.png" alt="Double Trishul Premium" height="64" loading="lazy">
            </div>
          </div>
          <span class="h2-eyebrow">
            <i data-lucide="layers" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['brands']['eyebrow']); ?></span>
          </span>
          <h2 class="h2-h2" id="a2-brands-heading">
            <span><?php echo htmlspecialchars($a2['brands']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['brands']['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim($a2['brands']['desc']))): ?>
            <p class="h2-lead"><?php echo htmlspecialchars($a2['brands']['desc']); ?></p>
          <?php endif; ?>
        </header>
      </div>

<?php
  $v2_db_data = [
      'normal_name'     => $a2['brands']['normal_name'],
      'normal_sub'      => $a2['brands']['normal_sub'],
      'normal_url'      => $a2['brands']['normal_url'],
      'normal_img'      => '',
      'normal_has_img'  => false,
      'normal_count'    => $a2_normal_count,
      'premium_name'    => $a2['brands']['premium_name'],
      'premium_sub'     => $a2['brands']['premium_sub'],
      'premium_url'     => $a2['brands']['premium_url'],
      'premium_img'     => '',
      'premium_has_img' => false,
      'premium_count'   => $a2_premium_count,
  ];
  include __DIR__ . '/includes/v2-dual-brands.php';
?>
    </section>

    <!-- ======================================================================
         9. LEADERSHIP (Founders & Directors)
         ====================================================================== -->
    <section class="a2-section is-white" id="a2-leadership" aria-labelledby="a2-leadership-heading">
      <div class="h2-container">
        <header class="a2-sec-head">
          <span class="h2-eyebrow">
            <i data-lucide="users" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['leadership']['eyebrow']); ?></span>
          </span>
          <h2 class="a2-h2" id="a2-leadership-heading">
            <span><?php echo htmlspecialchars($a2['leadership']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['leadership']['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim($a2['leadership']['desc']))): ?>
            <p class="a2-lead"><?php echo htmlspecialchars($a2['leadership']['desc']); ?></p>
          <?php endif; ?>
        </header>

        <div class="a2-leaders-grid">
          <?php for ($li = 1; $li <= 3; $li++):
            $lname  = $a2['leadership']["owner{$li}_name"] ?? '';
            $lrole  = $a2['leadership']["owner{$li}_role"] ?? '';
            $lbio   = $a2['leadership']["owner{$li}_bio"] ?? '';
            $lphoto = trim((string)($a2['leadership']["owner{$li}_photo"] ?? ''));
          ?>
            <article class="a2-leader-card">
              <div class="a2-leader-avatar">
                <?php if ($lphoto !== '' && a2_asset_exists($lphoto)):
                  $lver = (strpos($lphoto, '?') === false && is_file(__DIR__ . '/' . ltrim($lphoto, '/'))) ? ('?v=' . filemtime(__DIR__ . '/' . ltrim($lphoto, '/'))) : '';
                ?>
                  <img src="<?php echo htmlspecialchars($lphoto . $lver); ?>" alt="<?php echo htmlspecialchars($lname); ?>" width="240" height="240" loading="lazy" decoding="async">
                <?php else: ?>
                  <span class="a2-leader-initials" aria-hidden="true"><?php echo htmlspecialchars(a2_initials($lname)); ?></span>
                <?php endif; ?>
              </div>
              <h3 class="a2-leader-name"><?php echo htmlspecialchars($lname); ?></h3>
              <span class="a2-leader-role"><?php echo htmlspecialchars($lrole); ?></span>
              <?php if (!empty(trim($lbio))): ?>
                <p class="a2-leader-bio"><?php echo htmlspecialchars($lbio); ?></p>
              <?php endif; ?>
            </article>
          <?php endfor; ?>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         10. SOCIAL COMMITMENT (Pansari Social Initiatives)
         ====================================================================== -->
    <section class="a2-section is-tint" id="a2-social" aria-labelledby="a2-social-heading">
      <div class="h2-container">
        <header class="a2-sec-head">
          <span class="h2-eyebrow">
            <i data-lucide="heart-handshake" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($a2['community']['eyebrow']); ?></span>
          </span>
          <h2 class="a2-h2" id="a2-social-heading">
            <span><?php echo htmlspecialchars($a2['community']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($a2['community']['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim($a2['community']['desc']))): ?>
            <p class="a2-lead"><?php echo htmlspecialchars($a2['community']['desc']); ?></p>
          <?php endif; ?>
        </header>

        <div class="a2-comm-grid">
          <?php for ($ci = 1; $ci <= 3; $ci++):
            $cimg = trim((string)($a2['community']["c{$ci}_img"] ?? ''));
          ?>
            <article class="a2-comm-card">
              <?php if ($cimg !== '' && a2_asset_exists($cimg)): ?>
                <div class="a2-comm-media">
                  <img src="<?php echo htmlspecialchars($cimg); ?>"
                       alt="<?php echo htmlspecialchars($a2['community']["c{$ci}_title"]); ?>"
                       width="640" height="400" loading="lazy" decoding="async">
                  <span class="a2-comm-num" aria-hidden="true">0<?php echo $ci; ?></span>
                </div>
              <?php endif; ?>
              <div class="a2-comm-body">
                <div class="a2-comm-head">
                  <div class="a2-comm-icon" aria-hidden="true">
                    <i data-lucide="<?php echo htmlspecialchars($a2['community']["c{$ci}_icon"] ?? 'leaf'); ?>" width="20" height="20"></i>
                  </div>
                  <h3 class="a2-comm-title"><?php echo htmlspecialchars($a2['community']["c{$ci}_title"]); ?></h3>
                </div>
                <p class="a2-comm-desc"><?php echo htmlspecialchars($a2['community']["c{$ci}_desc"]); ?></p>
              </div>
            </article>
          <?php endfor; ?>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         11. BOLD CRIMSON DIRECT ENQUIRY CTA STRIP (Exact match to home-2.php!)
         ====================================================================== -->
    <section class="a2-cta-wrap" aria-label="Direct Enquiry">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Direct Enquiry · Agra Office</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($a2['cta']['title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($a2['cta']['sub']); ?></p>
          </div>
          <div class="h2-cta-actions">
            <a href="contact" class="h2-btn h2-btn-white">
              <span>Send Enquiry</span>
              <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
            </a>
            <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="h2-btn h2-btn-white-outline">
              <i data-lucide="phone" width="16" height="16" aria-hidden="true"></i>
              <span>Call <?php echo htmlspecialchars($site_contact['phone_primary']); ?></span>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/includes/v2-footer.php'; ?>

  <!-- Lightweight Monoline Icons Only -->
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="assets/js/about-2.js?v=<?php echo $a2_js_ver; ?>" defer></script>
</body>
</html>
