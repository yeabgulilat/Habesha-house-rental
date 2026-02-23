<?php
// Simple test file to debug manage properties page
require_once '../includes/config.php';

echo "<h1>Debug: Manage Properties Test</h1>";

// Check if user is logged in
if (!isLoggedIn()) {
    echo "<p>❌ User is not logged in</p>";
    echo "<p><a href='../login.php'>Go to Login</a></p>";
    exit();
}

echo "<p>✅ User is logged in</p>";
echo "<p>User ID: " . $_SESSION['user_id'] . "</p>";
echo "<p>User Role: " . getUserRole() . "</p>";

// Check if user is landlord
if (getUserRole() !== 'landlord') {
    echo "<p>❌ User is not a landlord (Role: " . getUserRole() . ")</p>";
    exit();
}

echo "<p>✅ User is a landlord</p>";

// Test database connection
try {
    $landlord_id = $_SESSION['user_id'];
    $houses_sql = "SELECT * FROM houses WHERE landlord_id = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($houses_sql);
    $stmt->execute([$landlord_id]);
    $houses = $stmt->fetchAll();
    
    echo "<p>✅ Database query successful</p>";
    echo "<p>Found " . count($houses) . " properties</p>";
    
    if (count($houses) > 0) {
        echo "<h3>Properties:</h3>";
        echo "<ul>";
        foreach ($houses as $house) {
            echo "<li>" . htmlspecialchars($house['title']) . " - " . htmlspecialchars($house['location']) . " - " . formatPrice($house['price']) . "</li>";
        }
        echo "</ul>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Database error: " . $e->getMessage() . "</p>";
}

echo "<p><a href='manage-houses.php'>Go to Manage Properties</a></p>";
echo "<p><a href='dashboard.php'>Go to Dashboard</a></p>";
?>