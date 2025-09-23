-- Create database
CREATE DATABASE halcon_app;
USE halcon_app;

-- Roles table
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name ENUM('Admin','Sales','Purchasing','Warehouse','Route') NOT NULL UNIQUE
);

-- Users table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (role_id) REFERENCES roles(id)
);

-- Orders table
CREATE TABLE orders (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    invoice_number VARCHAR(50) NOT NULL UNIQUE,
    customer_number VARCHAR(50) NOT NULL,
    customer_name VARCHAR(150) NOT NULL,
    fiscal_data JSON NULL,
    delivery_address VARCHAR(255) NOT NULL,
    notes TEXT NULL,
    ordered_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    status ENUM('Ordered','In process','In route','Delivered') NOT NULL DEFAULT 'Ordered',
    deleted_flag TINYINT(1) NOT NULL DEFAULT 0,
    created_by INT NOT NULL,
    FOREIGN KEY (created_by) REFERENCES users(id),
    INDEX idx_orders_lookup (customer_number, invoice_number),
    INDEX idx_orders_status (status),
    INDEX idx_orders_deleted (deleted_flag)
);

-- Order status history
CREATE TABLE order_status_history (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT NOT NULL,
    status ENUM('Ordered','In process','In route','Delivered') NOT NULL,
    changed_by INT NOT NULL,
    changed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (changed_by) REFERENCES users(id),
    INDEX idx_osh_order (order_id, changed_at)
);

-- Photos table
CREATE TABLE photos (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    order_id BIGINT NOT NULL,
    type ENUM('load','delivery') NOT NULL,
    url VARCHAR(255) NOT NULL,
    uploaded_by INT NOT NULL,
    uploaded_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id),
    FOREIGN KEY (uploaded_by) REFERENCES users(id),
    INDEX idx_photos_order (order_id, type)
);
