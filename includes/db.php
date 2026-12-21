<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — DUAL-ENVIRONMENT DATABASE CONNECTOR
 * 
 * Auto-detects Localhost (XAMPP) vs Hostinger Cloud Server
 * Driver: PDO MySQL with utf8mb4 charset & prepared statements
 */

$http_host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$server_addr = $_SERVER['SERVER_ADDR'] ?? '127.0.0.1';

// Auto-detect local vs production environment
$is_local = (
    $http_host === 'localhost' ||
    strpos($http_host, '127.0.0.1') !== false ||
    strpos($http_host, '::1') !== false ||
    strpos($http_host, 'localhost:') !== false ||
    (php_sapi_name() === 'cli' && empty(getenv('HOSTINGER_ENV')))
);

if ($is_local) {
    // 🖥️ LOCALHOST / XAMPP ENVIRONMENT
    if (!defined('DB_HOST')) define('DB_HOST', '127.0.0.1');
    if (!defined('DB_PORT')) define('DB_PORT', '3306');
    if (!defined('DB_USER')) define('DB_USER', 'root');
    if (!defined('DB_PASS')) define('DB_PASS', '');
    if (!defined('DB_NAME')) define('DB_NAME', 'double_trishul_db');
} else {
    // 🚀 HOSTINGER PRODUCTION ENVIRONMENT
    if (!defined('DB_HOST')) define('DB_HOST', 'localhost');
    if (!defined('DB_PORT')) define('DB_PORT', '3306');
    if (!defined('DB_USER')) define('DB_USER', 'u797126708_doubletrishul');
    if (!defined('DB_PASS')) define('DB_PASS', 'DoubleTRISHUL@9009090');
    if (!defined('DB_NAME')) define('DB_NAME', 'u797126708_doubletrishul');
}
if (!defined('DB_CHARSET')) define('DB_CHARSET', 'utf8mb4');
if (!defined('IS_LOCAL_ENV')) define('IS_LOCAL_ENV', $is_local);

/**
 * Returns singleton PDO connection instance
 * @return PDO|null
 */
function get_db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
            ];
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            error_log("Double Trishul DB Connection Error: " . $e->getMessage());
            return null;
        }
    }
    return $pdo;
}

if (!function_exists('admin_img_src')) {
    function admin_img_src($url) {
        if (empty($url)) return '';
        if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 || strpos($url, '../') === 0 || strpos($url, 'data:') === 0) {
            return $url;
        }
        return '../' . ltrim($url, '/');
    }
}

/**
 * Check if Database connection is healthy
 * @return bool
 */
function is_db_connected() {
    $db = get_db();
    return ($db instanceof PDO);
}

/**
 * Execute a query with parameters
 * @param string $sql
 * @param array $params
 * @return PDOStatement|null
 */
function db_query($sql, $params = []) {
    $db = get_db();
    if (!$db) return null;
    try {
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    } catch (PDOException $e) {
        error_log("DB Query Error: " . $e->getMessage() . " | SQL: " . $sql);
        return null;
    }
}

/**
 * Fetch all matching rows
 * @param string $sql
 * @param array $params
 * @return array
 */
function db_fetch_all($sql, $params = []) {
    $stmt = db_query($sql, $params);
    return $stmt ? $stmt->fetchAll() : [];
}

/**
 * Fetch a single row
 * @param string $sql
 * @param array $params
 * @return array|null
 */
function db_fetch_one($sql, $params = []) {
    $stmt = db_query($sql, $params);
    $row = $stmt ? $stmt->fetch() : null;
    return $row !== false ? $row : null;
}

/**
 * Insert record into database
 * @param string $table
 * @param array $data Associative array of column => value
 * @return int|false Last inserted ID or false on failure
 */
