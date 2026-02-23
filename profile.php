<?php
require_once 'includes/config.php';

// Check if user is logged in
if (!isLoggedIn()) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Get current user data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Handle form submission
if ($_POST) {
    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($full_name) || empty($email)) {
        $error = 'Full name and email are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        try {
            // Check if email is already taken by another user
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
            $stmt->execute([$email, $user_id]);
            if ($stmt->fetch()) {
                $error = 'This email is already registered to another account.';
            } else {
                // Handle profile photo upload
                $profile_photo = isset($user['profile_photo']) ? $user['profile_photo'] : null; // Keep existing photo by default
                
                if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
                    $upload_dir = 'uploads/profiles/';
                    
                    // Create directory if it doesn't exist
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = strtolower(pathinfo($_FILES['profile_photo']['name'], PATHINFO_EXTENSION));
                    $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
                    
                    if (in_array($file_extension, $allowed_extensions)) {
                        $new_filename = 'profile_' . $user_id . '_' . time() . '.' . $file_extension;
                        $upload_path = $upload_dir . $new_filename;
                        
                        if (move_uploaded_file($_FILES['profile_photo']['tmp_name'], $upload_path)) {
                            // Delete old profile photo if it exists
                            if ($user['profile_photo'] && file_exists($user['profile_photo'])) {
                                unlink($user['profile_photo']);
                            }
                            $profile_photo = $upload_path;
                        }
                    } else {
                        $error = 'Please upload a valid image file (JPG, PNG, GIF).';
                    }
                }
                
                if (!$error) {
                    // Check if profile_photo column exists
                    try {
                        $pdo->query("SELECT profile_photo FROM users LIMIT 1");
                        $has_profile_column = true;
                    } catch (Exception $e) {
                        $has_profile_column = false;
                    }
                    
                    if ($has_profile_column) {
                        // Update with profile photo
                        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ?, profile_photo = ? WHERE id = ?");
                        $stmt->execute([$full_name, $email, $phone, $profile_photo, $user_id]);
                    } else {
                        // Update without profile photo
                        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, email = ?, phone = ? WHERE id = ?");
                        $stmt->execute([$full_name, $email, $phone, $user_id]);
                    }
                    
                    // Handle password change if requested
                    if (!empty($current_password) || !empty($new_password)) {
                        if (empty($current_password)) {
                            $error = 'Please enter your current password to change it.';
                        } elseif (!password_verify($current_password, $user['password'])) {
                            $error = 'Current password is incorrect.';
                        } elseif (strlen($new_password) < 6) {
                            $error = 'New password must be at least 6 characters long.';
                        } elseif ($new_password !== $confirm_password) {
                            $error = 'New passwords do not match.';
                        } else {
                            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                            $stmt->execute([$hashed_password, $user_id]);
                            $message = 'Profile and password updated successfully!';
                        }
                    } else {
                        $message = 'Profile updated successfully!';
                    }
                    
                    // Refresh user data
                    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                    $stmt->execute([$user_id]);
                    $user = $stmt->fetch();
                    $_SESSION['user_name'] = $user['full_name'];
                }
            }
        } catch (Exception $e) {
            $error = 'Error updating profile: ' . $e->getMessage();
        }
    }
}

