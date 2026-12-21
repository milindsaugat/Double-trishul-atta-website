<?php
require_once __DIR__ . '/includes/db.php';

// 1. Fetch Gallery Hero
$gal_hero_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'gallery_sec_hero'");
$gal_hero = !empty($gal_hero_setting['setting_value']) ? json_decode($gal_hero_setting['setting_value'], true) : [
    'title_1' => 'PHOTO & EVENT',
    'title_2' => 'GALLERY.',
    'bg_image' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
];

// 2. Fetch Gallery Items
$gal_items_setting = db_fetch_one("SELECT setting_value FROM `site_settings` WHERE `setting_key` = 'gallery_items'");
$gal_items = !empty($gal_items_setting['setting_value']) ? json_decode($gal_items_setting['setting_value'], true) : [];
$total_items = count($gal_items);

$page_title = "Photo & Event Gallery — Double Trishul Foods | Agra";
$page_desc = "Explore Double Trishul Foods photo & event gallery: stone chakki milling facility, MP wheat farms, Sortex quality labs, farmer meets, and authentic product moments.";
$page_keywords = "";
include 'includes/header.php';
include 'includes/navbar.php';
?>

<style>
  .dt-gallery-card {
    transition: all 0.4s ease;
  }
  .dt-gallery-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.3) !important;
  }
  .dt-gallery-card:hover .dt-gallery-img { 
    transform: scale(1.08); 
    opacity: 1 !important; 
  }
  .dt-gallery-card:hover .hover-zoom-icon { 
    opacity: 1 !important; 
    transform: translate(-50%, -50%) scale(1.1) !important; 
  }
  .dt-gallery-card:hover .dt-gallery-overlay { 
    background: linear-gradient(to top, rgba(0,0,0,0.95) 0%, rgba(0,0,0,0.4) 100%) !important;
  }
