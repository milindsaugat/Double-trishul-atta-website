<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — MEET OUR BRAND OWNERS / LEADERSHIP SECTION
 * Included in index.php and about-us.php
 */
$bo = $sec_owners ?? $about_leadership ?? (function_exists('get_home_setting') ? get_home_setting('home_sec_owners', []) : []);
if (empty($bo)) {
    $bo = [
        'eyebrow' => 'Generations of Dedication',
        'title_1' => 'MEET OUR',
        'title_2' => 'BRAND OWNERS',
        'tagline' => 'शुद्धता और ईमानदारी की विरासत को आगे बढ़ाते हमारे मार्गदर्शक',
        'desc' => 'Guided by a deep-rooted commitment to authentic milling and uncompromised food purity for over 45 years in Agra.',
        'owner1_photo' => '',
        'owner1_name' => 'Brand owner',
        'owner1_role' => 'Co-Founder & Managing Director',
        'owner1_bio' => '',
        'owner2_photo' => '',
        'owner2_name' => 'Brand owner',
        'owner2_role' => 'Co-Founder & Operations Head',
        'owner2_bio' => '',
        'owner3_photo' => '',
        'owner3_name' => 'Brand owner',
        'owner3_role' => 'Director — Quality & Expansion',
        'owner3_bio' => ''
    ];
}
?>
<!-- ========================================================================
     MEET OUR BRAND OWNERS (Leadership)
     ======================================================================== -->
<section class="section-py bg-canvas-alt" id="leadership">
  <div class="dt-container">
    <div class="text-center mb-4" data-aos="fade-up">
      <span class="dt-section-eyebrow is-gold">
        <i class="ri-user-star-line"></i> <?php echo htmlspecialchars($bo['eyebrow'] ?? 'Generations of Dedication'); ?>
      </span>
      <h2 class="dt-section-title">
        <span><?php echo htmlspecialchars($bo['title_1'] ?? 'MEET OUR'); ?></span><?php if (!empty(trim((string)($bo['title_2'] ?? '')))): ?> <span class="text-red"><?php echo htmlspecialchars($bo['title_2']); ?></span><?php endif; ?>
      </h2>
      <div class="dt-hindi-tagline fs-6 mb-2"><?php echo htmlspecialchars($bo['tagline'] ?? ''); ?></div>
      <?php if (!empty(trim((string)($bo['desc'] ?? '')))): ?>
      <p class="dt-section-desc">
        <?php echo htmlspecialchars($bo['desc']); ?>
      </p>
      <?php endif; ?>
    </div>

    <div class="row g-4 justify-content-center">
      
      <!-- Founder 1 -->
      <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="100">
        <div class="dt-owner-card">
          <div class="dt-owner-photo-box" style="overflow:hidden;">
            <?php if (!empty($bo['owner1_photo'])): ?>
              <img src="<?php echo htmlspecialchars($bo['owner1_photo']); ?>" alt="<?php echo htmlspecialchars($bo['owner1_name'] ?? 'Founder 1'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
              <i class="ti ti-user"></i>
              <div class="dt-owner-photo-label">[ BRAND OWNER PHOTO ]</div>
              <div class="dt-section-eyebrow is-gold mt-1" style="font-size: 0.65rem;">Founding Director</div>
            <?php endif; ?>
          </div>
          <h3 class="dt-owner-name"><?php echo htmlspecialchars($bo['owner1_name'] ?? 'Brand owner'); ?></h3>
          <span class="dt-owner-role-badge"><?php echo htmlspecialchars($bo['owner1_role'] ?? 'Co-Founder & Managing Director'); ?></span>
          <?php if (!empty(trim((string)($bo['owner1_bio'] ?? '')))): ?>
          <p class="dt-owner-intro">
            <?php echo htmlspecialchars($bo['owner1_bio']); ?>
          </p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Founder 2 -->
      <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="150">
        <div class="dt-owner-card">
          <div class="dt-owner-photo-box" style="overflow:hidden;">
            <?php if (!empty($bo['owner2_photo'])): ?>
              <img src="<?php echo htmlspecialchars($bo['owner2_photo']); ?>" alt="<?php echo htmlspecialchars($bo['owner2_name'] ?? 'Founder 2'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
              <i class="ti ti-user-check" style="color: var(--dt-gold-dark);"></i>
              <div class="dt-owner-photo-label">[ BRAND OWNER PHOTO ]</div>
              <div class="dt-section-eyebrow is-gold mt-1" style="font-size: 0.65rem;">Operations Head</div>
            <?php endif; ?>
          </div>
          <h3 class="dt-owner-name"><?php echo htmlspecialchars($bo['owner2_name'] ?? 'Brand owner'); ?></h3>
          <span class="dt-owner-role-badge is-gold" style="color: var(--dt-gold-dark); background: var(--dt-gold-light); border-color: var(--dt-gold-border);"><?php echo htmlspecialchars($bo['owner2_role'] ?? 'Co-Founder & Operations Head'); ?></span>
          <?php if (!empty(trim((string)($bo['owner2_bio'] ?? '')))): ?>
          <p class="dt-owner-intro">
            <?php echo htmlspecialchars($bo['owner2_bio']); ?>
          </p>
          <?php endif; ?>
        </div>
      </div>

      <!-- Founder 3 -->
      <div class="col-lg-4 col-md-6 col-12" data-aos="fade-up" data-aos-delay="200">
        <div class="dt-owner-card">
          <div class="dt-owner-photo-box" style="overflow:hidden;">
            <?php if (!empty($bo['owner3_photo'])): ?>
              <img src="<?php echo htmlspecialchars($bo['owner3_photo']); ?>" alt="<?php echo htmlspecialchars($bo['owner3_name'] ?? 'Founder 3'); ?>" style="width: 100%; height: 100%; object-fit: cover;">
            <?php else: ?>
              <i class="ti ti-award"></i>
              <div class="dt-owner-photo-label">[ BRAND OWNER PHOTO ]</div>
              <div class="dt-section-eyebrow is-gold mt-1" style="font-size: 0.65rem;">Quality &amp; Expansion</div>
            <?php endif; ?>
          </div>
          <h3 class="dt-owner-name"><?php echo htmlspecialchars($bo['owner3_name'] ?? 'Brand owner'); ?></h3>
          <span class="dt-owner-role-badge"><?php echo htmlspecialchars($bo['owner3_role'] ?? 'Director — Quality & Expansion'); ?></span>
          <?php if (!empty(trim((string)($bo['owner3_bio'] ?? '')))): ?>
          <p class="dt-owner-intro">
            <?php echo htmlspecialchars($bo['owner3_bio']); ?>
          </p>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>
