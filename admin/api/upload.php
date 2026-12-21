<?php
/**
 * 🔱 Double Trishul Foods — Image Upload & Storage Manager API
 * Handles file uploads, image replacements, and permanent removals from the uploads folder.
 */
require_once __DIR__ . '/../includes/auth.php';
require_admin_login();
header('Content-Type: application/json; charset=utf-8');

$upload_base_dir = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'cms';

// Ensure upload directory exists
if (!file_exists($upload_base_dir)) {
    mkdir($upload_base_dir, 0755, true);
}

// 1. Handle Multipart POST Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['success' => false, 'message' => 'Upload failed with error code: ' . $file['error']]);
        exit;
    }

    // Validate size (max 8MB)
    if ($file['size'] > 8 * 1024 * 1024) {
        echo json_encode(['success' => false, 'message' => 'File size exceeds maximum 8MB limit.']);
        exit;
    }

    // Validate mime
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'image/gif', 'image/svg+xml', 'image/avif'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime, $allowed_types)) {
        echo json_encode(['success' => false, 'message' => 'Invalid image format. Allowed: JPG, PNG, WEBP, SVG, GIF.']);
        exit;
    }

    // Verify raster image integrity
    if ($mime !== 'image/svg+xml' && @getimagesize($file['tmp_name']) === false) {
        echo json_encode(['success' => false, 'message' => 'Uploaded file is not a valid image.']);
        exit;
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    if (empty($ext)) {
        $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/svg+xml' => 'svg', 'image/gif' => 'gif'];
        $ext = $map[$mime] ?? 'jpg';
    }

    // Clean original name (without extension)
    $orig_basename = pathinfo($file['name'], PATHINFO_FILENAME);
    $clean_orig = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($orig_basename)));
    $clean_orig = trim($clean_orig, '-');
    if (empty($clean_orig) || strlen($clean_orig) < 2) {
        $clean_orig = 'image';
    }

    // Prefix / context identifier (e.g. 'product_atta', 'recipe_besan_ladoo', 'hero_slide')
    $prefix = '';
    if (!empty($_POST['prefix'])) {
        $prefix = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', trim($_POST['prefix'])));
        $prefix = trim($prefix, '-');
    }

    if (!empty($prefix)) {
        $name_base = $prefix . '_' . $clean_orig;
    } else {
        $name_base = 'dt_' . $clean_orig;
    }
    
    // Safety limit on length
    $name_base = substr($name_base, 0, 50);

    // Append timestamp for unique versioning & browser cache-busting
    $filename = $name_base . '_' . time() . '.' . strtolower($ext);
    $target_path = $upload_base_dir . DIRECTORY_SEPARATOR . $filename;

    if (move_uploaded_file($file['tmp_name'], $target_path)) {
        // If old image was passed and resides in uploads folder, delete it
        $old_img = $_POST['old_image'] ?? '';
        if (!empty($old_img) && strpos($old_img, 'uploads/') !== false) {
            $cleaned_rel = ltrim(str_replace(['../', '..\\'], '', $old_img), '/\\');
            $full_old_path = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . $cleaned_rel;
            if (file_exists($full_old_path) && is_file($full_old_path)) {
                @unlink($full_old_path);
            }
        }

        $relative_url = 'uploads/cms/' . $filename;
        echo json_encode([
            'success' => true,
            'url' => $relative_url,
            'file_url' => $relative_url,
            'image_url' => $relative_url,
            'filename' => $filename,
            'message' => 'Image uploaded successfully.'
        ]);
        exit;
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to move uploaded file to destination.']);
        exit;
    }
}

// 2. Handle JSON Requests (e.g. Delete Image from Uploads Folder)
$raw = file_get_contents('php://input');
$data = json_decode($raw, true);

if ($data && isset($data['action']) && $data['action'] === 'delete_image') {
    $file_path = $data['file_path'] ?? '';
    
    if (!empty($file_path) && strpos($file_path, 'uploads/') !== false) {
        $cleaned_rel = ltrim(str_replace(['../', '..\\'], '', $file_path), '/\\');
        $full_path = realpath(__DIR__ . '/../../') . DIRECTORY_SEPARATOR . $cleaned_rel;
        
        if (file_exists($full_path) && is_file($full_path)) {
            @unlink($full_path);
            echo json_encode(['success' => true, 'message' => 'File permanently removed from uploads folder.']);
            exit;
        }
    }
    
    echo json_encode(['success' => true, 'message' => 'Image reference cleared.']);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
