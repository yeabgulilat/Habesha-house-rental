<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$landlord_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Handle rental process
if ($_POST) {
    $house_id = $_POST['house_id'];
    $tenant_id = $_POST['tenant_id'];
    $rental_start = $_POST['rental_start'];
    $rental_end = $_POST['rental_end'];
    $monthly_rent = $_POST['monthly_rent'];
    $deposit = $_POST['deposit'];
    $notes = $_POST['notes'];
    
    if (empty($house_id) || empty($tenant_id) || empty($rental_start) || empty($monthly_rent)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            // Create rental_agreements table if it doesn't exist
            $create_table_sql = "CREATE TABLE IF NOT EXISTS rental_agreements (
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
            $pdo->exec($create_table_sql);
            
            // Start transaction
            $pdo->beginTransaction();
            
            // Update house status to rented
            $update_house = $pdo->prepare("UPDATE houses SET status = 'rented' WHERE id = ? AND landlord_id = ?");
            $update_house->execute([$house_id, $landlord_id]);
            
            // Create rental agreement record
            $create_rental = $pdo->prepare("
                INSERT INTO rental_agreements (house_id, landlord_id, tenant_id, rental_start, rental_end, 
                                             monthly_rent, deposit, notes, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', NOW())
            ");
            $create_rental->execute([$house_id, $landlord_id, $tenant_id, $rental_start, $rental_end, 
                                   $monthly_rent, $deposit, $notes]);
            
            // Update contact status to closed
            $update_contact = $pdo->prepare("
                UPDATE contacts SET status = 'closed' 
                WHERE house_id = ? AND tenant_id = ? AND landlord_id = ?
            ");
            $update_contact->execute([$house_id, $tenant_id, $landlord_id]);
            
            $pdo->commit();
            $message = 'Property successfully rented! The tenant has been assigned and property status updated.';
            
        } catch (Exception $e) {
            $pdo->rollback();
            $error = 'Error processing rental: ' . $e->getMessage();
        }
    }
}

// Get available properties
$properties_sql = "SELECT * FROM houses WHERE landlord_id = ? AND status = 'available' ORDER BY title";
$stmt = $pdo->prepare($properties_sql);
$stmt->execute([$landlord_id]);
$properties = $stmt->fetchAll();

// Check if a specific property was selected
$selected_property = $_GET['property'] ?? null;

// Get potential tenants (from contacts)
$tenants_sql = "SELECT DISTINCT u.id, u.full_name, u.email, u.phone, h.title as interested_property
                FROM users u 
                JOIN contacts c ON u.id = c.tenant_id 
                JOIN houses h ON c.house_id = h.id
                WHERE h.landlord_id = ? AND c.status = 'pending'
                ORDER BY u.full_name";
$stmt = $pdo->prepare($tenants_sql);
$stmt->execute([$landlord_id]);
$tenants = $stmt->fetchAll();

$page_title = 'Rent Property';
include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-handshake"></i> Rent Property to Tenant</h1>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <?php if (empty($properties)): ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-home"></i>
            </div>
            <h3>No Available Properties</h3>
            <p>You don't have any available properties to rent. Add a new property first.</p>
            <a href="add-house.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>
    <?php elseif (empty($tenants)): ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-users"></i>
            </div>
            <h3>No Tenant Inquiries</h3>
            <p>You don't have any tenant inquiries yet. Wait for tenants to contact you about your properties.</p>
            <a href="manage-houses.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> View My Properties
            </a>
        </div>
    <?php else: ?>
        <div class="form-container">
            <form method="POST" class="rental-form">
                <div class="form-section">
                    <h3><i class="fas fa-home"></i> Property Selection</h3>
                    
                    <div class="form-group">
                        <label for="house_id">Select Property to Rent *</label>
                        <select id="house_id" name="house_id" class="form-control" required>
                            <option value="">Choose a property...</option>
                            <?php foreach ($properties as $property): ?>
                                <option value="<?php echo $property['id']; ?>" 
                                        <?php echo ($selected_property == $property['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($property['title']); ?> - 
                                    <?php echo htmlspecialchars($property['location']); ?> - 
                                    <?php echo number_format($property['price']); ?> ETB/month
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-user"></i> Tenant Selection</h3>
                    
                    <div class="form-group">
                        <label for="tenant_id">Select Tenant *</label>
                        <select id="tenant_id" name="tenant_id" class="form-control" required>
                            <option value="">Choose a tenant...</option>
                            <?php foreach ($tenants as $tenant): ?>
                                <option value="<?php echo $tenant['id']; ?>">
                                    <?php echo htmlspecialchars($tenant['full_name']); ?> - 
                                    <?php echo htmlspecialchars($tenant['email']); ?> - 
                                    (Interested in: <?php echo htmlspecialchars($tenant['interested_property']); ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-calendar"></i> Rental Terms</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="rental_start">Lease Start Date *</label>
                            <input type="date" id="rental_start" name="rental_start" class="form-control" 
                                   min="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="rental_end">Lease End Date</label>
                            <input type="date" id="rental_end" name="rental_end" class="form-control">
                            <small class="form-text">Leave empty for month-to-month rental</small>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="monthly_rent">Monthly Rent (ETB) *</label>
                            <input type="number" id="monthly_rent" name="monthly_rent" class="form-control" 
                                   min="1" step="0.01" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="deposit">Security Deposit (ETB)</label>
                            <input type="number" id="deposit" name="deposit" class="form-control" 
                                   min="0" step="0.01">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="notes">Additional Notes</label>
                        <textarea id="notes" name="notes" class="form-control" rows="4" 
                                  placeholder="Any special terms, conditions, or notes about this rental..."></textarea>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-success" style="font-size: 1.1em; padding: 12px 30px;">
                        <i class="fas fa-handshake"></i> Rent Property to Tenant
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    <?php endif; ?>
</div>

<style>
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.empty-icon {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.form-section {
    background: white;
    padding: 25px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.form-section h3 {
    color: #2c5530;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e9ecef;
}

.form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-actions {
    text-align: center;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 8px;
    margin-top: 25px;
}

@media (max-width: 768px) {
    .form-row {
        grid-template-columns: 1fr;
    }
}
</style>

<?php include '../includes/footer.php'; ?>