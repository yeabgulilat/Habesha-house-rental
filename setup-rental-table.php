<?php
require_once 'includes/config.php';

try {
    // Create rental_agreements table
    $sql = "CREATE TABLE IF NOT EXISTS rental_agreements (
        id INT AUTO_INCREMENT PRIMARY KEY,
        house_id INT NOT NULL,
        landlord_id INT NOT NULL,
        tenant_id INT NOT NULL,
        rental_start DATE NOT NULL,
        rental_end DATE NULL,
        monthly_rent DECIMAL(10,2) NOT NULL,
        deposit DECIMAL(10,2) DEFAULT 0,
        notes TEXT,
        status ENUM('active', 'expired', 'terminated') DEFAULT 'active',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        FOREIGN KEY (house_id) REFERENCES houses(id) ON DELETE CASCADE,
        FOREIGN KEY (landlord_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (tenant_id) REFERENCES users(id) ON DELETE CASCADE
    )";
    
    $pdo->exec($sql);
    
    // Add indexes for better performance
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_rental_landlord ON rental_agreements(landlord_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_rental_tenant ON rental_agreements(tenant_id)");
    $pdo->exec("CREATE INDEX IF NOT EXISTS idx_rental_house ON rental_agreements(house_id)");
    
    echo "✅ Rental agreements table created successfully!<br>";
    echo "✅ Database indexes added successfully!<br>";
    echo "<br><strong>You can now use the rental functionality!</strong><br>";
    echo "<a href='landlord/dashboard.php'>Go to Landlord Dashboard</a>";
    
} catch (Exception $e) {
    echo "❌ Error creating rental table: " . $e->getMessage();
}
?>