function db_insert($table, $data = []) {
    $db = get_db();
    if (!$db || empty($data)) return false;

    $columns = array_keys($data);
    $placeholders = array_map(function($col) { return ":$col"; }, $columns);

    $sql = "INSERT INTO `$table` (`" . implode('`, `', $columns) . "`) VALUES (" . implode(', ', $placeholders) . ")";
    
    try {
        $stmt = $db->prepare($sql);
        $execParams = [];
        foreach ($data as $key => $val) {
            $execParams[":$key"] = $val;
        }
        $stmt->execute($execParams);
        return (int) $db->lastInsertId();
    } catch (PDOException $e) {
        error_log("DB Insert Error on $table: " . $e->getMessage());
        return false;
    }
}

/**
 * Update table record
 * @param string $table
 * @param array $data
 * @param string $where e.g. "id = :id"
 * @param array $whereParams
 * @return bool
 */
function db_update($table, $data = [], $where = '', $whereParams = []) {
    $db = get_db();
    if (!$db || empty($data) || empty($where)) return false;

    $setClauses = [];
    $execParams = [];
    foreach ($data as $key => $val) {
        $setClauses[] = "`$key` = :set_$key";
        $execParams[":set_$key"] = $val;
    }

    foreach ($whereParams as $k => $v) {
        $execParams[$k] = $v;
    }

    $sql = "UPDATE `$table` SET " . implode(', ', $setClauses) . " WHERE $where";

    try {
        $stmt = $db->prepare($sql);
        return $stmt->execute($execParams);
    } catch (PDOException $e) {
        error_log("DB Update Error on $table: " . $e->getMessage());
        return false;
    }
}

/**
 * Count rows in table
 * @param string $table
 * @param string $where
 * @param array $params
 * @return int
 */
function db_count($table, $where = '', $params = []) {
    $sql = "SELECT COUNT(*) as cnt FROM `$table`" . ($where ? " WHERE $where" : "");
    $res = db_fetch_one($sql, $params);
    return $res ? (int)$res['cnt'] : 0;
}

/**
 * Get single site setting value
 * @param string $key
 * @param string $default
 * @return string
 */
function get_site_setting($key, $default = '') {
    $res = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE setting_key = :k LIMIT 1", [':k' => $key]);
    return $res ? $res['setting_value'] : $default;
}

/**
 * Universal Site Contact Provider
 * Returns normalized global contact details across the entire website
 * @return array
 */
