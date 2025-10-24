<?php
$page_title = "View Pending Items - Admin Panel";
include '../include/header.php';
include '../include/navbar.php';

require_once '../config/db.php';

$auth = new Auth();
$itemManager = new ItemManager();

// Check if user is logged in and is admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: ../index.php');
    exit;
}

$user = $auth->getCurrentUser();

// Get pending items
$pendingLostItems = $itemManager->getPendingLostItems();
$pendingFoundItems = $itemManager->getPendingFoundItems();

$activeTab = $_GET['tab'] ?? 'lost';
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-exclamation-triangle"></i> View Pending Items</h1>
        <p>Review and manage pending lost and found items.</p>
    </div>

    <div class="tabs">
        <button class="tab-btn <?php echo $activeTab === 'lost' ? 'active' : ''; ?>" onclick="showTab('lost')">
            <i class="fas fa-exclamation-triangle"></i> Pending Lost Items (<?php echo count($pendingLostItems); ?>)
        </button>
        <button class="tab-btn <?php echo $activeTab === 'found' ? 'active' : ''; ?>" onclick="showTab('found')">
            <i class="fas fa-hand-holding"></i> Pending Found Items (<?php echo count($pendingFoundItems); ?>)
        </button>
    </div>

    <!-- Pending Lost Items Tab -->
    <div id="lost-tab" class="tab-content <?php echo $activeTab === 'lost' ? 'active' : ''; ?>">
        <h2>Pending Lost Items</h2>
        <?php if (empty($pendingLostItems)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <h3>No pending lost items</h3>
                <p>All lost items have been reviewed.</p>
            </div>
        <?php else: ?>
            <div class="items-grid">
                <?php foreach ($pendingLostItems as $item): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <span class="badge badge-pending"><?php echo $item['status']; ?></span>
                            </div>
                            
                            <?php if ($item['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-image" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <?php endif; ?>
                            
                            <div class="item-details">
                                <div class="detail-item">
                                    <i class="fas fa-user"></i>
                                    <strong>Reported by:</strong> <?php echo htmlspecialchars($item['user_name']); ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-tag"></i>
                                    <strong>Category:</strong> <?php echo htmlspecialchars($item['category'] ?: 'Not specified'); ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <strong>Location:</strong> <?php echo htmlspecialchars($item['location']); ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <strong>Date Lost:</strong> <?php echo $item['date_lost']; ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <strong>Reported:</strong> <?php echo date('M j, Y g:i A', strtotime($item['created_at'])); ?>
                                </div>
                            </div>
                            
                            <?php if ($item['description']): ?>
                                <p class="mt-3"><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
                            <?php endif; ?>
                            
                            <div class="action-buttons">
                                <a href="approve_reject.php?type=lost&id=<?php echo $item['id']; ?>&action=approve" class="btn btn-success btn-sm">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                                <a href="approve_reject.php?type=lost&id=<?php echo $item['id']; ?>&action=reject" class="btn btn-danger btn-sm">
                                    <i class="fas fa-times"></i> Reject
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pending Found Items Tab -->
    <div id="found-tab" class="tab-content <?php echo $activeTab === 'found' ? 'active' : ''; ?>">
        <h2>Pending Found Items</h2>
        <?php if (empty($pendingFoundItems)): ?>
            <div class="empty-state">
                <i class="fas fa-check-circle"></i>
                <h3>No pending found items</h3>
                <p>All found items have been reviewed.</p>
            </div>
        <?php else: ?>
            <div class="items-grid">
                <?php foreach ($pendingFoundItems as $item): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <span class="badge badge-pending"><?php echo $item['status']; ?></span>
                            </div>
                            
                            <?php if ($item['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-image" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <?php endif; ?>
                            
                            <div class="item-details">
                                <div class="detail-item">
                                    <i class="fas fa-user"></i>
                                    <strong>Reported by:</strong> <?php echo htmlspecialchars($item['user_name']); ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-tag"></i>
                                    <strong>Category:</strong> <?php echo htmlspecialchars($item['category'] ?: 'Not specified'); ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-map-marker-alt"></i>
                                    <strong>Location:</strong> <?php echo htmlspecialchars($item['location']); ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-calendar"></i>
                                    <strong>Date Found:</strong> <?php echo $item['date_found']; ?>
                                </div>
                                <div class="detail-item">
                                    <i class="fas fa-clock"></i>
                                    <strong>Reported:</strong> <?php echo date('M j, Y g:i A', strtotime($item['created_at'])); ?>
                                </div>
                            </div>
                            
                            <?php if ($item['description']): ?>
                                <p class="mt-3"><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
                            <?php endif; ?>
                            
                            <div class="action-buttons">
                                <a href="approve_reject.php?type=found&id=<?php echo $item['id']; ?>&action=approve" class="btn btn-success btn-sm">
                                    <i class="fas fa-check"></i> Approve
                                </a>
                                <a href="approve_reject.php?type=found&id=<?php echo $item['id']; ?>&action=reject" class="btn btn-danger btn-sm">
                                    <i class="fas fa-times"></i> Reject
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../include/footer.php'; ?>