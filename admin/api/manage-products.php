<?php
/**
 * 🔱 Double Trishul Foods — Products Management API
 * Handles CRUD operations for Products with Physical Image Cleanup and Multi-Line Parsing
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../includes/db.php';

$raw = file_get_contents('php://input');
$data = json_decode($raw, true) ?? $_POST;
$action = $data['action'] ?? $_GET['action'] ?? '';

try {
    // =========================================================================
    // 1. SAVE PRODUCT (CREATE / UPDATE)
    // =========================================================================
    if ($action === 'save_product') {
        $id = !empty($data['id']) ? intval($data['id']) : null;
        $title = trim($data['title'] ?? '');
        $hindi_title = trim($data['hindi_title'] ?? '');
        $category = trim($data['category'] ?? 'Atta & Flours');
        $tagline = trim($data['tagline'] ?? '');
        $description = trim($data['description'] ?? '');
        $icon = trim($data['icon'] ?? 'ti ti-wheat');
        $badge = trim($data['badge'] ?? '100% Chakki Fresh');
        $milling_secret = trim($data['milling_secret'] ?? '');
        $usage_text = trim($data['usage_text'] ?? '');
        $chef_tip = trim($data['chef_tip'] ?? '');
        $storage_text = trim($data['storage_text'] ?? '');
        $image_url = trim($data['image_url'] ?? '');
        $status = in_array($data['status'] ?? '', ['in_stock', 'low_stock', 'out_of_stock']) ? $data['status'] : 'in_stock';
        $sort_order = intval($data['sort_order'] ?? 0);

        if (empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Product title is required.']);
            exit;
        }

        // Auto-sync category to master category list
        if (!empty($category)) {
            $cat_row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_categories_master'");
            $master_cats = ($cat_row && !empty($cat_row['setting_value'])) ? json_decode($cat_row['setting_value'], true) : [];
            if (!is_array($master_cats)) $master_cats = [];
            if (!in_array($category, $master_cats)) {
                $master_cats[] = $category;
                $json = json_encode(array_values(array_unique(array_filter($master_cats))), JSON_UNESCAPED_UNICODE);
                if ($cat_row) {
                    db_update('site_settings', ['setting_value' => $json, 'updated_at' => date('Y-m-d H:i:s')], 'setting_key = :k', [':k' => 'product_categories_master']);
                } else {
                    db_insert('site_settings', ['setting_key' => 'product_categories_master', 'setting_value' => $json, 'description' => 'Master Product Categories List', 'updated_at' => date('Y-m-d H:i:s')]);
                }
            }
        }

        // Auto-generate or sanitize slug
        $slug = trim($data['slug'] ?? '');
        if (empty($slug)) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $title));
            $slug = trim($slug, '-');
        } else {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9_-]+/', '-', $slug));
            $slug = trim($slug, '-');
        }

        // Parse Packaging Sizes (Array / Multi-line / Comma-separated)
        $sizes = [];
        if (isset($data['sizes'])) {
            if (is_array($data['sizes'])) {
                $sizes = array_values(array_filter(array_map('trim', $data['sizes'])));
            } elseif (is_string($data['sizes'])) {
                $parts = preg_split('/[\r\n,]+/', $data['sizes']);
                $sizes = array_values(array_filter(array_map('trim', $parts)));
            }
        }
        if (empty($sizes)) {
            $sizes = ['1kg', '5kg', '10kg', '26kg'];
        }

        // Parse Prices (Array / String / Key-Value)
        $prices = [];
        if (isset($data['prices'])) {
            if (is_array($data['prices'])) {
                $prices = $data['prices'];
            } elseif (is_string($data['prices'])) {
                $lines = preg_split('/[\r\n]+/', $data['prices']);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (empty($line)) continue;
                    if (strpos($line, ':') !== false) {
                        list($k, $v) = explode(':', $line, 2);
                        $prices[trim($k)] = trim($v);
                    } else {
                        $prices['MRP'] = $line;
                    }
                }
            }
        }
        if (empty($prices)) {
            $prices = ['MRP' => '₹420 (10kg)'];
        }

        // Parse Benefits / Purity Highlights (Array / Multi-line)
        $benefits = [];
        if (isset($data['benefits'])) {
            if (is_array($data['benefits'])) {
                $benefits = array_values(array_filter(array_map('trim', $data['benefits'])));
            } elseif (is_string($data['benefits'])) {
                $lines = preg_split('/[\r\n]+/', $data['benefits']);
                foreach ($lines as $line) {
                    $cleaned = trim(preg_replace('/^[•\-\*\d\.\)]\s*/', '', $line));
                    if (!empty($cleaned)) {
                        $benefits[] = $cleaned;
                    }
                }
            }
        }
        if (empty($benefits)) {
            $benefits = [
                '100% Traditional Stone Chakki Ground',
                '0% Added Maida, Starch or Bleach',
                'Cold Milled Below 42°C to Preserve Nutrition',
                'Agra Mill Fresh Dispatch Daily'
            ];
        }

        // Parse Nutrition Facts (Array / Multi-line key:value)
        $nutrition = [];
        if (isset($data['nutrition'])) {
            if (is_array($data['nutrition'])) {
                $nutrition = $data['nutrition'];
            } elseif (is_string($data['nutrition'])) {
                $lines = preg_split('/[\r\n]+/', $data['nutrition']);
                foreach ($lines as $line) {
                    $line = trim($line);
                    if (empty($line)) continue;
                    if (strpos($line, ':') !== false) {
                        list($k, $v) = explode(':', $line, 2);
                        $nutrition[trim($k)] = trim($v);
                    } elseif (strpos($line, '-') !== false) {
                        list($k, $v) = explode('-', $line, 2);
                        $nutrition[trim($k)] = trim($v);
                    }
                }
            }
        }
        if (empty($nutrition)) {
            $nutrition = [
                'Energy' => '364 kcal',
                'Protein' => '12.1g',
                'Dietary Fiber' => '11.5g',
                'Carbohydrates' => '72.3g'
            ];
        }

        // Parse Gallery Images (Array / JSON / Comma-separated)
        $gallery = [];
        if (isset($data['gallery'])) {
            if (is_array($data['gallery'])) {
                $gallery = array_values(array_filter(array_map('trim', $data['gallery'])));
            } elseif (is_string($data['gallery'])) {
                $dec = json_decode($data['gallery'], true);
                if (is_array($dec)) {
                    $gallery = array_values(array_filter(array_map('trim', $dec)));
                } else {
                    $parts = preg_split('/[\r\n,]+/', $data['gallery']);
                    $gallery = array_values(array_filter(array_map('trim', $parts)));
                }
            }
        } elseif (isset($data['gallery_json']) && is_string($data['gallery_json'])) {
            $dec = json_decode($data['gallery_json'], true);
            if (is_array($dec)) {
                $gallery = array_values(array_filter(array_map('trim', $dec)));
            }
        }
        $gallery_json = json_encode($gallery, JSON_UNESCAPED_UNICODE);

        $sizes_json = json_encode($sizes, JSON_UNESCAPED_UNICODE);
        $prices_json = json_encode($prices, JSON_UNESCAPED_UNICODE);
        $benefits_json = json_encode($benefits, JSON_UNESCAPED_UNICODE);
        $nutrition_json = json_encode($nutrition, JSON_UNESCAPED_UNICODE);

        $is_premium = (!empty($data['is_premium']) && ($data['is_premium'] == 1 || $data['is_premium'] === '1' || $data['is_premium'] === true || $data['is_premium'] === 'true')) ? 1 : 0;

        if ($id) {
            // Check existing product
            $existing = db_fetch_one("SELECT * FROM `products` WHERE `id` = :id", ['id' => $id]);
            if (!$existing) {
                echo json_encode(['success' => false, 'message' => 'Product not found.']);
                exit;
            }

            // Check slug uniqueness
            $slugCheck = db_fetch_one("SELECT `id` FROM `products` WHERE `slug` = :s AND `id` != :id", ['s' => $slug, 'id' => $id]);
            if ($slugCheck) {
                $slug = $slug . '-' . time();
            }

            // If image changed, delete old image
            if (!empty($existing['image_url']) && $existing['image_url'] !== $image_url && strpos($existing['image_url'], 'uploads/') !== false) {
                $cleaned_rel = ltrim(str_replace(['../', '..\\'], '', $existing['image_url']), '/\\');
                $full_old_path = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . $cleaned_rel;
                if (file_exists($full_old_path) && is_file($full_old_path)) {
                    @unlink($full_old_path);
                }
            }

            db_query("UPDATE `products` SET 
                `slug` = :slug,
                `category` = :category,
                `is_premium` = :is_premium,
                `title` = :title,
                `hindi_title` = :hindi_title,
                `tagline` = :tagline,
                `description` = :description,
                `icon` = :icon,
                `badge` = :badge,
                `sizes_json` = :sizes_json,
                `prices_json` = :prices_json,
                `benefits_json` = :benefits_json,
                `nutrition_json` = :nutrition_json,
                `gallery_json` = :gallery_json,
                `milling_secret` = :milling_secret,
                `usage_text` = :usage_text,
                `chef_tip` = :chef_tip,
                `storage_text` = :storage_text,
                `image_url` = :image_url,
                `status` = :status,
                `sort_order` = :sort_order
                WHERE `id` = :id", [
                'slug'           => $slug,
                'category'       => $category,
                'is_premium'     => $is_premium,
                'title'          => $title,
                'hindi_title'    => $hindi_title,
                'tagline'        => $tagline,
                'description'    => $description,
                'icon'           => $icon,
                'badge'          => $badge,
                'sizes_json'     => $sizes_json,
                'prices_json'    => $prices_json,
                'benefits_json'  => $benefits_json,
                'nutrition_json' => $nutrition_json,
                'gallery_json'   => $gallery_json,
                'milling_secret' => $milling_secret,
                'usage_text'     => $usage_text,
                'chef_tip'       => $chef_tip,
                'storage_text'   => $storage_text,
                'image_url'      => $image_url,
                'status'         => $status,
                'sort_order'     => $sort_order,
                'id'             => $id
            ]);

            // Save Quality Assurance Badges if sent
            if (isset($data['quality_pillars'])) {
                $qp_val = is_string($data['quality_pillars']) ? $data['quality_pillars'] : json_encode($data['quality_pillars'], JSON_UNESCAPED_UNICODE);
                $chk = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = 'product_sec_quality_pillars'");
                if ($chk) {
                    db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'product_sec_quality_pillars'", ['v' => $qp_val]);
                } else {
                    db_insert('site_settings', [
                        'setting_key' => 'product_sec_quality_pillars',
                        'setting_value' => $qp_val,
                        'description' => 'Product Detail 4 Quality Assurance Badges'
                    ]);
                }
            }

            echo json_encode([
                'success' => true,
                'message' => 'Product updated successfully!',
                'product_id' => $id,
                'slug' => $slug
            ]);
            exit;
        } else {
            // Check slug uniqueness
            $slugCheck = db_fetch_one("SELECT `id` FROM `products` WHERE `slug` = :s", ['s' => $slug]);
            if ($slugCheck) {
                $slug = $slug . '-' . time();
            }

            $newId = db_insert('products', [
                'slug'           => $slug,
                'category'       => $category,
                'is_premium'     => $is_premium,
                'title'          => $title,
                'hindi_title'    => $hindi_title,
                'tagline'        => $tagline,
                'description'    => $description,
                'icon'           => $icon,
                'badge'          => $badge,
                'sizes_json'     => $sizes_json,
                'prices_json'    => $prices_json,
                'benefits_json'  => $benefits_json,
                'nutrition_json' => $nutrition_json,
                'gallery_json'   => $gallery_json,
                'milling_secret' => $milling_secret,
                'usage_text'     => $usage_text,
                'chef_tip'       => $chef_tip,
                'storage_text'   => $storage_text,
                'image_url'      => $image_url,
                'status'         => $status,
                'sort_order'     => $sort_order
            ]);

            echo json_encode([
                'success' => true,
                'message' => 'New product created successfully!',
                'product_id' => $newId,
                'slug' => $slug
            ]);
            exit;
        }
    }

    // =========================================================================
    // 2. SAVE PRODUCT WISDOM SPECS
    // =========================================================================
    if ($action === 'save_product_wisdom') {
        $id = intval($data['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Product ID required.']);
            exit;
        }

        $milling_secret = is_array($data['milling_secret'] ?? null) ? json_encode($data['milling_secret'], JSON_UNESCAPED_UNICODE) : trim($data['milling_secret'] ?? '');
        $nutrition_json = is_array($data['nutrition'] ?? null) ? json_encode($data['nutrition'], JSON_UNESCAPED_UNICODE) : trim($data['nutrition'] ?? '');
        $usage_text = trim($data['usage_text'] ?? '');
        $chef_tip = is_array($data['chef_tip'] ?? null) ? json_encode($data['chef_tip'], JSON_UNESCAPED_UNICODE) : trim($data['chef_tip'] ?? '');
        $storage_text = is_array($data['storage_text'] ?? null) ? json_encode($data['storage_text'], JSON_UNESCAPED_UNICODE) : trim($data['storage_text'] ?? '');

        // If nutrition was sent as text lines or markdown table, parse into JSON object
        if (!empty($nutrition_json) && !is_array($data['nutrition'] ?? null) && strpos($nutrition_json, '{') === false) {
            $parsed_nut = [];
            $lines = explode("\n", $nutrition_json);
            foreach ($lines as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                if (preg_match('/^\|?\s*[-:]+\s*\|/', $line) || preg_match('/^[-:\s|]+$/', $line)) continue;

                $cleanLine = $line;
                if (str_starts_with($cleanLine, '|')) $cleanLine = substr($cleanLine, 1);
                if (str_ends_with($cleanLine, '|')) $cleanLine = substr($cleanLine, 0, -1);

                $parts = explode('|', $cleanLine);
                if (count($parts) < 2) {
                    $parts = explode(':', $cleanLine, 2);
                }
                if (count($parts) < 2) {
                    $parts = explode("\t", $cleanLine);
                }

                if (count($parts) >= 2) {
                    $k = trim(str_replace(['**', '*'], '', $parts[0]));
                    $v = trim(str_replace(['**', '*'], '', $parts[1]));

                    $kLower = strtolower($k);
                    if (str_contains($kLower, 'nutrient') || str_contains($kLower, 'component')) continue;

                    if (!empty($k) && !empty($v)) {
                        $parsed_nut[$k] = $v;
                    }
                }
            }
            if (!empty($parsed_nut)) {
                $nutrition_json = json_encode($parsed_nut, JSON_UNESCAPED_UNICODE);
            }
        }

        db_query("UPDATE `products` SET 
            `milling_secret` = :ms,
            `nutrition_json` = :nut,
            `usage_text` = :ut,
            `chef_tip` = :ct,
            `storage_text` = :st
            WHERE `id` = :id", [
            'ms'  => $milling_secret,
            'nut' => $nutrition_json,
            'ut'  => $usage_text,
            'ct'  => $chef_tip,
            'st'  => $storage_text,
            'id'  => $id
        ]);

        echo json_encode(['success' => true, 'message' => 'Wisdom specifications updated successfully!']);
        exit;
    }

    // =========================================================================
    // 3. GET PRODUCT DETAILS
    // =========================================================================
    if ($action === 'get_product') {
        $id = intval($_GET['id'] ?? $data['id'] ?? 0);
        $slug = trim($_GET['slug'] ?? $data['slug'] ?? '');

        if ($id) {
            $prod = db_fetch_one("SELECT * FROM `products` WHERE `id` = :id", ['id' => $id]);
        } elseif (!empty($slug)) {
            $prod = db_fetch_one("SELECT * FROM `products` WHERE `slug` = :s", ['s' => $slug]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Product ID or Slug required.']);
            exit;
        }

        if (!$prod) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }

        $prod['sizes'] = !empty($prod['sizes_json']) ? json_decode($prod['sizes_json'], true) : [];
        $prod['prices'] = !empty($prod['prices_json']) ? json_decode($prod['prices_json'], true) : [];
        $prod['benefits'] = !empty($prod['benefits_json']) ? json_decode($prod['benefits_json'], true) : [];
        $prod['nutrition'] = !empty($prod['nutrition_json']) ? json_decode($prod['nutrition_json'], true) : [];

        echo json_encode(['success' => true, 'product' => $prod]);
        exit;
    }

    // =========================================================================
    // 3. DELETE PRODUCT (WITH PHYSICAL STORAGE CLEANUP)
    // =========================================================================
    if ($action === 'delete_product') {
        $id = intval($data['id'] ?? 0);
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Product ID is required.']);
            exit;
        }

        $existing = db_fetch_one("SELECT `image_url` FROM `products` WHERE `id` = :id", ['id' => $id]);
        if ($existing && !empty($existing['image_url']) && strpos($existing['image_url'], 'uploads/') !== false) {
            $cleaned_rel = ltrim(str_replace(['../', '..\\'], '', $existing['image_url']), '/\\');
            $full_old_path = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . $cleaned_rel;
            if (file_exists($full_old_path) && is_file($full_old_path)) {
                @unlink($full_old_path);
            }
        }

        db_query("DELETE FROM `products` WHERE `id` = :id", ['id' => $id]);
        echo json_encode(['success' => true, 'message' => 'Product deleted and storage cleared.']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
}
