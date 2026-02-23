<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    require_once '../includes/config.php';
    
    // Check if user is logged in and is an admin
    if (!isLoggedIn() || getUserRole() !== 'admin') {
        header('Location: ../login.php');
        exit();
    }
} catch (Exception $e) {
    die("Error loading page: " . $e->getMessage());
}

$page_title = 'Manage Users';

// Handle user actions
$message = '';
if (isset($_GET['action']) && isset($_GET['id'])) {
    $user_id = $_GET['id'];
    $action = $_GET['action'];
    
    if ($action === 'activate') {
        $sql = "UPDATE users SET status = 'active' WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $message = 'User activated successfully.';
    } elseif ($action === 'block') {
        $sql = "UPDATE users SET status = 'blocked' WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $message = 'User blocked successfully.';
    } elseif ($action === 'delete') {
        $sql = "DELETE FROM users WHERE id = ? AND role != 'admin'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id]);
        $message = 'User deleted successfully.';
    }
}

// Get filter parameters
$role_filter = $_GET['role'] ?? '';
$status_filter = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT * FROM users WHERE 1=1";
$params = [];

if ($role_filter) {
    $sql .= " AND role = ?";
    $params[] = $role_filter;
}

if ($status_filter) {
    $sql .= " AND status = ?";
    $params[] = $status_filter;
}

if ($search) {
    $sql .= " AND (username LIKE ? OR email LIKE ? OR full_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll();

// Get statistics
$stats_sql = "SELECT 
    COUNT(*) as total_users,
    COUNT(CASE WHEN role = 'tenant' THEN 1 END) as total_tenants,
    COUNT(CASE WHEN role = 'landlord' THEN 1 END) as total_landlords,
    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_users,
    COUNT(CASE WHEN status = 'blocked' THEN 1 END) as blocked_users
    FROM users";
$stats = $pdo->query($stats_sql)->fetch();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
        <h2 style="color: #2c5530;">Manage Users</h2>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <!-- Statistics -->
    <div class="dashboard-stats" style="margin-bottom: 25px;">
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_users']; ?></div>
            <div class="stat-label">Total Users</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_tenants']; ?></div>
            <div class="stat-label">Tenants</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['total_landlords']; ?></div>
            <div class="stat-label">Landlords</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['pending_users']; ?></div>
            <div class="stat-label">Pending</div>
        </div>
        <div class="stat-card">
            <div class="stat-number"><?php echo $stats['blocked_users']; ?></div>
            <div class="stat-label">Blocked</div>
        </div>
    </div>

    <!-- Filters -->
    <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.1); margin-bottom: 25px;">
        <form method="GET" action="">
            <div style="display: grid; grid-template-columns: 1fr 1fr 2fr auto; gap: 15px; align-items: end;">
                <div class="form-group">
                    <label for="role">Filter by Role</label>
                    <select name="role" id="role" class="form-control">
                        <option value="">All Roles</option>
                        <option value="tenant" <?php echo $role_filter === 'tenant' ? 'selected' : ''; ?>>Tenant</option>
                        <option value="landlord" <?php echo $role_filter === 'landlord' ? 'selected' : ''; ?>>Landlord</option>
                        <option value="admin" <?php echo $role_filter === 'admin' ? 'selected' : ''; ?>>Admin</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="status">Filter by Status</label>
                    <select name="status" id="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="active" <?php echo $status_filter === 'active' ? 'selected' : ''; ?>>Active</option>
                        <option value="pending" <?php echo $status_filter === 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="blocked" <?php echo $status_filter === 'blocked' ? 'selected' : ''; ?>>Blocked</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="search">Search Users</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Username, email, or name" value="<?php echo htmlspecialchars($search); ?>">
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <a href="manage-users.php" class="btn btn-secondary" style="margin-left: 5px;">Clear</a>
                </div>
            </div>
        </form>
    </div>

    <!-- Users Table -->
    <div class="table-container">
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($users) > 0): ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo htmlspecialchars($user['phone'] ?? 'N/A'); ?></td>
                            <td>
                                <span class="role-<?php echo $user['role']; ?>" style="font-weight: bold;">
                                    <?php echo ucfirst($user['role']); ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($user['status'] === 'active'): ?>
                                    <span style="color: #28a745; font-weight: bold;">Active</span>
                                <?php elseif ($user['status'] === 'pending'): ?>
                                    <span style="color: #ffc107; font-weight: bold;">Pending</span>
                                <?php else: ?>
                                    <span style="color: #dc3545; font-weight: bold;">Blocked</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo date('M j, Y', strtotime($user['created_at'])); ?></td>
                            <td>
                                <?php if ($user['role'] !== 'admin'): ?>
                                    <div style="display: flex; gap: 5px;">
                                        <?php if ($user['status'] !== 'active'): ?>
                                            <a href="?action=activate&id=<?php echo $user['id']; ?>" 
                                               class="btn btn-success" style="font-size: 11px; padding: 4px 8px;"
                                               title="Activate">
                                                <i class="fas fa-check"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <?php if ($user['status'] !== 'blocked'): ?>
                                            <a href="?action=block&id=<?php echo $user['id']; ?>" 
                                               class="btn btn-danger" style="font-size: 11px; padding: 4px 8px;"
                                               onclick="return confirm('Block this user?')" title="Block">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="?action=delete&id=<?php echo $user['id']; ?>" 
                                           class="btn btn-danger" style="font-size: 11px; padding: 4px 8px;"
                                           onclick="return confirm('Delete this user permanently?')" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <span style="color: #999; font-size: 11px;">Protected</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="9" style="text-align: center; padding: 40px; color: #999;">
                            <i class="fas fa-users" style="font-size: 3em; margin-bottom: 10px; display: block;"></i>
                            No users found matching your criteria.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- Legend -->
    <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; margin-top: 20px;">
        <h4 style="margin-bottom: 10px;">Actions Legend:</h4>
        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
            <div><i class="fas fa-check" style="color: #28a745;"></i> Activate User</div>
            <div><i class="fas fa-ban" style="color: #dc3545;"></i> Block User</div>
            <div><i class="fas fa-trash" style="color: #dc3545;"></i> Delete User</div>
        </div>
        <p style="margin-top: 10px; color: #666; font-size: 0.9em;">
            <strong>Note:</strong> Admin accounts cannot be modified or deleted. Deleting a user will also delete all their properties and messages.
        </p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
