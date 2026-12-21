<?php
require_once __DIR__ . '/includes/db.php';

$page_title = "Double Trishul Foods (डबल त्रिशूल) — Pure Chakki Atta, Besan & Dals | Agra";
$page_desc = "Double Trishul is a trusted traditional staple food brand in Agra, offering chakki atta, besan, dals, sooji, poha, and more.";
$page_keywords = "Double Trishul, Chakki Atta, Besan, Dal, Agra Food Brand, Pure Wheat Flour, Chana Besan";

// Helper to fetch JSON setting with default fallback
function get_home_setting($key, $default) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        return ($dec !== null) ? $dec : $row['setting_value'];
    }
    return $default;
}

// 1. Dynamic Hero Slides
$hero_slides = get_home_setting('home_hero_slides', [
    [
        'eyebrow' => '100% Traditional Stone Chakki Ground',
        'tagline' => 'हर रोटी में शुद्धता और नरमी का अटूट विश्वास',
        'title_1' => 'PURE WHEAT,',
        'title_2' => 'PURE TRUST.',
        'desc' => 'Cold stone-ground from handpicked golden MP grains at slow RPM to preserve natural wheat germ, essential dietary fiber, and long-lasting softness.',
        'btn_text' => 'Explore Pure Range',
        'btn_url' => 'products.php',
        'bg' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
    ],
    [
        'eyebrow' => 'Loved by 50,000+ Agra Families',
        'tagline' => 'आपकी रसोई का सबसे भरोसेमंद साथी',
        'title_1' => 'NOURISHING FAMILIES,',
        'title_2' => 'EVERY SINGLE DAY.',
        'desc' => 'From fragrant morning rotis to crispy festive delicacies, Double Trishul brings genuine flour purity and unpolished pulse nutrition straight to your dining table.',
        'btn_text' => 'View Product Catalog',
        'btn_url' => 'products.php',
        'bg' => 'https://images.unsplash.com/photo-1626777552726-4a6b54c97e46?q=80&w=2070&auto=format&fit=crop'
    ],
    [
        'eyebrow' => '100% Sortex Pure & Unpolished',
        'tagline' => 'शुद्ध देसी चना बेसन एवं दालें',
        'title_1' => 'NATURE\'S FINEST,',
        'title_2' => 'UNPOLISHED GRAINS.',
        'desc' => 'Zero chemical water polishing, zero artificial colors, and zero pea flour mixing. Just natural taste, rich aroma, and pure nutrition.',
        'btn_text' => 'Explore Pulses Range',
        'btn_url' => 'products.php',
        'bg' => 'https://images.unsplash.com/photo-1586201375761-83865001e31c?q=80&w=2070&auto=format&fit=crop'
    ]
]);

$hero_overlay = get_home_setting('home_hero_overlay', [
    'opacity' => '0.94',
    'width' => '42',
    'offset_left' => '0'
]);

// 2. Dynamic Products & Recipes (Grouped into 6 Showcase Categories)
$home_products = db_fetch_all("SELECT * FROM `products` ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC");
if (empty($home_products)) $home_products = [];

$sec_prod_cats = dt_get_home_product_categories();
$home_grouped_products = [];
foreach ($sec_prod_cats['items'] as $cat_def) {
    $home_grouped_products[$cat_def['key']] = [];
}
foreach ($home_products as $p_item) {
    $grp_key = dt_get_product_category_group($p_item);
    if (!isset($home_grouped_products[$grp_key])) {
        $home_grouped_products[$grp_key] = [];
    }
    $home_grouped_products[$grp_key][] = $p_item;
}

$home_recipes = db_fetch_all("SELECT * FROM `recipes` WHERE `is_featured` = 1 ORDER BY `id` ASC");
if (empty($home_recipes)) {
    $home_recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC LIMIT 6");
}
if (empty($home_recipes)) $home_recipes = [];

$sec_pillars = get_home_setting('home_sec_pillars', [
    ['icon' => 'ti ti-package', 'title' => 'Wide Product Range', 'sub' => 'Everyday food essentials for every kitchen.'],
    ['icon' => 'ti ti-wheat', 'title' => 'Carefully Selected', 'sub' => 'Ingredients chosen with attention and care.'],
    ['icon' => 'ti ti-shield-check', 'title' => 'Quality You Can Trust', 'sub' => 'Care and attention in every pack.'],
    ['icon' => 'ti ti-truck', 'title' => 'Serving Every Kitchen', 'sub' => 'Bringing Double Trishul products closer to you.']
]);

// 3. Dynamic Section Settings
$sec_milling = get_home_setting('home_sec_milling', [
    'is_visible' => '1',
    'eyebrow' => 'QUALITY YOU CAN TRUST',
    'title_1' => 'QUALITY BEHIND',
    'title_2' => 'EVERY PRODUCT',
    'tagline' => 'हर उत्पाद में गुणवत्ता, हर पैक में भरोसा।',
    'p1' => 'At Double Trishul, we believe good food starts with good quality. From selecting the right ingredients to careful processing and packaging, every step matters.',
    'p2' => 'We bring together a range of everyday food essentials made for the needs of every kitchen.',
    'card1_title' => 'Carefully Selected Ingredients',
    'card1_desc' => 'Quality starts with choosing the right raw materials.',
    'card2_title' => 'Thoughtful Processing',
    'card2_desc' => 'Every product follows its relevant processing requirements.',
    'card3_title' => 'Quality Checked Packaging',
    'card3_desc' => 'Products are packed with care before reaching your kitchen.',
    'img_url' => 'uploads/cms/quality-everyday-essentials.jpg',
    'img_alt' => 'Double Trishul everyday food essentials including wheat flour, grains, dal, besan, poha, pasta, macaroni and soya chunks'
]);

