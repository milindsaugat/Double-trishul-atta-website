<?php
/**
 * DOUBLE TRISHUL FOODS — MASTER UNIVERSAL SPLIT CTA BANNER
 * Shared Single-Source Component Included Across All Public Pages.
 * Controlled globally via `site_global_cta` in MySQL `site_settings`.
 */
if (!function_exists('get_global_cta')) {
    require_once __DIR__ . '/db.php';
}

$site_cta = get_global_cta();
$site_contact = get_site_contact();

if (($site_cta['is_enabled'] ?? '1') === '0') {
    return;
}

// Sanitize customizable colors safely
$sanitize_hex = function ($c, $fallback) {
    $c = trim((string)$c);
    return preg_match('/^#[0-9a-fA-F]{3,8}$/', $c) ? $c : $fallback;
};

$ucta_bg      = $sanitize_hex($site_cta['bg_color'] ?? '#FFFFFF', '#FFFFFF');
$ucta_heading = $sanitize_hex($site_cta['heading_color'] ?? '#382A22', '#382A22');
$ucta_btn_bg  = $sanitize_hex($site_cta['btn_color'] ?? '#C51F2B', '#C51F2B');

$ucta_phone       = !empty($site_cta['phone']) ? trim((string)$site_cta['phone']) : $site_contact['phone_primary'];
$ucta_phone_clean = preg_replace('/[^\d\+]/', '', $ucta_phone) ?: $site_contact['phone_primary_clean'];
$ucta_call_text   = !empty($site_cta['btn2_text']) ? trim((string)$site_cta['btn2_text']) : 'Call Us';
$ucta_call_href   = !empty($site_cta['btn2_url']) && strpos($site_cta['btn2_url'], 'tel:') === 0
    ? ('tel:' . ($ucta_phone_clean))
    : ($site_cta['btn2_url'] ?? ('tel:' . $ucta_phone_clean));

$ucta_img = trim((string)($site_cta['image_url'] ?? 'uploads/cms/cta-editorial-kitchen.jpg'));
$ucta_img_valid = false;
if ($ucta_img !== '') {
    if (strpos($ucta_img, 'http://') === 0 || strpos($ucta_img, 'https://') === 0) {
        $ucta_img_valid = true;
    } else {
        $ucta_img_valid = file_exists(__DIR__ . '/../' . ltrim($ucta_img, '/'));
    }
}

$ucta_show_img = (($site_cta['show_image'] ?? '1') !== '0') && $ucta_img_valid;
$ucta_layout   = trim((string)($site_cta['layout'] ?? 'image-right'));
if (!$ucta_show_img || !in_array($ucta_layout, ['image-right', 'image-left', 'centered'], true)) {
    $ucta_layout = $ucta_show_img ? 'image-right' : 'centered';
}

$allowed_positions = ['center center', 'center top', 'center bottom', 'left center', 'right center'];
$ucta_img_pos = in_array($site_cta['image_position'] ?? 'center center', $allowed_positions, true)
    ? $site_cta['image_position']
    : 'center center';

$ucta_show_trust = (($site_cta['show_trust'] ?? '1') !== '0');
$ucta_trust_list = [];
if (!empty($site_cta['trust_items']) && is_array($site_cta['trust_items'])) {
    foreach ($site_cta['trust_items'] as $ti) {
        $t_text = trim((string)($ti['text'] ?? ''));
        $t_on   = !isset($ti['enabled']) || (bool)$ti['enabled'];
        if ($t_text !== '' && $t_on) {
            $ucta_trust_list[] = $t_text;
        }
    }
}

$ucta_title_1 = trim((string)($site_cta['title_1'] ?? 'BRING HOME THE GOODNESS'));
$ucta_title_2 = trim((string)($site_cta['title_2'] ?? 'OF QUALITY.'));
?>
<!-- ========================================================================
     MASTER UNIVERSAL EDITORIAL CTA BANNER (Global Single Source of Truth)
     ======================================================================== -->