function get_site_contact() {
    static $contact = null;
    if ($contact !== null) {
        return $contact;
    }

    $channels = null;
    $facilities = null;
    $master = null;

    $masterRow = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE setting_key = 'site_master_contact'");
    if ($masterRow && !empty($masterRow['setting_value'])) {
        $master = json_decode($masterRow['setting_value'], true);
    }

    $chanRow = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE setting_key = 'contact_sec_channels'");
    if ($chanRow && !empty($chanRow['setting_value'])) {
        $channels = json_decode($chanRow['setting_value'], true);
    }

    $facRow = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE setting_key = 'contact_sec_facilities'");
    if ($facRow && !empty($facRow['setting_value'])) {
        $facilities = json_decode($facRow['setting_value'], true);
    }

    // Determine primary phone intelligently across any channel or master config
    $phone_primary = '+91 93191 43401';
    if (!empty($master['phone_primary'])) {
        $phone_primary = $master['phone_primary'];
    } elseif (!empty($channels['master_phone'])) {
        $phone_primary = $channels['master_phone'];
    } elseif (!empty($channels['c1_phone1']) && $channels['c1_phone1'] !== '+919319143401' && $channels['c1_phone1'] !== '+91 93191 43401') {
        $phone_primary = $channels['c1_phone1'];
    } elseif (!empty($channels['c3_phone']) && $channels['c3_phone'] !== '+919319143401' && $channels['c3_phone'] !== '+91 93191 43401') {
        $phone_primary = $channels['c3_phone'];
    } elseif (!empty($channels['c1_phone1'])) {
        $phone_primary = $channels['c1_phone1'];
    }

    $phone_tollfree = $master['phone_tollfree'] ?? $channels['c1_phone2'] ?? '1800 891 6864';
    $phone_sales = $phone_primary;
    $phone_mfg = $facilities['u2_phone'] ?? '+91 93191 45401';
    
    $email_primary = $master['email_primary'] ?? $channels['c2_email1'] ?? 'support@doubletrishulatta.com';
    $email_info = $master['email_info'] ?? $channels['c2_email2'] ?? 'Info@Doubletrishul.com';
    
    $address_headoffice = $facilities['u1_address'] ?? '11/39 B, Sitanagar, Rambagh, Agra, UP 282006';
    $address_mfg = $facilities['u2_address'] ?? 'Villega Bhagupur, Kuberpur, Firozabad Road, Agra 283202';
    
    $timings_headoffice = $facilities['u1_timings'] ?? 'Mon – Sun (9:00 AM – 7:00 PM)';
    $timings_mfg = $facilities['u2_timings'] ?? 'Mon – Fri (8:00 AM – 6:00 PM)';

    // Clean normalized phone numbers for tel: URI links (e.g. +919319143401)
    $phone_primary_clean = preg_replace('/[^\d\+]/', '', $phone_primary);
    $phone_tollfree_clean = preg_replace('/[^\d\+]/', '', $phone_tollfree);
    $phone_sales_clean = preg_replace('/[^\d\+]/', '', $phone_sales);
    $phone_mfg_clean = preg_replace('/[^\d\+]/', '', $phone_mfg);

    $facebook_url  = trim((string)($master['facebook_url'] ?? $channels['facebook_url'] ?? 'https://www.facebook.com/DoubleTrishulAata/')) ?: 'https://www.facebook.com/DoubleTrishulAata/';
    $instagram_url = trim((string)($master['instagram_url'] ?? $channels['instagram_url'] ?? 'https://www.instagram.com/double_trishul/')) ?: 'https://www.instagram.com/double_trishul/';

    $contact = [
        'phone_primary'        => $phone_primary,
        'phone_primary_clean'  => $phone_primary_clean ?: '+919319143401',
        'phone_tollfree'       => $phone_tollfree,
        'phone_tollfree_clean' => $phone_tollfree_clean ?: '18008916864',
        'phone_sales'          => $phone_sales,
        'phone_sales_clean'    => $phone_sales_clean ?: '+919319143401',
        'phone_mfg'            => $phone_mfg,
        'phone_mfg_clean'      => $phone_mfg_clean ?: '+919319145401',
        'email_primary'        => $email_primary,
        'email_info'           => $email_info,
        'address_headoffice'   => $address_headoffice,
        'address_mfg'          => $address_mfg,
        'timings_headoffice'   => $timings_headoffice,
        'timings_mfg'          => $timings_mfg,
        'facebook_url'         => $facebook_url,
        'instagram_url'        => $instagram_url,
    ];

    return $contact;
}

/**
 * Master Global Order CTA Provider
 * Returns normalized CTA banner data synchronized across all pages
 * @return array
 */
