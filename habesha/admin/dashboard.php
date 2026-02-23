<?php
/**
 * Admin Dashboard
 * Shows statistics and manages users/houses
 */
$pageTitle = "Admin Dashboard";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireRole('admin');

$pdo = getDB();

// Get statistics
$stats = [];
$stats['total_houses'] = $pdo->query("SELECT COUNT(*) as count FROM houses")->fetch()['count'];
$stats['total_landlords'] = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'landlord'")->fetch()['count'];
$stats['total_tenants'] = $pdo->query("SELECT COUNT(*) as count FROM users WHERE role = 'tenant'")->fetch()['count'];
$stats['total_users'] = $stats['total_landlords'] + $stats['total_tenants'];

// Get all houses
$stmt = $pdo->query("
    SELECT h.*, u.full_name as landlord_name, u.email as landlord_email
    FROM houses h 
    JOIN users u ON h.landlord_id = u.id 
    ORDER BY h.created_at DESC
");
$allHouses = $stmt->fetchAll();

// Handle delete house
if (isset($_GET['delete_house']) && is_numeric($_GET['delete_house'])) {
    $houseId = $_GET['delete_house'];
    $stmt = $pdo->prepare("DELETE FROM houses WHERE id = ?");
    if ($stmt->execute([$houseId])) {
        $successMsg = "House deleted successfully";
        header('Location: /habesha/admin/dashboard.php?success=1');
        exit();
    }
}
?>

<div class="container">
    <div class="dashboard-header">
        <h1>Admin Dashboard</h1>
        <p>Manage the Habesha House Rental System</p>
    </div>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Operation completed successfully!</div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🏠</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_houses']; ?></h3>
                <p>Total Houses</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👥</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_landlords']; ?></h3>
                <p>Total Landlords</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">👤</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_tenants']; ?></h3>
                <p>Total Tenants</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">📊</div>
            <div class="stat-content">
                <h3><?php echo $stats['total_users']; ?></h3>
                <p>Total Users</p>
            </div>
        </div>
    </div>

    <!-- All Houses Management -->
    <section class="dashboard-section">
        <h2>Manage All House Listings</h2>
        
        <?php if (empty($allHouses)): ?>
            <div class="no-results">
                <p>No houses listed yet.</p>
            </div>
        <?php else: ?>
            <div class="admin-houses-table">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Location</th>
                            <th>Price (ETB)</th>
                            <th>Rooms</th>
                            <th>Landlord</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allHouses as $house): ?>
                            <tr>
                                <td>
                                    <?php if ($house['image']): ?>
                                        <img src="/habesha/assets/images/<?php echo htmlspecialchars($house['image']); ?>" 
                                             alt="<?php echo htmlspecialchars($house['title']); ?>" 
                                             class="table-image">
                                    <?php else: ?>
                                        <span class="no-image">No Image</span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($house['title']); ?></td>
                                <td><?php echo htmlspecialchars($house['location']); ?></td>
                                <td>ETB <?php echo number_format($house['price_etb'], 2); ?></td>
                                <td><?php echo $house['rooms']; ?></td>
                                <td>
                                    <?php echo htmlspecialchars($house['landlord_name']); ?><br>
                                    <small><?php echo htmlspecialchars($house['landlord_email']); ?></small>
                                </td>
                                <td>
                                    <a href="/habesha/house-details.php?id=<?php echo $house['id']; ?>" 
                                       class="btn btn-sm">View</a>
                                    <a href="/habesha/admin/dashboard.php?delete_house=<?php echo $house['id']; ?>" 
                                       class="btn btn-sm btn-danger" 
                                       onclick="return confirm('Are you sure you want to delete this house?')">Delete</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

