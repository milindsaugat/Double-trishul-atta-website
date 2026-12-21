<?php
/**
 * DOUBLE TRISHUL ADMIN — SHARED GLOBAL CTA BANNER STUDIO
 * Single reusable Admin panel editor included across Home, Products, About, Contact, and Recipes CMS.
 * Edits and publishes `site_global_cta` (and automatically syncs legacy mirror keys via api/manage-content.php).
 */
if (!function_exists('get_global_cta')) {
    require_once __DIR__ . '/../../includes/db.php';
}

$gcta = get_global_cta();
$gcta_img_raw = trim((string)($gcta['image_url'] ?? 'uploads/cms/cta-editorial-kitchen.jpg'));
$gcta_img_src = function_exists('admin_img_src')
    ? admin_img_src($gcta_img_raw)
    : ((strpos($gcta_img_raw, 'http') === 0 || strpos($gcta_img_raw, '../') === 0) ? $gcta_img_raw : ('../' . ltrim($gcta_img_raw, '/')));

$gcta_trust_items = (!empty($gcta['trust_items']) && is_array($gcta['trust_items']))
    ? $gcta['trust_items']
    : [
        ['text' => '45+ Years of Trust', 'enabled' => true],
        ['text' => 'Quality Food Essentials', 'enabled' => true],
        ['text' => 'Agra, India', 'enabled' => true],
    ];
