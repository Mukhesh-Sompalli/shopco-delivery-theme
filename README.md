# ShopCo Mobile Theme - Delivery Package

Files included:
- shopco-theme/ (WordPress theme, drop into wp-content/themes/)
- acf-json/ (ACF JSON field groups for Homepage Options and Product fields)
- products_import_template.csv (WooCommerce CSV import template)
- video_script.txt (3-minute demo script)
- README.md (this file)

## Quick local setup (Windows/Mac/Linux)
1. Install LocalWP, XAMPP, or MAMP and create a local WordPress site.
2. Copy `shopco-theme` folder into `wp-content/themes/`.
3. Activate the theme in WP Admin -> Appearance -> Themes.
4. Install & activate **Advanced Custom Fields** (ACF). ACF Pro recommended to use Options Page.
5. Import ACF field groups:
   - Go to Custom Fields -> Tools -> Import JSON and import files from `acf-json/`.
   - Or recreate fields manually matching names in the JSON.
6. If you want WooCommerce features, install **WooCommerce**. Alternatively the theme uses a custom Product CPT.
7. Create Product posts (Products -> Add New) and add ACF fields: price, original_price, gallery, rating, colors, sizes.
8. In WP Admin, go to Homepage Settings (under left menu) and set Announcement, Hero, Brand Logos and New Arrivals category or products.
9. Visit front page on mobile (use Chrome DevTools device toolbar) and test.

## Product CSV import
- Use `products_import_template.csv` as a starting CSV for importing products (WooCommerce Product CSV importer).
- After import, edit each product to add ACF fields (price, gallery, etc.) or adapt the CSV to include custom meta.

## Files location inside package:
/mnt/data/shopco-delivery

