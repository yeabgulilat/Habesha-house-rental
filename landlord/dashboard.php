<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Landlord Dashboard';

$landlord_id = $_SESSION['user_id'];

// Get landlord statistics
$stats_sql = "SELECT 
    COUNT(*) as total_properties,
    COUNT(CASE WHEN status = 'available' THEN 1 END) as available_properties,
    COUNT(CASE WHEN status = 'rented' THEN 1 END) as rented_properties,
    SUM(CASE WHEN status = 'rented' THEN price ELSE 0 END) as total_monthly_income
    FROM houses 
    WHERE landlord_id = ?";
$stmt = $pdo->prepare($stats_sql);
$stmt->execute([$landlord_id]);
$stats = $stmt->fetch();

// Get tenant statistics
$tenant_stats_sql = "SELECT 
    COUNT(DISTINCT c.tenant_id) as total_inquiries,
    COUNT(DISTINCT CASE WHEN h.status = 'rented' THEN c.tenant_id END) as current_tenants
    FROM contacts c
    JOIN houses h ON c.house_id = h.id
    WHERE h.landlord_id = ?";
$stmt = $pdo->prepare($tenant_stats_sql);
$stmt->execute([$landlord_id]);
$tenant_stats = $stmt->fetch();

// Get recent messages
$messages_sql = "SELECT c.*, h.title as house_title, u.full_name as tenant_name, u.phone as tenant_phone 
                FROM contacts c 
                JOIN houses h ON c.house_id = h.id 
                JOIN users u ON c.tenant_id = u.id 
                WHERE h.landlord_id = ? 
                ORDER BY c.created_at DESC 
                LIMIT 5";
$stmt = $pdo->prepare($messages_sql);
$stmt->execute([$landlord_id]);
$messages = $stmt->fetchAll();

// Get recent properties
$properties_sql = "SELECT * FROM houses WHERE landlord_id = ? ORDER BY created_at DESC LIMIT 4";
$stmt = $pdo->prepare($properties_sql);
$stmt->execute([$landlord_id]);
$properties = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
        <p>Manage your properties and rental inquiries</p>
    </div>

    <!-- Statistics Cards -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_properties']; ?></div>
            <div class="stat-label">Total Properties</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['available_properties']; ?></div>
            <div class="stat-label">Available</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['rented_properties']; ?></div>
            <div class="stat-label">Rented</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $tenant_stats['current_tenants']; ?></div>
            <div class="stat-label">Current Tenants</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $tenant_stats['total_inquiries']; ?></div>
            <div class="stat-label">Total Inquiries</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo number_format($stats['total_monthly_income'], 0); ?> ETB</div>
            <div class="stat-label">Monthly Income</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); margin-bottom: 25px;">
        <h3 style="margin-bottom: 15px; color: #2c5530;">Quick Actions</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <a href="add-house.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Property
            </a>
            <a href="manage-houses.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Manage Properties
            </a>
            <a href="rent-property.php" class="btn btn-success">
                <i class="fas fa-handshake"></i> Rent Property
            </a>
            <a href="manage-tenants.php" class="btn btn-info">
                <i class="fas fa-users"></i> Manage Tenants
            </a>
            <a href="rental-agreements.php" class="btn btn-warning">
                <i class="fas fa-file-contract"></i> Rental Agreements
            </a>
            <a href="messages.php" class="btn btn-dark">
                <i class="fas fa-envelope"></i> View All Messages
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
        
        <!-- Recent Messages -->
        <div class="table-container">
            <div style="padding: 20px; border-bottom: 1px solid #eee;">
                <h3 style="color: #2c5530;">Recent Inquiries</h3>
            </div>
            
            <?php if (count($messages) > 0): ?>
                <div style="padding: 15px;">
                    <?php foreach ($messages as $message): ?>
                        <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                            <div style="font-weight: bold; margin-bottom: 5px;">
                                <?php echo htmlspecialchars($message['tenant_name']); ?>
                            </div>
                            <div style="font-size: 0.9em; color: #666; margin-bottom: 5px;">
                                Property: <?php echo htmlspecialchars($message['house_title']); ?>
                            </div>
                            <div style="font-size: 0.9em; color: #555; margin-bottom: 5px;">
                                <?php echo htmlspecialchars(substr($message['message'], 0, 80)) . '...'; ?>
                            </div>
                            <?php if ($message['tenant_phone']): ?>
                                <div style="font-size: 0.9em; color: #666; margin-bottom: 5px;">
                                    Phone: <?php echo htmlspecialchars($message['tenant_phone']); ?>
                                </div>
                            <?php endif; ?>
                            <div style="font-size: 0.8em; color: #999;">
                                <?php echo date('M j, Y', strtotime($message['created_at'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="messages.php" class="btn btn-secondary">View All Messages</a>
                    </div>
                </div>
            <?php else: ?>
                <div style="padding: 30px; text-align: center;">
                    <i class="fas fa-envelope" style="font-size: 2.5em; color: #ddd; margin-bottom: 10px;"></i>
                    <p style="color: #666;">No messages yet</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Properties -->
        <div class="table-container">
            <div style="padding: 20px; border-bottom: 1px solid #eee;">
                <h3 style="color: #2c5530;">My Properties</h3>
            </div>
            
            <?php if (count($properties) > 0): ?>
                <div style="padding: 15px;">
                    <?php foreach ($properties as $property): ?>
                        <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                            <div style="font-weight: bold; margin-bottom: 5px;">
                                <?php echo htmlspecialchars($property['title']); ?>
                            </div>
                            <div style="font-size: 0.9em; color: #666; margin-bottom: 5px;">
                                <?php echo htmlspecialchars($property['location']); ?>
                            </div>
                            <div style="font-size: 0.9em; margin-bottom: 5px;">
                                <span style="font-weight: bold; color: #ff6b35;">
                                    <?php echo formatPrice($property['price']); ?>/month
                                </span>
                                <span class="status-<?php echo $property['status']; ?>" style="margin-left: 10px;">
                                    <?php echo ucfirst($property['status']); ?>
                                </span>
                            </div>
                            <div style="font-size: 0.8em; color: #999;">
                                Listed: <?php echo date('M j, Y', strtotime($property['created_at'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <div style="text-align: center; margin-top: 15px;">
                        <a href="manage-houses.php" class="btn btn-secondary">Manage All Properties</a>
                    </div>
                </div>
            <?php else: ?>
                <div style="padding: 30px; text-align: center;">
                    <i class="fas fa-home" style="font-size: 2.5em; color: #ddd; margin-bottom: 10px;"></i>
                    <p style="color: #666; margin-bottom: 15px;">No properties listed yet</p>
                    <a href="add-house.php" class="btn btn-primary">Add Your First Property</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Tips for Landlords -->
    <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 25px; border-radius: 8px; margin-top: 25px;">
        <h4 style="color: #856404; margin-bottom: 15px;">
            <i class="fas fa-lightbulb"></i> Tips for Successful Rentals:
        </h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; color: #856404;">
            <div>
                <strong>Property Listings:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li>Use clear, high-quality photos</li>
                    <li>Write detailed descriptions</li>
                    <li>Set competitive prices</li>
                </ul>
            </div>
            <div>
                <strong>Tenant Communication:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li>Respond to inquiries quickly</li>
                    <li>Be honest about property condition</li>
                    <li>Schedule viewings promptly</li>
                </ul>
            </div>
            <div>
                <strong>Property Management:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li>Keep properties well-maintained</li>
                    <li>Update listings regularly</li>
                    <li>Screen tenants carefully</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
