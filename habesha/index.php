<?php
/**
 * Home Page
 * Landing page with featured houses
 */
$pageTitle = "Home";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

$pdo = getDB();

// Get featured houses (latest 6)
$stmt = $pdo->query("
    SELECT h.*, u.full_name as landlord_name 
    FROM houses h 
    JOIN users u ON h.landlord_id = u.id 
    ORDER BY h.created_at DESC 
    LIMIT 6
");
$houses = $stmt->fetchAll();
?>

<div class="hero-section">
    <div class="container">
        <div class="hero-content">
            <h1>Find Your Perfect Home in Ethiopia</h1>
            <p>Browse through our collection of quality houses for rent across Ethiopia</p>
            <div class="hero-buttons">
                <a href="/habesha/houses.php" class="btn btn-primary">Browse Houses</a>
                <?php if (!isLoggedIn()): ?>
                    <a href="/habesha/register.php" class="btn btn-secondary">Get Started</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <section class="featured-houses">
        <h2>Featured Houses</h2>
        <?php if (empty($houses)): ?>
            <div class="no-results">
                <p>No houses available yet. Check back soon!</p>
            </div>
        <?php else: ?>
            <div class="houses-grid">
                <?php foreach ($houses as $house): ?>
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

<?php require_once __DIR__ . '/includes/footer.php'; ?>

