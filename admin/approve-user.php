<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_GET['id'] ?? 0;
$action = $_GET['action'] ?? '';

if (!$user_id || !in_array($action, ['approve', 'reject'])) {
    header('Location: dashboard.php');
    exit();
}

// Get user info
$user_sql = "SELECT * FROM users WHERE id = ?";
$stmt = $pdo->prepare($user_sql);
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    header('Location: dashboard.php');
    exit();
}

if ($action === 'approve') {
    // Approve user
    $update_sql = "UPDATE users SET status = 'active' WHERE id = ?";
    $stmt = $pdo->prepare($update_sql);
    $stmt->execute([$user_id]);
    
    $message = "User {$user['full_name']} has been approved successfully.";
} else {
    // Reject user (delete account)
    $delete_sql = "DELETE FROM users WHERE id = ?";
    $stmt = $pdo->prepare($delete_sql);
    $stmt->execute([$user_id]);
    
    $message = "User {$user['full_name']} has been rejected and removed.";
}

// Redirect back to dashboard with message
header('Location: dashboard.php?message=' . urlencode($message));
exit();
?>