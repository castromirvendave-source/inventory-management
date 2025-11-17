-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS inventory_db;

-- Use the database
USE inventory_db;

-- Users table for admin authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin'
);

-- Inventory table for items
CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description TEXT
);

-- Optional: Insert a default admin user (username: admin, password: password123)
INSERT IGNORE INTO users (username, password, role) VALUES ('admin', MD5('password123'), 'admin');



CREATE DATABASE inventory_db;

USE inventory_db;

-- Users table for admin
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin'
);

-- Inventory table
CREATE TABLE inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    description TEXT
);

-- Insert a default admin (optional, or register via form)
INSERT INTO users (username, password, role) VALUES ('admin', MD5('password123'), 'admin');