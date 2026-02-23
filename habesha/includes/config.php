<?php
/**
 * Configuration File
 * Central configuration for the application
 */

// Base URL - Change this if your project is in a different location
// For XAMPP: If project is in htdocs/habesha, use '/habesha'
// For root: use ''
define('BASE_URL', '/habesha');

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'habesha_rental');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application paths
define('UPLOAD_DIR', __DIR__ . '/../assets/images/');

/**
 * Get full URL path
 * @param string $path Relative path
 * @return string Full URL path
 */
function url($path = '') {
    $base = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $base . '/' . $path;
}

