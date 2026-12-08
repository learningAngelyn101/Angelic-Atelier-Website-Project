-- =====================================================================
-- Angelic Atelier  |  FULL FRESH-INSTALL DATABASE (already up to date)
-- =====================================================================
-- WARNING: the first line below is the ORIGINAL project's
-- "DROP DATABASE IF EXISTS angelic_atelier". Importing this file REPLACES
-- any existing angelic_atelier database. Use it only for a brand-new setup.
-- If you already have data you want to keep, import
--   database/migration_001_products_update.sql
-- instead (it is non-destructive).
-- Contents: the original schema + seed data, followed by migration 001.
-- =====================================================================

DROP DATABASE IF EXISTS angelic_atelier;
CREATE DATABASE angelic_atelier;
USE angelic_atelier;

CREATE TABLE category (
    category_id     INT AUTO_INCREMENT PRIMARY KEY,
    category_name   VARCHAR(50) NOT NULL
);

CREATE TABLE product (
    product_id      INT AUTO_INCREMENT PRIMARY KEY,
    category_id     INT NOT NULL,
    product_name    VARCHAR(100) NOT NULL,
    is_active       BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT fk_product_category
        FOREIGN KEY (category_id) REFERENCES category(category_id)
);

CREATE TABLE product_price (
    price_id        INT AUTO_INCREMENT PRIMARY KEY,
    product_id      INT NOT NULL,
    selling_price   DECIMAL(10,2) NOT NULL,
    effective_date  DATE NOT NULL,
    end_date        DATE NULL,
    is_current      BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT fk_price_product
        FOREIGN KEY (product_id) REFERENCES product(product_id)
);

CREATE TABLE stock (
    stock_id        INT AUTO_INCREMENT PRIMARY KEY,
    product_id      INT NOT NULL,
    quantity_added  INT NOT NULL,
    remaining_stock INT NOT NULL,
    date_added      DATE NOT NULL,
    CONSTRAINT fk_stock_product
        FOREIGN KEY (product_id) REFERENCES product(product_id)
);

CREATE TABLE sale_item (
    sale_item_id     INT AUTO_INCREMENT PRIMARY KEY,
    product_id       INT NOT NULL,
    price_id         INT NOT NULL,
    stock_id         INT NOT NULL,
    customer_name    VARCHAR(100) NOT NULL,
    customer_contact VARCHAR(50),
    sale_date        DATE NOT NULL,
    quantity         INT NOT NULL,
    unit_price       DECIMAL(10,2) NOT NULL,
    line_total       DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_saleitem_product
        FOREIGN KEY (product_id) REFERENCES product(product_id),
    CONSTRAINT fk_saleitem_price
        FOREIGN KEY (price_id) REFERENCES product_price(price_id),
    CONSTRAINT fk_saleitem_stock
        FOREIGN KEY (stock_id) REFERENCES stock(stock_id)
);



INSERT INTO category (category_name) VALUES
('Wallets'),
('Bags'),
('Pouches'),
('Hair Accessories'),
('Seasonal Collection');

INSERT INTO product (category_id, product_name, is_active) VALUES
(1, 'Valentina Wallet', TRUE),
(1, 'Dotted Coin Purse', TRUE),
(1, 'Double Zip Wallet', TRUE),
(2, 'Thick Canvas Tote Bag', TRUE),
(2, 'Quilted Boston Bag', TRUE),
(3, 'Triangular Make-up Pouch', TRUE),
(3, 'Quilted Drawing Pouch', TRUE),
(3, 'Foldable Patchwork Make-up Pouch', TRUE),
(4, 'Pure Silk Scrunchie', TRUE),
(4, 'Printed Cotton Twill Scrunchie', TRUE),
(4, 'Printed Cotton Twill Scrunchie with Ribbons', TRUE);

