<?php
/**
 * 🔱 Double Trishul Foods — Food Quality Page CMS Editor (Red & White Edition)
 * Manages site_settings key: quality2_config (synced 1:1 with food-quality.php)
 */
$admin_title = "Food Quality CMS — Double Trishul Foods";
require_once __DIR__ . '/../includes/db.php';

$cfg = [
    'hero' => ['eyebrow' => 'Food Quality & Sourcing · Agra', 'title_1' => 'Clean Ingredients.', 'title_2' => 'Dependable Quality.', 'desc' => 'Every Double Trishul pack — from Chakki Atta and Besan to Sooji, Poha, Pulses, Soya and Pasta — goes through careful selection, cleaning, grinding and sealed packing at our Agra facilities.', 'img' => 'uploads/cms/fq2-hero.jpg'],
    'philosophy' => ['eyebrow' => 'Our Quality Approach', 'title_1' => 'Good Food Begins', 'title_2' => 'Before Milling.', 'desc' => 'Consistent taste in the kitchen starts with sound raw materials. We inspect wheat, chana dal, rice flakes, pulses and raw grains carefully at arrival and keep our processing areas clean and orderly.', 'img' => 'uploads/cms/fq2-sourcing-grains.jpg'],
    'lab' => ['eyebrow' => 'In-Process Inspection', 'title_1' => 'Checked At Every', 'title_2' => 'Key Stage.', 'desc' => 'Rather than relying only on final packing, our Agra team tracks cleanliness, grain condition, fineness and seal strength as batches move forward.', 'img' => 'uploads/cms/fq2-lab-testing.jpg'],
    'packing' => ['eyebrow' => 'Packaging & Freshness', 'title_1' => 'Packed Clean To', 'title_2' => 'Protect Freshness.', 'desc' => 'Good food deserves dependable protection after milling. Our moisture-resistant, tightly sealed packs help keep kitchen staples clean from our unit to retail shelves and home pantries.', 'img' => 'uploads/cms/fq2-clean-packing.jpg'],
    'cta' => ['title' => 'Questions about quality or bulk supply?', 'sub' => 'Call our Agra office directly or send us a message anytime.'],
];
if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'quality2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'philosophy', 'lab', 'packing', 'cta'] as $k) {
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
        <h1 class="dt-admin-page-title">Food Quality CMS</h1>
        <p class="text-muted small mb-0">Edit hero, sourcing, inspection lab, packaging visuals &amp; CTA of <code>food-quality.php</code>.</p>
      </div>
      <div class="d-flex gap-2">
        <a href="../food-quality" target="_blank" class="dt-action-btn"><i class="ri-external-link-line"></i> View Live</a>
        <button type="button" class="dt-action-btn" style="background:var(--dt-red); color:#fff; border-color:var(--dt-red);" onclick="q2Save()"><i class="ri-save-line"></i> Save Changes</button>
      </div>
    </header>
    <main class="dt-admin-content">
      <?php
        $blocks = [
          ['id'=>'H', 'num'=>'1', 'title'=>'Hero Banner',                'key'=>'hero',       'prefix'=>'fq2_hero'],
          ['id'=>'P', 'num'=>'2', 'title'=>'Quality Philosophy (Grains)', 'key'=>'philosophy', 'prefix'=>'fq2_sourcing'],
          ['id'=>'L', 'num'=>'3', 'title'=>'In-Process Inspection Bench', 'key'=>'lab',        'prefix'=>'fq2_lab'],
          ['id'=>'K', 'num'=>'4', 'title'=>'Packaging & Freshness',       'key'=>'packing',    'prefix'=>'fq2_packing'],
        ];
        foreach ($blocks as $b): $d = $cfg[$b['key']];
      ?>
      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3"><?php echo $b['num']; ?>. <?php echo htmlspecialchars($b['title']); ?></h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="q2<?php echo $b['id']; ?>Eye" class="form-control" value="<?php echo htmlspecialchars($d['eyebrow']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline 1</label><input id="q2<?php echo $b['id']; ?>T1" class="form-control" value="<?php echo htmlspecialchars($d['title_1']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline 2 (Red)</label><input id="q2<?php echo $b['id']; ?>T2" class="form-control" value="<?php echo htmlspecialchars($d['title_2']); ?>"></div>
          <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="q2<?php echo $b['id']; ?>Desc" class="form-control" rows="3"><?php echo htmlspecialchars($d['desc']); ?></textarea></div>
          <div class="col-md-5"><label class="form-label fw-bold">Section Image</label><div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();"><div class="dt-upload-preview-wrap"><img src="../<?php echo htmlspecialchars(ltrim($d['img'], '/')); ?>" alt=""></div><input type="hidden" id="q2<?php echo $b['id']; ?>Img" value="<?php echo htmlspecialchars($d['img']); ?>"><input type="file" accept="image/*" style="display:none;" onchange="q2Up(this,'<?php echo $b['prefix']; ?>')"></div></div>
        </div>
      </div>
      <?php endforeach; ?>
      <div class="dt-admin-card p-4">
        <h3 class="dt-admin-card-title mb-3">5. Bottom CTA</h3>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-bold">CTA Title</label><input id="q2CtaT" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['title']); ?>"></div>
          <div class="col-md-6"><label class="form-label fw-bold">CTA Subtext</label><input id="q2CtaS" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['sub']); ?>"></div>
        </div>
      </div>
    </main>
  <script>
    async function q2Up(input, prefix) {
      if (!input.files || !input.files[0]) return;
      const box = input.closest('.dt-upload-box'), h = box.querySelector('input[type=hidden]'), w = box.querySelector('.dt-upload-preview-wrap');
      const fd = new FormData(); fd.append('image', input.files[0]); fd.append('prefix', prefix);
      if (h.value) fd.append('old_image', h.value);
      const r = await (await fetch('api/upload.php', { method: 'POST', body: fd })).json();
      if (r.success) { h.value = r.url; w.innerHTML = `<img src="../${r.url.replace(/^\/+/,'')}?t=${Date.now()}" alt="">`; await q2Save(true); }
      else alert(r.message || 'Upload failed');
      input.value = '';
    }
    async function q2Save(silent = false) {
      const g = id => document.getElementById(id).value;
      const payload = {
        hero:       { eyebrow: g('q2HEye'), title_1: g('q2HT1'), title_2: g('q2HT2'), desc: g('q2HDesc'), img: g('q2HImg') },
        philosophy: { eyebrow: g('q2PEye'), title_1: g('q2PT1'), title_2: g('q2PT2'), desc: g('q2PDesc'), img: g('q2PImg') },
        lab:        { eyebrow: g('q2LEye'), title_1: g('q2LT1'), title_2: g('q2LT2'), desc: g('q2LDesc'), img: g('q2LImg') },
        packing:    { eyebrow: g('q2KEye'), title_1: g('q2KT1'), title_2: g('q2KT2'), desc: g('q2KDesc'), img: g('q2KImg') },
        cta:        { title: g('q2CtaT'), sub: g('q2CtaS') }
      };
      const r = await (await fetch('api/manage-content.php', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'save_setting', key: 'quality2_config', value: payload, description: 'Food Quality Page' }) })).json();
      if (!silent) alert(r.success ? 'Food Quality Page saved!' : (r.message || 'Save failed'));
    }
  </script>
<?php include 'includes/footer.php'; ?>
