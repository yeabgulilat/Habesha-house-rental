<?php
/**
 * Tenant Dashboard
 * Shows available houses and search functionality
 */
$pageTitle = "Tenant Dashboard";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireRole('tenant');

$currentUser = getCurrentUser();
$pdo = getDB();

// Get featured houses (latest 6)
$stmt = $pdo->query("
    SELECT h.*, u.full_name as landlord_name, u.email as landlord_email
    FROM houses h 
    JOIN users u ON h.landlord_id = u.id 
    ORDER BY h.created_at DESC 
    LIMIT 6
");
$featuredHouses = $stmt->fetchAll();

// Get total available houses
$totalHouses = $pdo->query("SELECT COUNT(*) as count FROM houses")->fetch()['count'];
?>

<div class="container">
    <div class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?>!</h1>
        <p>Browse available houses for rent</p>
    </div>

    <!-- Quick Stats -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🏠</div>
            <div class="stat-content">
                <h3><?php echo $totalHouses; ?></h3>
                <p>Available Houses</p>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="dashboard-actions">
        <a href="/habesha/houses.php" class="btn btn-primary">🔍 Browse All Houses</a>
    </div>

    <!-- Featured Houses -->
    <section class="dashboard-section">
        <h2>Recently Added Houses</h2>
        
        <?php if (empty($featuredHouses)): ?>
            <div class="no-results">
                <p>No houses available yet. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="houses-grid">
                <?php foreach ($featuredHouses as $house): ?>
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
                            <p class="house-landlord">👤 <?php echo htmlspecialchars($house['landlord_name']); ?></p>
                            <a href="/habesha/house-details.php?id=<?php echo $house['id']; ?>" class="btn btn-sm">View Details</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="view-all">
                <a href="/habesha/houses.php" class="btn btn-primary">View All Houses</a>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

