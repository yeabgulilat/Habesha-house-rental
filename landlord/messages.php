<?php
require_once '../includes/config.php';

// Check if user is logged in and is a landlord
if (!isLoggedIn() || getUserRole() !== 'landlord') {
    header('Location: ../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get all messages for this landlord's properties
$stmt = $pdo->prepare("
    SELECT c.*, h.title as house_title, h.location, u.full_name as tenant_name, u.email as tenant_email, u.phone as tenant_phone
    FROM contacts c
    JOIN houses h ON c.house_id = h.id
    JOIN users u ON c.tenant_id = u.id
    WHERE h.landlord_id = ?
    ORDER BY c.created_at DESC
");
$stmt->execute([$user_id]);
$messages = $stmt->fetchAll();

// Mark message as read if requested
if (isset($_GET['mark_read']) && is_numeric($_GET['mark_read'])) {
    $message_id = $_GET['mark_read'];
    $stmt = $pdo->prepare("
        UPDATE contacts c
        JOIN houses h ON c.house_id = h.id
        SET c.status = 'responded'
        WHERE c.id = ? AND h.landlord_id = ?
    ");
    $stmt->execute([$message_id, $user_id]);
    header('Location: messages.php');
    exit();
}

$page_title = 'All Messages';
include '../includes/header.php';
?>

<div class="container" style="margin-top: 30px;">
    <div class="page-header">
        <h1><i class="fas fa-envelope"></i> All Messages</h1>
        <a href="dashboard.php" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Back to Dashboard
        </a>
    </div>

    <?php if (empty($messages)): ?>
        <div class="empty-state">
            <div class="empty-icon">
                <i class="fas fa-envelope-open"></i>
            </div>
            <h3>No Messages Yet</h3>
            <p>You haven't received any messages from tenants yet. When tenants contact you about your properties, their messages will appear here.</p>
            <a href="add-house.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Your First Property
            </a>
        </div>
    <?php else: ?>
        <div class="messages-container">
            <div class="messages-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($messages); ?></div>
                    <div class="stat-label">Total Messages</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count(array_filter($messages, function($m) { return $m['status'] === 'pending'; })); ?></div>
                    <div class="stat-label">Unread Messages</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count(array_unique(array_column($messages, 'tenant_id'))); ?></div>
                    <div class="stat-label">Unique Contacts</div>
                </div>
            </div>

            <div class="messages-list">
                <?php foreach ($messages as $message): ?>
                    <div class="message-card <?php echo $message['status'] === 'pending' ? 'unread' : ''; ?>">
                        <div class="message-header">
                            <div class="message-info">
                                <h4><?php echo htmlspecialchars($message['tenant_name']); ?></h4>
                                <p class="property-info">
                                    <i class="fas fa-home"></i> 
                                    <?php echo htmlspecialchars($message['house_title']); ?> - <?php echo htmlspecialchars($message['location']); ?>
                                </p>
                            </div>
                            <div class="message-meta">
                                <span class="message-date">
                                    <i class="fas fa-clock"></i>
                                    <?php echo date('M j, Y g:i A', strtotime($message['created_at'])); ?>
                                </span>
                                <?php if ($message['status'] === 'pending'): ?>
                                    <span class="unread-badge">New</span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="message-content">
                            <p><?php echo nl2br(htmlspecialchars($message['message'])); ?></p>
                        </div>

                        <div class="message-actions">
                            <div class="contact-info">
                                <a href="mailto:<?php echo $message['tenant_email']; ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-envelope"></i> Email
                                </a>
                                <?php if ($message['tenant_phone']): ?>
                                    <a href="tel:<?php echo $message['tenant_phone']; ?>" class="btn btn-success btn-sm">
                                        <i class="fas fa-phone"></i> Call
                                    </a>
                                <?php endif; ?>
                            </div>
                            
                            <?php if ($message['status'] === 'pending'): ?>
                                <a href="?mark_read=<?php echo $message['id']; ?>" class="btn btn-secondary btn-sm">
                                    <i class="fas fa-check"></i> Mark as Read
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
.empty-state {
    text-align: center;
    padding: 60px 20px;
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.empty-icon {
    font-size: 4rem;
    color: #ddd;
    margin-bottom: 20px;
}

.messages-stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    text-align: center;
}

.stat-number {
    font-size: 2.5rem;
    font-weight: bold;
    color: var(--primary-color);
    margin-bottom: 5px;
}

.stat-label {
    color: #666;
    font-size: 0.9rem;
}

.messages-list {
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.message-card {
    background: white;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    padding: 25px;
    border-left: 4px solid #e9ecef;
    transition: all 0.3s ease;
}

.message-card.unread {
    border-left-color: var(--primary-color);
    background: #f8f9ff;
}

.message-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 15px;
}

.message-info h4 {
    margin: 0 0 5px 0;
    color: #333;
}

.property-info {
    margin: 0;
    color: #666;
    font-size: 0.9rem;
}

.message-meta {
    text-align: right;
}

.message-date {
    color: #666;
    font-size: 0.85rem;
}

.unread-badge {
    background: var(--primary-color);
    color: white;
    padding: 3px 8px;
    border-radius: 12px;
    font-size: 0.75rem;
    margin-left: 10px;
}

.message-content {
    margin: 15px 0;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 5px;
    border-left: 3px solid var(--primary-color);
}

.message-content p {
    margin: 0;
    line-height: 1.6;
}

.message-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    padding-top: 15px;
    border-top: 1px solid #eee;
}

.contact-info {
    display: flex;
    gap: 10px;
}

@media (max-width: 768px) {
    .message-header {
        flex-direction: column;
        gap: 10px;
    }
    
    .message-actions {
        flex-direction: column;
        gap: 15px;
        align-items: stretch;
    }
    
    .contact-info {
        justify-content: center;
    }
}
</style>

<?php include '../includes/footer.php'; ?>