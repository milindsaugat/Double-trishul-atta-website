<?php
/**
 * Double Trishul Foods — 1-Click Database Migrator & Sync Tool
 * Works seamlessly on both Localhost (double_trishul_db) & Hostinger (u797126708_doubletrishul).
 */
require_once __DIR__ . '/includes/db.php';

$setup_sql_path = __DIR__ . '/database/setup.sql';
$pdo = get_db();
$is_connected = ($pdo instanceof PDO);

$flash_type = '';
$flash_msg  = '';

/**
 * Character-aware SQL splitter (handles semicolons inside quotes, escaped quotes, and comments).
 */
function dt_split_sql_statements(string $sql): array {
    $statements = [];
    $len = strlen($sql);
    $buf = '';
    $in_single = false;
    $in_double = false;
    $in_backtick = false;

    for ($i = 0; $i < $len; $i++) {
        $ch = $sql[$i];
        $next = ($i + 1 < $len) ? $sql[$i + 1] : '';

        // Skip -- or # line comments outside strings
        if (!$in_single && !$in_double && !$in_backtick) {
            if (($ch === '-' && $next === '-' && ($i + 2 >= $len || $sql[$i + 2] === ' ' || $sql[$i + 2] === "\t" || $sql[$i + 2] === "\r" || $sql[$i + 2] === "\n")) || $ch === '#') {
                while ($i < $len && $sql[$i] !== "\n") {
                    $i++;
                }
                continue;
            }
            if ($ch === '/' && $next === '*') {
                $is_conditional = ($i + 2 < $len && $sql[$i + 2] === '!');
                $end = strpos($sql, '*/', $i + 2);
                if ($end === false) {
                    break;
                }
                if ($is_conditional) {
                    $buf .= substr($sql, $i, $end - $i + 2);
                }
                $i = $end + 1;
                continue;
            }
        }

        if ($ch === "'" && !$in_double && !$in_backtick) {
            // Check backslash escape inside single quotes
            $bs = 0;
            for ($j = $i - 1; $j >= 0 && $sql[$j] === '\\'; $j--) {
                $bs++;
            }
            if ($bs % 2 === 0) {
                if ($in_single && $next === "'") {
                    $buf .= "''";
                    $i++;
                    continue;
                }
                $in_single = !$in_single;
            }
        } elseif ($ch === '"' && !$in_single && !$in_backtick) {
            $bs = 0;
            for ($j = $i - 1; $j >= 0 && $sql[$j] === '\\'; $j--) {
                $bs++;
            }
            if ($bs % 2 === 0) {
                $in_double = !$in_double;
            }
        } elseif ($ch === '`' && !$in_single && !$in_double) {
            $in_backtick = !$in_backtick;
        }

        if ($ch === ';' && !$in_single && !$in_double && !$in_backtick) {
            $stmt = trim($buf);
            if ($stmt !== '') {
                $statements[] = $stmt;
            }
            $buf = '';
            continue;
        }

        $buf .= $ch;
    }

    $tail = trim($buf);
    if ($tail !== '') {
        $statements[] = $tail;
    }

    return $statements;
}

/**
 * Execute an SQL dump string into active PDO connection safely.
 */
function dt_execute_sql_dump(PDO $pdo, string $sql_raw): array {
    // Handle UTF-16 LE/BE or UTF-8 BOM safely if an external dump tool added encoding headers
    if (substr($sql_raw, 0, 2) === "\xFF\xFE") {
        $sql_raw = function_exists('mb_convert_encoding')
            ? mb_convert_encoding(substr($sql_raw, 2), 'UTF-8', 'UTF-16LE')
            : substr($sql_raw, 2);
    } elseif (substr($sql_raw, 0, 2) === "\xFE\xFF") {
        $sql_raw = function_exists('mb_convert_encoding')
            ? mb_convert_encoding(substr($sql_raw, 2), 'UTF-8', 'UTF-16BE')
            : substr($sql_raw, 2);
    }
    $sql_raw = preg_replace('/^\xEF\xBB\xBF/', '', $sql_raw);
    $stmts = dt_split_sql_statements($sql_raw);
    $executed = 0;

    $pdo->exec("SET FOREIGN_KEY_CHECKS=0");
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");

    foreach ($stmts as $stmt) {
        // Ignore database-creation or hard-coded USE statements so active DB_NAME is always targeted
        if (preg_match('/^\s*(CREATE\s+DATABASE|USE\s+)/i', $stmt)) {
            continue;
        }
        $pdo->exec($stmt);
        $executed++;
    }

    $pdo->exec("SET FOREIGN_KEY_CHECKS=1");
    return ['count' => $executed];
}

