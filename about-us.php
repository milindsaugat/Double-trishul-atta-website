<?php
require_once __DIR__ . '/includes/db.php';

$page_title = "About Us — Double Trishul Foods | Agra";
$page_desc = "Learn about Double Trishul Foods in Agra: 45+ years of tradition, carefully selected grains, traditional stone milling, and everyday food essentials.";
$page_keywords = "Double Trishul About, Agra Flour Mill, Sharbati Wheat, Stone Chakki Flour";

// Helper to fetch JSON setting with default fallback
function get_about_setting($key, $default) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        return ($dec !== null) ? $dec : $row['setting_value'];
    }
    return $default;
}

// 1. Hero Section
$about_hero = get_about_setting('about_sec_hero', [
    'eyebrow' => 'Agra Milling Tradition',
    'tagline' => 'आगरा की मिट्टी, शुद्धता का संकल्प और परिवारों का विश्वास',
    'title_1' => 'TRADITION, PURITY &',
    'title_2' => '45+ YEARS OF TRUST.',
    'desc' => 'Rooted in Agra with a simple conviction: what we bring to your family’s kitchen must always reflect care, honest sourcing, and everyday goodness.',
    'btn_text' => 'Explore Our Story',
    'btn_url' => '#about-origin',
    'bg' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
]);

// 2. Marquee Ticker
$about_marquee = get_about_setting('about_sec_marquee', [
    ['icon' => 'ti ti-wheat', 'text' => '100% MP Sharbati Whole Wheat Atta'],
    ['icon' => 'ri-temp-cold-line', 'text' => 'Slow Stone Chakki Milling'],
    ['icon' => 'ti ti-scan', 'text' => 'Carefully Cleaned Grains'],
    ['icon' => 'ti ti-shield-check', 'text' => 'Quality-Focused Packaging'],
    ['icon' => 'ri-building-monument-line', 'text' => '45+ Years Agra Milling Tradition'],
    ['icon' => 'ri-heart-3-line', 'text' => 'Trusted by Households'],
    ['icon' => 'ri-verified-badge-fill', 'text' => 'Agra, India']
]);

// 3. Genesis / Origin Story
$about_origin = get_about_setting('about_sec_origin', [
    'eyebrow' => 'OUR TRADITIONAL ROOTS',
    'title_1' => 'ROOTED IN TRADITION,',
    'title_2' => 'MADE FOR EVERY GENERATION',
    'tagline' => 'परंपरा का विश्वास, हर घर के स्वाद के साथ।',
    'p1' => 'Double Trishul Foods brings the goodness of traditional Indian food essentials to everyday kitchens. Rooted in Agra, our journey is guided by a commitment to quality, care and the authentic taste of Indian staples.',
    'p2' => 'From carefully selected grains to traditional stone milling, every step reflects our dedication to bringing wholesome food essentials closer to your family. We believe that good food begins with good ingredients, honest processes and a tradition of trust.',
    'img_tag' => 'Foundry Nagar / Transport Nagar, Agra Milling Unit',
    'img_sub' => 'Traditional Indian Kitchen & Staples',
    'img_url' => 'uploads/cms/about-origin-family.jpg'
]);

// 4. Mission & Vision
$about_manifesto = get_about_setting('about_sec_manifesto', [
    'eyebrow' => 'OUR GUIDING PURPOSE',
    'title_1' => 'OUR',
    'title_2' => 'MISSION & VISION',
    'tagline' => '',
    'mission_title' => 'Our Mission',
    'mission_hindi' => '',
    'mission_desc' => 'To bring quality food essentials to every household through carefully selected ingredients, traditional milling practices and a commitment to purity.',
    'mission_p1' => 'Carefully Selected Ingredients',
    'mission_p2' => 'Traditional Milling Practices',
    'mission_p3' => 'Quality Food Essentials for Every Kitchen',
    'vision_title' => 'Our Vision',
    'vision_hindi' => '',
    'vision_desc' => 'To become a trusted Indian food brand, bringing wholesome everyday essentials to more families while preserving the values of quality, care and tradition.',
    'vision_p1' => 'Growing Family Trust',
    'vision_p2' => 'Expanding Our Product Reach',
    'vision_p3' => 'Preserving Food Traditions'
]);

// 5. Timeline
$about_timeline = get_about_setting('about_sec_timeline', [
    'eyebrow' => '45+ Years Historic Timeline',
    'title_1' => 'CHRONICLES OF',
    'title_2' => 'GROWTH & TRUST',
    'tagline' => '2008 से आज तक का ऐतिहासिक सफर — 2 चक्कियों से 50,000+ परिवारों तक',
    'img_url' => '',
    'img_tag' => 'Foundry Nagar / Transport Nagar, Agra Milling Unit',
    'milestones' => [
        [
            'year' => '2008',
            'location' => 'Foundry Nagar, Agra',
            'icon' => 'ti ti-flag',
            'title' => 'Founding with 2 Stone Chakkis',
            'hindi' => 'नींव की शुरुआत',
            'desc' => 'Inaugurated our first milling facility with two traditional emery stone chakkis in Foundry Nagar, Agra, dedicated strictly to pure retail consumers without chemical bleaches.'
        ],
        [
            'year' => '2012',
            'location' => 'Micro-Sieving Unit',
            'icon' => 'ti ti-grain',
            'title' => 'Pure Desi Chana Besan Expansion',
            'hindi' => 'बेसन यूनिट का विस्तार',
            'desc' => 'Inaugurated dedicated micro-sieving processing unit for unadulterated Bengal Gram Chana Besan, rapidly becoming the staple of leading Agra sweet makers and home kitchens.'
        ],
        [
            'year' => '2016',
            'location' => 'City-Wide Household Trust',
            'icon' => 'ti ti-home-heart',
            'title' => 'Crossed 10,000 Agra Households',
            'hindi' => '10,000 परिवारों का प्यार',
            'desc' => 'Crossed 10,000 regular retail households across Kamla Nagar, Dayalbagh, Sanjay Place, and Bodla through consistent batch quality and fresh local delivery.'
        ],
        [
            'year' => '2020',
            'location' => 'Optical Sensor Precision',
            'icon' => 'ti ti-scan',
            'title' => '3-Stage Sortex Optical Upgrade',
            'hindi' => 'आधुनिक सॉर्टेक्स तकनीक',
            'desc' => 'Integrated advanced 3-stage infrared optical destoning and color sorting cameras to guarantee 100% stone-free, dust-free raw pulses and grains.'
        ],
        [
            'year' => '2024+',
            'location' => '50,000+ Homes Milestone',
            'icon' => 'ti ti-trophy',
            'title' => 'Regional Expansion & Express Delivery',
            'hindi' => 'अग्रणी ब्रांड का गौरव',
            'desc' => 'Expanding modern distribution across Western UP and launching direct-to-home express ordering for 50,000+ regular household kitchens.'
        ]
    ]
]);

