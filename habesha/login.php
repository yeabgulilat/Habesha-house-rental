<?php
/**
 * Login Page
 * Handles user authentication
 */
$pageTitle = "Login";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    $role = $_SESSION['role'];
    if ($role === 'admin') {
        header('Location: /habesha/admin/dashboard.php');
    } elseif ($role === 'landlord') {
        header('Location: /habesha/landlord/dashboard.php');
    } elseif ($role === 'tenant') {
        header('Location: /habesha/tenant/dashboard.php');
    }
    exit();
}

$error = '';
$success = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please fill in all fields';
    } else {
        $result = loginUser($username, $password);
        
        if ($result['success']) {
            // Redirect based on role
            $role = $result['role'];
            if ($role === 'admin') {
                header('Location: /habesha/admin/dashboard.php');
            } elseif ($role === 'landlord') {
                header('Location: /habesha/landlord/dashboard.php');
            } elseif ($role === 'tenant') {
                header('Location: /habesha/tenant/dashboard.php');
            }
            exit();
        } else {
            $error = $result['message'];
        }
    }
}
?>

<div class="container">
    <div class="auth-container">
        <div class="auth-box">
            <h2>Login to Your Account</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <form method="POST" action="" class="auth-form">
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <input type="text" id="username" name="username" required 
                           value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
            
            <div class="auth-footer">
                <p>Don't have an account? <a href="/habesha/register.php">Register here</a></p>
                <p class="admin-note">Admin: username = admin, password = admin123</p>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

