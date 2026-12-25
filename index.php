<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — HOME PAGE 2 (Minimal Editorial Red & White Edition)
 * Palette: Brand Crimson (#C51F2B) & Pure White (#FFFFFF) UI + Real Double Trishul Packs & Natural Wheat
 * Typography: DM Sans (Display) + Inter (UI & Body)
 * Live CMS: Synchronized with admin/home2-cms.php (site_settings key: home2_config)
 */
require_once __DIR__ . '/includes/db.php';

function h2_default_config(): array {
    return [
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
                    'alt'     => 'Double Trishul Foods team standing inside our clean modern Agra food manufacturing plant',
                ],
                [
                    'eyebrow' => 'Double Trishul · Chakki Atta',
                    'title_1' => 'Fresh Atta for',
                    'title_2' => 'Soft Daily Rotis.',
                    'desc'    => 'Ground clean in Agra so your dough stays smooth and rotis stay soft from morning to night.',
                    'cta_txt' => 'Explore Atta Range',
                    'cta_url' => 'products?category=atta#catalog',
                    'bg'      => 'uploads/cms/slide_whatsapp-image-2026-12-21-at-12-45-25-pm-1_1797844106.jpeg',
                    'alt'     => 'Double Trishul Chakki Atta — Woman rolling fresh soft roti dough',
                ],
                [
                    'eyebrow' => 'Double Trishul · Daily Kitchen Packs',
                    'title_1' => 'Maida, Poha & Besan',
                    'title_2' => 'for Everyday Cooking.',
                    'desc'    => 'From crisp snacks and hot breakfast poha to puris and sweets, all your daily packs come from one trusted brand.',
                    'cta_txt' => 'Explore Everyday Range',
                    'cta_url' => 'products?range=normal#catalog',
                    'bg'      => 'uploads/cms/slide_whatsapp-image-2026-12-21-at-12-45-25-pm-2_1797844114.jpeg',
                    'alt'     => 'Double Trishul Maida, Poha and Besan packs with puris, poha and gram flour',
                ],
                [
                    'eyebrow' => 'Double Trishul Premium · Poha',
                    'title_1' => 'Light, Fluffy Poha',
                    'title_2' => 'for Easy Mornings.',
                    'desc'    => 'Clean flattened rice that cooks fast and stays soft, ready for simple family breakfasts.',
                    'cta_txt' => 'Explore Premium Range',
                    'cta_url' => 'products?range=premium#catalog',
                    'bg'      => 'uploads/cms/slide_h3_1788948631.png',
                    'alt'     => 'Double Trishul Premium Poha — Mother serving hot breakfast poha to children',
                ],
                [
                    'eyebrow' => '8 Kitchen Categories · One Name',
                    'title_1' => 'More Than Atta.',
                    'title_2' => 'Made for Every Meal.',
                    'desc'    => 'Bring home Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya, Pasta and Vermicelli from one trusted Agra brand.',
                    'cta_txt' => 'View All Products',
                    'cta_url' => 'products',
                    'bg'      => 'uploads/cms/h2-hero-family-spread.jpg',
                    'alt'     => 'Indian family enjoying rotis, dal tadka, poha, pakodas and halwa together',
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
            'normal_img'   => '', // Blank shows built-in responsive borderless 5-pack showcase; upload custom banner anytime
            'premium_name' => 'Double Trishul Premium',
            'premium_sub'  => 'Premium Range · Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta',
            'premium_url'  => 'products?range=premium#catalog',
            'premium_img'  => '', // Blank shows built-in responsive borderless 5-pack showcase; upload custom banner anytime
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
                    'label'  => 'Home Cooking',
                    'title'  => 'Same taste and quality in every meal.',
                    'text'   => 'Whether you make soft rotis, crisp besan chilla, morning poha or dal tadka, Double Trishul packs give you steady results every day.',
                    'img'    => 'uploads/cms/h2-craft-family.jpg',
                    'p1'     => '100% pure veg food products',
                    'p2'     => 'Clean finish and even grind in every batch',
                    'p3'     => 'Properly sealed packs for home storage',
                ],
                [
                    'label'  => 'Full Food Range',
                    'title'  => '8 food categories from one Agra brand.',
                    'text'   => 'We make more than atta. Our full range includes Chakki Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya, Pasta and Vermicelli.',
                    'img'    => 'uploads/cms/h2-craft-range-packs.jpg',
                    'p1'     => 'Chakki Atta, Sharbati Atta, Tandoori Atta & Maida',
                    'p2'     => 'Regular, Barik, Mota & Dardara Besan, Sooji & Daliya',
                    'p3'     => 'Poha, Pulses, Soya Chunks, Pasta & Vermicelli',
                ],
                [
                    'label'  => 'Quality & Purity',
                    'title'  => 'Clean, fresh flour made for soft rotis.',
                    'text'   => 'We mill selected wheat to a soft, even feel so dough mixes smoothly and makes light, soft rotis and parathas at home.',
                    'img'    => 'uploads/cms/h2-craft-roti-dough.jpg',
                    'p1'     => 'Soft, even texture with fresh natural aroma',
                    'p2'     => 'Easy to knead into smooth dough every day',
                    'p3'     => 'Milled and packed at our Rambagh & Kuberpur units, Agra',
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
                [
                    'text'   => 'We have been buying Double Trishul atta, besan and sooji for our home kitchen for years. The flour makes soft rotis and every pack stays fresh.',
                    'author' => 'Anjali Sharma',
                    'role'   => 'Homemaker · Agra',
                ],
                [
                    'text'   => 'Customers at our grocery shop ask directly for Double Trishul packs. Both supply timing and product quality stay steady month after month.',
                    'author' => 'Rajesh Gupta',
                    'role'   => 'Retail Store Owner · Western UP',
                ],
                [
                    'text'   => 'The Barik Besan works well for pakodas and laddoos, and the Double Trishul Premium pasta and daliya have become regular items at home.',
                    'author' => 'Meenakshi Verma',
                    'role'   => 'Home Cook · Agra',
                ],
            ],
        ],
    ];
}

// Merge DB config with defaults safely
$h2 = h2_default_config();
$site_contact = get_site_contact();
$db_products = [];
$db_recipes = [];
$h2_hero_slides = [];

