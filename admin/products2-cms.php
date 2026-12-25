<?php
/**
 * 🔱 Double Trishul Foods — Products Page 2 CMS Editor (Red & White Edition)
 * Manages site_settings key: products2_config (synced 1:1 with products.php)
 */
$admin_title = "Products Page 2 CMS — Double Trishul Foods";
require_once __DIR__ . '/../includes/db.php';

$p2_defaults = [
    'hero' => [
        'eyebrow' => 'Full Product Range · 8 Categories',
        'title_1' => 'Explore All Our',
        'title_2' => 'Food Products.',
        'desc'    => 'Browse Atta, Besan, Maida, Sooji, Rawa, Daliya, Poha, Pulses, Soya Chunks, Pasta and Vermicelli across both Double Trishul ranges.',
        'img'     => 'uploads/cms/h2-craft-range-packs.jpg',
    ],
    'hero_normal' => [
        'eyebrow' => 'Double Trishul · Standard Range',
        'title_1' => 'Standard Range',
        'title_2' => 'Daily Food Essentials.',
        'desc'    => 'Chakki Atta, Special Tandoori Atta, Maida, Halwai & Patent Maida, Sooji and Bran Dalia — clean, dependable packs for everyday cooking.',
        'img'     => 'uploads/cms/p2-hero-standard.jpg',
    ],
    'hero_premium' => [
        'eyebrow' => 'Double Trishul · Premium Range',
        'title_1' => 'Premium Range',
        'title_2' => 'Elevated Pantry Choices.',
        'desc'    => 'Sharbati Atta, Besan, Special Sooji, Kesari Rawa, Whole Wheat Daliya, Poha, Pulses, Soya, Pasta, Macaroni and Vermicelli.',
        'img'     => 'uploads/cms/p2-hero-premium.jpg',
    ],
    'catalog' => [
        'search_placeholder' => 'Search atta, besan, poha, pasta...',
        'bulk_title'         => 'Need retail or bulk rates?',
        'bulk_sub'           => 'Call our Agra office directly for shop, halwai or distributor orders.',
    ],
    'brands' => [
        'eyebrow'      => 'Two Product Ranges',
        'title_1'      => 'Two Ranges.',
        'title_2'      => 'One Trusted Name.',
        'desc'         => 'Regular packs for daily home cooking and our Premium range for extra kitchen needs.',
        'normal_name'  => 'Double Trishul',
        'normal_sub'   => 'Chakki Atta, Special Tandoori Atta, Maida varieties, Sooji & Bran Dalia.',
        'premium_name' => 'Double Trishul Premium',
        'premium_sub'  => 'Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta.',
    ],
    'cta' => [
        'title' => 'Need bulk, retail or dealership rates?',
        'sub'   => 'Call our Agra office or send an enquiry for Double Trishul and Double Trishul Premium products.',
    ],
];

$cfg = $p2_defaults;
if (is_db_connected()) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'products2_config'");
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'hero_normal', 'hero_premium', 'catalog', 'brands', 'cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) $cfg[$k] = array_replace_recursive($cfg[$k], $dec[$k]);
            }
        }
    }
}

