<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ABOUT US PAGE DIRECT CMS
 * 100% Direct On-Page Editable Fields Styled Exactly Like Frontend Sections (Zero Popups / Modals)
 * Full Dynamic MySQL Synchronization + Interactive Image Upload Dropzones & Instant Storage Management
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — About Us CMS Direct Editor";

// 1. Helper to fetch JSON setting with default fallback
function get_about_setting($key, $default) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        return ($dec !== null) ? $dec : $row['setting_value'];
    }
    return $default;
}

// 2. Load all About Us section data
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

$about_marquee = get_about_setting('about_sec_marquee', [
    ['icon' => 'ti ti-wheat', 'text' => '100% MP Sharbati Whole Wheat Atta'],
    ['icon' => 'ri-temp-cold-line', 'text' => 'Slow Stone Chakki Milling'],
    ['icon' => 'ti ti-scan', 'text' => 'Carefully Cleaned Grains'],
    ['icon' => 'ti ti-shield-check', 'text' => 'Quality-Focused Packaging'],
    ['icon' => 'ri-building-monument-line', 'text' => '45+ Years Agra Milling Tradition'],
    ['icon' => 'ri-heart-3-line', 'text' => 'Trusted by Households'],
    ['icon' => 'ri-verified-badge-fill', 'text' => 'Agra, India']
]);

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

