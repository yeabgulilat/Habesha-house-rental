<?php
/**
 * Landlord Dashboard
 * Shows landlord's own statistics and recent houses
 */
$pageTitle = "Landlord Dashboard";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireRole('landlord');

$currentUser = getCurrentUser();
$pdo = getDB();

// Get landlord's statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM houses WHERE landlord_id = ?");
$stmt->execute([$currentUser['id']]);
$totalHouses = $stmt->fetch()['count'];

// Get landlord's recent houses
$stmt = $pdo->prepare("
    SELECT * FROM houses 
    WHERE landlord_id = ? 
    ORDER BY created_at DESC 
    LIMIT 5
");
$stmt->execute([$currentUser['id']]);
$myHouses = $stmt->fetchAll();
?>

<div class="container">
    <div class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?>!</h1>
        <p>Manage your house listings</p>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🏠</div>
            <div class="stat-content">
                <h3><?php echo $totalHouses; ?></h3>
                <p>My Listed Houses</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-actions">
        <a href="/habesha/landlord/add-house.php" class="btn btn-primary">➕ Add New House</a>
        <a href="/habesha/landlord/my-houses.php" class="btn btn-secondary">View All My Houses</a>
    </div>

    <!-- Recent Houses -->
    <section class="dashboard-section">
        <h2>My Recent Listings</h2>
        
        <?php if (empty($myHouses)): ?>
            <div class="no-results">
                <p>You haven't listed any houses yet. <a href="/habesha/landlord/add-house.php">Add your first house</a>!</p>
            </div>
        <?php else: ?>
            <div class="houses-grid">
                <?php foreach ($myHouses as $house): ?>
                    <div class="house-card">
                        <?php if ($house['image']): ?>
                            <div class="house-image">
                                <img src="/habesha/assets/images/<?php echo htmlspecialchars($house['image']); ?>" 
                                     alt="<?php echo htmlspecialchars($house['title']); ?>">
                            </div>
                        <?php else: ?>
                            <div class="house-image placeholder">
                                <span>No Image</span>
                            </div>
                        <?php endif; ?>
                        <div class="house-info">
                            <h3><?php echo htmlspecialchars($house['title']); ?></h3>
                            <p class="house-location">📍 <?php echo htmlspecialchars($house['location']); ?></p>
                            <p class="house-price">ETB <?php echo number_format($house['price_etb'], 2); ?> / month</p>
                            <p class="house-rooms">🛏️ <?php echo $house['rooms']; ?> Room(s)</p>
                            <div class="house-actions">
                                <a href="/habesha/house-details.php?id=<?php echo $house['id']; ?>" class="btn btn-sm">View</a>
                                <a href="/habesha/landlord/my-houses.php?edit=<?php echo $house['id']; ?>" class="btn btn-sm btn-secondary">Edit</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="view-all">
                <a href="/habesha/landlord/my-houses.php" class="btn btn-primary">View All My Houses</a>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

