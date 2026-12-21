<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — CONTACT US & MILL LOCATIONS
 * 100% Dynamic MySQL Synchronized with CMS
 */
require_once __DIR__ . '/includes/db.php';

// Helper to fetch setting
function get_contact_frontend_setting($key, $default) {
    $row = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
    if (!empty($row['setting_value'])) {
        $dec = json_decode($row['setting_value'], true);
        return ($dec !== null) ? $dec : $row['setting_value'];
    }
    return $default;
}

$contact_hero = get_contact_frontend_setting('contact_sec_hero', [
    'eyebrow' => 'Agra Head Office & Manufacturing',
    'tagline' => 'हमसे जुड़ें — आपकी सेवा में सदैव तत्पर',
    'title_1' => 'GET IN TOUCH',
    'title_2' => 'WITH OUR TEAM.',
    'desc' => 'Choose your preferred method to get in touch with our team. Whether for household supply, dealership inquiry, or facility visit, we are here to assist you.',
    'btn_text' => 'View Contact Methods',
    'btn_url' => '#contact-channels',
    'bg' => 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070&auto=format&fit=crop'
]);

$contact_channels = get_contact_frontend_setting('contact_sec_channels', [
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

$contact_facilities = get_contact_frontend_setting('contact_sec_facilities', [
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

$contact_inquiry = get_contact_frontend_setting('contact_sec_inquiry', [
    'eyebrow' => 'Fast Response Desk',
    'title_1' => 'SEND US A DIRECT',
    'title_2' => 'MESSAGE',
    'tagline' => 'अपना संदेश हमें भेजें — त्वरित प्रतिक्रिया',
    'form_desc' => 'Reach out directly to our Agra distribution and household sales desk.',
    'btn_text' => 'Submit Inquiry',
    'categories' => [
        'Household Fresh Chakki Atta Supply',
        'FMCG Wholesaler / Dealership Agra',
        'Hotel, Cloud Kitchen & Caterer Bulk Pack',
        'Product Quality Feedback & Lab Test'
    ]
]);

$contact_cta = get_contact_frontend_setting('contact_sec_cta', [
    'eyebrow' => 'Bulk & Household Orders',
    'tagline' => 'दुकानदारों और परिवारों के लिए ताज़ा बैच आपूर्ति',
    'title_1' => 'NEED REGULAR MILL FRESH',
    'title_2' => 'DISPATCH?',
    'btn1_text' => 'Send Direct Message',
    'btn1_url' => '#inquiry-form-section',
    'btn2_text' => 'Call +91 93191 43401',
    'btn2_url' => 'tel:+919319143401',
    'phone' => '+91 93191 43401'
]);

$page_title = "Contact Us & Mill Locations — Double Trishul Atta | Agra";
$page_desc = "Contact Double Trishul Foods: Head Office Rambagh and Manufacturing Unit Kuberpur Agra. Direct Phone +91 93191 43401.";
$page_keywords = "Double Trishul contact, Agra atta mill phone, Rambagh office, Kuberpur facility";

include 'includes/header.php';
include 'includes/navbar.php';
?>

<main>
    <!-- ========================================================================
         HERO SECTION (100% Dynamic MySQL Synchronized)
         ======================================================================== -->
    <section class="hero-section" id="page-hero">
      <div class="hero-slide" style="position: relative; min-height: 720px; max-height: 820px; display: flex; align-items: center; padding: 130px 0 70px 0;">
        <div class="hero-bg" style="background-image: url('<?php echo htmlspecialchars($contact_hero['bg'] ?? 'https://images.unsplash.com/photo-1500937386664-56d1dfef3854?q=80&w=2070'); ?>');"></div>
        <?php 
          $has_contact_content = !empty(trim($contact_hero['title_1'] ?? '')) || !empty(trim($contact_hero['title_2'] ?? ''));
          if ($has_contact_content): 
        ?>
        <div class="hero-overlay"></div>
        <div class="dt-container">
          <div class="hero-content" style="max-width: 680px;" data-aos="fade-up">
            <div class="mb-2">
              <span class="dt-section-eyebrow is-gold mb-0 d-inline-flex align-items-center gap-1">
                <i class="ri-customer-service-2-fill"></i> <?php echo htmlspecialchars($contact_hero['eyebrow'] ?? 'Agra Head Office & Manufacturing'); ?>
              </span>
            </div>
            <div class="dt-hindi-tagline mb-2"><?php echo htmlspecialchars($contact_hero['tagline'] ?? 'हमसे जुड़ें — आपकी सेवा में सदैव तत्पर'); ?></div>
            <h1 class="dt-section-title fs-1 mb-3">
              <span><?php echo htmlspecialchars($contact_hero['title_1'] ?? 'GET IN TOUCH'); ?></span> <br><span class="text-red"><?php echo htmlspecialchars($contact_hero['title_2'] ?? 'WITH OUR TEAM.'); ?></span>
            </h1>
            <p class="hero-desc mb-4">
              <?php echo htmlspecialchars($contact_hero['desc'] ?? ''); ?>
            </p>
            <div>
              <a href="<?php echo htmlspecialchars($contact_hero['btn_url'] ?? '#contact-channels'); ?>" class="dt-btn dt-btn-primary dt-btn-shimmer">
                <span><?php echo htmlspecialchars($contact_hero['btn_text'] ?? 'View Contact Methods'); ?></span>
                <i class="ri-arrow-down-line"></i>
              </a>
            </div>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- ========================================================================
         1. 4 SUPPORT CHANNELS (100% Dynamic MySQL Synchronized)
         ======================================================================== -->
    <section class="section-py bg-canvas" id="contact-channels">
      <div class="dt-container">
        
        <div class="text-center max-w-700 mx-auto mb-5" data-aos="fade-up">
          <span class="dt-section-eyebrow is-gold"><?php echo htmlspecialchars($contact_channels['eyebrow'] ?? 'Direct Assistance Channels'); ?></span>
          <h2 class="dt-section-title fs-2 mb-1">
            <span><?php echo htmlspecialchars($contact_channels['title_1'] ?? 'CHOOSE YOUR PREFERRED'); ?></span> 
            <span class="text-red"><?php echo htmlspecialchars($contact_channels['title_2'] ?? 'SUPPORT'); ?></span>
          </h2>
          <p class="text-muted small"><?php echo htmlspecialchars($contact_channels['tagline'] ?? 'Choose your preferred method to get in touch with our team'); ?></p>
        </div>

        <div class="row g-4 justify-content-center">
          
          <!-- Card 1: Phone Support -->
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="p-4 bg-white rounded-4 border text-center h-100 d-flex flex-column" style="border: 1.5px dashed var(--dt-gold-border) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
              <div class="dt-showcase-icon mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                <i class="<?php echo htmlspecialchars($contact_channels['c1_icon'] ?? 'ri-phone-fill'); ?> text-danger"></i>
              </div>
              <h3 class="fw-bold text-dark fs-5 mb-2"><?php echo htmlspecialchars($contact_channels['c1_title'] ?? 'Phone Support'); ?></h3>
              <div class="mb-3">
                <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="d-block text-dark fw-bold text-decoration-none mb-1" style="font-family: var(--font-num); font-size: 0.95rem; letter-spacing: 0.3px;"><?php echo htmlspecialchars($site_contact['phone_primary']); ?></a>
                <?php if (!empty($site_contact['phone_tollfree'])): ?>
                  <span class="d-block text-dark fw-bold" style="font-family: var(--font-num); font-size: 0.875rem; color: #2C2723 !important;"><?php echo htmlspecialchars($site_contact['phone_tollfree']); ?></span>
                <?php endif; ?>
              </div>
              <?php if (!empty($contact_channels['c1_badge'])): ?>
                <div class="mb-3">
                  <span class="badge bg-danger-subtle text-danger small fw-bold px-3 py-1 rounded-pill"><?php echo htmlspecialchars($contact_channels['c1_badge']); ?></span>
                </div>
              <?php endif; ?>
              <div class="mt-auto">
                <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="dt-btn dt-btn-primary w-100 py-2 justify-content-center" style="font-size: 0.85rem;">
                  <i class="ri-phone-line me-1"></i> <?php echo htmlspecialchars($contact_channels['c1_btn_text'] ?? 'Call Now'); ?>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 2: Email Support -->
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="150">
            <div class="p-4 bg-white rounded-4 border text-center h-100 d-flex flex-column" style="border: 1.5px dashed var(--dt-gold-border) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
              <div class="dt-showcase-icon mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                <i class="<?php echo htmlspecialchars($contact_channels['c2_icon'] ?? 'ri-mail-fill'); ?> text-danger"></i>
              </div>
              <h3 class="fw-bold text-dark fs-5 mb-2"><?php echo htmlspecialchars($contact_channels['c2_title'] ?? 'Email Support'); ?></h3>
              <div class="mb-3">
                <a href="<?php echo htmlspecialchars($contact_channels['c2_btn_url'] ?? 'mailto:support@doubletrishulatta.com'); ?>" class="d-block text-dark fw-bold text-decoration-none mb-1 text-truncate" style="font-size: 0.825rem;"><?php echo htmlspecialchars($contact_channels['c2_email1'] ?? 'support@doubletrishulatta.com'); ?></a>
                <?php if (!empty($contact_channels['c2_email2'])): ?>
                  <span class="d-block text-dark fw-bold text-truncate" style="font-size: 0.825rem; color: #2C2723 !important;"><?php echo htmlspecialchars($contact_channels['c2_email2']); ?></span>
                <?php endif; ?>
              </div>
              <?php if (!empty($contact_channels['c2_badge'])): ?>
                <div class="mb-3">
                  <span class="badge bg-warning-subtle text-warning-emphasis small fw-bold px-3 py-1 rounded-pill"><?php echo htmlspecialchars($contact_channels['c2_badge']); ?></span>
                </div>
              <?php endif; ?>
              <div class="mt-auto">
                <a href="<?php echo htmlspecialchars($contact_channels['c2_btn_url'] ?? 'mailto:support@doubletrishulatta.com'); ?>" class="dt-btn dt-btn-primary w-100 py-2 justify-content-center" style="font-size: 0.85rem;">
                  <i class="ri-mail-send-line me-1"></i> <?php echo htmlspecialchars($contact_channels['c2_btn_text'] ?? 'Send Email'); ?>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 3: Direct Inquiry Desk -->
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="p-4 bg-white rounded-4 border text-center h-100 d-flex flex-column" style="border: 1.5px dashed var(--dt-gold-border) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
              <div class="dt-showcase-icon mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                <i class="<?php echo htmlspecialchars($contact_channels['c3_icon'] ?? 'ri-customer-service-2-fill'); ?> text-danger"></i>
              </div>
              <h3 class="fw-bold text-dark fs-5 mb-2"><?php echo htmlspecialchars($contact_channels['c3_title'] ?? 'Fast Inquiry Desk'); ?></h3>
              <div class="mb-3">
                <span class="d-block text-dark fw-bold mb-1" style="font-family: var(--font-num); font-size: 0.95rem; letter-spacing: 0.3px;"><?php echo htmlspecialchars($contact_channels['c3_phone'] ?? '+91 93191 43401'); ?></span>
                <span class="d-block text-dark fw-bold" style="font-size: 0.875rem; color: #2C2723 !important;"><?php echo htmlspecialchars($contact_channels['c3_sub'] ?? 'Agra Direct Sales'); ?></span>
              </div>
              <?php if (!empty($contact_channels['c3_badge'])): ?>
                <div class="mb-3">
                  <span class="badge bg-danger-subtle text-danger small fw-bold px-3 py-1 rounded-pill"><?php echo htmlspecialchars($contact_channels['c3_badge']); ?></span>
                </div>
              <?php endif; ?>
              <div class="mt-auto">
                <a href="<?php echo htmlspecialchars($contact_channels['c3_btn_url'] ?? '#inquiry-form-section'); ?>" class="dt-btn dt-btn-primary w-100 py-2 justify-content-center" style="font-size: 0.85rem;">
                  <i class="ri-mail-send-line me-1"></i> <?php echo htmlspecialchars($contact_channels['c3_btn_text'] ?? 'Send Inquiry'); ?>
                </a>
              </div>
            </div>
          </div>

          <!-- Card 4: Visit Our Office -->
          <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="250">
            <div class="p-4 bg-white rounded-4 border text-center h-100 d-flex flex-column" style="border: 1.5px dashed var(--dt-gold-border) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
              <div class="dt-showcase-icon mx-auto mb-3" style="width: 72px; height: 72px; font-size: 2.2rem;">
                <i class="<?php echo htmlspecialchars($contact_channels['c4_icon'] ?? 'ri-map-pin-2-fill'); ?> text-danger"></i>
              </div>
              <h3 class="fw-bold text-dark fs-5 mb-2"><?php echo htmlspecialchars($contact_channels['c4_title'] ?? 'Visit Our Office'); ?></h3>
              <div class="mb-3">
                <span class="d-block text-dark fw-bold mb-1" style="font-size: 0.875rem;"><?php echo htmlspecialchars($contact_channels['c4_loc1'] ?? 'Agra, Uttar Pradesh'); ?></span>
                <span class="d-block text-dark fw-bold" style="font-size: 0.875rem; color: #2C2723 !important;"><?php echo htmlspecialchars($contact_channels['c4_loc2'] ?? 'Multiple locations'); ?></span>
              </div>
              <?php if (!empty($contact_channels['c4_badge'])): ?>
                <div class="mb-3">
                  <span class="badge bg-secondary-subtle text-dark small fw-bold px-3 py-1 rounded-pill"><?php echo htmlspecialchars($contact_channels['c4_badge']); ?></span>
                </div>
              <?php endif; ?>
              <div class="mt-auto">
                <a href="<?php echo htmlspecialchars($contact_channels['c4_btn_url'] ?? '#locations'); ?>" class="dt-btn dt-btn-primary w-100 py-2 justify-content-center" style="font-size: 0.85rem;">
                  <i class="ri-map-2-line me-1"></i> <?php echo htmlspecialchars($contact_channels['c4_btn_text'] ?? 'View Locations'); ?>
                </a>
              </div>
            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- ========================================================================
         2. DUAL-LOCATION & INTERACTIVE GOOGLE MAP (100% Dynamic MySQL)
         ======================================================================== -->
    <section class="section-py bg-white border-top border-bottom" id="locations">
      <div class="dt-container">
        
        <div class="text-center max-w-700 mx-auto mb-5" data-aos="fade-up">
          <span class="dt-section-eyebrow is-gold"><?php echo htmlspecialchars($contact_facilities['eyebrow'] ?? 'Physical Mill & Office Facilities'); ?></span>
          <h2 class="dt-section-title fs-2 mb-1">
            <span><?php echo htmlspecialchars($contact_facilities['title_1'] ?? 'OUR AGRA'); ?></span> 
            <span class="text-red"><?php echo htmlspecialchars($contact_facilities['title_2'] ?? 'FACILITIES'); ?></span>
          </h2>
          <p class="text-muted small"><?php echo htmlspecialchars($contact_facilities['subtitle'] ?? 'Visit us at any of our convenient locations across Agra'); ?></p>
        </div>

        <div class="row g-4 align-items-center">
          
          <!-- Left Column: 2 Location Cards -->
          <div class="col-lg-5" data-aos="fade-right">
            
            <!-- Unit 1(A): Head Office (Main Branch) -->
            <div class="p-4 bg-canvas rounded-4 border mb-4 position-relative" style="border: 1.5px dashed var(--dt-gold-border) !important;">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h3 class="fw-bold text-dark fs-5 mb-0"><?php echo htmlspecialchars($contact_facilities['u1_title'] ?? 'Head Office - Unit 1(A)'); ?></h3>
                <span class="badge bg-danger text-white small px-2 py-1 rounded-pill fw-bold"><?php echo htmlspecialchars($contact_facilities['u1_badge'] ?? 'Main Branch'); ?></span>
              </div>
              
              <div class="d-flex gap-2 text-muted small mb-2">
                <i class="ri-map-pin-fill text-danger flex-shrink-0 mt-1"></i>
                <div><?php echo htmlspecialchars($contact_facilities['u1_address'] ?? '11/39 B, Sitanagar, Rambagh, Agra, Uttar Pradesh 282006'); ?></div>
              </div>
              
              <div class="d-flex gap-2 text-muted small mb-2" style="font-family: var(--font-num);">
                <i class="ri-phone-fill text-danger flex-shrink-0 mt-1"></i>
                <a href="tel:<?php echo htmlspecialchars($contact_facilities['u1_phone'] ?? '+919319143401'); ?>" class="text-dark fw-bold text-decoration-none"><?php echo htmlspecialchars($contact_facilities['u1_phone'] ?? '+919319143401'); ?></a>
              </div>

              <div class="d-flex gap-2 text-muted small mb-3">
                <i class="ri-time-fill text-danger flex-shrink-0 mt-1"></i>
                <div><?php echo htmlspecialchars($contact_facilities['u1_timings'] ?? 'Mon-Sun: 9AM - 7PM'); ?></div>
              </div>

              <div>
                <button type="button" onclick="switchMapLocation('unit1a')" class="dt-btn dt-btn-primary py-2 px-3" style="font-size: 0.85rem; border-radius: 50px;">
                  <i class="ri-map-pin-line me-1"></i> View on Live Map
                </button>
              </div>
            </div>

            <!-- Unit 1(B): Manufacturing Unit (Production) -->
            <div class="p-4 bg-canvas rounded-4 border position-relative" style="border: 1.5px dashed var(--dt-gold-border) !important;">
              <div class="d-flex justify-content-between align-items-start mb-2">
                <h3 class="fw-bold text-dark fs-5 mb-0"><?php echo htmlspecialchars($contact_facilities['u2_title'] ?? 'Manufacturing Unit - Unit 1(B)'); ?></h3>
                <span class="badge bg-danger text-white small px-2 py-1 rounded-pill fw-bold"><?php echo htmlspecialchars($contact_facilities['u2_badge'] ?? 'Production'); ?></span>
              </div>
              
              <div class="d-flex gap-2 text-muted small mb-2">
                <i class="ri-map-pin-fill text-danger flex-shrink-0 mt-1"></i>
                <div><?php echo htmlspecialchars($contact_facilities['u2_address'] ?? 'Villega Bhagupur, Kuberpur, Firozabad Road, Agra 283202'); ?></div>
              </div>
              
              <div class="d-flex gap-2 text-muted small mb-2" style="font-family: var(--font-num);">
                <i class="ri-phone-fill text-danger flex-shrink-0 mt-1"></i>
                <a href="tel:<?php echo htmlspecialchars($contact_facilities['u2_phone'] ?? '+919319145401'); ?>" class="text-dark fw-bold text-decoration-none"><?php echo htmlspecialchars($contact_facilities['u2_phone'] ?? '+919319145401'); ?></a>
              </div>

              <div class="d-flex gap-2 text-muted small mb-3">
                <i class="ri-time-fill text-danger flex-shrink-0 mt-1"></i>
                <div><?php echo htmlspecialchars($contact_facilities['u2_timings'] ?? 'Mon-Fri: 8AM - 6PM'); ?></div>
              </div>

              <div>
                <button type="button" onclick="switchMapLocation('unit1b')" class="dt-btn dt-btn-primary py-2 px-3" style="font-size: 0.85rem; border-radius: 50px;">
                  <i class="ri-map-pin-line me-1"></i> View on Live Map
                </button>
              </div>
            </div>

          </div>

          <!-- Right Column: Interactive Google Maps Frame -->
          <div class="col-lg-7" data-aos="fade-left">
            <div class="p-3 bg-white rounded-4 border" style="border: 1.5px dashed var(--dt-gold-border) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
              
              <!-- Location Switch Tabs -->
              <div class="d-flex gap-2 mb-3 flex-wrap align-items-center justify-content-between">
                <div class="d-flex gap-2 flex-wrap">
                  <button type="button" class="dt-btn dt-btn-primary dt-map-tab active py-2 px-3" id="mapTabUnit1A" onclick="switchMapLocation('unit1a')" style="font-size: 0.85rem; border-radius: 50px;">
                    <i class="ri-map-pin-2-fill me-1"></i> <?php echo htmlspecialchars($contact_facilities['u1_title'] ?? 'Unit 1(A) Rambagh'); ?>
                  </button>
                  <button type="button" class="dt-btn dt-btn-secondary dt-map-tab py-2 px-3" id="mapTabUnit1B" onclick="switchMapLocation('unit1b')" style="font-size: 0.85rem; border-radius: 50px;">
                    <i class="ri-building-fill me-1"></i> <?php echo htmlspecialchars($contact_facilities['u2_title'] ?? 'Unit 1(B) Kuberpur'); ?>
                  </button>
                </div>
                <span class="badge bg-danger-subtle text-danger small fw-bold" id="mapActiveBadge"><?php echo htmlspecialchars($contact_facilities['u1_title'] ?? 'Unit 1(A) Rambagh'); ?> Selected</span>
              </div>

              <!-- Map Embed Frame -->
              <div class="rounded-3 overflow-hidden border">
                <iframe 
                  id="dt-google-map-frame"
                  src="<?php echo htmlspecialchars($contact_facilities['u1_map_url'] ?? 'https://maps.google.com/maps?q=11/39%20B%2C%20Sitanagar%2C%20Rambagh%2C%20Agra%2C%20Uttar%20Pradesh%20282006&t=&z=16&ie=UTF8&iwloc=&output=embed'); ?>" 
                  width="100%" 
                  height="420" 
                  style="border:0; display: block;" 
                  allowfullscreen="" 
                  loading="lazy" 
                  referrerpolicy="no-referrer-when-downgrade"
                  title="Double Trishul Agra Head Office & Manufacturing Locations">
                </iframe>
              </div>

            </div>
          </div>

        </div>

      </div>
    </section>

    <!-- ========================================================================
         3. DIRECT INQUIRY & DISTRIBUTOR MESSAGE FORM (100% Dynamic MySQL)
         ======================================================================== -->
    <section class="section-py bg-canvas" id="inquiry-form-section">
      <div class="dt-container">
        
        <div class="row g-4 justify-content-center">
          <div class="col-lg-8" data-aos="fade-up">
            <div class="p-4 p-md-5 bg-white rounded-4 border" style="border: 1.5px dashed var(--dt-gold-border) !important; box-shadow: 0 10px 30px rgba(0,0,0,0.03);">
              
              <div class="text-center mb-4">
                <span class="dt-section-eyebrow is-gold mb-1"><?php echo htmlspecialchars($contact_inquiry['eyebrow'] ?? 'Fast Response Desk'); ?></span>
                <h3 class="dt-section-title fs-2 mb-1">
                  <span><?php echo htmlspecialchars($contact_inquiry['title_1'] ?? 'SEND US A DIRECT'); ?></span> 
                  <span class="text-red"><?php echo htmlspecialchars($contact_inquiry['title_2'] ?? 'MESSAGE'); ?></span>
                </h3>
                <div class="dt-hindi-tagline fs-6 text-danger"><?php echo htmlspecialchars($contact_inquiry['tagline'] ?? 'अपना संदेश हमें भेजें — त्वरित प्रतिक्रिया'); ?></div>
              </div>

              <form id="dt-contact-form">
                <div class="row g-3">
                  <div class="col-md-6 dt-form-group">
                    <label class="dt-label" for="contact-name">Your Full Name *</label>
                    <input type="text" id="contact-name" class="dt-input" placeholder="Enter your full name" required>
                  </div>

                  <div class="col-md-6 dt-form-group">
                    <label class="dt-label" for="contact-phone">Mobile / Phone Number *</label>
                    <input type="tel" id="contact-phone" class="dt-input" placeholder="Enter 10-digit mobile number" required>
                  </div>

                  <div class="col-md-6 dt-form-group">
                    <label class="dt-label" for="contact-email">Email Address</label>
                    <input type="email" id="contact-email" class="dt-input" placeholder="Enter email address (optional)">
                  </div>

                  <div class="col-md-6 dt-form-group">
                    <label class="dt-label" for="contact-inquiry-type">Inquiry Category *</label>
                    <input type="text" id="contact-inquiry-type" class="dt-input" placeholder="E.g., Bulk Order, Dealership..." required>
                  </div>

                  <div class="col-12 dt-form-group">
                    <label class="dt-label" for="contact-message">Your Message or Order Requirement *</label>
                    <textarea id="contact-message" class="dt-input" rows="4" placeholder="Write your message or inquiry details here..." required></textarea>
                  </div>

                  <div class="col-12 text-center pt-2">
                    <button type="submit" class="dt-btn dt-btn-primary dt-btn-shimmer px-4 py-2" style="font-size: 0.9rem; border-radius: 50px;">
                      <span><?php echo htmlspecialchars($contact_inquiry['btn_text'] ?? 'Submit Inquiry'); ?></span>
                      <i class="ri-send-plane-fill"></i>
                    </button>
                    <div id="contact-form-feedback" class="mt-3 small" style="display: none;"></div>
                  </div>
                </div>
              </form>

            </div>
          </div>
        </div>

      </div>
    </section>

    <!-- ========================================================================
         MASTER UNIVERSAL ORDER CTA BANNER (Synchronized Globally)
         ======================================================================== -->
    <?php include 'includes/cta-banner.php'; ?>
  </main>

  <script>
    // Live Map Switcher with Dynamic URLs
    const facilityMaps = {
      'unit1a': {
        url: <?php echo json_encode($contact_facilities['u1_map_url'] ?? 'https://maps.google.com/maps?q=11/39%20B%2C%20Sitanagar%2C%20Rambagh%2C%20Agra%2C%20Uttar%20Pradesh%20282006&t=&z=16&ie=UTF8&iwloc=&output=embed'); ?>,
        name: <?php echo json_encode($contact_facilities['u1_title'] ?? 'Unit 1(A) Rambagh'); ?>
      },
      'unit1b': {
        url: <?php echo json_encode($contact_facilities['u2_map_url'] ?? 'https://maps.google.com/maps?q=Villega%20Bhagupur%2C%20Kuberpur%2C%20Firozabad%20Road%2C%20Agra%20283202&t=&z=16&ie=UTF8&iwloc=&output=embed'); ?>,
        name: <?php echo json_encode($contact_facilities['u2_title'] ?? 'Unit 1(B) Kuberpur'); ?>
      }
    };

    function switchMapLocation(loc) {
      const frame = document.getElementById('dt-google-map-frame');
      const badge = document.getElementById('mapActiveBadge');
      const btn1A = document.getElementById('mapTabUnit1A');
      const btn1B = document.getElementById('mapTabUnit1B');

      if (!facilityMaps[loc]) return;

      frame.src = facilityMaps[loc].url;
      badge.textContent = `${facilityMaps[loc].name} Selected`;

      if (loc === 'unit1a') {
        btn1A.classList.remove('dt-btn-secondary');
        btn1A.classList.add('dt-btn-primary', 'active');
        btn1B.classList.remove('dt-btn-primary', 'active');
        btn1B.classList.add('dt-btn-secondary');
      } else {
        btn1B.classList.remove('dt-btn-secondary');
        btn1B.classList.add('dt-btn-primary', 'active');
        btn1A.classList.remove('dt-btn-primary', 'active');
        btn1A.classList.add('dt-btn-secondary');
      }
    }
  </script>

<?php
include 'includes/footer.php';
?>