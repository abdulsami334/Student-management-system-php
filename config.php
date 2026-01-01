<?php
session_start();

$conn = new mysqli("localhost", "root", "", "management_system");

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set UTF-8 encoding
$conn->set_charset("utf8mb4");
?>
