<?php
require_once '../includes/config.php';

// Check if user is logged in and is an admin
if (!isLoggedIn() || getUserRole() !== 'admin') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'Manage Properties';

$message = '';
$error = '';

// Handle property actions
if ($_POST) {
    $action = $_POST['action'] ?? '';
    $house_id = $_POST['house_id'] ?? 0;
    
    if ($action === 'update_status' && $house_id) {
        $new_status = $_POST['status'];
        
        try {
            $stmt = $pdo->prepare("UPDATE houses SET status = ? WHERE id = ?");
            $stmt->execute([$new_status, $house_id]);
            $message = "Property status updated successfully.";
        } catch (Exception $e) {
            $error = "Error updating property: " . $e->getMessage();
        }
    }
    
    if ($action === 'delete_property' && $house_id) {
        try {
            // Delete related contacts first
            $stmt = $pdo->prepare("DELETE FROM contacts WHERE house_id = ?");
            $stmt->execute([$house_id]);
            
            // Delete the house
            $stmt = $pdo->prepare("DELETE FROM houses WHERE id = ?");
            $stmt->execute([$house_id]);
            
            $message = "Property deleted successfully.";
        } catch (Exception $e) {
            $error = "Error deleting property: " . $e->getMessage();
        }
    }
}

// Get filter parameters
$status_filter = $_GET['status'] ?? '';
$landlord_filter = $_GET['landlord'] ?? '';
$search = $_GET['search'] ?? '';

// Build query with filters
$sql = "SELECT h.*, u.full_name as landlord_name, u.email as landlord_email, u.phone as landlord_phone,
        (SELECT COUNT(*) FROM contacts c WHERE c.house_id = h.id) as inquiry_count
        FROM houses h 
        JOIN users u ON h.landlord_id = u.id";

$params = [];
$conditions = [];

if ($status_filter) {
    $conditions[] = "h.status = ?";
    $params[] = $status_filter;
}

if ($landlord_filter) {
    $conditions[] = "h.landlord_id = ?";
    $params[] = $landlord_filter;
}

if ($search) {
    $conditions[] = "(h.title LIKE ? OR h.location LIKE ? OR u.full_name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($conditions)) {
    $sql .= " WHERE " . implode(" AND ", $conditions);
}

$sql .= " ORDER BY h.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$houses = $stmt->fetchAll();

// Get statistics
$stats_sql = "SELECT 
    COUNT(*) as total_properties,
    COUNT(CASE WHEN status = 'available' THEN 1 END) as available_properties,
    COUNT(CASE WHEN status = 'rented' THEN 1 END) as rented_properties,
    COUNT(CASE WHEN status = 'maintenance' THEN 1 END) as maintenance_properties,
    AVG(price) as avg_price,
    SUM(CASE WHEN status = 'rented' THEN price ELSE 0 END) as total_rental_income
    FROM houses";
$stats = $pdo->query($stats_sql)->fetch();

// Get landlords for filter dropdown
$landlords_sql = "SELECT DISTINCT u.id, u.full_name 
                  FROM users u 
                  JOIN houses h ON u.id = h.landlord_id 
                  WHERE u.role = 'landlord' 
                  ORDER BY u.full_name";
