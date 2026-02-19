<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$db = "daily5";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $db);

// Check connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Set character encoding to UTF-8
mysqli_set_charset($conn, "utf8mb4");
?>
