<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — UNIVERSAL FULL-WIDTH DUAL BRAND SHOWCASE
 * Displays both brands edge-to-edge with official logos & 5 real product packs per card.
 * Shared identically by home-2.php & about-2.php.
 * Expects $v2_db_data array with keys:
 *   normal_name, normal_sub, normal_url, normal_img, normal_has_img, normal_count,
 *   premium_name, premium_sub, premium_url, premium_img, premium_has_img, premium_count
 */
$dbv = $v2_db_data ?? [];
$n_name  = $dbv['normal_name']  ?? 'Double Trishul';
$n_sub   = $dbv['normal_sub']   ?? 'Everyday Range · Chakki Atta, Special Tandoori Atta, Maida varieties, Sooji & Bran Dalia';
$n_url   = $dbv['normal_url']   ?? 'products?range=normal#catalog';
$n_img   = trim((string)($dbv['normal_img'] ?? ''));
$n_has   = !empty($dbv['normal_has_img']);
$n_count = (int)($dbv['normal_count'] ?? 6);

$p_name  = $dbv['premium_name'] ?? 'Double Trishul Premium';
$p_sub   = $dbv['premium_sub']  ?? 'Premium Range · Sharbati Atta, Besan, Poha, Pulses, Soya, Whole Wheat Daliya & Pasta';
$p_url   = $dbv['premium_url']  ?? 'products?range=premium#catalog';
$p_img   = trim((string)($dbv['premium_img'] ?? ''));
$p_has   = !empty($dbv['premium_has_img']);
$p_count = (int)($dbv['premium_count'] ?? 18);
?>
      <!-- FULL-WIDTH RESPONSIVE DUAL BRAND SHOWCASE (Logos + 5 Real Product Packs Each) -->
      <div class="h2-dual-fullwidth">
        <!-- Left Card: Double Trishul (Everyday / Normal Range) -->
        <a href="<?php echo htmlspecialchars($n_url); ?>"
           class="h2-brand-slot is-normal <?php echo $n_has ? 'has-image' : 'is-showcase'; ?>"
           aria-label="Explore <?php echo htmlspecialchars($n_name); ?> Everyday Range (<?php echo $n_count; ?> products)">
          <?php if ($n_has): ?>
            <img src="<?php echo htmlspecialchars($n_img); ?>"
                 alt="<?php echo htmlspecialchars($n_name); ?> Everyday Range Banner"
                 class="h2-brand-slot-img"
                 width="1200" height="900" loading="lazy">
          <?php else: ?>
            <div class="h2-slot-bg is-normal-bg" aria-hidden="true">
              <img src="uploads/cms/h2-brand-bg-normal.jpg" alt="" width="1200" height="900" loading="lazy" decoding="async">
            </div>
          <?php endif; ?>

          <div class="h2-slot-content">
            <div class="h2-slot-top">
              <img src="assets/img/logo/logo.png" alt="Double Trishul" class="h2-slot-brand-logo" height="70" loading="lazy">
              <span class="h2-slot-count"><?php echo $n_count; ?> Products</span>
            </div>

            <?php if (!$n_has): ?>
              <div class="h2-pack-fan is-five" aria-hidden="true">
                <figure class="h2-fan-item is-outer-left">
                  <img src="uploads/cms/dt_sharbati-aata-jpg_1788333470.jpeg" alt="" width="320" height="400" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-left">
                  <img src="uploads/cms/dt_besan-jpg_1788264394.jpeg" alt="" width="360" height="450" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-center">
                  <img src="uploads/cms/dt_chakki-atta_1788774846.jpeg" alt="" width="400" height="500" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-right">
                  <img src="uploads/cms/product-poha_poha1-jpg_1788342828.jpeg" alt="" width="360" height="450" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-outer-right">
                  <img src="uploads/cms/dt_maida2-jpg_1788332253.jpeg" alt="" width="320" height="400" loading="lazy" decoding="async">
                </figure>
              </div>
            <?php endif; ?>

            <div class="h2-slot-bottom">
              <div>
                <h3 class="h2-slot-name"><?php echo htmlspecialchars($n_name); ?></h3>
                <p class="h2-slot-sub"><?php echo htmlspecialchars($n_sub); ?></p>
              </div>
              <span class="h2-slot-arrow-btn" aria-hidden="true">
                <i data-lucide="arrow-up-right" width="22" height="22"></i>
              </span>
            </div>
          </div>
        </a>

        <!-- Right Card: Double Trishul Premium -->
        <a href="<?php echo htmlspecialchars($p_url); ?>"
           class="h2-brand-slot is-premium <?php echo $p_has ? 'has-image' : 'is-showcase'; ?>"
           aria-label="Explore <?php echo htmlspecialchars($p_name); ?> Range (<?php echo $p_count; ?> products)">
          <?php if ($p_has): ?>
            <img src="<?php echo htmlspecialchars($p_img); ?>"
                 alt="<?php echo htmlspecialchars($p_name); ?> Range Banner"
                 class="h2-brand-slot-img"
                 width="1200" height="900" loading="lazy">
          <?php else: ?>
            <div class="h2-slot-bg is-premium-bg" aria-hidden="true">
              <img src="uploads/cms/h2-brand-bg-premium.jpg" alt="" width="1200" height="900" loading="lazy" decoding="async">
            </div>
          <?php endif; ?>

          <div class="h2-slot-content">
            <div class="h2-slot-top">
              <img src="assets/img/logo/logo-premium.png" alt="Double Trishul Premium" class="h2-slot-brand-logo is-premium" height="86" loading="lazy">
              <span class="h2-slot-count"><?php echo $p_count; ?> Products · Premium</span>
            </div>

            <?php if (!$p_has): ?>
              <div class="h2-pack-fan is-five" aria-hidden="true">
                <figure class="h2-fan-item is-outer-left">
                  <img src="uploads/cms/product-daliya_daliya-jpg_1788161856.jpeg" alt="" width="320" height="400" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-left">
                  <img src="uploads/cms/product-sharbati_pasta-jpg_1788254929.jpeg" alt="" width="360" height="450" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-center">
                  <img src="uploads/cms/dt_barik-besan-jpg_1788262533.jpeg" alt="" width="400" height="500" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-right">
                  <img src="uploads/cms/product-chana-sattu_pulses-n-cereals-jpg_1788259575.jpeg" alt="" width="360" height="450" loading="lazy" decoding="async">
                </figure>
                <figure class="h2-fan-item is-outer-right">
                  <img src="uploads/cms/product-moong-dal_vermicelli-jpg_1788260831.jpeg" alt="" width="320" height="400" loading="lazy" decoding="async">
                </figure>
              </div>
            <?php endif; ?>

            <div class="h2-slot-bottom">
              <div>
                <h3 class="h2-slot-name"><?php echo htmlspecialchars($p_name); ?></h3>
                <p class="h2-slot-sub"><?php echo htmlspecialchars($p_sub); ?></p>
              </div>
              <span class="h2-slot-arrow-btn" aria-hidden="true">
                <i data-lucide="arrow-up-right" width="22" height="22"></i>
              </span>
            </div>
          </div>
        </a>
      </div>