$landlords = $pdo->query($landlords_sql)->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-home"></i> Manage All Properties</h1>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle"></i> <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle"></i> <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <!-- Statistics Cards -->
    <div class="admin-stats" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 20px; margin-bottom: 30px;">
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: var(--primary-color);"><?php echo $stats['total_properties']; ?></div>
            <div style="color: #666; font-size: 0.9rem;">Total Properties</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #28a745;"><?php echo $stats['available_properties']; ?></div>
            <div style="color: #666; font-size: 0.9rem;">Available</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #dc3545;"><?php echo $stats['rented_properties']; ?></div>
            <div style="color: #666; font-size: 0.9rem;">Rented</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 2rem; font-weight: bold; color: #ffc107;"><?php echo $stats['maintenance_properties']; ?></div>
            <div style="color: #666; font-size: 0.9rem;">Maintenance</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 1.5rem; font-weight: bold; color: var(--secondary-color);"><?php echo number_format($stats['avg_price'], 0); ?> ETB</div>
            <div style="color: #666; font-size: 0.9rem;">Average Price</div>
        </div>
        <div class="stat-card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); text-align: center;">
            <div style="font-size: 1.5rem; font-weight: bold; color: var(--accent-color);"><?php echo number_format($stats['total_rental_income'], 0); ?> ETB</div>
            <div style="color: #666; font-size: 0.9rem;">Total Monthly Income</div>
        </div>
    </div>

    <!-- Filters -->
    <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 30px;">
        <h3 style="margin-bottom: 15px; color: var(--primary-color);">
            <i class="fas fa-filter"></i> Filter Properties
        </h3>
        
        <form method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; align-items: end;">
            <div class="form-group">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" class="form-control" 
                       placeholder="Property title, location, or landlord..." 
                       value="<?php echo htmlspecialchars($search); ?>">
            </div>
            
            <div class="form-group">
                <label for="status">Status</label>
                <select id="status" name="status" class="form-control">
                    <option value="">All Statuses</option>
                    <option value="available" <?php echo $status_filter === 'available' ? 'selected' : ''; ?>>Available</option>
                    <option value="rented" <?php echo $status_filter === 'rented' ? 'selected' : ''; ?>>Rented</option>
                    <option value="maintenance" <?php echo $status_filter === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="landlord">Landlord</label>
                <select id="landlord" name="landlord" class="form-control">
                    <option value="">All Landlords</option>
                    <?php foreach ($landlords as $landlord): ?>
                        <option value="<?php echo $landlord['id']; ?>" <?php echo $landlord_filter == $landlord['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($landlord['full_name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="form-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-search"></i> Filter
                </button>
                <a href="manage-houses.php" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Clear
                </a>
            </div>
        </form>
    </div>

    <!-- Properties List -->
    <div style="background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
        <div style="padding: 20px; border-bottom: 1px solid #eee;">
            <h3 style="margin: 0; color: var(--primary-color);">
                <i class="fas fa-list"></i> Properties (<?php echo count($houses); ?> found)
            </h3>
        </div>
        
        <?php if (count($houses) > 0): ?>
            <div style="overflow-x: auto;">
                <table class="admin-table" style="width: 100%; border-collapse: collapse;">
                    <thead>
                        <tr style="background: #f8f9fa;">
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6;">Property</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6;">Landlord</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6;">Price</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6;">Status</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6;">Inquiries</th>
                            <th style="padding: 15px; text-align: left; border-bottom: 1px solid #dee2e6;">Created</th>
                            <th style="padding: 15px; text-align: center; border-bottom: 1px solid #dee2e6;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($houses as $house): ?>
                            <tr style="border-bottom: 1px solid #dee2e6;">
                                <td style="padding: 15px;">
                                    <div style="display: flex; align-items: center; gap: 15px;">
                                        <img src="<?php echo !empty($house['image_path']) ? '../' . $house['image_path'] : '../assets/images/default-house.jpg'; ?>" 
                                             alt="Property" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                                        <div>
                                            <h5 style="margin: 0 0 5px 0; color: var(--primary-color);">
                                                <?php echo htmlspecialchars($house['title']); ?>
                                            </h5>
                                            <p style="margin: 0; color: #666; font-size: 0.9rem;">
                                                <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($house['location']); ?>
                                            </p>
                                            <p style="margin: 0; color: #666; font-size: 0.8rem;">
                                                <?php echo $house['bedrooms']; ?> bed, <?php echo $house['bathrooms']; ?> bath
                                                <?php if ($house['area_sqft']): ?>
                                                    • <?php echo $house['area_sqft']; ?> sqft
                                                <?php endif; ?>
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <div>
                                        <strong><?php echo htmlspecialchars($house['landlord_name']); ?></strong><br>
                                        <small style="color: #666;"><?php echo htmlspecialchars($house['landlord_email']); ?></small><br>
                                        <?php if ($house['landlord_phone']): ?>
                                            <small style="color: #666;"><?php echo htmlspecialchars($house['landlord_phone']); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td style="padding: 15px;">
                                    <strong style="color: var(--secondary-color);">
                                        <?php echo formatPrice($house['price']); ?>
                                    </strong><br>
                                    <small style="color: #666;">per month</small>
                                </td>
                                <td style="padding: 15px;">
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="house_id" value="<?php echo $house['id']; ?>">
                                        <select name="status" class="form-control" style="width: 120px; font-size: 0.9rem;" 
                                                onchange="this.form.submit()">
                                            <option value="available" <?php echo $house['status'] === 'available' ? 'selected' : ''; ?>>Available</option>
                                            <option value="rented" <?php echo $house['status'] === 'rented' ? 'selected' : ''; ?>>Rented</option>
                                            <option value="maintenance" <?php echo $house['status'] === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                        </select>
                                    </form>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <span style="background: var(--primary-color); color: white; padding: 4px 8px; border-radius: 12px; font-size: 0.8rem;">
                                        <?php echo $house['inquiry_count']; ?>
                                    </span>
                                </td>
                                <td style="padding: 15px;">
                                    <small style="color: #666;">
                                        <?php echo date('M j, Y', strtotime($house['created_at'])); ?>
                                    </small>
                                </td>
                                <td style="padding: 15px; text-align: center;">
                                    <div style="display: flex; gap: 5px; justify-content: center; flex-wrap: wrap;">
                                        <a href="../house-details.php?id=<?php echo $house['id']; ?>" 
                                           class="btn btn-success btn-sm" title="View Property">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="mailto:<?php echo $house['landlord_email']; ?>" 
                                           class="btn btn-primary btn-sm" title="Email Landlord">
                                            <i class="fas fa-envelope"></i>
                                        </a>
                                        <form method="POST" style="display: inline;" 
                                              onsubmit="return confirm('Are you sure you want to delete this property? This action cannot be undone.')">
                                            <input type="hidden" name="action" value="delete_property">
                                            <input type="hidden" name="house_id" value="<?php echo $house['id']; ?>">
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete Property">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div style="padding: 60px; text-align: center;">
                <i class="fas fa-home" style="font-size: 3rem; color: #ddd; margin-bottom: 15px;"></i>
                <h3 style="color: #666;">No Properties Found</h3>
                <p style="color: #999;">
                    <?php if ($search || $status_filter || $landlord_filter): ?>
                        No properties match your current filters. Try adjusting your search criteria.
                    <?php else: ?>
                        No properties have been added to the system yet.
                    <?php endif; ?>
                </p>
                <?php if ($search || $status_filter || $landlord_filter): ?>
                    <a href="manage-houses.php" class="btn btn-primary">
                        <i class="fas fa-times"></i> Clear Filters
                    </a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.admin-table th {
    font-weight: 600;
    color: var(--primary-color);
    font-size: 0.9rem;
}

.admin-table td {
    vertical-align: middle;
}

.admin-table tr:hover {
    background-color: #f8f9fa;
}

@media (max-width: 768px) {
    .admin-stats {
        grid-template-columns: repeat(2, 1fr);
    }
    
    .admin-table {
        font-size: 0.8rem;
    }
    
    .admin-table th,
    .admin-table td {
        padding: 10px 8px;
    }
}
</style>

<?php include '../includes/footer.php'; ?>