$sec_pledge = get_home_setting('home_sec_pledge', [
    'img_url' => 'uploads/cms/brand-heritage-agra.jpg',
    'img_alt' => 'Double Trishul food artisan inspecting Indian kitchen staples in a sunlit Agra traditional workshop',
    'story_eyebrow' => 'OUR LEGACY · 45+ YEARS',
    'story_title_1' => 'A JOURNEY ROOTED IN TRUST,',
    'story_title_2' => 'GROWING WITH EVERY GENERATION',
    'story_tagline' => 'परंपरा से जुड़ा सफर, हर पीढ़ी के साथ बढ़ता भरोसा।',
    'story_p1' => 'Double Trishul is built on a simple belief — good food brings people together. With over 45+ years of experience and roots in Agra, India, our journey is shaped by a commitment to everyday food essentials, evolving kitchen needs and lasting relationships.',
    'story_p2' => 'From traditional favourites to changing food preferences, we continue to bring quality, trust and care to the kitchens we serve.',
    'cta_text' => 'Explore Our Story',
    'cta_url' => 'about-us.php'
]);

$sec_anatomy = get_home_setting('home_sec_anatomy', [
    'eyebrow' => 'MORE TO EXPLORE',
    'title_1' => 'MORE CHOICES FOR',
    'title_2' => 'EVERY KITCHEN',
    'tagline' => 'हर रसोई की जरूरत, एक ही ब्रांड के साथ।',
    'desc' => 'Double Trishul brings together everyday food essentials for different tastes, recipes and cooking needs. From traditional kitchen staples to versatile food products, explore a range made for everyday meals.',
    'card1_num' => '01',
    'card1_icon' => 'house',
    'card1_title' => 'MADE FOR EVERYDAY MOMENTS',
    'card1_hindi' => 'हर दिन के खास पलों के लिए।',
    'card1_desc' => 'Good food brings families together. We believe everyday meals deserve care, quality and a little tradition.',
    'card1_img' => 'uploads/cms/explore-everyday-essentials.jpg',
    'card2_num' => '02',
    'card2_icon' => 'shield-check',
    'card2_title' => 'QUALITY IN EVERY STEP',
    'card2_hindi' => 'हर कदम पर गुणवत्ता का ध्यान।',
    'card2_desc' => 'From choosing ingredients to careful processing and packaging, we value quality at every stage.',
    'card2_img' => 'uploads/cms/explore-made-for-recipe.jpg',
    'card3_num' => '03',
    'card3_icon' => 'heart-handshake',
    'card3_title' => 'A PART OF YOUR KITCHEN',
    'card3_hindi' => 'हर परिवार के साथ, हर दिन।',
    'card3_desc' => 'Built around the traditions of Indian kitchens, Double Trishul brings everyday food essentials closer to families.',
    'card3_img' => 'uploads/cms/explore-more-ways.jpg',
    'strip1_icon' => 'wheat',
    'strip1_title' => 'Multiple Categories',
    'strip1_sub' => 'Everyday Food Range',
    'strip2_icon' => 'cooking-pot',
    'strip2_title' => 'Everyday Cooking',
    'strip2_sub' => 'For Different Recipes',
    'strip3_icon' => 'users',
    'strip3_title' => 'For Every Family',
    'strip3_sub' => 'Made for Daily Needs'
]);

$sec_whyus = get_home_setting('home_sec_whyus', [
    'eyebrow' => 'OUR BRAND PROMISE',
    'title_1' => 'WHY CHOOSE',
    'title_2' => 'DOUBLE TRISHUL?',
    'tagline' => 'हर रसोई की जरूरत, भरोसे के साथ।',
    'desc' => 'At Double Trishul, we believe good food is at the heart of every happy home. Our focus is on bringing everyday food essentials together, keeping the needs and preferences of Indian kitchens in mind.',
    'card1_badge' => 'OUR PRODUCT RANGE',
    'card1_title' => 'More Choices for Every Kitchen',
    'card1_desc' => 'From traditional kitchen favourites to everyday food essentials, explore a range that brings variety to your family\'s meals.',
    'card2_badge' => 'OUR APPROACH',
    'card2_title' => 'Quality Matters to Us',
    'card2_desc' => 'We believe in paying attention to the details that matter, from selecting ingredients to bringing everyday food products to your home.',
    'card3_badge' => 'OUR PROMISE',
    'card3_title' => 'A Part of Everyday Life',
    'card3_desc' => 'Inspired by Indian food traditions and changing kitchen needs, we aim to be a trusted part of everyday family meals.'
]);

$sec_premium_showcase = get_home_setting('home_sec_premium_showcase', [
    'banner_desktop' => '',
    'banner_mobile'  => '',
    'banner_alt'     => 'Double Trishul Premium Range Banner',
    'eyebrow'        => 'OUR PREMIUM COLLECTION',
    'title_1'        => 'A LITTLE EXTRA,',
    'title_2'        => 'A LOT MORE QUALITY.',
    'desc'           => 'Explore our specially selected collection, bringing together products chosen for different kitchen needs and everyday cooking.',
    'selected_ids'   => []
]);

// Dedicated Premium Range Banner image source variables (easily replaceable via Admin CMS or path)
$premium_banner_desktop = trim((string)($sec_premium_showcase['banner_desktop'] ?? ''));
$premium_banner_mobile  = trim((string)($sec_premium_showcase['banner_mobile'] ?? ''));
$premium_banner_alt     = trim((string)($sec_premium_showcase['banner_alt'] ?? 'Double Trishul Premium Range Banner'));

// Query active Premium Range products dynamically from MySQL
$premium_all_products = db_fetch_all("SELECT * FROM `products` WHERE `is_premium` = 1 AND `status` != 'out_of_stock' ORDER BY `sort_order` ASC, `id` ASC");
if (empty($premium_all_products)) {
    $premium_all_products = db_fetch_all("SELECT * FROM `products` WHERE `is_premium` = 1 ORDER BY `sort_order` ASC, `id` ASC");
}
$selected_prem_ids = !empty($sec_premium_showcase['selected_ids']) && is_array($sec_premium_showcase['selected_ids'])
    ? array_map('intval', $sec_premium_showcase['selected_ids'])
    : [];
$premium_slider_products = [];
if (!empty($selected_prem_ids)) {
    $prem_by_id = [];
    foreach ($premium_all_products as $pp) {
        $prem_by_id[(int)$pp['id']] = $pp;
    }
    foreach ($selected_prem_ids as $sid) {
        if (isset($prem_by_id[$sid])) {
            $premium_slider_products[] = $prem_by_id[$sid];
        }
    }
}
if (empty($premium_slider_products)) {
    $premium_slider_products = $premium_all_products;
}