?>
<div class="dt-cms-section-box" id="universalGlobalCtaEditor">
  <div class="dt-cms-section-header">
    <div>
      <span class="dt-badge is-new"><i class="ri-global-line"></i> Global Shared Component</span>
      <h3 class="dt-admin-card-title mt-2">Universal Editorial CTA Banner (Synced Across All Pages)</h3>
      <p class="text-muted small mb-0">Editing and publishing here updates the CTA banner simultaneously across Home, Products, Product Detail, About, Recipes, Gallery, and Contact.</p>
    </div>
    <div class="d-flex align-items-center gap-3 flex-wrap">
      <div class="form-check form-switch mb-0 px-3 py-2 bg-white rounded-pill border" style="border: 1.5px dashed var(--dt-gold-border) !important;">
        <input class="form-check-input ms-0 me-2" type="checkbox" role="switch" id="gctaEnabled" <?php echo (($gcta['is_enabled'] ?? '1') !== '0') ? 'checked' : ''; ?>>
        <label class="form-check-label fw-bold small text-dark" for="gctaEnabled">Enable CTA Globally</label>
      </div>
      <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveUniversalGlobalCta()">
        <i class="ri-save-3-line"></i> Save &amp; Publish Globally
      </button>
    </div>
  </div>

  <!-- LIVE INTERACTIVE PREVIEW BEFORE PUBLISHING -->
  <div class="dt-direct-card p-3 mb-4" style="background: #F7F2E8;">
    <div class="d-flex justify-content-between align-items-center mb-2 px-1">
      <span class="badge bg-dark"><i class="ri-eye-line me-1"></i> Live Preview (Updates Instantly as You Edit)</span>
      <span class="small text-muted" id="gctaPreviewStatus">Visible on all pages</span>
    </div>
    <div id="gctaLivePreviewBox"
         style="position:relative; background: <?php echo htmlspecialchars($gcta['bg_color'] ?? '#FFFFFF'); ?>; border-radius: 18px; border: 1.5px dashed rgba(198,154,50,0.45); overflow: hidden; display: grid; grid-template-columns: 53fr 47fr; min-height: 250px; box-shadow: 0 14px 34px rgba(56,42,34,0.08);">
      <div id="gctaPreviewContent" style="padding: 1.65rem 1.85rem; display: flex; flex-direction: column; justify-content: center; background: linear-gradient(155deg, #FFFFFF 0%, #FFFBF2 100%);">
        <div id="gctaPrevBadge" style="display:inline-flex; align-items:center; gap:6px; align-self:flex-start; background:#FAF4E6; color:#826217; border:1px solid rgba(198,154,50,0.48); border-radius:999px; padding:3px 10px; font-size:11px; font-weight:700; letter-spacing:0.06em; margin-bottom:10px;"><?php echo htmlspecialchars($gcta['eyebrow'] ?? 'TRUSTED FOR 45+ YEARS'); ?></div>
        <h4 id="gctaPrevHeading" style="font-family:var(--font-display); font-size:1.3rem; font-weight:700; color:<?php echo htmlspecialchars($gcta['heading_color'] ?? '#382A22'); ?>; margin:0 0 6px; line-height:1.18;">
          <span id="gctaPrevT1" style="display:block;"><?php echo htmlspecialchars($gcta['title_1'] ?? 'BRING HOME THE GOODNESS'); ?></span>
          <span id="gctaPrevT2" style="display:block; color:#C51F2B;"><?php echo htmlspecialchars($gcta['title_2'] ?? 'OF QUALITY.'); ?></span>
        </h4>
        <div id="gctaPrevHindi" style="font-family:var(--font-hindi); font-size:0.9rem; font-weight:600; color:#C51F2B; margin-bottom:6px;"><?php echo htmlspecialchars($gcta['tagline'] ?? ''); ?></div>
        <p id="gctaPrevDesc" style="font-size:0.82rem; color:#5C4D43; margin:0 0 14px; line-height:1.5;"><?php echo htmlspecialchars($gcta['desc'] ?? ''); ?></p>
        <div style="display:flex; flex-wrap:wrap; gap:8px; align-items:center; margin-bottom:12px;">
          <span id="gctaPrevBtn1" style="background:<?php echo htmlspecialchars($gcta['btn_color'] ?? '#C51F2B'); ?>; color:#FFF; padding:7px 14px; border-radius:999px; font-size:0.78rem; font-weight:700;"><?php echo htmlspecialchars($gcta['btn1_text'] ?? 'Send an Enquiry'); ?></span>
          <span id="gctaPrevBtn2" style="background:#FFF; color:#382A22; border:1px solid rgba(198,154,50,0.55); padding:7px 14px; border-radius:999px; font-size:0.78rem; font-weight:700;"><i class="ri-phone-line"></i> <span id="gctaPrevBtn2Txt"><?php echo htmlspecialchars($gcta['btn2_text'] ?? 'Call Us'); ?></span></span>
          <span id="gctaPrevBtn3" style="background:#FAF4E6; color:#5C4314; border:1px solid rgba(198,154,50,0.4); padding:6px 12px; border-radius:999px; font-size:0.76rem; font-weight:700;"><?php echo htmlspecialchars($gcta['btn3_text'] ?? 'Distributor Enquiry'); ?></span>
        </div>
        <div id="gctaPrevTrust" style="display:flex; flex-wrap:wrap; gap:12px; font-size:0.74rem; font-weight:600; color:#46382E; border-top:1.5px dashed rgba(198,154,50,0.42); padding-top:9px;"></div>
      </div>
      <div id="gctaPreviewMedia" style="position:relative; min-height:230px; background:#FAF4E6; overflow:hidden;">
        <div style="position:absolute; inset-block:0; inset-inline-start:0; width:46px; background:linear-gradient(90deg, #FFFBF2 0%, rgba(255,251,242,0) 100%); z-index:2; pointer-events:none;"></div>
        <img id="gctaPrevImg" src="<?php echo htmlspecialchars($gcta_img_src); ?>" alt="CTA Preview" style="width:100%; height:100%; object-fit:cover; object-position:<?php echo htmlspecialchars($gcta['image_position'] ?? 'center bottom'); ?>; display:block;">
      </div>
    </div>
  </div>

  <div class="row g-4">
    <!-- 1. CONTENT SETTINGS -->
    <div class="col-lg-7">
      <div class="dt-direct-card p-4 h-100">
        <span class="badge bg-danger mb-3"><i class="ri-edit-2-line me-1"></i> Content &amp; Action Links</span>
        <div class="row g-3">
          <div class="col-md-6">
            <label class="form-label fw-bold small">CTA Eyebrow Badge *</label>
            <input type="text" class="form-control gcta-live" id="gctaEyebrow" value="<?php echo htmlspecialchars($gcta['eyebrow'] ?? 'TRUSTED FOR 45+ YEARS'); ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small">Hindi Subtitle (हिंदी) *</label>
            <input type="text" class="form-control gcta-live" id="gctaTagline" value="<?php echo htmlspecialchars($gcta['tagline'] ?? 'गुणवत्ता और भरोसे का स्वाद, हर रसोई के साथ।'); ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small">Main Heading Part 1 *</label>
            <input type="text" class="form-control gcta-live" id="gctaTitle1" value="<?php echo htmlspecialchars($gcta['title_1'] ?? 'BRING HOME THE GOODNESS'); ?>" required>
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small">Main Heading Part 2 (Red Accent)</label>
            <input type="text" class="form-control gcta-live" id="gctaTitle2" value="<?php echo htmlspecialchars($gcta['title_2'] ?? 'OF QUALITY.'); ?>">
          </div>
          <div class="col-12">
            <label class="form-label fw-bold small">Description *</label>
            <textarea class="form-control gcta-live" id="gctaDesc" rows="2" required><?php echo htmlspecialchars($gcta['desc'] ?? ''); ?></textarea>
          </div>

          <div class="col-md-6">
            <label class="form-label fw-bold small">Primary Button Text *</label>
            <input type="text" class="form-control gcta-live" id="gctaBtn1Text" value="<?php echo htmlspecialchars($gcta['btn1_text'] ?? 'Send an Enquiry'); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small">Primary Button URL *</label>
            <input type="text" class="form-control" id="gctaBtn1Url" value="<?php echo htmlspecialchars($gcta['btn1_url'] ?? 'contact'); ?>">
          </div>

          <div class="col-md-4">
            <label class="form-label fw-bold small">Call Button Label *</label>
            <input type="text" class="form-control gcta-live" id="gctaBtn2Text" value="<?php echo htmlspecialchars($gcta['btn2_text'] ?? 'Call Us'); ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-bold small">Phone Number *</label>
            <input type="text" class="form-control" id="gctaPhone" value="<?php echo htmlspecialchars($gcta['phone'] ?? '+919319143401'); ?>">
          </div>
          <div class="col-md-4">
            <label class="form-label fw-bold small">Call Link (`tel:`)</label>
            <input type="text" class="form-control" id="gctaBtn2Url" value="<?php echo htmlspecialchars($gcta['btn2_url'] ?? 'tel:+919319143401'); ?>">
          </div>

          <div class="col-md-6">
            <label class="form-label fw-bold small">Distributor Option Label</label>
            <input type="text" class="form-control gcta-live" id="gctaBtn3Text" value="<?php echo htmlspecialchars($gcta['btn3_text'] ?? 'Distributor Enquiry'); ?>">
          </div>
          <div class="col-md-6">
            <label class="form-label fw-bold small">Distributor Enquiry URL</label>
            <input type="text" class="form-control" id="gctaBtn3Url" value="<?php echo htmlspecialchars($gcta['btn3_url'] ?? 'contact?type=distributor'); ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- 2. IMAGE & DESIGN SETTINGS -->
    <div class="col-lg-5">
      <div class="dt-direct-card p-4 h-100">
        <span class="badge bg-warning text-dark mb-3"><i class="ri-image-2-line me-1"></i> Food Photography &amp; Design</span>

        <div class="d-flex align-items-center justify-content-between mb-2">
          <label class="form-label fw-bold small mb-0">Editorial Food Photograph</label>
          <div class="form-check form-switch mb-0">
            <input class="form-check-input gcta-live" type="checkbox" role="switch" id="gctaShowImage" <?php echo (($gcta['show_image'] ?? '1') !== '0') ? 'checked' : ''; ?>>
            <label class="form-check-label small fw-semibold" for="gctaShowImage">Show Photo</label>
          </div>
        </div>

        <input type="hidden" id="gctaImageUrl" value="<?php echo htmlspecialchars($gcta_img_raw); ?>">
        <div class="dt-upload-box mb-3" style="min-height: 155px;">
          <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
          <div class="dt-upload-preview-wrap" id="gctaUploadPreviewWrap">
            <?php if ($gcta_img_raw !== ''): ?>
              <img src="<?php echo htmlspecialchars($gcta_img_src); ?>" class="dt-upload-preview-img" alt="CTA Photo Preview" style="max-height:140px; object-fit:cover;">
            <?php else: ?>
              <div class="dt-upload-placeholder">
                <i class="ri-image-add-line text-danger fs-3"></i>
                <span class="small">Upload Food Photography</span>
              </div>
            <?php endif; ?>
          </div>
          <input type="file" accept="image/*" class="dt-file-input" id="gctaFileInput" style="display:none;" onchange="uploadGlobalCtaImage(this)">
          <div class="dt-upload-actions">
            <button type="button" class="dt-btn-upload-trigger" onclick="document.getElementById('gctaFileInput').click();">
              <i class="ri-upload-2-line"></i> Upload / Replace
            </button>
            <button type="button" class="dt-btn-img-remove" onclick="clearGlobalCtaImage()">
              <i class="ri-close-line"></i> Remove
            </button>
          </div>
        </div>

        <div class="row g-2 mb-3">
          <div class="col-6">
            <label class="form-label fw-bold small">Image Positioning</label>
            <select class="form-select form-select-sm gcta-live" id="gctaImgPos">
              <?php
                $pos_opts = ['center center' => 'Center Focus', 'center top' => 'Top Focus', 'center bottom' => 'Bottom Focus', 'left center' => 'Left Focus', 'right center' => 'Right Focus'];
                $curr_pos = $gcta['image_position'] ?? 'center center';
                foreach ($pos_opts as $pv => $pl):
              ?>
                <option value="<?php echo $pv; ?>" <?php echo $curr_pos === $pv ? 'selected' : ''; ?>><?php echo $pl; ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6">
            <label class="form-label fw-bold small">CTA Layout</label>
            <select class="form-select form-select-sm gcta-live" id="gctaLayout">
              <?php $curr_lay = $gcta['layout'] ?? 'image-right'; ?>
              <option value="image-right" <?php echo $curr_lay === 'image-right' ? 'selected' : ''; ?>>Split: Photo Right (55/45)</option>
              <option value="image-left" <?php echo $curr_lay === 'image-left' ? 'selected' : ''; ?>>Split: Photo Left (45/55)</option>
              <option value="centered" <?php echo $curr_lay === 'centered' ? 'selected' : ''; ?>>Centered (Text Only)</option>
            </select>
          </div>
          <div class="col-12">
            <label class="form-label fw-bold small">Image Alt Text</label>
            <input type="text" class="form-control form-control-sm" id="gctaImgAlt" value="<?php echo htmlspecialchars($gcta['image_alt'] ?? ''); ?>">
          </div>
        </div>

        <div class="row g-2">
          <div class="col-4">
            <label class="form-label fw-bold small">Card Bg</label>
            <input type="color" class="form-control form-control-color w-100 gcta-live" id="gctaBgColor" value="<?php echo htmlspecialchars($gcta['bg_color'] ?? '#FFFFFF'); ?>">
          </div>
          <div class="col-4">
            <label class="form-label fw-bold small">Heading</label>
            <input type="color" class="form-control form-control-color w-100 gcta-live" id="gctaHeadingColor" value="<?php echo htmlspecialchars($gcta['heading_color'] ?? '#382A22'); ?>">
          </div>
          <div class="col-4">
            <label class="form-label fw-bold small">Button Color</label>
            <input type="color" class="form-control form-control-color w-100 gcta-live" id="gctaBtnColor" value="<?php echo htmlspecialchars($gcta['btn_color'] ?? '#C51F2B'); ?>">
          </div>
        </div>
      </div>
    </div>

    <!-- 3. TRUST POINTS MANAGER -->
    <div class="col-12">
      <div class="dt-direct-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pb-2 border-bottom">
          <div class="d-flex align-items-center gap-3 flex-wrap">
            <span class="badge bg-dark"><i class="ri-shield-check-line me-1"></i> Trust Points Strip</span>
            <div class="form-check form-switch mb-0">
              <input class="form-check-input gcta-live" type="checkbox" role="switch" id="gctaShowTrust" <?php echo (($gcta['show_trust'] ?? '1') !== '0') ? 'checked' : ''; ?>>
              <label class="form-check-label small fw-bold" for="gctaShowTrust">Show Trust Strip on Banner</label>
            </div>
          </div>
          <button type="button" class="btn btn-sm btn-outline-danger rounded-pill fw-bold" onclick="addGlobalCtaTrustItem()">
            <i class="ri-add-line"></i> + Add Trust Point
          </button>
        </div>

        <div class="row g-2" id="gctaTrustContainer">
          <?php foreach ($gcta_trust_items as $ti):
            $t_txt = trim((string)($ti['text'] ?? ''));
            $t_on  = !isset($ti['enabled']) || (bool)$ti['enabled'];
          ?>
            <div class="col-md-4 gcta-trust-row">
              <div class="d-flex align-items-center gap-2 p-2 rounded border bg-white">
                <input type="checkbox" class="form-check-input mt-0 gcta-trust-enabled gcta-live" <?php echo $t_on ? 'checked' : ''; ?> title="Enable / Disable">
                <input type="text" class="form-control form-control-sm gcta-trust-text gcta-live" value="<?php echo htmlspecialchars($t_txt); ?>" placeholder="Trust highlight...">
                <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeGlobalCtaTrustItem(this)" title="Remove">
                  <i class="ri-delete-bin-line"></i>
                </button>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <div class="text-end mt-4">
    <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveUniversalGlobalCta()">
      <i class="ri-save-3-line"></i> Save &amp; Publish Global CTA
    </button>
  </div>
