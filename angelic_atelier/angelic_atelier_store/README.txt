ANGELIC ATELIER — PHP + MySQL handmade boutique website
=======================================================

REQUIREMENTS
- XAMPP (Apache + MySQL/MariaDB), PHP 8.1 or newer
- A modern browser, and an internet connection for the Google Fonts
  (Cormorant Garamond, Lora, Parisienne)

SET-UP (XAMPP)
1. Copy the "angelic_atelier_store" folder into  C:\xampp\htdocs\
2. Start Apache and MySQL in the XAMPP Control Panel.
3. Open http://localhost/phpmyadmin and prepare the database. Pick ONE:

   A) YOU ALREADY HAVE THE angelic_atelier DATABASE  (recommended, non-destructive)
      Select "angelic_atelier" on the left > Import tab >
      choose  database/migration_001_products_update.sql  > Import.
      It keeps every product id, stock count, price history and sale record.
      It is safe to run more than once.

   B) BRAND-NEW SETUP
      Import  angelic_atelier_database.sql  (Import tab, no database selected).
      WARNING: its first line is the original DROP DATABASE IF EXISTS
      angelic_atelier, so it REPLACES an existing database of that name.

4. Check config.php (default XAMPP: user "root", empty password).
5. Visit  http://localhost/angelic_atelier_store/

If the shop shows "The shop needs a quick update", the migration in step 3A
has not been imported yet.

PAGES
  index.php                      Home
  index.php?page=shop            Shop (search + category filters)
  index.php?page=product&id=N    Individual product page
  index.php?page=about           About Angelic Atelier (brand story + founder)
  index.php?page=contact         Contact and social links
  index.php?page=cart / checkout Shopping bag and demo checkout

FILE MAP
  index.php            Front controller: form actions, checkout, page data
  site.php             Brand settings: social links, featured products, image focal points
  config.php           Database credentials ONLY (unchanged from the original)
  includes/helpers.php Product queries and small helper functions
  views/               Page templates; views/partials/ holds the card, social band, SVG sprite
  assets/style.css     All styling        assets/site.js  Hero slider + gallery (optional extras)
  assets/brand/        Original logo (+ web copies), monogram, favicons
  assets/img/          Founder photographs
  assets/products/     Product photos, one folder per product
  database/            migration_001_products_update.sql and the original SQL file

FACEBOOK LINK
The official Facebook page address was not supplied and has not been guessed.
Open site.php and put the real address in SOCIAL_FACEBOOK_URL. Until then the
Facebook buttons open a Facebook search for "Angelic Atelier".

PRODUCT NAMES
Each product's title is its FIRST name (Vivian, Flora, Ynez ...). Its SECOND name
is stored in product.second_name and written into its description.
Products need at least one row in product_image to appear in the shop; the
original "Dotted Coin Purse" (id 2) has no photos or first name yet, so it is
untouched in the database and not shown. To add a photo to any product, put the
image in assets/products/ and insert a row into product_image.

HOW ORDERING WORKS (unchanged)
Checkout is a demo: no payment is collected. Placing an order starts a database
transaction, locks stock rows, checks availability, deducts quantities and writes
sale_item rows. Do not expose this publicly without authentication, HTTPS and a
proper fulfilment workflow.

SECURITY NOTES
.htaccess files stop browsers from downloading .sql/.txt files, config.php,
site.php and the includes/, views/ and database/ folders (Apache 2.4 / XAMPP).
