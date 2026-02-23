<?php
/**
 * Add House Page
 * Allows landlords to add new house listings
 */
$pageTitle = "Add New House";
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';

requireRole('landlord');

$currentUser = getCurrentUser();
$pdo = getDB();

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $price_etb = $_POST['price_etb'] ?? '';
    $rooms = $_POST['rooms'] ?? '';
    
    // Validation
    if (empty($title) || empty($description) || empty($location) || empty($price_etb) || empty($rooms)) {
        $error = 'Please fill in all required fields';
    } elseif (!is_numeric($price_etb) || $price_etb <= 0) {
        $error = 'Price must be a valid positive number';
    } elseif (!is_numeric($rooms) || $rooms <= 0) {
        $error = 'Number of rooms must be a valid positive number';
    } else {
        // Handle image upload
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../assets/images/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            $fileExtension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            
            if (in_array(strtolower($fileExtension), $allowedExtensions)) {
                $imageName = uniqid('house_') . '.' . $fileExtension;
                $uploadPath = $uploadDir . $imageName;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                    // Success
                } else {
                    $error = 'Failed to upload image';
                }
            } else {
                $error = 'Invalid image format. Allowed: JPG, PNG, GIF';
            }
        }
        
        if (!$error) {
            // Insert house
            try {
                $stmt = $pdo->prepare("
                    INSERT INTO houses (landlord_id, title, description, location, price_etb, rooms, image) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $currentUser['id'],
                    $title,
                    $description,
                    $location,
                    $price_etb,
                    $rooms,
                    $imageName
                ]);
                
                $success = 'House added successfully!';
                // Clear form
                $_POST = [];
            } catch (PDOException $e) {
                $error = 'Failed to add house: ' . $e->getMessage();
            }
        }
    }
}
?>

<div class="container">
    <div class="page-header">
        <h1>Add New House</h1>
        <a href="/habesha/landlord/dashboard.php" class="btn btn-secondary">← Back to Dashboard</a>
    </div>

    <div class="form-container">
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="house-form">
            <div class="form-group">
                <label for="title">House Title *</label>
                <input type="text" id="title" name="title" required 
                       value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>"
                       placeholder="e.g., Beautiful 3 Bedroom House in Addis Ababa">
            </div>
            
            <div class="form-group">
                <label for="location">Location *</label>
                <input type="text" id="location" name="location" required 
                       value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>"
                       placeholder="e.g., Addis Ababa, Bole">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price_etb">Monthly Rent (ETB) *</label>
                    <input type="number" id="price_etb" name="price_etb" required min="1" step="0.01"
                           value="<?php echo htmlspecialchars($_POST['price_etb'] ?? ''); ?>"
                           placeholder="12000">
                </div>
                
                <div class="form-group">
                    <label for="rooms">Number of Rooms *</label>
                    <input type="number" id="rooms" name="rooms" required min="1"
                           value="<?php echo htmlspecialchars($_POST['rooms'] ?? ''); ?>"
                           placeholder="3">
                </div>
            </div>
            
            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" rows="6" required
                          placeholder="Describe the house, amenities, nearby facilities..."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
            </div>
            
            <div class="form-group">
                <label for="image">House Image</label>
                <input type="file" id="image" name="image" accept="image/*">
                <small>Supported formats: JPG, PNG, GIF (optional)</small>
                <div id="image-preview" class="image-preview"></div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Add House</button>
                <a href="/habesha/landlord/dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>

