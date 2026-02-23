<?php
echo "<h1>Database Connection Test</h1>";

// Test the connection with your database name
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'habesha_house_rental';

try {
    echo "<p>Testing connection to database: <strong>$db_name</strong></p>";
    
    // Test connection
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ <strong>Connection successful!</strong></p>";
    
    // Check tables
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    echo "<h3>Tables found:</h3><ul>";
    
    if (empty($tables)) {
        echo "<li style='color: red;'>❌ No tables found - you need to import the SQL file</li>";
    } else {
        foreach ($tables as $table) {
            try {
                $count = $pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();
                echo "<li>✅ <strong>$table</strong> - $count records</li>";
            } catch (Exception $e) {
                echo "<li>❌ <strong>$table</strong> - Error: " . $e->getMessage() . "</li>";
            }
        }
    }
    echo "</ul>";
    
    // Check for required tables
    $required_tables = ['users', 'houses', 'contacts'];
    $missing_tables = array_diff($required_tables, $tables);
    
    if (empty($missing_tables)) {
        echo "<p>🎉 <strong>All required tables exist!</strong></p>";
        echo "<p><a href='index.php' style='background: #28a745; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Test Homepage</a></p>";
    } else {
        echo "<p>❌ <strong>Missing tables:</strong> " . implode(', ', $missing_tables) . "</p>";
        echo "<p>You need to import the database.sql file into your <strong>habesha_house_rental</strong> database.</p>";
    }
    
} catch (PDOException $e) {
    echo "<p>❌ <strong>Connection failed:</strong> " . $e->getMessage() . "</p>";
    
    // Check if database exists
    try {
        $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
        $databases = $pdo->query("SHOW DATABASES")->fetchAll(PDO::FETCH_COLUMN);
        
        echo "<h3>Available databases:</h3><ul>";
        foreach ($databases as $db) {
            $highlight = ($db === $db_name) ? " style='color: green; font-weight: bold;'" : "";
            echo "<li$highlight>$db</li>";
        }
        echo "</ul>";
        
        if (!in_array($db_name, $databases)) {
            echo "<p>❌ Database <strong>$db_name</strong> does not exist!</p>";
            echo "<p><strong>Solution:</strong> Create the database in phpMyAdmin or rename your existing database.</p>";
        }
        
    } catch (Exception $e2) {
        echo "<p>❌ Cannot connect to MySQL at all: " . $e2->getMessage() . "</p>";
    }
}

echo "<hr>";
echo "<h3>Quick Fixes:</h3>";
echo "<ol>";
echo "<li><strong>If database doesn't exist:</strong> Go to <a href='http://localhost/phpmyadmin' target='_blank'>phpMyAdmin</a> and create database named 'habesha_house_rental'</li>";
echo "<li><strong>If tables are missing:</strong> Import the database.sql file into your habesha_house_rental database</li>";
echo "<li><strong>If you want to use a different database name:</strong> Update the DB_NAME in includes/config.php</li>";
echo "</ol>";
?>