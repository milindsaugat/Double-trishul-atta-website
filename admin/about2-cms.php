<?php
/**
 * 🔱 Double Trishul Foods — About Page 2 CMS Editor (Red & White Edition)
 * Manages site_settings key: about2_config (synced 1:1 with about-us.php)
 */
$admin_title = "About Page 2 CMS — Double Trishul Foods";
require_once __DIR__ . '/../includes/db.php';

$a2_defaults = [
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
        ['icon' => 'award',       'val' => '45+ Yrs', 'label' => 'Agra Heritage'],
        ['icon' => 'package',     'val' => '24',      'label' => 'Food Products'],
        ['icon' => 'layout-grid', 'val' => '8',       'label' => 'Kitchen Categories'],
        ['icon' => 'factory',     'val' => '2 Units', 'label' => 'Rambagh & Kuberpur'],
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
            ['year' => '2008',  'location' => 'Foundry Nagar, Agra',     'icon' => 'flag',        'title' => 'Founding Milling Operations',     'desc' => 'Started our dedicated milling facility in Agra focused on delivering dependable everyday flour directly to retail consumers and families.'],
            ['year' => '2012',  'location' => 'Dedicated Besan Unit',    'icon' => 'wheat',       'title' => 'Pure Chana Besan Expansion',      'desc' => 'Added micro-sieving capabilities for Chana Besan, steadily becoming a regular choice for Agra kitchens and traditional sweet makers.'],
            ['year' => '2016',  'location' => 'Agra Retail Network',     'icon' => 'home',        'title' => 'Wider Household Presence',        'desc' => 'Built consistent distribution across Agra neighbourhoods through dependable batch quality, clean packaging and timely replenishment.'],
            ['year' => '2020',  'location' => 'Modern Cleaning Systems', 'icon' => 'scan-search', 'title' => 'Optical Cleaning Upgrade',        'desc' => 'Introduced multi-stage cleaning and optical sorting to strengthen grain cleanliness and consistency across our flours, pulses and staples.'],
            ['year' => '2024+', 'location' => 'Diversified FMCG Range',  'icon' => 'trending-up', 'title' => 'Two Ranges & Regional Growth',    'desc' => 'Expanded into 8 kitchen categories under Double Trishul and Double Trishul Premium, serving homes, retailers and distributors across UP.'],
        ],
    ],
    'pillars' => [
        'eyebrow' => 'The Double Trishul Promise', 'title_1' => 'Four Pillars of', 'title_2' => 'Our Brand.', 'desc' => 'The values that define every product we bring to your kitchen.',
        'c1_icon' => 'leaf',            'c1_title' => 'Quality Ingredients', 'c1_desc' => 'We believe every good food product begins with carefully chosen raw ingredients and close attention to quality.',
        'c2_icon' => 'shield-check',    'c2_title' => 'Careful Processing',  'c2_desc' => 'Thoughtful processing and attention to detail help us maintain consistency across our complete product range.',
        'c3_icon' => 'utensils',        'c3_title' => 'Everyday Variety',    'c3_desc' => 'From daily flours and besan to pulses, poha, soya and pasta, we serve diverse Indian cooking needs.',
        'c4_icon' => 'heart-handshake', 'c4_title' => 'Trust & Commitment',  'c4_desc' => 'Our commitment is to deliver dependable food essentials with care, responsibility and consistency.',
    ],
    'quality' => [
        'eyebrow' => 'Food Quality & Sourcing', 'title_1' => 'Good Food Starts', 'title_2' => 'With Good Grains.',
        'desc'    => 'We pick clean grains, pulses and everyday raw materials carefully so every pack — from atta and besan to poha and pasta — stays fresh and reliable.',
        'img'     => 'uploads/cms/a2-quality-sourcing.jpg',
        'card1_badge' => 'Ingredient Check',   'card1_icon' => 'leaf',            'card1_title' => 'Clean Raw Materials',         'card1_desc' => 'We check wheat, chana dal, pulses and grains carefully before milling or packing.',
        'card2_badge' => 'Sourcing Standards', 'card2_icon' => 'clipboard-check', 'card2_title' => 'Trusted Supply Partners',     'card2_desc' => 'We work with steady suppliers to keep ingredient quality consistent in every batch.',
        'card3_badge' => 'Steady Stock',       'card3_icon' => 'package',         'card3_title' => 'Regular Availability',        'card3_desc' => 'Our buying and packing schedule helps keep shops and homes stocked all year.',
        'guarantee_badge' => 'Our Promise',    'guarantee_icon' => 'shield-check', 'guarantee_title' => 'Consistent Everyday Quality', 'guarantee_sub' => 'Same clean finish and dependable taste across both Double Trishul ranges.',
    ],
    'brands' => [
        'eyebrow' => 'Our Brands', 'title_1' => 'Two Ranges Under', 'title_2' => 'One Trusted Name.',
        'desc'    => 'Explore our everyday household packs alongside our expanded Double Trishul Premium range.',
        'normal_name'  => 'Double Trishul',         'normal_sub'  => 'Everyday Range · Chakki Atta, Special Tandoori Atta, Maida varieties, Sooji & Bran Dalia.', 'normal_url'  => 'products?range=normal#catalog',
        'premium_name' => 'Double Trishul Premium', 'premium_sub' => 'Premium Range · Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta.',       'premium_url' => 'products?range=premium#catalog',
    ],
    'leadership' => [
        'eyebrow' => 'Leadership', 'title_1' => 'Behind the Brand:', 'title_2' => 'Our Founders.',
        'desc'    => 'Dedicated leadership uniting traditional Indian food values with steady modern standards in Agra.',
        'owner1_name' => 'Satish Chand Garg', 'owner1_role' => 'Brand Owner · 45 Years Experience', 'owner1_bio' => 'Leading Double Trishul Foods in Agra with 45 years of experience in grain procurement, milling and brand growth.', 'owner1_photo' => 'uploads/cms/owner-satish-chand-garg.jpg',
        'owner2_name' => 'Piyush Garg',       'owner2_role' => 'Brand Owner · 16 Years Experience', 'owner2_bio' => "Bringing 16 years of experience in operations, product quality and supply across Double Trishul's food ranges.", 'owner2_photo' => 'uploads/cms/owner-piyush-garg.jpg',
        'owner3_name' => 'Ashish Garg',       'owner3_role' => 'Brand Owner · 14 Years Experience', 'owner3_bio' => 'Contributing 14 years of experience in retail partnerships, distribution and business expansion.', 'owner3_photo' => 'uploads/cms/owner-ashish-garg.jpg',
    ],
    'community' => [
        'eyebrow' => 'Social Initiatives', 'title_1' => 'More Than Food,', 'title_2' => 'A Promise of Trust.',
        'desc'    => 'From everyday kitchen essentials to products shared across generations, we believe in building lasting relationships through quality, care and responsibility.',
        'c1_img'  => 'uploads/cms/a2-social-family.jpg',   'c1_icon' => 'heart-handshake', 'c1_title' => 'Built on Family Trust', 'c1_desc' => 'We strive to bring dependable food essentials to everyday kitchens, creating trust through consistency and care.',
        'c2_img'  => 'uploads/cms/a2-social-partners.jpg', 'c2_icon' => 'users',           'c2_title' => 'Growing Together',      'c2_desc' => 'We value the relationships we build with our customers, distributors, suppliers and business partners.',
        'c3_img'  => 'uploads/cms/a2-social-qc-lab.jpg',   'c3_icon' => 'sprout',          'c3_title' => 'Mindful Practices',     'c3_desc' => 'We believe in thoughtful production practices, responsible resource use and continuous improvement.',
    ],
    'cta' => [
        'title' => 'Looking for retail, bulk or distributor supply?',
        'sub'   => 'Call our Agra office directly or send an enquiry for Double Trishul and Double Trishul Premium pack rates.',
    ],
];

