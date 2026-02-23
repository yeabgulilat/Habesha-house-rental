<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Properties - Basic Version</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <a href="../index.php">
                    <i class="fas fa-home"></i>
                    <span>Habesha House Rental</span>
                </a>
            </div>
            <div class="nav-menu">
                <a href="../index.php" class="nav-link">Home</a>
                <a href="dashboard.php" class="nav-link">Dashboard</a>
                <a href="../logout.php" class="nav-link">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 30px;">
        <div class="page-header">
            <h1><i class="fas fa-home"></i> Manage My Properties</h1>
            <a href="add-house.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Property
            </a>
        </div>

        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i>
            This is a basic version of the manage properties page. If you can see this, the page is loading correctly.
        </div>

        <?php
        // Simple PHP test
        echo "<div class='alert alert-success'>";
        echo "<i class='fas fa-check-circle'></i> PHP is working correctly.";
        echo "</div>";

        // Test database connection
        try {
            require_once '../includes/config.php';
            echo "<div class='alert alert-success'>";
            echo "<i class='fas fa-database'></i> Database connection successful.";
            echo "</div>";
            
            // Test if user is logged in
            if (isset($_SESSION['user_id'])) {
                echo "<div class='alert alert-success'>";
                echo "<i class='fas fa-user'></i> User is logged in. User ID: " . $_SESSION['user_id'];
                if (isset($_SESSION['user_role'])) {
                    echo " | Role: " . $_SESSION['user_role'];
                }
                echo "</div>";
            } else {
                echo "<div class='alert alert-danger'>";
                echo "<i class='fas fa-exclamation-triangle'></i> User is not logged in.";
                echo "</div>";
            }
            
        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>";
            echo "<i class='fas fa-exclamation-triangle'></i> Error: " . $e->getMessage();
            echo "</div>";
        }
        ?>

        <div style="background: white; padding: 30px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); margin-top: 20px;">
            <h3>Property Management Actions</h3>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
                
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 10px; text-align: center;">
                    <i class="fas fa-plus" style="font-size: 2rem; color: var(--primary-color); margin-bottom: 10px;"></i>
                    <h4>Add New Property</h4>
                    <p>List a new rental property</p>
                    <a href="add-house.php" class="btn btn-primary">Add Property</a>
                </div>
                
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 10px; text-align: center;">
                    <i class="fas fa-envelope" style="font-size: 2rem; color: var(--secondary-color); margin-bottom: 10px;"></i>
                    <h4>View Messages</h4>
                    <p>Check tenant inquiries</p>
                    <a href="messages.php" class="btn btn-secondary">View Messages</a>
                </div>
                
                <div style="border: 1px solid #ddd; padding: 20px; border-radius: 10px; text-align: center;">
                    <i class="fas fa-chart-bar" style="font-size: 2rem; color: var(--accent-color); margin-bottom: 10px;"></i>
                    <h4>Dashboard</h4>
                    <p>View your statistics</p>
                    <a href="dashboard.php" class="btn btn-success">Go to Dashboard</a>
                </div>
            </div>
        </div>

        <div style="text-align: center; margin-top: 30px;">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <footer style="background: var(--primary-color); color: white; text-align: center; padding: 20px; margin-top: 50px;">
        <p>&copy; 2026 Habesha House Rental. All rights reserved.</p>
    </footer>
</body>
</html>