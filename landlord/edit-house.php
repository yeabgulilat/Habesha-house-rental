<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$house_id = $_GET['id'] ?? 0;
$user_id = $_SESSION['user_id'];

// Verify the house belongs to this landlord
$stmt = $pdo->prepare("SELECT * FROM houses WHERE id = ? AND landlord_id = ?");
$stmt->execute([$house_id, $user_id]);
$house = $stmt->fetch();

if (!$house) {
    header('Location: manage-houses.php?error=House not found');
    exit();
}

$message = '';
$error = '';

// Handle form submission
if ($_POST) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $location = trim($_POST['location']);
    $property_type = $_POST['property_type'];
    $bedrooms = intval($_POST['bedrooms']);
    $bathrooms = intval($_POST['bathrooms']);
    $area = floatval($_POST['area']);
    $status = $_POST['status'];
    
    if (empty($title) || empty($description) || $price <= 0 || empty($location)) {
        $error = 'Please fill in all required fields.';
    } else {
        try {
            // Handle image upload if new image is provided
            $image_path = $house['image_path']; // Keep existing image by default
            
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $upload_dir = '../uploads/';
                $file_extension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                
                if (in_array($file_extension, $allowed_extensions)) {
                    $new_filename = 'house_' . $house_id . '_' . time() . '.' . $file_extension;
                    $upload_path = $upload_dir . $new_filename;
                    
                    if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                        // Delete old image if it exists and is not the default
                        if ($house['image_path'] && $house['image_path'] !== 'assets/images/default-house.jpg' && file_exists('../' . $house['image_path'])) {
                            unlink('../' . $house['image_path']);
                        }
                        $image_path = 'uploads/' . $new_filename;
                    }
                }
            }
            
            // Update house in database
            $stmt = $pdo->prepare("UPDATE houses SET title = ?, description = ?, price = ?, location = ?, 
                                  property_type = ?, bedrooms = ?, bathrooms = ?, area_sqft = ?, status = ?, image_path = ? 
                                  WHERE id = ? AND landlord_id = ?");
            
            $stmt->execute([$title, $description, $price, $location, $property_type, 
                           $bedrooms, $bathrooms, $area, $status, $image_path, $house_id, $user_id]);
            
            $message = 'Property updated successfully!';
            
            // Refresh house data
            $stmt = $pdo->prepare("SELECT * FROM houses WHERE id = ? AND landlord_id = ?");
            $stmt->execute([$house_id, $user_id]);
            $house = $stmt->fetch();
            
        } catch (Exception $e) {
            $error = 'Error updating property: ' . $e->getMessage();
        }
    }
}

$page_title = 'Edit Property';
include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-edit"></i> Edit Property</h1>
        <a href="manage-houses.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Properties
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" enctype="multipart/form-data" class="property-form">
            <div class="form-row">
                <div class="form-group">
                    <label for="title">Property Title *</label>
                    <input type="text" id="title" name="title" class="form-control" 
                           value="<?php echo htmlspecialchars($house['title']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label for="property_type">Property Type *</label>
                    <select id="property_type" name="property_type" class="form-control" required>
                        <option value="apartment" <?php echo $house['property_type'] === 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                        <option value="house" <?php echo $house['property_type'] === 'house' ? 'selected' : ''; ?>>House</option>
                        <option value="villa" <?php echo $house['property_type'] === 'villa' ? 'selected' : ''; ?>>Villa</option>
                        <option value="studio" <?php echo $house['property_type'] === 'studio' ? 'selected' : ''; ?>>Studio</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="description">Description *</label>
                <textarea id="description" name="description" class="form-control" rows="4" required><?php echo htmlspecialchars($house['description']); ?></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="price">Monthly Rent (ETB) *</label>
                    <input type="number" id="price" name="price" class="form-control" 
                           value="<?php echo $house['price']; ?>" min="1" step="0.01" required>
                </div>
                
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" class="form-control" 
                           value="<?php echo htmlspecialchars($house['location']); ?>" required>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="bedrooms">Bedrooms</label>
                    <input type="number" id="bedrooms" name="bedrooms" class="form-control" 
                           value="<?php echo $house['bedrooms']; ?>" min="0">
                </div>
                
                <div class="form-group">
                    <label for="bathrooms">Bathrooms</label>
                    <input type="number" id="bathrooms" name="bathrooms" class="form-control" 
                           value="<?php echo $house['bathrooms']; ?>" min="0">
                </div>
                
                <div class="form-group">
                    <label for="area">Area (sq m)</label>
                    <input type="number" id="area" name="area" class="form-control" 
                           value="<?php echo $house['area_sqft']; ?>" min="0" step="0.01">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" class="form-control">
                        <option value="available" <?php echo $house['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                        <option value="rented" <?php echo $house['status'] === 'rented' ? 'selected' : ''; ?>>Rented</option>
                        <option value="maintenance" <?php echo $house['status'] === 'maintenance' ? 'selected' : ''; ?>>Under Maintenance</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="image">Property Image</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <small class="form-text">Leave empty to keep current image</small>
                </div>
            </div>

            <?php if ($house['image_path']): ?>
                <div class="current-image">
                    <label>Current Image:</label>
                    <img src="../<?php echo $house['image_path']; ?>" alt="Current property image" 
                         style="max-width: 200px; height: auto; border-radius: 5px; margin-top: 10px;">
                </div>
            <?php endif; ?>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Property
                </button>
                <a href="manage-houses.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../includes/footer.php'; ?>