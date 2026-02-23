<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Add New Property';
$error = '';
$success = '';

if ($_POST) {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $location = trim($_POST['location']);
    $price = $_POST['price'];
    $bedrooms = $_POST['bedrooms'];
    $bathrooms = $_POST['bathrooms'];
    $area_sqft = $_POST['area_sqft'];
    $property_type = $_POST['property_type'];
    
    // Basic validation
    if (empty($title) || empty($location) || empty($price)) {
        $error = 'Please fill in all required fields.';
    } elseif (!is_numeric($price) || $price <= 0) {
        $error = 'Please enter a valid price.';
    } else {
        // Handle image upload
        $image_path = '';
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            $file_type = $_FILES['image']['type'];
            
            if (in_array($file_type, $allowed_types)) {
                $file_extension = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $new_filename = 'house_' . time() . '.' . $file_extension;
                $upload_path = '../uploads/' . $new_filename;
                
                if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
                    $image_path = $new_filename;
                }
            }
        }
        
        // Insert house into database
        $sql = "INSERT INTO houses (landlord_id, title, description, location, price, bedrooms, bathrooms, area_sqft, property_type, image_path) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_SESSION['user_id'], 
                $title, 
                $description, 
                $location, 
                $price, 
                $bedrooms, 
                $bathrooms, 
                $area_sqft, 
                $property_type, 
                $image_path
            ]);
            
            $success = 'Property added successfully! <a href="dashboard.php">Go to dashboard</a>';
        } catch (PDOException $e) {
            $error = 'Failed to add property. Please try again.';
        }
    }
}

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div style="max-width: 700px; margin: 0 auto;">
        
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">
            <h2 style="color: #2c5530; margin-bottom: 25px;">
                <i class="fas fa-plus"></i> Add New Property
            </h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="title">Property Title *</label>
                    <input type="text" id="title" name="title" class="form-control" required
                           placeholder="e.g., 2 Bedroom Apartment in Bole"
                           value="<?php echo htmlspecialchars($_POST['title'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="location">Location *</label>
                    <input type="text" id="location" name="location" class="form-control" required
                           placeholder="e.g., Bole, Addis Ababa"
                           value="<?php echo htmlspecialchars($_POST['location'] ?? ''); ?>">
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="price">Monthly Rent (ETB) *</label>
                        <input type="number" id="price" name="price" class="form-control" required
                               placeholder="15000" value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="property_type">Property Type</label>
                        <select id="property_type" name="property_type" class="form-control">
                            <option value="apartment" <?php echo ($_POST['property_type'] ?? '') === 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                            <option value="house" <?php echo ($_POST['property_type'] ?? '') === 'house' ? 'selected' : ''; ?>>House</option>
                            <option value="villa" <?php echo ($_POST['property_type'] ?? '') === 'villa' ? 'selected' : ''; ?>>Villa</option>
                            <option value="studio" <?php echo ($_POST['property_type'] ?? '') === 'studio' ? 'selected' : ''; ?>>Studio</option>
                        </select>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="bedrooms">Bedrooms</label>
                        <select id="bedrooms" name="bedrooms" class="form-control">
                            <option value="1" <?php echo ($_POST['bedrooms'] ?? '1') === '1' ? 'selected' : ''; ?>>1</option>
                            <option value="2" <?php echo ($_POST['bedrooms'] ?? '') === '2' ? 'selected' : ''; ?>>2</option>
                            <option value="3" <?php echo ($_POST['bedrooms'] ?? '') === '3' ? 'selected' : ''; ?>>3</option>
                            <option value="4" <?php echo ($_POST['bedrooms'] ?? '') === '4' ? 'selected' : ''; ?>>4</option>
                            <option value="5" <?php echo ($_POST['bedrooms'] ?? '') === '5' ? 'selected' : ''; ?>>5+</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="bathrooms">Bathrooms</label>
                        <select id="bathrooms" name="bathrooms" class="form-control">
                            <option value="1" <?php echo ($_POST['bathrooms'] ?? '1') === '1' ? 'selected' : ''; ?>>1</option>
                            <option value="2" <?php echo ($_POST['bathrooms'] ?? '') === '2' ? 'selected' : ''; ?>>2</option>
                            <option value="3" <?php echo ($_POST['bathrooms'] ?? '') === '3' ? 'selected' : ''; ?>>3</option>
                            <option value="4" <?php echo ($_POST['bathrooms'] ?? '') === '4' ? 'selected' : ''; ?>>4+</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="area_sqft">Area (sq ft)</label>
                        <input type="number" id="area_sqft" name="area_sqft" class="form-control"
                               placeholder="1000" value="<?php echo htmlspecialchars($_POST['area_sqft'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="5"
                              placeholder="Describe your property - location details, amenities, nearby facilities, etc."><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                </div>
                
                <div class="form-group">
                    <label for="image">Property Image</label>
                    <input type="file" id="image" name="image" class="form-control" accept="image/*">
                    <small style="color: #666;">Upload a photo of your property (JPG, PNG, GIF - Max 5MB)</small>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Add Property
                    </button>
                    <a href="dashboard.php" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
                </div>
            </form>
        </div>
        
        <!-- Tips for landlords -->
        <div style="background: #e8f5e8; border: 1px solid #c3e6c3; padding: 20px; border-radius: 6px; margin-top: 25px;">
            <h4 style="color: #2d5016; margin-bottom: 10px;">
                <i class="fas fa-lightbulb"></i> Tips for better listings:
            </h4>
            <ul style="color: #2d5016; margin-left: 20px;">
                <li>Use clear, descriptive titles</li>
                <li>Include specific location details</li>
                <li>Mention nearby amenities (schools, hospitals, markets)</li>
                <li>Be honest about property condition</li>
                <li>Upload good quality photos</li>
                <li>Set competitive prices for your area</li>
            </ul>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>