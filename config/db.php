<?php
/**
 * Database connection settings.
 * Update these 4 values to match your local MySQL / XAMPP / WAMP setup.
 */
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'bazario');

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($conn->connect_error) {
    die('Database connection failed: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

// Start session for cart + login on every page that includes this file
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Give every visitor (guest or not) a stable cart session id
if (!isset($_SESSION['cart_sid'])) {
    $_SESSION['cart_sid'] = bin2hex(random_bytes(16));
}
