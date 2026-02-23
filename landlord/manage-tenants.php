<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Manage Tenants';
$landlord_id = $_SESSION['user_id'];

// Handle tenant actions
$message = '';
$error = '';

if ($_POST) {
    $action = $_POST['action'] ?? '';
    $tenant_id = $_POST['tenant_id'] ?? 0;
    
    if ($action === 'update_status' && $tenant_id) {
        $new_status = $_POST['status'];
        $house_id = $_POST['house_id'];
        
        // Verify the house belongs to this landlord
        $verify_sql = "SELECT id FROM houses WHERE id = ? AND landlord_id = ?";
        $stmt = $pdo->prepare($verify_sql);
        $stmt->execute([$house_id, $landlord_id]);
        
        if ($stmt->fetch()) {
            // Update house status and tenant relationship
            if ($new_status === 'rented') {
                $update_sql = "UPDATE houses SET status = 'rented' WHERE id = ?";
                $stmt = $pdo->prepare($update_sql);
                $stmt->execute([$house_id]);
                $message = "Property marked as rented successfully.";
            } elseif ($new_status === 'available') {
                $update_sql = "UPDATE houses SET status = 'available' WHERE id = ?";
                $stmt = $pdo->prepare($update_sql);
                $stmt->execute([$house_id]);
                $message = "Property marked as available successfully.";
            }
        }
    }
}

// Get all tenants who have contacted this landlord
$tenants_sql = "SELECT DISTINCT 
    u.id as tenant_id,
    u.full_name as tenant_name,
    u.email as tenant_email,
    u.phone as tenant_phone,
    u.created_at as member_since,
    COUNT(c.id) as total_inquiries,
    MAX(c.created_at) as last_contact,
    h.id as house_id,
    h.title as house_title,
    h.status as house_status,
    h.price as house_price
FROM users u
JOIN contacts c ON u.id = c.tenant_id
JOIN houses h ON c.house_id = h.id
WHERE h.landlord_id = ?
GROUP BY u.id, h.id
ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($tenants_sql);
$stmt->execute([$landlord_id]);
$tenant_inquiries = $stmt->fetchAll();

// Get current tenants (those in rented properties)
$current_tenants_sql = "SELECT DISTINCT
    u.id as tenant_id,
    u.full_name as tenant_name,
    u.email as tenant_email,
    u.phone as tenant_phone,
    h.id as house_id,
    h.title as house_title,
    h.price as house_price,
    h.location as house_location,
    c.created_at as rental_start
FROM users u
JOIN contacts c ON u.id = c.tenant_id
JOIN houses h ON c.house_id = h.id
WHERE h.landlord_id = ? AND h.status = 'rented'
ORDER BY c.created_at DESC";