$sec_owners = get_home_setting('home_sec_owners', [
    'eyebrow' => 'Brand Visionaries',
    'title_1' => 'MEET OUR',
    'title_2' => 'BRAND OWNERS',
    'tagline' => 'आपकी दैनिक थाली के पीछे समर्पित संस्थापक परिवार',
    'desc' => 'Three dedicated partners uniting traditional Indian grain wisdom with modern quality standards to serve Agra.',
    'owner1_name' => 'Shri Ramavtar Agarwal',
    'owner1_role' => 'Co-Founder & Managing Director',
    'owner1_bio' => '25+ years expertise in Madhya Pradesh wheat mandi procurement & grain quality selection.',
    'owner2_name' => 'Shri Sanjay Goyal',
    'owner2_role' => 'Co-Founder & Operations Head',
    'owner2_bio' => 'Oversees Agra stone chakki milling infrastructure, Sortex cleaning, and quality standards.',
    'owner3_name' => 'Shri Amit Sharma',
    'owner3_role' => 'Director — Quality & Expansion',
    'owner3_bio' => 'Drives regional distributor partnerships, cloud kitchen tie-ups, and Agra household supply.'
]);

$sec_stats = get_home_setting('home_sec_stats', [
    ['num' => '50,000+', 'label' => 'Happy Households', 'hindi' => '50,000+ परिवारों का भरोसा', 'icon' => 'house'],
    ['num' => '45+', 'label' => 'Years of Experience', 'hindi' => '45+ वर्षों की विरासत', 'icon' => 'calendar'],
    ['num' => '6+', 'label' => 'Product Categories', 'hindi' => 'हर रसोई के लिए विकल्प', 'icon' => 'layers'],
    ['num' => '100%', 'label' => 'Quality Commitment', 'hindi' => 'गुणवत्ता के प्रति प्रतिबद्धता', 'icon' => 'badge-check']
]);

$sec_reviews = get_home_setting('home_sec_reviews', [
    [
        'author' => 'Sunita Devi',
        'location' => 'Kamla Nagar, Agra',
        'stars' => 5,
        'quote' => 'Double Trishul Atta has transformed our daily rotis! Even after 6 hours in the lunchbox, the phulkas stay soft, fragrant, and supple. Our kids finish their tiffin completely.'
    ],
    [
        'author' => 'Rajesh Bansal',
        'location' => 'Sanjay Place, Agra',
        'stars' => 5,
        'quote' => 'Their Chana Besan is unmatched for festive laddoos and crispy evening pakodas. Authentic nutty aroma without any bitter yellow pea flour adulteration.'
    ],
    [
        'author' => 'Meenakshi Agarwal',
        'location' => 'Dayalbagh, Agra',
        'stars' => 5,
        'quote' => 'Unpolished Chana Dal makes rich, creamy Dal Tadka just like traditional dhaba recipes. Clean grains with zero stones or dust! Truly pure quality.'
    ],
    [
        'author' => 'Vipin Sharma',
        'location' => 'Shahganj, Agra',
        'stars' => 5,
        'quote' => 'We have been ordering 10kg bags for our joint family for over 4 years now. Consistent top quality, fresh aroma, and dependable delivery.'
    ]
]);

$sec_faqs = get_home_setting('home_sec_faqs', [
    [
        'q' => 'What makes Double Trishul Chakki Atta ideal for everyday rotis?',
        'a' => 'Double Trishul Chakki Atta is prepared from carefully selected wheat cleaned thoroughly before traditional stone-style milling, helping deliver soft phulkas and consistent everyday rotis.',
        'category' => 'Product Quality'
    ],
    [
        'q' => 'What food essentials are available in the Double Trishul range?',
        'a' => 'Our range includes Whole Wheat Chakki Atta, Sharbati Atta, Tandoori Atta, Chana Besan varieties, Special Maida, Sooji, Kesari Rawa, Daliya, Poha, Pulses, Pasta, Macaroni, Vermicelli, and Soya Chunks.',
        'category' => 'Product Quality'
    ],
    [
        'q' => 'What pack sizes are available for families and bulk buyers?',
        'a' => 'Household retail packs as well as larger commercial bags (such as 26 kg and 50 kg sacks across selected flours and besan) are available for kitchens, sweet makers, caterers, and kirana retailers.',
        'category' => 'Packaging & Availability'
    ],
    [
        'q' => 'How should Double Trishul flours and grains be stored at home?',
        'a' => 'After opening a pack, transfer the contents into a clean, dry airtight steel or glass container and store in a cool pantry away from kitchen moisture and direct sunlight.',
        'category' => 'Packaging & Availability'
    ],
    [
        'q' => 'Is supply and home delivery available across Agra?',
        'a' => 'Yes. We serve households, retail stores, and catering buyers across Agra and nearby markets—submit an enquiry on our Contact page or call +91 93191 43401 for local availability and dispatch details.',
        'category' => 'Orders & Delivery'
    ],
    [
        'q' => 'What is the difference between Normal Range and Premium Range?',
        'a' => 'Our Normal Range covers dependable everyday staples for daily cooking, while the Premium Range brings together specially selected varieties tailored for rich taste and special recipes.',
        'category' => 'Product Quality'
    ],
    [
        'q' => 'How can wholesalers or distributors enquire for trade supply?',
        'a' => 'Distributors, retail stockists, and institutional buyers can submit a Distributor Enquiry through our Contact page or call our Agra sales desk directly for bulk order terms.',
        'category' => 'Wholesale & Distribution'
    ],
    [
        'q' => 'Do you supply bulk packs to sweet shops, hotels, and caterers?',
        'a' => 'Yes. Products such as Halwai Maida, Mota and Dardara Besan, Special Tandoori Atta, and bulk flour sacks are regularly supplied to sweet makers, hotels, and catering kitchens.',
        'category' => 'Wholesale & Distribution'
    ]
]);

$sec_recipes_meta = get_home_setting('home_sec_recipes_meta', [
    'eyebrow' => 'Culinary Inspiration',
    'title_1' => 'COOK WITH',
    'title_2' => 'DOUBLE TRISHUL',
    'tagline' => 'स्वादिष्ट पकवान और आसान रेसिपी'
]);

