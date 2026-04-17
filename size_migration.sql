-- ============================================================
-- JerseyStore — Size System Migration
-- Run this ONCE to add the normalized size tables
-- ============================================================
USE jerseystore_db;

-- ── MASTER SIZES TABLE ───────────────────────────────────────
CREATE TABLE IF NOT EXISTS sizes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    label      VARCHAR(30) NOT NULL UNIQUE,
    sort_order INT DEFAULT 0,
    is_active  TINYINT(1) DEFAULT 1
);

-- ── PRODUCT → SIZE MAPPING ───────────────────────────────────
CREATE TABLE IF NOT EXISTS product_sizes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    size_id    INT NOT NULL,
    UNIQUE KEY uq_product_size (product_id, size_id),
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (size_id)    REFERENCES sizes(id)    ON DELETE CASCADE
);

-- ── SEED MASTER SIZES ────────────────────────────────────────
INSERT IGNORE INTO sizes (label, sort_order) VALUES
('XS',   1),
('S',    2),
('M',    3),
('L',    4),
('XL',   5),
('XXL',  6),
('XXXL', 7),
('UK6',  10),
('UK7',  11),
('UK8',  12),
('UK9',  13),
('UK10', 14),
('UK11', 15),
('Size 3', 20),
('Size 4', 21),
('Size 5', 22);

-- ── MIGRATE EXISTING product.size_available → product_sizes ──
-- This reads the comma-separated column and populates the mapping table
INSERT IGNORE INTO product_sizes (product_id, size_id)
SELECT p.id, s.id
FROM products p
JOIN sizes s ON FIND_IN_SET(s.label, REPLACE(p.size_available, ' ', '')) > 0
WHERE p.size_available IS NOT NULL AND p.size_available != '';
