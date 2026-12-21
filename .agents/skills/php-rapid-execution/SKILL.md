---
name: php-rapid-execution
description: High-speed, zero-delay, rapid PHP task execution engine for Double Trishul Foods. Enforces instant debugging, batch validation, PDO MySQL performance, and zero-regression workflows.
---

# ⚡ PHP Rapid Execution & High-Speed Performance Skill

## Core Directive: Fast, Efficient & Zero Time-Taking Workflows
Whenever performing PHP tasks for Double Trishul Foods:
1. **Never Waste Iterations on Trial & Error**: Inspect all required files, includes, and database tables in one single batch before making edits.
2. **Instant Batch Diagnostics**: Use parallel linting and strict PHP CLI verification to detect errors instantly.
3. **Prepared PDO Excellence**: Always use `db_query()`, `db_fetch_one()`, and `db_fetch_all()` with parameterized inputs for security and speed.
4. **Dual Environment Awareness**: Automatically handle Localhost (XAMPP `127.0.0.1:3306`, root, empty password, `double_trishul_db`) and Hostinger Cloud without hardcoding credentials.
5. **UTF-8 & Hindi Preservation**: All text queries and JSON encoding must use `JSON_UNESCAPED_UNICODE` and `utf8mb4`.

---

## 🚀 Rapid Execution Protocol

### Step 1: Pre-Execution Environment & Dependency Check
Always ensure core includes are verified before touching page logic:
- `includes/db.php` -> Master PDO connector & site helpers
- `includes/cta-banner.php` -> Master order CTA component
- `includes/section-brand-owners.php` -> Leadership component
- `admin/includes/auth.php` -> Admin session authenticator

### Step 2: Instant Query & Data Access Patterns
```php
// Fetch single setting with instant default fallback
$setting = get_home_setting('key_name', $default_array);

// Fetch active products with ordering
$products = db_fetch_all("SELECT * FROM `products` WHERE `status` = 'in_stock' ORDER BY `sort_order` ASC");

// Safe Single Row Fetch
$product = db_fetch_one("SELECT * FROM `products` WHERE `slug` = :slug LIMIT 1", ['slug' => $slug]);
```

### Step 3: Fast Asset & Image Fallback Rule
When rendering images dynamically:
1. Verify if file exists locally or if `image_url` is populated.
2. If file is missing or `image_url` is empty, immediately display the themed vector icon fallback (`.dt-showcase-icon` or placeholder) — NEVER output a broken `<img>` tag.
3. If syncing from production, fetch directly from `https://doubletrishulatta.com/uploads/cms/`.

### Step 4: Rapid Validation One-Liner
Execute after any PHP task to ensure 100% clean output across all templates:
```powershell
$files = @("index.php", "products.php", "product-detail.php", "about-us.php", "recipes.php", "recipe-detail.php", "gallery.php", "contact.php", "admin\index.php")
foreach ($f in $files) {
    $out = & "C:\xampp\php\php.exe" -d display_errors=1 -f $f 2>&1
    $errs = $out | Select-String -Pattern "PHP Fatal error|PHP Warning|PHP Parse error"
    if ($errs) { Write-Host "ERRORS in $($f):" -ForegroundColor Red; $errs | ForEach-Object { Write-Host $_ } }
    else { Write-Host "OK: $($f)" -ForegroundColor Green }
}
```
