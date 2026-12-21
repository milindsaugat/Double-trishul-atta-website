<?php
/**
 * Double Trishul Admin API — Product CRUD Controller
 * Supports: Create (Add), Read (Get), Update (Edit), Delete (Remove)
 */
header('Content-Type: application/json');
require_once __DIR__ . '/../../includes/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Fallback to JSON payload if available
$inputJSON = file_get_contents('php://input');
$inputData = json_decode($inputJSON, true) ?? [];
if (!empty($inputData['action'])) {
    $action = $inputData['action'];
}

try {
    // ------------------------------------------------------------------------
    // 1. GET SINGLE PRODUCT
    // ------------------------------------------------------------------------
    if ($action === 'get') {
        $id = (int)($_GET['id'] ?? $inputData['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
            exit;
        }
        $product = db_fetch_one("SELECT * FROM `products` WHERE `id` = :id", ['id' => $id]);
        if (!$product) {
            echo json_encode(['success' => false, 'message' => 'Product not found.']);
            exit;
        }
        echo json_encode(['success' => true, 'product' => $product]);
        exit;
    }

    // ------------------------------------------------------------------------
    // 2. CREATE PRODUCT (Add New)
    // ------------------------------------------------------------------------
    if ($action === 'create') {
        $data = !empty($_POST) ? $_POST : $inputData;
        $title = trim($data['title'] ?? '');
        $hindi_title = trim($data['hindi_title'] ?? '');
        $category = trim($data['category'] ?? 'Chakki Atta');
        $tagline = trim($data['tagline'] ?? '');
        $description = trim($data['description'] ?? '');
        $badge = trim($data['badge'] ?? '100% Chakki Fresh');
        $price = trim($data['price'] ?? '₹420');
        $sizes = trim($data['sizes'] ?? '5kg, 10kg, 26kg');
        $icon = trim($data['icon'] ?? 'ti ti-wheat');
        $image_url = trim($data['image_url'] ?? 'assets/img/products/flour.png');

        if (empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Product title is required.']);
            exit;
        }

        // Generate slug
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        $existing = db_fetch_one("SELECT id FROM `products` WHERE `slug` = :slug", ['slug' => $slug]);
        if ($existing) {
            $slug .= '-' . time();
        }

        $sizesArr = array_map('trim', explode(',', $sizes));
        $sizes_json = json_encode($sizesArr, JSON_UNESCAPED_UNICODE);

        $pricesArr = ['MRP' => $price];
        $prices_json = json_encode($pricesArr, JSON_UNESCAPED_UNICODE);

        $benefits_json = json_encode([
            '100% Stone Chakki Ground',
            'Zero Maida or Bleach',
            'High Hydration Dough'
        ], JSON_UNESCAPED_UNICODE);

        $nutrition_json = json_encode([
            'Energy' => '364 kcal',
            'Protein' => '12.1g',
            'Dietary Fiber' => '11.5g',
            'Carbohydrates' => '72.3g'
        ], JSON_UNESCAPED_UNICODE);

        $sql = "INSERT INTO `products` (`slug`, `category`, `title`, `hindi_title`, `tagline`, `description`, `icon`, `badge`, `sizes_json`, `prices_json`, `benefits_json`, `nutrition_json`, `image_url`, `status`) 
                VALUES (:slug, :category, :title, :hindi_title, :tagline, :description, :icon, :badge, :sizes_json, :prices_json, :benefits_json, :nutrition_json, :image_url, 'in_stock')";
        
        $params = [
            'slug' => $slug,
            'category' => $category,
            'title' => $title,
            'hindi_title' => $hindi_title,
            'tagline' => $tagline,
            'description' => $description,
            'icon' => $icon,
            'badge' => $badge,
            'sizes_json' => $sizes_json,
            'prices_json' => $prices_json,
            'benefits_json' => $benefits_json,
            'nutrition_json' => $nutrition_json,
            'image_url' => $image_url
        ];

        db_query($sql, $params);
        $newId = db_last_insert_id();

        echo json_encode(['success' => true, 'message' => "Product '{$title}' added successfully!", 'id' => $newId]);
        exit;
    }

    // ------------------------------------------------------------------------
    // 3. UPDATE PRODUCT (Edit Existing)
    // ------------------------------------------------------------------------
    if ($action === 'update') {
        $data = !empty($_POST) ? $_POST : $inputData;
        $id = (int)($data['id'] ?? 0);
        $title = trim($data['title'] ?? '');
        $hindi_title = trim($data['hindi_title'] ?? '');
        $category = trim($data['category'] ?? '');
        $tagline = trim($data['tagline'] ?? '');
        $description = trim($data['description'] ?? '');
        $badge = trim($data['badge'] ?? '');
        $price = trim($data['price'] ?? '');
        $sizes = trim($data['sizes'] ?? '');
        $image_url = trim($data['image_url'] ?? '');

        if ($id <= 0 || empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Valid product ID and title are required.']);
            exit;
        }

        $sizesArr = array_map('trim', explode(',', $sizes));
        $sizes_json = json_encode($sizesArr, JSON_UNESCAPED_UNICODE);

        $pricesArr = ['MRP' => $price];
        $prices_json = json_encode($pricesArr, JSON_UNESCAPED_UNICODE);

        $sql = "UPDATE `products` SET 
                `title` = :title, 
                `hindi_title` = :hindi_title, 
                `category` = :category, 
                `tagline` = :tagline, 
                `description` = :description, 
                `badge` = :badge, 
                `sizes_json` = :sizes_json, 
                `prices_json` = :prices_json,
                `image_url` = :image_url
                WHERE `id` = :id";

        $params = [
            'id' => $id,
            'title' => $title,
            'hindi_title' => $hindi_title,
            'category' => $category,
            'tagline' => $tagline,
            'description' => $description,
            'badge' => $badge,
            'sizes_json' => $sizes_json,
            'prices_json' => $prices_json,
            'image_url' => $image_url
        ];

        db_query($sql, $params);

        echo json_encode(['success' => true, 'message' => "Product '{$title}' updated successfully!"]);
        exit;
    }

    // ------------------------------------------------------------------------
    // 4. DELETE PRODUCT (Remove)
    // ------------------------------------------------------------------------
    if ($action === 'delete') {
        $id = (int)($_POST['id'] ?? $inputData['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid product ID.']);
            exit;
        }
        db_query("DELETE FROM `products` WHERE `id` = :id", ['id' => $id]);
        echo json_encode(['success' => true, 'message' => 'Product removed successfully.']);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unsupported action.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