<section class="dt-ucta-section" id="order-cta" aria-labelledby="dtUniversalCtaHeading">
  <div class="dt-ucta-container">
    <div class="dt-ucta-card is-layout-<?php echo htmlspecialchars($ucta_layout); ?>"
         style="--dt-ucta-bg: <?php echo htmlspecialchars($ucta_bg); ?>; --dt-ucta-heading: <?php echo htmlspecialchars($ucta_heading); ?>; --dt-ucta-btn: <?php echo htmlspecialchars($ucta_btn_bg); ?>; --dt-ucta-img-pos: <?php echo htmlspecialchars($ucta_img_pos); ?>;">

      <!-- Content Column (55% on Desktop) -->
      <div class="dt-ucta-content">
        <?php if (!empty($site_cta['eyebrow'])): ?>
          <div class="dt-ucta-badge">
            <span class="dt-ucta-badge-dot" aria-hidden="true"></span>
            <span><?php echo htmlspecialchars($site_cta['eyebrow']); ?></span>
          </div>
        <?php endif; ?>

        <h2 class="dt-ucta-heading" id="dtUniversalCtaHeading">
          <span><?php echo htmlspecialchars($ucta_title_1); ?></span>
          <?php if ($ucta_title_2 !== ''): ?>
            <span class="dt-ucta-heading-accent"><?php echo htmlspecialchars($ucta_title_2); ?></span>
          <?php endif; ?>
        </h2>

        <?php if (!empty($site_cta['tagline'])): ?>
          <p class="dt-ucta-hindi"><?php echo htmlspecialchars($site_cta['tagline']); ?></p>
        <?php endif; ?>

        <?php if (!empty($site_cta['desc'])): ?>
          <p class="dt-ucta-desc"><?php echo htmlspecialchars($site_cta['desc']); ?></p>
        <?php endif; ?>

        <div class="dt-ucta-actions">
          <a href="<?php echo htmlspecialchars($site_cta['btn1_url'] ?? 'contact'); ?>" class="dt-ucta-btn is-primary">
            <span><?php echo htmlspecialchars($site_cta['btn1_text'] ?? 'Send an Enquiry'); ?></span>
            <i class="ri-arrow-right-line" aria-hidden="true"></i>
          </a>

          <a href="<?php echo htmlspecialchars($ucta_call_href); ?>" class="dt-ucta-btn is-secondary">
            <i class="ri-phone-line" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($ucta_call_text); ?></span>
          </a>

          <?php if (!empty($site_cta['btn3_text'])): ?>
            <a href="<?php echo htmlspecialchars($site_cta['btn3_url'] ?? 'contact?type=distributor'); ?>" class="dt-ucta-link">
              <span><?php echo htmlspecialchars($site_cta['btn3_text']); ?></span>
              <i class="ri-arrow-right-up-line" aria-hidden="true"></i>
            </a>
          <?php endif; ?>
        </div>

        <?php if ($ucta_show_trust && !empty($ucta_trust_list)): ?>
          <ul class="dt-ucta-trust" aria-label="Brand Highlights">
            <?php foreach ($ucta_trust_list as $trust_text): ?>
              <li>
                <span class="dt-ucta-trust-icon" aria-hidden="true"><i class="ri-check-line"></i></span>
                <span><?php echo htmlspecialchars($trust_text); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      </div>

      <!-- Editorial Food Photography Column (45% on Desktop) -->
      <?php if ($ucta_show_img && $ucta_layout !== 'centered'): ?>
        <div class="dt-ucta-media">
          <img src="<?php echo htmlspecialchars($ucta_img); ?>"
               alt="<?php echo htmlspecialchars($site_cta['image_alt'] ?? 'Golden wheat grains, fresh flour, and natural pulses'); ?>"
               loading="lazy"
               decoding="async">
        </div>
      <?php endif; ?>

    </div>
  </div>
</section>