</div>

<script>
  function collectGlobalCtaPayload() {
    const trustItems = [];
    document.querySelectorAll('#gctaTrustContainer .gcta-trust-row').forEach((row) => {
      const text = (row.querySelector('.gcta-trust-text')?.value || '').trim();
      const enabled = Boolean(row.querySelector('.gcta-trust-enabled')?.checked);
      if (text) trustItems.push({ text, enabled });
    });

    const phone = (document.getElementById('gctaPhone')?.value || '').trim();
    const cleanPhone = phone.replace(/[^\d+]/g, '');
    const rawBtn2Url = (document.getElementById('gctaBtn2Url')?.value || '').trim();

    return {
      is_enabled: document.getElementById('gctaEnabled')?.checked ? '1' : '0',
      eyebrow: (document.getElementById('gctaEyebrow')?.value || '').trim(),
      title_1: (document.getElementById('gctaTitle1')?.value || '').trim(),
      title_2: (document.getElementById('gctaTitle2')?.value || '').trim(),
      tagline: (document.getElementById('gctaTagline')?.value || '').trim(),
      desc: (document.getElementById('gctaDesc')?.value || '').trim(),
      btn1_text: (document.getElementById('gctaBtn1Text')?.value || '').trim(),
      btn1_url: (document.getElementById('gctaBtn1Url')?.value || '').trim() || 'contact',
      btn2_text: (document.getElementById('gctaBtn2Text')?.value || '').trim(),
      btn2_url: rawBtn2Url || ('tel:' + cleanPhone),
      btn3_text: (document.getElementById('gctaBtn3Text')?.value || '').trim(),
      btn3_url: (document.getElementById('gctaBtn3Url')?.value || '').trim() || 'contact?type=distributor',
      phone: phone,
      image_url: (document.getElementById('gctaImageUrl')?.value || '').trim(),
      image_alt: (document.getElementById('gctaImgAlt')?.value || '').trim(),
      image_position: document.getElementById('gctaImgPos')?.value || 'center center',
      show_image: document.getElementById('gctaShowImage')?.checked ? '1' : '0',
      bg_color: document.getElementById('gctaBgColor')?.value || '#FFFFFF',
      heading_color: document.getElementById('gctaHeadingColor')?.value || '#382A22',
      btn_color: document.getElementById('gctaBtnColor')?.value || '#C51F2B',
      layout: document.getElementById('gctaLayout')?.value || 'image-right',
      show_trust: document.getElementById('gctaShowTrust')?.checked ? '1' : '0',
      trust_items: trustItems
    };
  }

  function updateGlobalCtaLivePreview() {
    const p = collectGlobalCtaPayload();
    const box = document.getElementById('gctaLivePreviewBox');
    const contentEl = document.getElementById('gctaPreviewContent');
    const mediaEl = document.getElementById('gctaPreviewMedia');
    const statusEl = document.getElementById('gctaPreviewStatus');
    if (!box) return;

    box.style.background = p.bg_color;
    box.style.opacity = p.is_enabled === '1' ? '1' : '0.45';
    if (statusEl) statusEl.textContent = p.is_enabled === '1' ? 'Visible on all pages' : 'Disabled globally';

    const showImg = p.show_image === '1' && Boolean(p.image_url) && p.layout !== 'centered';
    if (mediaEl) {
      mediaEl.style.display = showImg ? 'block' : 'none';
      mediaEl.style.order = p.layout === 'image-left' ? '-1' : '1';
    }
    if (contentEl) {
      contentEl.style.order = p.layout === 'image-left' ? '1' : '0';
      contentEl.style.textAlign = p.layout === 'centered' ? 'center' : 'left';
    }
    box.style.gridTemplateColumns = showImg ? (p.layout === 'image-left' ? '45fr 55fr' : '55fr 45fr') : '1fr';

    const setTxt = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
    setTxt('gctaPrevBadge', p.eyebrow);
    setTxt('gctaPrevT1', p.title_1);
    setTxt('gctaPrevT2', p.title_2);
    setTxt('gctaPrevHindi', p.tagline);
    setTxt('gctaPrevDesc', p.desc);
    setTxt('gctaPrevBtn1', p.btn1_text);
    setTxt('gctaPrevBtn2Txt', p.btn2_text);
    setTxt('gctaPrevBtn3', p.btn3_text);

    const hEl = document.getElementById('gctaPrevHeading');
    if (hEl) hEl.style.color = p.heading_color;
    const b1El = document.getElementById('gctaPrevBtn1');
    if (b1El) b1El.style.background = p.btn_color;

    const imgEl = document.getElementById('gctaPrevImg');
    if (imgEl && p.image_url) {
      imgEl.src = (p.image_url.startsWith('http') || p.image_url.startsWith('../')) ? p.image_url : ('../' + p.image_url.replace(/^\/+/, ''));
      imgEl.style.objectPosition = p.image_position;
    }

    const trustEl = document.getElementById('gctaPrevTrust');
    if (trustEl) {
      const enabledTrust = p.trust_items.filter((i) => i.enabled);
      trustEl.style.display = (p.show_trust === '1' && enabledTrust.length) ? 'flex' : 'none';
      trustEl.innerHTML = enabledTrust.map((i) => `<span><i class="ri-check-line text-success"></i> ${i.text.replace(/</g, '&lt;')}</span>`).join('');
    }
  }

  function addGlobalCtaTrustItem() {
    const container = document.getElementById('gctaTrustContainer');
    if (!container) return;
    const col = document.createElement('div');
    col.className = 'col-md-4 gcta-trust-row';
    col.innerHTML = `
      <div class="d-flex align-items-center gap-2 p-2 rounded border bg-white">
        <input type="checkbox" class="form-check-input mt-0 gcta-trust-enabled gcta-live" checked title="Enable / Disable">
        <input type="text" class="form-control form-control-sm gcta-trust-text gcta-live" value="" placeholder="New trust point...">
        <button type="button" class="btn btn-sm btn-outline-danger py-1 px-2" onclick="removeGlobalCtaTrustItem(this)" title="Remove">
          <i class="ri-delete-bin-line"></i>
        </button>
      </div>
    `;
    container.appendChild(col);
    col.querySelectorAll('.gcta-live').forEach((el) => el.addEventListener('input', updateGlobalCtaLivePreview));
    updateGlobalCtaLivePreview();
  }

  function removeGlobalCtaTrustItem(btn) {
    btn.closest('.gcta-trust-row')?.remove();
    updateGlobalCtaLivePreview();
  }

  async function uploadGlobalCtaImage(input) {
    if (!input.files || !input.files[0]) return;
    const box = input.closest('.dt-upload-box');
    const spinner = box?.querySelector('.dt-upload-spinner');
    const wrap = document.getElementById('gctaUploadPreviewWrap');
    const hidden = document.getElementById('gctaImageUrl');
    if (spinner) spinner.style.display = 'flex';

    const fd = new FormData();
    fd.append('image', input.files[0]);
    fd.append('prefix', 'cta_banner');
    if (hidden?.value) fd.append('old_image', hidden.value);

    try {
      const res = await fetch('api/upload.php', { method: 'POST', body: fd });
      const data = await res.json();
      if (spinner) spinner.style.display = 'none';
      const url = data.file_url || data.url || data.image_url;
      if (data.success && url) {
        if (hidden) hidden.value = url;
        const previewSrc = (url.startsWith('http') || url.startsWith('../')) ? url : ('../' + url.replace(/^\/+/, ''));
        if (wrap) wrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="CTA Photo Preview" style="max-height:140px; object-fit:cover;">`;
        updateGlobalCtaLivePreview();
        if (typeof showToast === 'function') showToast('Uploaded!', 'CTA image updated in preview. Click Save to publish.');
      } else {
        alert('Upload failed: ' + (data.message || 'Unknown error'));
      }
    } catch (e) {
      if (spinner) spinner.style.display = 'none';
      alert('Network error uploading CTA image.');
    }
  }

  function clearGlobalCtaImage() {
    const hidden = document.getElementById('gctaImageUrl');
    const wrap = document.getElementById('gctaUploadPreviewWrap');
    if (hidden) hidden.value = '';
    if (wrap) {
      wrap.innerHTML = `<div class="dt-upload-placeholder"><i class="ri-image-add-line text-danger fs-3"></i><span class="small">Upload Food Photography</span></div>`;
    }
    updateGlobalCtaLivePreview();
  }

  async function saveUniversalGlobalCta(silent = false) {
    const payload = collectGlobalCtaPayload();
    try {
      const res = await fetch('api/manage-content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          action: 'save_setting',
          key: 'site_global_cta',
          value: payload,
          description: 'Universal Global Editorial CTA Banner'
        })
      });
      const resp = await res.json();
      if (resp.success) {
        if (!silent && typeof showToast === 'function') {
          showToast('Global CTA Published!', 'Updated CTA banner across every website page.');
        }
      } else if (!silent) {
        alert('Save failed: ' + (resp.message || 'Unknown error'));
      }
    } catch (e) {
      if (!silent) alert('Network error while publishing Global CTA.');
    }
  }

  // Backward-compatible wrappers for per-CMS Save-All workflows
  function saveCtaSection() { return saveUniversalGlobalCta(); }
  function saveProductCtaSection() { return saveUniversalGlobalCta(); }
  function saveAboutCta() { return saveUniversalGlobalCta(); }
  function saveContactCta(silent = false) { return saveUniversalGlobalCta(silent); }
  function saveRecipesCtaSection() { return saveUniversalGlobalCta(); }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('#universalGlobalCtaEditor .gcta-live, #gctaEnabled').forEach((el) => {
      el.addEventListener('input', updateGlobalCtaLivePreview);
      el.addEventListener('change', updateGlobalCtaLivePreview);
    });
    const phoneInput = document.getElementById('gctaPhone');
    const phoneUrlInput = document.getElementById('gctaBtn2Url');
    if (phoneInput && phoneUrlInput) {
      phoneInput.addEventListener('input', () => {
        const cleaned = phoneInput.value.replace(/[^\d+]/g, '');
        if (cleaned) phoneUrlInput.value = 'tel:' + cleaned;
      });
    }
    updateGlobalCtaLivePreview();
  });
</script>