// 6. Cornerstones (Four Pillars)
$about_pillars = get_about_setting('about_sec_pillars', [
    'eyebrow' => 'THE DOUBLE TRISHUL PROMISE',
    'title_1' => 'FOUR PILLARS OF',
    'title_2' => 'OUR BRAND',
    'tagline' => 'हर उत्पाद में गुणवत्ता, हर रसोई के लिए भरोसा।',
    'desc' => 'The values that define everything we bring to your kitchen.',
    'c1_title' => 'Quality Ingredients',
    'c1_hindi' => 'बेहतर सामग्री का चयन',
    'c1_desc' => 'We believe every good food product begins with carefully chosen ingredients and attention to quality.',
    'c1_icon' => 'ti ti-leaf',
    'c2_title' => 'Careful Processing',
    'c2_hindi' => 'सावधानी से तैयार हर उत्पाद',
    'c2_desc' => 'Thoughtful processing and attention to detail help us maintain consistency across our product range.',
    'c2_icon' => 'ti ti-shield-check',
    'c3_title' => 'Everyday Variety',
    'c3_hindi' => 'हर रसोई के लिए विकल्प',
    'c3_desc' => 'From everyday staples to versatile kitchen essentials, we bring together products for diverse cooking needs.',
    'c3_icon' => 'ti ti-tools-kitchen-2',
    'c4_title' => 'Trust & Commitment',
    'c4_hindi' => 'भरोसे का रिश्ता',
    'c4_desc' => 'Our commitment is to deliver dependable food essentials with care, responsibility and consistency.',
    'c4_icon' => 'ti ti-heart-handshake'
]);

// 7. Responsible Sourcing & Ingredient Quality
$about_farmers = get_about_setting('about_sec_farmers', [
    'eyebrow' => 'RESPONSIBLE SOURCING',
    'title_1' => 'QUALITY BEGINS',
    'title_2' => 'AT THE SOURCE',
    'tagline' => 'गुणवत्ता की शुरुआत सही चयन से होती है।',
    'p1' => 'We believe great food products begin with carefully selected ingredients. From grains and pulses to everyday kitchen essentials, quality remains at the heart of everything we bring to your home.',
    'p2' => '',
    'section_img'    => 'uploads/cms/quality-everyday-essentials.jpg',
    'guarantee_badge'=> 'QUALITY COMMITMENT',
    'guarantee_title'=> 'Our Quality Commitment',
    'guarantee_sub'  => 'Careful ingredient selection and responsible sourcing across our product range.',
    'guarantee_icon' => 'ti ti-shield-check',
    'card1_badge' => 'INGREDIENT SELECTION',
    'card1_icon' => 'ti ti-leaf',
    'card1_title' => 'Carefully Selected Ingredients',
    'card1_desc' => 'We focus on selecting suitable raw materials for our diverse range of food products.',
    'card2_badge' => 'SOURCING STANDARDS',
    'card2_icon' => 'ti ti-clipboard-check',
    'card2_title' => 'Quality-Focused Sourcing',
    'card2_desc' => 'We value dependable sourcing practices and attention to ingredient quality across our product portfolio.',
    'card3_badge' => 'SUPPLY COMMITMENT',
    'card3_icon' => 'ti ti-package',
    'card3_title' => 'Consistent Supply',
    'card3_desc' => 'Our sourcing and supply processes are designed to support consistent product availability and quality.'
]);

// 8. Founders & Leadership
$about_leadership = get_about_setting('home_sec_owners', [
    'eyebrow' => 'Visionary Leadership',
    'title_1' => 'BEHIND THE BRAND:',
    'title_2' => 'OUR FOUNDERS',
    'tagline' => 'आपकी दैनिक थाली के पीछे समर्पित संस्थापक परिवार',
    'desc' => 'Three dedicated partners uniting traditional Indian grain wisdom with modern quality standards to serve Agra.',
    'owner1_name' => 'Shri Ramavtar Agarwal',
    'owner1_role' => 'Co-Founder & Managing Director',
    'owner1_bio' => '25+ years expertise in Madhya Pradesh wheat mandi procurement & grain quality selection.',
    'owner1_photo' => '',
    'owner2_name' => 'Shri Sanjay Goyal',
    'owner2_role' => 'Co-Founder & Operations Head',
    'owner2_bio' => 'Oversees Agra stone chakki milling infrastructure, Sortex cleaning, and quality standards.',
    'owner2_photo' => '',
    'owner3_name' => 'Shri Amit Sharma',
    'owner3_role' => 'Director — Quality & Expansion',
    'owner3_bio' => 'Drives regional distributor partnerships, cloud kitchen tie-ups, and Agra household supply.',
    'owner3_photo' => ''
]);

// 10. Community Impact
$about_community = get_about_setting('about_sec_community', [
    'eyebrow' => 'OUR SOCIAL COMMITMENT',
    'title_1' => 'MORE THAN FOOD,',
    'title_2' => 'A PROMISE OF TRUST',
    'tagline' => 'सिर्फ खाद्य उत्पाद नहीं, हर परिवार के भरोसे की पहचान।',
    'desc' => 'From everyday kitchen essentials to products shared across generations, we believe in building lasting relationships through quality, care and responsibility.',
    'c1_img' => 'uploads/cms/comm-family-trust.jpg',
    'c1_icon' => 'ti ti-heart-handshake',
    'c1_title' => 'Built on Family Trust',
    'c1_hindi' => 'परिवारों के भरोसे के साथ',
    'c1_desc' => 'We strive to bring dependable food essentials to everyday kitchens, creating trust through consistency and care.',
    'c2_img' => 'uploads/cms/comm-growing-together.jpg',
    'c2_icon' => 'ti ti-users-group',
    'c2_title' => 'Growing Together',
    'c2_hindi' => 'साझेदारी और विकास',
    'c2_desc' => 'We value the relationships we build with our customers, distributors, suppliers and business partners.',
    'c3_img' => 'uploads/cms/comm-mindful-practices.jpg',
    'c3_icon' => 'ti ti-leaf',
    'c3_title' => 'Mindful Practices',
    'c3_hindi' => 'जिम्मेदारी के साथ आगे बढ़ना',
    'c3_desc' => 'We believe in thoughtful production practices, responsible resource use and continuous improvement.'
]);