-- ---- product_price 
INSERT INTO product_price (product_id, selling_price, effective_date, end_date, is_current) VALUES
(1, 89.00,  '2026-01-01', '2026-09-30', FALSE),   -- Valentina Wallet: old price
(1, 95.00,  '2026-10-01', NULL,         TRUE),    -- Valentina Wallet: current price
(2, 99.00,  '2026-01-01', NULL,         TRUE),
(3, 129.00, '2026-01-01', '2026-08-31', FALSE),   -- Double Zip Wallet: old price
(3, 139.00, '2026-09-01', NULL,         TRUE),    -- Double Zip Wallet: current price
(4, 349.00, '2026-01-01', NULL,         TRUE),
(5, 499.00, '2026-01-01', NULL,         TRUE),
(6, 259.00, '2026-01-01', NULL,         TRUE),
(7, 199.00, '2026-01-01', NULL,         TRUE),
(8, 299.00, '2026-01-01', NULL,         TRUE),
(9, 59.00,  '2026-01-01', NULL,         TRUE),
(10, 49.00, '2026-01-01', NULL,         TRUE),
(11, 59.00, '2026-01-01', NULL,         TRUE);

-- ---- stock (11 records) 
INSERT INTO stock (product_id, quantity_added, remaining_stock, date_added) VALUES
(1, 50, 42, '2026-01-01'),
(2, 40, 37, '2026-01-01'),
(3, 35, 30, '2026-01-01'),
(4, 25, 23, '2026-01-01'),
(5, 20, 19, '2026-01-01'),
(6, 30, 27, '2026-01-01'),
(7, 30, 29, '2026-01-01'),
(8, 25, 25, '2026-01-01'),
(9, 60, 55, '2026-01-01'),
(10, 60, 58, '2026-01-01'),
(11, 60, 59, '2026-01-01');

-- ---- sale_item (8 records)
INSERT INTO sale_item (product_id, price_id, stock_id, customer_name, customer_contact, sale_date, quantity, unit_price, line_total) VALUES
(1, 1, 1,  'Maria Santos',    '0917-111-2222', '2026-05-10', 2, 89.00,  178.00),
(5, 7, 5,  'Angela Cruz',     '0917-222-3333', '2026-06-02', 1, 499.00, 499.00),
(9, 11, 9, 'Bea Reyes',       '0917-333-4444', '2026-06-15', 3, 59.00,  177.00),
(6, 8, 6,  'Carla Dizon',     '0917-444-5555', '2026-07-01', 2, 259.00, 518.00),
(1, 2, 1,  'Maria Santos',    '0917-111-2222', '2026-10-05', 1, 95.00,  95.00),
(3, 5, 3,  'Joana Lim',       '0917-555-6666', '2026-10-10', 1, 139.00, 139.00),
(4, 6, 4,  'Kristine Uy',     '0917-666-7777', '2026-10-12', 2, 349.00, 698.00),
(10, 12, 10,'Patricia Ong',   '0917-777-8888', '2026-10-14', 5, 49.00,  245.00);

-- =====================================================================
-- Angelic Atelier  |  Migration 001: product names, descriptions, images,
--                     Vivian (was Double Zip Wallet) and Flora (new)
-- =====================================================================
-- SAFE FOR AN EXISTING DATABASE.
--   * Does NOT drop or recreate anything.
--   * Can be run more than once; repeated runs change nothing further.
--   * Keeps every product_id, stock row, price history row and sale_item.
--
-- HOW TO RUN (phpMyAdmin): select the "angelic_atelier" database on the
-- left, open the Import tab, choose this file, click Import.
-- =====================================================================

USE angelic_atelier;

-- ---------------------------------------------------------------------
-- 1. Schema additions (each one only runs if it is not already there)
-- ---------------------------------------------------------------------
SET @has_second := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'product' AND COLUMN_NAME = 'second_name');
SET @ddl := IF(@has_second = 0,
    'ALTER TABLE product ADD COLUMN second_name VARCHAR(100) NULL AFTER product_name',
    'SELECT 1');
PREPARE stmt FROM @ddl; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_desc := (SELECT COUNT(*) FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'product' AND COLUMN_NAME = 'description');
SET @ddl := IF(@has_desc = 0,
    'ALTER TABLE product ADD COLUMN description TEXT NULL AFTER second_name',
    'SELECT 1');