$stmt = $pdo->prepare($current_tenants_sql);
$stmt->execute([$landlord_id]);
$current_tenants = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-users"></i> Manage Tenants</h1>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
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

    <!-- Tenant Statistics -->
    <div class="tenant-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo count($current_tenants); ?></div>
            <div style="color: #666;">Current Tenants</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #28a745;"><?php echo count(array_unique(array_column($tenant_inquiries, 'tenant_id'))); ?></div>
            <div style="color: #666;">Total Inquiries</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--secondary-color);"><?php echo array_sum(array_column($current_tenants, 'house_price')); ?> ETB</div>
            <div style="color: #666;">Monthly Income</div>
        </div>
    </div>

    <!-- Current Tenants Section -->
    <div style="background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <div style="padding: 25px; border-bottom: 1px solid #eee;">
            <h2 style="color: var(--primary-color); margin: 0;">
                <i class="fas fa-home"></i> Current Tenants
            </h2>
        </div>
        
        <?php if (count($current_tenants) > 0): ?>
            <div style="padding: 20px;">
                <div class="tenants-grid" style="display: grid; gap: 20px;">
                    <?php foreach ($current_tenants as $tenant): ?>
                        <div class="tenant-card" style="border: 1px solid #e1e5e9; border-radius: 10px; padding: 20px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 15px;">
                                <div>
                                    <h4 style="margin: 0 0 5px 0; color: var(--primary-color);">
                                        <i class="fas fa-user"></i> <?php echo htmlspecialchars($tenant['tenant_name']); ?>
                                    </h4>
                                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                                        <i class="fas fa-home"></i> <?php echo htmlspecialchars($tenant['house_title']); ?>
                                    </p>
                                </div>
                                <span class="status-rented">Active Tenant</span>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                                <div>
                                    <strong>Location:</strong><br>
                                    <span style="color: #666;"><?php echo htmlspecialchars($tenant['house_location']); ?></span>
                                </div>
                                <div>
                                    <strong>Monthly Rent:</strong><br>
                                    <span style="color: var(--secondary-color); font-weight: bold;"><?php echo formatPrice($tenant['house_price']); ?></span>
                                </div>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                                <div>
                                    <strong>Email:</strong><br>
                                    <a href="mailto:<?php echo $tenant['tenant_email']; ?>" style="color: var(--primary-color);">
                                        <?php echo htmlspecialchars($tenant['tenant_email']); ?>
                                    </a>
                                </div>
                                <div>
                                    <strong>Phone:</strong><br>
                                    <?php if ($tenant['tenant_phone']): ?>
                                        <a href="tel:<?php echo $tenant['tenant_phone']; ?>" style="color: var(--primary-color);">
                                            <?php echo htmlspecialchars($tenant['tenant_phone']); ?>
                                        </a>
                                    <?php else: ?>
                                        <span style="color: #999;">Not provided</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="action" value="update_status">
                                    <input type="hidden" name="tenant_id" value="<?php echo $tenant['tenant_id']; ?>">
                                    <input type="hidden" name="house_id" value="<?php echo $tenant['house_id']; ?>">
                                    <input type="hidden" name="status" value="available">
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Mark this property as available? This will end the tenancy.')">
                                        <i class="fas fa-sign-out-alt"></i> End Tenancy
                                    </button>
                                </form>
                                <a href="mailto:<?php echo $tenant['tenant_email']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-envelope"></i> Send Email
                                </a>
                                <a href="../house-details.php?id=<?php echo $tenant['house_id']; ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-eye"></i> View Property
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div style="padding: 60px; text-align: center;">
                <i class="fas fa-users" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <h3 style="color: #666;">No Current Tenants</h3>
                <p style="color: #999;">You don't have any active tenants at the moment.</p>
            </div>
        <?php endif; ?>
    </div>

    <!-- Tenant Inquiries Section -->
    <div style="background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
        <div style="padding: 25px; border-bottom: 1px solid #eee;">
            <h2 style="color: var(--primary-color); margin: 0;">
                <i class="fas fa-envelope"></i> Tenant Inquiries
            </h2>
        </div>
        
        <?php if (count($tenant_inquiries) > 0): ?>
            <div style="padding: 20px;">
                <div class="inquiries-grid" style="display: grid; gap: 15px;">
                    <?php foreach ($tenant_inquiries as $inquiry): ?>
                        <div class="inquiry-card" style="border: 1px solid #e1e5e9; border-radius: 8px; padding: 15px;">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                                <div>
                                    <h5 style="margin: 0 0 5px 0; color: var(--primary-color);">
                                        <?php echo htmlspecialchars($inquiry['tenant_name']); ?>
                                    </h5>
                                    <p style="margin: 0; color: #666; font-size: 0.9rem;">
                                        Interested in: <?php echo htmlspecialchars($inquiry['house_title']); ?>
                                    </p>
                                </div>
                                <span class="status-<?php echo $inquiry['house_status']; ?>">
                                    <?php echo ucfirst($inquiry['house_status']); ?>
                                </span>
                            </div>
                            
                            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px; font-size: 0.9rem; margin-bottom: 15px;">
                                <div>
                                    <strong>Inquiries:</strong> <?php echo $inquiry['total_inquiries']; ?>
                                </div>
                                <div>
                                    <strong>Last Contact:</strong> <?php echo date('M j, Y', strtotime($inquiry['last_contact'])); ?>
                                </div>
                                <div>
                                    <strong>Member Since:</strong> <?php echo date('M Y', strtotime($inquiry['member_since'])); ?>
                                </div>
                            </div>
                            
                            <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                <?php if ($inquiry['house_status'] === 'available'): ?>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="tenant_id" value="<?php echo $inquiry['tenant_id']; ?>">
                                        <input type="hidden" name="house_id" value="<?php echo $inquiry['house_id']; ?>">
                                        <input type="hidden" name="status" value="rented">
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Mark this property as rented to this tenant?')">
                                            <i class="fas fa-handshake"></i> Accept as Tenant
                                        </button>
                                    </form>
                                <?php endif; ?>
                                <a href="mailto:<?php echo $inquiry['tenant_email']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-envelope"></i> Email
                                </a>
                                <?php if ($inquiry['tenant_phone']): ?>
                                    <a href="tel:<?php echo $inquiry['tenant_phone']; ?>" class="btn btn-secondary btn-sm">
                                        <i class="fas fa-phone"></i> Call
                                    </a>
                                <?php endif; ?>
                                <a href="../house-details.php?id=<?php echo $inquiry['house_id']; ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-eye"></i> View Property
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div style="padding: 60px; text-align: center;">
                <i class="fas fa-envelope-open" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <h3 style="color: #666;">No Tenant Inquiries</h3>
                <p style="color: #999;">You haven't received any inquiries from tenants yet.</p>
                <a href="add-house.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add Your First Property
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>