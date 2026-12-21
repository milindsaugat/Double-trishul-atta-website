<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — CONTACT PAGE DIRECT CMS
 * 100% Direct On-Page Editable Fields Styled Exactly Like Frontend Sections (Zero Popups / Modals)
 * Full Dynamic MySQL Synchronization + Interactive Image Upload Dropzones & Instant Storage Management
 */
require_once __DIR__ . '/../includes/db.php';

$admin_title = "Double Trishul Foods — Contact Us CMS Direct Editor";
$admin_current = 'contact-cms.php';

// 1. Helper to fetch JSON setting with default fallback
function get_contact_setting($key, $default) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        return ($dec !== null) ? $dec : $row['setting_value'];
    }
    return $default;
}

// 2. Load all Contact Us section data
$contact_hero = get_contact_setting('contact_sec_hero', [
    'eyebrow' => 'Agra Head Office & Manufacturing',
    'tagline' => 'हमसे जुड़ें — आपकी सेवा में सदैव तत्पर',
    'title_1' => 'GET IN TOUCH',
    'title_2' => 'WITH OUR TEAM.',
    'desc' => 'Choose your preferred method to get in touch with our team. Whether for household supply, dealership inquiry, or facility visit, we are here to assist you.',
    'btn_text' => 'View Contact Methods',
    'btn_url' => '#contact-channels',
    'bg' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
]);

$contact_channels = get_contact_setting('contact_sec_channels', [
    'eyebrow' => 'Direct Assistance Channels',
    'title_1' => 'CHOOSE YOUR PREFERRED',
    'title_2' => 'SUPPORT',
    'tagline' => 'Choose your preferred method to get in touch with our team',
    'c1_icon' => 'ri-phone-fill',
    'c1_title' => 'Phone Support',
    'c1_phone1' => '+919319143401',
    'c1_phone2' => '18008916864 (Toll-Free)',
    'c1_badge' => '24/7 Available',
    'c1_btn_text' => 'Call Now',
    'c1_btn_url' => 'tel:+919319143401',
    
    'c2_icon' => 'ri-mail-fill',
    'c2_title' => 'Email Support',
    'c2_email1' => 'support@doubletrishulatta.com',
    'c2_email2' => 'Info@Doubletrishul.com',
    'c2_badge' => 'Response within 24 hours',
    'c2_btn_text' => 'Send Email',
    'c2_btn_url' => 'mailto:support@doubletrishulatta.com',

    'c3_icon' => 'ri-customer-service-2-fill',
    'c3_title' => 'Fast Inquiry Desk',
    'c3_phone' => '+91 93191 43401',
    'c3_sub' => 'Agra Direct Sales',
    'c3_badge' => 'Priority Support',
    'c3_btn_text' => 'Send Inquiry',
    'c3_btn_url' => '#inquiry-form-section',

    'c4_icon' => 'ri-map-pin-2-fill',
    'c4_title' => 'Visit Our Office',
    'c4_loc1' => 'Agra, Uttar Pradesh',
    'c4_loc2' => 'Multiple locations',
    'c4_badge' => 'Mon-Sun: 9AM - 7PM',
    'c4_btn_text' => 'View Locations',
    'c4_btn_url' => '#locations'
]);

$contact_facilities = get_contact_setting('contact_sec_facilities', [
    'eyebrow' => 'Physical Mill & Office Facilities',
    'title_1' => 'OUR AGRA',
    'title_2' => 'FACILITIES',
    'subtitle' => 'Visit us at any of our convenient locations across Agra',
    'u1_title' => 'Head Office - Unit 1(A)',
    'u1_badge' => 'Main Branch',
    'u1_address' => '11/39 B, Sitanagar, Rambagh, Agra, Uttar Pradesh 282006',
    'u1_phone' => '+919319143401',
    'u1_timings' => 'Mon-Sun: 9AM - 7PM',
    'u1_map_url' => 'https://maps.google.com/maps?q=11/39%20B%2C%20Sitanagar%2C%20Rambagh%2C%20Agra%2C%20Uttar%20Pradesh%20282006&t=&z=16&ie=UTF8&iwloc=&output=embed',

    'u2_title' => 'Manufacturing Unit - Unit 1(B)',
    'u2_badge' => 'Production',
    'u2_address' => 'Villega Bhagupur, Kuberpur, Firozabad Road, Agra 283202',
    'u2_phone' => '+919319145401',
    'u2_timings' => 'Mon-Fri: 8AM - 6PM',
    'u2_map_url' => 'https://maps.google.com/maps?q=Villega%20Bhagupur%2C%20Kuberpur%2C%20Firozabad%20Road%2C%20Agra%20283202&t=&z=16&ie=UTF8&iwloc=&output=embed'
]);

$contact_inquiry = get_contact_setting('contact_sec_inquiry', [
    'eyebrow' => 'Fast Response Desk',
    'title_1' => 'SEND US A DIRECT',
    'title_2' => 'MESSAGE',
    'tagline' => 'अपना संदेश हमें भेजें — त्वरित प्रतिक्रिया',
    'form_desc' => 'Reach out directly to our Agra distribution and household sales desk for quick orders or dealership queries.',
    'btn_text' => 'Submit Inquiry',
    'categories' => [
        'Household Fresh Chakki Atta Supply',
        'FMCG Wholesaler / Dealership Agra',
        'Hotel, Cloud Kitchen & Caterer Bulk Pack',
        'Product Quality Feedback & Lab Test'
    ]
]);

$contact_cta = get_global_cta();

