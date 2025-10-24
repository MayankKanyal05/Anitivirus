<?php
$page_title = "Admin Dashboard - Lost & Found System";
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

// Get data for dashboard
$pendingLostItems = $itemManager->getPendingLostItems();
$pendingFoundItems = $itemManager->getPendingFoundItems();
$matches = $itemManager->getMatches();
$statistics = $itemManager->getStatistics();
?>

<div class="container">
    <div class="dashboard">
        <div class="dashboard-header">
            <h1><i class="fas fa-crown"></i> Admin Dashboard</h1>
            <p>Welcome, <?php echo htmlspecialchars($user['name']); ?>! Manage the Lost & Found system</p>
        </div>
        
        <div class="dashboard-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="view_pending.php" class="nav-link">
                        <i class="fas fa-exclamation-triangle"></i>
                        Pending Items
                    </a>
                </li>
                <li class="nav-item">
                    <a href="approve_reject.php" class="nav-link">
                        <i class="fas fa-check-circle"></i>
                        Approve/Reject
                    </a>
                </li>
                <li class="nav-item">
                    <a href="match_items.php" class="nav-link">
                        <i class="fas fa-link"></i>
                        Match Items
                    </a>
                </li>
            </ul>
        </div>
        
        <div class="content">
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
                    <div class="stat-number"><?php echo $statistics['total_matches']; ?></div>
                    <div class="stat-label">Total Matches</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $statistics['recent_lost'] + $statistics['recent_found']; ?></div>
                    <div class="stat-label">Recent Reports (7 days)</div>
                </div>
            </div>

            <div class="dashboard-sections">
                <div class="section">
                    <h2>Recent Pending Items</h2>
                    <div class="items-preview">
                        <?php foreach (array_slice($pendingLostItems, 0, 3) as $item): ?>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                    <p class="card-text">Lost on <?php echo $item['date_lost']; ?></p>
                                    <span class="badge badge-pending">Pending</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        
                        <?php foreach (array_slice($pendingFoundItems, 0, 3) as $item): ?>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                    <p class="card-text">Found on <?php echo $item['date_found']; ?></p>
                                    <span class="badge badge-pending">Pending</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="section">
                    <h2>Recent Matches</h2>
                    <div class="items-preview">
                        <?php foreach (array_slice($matches, 0, 3) as $match): ?>
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title">
                                        <i class="fas fa-link"></i> Potential Match
                                    </h5>
                                    <p class="card-text">
                                        Lost: <?php echo htmlspecialchars($match['lost_item_name']); ?><br>
                                        Found: <?php echo htmlspecialchars($match['found_item_name']); ?>
                                    </p>
                                    <span class="badge badge-match"><?php echo $match['match_status']; ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../include/footer.php'; ?>