function get_global_cta() {
    static $cta = null;
    if ($cta !== null) {
        return $cta;
    }

    $contact = get_site_contact();
    $defaultPhone = $contact['phone_primary'];

    $defaults = [
        'is_enabled'     => '1',
        'eyebrow'        => 'TRUSTED FOR 45+ YEARS',
        'title_1'        => 'BRING HOME THE GOODNESS',
        'title_2'        => 'OF QUALITY.',
        'tagline'        => 'गुणवत्ता और भरोसे का स्वाद, हर रसोई के साथ।',
        'desc'           => 'Discover our range of everyday food essentials, crafted with care to bring quality and goodness to your kitchen.',
        'btn1_text'      => 'Send an Enquiry',
        'btn1_url'       => 'contact',
        'btn2_text'      => 'Call Us',
        'btn2_url'       => 'tel:' . $contact['phone_primary_clean'],
        'btn3_text'      => 'Distributor Enquiry',
        'btn3_url'       => 'contact?type=distributor',
        'phone'          => $defaultPhone,
        'image_url'      => 'uploads/cms/cta-editorial-kitchen.jpg',
        'image_alt'      => 'Freshly milled chakki atta, golden wheat stalks, chana besan, unpolished dals, and warm phulka rotis',
        'image_position' => 'center bottom',
        'show_image'     => '1',
        'bg_color'       => '#FFFFFF',
        'heading_color'  => '#382A22',
        'btn_color'      => '#C51F2B',
        'layout'         => 'image-right',
        'show_trust'     => '1',
        'trust_items'    => [
            ['text' => '45+ Years of Trust', 'enabled' => true],
            ['text' => 'Quality Food Essentials', 'enabled' => true],
            ['text' => 'Agra, India', 'enabled' => true],
        ],
    ];

    // 1. Single source of truth: site_global_cta
    $row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE setting_key = 'site_global_cta'");
    if ($row && !empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            $cta = array_merge($defaults, $dec);
            if (empty($cta['phone']) || $cta['phone'] === '+91 93191 43401' || $cta['phone'] === '+919319143401') {
                $cta['phone'] = $defaultPhone;
            }
            if (!isset($cta['trust_items']) || !is_array($cta['trust_items'])) {
                $cta['trust_items'] = $defaults['trust_items'];
            }
            return $cta;
        }
    }

    // 2. Fallback to home_sec_cta
    $homeRow = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE setting_key = 'home_sec_cta'");
    if ($homeRow && !empty($homeRow['setting_value'])) {
        $dec = json_decode($homeRow['setting_value'], true);
        if (is_array($dec)) {
            $cta = array_merge($defaults, $dec);
            if (empty($cta['phone']) || $cta['phone'] === '+91 93191 43401' || $cta['phone'] === '+919319143401') {
                $cta['phone'] = $defaultPhone;
            }
            return $cta;
        }
    }

    $cta = $defaults;
    return $cta;
}

/**
 * Save / Insert Customer Inquiry
 * @param array $inquiryData
 * @return int|false
 */
function save_customer_inquiry($inquiryData) {
    return db_insert('inquiries', [
        'full_name'        => trim($inquiryData['name'] ?? ''),
        'phone'            => trim($inquiryData['phone'] ?? ''),
        'email'            => trim($inquiryData['email'] ?? ''),
        'inquiry_type'     => trim($inquiryData['category'] ?? $inquiryData['inquiry_type'] ?? 'retail'),
        'message'          => trim($inquiryData['message'] ?? ''),
        'location'         => trim($inquiryData['location'] ?? 'Agra, UP'),
        'product_interest' => trim($inquiryData['product'] ?? ''),
        'quantity_req'     => trim($inquiryData['quantity'] ?? ''),
        'status'           => 'new',
        'ip_address'       => $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
    ]);
}

/**
 * Master Recipe Categories Helper
 * @return array
 */
if (!function_exists('get_master_recipe_categories')) {
    function get_master_recipe_categories() {
        $row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'recipe_categories_master'");
        if ($row && !empty($row['setting_value'])) {
            $cats = json_decode($row['setting_value'], true);
            if (is_array($cats) && !empty($cats)) {
                return array_values(array_filter(array_unique(array_map('trim', $cats))));
            }
        }
        
        // Initialize from active recipes in database
        $db_cats = db_fetch_all("SELECT DISTINCT category FROM `recipes` WHERE category IS NOT NULL AND category != '' ORDER BY category ASC");
        $cats = [];
        if (!empty($db_cats)) {
            foreach ($db_cats as $r) {
                if (!empty($r['category'])) $cats[] = trim($r['category']);
            }
        }
        if (empty($cats)) {
            $cats = ['Breakfast', 'Main Course', 'Snacks & Starters', 'Traditional Sweets', 'Healthy Diet'];
        }
        return array_values(array_unique(array_filter($cats)));
    }
}

/**
 * Recipe Category Icon Helper
 * @param string $cat
 * @return string
 */
