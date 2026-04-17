-- ============================================================
-- JerseyStore — Complete Database Schema & Seed Data
-- Run this file once to set up the full database
-- ============================================================

CREATE DATABASE IF NOT EXISTS jerseystore_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE jerseystore_db;

-- ── USERS ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    name       VARCHAR(120) NOT NULL,
    email      VARCHAR(180) NOT NULL UNIQUE,
    phone      VARCHAR(20)  DEFAULT '',
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── ADMIN USERS ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS admin_users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- ── CATEGORIES ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- ── PRODUCTS ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS products (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    name           VARCHAR(200) NOT NULL,
    description    TEXT,
    price          DECIMAL(10,2) NOT NULL,
    original_price DECIMAL(10,2) DEFAULT NULL,
    category       VARCHAR(100) NOT NULL,
    club           VARCHAR(100) DEFAULT '',
    size_available VARCHAR(200) DEFAULT 'S,M,L,XL,XXL',
    stock          INT DEFAULT 10,
    featured       TINYINT(1) DEFAULT 0,
    image          VARCHAR(255) DEFAULT '',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ── CART (session-backed; DB table for reference) ────────────
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT DEFAULT 1,
    FOREIGN KEY (user_id)    REFERENCES users(id)    ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ── ORDERS ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS orders (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT DEFAULT NULL,
    customer_name  VARCHAR(150) NOT NULL,
    customer_email VARCHAR(180) DEFAULT '',
    customer_phone VARCHAR(20)  DEFAULT '',
    address        TEXT NOT NULL,
    city           VARCHAR(100) DEFAULT '',
    pincode        VARCHAR(20)  DEFAULT '',
    total_price    DECIMAL(10,2) NOT NULL,
    status         ENUM('pending','processing','shipped','delivered','cancelled') DEFAULT 'pending',
    created_at     TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- ── ORDER ITEMS ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT NOT NULL,
    product_id INT DEFAULT NULL,
    name       VARCHAR(200) NOT NULL,
    quantity   INT NOT NULL,
    size       VARCHAR(50)  DEFAULT NULL,
    price      DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
);

-- ============================================================
-- SEED DATA
-- ============================================================

-- Default admin (username: admin | password: admin123)
INSERT IGNORE INTO admin_users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Categories
INSERT IGNORE INTO categories (name) VALUES
('Club'),
('National'),
('Retro'),
('Footwear'),
('Equipment');

-- Sample Products
INSERT IGNORE INTO products (name, description, price, original_price, category, club, size_available, stock, featured, image) VALUES
('FC Barcelona Home Jersey 2024-25',
 'Official match-grade replica of the iconic Blaugrana home kit. Crafted with Dri-FIT ADV technology for superior moisture management and breathability on the pitch.',
 2499, 3200, 'Club', 'Barcelona', 'S,M,L,XL,XXL', 25, 1, ''),

('Real Madrid Home Jersey 2024-25',
 'The legendary all-white kit of the most decorated club in football history. Premium polyester blend with embroidered club crest.',
 2699, 3500, 'Club', 'Real Madrid', 'S,M,L,XL,XXL', 20, 1, ''),

('Manchester City Home Jersey 2024-25',
 'Sky blue perfection. The Citizens home kit features advanced heat-transfer graphics and a slim athletic fit.',
 2599, 3200, 'Club', 'Man City', 'S,M,L,XL,XXL', 18, 1, ''),

('Brazil National Team Home Jersey 2024',
 'The iconic Canarinho yellow. Official CBF licensed replica with authentic badge embroidery and breathable mesh panels.',
 2299, 2999, 'National', 'Brazil', 'S,M,L,XL,XXL', 30, 1, ''),

('Argentina National Team Home Jersey 2024',
 'The world champion Albiceleste kit. Three stars above the AFA crest. Premium quality with authentic striped design.',
 2399, 3100, 'National', 'Argentina', 'S,M,L,XL,XXL', 22, 1, ''),

('Nike Mercurial Superfly 9 Elite',
 'Elite-level speed boot engineered for explosive acceleration. Flyknit upper with ACC (All Conditions Control) technology.',
 8999, 11999, 'Footwear', 'Nike', 'UK6,UK7,UK8,UK9,UK10,UK11', 12, 1, ''),

('Adidas Predator Elite FG',
 'Total control at your feet. The Predator Elite features Controlskin zones for enhanced grip and precision passing.',
 9499, 12500, 'Footwear', 'Adidas', 'UK6,UK7,UK8,UK9,UK10,UK11', 10, 0, ''),

('Adidas Champions League Match Ball',
 'Official UEFA Champions League match ball. FIFA Quality Pro certified. Hand-stitched panels with thermally bonded seams.',
 3499, 4200, 'Equipment', 'Adidas', 'Size 5', 40, 0, ''),

('Liverpool FC Retro 1984 European Cup Jersey',
 'Celebrate the glory days with this authentic recreation of the 1984 European Cup winning kit. Classic Candy red with original badge.',
 1999, 2500, 'Retro', 'Liverpool', 'S,M,L,XL,XXL', 15, 0, ''),

('PSG Home Jersey 2024-25',
 'Paris Saint-Germain home kit featuring the iconic Eiffel Tower graphic detail. Hechicera blue with red and white accents.',
 2799, 3600, 'Club', 'PSG', 'S,M,L,XL,XXL', 16, 0, ''),

('England National Team Home Jersey 2024',
 'Three Lions pride. The official England home kit in classic white with navy accents. Breathable performance fabric.',
 2199, 2800, 'National', 'England', 'S,M,L,XL,XXL', 20, 0, ''),

('Goalkeeper Gloves Pro Elite',
 'Professional-grade goalkeeper gloves with 4mm Giga Grip latex palm. Negative cut for a snug, responsive fit.',
 1299, 1800, 'Equipment', 'Generic', 'S,M,L,XL', 25, 0, '');
