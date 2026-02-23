<?php
require_once 'includes/config.php';

try {
    // Add profile_photo column to users table
    $sql = "ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER phone";
    $pdo->exec($sql);
    
    echo "✅ Profile photo column added successfully!<br>";
    echo "✅ Users can now upload profile photos!<br>";
    echo "<br><strong>Profile photo functionality is now available!</strong><br>";
    echo "<a href='profile.php'>Go to Profile Page</a>";
    
} catch (Exception $e) {
    // Check if column already exists
    if (strpos($e->getMessage(), 'Duplicate column name') !== false) {
        echo "✅ Profile photo column already exists!<br>";
        echo "<strong>Profile photo functionality is ready!</strong><br>";
        echo "<a href='profile.php'>Go to Profile Page</a>";
    } else {
        echo "❌ Error adding profile photo column: " . $e->getMessage();
    }
}
?>