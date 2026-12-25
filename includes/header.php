<?php
/**
 * Double Trishul Foods — Header Include
 */
require_once __DIR__ . '/db.php';
$site_contact = get_site_contact();

if (!isset($page_title)) {
    $page_title = "Double Trishul Foods (डबल त्रिशूल) — Pure Chakki Atta, Besan & Dals | Agra";
}
if (!isset($page_desc)) {
    $page_desc = "Double Trishul is a premier heritage staple brand in Agra. 100% stone-ground fresh chakki atta, unpolished dals, and sortex-cleaned chana besan trusted by 50,000+ families.";
}
if (!isset($page_keywords)) {
    $page_keywords = "Double Trishul, Chakki Atta, Besan, Dal, Agra Food Brand, Pure Wheat Flour, Chana Besan";
}
if (!isset($extra_css)) {
    $extra_css = "";
}

// Fetch Universal Hero Overlay for all pages
$hero_overlay_db = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'home_hero_overlay'");
$hero_overlay_uni = (!empty($hero_overlay_db['setting_value'])) ? json_decode($hero_overlay_db['setting_value'], true) : [];

$op_start = floatval($hero_overlay_uni['opacity'] ?? 0.66);
$stop_mid  = intval($hero_overlay_uni['width'] ?? 37);
$blur_px   = intval($hero_overlay_uni['blur'] ?? 2);
$offset_left_px = max(-150, min(150, intval($hero_overlay_uni['offset_left'] ?? -74)));

// Dynamic Slanted Fade Logic
$stop_solid = max(0, $stop_mid - 15); // Keep solid up to 15% before mid
$stop_transparent = min(100, $stop_mid + 20); // Fully transparent 20% after mid
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($page_desc); ?>">
  <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
  
  <!-- Open Graph / Meta -->
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
  <meta property="og:description" content="<?php echo htmlspecialchars($page_desc); ?>">
  <meta property="og:image" content="assets/img/logo/logo.png">
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png?v=<?php echo time(); ?>">
  <link rel="shortcut icon" type="image/png" href="assets/img/logo/favicon.png?v=<?php echo time(); ?>">
  <link rel="apple-touch-icon" href="assets/img/logo/favicon.png?v=<?php echo time(); ?>">

  <!-- Google Fonts: Marcellus + Plus Jakarta Sans + Space Grotesk + Tiro Devanagari Hindi -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400;1,600&family=Space+Grotesk:wght@500;600;700&family=Tiro+Devanagari+Hindi:ital@0;1&display=swap" rel="stylesheet">

  <!-- Icon Libraries -->
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">

  <!-- Vendor CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Custom Design System CSS (v1 separated into dt v1/assets/css/) -->
  <link rel="stylesheet" href="dt%20v1/assets/css/variables.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="dt%20v1/assets/css/base.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="dt%20v1/assets/css/components.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="dt%20v1/assets/css/layout.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="dt%20v1/assets/css/animations.css?v=<?php echo time(); ?>">
  <link rel="stylesheet" href="dt%20v1/assets/css/responsive.css?v=<?php echo time(); ?>">
  <?php echo $extra_css; ?>

  <style>
    /* Universal Hero Overlay — Dark Cinematic Gradient (Vibrant Banner + Sharp Readable Text) */
    .hero-overlay {
      background: linear-gradient(105deg, 
        rgba(16, 12, 8, <?php echo min(0.92, $op_start); ?>) 0%, 
        rgba(16, 12, 8, <?php echo min(0.82, $op_start * 0.90); ?>) <?php echo $stop_solid; ?>%, 
        rgba(16, 12, 8, <?php echo min(0.45, $op_start * 0.45); ?>) <?php echo $stop_mid; ?>%, 
        rgba(16, 12, 8, 0.05) <?php echo $stop_transparent; ?>%,
        rgba(16, 12, 8, 0) 100%
      ) !important;
    }
    
    @media (min-width: 992px) {
      <?php if ($offset_left_px !== 0): ?>
      .hero-content {
        transform: translateX(<?php echo $offset_left_px; ?>px) !important;
      }
      <?php endif; ?>
    }

    @media (max-width: 991px) {
      .hero-overlay {
        background: linear-gradient(
          180deg,
          rgba(16, 12, 8, 0.76) 0%,
          rgba(16, 12, 8, 0.68) 40%,
          rgba(16, 12, 8, 0.42) 75%,
          rgba(16, 12, 8, 0.18) 100%
        ) !important;
      }
      .hero-content {
        transform: none !important;
      }
    }
  </style>
</head>
<body class="has-grain-overlay">
