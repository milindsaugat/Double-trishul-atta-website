# ⚡ Fast PHP Task Execution & Clean Code Standards

## 1. Zero Time-Taking Workflows
- **No Guessing**: Inspect dependencies, includes, and database schemas before editing code.
- **Batch Processing**: Run all independent checks, searches, and reads in parallel.
- **Fast Turnaround**: Implement complete, robust solutions in a single step rather than multi-turn back-and-forth.

## 2. Dependency Checklist Before Running Any Page
Every page must have access to:
- `includes/db.php` -> PDO singleton & dynamic query helpers.
- `includes/cta-banner.php` -> Global order call-to-action banner.
- `includes/section-brand-owners.php` -> Leadership component.
- `admin/includes/auth.php` -> Admin authentication barrier.

## 3. Performance & Fallback Guarantee
- Never allow broken `<img>` tags on frontend pages.
- If an image path is missing on local disk, check if it can be fetched from `https://doubletrishulatta.com/uploads/cms/` or display the themed category vector icon fallback.
- Test changes instantly using the PHP CLI linting & error inspection suite before declaring completion.
