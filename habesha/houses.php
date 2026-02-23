<?php
/**
 * Browse Houses Page
 * Shows all available houses with filters
 */
$pageTitle = "Browse Houses";
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/db.php';

$pdo = getDB();

// Get filter parameters
$locationFilter = $_GET['location'] ?? '';
$minPrice = $_GET['min_price'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$searchQuery = $_GET['search'] ?? '';

// Build query
$where = [];
$params = [];

if (!empty($locationFilter)) {
    $where[] = "h.location LIKE ?";
    $params[] = "%$locationFilter%";
}

if (!empty($minPrice) && is_numeric($minPrice)) {
    $where[] = "h.price_etb >= ?";
    $params[] = $minPrice;
}

if (!empty($maxPrice) && is_numeric($maxPrice)) {
    $where[] = "h.price_etb <= ?";
    $params[] = $maxPrice;
}

if (!empty($searchQuery)) {
    $where[] = "(h.title LIKE ? OR h.description LIKE ?)";
    $params[] = "%$searchQuery%";
    $params[] = "%$searchQuery%";
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Get all unique locations for filter dropdown
$locations = $pdo->query("SELECT DISTINCT location FROM houses ORDER BY location")->fetchAll(PDO::FETCH_COLUMN);

// Get houses
$sql = "
    SELECT h.*, u.full_name as landlord_name, u.email as landlord_email
    FROM houses h 
    JOIN users u ON h.landlord_id = u.id 
    $whereClause
    ORDER BY h.created_at DESC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$houses = $stmt->fetchAll();
?>

<div class="container">
    <div class="page-header">
        <h1>Browse Available Houses</h1>
        <p>Find your perfect home</p>
    </div>

    <!-- Filters -->
    <div class="filters-section">
        <form method="GET" action="" class="filters-form">
            <div class="filter-group">
                <label for="search">Search</label>
                <input type="text" id="search" name="search" 
                       value="<?php echo htmlspecialchars($searchQuery); ?>"
                       placeholder="Search by title or description...">
            </div>
            
            <div class="filter-group">
                <label for="location">Location</label>
                <select id="location" name="location">
                    <option value="">All Locations</option>
                    <?php foreach ($locations as $loc): ?>
                        <option value="<?php echo htmlspecialchars($loc); ?>" 
                                <?php echo $locationFilter === $loc ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($loc); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <div class="filter-group">
                <label for="min_price">Min Price (ETB)</label>
                <input type="number" id="min_price" name="min_price" min="0" step="100"
                       value="<?php echo htmlspecialchars($minPrice); ?>"
                       placeholder="0">
            </div>
            
            <div class="filter-group">
                <label for="max_price">Max Price (ETB)</label>
                <input type="number" id="max_price" name="max_price" min="0" step="100"
                       value="<?php echo htmlspecialchars($maxPrice); ?>"
                       placeholder="No limit">
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Apply Filters</button>
                <a href="/habesha/houses.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>

    <!-- Results -->
    <div class="results-info">
        <p>Found <strong><?php echo count($houses); ?></strong> house(s)</p>
    </div>

    <?php if (empty($houses)): ?>
        <div class="no-results">
            <p>No houses found matching your criteria. Try adjusting your filters.</p>
        </div>
    <?php else: ?>
        <div class="houses-grid">
            <?php foreach ($houses as $house): ?>
                <div class="house-card">
                    <?php if ($house['image']): ?>
                        <div class="house-image">
                            <img src="/habesha/assets/images/<?php echo htmlspecialchars($house['image']); ?>" 
                                 alt="<?php echo htmlspecialchars($house['title']); ?>">
                        </div>
                    <?php else: ?>
                        <div class="house-image placeholder">
                            <span>No Image</span>
                        </div>
                    <?php endif; ?>
                    <div class="house-info">
                        <h3><?php echo htmlspecialchars($house['title']); ?></h3>
                        <p class="house-location">📍 <?php echo htmlspecialchars($house['location']); ?></p>
                        <p class="house-price">ETB <?php echo number_format($house['price_etb'], 2); ?> / month</p>
                        <p class="house-rooms">🛏️ <?php echo $house['rooms']; ?> Room(s)</p>
                        <p class="house-landlord">👤 <?php echo htmlspecialchars($house['landlord_name']); ?></p>
                        <p class="house-description"><?php echo htmlspecialchars(substr($house['description'], 0, 100)); ?>...</p>
                        <a href="/habesha/house-details.php?id=<?php echo $house['id']; ?>" class="btn btn-sm">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

