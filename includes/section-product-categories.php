<?php
/**
 * 🔱 DOUBLE TRISHUL FOODS — OPEN PRODUCT CATEGORY GRID (3x2 Editorial Layout)
 * Reusable Section Partial Included in index.php
 */
if (!function_exists('dt_get_home_product_categories')) {
    require_once __DIR__ . '/db.php';
}

$sec_prod_cats = $sec_prod_cats ?? dt_get_home_product_categories();
$cat_items_active = array_values(array_filter($sec_prod_cats['items'] ?? [], function ($item) {
    return (($item['is_active'] ?? '1') !== '0');
}));

$cat_pastel_by_key = [
    'atta'             => '#F8EDE2', // Soft warm wheat cream (matches golden/crimson Chakki Atta)
    'besan'            => '#F8F1D9', // Soft butter yellow (matches golden Besan)
    'maida'            => '#F8E9E9', // Soft blush rose (matches crimson Maida)
    'suji_rawa_daliya' => '#F8E7F0', // Soft rose-blush (matches magenta Sooji)
    'poha_pulses'      => '#E6F4F7', // Soft aqua powder blue (matches teal-blue Poha)
    'pasta_vermicelli' => '#F1EAF7', // Soft lavender (matches purple Pasta)
];
$cat_pastel_palette = array_values($cat_pastel_by_key);

