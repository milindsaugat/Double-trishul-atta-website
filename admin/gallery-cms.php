<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — GALLERY PAGE CMS STUDIO
 * Syncs `gallery_sec_hero` and `gallery_items` directly with gallery.php in MySQL `site_settings`.
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Gallery Page CMS";
$admin_current = 'gallery-cms.php';

$gal_hero_row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'gallery_sec_hero'");
$gal_hero = !empty($gal_hero_row['setting_value']) ? (json_decode($gal_hero_row['setting_value'], true) ?: []) : [];
$gal_hero = array_merge([
    'eyebrow'  => 'Photo & Event Moments',
    'tagline'  => 'हमारी मिलिंग परंपरा, खेत एवं शुद्ध उत्पाद',
    'title_1'  => 'PHOTO & EVENT',
    'title_2'  => 'GALLERY.',
    'desc'     => 'Moments capturing our Agra milling facilities, MP farm harvests, dealer meets, and kitchen staples.',
    'bg_image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop',
], $gal_hero);

$gal_items_row = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'gallery_items'");
$gal_items = !empty($gal_items_row['setting_value']) ? (json_decode($gal_items_row['setting_value'], true) ?: []) : [];

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <div class="dt-admin-main">
    <header class="dt-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="dt-icon-btn d-lg-none" id="sidebarToggle">
          <i class="ri-menu-2-line"></i>
        </button>
        <div>
          <h4 class="mb-0" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; color: #1A1715;">
            🖼️ Gallery Page CMS — All 2 Sections
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Manage Gallery hero banner, photo uploads, and category tags synced live to gallery.php.</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <a href="../gallery.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live Gallery ↗
        </a>
        <a href="index.php" class="dt-action-btn">
          <i class="ri-dashboard-3-line"></i> Dashboard
        </a>
      </div>
    </header>

    <nav class="dt-cms-section-nav" id="galleryCmsNav">
      <a href="javascript:void(0)" class="dt-cms-tab-btn active" data-target="sec-gal-hero">
        <i class="ri-image-2-line text-danger"></i> 1. Gallery Hero Banner
      </a>
      <a href="javascript:void(0)" class="dt-cms-tab-btn" data-target="sec-gal-items">
        <i class="ri-gallery-fill text-warning"></i> 2. Gallery Photos (<?php echo count($gal_items); ?>)
      </a>
    </nav>

    <main class="dt-admin-content">

      <!-- SECTION 1: GALLERY HERO -->
      <div class="dt-cms-pane active" id="sec-gal-hero">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-image-2-line"></i> Section 1: Hero Banner</span>
              <h3 class="dt-admin-card-title mt-2">Gallery Header Banner &amp; Visual Backdrop</h3>
              <p class="text-muted small mb-0">Controls top heading, Hindi tagline, description, and background banner on gallery.php.</p>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveGalleryHero()">
              <i class="ri-save-3-line"></i> Save Gallery Hero
            </button>
          </div>

          <div class="row g-4">
            <div class="col-lg-7">
              <div class="dt-direct-card p-4">
                <div class="row g-3">
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Eyebrow Badge</label>
                    <input type="text" class="form-control" id="galHeroEyebrow" value="<?php echo htmlspecialchars($gal_hero['eyebrow']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Hindi Tagline</label>
                    <input type="text" class="form-control" id="galHeroTagline" value="<?php echo htmlspecialchars($gal_hero['tagline']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 1</label>
                    <input type="text" class="form-control" id="galHeroTitle1" value="<?php echo htmlspecialchars($gal_hero['title_1']); ?>">
                  </div>
                  <div class="col-md-6">
                    <label class="form-label fw-bold">Headline Part 2 (Crimson)</label>
                    <input type="text" class="form-control" id="galHeroTitle2" value="<?php echo htmlspecialchars($gal_hero['title_2']); ?>">
                  </div>
                  <div class="col-12">
                    <label class="form-label fw-bold">Description</label>
                    <textarea class="form-control" id="galHeroDesc" rows="3"><?php echo htmlspecialchars($gal_hero['desc']); ?></textarea>
                  </div>
                </div>
              </div>
            </div>

            <div class="col-lg-5">
              <div class="dt-direct-card p-4">
                <span class="badge bg-warning text-dark mb-3"><i class="ri-image-fill me-1"></i> Hero Background Photo</span>
                <input type="hidden" id="galHeroBgUrl" value="<?php echo htmlspecialchars($gal_hero['bg_image']); ?>">
                <div class="dt-upload-box" onclick="triggerFileInputDirect(this)">
                  <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                  <div class="dt-upload-preview-wrap">
                    <?php if (!empty($gal_hero['bg_image'])): ?>
                      <img src="<?php echo htmlspecialchars(admin_img_src($gal_hero['bg_image'])); ?>" class="dt-upload-preview-img" alt="Gallery Hero">
                    <?php else: ?>
                      <div class="dt-upload-placeholder">
                        <i class="ri-image-line text-danger" style="font-size: 2.5rem;"></i>
                        <span>Click to Upload Hero Image</span>
                      </div>
                    <?php endif; ?>
                  </div>
                  <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="uploadImageToField(this, 'galHeroBgUrl')">
                  <div class="dt-upload-actions" onclick="event.stopPropagation();">
                    <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                      <i class="ri-image-add-line"></i> Choose Image
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- SECTION 2: GALLERY PHOTOS -->
      <div class="dt-cms-pane" id="sec-gal-items">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-new"><i class="ri-gallery-line"></i> Section 2: Photo Grid</span>
              <h3 class="dt-admin-card-title mt-2">Gallery Photos &amp; Filter Categories</h3>
              <p class="text-muted small mb-0">Upload facility, farm field, event, or product photography shown on the live Gallery page.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
              <button type="button" class="dt-action-btn" onclick="addGalleryCard()">
                <i class="ri-add-circle-line text-success"></i> + Add Photo
              </button>
              <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveGalleryItems()">
                <i class="ri-save-3-line"></i> Save Gallery Photos
              </button>
            </div>
          </div>

          <div class="row g-3" id="galleryCardsContainer">
            <?php
            $gal_cats = [
                'facility' => 'Milling Facilities',
                'farms'    => 'MP Farm Fields',
                'events'   => 'Events & Meets',
                'products' => 'Products Range',
            ];
            foreach ($gal_items as $idx => $g):
              $g_img = $g['image'] ?? '';
              $g_cat = $g['category'] ?? 'facility';
              $g_title = $g['title'] ?? '';
            ?>
              <div class="col-lg-4 col-md-6 gallery-cms-item">
                <div class="dt-direct-card p-3 h-100">
                  <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                    <strong class="small text-dark">Photo #<span class="gal-num"><?php echo ($idx + 1); ?></span></strong>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeGalleryCard(this)">
                      <i class="ri-delete-bin-line"></i> Delete
                    </button>
                  </div>
                  <input type="hidden" class="gal-img-url" value="<?php echo htmlspecialchars($g_img); ?>">
                  <div class="dt-upload-box mb-2" onclick="triggerFileInputDirect(this)">
                    <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                    <div class="dt-upload-preview-wrap" style="height: 180px;">
                      <?php if (!empty($g_img)): ?>
                        <img src="<?php echo htmlspecialchars(admin_img_src($g_img)); ?>" class="dt-upload-preview-img" alt="Gallery Preview" style="object-fit: cover;">
                      <?php else: ?>
                        <div class="dt-upload-placeholder">
                          <i class="ri-image-line text-danger" style="font-size: 2rem;"></i>
                          <span>Click to Upload Photo</span>
                        </div>
                      <?php endif; ?>
                    </div>
                    <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="uploadGalleryItemImage(this)">
                    <div class="dt-upload-actions" onclick="event.stopPropagation();">
                      <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                        <i class="ri-image-add-line"></i> Choose Photo
                      </button>
                    </div>
                  </div>
                  <div class="mb-2">
                    <label class="form-label small fw-bold">Photo Caption / Title</label>
                    <input type="text" class="form-control form-control-sm gal-title" value="<?php echo htmlspecialchars($g_title); ?>" placeholder="Enter photo title...">
                  </div>
                  <div>
                    <label class="form-label small fw-bold">Category</label>
                    <select class="form-select form-select-sm gal-cat">
                      <?php foreach ($gal_cats as $ck => $cl): ?>
                        <option value="<?php echo htmlspecialchars($ck); ?>" <?php echo ($g_cat === $ck) ? 'selected' : ''; ?>>
                          <?php echo htmlspecialchars($cl); ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

    </main>

  <div class="dt-cms-toast" id="cmsToast">
    <i class="ri-checkbox-circle-fill text-success fs-5"></i>
    <div>
      <div class="fw-bold" id="toastTitle">Saved!</div>
      <div class="small text-white-50" id="toastMsg">Gallery synced to MySQL database.</div>
    </div>
  </div>

  <script>
    document.querySelectorAll('#galleryCmsNav .dt-cms-tab-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const target = this.getAttribute('data-target');
        document.querySelectorAll('#galleryCmsNav .dt-cms-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.dt-cms-pane').forEach(p => p.classList.remove('active'));
        this.classList.add('active');
        const pane = document.getElementById(target);
        if (pane) pane.classList.add('active');
      });
    });

    function triggerFileInputDirect(el) {
      const inp = el.querySelector('.dt-file-input');
      if (inp) inp.click();
    }

    function uploadImageToField(input, hiddenId) {
      if (!input.files || !input.files[0]) return;
      const box = input.closest('.dt-upload-box');
      const spin = box.querySelector('.dt-upload-spinner');
      const wrap = box.querySelector('.dt-upload-preview-wrap');
      spin.style.display = 'flex';
      const fd = new FormData();
      fd.append('image', input.files[0]);
      fd.append('folder', 'cms');
      fetch('api/upload.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => {
          spin.style.display = 'none';
          const u = d.file_url || d.url || d.image_url;
          if (d.success && u) {
            document.getElementById(hiddenId).value = u;
            const prev = (u.startsWith('http') || u.startsWith('../')) ? u : ('../' + u.replace(/^\/+/, ''));
            wrap.innerHTML = `<img src="${prev}?t=${Date.now()}" class="dt-upload-preview-img" alt="Preview">`;
            showToast('Uploaded', 'Hero image uploaded.');
          } else {
            alert(d.message || 'Upload failed.');
          }
        })
        .catch(() => { spin.style.display = 'none'; alert('Upload error.'); });
    }

    function uploadGalleryItemImage(input) {
      if (!input.files || !input.files[0]) return;
      const item = input.closest('.gallery-cms-item');
      const box = input.closest('.dt-upload-box');
      const spin = box.querySelector('.dt-upload-spinner');
      const wrap = box.querySelector('.dt-upload-preview-wrap');
      spin.style.display = 'flex';
      const fd = new FormData();
      fd.append('image', input.files[0]);
      fd.append('folder', 'cms');
      fetch('api/upload.php', { method: 'POST', body: fd })
        .then(r => r.json())
        .then(d => {
          spin.style.display = 'none';
          const u = d.file_url || d.url || d.image_url;
          if (d.success && u) {
            item.querySelector('.gal-img-url').value = u;
            const prev = (u.startsWith('http') || u.startsWith('../')) ? u : ('../' + u.replace(/^\/+/, ''));
            wrap.innerHTML = `<img src="${prev}?t=${Date.now()}" class="dt-upload-preview-img" style="object-fit:cover;" alt="Gallery Preview">`;
            showToast('Uploaded', 'Gallery photo uploaded.');
          } else {
            alert(d.message || 'Upload failed.');
          }
        })
        .catch(() => { spin.style.display = 'none'; alert('Upload error.'); });
    }

    function addGalleryCard() {
      const c = document.getElementById('galleryCardsContainer');
      const n = c.querySelectorAll('.gallery-cms-item').length + 1;
      const col = document.createElement('div');
      col.className = 'col-lg-4 col-md-6 gallery-cms-item';
      col.innerHTML = `
        <div class="dt-direct-card p-3 h-100">
          <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
            <strong class="small text-dark">Photo #<span class="gal-num">${n}</span></strong>
            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 rounded-pill" onclick="removeGalleryCard(this)">
              <i class="ri-delete-bin-line"></i> Delete
            </button>
          </div>
          <input type="hidden" class="gal-img-url" value="">
          <div class="dt-upload-box mb-2" onclick="triggerFileInputDirect(this)">
            <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
            <div class="dt-upload-preview-wrap" style="height: 180px;">
              <div class="dt-upload-placeholder">
                <i class="ri-image-line text-danger" style="font-size: 2rem;"></i>
                <span>Click to Upload Photo</span>
              </div>
            </div>
            <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="uploadGalleryItemImage(this)">
            <div class="dt-upload-actions" onclick="event.stopPropagation();">
              <button type="button" class="dt-btn-upload-trigger" onclick="this.closest('.dt-upload-box').querySelector('.dt-file-input').click();">
                <i class="ri-image-add-line"></i> Choose Photo
              </button>
            </div>
          </div>
          <div class="mb-2">
            <label class="form-label small fw-bold">Photo Caption / Title</label>
            <input type="text" class="form-control form-control-sm gal-title" value="" placeholder="Enter photo title...">
          </div>
          <div>
            <label class="form-label small fw-bold">Category</label>
            <select class="form-select form-select-sm gal-cat">
              <option value="facility">Milling Facilities</option>
              <option value="farms">MP Farm Fields</option>
              <option value="events">Events &amp; Meets</option>
              <option value="products">Products Range</option>
            </select>
          </div>
        </div>
      `;
      c.appendChild(col);
      col.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function removeGalleryCard(btn) {
      btn.closest('.gallery-cms-item').remove();
      document.querySelectorAll('.gallery-cms-item').forEach((el, i) => {
        el.querySelector('.gal-num').textContent = i + 1;
      });
    }

    async function saveGalleryHero() {
      const payload = {
        eyebrow: document.getElementById('galHeroEyebrow').value.trim(),
        tagline: document.getElementById('galHeroTagline').value.trim(),
        title_1: document.getElementById('galHeroTitle1').value.trim(),
        title_2: document.getElementById('galHeroTitle2').value.trim(),
        desc: document.getElementById('galHeroDesc').value.trim(),
        bg_image: document.getElementById('galHeroBgUrl').value.trim()
      };
      const res = await fetch('api/manage-content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'save_setting', key: 'gallery_sec_hero', value: payload, description: 'Gallery Hero Banner' })
      });
      const d = await res.json();
      if (d.success) showToast('Saved!', 'Gallery Hero synced to MySQL.');
      else alert(d.message || 'Save failed.');
    }

    async function saveGalleryItems() {
      const items = [];
      document.querySelectorAll('.gallery-cms-item').forEach(el => {
        const img = el.querySelector('.gal-img-url').value.trim();
        const title = el.querySelector('.gal-title').value.trim();
        const category = el.querySelector('.gal-cat').value.trim();
        if (img || title) {
          items.push({ image: img, title: title, category: category });
        }
      });
      const res = await fetch('api/manage-content.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ action: 'save_setting', key: 'gallery_items', value: items, description: 'Gallery Photo Items' })
      });
      const d = await res.json();
      if (d.success) showToast('Saved!', `${items.length} gallery photos synced to MySQL.`);
      else alert(d.message || 'Save failed.');
    }

    function showToast(title, msg) {
      const toast = document.getElementById('cmsToast');
      document.getElementById('toastTitle').textContent = title;
      document.getElementById('toastMsg').textContent = msg;
      toast.style.display = 'flex';
      setTimeout(() => { toast.style.display = 'none'; }, 3200);
    }
  </script>

<?php include 'includes/footer.php'; ?>