PREPARE stmt FROM @ddl; EXECUTE stmt; DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS product_image (
    image_id    INT AUTO_INCREMENT PRIMARY KEY,
    product_id  INT NOT NULL,
    image_path  VARCHAR(255) NOT NULL,
    sort_order  INT NOT NULL DEFAULT 1,
    is_primary  BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT uq_product_image UNIQUE (product_id, image_path),
    CONSTRAINT fk_image_product
        FOREIGN KEY (product_id) REFERENCES product(product_id)
);

-- ---------------------------------------------------------------------
-- 2. DATA (everything below is plain, repeatable SQL)
-- ---------------------------------------------------------------------
-- Naming rule: product_name = FIRST NAME only (shown as the title).
--              second_name  = the product's second name, which is also
--                             written into its description.
-- Each UPDATE is guarded by the old OR new name so it only ever touches
-- the intended row, and can be re-run safely.

-- 1  Valentina Wallet  ->  Ynez
UPDATE product SET product_name = 'Ynez',
    second_name = 'Long Wallet (Valentina)',
    description = 'Our Long Wallet (Valentina): a roomy handmade wallet pictured in a cozy brown-and-teal plaid and in a sweet cherry-and-bow print with sky-blue gingham. A snap-button flap keeps everything tucked in, with zipped pockets waiting inside.'
WHERE product_id = 1 AND product_name IN ('Valentina Wallet', 'Ynez');

-- 3  Double Zip Wallet  ->  Vivian   (price handled in section 3 below)
UPDATE product SET product_name = 'Vivian',
    second_name = 'Double Zip',
    description = 'A charming Double Zip creation: a dotted mini purse in chocolate-brown polka dots and softly quilted sky blue. A little blue bow, a tiny star and a lace-trimmed heart decorate the snap-closed flap, and a slim white handle finishes it off.'
WHERE product_id = 3 AND product_name IN ('Double Zip Wallet', 'Vivian');

-- 4  Thick Canvas Tote Bag  ->  Daphne
UPDATE product SET product_name = 'Daphne',
    second_name = 'Thick Canvas Tote Bag',
    description = 'A Thick Canvas Tote Bag in a pastel-blue storybook print, with pink polka-dot straps and base and a pretty striped pocket tucked inside. Pictured with a dainty pastel charm.'
WHERE product_id = 4 AND product_name IN ('Thick Canvas Tote Bag', 'Daphne');

-- 5  Quilted Boston Bag  ->  Fleurelle
UPDATE product SET product_name = 'Fleurelle',
    second_name = 'Quilted Boston Bag',
    description = 'A dreamy Quilted Boston Bag, softly puffed in ivory with pretty stitched shapes. Pink gingham handles and a pink striped lining add a romantic little surprise.'
WHERE product_id = 5 AND product_name IN ('Quilted Boston Bag', 'Fleurelle');

-- 6  Triangular Make-up Pouch  ->  Constantine
UPDATE product SET product_name = 'Constantine',
    second_name = 'Triangular Stationary Pouch',
    description = 'A slim Triangular Stationary Pouch with a zip along the top. Pictured in sunny yellow with white doves, powder blue, and soft white prints with green birds and pale blossoms, with room for your favorite pens.'
WHERE product_id = 6 AND product_name IN ('Triangular Make-up Pouch', 'Constantine');

-- 7  Quilted Drawing Pouch  ->  Charlotte
UPDATE product SET product_name = 'Charlotte',
    second_name = 'Quilted Drawstring Pouch',
    description = 'A cuddly Quilted Drawstring Pouch with a gathered top and soft drawstring cords. Pictured in pink-and-cream stripes with little bears, in mint with cartoon bears and sweets, and in blush pink with bears and tiny dots.'
WHERE product_id = 7 AND product_name IN ('Quilted Drawing Pouch', 'Charlotte');

-- 8  Foldable Patchwork Make-up Pouch  ->  Yannie
UPDATE product SET product_name = 'Yannie',
    second_name = 'Foldable Patchwork Make-up Pouch',
    description = 'A cheerful Foldable Patchwork Make-up Pouch in soft pink, with a cream patchwork flap, playful appliqued details, gold-tone buttons and a padded pink top handle.'
WHERE product_id = 8 AND product_name IN ('Foldable Patchwork Make-up Pouch', 'Yannie');

