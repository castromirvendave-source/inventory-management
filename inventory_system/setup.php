<?php
// Database setup script for Inventory Management System
// Run this once to create the database and tables.
// After setup, delete or secure this file to prevent unauthorized access.

$servername = "localhost";
$username = "root"; // Default XAMPP MySQL username
$password = "";     // Default XAMPP MySQL password (leave empty)

// Create connection without specifying a database
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if it doesn't exist
$sql = "CREATE DATABASE IF NOT EXISTS inventory_db";
if ($conn->query($sql) === TRUE) {
    echo "<p>Database 'inventory_db' created or already exists.</p>";
} else {
    echo "<p>Error creating database: " . $conn->error . "</p>";
}

// Select the database
$conn->select_db("inventory_db");

// Create users table
$sql = "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin'
)";
if ($conn->query($sql) === TRUE) {
    echo "<p>Table 'users' created or already exists.</p>";
} else {
    echo "<p>Error creating table 'users': " . $conn->error . "</p>";
}

// Create inventory table
$sql = "CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL DEFAULT 0,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    description TEXT
)";
if ($conn->query($sql) === TRUE) {
    echo "<p>Table 'inventory' created or already exists.</p>";
} else {
    echo "<p>Error creating table 'inventory': " . $conn->error . "</p>";
}

// Insert default admin user (only if not exists)
$sql = "INSERT IGNORE INTO users (username, password, role) VALUES ('admin', MD5('password123'), 'admin')";
if ($conn->query($sql) === TRUE) {
    echo "<p>Default admin user inserted (username: admin, password: password123).</p>";
} else {
    echo "<p>Error inserting admin user: " . $conn->error . "</p>";
}

$conn->close();

echo "<p>Database setup complete! You can now access <a href='index.html'>index.html</a> to log in.</p>";
echo "<p><strong>Security Note:</strong> Change the default password after login and delete this file.</p>";
?>