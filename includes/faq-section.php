<?php
/**
 * DOUBLE TRISHUL FOODS — UNIVERSAL SHARED EDITORIAL FAQ COMPONENT
 * Shared Double Trishul styling across the website; page-specific FAQs passed via $faq_config.
 */
$faq_cfg = isset($faq_config) && is_array($faq_config) ? $faq_config : [];
$faq_items = $faq_cfg['items'] ?? [];
if (empty($faq_items)) {
    return;
}

$faq_sec_id   = trim((string)($faq_cfg['section_id'] ?? 'faq'));
$faq_bg       = trim((string)($faq_cfg['bg'] ?? 'canvas'));
$faq_eyebrow  = trim((string)($faq_cfg['eyebrow'] ?? 'GOT QUESTIONS?')) ?: 'GOT QUESTIONS?';
$faq_title_1  = trim((string)($faq_cfg['title_1'] ?? 'FREQUENTLY ASKED'));
$faq_title_2  = trim((string)($faq_cfg['title_2'] ?? 'QUESTIONS'));
$faq_hindi    = trim((string)($faq_cfg['hindi'] ?? 'आपके सवाल, हमारे जवाब'));
$faq_desc     = trim((string)($faq_cfg['desc'] ?? 'Find straightforward answers about our food essentials, packaging, storage, and retail or bulk ordering.'));
$faq_contact  = trim((string)($faq_cfg['contact_url'] ?? 'contact')) ?: 'contact';

$valid_count = 0;
foreach ($faq_items as $item) {
    if (trim((string)($item['q'] ?? '')) === '' || trim((string)($item['a'] ?? '')) === '') {
        continue;
    }
    $valid_count++;
}
$faq_uid = preg_replace('/[^a-zA-Z0-9_-]/', '', $faq_sec_id) ?: 'faq';
?>
<!-- ========================================================================
     MASTER UNIVERSAL EDITORIAL FAQ SECTION (Page-Specific Dynamic Data)
     ======================================================================== -->
<section class="dt-ufaq-section is-bg-<?php echo htmlspecialchars($faq_bg); ?>"
         id="<?php echo htmlspecialchars($faq_sec_id); ?>"
         aria-labelledby="<?php echo htmlspecialchars($faq_uid); ?>Heading">
  <div class="dt-ufaq-container">
    <div class="dt-ufaq-layout">

      <!-- LEFT COLUMN (33% on Desktop): Warm Editorial Intro Anchor -->
      <aside class="dt-ufaq-intro">
        <div class="dt-ufaq-intro-panel">
          <span class="dt-ufaq-badge">
            <span class="dt-ufaq-badge-dot" aria-hidden="true"></span>
            <span><?php echo htmlspecialchars($faq_eyebrow); ?></span>
          </span>

          <h2 class="dt-ufaq-heading" id="<?php echo htmlspecialchars($faq_uid); ?>Heading">
            <span><?php echo htmlspecialchars($faq_title_1); ?></span>
            <?php if ($faq_title_2 !== ''): ?>
              <span class="dt-ufaq-heading-accent"><?php echo htmlspecialchars($faq_title_2); ?></span>
            <?php endif; ?>
          </h2>

          <?php if ($faq_hindi !== ''): ?>
            <p class="dt-ufaq-hindi"><?php echo htmlspecialchars($faq_hindi); ?></p>
          <?php endif; ?>

          <?php if ($faq_desc !== ''): ?>
            <p class="dt-ufaq-desc"><?php echo htmlspecialchars($faq_desc); ?></p>
          <?php endif; ?>

          <div class="dt-ufaq-support-card">
            <div class="dt-ufaq-support-left">
              <div class="dt-ufaq-support-icon" aria-hidden="true">
                <i class="ri-question-answer-line"></i>
              </div>
              <div class="dt-ufaq-support-text">
                <span class="dt-ufaq-support-label">Still have questions?</span>
                <span class="dt-ufaq-support-sub">Reach our Agra team</span>
              </div>
            </div>
            <a href="<?php echo htmlspecialchars($faq_contact); ?>" class="dt-ufaq-support-btn">
              <span>Contact Us</span>
              <i class="ri-arrow-right-line" aria-hidden="true"></i>
            </a>
          </div>
        </div>
      </aside>

      <!-- RIGHT COLUMN (67% on Desktop): Clean Two-Column Accordion -->
      <div class="dt-ufaq-content" data-ufaq-root="<?php echo htmlspecialchars($faq_uid); ?>">
        <div class="dt-ufaq-grid <?php echo ($valid_count % 2 !== 0) ? 'has-odd-last' : ''; ?>">
          <?php
          $q_num = 1;
          foreach ($faq_items as $faq):
            $q_text = trim((string)($faq['q'] ?? ''));
            $a_text = trim((string)($faq['a'] ?? ''));
            if ($q_text === '' || $a_text === '') continue;
            $num_str = str_pad((string)$q_num, 2, '0', STR_PAD_LEFT);
            $is_first = ($q_num === 1);
            $q_num++;
          ?>
            <details class="dt-ufaq-card" <?php echo $is_first ? 'open' : ''; ?>>
              <summary class="dt-ufaq-summary">
                <span class="dt-ufaq-num" aria-hidden="true"><?php echo $num_str; ?></span>
                <span class="dt-ufaq-q-text"><?php echo htmlspecialchars($q_text); ?></span>
                <span class="dt-ufaq-plus" aria-hidden="true"></span>
              </summary>
              <div class="dt-ufaq-answer">
                <p><?php echo htmlspecialchars($a_text); ?></p>
              </div>
            </details>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </div>
</section>
<?php unset($faq_config); ?>