-- 9  Pure Silk Scrunchie  ->  Ysabelle
UPDATE product SET product_name = 'Ysabelle',
    second_name = 'Pure Silk Scrunchie',
    description = 'A softly gathered Pure Silk Scrunchie in glossy pale sky blue, scattered with tiny black polka dots.'
WHERE product_id = 9 AND product_name IN ('Pure Silk Scrunchie', 'Ysabelle');

-- 10 Printed Cotton Twill Scrunchie  ->  Levvy
UPDATE product SET product_name = 'Levvy',
    second_name = 'Printed Cotton Twill Scrunchie',
    description = 'A Printed Cotton Twill Scrunchie pairing cream fabric and tiny brown motifs with sage-blue plaid, finished with small brown buttons. Pictured with a lace-trimmed style and a plaid style edged in brown.'
WHERE product_id = 10 AND product_name IN ('Printed Cotton Twill Scrunchie', 'Levvy');

-- 11 Printed Cotton Twill Scrunchie with Ribbons  ->  Eloise
UPDATE product SET product_name = 'Eloise',
    second_name = 'Linen Scrunchie with Ribbon',
    description = 'A dreamy Linen Scrunchie with Ribbon in soft cream, tied with long trailing ribbon tails edged in delicate scalloped stitching in soft blue.'
WHERE product_id = 11 AND product_name IN ('Printed Cotton Twill Scrunchie with Ribbons', 'Eloise');

-- Product 2 (Dotted Coin Purse) is intentionally NOT touched: no first name,
-- photos or description were supplied for it.

-- ---------------------------------------------------------------------
-- 3. Vivian: selling price becomes 259.00 (price history is kept)
--    The old current price row is closed, a new current row is added.
-- ---------------------------------------------------------------------
UPDATE product_price
   SET is_current = FALSE, end_date = DATE_SUB(CURDATE(), INTERVAL 1 DAY)
 WHERE product_id = 3 AND is_current = TRUE AND selling_price <> 259.00;

INSERT INTO product_price (product_id, selling_price, effective_date, end_date, is_current)
SELECT 3, 259.00, CURDATE(), NULL, TRUE FROM DUAL
 WHERE EXISTS (SELECT 1 FROM product WHERE product_id = 3 AND product_name = 'Vivian')
   AND NOT EXISTS (SELECT 1 FROM product_price
                    WHERE product_id = 3 AND is_current = TRUE AND selling_price = 259.00);

-- ---------------------------------------------------------------------
-- 4. Flora: NEW product, 109.00, 25 units in stock
--    (category 1 = Wallets, same family as the other coin purse)
-- ---------------------------------------------------------------------
INSERT INTO product (category_id, product_name, second_name, description, is_active)
SELECT 1, 'Flora', 'Printed Cotton Twill Coin Purse',
       'A sweet Printed Cotton Twill Coin Purse in soft storybook prints of bears, bows and tiny flowers. Pictured in blush, cream and pale blue, each with a pastel snap button, and lined inside in pink gingham with a little zipped pocket.',
       TRUE FROM DUAL
 WHERE NOT EXISTS (SELECT 1 FROM product WHERE product_name = 'Flora');

INSERT INTO product_price (product_id, selling_price, effective_date, end_date, is_current)
SELECT p.product_id, 109.00, CURDATE(), NULL, TRUE
  FROM product p
 WHERE p.product_name = 'Flora'
   AND NOT EXISTS (SELECT 1 FROM product_price x WHERE x.product_id = p.product_id);

INSERT INTO stock (product_id, quantity_added, remaining_stock, date_added)
SELECT p.product_id, 25, 25, CURDATE()
  FROM product p
 WHERE p.product_name = 'Flora'
   AND NOT EXISTS (SELECT 1 FROM stock s WHERE s.product_id = p.product_id);

