-- =========================================================
-- Bazario E-commerce Database
-- Import this file in phpMyAdmin or via:
--   mysql -u root -p < database.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS bazario CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bazario;

-- ---------------------------------------------------------
-- Users (customers + admin)
-- ---------------------------------------------------------
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address VARCHAR(255) DEFAULT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Categories
-- ---------------------------------------------------------
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Products
-- ---------------------------------------------------------
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(150) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Cart (works for guests via session_id, and logged in users via user_id)
-- ---------------------------------------------------------
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_id VARCHAR(100) NOT NULL,
    user_id INT DEFAULT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Orders
-- ---------------------------------------------------------
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    full_name VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    payment_method ENUM('cod','bank_transfer') NOT NULL DEFAULT 'cod',
    status ENUM('pending','processing','shipped','delivered','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Order items
-- ---------------------------------------------------------
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Sample data
-- ---------------------------------------------------------

-- Admin user (email: admin@bazario.pk / password: admin123)
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@bazario.pk', '$2b$10$inJZbKbv/o94fYk2yJa3d.ALo8f6QxYu23QntrdKLEkScLG0cscsW', 'admin');
-- Password is: admin123  (change it after first login!)

-- Categories
INSERT INTO categories (name, slug) VALUES
('Electronics', 'electronics'),
('Fashion', 'fashion'),
('Home & Living', 'home-living'),
('Beauty & Care', 'beauty-care'),
('Grocery', 'grocery');

-- Products
INSERT INTO products (category_id, name, slug, description, price, stock, image) VALUES
(1, 'Wireless Bluetooth Earbuds', 'wireless-bluetooth-earbuds', 'Compact wireless earbuds with 20-hour battery life, touch controls and deep bass.', 3499.00, 40, 'https://picsum.photos/seed/earbuds/600/600'),
(1, 'Smart Fitness Band', 'smart-fitness-band', 'Track steps, heart rate and sleep with a bright color touchscreen and 7-day battery.', 2799.00, 25, 'https://picsum.photos/seed/fitband/600/600'),
(1, 'Portable Power Bank 20000mAh', 'portable-power-bank-20000mah', 'Fast-charging power bank with dual USB output, enough for 4 full phone charges.', 2299.00, 60, 'https://picsum.photos/seed/powerbank/600/600'),
(2, 'Men Cotton Kurta', 'men-cotton-kurta', 'Breathable cotton kurta, perfect for everyday wear or casual gatherings.', 1899.00, 30, 'https://picsum.photos/seed/kurta/600/600'),
(2, 'Women Embroidered Lawn Suit', 'women-embroidered-lawn-suit', 'Three-piece lawn suit with hand embroidery detailing, unstitched.', 3299.00, 20, 'https://picsum.photos/seed/lawnsuit/600/600'),
(2, 'Leather Sneakers', 'leather-sneakers', 'Genuine leather sneakers with cushioned insole for all-day comfort.', 4599.00, 15, 'https://picsum.photos/seed/sneakers/600/600'),
(3, 'Non-Stick Cookware Set (5pc)', 'non-stick-cookware-set-5pc', 'Five-piece non-stick cookware set, dishwasher safe and induction compatible.', 5999.00, 18, 'https://picsum.photos/seed/cookware/600/600'),
(3, 'Cotton Bedsheet Set (King)', 'cotton-bedsheet-set-king', '100% cotton king size bedsheet with two pillow covers, machine washable.', 2499.00, 22, 'https://picsum.photos/seed/bedsheet/600/600'),
(4, 'Herbal Face Wash 150ml', 'herbal-face-wash-150ml', 'Gentle daily face wash with neem and aloe vera extracts for all skin types.', 599.00, 80, 'https://picsum.photos/seed/facewash/600/600'),
(4, 'Argan Oil Hair Serum', 'argan-oil-hair-serum', 'Lightweight hair serum that tames frizz and adds shine without greasiness.', 899.00, 50, 'https://picsum.photos/seed/hairserum/600/600'),
(5, 'Basmati Rice 5kg', 'basmati-rice-5kg', 'Premium long-grain basmati rice, aged for extra aroma and fluffiness.', 1799.00, 100, 'https://picsum.photos/seed/rice/600/600'),
(5, 'Mixed Dry Fruits Pack 1kg', 'mixed-dry-fruits-pack-1kg', 'A hand-picked mix of almonds, cashews, pistachios and raisins.', 2199.00, 45, 'https://picsum.photos/seed/dryfruits/600/600');
