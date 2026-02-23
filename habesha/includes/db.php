<?php
/**
 * Database Connection File
 * Handles MySQL connection using PDO
 */

// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'habesha_rental');
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Get database connection
 * @return PDO Database connection object
 */
function getDB() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

/**
 * Initialize database and create default admin if not exists
 */
function initDatabase() {
    try {
        $pdo = getDB();
        
        // Check if admin exists
        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? AND role = 'admin'");
        $stmt->execute(['admin']);
        
        if ($stmt->rowCount() == 0) {
            // Create default admin account
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['admin', 'System Administrator', 'admin@habesha.com', $hashedPassword, 'admin']);
        }
    } catch (PDOException $e) {
        // If database doesn't exist, create it
        try {
            $pdo = new PDO("mysql:host=" . DB_HOST . ";charset=utf8mb4", DB_USER, DB_PASS);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
            
            // Re-run initialization
            $pdo = getDB();
            
            // Create users table first
            $pdo->exec("CREATE TABLE IF NOT EXISTS users (
                id INT PRIMARY KEY AUTO_INCREMENT,
                username VARCHAR(50) UNIQUE NOT NULL,
                full_name VARCHAR(100) NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                role ENUM('admin', 'landlord', 'tenant') NOT NULL DEFAULT 'tenant',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )");
            
            // Create houses table (users table must exist first for foreign key)
            $pdo->exec("CREATE TABLE IF NOT EXISTS houses (
                id INT PRIMARY KEY AUTO_INCREMENT,
                landlord_id INT NOT NULL,
                title VARCHAR(200) NOT NULL,
                description TEXT,
                location VARCHAR(100) NOT NULL,
                price_etb DECIMAL(10, 2) NOT NULL,
                rooms INT NOT NULL,
                image VARCHAR(255),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE
            )");
            
            // Create default admin
            $hashedPassword = password_hash('admin123', PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute(['admin', 'System Administrator', 'admin@habesha.com', $hashedPassword, 'admin']);
        } catch (PDOException $e2) {
            die("Database initialization failed: " . $e2->getMessage());
        }
    }
}

// Initialize database on include
initDatabase();

