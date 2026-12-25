<?php
/**
 * Double Trishul Foods — Public Products Mega Menu API
 * Reuses existing products table (`is_premium`, `status`, `image_url`, `slug`, `title`).
 */
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

if (!is_db_connected()) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Unable to connect to product catalog.',
        'normal'  => [],
        'premium' => []
    ]);
    exit;
}

$rows = db_fetch_all(
    "SELECT `id`, `slug`, `title`, `is_premium`, `image_url`, `status`
     FROM `products`
     WHERE `status` IS NULL
        OR `status` NOT IN ('out_of_stock', 'inactive', 'draft', 'unpublished')
     ORDER BY `is_premium` ASC, `sort_order` ASC, `id` ASC"
);

$normal = [];
$premium = [];

foreach ($rows as $row) {
    $item = [
        'id'        => (int)$row['id'],
        'title'     => (string)$row['title'],
        'url'       => !empty($row['slug']) ? (string)$row['slug'] : ('product-detail.php?id=' . (int)$row['id']),
        'image_url' => trim((string)($row['image_url'] ?? '')),
    ];
    if ((int)($row['is_premium'] ?? 0) === 1) {
        $premium[] = $item;
    } else {
        $normal[] = $item;
    }
}

echo json_encode([
    'success' => true,
    'normal'  => $normal,
    'premium' => $premium
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
