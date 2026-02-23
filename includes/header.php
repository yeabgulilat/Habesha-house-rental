<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Habesha House Rental</title>
    <link rel="stylesheet" href="<?php echo SITE_URL; ?>/assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="<?php echo SITE_URL; ?>">
                    <i class="fas fa-home"></i>
                    <span>Habesha House Rental</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="<?php echo SITE_URL; ?>" class="nav-link">Home</a>
                
                <?php if (isLoggedIn()): ?>
                    <?php if (getUserRole() === 'landlord'): ?>
                        <a href="<?php echo SITE_URL; ?>/landlord/dashboard.php" class="nav-link">Dashboard</a>
                    <?php elseif (getUserRole() === 'tenant'): ?>
                        <a href="<?php echo SITE_URL; ?>/tenant/dashboard.php" class="nav-link">My Account</a>
                    <?php elseif (getUserRole() === 'admin'): ?>
                        <a href="<?php echo SITE_URL; ?>/admin/dashboard.php" class="nav-link">Admin Panel</a>
                    <?php endif; ?>
                    
                    <div class="nav-dropdown">
                        <a href="#" class="nav-link dropdown-toggle">
                            <?php
                            // Get user profile photo (with error handling)
                            try {
                                $stmt = $pdo->prepare("SELECT profile_photo FROM users WHERE id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                $user_data = $stmt->fetch();
                                
                                if (!empty($user_data['profile_photo']) && file_exists($user_data['profile_photo'])) {
                                    echo '<img src="' . $user_data['profile_photo'] . '" alt="Profile" class="nav-profile-photo">';
                                } else {
                                    echo '<i class="fas fa-user"></i>';
                                }
                            } catch (Exception $e) {
                                // If profile_photo column doesn't exist yet, just show default icon
                                echo '<i class="fas fa-user"></i>';
                            }
                            ?>
                            <?php echo $_SESSION['user_name']; ?>
                        </a>
                        <div class="dropdown-menu">
                            <a href="<?php echo SITE_URL; ?>/profile.php">Profile</a>
                            <a href="<?php echo SITE_URL; ?>/logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>/login.php" class="nav-link">Login</a>
                    <a href="<?php echo SITE_URL; ?>/register.php" class="nav-link btn-primary">Register</a>
                <?php endif; ?>
            </div>
            <div class="nav-toggle">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>

    <main class="main-content">