// Handle 1-Click Download Full .SQL Dump
if (isset($_GET['action']) && $_GET['action'] === 'download_sql') {
    if (!$is_connected) {
        $flash_type = 'error';
        $flash_msg = 'Download Error: Database connection failed. Please verify database credentials in includes/db.php.';
    } else {
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        $dump  = "-- ========================================================================\n";
        $dump .= "-- Double Trishul Foods — Standalone Database Backup\n";
        $dump .= "-- Source Database: " . DB_NAME . " | Exported: " . date('Y-m-d H:i:s') . "\n";
        $dump .= "-- ========================================================================\n\n";
        $dump .= "SET NAMES utf8mb4;\n";
        $dump .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tables as $tbl) {
            $safe_tbl = str_replace('`', '', $tbl);
            $create_row = $pdo->query("SHOW CREATE TABLE `{$safe_tbl}`")->fetch(PDO::FETCH_NUM);
            $create_sql = $create_row[1] ?? '';
            $dump .= "DROP TABLE IF EXISTS `{$safe_tbl}`;\n";
            $dump .= $create_sql . ";\n\n";

            $rows = $pdo->query("SELECT * FROM `{$safe_tbl}`")->fetchAll(PDO::FETCH_ASSOC);
            if (!empty($rows)) {
                $cols = array_map(static function ($c) {
                    return '`' . str_replace('`', '``', $c) . '`';
                }, array_keys($rows[0]));
                $col_list = implode(', ', $cols);

                foreach (array_chunk($rows, 25) as $chunk) {
                    $values_sql = [];
                    foreach ($chunk as $row) {
                        $vals = [];
                        foreach ($row as $v) {
                            $vals[] = ($v === null) ? 'NULL' : $pdo->quote((string)$v);
                        }
                        $values_sql[] = '(' . implode(', ', $vals) . ')';
                    }
                    $dump .= "INSERT INTO `{$safe_tbl}` ({$col_list}) VALUES\n" . implode(",\n", $values_sql) . ";\n\n";
                }
            }
        }

        $dump .= "SET FOREIGN_KEY_CHECKS=1;\n";

        header('Content-Type: application/sql; charset=utf-8');
        header('Content-Disposition: attachment; filename="double_trishul_backup.sql"');
        header('Content-Length: ' . strlen($dump));
        echo $dump;
        exit;
    }
}

// Handle 1-Click Execute Import / Custom SQL Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $post_action = $_POST['action'] ?? '';
    if (!$is_connected) {
        $flash_type = 'error';
        $flash_msg = 'Import Error: Database connection failed. Please verify database credentials in includes/db.php.';
    } elseif ($post_action === 'import_default') {
        if (!file_exists($setup_sql_path)) {
            $flash_type = 'error';
            $flash_msg = 'Import Error: database/setup.sql file was not found.';
        } else {
            try {
                $sql_data = file_get_contents($setup_sql_path);
                $res = dt_execute_sql_dump($pdo, $sql_data);
                $flash_type = 'success';
                $flash_msg = 'Sync Successful: Executed ' . intval($res['count']) . ' SQL statements into ' . htmlspecialchars(DB_NAME) . '. Live database is now up to date!';
            } catch (Throwable $e) {
                $flash_type = 'error';
                $flash_msg = 'Import Error: ' . $e->getMessage();
            }
        }
    } elseif ($post_action === 'import_uploaded') {
        if (empty($_FILES['sql_file']['tmp_name']) || !is_uploaded_file($_FILES['sql_file']['tmp_name'])) {
            $flash_type = 'error';
            $flash_msg = 'Upload Error: Please choose a valid .sql file first.';
        } else {
            try {
                $sql_data = file_get_contents($_FILES['sql_file']['tmp_name']);
                $res = dt_execute_sql_dump($pdo, $sql_data);
                $flash_type = 'success';
                $flash_msg = 'Custom SQL Imported: Executed ' . intval($res['count']) . ' statements into ' . htmlspecialchars(DB_NAME) . '.';
            } catch (Throwable $e) {
                $flash_type = 'error';
                $flash_msg = 'Import Error: ' . $e->getMessage();
            }
        }
    }
}

