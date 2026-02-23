<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Admin Dashboard';

// Get system statistics
$stats_sql = "SELECT 
    (SELECT COUNT(*) FROM users WHERE role = 'tenant') as total_tenants,
    (SELECT COUNT(*) FROM users WHERE role = 'landlord') as total_landlords,
    (SELECT COUNT(*) FROM users WHERE status = 'pending') as pending_users,
    (SELECT COUNT(*) FROM houses) as total_houses,
    (SELECT COUNT(*) FROM houses WHERE status = 'available') as available_houses,
    (SELECT COUNT(*) FROM contacts) as total_messages";
$stats = $pdo->query($stats_sql)->fetch();

// Get recent users
$recent_users_sql = "SELECT * FROM users ORDER BY created_at DESC LIMIT 5";
$recent_users = $pdo->query($recent_users_sql)->fetchAll();

// Get pending landlords
$pending_landlords_sql = "SELECT * FROM users WHERE role = 'landlord' AND status = 'pending' ORDER BY created_at DESC";
$pending_landlords = $pdo->query($pending_landlords_sql)->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Admin Dashboard</h1>
        <p>System overview and user management</p>
    </div>

    <!-- Statistics Cards -->
    <div class="dashboard-stats">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_tenants']; ?></div>
            <div class="stat-label">Total Tenants</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_landlords']; ?></div>
            <div class="stat-label">Total Landlords</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['pending_users']; ?></div>
            <div class="stat-label">Pending Approval</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_houses']; ?></div>
            <div class="stat-label">Total Properties</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['available_houses']; ?></div>
            <div class="stat-label">Available Properties</div>
        </div>
        
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_messages']; ?></div>
            <div class="stat-label">Total Messages</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); margin-bottom: 25px;">
        <h3 style="margin-bottom: 15px; color: #2c5530;">Quick Actions</h3>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="manage-users.php" class="btn btn-primary">
                <i class="fas fa-users"></i> Manage Users
            </a>
            <a href="manage-houses.php" class="btn btn-secondary">
                <i class="fas fa-home"></i> Manage Properties
            </a>
            <a href="system-settings.php" class="btn btn-success">
                <i class="fas fa-cog"></i> System Settings
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
        
        <!-- Pending Landlord Approvals -->
        <div class="table-container">
            <div style="padding: 20px; border-bottom: 1px solid #eee;">
                <h3 style="color: #2c5530;">Pending Landlord Approvals</h3>
            </div>
            
            <?php if (count($pending_landlords) > 0): ?>
                <div style="padding: 15px;">
                    <?php foreach ($pending_landlords as $landlord): ?>
                        <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                            <div style="font-weight: bold; margin-bottom: 5px;">
                                <?php echo htmlspecialchars($landlord['full_name']); ?>
                            </div>
                            <div style="font-size: 0.9em; color: #666; margin-bottom: 5px;">
                                <?php echo htmlspecialchars($landlord['email']); ?>
                            </div>
                            <div style="font-size: 0.9em; color: #666; margin-bottom: 10px;">
                                Phone: <?php echo htmlspecialchars($landlord['phone']); ?>
                            </div>
                            <div style="font-size: 0.8em; color: #999; margin-bottom: 10px;">
                                Registered: <?php echo date('M j, Y', strtotime($landlord['created_at'])); ?>
                            </div>
                            <div>
                                <a href="approve-user.php?id=<?php echo $landlord['id']; ?>&action=approve" 
                                   class="btn btn-success" style="font-size: 12px; padding: 5px 10px;">Approve</a>
                                <a href="approve-user.php?id=<?php echo $landlord['id']; ?>&action=reject" 
                                   class="btn btn-danger" style="font-size: 12px; padding: 5px 10px;">Reject</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div style="padding: 30px; text-align: center;">
                    <i class="fas fa-check-circle" style="font-size: 2.5em; color: #28a745; margin-bottom: 10px;"></i>
                    <p style="color: #666;">No pending approvals</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Recent Users -->
        <div class="table-container">
            <div style="padding: 20px; border-bottom: 1px solid #eee;">
                <h3 style="color: #2c5530;">Recent Users</h3>
            </div>
            
            <div style="padding: 15px;">
                <?php foreach ($recent_users as $user): ?>
                    <div style="border-bottom: 1px solid #eee; padding: 15px 0;">
                        <div style="font-weight: bold; margin-bottom: 5px;">
                            <?php echo htmlspecialchars($user['full_name']); ?>
                            <span class="role-<?php echo $user['role']; ?>" style="font-size: 0.8em; margin-left: 10px;">
                                (<?php echo ucfirst($user['role']); ?>)
                            </span>
                        </div>
                        <div style="font-size: 0.9em; color: #666; margin-bottom: 5px;">
                            <?php echo htmlspecialchars($user['email']); ?>
                        </div>
                        <div style="font-size: 0.8em; color: #999;">
                            Joined: <?php echo date('M j, Y', strtotime($user['created_at'])); ?>
                        </div>
                    </div>
                <?php endforeach; ?>
                
                <div style="text-align: center; margin-top: 15px;">
                    <a href="manage-users.php" class="btn btn-secondary">View All Users</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>