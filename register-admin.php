<?php
require_once 'includes/config.php';

$page_title = 'Register Admin';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';

if ($_POST) {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    
    // Validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name)) {
        $error = 'Please fill in all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if username or email already exists
        $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $check_stmt = $pdo->prepare($check_sql);
        $check_stmt->execute([$username, $email]);
        
        if ($check_stmt->fetch()) {
            $error = 'Username or email already exists.';
        } else {
            // Hash password and insert admin user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert_sql = "INSERT INTO users (username, email, password, full_name, phone, role, status) 
                          VALUES (?, ?, ?, ?, ?, 'admin', 'active')";
            
            try {
                $insert_stmt = $pdo->prepare($insert_sql);
                $insert_stmt->execute([$username, $email, $hashed_password, $full_name, $phone]);
                
                $success = 'Admin account created successfully! You can now <a href="login.php">login</a> to access the admin panel.';
            } catch (PDOException $e) {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2 class="form-title">
            <i class="fas fa-user-shield"></i>
            Create Admin Account
        </h2>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            <strong>Admin Registration:</strong> This will create a system administrator account with full access to manage users, properties, and system settings.
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
                <small style="color: #666;">This will be used to login to the admin panel</small>
            </div>
            
            <div class="form-group">
                <label for="email">Email Address *</label>
                <input type="email" id="email" name="email" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" 
                       placeholder="+251911123456" value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password *</label>
                <input type="password" id="password" name="password" class="form-control" 
                       minlength="6" required>
                <small style="color: #666;">Minimum 6 characters</small>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password *</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    <i class="fas fa-user-shield"></i>
                    Create Admin Account
                </button>
            </div>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <p>Already have an account? <a href="login.php">Login here</a></p>
            <p>Want a different account type? <a href="register.php">Regular Registration</a></p>
        </div>
        
        <div style="background: #fff3cd; border: 1px solid #ffc107; padding: 20px; border-radius: 5px; margin-top: 20px;">
            <h4 style="margin-bottom: 15px; color: #856404;">
                <i class="fas fa-exclamation-triangle"></i> Admin Privileges:
            </h4>
            <ul style="color: #856404; margin: 0; padding-left: 20px;">
                <li>Manage all users (tenants, landlords, admins)</li>
                <li>Approve or reject landlord applications</li>
                <li>Manage all properties across the platform</li>
                <li>Access system settings and configuration</li>
                <li>View platform statistics and analytics</li>
                <li>Delete or modify any content</li>
            </ul>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>