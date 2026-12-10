<?php
// config.php - Database configuration
$servername = "localhost";
$username = "root";
$password = "@Password6832";
$database = "ecoblue_invoices"; // Change this to your actual database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset
mysqli_set_charset($conn, "utf8");

// Optional: For debugging
// echo "Connected successfully"; // Uncomment to test
?>