$sec_reviews_meta = get_home_setting('home_sec_reviews_meta', [
    'eyebrow' => 'Verified Agra Stories',
    'title_1' => 'VOICES OF',
    'title_2' => 'AGRA HOUSEHOLDS',
    'tagline' => 'हमारे संतुष्ट परिवारों की जुबानी'
]);

$sec_faqs_meta = get_home_setting('home_sec_faqs_meta', [
    'eyebrow' => 'Got Questions?',
    'title_1' => 'FREQUENTLY ASKED',
    'title_2' => 'QUESTIONS',
    'tagline' => 'अक्सर पूछे जाने वाले सवाल'
]);

$sec_cta = get_home_setting('home_sec_cta', [
    'eyebrow' => 'Agra Express Dispatch & Fresh Batches',
    'title_1' => 'EXPERIENCE PURITY IN',
    'title_2' => 'EVERY MEAL',
    'tagline' => 'हर दिन ताज़ा — सीधे आपके घर और प्रतिष्ठान तक',
    'desc' => 'Connect directly with our Agra dispatch team for prompt home delivery, retail store supply, or bulk catering inquiries.',
    'phone' => '+91 93191 43401'
]);

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <!-- ========================================================================
         1. HERO SLIDER (Dynamic from MySQL / Home CMS)
         ======================================================================== -->
    <section class="hero-section" id="hero">
      <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
          
          <?php foreach ($hero_slides as $slide): ?>
          <div class="swiper-slide hero-slide">
            <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($slide['bg']); ?>');"></div>
            <?php 
              $has_content = !empty(trim($slide['title_1'])) || !empty(trim($slide['title_2'])) || !empty(trim($slide['eyebrow']));
              if ($has_content): 
            ?>
            <div class="hero-overlay"></div>
            <div class="dt-container">
              <div class="hero-content">
                <div class="animate-text">
                  <span class="dt-section-eyebrow is-gold mb-2">
                    <i class="ri-verified-badge-fill"></i> <?php echo htmlspecialchars($slide['eyebrow']); ?>
                  </span>
                </div>
                <div class="animate-text">
                  <div class="dt-hindi-tagline"><?php echo htmlspecialchars($slide['tagline']); ?></div>
                </div>
                <h1 class="animate-text dt-section-title fs-1">
                  <span><?php echo htmlspecialchars($slide['title_1']); ?></span> <br><span class="text-red"><?php echo htmlspecialchars($slide['title_2']); ?></span>
                </h1>
                <p class="animate-text">
                  <?php echo htmlspecialchars($slide['desc']); ?>
                </p>
                <div class="animate-text">
                  <a href="<?php echo htmlspecialchars($slide['btn_url'] ?? 'products.php'); ?>" class="dt-btn dt-btn-primary dt-btn-shimmer">
                    <span><?php echo htmlspecialchars($slide['btn_text'] ?? 'Explore Pure Range'); ?></span>
                    <i class="ri-arrow-right-line"></i>
                  </a>
                </div>
              </div>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>

        </div>

        <!-- Linear Hero Controls -->
        <div class="hero-controls">
          <div class="hero-indicators">
            <?php foreach ($hero_slides as $i => $s): ?>
            <div class="hero-indicator-item <?php echo $i===0?'active':''; ?>"><div class="hero-indicator-bar"></div></div>
            <?php endforeach; ?>
          </div>
          <div class="hero-slide-counter" style="font-family: var(--font-num);">01 / 0<?php echo count($hero_slides); ?></div>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         2. BRAND QUALITY PILLARS / QUICK TRUST BAR (Floating Over Hero Bottom Edge)
         ======================================================================== -->
    <section class="dt-hero-pillars-wrap" id="pillars" aria-label="Brand Highlights">
      <div class="dt-container">
        <div class="row g-2 g-md-3 g-lg-4">
          <?php foreach ($sec_pillars as $i => $pil):
            $pil_icon = trim($pil['icon'] ?? 'ti ti-package');
            $is_class_icon = (strpos($pil_icon, 'ti ') === 0 || strpos($pil_icon, 'ri-') === 0 || strpos($pil_icon, ' ') !== false);
          ?>
          <div class="col-lg-3 col-6" data-aos="fade-up" data-aos-delay="<?php echo (50 * ($i + 1)); ?>">
            <div class="dt-pillar-card">
              <div class="dt-pillar-icon" aria-hidden="true">
                <?php if ($is_class_icon): ?>
                  <i class="<?php echo htmlspecialchars($pil_icon); ?>"></i>
                <?php else: ?>
                  <i data-lucide="<?php echo htmlspecialchars($pil_icon); ?>"></i>
                <?php endif; ?>
              </div>
              <div>
                <div class="fw-bold fs-6 dt-pillar-title"><?php echo htmlspecialchars($pil['title']); ?></div>
                <div class="text-muted small dt-pillar-sub"><?php echo htmlspecialchars($pil['sub']); ?></div>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         3. OUR PRODUCT COLLECTION (6 Categories — 3x2 Grid Partial)
         ======================================================================== -->
    <?php include __DIR__ . '/includes/section-product-categories.php'; ?>

    <!-- ========================================================================
         4. OUR LEGACY (BRAND HERITAGE & COMPANY STORY — Dynamic CMS)
         ======================================================================== -->
    <section class="section-py dt-heritage-section" id="heritage-pledge" aria-labelledby="dt-heritage-heading">
      <div class="dt-container">
        <div class="row g-4 g-lg-5 align-items-center">
          <?php
            $her_img = !empty($sec_pledge['img_url']) ? $sec_pledge['img_url'] : 'uploads/cms/brand-heritage-agra.jpg';
            $her_alt = !empty($sec_pledge['img_alt']) ? $sec_pledge['img_alt'] : 'Double Trishul food artisan inspecting Indian kitchen staples in a sunlit Agra traditional workshop';
          ?>
          <div class="col-lg-6">
            <figure class="dt-heritage-media dt-heritage-reveal-left mb-0">
              <?php if (!empty($her_img)): ?>
                <img src="<?php echo htmlspecialchars($her_img); ?>"
                     alt="<?php echo htmlspecialchars($her_alt); ?>"
                     class="dt-heritage-img"
                     loading="lazy"
                     decoding="async">
              <?php else: ?>
                <div class="dt-heritage-placeholder">
                  <i class="ri-image-add-line" aria-hidden="true"></i>
                  <span>Brand Legacy Visual</span>
                </div>
              <?php endif; ?>
            </figure>
          </div>

          <div class="col-lg-6">
            <div class="dt-heritage-copy dt-heritage-reveal-up">
              <span class="dt-heritage-eyebrow">
                <i data-lucide="sparkles" class="dt-heritage-eyebrow-icon" aria-hidden="true"></i>
                <?php echo htmlspecialchars($sec_pledge['story_eyebrow'] ?? 'OUR LEGACY · 45+ YEARS'); ?>
              </span>
              <h2 class="dt-heritage-heading" id="dt-heritage-heading">
                <span><?php echo htmlspecialchars($sec_pledge['story_title_1'] ?? 'A JOURNEY ROOTED IN TRUST,'); ?></span>
                <span class="dt-heritage-heading-accent"><?php echo htmlspecialchars($sec_pledge['story_title_2'] ?? 'GROWING WITH EVERY GENERATION'); ?></span>
              </h2>
              <div class="dt-heritage-hindi">
                <?php echo htmlspecialchars($sec_pledge['story_tagline'] ?? 'परंपरा से जुड़ा सफर, हर पीढ़ी के साथ बढ़ता भरोसा।'); ?>
              </div>
              <p class="dt-heritage-desc">
                <?php echo htmlspecialchars($sec_pledge['story_p1'] ?? ''); ?>
              </p>
              <p class="dt-heritage-desc mb-4">
                <?php echo htmlspecialchars($sec_pledge['story_p2'] ?? ''); ?>
              </p>
              <a href="<?php echo htmlspecialchars($sec_pledge['cta_url'] ?? 'about-us.php'); ?>" class="dt-heritage-cta">
                <span><?php echo htmlspecialchars($sec_pledge['cta_text'] ?? 'Explore Our Story'); ?></span>
                <i data-lucide="arrow-right" class="dt-heritage-cta-arrow" aria-hidden="true"></i>
              </a>
            </div>
          </div>

        </div>

      </div>
    </section>

    <?php
      $has_prem_desktop = !empty($premium_banner_desktop) && (
          strpos($premium_banner_desktop, 'http://') === 0 ||
          strpos($premium_banner_desktop, 'https://') === 0 ||
          file_exists(__DIR__ . '/' . ltrim($premium_banner_desktop, '/'))
      );
      $has_prem_mobile = !empty($premium_banner_mobile) && (
          strpos($premium_banner_mobile, 'http://') === 0 ||
          strpos($premium_banner_mobile, 'https://') === 0 ||
          file_exists(__DIR__ . '/' . ltrim($premium_banner_mobile, '/'))
      );
      $prem_banner_fallback = $has_prem_desktop ? $premium_banner_desktop : ($has_prem_mobile ? $premium_banner_mobile : '');
    ?>
    <!-- ========================================================================
         5. PREMIUM RANGE BANNER (Full-Width Image-Only Editorial Showcase)
         ======================================================================== -->
    <?php if (!empty($prem_banner_fallback)): ?>
    <section class="dt-prem-banner-section<?php echo $has_prem_mobile ? ' has-mobile-banner' : ''; ?>" id="premium-banner">
      <picture class="dt-prem-banner-picture">
        <?php if ($has_prem_mobile): ?>
          <source media="(max-width: 767px)" srcset="<?php echo htmlspecialchars($premium_banner_mobile); ?>">
        <?php endif; ?>
        <img src="<?php echo htmlspecialchars($prem_banner_fallback); ?>"
             alt="<?php echo htmlspecialchars($premium_banner_alt); ?>"
             class="dt-prem-banner-img"
             loading="lazy"
             decoding="async">
      </picture>
    </section>
    <?php endif; ?>

    <!-- ========================================================================
         6. OUR PREMIUM COLLECTION (Right-to-Left Sticky Scroll Showcase)
         ======================================================================== -->
    <section class="dt-prem-section" id="premium-collection" aria-labelledby="dt-prem-heading">
      <?php $prem_total_count = !empty($premium_slider_products) ? count($premium_slider_products) : 0; ?>
      <div class="dt-prem-scroll-track" id="dtPremScrollTrack">
        <div class="dt-prem-sticky-stage" id="dtPremStickyStage">
          <div class="dt-container">
            <div class="dt-prem-header dt-prem-reveal">
              <span class="dt-prem-eyebrow">
                <i data-lucide="sparkles" class="dt-prem-eyebrow-icon" aria-hidden="true"></i>
                <?php echo htmlspecialchars($sec_premium_showcase['eyebrow'] ?? 'OUR PREMIUM COLLECTION'); ?>
              </span>
              <h2 class="dt-prem-heading" id="dt-prem-heading">
                <span><?php echo htmlspecialchars($sec_premium_showcase['title_1'] ?? 'A LITTLE EXTRA,'); ?></span>
                <span class="dt-prem-heading-accent"><?php echo htmlspecialchars($sec_premium_showcase['title_2'] ?? 'A LOT MORE QUALITY.'); ?></span>
              </h2>
              <p class="dt-prem-desc">
                <?php echo htmlspecialchars($sec_premium_showcase['desc'] ?? 'Explore our specially selected collection, bringing together products chosen for different kitchen needs and everyday cooking.'); ?>
              </p>
            </div>
          </div>

          <?php if ($prem_total_count > 0): ?>
          <div class="dt-prem-rail-viewport" id="dtPremRailViewport" role="region" aria-label="Our Premium Collection Products">
            <div class="dt-prem-track" id="dtPremiumSliderTrack">
              <?php foreach ($premium_slider_products as $p_idx => $prem_p):
                $p_url = !empty($prem_p['slug'])
                    ? $prem_p['slug']
                    : ('product-detail.php?id=' . intval($prem_p['id']));
                $p_img = trim((string)($prem_p['image_url'] ?? ''));
                $p_img_exists = !empty($p_img) && (
                    strpos($p_img, 'http://') === 0 ||
                    strpos($p_img, 'https://') === 0 ||
                    file_exists(__DIR__ . '/' . ltrim($p_img, '/'))
                );
                $p_desc_raw = trim(strip_tags((string)($prem_p['description'] ?? '')));
              ?>
              <article class="dt-prem-card" style="--dt-card-idx: <?php echo $p_idx; ?>;">
                <a href="<?php echo htmlspecialchars($p_url); ?>" class="dt-prem-card-link" draggable="false">
                  <div class="dt-prem-card-media">
                    <?php if ($p_img_exists): ?>
                      <img src="<?php echo htmlspecialchars($p_img); ?>"
                           alt="<?php echo htmlspecialchars($prem_p['title']); ?>"
                           class="dt-prem-card-img"
                           loading="<?php echo $p_idx < 3 ? 'eager' : 'lazy'; ?>"
                           decoding="async"
                           draggable="false">
                    <?php else: ?>
                      <span class="dt-prem-card-fallback"><?php echo htmlspecialchars($prem_p['title']); ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="dt-prem-card-body">
                    <span class="dt-prem-card-cat"><?php echo htmlspecialchars($prem_p['category'] ?? 'Premium Range'); ?></span>
                    <h3 class="dt-prem-card-title"><?php echo htmlspecialchars($prem_p['title']); ?></h3>
                    <?php if (!empty($p_desc_raw)): ?>
                      <p class="dt-prem-card-desc"><?php echo htmlspecialchars($p_desc_raw); ?></p>
                    <?php endif; ?>
                    <span class="dt-prem-card-cta">
                      <span>Explore Product</span>
                      <i data-lucide="arrow-right" class="dt-prem-card-arrow" aria-hidden="true"></i>
                    </span>
                  </div>
                </a>
              </article>
              <?php endforeach; ?>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         7. BRAND STATISTICS BANNER (Dynamic from MySQL)
         ======================================================================== -->
    <section class="dt-trust-banner-section" id="stats" aria-label="Brand Trust Highlights">
      <div class="dt-container">
        <div class="dt-trust-banner">
          <div class="dt-trust-banner-grid">
            <?php
            $default_stat_icons = ['house', 'calendar', 'layers', 'badge-check'];
            foreach ($sec_stats as $st_idx => $st):
              $st_num_raw = trim((string)($st['num'] ?? '0'));
              $st_prefix  = '';
              $st_num_val = 0;
              $st_num_fmt = $st_num_raw;
              $st_suffix  = '';
              $st_use_comma = false;
              if (preg_match('/^([^\d]*?)([\d,]+)(.*)$/', $st_num_raw, $m_num)) {
                  $st_prefix  = $m_num[1];
                  $st_num_fmt = $m_num[2];
                  $st_num_val = (int)str_replace(',', '', $m_num[2]);
                  $st_suffix  = $m_num[3];
                  $st_use_comma = (strpos($m_num[2], ',') !== false || $st_num_val >= 1000);
              }
              $st_icon = !empty($st['icon']) ? $st['icon'] : ($default_stat_icons[$st_idx % count($default_stat_icons)]);
            ?>
            <div class="dt-trust-banner-item" style="--dt-stat-delay: <?php echo ($st_idx * 70); ?>ms;">
              <span class="dt-trust-banner-icon" aria-hidden="true">
                <i data-lucide="<?php echo htmlspecialchars($st_icon); ?>"></i>
              </span>
              <div class="dt-trust-banner-value">
                <?php if ($st_prefix !== ''): ?><span class="dt-trust-banner-suffix"><?php echo htmlspecialchars($st_prefix); ?></span><?php endif; ?><span class="dt-trust-stat-num"
                      data-count-target="<?php echo $st_num_val; ?>"
                      data-count-comma="<?php echo $st_use_comma ? '1' : '0'; ?>"><?php echo htmlspecialchars($st_num_fmt); ?></span><?php if ($st_suffix !== ''): ?><span class="dt-trust-banner-suffix"><?php echo htmlspecialchars($st_suffix); ?></span><?php endif; ?>
              </div>
              <span class="dt-trust-banner-divider" aria-hidden="true"></span>
              <h3 class="dt-trust-banner-heading"><?php echo htmlspecialchars($st['label'] ?? ''); ?></h3>
              <p class="dt-trust-banner-hindi"><?php echo htmlspecialchars($st['hindi'] ?? ''); ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         8. QUALITY BEHIND EVERY PRODUCT (Manufacturing & Quality)
         ======================================================================== -->
    <?php if (($sec_milling['is_visible'] ?? '1') !== '0'):
      $mq_cards = [
          [
              'icon'  => 'ri-seedling-line',
              'title' => $sec_milling['card1_title'] ?? 'Carefully Selected Ingredients',
              'desc'  => $sec_milling['card1_desc']  ?? 'Quality starts with choosing the right raw materials.',
          ],
          [
              'icon'  => 'ri-settings-4-line',
              'title' => $sec_milling['card2_title'] ?? 'Thoughtful Processing',
              'desc'  => $sec_milling['card2_desc']  ?? 'Every product follows its relevant processing requirements.',
          ],
          [
              'icon'  => 'ri-archive-line',
              'title' => $sec_milling['card3_title'] ?? 'Quality Checked Packaging',
              'desc'  => $sec_milling['card3_desc']  ?? 'Products are packed with care before reaching your kitchen.',
          ],
      ];
      $mq_img_raw = trim($sec_milling['img_url'] ?? 'uploads/cms/quality-everyday-essentials.jpg');
      $mq_img_is_remote = (strpos($mq_img_raw, 'http://') === 0 || strpos($mq_img_raw, 'https://') === 0);
      $mq_img_exists = !empty($mq_img_raw) && ($mq_img_is_remote || file_exists(__DIR__ . '/' . ltrim($mq_img_raw, '/')));
      $mq_img_alt = !empty($sec_milling['img_alt'])
          ? $sec_milling['img_alt']
          : 'Double Trishul everyday food essentials including wheat flour, grains, dal, besan, poha, pasta, macaroni and soya chunks';
    ?>
    <section class="section-py dt-mq-section" id="manufacturing-quality">
      <div class="dt-container">
        <div class="dt-mq-grid">

          <!-- 1. Heading, Hindi Tagline & Brand Description -->
          <div class="dt-mq-intro dt-mq-reveal">
            <span class="dt-mq-eyebrow">
              <i class="ri-shield-check-line" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($sec_milling['eyebrow'] ?? 'QUALITY YOU CAN TRUST'); ?></span>
            </span>
            <h2 class="dt-mq-title">
              <span><?php echo htmlspecialchars($sec_milling['title_1'] ?? 'QUALITY BEHIND'); ?></span>
              <span class="dt-mq-title-accent"><?php echo htmlspecialchars($sec_milling['title_2'] ?? 'EVERY PRODUCT'); ?></span>
            </h2>
            <div class="dt-mq-hindi"><?php echo htmlspecialchars($sec_milling['tagline'] ?? 'हर उत्पाद में गुणवत्ता, हर पैक में भरोसा।'); ?></div>
            <div class="dt-mq-desc">
              <p><?php echo htmlspecialchars($sec_milling['p1'] ?? 'At Double Trishul, we believe good food starts with good quality. From selecting the right ingredients to careful processing and packaging, every step matters.'); ?></p>
              <?php if (!empty($sec_milling['p2'])): ?>
              <p><?php echo htmlspecialchars($sec_milling['p2']); ?></p>
              <?php endif; ?>
            </div>
          </div>

          <!-- 2. Editorial Multi-Category Food Photograph -->
          <div class="dt-mq-media dt-mq-reveal">
            <div class="dt-mq-photo-frame">
              <?php if ($mq_img_exists): ?>
                <img src="<?php echo htmlspecialchars($mq_img_raw); ?>"
                     alt="<?php echo htmlspecialchars($mq_img_alt); ?>"
                     class="dt-mq-photo"
                     loading="lazy"
                     decoding="async">
              <?php else: ?>
                <div class="dt-mq-photo-fallback">
                  <i class="ri-restaurant-2-line" aria-hidden="true"></i>
                  <div class="fw-bold text-dark mb-1">Everyday Kitchen Essentials</div>
                  <div class="small">Atta &amp; Flour · Dals &amp; Pulses · Besan · Maida &amp; Sooji · Poha · Pasta &amp; Macaroni · Soya Products</div>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <!-- 3. Three Compact Quality-Highlight Cards -->
          <div class="dt-mq-highlights dt-mq-reveal">
            <?php foreach ($mq_cards as $mq_card): ?>
              <?php if (!empty($mq_card['title']) || !empty($mq_card['desc'])): ?>
              <div class="dt-mq-card">
                <div class="dt-mq-card-icon" aria-hidden="true">
                  <i class="<?php echo htmlspecialchars($mq_card['icon']); ?>"></i>
                </div>
                <div class="dt-mq-card-body">
                  <h3 class="dt-mq-card-title"><?php echo htmlspecialchars($mq_card['title']); ?></h3>
                  <p class="dt-mq-card-desc"><?php echo htmlspecialchars($mq_card['desc']); ?></p>
                </div>
              </div>
              <?php endif; ?>
            <?php endforeach; ?>
          </div>

        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- ========================================================================
         9. WHY CHOOSE DOUBLE TRISHUL?
         ======================================================================== -->
    <section class="section-py bg-white" id="why-us">
      <div class="dt-container">
        <div class="text-center mb-4" data-aos="fade-up">
          <span class="dt-section-eyebrow is-gold">
            <i class="ri-scales-3-line"></i> <?php echo htmlspecialchars($sec_whyus['eyebrow']); ?>
          </span>
          <h2 class="dt-section-title">
            <span><?php echo htmlspecialchars($sec_whyus['title_1']); ?></span> <span class="text-red"><?php echo htmlspecialchars($sec_whyus['title_2']); ?></span>
          </h2>
          <div class="dt-hindi-tagline fs-6 mb-2"><?php echo htmlspecialchars($sec_whyus['tagline']); ?></div>
          <p class="dt-section-desc">
            <?php echo htmlspecialchars($sec_whyus['desc']); ?>
          </p>
        </div>

        <div class="row g-4 justify-content-center">
          
          <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="100">
            <div class="dt-quality-card">
              <span class="dt-quality-badge"><i class="ri-fire-line text-danger"></i> <?php echo htmlspecialchars($sec_whyus['card1_badge']); ?></span>
              <h3 class="dt-section-title fs-5 mb-2"><?php echo htmlspecialchars($sec_whyus['card1_title']); ?></h3>
              <p class="text-muted small mb-0">
                <?php echo htmlspecialchars($sec_whyus['card1_desc']); ?>
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="150">
            <div class="dt-quality-card">
              <span class="dt-quality-badge"><i class="ri-shield-check-line text-danger"></i> <?php echo htmlspecialchars($sec_whyus['card2_badge']); ?></span>
              <h3 class="dt-section-title fs-5 mb-2"><?php echo htmlspecialchars($sec_whyus['card2_title']); ?></h3>
              <p class="text-muted small mb-0">
                <?php echo htmlspecialchars($sec_whyus['card2_desc']); ?>
              </p>
            </div>
          </div>

          <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="200">
            <div class="dt-quality-card">
              <span class="dt-quality-badge"><i class="ri-sparkles-line text-danger"></i> <?php echo htmlspecialchars($sec_whyus['card3_badge']); ?></span>
              <h3 class="dt-section-title fs-5 mb-2"><?php echo htmlspecialchars($sec_whyus['card3_title']); ?></h3>
              <p class="text-muted small mb-0">
                <?php echo htmlspecialchars($sec_whyus['card3_desc']); ?>
              </p>
            </div>
          </div>

        </div>
      </div>
    </section>

    <!-- ========================================================================
         10. MEET OUR BRAND OWNERS (Leadership)
         ======================================================================== -->
    <?php include 'includes/section-brand-owners.php'; ?>

    <!-- ========================================================================
         11. COOK WITH DOUBLE TRISHUL (Dynamic from MySQL recipes table)
         ======================================================================== -->
    <section class="section-py bg-white" id="recipes">
      <div class="dt-container">
        
        <!-- Header with Title on Left & Top-Right Navigation Controls -->
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3" data-aos="fade-up">
          <div>
            <span class="dt-section-eyebrow">
              <i class="ri-restaurant-line"></i> <?php echo htmlspecialchars($sec_recipes_meta['eyebrow'] ?? 'Culinary Inspiration'); ?>
            </span>
            <h2 class="dt-section-title mb-1">
              <span><?php echo htmlspecialchars($sec_recipes_meta['title_1'] ?? 'COOK WITH'); ?></span> <span class="text-red"><?php echo htmlspecialchars($sec_recipes_meta['title_2'] ?? 'DOUBLE TRISHUL'); ?></span>
            </h2>
            <div class="dt-hindi-tagline fs-6"><?php echo htmlspecialchars($sec_recipes_meta['tagline'] ?? 'स्वादिष्ट पकवान और आसान रेसिपी'); ?></div>
          </div>
          
          <div class="d-flex gap-2 align-items-center">
            <button class="dt-slider-nav-btn home-recipe-prev" aria-label="Previous Recipe"><i class="ri-arrow-left-s-line"></i></button>
            <button class="dt-slider-nav-btn home-recipe-next" aria-label="Next Recipe"><i class="ri-arrow-right-s-line"></i></button>
            <a href="recipes.php" class="dt-btn dt-btn-secondary ms-2 d-none d-sm-inline-flex py-2 px-3" style="font-size: 0.85rem;">
              <span>All Recipes</span>
              <i class="ri-arrow-right-line"></i>
            </a>
          </div>
        </div>

        <!-- Dynamic Recipes Swiper Carousel -->
        <div class="swiper dt-home-recipe-swiper pb-4" data-aos="fade-up">
          <div class="swiper-wrapper">
            <?php foreach ($home_recipes as $r): ?>
              <div class="swiper-slide">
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
                      <a href="<?php echo htmlspecialchars($r['slug']); ?>" class="dt-recipe-cta-btn">
                        <span>Read Recipe</span>
                        <i class="ri-arrow-right-line" aria-hidden="true"></i>
                      </a>
                    </div>
                  </div>
                </article>
              </div>
            <?php endforeach; ?>
          </div>
          <div class="home-recipe-pagination text-center mt-3"></div>
        </div>

      </div>
    </section>

    <!-- ========================================================================
         12. TESTIMONIAL SLIDER (Dynamic from MySQL / Home CMS)
         ======================================================================== -->
    <section class="section-py bg-canvas-alt" id="testimonials">
      <div class="dt-container">
        
        <!-- Header with Title on Left & Top-Right Navigation Controls -->
        <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-3" data-aos="fade-up">
          <div>
            <span class="dt-section-eyebrow is-gold">
              <i class="ri-chat-heart-line"></i> <?php echo htmlspecialchars($sec_reviews_meta['eyebrow'] ?? 'Verified Agra Stories'); ?>
            </span>
            <h2 class="dt-section-title mb-1">
              <span><?php echo htmlspecialchars($sec_reviews_meta['title_1'] ?? 'VOICES OF'); ?></span> <span class="text-red"><?php echo htmlspecialchars($sec_reviews_meta['title_2'] ?? 'AGRA HOUSEHOLDS'); ?></span>
            </h2>
            <div class="dt-hindi-tagline fs-6"><?php echo htmlspecialchars($sec_reviews_meta['tagline'] ?? 'हमारे संतुष्ट परिवारों की जुबानी'); ?></div>
          </div>
          
          <div class="d-flex gap-2">
            <button class="dt-slider-nav-btn testimonial-prev" aria-label="Previous Review"><i class="ri-arrow-left-s-line"></i></button>
            <button class="dt-slider-nav-btn testimonial-next" aria-label="Next Review"><i class="ri-arrow-right-s-line"></i></button>
          </div>
        </div>

        <div class="swiper dt-testimonial-swiper pb-4" data-aos="fade-up">
          <div class="swiper-wrapper">
            
            <?php foreach ($sec_reviews as $rev): ?>
            <div class="swiper-slide">
              <div class="dt-review-card">
                <div class="dt-stars"><?php echo str_repeat('★', $rev['stars'] ?? 5); ?></div>
                <p class="dt-review-quote">
                  "<?php echo htmlspecialchars($rev['quote']); ?>"
                </p>
                <div class="dt-review-author">
                  <div class="dt-author-avatar"><?php echo strtoupper(substr($rev['author'], 0, 1)); ?></div>
                  <div>
                    <div class="dt-author-name"><?php echo htmlspecialchars($rev['author']); ?></div>
                    <div class="dt-author-location"><i class="ri-map-pin-2-fill text-danger"></i> <?php echo htmlspecialchars($rev['location']); ?></div>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>

          </div>

          <div class="testimonial-pagination text-center mt-3"></div>
        </div>
      </div>
    </section>

    <!-- ========================================================================
         13. FREQUENTLY ASKED QUESTIONS (Universal Two-Column Component + Home CMS Data)
         ======================================================================== -->
    <?php
      $faq_config = [
        'section_id'  => 'faq',
        'bg'          => 'canvas',
        'eyebrow'     => $sec_faqs_meta['eyebrow'] ?? 'GOT QUESTIONS?',
        'title_1'     => $sec_faqs_meta['title_1'] ?? 'FREQUENTLY ASKED',
        'title_2'     => $sec_faqs_meta['title_2'] ?? 'QUESTIONS',
        'hindi'       => $sec_faqs_meta['tagline'] ?? 'आपके सवाल, हमारे जवाब',
        'desc'        => $sec_faqs_meta['desc'] ?? 'Clear answers about Double Trishul food essentials, quality sourcing, Agra home delivery, and bulk wholesale supply.',
        'contact_url' => $sec_faqs_meta['contact_url'] ?? 'contact',
        'items'       => $sec_faqs,
      ];
      include __DIR__ . '/includes/faq-section.php';
    ?>

    <!-- ========================================================================
         14. MASTER UNIVERSAL ORDER CTA BANNER (Synchronized Globally)
         ======================================================================== -->
    <?php include 'includes/cta-banner.php'; ?>

    <!-- Interactive Recipe Modal -->
    <div class="dt-modal-overlay" id="recipe-modal" aria-hidden="true">
      <div class="dt-modal-box">
        <button class="dt-modal-close" id="recipe-modal-close" aria-label="Close Recipe"><i class="ri-close-line"></i></button>
        <div id="recipe-modal-content"></div>
      </div>
    </div>
  </main>

<?php
include 'includes/footer.php';
?>