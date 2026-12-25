<?php
/**
 * 🔱 Double Trishul Foods — Recipes Page CMS Editor (Red & White Edition)
 * Manages site_settings key: recipes2_config (synced 1:1 with recipes.php)
 */
$admin_title = "Recipes Page CMS — Double Trishul Foods";
require_once __DIR__ . '/../includes/db.php';

$cfg = [
    'hero' => ['eyebrow' => 'Double Trishul Kitchen · Vegetarian Recipes', 'title_1' => 'Everyday Meals Made', 'title_2' => 'With Pure Staples.', 'desc' => 'Simple, homestyle vegetarian recipes crafted with Double Trishul Chakki Atta, Besan, Sooji, Kesari Rawa, Daliya, Poha and Soya.', 'img' => 'uploads/cms/h2-hero-family-spread.jpg'],
    'cta' => ['title' => 'Stock these essentials in your kitchen or store.', 'sub' => 'Explore all 24 Double Trishul food products or call our Agra office directly.'],
];
if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'recipes2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'cta'] as $k) {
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
        <h1 class="dt-admin-page-title">Recipes Page CMS</h1>
        <p class="text-muted small mb-0">Edit hero &amp; CTA of <code>recipes.php</code>. Live dishes pull automatically from Recipes Catalog.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="recipes-cms.php" class="dt-action-btn"><i class="ri-restaurant-fill"></i> Manage Recipes</a>
        <a href="../recipes" target="_blank" class="dt-action-btn"><i class="ri-external-link-line"></i> View Live</a>
        <button type="button" class="dt-action-btn" style="background:var(--dt-red); color:#fff; border-color:var(--dt-red);" onclick="r2Save()"><i class="ri-save-line"></i> Save Changes</button>
      </div>
    </header>
    <main class="dt-admin-content">
      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">1. Hero Banner</h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="r2HEye" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['eyebrow']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline 1</label><input id="r2HT1" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_1']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline 2 (Red)</label><input id="r2HT2" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_2']); ?>"></div>
          <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="r2HDesc" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['hero']['desc']); ?></textarea></div>
          <div class="col-md-5"><label class="form-label fw-bold">Hero Image</label><div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();"><div class="dt-upload-preview-wrap"><img src="../<?php echo htmlspecialchars(ltrim($cfg['hero']['img'], '/')); ?>" alt="Hero"></div><input type="hidden" id="r2HImg" value="<?php echo htmlspecialchars($cfg['hero']['img']); ?>"><input type="file" accept="image/*" style="display:none;" onchange="r2Up(this,'r2_hero')"></div></div>
        </div>
      </div>
      <div class="dt-admin-card p-4">
        <h3 class="dt-admin-card-title mb-3">2. Bottom CTA</h3>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-bold">CTA Title</label><input id="r2CtaT" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['title']); ?>"></div>
          <div class="col-md-6"><label class="form-label fw-bold">CTA Subtext</label><input id="r2CtaS" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['sub']); ?>"></div>
        </div>
      </div>
    </main>
  <script>
    async function r2Up(input, prefix) {
      if (!input.files || !input.files[0]) return;
      const box = input.closest('.dt-upload-box'), h = box.querySelector('input[type=hidden]'), w = box.querySelector('.dt-upload-preview-wrap');
      const fd = new FormData(); fd.append('image', input.files[0]); fd.append('prefix', prefix);
      if (h.value) fd.append('old_image', h.value);
      const r = await (await fetch('api/upload.php', { method: 'POST', body: fd })).json();
      if (r.success) { h.value = r.url; w.innerHTML = `<img src="../${r.url.replace(/^\/+/,'')}?t=${Date.now()}" alt="">`; await r2Save(true); }
      else alert(r.message || 'Upload failed');
      input.value = '';
    }
    async function r2Save(silent = false) {
      const g = id => document.getElementById(id).value;
      const payload = { hero: { eyebrow: g('r2HEye'), title_1: g('r2HT1'), title_2: g('r2HT2'), desc: g('r2HDesc'), img: g('r2HImg') }, cta: { title: g('r2CtaT'), sub: g('r2CtaS') } };
      const r = await (await fetch('api/manage-content.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'save_setting', key: 'recipes2_config', value: payload, description: 'Recipes Page 2' }) })).json();
      if (!silent) alert(r.success ? 'Recipes Page saved!' : (r.message || 'Save failed'));
    }
  </script>
<?php include 'includes/footer.php'; ?>
