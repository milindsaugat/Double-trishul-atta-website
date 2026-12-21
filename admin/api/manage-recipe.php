<?php
/**
 * 🔱 Double Trishul Admin API — Master Recipe & Detail Page CRUD Controller
 * Supports: Get, Save (Create / Update), Delete with Physical Storage Cleanup
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../includes/db.php';

$action = $_GET['action'] ?? $_POST['action'] ?? '';
$inputJSON = file_get_contents('php://input');
$inputData = json_decode($inputJSON, true) ?? [];
if (!empty($inputData['action'])) {
    $action = $inputData['action'];
}

// Physical file cleanup helper
function cleanupOldImageFile($imageUrl) {
    if (empty($imageUrl)) return;
    if (strpos($imageUrl, 'http://') === 0 || strpos($imageUrl, 'https://') === 0) {
        // External URL, nothing to unlink
        return;
    }
    $cleanPath = ltrim(parse_url($imageUrl, PHP_URL_PATH), '/\\');
    // Ensure path is inside double trishul workspace
    $baseDir = realpath(__DIR__ . '/../../');
    $fullPath = realpath($baseDir . '/' . $cleanPath);
    if ($fullPath && strpos($fullPath, $baseDir) === 0 && file_exists($fullPath) && is_file($fullPath)) {
        @unlink($fullPath);
    }
}

try {
    // =========================================================================
    // 1. GET SINGLE RECIPE
    // =========================================================================
    if ($action === 'get') {
        $id = (int)($_GET['id'] ?? $inputData['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid recipe ID.']);
            exit;
        }
        $recipe = db_fetch_one("SELECT * FROM `recipes` WHERE `id` = :id", ['id' => $id]);
        if (!$recipe) {
            echo json_encode(['success' => false, 'message' => 'Recipe not found in database.']);
            exit;
        }
        $recipe['ingredients_array'] = !empty($recipe['ingredients_json']) ? json_decode($recipe['ingredients_json'], true) : [];
        $recipe['steps_array'] = !empty($recipe['steps_json']) ? json_decode($recipe['steps_json'], true) : [];
        echo json_encode(['success' => true, 'recipe' => $recipe]);
        exit;
    }

    // =========================================================================
    // 2. SAVE RECIPE (CREATE OR UPDATE)
    // =========================================================================
    if ($action === 'save' || $action === 'save_recipe') {
        $data = !empty($_POST) ? $_POST : $inputData;
        $id = (int)($data['id'] ?? 0);
        $title = trim($data['title'] ?? '');
        $hindi_title = trim($data['hindi_title'] ?? '');
        $slug = trim($data['slug'] ?? '');
        $category = trim($data['category'] ?? 'Rotis & Breads');
        $badge = trim($data['badge'] ?? '100% WHOLE WHEAT');
        $time_text = trim($data['time_text'] ?? '20 Mins');
        $prep_time = trim($data['prep_time'] ?? '10 mins');
        $cook_time = trim($data['cook_time'] ?? '10 mins');
        $servings = trim($data['servings'] ?? '4 Servings');
        $difficulty = trim($data['difficulty'] ?? 'Easy Level');
        $calories = trim($data['calories'] ?? '120 kcal');
        $protein = trim($data['protein'] ?? '6g');
        $fiber = trim($data['fiber'] ?? '4g');
        $icon = trim($data['icon'] ?? 'ti ti-bread');
        $description = trim($data['description'] ?? '');
        $chef_tip = trim($data['chef_tip'] ?? '');
        $video_url = trim($data['video_url'] ?? '');
        $image_url = trim($data['image_url'] ?? '');
        $is_featured = isset($data['is_featured']) ? (int)$data['is_featured'] : 1;

        if (empty($title) && !empty($hindi_title)) {
            $title = $hindi_title;
        }
        if (empty($hindi_title) && !empty($title)) {
            $hindi_title = $title;
        }
        if (empty($title)) {
            echo json_encode(['success' => false, 'message' => 'Recipe title is required.']);
            exit;
        }
        if (empty($description)) {
            $description = 'Wholesome and delicious Indian recipe crafted with Double Trishul everyday food essentials.';
        }

        // Process Ingredients Array (Auto cleans header rows, bullets, numbers, tab spacing)
        $rawIngs = is_array($data['ingredients'] ?? null) ? $data['ingredients'] : explode("\n", (string)($data['ingredients'] ?? ''));
        $ingredients = [];
        foreach ($rawIngs as $line) {
            $line = trim((string)$line);
            if ($line === '' || preg_match('/^Ingredient\s+Quantity$/i', $line)) continue;
            $line = preg_replace('/^(\d+[\.\)]|\*|\-|\•)\s*/u', '', $line);
            $line = preg_replace('/(?:\t|\s{2,})/', ' — ', trim($line), 1);
            $line = trim($line);
            if ($line !== '') {
                $ingredients[] = $line;
            }
        }
        if (empty($ingredients)) {
            $ingredients = ['Double Trishul Whole Wheat Chakki Atta — 2 cups', 'Desi Ghee & salt — To taste'];
        }
        $ingredients_json = json_encode($ingredients, JSON_UNESCAPED_UNICODE);

        // Process Cooking Steps Array (Auto cleans header rows, "Step 1:", "1. ", "1   ", bullets)
        $rawSteps = is_array($data['steps'] ?? null) ? $data['steps'] : explode("\n", (string)($data['steps'] ?? ''));
        $steps = [];
        foreach ($rawSteps as $line) {
            $line = trim((string)$line);
            if ($line === '' || preg_match('/^Step\s+Cooking\s+Instruction$/i', $line)) continue;
            $line = preg_replace('/^(?:Step\s*\d+[\:\.\-]?\s*|\d+[\.\)]?\s+|\*\s*|\-\s*|\•\s*)/iu', '', $line);
            $line = trim($line);
            if ($line !== '') {
                $steps[] = $line;
            }
        }
        if (empty($steps)) {
            $steps = ['Knead the dough with lukewarm water and let it rest for 15 minutes.', 'Cook on hot cast iron tawa until ballooned and serve fresh with desi ghee.'];
        }
        $steps_json = json_encode($steps, JSON_UNESCAPED_UNICODE);

        // Generate / Validate Slug
        if (empty($slug)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
        } else {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $slug)));
        }

        if ($id > 0) {
            // Update Existing Recipe
            $existing = db_fetch_one("SELECT * FROM `recipes` WHERE `id` = :id", ['id' => $id]);
            if (!$existing) {
                echo json_encode(['success' => false, 'message' => 'Recipe not found for update.']);
                exit;
            }

            // Slug collision check
            $slugCheck = db_fetch_one("SELECT id FROM `recipes` WHERE `slug` = :s AND `id` != :id", ['s' => $slug, 'id' => $id]);
            if ($slugCheck) {
                $slug .= '-' . $id;
            }

            // Cleanup old image if replaced
            if (!empty($existing['image_url']) && $existing['image_url'] !== $image_url) {
                cleanupOldImageFile($existing['image_url']);
            }

            $sql = "UPDATE `recipes` SET 
                `slug` = :slug,
                `title` = :title,
                `hindi_title` = :hindi_title,
                `category` = :category,
                `badge` = :badge,
                `time_text` = :time_text,
                `prep_time` = :prep_time,
                `cook_time` = :cook_time,
                `servings` = :servings,
                `difficulty` = :difficulty,
                `calories` = :calories,
                `protein` = :protein,
                `fiber` = :fiber,
                `icon` = :icon,
                `description` = :description,
                `ingredients_json` = :ingredients_json,
                `steps_json` = :steps_json,
                `chef_tip` = :chef_tip,
                `video_url` = :video_url,
                `image_url` = :image_url,
                `is_featured` = :is_featured
                WHERE `id` = :id";

            db_query($sql, [
                'id' => $id,
                'slug' => $slug,
                'title' => $title,
                'hindi_title' => $hindi_title,
                'category' => $category,
                'badge' => $badge,
                'time_text' => $time_text,
                'prep_time' => $prep_time,
                'cook_time' => $cook_time,
                'servings' => $servings,
                'difficulty' => $difficulty,
                'calories' => $calories,
                'protein' => $protein,
                'fiber' => $fiber,
                'icon' => $icon,
                'description' => $description,
                'ingredients_json' => $ingredients_json,
                'steps_json' => $steps_json,
                'chef_tip' => $chef_tip,
                'video_url' => $video_url,
                'image_url' => $image_url,
                'is_featured' => $is_featured
            ]);

            echo json_encode([
                'success' => true,
                'action' => 'updated',
                'id' => $id,
                'slug' => $slug,
                'message' => "Recipe '{$title}' updated successfully!"
            ]);
            exit;
        } else {
            // Insert New Recipe
            $slugCheck = db_fetch_one("SELECT id FROM `recipes` WHERE `slug` = :s", ['s' => $slug]);
            if ($slugCheck) {
                $slug .= '-' . time();
            }

            $sql = "INSERT INTO `recipes` (
                `slug`, `title`, `hindi_title`, `category`, `badge`, `time_text`, `prep_time`, `cook_time`, `servings`, `difficulty`, `calories`, `protein`, `fiber`, `icon`, `description`, `ingredients_json`, `steps_json`, `chef_tip`, `video_url`, `image_url`, `is_featured`
            ) VALUES (
                :slug, :title, :hindi_title, :category, :badge, :time_text, :prep_time, :cook_time, :servings, :difficulty, :calories, :protein, :fiber, :icon, :description, :ingredients_json, :steps_json, :chef_tip, :video_url, :image_url, :is_featured
            )";

            db_query($sql, [
                'slug' => $slug,
                'title' => $title,
                'hindi_title' => $hindi_title,
                'category' => $category,
                'badge' => $badge,
                'time_text' => $time_text,
                'prep_time' => $prep_time,
                'cook_time' => $cook_time,
                'servings' => $servings,
                'difficulty' => $difficulty,
                'calories' => $calories,
                'protein' => $protein,
                'fiber' => $fiber,
                'icon' => $icon,
                'description' => $description,
                'ingredients_json' => $ingredients_json,
                'steps_json' => $steps_json,
                'chef_tip' => $chef_tip,
                'video_url' => $video_url,
                'image_url' => $image_url,
                'is_featured' => $is_featured
            ]);

            $newId = db_fetch_one("SELECT LAST_INSERT_ID() as id")['id'] ?? 0;

            echo json_encode([
                'success' => true,
                'action' => 'created',
                'id' => $newId,
                'slug' => $slug,
                'message' => "Recipe '{$title}' created successfully!"
            ]);
            exit;
        }
    }

    // =========================================================================
    // 3. DELETE RECIPE (WITH PHYSICAL FILE REMOVAL)
    // =========================================================================
    if ($action === 'delete' || $action === 'delete_recipe') {
        $id = (int)($_POST['id'] ?? $inputData['id'] ?? 0);
        if ($id <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid recipe ID.']);
            exit;
        }

        $existing = db_fetch_one("SELECT * FROM `recipes` WHERE `id` = :id", ['id' => $id]);
        if (!$existing) {
            echo json_encode(['success' => false, 'message' => 'Recipe not found.']);
            exit;
        }

        // Clean up image file from disk
        if (!empty($existing['image_url'])) {
            cleanupOldImageFile($existing['image_url']);
        }

        db_query("DELETE FROM `recipes` WHERE `id` = :id", ['id' => $id]);

        echo json_encode([
            'success' => true,
            'id' => $id,
            'message' => "Recipe '{$existing['title']}' deleted permanently."
        ]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Unsupported action requested.']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