$cfg = $a2_defaults;
if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'about2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero','overview','purpose','timeline','pillars','quality','brands','leadership','community','cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) $cfg[$k] = array_replace_recursive($cfg[$k], $dec[$k]);
            }
            if (!empty($dec['snapshot']) && is_array($dec['snapshot'])) $cfg['snapshot'] = array_values($dec['snapshot']);
            if (!empty($dec['timeline']['milestones']) && is_array($dec['timeline']['milestones'])) $cfg['timeline']['milestones'] = array_values($dec['timeline']['milestones']);
        }
    }
}

if (!function_exists('a2_admin_img_src')) {
    function a2_admin_img_src(string $p): string {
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
        <h1 class="dt-admin-page-title">About Us CMS</h1>
        <p class="text-muted small mb-0">Manage all 10 sections of <code>about-us.php</code> — Hero, Snapshot, Overview, Mission &amp; Vision, Milestones, Pillars, Quality, Two Brands, Leadership &amp; Social Commitment.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="../about-us" target="_blank" class="dt-action-btn"><i class="ri-external-link-line"></i> View Live About</a>
        <button type="button" class="dt-action-btn" style="background:var(--dt-red); color:#fff; border-color:var(--dt-red);" onclick="saveAbout2Config()">
          <i class="ri-save-line"></i> Save All Changes
        </button>
      </div>
    </header>

    <nav class="dt-cms-section-nav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="a2p-hero">1. Hero &amp; Snapshot</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="a2p-overview">2. Overview &amp; Purpose</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="a2p-milestones">3. Milestones</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="a2p-pillars">4. Four Pillars</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="a2p-quality">5. Quality &amp; Brands</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="a2p-leaders">6. Leadership</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="a2p-social">7. Social &amp; CTA</a>
    </nav>

    <main class="dt-admin-content">
      <!-- 1. HERO & SNAPSHOT -->
      <div class="dt-cms-pane active" id="a2p-hero">
        <div class="dt-admin-card p-4 mb-4">
          <h3 class="dt-admin-card-title mb-3">Hero Banner</h3>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="a2HeroEye" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Headline Line 1</label><input id="a2HeroT1" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Headline Line 2 (Red)</label><input id="a2HeroT2" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_2']); ?>"></div>
            <div class="col-12"><label class="form-label fw-bold">Description</label><textarea id="a2HeroDesc" class="form-control" rows="2"><?php echo htmlspecialchars($cfg['hero']['desc']); ?></textarea></div>
            <div class="col-md-3"><label class="form-label">CTA 1 Label</label><input id="a2HeroC1T" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['cta_1_txt']); ?>"></div>
            <div class="col-md-3"><label class="form-label">CTA 1 Link</label><input id="a2HeroC1U" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['cta_1_url']); ?>"></div>
            <div class="col-md-3"><label class="form-label">CTA 2 Label</label><input id="a2HeroC2T" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['cta_2_txt']); ?>"></div>
            <div class="col-md-3"><label class="form-label">CTA 2 Link</label><input id="a2HeroC2U" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['cta_2_url']); ?>"></div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Hero Image</label>
              <div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();">
                <div class="dt-upload-preview-wrap"><?php if (!empty($cfg['hero']['img'])): ?><img src="<?php echo htmlspecialchars(a2_admin_img_src($cfg['hero']['img'])); ?>" alt="Hero"><?php endif; ?></div>
                <input type="hidden" id="a2HeroImg" value="<?php echo htmlspecialchars($cfg['hero']['img']); ?>">
                <input type="file" accept="image/*" style="display:none;" onchange="a2Upload(this, 'a2_hero')">
              </div>
            </div>
          </div>
        </div>

        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Snapshot Band (4 Metrics)</h3>
          <div class="row g-3">
            <?php foreach ($cfg['snapshot'] as $si => $st): ?>
            <div class="col-md-3 a2-snap-item">
              <div class="p-3 border rounded-3 bg-light">
                <label class="form-label small fw-bold">Icon (Lucide)</label><input class="form-control form-control-sm mb-2 a2-sn-icon" value="<?php echo htmlspecialchars($st['icon']); ?>">
                <label class="form-label small fw-bold">Value</label><input class="form-control form-control-sm mb-2 a2-sn-val" value="<?php echo htmlspecialchars($st['val']); ?>">
                <label class="form-label small fw-bold">Label</label><input class="form-control form-control-sm a2-sn-lbl" value="<?php echo htmlspecialchars($st['label']); ?>">
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 2. OVERVIEW & PURPOSE -->
      <div class="dt-cms-pane" id="a2p-overview">
        <div class="dt-admin-card p-4 mb-4">
          <h3 class="dt-admin-card-title mb-3">Company Overview</h3>
          <div class="row g-3">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="a2OvEye" class="form-control" value="<?php echo htmlspecialchars($cfg['overview']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title 1</label><input id="a2OvT1" class="form-control" value="<?php echo htmlspecialchars($cfg['overview']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title 2 (Red)</label><input id="a2OvT2" class="form-control" value="<?php echo htmlspecialchars($cfg['overview']['title_2']); ?>"></div>
            <div class="col-md-6"><label class="form-label fw-bold">Paragraph 1</label><textarea id="a2OvP1" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['overview']['p1']); ?></textarea></div>
            <div class="col-md-6"><label class="form-label fw-bold">Paragraph 2</label><textarea id="a2OvP2" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['overview']['p2']); ?></textarea></div>
            <div class="col-md-6">
              <label class="form-label fw-bold">Overview Photo (No badge overlay on image)</label>
              <div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();">
                <div class="dt-upload-preview-wrap"><?php if (!empty($cfg['overview']['img'])): ?><img src="<?php echo htmlspecialchars(a2_admin_img_src($cfg['overview']['img'])); ?>" alt="Overview"><?php endif; ?></div>
                <input type="hidden" id="a2OvImg" value="<?php echo htmlspecialchars($cfg['overview']['img']); ?>">
                <input type="file" accept="image/*" style="display:none;" onchange="a2Upload(this, 'a2_overview')">
              </div>
              <small class="text-muted d-block mt-1">Displays clean modern brand photography with zero overlay badge text.</small>
            </div>
          </div>
        </div>

        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Brand Purpose — Mission &amp; Vision</h3>
          <div class="row g-3">
            <div class="col-md-3"><label class="form-label fw-bold">Eyebrow</label><input id="a2PuEye" class="form-control" value="<?php echo htmlspecialchars($cfg['purpose']['eyebrow']); ?>"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Title 1</label><input id="a2PuT1" class="form-control" value="<?php echo htmlspecialchars($cfg['purpose']['title_1']); ?>"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Title 2 (Red)</label><input id="a2PuT2" class="form-control" value="<?php echo htmlspecialchars($cfg['purpose']['title_2']); ?>"></div>
            <div class="col-md-3"><label class="form-label">Lead Copy</label><input id="a2PuDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['purpose']['desc']); ?>"></div>
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <label class="form-label fw-bold">Mission Title</label><input id="a2MisT" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['purpose']['mission_title']); ?>">
                <label class="form-label fw-bold">Mission Description</label><textarea id="a2MisD" class="form-control mb-2" rows="2"><?php echo htmlspecialchars($cfg['purpose']['mission_desc']); ?></textarea>
                <input id="a2MisP1" class="form-control form-control-sm mb-1" value="<?php echo htmlspecialchars($cfg['purpose']['mission_p1']); ?>">
                <input id="a2MisP2" class="form-control form-control-sm mb-1" value="<?php echo htmlspecialchars($cfg['purpose']['mission_p2']); ?>">
                <input id="a2MisP3" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['purpose']['mission_p3']); ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <label class="form-label fw-bold">Vision Title</label><input id="a2VisT" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['purpose']['vision_title']); ?>">
                <label class="form-label fw-bold">Vision Description</label><textarea id="a2VisD" class="form-control mb-2" rows="2"><?php echo htmlspecialchars($cfg['purpose']['vision_desc']); ?></textarea>
                <input id="a2VisP1" class="form-control form-control-sm mb-1" value="<?php echo htmlspecialchars($cfg['purpose']['vision_p1']); ?>">
                <input id="a2VisP2" class="form-control form-control-sm mb-1" value="<?php echo htmlspecialchars($cfg['purpose']['vision_p2']); ?>">
                <input id="a2VisP3" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['purpose']['vision_p3']); ?>">
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 3. MILESTONES -->
      <div class="dt-cms-pane" id="a2p-milestones">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Key Milestones Timeline</h3>
          <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label fw-bold">Eyebrow</label><input id="a2TlEye" class="form-control" value="<?php echo htmlspecialchars($cfg['timeline']['eyebrow']); ?>"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Title 1</label><input id="a2TlT1" class="form-control" value="<?php echo htmlspecialchars($cfg['timeline']['title_1']); ?>"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Title 2 (Red)</label><input id="a2TlT2" class="form-control" value="<?php echo htmlspecialchars($cfg['timeline']['title_2']); ?>"></div>
            <div class="col-md-3"><label class="form-label">Lead Copy</label><input id="a2TlDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['timeline']['desc']); ?>"></div>
          </div>
          <div class="row g-3">
            <?php foreach ($cfg['timeline']['milestones'] as $mi => $m): ?>
            <div class="col-md-6 a2-ms-item">
              <div class="p-3 border rounded-3 bg-light">
                <div class="row g-2 mb-2">
                  <div class="col-3"><label class="form-label small fw-bold">Year</label><input class="form-control form-control-sm a2-ms-yr" value="<?php echo htmlspecialchars($m['year']); ?>"></div>
                  <div class="col-5"><label class="form-label small fw-bold">Location / Tag</label><input class="form-control form-control-sm a2-ms-loc" value="<?php echo htmlspecialchars($m['location']); ?>"></div>
                  <div class="col-4"><label class="form-label small fw-bold">Lucide Icon</label><input class="form-control form-control-sm a2-ms-ico" value="<?php echo htmlspecialchars($m['icon']); ?>"></div>
                </div>
                <label class="form-label small fw-bold">Milestone Title</label><input class="form-control form-control-sm mb-2 a2-ms-title" value="<?php echo htmlspecialchars($m['title']); ?>">
                <label class="form-label small fw-bold">Description</label><textarea class="form-control form-control-sm a2-ms-desc" rows="2"><?php echo htmlspecialchars($m['desc']); ?></textarea>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- 4. FOUR PILLARS -->
      <div class="dt-cms-pane" id="a2p-pillars">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Four Pillars of Our Brand</h3>
          <div class="row g-3 mb-3">
            <div class="col-md-3"><label class="form-label fw-bold">Eyebrow</label><input id="a2PlEye" class="form-control" value="<?php echo htmlspecialchars($cfg['pillars']['eyebrow']); ?>"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Title 1</label><input id="a2PlT1" class="form-control" value="<?php echo htmlspecialchars($cfg['pillars']['title_1']); ?>"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Title 2 (Red)</label><input id="a2PlT2" class="form-control" value="<?php echo htmlspecialchars($cfg['pillars']['title_2']); ?>"></div>
            <div class="col-md-3"><label class="form-label">Lead Copy</label><input id="a2PlDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['pillars']['desc']); ?>"></div>
          </div>
          <div class="row g-3">
            <?php for ($p = 1; $p <= 4; $p++): ?>
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <strong class="text-danger small d-block mb-2">Pillar 0<?php echo $p; ?></strong>
                <div class="row g-2 mb-2">
                  <div class="col-5"><input id="a2Pl<?php echo $p; ?>I" class="form-control form-control-sm" placeholder="Lucide icon" value="<?php echo htmlspecialchars($cfg['pillars']["c{$p}_icon"]); ?>"></div>
                  <div class="col-7"><input id="a2Pl<?php echo $p; ?>T" class="form-control form-control-sm" placeholder="Title" value="<?php echo htmlspecialchars($cfg['pillars']["c{$p}_title"]); ?>"></div>
                </div>
                <textarea id="a2Pl<?php echo $p; ?>D" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($cfg['pillars']["c{$p}_desc"]); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <!-- 5. QUALITY & TWO BRANDS -->
      <div class="dt-cms-pane" id="a2p-quality">
        <div class="dt-admin-card p-4 mb-4">
          <h3 class="dt-admin-card-title mb-3">Food Quality &amp; Responsible Sourcing</h3>
          <div class="row g-3 mb-3">
            <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="a2QEye" class="form-control" value="<?php echo htmlspecialchars($cfg['quality']['eyebrow']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title 1</label><input id="a2QT1" class="form-control" value="<?php echo htmlspecialchars($cfg['quality']['title_1']); ?>"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Title 2 (Red)</label><input id="a2QT2" class="form-control" value="<?php echo htmlspecialchars($cfg['quality']['title_2']); ?>"></div>
            <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="a2QDesc" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['quality']['desc']); ?></textarea></div>
            <div class="col-md-5">
              <div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();">
                <div class="dt-upload-preview-wrap" style="height:90px;"><?php if (!empty($cfg['quality']['img'])): ?><img src="<?php echo htmlspecialchars(a2_admin_img_src($cfg['quality']['img'])); ?>" alt="Quality"><?php endif; ?></div>
                <input type="hidden" id="a2QImg" value="<?php echo htmlspecialchars($cfg['quality']['img']); ?>">
                <input type="file" accept="image/*" style="display:none;" onchange="a2Upload(this, 'a2_quality')">
              </div>
            </div>
            <?php foreach ([1=>'card1', 2=>'card2', 3=>'card3', 4=>'guarantee'] as $qn => $qp):
              $descKey = ($qp === 'guarantee') ? 'guarantee_sub' : "{$qp}_desc";
            ?>
            <div class="col-md-6">
              <div class="p-3 border rounded-3 bg-light">
                <strong class="small text-danger d-block mb-2">Card 0<?php echo $qn; ?></strong>
                <div class="row g-2 mb-2">
                  <div class="col-7"><input id="a2Q<?php echo $qn; ?>B" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['quality']["{$qp}_badge"]); ?>"></div>
                  <div class="col-5"><input id="a2Q<?php echo $qn; ?>I" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['quality']["{$qp}_icon"]); ?>"></div>
                </div>
                <input id="a2Q<?php echo $qn; ?>T" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['quality']["{$qp}_title"]); ?>">
                <textarea id="a2Q<?php echo $qn; ?>D" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($cfg['quality'][$descKey]); ?></textarea>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Two Brands Under One Name</h3>
          <div class="row g-3">
            <div class="col-md-3"><input id="a2BrEye" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['eyebrow']); ?>"></div>
            <div class="col-md-3"><input id="a2BrT1" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['title_1']); ?>"></div>
            <div class="col-md-3"><input id="a2BrT2" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['title_2']); ?>"></div>
            <div class="col-md-3"><input id="a2BrDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['desc']); ?>"></div>
            <div class="col-md-6"><div class="p-3 border rounded-3 bg-light"><strong class="small d-block mb-2">Double Trishul (Everyday)</strong><input id="a2BrNN" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['brands']['normal_name']); ?>"><input id="a2BrNS" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['brands']['normal_sub']); ?>"><input id="a2BrNU" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['brands']['normal_url']); ?>"></div></div>
            <div class="col-md-6"><div class="p-3 border rounded-3 bg-light"><strong class="small text-danger d-block mb-2">Double Trishul Premium</strong><input id="a2BrPN" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['brands']['premium_name']); ?>"><input id="a2BrPS" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['brands']['premium_sub']); ?>"><input id="a2BrPU" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['brands']['premium_url']); ?>"></div></div>
          </div>
        </div>
      </div>

      <!-- 6. LEADERSHIP -->
      <div class="dt-cms-pane" id="a2p-leaders">
        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Leadership / Founders</h3>
          <div class="row g-3 mb-3">
            <div class="col-md-3"><input id="a2LdEye" class="form-control" value="<?php echo htmlspecialchars($cfg['leadership']['eyebrow']); ?>"></div>
            <div class="col-md-3"><input id="a2LdT1" class="form-control" value="<?php echo htmlspecialchars($cfg['leadership']['title_1']); ?>"></div>
            <div class="col-md-3"><input id="a2LdT2" class="form-control" value="<?php echo htmlspecialchars($cfg['leadership']['title_2']); ?>"></div>
            <div class="col-md-3"><input id="a2LdDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['leadership']['desc']); ?>"></div>
          </div>
          <div class="row g-3">
            <?php for ($li = 1; $li <= 3; $li++): ?>
            <div class="col-md-4">
              <div class="p-3 border rounded-3 bg-light h-100">
                <div class="dt-upload-box mb-2" onclick="this.querySelector('input[type=file]').click();">
                  <div class="dt-upload-preview-wrap" style="height:100px;"><?php if (!empty($cfg['leadership']["owner{$li}_photo"])): ?><img src="<?php echo htmlspecialchars(a2_admin_img_src($cfg['leadership']["owner{$li}_photo"])); ?>" alt="Founder <?php echo $li; ?>"><?php else: ?><span class="text-muted small">Upload Portrait (Optional)</span><?php endif; ?></div>
                  <input type="hidden" id="a2Ld<?php echo $li; ?>P" value="<?php echo htmlspecialchars($cfg['leadership']["owner{$li}_photo"]); ?>">
                  <input type="file" accept="image/*" style="display:none;" onchange="a2Upload(this, 'a2_leader_<?php echo $li; ?>')">
                </div>
                <input id="a2Ld<?php echo $li; ?>N" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['leadership']["owner{$li}_name"]); ?>">
                <input id="a2Ld<?php echo $li; ?>R" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['leadership']["owner{$li}_role"]); ?>">
                <textarea id="a2Ld<?php echo $li; ?>B" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($cfg['leadership']["owner{$li}_bio"]); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>

      <!-- 7. SOCIAL & CTA -->
      <div class="dt-cms-pane" id="a2p-social">
        <div class="dt-admin-card p-4 mb-4">
          <h3 class="dt-admin-card-title mb-3">Social Commitment (3 Cards)</h3>
          <div class="row g-3 mb-3">
            <div class="col-md-3"><input id="a2SoEye" class="form-control" value="<?php echo htmlspecialchars($cfg['community']['eyebrow']); ?>"></div>
            <div class="col-md-3"><input id="a2SoT1" class="form-control" value="<?php echo htmlspecialchars($cfg['community']['title_1']); ?>"></div>
            <div class="col-md-3"><input id="a2SoT2" class="form-control" value="<?php echo htmlspecialchars($cfg['community']['title_2']); ?>"></div>
            <div class="col-md-3"><input id="a2SoDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['community']['desc']); ?>"></div>
          </div>
          <div class="row g-3">
            <?php for ($ci = 1; $ci <= 3; $ci++): ?>
            <div class="col-md-4">
              <div class="p-3 border rounded-3 bg-light h-100">
                <div class="dt-upload-box mb-2" onclick="this.querySelector('input[type=file]').click();">
                  <div class="dt-upload-preview-wrap" style="height:105px;"><?php if (!empty($cfg['community']["c{$ci}_img"])): ?><img src="<?php echo htmlspecialchars(a2_admin_img_src($cfg['community']["c{$ci}_img"])); ?>" alt="Card <?php echo $ci; ?>"><?php endif; ?></div>
                  <input type="hidden" id="a2So<?php echo $ci; ?>Img" value="<?php echo htmlspecialchars($cfg['community']["c{$ci}_img"]); ?>">
                  <input type="file" accept="image/*" style="display:none;" onchange="a2Upload(this, 'a2_social_<?php echo $ci; ?>')">
                </div>
                <input id="a2So<?php echo $ci; ?>I" class="form-control form-control-sm mb-2" placeholder="Lucide icon" value="<?php echo htmlspecialchars($cfg['community']["c{$ci}_icon"]); ?>">
                <input id="a2So<?php echo $ci; ?>T" class="form-control form-control-sm mb-2" value="<?php echo htmlspecialchars($cfg['community']["c{$ci}_title"]); ?>">
                <textarea id="a2So<?php echo $ci; ?>D" class="form-control form-control-sm" rows="2"><?php echo htmlspecialchars($cfg['community']["c{$ci}_desc"]); ?></textarea>
              </div>
            </div>
            <?php endfor; ?>
          </div>
        </div>

        <div class="dt-admin-card p-4">
          <h3 class="dt-admin-card-title mb-3">Bottom Direct Enquiry CTA Strip</h3>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label fw-bold">CTA Headline</label><input id="a2CtaT" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['title']); ?>"></div>
            <div class="col-md-6"><label class="form-label fw-bold">CTA Subtext</label><input id="a2CtaS" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['sub']); ?>"></div>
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
        const t = document.getElementById(btn.dataset.target);
        if (t) t.classList.add('active');
      });
    });

    async function a2Upload(input, prefix) {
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
        await saveAbout2Config(true);
      } else {
        alert(data.message || 'Upload failed');
      }
      input.value = '';
    }

    async function saveAbout2Config(silent = false) {
      const snapshot = Array.from(document.querySelectorAll('.a2-snap-item')).map(el => ({
        icon:  el.querySelector('.a2-sn-icon').value,
        val:   el.querySelector('.a2-sn-val').value,
        label: el.querySelector('.a2-sn-lbl').value,
      }));
      const milestones = Array.from(document.querySelectorAll('.a2-ms-item')).map(el => ({
        year:     el.querySelector('.a2-ms-yr').value,
        location: el.querySelector('.a2-ms-loc').value,
        icon:     el.querySelector('.a2-ms-ico').value,
        title:    el.querySelector('.a2-ms-title').value,
        desc:     el.querySelector('.a2-ms-desc').value,
      }));
      const g = id => document.getElementById(id).value;
      const payload = {
        hero:       { eyebrow: g('a2HeroEye'), title_1: g('a2HeroT1'), title_2: g('a2HeroT2'), desc: g('a2HeroDesc'), cta_1_txt: g('a2HeroC1T'), cta_1_url: g('a2HeroC1U'), cta_2_txt: g('a2HeroC2T'), cta_2_url: g('a2HeroC2U'), img: g('a2HeroImg') },
        snapshot,
        overview:   { eyebrow: g('a2OvEye'), title_1: g('a2OvT1'), title_2: g('a2OvT2'), p1: g('a2OvP1'), p2: g('a2OvP2'), img: g('a2OvImg') },
        purpose:    { eyebrow: g('a2PuEye'), title_1: g('a2PuT1'), title_2: g('a2PuT2'), desc: g('a2PuDesc'), mission_title: g('a2MisT'), mission_desc: g('a2MisD'), mission_p1: g('a2MisP1'), mission_p2: g('a2MisP2'), mission_p3: g('a2MisP3'), vision_title: g('a2VisT'), vision_desc: g('a2VisD'), vision_p1: g('a2VisP1'), vision_p2: g('a2VisP2'), vision_p3: g('a2VisP3') },
        timeline:   { eyebrow: g('a2TlEye'), title_1: g('a2TlT1'), title_2: g('a2TlT2'), desc: g('a2TlDesc'), milestones },
        pillars:    { eyebrow: g('a2PlEye'), title_1: g('a2PlT1'), title_2: g('a2PlT2'), desc: g('a2PlDesc'), c1_icon: g('a2Pl1I'), c1_title: g('a2Pl1T'), c1_desc: g('a2Pl1D'), c2_icon: g('a2Pl2I'), c2_title: g('a2Pl2T'), c2_desc: g('a2Pl2D'), c3_icon: g('a2Pl3I'), c3_title: g('a2Pl3T'), c3_desc: g('a2Pl3D'), c4_icon: g('a2Pl4I'), c4_title: g('a2Pl4T'), c4_desc: g('a2Pl4D') },
        quality:    { eyebrow: g('a2QEye'), title_1: g('a2QT1'), title_2: g('a2QT2'), desc: g('a2QDesc'), img: g('a2QImg'), card1_badge: g('a2Q1B'), card1_icon: g('a2Q1I'), card1_title: g('a2Q1T'), card1_desc: g('a2Q1D'), card2_badge: g('a2Q2B'), card2_icon: g('a2Q2I'), card2_title: g('a2Q2T'), card2_desc: g('a2Q2D'), card3_badge: g('a2Q3B'), card3_icon: g('a2Q3I'), card3_title: g('a2Q3T'), card3_desc: g('a2Q3D'), guarantee_badge: g('a2Q4B'), guarantee_icon: g('a2Q4I'), guarantee_title: g('a2Q4T'), guarantee_sub: g('a2Q4D') },
        brands:     { eyebrow: g('a2BrEye'), title_1: g('a2BrT1'), title_2: g('a2BrT2'), desc: g('a2BrDesc'), normal_name: g('a2BrNN'), normal_sub: g('a2BrNS'), normal_url: g('a2BrNU'), premium_name: g('a2BrPN'), premium_sub: g('a2BrPS'), premium_url: g('a2BrPU') },
        leadership: { eyebrow: g('a2LdEye'), title_1: g('a2LdT1'), title_2: g('a2LdT2'), desc: g('a2LdDesc'), owner1_photo: g('a2Ld1P'), owner1_name: g('a2Ld1N'), owner1_role: g('a2Ld1R'), owner1_bio: g('a2Ld1B'), owner2_photo: g('a2Ld2P'), owner2_name: g('a2Ld2N'), owner2_role: g('a2Ld2R'), owner2_bio: g('a2Ld2B'), owner3_photo: g('a2Ld3P'), owner3_name: g('a2Ld3N'), owner3_role: g('a2Ld3R'), owner3_bio: g('a2Ld3B') },
        community:  { eyebrow: g('a2SoEye'), title_1: g('a2SoT1'), title_2: g('a2SoT2'), desc: g('a2SoDesc'), c1_img: g('a2So1Img'), c1_icon: g('a2So1I'), c1_title: g('a2So1T'), c1_desc: g('a2So1D'), c2_img: g('a2So2Img'), c2_icon: g('a2So2I'), c2_title: g('a2So2T'), c2_desc: g('a2So2D'), c3_img: g('a2So3Img'), c3_icon: g('a2So3I'), c3_title: g('a2So3T'), c3_desc: g('a2So3D') },
        cta:        { title: g('a2CtaT'), sub: g('a2CtaS') },
      };

      const res = await fetch('api/manage-content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'save_setting', key: 'about2_config', value: payload, description: 'About Page 2 (Red & White Edition)' })
      });
      const data = await res.json();
      if (!silent) alert(data.success ? 'About Us saved!' : (data.message || 'Save failed'));
    }
  </script>
<?php include 'includes/footer.php'; ?>
