<?php
echo "<h1>Database Setup</h1>";

try {
    // Connect to MySQL
    $pdo = new PDO("mysql:host=localhost", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<p>✅ Connected to MySQL</p>";
    
    // Create database if it doesn't exist
    $pdo->exec("CREATE DATABASE IF NOT EXISTS users");
    echo "<p>✅ Database 'users' created/verified</p>";
    
    // Use the database
    $pdo->exec("USE users");
    echo "<p>✅ Using 'users' database</p>";
    
    // Read and execute the SQL file
    $sql_file = 'database.sql';
    if (file_exists($sql_file)) {
        $sql_content = file_get_contents($sql_file);
        
        // Split SQL into individual statements
        $statements = array_filter(array_map('trim', explode(';', $sql_content)));
        
        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^(CREATE DATABASE|USE)/i', $statement)) {
                try {
                    $pdo->exec($statement);
                } catch (Exception $e) {
                    echo "<p>⚠️ Warning executing statement: " . $e->getMessage() . "</p>";
                }
            }
        }
        
        echo "<p>✅ SQL file executed</p>";
        
        // Verify tables were created
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
        echo "<h3>Tables created:</h3><ul>";
        foreach ($tables as $table) {
            $count = $pdo->query("SELECT COUNT(*) FROM $table")->fetchColumn();
            echo "<li>$table ($count records)</li>";
        }
        echo "</ul>";
        
        if (count($tables) >= 3) {
            echo "<p>🎉 <strong>Database setup completed successfully!</strong></p>";
            echo "<p><a href='index.php'>Go to Homepage</a> | <a href='login.php'>Go to Login</a></p>";
        } else {
            echo "<p>❌ Some tables may be missing</p>";
        }
        
    } else {
        echo "<p>❌ database.sql file not found</p>";
    }
    
} catch (Exception $e) {
    echo "<p>❌ Error: " . $e->getMessage() . "</p>";
}
?>