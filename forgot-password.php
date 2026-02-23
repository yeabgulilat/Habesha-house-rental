<?php
require_once 'includes/config.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = getUserRole();
    header("Location: $role/dashboard.php");
    exit();
}

$message = '';
$error = '';

if ($_POST) {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $error = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // Check if email exists
        $stmt = $pdo->prepare("SELECT id, full_name FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Generate a simple reset token (in production, use more secure method)
            $reset_token = bin2hex(random_bytes(32));
            $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store reset token in database (you'd need to create a password_resets table)
            // For now, we'll just show a success message
            $message = 'If an account with that email exists, we have sent password reset instructions to your email address.';
            
            // In a real application, you would:
            // 1. Store the reset token in a password_resets table
            // 2. Send an email with the reset link
            // 3. Create a reset-password.php page to handle the token
            
        } else {
            // Don't reveal if email exists or not for security
            $message = 'If an account with that email exists, we have sent password reset instructions to your email address.';
        }
    }
}

$page_title = 'Forgot Password';
include 'includes/header.php';
?>

<div class="container" style="margin-top: 50px;">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2><i class="fas fa-key"></i> Reset Your Password</h2>
                <p>Enter your email address and we'll send you instructions to reset your password.</p>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if (!$message): ?>
                <form method="POST" class="auth-form">
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <div class="input-group">
                            <i class="fas fa-envelope"></i>
                            <input type="email" id="email" name="email" class="form-control" 
                                   placeholder="Enter your email address" 
                                   value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-full">
                        <i class="fas fa-paper-plane"></i> Send Reset Instructions
                    </button>
                </form>
            <?php endif; ?>

            <div class="auth-links">
                <p>Remember your password? <a href="login.php">Sign in here</a></p>
                <p>Don't have an account? <a href="register.php">Create one now</a></p>
            </div>

            <div class="auth-note">
                <div class="note-card">
                    <h4><i class="fas fa-info-circle"></i> Note for Demo</h4>
                    <p>This is a demo application. In a production environment, this would send actual password reset emails. For testing purposes, you can use the demo accounts provided on the login page.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.auth-container {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 60vh;
    padding: 20px;
}

.auth-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    padding: 40px;
    width: 100%;
    max-width: 450px;
}

.auth-header {
    text-align: center;
    margin-bottom: 30px;
}

.auth-header h2 {
    color: #333;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.auth-header p {
    color: #666;
    margin: 0;
    line-height: 1.5;
}

.input-group {
    position: relative;
    display: flex;
    align-items: center;
}

.input-group i {
    position: absolute;
    left: 15px;
    color: #666;
    z-index: 2;
}

.input-group .form-control {
    padding-left: 45px;
}

.btn-full {
    width: 100%;
    padding: 12px;
    font-size: 1rem;
    margin-top: 10px;
}

.auth-links {
    text-align: center;
    margin-top: 25px;
    padding-top: 25px;
    border-top: 1px solid #eee;
}

.auth-links p {
    margin: 8px 0;
    color: #666;
}

.auth-links a {
    color: var(--primary-color);
    text-decoration: none;
    font-weight: 500;
}

.auth-links a:hover {
    text-decoration: underline;
}

.note-card {
    background: #f8f9fa;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    padding: 20px;
    margin-top: 25px;
}

.note-card h4 {
    color: #495057;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 1rem;
}

.note-card p {
    color: #6c757d;
    margin: 0;
    font-size: 0.9rem;
    line-height: 1.5;
}

.alert {
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.alert-success {
    background: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
}

.alert-danger {
    background: #f8d7da;
    border: 1px solid #f5c6cb;
    color: #721c24;
}

@media (max-width: 480px) {
    .auth-card {
        padding: 30px 20px;
        margin: 10px;
    }
    
    .auth-header h2 {
        font-size: 1.5rem;
    }
}
</style>

<?php include 'includes/footer.php'; ?>