if (!function_exists('p2_admin_img_src')) {
    function p2_admin_img_src(string $p): string {
        $p = trim($p);
        if ($p === '') return '';
        if (strpos($p, 'http://') === 0 || strpos($p, 'https://') === 0 || strpos($p, '../') === 0) return $p;
        return '../' . ltrim($p, '/');
    }
}

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <div class="dt-admin-main">
    <header class="dt-admin-header">
      <div>
        <h1 class="dt-admin-page-title">Products Page CMS</h1>
        <p class="text-muted small mb-0">Edit hero copy, catalog sidebar text, dual-brand copy &amp; bottom CTA of <code>products.php</code>. Live product packs are pulled automatically from Products Catalog.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="products-cms.php" class="dt-action-btn"><i class="ri-shopping-bag-3-line"></i> Manage 24 Live Products</a>
        <a href="../products" target="_blank" class="dt-action-btn"><i class="ri-external-link-line"></i> View Live Products</a>
        <button type="button" class="dt-action-btn" style="background:var(--dt-red); color:#fff; border-color:var(--dt-red);" onclick="saveProducts2Config()">
          <i class="ri-save-line"></i> Save All Changes
        </button>
      </div>
    </header>

    <main class="dt-admin-content">
      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">1A. All Products Hero Banner (<code>/products</code>)</h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="p2HeroEye" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['eyebrow']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline Line 1</label><input id="p2HeroT1" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_1']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline Line 2 (Red)</label><input id="p2HeroT2" class="form-control" value="<?php echo htmlspecialchars($cfg['hero']['title_2']); ?>"></div>
          <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="p2HeroDesc" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['hero']['desc']); ?></textarea></div>
          <div class="col-md-5">
            <label class="form-label fw-bold">All Products Hero Visual</label>
            <div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();">
              <div class="dt-upload-preview-wrap" style="height:105px;"><?php if (!empty($cfg['hero']['img'])): ?><img src="<?php echo htmlspecialchars(p2_admin_img_src($cfg['hero']['img'])); ?>" alt="Hero"><?php endif; ?></div>
              <input type="hidden" id="p2HeroImg" value="<?php echo htmlspecialchars($cfg['hero']['img']); ?>">
              <input type="file" accept="image/*" style="display:none;" onchange="p2Upload(this, 'p2_hero')">
            </div>
          </div>
        </div>
      </div>

      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">1B. Standard Range Hero Banner (<code>/products?range=normal</code>)</h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="p2HeroNEye" class="form-control" value="<?php echo htmlspecialchars($cfg['hero_normal']['eyebrow']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline Line 1</label><input id="p2HeroNT1" class="form-control" value="<?php echo htmlspecialchars($cfg['hero_normal']['title_1']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline Line 2 (Red)</label><input id="p2HeroNT2" class="form-control" value="<?php echo htmlspecialchars($cfg['hero_normal']['title_2']); ?>"></div>
          <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="p2HeroNDesc" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['hero_normal']['desc']); ?></textarea></div>
          <div class="col-md-5">
            <label class="form-label fw-bold">Standard Range Banner (16:9, left white fade)</label>
            <div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();">
              <div class="dt-upload-preview-wrap" style="height:105px;"><?php if (!empty($cfg['hero_normal']['img'])): ?><img src="<?php echo htmlspecialchars(p2_admin_img_src($cfg['hero_normal']['img'])); ?>" alt="Standard Hero"><?php endif; ?></div>
              <input type="hidden" id="p2HeroNImg" value="<?php echo htmlspecialchars($cfg['hero_normal']['img']); ?>">
              <input type="file" accept="image/*" style="display:none;" onchange="p2Upload(this, 'p2_hero_std')">
            </div>
          </div>
        </div>
      </div>

      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3 text-danger">1C. Premium Range Hero Banner (<code>/products?range=premium</code>)</h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Eyebrow</label><input id="p2HeroPEye" class="form-control" value="<?php echo htmlspecialchars($cfg['hero_premium']['eyebrow']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline Line 1</label><input id="p2HeroPT1" class="form-control" value="<?php echo htmlspecialchars($cfg['hero_premium']['title_1']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Headline Line 2 (Red)</label><input id="p2HeroPT2" class="form-control" value="<?php echo htmlspecialchars($cfg['hero_premium']['title_2']); ?>"></div>
          <div class="col-md-7"><label class="form-label fw-bold">Description</label><textarea id="p2HeroPDesc" class="form-control" rows="3"><?php echo htmlspecialchars($cfg['hero_premium']['desc']); ?></textarea></div>
          <div class="col-md-5">
            <label class="form-label fw-bold">Premium Range Banner (16:9, left white fade)</label>
            <div class="dt-upload-box" onclick="this.querySelector('input[type=file]').click();">
              <div class="dt-upload-preview-wrap" style="height:105px;"><?php if (!empty($cfg['hero_premium']['img'])): ?><img src="<?php echo htmlspecialchars(p2_admin_img_src($cfg['hero_premium']['img'])); ?>" alt="Premium Hero"><?php endif; ?></div>
              <input type="hidden" id="p2HeroPImg" value="<?php echo htmlspecialchars($cfg['hero_premium']['img']); ?>">
              <input type="file" accept="image/*" style="display:none;" onchange="p2Upload(this, 'p2_hero_prm')">
            </div>
          </div>
        </div>
      </div>

      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">2. Catalog Toolbar &amp; Sidebar Card</h3>
        <div class="row g-3">
          <div class="col-md-4"><label class="form-label fw-bold">Search Placeholder</label><input id="p2CatSearch" class="form-control" value="<?php echo htmlspecialchars($cfg['catalog']['search_placeholder']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Bulk Card Title</label><input id="p2BulkT" class="form-control" value="<?php echo htmlspecialchars($cfg['catalog']['bulk_title']); ?>"></div>
          <div class="col-md-4"><label class="form-label fw-bold">Bulk Card Subtext</label><input id="p2BulkS" class="form-control" value="<?php echo htmlspecialchars($cfg['catalog']['bulk_sub']); ?>"></div>
        </div>
      </div>

      <div class="dt-admin-card p-4 mb-4">
        <h3 class="dt-admin-card-title mb-3">3. Dual Brand Showcase Header</h3>
        <div class="row g-3">
          <div class="col-md-3"><label class="form-label fw-bold">Eyebrow</label><input id="p2BrEye" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['eyebrow']); ?>"></div>
          <div class="col-md-3"><label class="form-label fw-bold">Heading 1</label><input id="p2BrT1" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['title_1']); ?>"></div>
          <div class="col-md-3"><label class="form-label fw-bold">Heading 2 (Red)</label><input id="p2BrT2" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['title_2']); ?>"></div>
          <div class="col-md-3"><label class="form-label">Lead Copy</label><input id="p2BrDesc" class="form-control" value="<?php echo htmlspecialchars($cfg['brands']['desc']); ?>"></div>
          <div class="col-md-6"><label class="form-label small fw-bold">Double Trishul Name / Sub</label><input id="p2BrNN" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['brands']['normal_name']); ?>"><input id="p2BrNS" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['brands']['normal_sub']); ?>"></div>
          <div class="col-md-6"><label class="form-label small fw-bold text-danger">Double Trishul Premium Name / Sub</label><input id="p2BrPN" class="form-control mb-2" value="<?php echo htmlspecialchars($cfg['brands']['premium_name']); ?>"><input id="p2BrPS" class="form-control form-control-sm" value="<?php echo htmlspecialchars($cfg['brands']['premium_sub']); ?>"></div>
        </div>
      </div>

      <div class="dt-admin-card p-4">
        <h3 class="dt-admin-card-title mb-3">4. Bottom Enquiry CTA Strip</h3>
        <div class="row g-3">
          <div class="col-md-6"><label class="form-label fw-bold">CTA Headline</label><input id="p2CtaT" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['title']); ?>"></div>
          <div class="col-md-6"><label class="form-label fw-bold">CTA Subtext</label><input id="p2CtaS" class="form-control" value="<?php echo htmlspecialchars($cfg['cta']['sub']); ?>"></div>
        </div>
      </div>
    </main>

  <script>
    async function p2Upload(input, prefix) {
      if (!input.files || !input.files[0]) return;
      const box = input.closest('.dt-upload-box');
      const hidden = box.querySelector('input[type="hidden"]');
      const wrap = box.querySelector('.dt-upload-preview-wrap');
      const fd = new FormData();
      fd.append('image', input.files[0]);
      fd.append('prefix', prefix);
      if (hidden && hidden.value) fd.append('old_image', hidden.value);
      const res = await fetch('api/upload.php', { method: 'POST', body: fd });
      const data = await res.json();
      if (data.success) {
        hidden.value = data.url;
        wrap.innerHTML = `<img src="../${data.url.replace(/^\/+/, '')}?t=${Date.now()}" alt="Preview">`;
        await saveProducts2Config(true);
      } else {
        alert(data.message || 'Upload failed');
      }
      input.value = '';
    }

    async function saveProducts2Config(silent = false) {
      const g = id => document.getElementById(id).value;
      const payload = {
        hero:         { eyebrow: g('p2HeroEye'),  title_1: g('p2HeroT1'),  title_2: g('p2HeroT2'),  desc: g('p2HeroDesc'),  img: g('p2HeroImg') },
        hero_normal:  { eyebrow: g('p2HeroNEye'), title_1: g('p2HeroNT1'), title_2: g('p2HeroNT2'), desc: g('p2HeroNDesc'), img: g('p2HeroNImg') },
        hero_premium: { eyebrow: g('p2HeroPEye'), title_1: g('p2HeroPT1'), title_2: g('p2HeroPT2'), desc: g('p2HeroPDesc'), img: g('p2HeroPImg') },
        catalog:      { search_placeholder: g('p2CatSearch'), bulk_title: g('p2BulkT'), bulk_sub: g('p2BulkS') },
        brands:       { eyebrow: g('p2BrEye'), title_1: g('p2BrT1'), title_2: g('p2BrT2'), desc: g('p2BrDesc'), normal_name: g('p2BrNN'), normal_sub: g('p2BrNS'), premium_name: g('p2BrPN'), premium_sub: g('p2BrPS') },
        cta:          { title: g('p2CtaT'), sub: g('p2CtaS') },
      };
      const res = await fetch('api/manage-content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'save_setting', key: 'products2_config', value: payload, description: 'Products Page 2 (Red & White Edition)' })
      });
      const data = await res.json();
      if (!silent) alert(data.success ? 'Products Page saved!' : (data.message || 'Save failed'));
    }
  </script>
<?php include 'includes/footer.php'; ?>
