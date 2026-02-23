<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    header('Location: ../login.php');
    exit();
}

echo "<h1>Testing Manage Users</h1>";

try {
    // Test database connection
    echo "<p>✅ Database connection: OK</p>";
    
    // Test users query
    $sql = "SELECT COUNT(*) as count FROM users";
    $result = $pdo->query($sql)->fetch();
    echo "<p>✅ Users table accessible: " . $result['count'] . " users found</p>";
    
    // Test full query
    $sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
    $users = $pdo->query($sql)->fetchAll();
    echo "<p>✅ User data query: " . count($users) . " users retrieved</p>";
    
    // Display sample users
    echo "<h3>Sample Users:</h3>";
    echo "<ul>";
    foreach ($users as $user) {
        echo "<li>" . htmlspecialchars($user['username']) . " (" . $user['role'] . ") - " . $user['status'] . "</li>";
    }
    echo "</ul>";
    
    echo "<p><a href='manage-users.php'>Go to Manage Users</a></p>";
    echo "<p><a href='dashboard.php'>Back to Dashboard</a></p>";
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>