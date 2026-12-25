<?php
require_once __DIR__ . '/includes/db.php';

$requested_slug = trim((string)($_GET['product'] ?? $_GET['slug'] ?? 'chakki-atta'));

// 1. Exact slug match
$product = db_fetch_one("SELECT * FROM `products` WHERE `slug` = :slug LIMIT 1", ['slug' => $requested_slug]);

// 2. Numeric ID match
if (!$product && is_numeric($requested_slug)) {
    $product = db_fetch_one("SELECT * FROM `products` WHERE `id` = :id LIMIT 1", ['id' => intval($requested_slug)]);
}

// 3. Case-insensitive & hyphen-insensitive match
if (!$product) {
    $product = db_fetch_one("SELECT * FROM `products` WHERE LOWER(`slug`) = LOWER(:slug) LIMIT 1", ['slug' => $requested_slug]);
}
if (!$product) {
    $product = db_fetch_one("SELECT * FROM `products` WHERE REPLACE(LOWER(`slug`), '-', '') = REPLACE(LOWER(:slug), '-', '') LIMIT 1", ['slug' => $requested_slug]);
}

// 4. Prefix-stripped alias match
if (!$product) {
    $clean_slug = str_replace(['premium-', 'whole-wheat-', 'pure-', 'sharbati-', '-atta', '-rawa', '-daliya'], '', strtolower($requested_slug));
    if ($clean_slug !== '') {
        $product = db_fetch_one(
            "SELECT * FROM `products` WHERE `slug` LIKE :clean OR REPLACE(`slug`, 'premium-', '') = :raw OR `slug` LIKE :raw_pattern LIMIT 1",
            [
                'clean'       => '%' . $clean_slug . '%',
                'raw'         => strtolower($requested_slug),
                'raw_pattern' => '%' . strtolower($requested_slug) . '%',
            ]
        );
    }
}

// 5. Title substring match fallback
if (!$product) {
    $term_val = '%' . str_replace('-', ' ', strtolower($requested_slug)) . '%';
    $product = db_fetch_one(
        "SELECT * FROM `products` WHERE LOWER(`title`) LIKE :term1 OR LOWER(`hindi_title`) LIKE :term2 LIMIT 1",
        ['term1' => $term_val, 'term2' => $term_val]
    );
}

// 6. Default first active product fallback
if (!$product) {
    $product = db_fetch_one("SELECT * FROM `products` WHERE `status` != 'out_of_stock' ORDER BY `sort_order` ASC, `id` ASC LIMIT 1");
}
if (!$product) {
    $product = db_fetch_one("SELECT * FROM `products` ORDER BY `id` ASC LIMIT 1");
}

if (!$product) {
    header('Location: products');
    exit;
}

// Helper: Validate local or remote image URL
if (!function_exists('dt_pd_valid_img')) {
    function dt_pd_valid_img(string $path): bool {
        $path = trim($path);
        if ($path === '') return false;
        if (strpos($path, 'http://') === 0 || strpos($path, 'https://') === 0) return true;
        return file_exists(__DIR__ . '/' . ltrim($path, '/'));
    }
}

// Helper: Map any product into normalized category group key
if (!function_exists('dt_pd_cat_key')) {
    function dt_pd_cat_key(array $p): string {
        $c = strtolower(trim((string)($p['category'] ?? '')));
        $t = strtolower(trim((string)($p['title'] ?? '')));
        if (strpos($c, 'pasta') !== false || strpos($c, 'macaroni') !== false || strpos($c, 'vermicelli') !== false ||
            strpos($t, 'pasta') !== false || strpos($t, 'macaroni') !== false || strpos($t, 'vermicelli') !== false) {
            return 'pasta_vermicelli';
        }
        if (strpos($c, 'atta') !== false || strpos($t, 'atta') !== false) return 'atta';
        if (strpos($c, 'maida') !== false || strpos($t, 'maida') !== false) return 'maida';
        if (strpos($c, 'besan') !== false || strpos($t, 'besan') !== false) return 'besan';
        if (strpos($c, 'sooji') !== false || strpos($c, 'suji') !== false || strpos($c, 'rawa') !== false || strpos($c, 'rava') !== false ||
            strpos($c, 'daliya') !== false || strpos($c, 'dalia') !== false ||
            strpos($t, 'sooji') !== false || strpos($t, 'suji') !== false || strpos($t, 'rawa') !== false || strpos($t, 'rava') !== false ||
            strpos($t, 'daliya') !== false || strpos($t, 'dalia') !== false) {
            return 'sooji_rawa';
        }
        if (strpos($c, 'poha') !== false || strpos($t, 'poha') !== false) return 'poha';
        if (strpos($c, 'soya') !== false || strpos($t, 'soya') !== false) return 'soya';
        return 'pulses';
    }
}

