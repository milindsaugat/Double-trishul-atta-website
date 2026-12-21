<?php
/**
 * 🔱 Double Trishul Admin API — Product Category Manager Controller
 * Supports: List, Add, Rename (with cascade product update), Delete (with cascade reassign)
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../includes/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

$inputJSON = file_get_contents('php://input');
$inputData = json_decode($inputJSON, true) ?? [];
if (!empty($inputData['action'])) {
    $action = $inputData['action'];
}

function get_master_categories() {
    $row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'product_categories_master'");
    if ($row && !empty($row['setting_value'])) {
        $cats = json_decode($row['setting_value'], true);
        if (is_array($cats) && !empty($cats)) {
            return array_values(array_filter(array_unique(array_map('trim', $cats))));
        }
    }
    
    // Initialize from active products in database
    $db_cats = db_fetch_all("SELECT DISTINCT category FROM `products` WHERE category IS NOT NULL AND category != '' ORDER BY category ASC");
    $cats = [];
    foreach ($db_cats as $r) {
        if (!empty($r['category'])) $cats[] = trim($r['category']);
    }
    if (empty($cats)) {
        $cats = ['Chakki Atta', 'Pure Besan', 'Unpolished Dals', 'Dalia & Suji', 'Special Atta', 'Speciality Staples'];
    }
    save_master_categories($cats);
    return $cats;
}

function save_master_categories($cats) {
    $cats = array_values(array_filter(array_unique(array_map('trim', $cats))));
    $json = json_encode($cats, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    
    $existing = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = 'product_categories_master'");
    if ($existing) {
        db_update('site_settings', ['setting_value' => $json, 'updated_at' => date('Y-m-d H:i:s')], 'setting_key = :k', [':k' => 'product_categories_master']);
    } else {
        db_insert('site_settings', [
            'setting_key'   => 'product_categories_master',
            'setting_value' => $json,
            'description'   => 'Master Product Categories List',
            'updated_at'    => date('Y-m-d H:i:s')
        ]);
    }
    return $cats;
}

try {
    // ------------------------------------------------------------------------
    // 1. LIST ALL CATEGORIES WITH PRODUCT COUNTS
    // ------------------------------------------------------------------------
    if ($action === 'list') {
        $categories = get_master_categories();
        
        // Fetch all products grouped by category
        $prods_res = db_fetch_all("SELECT id, title, hindi_title, slug, category FROM `products` ORDER BY sort_order ASC, id ASC");
        $prods_by_cat = [];
        foreach ($prods_res as $p) {
            $cat_key = trim($p['category'] ?? '');
            if (!isset($prods_by_cat[$cat_key])) {
                $prods_by_cat[$cat_key] = [];
            }
            $prods_by_cat[$cat_key][] = [
                'id'          => (int)$p['id'],
                'title'       => $p['title'],
                'hindi_title' => $p['hindi_title'],
                'slug'        => $p['slug']
            ];
        }
        
        $list = [];
        foreach ($categories as $cat) {
            $prods = $prods_by_cat[$cat] ?? [];
            $list[] = [
                'name'     => $cat,
                'count'    => count($prods),
                'products' => $prods
            ];
        }
        
        // Also check if any products have a category not in master list
        $updated = false;
        foreach ($prods_by_cat as $cat_name => $prods) {
            if (!in_array($cat_name, $categories) && !empty($cat_name)) {
                $categories[] = $cat_name;
                $list[] = [
                    'name'     => $cat_name,
                    'count'    => count($prods),
                    'products' => $prods
                ];
                $updated = true;
            }
        }
        if ($updated) {
            save_master_categories($categories);
        }
        
        echo json_encode(['success' => true, 'categories' => $list]);
        exit;
    }

    // ------------------------------------------------------------------------
    // 2. ADD NEW CATEGORY
    // ------------------------------------------------------------------------
    if ($action === 'add') {
        $data = !empty($_POST) ? $_POST : $inputData;
        $name = trim($data['name'] ?? '');
        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name cannot be empty.']);
            exit;
        }

        $categories = get_master_categories();
        if (in_array($name, $categories)) {
            echo json_encode(['success' => false, 'message' => "Category '$name' already exists."]);
            exit;
        }

        $categories[] = $name;
        save_master_categories($categories);

        echo json_encode(['success' => true, 'message' => "Category '$name' added successfully.", 'categories' => $categories]);
        exit;
    }

    // ------------------------------------------------------------------------
    // 3. RENAME CATEGORY (Global Cascade Update)
    // ------------------------------------------------------------------------
    if ($action === 'rename') {
        $data = !empty($_POST) ? $_POST : $inputData;
        $old_name = trim($data['old_name'] ?? '');
        $new_name = trim($data['new_name'] ?? '');

        if (empty($old_name) || empty($new_name)) {
            echo json_encode(['success' => false, 'message' => 'Both old and new category names are required.']);
            exit;
        }

        $categories = get_master_categories();
        $idx = array_search($old_name, $categories);
        if ($idx === false) {
            $categories[] = $new_name;
        } else {
            $categories[$idx] = $new_name;
        }
        
        save_master_categories($categories);

        // Update all products in database having this category
        $db = get_db();
        $stmt = $db->prepare("UPDATE `products` SET `category` = :new_name WHERE `category` = :old_name");
        $stmt->execute([':new_name' => $new_name, ':old_name' => $old_name]);
        $affected = $stmt->rowCount();

        echo json_encode([
            'success' => true, 
            'message' => "Category renamed from '$old_name' to '$new_name'. Updated $affected products.",
            'affected_products' => $affected
        ]);
        exit;
    }

    // ------------------------------------------------------------------------
    // 4. DELETE / REMOVE CATEGORY
    // ------------------------------------------------------------------------
    if ($action === 'delete') {
        $data = !empty($_POST) ? $_POST : $inputData;
        $name = trim($data['name'] ?? '');
        $reassign_to = trim($data['reassign_to'] ?? '');

        if (empty($name)) {
            echo json_encode(['success' => false, 'message' => 'Category name is required.']);
            exit;
        }

        $categories = get_master_categories();
        $categories = array_values(array_diff($categories, [$name]));
        
        if (empty($reassign_to) && !empty($categories)) {
            $reassign_to = $categories[0];
        }

        save_master_categories($categories);

        // Reassign products with this category
        $affected = 0;
        if (!empty($reassign_to)) {
            $db = get_db();
            $stmt = $db->prepare("UPDATE `products` SET `category` = :reassign WHERE `category` = :name");
            $stmt->execute([':reassign' => $reassign_to, ':name' => $name]);
            $affected = $stmt->rowCount();
        }

        echo json_encode([
            'success' => true,
            'message' => "Category '$name' removed successfully." . ($affected > 0 ? " $affected products reassigned to '$reassign_to'." : ""),
            'affected_products' => $affected
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action parameter.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
