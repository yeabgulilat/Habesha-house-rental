<?php
require_once '../includes/config.php';

// Check if user is logged in and is a tenant
if (!isLoggedIn() || getUserRole() !== 'tenant') {
    header('Location: ../login.php');
    exit();
}

$page_title = 'My Account';

$tenant_id = $_SESSION['user_id'];

// Get tenant's sent messages
$messages_sql = "SELECT c.*, h.title as house_title, h.price, h.location, u.full_name as landlord_name 
                FROM contacts c 
                JOIN houses h ON c.house_id = h.id 
                JOIN users u ON c.landlord_id = u.id 
                WHERE c.tenant_id = ? 
                ORDER BY c.created_at DESC";
$stmt = $pdo->prepare($messages_sql);
$stmt->execute([$tenant_id]);
$messages = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>
        <p>Find your perfect home and manage your rental inquiries</p>
    </div>

    <!-- Quick Actions -->
    <div style="background: white; padding: 25px; border-radius: 8px; box-shadow: 0 3px 8px rgba(0,0,0,0.1); margin-bottom: 25px;">
        <h3 style="margin-bottom: 15px; color: #2c5530;">Quick Actions</h3>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            <a href="../index.php" class="btn btn-primary">
                <i class="fas fa-search"></i> Search Properties
            </a>
            <a href="../index.php?location=Bole" class="btn btn-secondary">
                <i class="fas fa-map-marker-alt"></i> Browse Bole Area
            </a>
            <a href="../index.php?max_price=20000" class="btn btn-success">
                <i class="fas fa-money-bill"></i> Under 20,000 ETB
            </a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr; gap: 25px;">
        
        <!-- My Messages -->
        <div class="table-container">
            <div style="padding: 20px; border-bottom: 1px solid #eee;">
                <h3 style="color: #2c5530;">My Property Inquiries</h3>
                <p style="color: #666; margin: 5px 0;">Messages you sent to landlords</p>
            </div>
            
            <?php if (count($messages) > 0): ?>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Property</th>
                            <th>Landlord</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td>
                                    <strong><?php echo htmlspecialchars($message['house_title']); ?></strong><br>
                                    <small style="color: #666;">
                                        <?php echo htmlspecialchars($message['location']); ?> - 
                                        <?php echo formatPrice($message['price']); ?>
                                    </small>
                                </td>
                                <td><?php echo htmlspecialchars($message['landlord_name']); ?></td>
                                <td>
                                    <div style="max-width: 200px;">
                                        <?php echo htmlspecialchars(substr($message['message'], 0, 80)) . '...'; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ($message['status'] === 'pending'): ?>
                                        <span style="color: #ffc107;">Pending</span>
                                    <?php elseif ($message['status'] === 'responded'): ?>
                                        <span style="color: #28a745;">Responded</span>
                                    <?php else: ?>
                                        <span style="color: #6c757d;">Closed</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php echo date('M j, Y', strtotime($message['created_at'])); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div style="padding: 50px; text-align: center;">
                    <i class="fas fa-envelope" style="font-size: 4em; color: #ddd; margin-bottom: 20px;"></i>
                    <h4>No Messages Yet</h4>
                    <p style="color: #666; margin-bottom: 25px;">
                        You haven't contacted any landlords yet. Start browsing properties to find your perfect home!
                    </p>
                    <a href="../index.php" class="btn btn-primary">
                        <i class="fas fa-search"></i> Browse Properties
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Search Tips -->
    <div style="background: #f0f8ff; border: 1px solid #b3d9ff; padding: 25px; border-radius: 8px; margin-top: 25px;">
        <h4 style="color: #0056b3; margin-bottom: 15px;">
            <i class="fas fa-info-circle"></i> Tips for Finding Your Perfect Home:
        </h4>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; color: #0056b3;">
            <div>
                <strong>Search Smart:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li>Use specific area names</li>
                    <li>Set realistic price ranges</li>
                    <li>Consider transport links</li>
                </ul>
            </div>
            <div>
                <strong>Contact Landlords:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li>Be polite and professional</li>
                    <li>Ask about viewing times</li>
                    <li>Mention your budget clearly</li>
                </ul>
            </div>
            <div>
                <strong>Before Renting:</strong>
                <ul style="margin-left: 20px; margin-top: 5px;">
                    <li>Visit the property in person</li>
                    <li>Check water and electricity</li>
                    <li>Ask about deposit terms</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>