$prod_id        = intval($product['id']);
$prod_title     = trim((string)$product['title']);
$prod_hindi     = trim((string)($product['hindi_title'] ?? ''));
$prod_tagline   = trim((string)($product['tagline'] ?? ''));
$prod_subtitle  = $prod_hindi !== '' ? $prod_hindi : $prod_tagline;
$prod_category  = trim((string)($product['category'] ?? 'Food Essentials'));
$prod_desc      = trim(strip_tags((string)($product['description'] ?? '')));
$is_premium     = !empty($product['is_premium']);
$range_label    = $is_premium ? 'Premium Range' : 'Normal Range';
$prod_cat_key   = dt_pd_cat_key($product);
$prod_status    = trim((string)($product['status'] ?? ''));
$prod_icon      = trim((string)($product['icon'] ?? '')) ?: 'ti ti-package';
$site_contact   = get_site_contact();

// Meta SEO Tags
$page_title    = $prod_title . ($prod_subtitle !== '' ? ' (' . $prod_subtitle . ')' : '') . ' — Double Trishul Foods | Agra';
$page_desc     = $prod_desc !== '' ? mb_substr($prod_desc, 0, 158) : ($prod_title . ' from Double Trishul Foods, Agra.');
$page_keywords = $prod_title . ', ' . $prod_category . ', Double Trishul Foods Agra';

$pd_css_ver = file_exists(__DIR__ . '/dt v1/assets/css/product-detail.css') ? filemtime(__DIR__ . '/dt v1/assets/css/product-detail.css') : time();
$extra_css  = '<link rel="stylesheet" href="dt%20v1/assets/css/product-detail.css?v=' . $pd_css_ver . '">';

// Gallery Images (Synced directly from DB image_url & gallery_json)
$product_gallery = [];
$primary_img = trim((string)($product['image_url'] ?? ''));
if (dt_pd_valid_img($primary_img)) {
    $product_gallery[] = $primary_img;
}
if (!empty($product['gallery_json'])) {
    $extra_gal = json_decode((string)$product['gallery_json'], true);
    if (is_array($extra_gal)) {
        foreach ($extra_gal as $g_url) {
            $g_url = trim((string)$g_url);
            if (dt_pd_valid_img($g_url) && !in_array($g_url, $product_gallery, true)) {
                $product_gallery[] = $g_url;
            }
        }
    }
}
$main_showcase_img = $product_gallery[0] ?? '';

// Packaging Sizes
$sizes_arr = !empty($product['sizes_json']) ? json_decode((string)$product['sizes_json'], true) : [];
if (!is_array($sizes_arr)) $sizes_arr = [];
$sizes_arr = array_values(array_filter(array_map('trim', $sizes_arr)));

// Sanitized Highlights (from DB benefits_json — strip broken "%" / "0%" artifacts and unverified temp claims)
$raw_benefits = !empty($product['benefits_json']) ? json_decode((string)$product['benefits_json'], true) : [];
$highlights = [];
if (is_array($raw_benefits)) {
    foreach ($raw_benefits as $ben) {
        $ben_clean = trim((string)$ben);
        if (stripos($ben_clean, '42°C') !== false || stripos($ben_clean, 'Added Maida, Starch or Bleach') !== false) {
            continue;
        }
        $ben_clean = preg_replace('/^(?:0%|100%|%)\s+/i', '', $ben_clean);
        if ($ben_clean !== '') {
            $highlights[] = $ben_clean;
        }
        if (count($highlights) >= 6) break;
    }
}

// Product-Type Detection for Accurate Process, Recipe Matching & Attributes
$p_low = strtolower($prod_title);
$c_low = strtolower($prod_category);
$is_pasta      = (strpos($p_low, 'pasta') !== false);
$is_macaroni   = (strpos($p_low, 'macaroni') !== false);
$is_vermicelli = (strpos($p_low, 'vermicelli') !== false || strpos($c_low, 'vermicelli') !== false);
$is_soya       = (strpos($p_low, 'soya') !== false || strpos($c_low, 'soya') !== false);
$is_kesari     = (strpos($p_low, 'kesari') !== false);
$is_daliya     = (!$is_pasta && !$is_macaroni && (strpos($c_low, 'dalia') !== false || strpos($c_low, 'daliya') !== false || strpos($p_low, 'daliya') !== false));
$is_sooji      = (strpos($c_low, 'sooji') !== false || strpos($c_low, 'rawa') !== false || strpos($p_low, 'sooji') !== false || strpos($p_low, 'rawa') !== false);
$is_besan      = (strpos($c_low, 'besan') !== false || strpos($p_low, 'besan') !== false);
$is_maida      = (strpos($c_low, 'maida') !== false || strpos($p_low, 'maida') !== false);
$is_poha       = (strpos($c_low, 'poha') !== false || strpos($p_low, 'poha') !== false);
$is_pulses     = (strpos($c_low, 'pulse') !== false || strpos($c_low, 'dal') !== false || strpos($p_low, 'pulse') !== false || strpos($p_low, 'dal') !== false);

// Usage & Storage text decoded safely if stored as JSON or plain text in DB
$usage_raw = !empty($product['usage_text']) ? json_decode((string)$product['usage_text'], true) : null;
$usage_val = is_array($usage_raw) ? trim((string)($usage_raw['story'] ?? '')) : trim(strip_tags((string)($product['usage_text'] ?? '')));

