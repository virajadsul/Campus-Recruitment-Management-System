<?php
session_start();
// Database configuration
$servername = "localhost";     // Your database host (usually localhost)
$username = "root";            // Your MySQL username
$password = "";                // Your MySQL password (keep empty if none)
$database = "crms";      // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if (!$conn) {
    die("Database connection failed: ");
} else {
    // Optional success message for testing
    // echo "Connected successfully";
}
?>
