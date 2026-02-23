<?php
/**
 * Authentication Helper Functions
 * Handles user authentication and session management
 */

session_start();

/**
 * Check if user is logged in
 * @return bool True if logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && isset($_SESSION['username']);
}

/**
 * Check if user has specific role
 * @param string $role Role to check (admin, landlord, tenant)
 * @return bool True if user has the role, false otherwise
 */
function hasRole($role) {
    return isLoggedIn() && $_SESSION['role'] === $role;
}

/**
 * Require user to be logged in, redirect if not
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /habesha/login.php');
        exit();
    }
}

/**
 * Require user to have specific role, redirect if not
 * @param string $role Required role
 * @param string $redirectUrl URL to redirect to if unauthorized
 */
function requireRole($role, $redirectUrl = '/habesha/index.php') {
    requireLogin();
    if (!hasRole($role)) {
        header("Location: $redirectUrl");
        exit();
    }
}

/**
 * Get current user data
 * @return array|false User data or false if not logged in
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return false;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'username' => $_SESSION['username'],
        'full_name' => $_SESSION['full_name'],
        'email' => $_SESSION['email'],
        'role' => $_SESSION['role']
    ];
}

/**
 * Login user
 * @param string $username Username
 * @param string $password Password
 * @return array Result with 'success' boolean and 'message' string
 */
function loginUser($username, $password) {
    require_once __DIR__ . '/db.php';
    $pdo = getDB();
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        return ['success' => true, 'message' => 'Login successful', 'role' => $user['role']];
    }
    
    return ['success' => false, 'message' => 'Invalid username or password'];
}

/**
 * Register new user
 * @param array $data User data (username, full_name, email, password, role)
 * @return array Result with 'success' boolean and 'message' string
 */
function registerUser($data) {
    require_once __DIR__ . '/db.php';
    $pdo = getDB();
    
    // Validate required fields
    $required = ['username', 'full_name', 'email', 'password', 'role'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            return ['success' => false, 'message' => ucfirst($field) . ' is required'];
        }
    }
    
    // Validate role
    if (!in_array($data['role'], ['landlord', 'tenant'])) {
        return ['success' => false, 'message' => 'Invalid role'];
    }
    
    // Check if username or email already exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
    $stmt->execute([$data['username'], $data['email']]);
    if ($stmt->rowCount() > 0) {
        return ['success' => false, 'message' => 'Username or email already exists'];
    }
    
    // Hash password
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    
    // Insert user
    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, full_name, email, password, role) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['username'],
            $data['full_name'],
            $data['email'],
            $hashedPassword,
            $data['role']
        ]);
        
        return ['success' => true, 'message' => 'Registration successful. Please login.'];
    } catch (PDOException $e) {
        return ['success' => false, 'message' => 'Registration failed: ' . $e->getMessage()];
    }
}

/**
 * Logout user
 */
function logoutUser() {
    session_unset();
    session_destroy();
}

