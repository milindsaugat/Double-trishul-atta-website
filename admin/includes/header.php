<?php
/**
 * Double Trishul Admin Dashboard — Header Include
 */
require_once __DIR__ . '/auth.php';
require_admin_login();

if (!isset($admin_title)) {
    $admin_title = "Double Trishul Foods — Admin Operations Dashboard";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($admin_title); ?></title>
  
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="../assets/img/logo/favicon.png?v=<?php echo time(); ?>">
  <link rel="shortcut icon" type="image/png" href="../assets/img/logo/favicon.png?v=<?php echo time(); ?>">
  <link rel="apple-touch-icon" href="../assets/img/logo/favicon.png?v=<?php echo time(); ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400..700&family=Inter:wght@400;500;600;700&family=Tiro+Devanagari+Hindi&display=swap" rel="stylesheet">

  <!-- Icons -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

  <!-- Bootstrap 5 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Admin Custom CSS (with Cache Busting) -->
  <link rel="stylesheet" href="assets/css/admin.css?v=<?php echo filemtime(__DIR__ . '/../assets/css/admin.css'); ?>">
</head>
<body class="dt-admin-body">
  <div class="dt-admin-wrapper">
