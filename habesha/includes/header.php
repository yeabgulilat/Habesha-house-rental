<?php
/**
 * Header Component
 * Includes navigation and common header elements
 */
require_once __DIR__ . '/auth.php';
$currentUser = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? $pageTitle . ' - ' : ''; ?>Habesha House Rental</title>
    <link rel="stylesheet" href="/habesha/assets/css/style.css">
</head>
<body>
    <header class="main-header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <h1>🏠 Habesha House Rental</h1>
                </div>
                <nav class="main-nav">
                    <ul>
                        <li><a href="/habesha/index.php">Home</a></li>
                        <li><a href="/habesha/houses.php">Browse Houses</a></li>
                        <?php if (isLoggedIn()): ?>
                            <?php if (hasRole('admin')): ?>
                                <li><a href="/habesha/admin/dashboard.php">Admin Dashboard</a></li>
                            <?php elseif (hasRole('landlord')): ?>
                                <li><a href="/habesha/landlord/dashboard.php">My Dashboard</a></li>
                                <li><a href="/habesha/landlord/add-house.php">Add House</a></li>
                                <li><a href="/habesha/landlord/my-houses.php">My Houses</a></li>
                            <?php elseif (hasRole('tenant')): ?>
                                <li><a href="/habesha/tenant/dashboard.php">My Dashboard</a></li>
                            <?php endif; ?>
                            <li class="user-menu">
                                <span>Welcome, <?php echo htmlspecialchars($currentUser['full_name']); ?></span>
                                <a href="/habesha/logout.php">Logout</a>
                            </li>
                        <?php else: ?>
                            <li><a href="/habesha/login.php">Login</a></li>
                            <li><a href="/habesha/register.php">Register</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </header>
    <main class="main-content">