// Verified image-matched slide defaults (Chakki Atta, Chana Besan, Premium Poha)
$h2_default_hero_slides = $h2['hero']['slides'];

if (is_db_connected()) {
    $row_cfg = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'home2_config'");
    if (!empty($row_cfg['setting_value'])) {
        $decoded = json_decode($row_cfg['setting_value'], true);
        if (is_array($decoded)) {
            foreach (['hero', 'brands', 'categories', 'showcase', 'craft', 'recipes', 'trust'] as $secKey) {
                if (!empty($decoded[$secKey]) && is_array($decoded[$secKey])) {
                    $h2[$secKey] = array_replace_recursive($h2[$secKey], $decoded[$secKey]);
                }
            }
            if (!empty($decoded['hero']['slides']) && is_array($decoded['hero']['slides'])) {
                $h2['hero']['slides'] = array_values($decoded['hero']['slides']);
            }
            if (isset($decoded['trust']['quotes']) && is_array($decoded['trust']['quotes']) && count($decoded['trust']['quotes']) > 0) {
                $h2['trust']['quotes'] = array_values($decoded['trust']['quotes']);
            }
        }
    }

    // Hero slides now come directly from home2_config (all 5 curated Brand + Product slides)
    // so legacy Home 1 slides never overwrite live banners or cut off Slides 04 & 05.
    $h2_hero_slides = $h2['hero']['slides'];

    $raw_prods = db_fetch_all("SELECT `slug`, `title`, `category`, `is_premium`, `sizes_json`, `image_url` FROM `products` WHERE `status` IS NULL OR `status` NOT IN ('out_of_stock','inactive','draft','unpublished') ORDER BY `sort_order` ASC, `id` ASC");
    foreach ($raw_prods as $rp) {
        $sizes_arr = json_decode((string)($rp['sizes_json'] ?? '[]'), true);
        $size_str = is_array($sizes_arr) ? implode(', ', array_slice($sizes_arr, 0, 3)) : '';
        $db_products[] = [
            'slug'       => $rp['slug'],
            'title'      => $rp['title'],
            'category'   => $rp['category'],
            'is_premium' => (int)$rp['is_premium'],
            'sizes'      => $size_str,
            'image_url'  => $rp['image_url'],
        ];
    }

    $db_recipes = db_fetch_all("SELECT `slug`, `title`, `category`, `prep_time`, `difficulty`, `image_url` FROM `recipes` ORDER BY `id` ASC LIMIT 9");
}

