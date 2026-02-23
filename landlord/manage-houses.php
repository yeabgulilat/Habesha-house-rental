<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Manage Properties';
$landlord_id = $_SESSION['user_id'];

// Handle delete action
if (isset($_GET['delete']) && $_GET['delete']) {
    $house_id = $_GET['delete'];
    
    // Verify house belongs to this landlord
    $check_sql = "SELECT id FROM houses WHERE id = ? AND landlord_id = ?";
    $stmt = $pdo->prepare($check_sql);
    $stmt->execute([$house_id, $landlord_id]);
    
    if ($stmt->fetch()) {
        $delete_sql = "DELETE FROM houses WHERE id = ?";
        $stmt = $pdo->prepare($delete_sql);
        $stmt->execute([$house_id]);
        $success = "Property deleted successfully.";
    }
}

// Get all houses for this landlord
try {
    $houses_sql = "SELECT * FROM houses WHERE landlord_id = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($houses_sql);
    $stmt->execute([$landlord_id]);
    $houses = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Error loading properties: " . $e->getMessage();
    $houses = [];
}

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-home"></i> Manage My Properties</h1>
        <a href="add-house.php" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Property
        </a>
    </div>

    <?php if (isset($success)): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $success; ?>
        </div>
    <?php endif; ?>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if (count($houses) > 0): ?>
        <div class="properties-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo count($houses); ?></div>
                <div style="color: #666;">Total Properties</div>
            </div>
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <div style="font-size: 2rem; font-weight: bold; color: #28a745;"><?php echo count(array_filter($houses, function($h) { return $h['status'] === 'available'; })); ?></div>
                <div style="color: #666;">Available</div>
            </div>
            <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
                <div style="font-size: 2rem; font-weight: bold; color: #dc3545;"><?php echo count(array_filter($houses, function($h) { return $h['status'] === 'rented'; })); ?></div>
                <div style="color: #666;">Rented</div>
            </div>
        </div>

        <div class="houses-grid">
            <?php foreach ($houses as $house): ?>
                <div class="house-card">
                    <img src="<?php echo !empty($house['image_path']) ? '../' . $house['image_path'] : '../assets/images/default-house.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($house['title']); ?>" class="house-image">
                    
                    <div class="house-content">
                        <h3 class="house-title"><?php echo htmlspecialchars($house['title']); ?></h3>
                        
                        <div class="house-location">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo htmlspecialchars($house['location']); ?>
                        </div>
                        
                        <div class="house-price">
                            <?php echo formatPrice($house['price']); ?><span class="currency">/month</span>
                        </div>
                        
                        <div class="house-features">
                            <span><i class="fas fa-bed"></i> <?php echo $house['bedrooms']; ?> Beds</span>
                            <span><i class="fas fa-bath"></i> <?php echo $house['bathrooms']; ?> Baths</span>
                            <?php if ($house['area_sqft']): ?>
                                <span><i class="fas fa-ruler-combined"></i> <?php echo $house['area_sqft']; ?> sqft</span>
                            <?php endif; ?>
                        </div>
                        
                        <div style="margin: 15px 0;">
                            <span class="status-<?php echo $house['status']; ?>">
                                <?php echo ucfirst($house['status']); ?>
                            </span>
                        </div>
                        
                        <div style="display: flex; gap: 8px; margin-top: 15px;">
                            <a href="edit-house.php?id=<?php echo $house['id']; ?>" class="btn btn-secondary" style="flex: 1; font-size: 13px;">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <?php if ($house['status'] === 'available'): ?>
                                <a href="rent-property.php?property=<?php echo $house['id']; ?>" class="btn btn-success" style="flex: 1; font-size: 13px;">
                                    <i class="fas fa-handshake"></i> Rent
                                </a>
                            <?php else: ?>
                                <a href="../house-details.php?id=<?php echo $house['id']; ?>" class="btn btn-info" style="flex: 1; font-size: 13px;">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            <?php endif; ?>
                            <a href="?delete=<?php echo $house['id']; ?>" class="btn btn-danger" style="flex: 1; font-size: 13px;"
                               onclick="return confirm('Are you sure you want to delete this property?')">
                                <i class="fas fa-trash"></i> Delete
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state" style="text-align: center; padding: 60px; background: white; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <div style="font-size: 4rem; color: #ddd; margin-bottom: 20px;">
                <i class="fas fa-home"></i>
            </div>
            <h3 style="color: var(--primary-color); margin-bottom: 15px;">No Properties Listed</h3>
            <p style="color: #666; margin-bottom: 25px; font-size: 1.1rem;">You haven't added any properties yet. Start by adding your first property to attract tenants.</p>
            <a href="add-house.php" class="btn btn-primary" style="padding: 15px 30px; font-size: 1.1rem;">
                <i class="fas fa-plus"></i> Add Your First Property
            </a>
        </div>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 30px;">
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>