$storage_raw = !empty($product['storage_text']) ? json_decode((string)$product['storage_text'], true) : null;
$storage_val = is_array($storage_raw)
    ? trim((string)($storage_raw['story'] ?? ($storage_raw['points'][0] ?? '')))
    : trim(strip_tags((string)($product['storage_text'] ?? '')));
if ($storage_val === '') {
    $storage_val = 'Store in a cool, dry airtight container away from moisture and direct sunlight.';
}

// Product Attributes (Verified DB facts only)
$product_attributes = [
    ['label' => 'Category', 'value' => $prod_category],
    ['label' => 'Product Range', 'value' => $range_label],
];
if ($usage_val !== '') {
    $product_attributes[] = ['label' => 'Recommended Use', 'value' => $usage_val];
}
if (!empty($sizes_arr)) {
    $product_attributes[] = ['label' => 'Pack Options', 'value' => implode(', ', $sizes_arr)];
}

// ----------------------------------------------------------------------------
// 2. QUALITY & PROCESS SECTION (Product-Appropriate Steps + Admin CMS Override)
// ----------------------------------------------------------------------------
if ($is_pasta || $is_macaroni) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Prepared using selected wheat semolina chosen for consistent texture and reliable shape retention.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Raw grains undergo careful cleaning and screening to remove unwanted dust or foreign particles before milling.'],
        ['num' => '03', 'icon' => 'ri-settings-4-line', 'title' => 'Careful Processing',         'desc' => 'Extruded and dried in controlled stages so pieces stay firm and hold their shape smoothly during boiling.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Sealed cleanly to help preserve dryness, crisp texture, and product hygiene through storage and transit.'],
    ];
} elseif ($is_vermicelli) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Made from selected wheat semolina sorted for clean grain character and uniform strand cooking.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Clean raw wheat screening removes impurities before fine semolina milling and strand forming.'],
        ['num' => '03', 'icon' => 'ri-settings-4-line', 'title' => 'Careful Processing',         'desc' => 'Evenly extruded and dried to keep strands fine, separate, and dependable for both kheer and upma.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Thoughtful protective packaging helps prevent breakage and shields strands from ambient humidity.'],
    ];
} elseif ($is_soya) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Crafted from carefully sourced soybeans chosen for clean plant protein quality and mild flavor.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Beans are thoroughly cleaned and graded to remove husk fragments and impurities prior to preparation.'],
        ['num' => '03', 'icon' => 'ri-settings-4-line', 'title' => 'Careful Processing',         'desc' => 'Processed under hygienic food-grade conditions to achieve a soft, spongy bite that absorbs spices well.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Packed securely in clean food-safe packs to retain freshness during household pantry storage.'],
    ];
} elseif ($is_poha) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Prepared from selected paddy grains picked for light texture and balanced cooking response.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Multi-level screening separates husk, broken bits, and fine dust for cleaner dry flakes.'],
        ['num' => '03', 'icon' => 'ri-settings-4-line', 'title' => 'Careful Processing',         'desc' => 'Evenly flattened so flakes rinse smoothly without turning mushy in everyday breakfast dishes.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Packed cleanly to protect flake crispness and natural lightness from mill to kitchen shelf.'],
    ];
} elseif ($is_besan) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Milled from selected Bengal gram pulses chosen for wholesome aroma and rich cooking color.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Careful cleaning removes stones, husk particles, and broken pieces prior to grinding.'],
        ['num' => '03', 'icon' => 'ri-disc-line',       'title' => 'Careful Processing',         'desc' => 'Ground and sifted to a consistent fineness suited for smooth batters, kadhi, pakodas, and sweets.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Hygienically packed to protect fresh roasted aroma and keep moisture out during storage.'],
    ];
} elseif ($is_pulses) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Sourced with focus on clean whole grains and dals suited to everyday homestyle Indian meals.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Multi-stage sorting helps remove dust, chaff, and foreign particles before packing.'],
        ['num' => '03', 'icon' => 'ri-settings-4-line', 'title' => 'Careful Processing',         'desc' => 'Handled minimally and naturally without unnecessary additives so grains retain natural taste.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Sealed cleanly to protect grain cleanliness and cooking reliability until opened at home.'],
    ];
} elseif ($is_sooji || $is_daliya) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Selected wheat grains chosen for clean amber character, aroma, and dependable cooking structure.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Careful grain cleaning and destoning prepares pure wheat kernels prior to coarse milling.'],
        ['num' => '03', 'icon' => 'ri-disc-line',       'title' => 'Careful Processing',         'desc' => 'Coarsely milled and sieved for even granule texture that cooks fluffy and stays non-sticky.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Packed securely to preserve natural fragrance and clean shelf quality across every pack.'],
    ];
} elseif ($is_maida) {
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Prepared from clean selected wheat suitable for crisp snacks, mithai craftsmanship, and baking.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Grains are carefully cleaned and conditioned to separate surface impurities before milling.'],
        ['num' => '03', 'icon' => 'ri-disc-line',       'title' => 'Careful Processing',         'desc' => 'Finely milled and silk-sifted to deliver smooth dough workability and crisp golden results.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Filled in clean moisture-shielding packs to preserve fine powder texture through dispatch.'],
    ];
} else {
    // Atta / Wheat Flours
    $process_steps = [
        ['num' => '01', 'icon' => 'ri-seedling-line',   'title' => 'Carefully Selected Grains',  'desc' => 'Selected golden wheat grains chosen for natural sweetness, aroma, and soft everyday rotis.'],
        ['num' => '02', 'icon' => 'ri-sparkling-line',  'title' => 'Thorough Grain Cleaning',    'desc' => 'Multi-step cleaning removes dust, chaff, and stones so only clean wheat enters the mill.'],
        ['num' => '03', 'icon' => 'ri-disc-line',       'title' => 'Careful Processing',         'desc' => 'Traditional chakki-style milling focuses on retaining natural grain fiber and wholesome character.'],
        ['num' => '04', 'icon' => 'ri-box-3-line',      'title' => 'Quality-Focused Packaging',  'desc' => 'Packed cleanly at our Agra unit to protect freshness during storage and household delivery.'],
    ];
}

