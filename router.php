<?php
/**
 * Double Trishul Foods — Clean Slug Router
 * Resolves clean root URLs (/chakki-atta, /classic-kesari-rawa-halwa, etc.)
 * rewritten by .htaccess into product-detail.php, recipe-detail.php, or 404.php.
 */
require_once __DIR__ . '/includes/db.php';

$slug = trim((string)($_GET['slug'] ?? ''));

if ($slug !== '' && function_exists('db_fetch_one')) {
    // 1. Check Products table (exact, case-insensitive, hyphen-insensitive)
    $product_match = db_fetch_one(
        "SELECT `slug` FROM `products`
         WHERE `slug` = :s1
            OR LOWER(`slug`) = LOWER(:s2)
            OR REPLACE(LOWER(`slug`), '-', '') = REPLACE(LOWER(:s3), '-', '')
         LIMIT 1",
        ['s1' => $slug, 's2' => $slug, 's3' => $slug]
    );

    if ($product_match) {
        // Product detail pages are unlinked — route cleanly to the Products catalog
        $p_row = db_fetch_one("SELECT `is_premium` FROM `products` WHERE `slug` = :s LIMIT 1", ['s' => $product_match['slug']]);
        $target = (!empty($p_row['is_premium']) && (int)$p_row['is_premium'] === 1) ? 'products?range=premium#catalog' : 'products?range=normal#catalog';
        header('Location: ' . $target, true, 302);
        exit;
    }

    // 2. Check Recipes table (exact, case-insensitive, hyphen-insensitive)
    $recipe_match = db_fetch_one(
        "SELECT `slug` FROM `recipes`
         WHERE `slug` = :s1
            OR LOWER(`slug`) = LOWER(:s2)
            OR REPLACE(LOWER(`slug`), '-', '') = REPLACE(LOWER(:s3), '-', '')
         LIMIT 1",
        ['s1' => $slug, 's2' => $slug, 's3' => $slug]
    );

    if ($recipe_match) {
        $_GET['recipe'] = $recipe_match['slug'];
        $_GET['slug'] = $recipe_match['slug'];
        require __DIR__ . '/recipe-detail.php';
        exit;
    }
}

http_response_code(404);
require __DIR__ . '/404.php';
exit;
