<?php
require_once 'includes/config.php';

// Check if user is logged in and is a tenant
if (!isLoggedIn() || getUserRole() !== 'tenant') {
    header('Location: login.php');
    exit();
}

$house_id = $_GET['house_id'] ?? 0;

if (!$house_id) {
    header('Location: index.php');
    exit();
}

// Get house and landlord details
$sql = "SELECT h.*, u.id as landlord_id, u.full_name as landlord_name 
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

$page_title = 'Contact Landlord';
$error = '';
$success = '';

if ($_POST) {
    $message = trim($_POST['message']);
    $contact_phone = trim($_POST['contact_phone']);
    
    if (empty($message)) {
        $error = 'Please enter a message.';
    } else {
        // Insert contact message
        $insert_sql = "INSERT INTO contacts (house_id, tenant_id, landlord_id, message, contact_phone) 
                      VALUES (?, ?, ?, ?, ?)";
        
        try {
            $stmt = $pdo->prepare($insert_sql);
            $stmt->execute([
                $house_id,
                $_SESSION['user_id'],
                $house['landlord_id'],
                $message,
                $contact_phone
            ]);
            
            $success = 'Your message has been sent successfully! The landlord will contact you soon.';
        } catch (PDOException $e) {
            $error = 'Failed to send message. Please try again.';
        }
    }
}

include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div style="max-width: 700px; margin: 0 auto;">
        
        <!-- Property Info -->
        <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); margin-bottom: 25px;">
            <h3 style="color: #2c5530; margin-bottom: 15px;">Property Details</h3>
            <div style="display: grid; grid-template-columns: 120px 1fr; gap: 15px; align-items: center;">
                <img src="<?php echo !empty($house['image_path']) ? 'uploads/' . $house['image_path'] : 'assets/images/default-house.jpg'; ?>" 
                     alt="<?php echo htmlspecialchars($house['title']); ?>" 
                     style="width: 100%; height: 80px; object-fit: cover; border-radius: 5px;">
                <div>
                    <h4 style="margin-bottom: 5px;"><?php echo htmlspecialchars($house['title']); ?></h4>
                    <p style="color: #666; margin-bottom: 5px;">
                        <i class="fas fa-map-marker-alt"></i>
                        <?php echo htmlspecialchars($house['location']); ?>
                    </p>
                    <p style="color: #ff6b35; font-weight: bold;">
                        <?php echo formatPrice($house['price']); ?>/month
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Contact Form -->
        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">
            <h2 style="color: #2c5530; margin-bottom: 25px;">
                <i class="fas fa-envelope"></i> Contact <?php echo htmlspecialchars($house['landlord_name']); ?>
            </h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <div style="text-align: center; margin-top: 20px;">
                    <a href="tenant/dashboard.php" class="btn btn-primary">Go to My Dashboard</a>
                    <a href="index.php" class="btn btn-secondary">Browse More Properties</a>
                </div>
            <?php else: ?>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="contact_phone">Your Phone Number (Optional)</label>
                        <input type="tel" id="contact_phone" name="contact_phone" class="form-control"
                               placeholder="+251911123456" value="<?php echo htmlspecialchars($_POST['contact_phone'] ?? ''); ?>">
                        <small style="color: #666;">Provide your phone number so the landlord can reach you easily</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="message">Your Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="6" required
                                  placeholder="Hello, I am interested in this property. When can I schedule a viewing?"><?php echo htmlspecialchars($_POST['message'] ?? ''); ?></textarea>
                        <small style="color: #666;">Be polite and clear about your interest and requirements</small>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane"></i> Send Message
                        </button>
                        <a href="house-details.php?id=<?php echo $house_id; ?>" class="btn btn-secondary" style="margin-left: 10px;">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
        
        <!-- Tips -->
        <div style="background: #e8f5e8; border: 1px solid #c3e6c3; padding: 20px; border-radius: 6px; margin-top: 25px;">
            <h4 style="color: #2d5016; margin-bottom: 10px;">
                <i class="fas fa-lightbulb"></i> Tips for contacting landlords:
            </h4>
            <ul style="color: #2d5016; margin-left: 20px;">
                <li>Be polite and professional in your message</li>
                <li>Mention when you'd like to move in</li>
                <li>Ask about viewing times</li>
                <li>Include your phone number for quick response</li>
                <li>Be clear about your budget and requirements</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
