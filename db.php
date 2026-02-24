<?php
// ==========================
// Database Connection & Session
// ==========================

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database credentials
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "smart_calculator";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("<script>alert('Database connection failed: " . mysqli_connect_error() . "');</script>");
}
?>