<?php
require_once 'includes/auth.php';
require_once 'includes/item_manager.php';

$auth = new Auth();
$itemManager = new ItemManager();

// Check if user is logged in and is admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    header('Location: index.php');
    exit;
}

$user = $auth->getCurrentUser();
$message = '';
$messageType = '';

// Handle admin actions
if ($_POST['action'] ?? '' === 'approve') {
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    
    if ($type && $id) {
        $result = $itemManager->approveItem($type, $id);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'error';
    }
}

if ($_POST['action'] ?? '' === 'reject') {
    $type = $_POST['type'] ?? '';
    $id = $_POST['id'] ?? '';
    
    if ($type && $id) {
        $result = $itemManager->rejectItem($type, $id);
        $message = $result['message'];
        $messageType = $result['success'] ? 'success' : 'error';
    }
}

if ($_POST['action'] ?? '' === 'match') {
    $result = $itemManager->matchItems();
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
    
    if ($result['success'] && isset($result['matches'])) {
        $message .= " Found " . count($result['matches']) . " potential matches.";
    }
}

// Get data for dashboard
$pendingLostItems = $itemManager->getPendingLostItems();
$pendingFoundItems = $itemManager->getPendingFoundItems();
$matches = $itemManager->getMatches();
$statistics = $itemManager->getStatistics();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Lost & Found System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
                <p>Welcome, <?php echo htmlspecialchars($user['name']); ?>! Manage the Lost & Found system</p>
            </div>
            
            <div class="dashboard-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" onclick="showSection('pending-lost')">
                            <i class="fas fa-exclamation-triangle"></i>
                            Pending Lost Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('pending-found')">
                            <i class="fas fa-hand-holding"></i>
                            Pending Found Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('matches')">
                            <i class="fas fa-link"></i>
                            Item Matches
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('statistics')">
                            <i class="fas fa-chart-bar"></i>
                            Statistics
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="index.php?action=logout" class="nav-link">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="content">
                <?php if ($message): ?>
                    <div class="message <?php echo $messageType; ?>">
                        <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <!-- Pending Lost Items Section -->
                <div id="pending-lost" class="section active">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-exclamation-triangle"></i> Pending Lost Items (<?php echo count($pendingLostItems); ?>)</h2>
                        <button class="btn btn-primary" onclick="loadItems('lost', 'Pending')">
                            <i class="fas fa-sync"></i> Refresh
                        </button>
                    </div>
                    
                    <div id="lostItems">
                        <?php if (empty($pendingLostItems)): ?>
                            <div class="empty-state">
                                <i class="fas fa-check-circle"></i>
                                <h3>No pending lost items</h3>
                                <p>All lost items have been reviewed.</p>
                            </div>
                        <?php else: ?>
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
                                            <button class="btn btn-success btn-sm" onclick="approveItem('lost', <?php echo $item['id']; ?>)">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="rejectItem('lost', <?php echo $item['id']; ?>)">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Pending Found Items Section -->
                <div id="pending-found" class="section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-hand-holding"></i> Pending Found Items (<?php echo count($pendingFoundItems); ?>)</h2>
                        <button class="btn btn-primary" onclick="loadItems('found', 'Pending')">
                            <i class="fas fa-sync"></i> Refresh
                        </button>
                    </div>
                    
                    <div id="foundItems">
                        <?php if (empty($pendingFoundItems)): ?>
                            <div class="empty-state">
                                <i class="fas fa-check-circle"></i>
                                <h3>No pending found items</h3>
                                <p>All found items have been reviewed.</p>
                            </div>
                        <?php else: ?>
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
                                            <button class="btn btn-success btn-sm" onclick="approveItem('found', <?php echo $item['id']; ?>)">
                                                <i class="fas fa-check"></i> Approve
                                            </button>
                                            <button class="btn btn-danger btn-sm" onclick="rejectItem('found', <?php echo $item['id']; ?>)">
                                                <i class="fas fa-times"></i> Reject
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Matches Section -->
                <div id="matches" class="section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-link"></i> Item Matches (<?php echo count($matches); ?>)</h2>
                        <button class="btn btn-warning" onclick="runMatching()">
                            <i class="fas fa-magic"></i> Run Matching Algorithm
                        </button>
                    </div>
                    
                    <div id="matchesList">
                        <?php if (empty($matches)): ?>
                            <div class="empty-state">
                                <i class="fas fa-link"></i>
                                <h3>No matches found</h3>
                                <p>Run the matching algorithm to find potential matches between lost and found items.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($matches as $match): ?>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title">
                                                <i class="fas fa-link"></i> Potential Match
                                            </h5>
                                            <span class="badge badge-<?php echo strtolower($match['match_status']); ?>">
                                                <?php echo $match['match_status']; ?>
                                            </span>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <h6 class="text-danger"><i class="fas fa-exclamation-triangle"></i> Lost Item</h6>
                                                <div class="item-details">
                                                    <div class="detail-item">
                                                        <strong>Name:</strong> <?php echo htmlspecialchars($match['lost_item_name']); ?>
                                                    </div>
                                                    <div class="detail-item">
                                                        <strong>Location:</strong> <?php echo htmlspecialchars($match['lost_location']); ?>
                                                    </div>
                                                    <div class="detail-item">
                                                        <strong>Reported by:</strong> <?php echo htmlspecialchars($match['lost_user_name']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-success"><i class="fas fa-hand-holding"></i> Found Item</h6>
                                                <div class="item-details">
                                                    <div class="detail-item">
                                                        <strong>Name:</strong> <?php echo htmlspecialchars($match['found_item_name']); ?>
                                                    </div>
                                                    <div class="detail-item">
                                                        <strong>Location:</strong> <?php echo htmlspecialchars($match['found_location']); ?>
                                                    </div>
                                                    <div class="detail-item">
                                                        <strong>Reported by:</strong> <?php echo htmlspecialchars($match['found_user_name']); ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="action-buttons mt-3">
                                            <button class="btn btn-success btn-sm">
                                                <i class="fas fa-check"></i> Confirm Match
                                            </button>
                                            <button class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i> Reject Match
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Statistics Section -->
                <div id="statistics" class="section">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h2><i class="fas fa-chart-bar"></i> System Statistics</h2>
                        <button class="btn btn-primary" onclick="loadStatistics()">
                            <i class="fas fa-sync"></i> Refresh
                        </button>
                    </div>
                    
                    <div id="statistics">
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['total_lost']; ?></div>
                                <div class="stat-label">Total Lost Items</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['total_found']; ?></div>
                                <div class="stat-label">Total Found Items</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['pending_lost']; ?></div>
                                <div class="stat-label">Pending Lost Items</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['pending_found']; ?></div>
                                <div class="stat-label">Pending Found Items</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['approved_lost']; ?></div>
                                <div class="stat-label">Approved Lost Items</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['approved_found']; ?></div>
                                <div class="stat-label">Approved Found Items</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['total_matches']; ?></div>
                                <div class="stat-label">Total Matches</div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-number"><?php echo $statistics['recent_lost'] + $statistics['recent_found']; ?></div>
                                <div class="stat-label">Recent Reports (7 days)</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>