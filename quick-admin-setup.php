<?php
require_once 'includes/config.php';

$message = '';
$error = '';

// Quick admin creation
if ($_POST && $_POST['action'] === 'create_admin') {
    $username = 'admin_user';
    $email = 'admin@habeshahouse.com';
    $password = 'admin123';
    $full_name = 'System Administrator';
    $phone = '+251911000000';
    
    // Check if admin already exists
    $check_sql = "SELECT id FROM users WHERE username = ? OR email = ?";
    $check_stmt = $pdo->prepare($check_sql);
    $check_stmt->execute([$username, $email]);
    
    if ($check_stmt->fetch()) {
        $error = 'Admin user already exists.';
    } else {
        // Create admin user
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        $insert_sql = "INSERT INTO users (username, email, password, full_name, phone, role, status) 
                      VALUES (?, ?, ?, ?, ?, 'admin', 'active')";
        
        try {
            $insert_stmt = $pdo->prepare($insert_sql);
            $insert_stmt->execute([$username, $email, $hashed_password, $full_name, $phone]);
            
            $message = 'Admin account created successfully!';
        } catch (PDOException $e) {
            $error = 'Failed to create admin account: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quick Admin Setup</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container" style="margin-top: 50px;">
        <div style="max-width: 600px; margin: 0 auto; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1);">
            <h1 style="text-align: center; color: var(--primary-color); margin-bottom: 30px;">
                <i class="fas fa-user-shield"></i> Quick Admin Setup
            </h1>
            
            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?php echo $message; ?>
                    
                    <div style="margin-top: 20px; padding: 15px; background: #f8f9fa; border-radius: 5px;">
                        <h4>Admin Login Details:</h4>
                        <p><strong>Username:</strong> admin_user</p>
                        <p><strong>Email:</strong> admin@habeshahouse.com</p>
                        <p><strong>Password:</strong> admin123</p>
                        
                        <div style="text-align: center; margin-top: 20px;">
                            <a href="login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt"></i> Login Now
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <?php if (!$message): ?>
                <div style="text-align: center; margin-bottom: 30px;">
                    <p>This will create a quick admin account for testing purposes.</p>
                </div>
                
                <form method="POST">
                    <input type="hidden" name="action" value="create_admin">
                    <button type="submit" class="btn btn-primary" style="width: 100%; padding: 15px; font-size: 1.1rem;">
                        <i class="fas fa-user-plus"></i> Create Admin Account
                    </button>
                </form>
                
                <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;">
                    <h4>What this creates:</h4>
                    <ul>
                        <li><strong>Username:</strong> admin_user</li>
                        <li><strong>Email:</strong> admin@habeshahouse.com</li>
                        <li><strong>Password:</strong> admin123</li>
                        <li><strong>Role:</strong> Administrator</li>
                        <li><strong>Status:</strong> Active (no approval needed)</li>
                    </ul>
                </div>
            <?php endif; ?>
            
            <div style="text-align: center; margin-top: 30px;">
                <h3>Other Options:</h3>
                <div style="display: flex; gap: 15px; justify-content: center; flex-wrap: wrap; margin-top: 15px;">
                    <a href="register-admin.php" class="btn btn-secondary">
                        <i class="fas fa-user-shield"></i> Custom Admin Registration
                    </a>
                    <a href="register.php?role=admin" class="btn btn-info">
                        <i class="fas fa-user-plus"></i> Regular Registration (Admin)
                    </a>
                    <a href="login.php" class="btn btn-success">
                        <i class="fas fa-sign-in-alt"></i> Login Page
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>