-- ---------------------------------------------------------------------
-- 5. Product photos (first row per product = main photo)
--    Paths are relative to the website folder.
-- ---------------------------------------------------------------------
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ynez/ynez-1.jpg', 1, TRUE FROM product WHERE product_name = 'Ynez';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ynez/ynez-2.jpg', 2, FALSE FROM product WHERE product_name = 'Ynez';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ynez/ynez-3.jpg', 3, FALSE FROM product WHERE product_name = 'Ynez';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ynez/ynez-4.jpg', 4, FALSE FROM product WHERE product_name = 'Ynez';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/vivian/vivian-1.jpg', 1, TRUE FROM product WHERE product_name = 'Vivian';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/vivian/vivian-2.jpg', 2, FALSE FROM product WHERE product_name = 'Vivian';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/vivian/vivian-3.jpg', 3, FALSE FROM product WHERE product_name = 'Vivian';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/flora/flora-1.jpg', 1, TRUE FROM product WHERE product_name = 'Flora';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/flora/flora-2.jpg', 2, FALSE FROM product WHERE product_name = 'Flora';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/flora/flora-3.jpg', 3, FALSE FROM product WHERE product_name = 'Flora';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/daphne/daphne-1.jpg', 1, TRUE FROM product WHERE product_name = 'Daphne';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/daphne/daphne-2.jpg', 2, FALSE FROM product WHERE product_name = 'Daphne';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/daphne/daphne-3.jpg', 3, FALSE FROM product WHERE product_name = 'Daphne';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/daphne/daphne-4.jpg', 4, FALSE FROM product WHERE product_name = 'Daphne';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/fleurelle/fleurelle-1.jpg', 1, TRUE FROM product WHERE product_name = 'Fleurelle';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/fleurelle/fleurelle-2.jpg', 2, FALSE FROM product WHERE product_name = 'Fleurelle';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/constantine/constantine-1.jpg', 1, TRUE FROM product WHERE product_name = 'Constantine';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/constantine/constantine-2.jpg', 2, FALSE FROM product WHERE product_name = 'Constantine';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/constantine/constantine-3.jpg', 3, FALSE FROM product WHERE product_name = 'Constantine';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/constantine/constantine-4.jpg', 4, FALSE FROM product WHERE product_name = 'Constantine';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/constantine/constantine-5.jpg', 5, FALSE FROM product WHERE product_name = 'Constantine';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/charlotte/charlotte-1.jpg', 1, TRUE FROM product WHERE product_name = 'Charlotte';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/charlotte/charlotte-2.jpg', 2, FALSE FROM product WHERE product_name = 'Charlotte';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/charlotte/charlotte-3.jpg', 3, FALSE FROM product WHERE product_name = 'Charlotte';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/yannie/yannie-1.jpg', 1, TRUE FROM product WHERE product_name = 'Yannie';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/yannie/yannie-2.jpg', 2, FALSE FROM product WHERE product_name = 'Yannie';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ysabelle/ysabelle-1.jpg', 1, TRUE FROM product WHERE product_name = 'Ysabelle';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ysabelle/ysabelle-2.jpg', 2, FALSE FROM product WHERE product_name = 'Ysabelle';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/ysabelle/ysabelle-3.jpg', 3, FALSE FROM product WHERE product_name = 'Ysabelle';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/levvy/levvy-1.jpg', 1, TRUE FROM product WHERE product_name = 'Levvy';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/levvy/levvy-2.jpg', 2, FALSE FROM product WHERE product_name = 'Levvy';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/levvy/levvy-3.jpg', 3, FALSE FROM product WHERE product_name = 'Levvy';

INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/eloise/eloise-1.jpg', 1, TRUE FROM product WHERE product_name = 'Eloise';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/eloise/eloise-2.jpg', 2, FALSE FROM product WHERE product_name = 'Eloise';
INSERT IGNORE INTO product_image (product_id, image_path, sort_order, is_primary)
SELECT product_id, 'assets/products/eloise/eloise-3.jpg', 3, FALSE FROM product WHERE product_name = 'Eloise';

-- ---------------------------------------------------------------------
-- 6. Quick check (optional): what the website will read
-- ---------------------------------------------------------------------
-- SELECT p.product_id, p.product_name, p.second_name, pp.selling_price,
--        (SELECT SUM(remaining_stock) FROM stock s WHERE s.product_id = p.product_id) AS stock
--   FROM product p JOIN product_price pp ON pp.product_id = p.product_id AND pp.is_current = 1
--  ORDER BY p.product_id;
