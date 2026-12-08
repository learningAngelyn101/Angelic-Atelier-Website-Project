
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