// Verified exact 24 real products matching database/setup.sql & uploads/cms/
if (empty($db_products)) {
    $db_products = [
        ['slug' => 'chakki-atta',           'title' => 'Chakki Atta',                  'category' => 'Atta',             'is_premium' => 0, 'sizes' => '10 kg, 44 kg, 50 kg', 'image_url' => 'uploads/cms/dt_chakki-atta_1788774846.jpeg'],
        ['slug' => 'barik-besan',           'title' => 'Premium Barik Besan',          'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => '500 g, 35 kg',        'image_url' => 'uploads/cms/dt_barik-besan-jpg_1788262533.jpeg'],
        ['slug' => 'sharbati-atta',         'title' => 'Sharbati Chakki Atta',         'category' => 'Atta',             'is_premium' => 1, 'sizes' => '10 kg, 44 kg, 50 kg', 'image_url' => 'uploads/cms/dt_sharbati-aata-jpg_1788333470.jpeg'],
        ['slug' => 'premium-soya-chunks',   'title' => 'Premium Soya Chunks',          'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => '200 g',               'image_url' => 'uploads/cms/dt_premium-soya-chuncks_1788350417.jpeg'],
        ['slug' => 'besan',                 'title' => 'Besan',                        'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => '35 kg',               'image_url' => 'uploads/cms/dt_besan-jpg_1788264394.jpeg'],
        ['slug' => 'daliya',                'title' => 'Premium Whole Wheat Daliya',   'category' => 'Daliya',           'is_premium' => 1, 'sizes' => '500 g, 1 kg',         'image_url' => 'uploads/cms/product-daliya_daliya-jpg_1788161856.jpeg'],
        ['slug' => 'halwai-maida',          'title' => 'Halwai Maida',                 'category' => 'Maida',            'is_premium' => 0, 'sizes' => '44 kg, 50 kg',        'image_url' => 'uploads/cms/dt_halwai-maida-jpg_1788263411.jpeg'],
        ['slug' => 'sharbati',              'title' => 'Premium Durum Wheat Pasta',    'category' => 'Pasta',            'is_premium' => 1, 'sizes' => '20 kg',               'image_url' => 'uploads/cms/product-sharbati_pasta-jpg_1788254929.jpeg'],
        ['slug' => 'sooji',                 'title' => 'Sooji',                        'category' => 'Sooji (Rawa)',     'is_premium' => 0, 'sizes' => '500 g',               'image_url' => 'uploads/cms/dt_sooji-jpg_1788335867.jpeg'],
        ['slug' => 'pulses-cereals',        'title' => 'Premium Pulses & Cereals',     'category' => 'Pulses & Cereals', 'is_premium' => 1, 'sizes' => '500 g, 1 kg',         'image_url' => 'uploads/cms/product-chana-sattu_pulses-n-cereals-jpg_1788259575.jpeg'],
        ['slug' => 'poha',                  'title' => 'Poha',                         'category' => 'Poha',             'is_premium' => 1, 'sizes' => '500 g',               'image_url' => 'uploads/cms/product-poha_poha1-jpg_1788342828.jpeg'],
        ['slug' => 'vermicelli',            'title' => 'Premium Vermicelli',           'category' => 'Vermicelli',       'is_premium' => 1, 'sizes' => '20 kg',               'image_url' => 'uploads/cms/product-moong-dal_vermicelli-jpg_1788260831.jpeg'],
        ['slug' => 'maida',                 'title' => 'Maida',                        'category' => 'Maida',            'is_premium' => 0, 'sizes' => '500 g',               'image_url' => 'uploads/cms/dt_maida2-jpg_1788332253.jpeg'],
        ['slug' => 'premium-kesari-rawa',   'title' => 'Premium Kesari Rawa',          'category' => 'Sooji (Rawa)',     'is_premium' => 1, 'sizes' => '500 g',               'image_url' => 'uploads/cms/product-atta_kesari-rawa-jpg_1788168751.jpeg'],
        ['slug' => 'dardara-besan',         'title' => 'Dardara Besan',                'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => '35 kg',               'image_url' => 'uploads/cms/dt_dardara-besan-jpg_1788265119.jpeg'],
        ['slug' => 'premium-poha',          'title' => 'Premium Poha',                 'category' => 'Poha',             'is_premium' => 1, 'sizes' => '500 g',               'image_url' => 'uploads/cms/product-besan_poha-jpg_1788259000.jpeg'],
        ['slug' => 'mota-besan',            'title' => 'Mota Besan',                   'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => '35 kg',               'image_url' => 'uploads/cms/product-mota-besan_n-mota-besan-jpg_1788347745.jpeg'],
        ['slug' => 'durum-wheat-macaroni',  'title' => 'Premium Durum Wheat Macaroni', 'category' => 'Macaroni/Pasta',   'is_premium' => 1, 'sizes' => '20 kg',               'image_url' => 'uploads/cms/product-multigrain_macaroni-jpg_1788246854.jpeg'],
        ['slug' => 'special-sooji',         'title' => 'Special Sooji',                'category' => 'Sooji (Rawa)',     'is_premium' => 1, 'sizes' => '50 kg',               'image_url' => 'uploads/cms/dt_special-sooji-jpg_1788336535.jpeg'],
        ['slug' => 'soya-granules',         'title' => 'Premium Soya Granules',        'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => '200 g',               'image_url' => 'uploads/cms/product-soya-granules_soya-granules-jpg_1788260623.jpeg'],
        ['slug' => 'patent-maida',          'title' => 'Patent Maida',                 'category' => 'Maida',            'is_premium' => 0, 'sizes' => '50 kg',               'image_url' => 'uploads/cms/product-halwai-maida-1788336908_maida-jpg_1788336917.jpeg'],
        ['slug' => 'mini-soya-chunks',      'title' => 'Premium Mini Soya Chunks',     'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => '200 g',               'image_url' => 'uploads/cms/product-missi-atta_mini-soya-chunks-jpg_1788249099.jpeg'],
        ['slug' => 'special-tandoori-atta', 'title' => 'Special Tandoori Atta',        'category' => 'Atta',             'is_premium' => 0, 'sizes' => '50 kg',               'image_url' => 'uploads/cms/dt_n-special-tandoori-aata-jpg_1788348725.jpeg'],
        ['slug' => 'soya-chunks',           'title' => 'Premium Soya Chunks',          'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => '200 g',               'image_url' => 'uploads/cms/product-chana-dal_soya-chunks-jpg_1788260044.jpeg'],
    ];
}

// Compute live counts accurately
$normal_count = 0;
$premium_count = 0;
foreach ($db_products as $pItem) {
    if ((int)$pItem['is_premium'] === 1) $premium_count++;
    else $normal_count++;
}
$total_products = $normal_count + $premium_count;

// Verified fallback recipes matching database/setup.sql & uploads/cms/
if (empty($db_recipes)) {
    $db_recipes = [
        ['slug' => 'crispy-vegetable-besan-chilla', 'title' => 'Crispy Vegetable Besan Chilla', 'category' => 'Breakfast & Snacks', 'prep_time' => '25 Mins', 'difficulty' => 'Easy Level',   'image_url' => 'uploads/cms/rec2-besan-chilla.jpg'],
        ['slug' => 'steamed-veg-momos',             'title' => 'Steamed Veg Momos',             'category' => 'Breakfast & Snacks', 'prep_time' => '40 Mins', 'difficulty' => 'Medium Level', 'image_url' => 'uploads/cms/recipe-dish_29d8e8387d59d589a4c80935807edf15_1788936059.jpg'],
        ['slug' => 'soft-fluffy-rava-idli',         'title' => 'Soft & Fluffy Rava Idli',       'category' => 'Breakfast & Snacks', 'prep_time' => '30 Mins', 'difficulty' => 'Medium Level', 'image_url' => 'uploads/cms/rec2-rava-idli.jpg'],
        ['slug' => 'healthy-masala-missi-roti',     'title' => 'Healthy Masala Missi Roti',     'category' => 'Rotis & Breads',     'prep_time' => '35 Mins', 'difficulty' => 'Easy Level',   'image_url' => 'uploads/cms/rec2-missi-roti.jpg'],
        ['slug' => 'homestyle-soya-masala-curry',   'title' => 'Homestyle Soya Masala Curry',   'category' => 'Dinner',             'prep_time' => '40 Mins', 'difficulty' => 'Medium Level', 'image_url' => 'uploads/cms/recipe-dish_d607b5b0962356b39de80598ba245360_1788939208.jpg'],
        ['slug' => 'wholesome-moong-dal-khichdi',   'title' => 'Wholesome Moong Dal Khichdi',   'category' => 'Dals & Curries',     'prep_time' => '35 Mins', 'difficulty' => 'Easy Level',   'image_url' => 'uploads/cms/recipe-dish_2145b964fef7a09da972b0aac216e263_1788939956.jpg'],
        ['slug' => 'double-trishul-poha',           'title' => 'Double Trishul Poha',           'category' => 'Breakfast & Snacks', 'prep_time' => '20 Mins', 'difficulty' => 'Easy Level',   'image_url' => 'uploads/cms/rec2-poha.jpg'],
        ['slug' => 'classic-kesari-rawa-halwa',     'title' => 'Classic Kesari Rawa Halwa',     'category' => 'Sweets & Desserts',  'prep_time' => '20 Mins', 'difficulty' => 'Easy Level',   'image_url' => 'uploads/cms/rec2-kesari-halwa.jpg'],
        ['slug' => 'creamy-sweet-wheat-daliya',     'title' => 'Creamy Sweet Wheat Daliya',     'category' => 'Sweets & Desserts',  'prep_time' => '25 Mins', 'difficulty' => 'Easy Level',   'image_url' => 'uploads/cms/recipe-dish_a940a51bb141c5b02e8addc11a77e1cf_1788945281.jpg'],
    ];
}

// 8-Category Product Directory with 3D crimson-and-white stage real-pack graphics (zero wheat stems)
$h2_category_list = [
    ['num' => '01', 'img' => 'uploads/cms/h2-cat-atta.jpg',   'title' => 'Whole Wheat Atta',     'items' => 'Chakki Fresh Atta, MP Sharbati Atta and Special Tandoori Atta.',      'url' => 'products?category=atta#catalog'],
    ['num' => '02', 'img' => 'uploads/cms/h2-cat-besan.jpg',  'title' => 'Chana Besan',          'items' => 'Regular Besan, Barik Besan, Mota Besan and Dardara Besan.',          'url' => 'products?category=besan#catalog'],
    ['num' => '03', 'img' => 'uploads/cms/h2-cat-maida.jpg',  'title' => 'Maida & Halwai Flour', 'items' => 'Fine Maida and Special Halwai Maida for snacks, bakery and sweets.', 'url' => 'products?category=maida#catalog'],
    ['num' => '04', 'img' => 'uploads/cms/h2-cat-sooji.jpg',  'title' => 'Sooji, Rawa & Daliya', 'items' => 'Special Sooji, Kesari Rawa and Whole Wheat Daliya packs.',           'url' => 'products?category=sooji_rawa#catalog'],
    ['num' => '05', 'img' => 'uploads/cms/h2-cat-poha.jpg',   'title' => 'Poha',                 'items' => 'Everyday and Premium Poha for light Indian breakfast recipes.',      'url' => 'products?category=poha#catalog'],
    ['num' => '06', 'img' => 'uploads/cms/h2-cat-pulses.jpg', 'title' => 'Pulses & Cereals',     'items' => 'Cleaned everyday pulses and grains packed for regular kitchen use.', 'url' => 'products?category=pulses#catalog'],
    ['num' => '07', 'img' => 'uploads/cms/h2-cat-soya.jpg',   'title' => 'Soya Products',        'items' => 'Soya Chunks, Mini Soya Chunks and Soya Granules for daily cooking.', 'url' => 'products?category=soya#catalog'],
    ['num' => '08', 'img' => 'uploads/cms/h2-cat-pasta.jpg',  'title' => 'Pasta & Vermicelli',   'items' => 'Durum Wheat Pasta, Macaroni and Vermicelli for quick family meals.', 'url' => 'products?category=pasta_vermicelli#catalog'],
];

function h2_asset_exists(string $path): bool {
    $p = trim($path);
    if ($p === '') return false;
    if (strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0) return true;
    return is_file(__DIR__ . '/' . ltrim($p, '/'));
}

$normal_img = trim((string)($h2['brands']['normal_img'] ?? ''));
$premium_img = trim((string)($h2['brands']['premium_img'] ?? ''));
$normal_has_img = h2_asset_exists($normal_img);
$premium_has_img = h2_asset_exists($premium_img);
$hero_img = trim((string)($h2['hero']['img'] ?? 'uploads/cms/h2-hero-showcase.jpg'));
$hero_has_img = h2_asset_exists($hero_img);
if (empty($h2_hero_slides)) {
    $h2_hero_slides = !empty($h2['hero']['slides']) ? $h2['hero']['slides'] : $h2_default_hero_slides;
}
$hero_slides_valid = [];
foreach ($h2_hero_slides as $hs) {
    if (h2_asset_exists($hs['bg'])) {
        $hero_slides_valid[] = $hs;
    }
}
if (empty($hero_slides_valid)) {
    $hero_slides_valid = $h2_default_hero_slides;
}
$hero_slide_count = count($hero_slides_valid);
$quotes = $h2['trust']['quotes'];
$first_quote = $quotes[0] ?? ['text' => '', 'author' => '', 'role' => ''];

// Structured Data (SEO JSON-LD)
$h2_json_ld = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'Organization',
            'name' => 'Double Trishul Foods',
            'url' => 'https://doubletrishulatta.com/',
            'logo' => 'https://doubletrishulatta.com/assets/img/logo/logo.png',
            'telephone' => $site_contact['phone_primary'],
            'email' => $site_contact['email_primary'],
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => $site_contact['address_headoffice'],
                'addressLocality' => 'Agra',
                'addressRegion' => 'Uttar Pradesh',
                'postalCode' => '282006',
                'addressCountry' => 'IN',
            ],
            'sameAs' => array_values(array_filter([
                $site_contact['facebook_url'] ?? '',
                $site_contact['instagram_url'] ?? '',
            ])),
        ],
        [
            '@type' => 'Brand',
            'name' => 'Double Trishul',
            'description' => 'Everyday Indian food staples from Agra including Chakki Atta, Chana Besan, Maida, Sooji, Rawa, Poha and Soya Products.',
        ],
        [
            '@type' => 'Brand',
            'name' => 'Double Trishul Premium',
            'description' => 'Premium food product line from Agra featuring Sharbati Atta, Barik Besan, Wheat Daliya, Pulses, Durum Wheat Pasta and Vermicelli.',
        ],
    ],
];

$css_ver = is_file(__DIR__ . '/assets/css/home-2.css') ? filemtime(__DIR__ . '/assets/css/home-2.css') : time();
$js_ver  = is_file(__DIR__ . '/assets/js/home-2.js') ? filemtime(__DIR__ . '/assets/js/home-2.js') : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Double Trishul Foods Agra — Chakki Atta, Besan, Maida, Sooji, Poha, Pulses &amp; Pasta</title>
  <meta name="description" content="Double Trishul Foods (Agra) supplies 100% vegetarian food products across two ranges — Double Trishul &amp; Double Trishul Premium: Chakki Atta, Sharbati Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya Chunks and Pasta.">
  <meta name="theme-color" content="#C51F2B">

  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/logo/favicon.png">

  <!-- Strictly Inter & DM Sans -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <!-- Standalone Red & White Stylesheet -->
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $css_ver; ?>">

  <!-- Organization & Brand Structured Data -->
  <script type="application/ld+json"><?php echo json_encode($h2_json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</head>
<body class="h2-body">
  <a href="#h2-main" class="h2-skip-link">Skip to content</a>

<?php
  $v2_active = 'home';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="h2-main">
    <!-- ======================================================================
         HERO SECTION — Full-Width Home 1 Banners Seamlessly Feathered Into Red & White Copy
         Zero blurred sidebars · Zero cropped packs/faces · Heading & CTAs right above the fold
         ====================================================================== -->
    <section class="h2-hero h2-hero-banner-shell" id="h2-hero" aria-labelledby="h2-hero-title">
      <div class="h2-hero-stage" id="h2HeroSlider" role="region" aria-roledescription="carousel" aria-label="Double Trishul Featured Banners">
        <!-- Right-Anchored Full 16:9 Home 1 Banner Slides (feathers seamlessly into white left column!) -->
        <div class="h2-hero-media-layer" id="h2HeroSlides">
          <?php foreach ($hero_slides_valid as $idx => $slide):
            $is_first = ($idx === 0);
            $slide_bg = $slide['bg'];
          ?>
          <div class="h2-hero-slide <?php echo $is_first ? 'is-active' : ''; ?>"
               role="group"
               aria-roledescription="slide"
               aria-label="<?php echo 'Slide ' . ($idx + 1) . ' of ' . $hero_slide_count; ?>"
               aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>">
            <img src="<?php echo htmlspecialchars($slide_bg); ?>"
                 alt="<?php echo htmlspecialchars($slide['alt']); ?>"
                 class="h2-hero-slide-img"
                 width="1600"
                 height="900"
                 <?php if ($is_first): ?>fetchpriority="high"<?php else: ?>loading="lazy"<?php endif; ?>
                 decoding="async">
          </div>
          <?php endforeach; ?>
        </div>

      </div>

      <!-- Image-Matched Brand Copy, CTAs & Facts (Synced frame-for-frame with right banner!) -->
      <div class="h2-hero-overlay-wrap">
        <div class="h2-container h2-hero-overlay-inner">
          <div class="h2-hero-overlay-copy">
            <div class="h2-hero-copy-stack" id="h2HeroCopyStack">
              <?php foreach ($hero_slides_valid as $idx => $slide):
                $is_first = ($idx === 0);
                $s_eyebrow = !empty($slide['eyebrow']) ? $slide['eyebrow'] : $h2['hero']['eyebrow'];
                $s_t1      = !empty($slide['title_1']) ? $slide['title_1'] : $h2['hero']['title_1'];
                $s_t2      = !empty($slide['title_2']) ? $slide['title_2'] : $h2['hero']['title_2'];
                $s_desc    = !empty($slide['desc'])    ? $slide['desc']    : $h2['hero']['desc'];
                $s_cta_t   = !empty($slide['cta_txt']) ? $slide['cta_txt'] : $h2['hero']['cta_1_txt'];
                $s_cta_u   = !empty($slide['cta_url']) ? $slide['cta_url'] : $h2['hero']['cta_1_url'];
              ?>
              <div class="h2-hero-copy-item <?php echo $is_first ? 'is-active' : ''; ?>"
                   data-hero-copy="<?php echo $idx; ?>"
                   aria-hidden="<?php echo $is_first ? 'false' : 'true'; ?>">
                <span class="h2-eyebrow h2-hero-bar-eyebrow">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2v20M6 5c0 4.5 2.6 6.5 6 6.5s6-2 6-6.5M9 3.5c0 2.5 1.3 4 3 4s3-1.5 3-4"/>
                  </svg>
                  <span><?php echo htmlspecialchars($s_eyebrow); ?></span>
                </span>

                <?php if ($is_first): ?>
                <h1 class="h2-hero-overlay-title" id="h2-hero-title">
                  <span><?php echo htmlspecialchars($s_t1); ?></span>
                  <span class="is-red"><?php echo htmlspecialchars($s_t2); ?></span>
                </h1>
                <?php else: ?>
                <h2 class="h2-hero-overlay-title">
                  <span><?php echo htmlspecialchars($s_t1); ?></span>
                  <span class="is-red"><?php echo htmlspecialchars($s_t2); ?></span>
                </h2>
                <?php endif; ?>

                <p class="h2-hero-overlay-desc"><?php echo htmlspecialchars($s_desc); ?></p>

                <div class="h2-hero-overlay-actions">
                  <a href="<?php echo htmlspecialchars($s_cta_u); ?>" class="h2-btn h2-btn-red" <?php if (!$is_first): ?>tabindex="-1"<?php endif; ?>>
                    <span><?php echo htmlspecialchars($s_cta_t); ?></span>
                    <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
                  </a>
                  <a href="<?php echo htmlspecialchars($h2['hero']['cta_2_url']); ?>" class="h2-btn h2-btn-outline" <?php if (!$is_first): ?>tabindex="-1"<?php endif; ?>>
                    <span><?php echo htmlspecialchars($h2['hero']['cta_2_txt']); ?></span>
                  </a>
                </div>
              </div>
              <?php endforeach; ?>
            </div>

            <div class="h2-hero-overlay-facts" aria-label="Company Highlights">
              <div class="h2-fact"><span class="h2-fact-val">45+ Yrs</span><span class="h2-fact-label">Based in Agra</span></div>
              <div class="h2-fact"><span class="h2-fact-val"><?php echo (int)$total_products; ?></span><span class="h2-fact-label">Products</span></div>
              <div class="h2-fact"><span class="h2-fact-val">8</span><span class="h2-fact-label">Categories</span></div>
              <div class="h2-fact"><span class="h2-fact-val">2 Ranges</span><span class="h2-fact-label">Everyday &amp; Premium</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         SECTION 1 — FULL-WIDTH DUAL BRAND SHOWCASE (2 Logos + 2 Clickable 4:3 Slots)
         NO generated graphics inside the 2 slots — exact designer specs displayed!
         ====================================================================== -->
    <section class="h2-brands h2-has-parallax" id="h2-brands" aria-labelledby="h2-brands-heading">
      <div class="h2-edge-accent h2-brands-wheat-right" data-parallax="down" aria-hidden="true">
        <img src="uploads/cms/h2-wheat-3d-right.png" alt="" width="900" height="900" loading="lazy">
      </div>

      <div class="h2-container">
        <header class="h2-brands-header" data-h2-reveal>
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
            <span><?php echo htmlspecialchars($h2['brands']['eyebrow']); ?></span>
          </span>

          <h2 class="h2-h2" id="h2-brands-heading">
            <span><?php echo htmlspecialchars($h2['brands']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($h2['brands']['title_2']); ?></span>
          </h2>
          <p class="h2-lead"><?php echo htmlspecialchars($h2['brands']['desc']); ?></p>
        </header>
      </div>

<?php
  $v2_db_data = [
      'normal_name'     => $h2['brands']['normal_name'],
      'normal_sub'      => $h2['brands']['normal_sub'],
      'normal_url'      => $h2['brands']['normal_url'],
      'normal_img'      => $normal_img,
      'normal_has_img'  => $normal_has_img,
      'normal_count'    => $normal_count,
      'premium_name'    => $h2['brands']['premium_name'],
      'premium_sub'     => $h2['brands']['premium_sub'],
      'premium_url'     => $h2['brands']['premium_url'],
      'premium_img'     => $premium_img,
      'premium_has_img' => $premium_has_img,
      'premium_count'   => $premium_count,
  ];
  include __DIR__ . '/includes/v2-dual-brands.php';
?>

      <?php if (false): /* QUICK FILTER TEMPORARILY HIDDEN */ ?>
      <div class="h2-container">
        <nav class="h2-portfolio-strip" aria-label="Quick filter by category">
          <div class="h2-portfolio-bar">
            <span class="h2-portfolio-label">
              <i data-lucide="sliders-horizontal" width="13" height="13" aria-hidden="true"></i>
              <span>Quick Filter</span>
            </span>
            <div class="h2-portfolio-chips">
              <?php foreach ($h2_category_list as $cat): ?>
                <a href="<?php echo htmlspecialchars($cat['url']); ?>" class="h2-chip">
                  <span><?php echo htmlspecialchars($cat['title']); ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        </nav>
      </div>
      <?php endif; ?>
    </section>

    <?php if (false): /* MARQUEE SECTION TEMPORARILY HIDDEN */ ?>
    <!-- ======================================================================
         SEPARATE FULL-WIDTH DUAL MARQUEE SECTION (Dedicated Nano Banana BG, ZERO Blur)
         ====================================================================== -->
    <section class="h2-marquee-band" id="h2-marquee-band" aria-label="Double Trishul Full Range Highlights">
      <div class="h2-sec-bg is-marquee" aria-hidden="true">
        <img src="uploads/cms/h2-bg-marquee-vivid.jpg" alt="" width="1344" height="756" loading="lazy">
      </div>

      <?php if (false): /* FULL KITCHEN RANGE · AGRA BADGE TEMPORARILY HIDDEN */ ?>
      <div class="h2-container h2-marquee-head">
        <span class="h2-eyebrow">
          <i data-lucide="sparkles" width="13" height="13" aria-hidden="true"></i>
          <span>Full Kitchen Range · Agra</span>
        </span>
      </div>
      <?php endif; ?>

      <div class="h2-marquee-stack">
        <!-- Row 1: Right -> Left (Solid Brand Crimson-Red Category Pills) -->
        <div class="h2-marquee-row">
          <div class="h2-marquee-track is-rtl">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
              <div class="h2-marquee-group"<?php echo $loop === 1 ? ' aria-hidden="true"' : ''; ?>>
                <?php foreach ($h2_category_list as $cat): ?>
                  <a href="<?php echo htmlspecialchars($cat['url']); ?>"
                     class="h2-mq-pill is-red"<?php echo $loop === 1 ? ' tabindex="-1"' : ''; ?>>
                    <span class="h2-mq-dot" aria-hidden="true"></span>
                    <span><?php echo htmlspecialchars($cat['title']); ?></span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endfor; ?>
          </div>
        </div>

        <!-- Row 2: Left -> Right (Matching Light Blush-White Product & Brand Pills) -->
        <?php
          $h2_mq_items = [
            ['label' => 'Chakki Fresh Atta',      'url' => 'chakki-atta'],
            ['label' => 'MP Sharbati Atta',       'url' => 'sharbati-atta'],
            ['label' => 'Special Tandoori Atta',  'url' => 'special-tandoori-atta'],
            ['label' => 'Premium Barik Besan',    'url' => 'barik-besan'],
            ['label' => 'Halwai Maida',           'url' => 'halwai-maida'],
            ['label' => 'Special Sooji',          'url' => 'special-sooji'],
            ['label' => 'Kesari Rawa',            'url' => 'premium-kesari-rawa'],
            ['label' => 'Whole Wheat Daliya',     'url' => 'daliya'],
            ['label' => 'Premium Poha',           'url' => 'premium-poha'],
            ['label' => 'Pulses & Cereals',       'url' => 'pulses-cereals'],
            ['label' => 'Soya Chunks',            'url' => 'premium-soya-chunks'],
            ['label' => 'Durum Wheat Pasta',      'url' => 'sharbati'],
            ['label' => 'Vermicelli',             'url' => 'vermicelli'],
            ['label' => '45+ Years · Agra',       'url' => 'about-us'],
            ['label' => '100% Pure Vegetarian',   'url' => 'products'],
          ];
        ?>
        <div class="h2-marquee-row">
          <div class="h2-marquee-track is-ltr">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
              <div class="h2-marquee-group"<?php echo $loop === 1 ? ' aria-hidden="true"' : ''; ?>>
                <?php foreach ($h2_mq_items as $mqi): ?>
                  <a href="<?php echo htmlspecialchars($mqi['url']); ?>"
                     class="h2-mq-pill is-light"<?php echo $loop === 1 ? ' tabindex="-1"' : ''; ?>>
                    <span class="h2-mq-dot" aria-hidden="true"></span>
                    <span><?php echo htmlspecialchars($mqi['label']); ?></span>
                  </a>
                <?php endforeach; ?>
              </div>
            <?php endfor; ?>
          </div>
        </div>
      </div>
    </section>
    <?php endif; ?>

    <!-- ======================================================================
         SECTION 3 — WHY DOUBLE TRISHUL (Interactive 3-Tab Showcase)
         ====================================================================== -->
    <section class="h2-craft" id="h2-craft" aria-labelledby="h2-craft-heading">
      <div class="h2-container">
        <header class="h2-craft-head">
          <div>
            <span class="h2-eyebrow">
              <i data-lucide="shield-check" width="14" height="14" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($h2['craft']['eyebrow']); ?></span>
            </span>
            <h2 class="h2-h2" id="h2-craft-heading">
              <span><?php echo htmlspecialchars($h2['craft']['title_1']); ?></span>
              <span class="is-red"><?php echo htmlspecialchars($h2['craft']['title_2']); ?></span>
            </h2>
            <p class="h2-lead"><?php echo htmlspecialchars($h2['craft']['desc']); ?></p>
          </div>
          <a href="about-us#a2-quality" class="h2-btn h2-btn-outline">
            <span>Our Quality Process</span>
            <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
          </a>
        </header>

        <div class="h2-tablist" role="tablist" id="h2CraftTablist" aria-label="Double Trishul Highlights">
          <?php foreach ($h2['craft']['tabs'] as $ti => $tab):
            $is_first = ($ti === 0);
            $tab_num = str_pad((string)($ti + 1), 2, '0', STR_PAD_LEFT);
          ?>
            <button type="button"
                    role="tab"
                    id="h2-tab-<?php echo $ti; ?>"
                    data-panel="h2-panel-<?php echo $ti; ?>"
                    class="h2-tab-btn"
                    aria-selected="<?php echo $is_first ? 'true' : 'false'; ?>"
                    tabindex="<?php echo $is_first ? '0' : '-1'; ?>">
              <span class="h2-tab-num"><?php echo $tab_num; ?></span>
              <span><?php echo htmlspecialchars($tab['label']); ?></span>
            </button>
          <?php endforeach; ?>
        </div>

        <div class="h2-tabpanels" id="h2CraftPanels">
          <?php
            $tab_icons = ['home', 'layout-grid', 'shield-check'];
            foreach ($h2['craft']['tabs'] as $ti => $tab):
              $is_first = ($ti === 0);
              $icon_name = $tab_icons[$ti] ?? 'check';
              $tab_img = trim((string)($tab['img'] ?? ''));
          ?>
            <div role="tabpanel"
                 id="h2-panel-<?php echo $ti; ?>"
                 aria-labelledby="h2-tab-<?php echo $ti; ?>"
                 class="h2-tabpanel"
                 <?php echo $is_first ? 'tabindex="0"' : 'hidden="until-found"'; ?>>
              <div class="h2-panel-inner">
                <div class="h2-panel-media">
                  <?php if (h2_asset_exists($tab_img)): ?>
                    <img src="<?php echo htmlspecialchars($tab_img); ?>"
                         alt="<?php echo htmlspecialchars($tab['title']); ?>"
                         width="1200" height="900" loading="lazy">
                  <?php endif; ?>
                </div>
                <div class="h2-panel-copy">
                  <div class="h2-panel-icon" aria-hidden="true">
                    <i data-lucide="<?php echo $icon_name; ?>" width="22" height="22"></i>
                  </div>
                  <h3 class="h2-panel-title"><?php echo htmlspecialchars($tab['title']); ?></h3>
                  <p class="h2-panel-text"><?php echo htmlspecialchars($tab['text']); ?></p>
                  <ul class="h2-panel-points">
                    <?php foreach (['p1', 'p2', 'p3'] as $pk): if (!empty(trim((string)($tab[$pk] ?? '')))): ?>
                      <li>
                        <span class="h2-point-icon" aria-hidden="true">
                          <i data-lucide="check" width="13" height="13"></i>
                        </span>
                        <span><?php echo htmlspecialchars($tab[$pk]); ?></span>
                      </li>
                    <?php endif; endforeach; ?>
                  </ul>
                  <a href="products" class="h2-btn h2-btn-red">
                    <span>Browse All Products</span>
                    <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         SECTION 4 — FEATURED RECIPES (Smooth Auto-Sliding Accessible Carousel)
         ====================================================================== -->
    <section class="h2-recipes h2-has-parallax" id="h2-recipes" aria-labelledby="h2-recipes-heading">
      <div class="h2-sec-bg is-recipes" aria-hidden="true">
        <img src="uploads/cms/h2-bg-recipes.jpg" alt="" width="1376" height="768" loading="lazy">
      </div>
      <div class="h2-edge-accent h2-recipes-wheat-left" data-parallax="up" aria-hidden="true">
        <img src="uploads/cms/h2-wheat-3d-left.png" alt="" width="900" height="900" loading="lazy">
      </div>

      <div class="h2-container">
        <header class="h2-recipes-head" data-h2-reveal>
          <div>
            <span class="h2-eyebrow">
              <i data-lucide="chef-hat" width="14" height="14" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($h2['recipes']['eyebrow']); ?></span>
            </span>
            <h2 class="h2-h2" id="h2-recipes-heading">
              <span><?php echo htmlspecialchars($h2['recipes']['title_1']); ?></span>
              <span class="is-red"><?php echo htmlspecialchars($h2['recipes']['title_2']); ?></span>
            </h2>
            <p class="h2-lead"><?php echo htmlspecialchars($h2['recipes']['desc']); ?></p>
          </div>

          <a href="recipes" class="h2-btn h2-btn-outline">
            <span>View All Recipes</span>
            <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
          </a>
        </header>

        <div id="h2RecipeCarousel" aria-roledescription="carousel" aria-label="Featured Recipes">
          <div style="display:flex; justify-content:flex-end; margin-bottom:1rem; position:relative; z-index:2;">
            <div class="h2-slider-controls">
              <button type="button" class="h2-carousel-btn" data-direction="previous" aria-label="Previous recipe">
                <i data-lucide="arrow-left" width="18" height="18" aria-hidden="true"></i>
              </button>
              <button type="button" class="h2-carousel-btn" data-direction="next" aria-label="Next recipe">
                <i data-lucide="arrow-right" width="18" height="18" aria-hidden="true"></i>
              </button>
            </div>
          </div>

          <div class="h2-carousel-track" tabindex="0" role="group" aria-label="Recipe slides">
            <?php
              $rec_total = count($db_recipes);
              foreach ($db_recipes as $ri => $rec):
                $r_img = trim((string)($rec['image_url'] ?? ''));
                $r_exists = h2_asset_exists($r_img);
                $r_href = !empty($rec['slug']) ? $rec['slug'] : 'recipes';
            ?>
              <div class="h2-recipe-slide"
                   role="group"
                   aria-roledescription="slide"
                   aria-label="<?php echo ($ri + 1) . ' of ' . $rec_total; ?>"
                   data-marker-name="Go to recipe <?php echo ($ri + 1); ?>: <?php echo htmlspecialchars($rec['title']); ?>">
                <a href="<?php echo htmlspecialchars($r_href); ?>" class="h2-recipe-card">
                  <div class="h2-recipe-img-wrap">
                    <?php if ($r_exists): ?>
                      <img src="<?php echo htmlspecialchars($r_img); ?>"
                           alt="<?php echo htmlspecialchars($rec['title']); ?>"
                           width="640" height="480" loading="lazy">
                    <?php endif; ?>
                    <?php if (!empty($rec['category'])): ?>
                      <span class="h2-recipe-tag"><?php echo htmlspecialchars($rec['category']); ?></span>
                    <?php endif; ?>
                  </div>
                  <div class="h2-recipe-body">
                    <h3 class="h2-recipe-title"><?php echo htmlspecialchars($rec['title']); ?></h3>
                    <div class="h2-recipe-meta">
                      <span style="display:inline-flex; align-items:center; gap:0.35rem;">
                        <i data-lucide="clock" width="14" height="14" aria-hidden="true"></i>
                        <span><?php echo htmlspecialchars($rec['prep_time'] ?: '25 Mins'); ?></span>
                      </span>
                      <span class="h2-recipe-go">
                        <span>View Recipe</span>
                        <i data-lucide="arrow-right" width="14" height="14" aria-hidden="true"></i>
                      </span>
                    </div>
                  </div>
                </a>
              </div>
            <?php endforeach; ?>
          </div>

          <p class="h2-visually-hidden" role="status" aria-live="polite"></p>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         SECTION 5 — AGRA HERITAGE, REVIEWS, GALLERY STRIP & ENQUIRY CTA
         ====================================================================== -->
    <section class="h2-trust" id="h2-trust" aria-labelledby="h2-trust-heading">
      <div class="h2-edge-accent h2-trust-wheat-right" aria-hidden="true">
        <img src="uploads/cms/h2-wheat-3d-right.png" alt="" width="900" height="900" loading="lazy">
      </div>

      <div class="h2-container">
        <div class="h2-trust-grid">
          <div data-h2-reveal>
            <span class="h2-eyebrow">
              <i data-lucide="award" width="14" height="14" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($h2['trust']['eyebrow']); ?></span>
            </span>
            <h2 class="h2-h2" id="h2-trust-heading">
              <span><?php echo htmlspecialchars($h2['trust']['title_1']); ?></span>
              <span class="is-red"><?php echo htmlspecialchars($h2['trust']['title_2']); ?></span>
            </h2>
            <p class="h2-lead"><?php echo htmlspecialchars($h2['trust']['desc']); ?></p>

            <ul class="h2-heritage-list">
              <li class="h2-heritage-item">
                <span class="h2-heritage-icon" aria-hidden="true"><i data-lucide="building-2" width="18" height="18"></i></span>
                <div>
                  <strong>Two Units in Agra</strong>
                  <span>Head Office at Rambagh &amp; Manufacturing Unit at Kuberpur, Firozabad Road.</span>
                </div>
              </li>
              <li class="h2-heritage-item">
                <span class="h2-heritage-icon" aria-hidden="true"><i data-lucide="store" width="18" height="18"></i></span>
                <div>
                  <strong>Homes, Halwais &amp; Retailers</strong>
                  <span>Regular supply of consumer packs and bulk bags for shops and distributors.</span>
                </div>
              </li>
              <li class="h2-heritage-item">
                <span class="h2-heritage-icon" aria-hidden="true"><i data-lucide="leaf" width="18" height="18"></i></span>
                <div>
                  <strong>100% Pure Vegetarian</strong>
                  <span>Flours, besan, semolina, poha, pulses, soya and pasta made for Indian kitchens.</span>
                </div>
              </li>
            </ul>

            <a href="about-us" class="h2-btn h2-btn-outline">
              <span>More About Double Trishul</span>
              <i data-lucide="arrow-right" class="is-arrow" aria-hidden="true"></i>
            </a>
          </div>

          <div data-h2-reveal>
            <div class="h2-quote-card" id="h2QuoteCard" aria-label="Customer and Retailer Reviews">
              <div class="h2-quote-top">
                <span class="h2-quote-mark" aria-hidden="true">“</span>
                <div class="h2-quote-controls">
                  <button type="button" class="h2-quote-ctrl" id="h2QuotePrev" aria-label="Previous review">
                    <i data-lucide="chevron-left" width="16" height="16" aria-hidden="true"></i>
                  </button>
                  <button type="button" class="h2-quote-ctrl" id="h2QuoteToggle" aria-label="Pause reviews rotation"></button>
                  <button type="button" class="h2-quote-ctrl" id="h2QuoteNext" aria-label="Next review">
                    <i data-lucide="chevron-right" width="16" height="16" aria-hidden="true"></i>
                  </button>
                </div>
              </div>

              <blockquote class="h2-quote-text" id="h2QuoteText">
                “<?php echo htmlspecialchars($first_quote['text']); ?>”
              </blockquote>

              <div class="h2-quote-foot">
                <div>
                  <div class="h2-quote-author" id="h2QuoteAuthor"><?php echo htmlspecialchars($first_quote['author']); ?></div>
                  <div class="h2-quote-role" id="h2QuoteRole"><?php echo htmlspecialchars($first_quote['role']); ?></div>
                </div>
                <div class="h2-quote-dots" id="h2QuoteDots" aria-label="Choose a review"></div>
              </div>
            </div>
          </div>
        </div>

        <!-- Bold Crimson Direct Enquiry / Call CTA Bar -->
        <div class="h2-cta-strip" data-h2-reveal>
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Direct Enquiry · Agra Office</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($h2['trust']['cta_title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($h2['trust']['cta_sub']); ?></p>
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

  <!-- Pass Reviews JSON Safely -->
  <script>
    window.H2_QUOTES = <?php echo json_encode($quotes, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
  </script>

  <!-- Lightweight Monoline Icons Only (Zero heavy GSAP/ScrollTrigger overhead) -->
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="assets/js/home-2.js?v=<?php echo $js_ver; ?>" defer></script>
</body>
</html>
