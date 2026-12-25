<?php
/**
 * Double Trishul Admin — Master Clean Sidebar Navigation
 * Strict Modular Structure: Dashboard, Home CMS, Products, Recipes, Inquiries, Settings
 */
$admin_current = basename($_SERVER['PHP_SELF']);
?>
    <aside class="dt-admin-sidebar" id="adminSidebar">
      
      <!-- Brand Header -->
      <div class="dt-sidebar-brand">
        <a href="index.php" class="d-flex align-items-center gap-2 text-decoration-none">
          <img src="../assets/img/logo/logo.png" alt="Double Trishul" class="dt-sidebar-logo">
          <div>
            <div class="dt-sidebar-brand-name">डबल त्रिशूल</div>
            <div class="dt-sidebar-brand-sub">Admin Operations Suite</div>
          </div>
        </a>
      </div>

      <!-- Live Plant Status -->
      <div style="padding: 0 1rem;">
        <div class="dt-plant-status-pill">
          <span class="dt-status-dot pulse"></span>
          <span>Agra Plant 1A & 1B Active</span>
        </div>
      </div>

      <!-- Navigation -->
      <nav class="dt-sidebar-nav">
        <div class="dt-nav-section-title">Core Operations</div>
        <ul class="dt-sidebar-menu">
          <li>
            <a href="index.php" class="dt-sidebar-link <?php echo ($admin_current == 'index.php') ? 'active' : ''; ?>" data-tab="tab-overview">
              <i class="ri-dashboard-3-line"></i>
              <span class="dt-nav-label">Dashboard &amp; KPIs</span>
            </a>
          </li>
          <li>
            <a href="home2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'home2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-layout-masonry-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">Home Page CMS</span>
            </a>
          </li>
          <li>
            <a href="about2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'about2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-history-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">About Us CMS</span>
            </a>
          </li>
          <li>
            <a href="quality2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'quality2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-shield-check-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">Food Quality CMS</span>
            </a>
          </li>
          <li>
            <a href="contact-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'contact-cms.php') ? 'active' : ''; ?>">
              <i class="ri-phone-line" style="color: var(--dt-gold);"></i>
              <span class="dt-nav-label">Contact Info &amp; Maps</span>
            </a>
          </li>
          <li>
            <a href="contact2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'contact2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-customer-service-2-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">Contact Page CMS</span>
            </a>
          </li>
          <li>
            <a href="gallery-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'gallery-cms.php') ? 'active' : ''; ?>">
              <i class="ri-gallery-line" style="color: var(--dt-gold);"></i>
              <span class="dt-nav-label">Gallery Photos</span>
            </a>
          </li>
          <li>
            <a href="gallery2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'gallery2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-image-2-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">Gallery Page CMS</span>
            </a>
          </li>
        </ul>

        <div class="dt-nav-section-title" style="margin-top: 0.85rem;">Inventory &amp; Catalog</div>
        <ul class="dt-sidebar-menu">
          <li>
            <a href="products-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'products-cms.php') ? 'active' : ''; ?>">
              <i class="ti ti-wheat" style="color: var(--dt-gold);"></i>
              <span class="dt-nav-label">Products Catalog</span>
            </a>
          </li>
          <li>
            <a href="products2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'products2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-shopping-bag-3-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">Products Page CMS</span>
            </a>
          </li>
          <li>
            <a href="product-detail-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'product-detail-cms.php') ? 'active' : ''; ?>">
              <i class="ri-edit-box-line" style="color: var(--dt-gold);"></i>
              <span class="dt-nav-label">Product Studio</span>
            </a>
          </li>
          <li>
            <a href="recipes-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'recipes-cms.php') ? 'active' : ''; ?>">
              <i class="ri-restaurant-fill" style="color: var(--dt-gold);"></i>
              <span class="dt-nav-label">Recipes Catalog</span>
            </a>
          </li>
          <li>
            <a href="recipes2-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'recipes2-cms.php') ? 'active' : ''; ?>">
              <i class="ri-restaurant-2-line" style="color: var(--dt-red);"></i>
              <span class="dt-nav-label">Recipes Page CMS</span>
            </a>
          </li>
          <li>
            <a href="recipe-detail-cms.php" class="dt-sidebar-link <?php echo ($admin_current == 'recipe-detail-cms.php') ? 'active' : ''; ?>">
              <i class="ri-book-read-line" style="color: var(--dt-gold);"></i>
              <span class="dt-nav-label">Recipe Studio</span>
            </a>
          </li>
        </ul>

        <div class="dt-nav-section-title" style="margin-top: 0.85rem;">CRM &amp; System</div>
        <ul class="dt-sidebar-menu">
          <li>
            <a href="index.php?tab=inquiries" class="dt-sidebar-link" data-tab="tab-inquiries">
              <i class="ri-mail-unread-line"></i>
              <span class="dt-nav-label">Customer Leads CRM</span>
            </a>
          </li>
          <li>
            <a href="index.php?tab=settings" class="dt-sidebar-link" data-tab="tab-settings">
              <i class="ri-settings-4-line"></i>
              <span class="dt-nav-label">Site &amp; Account Info</span>
            </a>
          </li>
          <li>
            <a href="../db-migrator.php" target="_blank" class="dt-sidebar-link" style="color: #4ADE80;">
              <i class="ri-database-2-line" style="color: #4ADE80;"></i>
              <span class="dt-nav-label">DB Sync / Migrator</span>
            </a>
          </li>
          <li>
            <a href="../" target="_blank" class="dt-sidebar-link" style="color: #E5C16C;">
              <i class="ri-external-link-line" style="color: #E5C16C;"></i>
              <span class="dt-nav-label">View Live Website</span>
            </a>
          </li>
        </ul>
      </nav>

      <!-- Sidebar Footer (Pinned User Profile & Logout Action) -->
      <div class="dt-sidebar-footer">
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="dt-admin-avatar">
            <i class="ri-user-star-fill"></i>
          </div>
          <div class="flex-grow-1 overflow-hidden">
            <div class="dt-admin-name text-truncate"><?php echo htmlspecialchars($_SESSION['admin_full_name'] ?? 'Administrator'); ?></div>
            <div class="dt-admin-role text-truncate"><?php echo htmlspecialchars(!empty($_SESSION['admin_role']) ? ucfirst($_SESSION['admin_role']) : 'Agra Head Office'); ?></div>
          </div>
        </div>
        <a href="logout.php" class="dt-sidebar-logout-btn-full" title="Securely Sign Out">
          <i class="ri-logout-box-r-line"></i>
          <span>Sign Out / Logout</span>
        </a>
      </div>

    </aside>
