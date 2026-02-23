<?php
require_once 'includes/config.php';

$house_id = $_GET['id'] ?? 0;

if (!$house_id) {
    header('Location: index.php');
    exit();
}

// Get house details with landlord info
$sql = "SELECT h.*, u.full_name as landlord_name, u.phone as landlord_phone, u.email as landlord_email 
        FROM houses h 
        JOIN users u ON h.landlord_id = u.id 
        WHERE h.id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$house_id]);
$house = $stmt->fetch();

if (!$house) {
    header('Location: index.php');
    exit();
}

$page_title = $house['title'];

include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px; align-items: start;">
        <!-- House Details -->
        <div>
            <!-- House Image -->
            <div style="margin-bottom: 30px;">
                <img src="<?php echo !empty($house['image_path']) ? 'uploads/' . $house['image_path'] : 'assets/images/default-house.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($house['title']); ?>" 
                     style="width: 100%; height: 400px; object-fit: cover; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            </div>
            
            <!-- House Info -->
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h1 style="color: #2c3e50; margin-bottom: 15px;"><?php echo htmlspecialchars($house['title']); ?></h1>
                
                <div style="display: flex; align-items: center; margin-bottom: 20px; color: #7f8c8d;">
                    <i class="fas fa-map-marker-alt" style="margin-right: 10px;"></i>
                    <span style="font-size: 1.1rem;"><?php echo htmlspecialchars($house['location']); ?></span>
                </div>
                
                <div style="display: flex; align-items: center; margin-bottom: 30px;">
                    <div style="font-size: 2rem; font-weight: bold; color: #e74c3c;">
                        <?php echo formatPrice($house['price']); ?>/month
                    </div>
                    <div style="margin-left: 20px; padding: 5px 15px; background: #27ae60; color: white; border-radius: 20px; font-size: 0.9rem;">
                        <?php echo ucfirst($house['status']); ?>
                    </div>
                </div>
                
                <!-- Property Features -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px; margin-bottom: 30px;">
                    <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                        <i class="fas fa-bed" style="font-size: 2rem; color: #e74c3c; margin-bottom: 10px;"></i>
                        <div style="font-weight: bold;"><?php echo $house['bedrooms']; ?></div>
                        <div style="color: #666;">Bedrooms</div>
                    </div>
                    
                    <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                        <i class="fas fa-bath" style="font-size: 2rem; color: #e74c3c; margin-bottom: 10px;"></i>
                        <div style="font-weight: bold;"><?php echo $house['bathrooms']; ?></div>
                        <div style="color: #666;">Bathrooms</div>
                    </div>
                    
                    <?php if ($house['area_sqft']): ?>
                    <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                        <i class="fas fa-ruler-combined" style="font-size: 2rem; color: #e74c3c; margin-bottom: 10px;"></i>
                        <div style="font-weight: bold;"><?php echo number_format($house['area_sqft']); ?></div>
                        <div style="color: #666;">Sq Ft</div>
                    </div>
                    <?php endif; ?>
                    
                    <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 10px;">
                        <i class="fas fa-home" style="font-size: 2rem; color: #e74c3c; margin-bottom: 10px;"></i>
                        <div style="font-weight: bold;"><?php echo ucfirst($house['property_type']); ?></div>
                        <div style="color: #666;">Type</div>
                    </div>
                </div>
                
                <!-- Description -->
                <div>
                    <h3 style="margin-bottom: 15px; color: #2c3e50;">Description</h3>
                    <p style="line-height: 1.6; color: #666;">
                        <?php echo nl2br(htmlspecialchars($house['description'])); ?>
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div>
            <!-- Landlord Info -->
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
                <h3 style="margin-bottom: 20px; color: #2c3e50;">
                    <i class="fas fa-user"></i>
                    Landlord Information
                </h3>
                
                <div style="margin-bottom: 15px;">
                    <strong>Name:</strong><br>
                    <?php echo htmlspecialchars($house['landlord_name']); ?>
                </div>
                
                <?php if ($house['landlord_phone']): ?>
                <div style="margin-bottom: 15px;">
                    <strong>Phone:</strong><br>
                    <a href="tel:<?php echo $house['landlord_phone']; ?>" style="color: #e74c3c;">
                        <?php echo htmlspecialchars($house['landlord_phone']); ?>
                    </a>
                </div>
                <?php endif; ?>
                
                <div style="margin-bottom: 20px;">
                    <strong>Email:</strong><br>
                    <a href="mailto:<?php echo $house['landlord_email']; ?>" style="color: #e74c3c;">
                        <?php echo htmlspecialchars($house['landlord_email']); ?>
                    </a>
                </div>
                
                <?php if (isLoggedIn() && getUserRole() === 'tenant'): ?>
                    <a href="contact-landlord.php?house_id=<?php echo $house['id']; ?>" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-envelope"></i>
                        Contact Landlord
                    </a>
                <?php elseif (!isLoggedIn()): ?>
                    <div style="text-align: center; padding: 20px; background: #f8f9fa; border-radius: 5px;">
                        <p style="margin-bottom: 15px;">Want to contact this landlord?</p>
                        <a href="login.php" class="btn btn-primary">Login</a>
                        <a href="register.php" class="btn btn-secondary">Register</a>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Property Details -->
            <div style="background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                <h3 style="margin-bottom: 20px; color: #2c3e50;">
                    <i class="fas fa-info-circle"></i>
                    Property Details
                </h3>
                
                <div style="margin-bottom: 15px;">
                    <strong>Property Type:</strong><br>
                    <?php echo ucfirst($house['property_type']); ?>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <strong>Status:</strong><br>
                    <span class="status-<?php echo $house['status']; ?>">
                        <?php echo ucfirst($house['status']); ?>
                    </span>
                </div>
                
                <div style="margin-bottom: 15px;">
                    <strong>Listed:</strong><br>
                    <?php echo date('M j, Y', strtotime($house['created_at'])); ?>
                </div>
                
                <?php if ($house['updated_at'] !== $house['created_at']): ?>
                <div style="margin-bottom: 15px;">
                    <strong>Updated:</strong><br>
                    <?php echo date('M j, Y', strtotime($house['updated_at'])); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Back to Search -->
    <div style="margin-top: 40px; text-align: center;">
        <a href="index.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Back to Search
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>