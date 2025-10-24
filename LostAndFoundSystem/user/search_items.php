<?php
$page_title = "Search Items - Lost & Found System";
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
$searchResults = [];
$searchTerm = '';

// Handle search
if ($_POST['search'] ?? '') {
    $searchTerm = $_POST['search_term'] ?? '';
    if (!empty($searchTerm)) {
        $searchResults = $itemManager->searchItems($searchTerm);
    }
}
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-search"></i> Search Items</h1>
        <p>Search through lost and found items to find matches.</p>
    </div>

    <div class="search-container">
        <form method="POST" action="" class="search-form">
            <div class="search-box">
                <input type="text" name="search_term" placeholder="Search by item name, location, or description..." value="<?php echo htmlspecialchars($searchTerm); ?>" required>
                <button type="submit" name="search">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <?php if (!empty($searchResults)): ?>
        <div class="search-results">
            <h2>Search Results (<?php echo count($searchResults); ?> items found)</h2>
            <div class="items-grid">
                <?php foreach ($searchResults as $item): ?>
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <span class="badge badge-<?php echo $item['item_type'] === 'lost' ? 'lost' : 'found'; ?>">
                                    <?php echo ucfirst($item['item_type']); ?>
                                </span>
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
                                    <strong>Date:</strong> <?php echo $item['date']; ?>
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
        </div>
    <?php elseif ($_POST['search'] ?? ''): ?>
        <div class="empty-state">
            <i class="fas fa-search"></i>
            <h3>No items found</h3>
            <p>Try different search terms or check back later.</p>
        </div>
    <?php else: ?>
        <div class="search-help">
            <h3>Search Tips</h3>
            <ul>
                <li>Search by item name (e.g., "iPhone", "wallet", "keys")</li>
                <li>Search by location (e.g., "library", "parking lot", "cafeteria")</li>
                <li>Search by description keywords</li>
                <li>Use partial words for broader results</li>
            </ul>
        </div>
    <?php endif; ?>
</div>

<?php include '../include/footer.php'; ?>