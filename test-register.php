<?php
require_once 'includes/config.php';

$message = '';
$error = '';

if ($_POST) {
    echo "<h3>Form Data Received:</h3>";
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $full_name = $_POST['full_name'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $role = $_POST['role'] ?? '';
    
    echo "<h3>Processed Data:</h3>";
    echo "Username: '$username'<br>";
    echo "Email: '$email'<br>";
    echo "Full Name: '$full_name'<br>";
    echo "Phone: '$phone'<br>";
    echo "Role: '$role'<br>";
    echo "Password Length: " . strlen($password) . "<br>";
    
    // Simple validation
    if (empty($username) || empty($email) || empty($password) || empty($full_name) || empty($role)) {
        $error = 'Missing required fields';
    } else {
        // Try to insert
        try {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $status = ($role === 'landlord') ? 'pending' : 'active';
            
            $sql = "INSERT INTO users (username, email, password, full_name, phone, role, status) VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $result = $stmt->execute([$username, $email, $hashed_password, $full_name, $phone, $role, $status]);
            
            if ($result) {
                $message = "Registration successful! User ID: " . $pdo->lastInsertId();
            } else {
                $error = "Insert failed";
            }
        } catch (Exception $e) {
            $error = "Error: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Test Registration</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .form-group { margin: 15px 0; }
        label { display: block; margin-bottom: 5px; }
        input, select { padding: 8px; width: 300px; }
        button { padding: 10px 20px; background: #007bff; color: white; border: none; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 3px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>Test Registration Form</h1>
    
    <?php if ($message): ?>
        <div class="alert alert-success"><?php echo $message; ?></div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST">
        <div class="form-group">
            <label>Role:</label>
            <select name="role" required>
                <option value="">Select Role</option>
                <option value="tenant">Tenant</option>
                <option value="landlord">Landlord</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="full_name" required>
        </div>
        
        <div class="form-group">
            <label>Username:</label>
            <input type="text" name="username" required>
        </div>
        
        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label>Phone:</label>
            <input type="text" name="phone">
        </div>
        
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        
        <button type="submit">Register</button>
    </form>
    
    <h3>Database Test:</h3>
    <?php
    try {
        $test_query = $pdo->query("SELECT COUNT(*) as count FROM users");
        $count = $test_query->fetch();
        echo "Current users in database: " . $count['count'];
    } catch (Exception $e) {
        echo "Database error: " . $e->getMessage();
    }
    ?>
</body>
</html>