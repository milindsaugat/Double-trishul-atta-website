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
        $_GET['product'] = $product_match['slug'];
        $_GET['slug'] = $product_match['slug'];
        require __DIR__ . '/product-detail.php';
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