// Allow explicit Admin CMS per-product Journey override when saved for this product ID
$mj_pid_row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = :k LIMIT 1", ['k' => 'product_sec_milling_journey_' . $prod_id]);
if (!empty($mj_pid_row['setting_value'])) {
    $mj_custom = json_decode((string)$mj_pid_row['setting_value'], true);
    if (is_array($mj_custom)) {
        for ($i = 1; $i <= 4; $i++) {
            $t_k = 'step' . $i . '_title';
            $d_k = 'step' . $i . '_desc';
            if (!empty(trim((string)($mj_custom[$t_k] ?? '')))) $process_steps[$i - 1]['title'] = trim((string)$mj_custom[$t_k]);
            if (!empty(trim((string)($mj_custom[$d_k] ?? '')))) $process_steps[$i - 1]['desc']  = trim((string)$mj_custom[$d_k]);
        }
    }
}

// ----------------------------------------------------------------------------
// 3. GENUINE RELATED RECIPES ONLY (Never pad with unrelated recipes)
// ----------------------------------------------------------------------------
$all_recipes = db_fetch_all("SELECT * FROM `recipes` ORDER BY `id` ASC");
$recipe_pairings = [];
foreach ($all_recipes as $rec) {
    $r_badge = strtolower((string)($rec['badge'] ?? ''));
    $r_desc  = strtolower((string)($rec['description'] ?? ''));
    $r_ings  = strtolower((string)($rec['ingredients_json'] ?? ''));
    $r_title = strtolower((string)($rec['title'] ?? ''));
    $r_slug  = strtolower((string)($rec['slug'] ?? ''));
    $r_hay   = $r_badge . ' ' . $r_title . ' ' . $r_desc . ' ' . $r_ings;

    $is_match = false;
    if ($is_pasta || $is_macaroni) {
        if (strpos($r_hay, 'pasta') !== false || strpos($r_hay, 'macaroni') !== false) $is_match = true;
    } elseif ($is_vermicelli) {
        if (strpos($r_hay, 'vermicelli') !== false || strpos($r_hay, 'sewai') !== false) $is_match = true;
    } elseif ($is_soya) {
        if (strpos($r_hay, 'soya') !== false) $is_match = true;
    } elseif ($is_poha) {
        if (strpos($r_hay, 'poha') !== false) $is_match = true;
    } elseif ($is_daliya) {
        if (strpos($r_hay, 'daliya') !== false || strpos($r_hay, 'dalia') !== false) $is_match = true;
    } elseif ($is_kesari) {
        if (strpos($r_hay, 'kesari') !== false || strpos($r_hay, 'rawa') !== false || strpos($r_hay, 'rava') !== false) $is_match = true;
    } elseif ($is_sooji) {
        if (strpos($r_hay, 'sooji') !== false || strpos($r_hay, 'suji') !== false || strpos($r_hay, 'rava') !== false || strpos($r_hay, 'rawa') !== false) $is_match = true;
    } elseif ($is_besan) {
        if (strpos($r_hay, 'besan') !== false) $is_match = true;
    } elseif ($is_maida) {
        if (strpos($r_hay, 'maida') !== false || strpos($r_slug, 'momo') !== false) $is_match = true;
    } elseif ($is_pulses) {
        if (strpos($r_hay, 'pulse') !== false || strpos($r_hay, 'dal') !== false || strpos($r_hay, 'khichdi') !== false) $is_match = true;
    } else {
        // Atta products
        if (strpos($r_hay, 'atta') !== false || strpos($r_hay, 'roti') !== false) $is_match = true;
    }

    if ($is_match) {
        $recipe_pairings[] = $rec;
        if (count($recipe_pairings) >= 3) break;
    }
}

