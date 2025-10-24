<?php
$page_title = "View Items - Lost & Found System";
include '../include/header.php';
include '../include/navbar.php';

require_once '../config/db.php';

$auth = new Auth();
$itemManager = new ItemManager();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$user = $auth->getCurrentUser();

// Get all approved items
$lostItems = $itemManager->getLostItems('Approved');
$foundItems = $itemManager->getFoundItems('Approved');

$activeTab = $_GET['tab'] ?? 'lost';
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-search"></i> View Items</h1>
        <p>Browse through all approved lost and found items.</p>
    </div>

    <div class="tabs">
        <button class="tab-btn <?php echo $activeTab === 'lost' ? 'active' : ''; ?>" onclick="showTab('lost')">
            <i class="fas fa-exclamation-triangle"></i> Lost Items (<?php echo count($lostItems); ?>)
        </button>
        <button class="tab-btn <?php echo $activeTab === 'found' ? 'active' : ''; ?>" onclick="showTab('found')">
            <i class="fas fa-hand-holding"></i> Found Items (<?php echo count($foundItems); ?>)
        </button>
    </div>

    <!-- Lost Items Tab -->
    <div id="lost-tab" class="tab-content <?php echo $activeTab === 'lost' ? 'active' : ''; ?>">
        <h2>Lost Items</h2>
        <?php if (empty($lostItems)): ?>
            <div class="empty-state">
                <i class="fas fa-search"></i>
                <h3>No lost items found</h3>
                <p>No lost items have been reported yet.</p>
            </div>
        <?php else: ?>
            <div class="items-grid">
                <?php foreach ($lostItems as $item): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <span class="badge badge-lost">Lost</span>
                            </div>
                            
                            <?php if ($item['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-image" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <?php endif; ?>
                            
                            <div class="item-details">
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
                                    <i class="fas fa-user"></i>
                                    <strong>Reported by:</strong> <?php echo htmlspecialchars($item['user_name']); ?>
                                </div>
                            </div>
                            
                            <?php if ($item['description']): ?>
                                <p class="mt-3"><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Found Items Tab -->
    <div id="found-tab" class="tab-content <?php echo $activeTab === 'found' ? 'active' : ''; ?>">
        <h2>Found Items</h2>
        <?php if (empty($foundItems)): ?>
            <div class="empty-state">
                <i class="fas fa-gift"></i>
                <h3>No found items</h3>
                <p>No found items have been reported yet.</p>
            </div>
        <?php else: ?>
            <div class="items-grid">
                <?php foreach ($foundItems as $item): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <span class="badge badge-found">Found</span>
                            </div>
                            
                            <?php if ($item['image_path']): ?>
                                <img src="<?php echo htmlspecialchars($item['image_path']); ?>" class="card-image" alt="<?php echo htmlspecialchars($item['item_name']); ?>">
                            <?php endif; ?>
                            
                            <div class="item-details">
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
                                    <i class="fas fa-user"></i>
                                    <strong>Reported by:</strong> <?php echo htmlspecialchars($item['user_name']); ?>
                                </div>
                            </div>
                            
                            <?php if ($item['description']): ?>
                                <p class="mt-3"><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../include/footer.php'; ?>