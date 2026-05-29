-- EarthHardware Database Schema
-- Hardware Shop Database for Gatundu Town, Kiambu, Kenya

-- Create Database
CREATE DATABASE IF NOT EXISTS earthhardware_db;
USE earthhardware_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(50),
    last_name VARCHAR(50),
    phone VARCHAR(20),
    address TEXT,
    city VARCHAR(50),
    postal_code VARCHAR(20),
    country VARCHAR(50) DEFAULT 'Kenya',
    is_verified BOOLEAN DEFAULT FALSE,
    verification_token VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    category_id INT PRIMARY KEY AUTO_INCREMENT,
    category_name VARCHAR(100) NOT NULL,
    description TEXT,
    category_image VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    product_id INT PRIMARY KEY AUTO_INCREMENT,
    product_name VARCHAR(150) NOT NULL,
    category_id INT NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT DEFAULT 0,
    availability_status ENUM('In Stock', 'Out of Stock', 'Limited Stock') DEFAULT 'In Stock',
    product_image VARCHAR(255),
    product_image2 VARCHAR(255),
    product_image3 VARCHAR(255),
    specifications TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(category_id) ON DELETE CASCADE
);

-- Shopping Cart Table
CREATE TABLE IF NOT EXISTS cart (
    cart_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_product (user_id, product_id)
);

-- Wishlist Table
CREATE TABLE IF NOT EXISTS wishlist (
    wishlist_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_wishlist (user_id, product_id)
);

