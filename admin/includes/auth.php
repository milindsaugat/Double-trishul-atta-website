<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ADMIN AUTHENTICATION HELPER
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_admin_logged_in() {
    return !empty($_SESSION['admin_logged_in']) && !empty($_SESSION['admin_id']);
}

function require_admin_login() {
    if (!is_admin_logged_in() || !empty($_COOKIE['dt_admin_logged_out'])) {
        $isApi = (strpos($_SERVER['SCRIPT_NAME'] ?? '', '/api/') !== false);
        if ($isApi) {
            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['success' => false, 'message' => 'Authentication required. Please sign in at login.php.']);
            exit;
        }
        header('Location: login.php');
        exit;
    }
}
