<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — CONTACT PAGE 2 (Red & White Edition)
 * Zero WhatsApp (tel:, mailto:, and live AJAX inquiry form -> api/submit-inquiry.php).
 * Live CMS: admin/contact2-cms.php (site_settings key: contact2_config)
 *           + master contact & facilities from get_site_contact() / contact_sec_facilities.
 */
require_once __DIR__ . '/includes/db.php';

$c2_cfg = [
    'hero' => [
        'eyebrow' => 'Contact Us · Agra Office & Plant',
        'title_1' => 'Get In Touch',
        'title_2' => 'With Our Team.',
        'desc'    => 'Call our Agra office, email support or send an enquiry below for retail supply, bulk packs, halwai orders or dealership queries.',
        'img'     => 'uploads/cms/c2-hero-banner.jpg',
    ],
    'form' => [
        'eyebrow' => 'Direct Enquiry Form',
        'title_1' => 'Send Us A',
        'title_2' => 'Message.',
        'desc'    => 'Fill in your details and our Agra sales desk will reach out to you soon.',
        'btn'     => 'Submit Enquiry',
    ],
    'cta' => [
        'title' => 'Looking for bulk or retail supply?',
        'sub'   => 'Call our Agra office directly during working hours for fast assistance.',
    ],
];

$site_contact = get_site_contact();
$fac = [
    'u1_title'   => 'Head Office · Unit 1(A)',
    'u1_badge'   => 'Main Office',
    'u1_address' => $site_contact['address_headoffice'],
    'u1_phone'   => $site_contact['phone_primary'],
    'u1_timings' => $site_contact['timings_headoffice'] ?? 'Mon – Sun (9:00 AM – 7:00 PM)',
    'u1_map_url' => 'https://maps.google.com/maps?q=11/39%20B%2C%20Sitanagar%2C%20Rambagh%2C%20Agra%2C%20Uttar%20Pradesh%20282006&t=&z=16&ie=UTF8&iwloc=&output=embed',
    'u2_title'   => 'Manufacturing Unit · Unit 1(B)',
    'u2_badge'   => 'Production',
    'u2_address' => $site_contact['address_mfg'],
    'u2_phone'   => $site_contact['phone_mfg'] ?? '+91 93191 45401',
    'u2_timings' => $site_contact['timings_mfg'] ?? 'Mon – Fri (8:00 AM – 6:00 PM)',
    'u2_map_url' => 'https://maps.google.com/maps?q=Villega%20Bhagupur%2C%20Kuberpur%2C%20Firozabad%20Road%2C%20Agra%20283202&t=&z=16&ie=UTF8&iwloc=&output=embed',
];

if (is_db_connected()) {
    $row_cfg = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'contact2_config'");
    if (!empty($row_cfg['setting_value'])) {
        $dec = json_decode($row_cfg['setting_value'], true);
        if (is_array($dec)) {
            foreach (['hero', 'form', 'cta'] as $k) {
                if (!empty($dec[$k]) && is_array($dec[$k])) $c2_cfg[$k] = array_replace_recursive($c2_cfg[$k], $dec[$k]);
            }
        }
    }

    $row_fac = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'contact_sec_facilities'");
    if (!empty($row_fac['setting_value'])) {
        $dec_f = json_decode($row_fac['setting_value'], true);
        if (is_array($dec_f)) $fac = array_replace($fac, array_filter($dec_f));
    }
}

$prefill_product = trim((string)($_GET['product'] ?? ''));

$h2_css_ver = is_file(__DIR__ . '/assets/css/home-2.css')   ? filemtime(__DIR__ . '/assets/css/home-2.css')   : time();
$vp_css_ver = is_file(__DIR__ . '/assets/css/v2-pages.css') ? filemtime(__DIR__ . '/assets/css/v2-pages.css') : time();
$vp_js_ver  = is_file(__DIR__ . '/assets/js/v2-pages.js')   ? filemtime(__DIR__ . '/assets/js/v2-pages.js')   : time();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Contact Us — Double Trishul Foods Agra</title>
  <meta name="description" content="Contact Double Trishul Foods Agra: Rambagh Head Office and Kuberpur Manufacturing Unit. Phone <?php echo htmlspecialchars($site_contact['phone_primary']); ?>.">
  <meta name="theme-color" content="#C51F2B">
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,500;0,9..40,600;0,9..40,700;0,9..40,800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/home-2.css?v=<?php echo $h2_css_ver; ?>">
  <link rel="stylesheet" href="assets/css/v2-pages.css?v=<?php echo $vp_css_ver; ?>">
