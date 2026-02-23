<?php
/**
 * Database Configuration for Habesha House Rental
 * Make sure XAMPP is running with Apache and MySQL services
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'habesha_house_rental');

// Site configuration
define('SITE_URL', 'http://localhost/habesha-house-rental');
define('UPLOAD_PATH', 'uploads/');

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Helper functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['user_role'] ?? null;
}

function formatPrice($price) {
    return number_format($price, 0) . ' ETB';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

function requireRole($role) {
    requireLogin();
    if (getUserRole() !== $role) {
        header('Location: ' . SITE_URL . '/index.php');
        exit();
    }
}

function sanitizeInput($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

function getDefaultImage() {
    // Check if default image exists, otherwise use placeholder
    $defaultPath = 'assets/images/default-house.jpg';
    $placeholderPath = 'assets/images/placeholder.svg';
    
    if (file_exists($defaultPath)) {
        return $defaultPath;
    }
    return $placeholderPath;
}
?>