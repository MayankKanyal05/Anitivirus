<?php
$page_title = "Match Items - Admin Panel";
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
$message = '';
$messageType = '';

// Handle matching action
if ($_POST['action'] ?? '' === 'run_matching') {
    $result = $itemManager->matchItems();
    $message = $result['message'];
    $messageType = $result['success'] ? 'success' : 'error';
    
    if ($result['success'] && isset($result['matches'])) {
        $message .= " Found " . count($result['matches']) . " potential matches.";
    }
}

// Get existing matches
$matches = $itemManager->getMatches();
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-link"></i> Match Items</h1>
        <p>Run the matching algorithm to find potential matches between lost and found items.</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="matching-section">
        <div class="matching-controls">
            <h2>Run Matching Algorithm</h2>
            <p>The matching algorithm will compare lost and found items based on name similarity and location proximity.</p>
            
            <form method="POST" action="">
                <input type="hidden" name="action" value="run_matching">
                <button type="submit" class="btn btn-warning" onclick="return confirm('This will run the matching algorithm. Continue?')">
                    <i class="fas fa-magic"></i> Run Matching Algorithm
                </button>
            </form>
        </div>

        <div class="matches-section">
            <h2>Existing Matches (<?php echo count($matches); ?>)</h2>
            
            <?php if (empty($matches)): ?>
                <div class="empty-state">
                    <i class="fas fa-link"></i>
                    <h3>No matches found</h3>
                    <p>Run the matching algorithm to find potential matches between lost and found items.</p>
                </div>
            <?php else: ?>
                <div class="matches-grid">
                    <?php foreach ($matches as $match): ?>
                        <div class="card match-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <h5 class="card-title">
                                        <i class="fas fa-link"></i> Potential Match
                                    </h5>
                                    <span class="badge badge-<?php echo strtolower($match['match_status']); ?>">
                                        <?php echo $match['match_status']; ?>
                                    </span>
                                </div>
                                
                                <div class="match-details">
                                    <div class="match-item lost-item">
                                        <h6 class="text-danger"><i class="fas fa-exclamation-triangle"></i> Lost Item</h6>
                                        <div class="item-info">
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
                                    
                                    <div class="match-arrow">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                    
                                    <div class="match-item found-item">
                                        <h6 class="text-success"><i class="fas fa-hand-holding"></i> Found Item</h6>
                                        <div class="item-info">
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
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include '../include/footer.php'; ?>