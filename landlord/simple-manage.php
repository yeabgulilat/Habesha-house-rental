<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$landlord_id = $_SESSION['user_id'];

// Get all houses for this landlord
try {
    $houses_sql = "SELECT * FROM houses WHERE landlord_id = ? ORDER BY created_at DESC";
    $stmt = $pdo->prepare($houses_sql);
    $stmt->execute([$landlord_id]);
    $houses = $stmt->fetchAll();
} catch (Exception $e) {
    $error = "Error loading properties: " . $e->getMessage();
    $houses = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Properties - Simple Version</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .property { border: 1px solid #ccc; padding: 15px; margin: 10px 0; }
        .btn { padding: 8px 15px; margin: 5px; text-decoration: none; background: #007bff; color: white; border-radius: 3px; }
        .btn-danger { background: #dc3545; }
        .btn-success { background: #28a745; }
        .alert { padding: 10px; margin: 10px 0; border-radius: 3px; }
        .alert-success { background: #d4edda; color: #155724; }
        .alert-danger { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <h1>Manage My Properties (Simple Version)</h1>
    
    <p><a href="add-house.php" class="btn">Add New Property</a></p>
    <p><a href="dashboard.php" class="btn">Back to Dashboard</a></p>
    
    <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <?php if (count($houses) > 0): ?>
        <h2>Your Properties (<?php echo count($houses); ?>)</h2>
        
        <?php foreach ($houses as $house): ?>
            <div class="property">
                <h3><?php echo htmlspecialchars($house['title']); ?></h3>
                <p><strong>Location:</strong> <?php echo htmlspecialchars($house['location']); ?></p>
                <p><strong>Price:</strong> <?php echo formatPrice($house['price']); ?>/month</p>
                <p><strong>Status:</strong> <?php echo ucfirst($house['status']); ?></p>
                <p><strong>Bedrooms:</strong> <?php echo $house['bedrooms']; ?> | <strong>Bathrooms:</strong> <?php echo $house['bathrooms']; ?></p>
                
                <div>
                    <a href="edit-house.php?id=<?php echo $house['id']; ?>" class="btn">Edit</a>
                    <a href="../house-details.php?id=<?php echo $house['id']; ?>" class="btn btn-success">View</a>
                    <a href="?delete=<?php echo $house['id']; ?>" class="btn btn-danger" 
                       onclick="return confirm('Are you sure you want to delete this property?')">Delete</a>
                </div>
            </div>
        <?php endforeach; ?>
        
    <?php else: ?>
        <div class="alert alert-success">
            <h3>No Properties Listed</h3>
            <p>You haven't added any properties yet.</p>
            <p><a href="add-house.php" class="btn">Add Your First Property</a></p>
        </div>
    <?php endif; ?>
    
</body>
</html>