// ----------------------------------------------------------------------------
// 4. PRODUCT-SPECIFIC FAQs (Dynamic, Honest & Grounded in DB Data)
// ----------------------------------------------------------------------------
$sizes_sentence = !empty($sizes_arr)
    ? ($prod_title . ' is currently listed in ' . implode(', ', $sizes_arr) . ' pack options.')
    : 'Retail and bulk pack options can be confirmed through our enquiry form or sales helpline.';

if (!empty($recipe_pairings)) {
    $r_names = array_map(fn($r) => $r['title'], $recipe_pairings);
    $recipe_answer = 'You can prepare dishes such as ' . implode(', ', $r_names) . ' and everyday homestyle recipes suited to ' . $prod_category . '.';
} elseif ($is_pasta || $is_macaroni) {
    $recipe_answer = 'It can be prepared with classic Indian masala sauces, tomato-herb gravies, creamy white sauce, or baked vegetable dishes.';
} elseif ($is_vermicelli) {
    $recipe_answer = 'It is ideal for traditional sweet kheer, festive sevaiyan, or savoury vegetable vermicelli upma.';
} else {
    $recipe_answer = $usage_val !== '' ? $usage_val : ($prod_title . ' fits smoothly into everyday Indian home cooking.');
}

$everyday_answer = ($prod_desc !== '' ? $prod_desc : ($prod_title . ' is prepared with careful cleaning and attention to everyday cooking consistency.'))
    . ($usage_val !== '' && strpos($prod_desc, $usage_val) === false ? ' ' . $usage_val : '');

$faqs = [
    [
        'q' => 'What makes ' . $prod_title . ' suitable for everyday cooking?',
        'a' => trim($everyday_answer),
    ],
    [
        'q' => 'What packaging sizes are available for ' . $prod_title . '?',
        'a' => $sizes_sentence,
    ],
    [
        'q' => 'How should ' . $prod_title . ' be stored?',
        'a' => $storage_val,
    ],
    [
        'q' => 'What recipes can be prepared using ' . $prod_title . '?',
        'a' => $recipe_answer,
    ],
    [
        'q' => 'Is bulk ordering available for retail stores and kitchens?',
        'a' => 'Yes, you can submit a retail or wholesale enquiry through the Send Product Enquiry form or reach our Agra office directly on ' . $site_contact['phone_primary'] . '.',
    ],
];

// Check Admin CMS custom FAQs specifically saved for this product ID
$faq_pd_eyebrow = 'GOT QUESTIONS?';
$faq_pd_title_1 = 'FREQUENTLY ASKED';
$faq_pd_title_2 = 'QUESTIONS';
$faq_pd_hindi   = 'आपके सवाल, हमारे जवाब';
$faq_pd_desc    = 'Helpful answers covering packaging options, everyday cooking use, storage care, and ordering for ' . $prod_title . '.';

$faqs_pid_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = :k LIMIT 1", ['k' => 'product_sec_faqs_' . $prod_id]);
if (!empty($faqs_pid_setting['setting_value'])) {
    $faqs_saved = json_decode((string)$faqs_pid_setting['setting_value'], true);
    if (!empty($faqs_saved['eyebrow']))       $faq_pd_eyebrow = $faqs_saved['eyebrow'];
    if (!empty($faqs_saved['hindi_tagline'])) $faq_pd_hindi   = $faqs_saved['hindi_tagline'];
    if (!empty($faqs_saved['desc']))          $faq_pd_desc    = $faqs_saved['desc'];
    if (!empty($faqs_saved['items']) && is_array($faqs_saved['items'])) {
        $faqs = $faqs_saved['items'];
    }
}

// ----------------------------------------------------------------------------
// 5. RELATED PRODUCTS (Same Category First, Complementary Next — 4 Cards)
// ----------------------------------------------------------------------------
$all_other_products = db_fetch_all(
    "SELECT * FROM `products` WHERE `id` != :id AND `status` != 'out_of_stock' ORDER BY `is_premium` DESC, `sort_order` ASC, `id` ASC",
    ['id' => $prod_id]
);
$same_cat_rel = [];
$diff_cat_rel = [];
foreach ($all_other_products as $op) {
    if (dt_pd_cat_key($op) === $prod_cat_key) {
        $same_cat_rel[] = $op;
    } else {
        $diff_cat_rel[] = $op;
    }
}
$related_products = array_slice(array_merge($same_cat_rel, $diff_cat_rel), 0, 4);

$first_size = $sizes_arr[0] ?? '';
$enquiry_url = 'contact?product=' . urlencode($prod_title) . ($first_size !== '' ? '&size=' . urlencode($first_size) : '');

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>

