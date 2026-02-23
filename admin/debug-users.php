<?php
echo "<h1>Debug Information</h1>";

echo "<h3>File Paths:</h3>";
echo "<p>Current directory: " . __DIR__ . "</p>";
echo "<p>Config file path: " . __DIR__ . "/../includes/config.php</p>";
echo "<p>Config file exists: " . (file_exists(__DIR__ . "/../includes/config.php") ? "YES" : "NO") . "</p>";
echo "<p>Manage users file exists: " . (file_exists(__DIR__ . "/manage-users.php") ? "YES" : "NO") . "</p>";

echo "<h3>Session Information:</h3>";
session_start();
echo "<p>Session started: YES</p>";
echo "<p>User logged in: " . (isset($_SESSION['user_id']) ? "YES (ID: " . $_SESSION['user_id'] . ")" : "NO") . "</p>";
echo "<p>User role: " . ($_SESSION['user_role'] ?? 'Not set') . "</p>";

echo "<h3>PHP Information:</h3>";
echo "<p>PHP Version: " . phpversion() . "</p>";
echo "<p>Error reporting: " . error_reporting() . "</p>";

echo "<h3>Test Links:</h3>";
echo "<p><a href='manage-users.php'>Try Manage Users</a></p>";
echo "<p><a href='test-users.php'>Try Test Users</a></p>";
echo "<p><a href='dashboard.php'>Back to Dashboard</a></p>";

// Try to include config and see what happens
echo "<h3>Config Test:</h3>";
try {
    require_once '../includes/config.php';
    echo "<p>✅ Config loaded successfully</p>";
    echo "<p>Database name: " . DB_NAME . "</p>";
    echo "<p>Site URL: " . SITE_URL . "</p>";
} catch (Exception $e) {
    echo "<p>❌ Config error: " . $e->getMessage() . "</p>";
}
?>