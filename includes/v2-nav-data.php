<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — UNIVERSAL V2 NAV DATA HELPER
 * Strictly separates Standard (is_premium = 0) & Premium (is_premium = 1) products
 * for the universal header Brands dropdown, Products full-width mega menu & mobile drawer.
 */
if (!function_exists('v2_get_nav_ranges')) {
    function v2_get_nav_ranges(): array {
        static $cache = null;
        if ($cache !== null) {
            return $cache;
        }

        $standard = [];
        $premium  = [];

        if (function_exists('is_db_connected') && is_db_connected()) {
            $rows = db_fetch_all("SELECT `slug`, `title`, `category`, `is_premium`, `image_url` FROM `products` WHERE `status` IS NULL OR `status` NOT IN ('out_of_stock','inactive','draft','unpublished') ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC");
            foreach ($rows as $r) {
                $slug = trim((string)($r['slug'] ?? ''));
                $title = trim((string)($r['title'] ?? ''));
                $cat = trim((string)($r['category'] ?? ''));
                $is_prem = (int)($r['is_premium'] ?? 0) === 1;

                // Clean display category (fixes DB typo e.g. Pasta tagged as Daliya, lowercase vermicelli)
                $lt = strtolower($title . ' ' . $slug);
                if (strpos($lt, 'pasta') !== false && strpos($lt, 'macaroni') === false) $cat = 'Pasta';
                elseif (strpos($lt, 'macaroni') !== false) $cat = 'Macaroni / Pasta';
                elseif (strpos($lt, 'vermicelli') !== false) $cat = 'Vermicelli';
                elseif (strtolower($cat) === 'vermicelli') $cat = 'Vermicelli';

                $item = [
                    'slug'      => $slug,
                    'title'     => $title,
                    'nav_title' => $is_prem ? trim((string)preg_replace('/^Premium\s+/i', '', $title)) : $title,
                    'category'  => $cat,
                    'image_url' => trim((string)($r['image_url'] ?? '')),
                ];
                if ($is_prem) {
                    $premium[] = $item;
                } else {
                    $standard[] = $item;
                }
            }
        }

        // Verified fallback matching database/setup.sql & uploads/cms/ (6 Standard + 18 Premium)
        if (empty($standard)) {
            $standard = [
                ['slug' => 'chakki-atta',           'title' => 'Chakki Atta',           'category' => 'Atta',         'image_url' => 'uploads/cms/dt_chakki-atta_1788774846.jpeg'],
                ['slug' => 'special-tandoori-atta', 'title' => 'Special Tandoori Atta', 'category' => 'Atta',         'image_url' => 'uploads/cms/dt_n-special-tandoori-aata-jpg_1788348725.jpeg'],
                ['slug' => 'maida',                 'title' => 'Maida',                 'category' => 'Maida',        'image_url' => 'uploads/cms/dt_maida2-jpg_1788332253.jpeg'],
                ['slug' => 'halwai-maida',          'title' => 'Halwai Maida',          'category' => 'Maida',        'image_url' => 'uploads/cms/dt_halwai-maida-jpg_1788263411.jpeg'],
                ['slug' => 'patent-maida',          'title' => 'Patent Maida',          'category' => 'Maida',        'image_url' => 'uploads/cms/product-halwai-maida-1788336908_maida-jpg_1788336917.jpeg'],
                ['slug' => 'sooji',                 'title' => 'Sooji',                 'category' => 'Sooji (Rawa)', 'image_url' => 'uploads/cms/dt_sooji-jpg_1788335867.jpeg'],
            ];
        }
        if (empty($premium)) {
            $premium = [
                ['slug' => 'sharbati-atta',         'title' => 'Sharbati Chakki Atta', 'category' => 'Atta',             'image_url' => 'uploads/cms/dt_sharbati-aata-jpg_1788333470.jpeg'],
                ['slug' => 'besan',                 'title' => 'Besan',                'category' => 'Pure Besan',       'image_url' => 'uploads/cms/dt_besan-jpg_1788264394.jpeg'],
                ['slug' => 'dardara-besan',         'title' => 'Dardara Besan',        'category' => 'Pure Besan',       'image_url' => 'uploads/cms/dt_dardara-besan-jpg_1788265119.jpeg'],
                ['slug' => 'mota-besan',            'title' => 'Mota Besan',           'category' => 'Pure Besan',       'image_url' => 'uploads/cms/product-mota-besan_n-mota-besan-jpg_1788347745.jpeg'],
                ['slug' => 'barik-besan',           'title' => 'Barik Besan',          'category' => 'Pure Besan',       'image_url' => 'uploads/cms/dt_barik-besan-jpg_1788262533.jpeg'],
                ['slug' => 'special-sooji',         'title' => 'Special Sooji',        'category' => 'Sooji (Rawa)',     'image_url' => 'uploads/cms/dt_special-sooji-jpg_1788336535.jpeg'],
                ['slug' => 'premium-kesari-rawa',   'title' => 'Kesari Rawa',          'category' => 'Sooji (Rawa)',     'image_url' => 'uploads/cms/product-atta_kesari-rawa-jpg_1788168751.jpeg'],
                ['slug' => 'daliya',                'title' => 'Whole Wheat Daliya',   'category' => 'Daliya',           'image_url' => 'uploads/cms/product-daliya_daliya-jpg_1788161856.jpeg'],
                ['slug' => 'poha',                  'title' => 'Poha',                 'category' => 'Poha',             'image_url' => 'uploads/cms/product-poha_poha1-jpg_1788342828.jpeg'],
                ['slug' => 'premium-poha',          'title' => 'Premium Poha',         'category' => 'Poha',             'image_url' => 'uploads/cms/product-besan_poha-jpg_1788259000.jpeg'],
                ['slug' => 'pulses-cereals',        'title' => 'Pulses & Cereals',     'category' => 'Pulses & Cereals', 'image_url' => 'uploads/cms/product-chana-sattu_pulses-n-cereals-jpg_1788259575.jpeg'],
                ['slug' => 'premium-soya-chunks',   'title' => 'Soya Chunks',          'category' => 'Soya Chunks',      'image_url' => 'uploads/cms/dt_premium-soya-chuncks_1788350417.jpeg'],
                ['slug' => 'soya-chunks',           'title' => 'Soya Chunks Classic',  'category' => 'Soya Chunks',      'image_url' => 'uploads/cms/product-chana-dal_soya-chunks-jpg_1788260044.jpeg'],
                ['slug' => 'mini-soya-chunks',      'title' => 'Mini Soya Chunks',     'category' => 'Soya Chunks',      'image_url' => 'uploads/cms/product-missi-atta_mini-soya-chunks-jpg_1788249099.jpeg'],
                ['slug' => 'soya-granules',         'title' => 'Soya Granules',        'category' => 'Soya Chunks',      'image_url' => 'uploads/cms/product-soya-granules_soya-granules-jpg_1788260623.jpeg'],
                ['slug' => 'sharbati',              'title' => 'Durum Wheat Pasta',    'category' => 'Pasta',            'image_url' => 'uploads/cms/product-sharbati_pasta-jpg_1788254929.jpeg'],
                ['slug' => 'durum-wheat-macaroni',  'title' => 'Durum Wheat Macaroni', 'category' => 'Macaroni/Pasta',   'image_url' => 'uploads/cms/product-multigrain_macaroni-jpg_1788246854.jpeg'],
                ['slug' => 'vermicelli',            'title' => 'Vermicelli',           'category' => 'Vermicelli',       'image_url' => 'uploads/cms/product-moong-dal_vermicelli-jpg_1788260831.jpeg'],
            ];
        }

        $cache = [
            'standard' => $standard,
            'premium'  => $premium,
        ];
        return $cache;
    }
}
