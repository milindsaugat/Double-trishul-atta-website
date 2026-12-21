<?php
/**
 * Double Trishul Admin API — Admin Profile & Password Update Controller
 */
require_once __DIR__ . '/../includes/auth.php';
require_admin_login();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../includes/db.php';

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true) ?? $_POST ?? [];

$adminId = (int)($_SESSION['admin_id'] ?? 1);
$username = trim((string)($data['username'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$fullName = trim((string)($data['full_name'] ?? ''));
$curPass = (string)($data['current_password'] ?? '');
$newPass = (string)($data['new_password'] ?? '');
$confPass = (string)($data['confirm_password'] ?? '');

if ($username === '' || $email === '') {
    echo json_encode(['success' => false, 'message' => 'Username and email are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a valid email address.']);
    exit;
}

try {
    $user = db_fetch_one("SELECT * FROM `admin_users` WHERE `id` = :id LIMIT 1", ['id' => $adminId]);
    if (!$user) {
        echo json_encode(['success' => false, 'message' => 'Admin user account not found.']);
        exit;
    }

    // Check username/email collision with other accounts
    $dup = db_fetch_one(
        "SELECT id FROM `admin_users` WHERE (`username` = :u OR `email` = :e) AND `id` != :id LIMIT 1",
        ['u' => $username, 'e' => $email, 'id' => $adminId]
    );
    if ($dup) {
        echo json_encode(['success' => false, 'message' => 'Username or email is already used by another account.']);
        exit;
    }

    $params = [
        'username'  => $username,
        'email'     => $email,
        'full_name' => $fullName !== '' ? $fullName : $user['full_name'],
        'id'        => $adminId,
    ];
    $sql = "UPDATE `admin_users` SET `username` = :username, `email` = :email, `full_name` = :full_name";

    if ($newPass !== '' || $confPass !== '' || $curPass !== '') {
        if ($curPass === '' || !password_verify($curPass, $user['password_hash'])) {
            echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
            exit;
        }
        if (strlen($newPass) < 5) {
            echo json_encode(['success' => false, 'message' => 'New password must be at least 5 characters.']);
            exit;
        }
        if ($newPass !== $confPass) {
            echo json_encode(['success' => false, 'message' => 'New password and confirmation do not match.']);
            exit;
        }
        $sql .= ", `password_hash` = :hash";
        $params['hash'] = password_hash($newPass, PASSWORD_DEFAULT);
    }

    $sql .= " WHERE `id` = :id";
    db_query($sql, $params);

    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_full_name'] = $params['full_name'];

    echo json_encode([
        'success' => true,
        'message' => isset($params['hash'])
            ? 'Admin profile & password updated in MySQL!'
            : 'Admin profile details updated in MySQL!',
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
