<?php
/**
 * 🔱 Double Trishul Foods — Contact Page CMS Editor (Red & White Edition)
 * Manages site_settings key: contact2_config (synced 1:1 with contact.php)
 */
$admin_title = "Contact Page CMS — Double Trishul Foods";
require_once __DIR__ . '/../includes/db.php';

$cfg = [
    'hero' => ['eyebrow' => 'Contact Us · Agra Office & Plant', 'title_1' => 'Get In Touch', 'title_2' => 'With Our Team.', 'desc' => 'Call our Agra office, email support or send an enquiry below for retail supply, bulk packs, halwai orders or dealership queries.', 'img' => 'uploads/cms/c2-hero-banner.jpg'],
    'form' => ['eyebrow' => 'Direct Enquiry Form', 'title_1' => 'Send Us A', 'title_2' => 'Message.', 'desc' => 'Fill in your details and our Agra sales desk will reach out to you soon.', 'btn' => 'Submit Enquiry'],
    'cta'  => ['title' => 'Looking for bulk or retail supply?', 'sub' => 'Call our Agra office directly during working hours for fast assistance.'],
];
if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'contact2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'form', 'cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) $cfg[$k] = array_replace_recursive($cfg[$k], $dec[$k]);
            }
        }
    }
}
include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <div class="dt-admin-main">
    <header class="dt-admin-header">
      <div>
        <h1 class="dt-admin-page-title">Contact Page CMS</h1>
        <p class="text-muted small mb-0">Edit hero, enquiry form header &amp; CTA of <code>contact.php</code>. Phone/address/maps sync from Master Contact Settings.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="contact-cms.php" class="dt-action-btn"><i class="ri-phone-line"></i> Master Phones &amp; Maps</a>
        <a href="../contact" target="_blank" class="dt-action-btn"><i class="ri-external-link-line"></i> View Live</a>
        <button type="button" class="dt-action-btn" style="background:var(--dt-red); color:#fff; border-color:var(--dt-red);" onclick="c2Save()"><i class="ri-save-line"></i> Save Changes</button>
      </div>
    </header>
    <main class="dt-admin-content">
      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">1. Hero Banner</h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="c2HEye" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['eyebrow']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline 1</label><input id="c2HT1" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_1']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline 2 (Red)</label><input id="c2HT2" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_2']); ?>"></div>
          <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="c2HDesc" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['hero']['desc']); ?></textarea></div>
          <div class="col-md-5"><label class="form-label fw-bold">Hero Image</label><div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();"><div class="dt-upload-preview-wrap"><img src="../<?php echo htmlspecialchars(ltrim($cfg['hero']['img'], '/')); ?>" alt="Hero"></div><input type="hidden" id="c2HImg" value="<?php echo htmlspecialchars($cfg['hero']['img']); ?>"><input type="file" accept="image/*" style="display:none;" onchange="c2Up(this,'c2_hero')"></div></div>
        </div>
      </div>
      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">2. Enquiry Form Copy</h3>
        <div class="row g-3">
          <div class="col-md-3"><label class="form-label fw-bold">Eyebrow</label><input id="c2FEye" class="form-control" value="<?php echo htmlspecialchars($cfg['form']['eyebrow']); ?>"></div>
          <div class="col-md-3"><label class="form-label fw-bold">Heading 1</label><input id="c2FT1" class="form-control" value="<?php echo htmlspecialchars($cfg['form']['title_1']); ?>"></div>
          <div class="col-md-3"><label class="form-label fw-bold">Heading 2 (Red)</label><input id="c2FT2" class="form-control" value="<?php echo htmlspecialchars($cfg['form']['title_2']); ?>"></div>
          <div class="col-md-3"><label class="form-label fw-bold">Button Label</label><input id="c2FBtn" class="form-control" value="<?php echo htmlspecialchars($cfg['form']['btn']); ?>"></div>
          <div class="col-12"><label class="form-label fw-bold">Description</label><input id="c2FDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['form']['desc']); ?>"></div>
        </div>
      </div>
      <div class="dt-admin-card p-4">
        <h3 class="dt-admin-card-title mb-3">3. Bottom CTA</h3>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-bold">CTA Title</label><input id="c2CtaT" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['title']); ?>"></div>
          <div class="col-md-6"><label class="form-label fw-bold">CTA Subtext</label><input id="c2CtaS" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['sub']); ?>"></div>
        </div>
      </div>
    </main>
  <script>
    async function c2Up(input, prefix) {
      if (!input.files || !input.files[0]) return;
      const box = input.closest('.dt-upload-box'), h = box.querySelector('input[type=hidden]'), w = box.querySelector('.dt-upload-preview-wrap');
      const fd = new FormData(); fd.append('image', input.files[0]); fd.append('prefix', prefix);
      if (h.value) fd.append('old_image', h.value);
      const r = await (await fetch('api/upload.php', { method: 'POST', body: fd })).json();
      if (r.success) { h.value = r.url; w.innerHTML = `<img src="../${r.url.replace(/^\/+/,'')}?t=${Date.now()}" alt="">`; await c2Save(true); }
      else alert(r.message || 'Upload failed');
      input.value = '';
    }
    async function c2Save(silent = false) {
      const g = id => document.getElementById(id).value;
      const payload = {
        hero: { eyebrow: g('c2HEye'), title_1: g('c2HT1'), title_2: g('c2HT2'), desc: g('c2HDesc'), img: g('c2HImg') },
        form: { eyebrow: g('c2FEye'), title_1: g('c2FT1'), title_2: g('c2FT2'), desc: g('c2FDesc'), btn: g('c2FBtn') },
        cta:  { title: g('c2CtaT'), sub: g('c2CtaS') }
      };
      const r = await (await fetch('api/manage-content.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'save_setting', key: 'contact2_config', value: payload, description: 'Contact Page 2' }) })).json();
      if (!silent) alert(r.success ? 'Contact Page saved!' : (r.message || 'Save failed'));
    }
  </script>
<?php include 'includes/footer.php'; ?>
