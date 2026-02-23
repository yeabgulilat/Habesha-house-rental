<?php
/**
 * My Houses Page
 * Landlord can view, edit, and delete their own houses
 */
$pageTitle = "My Houses";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireRole('landlord');

$currentUser = getCurrentUser();
$pdo = getDB();

$error = '';
$success = '';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $houseId = $_GET['delete'];
    
    // Verify ownership
    $stmt = $pdo->prepare("SELECT * FROM houses WHERE id = ? AND landlord_id = ?");
    $stmt->execute([$houseId, $currentUser['id']]);
    $house = $stmt->fetch();
    
    if ($house) {
        // Delete image if exists
        if ($house['image'] && file_exists(__DIR__ . '/../assets/images/' . $house['image'])) {
            unlink(__DIR__ . '/../assets/images/' . $house['image']);
        }
        
        $stmt = $pdo->prepare("DELETE FROM houses WHERE id = ? AND landlord_id = ?");
        if ($stmt->execute([$houseId, $currentUser['id']])) {
            $success = 'House deleted successfully';
        } else {
            $error = 'Failed to delete house';
        }
    } else {
        $error = 'House not found or you do not have permission';
    }
}

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_house'])) {
    $houseId = $_POST['house_id'];
    
    // Verify ownership
    $stmt = $pdo->prepare("SELECT * FROM houses WHERE id = ? AND landlord_id = ?");
    $stmt->execute([$houseId, $currentUser['id']]);
    $house = $stmt->fetch();
    
    if ($house) {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $price_etb = $_POST['price_etb'] ?? '';
        $rooms = $_POST['rooms'] ?? '';
        
        if (empty($title) || empty($description) || empty($location) || empty($price_etb) || empty($rooms)) {
            $error = 'Please fill in all required fields';
        } else {
            // Handle image upload
            $imageName = $house['image']; // Keep existing image
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../assets/images/';
                $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                    // Delete old image
                    if ($imageName && file_exists($uploadDir . $imageName)) {
                        unlink($uploadDir . $imageName);
                    }
                    
                    $imageName = uniqid('house_') . '.' . $fileExtension;
                    $uploadPath = $uploadDir . $imageName;
                    move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath);
                }
            }
            
            $stmt = $pdo->prepare("
                UPDATE houses 
                SET title = ?, description = ?, location = ?, price_etb = ?, rooms = ?, image = ?
                WHERE id = ? AND landlord_id = ?
            ");
            if ($stmt->execute([$title, $description, $location, $price_etb, $rooms, $imageName, $houseId, $currentUser['id']])) {
                $success = 'House updated successfully';
            } else {
                $error = 'Failed to update house';
            }
        }
    }
}

// Get all landlord's houses
$stmt = $pdo->prepare("SELECT * FROM houses WHERE landlord_id = ? ORDER BY created_at DESC");
$stmt->execute([$currentUser['id']]);
$myHouses = $stmt->fetchAll();

// Get house to edit
$editHouse = null;
if (isset($_GET['edit']) && is_numeric($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM houses WHERE id = ? AND landlord_id = ?");
    $stmt->execute([$_GET['edit'], $currentUser['id']]);
    $editHouse = $stmt->fetch();
}
?>

<div class="container">
    <div class="page-header">
        <h1>My Houses</h1>
        <a href="/habesha/landlord/dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
        <a href="/habesha/landlord/add-house.php" class="btn btn-primary">➕ Add New House</a>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <?php if ($editHouse): ?>
        <!-- Edit Form -->
        <div class="form-container">
            <h2>Edit House</h2>
            <form method="POST" enctype="multipart/form-data" class="house-form">
                <input type="hidden" name="house_id" value="<?php echo $editHouse['id']; ?>">
                <input type="hidden" name="update_house" value="1">
                
                <div class="form-group">
                    <label for="title">House Title *</label>
                    <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($editHouse['title']); ?>">
                </div>
                
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" required value="<?php echo htmlspecialchars($editHouse['location']); ?>">
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="price_etb">Monthly Rent (ETB) *</label>
                        <input type="number" id="price_etb" name="price_etb" required min="1" step="0.01" value="<?php echo $editHouse['price_etb']; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="rooms">Number of Rooms *</label>
                        <input type="number" id="rooms" name="rooms" required min="1" value="<?php echo $editHouse['rooms']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description *</label>
                    <textarea id="description" name="description" rows="6" required><?php echo htmlspecialchars($editHouse['description']); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">House Image</label>
                    <?php if ($editHouse['image']): ?>
                        <p>Current image: <img src="/habesha/assets/images/<?php echo htmlspecialchars($editHouse['image']); ?>" alt="Current" class="current-image"></p>
                    <?php endif; ?>
                    <input type="file" id="image" name="image" accept="image/*">
                    <small>Leave empty to keep current image</small>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update House</button>
                    <a href="/habesha/landlord/my-houses.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    <?php endif; ?>

    <!-- My Houses List -->
    <section class="dashboard-section">
        <h2>All My Houses (<?php echo count($myHouses); ?>)</h2>
        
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
                                <a href="/habesha/landlord/my-houses.php?delete=<?php echo $house['id']; ?>" 
                                   class="btn btn-sm btn-danger" 
                                   onclick="return confirm('Are you sure you want to delete this house?')">Delete</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

