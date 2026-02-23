<?php
/**
 * House Details Page
 * Shows detailed information about a specific house
 */
$pageTitle = "House Details";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$pdo = getDB();

// Get house ID
$houseId = $_GET['id'] ?? 0;

if (!is_numeric($houseId)) {
    header('Location: /habesha/houses.php');
    exit();
}

// Get house details
$stmt = $pdo->prepare("
    SELECT h.*, u.full_name as landlord_name, u.email as landlord_email
    FROM houses h 
    JOIN users u ON h.landlord_id = u.id 
    WHERE h.id = ?
");
$stmt->execute([$houseId]);
$house = $stmt->fetch();

if (!$house) {
    header('Location: /habesha/houses.php');
    exit();
}

$currentUser = getCurrentUser();
$canEdit = $currentUser && (
    hasRole('admin') || 
    (hasRole('landlord') && $currentUser['id'] == $house['landlord_id'])
);
?>

<div class="container">
    <div class="breadcrumb">
        <a href="/habesha/index.php">Home</a> / 
        <a href="/habesha/houses.php">Browse Houses</a> / 
        <span>House Details</span>
    </div>

    <div class="house-details">
        <div class="house-details-main">
            <div class="house-details-image">
                <?php if ($house['image']): ?>
                    <img src="/habesha/assets/images/<?php echo htmlspecialchars($house['image']); ?>" 
                         alt="<?php echo htmlspecialchars($house['title']); ?>">
                <?php else: ?>
                    <div class="image-placeholder-large">
                        <span>No Image Available</span>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="house-details-info">
                <h1><?php echo htmlspecialchars($house['title']); ?></h1>
                
                <div class="house-details-meta">
                    <div class="meta-item">
                        <span class="meta-label">📍 Location:</span>
                        <span class="meta-value"><?php echo htmlspecialchars($house['location']); ?></span>
                    </div>
                    
                    <div class="meta-item">
                        <span class="meta-label">💰 Monthly Rent:</span>
                        <span class="meta-value price-large">ETB <?php echo number_format($house['price_etb'], 2); ?></span>
                    </div>
                    
                    <div class="meta-item">
                        <span class="meta-label">🛏️ Rooms:</span>
                        <span class="meta-value"><?php echo $house['rooms']; ?> Room(s)</span>
                    </div>
                    
                    <div class="meta-item">
                        <span class="meta-label">👤 Landlord:</span>
                        <span class="meta-value"><?php echo htmlspecialchars($house['landlord_name']); ?></span>
                    </div>
                    
                    <div class="meta-item">
                        <span class="meta-label">📅 Listed:</span>
                        <span class="meta-value"><?php echo date('F j, Y', strtotime($house['created_at'])); ?></span>
                    </div>
                </div>
                
                <div class="house-description">
                    <h3>Description</h3>
                    <p><?php echo nl2br(htmlspecialchars($house['description'])); ?></p>
                </div>
            </div>
        </div>
        
        <div class="house-details-sidebar">
            <div class="contact-box">
                <h3>Contact Landlord</h3>
                <p><strong>Name:</strong> <?php echo htmlspecialchars($house['landlord_name']); ?></p>
                <p><strong>Email:</strong> <?php echo htmlspecialchars($house['landlord_email']); ?></p>
                
                <div class="contact-actions">
                    <a href="mailto:<?php echo htmlspecialchars($house['landlord_email']); ?>" 
                       class="btn btn-primary btn-block">📧 Send Email</a>
                    <a href="https://wa.me/+251XXXXXXXXX?text=Hi, I'm interested in your house: <?php echo urlencode($house['title']); ?>" 
                       target="_blank" 
                       class="btn btn-success btn-block">💬 WhatsApp</a>
                </div>
            </div>
            
            <?php if ($canEdit): ?>
                <div class="admin-actions">
                    <h3>Manage Listing</h3>
                    <?php if (hasRole('admin')): ?>
                        <a href="/habesha/admin/dashboard.php?delete_house=<?php echo $house['id']; ?>" 
                           class="btn btn-danger btn-block"
                           onclick="return confirm('Are you sure you want to delete this house?')">Delete House</a>
                    <?php else: ?>
                        <a href="/habesha/landlord/my-houses.php?edit=<?php echo $house['id']; ?>" 
                           class="btn btn-secondary btn-block">Edit House</a>
                        <a href="/habesha/landlord/my-houses.php?delete=<?php echo $house['id']; ?>" 
                           class="btn btn-danger btn-block"
                           onclick="return confirm('Are you sure you want to delete this house?')">Delete House</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="back-link">
                <a href="/habesha/houses.php" class="btn btn-secondary btn-block">← Back to Browse</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

