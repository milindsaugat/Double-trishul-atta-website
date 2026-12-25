<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — PRODUCTS PAGE 2 (Red & White Edition)
 * Design System: Exact parity with home-2.php & about-2.php
 *   - Universal Header (includes/v2-header.php) & Footer (includes/v2-footer.php)
 *   - Universal Full-Width Dual Brand Showcase (includes/v2-dual-brands.php)
 *   - Strictly DM Sans + Inter · Red #C51F2B & White #FFFFFF · Lucide icons · Zero WhatsApp
 * Live CMS: Synchronized with admin/products2-cms.php (site_settings key: products2_config)
 *           + live products catalog table.
 */
require_once __DIR__ . '/includes/db.php';

function p2_default_config(): array {
    return [
        'hero' => [
            'eyebrow' => 'Full Product Range · 8 Categories',
            'title_1' => 'Explore All Our',
            'title_2' => 'Food Products.',
            'desc'    => 'Browse Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya Chunks, Pasta and Vermicelli across both Double Trishul ranges.',
            'img'     => 'uploads/cms/h2-craft-range-packs.jpg',
        ],
        'hero_normal' => [
            'eyebrow' => 'Double Trishul · Standard Range',
            'title_1' => 'Standard Range',
            'title_2' => 'Daily Food Essentials.',
            'desc'    => 'Chakki Atta, Special Tandoori Atta, Maida, Halwai & Patent Maida, Sooji and Bran Dalia — clean, dependable packs for everyday cooking.',
            'img'     => 'uploads/cms/p2-hero-standard.jpg',
        ],
        'hero_premium' => [
            'eyebrow' => 'Double Trishul · Premium Range',
            'title_1' => 'Premium Range',
            'title_2' => 'Elevated Pantry Choices.',
            'desc'    => 'Sharbati Atta, Besan, Special Sooji, Kesari Rawa, Whole Wheat Daliya, Poha, Pulses, Soya, Pasta, Macaroni and Vermicelli.',
            'img'     => 'uploads/cms/p2-hero-premium.jpg',
        ],
        'catalog' => [
            'search_placeholder' => 'Search atta, besan, poha, pasta...',
            'bulk_title'         => 'Need retail or bulk rates?',
            'bulk_sub'           => 'Call our Agra office directly for shop, halwai or distributor orders.',
        ],
        'brands' => [
            'eyebrow'      => 'Two Product Ranges',
            'title_1'      => 'Two Ranges.',
            'title_2'      => 'One Trusted Name.',
            'desc'         => 'Regular packs for daily home cooking and our Premium range for extra kitchen needs.',
            'normal_name'  => 'Double Trishul',
            'normal_sub'   => 'Chakki Atta, Special Tandoori Atta, Maida varieties, Sooji & Bran Dalia.',
            'premium_name' => 'Double Trishul Premium',
            'premium_sub'  => 'Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta.',
        ],
        'cta' => [
            'title' => 'Need bulk, retail or dealership rates?',
            'sub'   => 'Call our Agra office or send an enquiry for Double Trishul and Double Trishul Premium products.',
        ],
    ];
}

function p2_resolve_cat_key(array $prod): string {
    $c = strtolower(trim((string)($prod['category'] ?? '')));
    $t = strtolower(trim((string)($prod['title'] ?? '')));
    if (strpos($c, 'pasta') !== false || strpos($c, 'macaroni') !== false || strpos($c, 'vermicelli') !== false ||
        strpos($t, 'pasta') !== false || strpos($t, 'macaroni') !== false || strpos($t, 'vermicelli') !== false) {
        return 'pasta_vermicelli';
    }
    if (strpos($c, 'bran') !== false || strpos($t, 'bran') !== false) return 'bran';
    if (strpos($c, 'atta') !== false || strpos($t, 'atta') !== false) return 'atta';
    if (strpos($c, 'maida') !== false || strpos($t, 'maida') !== false) return 'maida';
    if (strpos($c, 'besan') !== false || strpos($t, 'besan') !== false) return 'besan';
    if (strpos($c, 'daliya') !== false || strpos($c, 'dalia') !== false ||
        strpos($t, 'daliya') !== false || strpos($t, 'dalia') !== false) {
        return 'daliya';
    }
    if (strpos($c, 'sooji') !== false || strpos($c, 'suji') !== false || strpos($c, 'rawa') !== false || strpos($c, 'rava') !== false ||
        strpos($t, 'sooji') !== false || strpos($t, 'suji') !== false || strpos($t, 'rawa') !== false || strpos($t, 'rava') !== false) {
        return 'sooji_rawa';
    }
    if (strpos($c, 'poha') !== false || strpos($t, 'poha') !== false) return 'poha';
    if (strpos($c, 'soya') !== false || strpos($t, 'soya') !== false) return 'soya';
    return 'pulses';
}