// 11. CTA Banner
$about_cta = get_about_setting('home_sec_cta', [
    'eyebrow' => 'Agra Express Dispatch & Fresh Batches',
    'title_1' => 'EXPERIENCE PURITY IN',
    'title_2' => 'EVERY MEAL',
    'tagline' => 'घर का स्वाद, डबल त्रिशूल के साथ — सीधे आपके द्वार',
    'desc' => 'Order fresh whole wheat chakki atta, pure chana besan, and unpolished pulses directly from our Agra facility.',
    'phone' => '+91 93191 43401'
]);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <!-- ========================================================================
         1. HERO SECTION (Grand Visual Heritage Banner matching Home Page Style)
         ======================================================================== -->
    <section class="hero-section" id="page-hero">
      <div class="hero-slide" style="position: relative; min-height: 720px; max-height: 820px; display: flex; align-items: center; padding: 130px 0 80px 0;">
        <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($about_hero['bg'] ?? 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'); ?>');"></div>
        <?php 
          $has_about_content = !empty(trim($about_hero['title_1'])) || !empty(trim($about_hero['title_2']));
          if ($has_about_content): 
        ?>
        <div class="hero-overlay"></div>
        <div class="dt-container">
          <div class="hero-content" style="max-width: 680px;" data-aos="fade-up">
            <div class="mb-2">
              <span class="dt-section-eyebrow is-gold mb-0 d-inline-flex align-items-center gap-1">
                <i class="ri-verified-badge-fill"></i> <?php echo htmlspecialchars($about_hero['eyebrow']); ?>
              </span>
            </div>
            <div class="dt-hindi-tagline mb-2"><?php echo htmlspecialchars($about_hero['tagline']); ?></div>
            <h1 class="dt-section-title fs-1 mb-3">
              <span><?php echo htmlspecialchars($about_hero['title_1']); ?></span> <br><span class="text-red"><?php echo htmlspecialchars($about_hero['title_2']); ?></span>
            </h1>
            <p class="text-muted mb-4" style="font-size: 1.05rem; line-height: 1.75;">
              <?php echo htmlspecialchars($about_hero['desc']); ?>
            </p>
            <div>
              <a href="<?php echo htmlspecialchars($about_hero['btn_url'] ?? '#about-origin'); ?>" class="dt-btn dt-btn-primary dt-btn-shimmer">
                <span><?php echo htmlspecialchars($about_hero['btn_text'] ?? 'Explore Our Heritage'); ?></span>
                <i class="ri-arrow-down-line"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ========================================================================
         INFINITE MARQUEE TRUST TICKER STRIP
         ======================================================================== -->
    <div class="dt-marquee-wrapper" aria-label="Brand Highlights Ticker">
      <div class="dt-marquee-track">
        <?php foreach ($about_marquee as $mq): ?>
          <div class="dt-marquee-item"><i class="<?php echo htmlspecialchars($mq['icon'] ?? 'ti ti-wheat'); ?>"></i> <?php echo htmlspecialchars($mq['text']); ?></div>
        <?php endforeach; ?>
        <!-- Duplicate for infinite seamless scroll -->
        <?php foreach ($about_marquee as $mq): ?>
          <div class="dt-marquee-item"><i class="<?php echo htmlspecialchars($mq['icon'] ?? 'ti ti-wheat'); ?>"></i> <?php echo htmlspecialchars($mq['text']); ?></div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- ========================================================================
         SECTION 1: THE GENESIS OF DOUBLE TRISHUL ATTA (White Section)
         ======================================================================== -->
    <section class="section-py bg-white" id="about-origin">
      <div class="dt-container">
        <div class="row g-5 align-items-center">
          
          <!-- Image Box -->
          <div class="col-lg-6" data-aos="fade-right">
            <div class="dt-img-placeholder-box position-relative" <?php if (!empty($about_origin['img_url'])): ?>style="background-image: url('<?php echo htmlspecialchars($about_origin['img_url']); ?>'); background-size: cover; background-position: center; border: 2px solid var(--dt-gold);"<?php else: ?>style="background: var(--dt-canvas); border: 2px dashed var(--dt-gold);"<?php endif; ?>>
              <?php if (empty($about_origin['img_url'])): ?>
                <i class="ti ti-building-monument dt-icon-lg" style="font-size: 4.5rem; color: var(--dt-gold-dark); margin-bottom: 0.5rem;"></i>
              <?php else: ?>
                <span class="dt-section-eyebrow is-gold position-absolute bottom-0 start-0 m-3"><?php echo htmlspecialchars($about_origin['img_tag']); ?></span>
              <?php endif; ?>
            </div>
          </div>

          <!-- Editorial Origin Story -->
          <div class="col-lg-6" data-aos="fade-left">
            <span class="dt-section-eyebrow mb-2">
              <i class="ri-history-line"></i> <?php echo htmlspecialchars($about_origin['eyebrow']); ?>
            </span>
            <h2 class="dt-section-title fs-2 mb-3">
              <span><?php echo htmlspecialchars($about_origin['title_1']); ?></span> <br><span class="text-red"><?php echo htmlspecialchars($about_origin['title_2']); ?></span>
            </h2>
            <div class="dt-hindi-tagline fs-5 mb-4"><?php echo htmlspecialchars($about_origin['tagline']); ?></div>
            
            <p class="dt-drop-cap text-muted mb-3" style="line-height: 1.8;">
              <?php echo htmlspecialchars($about_origin['p1']); ?>
            </p>
            <p class="text-muted mb-0" style="line-height: 1.8;">
              <?php echo htmlspecialchars($about_origin['p2']); ?>
            </p>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         SECTION 2: 45+ YEARS TIMELINE (Warm Sand — Scroll-Triggered Editorial Timeline)
         ======================================================================== -->
    <section class="dt-tl-section" id="about-timeline" aria-labelledby="dt-tl-heading">
      <div class="dt-tl-scroll-track" id="dtTimelineScrollTrack">
        <div class="dt-tl-sticky-stage" id="dtTimelineStickyStage">
          <div class="dt-tl-container">

            <header class="dt-tl-header" data-aos="fade-up">
              <span class="dt-tl-eyebrow">
                <i class="ri-calendar-event-line" aria-hidden="true"></i>
                <span><?php echo htmlspecialchars($about_timeline['eyebrow']); ?></span>
              </span>
              <h2 class="dt-tl-heading" id="dt-tl-heading">
                <span><?php echo htmlspecialchars($about_timeline['title_1']); ?></span>
                <?php if (!empty(trim((string)($about_timeline['title_2'] ?? '')))): ?>
                  <span class="dt-tl-heading-accent"><?php echo htmlspecialchars($about_timeline['title_2']); ?></span>
                <?php endif; ?>
              </h2>
              <?php if (!empty(trim((string)($about_timeline['tagline'] ?? '')))): ?>
                <p class="dt-tl-hindi"><?php echo htmlspecialchars($about_timeline['tagline']); ?></p>
              <?php endif; ?>
            </header>

            <?php
              $tl_milestones = $about_timeline['milestones'] ?? [];
            ?>

            <!-- Centered Vertical Winding Hill-Curve Timeline -->
            <div class="dt-tl-track" id="dtTimelineTrack">
              <svg class="dt-tl-hill-svg" id="dtTimelineHillSvg" aria-hidden="true">
                <defs>
                  <linearGradient id="dtHillStrokeGrad" x1="0%" y1="0%" x2="0%" y2="100%">
                    <stop offset="0%" stop-color="#B81D24"/>
                    <stop offset="50%" stop-color="#D4882A"/>
                    <stop offset="100%" stop-color="#C59B27"/>
                  </linearGradient>
                  <filter id="dtHillGlow" x="-30%" y="-10%" width="160%" height="120%">
                    <feDropShadow dx="0" dy="0" stdDeviation="3.5" flood-color="rgba(184, 29, 36, 0.35)"/>
                  </filter>
                </defs>
                <path class="dt-tl-hill-ghost" id="dtTimelineHillGhost" d="" fill="none"/>
                <path class="dt-tl-hill-active" id="dtTimelineHillActive" d="" fill="none" stroke="url(#dtHillStrokeGrad)" filter="url(#dtHillGlow)"/>
                <circle class="dt-tl-hill-orb-halo" id="dtTimelineOrbHalo" cx="-50" cy="-50" r="12"/>
                <circle class="dt-tl-hill-orb" id="dtTimelineOrb" cx="-50" cy="-50" r="5.5"/>
              </svg>

              <?php foreach ($tl_milestones as $i => $m):
                $is_left = ($i % 2 === 0);
              ?>
                <article class="dt-tl-item <?php echo $is_left ? 'is-left' : 'is-right'; ?> <?php echo ($i === 0) ? 'is-active is-revealed' : ''; ?>"
                         data-tl-index="<?php echo $i; ?>"
                         data-year="<?php echo htmlspecialchars($m['year']); ?>"
                         data-location="<?php echo htmlspecialchars($m['location'] ?? ''); ?>"
                         data-title="<?php echo htmlspecialchars($m['title']); ?>">
                  <div class="dt-tl-card-col">
                    <div class="dt-tl-card">
                      <div class="dt-tl-card-top">
                        <span class="dt-tl-year-badge">
                          <i class="<?php echo htmlspecialchars($m['icon'] ?? 'ti ti-flag'); ?>" aria-hidden="true"></i>
                          <span><?php echo htmlspecialchars($m['year']); ?></span>
                        </span>
                        <?php if (!empty(trim((string)($m['location'] ?? '')))): ?>
                          <span class="dt-tl-location"><?php echo htmlspecialchars($m['location']); ?></span>
                        <?php endif; ?>
                      </div>

                      <h3 class="dt-tl-card-title"><?php echo htmlspecialchars($m['title']); ?></h3>
                      <?php if (!empty(trim((string)($m['hindi'] ?? '')))): ?>
                        <div class="dt-tl-card-hindi"><?php echo htmlspecialchars($m['hindi']); ?></div>
                      <?php endif; ?>
                      <p class="dt-tl-card-desc"><?php echo htmlspecialchars($m['desc']); ?></p>
                    </div>
                  </div>

                  <div class="dt-tl-node-col">
                    <div class="dt-tl-node" aria-hidden="true">
                      <i class="<?php echo htmlspecialchars($m['icon'] ?? 'ti ti-flag'); ?>"></i>
                    </div>
                  </div>

                  <div class="dt-tl-anchor-col" aria-hidden="true">
                    <div class="dt-tl-year-anchor">
                      <span class="dt-tl-anchor-year"><?php echo htmlspecialchars($m['year']); ?></span>
                      <?php if (!empty(trim((string)($m['location'] ?? '')))): ?>
                        <span class="dt-tl-anchor-loc"><?php echo htmlspecialchars($m['location']); ?></span>
                      <?php endif; ?>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>

          </div>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         SECTION 3: OUR MISSION & VISION (White Editorial Dual-Card Showcase)
         ======================================================================== -->
    <section class="dt-mv-section" id="about-manifesto" aria-labelledby="dt-mv-heading">
      <div class="dt-mv-grain-bg" aria-hidden="true"></div>
      <div class="dt-mv-container">
        <header class="dt-mv-header" data-aos="fade-up">
          <span class="dt-mv-eyebrow">
            <span class="dt-mv-eyebrow-dot" aria-hidden="true"></span>
            <span><?php echo htmlspecialchars($about_manifesto['eyebrow']); ?></span>
          </span>
          <h2 class="dt-mv-heading" id="dt-mv-heading">
            <span><?php echo htmlspecialchars($about_manifesto['title_1']); ?></span>
            <?php if (!empty(trim((string)($about_manifesto['title_2'] ?? '')))): ?>
              <span class="dt-mv-heading-accent"><?php echo htmlspecialchars($about_manifesto['title_2']); ?></span>
            <?php endif; ?>
          </h2>
        </header>

        <div class="dt-mv-grid">
          <!-- Mission Card -->
          <article class="dt-mv-card is-mission" data-aos="fade-up" data-aos-delay="60">
            <svg class="dt-mv-watermark" viewBox="0 0 120 120" fill="none" aria-hidden="true">
              <path d="M82 104C82 68 68 42 40 20M40 20C32 30 28 42 36 52M40 20C52 24 60 32 58 44M52 38C42 46 38 58 46 68M52 38C64 42 70 52 68 62M64 56C54 64 52 76 60 84M64 56C76 60 80 70 76 80" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <div class="dt-mv-card-head">
              <div class="dt-mv-icon-box" aria-hidden="true">
                <i class="ti ti-target-arrow"></i>
              </div>
              <div class="dt-mv-title-group">
                <span class="dt-mv-pill">
                  <span class="dt-mv-pill-dot" aria-hidden="true"></span>
                  <span>CORE PURPOSE</span>
                </span>
                <h3 class="dt-mv-card-title"><?php echo htmlspecialchars($about_manifesto['mission_title']); ?></h3>
              </div>
            </div>

            <p class="dt-mv-desc"><?php echo htmlspecialchars($about_manifesto['mission_desc']); ?></p>

            <?php
              $mission_pts = array_values(array_filter([
                  trim((string)($about_manifesto['mission_p1'] ?? '')),
                  trim((string)($about_manifesto['mission_p2'] ?? '')),
                  trim((string)($about_manifesto['mission_p3'] ?? '')),
              ]));
            ?>
            <?php if (!empty($mission_pts)): ?>
              <div class="dt-mv-points-wrap">
                <ul class="dt-mv-points">
                  <?php foreach ($mission_pts as $mpt): ?>
                    <li class="dt-mv-point">
                      <span class="dt-mv-point-check" aria-hidden="true">
                        <i class="ri-check-line"></i>
                      </span>
                      <span class="dt-mv-point-text"><?php echo htmlspecialchars($mpt); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </article>

          <!-- Vision Card -->
          <article class="dt-mv-card is-vision" data-aos="fade-up" data-aos-delay="120">
            <svg class="dt-mv-watermark" viewBox="0 0 120 120" fill="none" aria-hidden="true">
              <path d="M82 104C82 68 68 42 40 20M40 20C32 30 28 42 36 52M40 20C52 24 60 32 58 44M52 38C42 46 38 58 46 68M52 38C64 42 70 52 68 62M64 56C54 64 52 76 60 84M64 56C76 60 80 70 76 80" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

            <div class="dt-mv-card-head">
              <div class="dt-mv-icon-box" aria-hidden="true">
                <i class="ti ti-eye"></i>
              </div>
              <div class="dt-mv-title-group">
                <span class="dt-mv-pill">
                  <span class="dt-mv-pill-dot" aria-hidden="true"></span>
                  <span>OUR DIRECTION</span>
                </span>
                <h3 class="dt-mv-card-title"><?php echo htmlspecialchars($about_manifesto['vision_title']); ?></h3>
              </div>
            </div>

            <p class="dt-mv-desc"><?php echo htmlspecialchars($about_manifesto['vision_desc']); ?></p>

            <?php
              $vision_pts = array_values(array_filter([
                  trim((string)($about_manifesto['vision_p1'] ?? '')),
                  trim((string)($about_manifesto['vision_p2'] ?? '')),
                  trim((string)($about_manifesto['vision_p3'] ?? '')),
              ]));
            ?>
            <?php if (!empty($vision_pts)): ?>
              <div class="dt-mv-points-wrap">
                <ul class="dt-mv-points">
                  <?php foreach ($vision_pts as $vpt): ?>
                    <li class="dt-mv-point">
                      <span class="dt-mv-point-check" aria-hidden="true">
                        <i class="ri-check-line"></i>
                      </span>
                      <span class="dt-mv-point-text"><?php echo htmlspecialchars($vpt); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endif; ?>
          </article>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         SECTION 4: FOUR PILLARS OF OUR BRAND (Warm Sand Section)
         ======================================================================== -->
    <section class="section-py dt-ab-pillars-section" id="about-pillars">
      <div class="dt-container">
        <header class="dt-ab-pillars-header" data-aos="fade-up">
          <span class="dt-section-eyebrow is-gold">
            <i class="ri-shield-star-line" aria-hidden="true"></i> <?php echo htmlspecialchars($about_pillars['eyebrow']); ?>
          </span>
          <h2 class="dt-section-title">
            <span><?php echo htmlspecialchars($about_pillars['title_1']); ?></span> <span class="text-red"><?php echo htmlspecialchars($about_pillars['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim((string)($about_pillars['tagline'] ?? '')))): ?>
            <p class="dt-hindi-tagline fs-6 mb-2"><?php echo htmlspecialchars($about_pillars['tagline']); ?></p>
          <?php endif; ?>
          <?php if (!empty(trim((string)($about_pillars['desc'] ?? '')))): ?>
            <p class="dt-ab-pillars-sub mb-0"><?php echo htmlspecialchars($about_pillars['desc']); ?></p>
          <?php endif; ?>
        </header>

        <div class="dt-ab-pillars-grid">
          <?php
            $pillar_cards = [
              ['num' => '01', 'icon' => $about_pillars['c1_icon'] ?? 'ti ti-leaf', 'title' => $about_pillars['c1_title'], 'hindi' => $about_pillars['c1_hindi'], 'desc' => $about_pillars['c1_desc'], 'tone' => 'is-red', 'delay' => 50],
              ['num' => '02', 'icon' => $about_pillars['c2_icon'] ?? 'ti ti-shield-check', 'title' => $about_pillars['c2_title'], 'hindi' => $about_pillars['c2_hindi'], 'desc' => $about_pillars['c2_desc'], 'tone' => 'is-gold', 'delay' => 110],
              ['num' => '03', 'icon' => $about_pillars['c3_icon'] ?? 'ti ti-tools-kitchen-2', 'title' => $about_pillars['c3_title'], 'hindi' => $about_pillars['c3_hindi'], 'desc' => $about_pillars['c3_desc'], 'tone' => 'is-red', 'delay' => 170],
              ['num' => '04', 'icon' => $about_pillars['c4_icon'] ?? 'ti ti-heart-handshake', 'title' => $about_pillars['c4_title'], 'hindi' => $about_pillars['c4_hindi'], 'desc' => $about_pillars['c4_desc'], 'tone' => 'is-gold', 'delay' => 230],
            ];
            foreach ($pillar_cards as $pc):
          ?>
            <article class="dt-ab-pillar-card" data-aos="fade-up" data-aos-delay="<?php echo (int)$pc['delay']; ?>">
              <div class="dt-ab-pillar-top">
                <div class="dt-ab-pillar-icon <?php echo $pc['tone']; ?>" aria-hidden="true">
                  <i class="<?php echo htmlspecialchars($pc['icon']); ?>"></i>
                </div>
                <span class="dt-ab-pillar-num" aria-hidden="true"><?php echo htmlspecialchars($pc['num']); ?></span>
              </div>
              <h3 class="dt-ab-pillar-title"><?php echo htmlspecialchars($pc['title']); ?></h3>
              <?php if (!empty(trim((string)$pc['hindi']))): ?>
                <p class="dt-ab-pillar-hindi"><?php echo htmlspecialchars($pc['hindi']); ?></p>
              <?php endif; ?>
              <div class="dt-ab-pillar-rule" aria-hidden="true"></div>
              <p class="dt-ab-pillar-desc"><?php echo htmlspecialchars($pc['desc']); ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         SECTION 5: RESPONSIBLE SOURCING & INGREDIENT QUALITY (Warm Ivory Editorial Section)
         ======================================================================== -->
    <section class="section-py dt-src-section" id="about-farmers">
      <div class="dt-container">
        <div class="dt-src-grid">
          
          <!-- Left Editorial Column -->
          <div class="dt-src-editorial" data-aos="fade-right">
            <span class="dt-src-badge">
              <i class="ri-leaf-line" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($about_farmers['eyebrow']); ?></span>
            </span>

            <h2 class="dt-src-title">
              <span><?php echo htmlspecialchars($about_farmers['title_1']); ?></span><br>
              <span class="dt-src-heading-accent"><?php echo htmlspecialchars($about_farmers['title_2']); ?></span>
            </h2>

            <?php if (!empty(trim((string)($about_farmers['tagline'] ?? '')))): ?>
              <p class="dt-src-hindi"><?php echo htmlspecialchars($about_farmers['tagline']); ?></p>
            <?php endif; ?>

            <p class="dt-src-desc">
              <?php echo htmlspecialchars($about_farmers['p1']); ?>
            </p>
            <?php if (!empty(trim((string)($about_farmers['p2'] ?? '')))): ?>
              <p class="dt-src-desc dt-src-desc-secondary">
                <?php echo htmlspecialchars($about_farmers['p2']); ?>
              </p>
            <?php endif; ?>

            <?php $src_img = trim((string)($about_farmers['section_img'] ?? 'uploads/cms/quality-everyday-essentials.jpg')); ?>
            <?php if ($src_img !== ''): ?>
              <div class="dt-src-showcase">
                <img src="<?php echo htmlspecialchars($src_img); ?>"
                     data-rel="<?php echo htmlspecialchars(ltrim($src_img, '/')); ?>"
                     alt="<?php echo htmlspecialchars(trim(($about_farmers['title_1'] ?? '') . ' ' . ($about_farmers['title_2'] ?? ''))); ?>"
                     loading="lazy"
                     onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='https://doubletrishulatta.com/'+this.dataset.rel;}else{var box=this.closest('.dt-src-showcase');if(box)box.style.display='none';}">
              </div>
            <?php endif; ?>
          </div>

          <!-- Right Four Refined Horizontal Cards inside Unified Box -->
          <div class="dt-src-cards" data-aos="fade-left">
            <div class="dt-src-cards-panel">

            <!-- Card 01 -->
            <article class="dt-src-card">
              <div class="dt-src-card-icon" aria-hidden="true">
                <i class="<?php echo htmlspecialchars($about_farmers['card1_icon'] ?? 'ti ti-leaf'); ?>"></i>
              </div>
              <div class="dt-src-card-body">
                <header class="dt-src-card-top">
                  <span class="dt-src-card-badge"><?php echo htmlspecialchars($about_farmers['card1_badge']); ?></span>
                  <span class="dt-src-card-num" aria-hidden="true">01</span>
                </header>
                <h3 class="dt-src-card-title"><?php echo htmlspecialchars($about_farmers['card1_title']); ?></h3>
                <p class="dt-src-card-desc"><?php echo htmlspecialchars($about_farmers['card1_desc']); ?></p>
              </div>
            </article>

            <!-- Card 02 -->
            <article class="dt-src-card">
              <div class="dt-src-card-icon is-gold" aria-hidden="true">
                <i class="<?php echo htmlspecialchars($about_farmers['card2_icon'] ?? 'ti ti-clipboard-check'); ?>"></i>
              </div>
              <div class="dt-src-card-body">
                <header class="dt-src-card-top">
                  <span class="dt-src-card-badge"><?php echo htmlspecialchars($about_farmers['card2_badge']); ?></span>
                  <span class="dt-src-card-num" aria-hidden="true">02</span>
                </header>
                <h3 class="dt-src-card-title"><?php echo htmlspecialchars($about_farmers['card2_title']); ?></h3>
                <p class="dt-src-card-desc"><?php echo htmlspecialchars($about_farmers['card2_desc']); ?></p>
              </div>
            </article>

            <!-- Card 03 -->
            <article class="dt-src-card">
              <div class="dt-src-card-icon" aria-hidden="true">
                <i class="<?php echo htmlspecialchars($about_farmers['card3_icon'] ?? 'ti ti-package'); ?>"></i>
              </div>
              <div class="dt-src-card-body">
                <header class="dt-src-card-top">
                  <span class="dt-src-card-badge"><?php echo htmlspecialchars($about_farmers['card3_badge']); ?></span>
                  <span class="dt-src-card-num" aria-hidden="true">03</span>
                </header>
                <h3 class="dt-src-card-title"><?php echo htmlspecialchars($about_farmers['card3_title']); ?></h3>
                <p class="dt-src-card-desc"><?php echo htmlspecialchars($about_farmers['card3_desc']); ?></p>
              </div>
            </article>

            <!-- Card 04: Our Quality Commitment (moved inside unified box, icon-only) -->
            <article class="dt-src-card">
              <div class="dt-src-card-icon is-gold" aria-hidden="true">
                <i class="<?php echo htmlspecialchars($about_farmers['guarantee_icon'] ?? 'ti ti-shield-check'); ?>"></i>
              </div>
              <div class="dt-src-card-body">
                <header class="dt-src-card-top">
                  <span class="dt-src-card-badge"><?php echo htmlspecialchars($about_farmers['guarantee_badge'] ?? 'QUALITY COMMITMENT'); ?></span>
                  <span class="dt-src-card-num" aria-hidden="true">04</span>
                </header>
                <h3 class="dt-src-card-title"><?php echo htmlspecialchars($about_farmers['guarantee_title']); ?></h3>
                <p class="dt-src-card-desc"><?php echo htmlspecialchars($about_farmers['guarantee_sub']); ?></p>
              </div>
            </article>

            </div><!-- /.dt-src-cards-panel -->
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         SECTION 6: MEET OUR VISIONARY BRAND OWNERS & FOUNDERS (White Section)
         ======================================================================== -->
    <?php include 'includes/section-brand-owners.php'; ?>

    <!-- ========================================================================
         SECTION 7: OUR SOCIAL COMMITMENT (Warm Sand Editorial 3-Card Section)
         ======================================================================== -->
    <section class="section-py dt-comm-section" id="about-community">
      <div class="dt-container">
        <div class="dt-comm-header" data-aos="fade-up">
          <span class="dt-comm-badge">
            <i class="ri-hand-heart-line" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($about_community['eyebrow']); ?></span>
          </span>
          <h2 class="dt-comm-title">
            <span><?php echo htmlspecialchars($about_community['title_1']); ?></span>
            <span class="dt-comm-title-accent"><?php echo htmlspecialchars($about_community['title_2']); ?></span>
          </h2>
          <?php if (!empty(trim((string)($about_community['tagline'] ?? '')))): ?>
            <p class="dt-comm-hindi"><?php echo htmlspecialchars($about_community['tagline']); ?></p>
          <?php endif; ?>
          <?php if (!empty(trim((string)($about_community['desc'] ?? '')))): ?>
            <p class="dt-comm-desc"><?php echo htmlspecialchars($about_community['desc']); ?></p>
          <?php endif; ?>
        </div>

        <div class="dt-comm-grid">
          <?php
            $comm_cards = [
              [
                'num'   => '01',
                'img'   => trim((string)($about_community['c1_img'] ?? 'uploads/cms/comm-family-trust.jpg')),
                'icon'  => trim((string)($about_community['c1_icon'] ?? 'ti ti-heart-handshake')),
                'title' => $about_community['c1_title'],
                'hindi' => $about_community['c1_hindi'],
                'desc'  => $about_community['c1_desc'],
                'tone'  => 'is-red',
                'delay' => 100
              ],
              [
                'num'   => '02',
                'img'   => trim((string)($about_community['c2_img'] ?? 'uploads/cms/comm-growing-together.jpg')),
                'icon'  => trim((string)($about_community['c2_icon'] ?? 'ti ti-users-group')),
                'title' => $about_community['c2_title'],
                'hindi' => $about_community['c2_hindi'],
                'desc'  => $about_community['c2_desc'],
                'tone'  => 'is-gold',
                'delay' => 160
              ],
              [
                'num'   => '03',
                'img'   => trim((string)($about_community['c3_img'] ?? 'uploads/cms/comm-mindful-practices.jpg')),
                'icon'  => trim((string)($about_community['c3_icon'] ?? 'ti ti-leaf')),
                'title' => $about_community['c3_title'],
                'hindi' => $about_community['c3_hindi'],
                'desc'  => $about_community['c3_desc'],
                'tone'  => 'is-red',
                'delay' => 220
              ],
            ];
            foreach ($comm_cards as $card):
          ?>
            <article class="dt-comm-card" data-aos="fade-up" data-aos-delay="<?php echo (int)$card['delay']; ?>">
              <?php if ($card['img'] !== ''): ?>
                <div class="dt-comm-media">
                  <img src="<?php echo htmlspecialchars($card['img']); ?>"
                       data-rel="<?php echo htmlspecialchars(ltrim($card['img'], '/')); ?>"
                       alt="<?php echo htmlspecialchars($card['title']); ?>"
                       loading="lazy"
                       onerror="if(!this.dataset.tried){this.dataset.tried='1';this.src='https://doubletrishulatta.com/'+this.dataset.rel;}else{var m=this.closest('.dt-comm-media');if(m)m.style.display='none';}">
                  <span class="dt-comm-num" aria-hidden="true"><?php echo htmlspecialchars($card['num']); ?></span>
                </div>
              <?php endif; ?>

              <div class="dt-comm-body">
                <div class="dt-comm-card-head">
                  <div class="dt-comm-icon <?php echo $card['tone']; ?>" aria-hidden="true">
                    <i class="<?php echo htmlspecialchars($card['icon']); ?>"></i>
                  </div>
                  <div class="dt-comm-card-titles">
                    <h3 class="dt-comm-card-title"><?php echo htmlspecialchars($card['title']); ?></h3>
                    <?php if (!empty(trim((string)$card['hindi']))): ?>
                      <p class="dt-comm-card-hindi"><?php echo htmlspecialchars($card['hindi']); ?></p>
                    <?php endif; ?>
                  </div>
                </div>
                <div class="dt-comm-rule" aria-hidden="true"></div>
                <p class="dt-comm-card-desc"><?php echo htmlspecialchars($card['desc']); ?></p>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         SECTION 9: MASTER UNIVERSAL ORDER CTA BANNER (Synchronized Globally)
         ======================================================================== -->
    <?php include 'includes/cta-banner.php'; ?>
  </main>

  <!-- ========================================================================
       GLOBAL MASTER FOOTER (Consistent Across All 11 Pages)
       ======================================================================== -->

<?php
$extra_scripts = <<<'EOT'
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const track = document.getElementById('dtTimelineTrack');
    const svgEl = document.getElementById('dtTimelineHillSvg');
    const ghostPath = document.getElementById('dtTimelineHillGhost');
    const activePath = document.getElementById('dtTimelineHillActive');
    const orbEl = document.getElementById('dtTimelineOrb');
    const orbHaloEl = document.getElementById('dtTimelineOrbHalo');
    const items = track ? Array.from(track.querySelectorAll('.dt-tl-item')) : [];

    if (!track || !svgEl || !ghostPath || !activePath || items.length === 0) {
      return;
    }

    const total = items.length;
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    let totalPathLen = 0;
    let nodeLengths = [];
    let stInstance = null;

    const buildHillGeometry = () => {
      const trackRect = track.getBoundingClientRect();
      const width = Math.max(200, track.clientWidth);
      const height = Math.max(120, track.scrollHeight);
      svgEl.setAttribute('viewBox', `0 0 ${width} ${height}`);

      const points = items.map((item) => {
        const node = item.querySelector('.dt-tl-node');
        if (!node) return { x: 40, y: 40 };
        const nr = node.getBoundingClientRect();
        return {
          x: (nr.left - trackRect.left) + (nr.width * 0.5),
          y: (nr.top - trackRect.top) + (nr.height * 0.5)
        };
      });

      if (points.length === 0) return;

      let d = `M ${points[0].x.toFixed(1)} ${points[0].y.toFixed(1)}`;
      for (let i = 0; i < points.length - 1; i++) {
        const p1 = points[i];
        const p2 = points[i + 1];
        const midY = (p1.y + p2.y) * 0.5;
        d += ` C ${p1.x.toFixed(1)} ${midY.toFixed(1)}, ${p2.x.toFixed(1)} ${midY.toFixed(1)}, ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
      }

      ghostPath.setAttribute('d', d);
      activePath.setAttribute('d', d);

      totalPathLen = activePath.getTotalLength() || 0;
      activePath.style.strokeDasharray = `${totalPathLen}`;

      // Map exact path distance at each node's center Y so reveals trigger precisely on node arrival
      nodeLengths = points.map((pt, idx) => {
        if (idx === 0 || totalPathLen === 0) return 0;
        if (idx === points.length - 1) return totalPathLen;
        let lo = 0;
        let hi = totalPathLen;
        for (let iter = 0; iter < 18; iter++) {
          const mid = (lo + hi) * 0.5;
          const sample = activePath.getPointAtLength(mid);
          if (sample.y < pt.y) lo = mid;
          else hi = mid;
        }
        return (lo + hi) * 0.5;
      });
    };

    const applyProgress = (progress) => {
      const clamped = Math.max(0, Math.min(1, progress));
      if (prefersReduced) {
        activePath.style.strokeDashoffset = '0';
        items.forEach((item, idx) => {
          item.classList.add('is-revealed');
          item.classList.toggle('is-passed', idx < total - 1);
          item.classList.toggle('is-active', idx === 0);
        });
        return;
      }

      const drawnLen = clamped * totalPathLen;
      activePath.style.strokeDashoffset = `${Math.max(0, totalPathLen - drawnLen)}`;

      if (totalPathLen > 0 && orbEl && orbHaloEl) {
        const tipPt = activePath.getPointAtLength(drawnLen);
        orbEl.setAttribute('cx', tipPt.x.toFixed(1));
        orbEl.setAttribute('cy', tipPt.y.toFixed(1));
        orbHaloEl.setAttribute('cx', tipPt.x.toFixed(1));
        orbHaloEl.setAttribute('cy', tipPt.y.toFixed(1));
        const showOrb = clamped > 0.005 && clamped < 0.995;
        orbEl.style.opacity = showOrb ? '1' : '0';
        orbHaloEl.style.opacity = showOrb ? '1' : '0';
      }

      let activeIdx = 0;
      for (let i = 0; i < total; i++) {
        const threshold = Math.max(0, (nodeLengths[i] || 0) - 18);
        if (drawnLen >= threshold) {
          activeIdx = i;
        }
      }

      items.forEach((item, i) => {
        const arrived = i === 0 || drawnLen >= ((nodeLengths[i] || 0) - 22);
        item.classList.toggle('is-revealed', arrived);
        item.classList.toggle('is-passed', i < activeIdx);
        item.classList.toggle('is-active', i === activeIdx);
      });
    };

    const initScrollTrigger = () => {
      if (prefersReduced) {
        applyProgress(1);
        return;
      }

      if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
        gsap.registerPlugin(ScrollTrigger);
        if (stInstance) stInstance.kill();

        stInstance = ScrollTrigger.create({
          trigger: track,
          start: 'top 62%',
          end: 'bottom 58%',
          scrub: 0.8,
          onUpdate: (self) => applyProgress(self.progress),
          onRefresh: (self) => applyProgress(self.progress)
        });
        applyProgress(stInstance.progress || 0);
      } else {
        // Fallback native scroll progress if GSAP fails to load
        const onFallbackScroll = () => {
          const rect = track.getBoundingClientRect();
          const vh = window.innerHeight || 760;
          const focusY = vh * 0.56;
          const span = Math.max(1, rect.height - vh * 0.2);
          applyProgress((focusY - rect.top) / span);
        };
        window.addEventListener('scroll', onFallbackScroll, { passive: true });
        onFallbackScroll();
      }
    };

    const scrollToMilestone = (idx) => {
      const target = items[idx];
      if (!target) return;
      const vh = window.innerHeight || document.documentElement.clientHeight || 760;
      const targetRect = target.getBoundingClientRect();
      const targetTop = Math.max(0, Math.round(targetRect.top + window.scrollY - (vh * 0.44)));
      if (window.dtLenis && typeof window.dtLenis.scrollTo === 'function') {
        window.dtLenis.scrollTo(targetTop, { duration: 1.05 });
      } else {
        window.scrollTo({ top: targetTop, behavior: 'smooth' });
      }
    };

    items.forEach((item, idx) => {
      item.addEventListener('click', () => {
        scrollToMilestone(idx);
      });
    });

    buildHillGeometry();
    initScrollTrigger();

    window.addEventListener('load', () => {
      buildHillGeometry();
      if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
    });

    let resizeTimer = null;
    window.addEventListener('resize', () => {
      clearTimeout(resizeTimer);
      resizeTimer = setTimeout(() => {
        buildHillGeometry();
        if (typeof ScrollTrigger !== 'undefined') ScrollTrigger.refresh();
      }, 120);
    });
  });
</script>
EOT;
include 'includes/footer.php';
?>