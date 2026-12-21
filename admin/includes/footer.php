<?php
/**
 * Double Trishul Admin Dashboard — Footer Include
 */
if (!isset($site_contact) && function_exists('get_site_contact')) {
    $site_contact = get_site_contact();
}
?>
      <!-- Global Admin Page Footer -->
      <footer class="dt-admin-footer">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
          <div class="text-muted small">
            © 2024–2026 <strong>Double Trishul Foods (Agra)</strong>. Admin Operations Suite.
          </div>
          <div class="text-muted small">
            Plant Support: <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean'] ?? '+919319143401'); ?>" class="text-dark fw-bold text-decoration-none"><?php echo htmlspecialchars($site_contact['phone_primary'] ?? '+91 93191 43401'); ?></a> · Agra, Uttar Pradesh
          </div>
        </div>
      </footer>

    </div><!-- /.dt-admin-main -->
  </div><!-- /.dt-admin-wrapper -->

  <!-- Vendor Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <!-- Admin JS with Cache Busting -->
  <script src="assets/js/admin.js?v=<?php echo filemtime(__DIR__ . '/../assets/js/admin.js'); ?>"></script>
</body>
</html>