function p2_asset_exists(string $path): bool {
    $p = trim($path);
    if ($p === '') return false;
    if (strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0) return true;
    return is_file(__DIR__ . '/' . ltrim($p, '/'));
}

$p2 = p2_default_config();
$site_contact = get_site_contact();
$db_products = [];

if (is_db_connected()) {
    $row_cfg = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'products2_config'");
    if (!empty($row_cfg['setting_value'])) {
        $dec = json_decode($row_cfg['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'hero_normal', 'hero_premium', 'catalog', 'brands', 'cta'] as $sk) {
                if (!empty($dec[$sk]) && is_array($dec[$sk])) {
                    $p2[$sk] = array_replace_recursive($p2[$sk], $dec[$sk]);
                }
            }
        }
    }

    $raw_prods = db_fetch_all("SELECT `id`, `slug`, `title`, `category`, `is_premium`, `sizes_json`, `image_url` FROM `products` WHERE `status` IS NULL OR `status` NOT IN ('out_of_stock','inactive','draft','unpublished') ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC");
    foreach ($raw_prods as $rp) {
        $sizes_arr = json_decode((string)($rp['sizes_json'] ?? '[]'), true);
        $db_products[] = [
            'slug'       => trim((string)$rp['slug']),
            'title'      => trim((string)$rp['title']),
            'category'   => trim((string)$rp['category']),
            'is_premium' => (int)$rp['is_premium'],
            'sizes'      => is_array($sizes_arr) ? array_values(array_filter(array_map('strval', $sizes_arr))) : [],
            'image_url'  => trim((string)$rp['image_url']),
        ];
    }
}