include 'includes/header.php';
include 'includes/sidebar.php';
?>

  <style>
    /* ==========================================================================
       CONTACT CMS DIRECT INLINE EDITABLE STYLING (ZERO POPUPS + IMAGE DROPZONES)
       ========================================================================== */
    .dt-cms-section-nav {
      background: #FFFFFF;
      border-bottom: 2px solid rgba(200, 157, 66, 0.2);
      position: sticky;
      top: 60px;
      z-index: 850;
      padding: 0.65rem 1.5rem;
      display: flex;
      gap: 0.5rem;
      overflow-x: auto;
      white-space: nowrap;
      scrollbar-width: thin;
      box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .dt-cms-section-nav::-webkit-scrollbar {
      height: 4px;
    }
    .dt-cms-section-nav::-webkit-scrollbar-thumb {
      background: var(--dt-gold);
      border-radius: 4px;
    }
    .dt-cms-tab-btn {
      background: #FAF8F5;
      border: 1.5px dashed var(--dt-gold-border);
      border-radius: 50px;
      padding: 0.4rem 0.95rem;
      font-size: 0.8rem;
      font-weight: 700;
      color: #5C5248;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      cursor: pointer;
      transition: all 0.2s ease;
      text-decoration: none;
    }
    .dt-cms-tab-btn:hover {
      background: var(--dt-gold-light);
      color: var(--dt-gold-dark);
      border-color: var(--dt-gold);
    }
    .dt-cms-tab-btn.active {
      background: var(--dt-gold);
      color: #161311;
      border-color: var(--dt-gold);
      box-shadow: 0 4px 12px rgba(200, 157, 66, 0.25);
    }

    /* Tab Panes */
    .dt-cms-pane {
      display: none;
    }
    .dt-cms-pane.active {
      display: block;
    }

    /* CMS Section Box Wrapper */
    .dt-cms-section-box {
      background: #FFFFFF;
      border-radius: var(--radius-card);
      border: 1.5px dashed var(--dt-gold-border);
      padding: 1.75rem;
      margin-bottom: 2rem;
      box-shadow: var(--shadow-sm);
    }
    .dt-cms-section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 1rem;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1.5px dashed var(--dt-gold-border);
    }

    /* Direct Editable Card */
    .dt-direct-card {
      background: #FAF8F5;
      border-radius: 14px;
      border: 1.5px dashed var(--dt-gold-border);
      padding: 1.35rem;
      height: 100%;
      position: relative;
      transition: all 0.2s ease;
    }
    .dt-direct-card:hover {
      border-color: var(--dt-gold);
      background: #FFFFFF;
      box-shadow: 0 4px 16px rgba(200, 157, 66, 0.08);
    }

    /* Form Field Styles */
    .dt-cms-section-box .form-label,
    .dt-direct-card .form-label {
      font-size: 0.775rem;
      font-weight: 700;
      color: #3C352E;
      margin-bottom: 0.35rem;
      display: block;
    }
    .dt-cms-section-box .form-control,
    .dt-cms-section-box .form-select,
    .dt-direct-card .form-control,
    .dt-direct-card .form-select {
      border: 1.5px dashed var(--dt-gold-border);
      font-size: 0.85rem;
      padding: 0.5rem 0.85rem;
      border-radius: 8px;
      background: #FFFFFF;
      color: #1A1715;
    }
    .dt-cms-section-box .form-control:focus,
    .dt-direct-card .form-control:focus {
      border-color: var(--dt-red);
      background: #FFFFFF;
      box-shadow: 0 0 0 3px var(--dt-red-light);
    }

    /* Interactive Image Upload Dropzone */
    .dt-upload-box {
      border: 1.5px dashed rgba(200, 157, 66, 0.6);
      background: #FFFFFF;
      border-radius: 12px;
      padding: 0.85rem;
      text-align: center;
      position: relative;
      transition: all 0.2s ease;
      cursor: pointer;
    }
    .dt-upload-box:hover,
    .dt-upload-box.dragover {
      border-color: var(--dt-red);
      background: #FDF6E2;
    }
    .dt-upload-preview-wrap {
      width: 100%;
      height: 160px;
      border-radius: 8px;
      overflow: hidden;
      background: #F0EAE1;
      position: relative;
      margin-bottom: 0.65rem;
      border: 1px solid rgba(0,0,0,0.08);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .dt-upload-preview-img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
    }
    .dt-upload-preview-wrap:hover .dt-upload-preview-img {
      transform: scale(1.03);
    }
    .dt-upload-placeholder {
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: #966F1E;
      font-size: 0.775rem;
      font-weight: 600;
    }
    .dt-upload-placeholder i {
      font-size: 2.2rem;
      color: var(--dt-gold);
      margin-bottom: 0.25rem;
    }
    .dt-upload-actions {
      display: flex;
      gap: 0.5rem;
      justify-content: center;
      align-items: center;
    }
    .dt-btn-upload-trigger {
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.35rem 0.75rem;
      border-radius: 6px;
      background: var(--dt-gold-light);
      color: var(--dt-gold-dark);
      border: 1px solid var(--dt-gold);
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 4px;
      text-decoration: none;
    }
    .dt-btn-upload-trigger:hover {
      background: var(--dt-gold);
      color: #FFFFFF;
    }
    .dt-btn-img-remove {
      font-size: 0.75rem;
      font-weight: 700;
      padding: 0.35rem 0.65rem;
      border-radius: 6px;
      background: #FEE2E2;
      color: #DC2626;
      border: 1px solid #FCA5A5;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      gap: 3px;
    }
    .dt-btn-img-remove:hover {
      background: #DC2626;
      color: #FFFFFF;
    }
    .dt-upload-spinner {
      position: absolute;
      inset: 0;
      background: rgba(255, 255, 255, 0.85);
      display: none;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 6px;
      font-size: 0.75rem;
      font-weight: 700;
      color: var(--dt-red);
      z-index: 10;
      border-radius: 8px;
    }

    /* Floating Toast */
    .dt-cms-toast {
      position: fixed;
      bottom: 24px;
      right: 24px;
      z-index: 10500;
      background: #161311;
      color: #FFFFFF;
      border-left: 4px solid var(--dt-gold);
      padding: 0.85rem 1.35rem;
      border-radius: 12px;
      box-shadow: var(--shadow-lg);
      display: none;
      align-items: center;
      gap: 10px;
    }
  </style>

  <!-- ========================================================================
       MAIN ADMIN CONTENT AREA
       ======================================================================== -->
  <div class="dt-admin-main">
    
    <!-- Topbar Header -->
    <header class="dt-admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="dt-icon-btn d-lg-none" id="sidebarToggle">
          <i class="ri-menu-2-line"></i>
        </button>
        <div>
          <h4 class="mb-0" style="font-family: var(--font-display); font-size: 1.15rem; font-weight: 700; color: #1A1715;">
            📞 Contact Us Page — Direct CMS Editor
          </h4>
          <span style="font-size: 0.775rem; color: #7A7167;">Manage Head Office, Mill Facilities, Direct Support Channels, Google Maps & Inquiry Desks (Zero Modals).</span>
        </div>
      </div>

      <div class="dt-admin-top-actions">
        <a href="../contact.php" target="_blank" class="dt-action-btn" style="background: var(--dt-gold-light); color: var(--dt-gold-dark); border-color: var(--dt-gold);">
          <i class="ri-external-link-line"></i> View Live Contact Page ↗
        </a>
        <a href="index.php" class="dt-action-btn">
          <i class="ri-dashboard-3-line"></i> Dashboard
        </a>
      </div>
    </header>

    <!-- Sticky Horizontal Section Navigation -->
    <div class="dt-cms-section-nav">
      <button type="button" class="dt-cms-tab-btn active" data-target="pane-hero">
        <i class="ri-compass-3-line text-danger"></i> 1. Hero & Title Banner
      </button>
      <button type="button" class="dt-cms-tab-btn" data-target="pane-channels">
        <i class="ri-customer-service-2-line text-warning"></i> 2. 4 Support Channels
      </button>
      <button type="button" class="dt-cms-tab-btn" data-target="pane-facilities">
        <i class="ri-map-pin-2-line text-success"></i> 3. Agra Facilities & Maps
      </button>
      <button type="button" class="dt-cms-tab-btn" data-target="pane-inquiry">
        <i class="ri-mail-send-line text-primary"></i> 4. Fast Inquiry Desk
      </button>
      <button type="button" class="dt-cms-tab-btn" data-target="pane-cta">
        <i class="ri-truck-line text-danger"></i> 5. Wholesale Order CTA
      </button>
    </div>

    <!-- Main Content Body -->
    <main class="dt-admin-content">

      <!-- ====================================================================
           TAB 1: HERO SECTION & BANNER
           ==================================================================== -->
      <div class="dt-cms-pane active" id="pane-hero">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-compass-3-line"></i> Section 1</span>
              <h3 class="dt-admin-card-title mt-2">Contact Hero & Presentation Banner</h3>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactHero()">
              <i class="ri-save-line"></i> Save Hero Changes
            </button>
          </div>

          <div class="row g-4 align-items-start">
            <div class="col-lg-7">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Section Eyebrow Tag *</label>
                  <input type="text" class="form-control" id="ctHeroEyebrow" value="<?php echo htmlspecialchars($contact_hero['eyebrow'] ?? 'Agra Head Office & Manufacturing'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Hindi Tagline (हमसे जुड़ें...) *</label>
                  <input type="text" class="form-control" id="ctHeroTagline" value="<?php echo htmlspecialchars($contact_hero['tagline'] ?? 'हमसे जुड़ें — आपकी सेवा में सदैव तत्पर'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Headline Part 1 (Dark) *</label>
                  <input type="text" class="form-control" id="ctHeroTitle1" value="<?php echo htmlspecialchars($contact_hero['title_1'] ?? 'GET IN TOUCH'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Headline Part 2 (Red Accent) *</label>
                  <input type="text" class="form-control" id="ctHeroTitle2" value="<?php echo htmlspecialchars($contact_hero['title_2'] ?? 'WITH OUR TEAM.'); ?>" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Introductory Paragraph Description *</label>
                  <textarea class="form-control" id="ctHeroDesc" rows="3" required><?php echo htmlspecialchars($contact_hero['desc'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Call To Action Button Label *</label>
                  <input type="text" class="form-control" id="ctHeroBtnText" value="<?php echo htmlspecialchars($contact_hero['btn_text'] ?? 'View Contact Methods'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Button Target Anchor Link *</label>
                  <input type="text" class="form-control" id="ctHeroBtnUrl" value="<?php echo htmlspecialchars($contact_hero['btn_url'] ?? '#contact-channels'); ?>" required>
                </div>
              </div>
            </div>

            <!-- Hero Background Dropzone -->
            <div class="col-lg-5">
              <label class="form-label">Hero Background Image (Interactive Dropzone) *</label>
              <div class="dt-upload-box" onclick="triggerFileInput(this)">
                <div class="dt-upload-spinner"><div class="spinner-border spinner-border-sm text-danger"></div> Uploading...</div>
                <div class="dt-upload-preview-wrap">
                  <?php if (!empty($contact_hero['bg'])): ?>
                    <img src="<?php echo htmlspecialchars(admin_img_src($contact_hero['bg'])); ?>" class="dt-upload-preview-img" alt="Hero Bg Preview">
                  <?php else: ?>
                    <div class="dt-upload-placeholder">
                      <i class="ri-upload-cloud-2-line"></i>
                      <span>Click or Drag & Drop Image Here</span>
                    </div>
                  <?php endif; ?>
                </div>
                <input type="hidden" id="ctHeroBg" value="<?php echo htmlspecialchars($contact_hero['bg'] ?? ''); ?>">
                <input type="file" accept="image/*" class="dt-file-input" style="display:none;" onchange="handleImageUpload(this, 'ct_hero')">
                <div class="dt-upload-actions" onclick="event.stopPropagation();">
                  <button type="button" class="dt-btn-upload-trigger" onclick="triggerFileInput(this.closest('.dt-upload-box'))">
                    <i class="ri-image-add-line"></i> Choose / Replace Image
                  </button>
                  <button type="button" class="dt-btn-img-remove" onclick="clearUploadedImage(this)">
                    <i class="ri-close-line"></i> Remove
                  </button>
                </div>
              </div>
            </div>
          </div>

          <div class="text-end pt-3 mt-4 border-top">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactHero()">
              <i class="ri-save-line"></i> Save Section 1 Changes
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 2: 4 SUPPORT CHANNELS (DIRECT CARDS)
           ==================================================================== -->
      <div class="dt-cms-pane" id="pane-channels">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-customer-service-2-line"></i> Section 2</span>
              <h3 class="dt-admin-card-title mt-2">4 Direct Support Assistance Channels</h3>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactChannels()">
              <i class="ri-save-line"></i> Save Channels Changes
            </button>
          </div>

          <!-- ⭐ Master Global Brand Contact Strip (Universal Auto-Sync) -->
          <div class="p-3 mb-4 rounded-3 border" style="background: #FFFDF9; border: 2px dashed var(--dt-gold) !important;">
            <div class="d-flex align-items-center justify-content-between mb-2 flex-wrap gap-2">
              <div class="d-flex align-items-center gap-2">
                <span class="badge bg-danger"><i class="ri-global-line me-1"></i> Universal Contact Provider</span>
                <strong style="color: var(--dt-gold-dark); font-size: 0.9rem;">Master Brand Phone & Email Sync</strong>
              </div>
              <span class="badge bg-success-subtle text-success small fw-bold">⚡ Syncs Everywhere: Navbar, Footer, CTA Banners, Support Cards</span>
            </div>
            <p class="small text-muted mb-3" style="font-size: 0.8rem;">
              Changing the Master Phone or Email here will <strong>automatically update every single card on this page, the top navbar, master footer, and all CTA buttons across the entire website</strong>.
            </p>
            <div class="row g-3">
              <div class="col-md-4">
                <label class="form-label text-danger fw-bold">⭐ Master Primary Phone Hotline *</label>
                <input type="text" class="form-control fw-bold" id="ctMasterPhone" value="<?php echo htmlspecialchars($contact_channels['c1_phone1'] ?? '+91 93191 43401'); ?>" placeholder="Enter phone number" oninput="syncMasterPhone(this.value)" required style="border-color: var(--dt-red); background: #FFF5F5;">
              </div>
              <div class="col-md-4">
                <label class="form-label fw-bold">Toll-Free Helpline *</label>
                <input type="text" class="form-control" id="ctMasterTollFree" value="<?php echo htmlspecialchars($contact_channels['c1_phone2'] ?? '18008916864 (Toll-Free)'); ?>" oninput="syncMasterTollFree(this.value)">
              </div>
              <div class="col-md-4">
                <label class="form-label text-danger fw-bold">⭐ Master Support Email *</label>
                <input type="email" class="form-control fw-bold" id="ctMasterEmail" value="<?php echo htmlspecialchars($contact_channels['c2_email1'] ?? 'support@doubletrishulatta.com'); ?>" oninput="syncMasterEmail(this.value)" required style="border-color: var(--dt-red); background: #FFF5F5;">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="ri-facebook-circle-fill text-primary me-1"></i> Footer Follow Us — Facebook URL</label>
                <input type="url" class="form-control" id="ctFacebookUrl" value="<?php echo htmlspecialchars($contact_channels['facebook_url'] ?? 'https://www.facebook.com/DoubleTrishulAata/'); ?>" placeholder="https://www.facebook.com/DoubleTrishulAata/">
              </div>
              <div class="col-md-6">
                <label class="form-label fw-bold"><i class="ri-instagram-line text-danger me-1"></i> Footer Follow Us — Instagram URL</label>
                <input type="url" class="form-control" id="ctInstagramUrl" value="<?php echo htmlspecialchars($contact_channels['instagram_url'] ?? 'https://www.instagram.com/double_trishul/'); ?>" placeholder="https://www.instagram.com/double_trishul/">
              </div>
            </div>
          </div>

          <!-- Section Headings -->
          <div class="row g-3 mb-4 p-3 rounded bg-light border" style="border-color: #EFE9DB !important;">
            <div class="col-md-3">
              <label class="form-label">Section Eyebrow *</label>
              <input type="text" class="form-control" id="ctChanEyebrow" value="<?php echo htmlspecialchars($contact_channels['eyebrow'] ?? 'Direct Assistance Channels'); ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Title Line 1 (Dark) *</label>
              <input type="text" class="form-control" id="ctChanTitle1" value="<?php echo htmlspecialchars($contact_channels['title_1'] ?? 'CHOOSE YOUR PREFERRED'); ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Title Line 2 (Red) *</label>
              <input type="text" class="form-control" id="ctChanTitle2" value="<?php echo htmlspecialchars($contact_channels['title_2'] ?? 'SUPPORT'); ?>" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Hindi / Subtitle Description *</label>
              <input type="text" class="form-control" id="ctChanTagline" value="<?php echo htmlspecialchars($contact_channels['tagline'] ?? 'Choose your preferred method to get in touch with our team'); ?>" required>
            </div>
          </div>

          <!-- 4 Direct Editable Support Cards -->
          <div class="row g-4">
            
            <!-- Card 1: Phone Support -->
            <div class="col-lg-3 col-md-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-danger"><i class="ri-phone-fill me-1"></i> Channel #1</span>
                  <span class="small text-muted fw-bold">Phone Support</span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Card Title *</label>
                  <input type="text" class="form-control" id="ctC1Title" value="<?php echo htmlspecialchars($contact_channels['c1_title'] ?? 'Phone Support'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Direct Mobile Number *</label>
                  <input type="text" class="form-control" id="ctC1Phone1" value="<?php echo htmlspecialchars($contact_channels['c1_phone1'] ?? '+91 93191 43401'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Toll-Free / Secondary *</label>
                  <input type="text" class="form-control" id="ctC1Phone2" value="<?php echo htmlspecialchars($contact_channels['c1_phone2'] ?? '18008916864 (Toll-Free)'); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Status Badge Tag *</label>
                  <input type="text" class="form-control" id="ctC1Badge" value="<?php echo htmlspecialchars($contact_channels['c1_badge'] ?? '24/7 Available'); ?>">
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label">Btn Text</label>
                    <input type="text" class="form-control" id="ctC1BtnText" value="<?php echo htmlspecialchars($contact_channels['c1_btn_text'] ?? 'Call Now'); ?>">
                  </div>
                  <div class="col-6">
                    <label class="form-label">Btn Link</label>
                    <input type="text" class="form-control" id="ctC1BtnUrl" value="<?php echo htmlspecialchars($contact_channels['c1_btn_url'] ?? 'tel:+919319143401'); ?>">
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 2: Email Support -->
            <div class="col-lg-3 col-md-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-warning text-dark"><i class="ri-mail-fill me-1"></i> Channel #2</span>
                  <span class="small text-muted fw-bold">Email Support</span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Card Title *</label>
                  <input type="text" class="form-control" id="ctC2Title" value="<?php echo htmlspecialchars($contact_channels['c2_title'] ?? 'Email Support'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Support Email *</label>
                  <input type="email" class="form-control" id="ctC2Email1" value="<?php echo htmlspecialchars($contact_channels['c2_email1'] ?? 'support@doubletrishulatta.com'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">General Info Email *</label>
                  <input type="email" class="form-control" id="ctC2Email2" value="<?php echo htmlspecialchars($contact_channels['c2_email2'] ?? 'Info@Doubletrishul.com'); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Status Badge Tag *</label>
                  <input type="text" class="form-control" id="ctC2Badge" value="<?php echo htmlspecialchars($contact_channels['c2_badge'] ?? 'Response within 24 hours'); ?>">
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label">Btn Text</label>
                    <input type="text" class="form-control" id="ctC2BtnText" value="<?php echo htmlspecialchars($contact_channels['c2_btn_text'] ?? 'Send Email'); ?>">
                  </div>
                  <div class="col-6">
                    <label class="form-label">Btn Link</label>
                    <input type="text" class="form-control" id="ctC2BtnUrl" value="<?php echo htmlspecialchars($contact_channels['c2_btn_url'] ?? 'mailto:support@doubletrishulatta.com'); ?>">
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 3: Fast Inquiry Desk -->
            <div class="col-lg-3 col-md-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-danger"><i class="ri-customer-service-2-fill me-1"></i> Channel #3</span>
                  <span class="small text-muted fw-bold">Inquiry Desk</span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Card Title *</label>
                  <input type="text" class="form-control" id="ctC3Title" value="<?php echo htmlspecialchars($contact_channels['c3_title'] ?? 'Fast Inquiry Desk'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Sales Hotline *</label>
                  <input type="text" class="form-control" id="ctC3Phone" value="<?php echo htmlspecialchars($contact_channels['c3_phone'] ?? '+91 93191 43401'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Subtitle / Focus Desk *</label>
                  <input type="text" class="form-control" id="ctC3Sub" value="<?php echo htmlspecialchars($contact_channels['c3_sub'] ?? 'Agra Direct Sales'); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Status Badge Tag *</label>
                  <input type="text" class="form-control" id="ctC3Badge" value="<?php echo htmlspecialchars($contact_channels['c3_badge'] ?? 'Priority Support'); ?>">
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label">Btn Text</label>
                    <input type="text" class="form-control" id="ctC3BtnText" value="<?php echo htmlspecialchars($contact_channels['c3_btn_text'] ?? 'Send Inquiry'); ?>">
                  </div>
                  <div class="col-6">
                    <label class="form-label">Btn Link</label>
                    <input type="text" class="form-control" id="ctC3BtnUrl" value="<?php echo htmlspecialchars($contact_channels['c3_btn_url'] ?? '#inquiry-form-section'); ?>">
                  </div>
                </div>
              </div>
            </div>

            <!-- Card 4: Visit Our Office -->
            <div class="col-lg-3 col-md-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-secondary"><i class="ri-map-pin-2-fill me-1"></i> Channel #4</span>
                  <span class="small text-muted fw-bold">Office Visit</span>
                </div>
                <div class="mb-2">
                  <label class="form-label">Card Title *</label>
                  <input type="text" class="form-control" id="ctC4Title" value="<?php echo htmlspecialchars($contact_channels['c4_title'] ?? 'Visit Our Office'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">City & State *</label>
                  <input type="text" class="form-control" id="ctC4Loc1" value="<?php echo htmlspecialchars($contact_channels['c4_loc1'] ?? 'Agra, Uttar Pradesh'); ?>" required>
                </div>
                <div class="mb-2">
                  <label class="form-label">Locations Tag *</label>
                  <input type="text" class="form-control" id="ctC4Loc2" value="<?php echo htmlspecialchars($contact_channels['c4_loc2'] ?? 'Multiple locations'); ?>">
                </div>
                <div class="mb-2">
                  <label class="form-label">Operating Hours Badge *</label>
                  <input type="text" class="form-control" id="ctC4Badge" value="<?php echo htmlspecialchars($contact_channels['c4_badge'] ?? 'Mon-Sun: 9AM - 7PM'); ?>">
                </div>
                <div class="row g-2">
                  <div class="col-6">
                    <label class="form-label">Btn Text</label>
                    <input type="text" class="form-control" id="ctC4BtnText" value="<?php echo htmlspecialchars($contact_channels['c4_btn_text'] ?? 'View Locations'); ?>">
                  </div>
                  <div class="col-6">
                    <label class="form-label">Btn Link</label>
                    <input type="text" class="form-control" id="ctC4BtnUrl" value="<?php echo htmlspecialchars($contact_channels['c4_btn_url'] ?? '#locations'); ?>">
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="text-end pt-3 mt-4 border-top">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactChannels()">
              <i class="ri-save-line"></i> Save Section 2 Changes
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 3: AGRA FACILITIES & INTERACTIVE GOOGLE MAPS
           ==================================================================== -->
      <div class="dt-cms-pane" id="pane-facilities">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-map-pin-2-line"></i> Section 3</span>
              <h3 class="dt-admin-card-title mt-2">Agra Mill Facilities & Interactive Google Maps</h3>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactFacilities()">
              <i class="ri-save-line"></i> Save Facilities Changes
            </button>
          </div>

          <!-- Section Headings -->
          <div class="row g-3 mb-4 p-3 rounded bg-light border" style="border-color: #EFE9DB !important;">
            <div class="col-md-4">
              <label class="form-label">Section Eyebrow *</label>
              <input type="text" class="form-control" id="ctFacEyebrow" value="<?php echo htmlspecialchars($contact_facilities['eyebrow'] ?? 'Physical Mill & Office Facilities'); ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Title Line 1 (Dark) *</label>
              <input type="text" class="form-control" id="ctFacTitle1" value="<?php echo htmlspecialchars($contact_facilities['title_1'] ?? 'OUR AGRA'); ?>" required>
            </div>
            <div class="col-md-4">
              <label class="form-label">Title Line 2 (Red) *</label>
              <input type="text" class="form-control" id="ctFacTitle2" value="<?php echo htmlspecialchars($contact_facilities['title_2'] ?? 'FACILITIES'); ?>" required>
            </div>
            <div class="col-12">
              <label class="form-label">Subtitle Description *</label>
              <input type="text" class="form-control" id="ctFacSubtitle" value="<?php echo htmlspecialchars($contact_facilities['subtitle'] ?? 'Visit us at any of our convenient locations across Agra'); ?>" required>
            </div>
          </div>

          <!-- 2 Facilities Grid -->
          <div class="row g-4">
            
            <!-- Facility 1: Unit 1(A) Rambagh Head Office -->
            <div class="col-lg-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-danger"><i class="ri-map-pin-fill me-1"></i> Facility 1</span>
                  <span class="badge bg-dark text-white">Main Branch (Rambagh)</span>
                </div>
                <div class="row g-3">
                  <div class="col-md-8">
                    <label class="form-label">Unit Title *</label>
                    <input type="text" class="form-control" id="ctU1Title" value="<?php echo htmlspecialchars($contact_facilities['u1_title'] ?? 'Head Office - Unit 1(A)'); ?>" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Badge Tag *</label>
                    <input type="text" class="form-control" id="ctU1Badge" value="<?php echo htmlspecialchars($contact_facilities['u1_badge'] ?? 'Main Branch'); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Full Postal Address *</label>
                    <textarea class="form-control" id="ctU1Address" rows="2" required><?php echo htmlspecialchars($contact_facilities['u1_address'] ?? '11/39 B, Sitanagar, Rambagh, Agra, Uttar Pradesh 282006'); ?></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Phone Hotline *</label>
                    <input type="text" class="form-control" id="ctU1Phone" value="<?php echo htmlspecialchars($contact_facilities['u1_phone'] ?? '+919319143401'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Working Hours *</label>
                    <input type="text" class="form-control" id="ctU1Timings" value="<?php echo htmlspecialchars($contact_facilities['u1_timings'] ?? 'Mon-Sun: 9AM - 7PM'); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Google Maps Embed URL *</label>
                    <input type="text" class="form-control font-monospace" id="ctU1MapUrl" value="<?php echo htmlspecialchars($contact_facilities['u1_map_url'] ?? ''); ?>" placeholder="https://maps.google.com/maps?q=...&output=embed" required>
                  </div>
                </div>
              </div>
            </div>

            <!-- Facility 2: Unit 1(B) Kuberpur Manufacturing -->
            <div class="col-lg-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-danger"><i class="ri-building-fill me-1"></i> Facility 2</span>
                  <span class="badge bg-dark text-white">Production (Kuberpur)</span>
                </div>
                <div class="row g-3">
                  <div class="col-md-8">
                    <label class="form-label">Unit Title *</label>
                    <input type="text" class="form-control" id="ctU2Title" value="<?php echo htmlspecialchars($contact_facilities['u2_title'] ?? 'Manufacturing Unit - Unit 1(B)'); ?>" required>
                  </div>
                  <div class="col-md-4">
                    <label class="form-label">Badge Tag *</label>
                    <input type="text" class="form-control" id="ctU2Badge" value="<?php echo htmlspecialchars($contact_facilities['u2_badge'] ?? 'Production'); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Full Postal Address *</label>
                    <textarea class="form-control" id="ctU2Address" rows="2" required><?php echo htmlspecialchars($contact_facilities['u2_address'] ?? 'Villega Bhagupur, Kuberpur, Firozabad Road, Agra 283202'); ?></textarea>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Phone Hotline *</label>
                    <input type="text" class="form-control" id="ctU2Phone" value="<?php echo htmlspecialchars($contact_facilities['u2_phone'] ?? '+919319145401'); ?>" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Working Hours *</label>
                    <input type="text" class="form-control" id="ctU2Timings" value="<?php echo htmlspecialchars($contact_facilities['u2_timings'] ?? 'Mon-Fri: 8AM - 6PM'); ?>" required>
                  </div>
                  <div class="col-12">
                    <label class="form-label">Google Maps Embed URL *</label>
                    <input type="text" class="form-control font-monospace" id="ctU2MapUrl" value="<?php echo htmlspecialchars($contact_facilities['u2_map_url'] ?? ''); ?>" placeholder="https://maps.google.com/maps?q=...&output=embed" required>
                  </div>
                </div>
              </div>
            </div>

          </div>

          <div class="text-end pt-3 mt-4 border-top">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactFacilities()">
              <i class="ri-save-line"></i> Save Section 3 Changes
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 4: FAST INQUIRY MESSAGE DESK
           ==================================================================== -->
      <div class="dt-cms-pane" id="pane-inquiry">
        <div class="dt-cms-section-box">
          <div class="dt-cms-section-header">
            <div>
              <span class="dt-badge is-sortex"><i class="ri-mail-send-line"></i> Section 4</span>
              <h3 class="dt-admin-card-title mt-2">Fast Response Direct Message Desk</h3>
            </div>
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactInquiry()">
              <i class="ri-save-line"></i> Save Inquiry Form Changes
            </button>
          </div>

          <div class="row g-4 align-items-start">
            <div class="col-lg-6">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label">Section Eyebrow *</label>
                  <input type="text" class="form-control" id="ctInqEyebrow" value="<?php echo htmlspecialchars($contact_inquiry['eyebrow'] ?? 'Fast Response Desk'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Hindi Tagline (अपना संदेश...) *</label>
                  <input type="text" class="form-control" id="ctInqTagline" value="<?php echo htmlspecialchars($contact_inquiry['tagline'] ?? 'अपना संदेश हमें भेजें — त्वरित प्रतिक्रिया'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Title Line 1 (Dark) *</label>
                  <input type="text" class="form-control" id="ctInqTitle1" value="<?php echo htmlspecialchars($contact_inquiry['title_1'] ?? 'SEND US A DIRECT'); ?>" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Title Line 2 (Red) *</label>
                  <input type="text" class="form-control" id="ctInqTitle2" value="<?php echo htmlspecialchars($contact_inquiry['title_2'] ?? 'MESSAGE'); ?>" required>
                </div>
                <div class="col-12">
                  <label class="form-label">Form Intro / Description *</label>
                  <textarea class="form-control" id="ctInqDesc" rows="2"><?php echo htmlspecialchars($contact_inquiry['form_desc'] ?? ''); ?></textarea>
                </div>
                <div class="col-md-6">
                  <label class="form-label">Submit Button Label *</label>
                  <input type="text" class="form-control" id="ctInqBtnText" value="<?php echo htmlspecialchars($contact_inquiry['btn_text'] ?? 'Submit Inquiry'); ?>" required>
                </div>
              </div>
            </div>

            <!-- Inquiry Categories List (Direct Copy-Paste / Array) -->
            <div class="col-lg-6">
              <div class="dt-direct-card">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                  <span class="badge bg-primary"><i class="ri-list-check me-1"></i> Dropdown Options</span>
                  <strong class="text-dark">Inquiry Categories List</strong>
                </div>
                <label class="form-label">Paste Categories (One option per line) *</label>
                <textarea 
                  class="form-control font-monospace" 
                  id="ctInqCategories" 
                  rows="7" 
                  placeholder="Household Fresh Chakki Atta Supply&#10;FMCG Wholesaler / Dealership Agra&#10;Hotel, Cloud Kitchen & Caterer Bulk Pack&#10;Product Quality Feedback & Lab Test"
                  style="font-size: 0.85rem; line-height: 1.6;"
                ><?php 
                  $cats = $contact_inquiry['categories'] ?? [];
                  echo htmlspecialchars(implode("\n", $cats));
                ?></textarea>
                <span class="text-muted small mt-2 d-block" style="font-size: 0.725rem;">
                  💡 These categories will appear in the "Inquiry Category *" dropdown on the frontend contact form.
                </span>
              </div>
            </div>

          </div>

          <div class="text-end pt-3 mt-4 border-top">
            <button type="button" class="dt-action-btn" style="background: var(--dt-red); color: #FFF; border-color: var(--dt-red);" onclick="saveContactInquiry()">
              <i class="ri-save-line"></i> Save Section 4 Changes
            </button>
          </div>
        </div>
      </div>

      <!-- ====================================================================
           TAB 5: GLOBAL UNIVERSAL CTA BANNER
           ==================================================================== -->
      <div class="dt-cms-pane" id="pane-cta">
        <?php include __DIR__ . '/includes/global-cta-editor.php'; ?>
      </div>

    </main>

  <!-- Toast Notification Feedback (Zero Popups) -->
  <div class="dt-cms-toast" id="cmsToast">
    <i class="ri-checkbox-circle-fill" style="color: #22C55E; font-size: 1.3rem;"></i>
    <div>
      <strong id="toastTitle">Changes Saved!</strong>
      <div style="font-size: 0.75rem; color: #BDB7AB;" id="toastDesc">Content synced to MySQL database.</div>
    </div>
  </div>

  <script>
    // Toast Feedback (Zero Modal Dialogs / Zero Popups)
    function showToast(title, desc, type = 'success') {
      const el = document.getElementById('cmsToast');
      if (!el) return;
      const icon = el.querySelector('i');
      document.getElementById('toastTitle').textContent = title;
      document.getElementById('toastDesc').textContent = desc || 'Saved to MySQL database.';
      if (type === 'error') {
        el.style.borderLeftColor = '#EF4444';
        if (icon) {
          icon.className = 'ri-error-warning-fill';
          icon.style.color = '#EF4444';
        }
      } else {
        el.style.borderLeftColor = 'var(--dt-gold)';
        if (icon) {
          icon.className = 'ri-checkbox-circle-fill';
          icon.style.color = '#22C55E';
        }
      }
      el.style.display = 'flex';
      setTimeout(() => { el.style.display = 'none'; }, 3500);
    }

    // Generic AJAX Setting Saver
    async function saveCmsSetting(key, value, description, silent = false) {
      try {
        const res = await fetch('api/manage-content.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            action: 'save_setting',
            key: key,
            value: value,
            description: description || 'Contact Us CMS Section'
          })
        });
        const data = await res.json();
        if (data.success) {
          if (!silent) showToast('Saved Successfully!', `Updated ${description} in database.`);
          return true;
        } else {
          if (!silent) showToast('Save Failed', data.message || 'Error saving to database.', 'error');
          return false;
        }
      } catch (err) {
        if (!silent) showToast('Network Error', err.message, 'error');
        return false;
      }
    }

    // Interactive Image Upload & Physical Storage Management
    function triggerFileInput(box) {
      const input = box.querySelector('.dt-file-input');
      if (input) input.click();
    }

    async function handleImageUpload(inputEl, prefix = 'ct_img') {
      const file = inputEl.files[0];
      if (!file) return;

      const uploadBox = inputEl.closest('.dt-upload-box');
      const hiddenInput = uploadBox.querySelector('input[type="hidden"]');
      const previewWrap = uploadBox.querySelector('.dt-upload-preview-wrap');
      const spinner = uploadBox.querySelector('.dt-upload-spinner');
      const oldImgPath = hiddenInput ? hiddenInput.value : '';

      if (spinner) spinner.style.display = 'flex';

      const formData = new FormData();
      formData.append('image', file);
      formData.append('prefix', prefix);
      if (oldImgPath) formData.append('old_image', oldImgPath);

      try {
        const res = await fetch('api/upload.php', {
          method: 'POST',
          body: formData
        });
        const data = await res.json();
        if (data.success) {
          if (hiddenInput) hiddenInput.value = data.url;
          const previewSrc = (data.url.startsWith('http') || data.url.startsWith('../') || data.url.startsWith('data:')) ? data.url : ('../' + data.url.replace(/^\/+/, ''));
          previewWrap.innerHTML = `<img src="${previewSrc}?t=${Date.now()}" class="dt-upload-preview-img" alt="Preview">`;
          showToast('Image Uploaded!', 'New image saved & preview updated.');

          if (prefix === 'ct_hero') {
            await saveContactHero(true);
          }
        } else {
          showToast('Upload Failed', data.message || 'Unknown error', 'error');
        }
      } catch (err) {
        showToast('Network Error', 'Network error while uploading image.', 'error');
      } finally {
        if (spinner) spinner.style.display = 'none';
        inputEl.value = '';
      }
    }

    async function clearUploadedImage(btn) {
      const uploadBox = btn.closest('.dt-upload-box');
      const hiddenInput = uploadBox.querySelector('input[type="hidden"]');
      const previewWrap = uploadBox.querySelector('.dt-upload-preview-wrap');
      const currentPath = hiddenInput ? hiddenInput.value : '';

      if (currentPath && currentPath.includes('uploads/')) {
        try {
          await fetch('api/upload.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'delete_image', file_path: currentPath })
          });
        } catch (e) {
          console.error(e);
        }
      }

      if (hiddenInput) hiddenInput.value = '';
      previewWrap.innerHTML = `
        <div class="dt-upload-placeholder">
          <i class="ri-upload-cloud-2-line"></i>
          <span>Click or Drag & Drop Image Here</span>
        </div>
      `;
      showToast('Image Cleared', 'Image reference removed.');
    }

    // Horizontal Section Tab Switching (Preserves DOM state)
    document.querySelectorAll('.dt-cms-tab-btn').forEach(btn => {
      btn.addEventListener('click', () => {
        const targetId = btn.getAttribute('data-target');
        document.querySelectorAll('.dt-cms-tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.dt-cms-pane').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        const targetPane = document.getElementById(targetId);
        if (targetPane) targetPane.classList.add('active');
      });
    });

    // Check URL parameter for tab anchor
    const urlParams = new URLSearchParams(window.location.search);
    const secParam = urlParams.get('sec');
    if (secParam) {
      const matchBtn = document.querySelector(`.dt-cms-tab-btn[data-target="${secParam}"]`);
      if (matchBtn) matchBtn.click();
    }

    // Real-Time Master Sync Helpers
    function syncMasterPhone(val) {
      const clean = val.replace(/[^\d\+]/g, '');
      const elMaster = document.getElementById('ctMasterPhone');
      const elC1 = document.getElementById('ctC1Phone1');
      const elC1Url = document.getElementById('ctC1BtnUrl');
      const elC3 = document.getElementById('ctC3Phone');
      const elU1 = document.getElementById('ctU1Phone');
      const elCtaUrl = document.getElementById('ctCtaBtn2Url');
      const elCtaText = document.getElementById('ctCtaBtn2Text');

      if (elMaster && elMaster.value !== val) elMaster.value = val;
      if (elC1) elC1.value = val;
      if (elC1Url) elC1Url.value = 'tel:' + clean;
      if (elC3) elC3.value = val;
      if (elU1) elU1.value = val;
      if (elCtaUrl) elCtaUrl.value = 'tel:' + clean;
      if (elCtaText) elCtaText.value = 'Call ' + val;
    }

    function syncMasterEmail(val) {
      const elMaster = document.getElementById('ctMasterEmail');
      const elC2 = document.getElementById('ctC2Email1');
      const elC2Url = document.getElementById('ctC2BtnUrl');
      if (elMaster && elMaster.value !== val) elMaster.value = val;
      if (elC2) elC2.value = val;
      if (elC2Url) elC2Url.value = 'mailto:' + val.trim();
    }

    function syncMasterTollFree(val) {
      const elMaster = document.getElementById('ctMasterTollFree');
      const elC1_2 = document.getElementById('ctC1Phone2');
      if (elMaster && elMaster.value !== val) elMaster.value = val;
      if (elC1_2) elC1_2.value = val;
    }

    // ==========================================================================
    // 1. SAVE HERO
    // ==========================================================================
    async function saveContactHero(silent = false) {
      const data = {
        eyebrow: document.getElementById('ctHeroEyebrow').value.trim(),
        tagline: document.getElementById('ctHeroTagline').value.trim(),
        title_1: document.getElementById('ctHeroTitle1').value.trim(),
        title_2: document.getElementById('ctHeroTitle2').value.trim(),
        desc: document.getElementById('ctHeroDesc').value.trim(),
        btn_text: document.getElementById('ctHeroBtnText').value.trim(),
        btn_url: document.getElementById('ctHeroBtnUrl').value.trim(),
        bg: document.getElementById('ctHeroBg').value.trim()
      };
      await saveCmsSetting('contact_sec_hero', data, 'Contact Hero Banner', silent);
    }

    // ==========================================================================
    // 2. SAVE SUPPORT CHANNELS
    // ==========================================================================
    async function saveContactChannels(silent = false) {
      const masterPhone = document.getElementById('ctMasterPhone').value.trim();
      const masterEmail = document.getElementById('ctMasterEmail').value.trim();
      const masterToll = document.getElementById('ctMasterTollFree').value.trim();
      const facebookUrl = document.getElementById('ctFacebookUrl') ? document.getElementById('ctFacebookUrl').value.trim() : 'https://www.facebook.com/DoubleTrishulAata/';
      const instagramUrl = document.getElementById('ctInstagramUrl') ? document.getElementById('ctInstagramUrl').value.trim() : 'https://www.instagram.com/double_trishul/';

      const data = {
        master_phone: masterPhone,
        master_email: masterEmail,
        master_tollfree: masterToll,
        facebook_url: facebookUrl,
        instagram_url: instagramUrl,
        eyebrow: document.getElementById('ctChanEyebrow').value.trim(),
        title_1: document.getElementById('ctChanTitle1').value.trim(),
        title_2: document.getElementById('ctChanTitle2').value.trim(),
        tagline: document.getElementById('ctChanTagline').value.trim(),
        
        c1_icon: 'ri-phone-fill',
        c1_title: document.getElementById('ctC1Title').value.trim(),
        c1_phone1: document.getElementById('ctC1Phone1').value.trim() || masterPhone,
        c1_phone2: document.getElementById('ctC1Phone2').value.trim() || masterToll,
        c1_badge: document.getElementById('ctC1Badge').value.trim(),
        c1_btn_text: document.getElementById('ctC1BtnText').value.trim(),
        c1_btn_url: document.getElementById('ctC1BtnUrl').value.trim() || ('tel:' + masterPhone.replace(/[^\d\+]/g, '')),

        c2_icon: 'ri-mail-fill',
        c2_title: document.getElementById('ctC2Title').value.trim(),
        c2_email1: document.getElementById('ctC2Email1').value.trim() || masterEmail,
        c2_email2: document.getElementById('ctC2Email2').value.trim(),
        c2_badge: document.getElementById('ctC2Badge').value.trim(),
        c2_btn_text: document.getElementById('ctC2BtnText').value.trim(),
        c2_btn_url: document.getElementById('ctC2BtnUrl').value.trim() || ('mailto:' + masterEmail),

        c3_icon: 'ri-customer-service-2-fill',
        c3_title: document.getElementById('ctC3Title').value.trim(),
        c3_phone: document.getElementById('ctC3Phone').value.trim() || masterPhone,
        c3_sub: document.getElementById('ctC3Sub').value.trim(),
        c3_badge: document.getElementById('ctC3Badge').value.trim(),
        c3_btn_text: document.getElementById('ctC3BtnText').value.trim(),
        c3_btn_url: document.getElementById('ctC3BtnUrl').value.trim(),

        c4_icon: 'ri-map-pin-2-fill',
        c4_title: document.getElementById('ctC4Title').value.trim(),
        c4_loc1: document.getElementById('ctC4Loc1').value.trim(),
        c4_loc2: document.getElementById('ctC4Loc2').value.trim(),
        c4_badge: document.getElementById('ctC4Badge').value.trim(),
        c4_btn_text: document.getElementById('ctC4BtnText').value.trim(),
        c4_btn_url: document.getElementById('ctC4BtnUrl').value.trim()
      };
      await saveCmsSetting('contact_sec_channels', data, '4 Support Channels', silent);
    }

    // ==========================================================================
    // 3. SAVE FACILITIES & GOOGLE MAPS
    // ==========================================================================
    async function saveContactFacilities(silent = false) {
      const data = {
        eyebrow: document.getElementById('ctFacEyebrow').value.trim(),
        title_1: document.getElementById('ctFacTitle1').value.trim(),
        title_2: document.getElementById('ctFacTitle2').value.trim(),
        subtitle: document.getElementById('ctFacSubtitle').value.trim(),

        u1_title: document.getElementById('ctU1Title').value.trim(),
        u1_badge: document.getElementById('ctU1Badge').value.trim(),
        u1_address: document.getElementById('ctU1Address').value.trim(),
        u1_phone: document.getElementById('ctU1Phone').value.trim(),
        u1_timings: document.getElementById('ctU1Timings').value.trim(),
        u1_map_url: document.getElementById('ctU1MapUrl').value.trim(),

        u2_title: document.getElementById('ctU2Title').value.trim(),
        u2_badge: document.getElementById('ctU2Badge').value.trim(),
        u2_address: document.getElementById('ctU2Address').value.trim(),
        u2_phone: document.getElementById('ctU2Phone').value.trim(),
        u2_timings: document.getElementById('ctU2Timings').value.trim(),
        u2_map_url: document.getElementById('ctU2MapUrl').value.trim()
      };
      await saveCmsSetting('contact_sec_facilities', data, 'Agra Mill Facilities & Google Maps', silent);
    }

    // ==========================================================================
    // 4. SAVE INQUIRY DESK
    // ==========================================================================
    async function saveContactInquiry(silent = false) {
      const rawCats = document.getElementById('ctInqCategories').value;
      const categories = rawCats.split('\n')
        .map(l => l.trim().replace(/^(\d+[.)]|\*|-|•)\s*/, '').trim())
        .filter(l => l !== '');

      const data = {
        eyebrow: document.getElementById('ctInqEyebrow').value.trim(),
        tagline: document.getElementById('ctInqTagline').value.trim(),
        title_1: document.getElementById('ctInqTitle1').value.trim(),
        title_2: document.getElementById('ctInqTitle2').value.trim(),
        form_desc: document.getElementById('ctInqDesc').value.trim(),
        btn_text: document.getElementById('ctInqBtnText').value.trim(),
        categories: categories
      };
      await saveCmsSetting('contact_sec_inquiry', data, 'Fast Inquiry Desk', silent);
    }

    // Global CTA saver provided by admin/includes/global-cta-editor.php
  </script>

<?php
include 'includes/footer.php';
?>
