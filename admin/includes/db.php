<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ADMIN DATABASE BRIDGE
 */
require_once __DIR__ . '/../../includes/db.php';

if (!function_exists('admin_img_src')) {
    function admin_img_src($url) {
        if (empty($url)) return '';
        if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0 || strpos($url, '../') === 0 || strpos($url, 'data:') === 0) {
            return $url;
        }
        return '../' . ltrim($url, '/');
    }
}

