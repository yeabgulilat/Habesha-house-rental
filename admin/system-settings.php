<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'System Settings';

$message = '';
$error = '';

// Handle settings update
if ($_POST) {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'update_site') {
        // In a real application, these would be stored in a settings table
        // For this student project, we'll just show a success message
        $message = 'Site settings updated successfully! (Note: In production, these would be saved to database)';
    } elseif ($action === 'clear_cache') {
        // Simulate cache clearing
        $message = 'Cache cleared successfully!';
    } elseif ($action === 'backup_db') {
        // Simulate database backup
        $message = 'Database backup created successfully! (Note: In production, this would create an actual backup file)';
    }
}

// Get system statistics
$stats_sql = "SELECT 
    (SELECT COUNT(*) FROM users) as total_users,
    (SELECT COUNT(*) FROM houses) as total_houses,
    (SELECT COUNT(*) FROM contacts) as total_messages,
    (SELECT COUNT(*) FROM users WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as new_users_week,
    (SELECT COUNT(*) FROM houses WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)) as new_houses_week";
$stats = $pdo->query($stats_sql)->fetch();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="color: #2c5530;">System Settings</h2>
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

    <!-- System Overview -->
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-bottom: 25px;">
        <h3 style="color: #2c5530; margin-bottom: 20px;">
            <i class="fas fa-chart-line"></i> System Overview
        </h3>
        
        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_users']; ?></div>
                <div class="stat-label">Total Users</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_houses']; ?></div>
                <div class="stat-label">Total Properties</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['total_messages']; ?></div>
                <div class="stat-label">Total Messages</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['new_users_week']; ?></div>
                <div class="stat-label">New Users (7 days)</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?php echo $stats['new_houses_week']; ?></div>
                <div class="stat-label">New Properties (7 days)</div>
            </div>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 25px;">
        
        <!-- Site Settings -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3 style="color: #2c5530; margin-bottom: 20px;">
                <i class="fas fa-cog"></i> Site Settings
            </h3>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="update_site">
                
                <div class="form-group">
                    <label for="site_name">Site Name</label>
                    <input type="text" id="site_name" name="site_name" class="form-control" 
                           value="Habesha House Rental" readonly>
                    <small style="color: #666;">Current site name (read-only in demo)</small>
                </div>
                
                <div class="form-group">
                    <label for="site_url">Site URL</label>
                    <input type="text" id="site_url" name="site_url" class="form-control" 
                           value="<?php echo SITE_URL; ?>" readonly>
                    <small style="color: #666;">Configured in includes/config.php</small>
                </div>
                
                <div class="form-group">
                    <label for="admin_email">Admin Email</label>
                    <input type="email" id="admin_email" name="admin_email" class="form-control" 
                           value="admin@habeshahouse.com">
                </div>
                
                <div class="form-group">
                    <label for="properties_per_page">Properties Per Page</label>
                    <input type="number" id="properties_per_page" name="properties_per_page" 
                           class="form-control" value="12" min="6" max="50">
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="allow_registration" checked>
                        Allow New User Registration
                    </label>
                </div>
                
                <div class="form-group">
                    <label>
                        <input type="checkbox" name="require_landlord_approval" checked>
                        Require Admin Approval for Landlords
                    </label>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Settings
                    </button>
                </div>
            </form>
            
            <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 15px; border-radius: 6px; margin-top: 20px;">
                <strong style="color: #856404;">Note:</strong>
                <p style="color: #856404; margin: 5px 0 0 0; font-size: 0.9em;">
                    This is a demo settings page. In a production system, these settings would be stored in a database table and actually affect system behavior.
                </p>
            </div>
        </div>

        <!-- System Maintenance -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1);">
            <h3 style="color: #2c5530; margin-bottom: 20px;">
                <i class="fas fa-tools"></i> System Maintenance
            </h3>
            
            <!-- Database Info -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-bottom: 20px;">
                <h4 style="margin-bottom: 10px;">Database Information</h4>
                <div style="font-size: 0.9em;">
                    <div style="margin-bottom: 5px;">
                        <strong>Database:</strong> <?php echo DB_NAME; ?>
                    </div>
                    <div style="margin-bottom: 5px;">
                        <strong>Host:</strong> <?php echo DB_HOST; ?>
                    </div>
                    <div style="margin-bottom: 5px;">
                        <strong>Tables:</strong> users, houses, contacts
                    </div>
                    <div>
                        <strong>PHP Version:</strong> <?php echo phpversion(); ?>
                    </div>
                </div>
            </div>
            
            <!-- Maintenance Actions -->
            <div style="margin-bottom: 15px;">
                <h4 style="margin-bottom: 10px;">Maintenance Actions</h4>
                
                <form method="POST" action="" style="margin-bottom: 10px;">
                    <input type="hidden" name="action" value="clear_cache">
                    <button type="submit" class="btn btn-secondary" style="width: 100%;">
                        <i class="fas fa-broom"></i> Clear System Cache
                    </button>
                </form>
                
                <form method="POST" action="" style="margin-bottom: 10px;">
                    <input type="hidden" name="action" value="backup_db">
                    <button type="submit" class="btn btn-success" style="width: 100%;">
                        <i class="fas fa-database"></i> Backup Database
                    </button>
                </form>
                
                <a href="view-logs.php" class="btn btn-secondary" style="width: 100%; display: block; text-align: center; margin-bottom: 10px;">
                    <i class="fas fa-file-alt"></i> View System Logs
                </a>
            </div>
            
            <!-- Disk Usage -->
            <div style="background: #f8f9fa; padding: 15px; border-radius: 6px;">
                <h4 style="margin-bottom: 10px;">Storage Information</h4>
                <div style="font-size: 0.9em;">
                    <div style="margin-bottom: 5px;">
                        <strong>Upload Directory:</strong> uploads/
                    </div>
                    <div style="margin-bottom: 5px;">
                        <strong>Max Upload Size:</strong> <?php echo ini_get('upload_max_filesize'); ?>
                    </div>
                    <div>
                        <strong>Max POST Size:</strong> <?php echo ini_get('post_max_size'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-top: 25px;">
        <h3 style="color: #2c5530; margin-bottom: 20px;">
            <i class="fas fa-link"></i> Quick Links
        </h3>
        
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px;">
            <a href="manage-users.php" class="btn btn-primary" style="padding: 15px;">
                <i class="fas fa-users"></i><br>
                Manage Users
            </a>
            <a href="manage-houses.php" class="btn btn-primary" style="padding: 15px;">
                <i class="fas fa-home"></i><br>
                Manage Properties
            </a>
            <a href="dashboard.php" class="btn btn-secondary" style="padding: 15px;">
                <i class="fas fa-chart-bar"></i><br>
                View Dashboard
            </a>
            <a href="../index.php" class="btn btn-success" style="padding: 15px;" target="_blank">
                <i class="fas fa-external-link-alt"></i><br>
                View Site
            </a>
        </div>
    </div>

    <!-- System Information -->
    <div style="background: #e8f5e8; border: 1px solid #c3e6c3; padding: 20px; border-radius: 6px; margin-top: 25px;">
        <h4 style="color: #2d5016; margin-bottom: 15px;">
            <i class="fas fa-info-circle"></i> System Information
        </h4>
        <div style="color: #2d5016; font-size: 0.9em;">
            <p><strong>Project:</strong> Habesha House Rental System</p>
            <p><strong>Version:</strong> 1.0 (Student Project)</p>
            <p><strong>Technology:</strong> PHP, MySQL, HTML, CSS, JavaScript</p>
            <p><strong>Server:</strong> Apache (XAMPP)</p>
            <p><strong>Purpose:</strong> Software Engineering 3rd Year Project</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