// Gather live table stats
$table_stats = [];
$total_rows = 0;
if ($is_connected) {
    try {
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $tbl) {
            $safe_tbl = str_replace('`', '', $tbl);
            $cnt = (int)$pdo->query("SELECT COUNT(*) FROM `{$safe_tbl}`")->fetchColumn();
            $total_rows += $cnt;
            $table_stats[] = ['name' => $tbl, 'rows' => $cnt];
        }
    } catch (Throwable $e) {
        $flash_type = $flash_type ?: 'error';
        $flash_msg = $flash_msg ?: ('Query Error: ' . $e->getMessage());
    }
}

$sql_file_exists = file_exists($setup_sql_path);
$sql_file_kb = $sql_file_exists ? round(filesize($setup_sql_path) / 1024, 1) : 0;
$sql_file_date = $sql_file_exists ? date('d M Y, h:i A', filemtime($setup_sql_path)) : 'Missing';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Double Trishul — 1-Click Database Sync & Migrator</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/png" href="assets/img/logo/favicon.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <style>
    :root {
      --dt-red: #B81D24;
      --dt-gold: #C59B27;
      --dt-gold-border: rgba(197, 155, 39, 0.42);
      --dt-canvas: #FCFAF7;
      --dt-canvas-alt: #F7F3EB;
      --dt-heading: #2C221A;
      --dt-muted: #5F5349;
    }
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
      background: var(--dt-canvas-alt);
      color: var(--dt-heading);
      padding: 28px 16px 48px;
      line-height: 1.5;
    }
    .migrator-shell {
      max-width: 980px;
      margin: 0 auto;
      background: #FFFFFF;
      border: 1.5px dashed var(--dt-gold-border);
      border-radius: 20px;
      padding: 28px;
      box-shadow: 0 12px 34px rgba(44, 34, 26, 0.06);
    }
    .migrator-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
      padding-bottom: 18px;
      border-bottom: 1px dashed rgba(197, 155, 39, 0.35);
      margin-bottom: 20px;
    }
    .brand-title {
      display: flex;
      align-items: center;
      gap: 12px;
    }
    .brand-title img { height: 42px; width: auto; }
    .brand-title h1 {
      font-family: 'Marcellus', serif;
      font-size: 1.35rem;
      color: var(--dt-heading);
    }
    .env-pill {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.78rem;
      font-weight: 700;
      padding: 6px 12px;
      border-radius: 999px;
      background: var(--dt-canvas-alt);
      border: 1px dashed var(--dt-gold-border);
      color: var(--dt-heading);
    }
    .notice-box {
      padding: 14px 16px;
      border-radius: 12px;
      margin-bottom: 20px;
      font-size: 0.9rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .notice-box.is-error {
      background: #FCEEEF;
      border: 1px solid #E9B9BE;
      color: #9A1B22;
    }
    .notice-box.is-success {
      background: #EDF9F1;
      border: 1px solid #B7E4C7;
      color: #146C43;
    }
    .stats-row {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 14px;
      margin-bottom: 24px;
    }
    .stat-box {
      background: var(--dt-canvas);
      border: 1.5px dashed rgba(197, 155, 39, 0.35);
      border-radius: 14px;
      padding: 16px 18px;
    }
    .stat-label {
      font-size: 0.72rem;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: var(--dt-muted);
      margin-bottom: 6px;
    }
    .stat-main {
      font-family: 'Space Grotesk', sans-serif;
      font-size: 1.15rem;
      font-weight: 700;
      word-break: break-all;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .stat-sub {
      font-size: 0.78rem;
      color: var(--dt-muted);
      margin-top: 4px;
      word-break: break-all;
    }
    .dot {
      width: 11px;
      height: 11px;
      border-radius: 50%;
      display: inline-block;
      flex-shrink: 0;
    }
    .dot.ok { background: #198754; }
    .dot.fail { background: #DC3545; }
    .ops-heading {
      font-size: 1.05rem;
      font-weight: 700;
      margin-bottom: 14px;
      display: flex;
      align-items: center;
      gap: 8px;
    }
    .ops-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
      margin-bottom: 22px;
    }
    .op-card {
      background: #FFFFFF;
      border: 1.5px dashed var(--dt-gold-border);
      border-radius: 14px;
      padding: 18px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }
    .op-card h3 { font-size: 0.98rem; font-weight: 700; margin-bottom: 4px; }
    .op-card p { font-size: 0.84rem; color: var(--dt-muted); }
    .btn-op {
      width: 100%;
      border: none;
      border-radius: 999px;
      padding: 12px 18px;
      font-family: inherit;
      font-size: 0.92rem;
      font-weight: 700;
      color: #FFFFFF;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      text-decoration: none;
      transition: transform 0.2s ease, opacity 0.2s ease;
    }
    .btn-op:hover { transform: translateY(-2px); opacity: 0.95; }
    .btn-green { background: #1E7E4C; }
    .btn-blue { background: #0D6EFD; }
    .btn-red { background: var(--dt-red); }
    .upload-bar {
      background: var(--dt-canvas);
      border: 1.5px dashed var(--dt-gold-border);
      border-radius: 14px;
      padding: 14px 18px;
      margin-bottom: 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 12px;
    }
    .upload-bar form {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      width: 100%;
      justify-content: space-between;
    }
    .upload-bar input[type="file"] { font-size: 0.84rem; }
    .table-wrap {
      border-radius: 12px;
      overflow: hidden;
      border: 1px solid rgba(44, 34, 26, 0.12);
    }
    table { width: 100%; border-collapse: collapse; font-size: 0.88rem; }
    thead th {
      background: #1C1C1C;
      color: #FFFFFF;
      text-align: left;
      padding: 11px 14px;
      font-weight: 700;
    }
    tbody td {
      padding: 10px 14px;
      border-bottom: 1px solid rgba(44, 34, 26, 0.08);
    }
    tbody tr:last-child td { border-bottom: none; }
    .badge-ok {
      display: inline-block;
      background: #EDF9F1;
      color: #146C43;
      font-size: 0.75rem;
      font-weight: 700;
      padding: 3px 10px;
      border-radius: 999px;
    }
    .footer-links {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 10px;
      font-size: 0.84rem;
    }
    .footer-links a { color: var(--dt-red); font-weight: 700; text-decoration: none; }
    @media (max-width: 767px) {
      .migrator-shell { padding: 18px; }
      .stats-row, .ops-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <div class="migrator-shell">
    <div class="migrator-top">
      <div class="brand-title">
        <img src="assets/img/logo/logo.png" alt="Double Trishul" onerror="this.style.display='none'">
        <div>
          <h1>Double Trishul — 1-Click Database Migrator</h1>
          <div style="font-size: 0.8rem; color: var(--dt-muted);">
            Auto Environment Sync (Localhost &amp; Hostinger Cloud)
          </div>
        </div>
      </div>
      <span class="env-pill">
        <i class="ri-server-line"></i>
        <?php echo IS_LOCAL_ENV ? 'LOCALHOST (XAMPP)' : 'HOSTINGER LIVE SERVER'; ?>
      </span>
    </div>

    <?php if ($flash_msg !== ''): ?>
      <div class="notice-box <?php echo $flash_type === 'success' ? 'is-success' : 'is-error'; ?>">
        <i class="<?php echo $flash_type === 'success' ? 'ri-checkbox-circle-line' : 'ri-error-warning-line'; ?>"></i>
        <span><?php echo $flash_msg; ?></span>
      </div>
    <?php elseif (!$is_connected): ?>
      <div class="notice-box is-error">
        <i class="ri-error-warning-line"></i>
        <span>Database connection failed. Please verify database credentials in <code>includes/db.php</code>.</span>
      </div>
    <?php endif; ?>

    <div class="stats-row">
      <div class="stat-box">
        <div class="stat-label">DB Status</div>
        <div class="stat-main">
          <span class="dot <?php echo $is_connected ? 'ok' : 'fail'; ?>"></span>
          <span style="color: <?php echo $is_connected ? '#198754' : '#DC3545'; ?>;">
            <?php echo $is_connected ? 'Connected' : 'Disconnected'; ?>
          </span>
        </div>
        <div class="stat-sub">Driver: PDO MySQL utf8mb4</div>
      </div>

      <div class="stat-box">
        <div class="stat-label">Target Database</div>
        <div class="stat-main"><?php echo htmlspecialchars(DB_NAME); ?></div>
        <div class="stat-sub">Host: <?php echo htmlspecialchars(DB_HOST); ?> | User: <?php echo htmlspecialchars(DB_USER); ?></div>
      </div>

      <div class="stat-box">
        <div class="stat-label">Total Tables &amp; Rows</div>
        <div class="stat-main" style="color: #0D6EFD;">
          <?php echo count($table_stats); ?> Tables · <?php echo number_format($total_rows); ?> Records
        </div>
        <div class="stat-sub">
          Seed Dump: <?php echo $sql_file_exists ? ($sql_file_kb . ' KB (' . $sql_file_date . ')') : 'Missing database/setup.sql'; ?>
        </div>
      </div>
    </div>

    <div class="ops-heading">
      <i class="ri-flashlight-line" style="color: var(--dt-gold);"></i>
      <span>1-Click Operations</span>
    </div>

    <div class="ops-grid">
      <div class="op-card">
        <div>
          <h3>1-Click Import / Sync All Tables</h3>
          <p>Automatically creates all tables and syncs all local products, recipes, CMS settings, and batches from <code>database/setup.sql</code> into <strong><?php echo htmlspecialchars(DB_NAME); ?></strong>.</p>
        </div>
        <form method="POST" onsubmit="return confirm('Sync all tables and data into <?php echo htmlspecialchars(DB_NAME); ?>?');">
          <input type="hidden" name="action" value="import_default">
          <button type="submit" class="btn-op btn-green">
            <i class="ri-upload-cloud-2-line"></i>
            <span>1-Click Execute Import</span>
          </button>
        </form>
      </div>

      <div class="op-card">
        <div>
          <h3>1-Click Download Full .SQL Dump</h3>
          <p>Generates and downloads a complete standalone <code>double_trishul_backup.sql</code> file from the active database with all tables and data.</p>
        </div>
        <a href="?action=download_sql" class="btn-op btn-blue">
          <i class="ri-download-2-line"></i>
          <span>Download .SQL File</span>
        </a>
      </div>
    </div>

    <div class="upload-bar">
      <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="action" value="import_uploaded">
        <div>
          <strong style="font-size: 0.88rem;">Optional: Upload Custom <code>.sql</code> File</strong>
          <div style="font-size: 0.78rem; color: var(--dt-muted);">Import any manual phpMyAdmin export directly into <code><?php echo htmlspecialchars(DB_NAME); ?></code></div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
          <input type="file" name="sql_file" accept=".sql" required>
          <button type="submit" class="btn-op btn-red" style="width: auto; padding: 9px 18px; font-size: 0.84rem;">
            <i class="ri-database-2-line"></i> Upload &amp; Import
          </button>
        </div>
      </form>
    </div>

    <div class="ops-heading" style="margin-bottom: 10px;">
      <i class="ri-bar-chart-box-line" style="color: var(--dt-red);"></i>
      <span>Current Database Tables Overview</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th style="width: 60px;">#</th>
            <th>Table Name</th>
            <th style="width: 140px;">Records</th>
            <th style="width: 130px;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($table_stats)): ?>
            <tr>
              <td colspan="4" style="text-align: center; padding: 18px; color: var(--dt-muted);">
                No tables found yet in this database. Click '1-Click Execute Import' above.
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($table_stats as $i => $t): ?>
              <tr>
                <td><?php echo $i + 1; ?></td>
                <td><code><?php echo htmlspecialchars($t['name']); ?></code></td>
                <td><strong><?php echo number_format($t['rows']); ?></strong></td>
                <td><span class="badge-ok">Active</span></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <div class="footer-links">
      <a href="./">&larr; Back to Website Homepage</a>
      <a href="admin/">Open Admin Dashboard &rarr;</a>
    </div>
  </div>
</body>
</html>
