<?php
require_once 'includes/config.php';

$page_title = 'Find Your Perfect Home';

// Handle search
$search_location = $_GET['location'] ?? '';
$max_price = $_GET['max_price'] ?? '';
$property_type = $_GET['property_type'] ?? '';

// Build search query
$sql = "SELECT h.*, u.full_name as landlord_name, u.phone as landlord_phone 
        FROM houses h 
        JOIN users u ON h.landlord_id = u.id 
        WHERE h.status = 'available'";

$params = [];

if (!empty($search_location)) {
    $sql .= " AND h.location LIKE ?";
    $params[] = "%$search_location%";
}

if (!empty($max_price)) {
    $sql .= " AND h.price <= ?";
    $params[] = $max_price;
}

if (!empty($property_type)) {
    $sql .= " AND h.property_type = ?";
    $params[] = $property_type;
}

$sql .= " ORDER BY h.created_at DESC LIMIT 12";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$houses = $stmt->fetchAll();

// Get statistics for hero section
$stats_sql = "SELECT 
    COUNT(*) as total_houses,
    COUNT(CASE WHEN status = 'available' THEN 1 END) as available_houses,
    COUNT(DISTINCT landlord_id) as total_landlords
    FROM houses";
$stats = $pdo->query($stats_sql)->fetch();

include 'includes/header.php';

// Show logout message if present
$message = $_GET['message'] ?? '';
if ($message === 'logged_out'): ?>
    <div class="container" style="margin-top: 20px;">
        <div class="alert alert-success">You have been logged out successfully.</div>
    </div>
<?php endif;
?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-content">
            <h1>Find Your Perfect Home in Ethiopia</h1>
            <p>Discover amazing rental properties from trusted landlords across beautiful Ethiopia</p>
        </div>
        
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-number"><?php echo $stats['total_houses']; ?></div>
                <div class="hero-stat-label">Total Properties</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number"><?php echo $stats['available_houses']; ?></div>
                <div class="hero-stat-label">Available Now</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-number"><?php echo $stats['total_landlords']; ?></div>
                <div class="hero-stat-label">Trusted Landlords</div>
            </div>
        </div>
            
        <!-- Search Form -->
        <form class="search-form" method="GET" action="">
            <div class="search-row">
                <div class="form-group">
                    <label for="location">Location</label>
                    <input type="text" id="location" name="location" class="form-control" 
                           placeholder="Enter Ethiopian city (e.g., Addis Ababa, Jimma)" value="<?php echo htmlspecialchars($search_location); ?>">
                </div>
                
                <div class="form-group">
                    <label for="max_price">Max Price (ETB)</label>
                    <input type="number" id="max_price" name="max_price" class="form-control" 
                           placeholder="Maximum price in Birr" value="<?php echo htmlspecialchars($max_price); ?>">
                </div>
                
                <div class="form-group">
                    <label for="property_type">Property Type</label>
                    <select id="property_type" name="property_type" class="form-control">
                        <option value="">All Types</option>
                        <option value="apartment" <?php echo $property_type === 'apartment' ? 'selected' : ''; ?>>Apartment</option>
                        <option value="house" <?php echo $property_type === 'house' ? 'selected' : ''; ?>>House</option>
                        <option value="villa" <?php echo $property_type === 'villa' ? 'selected' : ''; ?>>Villa</option>
                        <option value="studio" <?php echo $property_type === 'studio' ? 'selected' : ''; ?>>Studio</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Featured Houses Section -->
<section class="container">
    <div style="text-align: center; margin: 50px 0 30px;">
        <h2>
            <?php if (!empty($search_location) || !empty($max_price) || !empty($property_type)): ?>
                Search Results
            <?php else: ?>
                Featured Properties
            <?php endif; ?>
        </h2>
        <p style="color: #666;">
            <?php if (count($houses) > 0): ?>
                Found <?php echo count($houses); ?> properties
            <?php else: ?>
                No properties found matching your criteria
            <?php endif; ?>
        </p>
    </div>

    <?php if (count($houses) > 0): ?>
        <div class="houses-grid">
            <?php foreach ($houses as $house): ?>
                <div class="house-card">
                    <img src="<?php echo !empty($house['image_path']) ? 'uploads/' . $house['image_path'] : 'assets/images/default-house.jpg'; ?>" 
                         alt="<?php echo htmlspecialchars($house['title']); ?>" class="house-image">
                    
                    <div class="house-content">
                        <h3 class="house-title"><?php echo htmlspecialchars($house['title']); ?></h3>
                        
                        <div class="house-location">
                            <i class="fas fa-map-marker-alt"></i>
                            <?php echo htmlspecialchars($house['location']); ?>
                        </div>
                        
                        <div class="house-price">
                            <?php echo formatPrice($house['price']); ?><span class="currency">/month</span>
                        </div>
                        
                        <div class="house-features">
                            <span><i class="fas fa-bed"></i> <?php echo $house['bedrooms']; ?> Beds</span>
                            <span><i class="fas fa-bath"></i> <?php echo $house['bathrooms']; ?> Baths</span>
                            <?php if ($house['area_sqft']): ?>
                                <span><i class="fas fa-ruler-combined"></i> <?php echo $house['area_sqft']; ?> sqft</span>
                            <?php endif; ?>
                        </div>
                        
                        <div class="house-description">
                            <?php echo htmlspecialchars(substr($house['description'], 0, 100)) . '...'; ?>
                        </div>
                        
                        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                            <a href="house-details.php?id=<?php echo $house['id']; ?>" class="btn btn-primary">
                                View Details
                            </a>
                            <?php if (isLoggedIn() && getUserRole() === 'tenant'): ?>
                                <a href="contact-landlord.php?house_id=<?php echo $house['id']; ?>" class="btn btn-secondary">
                                    Contact
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div style="text-align: center; padding: 50px; background: white; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <i class="fas fa-home" style="font-size: 4rem; color: #ddd; margin-bottom: 20px;"></i>
            <h3>No Properties Found</h3>
            <p>Try adjusting your search criteria or <a href="index.php">browse all properties</a></p>
            
            <?php if (!isLoggedIn()): ?>
                <div style="margin-top: 30px;">
                    <p>Are you a landlord? <a href="register.php" class="btn btn-primary">List Your Property</a></p>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

<!-- Call to Action Section -->
<?php if (!isLoggedIn()): ?>
<section style="background: #2c3e50; color: white; padding: 50px 0; margin-top: 50px;">
    <div class="container" style="text-align: center;">
        <h2>Ready to Find Your Next Home?</h2>
        <p style="font-size: 1.2rem; margin-bottom: 30px;">Join thousands of satisfied tenants and landlords</p>
        
        <div style="display: flex; justify-content: center; gap: 20px; flex-wrap: wrap;">
            <a href="register.php?role=tenant" class="btn btn-primary">Find a Home</a>
            <a href="register.php?role=landlord" class="btn btn-secondary">List Your Property</a>
        </div>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>