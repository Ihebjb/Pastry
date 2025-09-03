-- Pastry Shop MVC Database Schema
-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS pastry_shop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pastry_shop;

-- Categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT,
    slug VARCHAR(100) NOT NULL UNIQUE,
    image_url VARCHAR(255),
    sort_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_active (is_active),
    INDEX idx_sort (sort_order)
);

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'preparer', 'client') NOT NULL DEFAULT 'client',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    category_id INT,
    image_url VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_stock (stock_quantity),
    INDEX idx_name (name),
    INDEX idx_featured (is_featured),
    INDEX idx_active (is_active)
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    status ENUM('pending', 'in_preparation', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    notes TEXT,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_order (order_id),
    INDEX idx_product (product_id)
);

-- Password reset tokens table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    token VARCHAR(255) NOT NULL UNIQUE,
    expires_at DATETIME NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_token (token),
    INDEX idx_expires (expires_at)
);

-- Insert default categories
INSERT INTO categories (name, description, slug, sort_order) VALUES 
('Cakes', 'Delicious cakes for every occasion', 'cakes', 1),
('Pastries', 'Traditional French pastries', 'pastries', 2),
('Viennoiseries', 'Buttery croissants and more', 'viennoiseries', 3),
('Cookies', 'Homemade cookies and biscuits', 'cookies', 4),
('Desserts', 'Sweet treats and desserts', 'desserts', 5),
('Pies', 'Traditional pies and tarts', 'pies', 6);

-- Insert default admin user (password: admin123)
INSERT INTO users (name, email, password, role) VALUES 
('Administrator', 'admin@pastryshop.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Insert sample products with category references
INSERT INTO products (name, description, price, stock_quantity, category_id, is_featured) VALUES 
('Chocolate Croissant', 'Buttery croissant filled with rich chocolate', 3.50, 50, 3, TRUE),
('Vanilla Cupcake', 'Moist vanilla cupcake with buttercream frosting', 2.75, 75, 1, TRUE),
('Apple Pie', 'Traditional apple pie with cinnamon and nutmeg', 18.00, 15, 6, FALSE),
('Cheesecake', 'Creamy New York style cheesecake', 22.50, 20, 1, TRUE),
('Pain au Chocolat', 'Classic French pastry with chocolate', 3.25, 40, 3, FALSE),
('Tiramisu', 'Italian dessert with coffee and mascarpone', 6.50, 25, 5, TRUE),
('Macaron', 'Delicate French almond cookie', 2.50, 100, 4, FALSE),
('Éclair', 'Chocolate glazed éclair with cream filling', 4.25, 30, 2, FALSE),
('Danish Pastry', 'Flaky pastry with fruit filling', 3.75, 35, 3, FALSE),
('Chocolate Cake', 'Rich chocolate layer cake', 28.00, 12, 1, TRUE);

-- Insert sample preparer user (password: preparer123)
INSERT INTO users (name, email, password, role) VALUES 
('John Preparer', 'preparer@pastryshop.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'preparer');

-- Insert sample client user (password: client123)
INSERT INTO users (name, email, password, role) VALUES 
('Alice Client', 'client@pastryshop.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'client'); 