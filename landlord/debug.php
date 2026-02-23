<?php
// Simple debug file
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Debug Information</h1>";

// Test 1: Basic PHP
echo "<h2>1. PHP is working</h2>";
echo "<p>✅ PHP is running correctly</p>";

// Test 2: Include config
echo "<h2>2. Testing config include</h2>";
try {
    require_once '../includes/config.php';
    echo "<p>✅ Config file loaded successfully</p>";
} catch (Exception $e) {
    echo "<p>❌ Config error: " . $e->getMessage() . "</p>";
    exit();
}

// Test 3: Session
echo "<h2>3. Testing session</h2>";
if (session_status() == PHP_SESSION_ACTIVE) {
    echo "<p>✅ Session is active</p>";
    echo "<p>Session data: " . print_r($_SESSION, true) . "</p>";
} else {
    echo "<p>❌ No active session</p>";
}

// Test 4: Authentication
echo "<h2>4. Testing authentication</h2>";
if (function_exists('isLoggedIn')) {
    if (isLoggedIn()) {
        echo "<p>✅ User is logged in</p>";
        echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
        echo "<p>User Role: " . getUserRole() . "</p>";
    } else {
        echo "<p>❌ User is not logged in</p>";
    }
} else {
    echo "<p>❌ isLoggedIn function not found</p>";
}

// Test 5: Database
echo "<h2>5. Testing database</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $result = $stmt->fetch();
    echo "<p>✅ Database connection working</p>";
    echo "<p>Users in database: " . $result['count'] . "</p>";
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

// Test 6: Houses table
echo "<h2>6. Testing houses table</h2>";
try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM houses");
    $result = $stmt->fetch();
    echo "<p>✅ Houses table accessible</p>";
    echo "<p>Houses in database: " . $result['count'] . "</p>";
} catch (Exception $e) {
    echo "<p>❌ Houses table error: " . $e->getMessage() . "</p>";
}

echo "<h2>7. Links</h2>";
echo "<p><a href='manage-houses.php'>Try Manage Houses</a></p>";
echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
echo "<p><a href='../login.php'>Go to Login</a></p>";
?>