-- Orders Table
CREATE TABLE IF NOT EXISTS orders (
    order_id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_amount DECIMAL(10, 2) NOT NULL,
    payment_status ENUM('Pending', 'Completed', 'Failed', 'Cancelled') DEFAULT 'Pending',
    delivery_status ENUM('Processing', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Processing',
    shipping_address TEXT,
    phone_number VARCHAR(20),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE IF NOT EXISTS order_items (
    order_item_id INT PRIMARY KEY AUTO_INCREMENT,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(product_id) ON DELETE CASCADE
);

-- Admins Table
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100),
    role ENUM('Super Admin', 'Admin', 'Manager') DEFAULT 'Admin',
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Contact Messages Table
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(200),
    message TEXT NOT NULL,
    status ENUM('New', 'Read', 'Replied') DEFAULT 'New',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Categories
INSERT INTO categories (category_name, description, category_image) VALUES
('Home Tools', 'Essential tools for household maintenance and repairs', 'https://images.pexels.com/photos/7484796/pexels-photo-7484796.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200'),
('Farm Tools', 'Tools for agricultural work and farming', 'https://images.pexels.com/photos/16195410/pexels-photo-16195410/free-photo-of-clean-steel-shovel.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200'),
('Construction Tools', 'Professional tools for construction and building', 'https://images.pexels.com/photos/8130011/pexels-photo-8130011.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200'),
('Plumbing Materials', 'Pipes, fittings, and plumbing accessories', 'https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200'),
('Electrical Supplies', 'Electrical wires, switches, and components', 'https://images.pexels.com/photos/3615731/pexels-photo-3615731.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=1200');

-- Insert Sample Products
INSERT INTO products (product_name, category_id, description, price, stock_quantity, availability_status, product_image, specifications) VALUES
-- Home Tools
('Hammer Set', 1, 'Professional grade hammer set with rubber handle', 2500.00, 45, 'In Stock', 'https://images.pexels.com/photos/8447781/pexels-photo-8447781.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Steel head, 3 different sizes'),
('Wrench Set', 1, 'Complete wrench set with 12 pieces', 3200.00, 30, 'In Stock', 'https://images.pexels.com/photos/10016886/pexels-photo-10016886.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Chrome plated, metric and standard'),
('Screwdriver Set', 1, 'Multi-purpose screwdriver set', 1500.00, 60, 'In Stock', 'https://images.pexels.com/photos/5583106/pexels-photo-5583106.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '20 pieces, various sizes'),
('Power Drill', 1, 'Cordless power drill with battery', 8500.00, 15, 'Limited Stock', 'https://images.pexels.com/photos/8130011/pexels-photo-8130011.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '12V, 2 batteries included'),

-- Farm Tools
('Shovel', 2, 'Heavy duty shovel for farming', 1800.00, 50, 'In Stock', 'https://images.pexels.com/photos/16195410/pexels-photo-16195410/free-photo-of-clean-steel-shovel.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Steel blade, wooden handle'),
('Hoe', 2, 'Double-ended hoe for garden work', 1400.00, 40, 'In Stock', 'https://images.pexels.com/photos/8926956/pexels-photo-8926956.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Standard size, durable blade'),
('Rake', 2, 'Garden rake with wide head', 1200.00, 35, 'In Stock', 'https://images.pexels.com/photos/8116107/pexels-photo-8116107.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Lightweight, easy to handle'),
('Machete', 2, 'Sharp machete for clearing', 900.00, 55, 'In Stock', 'https://images.pexels.com/photos/6011489/pexels-photo-6011489.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Carbon steel, 40cm blade'),

-- Construction Tools
('Level', 3, 'Digital spirit level', 3500.00, 20, 'In Stock', 'https://images.pexels.com/photos/17419782/pexels-photo-17419782/free-photo-of-construction-tools-for-construction-upoven-rasp-knife-tape-measure.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '60cm, with digital display'),
('Tape Measure', 3, 'Retractable measuring tape', 800.00, 80, 'In Stock', 'https://images.pexels.com/photos/20791/pexels-photo.jpg?auto=compress&cs=tinysrgb&dpr=1&w=800', '10 meters, auto-lock feature'),
('Circular Saw', 3, 'Professional circular saw', 12500.00, 8, 'Limited Stock', 'https://images.pexels.com/photos/17419782/pexels-photo-17419782/free-photo-of-construction-tools-for-construction-upoven-rasp-knife-tape-measure.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '2000W, 185mm blade'),
('Safety Helmet', 3, 'Hard safety helmet', 2500.00, 100, 'In Stock', 'https://images.pexels.com/photos/7484798/pexels-photo-7484798.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'ANSI certified'),

-- Plumbing Materials
('PVC Pipes 2"', 4, 'PVC pipe 2 inch diameter', 400.00, 200, 'In Stock', 'https://images.pexels.com/photos/8488035/pexels-photo-8488035.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Per 6 meters'),
('Copper Fittings', 4, 'Assorted copper fittings set', 2800.00, 45, 'In Stock', 'https://images.pexels.com/photos/6419128/pexels-photo-6419128.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '10 pieces assorted'),
('Tap Mixer', 4, 'Chrome plated tap mixer', 3500.00, 25, 'In Stock', 'https://images.pexels.com/photos/34938446/pexels-photo-34938446.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Modern design, durable'),
('Water Pump', 4, 'Submersible water pump', 15000.00, 10, 'Limited Stock', 'https://images.pexels.com/photos/33388390/pexels-photo-33388390.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '1HP, 4 inch outlet'),

-- Electrical Supplies
('Electrical Wire 4mm', 5, 'Copper electrical wire', 600.00, 150, 'In Stock', 'https://images.pexels.com/photos/28286031/pexels-photo-28286031.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Per meter, 4mm diameter'),
('Light Switch', 5, 'Modern light switch', 1200.00, 120, 'In Stock', 'https://images.pexels.com/photos/6000686/pexels-photo-6000686.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'White, 1 gang'),
('Power Outlet', 5, 'Electrical power outlet', 1500.00, 100, 'In Stock', 'https://images.pexels.com/photos/9824239/pexels-photo-9824239.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', 'Double outlet, grounded'),
('LED Bulb', 5, 'Energy efficient LED bulb', 800.00, 250, 'In Stock', 'https://images.pexels.com/photos/7111164/pexels-photo-7111164.jpeg?auto=compress&cs=tinysrgb&dpr=1&w=800', '12W, 6500K white light');

-- Insert Sample Admin User
INSERT INTO admins (username, email, password, full_name, role) VALUES
('admin', 'admin@earthhardware.com', '$2y$10$YXMwaDk3VDJjZC5nVlpMYu1mlLqJdhQkKpkZ9tV8rV6h9Z3K5i2b2', 'System Administrator', 'Super Admin');
-- Default admin password is: admin123

-- Create indexes for better performance
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_product_category ON products(category_id);
CREATE INDEX idx_cart_user ON cart(user_id);
CREATE INDEX idx_order_user ON orders(user_id);
CREATE INDEX idx_order_date ON orders(order_date);
