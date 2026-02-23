<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Rental Agreements';
$landlord_id = $_SESSION['user_id'];

// Handle agreement actions
$message = '';
$error = '';

if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'create_agreement') {
        $house_id = $_POST['house_id'];
        $tenant_id = $_POST['tenant_id'];
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
        $monthly_rent = $_POST['monthly_rent'];
        $security_deposit = $_POST['security_deposit'];
        $terms = $_POST['terms'];
        
        // Create agreements table if it doesn't exist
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
        
        try {
            $pdo->exec($create_table_sql);
            
            // Insert new agreement
            $insert_sql = "INSERT INTO rental_agreements (house_id, landlord_id, tenant_id, rental_start, rental_end, monthly_rent, deposit, notes) 
                          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($insert_sql);
            $stmt->execute([$house_id, $landlord_id, $tenant_id, $start_date, $end_date, $monthly_rent, $security_deposit, $terms]);
            
            // Update house status to rented
            $update_house_sql = "UPDATE houses SET status = 'rented' WHERE id = ?";
            $stmt = $pdo->prepare($update_house_sql);
            $stmt->execute([$house_id]);
            
            $message = "Rental agreement created successfully!";
        } catch (Exception $e) {
            $error = "Error creating agreement: " . $e->getMessage();
        }
    }
}

// Get existing agreements
$agreements_sql = "SELECT 
    ra.*,
    h.title as house_title,
    h.location as house_location,
    u.full_name as tenant_name,
    u.email as tenant_email,
    u.phone as tenant_phone
FROM rental_agreements ra
JOIN houses h ON ra.house_id = h.id
JOIN users u ON ra.tenant_id = u.id
WHERE ra.landlord_id = ?
ORDER BY ra.created_at DESC";

try {
    $stmt = $pdo->prepare($agreements_sql);
    $stmt->execute([$landlord_id]);
    $agreements = $stmt->fetchAll();
} catch (Exception $e) {
    $agreements = [];
}

// Get available properties and potential tenants for new agreements
$available_houses_sql = "SELECT id, title, location, price FROM houses WHERE landlord_id = ? AND status = 'available'";
$stmt = $pdo->prepare($available_houses_sql);
$stmt->execute([$landlord_id]);
$available_houses = $stmt->fetchAll();