</style>
<main>
    <!-- ========================================================================
         HERO SECTION (Matching Global Standard & Home Page Opacity)
         ======================================================================== -->
    <section class="hero-section" id="page-hero">
      <div class="hero-slide dt-page-hero-slide">
        <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($gal_hero['bg_image'] ?? 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'); ?>');"></div>
        <?php 
          $gal_title_1 = $gal_hero['title_1'] ?? "PHOTO & EVENT";
          $gal_title_2 = $gal_hero['title_2'] ?? "GALLERY.";
          if (!empty(trim($gal_title_1)) || !empty(trim($gal_title_2))): 
        ?>
        <div class="hero-overlay"></div>
        <div class="dt-container" style="width: 100%;">
          <div class="hero-content" style="max-width: 680px;" data-aos="fade-up">
            <div class="mb-2">
              <span class="dt-section-eyebrow is-gold mb-0 d-inline-flex align-items-center gap-1">
                <i class="ri-camera-lens-fill"></i> <?php echo htmlspecialchars($gal_hero['eyebrow'] ?? 'Photo & Event Moments'); ?>
              </span>
            </div>
            <div class="dt-hindi-tagline mb-2"><?php echo htmlspecialchars($gal_hero['tagline'] ?? 'हमारी मिलिंग विरासत, खेत एवं शुद्ध उत्पाद'); ?></div>
            <h1 class="dt-section-title fs-1 mb-3">
              <span><?php echo htmlspecialchars($gal_title_1); ?></span> <br><span class="text-red"><?php echo htmlspecialchars($gal_title_2); ?></span>
            </h1>
            <p class="hero-desc mb-4">
              <?php echo htmlspecialchars($gal_hero['desc'] ?? 'Moments capturing our Agra milling facilities, MP farm harvests, dealer meets, and pure kitchen staples.'); ?>
            </p>
            <div>
              <a href="#gallery-grid" class="dt-btn dt-btn-primary dt-btn-shimmer">
                <span>View All Photos</span>
                <i class="ri-arrow-down-line"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ========================================================================
         MINIMALIST GALLERY: CATEGORY TABS + CARDS (DYNAMIC CMS SYNCED)
         ======================================================================== -->
    <section class="section-py bg-canvas" id="gallery-grid">
      <div class="dt-container">
        
        <!-- Category Filter Tabs -->
        <div class="text-center mb-5" data-aos="fade-up">
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <button class="dt-ecommerce-pill active gallery-filter-btn" data-category="all">
              <i class="ri-apps-2-line me-1"></i> All Photos
            </button>
            <button class="dt-ecommerce-pill gallery-filter-btn" data-category="facility">
              <i class="ti ti-building-factory-2 me-1"></i> Milling Facilities
            </button>
            <button class="dt-ecommerce-pill gallery-filter-btn" data-category="farms">
              <i class="ti ti-wheat me-1"></i> MP Farm Fields
            </button>
            <button class="dt-ecommerce-pill gallery-filter-btn" data-category="events">
              <i class="ti ti-calendar-event me-1"></i> Events & Meets
            </button>
            <button class="dt-ecommerce-pill gallery-filter-btn" data-category="products">
              <i class="ti ti-package me-1"></i> Products Range
            </button>
          </div>
        </div>

        <!-- Clean Cards in 3-Column Grid -->
        <div class="row g-4 justify-content-center" id="galleryContainer">
          
          <?php if (empty($gal_items)): ?>
            <div class="col-12 text-center text-muted py-5">
              <i class="ri-image-2-line fs-1 mb-2 d-block text-secondary"></i>
              <p>No gallery images uploaded yet. Admin can add them via Gallery CMS.</p>
            </div>
          <?php else: ?>
            <?php 
              $cat_labels = [
                  'facility' => 'Milling Facilities',
                  'farms' => 'MP Farm Fields',
                  'events' => 'Events & Meets',
                  'products' => 'Products Range'
              ];
              foreach ($gal_items as $index => $item): 
              $delay = ($index % 3) * 50;
              $cat_key = $item['category'] ?? 'all';
              $cat_name = $cat_labels[$cat_key] ?? 'Gallery';
            ?>
            <div class="col-lg-4 col-md-6 gallery-item" data-category="<?php echo htmlspecialchars($cat_key); ?>" data-aos="fade-up" data-aos-delay="<?php echo $delay; ?>">
              <article class="dt-gallery-card h-100 overflow-hidden position-relative rounded-4 shadow" style="cursor: pointer; aspect-ratio: 3/4; background: #111;" onclick="openLightbox('<?php echo htmlspecialchars($item['image'] ?? ''); ?>')">
                <?php if (!empty($item['image'])): ?>
                  <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="Gallery Image" class="w-100 h-100 object-fit-cover dt-gallery-img" style="transition: transform 0.6s cubic-bezier(0.16, 1, 0.3, 1); opacity: 0.85;">
                <?php else: ?>
                  <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark text-white-50"><i class="ti ti-camera fs-1"></i></div>
                <?php endif; ?>
                
                <div class="position-absolute bottom-0 start-0 w-100 p-4 p-md-4 dt-gallery-overlay d-flex flex-column justify-content-end" style="background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0) 100%); height: 65%; transition: 0.4s ease; z-index: 2;">
                  <div class="fw-bold text-uppercase mb-2" style="font-size: 0.75rem; letter-spacing: 1px; color: var(--dt-gold); text-shadow: 0 2px 4px rgba(0,0,0,0.8);"><?php echo htmlspecialchars($cat_name); ?></div>
                  <h3 class="text-white fs-5 mb-0" style="text-shadow: 0 2px 6px rgba(0,0,0,0.8); line-height: 1.3;"><?php echo htmlspecialchars($item['title'] ?? ''); ?></h3>
                </div>
                
                <div class="position-absolute top-50 start-50 translate-middle opacity-0 hover-zoom-icon" style="transition: 0.3s cubic-bezier(0.16, 1, 0.3, 1); z-index: 5; transform: translate(-50%, -50%) scale(0.8);">
                  <i class="ri-zoom-in-line text-white" style="font-size: 3rem; filter: drop-shadow(0 4px 12px rgba(0,0,0,0.6));"></i>
                </div>
              </article>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
          
        </div>

      </div>
    </section>

    <!-- Lightbox Modal -->
    <div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-fullscreen">
        <div class="modal-content bg-transparent border-0" style="background: rgba(10, 8, 7, 0.98) !important; backdrop-filter: blur(15px);">
          
          <!-- BIG VISIBLE CROSS BUTTON -->
          <button type="button" class="btn position-absolute top-0 end-0 m-3 m-md-4 rounded-circle d-flex align-items-center justify-content-center shadow-lg lightbox-btn" data-bs-dismiss="modal" style="width: 56px; height: 56px; background: rgba(255,255,255,0.15); color: #fff; border: 1px solid rgba(255,255,255,0.3); z-index: 1070; backdrop-filter: blur(4px); transition: 0.3s;">
            <i class="ri-close-large-line fs-3"></i>
          </button>
          
          <div class="modal-body d-flex flex-column align-items-center justify-content-center p-0 position-relative h-100">
            <!-- Slider Controls (Fixed to absolute left/right edges) -->
            <button onclick="prevLightbox()" class="btn position-absolute top-50 start-0 translate-middle-y ms-3 ms-md-5 rounded-circle d-flex align-items-center justify-content-center shadow lightbox-btn" style="width: 56px; height: 56px; background: rgba(255,255,255,0.15); color: #fff; border: 1px solid rgba(255,255,255,0.3); z-index: 1060; backdrop-filter: blur(4px); transition: 0.3s;">
              <i class="ri-arrow-left-s-line fs-2"></i>
            </button>
            <button onclick="nextLightbox()" class="btn position-absolute top-50 end-0 translate-middle-y me-3 me-md-5 rounded-circle d-flex align-items-center justify-content-center shadow lightbox-btn" style="width: 56px; height: 56px; background: rgba(255,255,255,0.15); color: #fff; border: 1px solid rgba(255,255,255,0.3); z-index: 1060; backdrop-filter: blur(4px); transition: 0.3s;">
              <i class="ri-arrow-right-s-line fs-2"></i>
            </button>
            
            <img id="lightboxImg" src="" alt="Gallery Preview" class="img-fluid rounded shadow-lg" style="max-height: 80vh; max-width: 90vw; object-fit: contain;">
            
            <div class="text-center mt-4 px-4">
              <h4 id="lightboxTitle" class="text-white mb-0 fw-bold" style="letter-spacing: 0.5px; text-shadow: 0 2px 8px rgba(0,0,0,0.8);"></h4>
            </div>
          </div>
        </div>
      </div>
    </div>
    <style>
      .lightbox-btn:hover { background: rgba(255,255,255,0.3) !important; color: #fff !important; }
      body.modal-open { padding-right: 0 !important; overflow: hidden !important; }
      #galleryLightbox { overflow: hidden !important; }
      #galleryLightbox .modal-body { overflow: hidden !important; }
    </style>

    <script>
      const galleryData = [
        <?php foreach($gal_items as $item): if(!empty($item['image'])): ?>
        { img: '<?php echo htmlspecialchars($item['image']); ?>', title: '<?php echo htmlspecialchars(addslashes($item['title'] ?? '')); ?>' },
        <?php endif; endforeach; ?>
      ];
      
      let currentLightboxIndex = 0;
      let lightboxModal = null;

      function openLightbox(imgUrl) {
        if (!imgUrl || galleryData.length === 0) return;
        const idx = galleryData.findIndex(item => item.img === imgUrl);
        if (idx === -1) return;
        currentLightboxIndex = idx;
        
        updateLightbox();
        
        if (!lightboxModal) {
          lightboxModal = new bootstrap.Modal(document.getElementById('galleryLightbox'));
        }
        lightboxModal.show();
      }

      function updateLightbox() {
        const data = galleryData[currentLightboxIndex];
        document.getElementById('lightboxImg').src = data.img;
        document.getElementById('lightboxTitle').textContent = data.title;
      }

      function nextLightbox() {
        if (galleryData.length === 0) return;
        currentLightboxIndex = (currentLightboxIndex + 1) % galleryData.length;
        updateLightbox();
      }

      function prevLightbox() {
        if (galleryData.length === 0) return;
        currentLightboxIndex = (currentLightboxIndex - 1 + galleryData.length) % galleryData.length;
        updateLightbox();
      }
    </script>

    <!-- ========================================================================
         MASTER UNIVERSAL ORDER CTA BANNER (Synchronized Globally)
         ======================================================================== -->
    <?php include 'includes/cta-banner.php'; ?>
  </main>

  <!-- ========================================================================
       GLOBAL MASTER FOOTER (Consistent Across All 11 Pages)
       ======================================================================== -->

<?php
include 'includes/footer.php';
?>