if (!function_exists('dt_detect_dual_tone_poster')) {
    /**
     * Automatically detect dual-tone split category posters (e.g. cream top + bold brand bottom)
     * so any matching designer upload renders seamlessly edge-to-edge across the entire card.
     */
    function dt_detect_dual_tone_poster(string $file_path): ?array {
        if (!is_file($file_path) || !function_exists('imagecreatefromstring')) {
            return null;
        }
        $mtime = @filemtime($file_path) ?: 0;
        $fsize = @filesize($file_path) ?: 0;
        $cache_key = md5($file_path . '|' . $mtime . '|' . $fsize);
        $cache_file = __DIR__ . '/../uploads/cms/.dual_poster_cache.json';

        static $mem_cache = null;
        if ($mem_cache === null) {
            $loaded = is_file($cache_file) ? @json_decode((string)@file_get_contents($cache_file), true) : null;
            $mem_cache = is_array($loaded) ? $loaded : [];
        }
        if (array_key_exists($cache_key, $mem_cache)) {
            return $mem_cache[$cache_key];
        }

        $raw = @file_get_contents($file_path);
        $im = ($raw !== false) ? @imagecreatefromstring($raw) : false;
        if (!$im) {
            return null;
        }

        $w = imagesx($im);
        $h = imagesy($im);
        $result = null;

        if ($w >= 60 && $h >= 60) {
            $colorDist = static function (int $c1, int $c2): int {
                $r1 = ($c1 >> 16) & 0xFF; $g1 = ($c1 >> 8) & 0xFF; $b1 = $c1 & 0xFF;
                $r2 = ($c2 >> 16) & 0xFF; $g2 = ($c2 >> 8) & 0xFF; $b2 = $c2 & 0xFF;
                return abs($r1 - $r2) + abs($g1 - $g2) + abs($b1 - $b2);
            };

            $lx = min(12, (int)($w * 0.04));
            $rx = max($w - 13, (int)($w * 0.96));
            $ty = min(12, (int)($h * 0.03));
            $by = max($h - 13, (int)($h * 0.97));

            $topL = imagecolorat($im, $lx, $ty) & 0xFFFFFF;
            $topR = imagecolorat($im, $rx, $ty) & 0xFFFFFF;
            $botL = imagecolorat($im, $lx, $by) & 0xFFFFFF;
            $botR = imagecolorat($im, $rx, $by) & 0xFFFFFF;

            $tr = ($topL >> 16) & 0xFF; $tg = ($topL >> 8) & 0xFF; $tb = $topL & 0xFF;
            $lumaTop = 0.299 * $tr + 0.587 * $tg + 0.114 * $tb;

            if ($colorDist($topL, $topR) <= 45 && $colorDist($botL, $botR) <= 45 && $colorDist($topL, $botL) >= 55 && $lumaTop >= 165) {
                $findSplit = static function ($im, int $x, int $h, int $topColor, int $botColor) use ($colorDist): ?int {
                    $splitY = null;
                    for ($y = 0; $y < $h; $y += 2) {
                        $c = imagecolorat($im, $x, $y) & 0xFFFFFF;
                        if ($colorDist($c, $botColor) <= 45 && $colorDist($c, $topColor) > 45) {
                            $splitY = $y;
                            break;
                        }
                    }
                    if ($splitY === null) return null;
                    $ok = 0; $tot = 0;
                    for ($y = 4; $y < $h - 4; $y += 8) {
                        $c = imagecolorat($im, $x, $y) & 0xFFFFFF;
                        $expected = ($y < $splitY - 6) ? $topColor : (($y > $splitY + 6) ? $botColor : null);
                        if ($expected === null) continue;
                        $tot++;
                        if ($colorDist($c, $expected) <= 45) $ok++;
                    }
                    return ($tot > 0 && ($ok / $tot) >= 0.85) ? $splitY : null;
                };

                $sL = $findSplit($im, $lx, $h, $topL, $botL);
                $sR = $findSplit($im, $rx, $h, $topR, $botR);
                if ($sL !== null && $sR !== null && abs($sL - $sR) <= (int)($h * 0.04)) {
                    $splitY = (int)round(($sL + $sR) / 2);
                    $splitPct = round(($splitY / $h) * 100, 1);
                    if ($splitPct >= 25 && $splitPct <= 78) {
                        $minContentY = $splitY;
                        for ($y = 4; $y < $splitY; $y += 3) {
                            for ($x = (int)($w * 0.2); $x < (int)($w * 0.8); $x += 6) {
                                $c = imagecolorat($im, $x, $y) & 0xFFFFFF;
                                if ($colorDist($c, $topL) > 35) {
                                    $minContentY = $y;
                                    break 2;
                                }
                            }
                        }
                        $distTop = max(1, $splitY - $minContentY);
                        $safeScale = min(1.08, max(1.02, round(($splitY / $distTop) - 0.015, 3)));
                        $result = [
                            'top_hex'   => sprintf('#%06X', $topL),
                            'bot_hex'   => sprintf('#%06X', $botL),
                            'split_pct' => $splitPct,
                            'scale'     => $safeScale,
                        ];
                    }
                }
            }
        }

        imagedestroy($im);
        if (count($mem_cache) > 40) {
            $mem_cache = array_slice($mem_cache, -20, null, true);
        }
        $mem_cache[$cache_key] = $result;
        @file_put_contents($cache_file, json_encode($mem_cache), LOCK_EX);
        return $result;
    }
}
?>
<!-- ========================================================================
     3. OPEN PRODUCT CATEGORY SHOWCASE (6 Pastel Editorial Cards — 3x2 Grid)
     ======================================================================== -->
