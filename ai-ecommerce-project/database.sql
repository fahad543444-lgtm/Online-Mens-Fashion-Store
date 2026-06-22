-- =====================================================
-- MEN'S FASHION STORE - DATABASE SCHEMA
-- =====================================================
-- Run this SQL file in phpMyAdmin or MySQL CLI
-- Database Name: mens_fashion_store
-- =====================================================

-- Create database
CREATE DATABASE IF NOT EXISTS mens_fashion_store;
USE mens_fashion_store;

-- =====================================================
-- USERS TABLE
-- =====================================================
DROP TABLE IF EXISTS users;
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    city VARCHAR(100) DEFAULT NULL,
    postal_code VARCHAR(20) DEFAULT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- CATEGORIES TABLE
-- =====================================================
DROP TABLE IF EXISTS categories;
CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE,
    slug VARCHAR(50) NOT NULL UNIQUE,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- PRODUCTS TABLE
-- =====================================================
DROP TABLE IF EXISTS products;
CREATE TABLE products (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    sale_price DECIMAL(10, 2) DEFAULT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    images JSON DEFAULT NULL,
    category_id INT NOT NULL,
    stock INT DEFAULT 0,
    sizes VARCHAR(100) DEFAULT 'S,M,L,XL',
    colors VARCHAR(255) DEFAULT NULL,
    featured BOOLEAN DEFAULT FALSE,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ORDERS TABLE
-- =====================================================
DROP TABLE IF EXISTS orders;
CREATE TABLE orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT DEFAULT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(100) NOT NULL,
    postal_code VARCHAR(20) NOT NULL,
    country VARCHAR(100) DEFAULT 'United States',
    subtotal DECIMAL(10, 2) NOT NULL,
    shipping_cost DECIMAL(10, 2) DEFAULT 0.00,
    tax DECIMAL(10, 2) DEFAULT 0.00,
    total DECIMAL(10, 2) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'cod',
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    order_status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    notes TEXT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- ORDER ITEMS TABLE
-- =====================================================
DROP TABLE IF EXISTS order_items;
CREATE TABLE order_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    product_name VARCHAR(200) NOT NULL,
    product_image VARCHAR(255) DEFAULT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    size VARCHAR(20) DEFAULT NULL,
    color VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- CART TABLE (Database-based cart for guests and users)
-- =====================================================
DROP TABLE IF EXISTS cart;
CREATE TABLE cart (
    id INT PRIMARY KEY AUTO_INCREMENT,
    session_id VARCHAR(100) NOT NULL,
    user_id INT DEFAULT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    size VARCHAR(20) DEFAULT NULL,
    color VARCHAR(50) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart_item (session_id, product_id, size, color)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- REVIEWS TABLE
-- =====================================================
DROP TABLE IF EXISTS reviews;
CREATE TABLE reviews (
    id INT PRIMARY KEY AUTO_INCREMENT,
    product_id INT NOT NULL,
    user_id INT DEFAULT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    comment TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- INSERT DEFAULT ADMIN USER
-- Password: admin123 (hashed with bcrypt)
-- =====================================================
INSERT INTO users (name, email, password, role) VALUES 
('Admin', 'admin@mfstore.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- =====================================================
-- INSERT DEFAULT CATEGORIES
-- =====================================================
INSERT INTO categories (name, slug, description) VALUES 
('Shirts', 'shirts', 'Classic and casual shirts for every occasion'),
('T-Shirts', 't-shirts', 'Comfortable t-shirts for daily wear'),
('Pants', 'pants', 'Formal and casual pants'),
('Jeans', 'jeans', 'Stylish denim jeans'),
('Shoes', 'shoes', 'Formal and casual footwear'),
('Accessories', 'accessories', 'Bags, belts, watches and more');

-- =====================================================
-- INSERT SAMPLE PRODUCTS
-- =====================================================
INSERT INTO products (name, slug, description, price, sale_price, image, category_id, stock, sizes, colors, featured) VALUES 

-- SHIRTS
('Classic White Dress Shirt', 'classic-white-dress-shirt', 'A timeless white dress shirt perfect for formal occasions. Made with premium cotton fabric that offers comfort and elegance. Features a spread collar and barrel cuffs.', 89.99, 74.99, 'shirt_white.jpg', 1, 50, 'S,M,L,XL,XXL', 'White', TRUE),

('Navy Blue Oxford Shirt', 'navy-blue-oxford-shirt', 'A versatile navy oxford shirt that transitions seamlessly from office to weekend. Features a button-down collar and a relaxed fit.', 79.99, NULL, 'shirt_navy.jpg', 1, 45, 'S,M,L,XL', 'Navy Blue', TRUE),

('Light Blue Pinstripe Shirt', 'light-blue-pinstripe-shirt', 'Executive pinstripe shirt with a modern slim fit. Perfect for the professional wardrobe. Features French cuffs with matching cufflinks.', 119.99, 99.99, 'shirt_pinstripe.jpg', 1, 30, 'S,M,L,XL', 'Light Blue', FALSE),

-- T-SHIRTS
('Premium Black Crew Neck', 'premium-black-crew-neck', 'Our signature black crew neck t-shirt. Made from 100% organic cotton with a modern relaxed fit. Essential for any wardrobe.', 45.00, NULL, 'tshirt_black.jpg', 2, 100, 'S,M,L,XL,XXL', 'Black', TRUE),

('Essential White V-Neck', 'essential-white-v-neck', 'A wardrobe essential white v-neck t-shirt. Soft, comfortable, and versatile. Perfect for layering or wearing alone.', 39.99, 34.99, 'tshirt_white.jpg', 2, 85, 'S,M,L,XL', 'White', FALSE),

('Charcoal Heather T-Shirt', 'charcoal-heather-t-shirt', 'Casual charcoal heather t-shirt with a vintage wash effect. Features a slightly longer hem for a modern look.', 49.99, NULL, 'tshirt_charcoal.jpg', 2, 60, 'S,M,L,XL,XXL', 'Charcoal', FALSE),

-- PANTS
('Slim Fit Charcoal Chinos', 'slim-fit-charcoal-chinos', 'Modern slim fit chinos in versatile charcoal. Features a slight stretch for comfort and a clean, tailored look.', 89.99, 79.99, 'pants_charcoal.jpg', 3, 40, '28,30,32,34,36', 'Charcoal', TRUE),

('Navy Wool Dress Pants', 'navy-wool-dress-pants', 'Classic navy wool dress pants with a flat front. Fully lined for comfort. Perfect for business or formal events.', 129.99, NULL, 'pants_navy.jpg', 3, 35, '30,32,34,36,38', 'Navy Blue', FALSE),

('Khaki Straight Fit Pants', 'khaki-straight-fit-pants', 'Comfortable straight fit khaki pants. Made from a cotton twill blend. Features a classic fit through the seat and thigh.', 79.99, NULL, 'pants_khaki.jpg', 3, 55, '30,32,34,36,38,40', 'Khaki', FALSE),

-- JEANS
('Dark Wash Slim Jeans', 'dark-wash-slim-jeans', 'Classic dark wash jeans with a modern slim fit. Features premium stretch denim for maximum comfort and recovery.', 99.99, 89.99, 'jeans_dark.jpg', 4, 60, '28,30,32,34,36', 'Dark Blue', TRUE),

('Light Wash Straight Jeans', 'light-wash-straight-jeans', 'Vintage-inspired light wash jeans with a comfortable straight fit. Features traditional five-pocket styling.', 89.99, NULL, 'jeans_light.jpg', 4, 45, '28,30,32,34,36,38', 'Light Blue', FALSE),

('Black Skinny Jeans', 'black-skinny-jeans', 'Sleek black skinny jeans with a super stretch fit. Features a low-rise waist and tapered leg.', 94.99, NULL, 'jeans_black.jpg', 4, 50, '28,30,32,34,36', 'Black', FALSE),

-- SHOES
('Brown Leather Oxford Shoes', 'brown-leather-oxford-shoes', 'Handcrafted brown leather oxford shoes with a classic cap toe. Features Goodyear welt construction for durability.', 249.99, 219.99, 'shoes_brown.jpg', 5, 25, '7,8,9,10,11,12', 'Brown', TRUE),

('Black Leather Loafers', 'black-leather-loafers', 'Elegant black leather loafers with a penny slot detail. Features a flexible sole for all-day comfort.', 189.99, NULL, 'shoes_black.jpg', 5, 30, '7,8,9,10,11,12', 'Black', FALSE),

('White Canvas Sneakers', 'white-canvas-sneakers', 'Clean white canvas sneakers with rubber sole. Minimalist design for casual everyday wear.', 79.99, 69.99, 'shoes_sneakers.jpg', 5, 70, '7,8,9,10,11,12,13', 'White', TRUE),

-- ACCESSORIES
('Brown Leather Belt', 'brown-leather-belt', 'Premium brown leather belt with brushed silver buckle. Width: 1.25 inches. Perfect complement to dress pants and jeans.', 59.99, NULL, 'belt_brown.jpg', 6, 80, '32,34,36,38,40', 'Brown', FALSE),

('Navy Blue Silk Tie', 'navy-blue-silk-tie', 'Classic navy blue silk tie with subtle texture. Width: 3 inches. Hand-finished with care.', 69.99, 59.99, 'tie_navy.jpg', 6, 45, 'One Size', 'Navy Blue', FALSE),

('Black Leather Wallet', 'black-leather-wallet', 'Slim black leather wallet with RFID blocking technology. Features 8 card slots and 2 bill compartments.', 89.99, NULL, 'wallet_black.jpg', 6, 65, 'One Size', 'Black', FALSE),

('Brown Leather Messenger Bag', 'brown-leather-messenger-bag', 'Spacious brown leather messenger bag with adjustable strap. Features laptop compartment and multiple pockets.', 199.99, 179.99, 'bag_brown.jpg', 6, 30, 'One Size', 'Brown', TRUE);

-- =====================================================
-- CREATE INDEXES FOR BETTER PERFORMANCE
-- =====================================================
CREATE INDEX idx_products_category ON products(category_id);
CREATE INDEX idx_products_active ON products(active);
CREATE INDEX idx_orders_user ON orders(user_id);
CREATE INDEX idx_orders_status ON orders(order_status);
CREATE INDEX idx_cart_session ON cart(session_id);
CREATE INDEX idx_cart_user ON cart(user_id);

-- =====================================================
-- INSERT SAMPLE REVIEWS
-- =====================================================
INSERT INTO reviews (product_id, user_id, rating, comment, status) VALUES
(1, NULL, 5, 'Excellent quality shirt. The fabric feels premium and it fits perfectly.', 'approved'),
(1, NULL, 4, 'Great shirt for the price. Slightly large, so consider sizing down.', 'approved'),
(4, NULL, 5, 'Best black t-shirt I have ever owned. The fit is perfect.', 'approved'),
(4, NULL, 5, 'Comfortable and well-made. Will definitely buy more colors.', 'approved'),
(7, NULL, 4, 'Very comfortable chinos. Good value for money.', 'approved'),
(10, NULL, 5, 'Love these jeans! Perfect fit and great quality.', 'approved');