$page_title = 'My Profile';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-user"></i> My Profile</h1>
        <?php if (getUserRole() === 'landlord'): ?>
            <a href="landlord/dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        <?php elseif (getUserRole() === 'tenant'): ?>
            <a href="tenant/dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        <?php elseif (getUserRole() === 'admin'): ?>
            <a href="admin/dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        <?php else: ?>
            <a href="index.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
        <?php endif; ?>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>

    <div class="profile-container">
        <div class="profile-sidebar">
            <div class="profile-avatar">
                <div class="avatar-container">
                    <?php 
                    // Check if profile_photo column exists and has data
                    $has_profile_photo = false;
                    try {
                        if (isset($user['profile_photo']) && !empty($user['profile_photo']) && file_exists($user['profile_photo'])) {
                            $has_profile_photo = true;
                        }
                    } catch (Exception $e) {
                        $has_profile_photo = false;
                    }
                    ?>
                    
                    <?php if ($has_profile_photo): ?>
                        <img src="<?php echo $user['profile_photo']; ?>" alt="Profile Photo" class="profile-photo">
                    <?php else: ?>
                        <div class="avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    <?php endif; ?>
                </div>
                <h3><?php echo htmlspecialchars($user['full_name']); ?></h3>
                <p class="user-role"><?php echo ucfirst($user['role']); ?></p>
                <p class="member-since">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
            </div>
            
            <div class="profile-stats">
                <?php if ($user['role'] === 'landlord'): ?>
                    <?php
                    $stmt = $pdo->prepare("SELECT COUNT(*) as total, COUNT(CASE WHEN status = 'available' THEN 1 END) as available FROM houses WHERE landlord_id = ?");
                    $stmt->execute([$user_id]);
                    $stats = $stmt->fetch();
                    ?>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $stats['total']; ?></div>
                        <div class="stat-label">Total Properties</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $stats['available']; ?></div>
                        <div class="stat-label">Available</div>
                    </div>
                <?php endif; ?>
                
                <div class="stat-item">
                    <div class="stat-number"><?php echo $user['status'] === 'approved' ? 'Verified' : 'Pending'; ?></div>
                    <div class="stat-label">Account Status</div>
                </div>
            </div>
        </div>

        <div class="profile-main">
            <form method="POST" enctype="multipart/form-data" class="profile-form">
                <?php
                // Check if profile_photo column exists
                try {
                    $pdo->query("SELECT profile_photo FROM users LIMIT 1");
                    $has_profile_column = true;
                } catch (Exception $e) {
                    $has_profile_column = false;
                }
                ?>
                
                <?php if ($has_profile_column): ?>
                <div class="form-section">
                    <h3><i class="fas fa-camera"></i> Profile Photo</h3>
                    
                    <div class="photo-upload-section">
                        <div class="current-photo">
                            <?php 
                            $has_current_photo = false;
                            try {
                                if (isset($user['profile_photo']) && !empty($user['profile_photo']) && file_exists($user['profile_photo'])) {
                                    $has_current_photo = true;
                                }
                            } catch (Exception $e) {
                                $has_current_photo = false;
                            }
                            ?>
                            
                            <?php if ($has_current_photo): ?>
                                <img src="<?php echo $user['profile_photo']; ?>" alt="Current Profile Photo" class="current-profile-photo">
                                <p>Current Profile Photo</p>
                            <?php else: ?>
                                <div class="no-photo-placeholder">
                                    <i class="fas fa-user"></i>
                                    <p>No profile photo</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="photo-upload">
                            <label for="profile_photo">Upload New Photo</label>
                            <input type="file" id="profile_photo" name="profile_photo" class="form-control" 
                                   accept="image/*" onchange="previewImage(this)">
                            <small class="form-text">Supported formats: JPG, PNG, GIF. Max size: 5MB</small>
                            
                            <div id="photo-preview" class="photo-preview" style="display: none;">
                                <img id="preview-img" src="" alt="Photo Preview">
                                <p>New photo preview</p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php else: ?>
                <div class="form-section">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        <strong>Profile Photos Coming Soon!</strong><br>
                        To enable profile photo uploads, run the database setup: 
                        <a href="add-profile-photo-column.php" target="_blank">Click here to add profile photo support</a>
                    </div>
                </div>
                <?php endif; ?>
                
                <div class="form-section">
                    <h3><i class="fas fa-info-circle"></i> Basic Information</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="full_name">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email Address *</label>
                            <input type="email" id="email" name="email" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" class="form-control" 
                                   value="<?php echo htmlspecialchars($user['phone']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="role">Account Type</label>
                            <input type="text" id="role" class="form-control" 
                                   value="<?php echo ucfirst($user['role']); ?>" readonly>
                        </div>
                    </div>
                </div>

                <div class="form-section">
                    <h3><i class="fas fa-lock"></i> Change Password</h3>
                    <p class="section-description">Leave password fields empty if you don't want to change your password.</p>
                    
                    <div class="form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-control">
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" 
                                   minlength="6">
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                                   minlength="6">
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Update Profile
                    </button>
                    <a href="<?php echo getUserRole(); ?>/dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.profile-container {
    display: grid;
    grid-template-columns: 300px 1fr;
    gap: 30px;
    margin-top: 20px;
}

.profile-sidebar {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
    height: fit-content;
}

.profile-avatar {
    text-align: center;
    margin-bottom: 30px;
}

.avatar-placeholder {
    width: 100px;
    height: 100px;
    background: var(--primary-color);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 2.5rem;
    color: white;
}

.profile-photo {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin: 0 auto 15px;
    display: block;
    border: 3px solid var(--primary-color);
}

.photo-upload-section {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    align-items: start;
}

.current-photo {
    text-align: center;
}

.current-profile-photo {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid #ddd;
    margin-bottom: 10px;
}

.no-photo-placeholder {
    width: 120px;
    height: 120px;
    background: #f8f9fa;
    border: 2px dashed #ddd;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    color: #666;
}

.no-photo-placeholder i {
    font-size: 2rem;
    margin-bottom: 5px;
}

.photo-preview {
    text-align: center;
    margin-top: 15px;
}

.photo-preview img {
    width: 120px;
    height: 120px;
    border-radius: 10px;
    object-fit: cover;
    border: 2px solid var(--primary-color);
    margin-bottom: 10px;
}

.profile-avatar h3 {
    margin: 0 0 5px 0;
    color: #333;
}

.user-role {
    color: var(--primary-color);
    font-weight: bold;
    margin: 0 0 5px 0;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.member-since {
    color: #666;
    font-size: 0.85rem;
    margin: 0;
}

.profile-stats {
    border-top: 1px solid #eee;
    padding-top: 20px;
}

.stat-item {
    text-align: center;
    margin-bottom: 20px;
}

.stat-number {
    font-size: 1.5rem;
    font-weight: bold;
    color: var(--primary-color);
}

.stat-label {
    color: #666;
    font-size: 0.85rem;
}

.profile-main {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 30px;
}

.form-section {
    margin-bottom: 40px;
    padding-bottom: 30px;
    border-bottom: 1px solid #eee;
}

.form-section:last-of-type {
    border-bottom: none;
    margin-bottom: 20px;
}

.form-section h3 {
    color: #333;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.section-description {
    color: #666;
    font-size: 0.9rem;
    margin-bottom: 20px;
}

@media (max-width: 768px) {
    .profile-container {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .profile-sidebar {
        order: 2;
    }
    
    .profile-main {
        order: 1;
    }
}
</style>

<script>
function previewImage(input) {
    const preview = document.getElementById('photo-preview');
    const previewImg = document.getElementById('preview-img');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            previewImg.src = e.target.result;
            preview.style.display = 'block';
        };
        
        reader.readAsDataURL(input.files[0]);
    } else {
        preview.style.display = 'none';
    }
}
</script>

<?php include 'includes/footer.php'; ?>