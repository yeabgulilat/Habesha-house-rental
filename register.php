<?php
require_once 'includes/config.php';

$page_title = 'Register';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
$success = '';
$role = $_GET['role'] ?? 'tenant';
$debug_info = '';

if ($_POST) {
    $username = sanitizeInput($_POST['username']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $full_name = sanitizeInput($_POST['full_name']);
    $phone = sanitizeInput($_POST['phone']);
    $user_role = sanitizeInput($_POST['role']);
    
    // Debug information
    $debug_info = "Debug Info: Role = '$user_role', Username = '$username', Email = '$email', Full Name = '$full_name'";
    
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
            // Hash password and insert user
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $insert_sql = "INSERT INTO users (username, email, password, full_name, phone, role, status) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)";
            $status = ($user_role === 'landlord') ? 'pending' : 'active';
            
            try {
                $insert_stmt = $pdo->prepare($insert_sql);
                $result = $insert_stmt->execute([$username, $email, $hashed_password, $full_name, $phone, $user_role, $status]);
                
                if ($result) {
                    if ($user_role === 'landlord') {
                        $success = 'Registration successful! Your landlord account is pending approval. You will be notified once approved.';
                    } else {
                        $success = 'Registration successful! You can now <a href="login.php">login</a> to your account.';
                    }
                } else {
                    $error = 'Registration failed. Please try again.';
                }
            } catch (PDOException $e) {
                $error = 'Registration failed: ' . $e->getMessage();
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="container">
    <div class="form-container">
        <h2 class="form-title">
            <i class="fas fa-user-plus"></i>
            Create Your Account
        </h2>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        
        <?php if ($debug_info && !$success): ?>
            <div class="alert alert-info">
                <strong>Debug:</strong> <?php echo $debug_info; ?>
            </div>
        <?php endif; ?>
        
        <form method="POST" action="" novalidate class="registration-form">
            <div class="form-group">
                <label for="role">I want to:</label>
                <select name="role" id="role" class="form-control" required>
                    <option value="tenant" <?php echo $role === 'tenant' ? 'selected' : ''; ?>>
                        Find a place to rent (Tenant)
                    </option>
                    <option value="landlord" <?php echo $role === 'landlord' ? 'selected' : ''; ?>>
                        List my property for rent (Landlord)
                    </option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="full_name">Full Name *</label>
                <input type="text" id="full_name" name="full_name" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="username">Username *</label>
                <input type="text" id="username" name="username" class="form-control" 
                       value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>" required>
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
                    <i class="fas fa-user-plus"></i>
                    Create Account
                </button>
            </div>
        </form>
        
        <div style="text-align: center; margin-top: 20px;">
            <p>Already have an account? <a href="login.php">Login here</a></p>
        </div>
        
        <div style="background: #f8f9fa; padding: 20px; border-radius: 5px; margin-top: 20px;">
            <h4 style="margin-bottom: 15px;">Account Types:</h4>
            <div style="margin-bottom: 10px;">
                <strong>Tenant:</strong> Search and contact landlords about rental properties
            </div>
            <div>
                <strong>Landlord:</strong> List your properties and manage rental inquiries (requires approval)
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>