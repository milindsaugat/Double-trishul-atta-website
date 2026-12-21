<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ADMIN LOGOUT HANDLER
 * Destroys active admin session cleanly and redirects to login.php.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

// Mark explicit logout so auth helper requires sign-in on login.php
setcookie('dt_admin_logged_out', '1', [
    'expires'  => time() + 86400,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

header('Location: login.php?logged_out=1');
exit;