$about_cta = get_global_cta();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <style>
    /* ==========================================================================
       ABOUT CMS DIRECT INLINE EDITABLE STYLING (ZERO POPUPS + IMAGE DROPZONES)
       ========================================================================== */
    .dt-cms-section-nav {
      background: #FFFFFF;
      border-bottom: 2px solid rgba(200, 157, 66, 0.2);
      position: sticky;
      top: 60px;
      z-index: 850;
      padding: 0.65rem 1.5rem;
      display: flex;
      gap: 0.5rem;
      overflow-x: auto;
      white-space: nowrap;
      scrollbar-width: thin;
      box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .dt-cms-section-nav::-webkit-scrollbar {
      height: 4px;
    }
    .dt-cms-section-nav::-webkit-scrollbar-thumb {
      background: var(--dt-gold);
      border-radius: 4px;
    }
    .dt-cms-tab-btn {
      padding: 0.45rem 0.95rem;
      border-radius: var(--radius-pill);
      font-size: 0.8rem;
      font-weight: 700;
      border: 1.5px dashed var(--dt-gold-border);
      background: var(--admin-bg);
      color: #5A5046;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 0.35rem;
      text-decoration: none;
      transition: all 0.2s ease;
      flex-shrink: 0;
    }
    .dt-cms-tab-btn:hover {
      background: var(--dt-gold-light);
      color: var(--dt-gold-dark);
      border-color: var(--dt-gold);
    }
    .dt-cms-tab-btn.active {
      background: var(--dt-red);
      color: #FFFFFF;
      border-color: var(--dt-red);
      border-style: solid;
      box-shadow: 0 4px 12px rgba(184, 29, 36, 0.3);
    }
    .dt-cms-tab-btn.active i {
      color: #FFFFFF !important;
    }

    /* Section Content Panes */
    .dt-cms-pane {
      display: none;
    }
    .dt-cms-pane.active {
      display: block;
      animation: dtCmsFade 0.25s ease;
    }
    @keyframes dtCmsFade {
      from { opacity: 0; transform: translateY(4px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Direct Section Containers */
    .dt-cms-section-box {
      background: #FFFFFF;
      border-radius: var(--radius-card);
      border: 1.5px dashed var(--dt-gold-border);
      padding: 1.75rem;
      margin-bottom: 2rem;
      box-shadow: var(--shadow-sm);
    }
    .dt-cms-section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1.5px dashed var(--dt-gold-border);
    }

    /* Direct Editable Cards (Styled to Match Frontend Layout) */
    .dt-direct-card {
      background: #FAF8F5;
      border-radius: 14px;
      border: 1.5px dashed var(--dt-gold-border);
      padding: 1.25rem;
      height: 100%;
      position: relative;
      transition: all 0.2s ease;
    }
    .dt-direct-card:hover {
      border-color: var(--dt-red);
      background: #FFFFFF;
      box-shadow: var(--shadow-sm);
    }

    /* Form Controls */
    .dt-cms-section-box .form-label,
    .dt-direct-card .form-label {
      font-size: 0.775rem;
      font-weight: 700;
      color: #3C352E;
      margin-bottom: 0.25rem;
      display: block;
    }
    .dt-cms-section-box .form-control,
    .dt-cms-section-box .form-select,
    .dt-direct-card .form-control,
    .dt-direct-card .form-select {
      border: 1.5px dashed var(--dt-gold-border);
      font-size: 0.85rem;
      padding: 0.45rem 0.75rem;
      border-radius: 8px;
      background: #FFFFFF;
      color: #1A1715;
    }
    .dt-cms-section-box .form-control:focus,
    .dt-direct-card .form-control:focus {
      border-color: var(--dt-red);
      background: #FFFFFF;
      box-shadow: 0 0 0 3px var(--dt-red-light);
    }

    /* Interactive Upload Box */
    .dt-upload-box {
      border: 1.5px dashed rgba(200, 157, 66, 0.5);
      background: #FFFFFF;
      border-radius: 12px;
      padding: 0.85rem;
      text-align: center;
      position: relative;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    .dt-upload-box:hover,
    .dt-upload-box.dragover {
      border-color: var(--dt-red);
      background: #FDF6E2;
    }
    .dt-upload-preview-wrap {
      width: 100%;
      height: 140px;
      border-radius: 8px;
      overflow: hidden;
      background: #F0EAE1;
      position: relative;
      margin-bottom: 0.65rem;
      border: 1px solid rgba(0,0,0,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .dt-upload-preview-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }
    .dt-upload-preview-wrap:hover .dt-upload-preview-img {
      transform: scale(1.03);
    }
    .dt-upload-placeholder {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: #966F1E;
      font-size: 0.775rem;
      font-weight: 600;
    }
    .dt-upload-placeholder i {
      font-size: 2rem;
      color: var(--dt-gold);
      margin-bottom: 0.25rem;
    }
    .dt-upload-actions {
      display: flex;
      gap: 0.5rem;
      justify-content: center;
      align-items: center;
    }
    .dt-btn-upload-trigger {
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      background: var(--dt-gold-light);
      color: var(--dt-gold-dark);
      border: 1px solid var(--dt-gold);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      text-decoration: none;
    }
    .dt-btn-upload-trigger:hover {
      background: var(--dt-gold);
      color: #FFFFFF;
    }
    .dt-btn-img-remove {
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.35rem 0.65rem;
      border-radius: 6px;
      background: #FEE2E2;
      color: #DC2626;
      border: 1px solid #FCA5A5;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 3px;
    }
    .dt-btn-img-remove:hover {
      background: #DC2626;
      color: #FFFFFF;
    }
    .dt-upload-spinner {
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0.85);
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 6px;
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--dt-red);
      z-index: 10;
      border-radius: 8px;
    }

    /* Floating Toast */
    .dt-cms-toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 10500;
      background: #161311;
      color: #FFFFFF;
      border-left: 4px solid var(--dt-gold);
      padding: 0.85rem 1.35rem;
      border-radius: 12px;
      box-shadow: var(--shadow-lg);
      display: none;
      align-items: center;
      gap: 10px;
    }
  </style>

  <!-- ========================================================================
       MAIN ADMIN ABOUT CMS CONTENT AREA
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
            🏛️ About Us Page CMS (Direct Inline Editor + Image Upload Dropzones)
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Instant direct uploads, milestone timeline manager, storage cleanup & zero modals</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <a href="../about-us.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live About Us ↗
        </a>
        <a href="index.php" class="dt-action-btn">
          <i class="ri-dashboard-3-line"></i> Dashboard
        </a>
      </div>
    </header>

    <!-- Horizontal Section Tab Navigator -->
    <nav class="dt-cms-section-nav" id="aboutCmsSectionNav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="ab-hero"><i class="ri-image-2-line text-danger"></i> 1. Grand Hero & Ticker</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-origin"><i class="ri-history-line text-warning"></i> 2. Heritage Roots & Genesis</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-timeline"><i class="ri-calendar-event-line text-danger"></i> 3. 45+ Years Timeline</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-manifesto"><i class="ri-compass-3-line text-info"></i> 4. Mission & Vision</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-pillars"><i class="ri-shield-star-line text-warning"></i> 5. Four Pillars of Brand</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-farmers"><i class="ri-leaf-line text-success"></i> 6. Responsible Sourcing</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-leadership"><i class="ri-user-star-line text-warning"></i> 7. Founders & Leadership</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-community"><i class="ri-hand-heart-line text-danger"></i> 8. Our Social Commitment</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="ab-cta"><i class="ri-flashlight-line text-warning"></i> 9. Order CTA Banner</a>
    </nav>

    <!-- Main Content Tab Container -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           SECTION 1: GRAND HERO BANNER & TICKER
           ==================================================================== -->
      <div class="dt-cms-pane active" id="ab-hero">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-image-2-line"></i> Section 1: Hero Banner</span>
              <h3 class="dt-admin-card-title mt-2">Grand Visual Heritage Banner & Marquee Ticker</h3>
              <p class="text-muted small mb-0">Upload grand hero background and edit brand marquee ticker items.</p>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutHero()">
              <i class="ri-save-line"></i> Save Hero Section
            </button>
          </div>

          <div class="row g-4 align-items-start">
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <span class="badge bg-danger mb-3"><i class="ri-edit-2-line me-1"></i> Hero Headings & Copy</span>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Eyebrow Tag *</label>
                    <input type="text" class="form-control" id="abHeroEyebrow" value="<?php echo htmlspecialchars($about_hero['eyebrow']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline (हिंदी) *</label>
                    <input type="text" class="form-control" id="abHeroTagline" value="<?php echo htmlspecialchars($about_hero['tagline']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1 *</label>
                    <input type="text" class="form-control" id="abHeroTitle1" value="<?php echo htmlspecialchars($about_hero['title_1']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="abHeroTitle2" value="<?php echo htmlspecialchars($about_hero['title_2']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Hero Description *</label>
                    <textarea class="form-control" id="abHeroDesc" rows="3" required><?php echo htmlspecialchars($about_hero['desc']); ?></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Button Text</label>
                    <input type="text" class="form-control" id="abHeroBtnText" value="<?php echo htmlspecialchars($about_hero['btn_text'] ?? 'Explore Our Story'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Button Target Anchor</label>
                    <input type="text" class="form-control" id="abHeroBtnUrl" value="<?php echo htmlspecialchars($about_hero['btn_url'] ?? '#about-origin'); ?>">
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <span class="badge bg-warning text-dark mb-3"><i class="ri-image-line me-1"></i> Background Banner Image</span>
                
                <div class="mb-3">
                  <label class="form-label fw-bold">Hero Background (Upload / Preview)</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 160px;">
                      <?php if (!empty($about_hero['bg'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($about_hero['bg'])); ?>" class="dt-upload-preview-img" alt="Hero Background">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-upload-cloud-2-line"></i><span>Upload Background</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="abHeroBg" value="<?php echo htmlspecialchars($about_hero['bg'] ?? ''); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'ab_hero')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Choose Image
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                </div>

                <div class="p-2 bg-white rounded border small text-muted">
                  <i class="ri-information-line text-danger me-1"></i> Recommended size: 1920x800px. High quality landscape wheat / mill photo.
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutHero()">
              <i class="ri-save-line"></i> Save Hero Section
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 2: HERITAGE ROOTS & GENESIS (Direct 2-Column Layout)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-origin">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-history-line"></i> Section 2: Genesis</span>
              <h3 class="dt-admin-card-title mt-2">The Genesis of Double Trishul Atta (Roots & Story)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutOrigin()">
              <i class="ri-save-line"></i> Save Roots Story
            </button>
          </div>

          <div class="row g-4 align-items-start">
            <!-- Left Column: Image Box -->
            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <span class="badge bg-warning text-dark mb-3"><i class="ri-building-line me-1"></i> Heritage Facility Photo</span>
                
                <div class="mb-3">
                  <label class="form-label fw-bold">Facility Photo (Upload / Preview)</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 160px;">
                      <?php if (!empty($about_origin['img_url'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($about_origin['img_url'])); ?>" class="dt-upload-preview-img" alt="Facility Photo">
                      <?php else: ?>
                        <div class="dt-upload-placeholder">
                          <i class="ti ti-building-monument" style="font-size: 2.5rem; color: var(--dt-gold);"></i>
                          <span>Click to Upload Heritage Facility Photo</span>
                        </div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="abOriginImgUrl" value="<?php echo htmlspecialchars($about_origin['img_url'] ?? ''); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'ab_origin')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Choose Photo
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                </div>

                <div class="mb-2">
                  <label class="form-label">Photo Label Tag</label>
                  <input type="text" class="form-control" id="abOriginImgTag" value="<?php echo htmlspecialchars($about_origin['img_tag']); ?>">
                </div>
                <div>
                  <label class="form-label">Photo Subtitle Caption</label>
                  <input type="text" class="form-control" id="abOriginImgSub" value="<?php echo htmlspecialchars($about_origin['img_sub']); ?>">
                </div>
              </div>
            </div>

            <!-- Right Column: Editorial Origin Story -->
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <span class="badge bg-danger mb-3"><i class="ri-edit-2-line me-1"></i> Editorial Origin Story</span>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Eyebrow Tag *</label>
                    <input type="text" class="form-control" id="abOriginEyebrow" value="<?php echo htmlspecialchars($about_origin['eyebrow']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline *</label>
                    <input type="text" class="form-control" id="abOriginTagline" value="<?php echo htmlspecialchars($about_origin['tagline']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1 *</label>
                    <input type="text" class="form-control" id="abOriginTitle1" value="<?php echo htmlspecialchars($about_origin['title_1']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="abOriginTitle2" value="<?php echo htmlspecialchars($about_origin['title_2']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Drop-Cap Paragraph 1 (Industrial Contrast) *</label>
                    <textarea class="form-control" id="abOriginP1" rows="3" required><?php echo htmlspecialchars($about_origin['p1']); ?></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Paragraph 2 (Double Trishul Foundry Nagar Promise) *</label>
                    <textarea class="form-control" id="abOriginP2" rows="3" required><?php echo htmlspecialchars($about_origin['p2']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutOrigin()">
              <i class="ri-save-line"></i> Save Roots Story
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 3: MISSION & VISION MANIFESTO (Direct 2-Card Layout)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-manifesto">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-compass-3-line"></i> Section 3: Purpose</span>
              <h3 class="dt-admin-card-title mt-2">Mission & Vision Manifesto (Direct Cards)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutManifesto()">
              <i class="ri-save-line"></i> Save Manifesto
            </button>
          </div>

          <!-- Section Headings -->
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="abManiEyebrow" value="<?php echo htmlspecialchars($about_manifesto['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline Part 1 & 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="abManiTitle1" value="<?php echo htmlspecialchars($about_manifesto['title_1']); ?>">
                <input type="text" class="form-control" id="abManiTitle2" value="<?php echo htmlspecialchars($about_manifesto['title_2']); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Hindi Tagline (Optional)</label>
              <input type="text" class="form-control" id="abManiTagline" value="<?php echo htmlspecialchars($about_manifesto['tagline'] ?? ''); ?>">
            </div>
          </div>

          <!-- 2 Cards: Mission & Vision -->
          <div class="row g-4">
            <!-- Mission Card -->
            <div class="col-lg-6">
              <div class="dt-direct-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                  <span class="badge bg-danger"><i class="ti ti-target-arrow me-1"></i> Mission Card</span>
                  <strong class="text-dark">Our Mission</strong>
                </div>
                <div class="row g-2 mb-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Card Heading (English) *</label>
                    <input type="text" class="form-control" id="abMissionTitle" value="<?php echo htmlspecialchars($about_manifesto['mission_title'] ?? 'Our Mission'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Hindi Heading (Optional)</label>
                    <input type="text" class="form-control" id="abMissionHindi" value="<?php echo htmlspecialchars($about_manifesto['mission_hindi'] ?? ''); ?>">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Mission Paragraph *</label>
                  <textarea class="form-control" id="abMissionDesc" rows="3" required><?php echo htmlspecialchars($about_manifesto['mission_desc']); ?></textarea>
                </div>
                <div class="mb-2">
                  <label class="form-label">Checklist Point 1</label>
                  <input type="text" class="form-control" id="abMissionP1" value="<?php echo htmlspecialchars($about_manifesto['mission_p1']); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Checklist Point 2</label>
                  <input type="text" class="form-control" id="abMissionP2" value="<?php echo htmlspecialchars($about_manifesto['mission_p2']); ?>">
                </div>
                <div>
                  <label class="form-label">Checklist Point 3</label>
                  <input type="text" class="form-control" id="abMissionP3" value="<?php echo htmlspecialchars($about_manifesto['mission_p3']); ?>">
                </div>
              </div>
            </div>

            <!-- Vision Card -->
            <div class="col-lg-6">
              <div class="dt-direct-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                  <span class="badge bg-warning text-dark"><i class="ti ti-eye me-1"></i> Vision Card</span>
                  <strong class="text-dark">Our Vision</strong>
                </div>
                <div class="row g-2 mb-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Card Heading (English) *</label>
                    <input type="text" class="form-control" id="abVisionTitle" value="<?php echo htmlspecialchars($about_manifesto['vision_title'] ?? 'Our Vision'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Hindi Heading (Optional)</label>
                    <input type="text" class="form-control" id="abVisionHindi" value="<?php echo htmlspecialchars($about_manifesto['vision_hindi'] ?? ''); ?>">
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Vision Paragraph *</label>
                  <textarea class="form-control" id="abVisionDesc" rows="3" required><?php echo htmlspecialchars($about_manifesto['vision_desc']); ?></textarea>
                </div>
                <div class="mb-2">
                  <label class="form-label">Checklist Point 1</label>
                  <input type="text" class="form-control" id="abVisionP1" value="<?php echo htmlspecialchars($about_manifesto['vision_p1']); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Checklist Point 2</label>
                  <input type="text" class="form-control" id="abVisionP2" value="<?php echo htmlspecialchars($about_manifesto['vision_p2']); ?>">
                </div>
                <div>
                  <label class="form-label">Checklist Point 3</label>
                  <input type="text" class="form-control" id="abVisionP3" value="<?php echo htmlspecialchars($about_manifesto['vision_p3']); ?>">
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutManifesto()">
              <i class="ri-save-line"></i> Save Manifesto
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 4: 45+ YEARS HISTORIC TIMELINE (Direct Milestone Cards)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-timeline">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-calendar-event-line"></i> Section 4: History</span>
              <h3 class="dt-admin-card-title mt-2">45+ Years Historic Timeline (Growth & Trust Milestones)</h3>
              <p class="text-muted small mb-0">Add, edit, or remove timeline milestone years directly with instant save.</p>
            </div>
            <div class="d-flex gap-2">
              <button class="dt-action-btn" onclick="addDirectMilestone()">
                <i class="ri-add-line"></i> + Add Milestone Card
              </button>
              <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutTimeline()">
                <i class="ri-save-line"></i> Save Historic Timeline
              </button>
            </div>
          </div>

          <!-- Pinned Photo Upload Box -->
          <div class="mb-4 p-3 bg-white rounded-3 border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
            <label class="form-label fw-bold"><i class="ri-image-line text-warning me-1"></i> Pinned Timeline Heritage Photo (Upload / Preview)</label>
            <div class="dt-upload-box" onclick="triggerFileInput(this)">
              <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
              <div class="dt-upload-preview-wrap" style="height: 140px;">
                <?php if (!empty($about_timeline['img_url'])): ?>
                  <img src="<?php echo htmlspecialchars(admin_img_src($about_timeline['img_url'])); ?>" class="dt-upload-preview-img" alt="Timeline Photo">
                <?php else: ?>
                  <div class="dt-upload-placeholder">
                    <i class="ti ti-building-monument" style="font-size: 2.2rem; color: var(--dt-gold);"></i>
                    <span>Click to Upload Pinned Timeline Photo</span>
                  </div>
                <?php endif; ?>
              </div>
              <input type="hidden" id="abTimeImgUrl" value="<?php echo htmlspecialchars($about_timeline['img_url'] ?? ''); ?>">
              <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'ab_time')">
              <div class="dt-upload-actions" onclick="event.stopPropagation();">
                <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                  <i class="ri-image-add-line"></i> Choose Photo
                </button>
                <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                  <i class="ri-close-line"></i> Remove
                </button>
              </div>
            </div>
          </div>

          <!-- Milestone Cards Container -->
          <div class="row g-3" id="directMilestonesContainer">
            <?php foreach ($about_timeline['milestones'] as $i => $m): ?>
            <div class="col-md-6 direct-milestone-item">
              <div class="dt-direct-card">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                  <span class="badge bg-danger"><i class="ti ti-flag me-1"></i> Milestone #<span class="m-num"><?php echo ($i + 1); ?></span></span>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectMilestone(this)">
                    <i class="ri-delete-bin-line"></i> Delete
                  </button>
                </div>
                <div class="row g-2">
                  <div class="col-md-4">
                    <label class="form-label">Year Badge *</label>
                    <input type="text" class="form-control m-year" value="<?php echo htmlspecialchars($m['year']); ?>" required>
                  </div>
                  <div class="col-md-8">
                    <label class="form-label">Location / Focus Tag *</label>
                    <input type="text" class="form-control m-location" value="<?php echo htmlspecialchars($m['location']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Headline Title *</label>
                    <input type="text" class="form-control m-title" value="<?php echo htmlspecialchars($m['title']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Hindi Tagline *</label>
                    <input type="text" class="form-control m-hindi" value="<?php echo htmlspecialchars($m['hindi']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Milestone Description *</label>
                    <textarea class="form-control m-desc" rows="2" required><?php echo htmlspecialchars($m['desc']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutTimeline()">
              <i class="ri-save-line"></i> Save Historic Timeline
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 5: FOUR CORNERSTONES OF UNCOMPROMISED PURITY (Direct 4-Grid)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-pillars">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-shield-star-line"></i> Section 5: Brand Promise</span>
              <h3 class="dt-admin-card-title mt-2">Four Pillars of Our Brand</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutPillars()">
              <i class="ri-save-line"></i> Save Four Pillars
            </button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="abPilEyebrow" value="<?php echo htmlspecialchars($about_pillars['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline Part 1 & 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="abPilTitle1" value="<?php echo htmlspecialchars($about_pillars['title_1']); ?>">
                <input type="text" class="form-control" id="abPilTitle2" value="<?php echo htmlspecialchars($about_pillars['title_2']); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Tagline *</label>
              <input type="text" class="form-control" id="abPilTagline" value="<?php echo htmlspecialchars($about_pillars['tagline']); ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Supporting Description</label>
              <input type="text" class="form-control" id="abPilDesc" value="<?php echo htmlspecialchars($about_pillars['desc'] ?? 'The values that define everything we bring to your kitchen.'); ?>">
            </div>
          </div>

          <div class="row g-3">
            <div class="col-lg-3 col-6">
              <div class="dt-direct-card">
                <span class="badge bg-danger mb-2">Pillar 01</span>
                <label class="form-label">Title & Hindi</label>
                <input type="text" class="form-control mb-1" id="abPilC1Title" value="<?php echo htmlspecialchars($about_pillars['c1_title']); ?>">
                <input type="text" class="form-control mb-2" id="abPilC1Hindi" value="<?php echo htmlspecialchars($about_pillars['c1_hindi']); ?>">
                <label class="form-label">Icon Class</label>
                <input type="text" class="form-control mb-2" id="abPilC1Icon" value="<?php echo htmlspecialchars($about_pillars['c1_icon'] ?? 'ti ti-leaf'); ?>">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="abPilC1Desc" rows="3"><?php echo htmlspecialchars($about_pillars['c1_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="dt-direct-card">
                <span class="badge bg-danger mb-2">Pillar 02</span>
                <label class="form-label">Title & Hindi</label>
                <input type="text" class="form-control mb-1" id="abPilC2Title" value="<?php echo htmlspecialchars($about_pillars['c2_title']); ?>">
                <input type="text" class="form-control mb-2" id="abPilC2Hindi" value="<?php echo htmlspecialchars($about_pillars['c2_hindi']); ?>">
                <label class="form-label">Icon Class</label>
                <input type="text" class="form-control mb-2" id="abPilC2Icon" value="<?php echo htmlspecialchars($about_pillars['c2_icon'] ?? 'ti ti-shield-check'); ?>">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="abPilC2Desc" rows="3"><?php echo htmlspecialchars($about_pillars['c2_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="dt-direct-card">
                <span class="badge bg-danger mb-2">Pillar 03</span>
                <label class="form-label">Title & Hindi</label>
                <input type="text" class="form-control mb-1" id="abPilC3Title" value="<?php echo htmlspecialchars($about_pillars['c3_title']); ?>">
                <input type="text" class="form-control mb-2" id="abPilC3Hindi" value="<?php echo htmlspecialchars($about_pillars['c3_hindi']); ?>">
                <label class="form-label">Icon Class</label>
                <input type="text" class="form-control mb-2" id="abPilC3Icon" value="<?php echo htmlspecialchars($about_pillars['c3_icon'] ?? 'ti ti-tools-kitchen-2'); ?>">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="abPilC3Desc" rows="3"><?php echo htmlspecialchars($about_pillars['c3_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-lg-3 col-6">
              <div class="dt-direct-card">
                <span class="badge bg-danger mb-2">Pillar 04</span>
                <label class="form-label">Title & Hindi</label>
                <input type="text" class="form-control mb-1" id="abPilC4Title" value="<?php echo htmlspecialchars($about_pillars['c4_title']); ?>">
                <input type="text" class="form-control mb-2" id="abPilC4Hindi" value="<?php echo htmlspecialchars($about_pillars['c4_hindi']); ?>">
                <label class="form-label">Icon Class</label>
                <input type="text" class="form-control mb-2" id="abPilC4Icon" value="<?php echo htmlspecialchars($about_pillars['c4_icon'] ?? 'ti ti-heart-handshake'); ?>">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="abPilC4Desc" rows="3"><?php echo htmlspecialchars($about_pillars['c4_desc']); ?></textarea>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutPillars()">
              <i class="ri-save-line"></i> Save Four Pillars
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 6: RESPONSIBLE SOURCING & QUALITY (Direct 2-Col Layout)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-farmers">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-leaf-line"></i> Section 6: Sourcing</span>
              <h3 class="dt-admin-card-title mt-2">Responsible Sourcing &amp; Ingredient Quality</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutFarmers()">
              <i class="ri-save-line"></i> Save Sourcing Section
            </button>
          </div>

          <div class="row g-4">
            <!-- Left Column: Story Copy -->
            <div class="col-lg-6">
              <div class="dt-direct-card p-4">
                <span class="badge bg-danger mb-3"><i class="ri-edit-2-line me-1"></i> Brand Sourcing Narrative</span>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Badge / Eyebrow *</label>
                    <input type="text" class="form-control" id="abFarmEyebrow" value="<?php echo htmlspecialchars($about_farmers['eyebrow']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Subtitle *</label>
                    <input type="text" class="form-control" id="abFarmTagline" value="<?php echo htmlspecialchars($about_farmers['tagline']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1 *</label>
                    <input type="text" class="form-control" id="abFarmTitle1" value="<?php echo htmlspecialchars($about_farmers['title_1']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Red Highlight) *</label>
                    <input type="text" class="form-control" id="abFarmTitle2" value="<?php echo htmlspecialchars($about_farmers['title_2']); ?>">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Main Description *</label>
                    <textarea class="form-control" id="abFarmP1" rows="3"><?php echo htmlspecialchars($about_farmers['p1']); ?></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Secondary Paragraph (Optional)</label>
                    <textarea class="form-control" id="abFarmP2" rows="2"><?php echo htmlspecialchars($about_farmers['p2'] ?? ''); ?></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Left Showcase Image (Upload / Preview)</label>
                    <?php $farmImg = trim((string)($about_farmers['section_img'] ?? 'uploads/cms/quality-everyday-essentials.jpg')); ?>
                    <div class="dt-upload-box" onclick="triggerFileInput(this)">
                      <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                      <div class="dt-upload-preview-wrap" style="height: 150px;">
                        <?php if ($farmImg !== ''): ?>
                          <img src="<?php echo htmlspecialchars(admin_img_src($farmImg)); ?>" class="dt-upload-preview-img" alt="Sourcing Showcase">
                        <?php else: ?>
                          <div class="dt-upload-placeholder"><i class="ri-upload-cloud-2-line"></i><span>Upload Showcase Image</span></div>
                        <?php endif; ?>
                      </div>
                      <input type="hidden" id="abFarmSectionImg" value="<?php echo htmlspecialchars($farmImg); ?>">
                      <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'ab_farmers')">
                      <div class="dt-upload-actions" onclick="event.stopPropagation();">
                        <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                          <i class="ri-image-add-line"></i> Choose Image
                        </button>
                        <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                          <i class="ri-close-line"></i> Remove
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Right Column: 4 Unified Sourcing Cards (incl. Card 04 Our Quality Commitment) -->
            <div class="col-lg-6">
              <div class="dt-direct-card p-4">
                <span class="badge bg-warning text-dark mb-3"><i class="ri-list-check-2 me-1"></i> 4 Cards in Unified Sourcing Box</span>
                
                <div class="mb-3 p-2 bg-white rounded border">
                  <label class="form-label fw-bold">Card 01 (Badge, Icon &amp; Title)</label>
                  <div class="row g-2 mb-1">
                    <div class="col-md-7">
                      <input type="text" class="form-control" id="abFarmC1Badge" value="<?php echo htmlspecialchars($about_farmers['card1_badge']); ?>" placeholder="Badge">
                    </div>
                    <div class="col-md-5">
                      <input type="text" class="form-control" id="abFarmC1Icon" value="<?php echo htmlspecialchars($about_farmers['card1_icon'] ?? 'ti ti-leaf'); ?>" placeholder="Icon class">
                    </div>
                  </div>
                  <input type="text" class="form-control mb-1" id="abFarmC1Title" value="<?php echo htmlspecialchars($about_farmers['card1_title']); ?>">
                  <textarea class="form-control" id="abFarmC1Desc" rows="2"><?php echo htmlspecialchars($about_farmers['card1_desc']); ?></textarea>
                </div>

                <div class="mb-3 p-2 bg-white rounded border">
                  <label class="form-label fw-bold">Card 02 (Badge, Icon &amp; Title)</label>
                  <div class="row g-2 mb-1">
                    <div class="col-md-7">
                      <input type="text" class="form-control" id="abFarmC2Badge" value="<?php echo htmlspecialchars($about_farmers['card2_badge']); ?>" placeholder="Badge">
                    </div>
                    <div class="col-md-5">
                      <input type="text" class="form-control" id="abFarmC2Icon" value="<?php echo htmlspecialchars($about_farmers['card2_icon'] ?? 'ti ti-clipboard-check'); ?>" placeholder="Icon class">
                    </div>
                  </div>
                  <input type="text" class="form-control mb-1" id="abFarmC2Title" value="<?php echo htmlspecialchars($about_farmers['card2_title']); ?>">
                  <textarea class="form-control" id="abFarmC2Desc" rows="2"><?php echo htmlspecialchars($about_farmers['card2_desc']); ?></textarea>
                </div>

                <div class="mb-3 p-2 bg-white rounded border">
                  <label class="form-label fw-bold">Card 03 (Badge, Icon &amp; Title)</label>
                  <div class="row g-2 mb-1">
                    <div class="col-md-7">
                      <input type="text" class="form-control" id="abFarmC3Badge" value="<?php echo htmlspecialchars($about_farmers['card3_badge']); ?>" placeholder="Badge">
                    </div>
                    <div class="col-md-5">
                      <input type="text" class="form-control" id="abFarmC3Icon" value="<?php echo htmlspecialchars($about_farmers['card3_icon'] ?? 'ti ti-package'); ?>" placeholder="Icon class">
                    </div>
                  </div>
                  <input type="text" class="form-control mb-1" id="abFarmC3Title" value="<?php echo htmlspecialchars($about_farmers['card3_title']); ?>">
                  <textarea class="form-control" id="abFarmC3Desc" rows="2"><?php echo htmlspecialchars($about_farmers['card3_desc']); ?></textarea>
                </div>

                <div class="p-2 bg-white rounded border">
                  <label class="form-label fw-bold">Card 04 — Quality Commitment (Badge, Icon, Title &amp; Description)</label>
                  <div class="row g-2 mb-1">
                    <div class="col-md-7">
                      <input type="text" class="form-control" id="abFarmGuarBadge" value="<?php echo htmlspecialchars($about_farmers['guarantee_badge'] ?? 'QUALITY COMMITMENT'); ?>" placeholder="Badge">
                    </div>
                    <div class="col-md-5">
                      <input type="text" class="form-control" id="abFarmGuarIcon" value="<?php echo htmlspecialchars($about_farmers['guarantee_icon'] ?? 'ti ti-shield-check'); ?>" placeholder="Icon class">
                    </div>
                  </div>
                  <input type="text" class="form-control mb-1" id="abFarmGuarTitle" value="<?php echo htmlspecialchars($about_farmers['guarantee_title']); ?>" placeholder="Card 04 Title">
                  <textarea class="form-control" id="abFarmGuarSub" rows="2" placeholder="Card 04 Description"><?php echo htmlspecialchars($about_farmers['guarantee_sub']); ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutFarmers()">
              <i class="ri-save-line"></i> Save Sourcing Section
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 7: BRAND OWNERS & LEADERSHIP (Direct 3-Card Grid + Photos)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-leadership">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-user-star-line"></i> Section 8: Founders</span>
              <h3 class="dt-admin-card-title mt-2">Brand Visionaries & Agra Founders (Synced with Global Founders)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutOwners()">
              <i class="ri-save-line"></i> Save Brand Owners
            </button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="abOwnerEyebrow" value="<?php echo htmlspecialchars($about_leadership['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline *</label>
              <input type="text" class="form-control" id="abOwnerTitle" value="<?php echo htmlspecialchars($about_leadership['title_1'] . ' ' . $about_leadership['title_2']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Tagline *</label>
              <input type="text" class="form-control" id="abOwnerTagline" value="<?php echo htmlspecialchars($about_leadership['tagline']); ?>">
            </div>
          </div>

          <div class="row g-3">
            <!-- Founder 1 -->
            <div class="col-md-4">
              <div class="dt-direct-card">
                <span class="badge bg-danger mb-2">Founder 1</span>
                
                <!-- Founder 1 Photo Upload -->
                <div class="mb-3">
                  <label class="form-label">Founder Photo (Upload / Preview)</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 120px;">
                      <?php if (!empty($about_leadership['owner1_photo'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($about_leadership['owner1_photo'])); ?>" class="dt-upload-preview-img" alt="Founder 1">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-user-smile-line"></i><span>Upload Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="abOwner1Photo" value="<?php echo htmlspecialchars($about_leadership['owner1_photo'] ?? ''); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'owner1')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Upload
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                </div>

                <label class="form-label">Name *</label>
                <input type="text" class="form-control mb-2" id="abOwner1Name" value="<?php echo htmlspecialchars($about_leadership['owner1_name']); ?>">
                <label class="form-label">Role Badge *</label>
                <input type="text" class="form-control mb-2" id="abOwner1Role" value="<?php echo htmlspecialchars($about_leadership['owner1_role']); ?>">
                <label class="form-label">Bio Description *</label>
                <textarea class="form-control" id="abOwner1Bio" rows="3"><?php echo htmlspecialchars($about_leadership['owner1_bio']); ?></textarea>
              </div>
            </div>

            <!-- Founder 2 -->
            <div class="col-md-4">
              <div class="dt-direct-card">
                <span class="badge bg-warning text-dark mb-2">Founder 2</span>
                
                <!-- Founder 2 Photo Upload -->
                <div class="mb-3">
                  <label class="form-label">Founder Photo (Upload / Preview)</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 120px;">
                      <?php if (!empty($about_leadership['owner2_photo'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($about_leadership['owner2_photo'])); ?>" class="dt-upload-preview-img" alt="Founder 2">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-user-smile-line"></i><span>Upload Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="abOwner2Photo" value="<?php echo htmlspecialchars($about_leadership['owner2_photo'] ?? ''); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'owner2')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Upload
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                </div>

                <label class="form-label">Name *</label>
                <input type="text" class="form-control mb-2" id="abOwner2Name" value="<?php echo htmlspecialchars($about_leadership['owner2_name']); ?>">
                <label class="form-label">Role Badge *</label>
                <input type="text" class="form-control mb-2" id="abOwner2Role" value="<?php echo htmlspecialchars($about_leadership['owner2_role']); ?>">
                <label class="form-label">Bio Description *</label>
                <textarea class="form-control" id="abOwner2Bio" rows="3"><?php echo htmlspecialchars($about_leadership['owner2_bio']); ?></textarea>
              </div>
            </div>

            <!-- Founder 3 -->
            <div class="col-md-4">
              <div class="dt-direct-card">
                <span class="badge bg-danger mb-2">Founder 3</span>
                
                <!-- Founder 3 Photo Upload -->
                <div class="mb-3">
                  <label class="form-label">Founder Photo (Upload / Preview)</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 120px;">
                      <?php if (!empty($about_leadership['owner3_photo'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($about_leadership['owner3_photo'])); ?>" class="dt-upload-preview-img" alt="Founder 3">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-user-smile-line"></i><span>Upload Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="abOwner3Photo" value="<?php echo htmlspecialchars($about_leadership['owner3_photo'] ?? ''); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'owner3')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Upload
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                </div>

                <label class="form-label">Name *</label>
                <input type="text" class="form-control mb-2" id="abOwner3Name" value="<?php echo htmlspecialchars($about_leadership['owner3_name']); ?>">
                <label class="form-label">Role Badge *</label>
                <input type="text" class="form-control mb-2" id="abOwner3Role" value="<?php echo htmlspecialchars($about_leadership['owner3_role']); ?>">
                <label class="form-label">Bio Description *</label>
                <textarea class="form-control" id="abOwner3Bio" rows="3"><?php echo htmlspecialchars($about_leadership['owner3_bio']); ?></textarea>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutOwners()">
              <i class="ri-save-line"></i> Save Brand Owners
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 8: OUR SOCIAL COMMITMENT (Direct 3-Card Grid + Images)
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-community">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-hand-heart-line"></i> Section 8: Social Commitment</span>
              <h3 class="dt-admin-card-title mt-2">Our Social Commitment (3 Brand Promise Cards &amp; Images)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutCommunity()">
              <i class="ri-save-line"></i> Save Social Commitment
            </button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Badge *</label>
              <input type="text" class="form-control" id="abCommEyebrow" value="<?php echo htmlspecialchars($about_community['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline Part 1 &amp; 2 (Red Highlight) *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="abCommTitle1" value="<?php echo htmlspecialchars($about_community['title_1']); ?>">
                <input type="text" class="form-control" id="abCommTitle2" value="<?php echo htmlspecialchars($about_community['title_2']); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Subtitle *</label>
              <input type="text" class="form-control" id="abCommTagline" value="<?php echo htmlspecialchars($about_community['tagline']); ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Supporting Description *</label>
              <textarea class="form-control" id="abCommDesc" rows="2"><?php echo htmlspecialchars($about_community['desc'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="row g-3">
            <?php
              $comm_cms_cards = [
                ['n' => 1, 'badge' => 'Card 01', 'badge_cls' => 'bg-danger', 'img_key' => 'c1_img', 'img_def' => 'uploads/cms/comm-family-trust.jpg', 'icon_key' => 'c1_icon', 'icon_def' => 'ti ti-heart-handshake', 'title_key' => 'c1_title', 'hindi_key' => 'c1_hindi', 'desc_key' => 'c1_desc'],
                ['n' => 2, 'badge' => 'Card 02', 'badge_cls' => 'bg-warning text-dark', 'img_key' => 'c2_img', 'img_def' => 'uploads/cms/comm-growing-together.jpg', 'icon_key' => 'c2_icon', 'icon_def' => 'ti ti-users-group', 'title_key' => 'c2_title', 'hindi_key' => 'c2_hindi', 'desc_key' => 'c2_desc'],
                ['n' => 3, 'badge' => 'Card 03', 'badge_cls' => 'bg-danger', 'img_key' => 'c3_img', 'img_def' => 'uploads/cms/comm-mindful-practices.jpg', 'icon_key' => 'c3_icon', 'icon_def' => 'ti ti-leaf', 'title_key' => 'c3_title', 'hindi_key' => 'c3_hindi', 'desc_key' => 'c3_desc'],
              ];
              foreach ($comm_cms_cards as $cc):
                $n = $cc['n'];
                $cImg = trim((string)($about_community[$cc['img_key']] ?? $cc['img_def']));
            ?>
            <div class="col-md-4">
              <div class="dt-direct-card">
                <span class="badge <?php echo $cc['badge_cls']; ?> mb-2"><?php echo $cc['badge']; ?></span>
                <label class="form-label small fw-bold d-block">Card Image (Upload / Preview)</label>
                <div class="dt-upload-box mb-2" onclick="triggerFileInput(this)">
                  <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                  <div class="dt-upload-preview-wrap" style="height: 120px;">
                    <?php if ($cImg !== ''): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($cImg)); ?>" class="dt-upload-preview-img" alt="Card <?php echo $n; ?>">
                    <?php else: ?>
                      <div class="dt-upload-placeholder"><i class="ri-upload-cloud-2-line"></i><span>Upload Image</span></div>
                    <?php endif; ?>
                  </div>
                  <input type="hidden" id="abCommC<?php echo $n; ?>Img" value="<?php echo htmlspecialchars($cImg); ?>">
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'ab_comm_<?php echo $n; ?>')">
                  <div class="dt-upload-actions" onclick="event.stopPropagation();">
                    <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                      <i class="ri-image-add-line"></i> Choose Image
                    </button>
                    <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                      <i class="ri-close-line"></i> Remove
                    </button>
                  </div>
                </div>
                <label class="form-label">Icon Class *</label>
                <input type="text" class="form-control mb-2" id="abCommC<?php echo $n; ?>Icon" value="<?php echo htmlspecialchars($about_community[$cc['icon_key']] ?? $cc['icon_def']); ?>" placeholder="ti ti-heart-handshake">
                <label class="form-label">Title &amp; Hindi Subtitle</label>
                <input type="text" class="form-control mb-1" id="abCommC<?php echo $n; ?>Title" value="<?php echo htmlspecialchars($about_community[$cc['title_key']]); ?>">
                <input type="text" class="form-control mb-2" id="abCommC<?php echo $n; ?>Hindi" value="<?php echo htmlspecialchars($about_community[$cc['hindi_key']]); ?>">
                <label class="form-label">Description</label>
                <textarea class="form-control" id="abCommC<?php echo $n; ?>Desc" rows="3"><?php echo htmlspecialchars($about_community[$cc['desc_key']]); ?></textarea>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAboutCommunity()">
              <i class="ri-save-line"></i> Save Social Commitment
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 10: GLOBAL UNIVERSAL CTA BANNER
           ==================================================================== -->
      <div class="dt-cms-pane" id="ab-cta">
        <?php include __DIR__ . '/includes/global-cta-editor.php'; ?>
      </div>

    </main>

  <!-- Floating Toast Feedback -->
  <div class="dt-cms-toast" id="cmsToast">
    <i class="ri-checkbox-circle-fill" style="color: #22C55E; font-size: 1.3rem;"></i>
    <div>
      <strong id="toastTitle">Changes Saved!</strong>
      <div style="font-size: 0.75rem; color: #BDB7AB;" id="toastDesc">MySQL Database updated successfully.</div>
    </div>
  </div>

  <!-- JavaScript Modules (Pure Vanilla / No Modals Needed) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Toast Feedback Helper
    function showToast(title, desc) {
      const el = document.getElementById('cmsToast');
      document.getElementById('toastTitle').textContent = title;
      document.getElementById('toastDesc').textContent = desc || 'Saved to MySQL database.';
      el.style.display = 'flex';
      setTimeout(() => { el.style.display = 'none'; }, 3000);
    }

    // Generic Setting Saver API Helper
    async function saveCmsSetting(key, value, description, silent = false) {
      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: key,
            value: value,
            description: description || 'About Us CMS Section'
          })
        });
        const data = await res.json();
        if (data.success) {
          if (!silent) showToast('Saved Successfully!', `Updated ${key} in database.`);
          return true;
        } else {
          if (!silent) alert('Error: ' + data.message);
          return false;
        }
      } catch (err) {
        if (!silent) alert('Network communication error with server.');
        return false;
      }
    }

    // ==========================================================================
    // INTERACTIVE IMAGE UPLOAD & STORAGE MANAGER (NO RAW URL FIELDS)
    // ==========================================================================
    function triggerFileInput(box) {
      const input = box.querySelector('.dt-file-input');
      if (input) input.click();
    }

    async function handleImageUpload(inputEl, prefix = 'ab_img') {
      const file = inputEl.files[0];
      if (!file) return;

      const uploadBox = inputEl.closest('.dt-upload-box');
      const hiddenInput = uploadBox.querySelector('input[type="hidden"]');
      const previewWrap = uploadBox.querySelector('.dt-upload-preview-wrap');
      const spinner = uploadBox.querySelector('.dt-upload-spinner');
      const oldImgPath = hiddenInput ? hiddenInput.value : '';

      if (spinner) spinner.style.display = 'flex';

      const formData = new FormData();
      formData.append('image', file);
      formData.append('prefix', prefix);
      if (oldImgPath) formData.append('old_image', oldImgPath);

      try {
        const res = await fetch('api/upload.php', {
          method: 'POST',
          body: formData
        });
        const data = await res.json();
        if (data.success) {
          if (hiddenInput) hiddenInput.value = data.url;
          const previewSrc = (data.url.startsWith('http') || data.url.startsWith('../') || data.url.startsWith('data:')) ? data.url : ('../' + data.url.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="Preview">`;
          showToast('Image Uploaded!', 'New image saved & preview updated.');

          if (prefix === 'ab_hero') {
            await saveAboutHero(true);
          } else if (prefix === 'ab_origin') {
            await saveAboutOrigin(true);
          } else if (prefix === 'ab_time') {
            await saveAboutTimeline(true);
          } else if (prefix === 'ab_farmers') {
            await saveAboutFarmers(true);
          } else if (prefix.startsWith('ab_comm_')) {
            await saveAboutCommunity(true);
          } else if (prefix.startsWith('owner')) {
            await saveAboutOwners(true);
          }
        } else {
          alert('Upload failed: ' + (data.message || 'Unknown error'));
        }
      } catch (err) {
        alert('Network error while uploading image.');
      } finally {
        if (spinner) spinner.style.display = 'none';
        inputEl.value = '';
      }
    }

    async function clearUploadedImage(btn) {
      const uploadBox = btn.closest('.dt-upload-box');
      const hiddenInput = uploadBox.querySelector('input[type="hidden"]');
      const previewWrap = uploadBox.querySelector('.dt-upload-preview-wrap');
      const currentPath = hiddenInput ? hiddenInput.value : '';

      if (currentPath && currentPath.includes('uploads/')) {
        try {
          await fetch('api/upload.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete_image', file_path: currentPath })
          });
        } catch (e) {
          console.error(e);
        }
      }

      if (hiddenInput) hiddenInput.value = '';
      previewWrap.innerHTML = `
        <div class="dt-upload-placeholder">
          <i class="ri-upload-cloud-2-line"></i>
          <span>Click or Drag & Drop Image Here</span>
        </div>
      `;
      showToast('Image Cleared', 'Image reference removed.');
    }

    // Section Tab Switching (Preserves DOM State)
    document.querySelectorAll('.dt-cms-tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-target');
        document.querySelectorAll('.dt-cms-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.dt-cms-pane').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const targetPane = document.getElementById(targetId);
        if (targetPane) targetPane.classList.add('active');
      });
    });

    // Check URL parameter for tab anchor
    const urlParams = new URLSearchParams(window.location.search);
    const secParam = urlParams.get('sec');
    if (secParam) {
      const matchBtn = document.querySelector(`.dt-cms-tab-btn[data-target="${secParam}"]`);
      if (matchBtn) matchBtn.click();
    }

    // ==========================================================================
    // 1. HERO SAVE
    // ==========================================================================
    async function saveAboutHero(silent = false) {
      const data = {
        eyebrow: document.getElementById('abHeroEyebrow').value,
        tagline: document.getElementById('abHeroTagline').value,
        title_1: document.getElementById('abHeroTitle1').value,
        title_2: document.getElementById('abHeroTitle2').value,
        desc: document.getElementById('abHeroDesc').value,
        btn_text: document.getElementById('abHeroBtnText').value,
        btn_url: document.getElementById('abHeroBtnUrl').value,
        bg: document.getElementById('abHeroBg').value
      };
      await saveCmsSetting('about_sec_hero', data, 'About Us Hero Section', silent);
    }

    // ==========================================================================
    // 2. ORIGIN / ROOTS SAVE
    // ==========================================================================
    async function saveAboutOrigin(silent = false) {
      const data = {
        eyebrow: document.getElementById('abOriginEyebrow').value,
        tagline: document.getElementById('abOriginTagline').value,
        title_1: document.getElementById('abOriginTitle1').value,
        title_2: document.getElementById('abOriginTitle2').value,
        p1: document.getElementById('abOriginP1').value,
        p2: document.getElementById('abOriginP2').value,
        img_tag: document.getElementById('abOriginImgTag').value,
        img_sub: document.getElementById('abOriginImgSub').value,
        img_url: document.getElementById('abOriginImgUrl').value
      };
      await saveCmsSetting('about_sec_origin', data, 'About Us Genesis Story', silent);
    }

    // ==========================================================================
    // 3. MANIFESTO SAVE
    // ==========================================================================
    async function saveAboutManifesto() {
      const data = {
        eyebrow: document.getElementById('abManiEyebrow').value,
        title_1: document.getElementById('abManiTitle1').value,
        title_2: document.getElementById('abManiTitle2').value,
        tagline: document.getElementById('abManiTagline').value,
        mission_title: document.getElementById('abMissionTitle').value,
        mission_hindi: document.getElementById('abMissionHindi').value,
        mission_desc: document.getElementById('abMissionDesc').value,
        mission_p1: document.getElementById('abMissionP1').value,
        mission_p2: document.getElementById('abMissionP2').value,
        mission_p3: document.getElementById('abMissionP3').value,
        vision_title: document.getElementById('abVisionTitle').value,
        vision_hindi: document.getElementById('abVisionHindi').value,
        vision_desc: document.getElementById('abVisionDesc').value,
        vision_p1: document.getElementById('abVisionP1').value,
        vision_p2: document.getElementById('abVisionP2').value,
        vision_p3: document.getElementById('abVisionP3').value
      };
      await saveCmsSetting('about_sec_manifesto', data, 'Mission & Vision Manifesto');
    }

    // ==========================================================================
    // 4. TIMELINE SAVE & DYNAMIC CARDS
    // ==========================================================================
    function addDirectMilestone() {
      const container = document.getElementById('directMilestonesContainer');
      const count = container.querySelectorAll('.direct-milestone-item').length + 1;
      const col = document.createElement('div');
      col.className = 'col-md-6 direct-milestone-item';
      col.innerHTML = `
        <div class="dt-direct-card">
          <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
            <span class="badge bg-danger"><i class="ti ti-flag me-1"></i> Milestone #<span class="m-num">${count}</span></span>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectMilestone(this)">
              <i class="ri-delete-bin-line"></i> Delete
            </button>
          </div>
          <div class="row g-2">
            <div class="col-md-4">
              <label class="form-label">Year Badge *</label>
              <input type="text" class="form-control m-year" value="2025" required>
            </div>
            <div class="col-md-8">
              <label class="form-label">Location / Focus Tag *</label>
              <input type="text" class="form-control m-location" value="New Facility" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Headline Title *</label>
              <input type="text" class="form-control m-title" value="Automated Cleaning Facility" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Hindi Tagline *</label>
              <input type="text" class="form-control m-hindi" value="विस्तार एवं तकनीक" required>
            </div>
            <div class="col-12">
              <label class="form-label">Milestone Description *</label>
              <textarea class="form-control m-desc" rows="2" required>Integrated high capacity automated grain destoning and hygienic packing unit...</textarea>
            </div>
          </div>
        </div>
      `;
      container.appendChild(col);
      showToast('Milestone Added', 'New milestone card created.');
    }

    async function removeDirectMilestone(btn) {
      const card = btn.closest('.direct-milestone-item');
      card.remove();
      document.querySelectorAll('.direct-milestone-item').forEach((c, idx) => {
        c.querySelector('.m-num').textContent = idx + 1;
      });
      await saveAboutTimeline(true);
      showToast('Milestone Removed', 'Timeline milestone deleted & database updated.');
    }

    async function saveAboutTimeline(silent = false) {
      const milestones = [];
      document.querySelectorAll('.direct-milestone-item').forEach(card => {
        milestones.push({
          year: card.querySelector('.m-year').value,
          location: card.querySelector('.m-location').value,
          icon: 'ti ti-flag',
          title: card.querySelector('.m-title').value,
          hindi: card.querySelector('.m-hindi').value,
          desc: card.querySelector('.m-desc').value
        });
      });

      const data = {
        eyebrow: document.getElementById('abTimeEyebrow').value,
        title_1: document.getElementById('abTimeTitle1').value,
        title_2: document.getElementById('abTimeTitle2').value,
        tagline: document.getElementById('abTimeTagline').value,
        img_url: document.getElementById('abTimeImgUrl').value,
        img_tag: 'Foundry Nagar / Transport Nagar, Agra Milling Unit',
        milestones: milestones
      };
      await saveCmsSetting('about_sec_timeline', data, 'Historic Growth Timeline', silent);
    }

    // ==========================================================================
    // 5. 4 CORNERSTONES SAVE
    // ==========================================================================
    async function saveAboutPillars() {
      const data = {
        eyebrow: document.getElementById('abPilEyebrow').value,
        title_1: document.getElementById('abPilTitle1').value,
        title_2: document.getElementById('abPilTitle2').value,
        tagline: document.getElementById('abPilTagline').value,
        desc: document.getElementById('abPilDesc').value,
        c1_title: document.getElementById('abPilC1Title').value,
        c1_hindi: document.getElementById('abPilC1Hindi').value,
        c1_icon: document.getElementById('abPilC1Icon').value,
        c1_desc: document.getElementById('abPilC1Desc').value,
        c2_title: document.getElementById('abPilC2Title').value,
        c2_hindi: document.getElementById('abPilC2Hindi').value,
        c2_icon: document.getElementById('abPilC2Icon').value,
        c2_desc: document.getElementById('abPilC2Desc').value,
        c3_title: document.getElementById('abPilC3Title').value,
        c3_hindi: document.getElementById('abPilC3Hindi').value,
        c3_icon: document.getElementById('abPilC3Icon').value,
        c3_desc: document.getElementById('abPilC3Desc').value,
        c4_title: document.getElementById('abPilC4Title').value,
        c4_hindi: document.getElementById('abPilC4Hindi').value,
        c4_icon: document.getElementById('abPilC4Icon').value,
        c4_desc: document.getElementById('abPilC4Desc').value
      };
      await saveCmsSetting('about_sec_pillars', data, 'Four Pillars of Our Brand');
    }

    // ==========================================================================
    // 6. FARMERS SOURCING SAVE
    // ==========================================================================
    async function saveAboutFarmers(silent = false) {
      const data = {
        eyebrow: document.getElementById('abFarmEyebrow').value,
        title_1: document.getElementById('abFarmTitle1').value,
        title_2: document.getElementById('abFarmTitle2').value,
        tagline: document.getElementById('abFarmTagline').value,
        p1: document.getElementById('abFarmP1').value,
        p2: document.getElementById('abFarmP2').value,
        section_img: document.getElementById('abFarmSectionImg').value,
        guarantee_badge: document.getElementById('abFarmGuarBadge').value,
        guarantee_title: document.getElementById('abFarmGuarTitle').value,
        guarantee_sub: document.getElementById('abFarmGuarSub').value,
        guarantee_icon: document.getElementById('abFarmGuarIcon').value,
        card1_badge: document.getElementById('abFarmC1Badge').value,
        card1_icon: document.getElementById('abFarmC1Icon').value,
        card1_title: document.getElementById('abFarmC1Title').value,
        card1_desc: document.getElementById('abFarmC1Desc').value,
        card2_badge: document.getElementById('abFarmC2Badge').value,
        card2_icon: document.getElementById('abFarmC2Icon').value,
        card2_title: document.getElementById('abFarmC2Title').value,
        card2_desc: document.getElementById('abFarmC2Desc').value,
        card3_badge: document.getElementById('abFarmC3Badge').value,
        card3_icon: document.getElementById('abFarmC3Icon').value,
        card3_title: document.getElementById('abFarmC3Title').value,
        card3_desc: document.getElementById('abFarmC3Desc').value
      };
      await saveCmsSetting('about_sec_farmers', data, 'Responsible Sourcing Section', silent);
    }

    // ==========================================================================
    // 7. BRAND OWNERS SAVE
    // ==========================================================================
    async function saveAboutOwners(silent = false) {
      const data = {
        eyebrow: document.getElementById('abOwnerEyebrow').value,
        title_1: document.getElementById('abOwnerTitle').value,
        title_2: '',
        tagline: document.getElementById('abOwnerTagline').value,
        owner1_name: document.getElementById('abOwner1Name').value,
        owner1_role: document.getElementById('abOwner1Role').value,
        owner1_bio: document.getElementById('abOwner1Bio').value,
        owner1_photo: document.getElementById('abOwner1Photo').value,
        owner2_name: document.getElementById('abOwner2Name').value,
        owner2_role: document.getElementById('abOwner2Role').value,
        owner2_bio: document.getElementById('abOwner2Bio').value,
        owner2_photo: document.getElementById('abOwner2Photo').value,
        owner3_name: document.getElementById('abOwner3Name').value,
        owner3_role: document.getElementById('abOwner3Role').value,
        owner3_bio: document.getElementById('abOwner3Bio').value,
        owner3_photo: document.getElementById('abOwner3Photo').value
      };
      await saveCmsSetting('home_sec_owners', data, 'Brand Owners & Leadership', silent);
    }

    // ==========================================================================
    // 8. SOCIAL COMMITMENT SAVE
    // ==========================================================================
    async function saveAboutCommunity(silent = false) {
      const data = {
        eyebrow: document.getElementById('abCommEyebrow').value,
        title_1: document.getElementById('abCommTitle1').value,
        title_2: document.getElementById('abCommTitle2').value,
        tagline: document.getElementById('abCommTagline').value,
        desc: document.getElementById('abCommDesc').value,
        c1_img: document.getElementById('abCommC1Img').value,
        c1_icon: document.getElementById('abCommC1Icon').value,
        c1_title: document.getElementById('abCommC1Title').value,
        c1_hindi: document.getElementById('abCommC1Hindi').value,
        c1_desc: document.getElementById('abCommC1Desc').value,
        c2_img: document.getElementById('abCommC2Img').value,
        c2_icon: document.getElementById('abCommC2Icon').value,
        c2_title: document.getElementById('abCommC2Title').value,
        c2_hindi: document.getElementById('abCommC2Hindi').value,
        c2_desc: document.getElementById('abCommC2Desc').value,
        c3_img: document.getElementById('abCommC3Img').value,
        c3_icon: document.getElementById('abCommC3Icon').value,
        c3_title: document.getElementById('abCommC3Title').value,
        c3_hindi: document.getElementById('abCommC3Hindi').value,
        c3_desc: document.getElementById('abCommC3Desc').value
      };
      await saveCmsSetting('about_sec_community', data, 'Our Social Commitment Section', silent);
    }

    // Global CTA saver provided by admin/includes/global-cta-editor.php
  </script>

<?php
include 'includes/footer.php';
?>
