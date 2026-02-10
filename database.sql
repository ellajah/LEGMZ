-- TempSense Database Schema
-- Web Programming Final Project
-- This file creates the database and tables for the TempSense system

-- Create Database
CREATE DATABASE IF NOT EXISTS tempsense_db;
USE tempsense_db;

-- Table: users
-- Stores user account information
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    company VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: orders
-- Stores customer orders
CREATE TABLE IF NOT EXISTS orders (
    id INT PRIMARY KEY AUTO_INCREMENT,
    order_id VARCHAR(50) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    user_name VARCHAR(100) NOT NULL,
    product VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    notes TEXT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table: admin_users
-- Stores admin credentials
CREATE TABLE IF NOT EXISTS admin_users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin account
-- Email: admin@tempsense.com
-- Password: admin123 (hashed)
INSERT INTO admin_users (email, password) VALUES 
('admin@tempsense.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
-- Note: In production, use password_hash('admin123', PASSWORD_DEFAULT)

-- Sample data for testing (optional)
-- Uncomment below to insert test data

-- INSERT INTO users (name, email, company, password, status) VALUES
-- ('John Doe', 'john@example.com', 'Tech Corp', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'approved'),
-- ('Jane Smith', 'jane@example.com', 'Innovation Ltd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'pending'),
-- ('Bob Johnson', 'bob@example.com', 'Data Systems', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'approved');

-- INSERT INTO orders (order_id, user_id, user_name, product, quantity, notes, status) VALUES
-- ('ORD-1701234567890', 1, 'John Doe', 'TempSense Pro', 5, 'Urgent delivery needed', 'pending'),
-- ('ORD-1701234567891', 1, 'John Doe', 'TempSense Enterprise', 10, '', 'approved'),
-- ('ORD-1701234567892', 3, 'Bob Johnson', 'TempSense Industrial', 20, 'Warehouse installation', 'pending');
