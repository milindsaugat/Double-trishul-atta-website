<?php
/**
 * Double Trishul Admin API — Site Content CRUD Controller
 * Supports saving & fetching editable home page sections
 */
require_once __DIR__ . '/../includes/auth.php';
require_admin_login();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../../includes/db.php';

$inputJSON = file_get_contents('php://input');
$data = json_decode($inputJSON, true) ?? $_POST ?? [];

$action = $data['action'] ?? $_GET['action'] ?? '';

try {
    // Save Single Setting
    if ($action === 'save_setting') {
        $key = trim($data['key'] ?? '');
        $value = is_array($data['value']) ? json_encode($data['value'], JSON_UNESCAPED_UNICODE) : trim($data['value'] ?? '');
        $desc = trim($data['description'] ?? '');

        if (empty($key)) {
            echo json_encode(['success' => false, 'message' => 'Setting key is required.']);
            exit;
        }

        $existing = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
        if ($existing) {
            db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = :k", ['k' => $key, 'v' => $value]);
        } else {
            db_query("INSERT INTO `site_settings` (`setting_key`, `setting_value`, `description`) VALUES (:k, :v, :d)", ['k' => $key, 'v' => $value, 'd' => $desc]);
        }

        // Keep legacy CTA mirror keys synced whenever site_global_cta is saved
        if ($key === 'site_global_cta') {
            foreach (['home_sec_cta', 'contact_sec_cta'] as $mirrorKey) {
                $hasMirror = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = :mk", ['mk' => $mirrorKey]);
                if ($hasMirror) {
                    db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = :mk", ['v' => $value, 'mk' => $mirrorKey]);
                } else {
                    db_query("INSERT INTO `site_settings` (`setting_key`, `setting_value`, `description`) VALUES (:mk, :v, 'Mirrored Global CTA')", ['mk' => $mirrorKey, 'v' => $value]);
                }
            }
        }

        // Universal Contact Bridge: If contact channels was updated, auto-sync phone to all cards, facilities, and CTA banners
        if ($key === 'contact_sec_channels' && is_array($data['value'])) {
            $val = $data['value'];
            $newPhone = !empty($val['c1_phone1']) ? trim($val['c1_phone1']) : '';
            if (empty($newPhone) || $newPhone === '+919319143401' || $newPhone === '+91 93191 43401') {
                if (!empty($val['c3_phone']) && $val['c3_phone'] !== '+91 93191 43401' && $val['c3_phone'] !== '+919319143401') {
                    $newPhone = trim($val['c3_phone']);
                }
            }
            if (!empty($val['master_phone'])) {
                $newPhone = trim($val['master_phone']);
            }

            if (!empty($newPhone)) {
                $cleanPhone = preg_replace('/[^\d\+]/', '', $newPhone);

                // 1. Sync c1_phone1, c1_btn_url, c3_phone in contact_sec_channels
                $val['c1_phone1'] = $newPhone;
                $val['c1_btn_url'] = 'tel:' . $cleanPhone;
                $val['c3_phone'] = $newPhone;
                $updatedValJson = json_encode($val, JSON_UNESCAPED_UNICODE);
                db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'contact_sec_channels'", ['v' => $updatedValJson]);

                // 2. Sync to site_master_contact & email_support
                $supportEmail = !empty($val['c2_email1']) ? trim($val['c2_email1']) : 'support@doubletrishulatta.com';
                $masterData = [
                    'phone_primary' => $newPhone,
                    'phone_tollfree' => $val['c1_phone2'] ?? '1800 891 6864',
                    'email_primary' => $supportEmail,
                    'email_info' => $val['c2_email2'] ?? 'Info@Doubletrishul.com',
                    'facebook_url' => $val['facebook_url'] ?? 'https://www.facebook.com/DoubleTrishulAata/',
                    'instagram_url' => $val['instagram_url'] ?? 'https://www.instagram.com/double_trishul/'
                ];
                $hasSup = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = 'email_support'");
                if ($hasSup) {
                    db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'email_support'", ['v' => $supportEmail]);
                }
                $masterJson = json_encode($masterData, JSON_UNESCAPED_UNICODE);
                $hasMaster = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = 'site_master_contact'");
                if ($hasMaster) {
                    db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'site_master_contact'", ['v' => $masterJson]);
                } else {
                    db_query("INSERT INTO `site_settings` (`setting_key`, `setting_value`, `description`) VALUES ('site_master_contact', :v, 'Master Global Contact Provider')", ['v' => $masterJson]);
                }

                // 3. Sync home_sec_cta phone
                $ctaRow = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'home_sec_cta'");
                if ($ctaRow && !empty($ctaRow['setting_value'])) {
                    $ctaDecoded = json_decode($ctaRow['setting_value'], true);
                    if (is_array($ctaDecoded)) {
                        $ctaDecoded['phone'] = $newPhone;
                        db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'home_sec_cta'", [
                            'v' => json_encode($ctaDecoded, JSON_UNESCAPED_UNICODE)
                        ]);
                    }
                }

                // 4. Sync contact_sec_cta phone and button
                $ctCtaRow = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'contact_sec_cta'");
                if ($ctCtaRow && !empty($ctCtaRow['setting_value'])) {
                    $ctCtaDecoded = json_decode($ctCtaRow['setting_value'], true);
                    if (is_array($ctCtaDecoded)) {
                        $ctCtaDecoded['phone'] = $newPhone;
                        $ctCtaDecoded['btn2_text'] = 'Call ' . $newPhone;
                        $ctCtaDecoded['btn2_url'] = 'tel:' . $cleanPhone;
                        db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'contact_sec_cta'", [
                            'v' => json_encode($ctCtaDecoded, JSON_UNESCAPED_UNICODE)
                        ]);
                    }
                }

                // 5. Sync contact_sec_facilities (Unit 1A Head Office Phone)
                $facRow = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'contact_sec_facilities'");
                if ($facRow && !empty($facRow['setting_value'])) {
                    $facDecoded = json_decode($facRow['setting_value'], true);
                    if (is_array($facDecoded)) {
                        $facDecoded['u1_phone'] = $newPhone;
                        db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'contact_sec_facilities'", [
                            'v' => json_encode($facDecoded, JSON_UNESCAPED_UNICODE)
                        ]);
                    }
                }

                // 6. Sync site_global_cta
                $globRow = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'site_global_cta'");
                if ($globRow && !empty($globRow['setting_value'])) {
                    $globDecoded = json_decode($globRow['setting_value'], true);
                    if (is_array($globDecoded)) {
                        $globDecoded['phone'] = $newPhone;
                        $globDecoded['btn2_text'] = 'Call ' . $newPhone;
                        $globDecoded['btn2_url'] = 'tel:' . $cleanPhone;
                        db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'site_global_cta'", [
                            'v' => json_encode($globDecoded, JSON_UNESCAPED_UNICODE)
                        ]);
                    }
                }
            }
        }

        // Legacy CTA Banner Bridge: Only run for legacy keys without overwriting Universal CTA image/layout/theme fields
        if (in_array($key, ['home_sec_cta', 'contact_sec_cta']) && is_array($data['value'])) {
            $ctaVal = $data['value'];
            $ctaPhone = !empty($ctaVal['phone']) ? trim($ctaVal['phone']) : '';
            $cleanCtaPhone = preg_replace('/[^\d\+]/', '', $ctaPhone);

            // Preserve existing universal fields (image_url, layout, bg_color, trust_items, etc.)
            $existingGlobRow = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'site_global_cta'");
            $existingGlob = ($existingGlobRow && !empty($existingGlobRow['setting_value']))
                ? (json_decode($existingGlobRow['setting_value'], true) ?: [])
                : [];

            $mergedCta = array_merge($existingGlob, $ctaVal);
            if (!empty($ctaPhone)) {
                $mergedCta['phone'] = $ctaPhone;
                $mergedCta['btn2_url'] = 'tel:' . $cleanCtaPhone;
            }
            $canonicalJson = json_encode($mergedCta, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

            foreach (['site_global_cta', 'home_sec_cta', 'contact_sec_cta'] as $k) {
                $has = db_fetch_one("SELECT id FROM `site_settings` WHERE `setting_key` = :k", ['k' => $k]);
                if ($has) {
                    db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = :k", ['k' => $k, 'v' => $canonicalJson]);
                } else {
                    db_query("INSERT INTO `site_settings` (`setting_key`, `setting_value`, `description`) VALUES (:k, :v, 'Global CTA Banner')", ['k' => $k, 'v' => $canonicalJson]);
                }
            }

            if (!empty($ctaPhone)) {
                $chanRow = db_fetch_one("SELECT `setting_value` FROM `site_settings` WHERE `setting_key` = 'contact_sec_channels'");
                if ($chanRow && !empty($chanRow['setting_value'])) {
                    $chanDecoded = json_decode($chanRow['setting_value'], true);
                    if (is_array($chanDecoded)) {
                        $chanDecoded['c1_phone1'] = $ctaPhone;
                        $chanDecoded['c1_btn_url'] = 'tel:' . $cleanCtaPhone;
                        $chanDecoded['c3_phone'] = $ctaPhone;
                        db_query("UPDATE `site_settings` SET `setting_value` = :v WHERE `setting_key` = 'contact_sec_channels'", [
                            'v' => json_encode($chanDecoded, JSON_UNESCAPED_UNICODE)
                        ]);
                    }
                }
            }
        }

        echo json_encode(['success' => true, 'message' => 'Content updated successfully!']);
        exit;
    }

    // Delete Single Inquiry
    if ($action === 'delete_inquiry') {
        $inqId = (int)($data['id'] ?? 0);
        if ($inqId <= 0) {
            echo json_encode(['success' => false, 'message' => 'Invalid inquiry ID.']);
            exit;
        }
        db_query("DELETE FROM `inquiries` WHERE `id` = :id", ['id' => $inqId]);
        echo json_encode(['success' => true, 'message' => 'Inquiry deleted successfully!']);
        exit;
    }

    // Delete All Inquiries
    if ($action === 'delete_all_inquiries') {
        db_query("DELETE FROM `inquiries`");
        echo json_encode(['success' => true, 'message' => 'All inquiries cleared successfully!']);
        exit;
    }

    // Get Single Setting
    if ($action === 'get_setting') {
        $key = trim($_GET['key'] ?? $data['key'] ?? '');
        $setting = db_fetch_one("SELECT * FROM `site_settings` WHERE `setting_key` = :k", ['k' => $key]);
        $val = $setting ? $setting['setting_value'] : null;
        $decoded = $val ? json_decode($val, true) : null;
        echo json_encode(['success' => true, 'data' => $decoded !== null ? $decoded : $val]);
        exit;
    }

    // Get All Home Settings
    if ($action === 'get_all_home_settings') {
        $rows = db_fetch_all("SELECT `setting_key`, `setting_value` FROM `site_settings`");
        $settings = [];
        foreach ($rows as $r) {
            $dec = json_decode($r['setting_value'], true);
            $settings[$r['setting_key']] = ($dec !== null) ? $dec : $r['setting_value'];
        }
        echo json_encode(['success' => true, 'settings' => $settings]);
        exit;
    }

    echo json_encode(['success' => false, 'message' => 'Invalid action']);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