<main class="dt-pd-main">

  <!-- ========================================================================
       1. PRODUCT HERO SECTION (Gallery + Product Information)
       ======================================================================== -->
  <section class="dt-pd-hero" id="product-showcase">
    <div class="dt-pd-shell">
      <div class="dt-pd-hero-grid">

        <!-- LEFT COLUMN: Product Image Gallery -->
        <div class="dt-pd-gallery-col">
          <div class="dt-pd-gallery-wrap <?php echo count($product_gallery) <= 1 ? 'is-single' : ''; ?>">
            <?php if (count($product_gallery) > 1): ?>
              <div class="dt-pd-thumbs" role="group" aria-label="Product image angles">
                <?php foreach ($product_gallery as $g_idx => $g_img): ?>
                  <button type="button"
                          class="dt-pd-thumb-btn <?php echo $g_idx === 0 ? 'is-active' : ''; ?>"
                          data-pd-thumb="<?php echo htmlspecialchars($g_img); ?>"
                          aria-label="View <?php echo htmlspecialchars($prod_title); ?> image <?php echo $g_idx + 1; ?>"
                          aria-pressed="<?php echo $g_idx === 0 ? 'true' : 'false'; ?>">
                    <img src="<?php echo htmlspecialchars($g_img); ?>"
                         alt="<?php echo htmlspecialchars($prod_title . ' pack view ' . ($g_idx + 1)); ?>"
                         loading="lazy"
                         fetchpriority="low"
                         decoding="async">
                  </button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <div class="dt-pd-gallery-stage">
              <span class="dt-pd-range-badge <?php echo $is_premium ? 'is-premium' : ''; ?>">
                <?php if ($is_premium): ?>
                  <i class="ri-vip-crown-2-fill" aria-hidden="true"></i>
                <?php endif; ?>
                <span><?php echo htmlspecialchars($range_label); ?></span>
              </span>

              <?php if ($main_showcase_img !== ''): ?>
                <img src="<?php echo htmlspecialchars($main_showcase_img); ?>"
                     id="productMainDisplayImg"
                     class="dt-pd-main-img"
                     alt="<?php echo htmlspecialchars($prod_title . ' — Double Trishul ' . $prod_category); ?>"
                     fetchpriority="high"
                     decoding="sync"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="dt-pd-stage-fallback" style="display:none;" aria-hidden="true">
                  <i class="<?php echo htmlspecialchars($prod_icon); ?>"></i>
                  <span><?php echo htmlspecialchars($prod_title); ?></span>
                </div>
              <?php else: ?>
                <div class="dt-pd-stage-fallback" aria-hidden="true">
                  <i class="<?php echo htmlspecialchars($prod_icon); ?>"></i>
                  <span><?php echo htmlspecialchars($prod_title); ?></span>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>

        <!-- RIGHT COLUMN: Product Information (Strict Order 1–10) -->
        <div class="dt-pd-info-card">
          <!-- 1. Category Breadcrumb -->
          <nav class="dt-pd-breadcrumb" aria-label="Breadcrumb">
            <a href="./">Home</a>
            <span class="dt-pd-breadcrumb-sep" aria-hidden="true">/</span>
            <a href="products">Products</a>
            <span class="dt-pd-breadcrumb-sep" aria-hidden="true">/</span>
            <a href="products?category=<?php echo urlencode($prod_cat_key); ?>#catalog" class="dt-pd-breadcrumb-curr">
              <?php echo htmlspecialchars($prod_category); ?>
            </a>
          </nav>

          <!-- 2. Product Name (H1) -->
          <h1 class="dt-pd-title"><?php echo htmlspecialchars($prod_title); ?></h1>

          <!-- 3. Short Hindi Subtitle -->
          <?php if ($prod_subtitle !== ''): ?>
            <div class="dt-pd-hindi"><?php echo htmlspecialchars($prod_subtitle); ?></div>
          <?php endif; ?>

          <!-- 4. Short SEO-Friendly Product Description -->
          <?php if ($prod_desc !== ''): ?>
            <p class="dt-pd-desc"><?php echo htmlspecialchars($prod_desc); ?></p>
          <?php endif; ?>

          <!-- 5. Relevant Product Highlights -->
          <?php if (!empty($highlights)): ?>
            <div class="dt-pd-block">
              <div class="dt-pd-block-label">Key Highlights</div>
              <ul class="dt-pd-highlights">
                <?php foreach ($highlights as $hl): ?>
                  <li>
                    <i class="ri-check-double-line" aria-hidden="true"></i>
                    <span><?php echo htmlspecialchars($hl); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endif; ?>

          <!-- 6. Available Packaging Sizes -->
          <?php if (!empty($sizes_arr)): ?>
            <div class="dt-pd-block">
              <div class="dt-pd-block-label">Available Packaging Sizes</div>
              <div class="dt-pd-sizes" id="product-sizes-container">
                <?php foreach ($sizes_arr as $s_idx => $sz): ?>
                  <button type="button"
                          class="dt-pd-size-pill <?php echo $s_idx === 0 ? 'is-active' : ''; ?>"
                          onclick="selectProductSize(this, '<?php echo htmlspecialchars($sz, ENT_QUOTES); ?>')">
                    <?php echo htmlspecialchars($sz); ?>
                  </button>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>

          <!-- 7. Relevant Product Attributes -->
          <div class="dt-pd-block">
            <div class="dt-pd-block-label">Product Specifications</div>
            <div class="dt-pd-attrs">
              <?php foreach ($product_attributes as $attr): ?>
                <div class="dt-pd-attr-item">
                  <div class="dt-pd-attr-key"><?php echo htmlspecialchars($attr['label']); ?></div>
                  <div class="dt-pd-attr-val"><?php echo htmlspecialchars($attr['value']); ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <!-- 8. Product Availability (Only when present in DB) -->
          <?php if ($prod_status !== ''): ?>
            <div class="dt-pd-block">
              <span class="dt-pd-availability <?php echo $prod_status === 'low_stock' ? 'is-low' : ''; ?>">
                <i class="ri-checkbox-circle-line" aria-hidden="true"></i>
                <span><?php echo $prod_status === 'low_stock' ? 'Limited Stock Availability' : 'Available for Retail & Wholesale Supply'; ?></span>
              </span>
            </div>
          <?php endif; ?>

          <!-- 9. Verified Trust Row -->
          <div class="dt-pd-trust-row">
            <span><i class="ri-map-pin-line" aria-hidden="true"></i> Dispatched from Agra</span>
            <span><i class="ri-store-2-line" aria-hidden="true"></i> Retail &amp; Bulk Supply</span>
            <span><i class="ri-phone-line" aria-hidden="true"></i> Helpline: <?php echo htmlspecialchars($site_contact['phone_primary']); ?></span>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ========================================================================
       2. PRODUCT QUALITY & PROCESS SECTION (FROM GRAIN TO GOODNESS)
       ======================================================================== -->
  <section class="dt-pd-sec is-white" id="milling-journey">
    <div class="dt-pd-shell">
      <div class="dt-pd-sec-head is-center">
        <span class="dt-section-eyebrow is-gold">
          <i class="ri-plant-line" aria-hidden="true"></i> Quality Standards
        </span>
        <h2 class="dt-pd-sec-title"><span>FROM GRAIN TO</span> <span class="text-red">GOODNESS</span></h2>
        <p class="dt-pd-sec-hindi">चुनिंदा अनाज से गुणवत्ता तक का सफर।</p>
      </div>

      <div class="dt-pd-process-grid">
        <?php foreach ($process_steps as $step): ?>
          <article class="dt-pd-process-card">
            <div class="dt-pd-process-top">
              <span class="dt-pd-process-num"><?php echo htmlspecialchars($step['num']); ?></span>
              <span class="dt-pd-process-icon" aria-hidden="true">
                <i class="<?php echo htmlspecialchars($step['icon']); ?>"></i>
              </span>
            </div>
            <h3 class="dt-pd-process-title"><?php echo htmlspecialchars($step['title']); ?></h3>
            <p class="dt-pd-process-desc"><?php echo htmlspecialchars($step['desc']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ========================================================================
       3. RECIPE INSPIRATION SECTION (Only Genuinely Matched Recipes)
       ======================================================================== -->
  <?php if (!empty($recipe_pairings)): ?>
  <section class="dt-pd-sec is-ivory" id="product-recipes">
    <div class="dt-pd-shell">
      <div class="dt-pd-sec-bar">
        <div>
          <span class="dt-section-eyebrow is-gold">
            <i class="ri-restaurant-2-line" aria-hidden="true"></i> Culinary Inspiration
          </span>
          <h2 class="dt-pd-sec-title"><span>WHAT CAN YOU</span> <span class="text-red">MAKE WITH IT?</span></h2>
          <p class="dt-pd-sec-hindi">हर रेसिपी में स्वाद और गुणवत्ता का साथ।</p>
        </div>
        <a href="recipes" class="dt-pd-sec-link">
          <span>Explore All Recipes</span>
          <i class="ri-arrow-right-line" aria-hidden="true"></i>
        </a>
      </div>

      <div class="dt-pd-recipes-grid">
        <?php foreach ($recipe_pairings as $rp):
          $rp_time = trim((string)($rp['prep_time'] ?? '')) ?: trim((string)($rp['time_text'] ?? ''));
          $rp_img  = trim((string)($rp['image_url'] ?? ''));
          $rp_desc = trim(strip_tags((string)($rp['description'] ?? '')));
        ?>
          <article class="dt-pd-recipe-card">
            <a href="<?php echo urlencode($rp['slug']); ?>" class="dt-pd-recipe-media">
              <?php if (dt_pd_valid_img($rp_img)): ?>
                <img src="<?php echo htmlspecialchars($rp_img); ?>"
                     alt="<?php echo htmlspecialchars($rp['title']); ?>"
                     loading="lazy"
                     decoding="async">
              <?php endif; ?>
            </a>
            <div class="dt-pd-recipe-body">
              <?php if ($rp_time !== ''): ?>
                <div class="dt-pd-recipe-time">
                  <i class="ri-time-line" aria-hidden="true"></i>
                  <span>Prep Time: <?php echo htmlspecialchars($rp_time); ?></span>
                </div>
              <?php endif; ?>
              <h3 class="dt-pd-recipe-title">
                <a href="<?php echo urlencode($rp['slug']); ?>"><?php echo htmlspecialchars($rp['title']); ?></a>
              </h3>
              <?php if ($rp_desc !== ''): ?>
                <p class="dt-pd-recipe-desc"><?php echo htmlspecialchars($rp_desc); ?></p>
              <?php endif; ?>
              <a href="<?php echo urlencode($rp['slug']); ?>" class="dt-pd-recipe-btn">
                <span>View Recipe</span>
                <i class="ri-arrow-right-line" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ========================================================================
       4. PRODUCT FAQ SECTION (Universal Two-Column Component + Product-Specific Data)
       ======================================================================== -->
  <?php
    $faq_config = [
      'section_id'  => 'product-faq',
      'bg'          => 'canvas',
      'eyebrow'     => $faq_pd_eyebrow,
      'title_1'     => $faq_pd_title_1,
      'title_2'     => $faq_pd_title_2,
      'hindi'       => $faq_pd_hindi,
      'desc'        => $faq_pd_desc,
      'contact_url' => 'contact?product=' . urlencode($prod_title),
      'items'       => $faqs,
    ];
    include __DIR__ . '/includes/faq-section.php';
  ?>

  <!-- ========================================================================
       5. RELATED PRODUCTS SECTION (EXPLORE MORE FROM OUR RANGE)
       ======================================================================== -->
  <?php if (!empty($related_products)): ?>
  <section class="dt-pd-sec is-canvas" id="related-staples">
    <div class="dt-pd-shell">
      <div class="dt-pd-sec-bar">
        <div>
          <span class="dt-section-eyebrow is-gold">
            <i class="ri-store-2-line" aria-hidden="true"></i> Complete Your Kitchen
          </span>
          <h2 class="dt-pd-sec-title"><span>EXPLORE MORE FROM</span> <span class="text-red">OUR RANGE</span></h2>
          <p class="dt-pd-sec-hindi">आपकी रसोई के लिए और भी गुणवत्तापूर्ण विकल्प।</p>
        </div>
        <a href="products" class="dt-pd-sec-link">
          <span>View Full Catalogue</span>
          <i class="ri-arrow-right-line" aria-hidden="true"></i>
        </a>
      </div>

      <div class="dt-pd-related-grid">
        <?php foreach ($related_products as $rel):
          $rel_href = !empty($rel['slug']) ? (string)$rel['slug'] : ('product-detail.php?id=' . intval($rel['id']));
          $rel_img  = trim((string)($rel['image_url'] ?? ''));
          $rel_desc = trim(strip_tags((string)($rel['description'] ?? '')));
        ?>
          <article class="dt-pd-rel-card">
            <a href="<?php echo htmlspecialchars($rel_href); ?>" class="dt-pd-rel-media">
              <?php if (dt_pd_valid_img($rel_img)): ?>
                <img src="<?php echo htmlspecialchars($rel_img); ?>"
                     alt="<?php echo htmlspecialchars($rel['title'] . ' — Double Trishul ' . $rel['category']); ?>"
                     loading="lazy"
                     decoding="async">
              <?php endif; ?>
            </a>
            <div class="dt-pd-rel-body">
              <div class="dt-pd-rel-cat"><?php echo htmlspecialchars($rel['category']); ?></div>
              <h3 class="dt-pd-rel-title">
                <a href="<?php echo htmlspecialchars($rel_href); ?>"><?php echo htmlspecialchars($rel['title']); ?></a>
              </h3>
              <?php if ($rel_desc !== ''): ?>
                <p class="dt-pd-rel-desc"><?php echo htmlspecialchars($rel_desc); ?></p>
              <?php endif; ?>
              <a href="<?php echo htmlspecialchars($rel_href); ?>" class="dt-pd-rel-btn">
                <span>View Details</span>
                <i class="ri-arrow-right-line" aria-hidden="true"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ========================================================================
       6. MASTER UNIVERSAL ORDER CTA BANNER (Synchronized Across Site)
       ======================================================================== -->
  <?php include __DIR__ . '/includes/cta-banner.php'; ?>

</main>

<script>
  document.querySelectorAll('[data-pd-thumb]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const nextUrl = btn.getAttribute('data-pd-thumb');
      const mainImg = document.getElementById('productMainDisplayImg');
      if (mainImg && nextUrl) {
        mainImg.style.opacity = '0.25';
        setTimeout(() => {
          mainImg.src = nextUrl;
          mainImg.style.opacity = '1';
        }, 120);
      }
      document.querySelectorAll('[data-pd-thumb]').forEach((b) => {
        b.classList.remove('is-active');
        b.setAttribute('aria-pressed', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-pressed', 'true');
    });
  });

  function selectProductSize(btn) {
    document.querySelectorAll('#product-sizes-container .dt-pd-size-pill').forEach((b) => b.classList.remove('is-active'));
    btn.classList.add('is-active');
  }
</script>

<?php include __DIR__ . '/includes/footer.php'; ?>