if (!function_exists('get_recipe_category_icon')) {
    function get_recipe_category_icon($cat) {
        $c = strtolower(trim((string)$cat));
        if (strpos($c, 'breakfast') !== false) return 'ti ti-coffee';
        if (strpos($c, 'snack') !== false) return 'ti ti-cookie';
        if (strpos($c, 'sweet') !== false || strpos($c, 'dessert') !== false) return 'ti ti-cake';
        if (strpos($c, 'dal') !== false || strpos($c, 'curry') !== false) return 'ti ti-soup';
        if (strpos($c, 'main') !== false || strpos($c, 'course') !== false) return 'ti ti-tools-kitchen-2';
        if (strpos($c, 'health') !== false || strpos($c, 'diet') !== false) return 'ti ti-apple';
        return 'ti ti-tools-kitchen-2';
    }
}

/**
 * Map a product row into one of the 6 canonical showcase category keys.
 * @param array $product
 * @return string
 */
if (!function_exists('dt_get_product_category_group')) {
    function dt_get_product_category_group($product) {
        $c = strtolower(trim((string)($product['category'] ?? '')));
        $t = strtolower(trim((string)($product['title'] ?? '')));

        if (strpos($c, 'pasta') !== false || strpos($c, 'macaroni') !== false || strpos($c, 'vermicelli') !== false ||
            strpos($t, 'pasta') !== false || strpos($t, 'macaroni') !== false || strpos($t, 'vermicelli') !== false) {
            return 'pasta_vermicelli';
        }
        if (strpos($c, 'atta') !== false || strpos($t, 'atta') !== false) {
            return 'atta';
        }
        if (strpos($c, 'maida') !== false || strpos($t, 'maida') !== false) {
            return 'maida';
        }
        if (strpos($c, 'besan') !== false || strpos($t, 'besan') !== false) {
            return 'besan';
        }
        if (strpos($c, 'sooji') !== false || strpos($c, 'suji') !== false || strpos($c, 'rawa') !== false || strpos($c, 'rava') !== false || strpos($c, 'daliya') !== false || strpos($c, 'dalia') !== false ||
            strpos($t, 'sooji') !== false || strpos($t, 'suji') !== false || strpos($t, 'rawa') !== false || strpos($t, 'rava') !== false || strpos($t, 'daliya') !== false || strpos($t, 'dalia') !== false) {
            return 'suji_rawa_daliya';
        }
        return 'poha_pulses';
    }
}

/**
 * Return the homepage product category showcase config & 6 category cards
 * (from site_settings with defaults, sorted by sort_order).
 * @return array
 */
