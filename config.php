<?php
// Start the session at the very beginning
session_start();

// Database Configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Your DB username
define('DB_PASSWORD', ''); // Your DB password
define('DB_NAME', 'retail_db'); // Your DB name

// Attempt to connect to MySQL database
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    // Set the PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}

// Function to check if user is logged in and has a specific role
function check_auth($role = null) {
    // Check if user is logged in
    if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
        header("location: /auth/login.php");
        exit;
    }
    // Check role if specified
    if ($role && $_SESSION["role"] !== $role) {
        // Redirect to their respective dashboard or login if role doesn't match
        header("location: /" . $_SESSION["role"] . "/dashboard.php");
        exit;
    }
}
?>
