<?php
$page_title = "404 — Page Not Found | Double Trishul Foods";
$page_desc = "The page you are looking for does not exist. Return to Double Trishul Foods homepage for pure chakki fresh atta, besan, and dals.";
$page_keywords = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<main class="flex-grow-1 d-flex align-items-center justify-content-center py-5" style="margin-top: 100px;">
    <div class="dt-container text-center py-5">
      <div class="dt-product-thumb-icon mx-auto mb-3" style="width: 100px; height: 100px; font-size: 3rem;">
        <i class="ti ti-wheat-off"></i>
      </div>
      
      <div class="dt-gradient-text" style="font-family: var(--font-display); font-size: clamp(6rem, 15vw, 12rem); font-weight: 900; line-height: 0.9;">
        404
      </div>

      <span class="dt-section-eyebrow is-gold mt-3 mb-2 d-inline-block">Page Not Found</span>
      <h1 class="dt-section-title fs-2 mb-3">
        <span>LOOKS LIKE YOU TOOK A</span> <span class="text-red">WRONG TURN.</span>
      </h1>
      <p class="text-muted max-w-600 mx-auto mb-4" style="font-size: 1.05rem; line-height: 1.7;">
        The staple or page you are looking for might have been moved, renamed, or does not exist. Let's get you back to our pure chakki fresh flour and unpolished dals.
      </p>

      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="index.php" class="dt-btn dt-btn-primary dt-btn-shimmer">
          <i class="ri-home-4-line"></i>
          <span>Back to Home</span>
        </a>
        <a href="products.php" class="dt-btn dt-btn-secondary">
          <i class="ti ti-wheat"></i>
          <span>Explore Products</span>
        </a>
        <a href="contact.php" class="dt-btn dt-btn-secondary">
          <i class="ri-customer-service-2-line"></i>
          <span>Contact Support</span>
        </a>
      </div>
    </div>
  </main>

  <!-- ========================================================================
       GLOBAL MASTER FOOTER (Consistent Across All 11 Pages)
       ======================================================================== -->

<?php
include 'includes/footer.php';
?>