if (!function_exists('dt_get_home_product_categories')) {
    function dt_get_home_product_categories() {
        $defaults = [
            'eyebrow'     => 'OUR PRODUCT COLLECTION',
            'title_1'     => 'GOOD FOOD FOR',
            'title_2'     => 'EVERY KITCHEN',
            'tagline'     => 'हर जरूरत के लिए, Double Trishul का भरोसा।',
            'description' => 'Explore our range of everyday food essentials, carefully selected and processed to bring quality and convenience to your kitchen.',
            'bg_image'    => 'uploads/cms/product-category-bg.png',
            'items' => [
                [
                    'key'         => 'atta',
                    'sort_order'  => 1,
                    'is_active'   => '1',
                    'title'       => 'ATTA & CHAKKI FLOURS',
                    'hindi_title' => 'चक्की आटा और फ्लोर रेंज',
                    'desc'        => 'Chakki Atta, Sharbati Atta and Special Tandoori Atta.',
                    'cover_img'   => 'uploads/cms/cat-poster-atta.jpg',
                    'target_url'  => 'products.php?category=atta#catalog',
                    'icon'        => 'ti ti-wheat'
                ],
                [
                    'key'         => 'besan',
                    'sort_order'  => 2,
                    'is_active'   => '1',
                    'title'       => 'CHANA BESAN',
                    'hindi_title' => 'शुद्ध देसी चना बेसन',
                    'desc'        => 'Barik Besan, Regular Besan, Mota Besan and Dardara Besan.',
                    'cover_img'   => 'uploads/cms/cat-poster-besan.jpg',
                    'target_url'  => 'products.php?category=besan#catalog',
                    'icon'        => 'ti ti-grain'
                ],
                [
                    'key'         => 'maida',
                    'sort_order'  => 3,
                    'is_active'   => '1',
                    'title'       => 'MAIDA & HALWAI FLOUR',
                    'hindi_title' => 'शुद्ध मैदा एवं हलवाई मैदा',
                    'desc'        => 'Special Maida and Halwai Maida for everyday kitchen recipes.',
                    'cover_img'   => 'uploads/cms/cat-poster-maida.jpg',
                    'target_url'  => 'products.php?category=maida#catalog',
                    'icon'        => 'ti ti-bowl'
                ],
                [
                    'key'         => 'suji_rawa_daliya',
                    'sort_order'  => 4,
                    'is_active'   => '1',
                    'title'       => 'SUJI, RAWA & DALIYA',
                    'hindi_title' => 'सूजी, केसरी रवा और दलिया',
                    'desc'        => 'Special Sooji, Kesari Rawa and Whole Wheat Daliya.',
                    'cover_img'   => 'uploads/cms/cat-poster-suji.jpg',
                    'target_url'  => 'products.php?category=suji_rawa_daliya#catalog',
                    'icon'        => 'ti ti-sparkles'
                ],
                [
                    'key'         => 'poha_pulses',
                    'sort_order'  => 5,
                    'is_active'   => '1',
                    'title'       => 'POHA & PULSES',
                    'hindi_title' => 'पोहा, दालें और सोया चंक्स',
                    'desc'        => 'Poha, Premium Poha, Unpolished Pulses and Soya Chunks.',
                    'cover_img'   => 'uploads/cms/cat-poster-poha.jpg',
                    'target_url'  => 'products.php?category=poha_pulses#catalog',
                    'icon'        => 'ti ti-soup'
                ],
                [
                    'key'         => 'pasta_vermicelli',
                    'sort_order'  => 6,
                    'is_active'   => '1',
                    'title'       => 'PASTA, MACARONI & VERMICELLI',
                    'hindi_title' => 'पास्ता, मैकरोनी और सेवइयां',
                    'desc'        => 'Durum Wheat Pasta, Macaroni and Vermicelli.',
                    'cover_img'   => 'uploads/cms/cat-poster-pasta.jpg',
                    'target_url'  => 'products.php?category=pasta_vermicelli#catalog',
                    'icon'        => 'ti ti-tools-kitchen-2'
                ],
            ]
        ];

        $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'home_sec_product_categories'");
        if ($row && !empty($row['setting_value'])) {
            $dec = json_decode($row['setting_value'], true);
            if (is_array($dec) && !empty($dec['items']) && is_array($dec['items'])) {
                $merged = array_merge($defaults, $dec);
                $defaultByKey = [];
                foreach ($defaults['items'] as $dItem) {
                    $defaultByKey[$dItem['key']] = $dItem;
                }
                $normalizedItems = [];
                foreach ($merged['items'] as $idx => $item) {
                    if (!is_array($item)) continue;
                    $k = $item['key'] ?? ($defaults['items'][$idx]['key'] ?? ('cat_' . ($idx + 1)));
                    $base = $defaultByKey[$k] ?? ($defaults['items'][$idx] ?? []);
                    $mergedItem = array_merge($base, $item);
                    if (!isset($mergedItem['sort_order'])) {
                        $mergedItem['sort_order'] = $idx + 1;
                    }
                    if (!isset($mergedItem['is_active'])) {
                        $mergedItem['is_active'] = '1';
                    }
                    if (empty($mergedItem['target_url'])) {
                        $mergedItem['target_url'] = 'products.php?category=' . urlencode($k) . '#catalog';
                    }
                    $normalizedItems[] = $mergedItem;
                }
                usort($normalizedItems, function ($a, $b) {
                    return intval($a['sort_order'] ?? 99) <=> intval($b['sort_order'] ?? 99);
                });
                $merged['items'] = $normalizedItems;
                return $merged;
            }
        }
        return $defaults;
    }
}
