<?php
$conn = new mysqli('localhost', 'root', '', 'inventory_db');

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = md5($_POST['password']); // Use bcrypt in production
    
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, 'admin')");
    $stmt->bind_param("ss", $username, $password);
    
    if ($stmt->execute()) {
        echo "<script>alert('Admin registered successfully'); window.location='index.html';</script>";
    } else {
        echo "<script>alert('Error: Username may already exist'); window.location='index.html';</script>";
    }
}
$conn->close();
?>