$potential_tenants_sql = "SELECT DISTINCT u.id, u.full_name, u.email, u.phone
FROM users u
JOIN contacts c ON u.id = c.tenant_id
JOIN houses h ON c.house_id = h.id
WHERE h.landlord_id = ? AND u.role = 'tenant'";
$stmt = $pdo->prepare($potential_tenants_sql);
$stmt->execute([$landlord_id]);
$potential_tenants = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-file-contract"></i> Rental Agreements</h1>
        <div>
            <button onclick="showCreateForm()" class="btn btn-primary">
                <i class="fas fa-plus"></i> Create New Agreement
            </button>
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- Create Agreement Form (Hidden by default) -->
    <div id="createAgreementForm" style="display: none; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <h3 style="color: var(--primary-color); margin-bottom: 20px;">Create New Rental Agreement</h3>
        
        <form method="POST">
            <input type="hidden" name="action" value="create_agreement">
            
            <div class="form-row">
                <div class="form-group">
                    <label for="house_id">Property *</label>
                    <select id="house_id" name="house_id" class="form-control" required>
                        <option value="">Select Property</option>
                        <?php foreach ($available_houses as $house): ?>
                            <option value="<?php echo $house['id']; ?>" data-price="<?php echo $house['price']; ?>">
                                <?php echo htmlspecialchars($house['title'] . ' - ' . $house['location']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="tenant_id">Tenant *</label>
                    <select id="tenant_id" name="tenant_id" class="form-control" required>
                        <option value="">Select Tenant</option>
                        <?php foreach ($potential_tenants as $tenant): ?>
                            <option value="<?php echo $tenant['id']; ?>">
                                <?php echo htmlspecialchars($tenant['full_name'] . ' (' . $tenant['email'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="start_date">Start Date *</label>
                    <input type="date" id="start_date" name="start_date" class="form-control" required>
                </div>
                
                <div class="form-group">
                    <label for="end_date">End Date *</label>
                    <input type="date" id="end_date" name="end_date" class="form-control" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="monthly_rent">Monthly Rent (ETB) *</label>
                    <input type="number" id="monthly_rent" name="monthly_rent" class="form-control" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="security_deposit">Security Deposit (ETB)</label>
                    <input type="number" id="security_deposit" name="security_deposit" class="form-control" step="0.01" value="0">
                </div>
            </div>
            
            <div class="form-group">
                <label for="terms">Terms and Conditions</label>
                <textarea id="terms" name="terms" class="form-control" rows="4" placeholder="Enter rental terms and conditions..."></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Create Agreement
                </button>
                <button type="button" onclick="hideCreateForm()" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </button>
            </div>
        </form>
    </div>

    <!-- Existing Agreements -->
    <div style="background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
        <div style="padding: 25px; border-bottom: 1px solid #eee;">
            <h2 style="color: var(--primary-color); margin: 0;">
                <i class="fas fa-file-contract"></i> Active Agreements (<?php echo count($agreements); ?>)
            </h2>
        </div>
        
        <?php if (count($agreements) > 0): ?>
            <div style="padding: 20px;">
                <div class="agreements-grid" style="display: grid; gap: 20px;">
                    <?php foreach ($agreements as $agreement): ?>
                        <div class="agreement-card" style="border: 1px solid #e1e5e9; border-radius: 10px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                <div>
                                    <h4 style="margin: 0 0 5px 0; color: var(--primary-color);">
                                        <?php echo htmlspecialchars($agreement['house_title']); ?>
                                    </h4>
                                    <p style="margin: 0; color: #666;">
                                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($agreement['house_location']); ?>
                                    </p>
                                </div>
                                <span class="status-<?php echo $agreement['status']; ?>">
                                    <?php echo ucfirst($agreement['status']); ?>
                                </span>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                <div>
                                    <strong>Tenant:</strong><br>
                                    <span style="color: #666;"><?php echo htmlspecialchars($agreement['tenant_name']); ?></span>
                                </div>
                                <div>
                                    <strong>Monthly Rent:</strong><br>
                                    <span style="color: var(--secondary-color); font-weight: bold;"><?php echo formatPrice($agreement['monthly_rent']); ?></span>
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                <div>
                                    <strong>Start Date:</strong><br>
                                    <span style="color: #666;"><?php echo date('M j, Y', strtotime($agreement['start_date'])); ?></span>
                                </div>
                                <div>
                                    <strong>End Date:</strong><br>
                                    <span style="color: #666;"><?php echo date('M j, Y', strtotime($agreement['end_date'])); ?></span>
                                </div>
                            </div>
                            
                            <?php if ($agreement['security_deposit'] > 0): ?>
                                <div style="margin-bottom: 15px;">
                                    <strong>Security Deposit:</strong> <?php echo formatPrice($agreement['security_deposit']); ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($agreement['terms']): ?>
                                <div style="margin-bottom: 15px;">
                                    <strong>Terms:</strong><br>
                                    <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; font-size: 0.9rem;">
                                        <?php echo nl2br(htmlspecialchars($agreement['terms'])); ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <a href="mailto:<?php echo $agreement['tenant_email']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-envelope"></i> Email Tenant
                                </a>
                                <?php if ($agreement['tenant_phone']): ?>
                                    <a href="tel:<?php echo $agreement['tenant_phone']; ?>" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-phone"></i> Call Tenant
                                    </a>
                                <?php endif; ?>
                                <button onclick="printAgreement(<?php echo $agreement['id']; ?>)" class="btn btn-info btn-sm">
                                    <i class="fas fa-print"></i> Print Agreement
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div style="padding: 60px; text-align: center;">
                <i class="fas fa-file-contract" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <h3 style="color: #666;">No Rental Agreements</h3>
                <p style="color: #999;">You haven't created any rental agreements yet.</p>
                <button onclick="showCreateForm()" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Create Your First Agreement
                </button>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function showCreateForm() {
    document.getElementById('createAgreementForm').style.display = 'block';
    document.getElementById('createAgreementForm').scrollIntoView({ behavior: 'smooth' });
}

function hideCreateForm() {
    document.getElementById('createAgreementForm').style.display = 'none';
}

// Auto-fill rent amount when property is selected
document.getElementById('house_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const price = selectedOption.getAttribute('data-price');
    if (price) {
        document.getElementById('monthly_rent').value = price;
    }
});

function printAgreement(agreementId) {
    // Simple print functionality - in a real app, you'd generate a proper PDF
    window.print();
}
</script>

<?php include '../includes/footer.php'; ?>