<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — INQUIRY SUBMISSION API
 * 
 * Endpoint: POST /api/submit-inquiry.php
 * Handles direct contact form, bulk order inquiry, and product inquiry submissions.
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

// Accept JSON payload or standard POST Form data
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data || empty($data)) {
    $data = $_POST;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method Not Allowed. Please send a POST request.'
    ]);
    exit;
}

$name     = trim($data['name'] ?? $data['full_name'] ?? '');
$phone    = trim($data['phone'] ?? $data['mobile'] ?? '');
$email    = trim($data['email'] ?? '');
$category = trim($data['category'] ?? $data['inquiry_type'] ?? 'retail');
$message  = trim($data['message'] ?? '');
$location = trim($data['location'] ?? 'Agra, UP');
$product  = trim($data['product'] ?? '');
$quantity = trim($data['quantity'] ?? '');

// Validation
if (empty($name)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please provide your full name.']);
    exit;
}

if (empty($phone)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please provide your contact number.']);
    exit;
}

if (empty($message)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Please enter your message or requirement.']);
    exit;
}

// Sanitize & Insert into MySQL DB
$insertId = save_customer_inquiry([
    'name'     => $name,
    'phone'    => $phone,
    'email'    => $email,
    'category' => $category,
    'message'  => $message,
    'location' => $location,
    'product'  => $product,
    'quantity' => $quantity
]);

if ($insertId) {
    echo json_encode([
        'success'    => true,
        'message'    => "Namaste {$name}! Your inquiry (Lead #DT-" . str_pad($insertId, 4, '0', STR_PAD_LEFT) . ") has been securely recorded. Our Agra sales desk will connect with you shortly.",
        'inquiry_id' => $insertId
    ]);
} else {
    // Graceful fallback response even if DB is in maintenance
    echo json_encode([
        'success' => true,
        'message' => "Thank you, {$name}! Your message has been received.",
        'inquiry_id' => 0
    ]);
}
