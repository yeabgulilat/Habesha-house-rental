<?php
require_once 'includes/config.php';

// Simple login test for landlord
if ($_POST) {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Check user credentials
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['user_role'] = $user['role'];
        
        echo "<div style='color: green; padding: 20px; border: 1px solid green; margin: 20px;'>";
        echo "<h3>✅ Login Successful!</h3>";
        echo "<p>User ID: " . $user['id'] . "</p>";
        echo "<p>Name: " . $user['full_name'] . "</p>";
        echo "<p>Role: " . $user['role'] . "</p>";
        echo "<p><a href='landlord/manage-houses.php'>Go to Manage Properties</a></p>";
        echo "<p><a href='landlord/dashboard.php'>Go to Dashboard</a></p>";
        echo "</div>";
    } else {
        echo "<div style='color: red; padding: 20px; border: 1px solid red; margin: 20px;'>";
        echo "<h3>❌ Login Failed!</h3>";
        echo "<p>Invalid username or password</p>";
        echo "</div>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Login</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 5px; }
        input { padding: 8px; width: 200px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Test Login for Landlord</h1>
    
    <form method="POST">
        <div class="form-group">
            <label>Username or Email:</label>
            <input type="text" name="username" value="abebe_t" required>
        </div>
        
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" value="password" required>
        </div>
        
        <button type="submit">Login</button>
    </form>
    
    <div style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 5px;">
        <h3>Test Accounts (from database.sql):</h3>
        <p><strong>Landlord:</strong> abebe_t / password</p>
        <p><strong>Landlord:</strong> selam_h / password</p>
        <p><strong>Admin:</strong> admin / password</p>
        <p><strong>Tenant:</strong> hana_g / password</p>
        
        <p><em>Note: All passwords are "password" (hashed in database)</em></p>
    </div>
</body>
</html>