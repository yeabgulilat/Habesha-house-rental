<?php
echo "<h1>Database Status Check</h1>";

try {
    // Database connection
    $pdo = new PDO("mysql:host=localhost", "root", "");
    echo "<p>✅ MySQL connection successful</p>";
    
    // Check if database exists
    $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<h3>Available Databases:</h3><ul>";
    foreach ($databases as $db) {
        echo "<li>$db</li>";
    }
    echo "</ul>";
    
    // Check if 'users' database exists
    if (in_array('users', $databases)) {
        echo "<p>✅ 'users' database exists</p>";
        
        // Connect to users database
        $pdo = new PDO("mysql:host=localhost;dbname=users", "root", "");
        
        // Check tables
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "<h3>Tables in 'users' database:</h3><ul>";
        foreach ($tables as $table) {
            echo "<li>$table</li>";
        }
        echo "</ul>";
        
        // Check if required tables exist
        $required_tables = ['users', 'houses', 'contacts'];
        foreach ($required_tables as $table) {
            if (in_array($table, $tables)) {
                // Count records
                $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
                echo "<p>✅ Table '$table' exists with $count records</p>";
            } else {
                echo "<p>❌ Table '$table' is missing</p>";
            }
        }
        
    } else {
        echo "<p>❌ 'users' database does not exist</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}

echo "<h3>Next Steps:</h3>";
echo "<ol>";
echo "<li>Go to <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a></li>";
echo "<li>If 'users' database doesn't exist or tables are missing, import database.sql</li>";
echo "<li>Make sure all 3 tables exist: users, houses, contacts</li>";
echo "</ol>";
?>