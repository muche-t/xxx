<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = ""; // XAMPP default password is empty
$db   = "restaurant_review";

// Create a new MySQLi connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    header('Content-Type: application/json');
    die(json_encode([
        "error" => "Database connection failed: " . $conn->connect_error
    ]));
}

// Set charset to UTF-8
if (!$conn->set_charset("utf8mb4")) {
    header('Content-Type: application/json');
    die(json_encode([
        "error" => "Error loading character set utf8mb4: " . $conn->error
    ]));
}

?>
