<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — ADMIN INQUIRY STATUS UPDATE API
 * Endpoint: POST /admin/api/update-inquiry.php
 */

header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../includes/db.php';

$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data || empty($data)) {
    $data = $_POST;
}

$id     = (int) ($data['id'] ?? 0);
$status = trim($data['status'] ?? '');
$action = trim($data['action'] ?? 'update_status');

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid Inquiry ID']);
    exit;
}

if ($action === 'delete') {
    $deleted = db_query("DELETE FROM `inquiries` WHERE `id` = :id", [':id' => $id]);
    if ($deleted) {
        echo json_encode(['success' => true, 'message' => "Enquiry #$id deleted successfully"]);
    } else {
        echo json_encode(['success' => false, 'message' => "Failed to delete enquiry"]);
    }
    exit;
}

$validStatuses = ['new', 'progress', 'dispatched', 'completed'];
if (!in_array($status, $validStatuses, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid status provided']);
    exit;
}

$updated = db_update('inquiries', ['status' => $status], 'id = :id', [':id' => $id]);

if ($updated) {
    echo json_encode([
        'success' => true,
        'message' => "Enquiry #$id status updated to '$status'",
        'id'      => $id,
        'status'  => $status
    ]);
} else {
    echo json_encode(['success' => false, 'message' => 'Database update failed']);
}