<section class="dt-category-section" id="products">
  <script>
    (function(){
      var s = document.currentScript && document.currentScript.parentElement;
      if (s && !(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches)) {
        s.classList.add('dt-cat-anim-ready');
      }
    })();
  </script>

  <!-- Separate Heading Container -->
  <div class="dt-category-header-band">
    <div class="dt-category-container">
      <header class="dt-category-header">
        <span class="dt-category-eyebrow">
          <?php echo htmlspecialchars($sec_prod_cats['eyebrow'] ?? 'OUR PRODUCT COLLECTION'); ?>
        </span>
        <h2 class="dt-category-heading">
          <span><?php echo htmlspecialchars($sec_prod_cats['title_1'] ?? 'GOOD FOOD FOR'); ?></span>
          <span class="dt-category-heading-accent"><?php echo htmlspecialchars($sec_prod_cats['title_2'] ?? 'EVERY KITCHEN'); ?></span>
        </h2>
        <?php if (!empty($sec_prod_cats['tagline'])): ?>
          <p class="dt-category-hindi"><?php echo htmlspecialchars($sec_prod_cats['tagline']); ?></p>
        <?php endif; ?>
        <?php if (!empty($sec_prod_cats['description'])): ?>
          <p class="dt-category-subdesc"><?php echo htmlspecialchars($sec_prod_cats['description']); ?></p>
        <?php endif; ?>
      </header>
    </div>
  </div>

  <!-- 6 Pastel Product Category Cards Grid -->
  <div class="dt-category-scroll-track">
    <div class="dt-category-sticky-stage">
      <div class="dt-category-grid-band">
        <div class="dt-category-container">
          <div class="dt-category-grid">
            <?php foreach ($cat_items_active as $idx => $cat_card):
              $cat_num = str_pad((string)($idx + 1), 2, '0', STR_PAD_LEFT);
              $cat_key = $cat_card['key'] ?? ('cat_' . ($idx + 1));
              $cat_url = !empty($cat_card['target_url'])
                  ? $cat_card['target_url']
                  : ('products.php?category=' . urlencode($cat_key) . '#catalog');

              $img_raw = trim($cat_card['cover_img'] ?? '');
              $img_is_remote = (strpos($img_raw, 'http://') === 0 || strpos($img_raw, 'https://') === 0);
              $local_img_path = $img_is_remote ? '' : (__DIR__ . '/../' . ltrim($img_raw, '/'));
              $img_exists = !empty($img_raw) && ($img_is_remote || file_exists($local_img_path));
              $is_png = (strtolower(pathinfo(parse_url($img_raw, PHP_URL_PATH) ?: $img_raw, PATHINFO_EXTENSION)) === 'png');
              $dual_meta = ($img_exists && !$img_is_remote) ? dt_detect_dual_tone_poster($local_img_path) : null;
              $is_dual_poster = ($dual_meta !== null);
              $card_bg = $cat_pastel_by_key[$cat_key] ?? $cat_pastel_palette[$idx % count($cat_pastel_palette)];
              $card_style = $is_dual_poster
                  ? sprintf(
                      '--dt-dual-top: %s; --dt-dual-bot: %s; --dt-dual-split: %.1f%%; --dt-dual-scale: %.3f; --dt-dual-hover-scale: %.3f;',
                      $dual_meta['top_hex'],
                      $dual_meta['bot_hex'],
                      $dual_meta['split_pct'],
                      $dual_meta['scale'],
                      round($dual_meta['scale'] + 0.035, 3)
                  )
                  : ('background-color: ' . $card_bg . ';');
            ?>
            <article class="dt-category-item">
              <a href="<?php echo htmlspecialchars($cat_url); ?>"
                 class="dt-category-link<?php echo $is_dual_poster ? ' is-dual-poster' : ''; ?>"
                 style="<?php echo htmlspecialchars($card_style); ?>">
                <div class="dt-category-head">
                  <span class="dt-category-num"><?php echo $cat_num; ?></span>
                  <h3 class="dt-category-title"><?php echo htmlspecialchars($cat_card['title']); ?></h3>
                  <?php if (!empty($cat_card['desc'])): ?>
                    <p class="dt-category-desc"><?php echo htmlspecialchars($cat_card['desc']); ?></p>
                  <?php endif; ?>
                </div>

                <?php if ($is_dual_poster): ?><div class="dt-category-media-band"><?php endif; ?>
                <div class="dt-category-media">
                  <?php if ($img_exists): ?>
                    <img src="<?php echo htmlspecialchars($img_raw); ?>"
                         alt="<?php echo htmlspecialchars($cat_card['title'] . ' — ' . ($cat_card['desc'] ?? 'Double Trishul Foods')); ?>"
                         class="dt-category-img<?php echo $is_png ? ' is-transparent-png' : ''; ?>"
                         loading="lazy"
                         decoding="async">
                  <?php else: ?>
                    <span class="dt-category-fallback-text"><?php echo htmlspecialchars($cat_card['title']); ?></span>
                  <?php endif; ?>
                </div>
                <?php if ($is_dual_poster): ?></div><?php endif; ?>

                <div class="dt-category-foot">
                  <span class="dt-category-cta">
                    <span>Explore Category</span>
                    <i class="ri-arrow-right-line dt-category-arrow" aria-hidden="true"></i>
                  </span>
                </div>
              </a>
            </article>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
