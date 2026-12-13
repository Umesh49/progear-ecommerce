CREATE DATABASE IF NOT EXISTS progear_db;
USE progear_db;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    first_name VARCHAR(100),
    last_name VARCHAR(100),
    phone VARCHAR(20),
    is_admin BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    original_price DECIMAL(10, 2),
    image VARCHAR(255),
    stock INT DEFAULT 0,
    rating FLOAT DEFAULT 0,
    rating_count INT DEFAULT 0,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_category (category),
    INDEX idx_status (status)
);

-- Cart Table
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT DEFAULT 1,
    added_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subtotal DECIMAL(10, 2),
    shipping DECIMAL(10, 2),
    tax DECIMAL(10, 2),
    total DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_date (order_date)
);

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id)
);

-- Shipping Info Table
CREATE TABLE shipping_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    zip VARCHAR(20) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Contact Messages Table
CREATE TABLE contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    status ENUM('new', 'read', 'replied') DEFAULT 'new',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status)
);

-- Sample Products Data
INSERT INTO products (name, description, category, price, original_price, image, stock, rating, rating_count) VALUES
('Elite Running Shoes', 'Advanced cushioning technology and breathable materials', 'Running', 129.99, 149.99, 'elite-running-shoes.jpeg', 45, 4.8, 128),
('Pro Basketball Shoes', 'Professional court essentials for serious players', 'Basketball', 99.99, 149.99, 'pro-basketball-shoes.webp', 32, 4.7, 95),
('Premium Yoga Mat', 'Complete training solution for yoga and fitness', 'Fitness', 49.99, 59.99, 'premium-yoga-mats.jpeg', 78, 4.6, 156),
('Hiking Backpack', 'Adventure and exploration gear for explorers', 'Outdoor', 159.99, 179.99, 'hiking-bagpacks.webp', 25, 4.8, 203),
('Adjustable Dumbbells', 'Versatile strength training equipment', 'Fitness', 199.99, 249.99, 'adjustable-dumbells.jpeg', 15, 4.5, 87),
('Professional Tennis Racket', 'High performance racket for competitive play', 'Outdoor', 189.99, 219.99, 'professional-techincal-racket.webp', 20, 4.7, 112),
('Smart Sports Watch', 'Track your fitness with advanced analytics', 'Running', 299.99, 349.99, 'smart-sports-watch.webp', 30, 4.8, 234),
('Resistance Bands Set', 'Complete set for home workouts', 'Fitness', 39.99, 49.99, 'resistance-band.webp', 60, 4.4, 145),
('Safety Cycling Helmet', 'Protection meets style for safe cycling', 'Outdoor', 79.99, 99.99, 'safety-cycling-helmet.webp', 40, 4.7, 178),
('Insulated Water Bottle', 'Keep your drinks at perfect temperature', 'Running', 34.99, 44.99, 'insulated-water-bottle.jpeg', 85, 4.8, 267),
('Professional Gym Bag', 'Durable storage for all your gym needs', 'Fitness', 89.99, 119.99, 'professional-gym-bag.jpeg', 35, 4.5, 134);

-- Admin User
INSERT INTO users (email, password, first_name, last_name, is_admin, status) VALUES
('admin@progear.com', 'admin123', 'Admin', 'User', TRUE, 'active');

-- Regular User
INSERT INTO users (email, password, first_name, last_name, is_admin, status) 
VALUES ('john@progear.com', 'john@123', 'John', 'Doe', FALSE, 'active');