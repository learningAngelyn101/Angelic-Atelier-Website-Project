# Angelic Atelier — product update report

| Product | Previous name | Updated name | Price | Stock |
|---|---|---|---:|---:|
| id 3 | Double Zip Wallet | **Vivian** (second name: Double Zip) | ₱259.00 (was ₱139.00; old price rows kept as history) | 30 (existing, preserved) |
| id 12 (new) | — | **Flora** (second name: Printed Cotton Twill Coin Purse) | ₱109.00 | 25 |

## All products after migration

| id | Previous name | Title shown | Second name (in description) | Price | Stock | Photos |
|---:|---|---|---|---:|---:|---:|
| 1 | Valentina Wallet | Ynez | Long Wallet (Valentina) | ₱95.00 | 42 | 4 |
| 2 | Dotted Coin Purse | *(unchanged, not shown)* | — | ₱99.00 | 37 | 0 |
| 3 | Double Zip Wallet | Vivian | Double Zip | ₱259.00 | 30 | 3 |
| 4 | Thick Canvas Tote Bag | Daphne | Thick Canvas Tote Bag | ₱349.00 | 23 | 4 |
| 5 | Quilted Boston Bag | Fleurelle | Quilted Boston Bag | ₱499.00 | 19 | 2 |
| 6 | Triangular Make-up Pouch | Constantine | Triangular Stationary Pouch | ₱259.00 | 27 | 5 |
| 7 | Quilted Drawing Pouch | Charlotte | Quilted Drawstring Pouch | ₱199.00 | 29 | 3 |
| 8 | Foldable Patchwork Make-up Pouch | Yannie | Foldable Patchwork Make-up Pouch | ₱299.00 | 25 | 2 |
| 9 | Pure Silk Scrunchie | Ysabelle | Pure Silk Scrunchie | ₱59.00 | 55 | 3 |
| 10 | Printed Cotton Twill Scrunchie | Levvy | Printed Cotton Twill Scrunchie | ₱49.00 | 58 | 3 |
| 11 | Printed Cotton Twill Scrunchie with Ribbons | Eloise | Linen Scrunchie with Ribbon | ₱59.00 | 59 | 3 |
| 12 | — (new) | Flora | Printed Cotton Twill Coin Purse | ₱109.00 | 25 | 3 |

Only Vivian's price changed; every other price and stock count is as it was.

## Files changed / added
- SQL: `database/migration_001_products_update.sql` (new, non-destructive, re-runnable);
  `angelic_atelier_database.sql` (original seed + migration, for fresh installs);
  `database/original_angelic_atelier_database.sql` (untouched copy of the original).
- Schema additions: `product.second_name`, `product.description`, new table `product_image`.
- Site: `index.php`, `site.php`, `includes/helpers.php`, `views/*`, `assets/style.css`, `assets/site.js`.

## Items needing your decision
1. **Vivian's second name.** Your instructions say Vivian = old *Double Zip*, but the photo folder is
   named "Vivian - Dotted Mini Purse" and the photos show a brown polka-dot mini bag with a flap and
   snap, not a visible double-zip wallet. I followed your explicit instruction (Double Zip in the
   description, id 3 kept) and also described what the photos show ("dotted mini purse").
2. **Dotted Coin Purse (id 2)** has no folder, first name or photos, so it was left untouched and is
   hidden from the shop until you supply them. Nothing was deleted.
3. **Empty folder** `PROD3/midory - triangular hand bag` contains no images; no product was created.
4. **Name differences** between the database and folders were resolved in favour of the folder names
   (Constantine: "Triangular Stationary Pouch" vs DB "Triangular Make-up Pouch"; Eloise: "Linen
   Scrunchie with Ribbon" vs DB "Printed Cotton Twill Scrunchie with Ribbons"; Charlotte:
   "Drawstring" vs DB "Drawing"). Please confirm.
5. **Facebook URL** not supplied; see README.
6. **Photo watermarks.** Many product photos carry other creators' marks (Xiaohongshu/"rednote" IDs,
   "Chuchu Handmade", a "ZhaoYi" tag). They look like another maker's photographs. Please make sure you
   have the right to use them, ideally replace them with your own photos.
