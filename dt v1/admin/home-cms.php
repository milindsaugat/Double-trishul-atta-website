<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — MASTER ULTRA-ACCURATE DIRECT HOME CMS
 * 100% Direct On-Page Editable Fields Styled Exactly Like Frontend Sections (Zero Popups / Modals)
 * Full Dynamic MySQL Synchronization + Interactive Image Upload Dropzones & Instant Storage Management
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Home CMS Direct Editor";

// 1. Fetch Products & Recipes from database
$products = db_fetch_all("SELECT * FROM `products` ORDER BY `sort_order` ASC, `id` ASC");
if (empty($products)) $products = [];

$sec_prod_cats = dt_get_home_product_categories();
$cms_grouped_products = [];
foreach ($sec_prod_cats['items'] as $cat_def) {
    $cms_grouped_products[$cat_def['key']] = [];
}
foreach ($products as $prod_row) {
    $gk = dt_get_product_category_group($prod_row);
    $cms_grouped_products[$gk][] = $prod_row;
}

$recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC");
if (empty($recipes)) $recipes = [];

// 2. Helper to fetch JSON setting with default fallback
function get_cms_setting($key, $default) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        return ($dec !== null) ? $dec : $row['setting_value'];
    }
    return $default;
}

// 3. Load all section data
$hero_overlay_cfg = get_cms_setting('home_hero_overlay', [
    'opacity' => '0.66',
    'width' => '37',
    'offset_left' => '-74',
    'blur' => '2'
]);
$hero_slides = get_cms_setting('home_hero_slides', [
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

$sec_pillars = get_cms_setting('home_sec_pillars', [
    ['icon' => 'ti ti-package', 'title' => 'Wide Product Range', 'sub' => 'Everyday food essentials for every kitchen.'],
    ['icon' => 'ti ti-wheat', 'title' => 'Carefully Selected', 'sub' => 'Ingredients chosen with attention and care.'],
    ['icon' => 'ti ti-shield-check', 'title' => 'Quality You Can Trust', 'sub' => 'Care and attention in every pack.'],
    ['icon' => 'ti ti-truck', 'title' => 'Serving Every Kitchen', 'sub' => 'Bringing Double Trishul products closer to you.']
]);

$sec_milling = get_cms_setting('home_sec_milling', [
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

$sec_anatomy = get_cms_setting('home_sec_anatomy', [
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

$sec_pledge = get_cms_setting('home_sec_pledge', [
    'img_url' => 'uploads/cms/brand-heritage-agra.jpg',
    'img_alt' => 'Double Trishul food artisan inspecting Indian kitchen staples in a sunlit Agra heritage workshop',
    'story_eyebrow' => 'OUR LEGACY · 45+ YEARS',
    'story_title_1' => 'A JOURNEY ROOTED IN TRUST,',
    'story_title_2' => 'GROWING WITH EVERY GENERATION',
    'story_tagline' => 'परंपरा से जुड़ा सफर, हर पीढ़ी के साथ बढ़ता भरोसा।',
    'story_p1' => 'Double Trishul is built on a simple belief — good food brings people together. With over 45+ years of experience and roots in Agra, India, our journey is shaped by a commitment to everyday food essentials, evolving kitchen needs and lasting relationships.',
    'story_p2' => 'From traditional favourites to changing food preferences, we continue to bring quality, trust and care to the kitchens we serve.',
    'cta_text' => 'Explore Our Story',
    'cta_url' => 'about-us.php'
]);

$sec_whyus = get_cms_setting('home_sec_whyus', [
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

$sec_premium_showcase = get_cms_setting('home_sec_premium_showcase', [
    'banner_desktop' => '',
    'banner_mobile'  => '',
    'banner_alt'     => 'Double Trishul Premium Range Banner',
    'eyebrow'        => 'OUR PREMIUM COLLECTION',
    'title_1'        => 'A LITTLE EXTRA,',
    'title_2'        => 'A LOT MORE QUALITY.',
    'desc'           => 'Explore our specially selected collection, bringing together products chosen for different kitchen needs and everyday cooking.',
    'selected_ids'   => []
]);
$cms_premium_products = array_values(array_filter($products, function($pr) {
    return !empty($pr['is_premium']);
}));

$sec_stats = get_cms_setting('home_sec_stats', [
    ['num' => '50,000+', 'label' => 'Happy Households', 'hindi' => '50,000+ परिवारों का भरोसा', 'icon' => 'house'],
    ['num' => '45+', 'label' => 'Years of Experience', 'hindi' => '45+ वर्षों की विरासत', 'icon' => 'calendar'],
    ['num' => '6+', 'label' => 'Product Categories', 'hindi' => 'हर रसोई के लिए विकल्प', 'icon' => 'layers'],
    ['num' => '100%', 'label' => 'Quality Commitment', 'hindi' => 'गुणवत्ता के प्रति प्रतिबद्धता', 'icon' => 'badge-check']
]);

$sec_owners = get_cms_setting('home_sec_owners', [
    'eyebrow' => 'Brand Visionaries',
    'title_1' => 'MEET OUR',
    'title_2' => 'BRAND OWNERS',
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

$sec_reviews = get_cms_setting('home_sec_reviews', [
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

$sec_faqs = get_cms_setting('home_sec_faqs', [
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

$sec_recipes_meta = get_cms_setting('home_sec_recipes_meta', [
    'eyebrow' => 'Culinary Inspiration',
    'title_1' => 'COOK WITH',
    'title_2' => 'DOUBLE TRISHUL',
    'tagline' => 'स्वादिष्ट पकवान और आसान रेसिपी'
]);

$sec_reviews_meta = get_cms_setting('home_sec_reviews_meta', [
    'eyebrow' => 'Verified Agra Stories',
    'title_1' => 'VOICES OF',
    'title_2' => 'AGRA HOUSEHOLDS',
    'tagline' => 'हमारे संतुष्ट परिवारों की जुबानी'
]);

$sec_faqs_meta = get_cms_setting('home_sec_faqs_meta', [
    'eyebrow'     => 'GOT QUESTIONS?',
    'title_1'     => 'FREQUENTLY ASKED',
    'title_2'     => 'QUESTIONS',
    'tagline'     => 'आपके सवाल, हमारे जवाब',
    'desc'        => 'Clear answers about our everyday food essentials, packaging sizes, Agra availability, and wholesale enquiries.',
    'contact_url' => 'contact'
]);

$sec_cta = function_exists('get_global_cta') ? get_global_cta() : get_cms_setting('home_sec_cta', [
    'eyebrow' => 'Agra Express Dispatch & Fresh Batches',
    'title_1' => 'EXPERIENCE PURITY IN',
    'title_2' => 'EVERY MEAL',
    'tagline' => 'हर दिन ताज़ा — सीधे आपके घर और प्रतिष्ठान तक',
    'desc' => 'Connect directly with our Agra dispatch team for prompt home delivery, retail store supply, or bulk catering inquiries.',
    'phone' => '+91 93191 43401'
]);

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <style>
    /* ==========================================================================
       HOME CMS DIRECT INLINE EDITABLE STYLING (ZERO POPUPS + IMAGE DROPZONES)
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

    /* ==========================================================================
       INTERACTIVE IMAGE UPLOAD DROPZONE COMPONENT
       ========================================================================== */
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
       MAIN ADMIN CMS CONTENT AREA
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
            🎨 Home Page CMS (Direct Editor + Image Upload Dropzones)
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Instant direct uploads, visual image previews, storage management & zero modals</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <a href="../index.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live Site ↗
        </a>
        <a href="index.php" class="dt-action-btn">
          <i class="ri-dashboard-3-line"></i> Dashboard
        </a>
      </div>
    </header>

    <!-- Horizontal Section Tab Navigator (Exact Homepage Order) -->
    <nav class="dt-cms-section-nav" id="cmsSectionNav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="sec-hero"><i class="ri-slideshow-3-line text-danger"></i> 1. Hero Banner &amp; 4 Pillars</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-products"><i class="ti ti-layout-grid text-warning"></i> 2. Product Categories (6 Cards)</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-pledge"><i class="ri-award-fill text-warning"></i> 3. Our Legacy (Heritage)</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-process"><i class="ri-vip-crown-line text-warning"></i> 4. Premium Banner &amp; Collection</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-stats"><i class="ri-bar-chart-fill text-danger"></i> 5. Brand Statistics Banner</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-milling"><i class="ri-shield-check-line text-danger"></i> 6. Quality Behind Every Product</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-whyus"><i class="ri-scales-3-line text-primary"></i> 7. Why Choose Double Trishul?</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-leadership"><i class="ri-user-star-line text-warning"></i> 8. Our Founders</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-recipes"><i class="ri-restaurant-fill text-danger"></i> 9. Cook With Double Trishul</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-reviews"><i class="ri-chat-heart-line text-warning"></i> 10. Testimonials</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-faqs"><i class="ri-questionnaire-line text-info"></i> 11. FAQ</a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-cta"><i class="ri-flashlight-line text-danger"></i> 12. Order CTA Banner</a>
    </nav>

    <!-- Main Content Tab Container -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           SECTION 1: HERO SLIDERS & HERITAGE TRUST PILLARS (Direct Inline)
           ==================================================================== -->
      <div class="dt-cms-pane active" id="sec-hero">
        
        <!-- Part A: Direct Editable Hero Slides -->
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-slideshow-3-line"></i> Section 1: Hero Carousel Sliders</span>
              <h3 class="dt-admin-card-title mt-2">Direct Hero Slide Editors with Image Upload Dropzones</h3>
              <p class="text-muted small mb-0">Upload background images directly with instant preview. Instant storage removal on delete.</p>
            </div>
            <div class="d-flex gap-2">
              <button class="dt-action-btn" onclick="addDirectHeroSlide()">
                <i class="ri-add-line"></i> + Add Another Slide Card
              </button>
              <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAllHeroSlides()">
                <i class="ri-save-line"></i> Save All Hero Slides
              </button>
            </div>
          </div>

          <div class="row g-4" id="directHeroSlidesContainer">
            <?php foreach ($hero_slides as $i => $s): ?>
            <div class="col-lg-6 hero-slide-card" data-slide-index="<?php echo $i; ?>">
              <div class="dt-direct-card">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                  <strong class="text-dark"><i class="ri-image-line text-danger me-1"></i> Slide Card #<span class="slide-num"><?php echo ($i + 1); ?></span></strong>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectSlide(this)" title="Delete Slide & Remove Image">
                    <i class="ri-delete-bin-line"></i> Delete
                  </button>
                </div>

                <!-- Slide Image Upload Dropzone -->
                <div class="mb-3">
                  <label class="form-label">Slide Background Image (Upload / Preview) *</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap">
                      <?php if (!empty($s['bg'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($s['bg'])); ?>" class="dt-upload-preview-img slide-bg-preview" alt="Slide Preview">
                      <?php else: ?>
                        <div class="dt-upload-placeholder">
                          <i class="ri-upload-cloud-2-line"></i>
                          <span>Click or Drag & Drop Image Here</span>
                        </div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" class="slide-bg" value="<?php echo htmlspecialchars($s['bg']); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'slide')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Choose / Replace Image
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                </div>

                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="form-label">Eyebrow Tag *</label>
                    <input type="text" class="form-control slide-eyebrow" value="<?php echo htmlspecialchars($s['eyebrow']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Hindi Tagline (हिंदी) *</label>
                    <input type="text" class="form-control slide-tagline" value="<?php echo htmlspecialchars($s['tagline']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Headline Part 1 *</label>
                    <input type="text" class="form-control slide-title1" value="<?php echo htmlspecialchars($s['title_1']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Headline Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control slide-title2" value="<?php echo htmlspecialchars($s['title_2']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Description Paragraph *</label>
                    <textarea class="form-control slide-desc" rows="2" required><?php echo htmlspecialchars($s['desc']); ?></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Button Text</label>
                    <input type="text" class="form-control slide-btntext" value="<?php echo htmlspecialchars($s['btn_text'] ?? 'Explore Pure Range'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Button Target URL</label>
                    <input type="text" class="form-control slide-btnurl" value="<?php echo htmlspecialchars($s['btn_url'] ?? 'products.php'); ?>">
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAllHeroSlides()">
              <i class="ri-save-line"></i> Save All Hero Slides
            </button>
          </div>
        </div>

        <!-- Part A2: Hero Gradient & Layout Controls -->
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header mb-3">
            <div>
              <h3 class="dt-admin-card-title mb-0"><i class="ri-palette-line text-danger me-1"></i> Hero Gradient &amp; Layout Controls</h3>
            </div>
          </div>
          <?php
            $ho_op  = floatval($hero_overlay_cfg['opacity'] ?? 0.66);
            $ho_wid = intval($hero_overlay_cfg['width'] ?? 37);
            $ho_off = max(-150, min(150, intval($hero_overlay_cfg['offset_left'] ?? -74)));
            $ho_blr = intval($hero_overlay_cfg['blur'] ?? 2);
            $ho_bg  = htmlspecialchars($hero_slides[0]['bg'] ?? 'uploads/cms/slide_0.jpg');
          ?>
          <div id="heroOverlayLivePreview" style="position:relative; height:92px; border-radius:12px; overflow:hidden; margin-bottom:1.1rem; background:url('../<?php echo $ho_bg; ?>') center/cover no-repeat; border:1px solid var(--dt-border);">
            <div id="heroOverlayPreviewMask" style="position:absolute; inset:0; background:linear-gradient(105deg, rgba(16,12,8,<?php echo $ho_op; ?>) 0%, rgba(16,12,8,<?php echo $ho_op * 0.45; ?>) <?php echo $ho_wid; ?>%, rgba(16,12,8,0) <?php echo min(100, $ho_wid + 20); ?>%);"></div>
            <div style="position:relative; z-index:2; height:100%; display:flex; flex-direction:column; justify-content:center; padding-left:24px; color:#FFF; font-family:var(--font-display); font-weight:700; line-height:1.15; font-size:1.15rem;">
              <span>PURE WHEAT,</span>
              <span style="color:#FF6B6B;">PURE TRUST.</span>
            </div>
          </div>
          <div class="row g-4 align-items-end">
            <div class="col-md-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-bold small mb-0">Gradient Opacity</label>
                <span class="badge bg-dark" id="heroOverlayOpacityBadge"><?php echo number_format($ho_op, 2); ?></span>
              </div>
              <input type="range" class="form-range" min="0.10" max="0.95" step="0.01" id="heroOverlayOpacity" value="<?php echo $ho_op; ?>" oninput="updateHeroOverlayPreview()">
            </div>
            <div class="col-md-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-bold small mb-0">Gradient Width (%)</label>
                <span class="badge bg-dark" id="heroOverlayWidthBadge"><?php echo $ho_wid; ?>%</span>
              </div>
              <input type="range" class="form-range" min="15" max="85" step="1" id="heroOverlayWidth" value="<?php echo $ho_wid; ?>" oninput="updateHeroOverlayPreview()">
            </div>
            <div class="col-md-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-bold small mb-0">Text Left Offset</label>
                <span class="badge bg-dark" id="heroOverlayOffsetBadge"><?php echo $ho_off; ?> px</span>
              </div>
              <input type="range" class="form-range" min="-150" max="150" step="1" id="heroOverlayOffsetLeft" value="<?php echo $ho_off; ?>" oninput="updateHeroOverlayPreview()">
            </div>
            <div class="col-md-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <label class="form-label fw-bold small mb-0">Glass Blur (Premium)</label>
                <span class="badge bg-dark" id="heroOverlayBlurBadge"><?php echo $ho_blr; ?> px</span>
              </div>
              <input type="range" class="form-range" min="0" max="12" step="1" id="heroOverlayBlur" value="<?php echo $ho_blr; ?>" oninput="updateHeroOverlayPreview()">
            </div>
          </div>
          <div class="mt-3">
            <button class="dt-action-btn" style="background: var(--dt-gold); color: #FFF; border-color: var(--dt-gold);" onclick="saveHeroOverlaySettings()">
              <i class="ri-save-line"></i> Save Gradient &amp; Layout
            </button>
          </div>
        </div>

        <!-- Part B: 4 Heritage Trust Pillars (Direct 4-Column Grid) -->
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ti ti-shield-check"></i> Sub-Section: 4 Heritage Trust Pillars Bar</span>
              <h3 class="dt-admin-card-title mt-2">Direct Trust Pillars Editor (4 Cards Under Hero)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="savePillarsSection()">
              <i class="ri-save-line"></i> Save Heritage Pillars
            </button>
          </div>

          <div class="row g-3">
            <?php foreach ($sec_pillars as $i => $pil): ?>
            <div class="col-md-6 col-lg-3">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
                  <span class="badge bg-warning text-dark fw-bold">Pillar #<?php echo ($i + 1); ?></span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Tabler Icon Class</label>
                  <input type="text" class="form-control" id="pillarIcon_<?php echo $i; ?>" value="<?php echo htmlspecialchars($pil['icon']); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Headline *</label>
                  <input type="text" class="form-control" id="pillarTitle_<?php echo $i; ?>" value="<?php echo htmlspecialchars($pil['title']); ?>" required>
                </div>
                <div>
                  <label class="form-label">Sub-caption *</label>
                  <input type="text" class="form-control" id="pillarSub_<?php echo $i; ?>" value="<?php echo htmlspecialchars($pil['sub']); ?>" required>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="savePillarsSection()">
              <i class="ri-save-line"></i> Save Heritage Pillars
            </button>
          </div>
        </div>

      </div>

      <!-- ====================================================================
           SECTION 2: PRODUCT CATEGORY SHOWCASE (3x2 Grid + PNGs + Section BG)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-products">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ti ti-layout-grid"></i> Section 2: Product Collection</span>
              <h3 class="dt-admin-card-title mt-2">6 Product Categories, Transparent PNGs &amp; Section Background</h3>
              <p class="text-muted small mb-0">Upload transparent PNG product compositions for each card, upload the section background image, and manage category titles, order, URLs, and active status.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <a href="products-cms.php" class="dt-action-btn">
                <i class="ri-store-2-line"></i> Manage Products Catalog
              </a>
              <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductCategories()">
                <i class="ri-save-line"></i> Save 6-Category Grid
              </button>
            </div>
          </div>

          <!-- Section Header & Custom Background Image -->
          <div class="row g-3 mb-4">
            <div class="col-lg-8">
              <div class="dt-direct-card p-3 h-100">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Small Label *</label>
                    <input type="text" class="form-control" id="prodCatEyebrow" value="<?php echo htmlspecialchars($sec_prod_cats['eyebrow'] ?? 'OUR PRODUCT COLLECTION'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline (हिंदी) *</label>
                    <input type="text" class="form-control" id="prodCatTagline" value="<?php echo htmlspecialchars($sec_prod_cats['tagline'] ?? 'हर जरूरत के लिए, Double Trishul का भरोसा।'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Main Heading Part 1 *</label>
                    <input type="text" class="form-control" id="prodCatTitle1" value="<?php echo htmlspecialchars($sec_prod_cats['title_1'] ?? 'GOOD FOOD FOR'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Main Heading Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="prodCatTitle2" value="<?php echo htmlspecialchars($sec_prod_cats['title_2'] ?? 'EVERY KITCHEN'); ?>">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Supporting Description *</label>
                    <textarea class="form-control" id="prodCatDescription" rows="2"><?php echo htmlspecialchars($sec_prod_cats['description'] ?? 'Explore our range of everyday food essentials, carefully selected and processed to bring quality and convenience to your kitchen.'); ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-4">
              <div class="dt-direct-card p-3 h-100">
                <label class="form-label fw-bold">Section Background Image (Optional)</label>
                <div class="dt-upload-box" onclick="triggerFileInput(this)">
                  <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                  <div class="dt-upload-preview-wrap" style="height: 138px; background: #F7F3EA;">
                    <?php if (!empty($sec_prod_cats['bg_image'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($sec_prod_cats['bg_image'])); ?>" class="dt-upload-preview-img" alt="Section Background">
                    <?php else: ?>
                      <div class="dt-upload-placeholder">
                        <i class="ri-image-2-line text-warning" style="font-size: 2rem;"></i>
                        <span class="small">Upload Custom Grain Background</span>
                      </div>
                    <?php endif; ?>
                  </div>
                  <input type="hidden" id="prodCatBgImage" value="<?php echo htmlspecialchars($sec_prod_cats['bg_image'] ?? ''); ?>">
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'cat-bg')">
                  <div class="dt-upload-actions" onclick="event.stopPropagation();">
                    <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                      <i class="ri-image-add-line"></i> Choose BG
                    </button>
                    <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                      <i class="ri-close-line"></i> Remove
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- 6 Category Cards Editor (3x2 Grid) -->
          <div class="row g-3" id="prodCategoryCardsContainer">
            <?php foreach ($sec_prod_cats['items'] as $c_idx => $c_item):
              $ckey = $c_item['key'] ?? ('cat_' . ($c_idx + 1));
              $c_order = intval($c_item['sort_order'] ?? ($c_idx + 1));
              $c_active = (($c_item['is_active'] ?? '1') !== '0');
              $c_url = !empty($c_item['target_url']) ? $c_item['target_url'] : ('products.php?category=' . urlencode($ckey) . '#catalog');
            ?>
            <div class="col-lg-4 col-md-6 prod-cat-card-editor" data-cat-key="<?php echo htmlspecialchars($ckey); ?>" data-cat-icon="<?php echo htmlspecialchars($c_item['icon'] ?? 'ti ti-package'); ?>">
              <div class="dt-direct-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom gap-2">
                  <strong class="text-dark"><span class="text-danger"><?php echo str_pad((string)($c_idx + 1), 2, '0', STR_PAD_LEFT); ?>.</span> <?php echo htmlspecialchars($c_item['title'] ?? ''); ?></strong>
                  <div class="form-check form-switch mb-0">
                    <input class="form-check-input prod-cat-active" type="checkbox" role="switch" <?php echo $c_active ? 'checked' : ''; ?> title="Active / Inactive">
                  </div>
                </div>

                <!-- Category Poster Upload Dropzone -->
                <div class="mb-3">
                  <label class="form-label fw-bold">Category Poster Image (960×1200 · 4:5)</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 170px; background: #faf6ee;">
                      <?php if (!empty($c_item['cover_img'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($c_item['cover_img'])); ?>" class="dt-upload-preview-img" style="object-fit: contain; padding: 6px;" alt="Category Poster">
                      <?php else: ?>
                        <div class="dt-upload-placeholder">
                          <i class="ri-image-add-line text-danger" style="font-size: 2rem;"></i>
                          <span>Upload 4:5 Poster Image</span>
                        </div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" class="prod-cat-cover" value="<?php echo htmlspecialchars($c_item['cover_img'] ?? ''); ?>">
                    <input type="file" accept="image/png,image/webp,image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'cat-png')">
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

                <div class="row g-2 mb-2">
                  <div class="col-8">
                    <label class="form-label fw-bold">Category Title *</label>
                    <input type="text" class="form-control prod-cat-title" value="<?php echo htmlspecialchars($c_item['title'] ?? ''); ?>" required>
                  </div>
                  <div class="col-4">
                    <label class="form-label fw-bold">Order *</label>
                    <input type="number" min="1" max="12" class="form-control prod-cat-order" value="<?php echo $c_order; ?>" required>
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label fw-bold">Hindi Title (Optional)</label>
                  <input type="text" class="form-control prod-cat-hindi" value="<?php echo htmlspecialchars($c_item['hindi_title'] ?? ''); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label fw-bold">Supporting Description (1 Short Line) *</label>
                  <input type="text" class="form-control prod-cat-desc" value="<?php echo htmlspecialchars($c_item['desc'] ?? ''); ?>" required>
                </div>
                <div>
                  <label class="form-label fw-bold">Category URL / Slug Link *</label>
                  <input type="text" class="form-control prod-cat-url" value="<?php echo htmlspecialchars($c_url); ?>" required>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveProductCategories()">
              <i class="ri-save-line"></i> Save 6-Category Grid
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 3: MANUFACTURING & QUALITY (Brand-Wide FMCG Section)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-milling">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-shield-check-line"></i> Section 3: Brand Quality</span>
              <h3 class="dt-admin-card-title mt-2">Manufacturing &amp; Quality (All Kitchen Essentials)</h3>
              <p class="text-muted small mb-0">Manage section visibility, brand-wide quality narrative, 3 highlight cards, and editorial photograph.</p>
            </div>
            <div class="d-flex align-items-center gap-3 flex-wrap">
              <div class="form-check form-switch mb-0 px-3 py-2 bg-white rounded-pill border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
                <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="millingIsVisible" <?php echo (($sec_milling['is_visible'] ?? '1') !== '0') ? 'checked' : ''; ?>>
                <label class="form-check-label fw-bold small text-dark" for="millingIsVisible">Show Section on Homepage</label>
              </div>
              <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveMillingStory()">
                <i class="ri-save-line"></i> Save Quality Section
              </button>
            </div>
          </div>

          <div class="row g-4 align-items-start">
            <!-- Left Column: Quality Copy & 3 Highlight Cards -->
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-danger"><i class="ri-edit-2-line me-1"></i> Left Content</span>
                    <strong class="text-dark">Section Header &amp; Brand Narrative</strong>
                  </div>
                  <span class="badge bg-light text-muted border">Live Sync Active</span>
                </div>

                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Section Label (Small Uppercase) *</label>
                    <input type="text" class="form-control" id="millingEyebrow" value="<?php echo htmlspecialchars($sec_milling['eyebrow'] ?? 'QUALITY YOU CAN TRUST'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline (हिंदी) *</label>
                    <input type="text" class="form-control" id="millingTagline" value="<?php echo htmlspecialchars($sec_milling['tagline'] ?? 'हर उत्पाद में गुणवत्ता, हर पैक में भरोसा।'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Main Heading Part 1 *</label>
                    <input type="text" class="form-control" id="millingTitle1" value="<?php echo htmlspecialchars($sec_milling['title_1'] ?? 'QUALITY BEHIND'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Main Heading Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="millingTitle2" value="<?php echo htmlspecialchars($sec_milling['title_2'] ?? 'EVERY PRODUCT'); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Description Paragraph 1 *</label>
                    <textarea class="form-control" id="millingP1" rows="3" required><?php echo htmlspecialchars($sec_milling['p1'] ?? 'At Double Trishul, we believe good food starts with good quality. From selecting the right ingredients to careful processing and packaging, every step matters.'); ?></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Description Paragraph 2 (Optional)</label>
                    <textarea class="form-control" id="millingP2" rows="2"><?php echo htmlspecialchars($sec_milling['p2'] ?? 'We bring together a range of everyday food essentials made for the needs of every kitchen.'); ?></textarea>
                  </div>
                </div>

                <!-- 3 Quality Highlight Cards -->
                <div class="mt-4 pt-3 border-top">
                  <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="badge bg-warning text-dark"><i class="ri-list-check-2 me-1"></i> Quality Highlights</span>
                    <strong class="text-dark small">3 Compact Quality-Highlight Cards</strong>
                  </div>
                  <div class="row g-3">
                    <div class="col-12">
                      <div class="p-3 bg-white rounded-3 border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
                        <div class="fw-bold text-danger mb-2 small"><i class="ri-seedling-line me-1"></i> Highlight Card 1</div>
                        <div class="row g-2">
                          <div class="col-md-5">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" id="millingCard1Title" value="<?php echo htmlspecialchars($sec_milling['card1_title'] ?? 'Carefully Selected Ingredients'); ?>" required>
                          </div>
                          <div class="col-md-7">
                            <label class="form-label">Description *</label>
                            <input type="text" class="form-control" id="millingCard1Desc" value="<?php echo htmlspecialchars($sec_milling['card1_desc'] ?? 'Quality starts with choosing the right raw materials.'); ?>" required>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="p-3 bg-white rounded-3 border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
                        <div class="fw-bold text-danger mb-2 small"><i class="ri-settings-4-line me-1"></i> Highlight Card 2</div>
                        <div class="row g-2">
                          <div class="col-md-5">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" id="millingCard2Title" value="<?php echo htmlspecialchars($sec_milling['card2_title'] ?? 'Thoughtful Processing'); ?>" required>
                          </div>
                          <div class="col-md-7">
                            <label class="form-label">Description *</label>
                            <input type="text" class="form-control" id="millingCard2Desc" value="<?php echo htmlspecialchars($sec_milling['card2_desc'] ?? 'Every product follows its relevant processing requirements.'); ?>" required>
                          </div>
                        </div>
                      </div>
                    </div>
                    <div class="col-12">
                      <div class="p-3 bg-white rounded-3 border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
                        <div class="fw-bold text-danger mb-2 small"><i class="ri-archive-line me-1"></i> Highlight Card 3</div>
                        <div class="row g-2">
                          <div class="col-md-5">
                            <label class="form-label">Title *</label>
                            <input type="text" class="form-control" id="millingCard3Title" value="<?php echo htmlspecialchars($sec_milling['card3_title'] ?? 'Quality Checked Packaging'); ?>" required>
                          </div>
                          <div class="col-md-7">
                            <label class="form-label">Description *</label>
                            <input type="text" class="form-control" id="millingCard3Desc" value="<?php echo htmlspecialchars($sec_milling['card3_desc'] ?? 'Products are packed with care before reaching your kitchen.'); ?>" required>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>

            <!-- Right Column: Editorial Food Photograph Dropzone -->
            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-warning text-dark"><i class="ri-image-line me-1"></i> Right Editorial Photo</span>
                    <strong class="text-dark">Multi-Category Food Visual</strong>
                  </div>
                </div>

                <!-- Main Section Photo Upload Dropzone -->
                <div class="mb-3">
                  <label class="form-label fw-bold">Main Section Photograph (Upload / Preview) *</label>
                  <div class="dt-upload-box" onclick="triggerFileInput(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 220px;">
                      <?php if (!empty($sec_milling['img_url'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($sec_milling['img_url'])); ?>" class="dt-upload-preview-img" alt="Manufacturing & Quality">
                      <?php else: ?>
                        <div class="dt-upload-placeholder">
                          <i class="ri-image-add-line text-danger" style="font-size: 2.2rem;"></i>
                          <span class="mt-1">Click or Drag &amp; Drop Editorial Food Photo</span>
                        </div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="millingImgUrl" value="<?php echo htmlspecialchars($sec_milling['img_url'] ?? 'uploads/cms/quality-everyday-essentials.jpg'); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'quality')">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Choose Photo
                      </button>
                      <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                        <i class="ri-close-line"></i> Remove
                      </button>
                    </div>
                  </div>
                  <div class="form-text small text-muted mt-1">Recommended: Natural multi-category food styling (Atta, Dal, Besan, Poha, Pasta &amp; Soya Chunks).</div>
                </div>

                <div>
                  <label class="form-label fw-bold">Image Alt Description (SEO &amp; Accessibility)</label>
                  <textarea class="form-control" id="millingImgAlt" rows="2"><?php echo htmlspecialchars($sec_milling['img_alt'] ?? 'Double Trishul everyday food essentials including wheat flour, grains, dal, besan, poha, pasta, macaroni and soya chunks'); ?></textarea>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveMillingStory()">
              <i class="ri-save-line"></i> Save Quality Section
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 4: MORE TO EXPLORE (Everyday Kitchen Portfolio - 3 Editorial Cards)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-anatomy">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-restaurant-2-line"></i> Section 4: More to Explore</span>
              <h3 class="dt-admin-card-title mt-2">More Choices for Every Kitchen (3 Editorial Cards + Highlights)</h3>
              <p class="text-muted small mb-0">Manage section label, heading, Hindi tagline, 3 category-inspired editorial cards with photos, and bottom 3 brand highlights.</p>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAnatomySection()">
              <i class="ri-save-line"></i> Save Explore Section
            </button>
          </div>

          <!-- Section Header Texts -->
          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Small Label *</label>
              <input type="text" class="form-control" id="anatEyebrow" value="<?php echo htmlspecialchars($sec_anatomy['eyebrow'] ?? 'MORE TO EXPLORE'); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Main Heading Part 1 &amp; 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="anatTitle1" value="<?php echo htmlspecialchars($sec_anatomy['title_1'] ?? 'MORE CHOICES FOR'); ?>">
                <input type="text" class="form-control" id="anatTitle2" value="<?php echo htmlspecialchars($sec_anatomy['title_2'] ?? 'EVERY KITCHEN'); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Hindi Tagline *</label>
              <input type="text" class="form-control" id="anatTagline" value="<?php echo htmlspecialchars($sec_anatomy['tagline'] ?? 'हर रसोई की जरूरत, एक ही ब्रांड के साथ।'); ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Section Description Paragraph *</label>
              <textarea class="form-control" id="anatDesc" rows="2"><?php echo htmlspecialchars($sec_anatomy['desc'] ?? 'Double Trishul brings together everyday food essentials for different tastes, recipes and cooking needs. From traditional kitchen staples to versatile food products, explore a range made for everyday meals.'); ?></textarea>
            </div>
          </div>

          <!-- 3 Editorial Cards -->
          <div class="row g-3 mb-4">
            <?php
              $exp_card_defaults = [
                  1 => [
                      'badge' => 'Card 01',
                      'num'   => '01',
                      'icon'  => 'house',
                      'title' => 'MADE FOR EVERYDAY MOMENTS',
                      'hindi' => 'हर दिन के खास पलों के लिए।',
                      'desc'  => 'Good food brings families together. We believe everyday meals deserve care, quality and a little tradition.',
                      'img'   => 'uploads/cms/explore-everyday-essentials.jpg',
                  ],
                  2 => [
                      'badge' => 'Card 02',
                      'num'   => '02',
                      'icon'  => 'shield-check',
                      'title' => 'QUALITY IN EVERY STEP',
                      'hindi' => 'हर कदम पर गुणवत्ता का ध्यान।',
                      'desc'  => 'From choosing ingredients to careful processing and packaging, we value quality at every stage.',
                      'img'   => 'uploads/cms/explore-made-for-recipe.jpg',
                  ],
                  3 => [
                      'badge' => 'Card 03',
                      'num'   => '03',
                      'icon'  => 'heart-handshake',
                      'title' => 'A PART OF YOUR KITCHEN',
                      'hindi' => 'हर परिवार के साथ, हर दिन।',
                      'desc'  => 'Built around the traditions of Indian kitchens, Double Trishul brings everyday food essentials closer to families.',
                      'img'   => 'uploads/cms/explore-more-ways.jpg',
                  ],
              ];
              for ($ci = 1; $ci <= 3; $ci++):
                $cdef = $exp_card_defaults[$ci];
                $c_img = $sec_anatomy["card{$ci}_img"] ?? $cdef['img'];
            ?>
            <div class="col-md-4">
              <div class="dt-direct-card">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                  <div>
                    <span class="badge <?php echo $ci === 2 ? 'bg-danger text-white' : 'bg-warning text-dark'; ?> fw-bold me-1"><?php echo $cdef['badge']; ?></span>
                    <strong class="text-dark">Editorial Card <?php echo $ci; ?></strong>
                  </div>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold small">Card Photograph *</label>
                  <div class="dt-upload-box" style="min-height: 150px;">
                    <div class="dt-upload-preview-wrap">
                      <?php if (!empty($c_img)): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($c_img)); ?>" class="dt-upload-preview-img" alt="Card <?php echo $ci; ?> Photo">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-image-add-line fs-3"></i><span class="small">Upload Food Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="exploreCard<?php echo $ci; ?>Img" value="<?php echo htmlspecialchars($c_img); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'explore<?php echo $ci; ?>')">
                    <div class="dt-upload-actions">
                      <button type="button" class="dt-upload-btn" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click()"><i class="ri-upload-2-line"></i> Upload</button>
                      <button type="button" class="dt-upload-btn is-clear" onclick="clearUploadedImage(this)"><i class="ri-delete-bin-line"></i> Clear</button>
                    </div>
                  </div>
                </div>
                <div class="row g-2 mb-2">
                  <div class="col-4">
                    <label class="form-label small">Number</label>
                    <input type="text" class="form-control form-control-sm" id="exploreCard<?php echo $ci; ?>Num" value="<?php echo htmlspecialchars($sec_anatomy["card{$ci}_num"] ?? $cdef['num']); ?>">
                  </div>
                  <div class="col-8">
                    <label class="form-label small">Lucide Icon</label>
                    <input type="text" class="form-control form-control-sm" id="exploreCard<?php echo $ci; ?>Icon" value="<?php echo htmlspecialchars($sec_anatomy["card{$ci}_icon"] ?? $cdef['icon']); ?>">
                  </div>
                </div>
                <div class="mb-2">
                  <label class="form-label">Card Heading *</label>
                  <input type="text" class="form-control" id="exploreCard<?php echo $ci; ?>Title" value="<?php echo htmlspecialchars($sec_anatomy["card{$ci}_title"] ?? $cdef['title']); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Hindi Tagline (हिंदी) *</label>
                  <input type="text" class="form-control" id="exploreCard<?php echo $ci; ?>Hindi" value="<?php echo htmlspecialchars($sec_anatomy["card{$ci}_hindi"] ?? $cdef['hindi']); ?>">
                </div>
                <div>
                  <label class="form-label">Card Description *</label>
                  <textarea class="form-control" id="exploreCard<?php echo $ci; ?>Desc" rows="3"><?php echo htmlspecialchars($sec_anatomy["card{$ci}_desc"] ?? $cdef['desc']); ?></textarea>
                </div>
              </div>
            </div>
            <?php endfor; ?>
          </div>

          <!-- Bottom 3 Brand Highlights Strip -->
          <div class="row g-3">
            <?php
              $exp_strip_defaults = [
                  1 => ['icon' => 'wheat', 'title' => 'Multiple Categories', 'sub' => 'Everyday Food Range'],
                  2 => ['icon' => 'cooking-pot', 'title' => 'Everyday Cooking', 'sub' => 'For Different Recipes'],
                  3 => ['icon' => 'users', 'title' => 'For Every Family', 'sub' => 'Made for Daily Needs'],
              ];
              for ($si = 1; $si <= 3; $si++):
                $sdef = $exp_strip_defaults[$si];
            ?>
            <div class="col-md-4">
              <div class="dt-direct-card">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                  <strong class="text-dark small">Bottom Highlight <?php echo $si; ?></strong>
                  <span class="badge bg-light text-dark border">Lucide Icon</span>
                </div>
                <div class="mb-2">
                  <label class="form-label small">Lucide Icon Name (e.g. wheat, cooking-pot, users)</label>
                  <input type="text" class="form-control form-control-sm" id="exploreStrip<?php echo $si; ?>Icon" value="<?php echo htmlspecialchars($sec_anatomy["strip{$si}_icon"] ?? $sdef['icon']); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label small">Highlight Title</label>
                  <input type="text" class="form-control form-control-sm" id="exploreStrip<?php echo $si; ?>Title" value="<?php echo htmlspecialchars($sec_anatomy["strip{$si}_title"] ?? $sdef['title']); ?>">
                </div>
                <div>
                  <label class="form-label small">Highlight Subtitle</label>
                  <input type="text" class="form-control form-control-sm" id="exploreStrip<?php echo $si; ?>Sub" value="<?php echo htmlspecialchars($sec_anatomy["strip{$si}_sub"] ?? $sdef['sub']); ?>">
                </div>
              </div>
            </div>
            <?php endfor; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAnatomySection()">
              <i class="ri-save-line"></i> Save Explore Section
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 5: BRAND HERITAGE & COMPANY STORY (Direct 2-Col + Journey Strip)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-pledge">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-award-fill"></i> Section 5: Our Legacy</span>
              <h3 class="dt-admin-card-title mt-2">Our Legacy &amp; Company Story (2-Column Editorial)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="savePledgeStory()">
              <i class="ri-save-line"></i> Save Brand Story
            </button>
          </div>

          <div class="row g-4">
            <!-- Left Column: Heritage Photograph & Alt Text -->
            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                  <span class="badge bg-danger"><i class="ri-image-2-line me-1"></i> Left Column: 4:3 Heritage Photo</span>
                </div>
                <div class="mb-3">
                  <label class="form-label fw-bold">Brand Heritage Photograph *</label>
                  <div class="dt-upload-box" style="min-height: 220px;">
                    <div class="dt-upload-preview-wrap">
                      <?php if (!empty($sec_pledge['img_url'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($sec_pledge['img_url'])); ?>" class="dt-upload-preview-img" alt="Brand Heritage Preview">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-image-add-line fs-3"></i><span class="small">Upload 4:3 Heritage Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="pledgeImgUrl" value="<?php echo htmlspecialchars($sec_pledge['img_url'] ?? 'uploads/cms/brand-heritage-agra.jpg'); ?>">
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'pledge')">
                    <div class="dt-upload-actions">
                      <button type="button" class="dt-upload-btn" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click()"><i class="ri-upload-2-line"></i> Upload</button>
                      <button type="button" class="dt-upload-btn is-clear" onclick="clearUploadedImage(this)"><i class="ri-delete-bin-line"></i> Clear</button>
                    </div>
                  </div>
                </div>
                <div>
                  <label class="form-label fw-bold">Descriptive Image Alt Text *</label>
                  <textarea class="form-control" id="pledgeImgAlt" rows="2"><?php echo htmlspecialchars($sec_pledge['img_alt'] ?? 'Double Trishul food artisan inspecting Indian kitchen staples in a sunlit Agra heritage workshop'); ?></textarea>
                </div>
              </div>
            </div>

            <!-- Right Column: Brand Heritage Editorial Copy -->
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                  <span class="badge bg-warning text-dark"><i class="ri-government-line me-1"></i> Right Column: Brand Story</span>
                </div>
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Section Label *</label>
                    <input type="text" class="form-control" id="storyEyebrow" value="<?php echo htmlspecialchars($sec_pledge['story_eyebrow'] ?? 'OUR LEGACY · 45+ YEARS'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline *</label>
                    <input type="text" class="form-control" id="storyTagline" value="<?php echo htmlspecialchars($sec_pledge['story_tagline'] ?? 'परंपरा से जुड़ा सफर, हर पीढ़ी के साथ बढ़ता भरोसा।'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1 *</label>
                    <input type="text" class="form-control" id="storyTitle1" value="<?php echo htmlspecialchars($sec_pledge['story_title_1'] ?? 'A JOURNEY ROOTED IN TRUST,'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Red Accent) *</label>
                    <input type="text" class="form-control" id="storyTitle2" value="<?php echo htmlspecialchars($sec_pledge['story_title_2'] ?? 'GROWING WITH EVERY GENERATION'); ?>">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Paragraph 1 *</label>
                    <textarea class="form-control" id="storyP1" rows="3"><?php echo htmlspecialchars($sec_pledge['story_p1'] ?? ''); ?></textarea>
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Paragraph 2 *</label>
                    <textarea class="form-control" id="storyP2" rows="2"><?php echo htmlspecialchars($sec_pledge['story_p2'] ?? ''); ?></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">CTA Button Text</label>
                    <input type="text" class="form-control" id="pledgeCtaText" value="<?php echo htmlspecialchars($sec_pledge['cta_text'] ?? 'Explore Our Story'); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">CTA Link URL</label>
                    <input type="text" class="form-control" id="pledgeCtaUrl" value="<?php echo htmlspecialchars($sec_pledge['cta_url'] ?? 'about-us.php'); ?>">
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="savePledgeStory()">
              <i class="ri-save-line"></i> Save Brand Heritage
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 6: WHY DOUBLE TRISHUL (Purity Standards - Direct 3-Card Grid)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-whyus">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-scales-3-line"></i> Section 6: Standards</span>
              <h3 class="dt-admin-card-title mt-2">Why Double Trishul — 3 Purity Pillar Cards</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveWhyUsSection()">
              <i class="ri-save-line"></i> Save Purity Standards
            </button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="whyEyebrow" value="<?php echo htmlspecialchars($sec_whyus['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label">Headline Part 1 & 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="whyTitle1" value="<?php echo htmlspecialchars($sec_whyus['title_1']); ?>">
                <input type="text" class="form-control" id="whyTitle2" value="<?php echo htmlspecialchars($sec_whyus['title_2']); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label">Hindi Tagline *</label>
              <input type="text" class="form-control" id="whyTagline" value="<?php echo htmlspecialchars($sec_whyus['tagline']); ?>">
            </div>
            <div class="col-12">
              <label class="form-label">Introduction Paragraph *</label>
              <textarea class="form-control" id="whyDesc" rows="2"><?php echo htmlspecialchars($sec_whyus['desc'] ?? ''); ?></textarea>
            </div>
          </div>

          <div class="row g-3">
            <div class="col-md-4">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
                  <span class="badge bg-danger">Quality Card 01</span>
                </div>
                <label class="form-label">Card 1 Badge Tag</label>
                <input type="text" class="form-control mb-2" id="whyCard1Badge" value="<?php echo htmlspecialchars($sec_whyus['card1_badge']); ?>">
                <label class="form-label">Card 1 Title *</label>
                <input type="text" class="form-control mb-2" id="whyCard1Title" value="<?php echo htmlspecialchars($sec_whyus['card1_title']); ?>">
                <label class="form-label">Card 1 Description *</label>
                <textarea class="form-control" id="whyCard1Desc" rows="4"><?php echo htmlspecialchars($sec_whyus['card1_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-md-4">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
                  <span class="badge bg-danger">Quality Card 02</span>
                </div>
                <label class="form-label">Card 2 Badge Tag</label>
                <input type="text" class="form-control mb-2" id="whyCard2Badge" value="<?php echo htmlspecialchars($sec_whyus['card2_badge']); ?>">
                <label class="form-label">Card 2 Title *</label>
                <input type="text" class="form-control mb-2" id="whyCard2Title" value="<?php echo htmlspecialchars($sec_whyus['card2_title']); ?>">
                <label class="form-label">Card 2 Description *</label>
                <textarea class="form-control" id="whyCard2Desc" rows="4"><?php echo htmlspecialchars($sec_whyus['card2_desc']); ?></textarea>
              </div>
            </div>
            <div class="col-md-4">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
                  <span class="badge bg-danger">Quality Card 03</span>
                </div>
                <label class="form-label">Card 3 Badge Tag</label>
                <input type="text" class="form-control mb-2" id="whyCard3Badge" value="<?php echo htmlspecialchars($sec_whyus['card3_badge']); ?>">
                <label class="form-label">Card 3 Title *</label>
                <input type="text" class="form-control mb-2" id="whyCard3Title" value="<?php echo htmlspecialchars($sec_whyus['card3_title']); ?>">
                <label class="form-label">Card 3 Description *</label>
                <textarea class="form-control" id="whyCard3Desc" rows="4"><?php echo htmlspecialchars($sec_whyus['card3_desc']); ?></textarea>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveWhyUsSection()">
              <i class="ri-save-line"></i> Save Purity Standards
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 7: PREMIUM RANGE SHOWCASE (Full-Width Banner + Premium Slider)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-process">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-vip-crown-line"></i> Section 7: Premium Showcase</span>
              <h3 class="dt-admin-card-title mt-2">Premium Range Banner &amp; Horizontal Slider</h3>
              <p class="text-muted small mb-0">Upload dedicated desktop (1920&times;600) &amp; mobile (750&times;900) banners, edit slider header copy, and curate Premium Range products.</p>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="savePremiumShowcase()">
              <i class="ri-save-line"></i> Save Premium Showcase
            </button>
          </div>

          <div class="row g-4 mb-4">
            <div class="col-md-7">
              <div class="dt-direct-card p-3">
                <label class="form-label fw-bold">Desktop Banner Image (1920 &times; 600 px · 16:5)</label>
                <div class="dt-upload-box" style="min-height: 170px;">
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($sec_premium_showcase['banner_desktop'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($sec_premium_showcase['banner_desktop'])); ?>" class="dt-upload-preview-img" alt="Desktop Banner Preview">
                    <?php else: ?>
                      <div class="dt-upload-placeholder"><i class="ri-image-add-line fs-3"></i><span class="small">Upload 1920&times;600 Desktop Banner</span></div>
                    <?php endif; ?>
                  </div>
                  <input type="hidden" id="premBannerDesktop" value="<?php echo htmlspecialchars($sec_premium_showcase['banner_desktop'] ?? ''); ?>">
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'prem-banner-desktop')">
                  <div class="dt-upload-actions">
                    <button type="button" class="dt-upload-btn" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click()"><i class="ri-upload-2-line"></i> Upload</button>
                    <button type="button" class="dt-upload-btn is-clear" onclick="clearUploadedImage(this)"><i class="ri-delete-bin-line"></i> Clear</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-5">
              <div class="dt-direct-card p-3">
                <label class="form-label fw-bold">Mobile Banner Image (~750 &times; 900 px)</label>
                <div class="dt-upload-box" style="min-height: 170px;">
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($sec_premium_showcase['banner_mobile'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($sec_premium_showcase['banner_mobile'])); ?>" class="dt-upload-preview-img" alt="Mobile Banner Preview">
                    <?php else: ?>
                      <div class="dt-upload-placeholder"><i class="ri-smartphone-line fs-3"></i><span class="small">Upload 750&times;900 Mobile Banner</span></div>
                    <?php endif; ?>
                  </div>
                  <input type="hidden" id="premBannerMobile" value="<?php echo htmlspecialchars($sec_premium_showcase['banner_mobile'] ?? ''); ?>">
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'prem-banner-mobile')">
                  <div class="dt-upload-actions">
                    <button type="button" class="dt-upload-btn" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click()"><i class="ri-upload-2-line"></i> Upload</button>
                    <button type="button" class="dt-upload-btn is-clear" onclick="clearUploadedImage(this)"><i class="ri-delete-bin-line"></i> Clear</button>
                  </div>
                </div>
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Banner Alt Text</label>
              <input type="text" class="form-control" id="premBannerAlt" value="<?php echo htmlspecialchars($sec_premium_showcase['banner_alt'] ?? 'Double Trishul Premium Range Banner'); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Section Label *</label>
              <input type="text" class="form-control" id="premEyebrow" value="<?php echo htmlspecialchars($sec_premium_showcase['eyebrow'] ?? 'OUR PREMIUM COLLECTION'); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Heading Part 1 &amp; 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="premTitle1" value="<?php echo htmlspecialchars($sec_premium_showcase['title_1'] ?? 'A LITTLE EXTRA,'); ?>">
                <input type="text" class="form-control" id="premTitle2" value="<?php echo htmlspecialchars($sec_premium_showcase['title_2'] ?? 'A LOT MORE QUALITY.'); ?>">
              </div>
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Slider Description *</label>
              <textarea class="form-control" id="premDesc" rows="2"><?php echo htmlspecialchars($sec_premium_showcase['desc'] ?? 'Explore our specially selected collection, bringing together products chosen for different kitchen needs and everyday cooking.'); ?></textarea>
            </div>
          </div>

          <div class="dt-direct-card p-3">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
              <div>
                <strong class="text-dark">Selected Premium Range Products (from Products Catalog)</strong>
                <div class="small text-muted">Shows products marked <code>is_premium = 1</code>. Leave all checked (or uncheck any to hide from homepage slider).</div>
              </div>
              <a href="products-cms.php" class="dt-action-btn"><i class="ri-external-link-line"></i> Manage Products</a>
            </div>
            <div class="row g-2">
              <?php
                $saved_prem_ids = !empty($sec_premium_showcase['selected_ids']) && is_array($sec_premium_showcase['selected_ids'])
                    ? array_map('intval', $sec_premium_showcase['selected_ids'])
                    : [];
                foreach ($cms_premium_products as $cpp):
                  $cid = (int)$cpp['id'];
                  $is_checked = empty($saved_prem_ids) || in_array($cid, $saved_prem_ids, true);
              ?>
              <div class="col-md-4 col-sm-6">
                <label class="d-flex align-items-center gap-2 p-2 rounded border bg-white" style="cursor:pointer;">
                  <input class="form-check-input prem-prod-check mt-0" type="checkbox" value="<?php echo $cid; ?>" <?php echo $is_checked ? 'checked' : ''; ?>>
                  <span class="small fw-semibold text-dark"><?php echo htmlspecialchars($cpp['title']); ?></span>
                </label>
              </div>
              <?php endforeach; ?>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="savePremiumShowcase()">
              <i class="ri-save-line"></i> Save Premium Showcase
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 8: HERITAGE STATS & NUMBERS (Direct 4-Card Grid)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-stats">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-bar-chart-fill"></i> Section 8: Metrics</span>
              <h3 class="dt-admin-card-title mt-2">Agra Heritage Milling Numbers (4 Counter Cards)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveStatsSection()">
              <i class="ri-save-line"></i> Save Mill Numbers
            </button>
          </div>

          <div class="row g-3">
            <?php
              $default_stat_icons = ['house', 'calendar', 'layers', 'badge-check'];
              $stat_icon_options = [
                'house'        => 'House (Families)',
                'users'        => 'Users / Families',
                'calendar'     => 'Calendar (Years)',
                'history'      => 'History / Heritage',
                'layers'       => 'Layers (Categories)',
                'package'      => 'Package / Range',
                'badge-check'  => 'Badge Check (Quality)',
                'shield-check' => 'Shield Check',
                'award'        => 'Award / Medal',
                'wheat'        => 'Grain / Harvest',
                'sparkles'     => 'Sparkles'
              ];
              foreach ($sec_stats as $i => $st):
                $cur_icon = !empty($st['icon']) ? $st['icon'] : ($default_stat_icons[$i % 4]);
            ?>
            <div class="col-md-3 col-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center gap-2 mb-2 pb-1 border-bottom">
                  <span class="badge bg-warning text-dark">Counter #<?php echo ($i + 1); ?></span>
                </div>
                <label class="form-label">Icon</label>
                <select class="form-select mb-2" id="statIcon_<?php echo $i; ?>">
                  <?php foreach ($stat_icon_options as $ic_val => $ic_lbl): ?>
                    <option value="<?php echo htmlspecialchars($ic_val); ?>" <?php echo ($cur_icon === $ic_val) ? 'selected' : ''; ?>><?php echo htmlspecialchars($ic_lbl); ?></option>
                  <?php endforeach; ?>
                  <?php if (!isset($stat_icon_options[$cur_icon])): ?>
                    <option value="<?php echo htmlspecialchars($cur_icon); ?>" selected><?php echo htmlspecialchars($cur_icon); ?></option>
                  <?php endif; ?>
                </select>
                <label class="form-label">Stat #<?php echo ($i + 1); ?> Value *</label>
                <input type="text" class="form-control mb-2" id="statNum_<?php echo $i; ?>" value="<?php echo htmlspecialchars($st['num']); ?>" required>
                <label class="form-label">English Label *</label>
                <input type="text" class="form-control mb-2" id="statLabel_<?php echo $i; ?>" value="<?php echo htmlspecialchars($st['label']); ?>" required>
                <label class="form-label">Hindi Tag *</label>
                <input type="text" class="form-control" id="statHindi_<?php echo $i; ?>" value="<?php echo htmlspecialchars($st['hindi']); ?>" required>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveStatsSection()">
              <i class="ri-save-line"></i> Save Mill Numbers
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 9: BRAND OWNERS & LEADERSHIP (Direct 3-Card Grid + Photos)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-leadership">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-user-star-line"></i> Section 9: Founders</span>
              <h3 class="dt-admin-card-title mt-2">Brand Visionaries & Agra Founders (Direct 3-Founder Cards)</h3>
            </div>
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveOwnersSection()">
              <i class="ri-save-line"></i> Save Brand Owners
            </button>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="ownerEyebrow" value="<?php echo htmlspecialchars($sec_owners['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline Part 1 & 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="ownerTitle1" value="<?php echo htmlspecialchars($sec_owners['title_1'] ?? 'MEET OUR'); ?>">
                <input type="text" class="form-control" id="ownerTitle2" value="<?php echo htmlspecialchars($sec_owners['title_2'] ?? 'BRAND OWNERS'); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Tagline *</label>
              <input type="text" class="form-control" id="ownerTagline" value="<?php echo htmlspecialchars($sec_owners['tagline']); ?>">
            </div>
            <div class="col-12">
              <label class="form-label fw-bold">Section Subtitle / Intro Description (Optional)</label>
              <input type="text" class="form-control" id="ownerDesc" value="<?php echo htmlspecialchars($sec_owners['desc'] ?? ''); ?>">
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
                      <?php if (!empty($sec_owners['owner1_photo'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($sec_owners['owner1_photo'])); ?>" class="dt-upload-preview-img" alt="Founder 1">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-user-smile-line"></i><span>Upload Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="owner1Photo" value="<?php echo htmlspecialchars($sec_owners['owner1_photo'] ?? ''); ?>">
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
                <input type="text" class="form-control mb-2" id="owner1Name" value="<?php echo htmlspecialchars($sec_owners['owner1_name']); ?>">
                <label class="form-label">Role Badge *</label>
                <input type="text" class="form-control mb-2" id="owner1Role" value="<?php echo htmlspecialchars($sec_owners['owner1_role']); ?>">
                <label class="form-label">Bio Description *</label>
                <textarea class="form-control" id="owner1Bio" rows="3"><?php echo htmlspecialchars($sec_owners['owner1_bio']); ?></textarea>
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
                      <?php if (!empty($sec_owners['owner2_photo'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($sec_owners['owner2_photo'])); ?>" class="dt-upload-preview-img" alt="Founder 2">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-user-smile-line"></i><span>Upload Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="owner2Photo" value="<?php echo htmlspecialchars($sec_owners['owner2_photo'] ?? ''); ?>">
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
                <input type="text" class="form-control mb-2" id="owner2Name" value="<?php echo htmlspecialchars($sec_owners['owner2_name']); ?>">
                <label class="form-label">Role Badge *</label>
                <input type="text" class="form-control mb-2" id="owner2Role" value="<?php echo htmlspecialchars($sec_owners['owner2_role']); ?>">
                <label class="form-label">Bio Description *</label>
                <textarea class="form-control" id="owner2Bio" rows="3"><?php echo htmlspecialchars($sec_owners['owner2_bio']); ?></textarea>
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
                      <?php if (!empty($sec_owners['owner3_photo'])): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($sec_owners['owner3_photo'])); ?>" class="dt-upload-preview-img" alt="Founder 3">
                      <?php else: ?>
                        <div class="dt-upload-placeholder"><i class="ri-user-smile-line"></i><span>Upload Photo</span></div>
                      <?php endif; ?>
                    </div>
                    <input type="hidden" id="owner3Photo" value="<?php echo htmlspecialchars($sec_owners['owner3_photo'] ?? ''); ?>">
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
                <input type="text" class="form-control mb-2" id="owner3Name" value="<?php echo htmlspecialchars($sec_owners['owner3_name']); ?>">
                <label class="form-label">Role Badge *</label>
                <input type="text" class="form-control mb-2" id="owner3Role" value="<?php echo htmlspecialchars($sec_owners['owner3_role']); ?>">
                <label class="form-label">Bio Description *</label>
                <textarea class="form-control" id="owner3Bio" rows="3"><?php echo htmlspecialchars($sec_owners['owner3_bio']); ?></textarea>
              </div>
            </div>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveOwnersSection()">
              <i class="ri-save-line"></i> Save Brand Owners
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 10: RECIPES SHOWCASE (Direct Cards & Table)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-recipes">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-restaurant-fill"></i> Section 9: Kitchen Recipes</span>
              <h3 class="dt-admin-card-title mt-2">Heritage Recipes Showcase</h3>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="dt-action-btn" onclick="saveRecipesHeader()">
                <i class="ri-save-line"></i> Save Header
              </button>
              <a href="recipes-cms.php" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);">
                <i class="ri-restaurant-line"></i> Open Full Recipes Manager Studio →
              </a>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="recipesEyebrow" value="<?php echo htmlspecialchars($sec_recipes_meta['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline Part 1 &amp; 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="recipesTitle1" value="<?php echo htmlspecialchars($sec_recipes_meta['title_1']); ?>">
                <input type="text" class="form-control" id="recipesTitle2" value="<?php echo htmlspecialchars($sec_recipes_meta['title_2']); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Tagline *</label>
              <input type="text" class="form-control" id="recipesTagline" value="<?php echo htmlspecialchars($sec_recipes_meta['tagline']); ?>">
            </div>
          </div>

          <div class="row g-3">
            <?php foreach ($recipes as $r): ?>
            <div class="col-lg-4 col-md-6">
              <div class="dt-direct-card">
                <div style="height: 130px; overflow: hidden; border-radius: 8px; margin-bottom: 0.75rem; border: 1px solid rgba(0,0,0,0.08);">
                  <img src="<?php echo htmlspecialchars($r['image_url']); ?>" alt="Recipe" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <strong class="text-dark d-block"><?php echo htmlspecialchars($r['title']); ?></strong>
                <span class="small text-danger d-block mb-1"><?php echo htmlspecialchars($r['hindi_title']); ?></span>
                <p class="small text-muted mb-2 text-truncate"><?php echo htmlspecialchars($r['description']); ?></p>
                <div class="border-top pt-2 d-flex justify-content-between align-items-center">
                  <span class="small text-muted"><?php echo htmlspecialchars($r['time_text']); ?> · <?php echo htmlspecialchars($r['servings']); ?></span>
                  <a href="recipes-cms.php" class="small text-danger text-decoration-none fw-bold">Edit in Studio →</a>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 11: HOMEMAKER REVIEWS / TESTIMONIALS (Direct Inline Cards)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-reviews">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-chat-heart-line"></i> Section 11: Testimonials</span>
              <h3 class="dt-admin-card-title mt-2">Agra Homemaker Reviews (Direct On-Page Cards)</h3>
              <p class="text-muted small mb-0">Edit quotes, names, and locations directly. Delete instantly updates database.</p>
            </div>
            <div class="d-flex gap-2">
              <button class="dt-action-btn" onclick="addDirectReview()">
                <i class="ri-add-line"></i> + Add Another Review Card
              </button>
              <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAllReviews()">
                <i class="ri-save-line"></i> Save All Reviews
              </button>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-4">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="reviewsEyebrow" value="<?php echo htmlspecialchars($sec_reviews_meta['eyebrow']); ?>">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Headline Part 1 &amp; 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="reviewsTitle1" value="<?php echo htmlspecialchars($sec_reviews_meta['title_1']); ?>">
                <input type="text" class="form-control" id="reviewsTitle2" value="<?php echo htmlspecialchars($sec_reviews_meta['title_2']); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Tagline *</label>
              <input type="text" class="form-control" id="reviewsTagline" value="<?php echo htmlspecialchars($sec_reviews_meta['tagline']); ?>">
            </div>
          </div>

          <div class="row g-3" id="directReviewsContainer">
            <?php foreach ($sec_reviews as $i => $rev): ?>
            <div class="col-md-6 direct-review-item">
              <div class="dt-direct-card">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                  <strong class="text-dark"><i class="ri-user-smile-line text-warning me-1"></i> Review #<span class="rev-num"><?php echo ($i + 1); ?></span></strong>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectReview(this)">
                    <i class="ri-delete-bin-line"></i> Delete
                  </button>
                </div>
                <div class="row g-2">
                  <div class="col-md-6">
                    <label class="form-label">Author Name *</label>
                    <input type="text" class="form-control rev-author" value="<?php echo htmlspecialchars($rev['author']); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Agra Location *</label>
                    <input type="text" class="form-control rev-location" value="<?php echo htmlspecialchars($rev['location']); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Review Quote *</label>
                    <textarea class="form-control rev-quote" rows="2" required><?php echo htmlspecialchars($rev['quote']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAllReviews()">
              <i class="ri-save-line"></i> Save All Reviews
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 12: FREQUENTLY ASKED QUESTIONS (Direct Inline FAQ Cards)
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-faqs">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-progress"><i class="ri-questionnaire-line"></i> Section 12: FAQ Accordion</span>
              <h3 class="dt-admin-card-title mt-2">Frequently Asked Questions (Direct On-Page Cards)</h3>
            </div>
            <div class="d-flex gap-2">
              <button class="dt-action-btn" onclick="addDirectFaq()">
                <i class="ri-add-line"></i> + Add Another FAQ Card
              </button>
              <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAllFaqs()">
                <i class="ri-save-line"></i> Save All FAQs
              </button>
            </div>
          </div>

          <div class="row g-3 mb-4">
            <div class="col-md-3">
              <label class="form-label fw-bold">Eyebrow Tag *</label>
              <input type="text" class="form-control" id="faqsEyebrow" value="<?php echo htmlspecialchars($sec_faqs_meta['eyebrow'] ?? 'GOT QUESTIONS?'); ?>">
            </div>
            <div class="col-md-5">
              <label class="form-label fw-bold">Headline Part 1 &amp; 2 *</label>
              <div class="input-group">
                <input type="text" class="form-control" id="faqsTitle1" value="<?php echo htmlspecialchars($sec_faqs_meta['title_1'] ?? 'FREQUENTLY ASKED'); ?>">
                <input type="text" class="form-control" id="faqsTitle2" value="<?php echo htmlspecialchars($sec_faqs_meta['title_2'] ?? 'QUESTIONS'); ?>">
              </div>
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Hindi Tagline *</label>
              <input type="text" class="form-control" id="faqsTagline" value="<?php echo htmlspecialchars($sec_faqs_meta['tagline'] ?? 'आपके सवाल, हमारे जवाब'); ?>">
            </div>
            <div class="col-md-8">
              <label class="form-label fw-bold">Supporting Description</label>
              <input type="text" class="form-control" id="faqsDesc" value="<?php echo htmlspecialchars($sec_faqs_meta['desc'] ?? 'Find answers about our chakki atta, besan, dals, packaging sizes, and wholesale ordering process.'); ?>" placeholder="Find answers about our products, packaging sizes, and ordering process.">
            </div>
            <div class="col-md-4">
              <label class="form-label fw-bold">Contact Support Link URL</label>
              <input type="text" class="form-control" id="faqsContactUrl" value="<?php echo htmlspecialchars($sec_faqs_meta['contact_url'] ?? 'contact'); ?>" placeholder="contact">
            </div>
          </div>

          <div class="row g-3" id="directFaqsContainer">
            <?php
            $faq_cat_options = ['', 'Product Quality', 'Orders & Delivery', 'Wholesale & Distribution', 'Packaging & Availability', 'General Questions'];
            foreach ($sec_faqs as $i => $faq):
              $cur_cat = $faq['category'] ?? '';
            ?>
            <div class="col-md-6 direct-faq-item">
              <div class="dt-direct-card">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
                  <strong class="text-dark"><i class="ri-questionnaire-line text-info me-1"></i> FAQ Question #<span class="faq-num"><?php echo ($i + 1); ?></span></strong>
                  <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectFaq(this)">
                    <i class="ri-delete-bin-line"></i> Delete
                  </button>
                </div>
                <div class="mb-2">
                  <label class="form-label">Question Text *</label>
                  <input type="text" class="form-control faq-q" value="<?php echo htmlspecialchars($faq['q']); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Category <span class="text-muted fw-normal">(Optional)</span></label>
                  <select class="form-select form-select-sm faq-cat">
                    <?php foreach ($faq_cat_options as $cat_opt): ?>
                      <option value="<?php echo htmlspecialchars($cat_opt); ?>" <?php echo ($cur_cat === $cat_opt) ? 'selected' : ''; ?>>
                        <?php echo $cat_opt !== '' ? htmlspecialchars($cat_opt) : 'Auto / Uncategorized'; ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
                <div>
                  <label class="form-label">Answer Description *</label>
                  <textarea class="form-control faq-a" rows="3" required><?php echo htmlspecialchars($faq['a']); ?></textarea>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="text-end mt-3">
            <button class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveAllFaqs()">
              <i class="ri-save-line"></i> Save All FAQs
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           SECTION 13: GLOBAL UNIVERSAL CTA BANNER
           ==================================================================== -->
      <div class="dt-cms-pane" id="sec-cta">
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
            description: description || 'Home CMS Section'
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

    async function handleImageUpload(inputEl, prefix = 'dt_img') {
      const file = inputEl.files[0];
      if (!file) return;

      const uploadBox = inputEl.closest('.dt-upload-box');
      const hiddenInput = uploadBox.querySelector('input[type="hidden"]');
      const previewWrap = uploadBox.querySelector('.dt-upload-preview-wrap');
      const spinner = uploadBox.querySelector('.dt-upload-spinner');
      const oldImgPath = hiddenInput ? hiddenInput.value : '';

      // Show uploading indicator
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
          // Update hidden input
          if (hiddenInput) hiddenInput.value = data.url;
          // Update preview image
          const previewSrc = (data.url.startsWith('http') || data.url.startsWith('../') || data.url.startsWith('data:')) ? data.url : ('../' + data.url.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="Preview">`;
          showToast('Image Uploaded!', 'New image saved & preview updated.');

          // If slide card, auto save slides so changes persist
          if (prefix === 'slide') {
            await saveAllHeroSlides(true);
          } else if (prefix.startsWith('owner')) {
            await saveOwnersSection(true);
          } else if (prefix === 'milling' || prefix === 'quality') {
            await saveMillingStory(true);
          } else if (prefix === 'cat-cover' || prefix === 'cat-png' || prefix === 'cat-bg') {
            await saveProductCategories(true);
          } else if (prefix.startsWith('explore')) {
            await saveAnatomySection(true);
          } else if (prefix === 'pledge') {
            await savePledgeStory(true);
          } else if (prefix.startsWith('prem-banner')) {
            await savePremiumShowcase(true);
          }
        } else {
          alert('Upload failed: ' + (data.message || 'Unknown error'));
        }
      } catch (err) {
        alert('Network error while uploading image.');
      } finally {
        if (spinner) spinner.style.display = 'none';
        inputEl.value = ''; // reset file input
      }
    }

    async function clearUploadedImage(btn) {
      const uploadBox = btn.closest('.dt-upload-box');
      const hiddenInput = uploadBox.querySelector('input[type="hidden"]');
      const previewWrap = uploadBox.querySelector('.dt-upload-preview-wrap');
      const currentPath = hiddenInput ? hiddenInput.value : '';

      if (currentPath && currentPath.includes('uploads/')) {
        // Remove physical file from server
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

    // Drag and drop support on all upload boxes
    document.addEventListener('DOMContentLoaded', () => {
      document.querySelectorAll('.dt-upload-box').forEach(box => {
        ['dragenter', 'dragover'].forEach(eventName => {
          box.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            box.classList.add('dragover');
          }, false);
        });
        ['dragleave', 'drop'].forEach(eventName => {
          box.addEventListener(eventName, (e) => {
            e.preventDefault();
            e.stopPropagation();
            box.classList.remove('dragover');
          }, false);
        });
        box.addEventListener('drop', (e) => {
          const dt = e.dataTransfer;
          const files = dt.files;
          if (files.length > 0) {
            const input = box.querySelector('.dt-file-input');
            if (input) {
              input.files = files;
              const prefix = box.closest('.hero-slide-card') ? 'slide' : (box.closest('#sec-milling') ? 'quality' : (box.closest('#sec-products') ? (box.querySelector('#prodCatBgImage') ? 'cat-bg' : 'cat-png') : 'dt_img'));
              handleImageUpload(input, prefix);
            }
          }
        }, false);
      });
    });

    // Section Tab Switching (Preserves all DOM inputs & states!)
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
    // 1. HERO SLIDES DIRECT EDIT & SAVE (NO POPUPS + UPLOAD DROPZONE)
    // ==========================================================================
    function addDirectHeroSlide() {
      const container = document.getElementById('directHeroSlidesContainer');
      const count = container.querySelectorAll('.hero-slide-card').length + 1;
      const col = document.createElement('div');
      col.className = 'col-lg-6 hero-slide-card';
      col.innerHTML = `
        <div class="dt-direct-card">
          <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
            <strong class="text-dark"><i class="ri-image-line text-danger me-1"></i> Slide Card #<span class="slide-num">${count}</span></strong>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectSlide(this)" title="Delete Slide & Remove Image">
              <i class="ri-delete-bin-line"></i> Delete
            </button>
          </div>

          <!-- Slide Image Upload Dropzone -->
          <div class="mb-3">
            <label class="form-label">Slide Background Image (Upload / Preview) *</label>
            <div class="dt-upload-box" onclick="triggerFileInput(this)">
              <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
              <div class="dt-upload-preview-wrap">
                <img src="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop" class="dt-upload-preview-img slide-bg-preview" alt="Slide Preview">
              </div>
              <input type="hidden" class="slide-bg" value="https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop">
              <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'slide')">
              <div class="dt-upload-actions" onclick="event.stopPropagation();">
                <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                  <i class="ri-image-add-line"></i> Choose / Replace Image
                </button>
                <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                  <i class="ri-close-line"></i> Remove
                </button>
              </div>
            </div>
          </div>

          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Eyebrow Tag *</label>
              <input type="text" class="form-control slide-eyebrow" value="100% Traditional Stone Chakki Ground" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Hindi Tagline (हिंदी) *</label>
              <input type="text" class="form-control slide-tagline" value="हर रोटी में शुद्धता का विश्वास" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Headline Part 1 *</label>
              <input type="text" class="form-control slide-title1" value="PURE WHEAT," required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Headline Part 2 (Red Accent) *</label>
              <input type="text" class="form-control slide-title2" value="PURE TRUST." required>
            </div>
            <div class="col-12">
              <label class="form-label">Description Paragraph *</label>
              <textarea class="form-control slide-desc" rows="2" required>Cold stone-ground from handpicked golden MP grains at slow RPM to preserve natural wheat germ and dietary fiber...</textarea>
            </div>
            <div class="col-md-6">
              <label class="form-label">Button Text</label>
              <input type="text" class="form-control slide-btntext" value="Explore Pure Range">
            </div>
            <div class="col-md-6">
              <label class="form-label">Button Target URL</label>
              <input type="text" class="form-control slide-btnurl" value="products.php">
            </div>
          </div>
        </div>
      `;
      container.appendChild(col);
      showToast('Slide Added', 'New slide card created. Upload an image or edit details.');
    }

    async function removeDirectSlide(btn) {
      const card = btn.closest('.hero-slide-card');
      const allCards = document.querySelectorAll('.hero-slide-card');
      if (allCards.length <= 1) {
        alert('You must keep at least one hero slide.');
        return;
      }
      
      const imgPath = card.querySelector('.slide-bg') ? card.querySelector('.slide-bg').value : '';
      if (imgPath && imgPath.includes('uploads/')) {
        // Remove image file from server
        try {
          await fetch('api/upload.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete_image', file_path: imgPath })
          });
        } catch (e) {
          console.error(e);
        }
      }

      card.remove();
      document.querySelectorAll('.hero-slide-card').forEach((c, idx) => {
        c.querySelector('.slide-num').textContent = idx + 1;
      });

      // Auto sync with MySQL so user doesn't need to click save repeatedly!
      await saveAllHeroSlides(true);
      showToast('Slide Removed', 'Slide deleted & database updated instantly.');
    }

    async function saveAllHeroSlides(silent = false) {
      const slides = [];
      document.querySelectorAll('.hero-slide-card').forEach(card => {
        slides.push({
          eyebrow: card.querySelector('.slide-eyebrow').value,
          tagline: card.querySelector('.slide-tagline').value,
          title_1: card.querySelector('.slide-title1').value,
          title_2: card.querySelector('.slide-title2').value,
          desc: card.querySelector('.slide-desc').value,
          btn_text: card.querySelector('.slide-btntext').value,
          btn_url: card.querySelector('.slide-btnurl').value,
          bg: card.querySelector('.slide-bg').value
        });
      });
      await saveCmsSetting('home_hero_slides', slides, 'Custom Home Hero Slides', silent);
    }

    function updateHeroOverlayPreview() {
      const op = parseFloat(document.getElementById('heroOverlayOpacity').value || '0.66');
      const wid = parseInt(document.getElementById('heroOverlayWidth').value || '37', 10);
      const off = parseInt(document.getElementById('heroOverlayOffsetLeft').value || '-74', 10);
      const blr = parseInt(document.getElementById('heroOverlayBlur').value || '2', 10);
      document.getElementById('heroOverlayOpacityBadge').textContent = op.toFixed(2);
      document.getElementById('heroOverlayWidthBadge').textContent = wid + '%';
      document.getElementById('heroOverlayOffsetBadge').textContent = off + ' px';
      document.getElementById('heroOverlayBlurBadge').textContent = blr + ' px';
      const mask = document.getElementById('heroOverlayPreviewMask');
      if (mask) {
        const stopT = Math.min(100, wid + 20);
        mask.style.background = `linear-gradient(105deg, rgba(16,12,8,${op}) 0%, rgba(16,12,8,${(op*0.45).toFixed(2)}) ${wid}%, rgba(16,12,8,0) ${stopT}%)`;
      }
    }

    async function saveHeroOverlaySettings(silent = false) {
      const offsetVal = Math.max(-150, Math.min(150, parseInt(document.getElementById('heroOverlayOffsetLeft').value || '-74', 10)));
      document.getElementById('heroOverlayOffsetLeft').value = offsetVal;
      const data = {
        opacity: String(document.getElementById('heroOverlayOpacity').value || '0.66'),
        width: String(document.getElementById('heroOverlayWidth').value || '37'),
        offset_left: String(offsetVal),
        blur: String(document.getElementById('heroOverlayBlur').value || '2')
      };
      await saveCmsSetting('home_hero_overlay', data, 'Hero Gradient & Layout Controls', silent);
    }

    // ==========================================================================
    // 2. HERITAGE TRUST PILLARS DIRECT SAVE
    // ==========================================================================
    async function savePillarsSection() {
      const pillars = [];
      for (let i = 0; i < 4; i++) {
        pillars.push({
          icon: document.getElementById(`pillarIcon_${i}`).value,
          title: document.getElementById(`pillarTitle_${i}`).value,
          sub: document.getElementById(`pillarSub_${i}`).value
        });
      }
      await saveCmsSetting('home_sec_pillars', pillars, '4 Heritage Trust Pillars');
    }

    // ==========================================================================
    // 2B. 6-CATEGORY PRODUCT GRID DIRECT SAVE
    // ==========================================================================
    async function saveProductCategories(silent = false) {
      const items = [];
      document.querySelectorAll('.prod-cat-card-editor').forEach((card, idx) => {
        const orderEl = card.querySelector('.prod-cat-order');
        const activeEl = card.querySelector('.prod-cat-active');
        const urlEl = card.querySelector('.prod-cat-url');
        items.push({
          key: card.getAttribute('data-cat-key'),
          icon: card.getAttribute('data-cat-icon') || 'ti ti-package',
          sort_order: orderEl ? (parseInt(orderEl.value, 10) || (idx + 1)) : (idx + 1),
          is_active: (activeEl && activeEl.checked) ? '1' : '0',
          title: card.querySelector('.prod-cat-title').value,
          hindi_title: card.querySelector('.prod-cat-hindi').value,
          desc: card.querySelector('.prod-cat-desc').value,
          cover_img: card.querySelector('.prod-cat-cover').value,
          target_url: urlEl ? urlEl.value : ('products.php?category=' + encodeURIComponent(card.getAttribute('data-cat-key')) + '#catalog')
        });
      });
      items.sort((a, b) => a.sort_order - b.sort_order);
      const bgEl = document.getElementById('prodCatBgImage');
      const descEl = document.getElementById('prodCatDescription');
      const payload = {
        eyebrow: document.getElementById('prodCatEyebrow').value,
        title_1: document.getElementById('prodCatTitle1').value,
        title_2: document.getElementById('prodCatTitle2').value,
        tagline: document.getElementById('prodCatTagline').value,
        description: descEl ? descEl.value : '',
        bg_image: bgEl ? bgEl.value : '',
        items: items
      };
      await saveCmsSetting('home_sec_product_categories', payload, 'Homepage 6-Category Showcase Grid', silent);
    }

    // ==========================================================================
    // 3. MANUFACTURING & QUALITY SECTION DIRECT SAVE
    // ==========================================================================
    async function saveMillingStory(silent = false) {
      const visEl = document.getElementById('millingIsVisible');
      const data = {
        is_visible: (visEl && visEl.checked) ? '1' : '0',
        eyebrow: document.getElementById('millingEyebrow').value,
        title_1: document.getElementById('millingTitle1').value,
        title_2: document.getElementById('millingTitle2').value,
        tagline: document.getElementById('millingTagline').value,
        p1: document.getElementById('millingP1').value,
        p2: document.getElementById('millingP2').value,
        card1_title: document.getElementById('millingCard1Title').value,
        card1_desc: document.getElementById('millingCard1Desc').value,
        card2_title: document.getElementById('millingCard2Title').value,
        card2_desc: document.getElementById('millingCard2Desc').value,
        card3_title: document.getElementById('millingCard3Title').value,
        card3_desc: document.getElementById('millingCard3Desc').value,
        img_url: document.getElementById('millingImgUrl').value,
        img_alt: document.getElementById('millingImgAlt').value
      };
      await saveCmsSetting('home_sec_milling', data, 'Manufacturing & Quality Section', silent);
    }

    // ==========================================================================
    // 4. SECTION 4: MORE TO EXPLORE DIRECT SAVE
    // ==========================================================================
    async function saveAnatomySection(silent = false) {
      const data = {
        eyebrow: document.getElementById('anatEyebrow').value,
        title_1: document.getElementById('anatTitle1').value,
        title_2: document.getElementById('anatTitle2').value,
        tagline: document.getElementById('anatTagline').value,
        desc: document.getElementById('anatDesc').value,
        card1_num: document.getElementById('exploreCard1Num').value,
        card1_icon: document.getElementById('exploreCard1Icon').value,
        card1_title: document.getElementById('exploreCard1Title').value,
        card1_hindi: document.getElementById('exploreCard1Hindi').value,
        card1_desc: document.getElementById('exploreCard1Desc').value,
        card1_img: document.getElementById('exploreCard1Img').value,
        card2_num: document.getElementById('exploreCard2Num').value,
        card2_icon: document.getElementById('exploreCard2Icon').value,
        card2_title: document.getElementById('exploreCard2Title').value,
        card2_hindi: document.getElementById('exploreCard2Hindi').value,
        card2_desc: document.getElementById('exploreCard2Desc').value,
        card2_img: document.getElementById('exploreCard2Img').value,
        card3_num: document.getElementById('exploreCard3Num').value,
        card3_icon: document.getElementById('exploreCard3Icon').value,
        card3_title: document.getElementById('exploreCard3Title').value,
        card3_hindi: document.getElementById('exploreCard3Hindi').value,
        card3_desc: document.getElementById('exploreCard3Desc').value,
        card3_img: document.getElementById('exploreCard3Img').value,
        strip1_icon: document.getElementById('exploreStrip1Icon').value,
        strip1_title: document.getElementById('exploreStrip1Title').value,
        strip1_sub: document.getElementById('exploreStrip1Sub').value,
        strip2_icon: document.getElementById('exploreStrip2Icon').value,
        strip2_title: document.getElementById('exploreStrip2Title').value,
        strip2_sub: document.getElementById('exploreStrip2Sub').value,
        strip3_icon: document.getElementById('exploreStrip3Icon').value,
        strip3_title: document.getElementById('exploreStrip3Title').value,
        strip3_sub: document.getElementById('exploreStrip3Sub').value
      };
      await saveCmsSetting('home_sec_anatomy', data, 'More to Explore Section', silent);
    }

    // ==========================================================================
    // 5. SECTION 5: BRAND HERITAGE DIRECT SAVE
    // ==========================================================================
    async function savePledgeStory(silent = false) {
      const data = {
        img_url: document.getElementById('pledgeImgUrl').value,
        img_alt: document.getElementById('pledgeImgAlt').value,
        story_eyebrow: document.getElementById('storyEyebrow').value,
        story_title_1: document.getElementById('storyTitle1').value,
        story_title_2: document.getElementById('storyTitle2').value,
        story_tagline: document.getElementById('storyTagline').value,
        story_p1: document.getElementById('storyP1').value,
        story_p2: document.getElementById('storyP2').value,
        cta_text: document.getElementById('pledgeCtaText').value,
        cta_url: document.getElementById('pledgeCtaUrl').value
      };
      await saveCmsSetting('home_sec_pledge', data, 'Brand Heritage Section', silent);
    }

    // ==========================================================================
    // 6. WHY DOUBLE TRISHUL DIRECT SAVE
    // ==========================================================================
    async function saveWhyUsSection() {
      const data = {
        eyebrow: document.getElementById('whyEyebrow').value,
        title_1: document.getElementById('whyTitle1').value,
        title_2: document.getElementById('whyTitle2').value,
        tagline: document.getElementById('whyTagline').value,
        desc: document.getElementById('whyDesc').value,
        card1_badge: document.getElementById('whyCard1Badge').value,
        card1_title: document.getElementById('whyCard1Title').value,
        card1_desc: document.getElementById('whyCard1Desc').value,
        card2_badge: document.getElementById('whyCard2Badge').value,
        card2_title: document.getElementById('whyCard2Title').value,
        card2_desc: document.getElementById('whyCard2Desc').value,
        card3_badge: document.getElementById('whyCard3Badge').value,
        card3_title: document.getElementById('whyCard3Title').value,
        card3_desc: document.getElementById('whyCard3Desc').value
      };
      await saveCmsSetting('home_sec_whyus', data, 'Why Double Trishul Standards');
    }

    // ==========================================================================
    // 7. PREMIUM RANGE SHOWCASE DIRECT SAVE
    // ==========================================================================
    async function savePremiumShowcase(silent = false) {
      const selectedIds = [];
      document.querySelectorAll('.prem-prod-check:checked').forEach(cb => {
        selectedIds.push(parseInt(cb.value, 10));
      });
      const data = {
        banner_desktop: document.getElementById('premBannerDesktop').value,
        banner_mobile: document.getElementById('premBannerMobile').value,
        banner_alt: document.getElementById('premBannerAlt').value,
        eyebrow: document.getElementById('premEyebrow').value,
        title_1: document.getElementById('premTitle1').value,
        title_2: document.getElementById('premTitle2').value,
        desc: document.getElementById('premDesc').value,
        selected_ids: selectedIds
      };
      await saveCmsSetting('home_sec_premium_showcase', data, 'Premium Range Showcase', silent);
    }

    // ==========================================================================
    // 8. STATS NUMBERS DIRECT SAVE
    // ==========================================================================
    async function saveStatsSection() {
      const stats = [];
      for (let i = 0; i < 4; i++) {
        stats.push({
          icon: document.getElementById(`statIcon_${i}`).value,
          num: document.getElementById(`statNum_${i}`).value,
          label: document.getElementById(`statLabel_${i}`).value,
          hindi: document.getElementById(`statHindi_${i}`).value
        });
      }
      await saveCmsSetting('home_sec_stats', stats, 'Mill Stats Numbers');
    }

    // ==========================================================================
    // 9. BRAND OWNERS DIRECT SAVE
    // ==========================================================================
    async function saveOwnersSection(silent = false) {
      const data = {
        eyebrow: document.getElementById('ownerEyebrow').value,
        title_1: document.getElementById('ownerTitle1').value,
        title_2: document.getElementById('ownerTitle2').value,
        tagline: document.getElementById('ownerTagline').value,
        desc: document.getElementById('ownerDesc').value,
        owner1_name: document.getElementById('owner1Name').value,
        owner1_role: document.getElementById('owner1Role').value,
        owner1_bio: document.getElementById('owner1Bio').value,
        owner1_photo: document.getElementById('owner1Photo').value,
        owner2_name: document.getElementById('owner2Name').value,
        owner2_role: document.getElementById('owner2Role').value,
        owner2_bio: document.getElementById('owner2Bio').value,
        owner2_photo: document.getElementById('owner2Photo').value,
        owner3_name: document.getElementById('owner3Name').value,
        owner3_role: document.getElementById('owner3Role').value,
        owner3_bio: document.getElementById('owner3Bio').value,
        owner3_photo: document.getElementById('owner3Photo').value
      };
      await saveCmsSetting('home_sec_owners', data, 'Brand Owners & Leadership', silent);
    }

    // ==========================================================================
    // 10. HOMEMAKER REVIEWS DIRECT EDIT & SAVE (NO POPUPS)
    // ==========================================================================
    function addDirectReview() {
      const container = document.getElementById('directReviewsContainer');
      const count = container.querySelectorAll('.direct-review-item').length + 1;
      const col = document.createElement('div');
      col.className = 'col-md-6 direct-review-item';
      col.innerHTML = `
        <div class="dt-direct-card">
          <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
            <strong class="text-dark"><i class="ri-user-smile-line text-warning me-1"></i> Review #<span class="rev-num">${count}</span></strong>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectReview(this)">
              <i class="ri-delete-bin-line"></i> Delete
            </button>
          </div>
          <div class="row g-2">
            <div class="col-md-6">
              <label class="form-label">Author Name *</label>
              <input type="text" class="form-control rev-author" value="Mrs. Sunita Devi" required>
            </div>
            <div class="col-md-6">
              <label class="form-label">Agra Location *</label>
              <input type="text" class="form-control rev-location" value="Kamla Nagar, Agra" required>
            </div>
            <div class="col-12">
              <label class="form-label">Review Quote *</label>
              <textarea class="form-control rev-quote" rows="2" required>Double Trishul Atta makes the softest phulkas for our family...</textarea>
            </div>
          </div>
        </div>
      `;
      container.appendChild(col);
      showToast('Review Added', 'New review card created.');
    }

    async function removeDirectReview(btn) {
      const card = btn.closest('.direct-review-item');
      card.remove();
      document.querySelectorAll('.direct-review-item').forEach((c, idx) => {
        c.querySelector('.rev-num').textContent = idx + 1;
      });
      // Auto save so user does not need to click save repeatedly
      await saveAllReviews(true);
      showToast('Review Deleted', 'Review deleted & database updated instantly.');
    }

    async function saveRecipesHeader() {
      const meta = {
        eyebrow: document.getElementById('recipesEyebrow').value,
        title_1: document.getElementById('recipesTitle1').value,
        title_2: document.getElementById('recipesTitle2').value,
        tagline: document.getElementById('recipesTagline').value
      };
      await saveCmsSetting('home_sec_recipes_meta', meta, 'Recipes Section Header');
    }

    async function saveAllReviews(silent = false) {
      const meta = {
        eyebrow: document.getElementById('reviewsEyebrow').value,
        title_1: document.getElementById('reviewsTitle1').value,
        title_2: document.getElementById('reviewsTitle2').value,
        tagline: document.getElementById('reviewsTagline').value
      };
      await saveCmsSetting('home_sec_reviews_meta', meta, 'Testimonials Section Header', true);

      const reviews = [];
      document.querySelectorAll('.direct-review-item').forEach(card => {
        reviews.push({
          author: card.querySelector('.rev-author').value,
          location: card.querySelector('.rev-location').value,
          stars: 5,
          quote: card.querySelector('.rev-quote').value
        });
      });
      await saveCmsSetting('home_sec_reviews', reviews, 'Customer Testimonials', silent);
    }

    // ==========================================================================
    // 11. FAQS DIRECT EDIT & SAVE (NO POPUPS)
    // ==========================================================================
    function addDirectFaq() {
      const container = document.getElementById('directFaqsContainer');
      const count = container.querySelectorAll('.direct-faq-item').length + 1;
      const col = document.createElement('div');
      col.className = 'col-md-6 direct-faq-item';
      col.innerHTML = `
        <div class="dt-direct-card">
          <div class="d-flex justify-content-between align-items-center mb-2 pb-1 border-bottom">
            <strong class="text-dark"><i class="ri-questionnaire-line text-info me-1"></i> FAQ Question #<span class="faq-num">${count}</span></strong>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeDirectFaq(this)">
              <i class="ri-delete-bin-line"></i> Delete
            </button>
          </div>
          <div class="mb-2">
            <label class="form-label">Question Text *</label>
            <input type="text" class="form-control faq-q" value="" placeholder="Enter a customer question..." required>
          </div>
          <div class="mb-2">
            <label class="form-label">Category <span class="text-muted fw-normal">(Optional)</span></label>
            <select class="form-select form-select-sm faq-cat">
              <option value="">Auto / Uncategorized</option>
              <option value="Product Quality">Product Quality</option>
              <option value="Orders &amp; Delivery">Orders &amp; Delivery</option>
              <option value="Wholesale &amp; Distribution">Wholesale &amp; Distribution</option>
              <option value="Packaging &amp; Availability">Packaging &amp; Availability</option>
              <option value="General Questions">General Questions</option>
            </select>
          </div>
          <div>
            <label class="form-label">Answer Description *</label>
            <textarea class="form-control faq-a" rows="3" placeholder="Enter a clear, helpful answer..." required></textarea>
          </div>
        </div>
      `;
      container.appendChild(col);
      col.scrollIntoView({ behavior: 'smooth', block: 'center' });
      const qInput = col.querySelector('.faq-q');
      if (qInput) qInput.focus();
      showToast('FAQ Added', 'Fill the question and answer, then click Save.');
    }

    async function removeDirectFaq(btn) {
      const card = btn.closest('.direct-faq-item');
      card.remove();
      document.querySelectorAll('.direct-faq-item').forEach((c, idx) => {
        c.querySelector('.faq-num').textContent = idx + 1;
      });
      // Auto save so user does not need to click save repeatedly
      await saveAllFaqs(true);
      showToast('FAQ Deleted', 'FAQ removed & database updated instantly.');
    }

    async function saveAllFaqs(silent = false) {
      const meta = {
        eyebrow: document.getElementById('faqsEyebrow').value.trim(),
        title_1: document.getElementById('faqsTitle1').value.trim(),
        title_2: document.getElementById('faqsTitle2').value.trim(),
        tagline: document.getElementById('faqsTagline').value.trim(),
        desc: document.getElementById('faqsDesc').value.trim(),
        contact_url: document.getElementById('faqsContactUrl').value.trim() || 'contact'
      };
      await saveCmsSetting('home_sec_faqs_meta', meta, 'FAQs Section Header', true);

      const faqs = [];
      document.querySelectorAll('.direct-faq-item').forEach(card => {
        const q = card.querySelector('.faq-q').value.trim();
        const a = card.querySelector('.faq-a').value.trim();
        const cat = card.querySelector('.faq-cat') ? card.querySelector('.faq-cat').value.trim() : '';
        if (q && a) {
          const item = { q, a };
          if (cat) item.category = cat;
          faqs.push(item);
        }
      });
      await saveCmsSetting('home_sec_faqs', faqs, 'Frequently Asked Questions', silent);
    }

    // Global CTA saver provided by admin/includes/global-cta-editor.php
  </script>

<?php
include 'includes/footer.php';
?>
