<!DOCTYPE html>
<html>
<head>
    <title>Simple Test</title>
</head>
<body>
    <h1>Simple Admin Test</h1>
    
    <?php
    echo "<p>PHP is working!</p>";
    echo "<p>Current time: " . date('Y-m-d H:i:s') . "</p>";
    
    // Test session
    session_start();
    if (isset($_SESSION['user_id'])) {
        echo "<p>✅ User logged in: ID " . $_SESSION['user_id'] . ", Role: " . ($_SESSION['user_role'] ?? 'unknown') . "</p>";
    } else {
        echo "<p>❌ No user session found</p>";
    }
    
    // Test database
    try {
        require_once '../includes/config.php';
        echo "<p>✅ Config loaded successfully</p>";
        
        $count = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
        echo "<p>✅ Database working: $count users found</p>";
        
    } catch (Exception $e) {
        echo "<p>❌ Error: " . $e->getMessage() . "</p>";
    }
    ?>
    
    <h3>Navigation Test:</h3>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="manage-users.php">Manage Users</a></li>
        <li><a href="manage-houses.php">Manage Properties</a></li>
        <li><a href="system-settings.php">System Settings</a></li>
    </ul>
    
    <h3>File Check:</h3>
    <?php
    $files = ['dashboard.php', 'manage-users.php', 'manage-houses.php', 'system-settings.php'];
    foreach ($files as $file) {
        $exists = file_exists($file);
        echo "<p>" . ($exists ? "✅" : "❌") . " $file " . ($exists ? "exists" : "missing") . "</p>";
    }
    ?>
</body>
</html>