</head>
<body class="h2-body">
  <a href="#c2-inquiry" class="h2-skip-link">Skip to enquiry form</a>

<?php
  $v2_active = 'contact';
  include __DIR__ . '/includes/v2-header.php';
?>

  <main id="c2-main">
    <!-- 1. HERO -->
    <section class="vp-hero" id="c2-hero" aria-labelledby="c2-hero-title">
      <?php if (is_file(__DIR__ . '/' . ltrim($c2_cfg['hero']['img'], '/'))): ?>
        <div class="vp-hero-media is-top" aria-hidden="true">
          <img src="<?php echo htmlspecialchars($c2_cfg['hero']['img']); ?>?v=<?php echo is_file(__DIR__ . '/' . ltrim($c2_cfg['hero']['img'], '/')) ? filemtime(__DIR__ . '/' . ltrim($c2_cfg['hero']['img'], '/')) : '1'; ?>"
               alt="Double Trishul Foods customer support and Agra office team"
               width="1600" height="900" fetchpriority="high" decoding="async">
        </div>
      <?php endif; ?>
      <div class="vp-hero-wrap h2-hero-edge-wrap">
        <div class="vp-hero-copy">
          <span class="h2-eyebrow vp-hero-eyebrow">
            <i data-lucide="phone-call" width="14" height="14" aria-hidden="true"></i>
            <span><?php echo htmlspecialchars($c2_cfg['hero']['eyebrow']); ?></span>
          </span>
          <h1 class="vp-hero-title" id="c2-hero-title">
            <span><?php echo htmlspecialchars($c2_cfg['hero']['title_1']); ?></span>
            <span class="is-red"><?php echo htmlspecialchars($c2_cfg['hero']['title_2']); ?></span>
          </h1>
          <p class="vp-hero-desc"><?php echo htmlspecialchars($c2_cfg['hero']['desc']); ?></p>
          <div class="vp-hero-actions">
            <a href="#c2-inquiry" class="h2-btn h2-btn-red">
              <span>Send Enquiry</span>
              <i data-lucide="arrow-down" width="16" height="16" aria-hidden="true"></i>
            </a>
            <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="h2-btn h2-btn-outline">
              <i data-lucide="phone" width="16" height="16" aria-hidden="true"></i>
              <span><?php echo htmlspecialchars($site_contact['phone_primary']); ?></span>
            </a>
          </div>
        </div>
      </div>
    </section>

    <!-- 2. 4 CONTACT CHANNEL CARDS -->
    <section class="vp-sec is-tint" id="c2-channels">
      <div class="h2-container">
        <div class="vp-grid-4">
          <article class="vp-card">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="phone" width="22" height="22"></i></span>
            <h2 class="vp-card-title">Direct Call</h2>
            <p class="vp-card-text"><?php if (!empty($site_contact['phone_tollfree']) && $site_contact['phone_primary_clean'] === $site_contact['phone_tollfree_clean']): ?>Toll-Free Helpline<br><strong><?php echo htmlspecialchars($site_contact['phone_tollfree']); ?></strong><?php else: ?><?php echo htmlspecialchars($site_contact['phone_primary']); ?><?php if (!empty($site_contact['phone_tollfree'])): ?><br>Toll-Free: <?php echo htmlspecialchars($site_contact['phone_tollfree']); ?><?php endif; ?><?php endif; ?></p>
            <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="vp-ch-link"><span>Call Now</span><i data-lucide="arrow-right" width="14" height="14" aria-hidden="true"></i></a>
          </article>

          <article class="vp-card">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="mail" width="22" height="22"></i></span>
            <h2 class="vp-card-title">Email Support</h2>
            <p class="vp-card-text"><?php echo htmlspecialchars($site_contact['email_primary']); ?><?php if (!empty($site_contact['email_info'])): ?><br><?php echo htmlspecialchars($site_contact['email_info']); ?><?php endif; ?></p>
            <a href="mailto:<?php echo htmlspecialchars($site_contact['email_primary']); ?>" class="vp-ch-link"><span>Send Email</span><i data-lucide="arrow-right" width="14" height="14" aria-hidden="true"></i></a>
          </article>

          <article class="vp-card">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="building-2" width="22" height="22"></i></span>
            <h2 class="vp-card-title">Head Office</h2>
            <p class="vp-card-text"><?php echo htmlspecialchars($fac['u1_address']); ?></p>
            <a href="#c2-locations" class="vp-ch-link"><span>View Map</span><i data-lucide="arrow-right" width="14" height="14" aria-hidden="true"></i></a>
          </article>

          <article class="vp-card">
            <span class="vp-icon-box" aria-hidden="true"><i data-lucide="clock" width="22" height="22"></i></span>
            <h2 class="vp-card-title">Working Hours</h2>
            <p class="vp-card-text">Office: <?php echo htmlspecialchars($fac['u1_timings']); ?><br>Plant: <?php echo htmlspecialchars($fac['u2_timings']); ?></p>
            <a href="#c2-inquiry" class="vp-ch-link"><span>Send Message</span><i data-lucide="arrow-right" width="14" height="14" aria-hidden="true"></i></a>
          </article>
        </div>
      </div>
    </section>

    <!-- 3. INQUIRY FORM + AGRA LOCATIONS & GOOGLE MAPS -->
    <section class="vp-sec is-white" id="c2-inquiry">
      <div class="h2-container">
        <div class="vp-contact-grid">
          <div class="vp-form-card">
            <span class="h2-eyebrow"><i data-lucide="message-square" width="14" height="14" aria-hidden="true"></i> <span><?php echo htmlspecialchars($c2_cfg['form']['eyebrow']); ?></span></span>
            <h2 class="h2-h2" style="margin-top:0.7rem;"><span><?php echo htmlspecialchars($c2_cfg['form']['title_1']); ?></span> <span class="is-red"><?php echo htmlspecialchars($c2_cfg['form']['title_2']); ?></span></h2>
            <p class="h2-lead" style="margin:0.55rem 0 1.5rem;"><?php echo htmlspecialchars($c2_cfg['form']['desc']); ?></p>

            <form id="vpContactForm" novalidate>
              <div class="vp-form-row">
                <div class="vp-field">
                  <label for="c2Name">Full Name *</label>
                  <input id="c2Name" name="name" type="text" required placeholder="Your full name" autocomplete="name">
                </div>
                <div class="vp-field">
                  <label for="c2Phone">Phone Number *</label>
                  <input id="c2Phone" name="phone" type="tel" required placeholder="+91 98XXXXXXXX" autocomplete="tel">
                </div>
              </div>

              <div class="vp-form-row">
                <div class="vp-field">
                  <label for="c2Email">Email Address</label>
                  <input id="c2Email" name="email" type="email" placeholder="you@example.com" autocomplete="email">
                </div>
                <div class="vp-field">
                  <label for="c2City">City / Area</label>
                  <input id="c2City" name="location" type="text" placeholder="Agra, UP">
                </div>
              </div>

              <div class="vp-form-row">
                <div class="vp-field">
                  <label for="c2Cat">Enquiry Type</label>
                  <select id="c2Cat" name="category">
                    <option value="retail">Retail / Home Supply</option>
                    <option value="dealership">Dealership / Distributor</option>
                    <option value="bulk">Bulk / Halwai / Hotel Order</option>
                    <option value="quality">Product Quality / Feedback</option>
                  </select>
                </div>
                <div class="vp-field">
                  <label for="c2Product">Product Name (Optional)</label>
                  <input id="c2Product" name="product" type="text" value="<?php echo htmlspecialchars($prefill_product); ?>" placeholder="e.g. Chakki Atta, Besan, Pasta">
                </div>
              </div>

              <div class="vp-field">
                <label for="c2Msg">Message / Requirement *</label>
                <textarea id="c2Msg" name="message" rows="4" required placeholder="Tell us how we can help you..."></textarea>
              </div>

              <button type="submit" id="vpFormSubmit" class="h2-btn h2-btn-red" style="min-height:48px;">
                <span><?php echo htmlspecialchars($c2_cfg['form']['btn']); ?></span>
                <i data-lucide="send" width="16" height="16" aria-hidden="true"></i>
              </button>

              <div id="vpFormStatus" class="vp-form-status" role="status" aria-live="polite"></div>
            </form>
          </div>

          <div id="c2-locations">
            <article class="vp-unit-card">
              <iframe class="vp-unit-map" src="<?php echo htmlspecialchars($fac['u1_map_url']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Head Office Unit 1A Rambagh Agra Map"></iframe>
              <div class="vp-unit-body">
                <span class="vp-unit-badge"><?php echo htmlspecialchars($fac['u1_badge']); ?></span>
                <h3 class="vp-unit-title"><?php echo htmlspecialchars($fac['u1_title']); ?></h3>
                <p class="vp-unit-addr"><?php echo htmlspecialchars($fac['u1_address']); ?></p>
                <div class="vp-unit-meta">
                  <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', (string)$fac['u1_phone']); ?>"><?php echo htmlspecialchars($fac['u1_phone']); ?></a>
                  <span><?php echo htmlspecialchars($fac['u1_timings']); ?></span>
                </div>
              </div>
            </article>

            <article class="vp-unit-card">
              <iframe class="vp-unit-map" src="<?php echo htmlspecialchars($fac['u2_map_url']); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Manufacturing Unit 1B Kuberpur Agra Map"></iframe>
              <div class="vp-unit-body">
                <span class="vp-unit-badge"><?php echo htmlspecialchars($fac['u2_badge']); ?></span>
                <h3 class="vp-unit-title"><?php echo htmlspecialchars($fac['u2_title']); ?></h3>
                <p class="vp-unit-addr"><?php echo htmlspecialchars($fac['u2_address']); ?></p>
                <div class="vp-unit-meta">
                  <a href="tel:<?php echo preg_replace('/[^0-9+]/', '', (string)$fac['u2_phone']); ?>"><?php echo htmlspecialchars($fac['u2_phone']); ?></a>
                  <span><?php echo htmlspecialchars($fac['u2_timings']); ?></span>
                </div>
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>

    <!-- 4. CTA -->
    <section class="vp-cta-wrap" aria-label="Direct Call">
      <div class="h2-container">
        <div class="h2-cta-strip">
          <div class="h2-sec-bg is-cta" aria-hidden="true">
            <img src="uploads/cms/h2-bg-cta.jpg" alt="" width="1376" height="768" loading="lazy">
          </div>
          <div class="h2-cta-copy">
            <span class="h2-eyebrow is-on-red">Agra Sales Desk</span>
            <h3 class="h2-cta-title"><?php echo htmlspecialchars($c2_cfg['cta']['title']); ?></h3>
            <p class="h2-cta-sub"><?php echo htmlspecialchars($c2_cfg['cta']['sub']); ?></p>
          </div>
          <div class="h2-cta-actions">
            <a href="tel:<?php echo htmlspecialchars($site_contact['phone_primary_clean']); ?>" class="h2-btn h2-btn-white"><i data-lucide="phone" width="16" height="16" aria-hidden="true"></i><span>Call <?php echo htmlspecialchars($site_contact['phone_primary']); ?></span></a>
            <a href="products" class="h2-btn h2-btn-white-outline"><span>Browse Products</span></a>
          </div>
        </div>
      </div>
    </section>
  </main>

<?php include __DIR__ . '/includes/v2-footer.php'; ?>
  <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
  <script src="assets/js/v2-pages.js?v=<?php echo $vp_js_ver; ?>" defer></script>
</body>
</html>