// Verified exact 24 real products fallback (matches database/setup.sql & uploads/cms/)
if (empty($db_products)) {
    $db_products = [
        ['slug' => 'chakki-atta',           'title' => 'Chakki Atta',                  'category' => 'Atta',             'is_premium' => 0, 'sizes' => ['10 kg','44 kg','50 kg'], 'image_url' => 'uploads/cms/dt_chakki-atta_1788774846.jpeg'],
        ['slug' => 'special-tandoori-atta', 'title' => 'Special Tandoori Atta',        'category' => 'Atta',             'is_premium' => 0, 'sizes' => ['50 kg'],                 'image_url' => 'uploads/cms/dt_n-special-tandoori-aata-jpg_1788348725.jpeg'],
        ['slug' => 'maida',                 'title' => 'Maida',                        'category' => 'Maida',            'is_premium' => 0, 'sizes' => ['500 g'],                 'image_url' => 'uploads/cms/dt_maida2-jpg_1788332253.jpeg'],
        ['slug' => 'sooji',                 'title' => 'Sooji',                        'category' => 'Sooji (Rawa)',     'is_premium' => 0, 'sizes' => ['500 g'],                 'image_url' => 'uploads/cms/dt_sooji-jpg_1788335867.jpeg'],
        ['slug' => 'sharbati-atta',         'title' => 'Sharbati Chakki Atta',         'category' => 'Atta',             'is_premium' => 1, 'sizes' => ['10 kg','44 kg','50 kg'], 'image_url' => 'uploads/cms/dt_sharbati-aata-jpg_1788333470.jpeg'],
        ['slug' => 'besan',                 'title' => 'Besan',                        'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => ['35 kg'],                 'image_url' => 'uploads/cms/dt_besan-jpg_1788264394.jpeg'],
        ['slug' => 'dardara-besan',         'title' => 'Dardara Besan',                'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => ['35 kg'],                 'image_url' => 'uploads/cms/dt_dardara-besan-jpg_1788265119.jpeg'],
        ['slug' => 'mota-besan',            'title' => 'Mota Besan',                   'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => ['35 kg'],                 'image_url' => 'uploads/cms/product-mota-besan_n-mota-besan-jpg_1788347745.jpeg'],
        ['slug' => 'halwai-maida',          'title' => 'Halwai Maida',                 'category' => 'Maida',            'is_premium' => 0, 'sizes' => ['44 kg','50 kg'],         'image_url' => 'uploads/cms/dt_halwai-maida-jpg_1788263411.jpeg'],
        ['slug' => 'patent-maida',          'title' => 'Patent Maida',                 'category' => 'Maida',            'is_premium' => 0, 'sizes' => ['50 kg'],                 'image_url' => 'uploads/cms/product-halwai-maida-1788336908_maida-jpg_1788336917.jpeg'],
        ['slug' => 'special-sooji',         'title' => 'Special Sooji',                'category' => 'Sooji (Rawa)',     'is_premium' => 1, 'sizes' => ['50 kg'],                 'image_url' => 'uploads/cms/dt_special-sooji-jpg_1788336535.jpeg'],
        ['slug' => 'poha',                  'title' => 'Poha',                         'category' => 'Poha',             'is_premium' => 1, 'sizes' => ['500 g'],                 'image_url' => 'uploads/cms/product-poha_poha1-jpg_1788342828.jpeg'],
        ['slug' => 'barik-besan',           'title' => 'Premium Barik Besan',          'category' => 'Pure Besan',       'is_premium' => 1, 'sizes' => ['500 g','35 kg'],         'image_url' => 'uploads/cms/dt_barik-besan-jpg_1788262533.jpeg'],
        ['slug' => 'premium-kesari-rawa',   'title' => 'Premium Kesari Rawa',          'category' => 'Sooji (Rawa)',     'is_premium' => 1, 'sizes' => ['500 g'],                 'image_url' => 'uploads/cms/product-atta_kesari-rawa-jpg_1788168751.jpeg'],
        ['slug' => 'daliya',                'title' => 'Premium Whole Wheat Daliya',   'category' => 'Daliya',           'is_premium' => 1, 'sizes' => ['500 g','1 kg'],          'image_url' => 'uploads/cms/product-daliya_daliya-jpg_1788161856.jpeg'],
        ['slug' => 'premium-poha',          'title' => 'Premium Poha',                 'category' => 'Poha',             'is_premium' => 1, 'sizes' => ['500 g'],                 'image_url' => 'uploads/cms/product-besan_poha-jpg_1788259000.jpeg'],
        ['slug' => 'pulses-cereals',        'title' => 'Premium Pulses & Cereals',     'category' => 'Pulses & Cereals', 'is_premium' => 1, 'sizes' => ['500 g','1 kg'],          'image_url' => 'uploads/cms/product-chana-sattu_pulses-n-cereals-jpg_1788259575.jpeg'],
        ['slug' => 'premium-soya-chunks',   'title' => 'Premium Soya Chunks',          'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => ['200 g'],                 'image_url' => 'uploads/cms/dt_premium-soya-chuncks_1788350417.jpeg'],
        ['slug' => 'soya-chunks',           'title' => 'Premium Soya Chunks',          'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => ['200 g'],                 'image_url' => 'uploads/cms/product-chana-dal_soya-chunks-jpg_1788260044.jpeg'],
        ['slug' => 'mini-soya-chunks',      'title' => 'Premium Mini Soya Chunks',     'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => ['200 g'],                 'image_url' => 'uploads/cms/product-missi-atta_mini-soya-chunks-jpg_1788249099.jpeg'],
        ['slug' => 'soya-granules',         'title' => 'Premium Soya Granules',        'category' => 'Soya Chunks',      'is_premium' => 1, 'sizes' => ['200 g'],                 'image_url' => 'uploads/cms/product-soya-granules_soya-granules-jpg_1788260623.jpeg'],
        ['slug' => 'sharbati',              'title' => 'Premium Durum Wheat Pasta',    'category' => 'Pasta',            'is_premium' => 1, 'sizes' => ['20 kg'],                 'image_url' => 'uploads/cms/product-sharbati_pasta-jpg_1788254929.jpeg'],
        ['slug' => 'durum-wheat-macaroni',  'title' => 'Premium Durum Wheat Macaroni', 'category' => 'Macaroni/Pasta',   'is_premium' => 1, 'sizes' => ['20 kg'],                 'image_url' => 'uploads/cms/product-multigrain_macaroni-jpg_1788246854.jpeg'],
        ['slug' => 'vermicelli',            'title' => 'Premium Vermicelli',           'category' => 'Vermicelli',       'is_premium' => 1, 'sizes' => ['20 kg'],                 'image_url' => 'uploads/cms/product-moong-dal_vermicelli-jpg_1788260831.jpeg'],
    ];
}

// Taxonomy & live counts
$p2_cats = [
    'all'              => ['title' => 'All Food Products',     'desc' => 'Complete Double Trishul range across both regular and Premium packs.'],
    'atta'             => ['title' => 'Whole Wheat Atta',      'desc' => 'Chakki Atta, MP Sharbati Atta and Special Tandoori Atta for daily rotis and breads.'],
    'besan'            => ['title' => 'Chana Besan',           'desc' => 'Regular, Barik, Mota and Dardara Besan for snacks, kadhi and sweets.'],
    'maida'            => ['title' => 'Maida & Halwai Flour',  'desc' => 'Fine Maida, Halwai Maida and Patent Maida for bakery, puris and sweets.'],
    'sooji_rawa'       => ['title' => 'Sooji & Rawa',          'desc' => 'Sooji, Special Sooji and Kesari Rawa packs for daily cooking and sweets.'],
    'daliya'           => ['title' => 'Whole Wheat Daliya',    'desc' => 'Clean broken whole wheat daliya for healthy daily meals and sweets.'],
    'bran'             => ['title' => 'Bran',                  'desc' => 'Clean whole wheat bran and fibre-rich milling essentials (upcoming Standard uploads).'],
    'poha'             => ['title' => 'Poha',                  'desc' => 'Clean, soft-cooking Poha for quick morning breakfasts.'],
    'pulses'           => ['title' => 'Pulses & Cereals',      'desc' => 'Cleaned everyday pulses and grains packed for regular home cooking.'],
    'soya'             => ['title' => 'Soya Products',         'desc' => 'Soya Chunks, Mini Soya Chunks and Soya Granules for everyday curries and snacks.'],
    'pasta_vermicelli' => ['title' => 'Pasta & Vermicelli',    'desc' => 'Durum Wheat Pasta, Macaroni and Vermicelli for quick family meals.'],
];

$normal_count = 0;
$premium_count = 0;
$cat_counts = array_fill_keys(array_keys($p2_cats), 0);
$range_cat_counts = [
    'all'     => array_fill_keys(array_keys($p2_cats), 0),
    'normal'  => array_fill_keys(array_keys($p2_cats), 0),
    'premium' => array_fill_keys(array_keys($p2_cats), 0),
];
$enriched = [];

foreach ($db_products as $idx => $pr) {
    $is_prem = (int)$pr['is_premium'] === 1;
    $rk = $is_prem ? 'premium' : 'normal';
    if ($is_prem) $premium_count++;
    else $normal_count++;
    $ck = p2_resolve_cat_key($pr);
    $cat_counts['all']++;
    $cat_counts[$ck] = ($cat_counts[$ck] ?? 0) + 1;
    $range_cat_counts['all']['all']++;
    $range_cat_counts['all'][$ck] = ($range_cat_counts['all'][$ck] ?? 0) + 1;
    $range_cat_counts[$rk]['all']++;
    $range_cat_counts[$rk][$ck] = ($range_cat_counts[$rk][$ck] ?? 0) + 1;
    $pr['cat_key'] = $ck;
    $pr['order'] = $idx;
    $enriched[] = $pr;
}
$total_products = count($enriched);

$count_active_cats = static function (array $map): int {
    $n = 0;
    foreach ($map as $k => $v) {
        if ($k !== 'all' && $v > 0) $n++;
    }
    return $n;
};
$all_cat_total = $count_active_cats($range_cat_counts['all']);
$std_cat_total = $count_active_cats($range_cat_counts['normal']);
$prm_cat_total = $count_active_cats($range_cat_counts['premium']);

// Parse URL query params safely for SSR initial active filter
$raw_get_range = isset($_GET['range']) ? strtolower(trim((string)$_GET['range'])) : null;
$raw_get_cat   = strtolower(trim((string)($_GET['category'] ?? 'all')));
$req_q         = trim((string)($_GET['q'] ?? ''));

if ($raw_get_range !== null && in_array($raw_get_range, ['all', 'normal', 'premium'], true)) {
    $req_range = $raw_get_range;
} elseif ($raw_get_cat !== 'all' || $req_q !== '') {
    // Deep links like /products?category=besan or ?q=... search across both ranges
    $req_range = 'all';
} else {
    $req_range = 'normal';
}

$req_cat = isset($p2_cats[$raw_get_cat]) ? $raw_get_cat : 'all';
$p2_keep_empty_std = ['bran', 'daliya'];
if ($req_range !== 'all' && $req_cat !== 'all' && !($req_range === 'normal' && in_array($req_cat, $p2_keep_empty_std, true)) && ($range_cat_counts[$req_range][$req_cat] ?? 0) === 0) {
    $req_cat = 'all';
}

$p2_img_ver = static function (string $path): string {
    $p = trim($path);
    if ($p === '' || strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0) return $p;
    $fp = __DIR__ . '/' . ltrim($p, '/');
    return is_file($fp) ? ($p . '?v=' . filemtime($fp)) : $p;
};

$p2_heroes = [
    'all' => [
        'eyebrow'     => $p2['hero']['eyebrow'],
        'title_1'     => $p2['hero']['title_1'],
        'title_2'     => $p2['hero']['title_2'],
        'desc'        => $p2['hero']['desc'],
        'img'         => p2_asset_exists($p2['hero']['img']) ? $p2_img_ver($p2['hero']['img']) : '',
        'alt'         => 'Double Trishul Foods complete range of flour, besan, poha, pulses, pasta and soya packs',
        'count'       => (string)$total_products,
        'cats'        => (string)$all_cat_total,
        'range_val'   => '2',
        'range_label' => 'Brand Ranges',
        'fullbleed'   => false,
    ],
    'normal' => [
        'eyebrow'     => $p2['hero_normal']['eyebrow'],
        'title_1'     => $p2['hero_normal']['title_1'],
        'title_2'     => $p2['hero_normal']['title_2'],
        'desc'        => $p2['hero_normal']['desc'],
        'img'         => p2_asset_exists($p2['hero_normal']['img']) ? $p2_img_ver($p2['hero_normal']['img']) : $p2_img_ver($p2['hero']['img']),
        'alt'         => 'Double Trishul Standard Range everyday staples: Chakki Atta, Besan, Maida, Sooji and Poha',
        'count'       => (string)$normal_count,
        'cats'        => (string)$std_cat_total,
        'range_val'   => 'Standard',
        'range_label' => 'Everyday Range',
        'fullbleed'   => p2_asset_exists($p2['hero_normal']['img']),
    ],
    'premium' => [
        'eyebrow'     => $p2['hero_premium']['eyebrow'],
        'title_1'     => $p2['hero_premium']['title_1'],
        'title_2'     => $p2['hero_premium']['title_2'],
        'desc'        => $p2['hero_premium']['desc'],
        'img'         => p2_asset_exists($p2['hero_premium']['img']) ? $p2_img_ver($p2['hero_premium']['img']) : $p2_img_ver($p2['hero']['img']),
        'alt'         => 'Double Trishul Premium Range pantry essentials: Pasta, Macaroni, Vermicelli, Soya, Pulses, Daliya and Barik Besan',
        'count'       => (string)$premium_count,
        'cats'        => (string)$prm_cat_total,
        'range_val'   => 'Premium',
        'range_label' => 'Select Range',
        'fullbleed'   => p2_asset_exists($p2['hero_premium']['img']),
    ],
];
$active_hero = $p2_heroes[$req_range];
$hero_classes = 'p2-hero';
if (!empty($active_hero['fullbleed'])) $hero_classes .= ' is-range-hero';
if ($req_range === 'normal') $hero_classes .= ' is-normal';
elseif ($req_range === 'premium') $hero_classes .= ' is-premium';

$ssr_visible_count = 0;
foreach ($enriched as $pr) {
    $rk = (int)$pr['is_premium'] === 1 ? 'premium' : 'normal';
    $m_r = ($req_range === 'all' || $rk === $req_range);
    $m_c = ($req_cat === 'all' || $pr['cat_key'] === $req_cat);
    $hay = strtolower($pr['title'] . ' ' . $pr['category'] . ' ' . ($p2_cats[$pr['cat_key']]['title'] ?? '') . ' ' . ($rk === 'premium' ? 'premium' : 'double trishul regular standard'));
    $m_q = ($req_q === '' || strpos($hay, strtolower($req_q)) !== false);
    if ($m_r && $m_c && $m_q) $ssr_visible_count++;
}
$ssr_results_title = $p2_cats[$req_cat]['title'];
if ($req_range === 'normal') $ssr_results_title .= ' · Standard Range';
elseif ($req_range === 'premium') $ssr_results_title .= ' · Premium Range';

$h2_css_ver = is_file(__DIR__ . '/assets/css/home-2.css')     ? filemtime(__DIR__ . '/assets/css/home-2.css')     : time();
$p2_css_ver = is_file(__DIR__ . '/assets/css/products-2.css') ? filemtime(__DIR__ . '/assets/css/products-2.css') : time();
$p2_js_ver  = is_file(__DIR__ . '/assets/js/products-2.js')   ? filemtime(__DIR__ . '/assets/js/products-2.js')   : time();

$p2_json_ld = [
    '@context' => 'https://schema.org',
    '@type'    => 'CollectionPage',
    'name'     => 'Products Catalog — Double Trishul Foods Agra',
    'url'      => 'https://doubletrishulatta.com/products',
    'description' => 'Complete catalog of Double Trishul and Double Trishul Premium food products including Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya and Pasta.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Products Catalog — Double Trishul Foods Agra | <?php echo (int)$total_products; ?> Food Products</title>
  <meta name="description" content="Explore all <?php echo (int)$total_products; ?> Double Trishul and Double Trishul Premium food products: Chakki Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya Chunks, Pasta &amp; Vermicelli.">
  <meta name="theme-color" content="#C51F2B">

  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="apple-touch-icon" href="assets/img/logo/favicon.png">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/products-2.css?v=<?php echo $p2_css_ver; ?>">

  <script type="application/ld+json"><?php echo json_encode($p2_json_ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</head>
<body class="h2-body">
  <a href="#catalog" class="h2-skip-link">Skip to product catalog</a>

<?php
  $v2_active = 'products';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="p2-main">
    <!-- ======================================================================
         1. HERO SECTION (Exact .h2-hero-edge-wrap + Range-Specific Hero Banners)
         ====================================================================== -->
    <section class="<?php echo htmlspecialchars($hero_classes); ?>" id="p2-hero" aria-labelledby="p2-hero-title">
      <?php if (!empty($active_hero['img'])): ?>
        <div class="p2-hero-media" aria-hidden="true">
          <img id="p2HeroImg"
               src="<?php echo htmlspecialchars($active_hero['img']); ?>"
               alt="<?php echo htmlspecialchars($active_hero['alt']); ?>"
               width="1600" height="900" fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>

      <div class="p2-hero-wrap h2-hero-edge-wrap">
        <div class="p2-hero-copy">
          <span class="h2-eyebrow p2-hero-eyebrow">
            <i data-lucide="package" width="14" height="14" aria-hidden="true"></i>
            <span id="p2HeroEyebrow"><?php echo htmlspecialchars($active_hero['eyebrow']); ?></span>
          </span>
          <h1 class="p2-hero-title" id="p2-hero-title">
            <span id="p2HeroT1"><?php echo htmlspecialchars($active_hero['title_1']); ?></span>
            <span class="is-red" id="p2HeroT2"><?php echo htmlspecialchars($active_hero['title_2']); ?></span>
          </h1>
          <p class="p2-hero-desc" id="p2HeroDesc"><?php echo htmlspecialchars($active_hero['desc']); ?></p>
          <div class="p2-hero-stats" aria-label="Catalog Summary">
            <div class="h2-fact"><span class="h2-fact-val" id="p2HeroStatCount"><?php echo htmlspecialchars($active_hero['count']); ?></span><span class="h2-fact-label">Products</span></div>
            <div class="h2-fact"><span class="h2-fact-val" id="p2HeroStatCats"><?php echo htmlspecialchars($active_hero['cats']); ?></span><span class="h2-fact-label">Categories</span></div>
            <div class="h2-fact"><span class="h2-fact-val" id="p2HeroStatRangeVal"><?php echo htmlspecialchars($active_hero['range_val']); ?></span><span class="h2-fact-label" id="p2HeroStatRangeLabel"><?php echo htmlspecialchars($active_hero['range_label']); ?></span></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         2. LIVE FILTERABLE CATALOG (#catalog)
         ====================================================================== -->
    <section class="p2-catalog-sec" id="catalog" aria-label="Product Catalog">
      <div class="h2-container">
        <!-- Range Switcher + Instant Search + Sort Toolbar -->
        <div class="p2-toolbar">
          <div class="p2-range-pills" role="group" aria-label="Filter by brand range">
            <button type="button" class="p2-range-btn <?php echo $req_range === 'normal' ? 'is-active' : ''; ?>" data-p2-range="normal" aria-pressed="<?php echo $req_range === 'normal' ? 'true' : 'false'; ?>">
              <span>Standard Range</span>
              <span class="p2-pill-count"><?php echo (int)$normal_count; ?></span>
            </button>
            <button type="button" class="p2-range-btn <?php echo $req_range === 'premium' ? 'is-active' : ''; ?>" data-p2-range="premium" aria-pressed="<?php echo $req_range === 'premium' ? 'true' : 'false'; ?>">
              <span>Premium Range</span>
              <span class="p2-pill-count"><?php echo (int)$premium_count; ?></span>
            </button>
          </div>

          <div class="p2-search-sort">
            <div class="p2-search-wrap">
              <i data-lucide="search" width="16" height="16" class="p2-search-icon" aria-hidden="true"></i>
              <input type="search"
                     id="p2SearchInput"
                     class="p2-search-input"
                     placeholder="<?php echo htmlspecialchars($p2['catalog']['search_placeholder']); ?>"
                     value="<?php echo htmlspecialchars($req_q); ?>"
                     aria-label="Search products">
              <button type="button" id="p2SearchClear" class="p2-search-clear <?php echo $req_q !== '' ? 'is-visible' : ''; ?>" aria-label="Clear search">
                <i data-lucide="x" width="14" height="14" aria-hidden="true"></i>
              </button>
            </div>
            <select id="p2SortSelect" class="p2-sort-select" aria-label="Sort products">
              <option value="default">Default Order</option>
              <option value="az">Name: A – Z</option>
              <option value="za">Name: Z – A</option>
            </select>
          </div>
        </div>

        <div class="p2-layout">
          <!-- Sticky Category Sidebar (Horizontal scrollable strip on mobile/tablet) -->
          <aside class="p2-sidebar" aria-label="Category Filters">
            <div class="p2-side-card">
              <div class="p2-side-head">
                <h2 class="p2-side-title">Categories</h2>
                <button type="button" class="p2-reset-link" data-p2-reset>Reset</button>
              </div>
              <div class="p2-cat-list" role="group" aria-label="Filter by food category">
                <?php foreach ($p2_cats as $ck => $cv):
                  if ($ck === 'all') continue;
                  $rc_val = (int)($range_cat_counts[$req_range][$ck] ?? 0);
                  $hide_cat = ($req_range !== 'all' && !($req_range === 'normal' && in_array($ck, $p2_keep_empty_std, true)) && $rc_val === 0);
                ?>
                  <button type="button"
                          class="p2-cat-btn <?php echo $req_cat === $ck ? 'is-active' : ''; ?>"
                          data-p2-cat="<?php echo htmlspecialchars($ck); ?>"
                          aria-pressed="<?php echo $req_cat === $ck ? 'true' : 'false'; ?>"<?php echo $hide_cat ? ' hidden' : ''; ?>>
                    <span><?php echo htmlspecialchars($cv['title']); ?></span>
                    <span class="p2-cat-count"><?php echo $rc_val; ?></span>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>

            <div class="p2-bulk-card">
              <h3 class="p2-bulk-title"><?php echo htmlspecialchars($p2['catalog']['bulk_title']); ?></h3>
              <p class="p2-bulk-sub"><?php echo htmlspecialchars($p2['catalog']['bulk_sub']); ?></p>
              <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="h2-btn h2-btn-white">
                <i data-lucide="phone" width="15" height="15" aria-hidden="true"></i>
                <span><?php echo htmlspecialchars($site_contact['phone_primary']); ?></span>
              </a>
            </div>
          </aside>

          <!-- Product Grid Column -->
          <div>
            <div class="p2-results-meta">
              <div>
                <h2 class="p2-results-title" id="p2ResultsTitle"><?php echo htmlspecialchars($ssr_results_title); ?></h2>
                <p class="p2-results-desc" id="p2ResultsDesc"><?php echo htmlspecialchars($req_q !== '' ? 'Showing matches for "' . $req_q . '".' : $p2_cats[$req_cat]['desc']); ?></p>
              </div>
              <span class="p2-results-count" id="p2ResultsCount"><?php echo (int)$ssr_visible_count . ' ' . ($ssr_visible_count === 1 ? 'product' : 'products'); ?></span>
            </div>

            <div class="p2-grid" id="p2Grid">
              <?php foreach ($enriched as $pr):
                $is_prem = (int)$pr['is_premium'] === 1;
                $range_key = $is_prem ? 'premium' : 'normal';
                $sizes = $pr['sizes'] ?? [];
                $href = $pr['slug'] !== '' ? $pr['slug'] : 'products';
                $img_ok = p2_asset_exists($pr['image_url']);
                $search_hay = strtolower($pr['title'] . ' ' . $pr['category'] . ' ' . ($p2_cats[$pr['cat_key']]['title'] ?? '') . ' ' . ($is_prem ? 'premium' : 'double trishul regular standard'));
                $ssr_show = ($req_range === 'all' || $range_key === $req_range)
                    && ($req_cat === 'all' || $pr['cat_key'] === $req_cat)
                    && ($req_q === '' || strpos($search_hay, strtolower($req_q)) !== false);
              ?>
                <article class="p2-card"
                         data-range="<?php echo $range_key; ?>"
                         data-cat="<?php echo htmlspecialchars($pr['cat_key']); ?>"
                         data-title="<?php echo htmlspecialchars($pr['title']); ?>"
                         data-order="<?php echo (int)$pr['order']; ?>"
                         data-search="<?php echo htmlspecialchars($search_hay); ?>"<?php echo !$ssr_show ? ' hidden' : ''; ?>>
                  <div class="p2-card-media">
                    <?php if ($img_ok): ?>
                      <img src="<?php echo htmlspecialchars($pr['image_url']); ?>"
                           alt="<?php echo htmlspecialchars($pr['title']); ?>"
                           width="480" height="600" loading="lazy" decoding="async">
                    <?php endif; ?>
                    <span class="p2-card-badge <?php echo $is_prem ? 'is-premium' : ''; ?>">
                      <?php echo $is_prem ? 'Premium' : 'Double Trishul'; ?>
                    </span>
                  </div>

                  <div class="p2-card-body">
                    <span class="p2-card-cat"><?php echo htmlspecialchars($p2_cats[$pr['cat_key']]['title'] ?? $pr['category']); ?></span>
                    <h3 class="p2-card-title"><?php echo htmlspecialchars($pr['title']); ?></h3>

                    <div class="p2-card-actions">
                      <span class="p2-detail-link" style="color:var(--h2-ink-muted); font-weight:600;">
                        <span><?php echo $is_prem ? 'Premium Range' : 'Standard Range'; ?></span>
                      </span>
                      <a href="contact?product=<?php echo urlencode($pr['title']); ?>" class="p2-enquire-btn">Enquire Now</a>
                    </div>
                  </div>
                </article>
              <?php endforeach; ?>
            </div>

            <div class="p2-empty" id="p2EmptyState" role="status" aria-live="polite">
              <div class="p2-empty-icon" aria-hidden="true">
                <i data-lucide="search-x" width="24" height="24"></i>
              </div>
              <h3 style="font-family:var(--h2-font-display); font-size:1.3rem; margin:0 0 0.4rem;">No products found</h3>
              <p style="color:var(--h2-ink-soft); font-size:0.92rem; margin:0 0 1.25rem;">Try clearing your search or choosing another category.</p>
              <button type="button" class="h2-btn h2-btn-red" data-p2-reset>Show All Products</button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ======================================================================
         3. FULL-WIDTH DUAL BRAND SHOWCASE (Universal include)
         ====================================================================== -->
    <section class="p2-brands-wrap" id="p2-brands" aria-labelledby="p2-brands-heading">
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
            <span><?php echo htmlspecialchars($p2['brands']['eyebrow']); ?></span>
          </span>
          <h2 class="h2-h2" id="p2-brands-heading">
            <span><?php echo htmlspecialchars($p2['brands']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($p2['brands']['title_2']); ?></span>
          </h2>
          <p class="h2-lead"><?php echo htmlspecialchars($p2['brands']['desc']); ?></p>
        </header>
      </div>
<?php
  $v2_db_data = [
      'normal_name'     => $p2['brands']['normal_name'],
      'normal_sub'      => $p2['brands']['normal_sub'],
      'normal_url'      => 'products?range=normal#catalog',
      'normal_img'      => '',
      'normal_has_img'  => false,
      'normal_count'    => $normal_count,
      'premium_name'    => $p2['brands']['premium_name'],
      'premium_sub'     => $p2['brands']['premium_sub'],
      'premium_url'     => 'products?range=premium#catalog',
      'premium_img'     => '',
      'premium_has_img' => false,
      'premium_count'   => $premium_count,
  ];
  include __DIR__ . '/includes/v2-dual-brands.php';
?>
    </section>

    <!-- ======================================================================
         4. BOLD CRIMSON DIRECT ENQUIRY CTA
         ====================================================================== -->
    <section class="p2-cta-wrap" aria-label="Direct Enquiry">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Direct Enquiry · Agra Office</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($p2['cta']['title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($p2['cta']['sub']); ?></p>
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

  <script>
    window.P2_INIT = <?php echo json_encode(['range' => $req_range, 'category' => $req_cat, 'q' => $req_q], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    window.P2_CAT_META = <?php echo json_encode($p2_cats, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    window.P2_HEROES = <?php echo json_encode($p2_heroes, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
  </script>
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="assets/js/products-2.js?v=<?php echo $p2_js_ver; ?>" defer></script>
</body>
</html>
