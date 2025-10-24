<?php
$page_title = "User Dashboard - Lost & Found System";
include '../include/header.php';
include '../include/navbar.php';

require_once '../config/db.php';

$auth = new Auth();
$itemManager = new ItemManager();
$fileUpload = new FileUpload();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: ../index.php');
    exit;
}

$user = $auth->getCurrentUser();
$message = '';
$messageType = '';

// Handle form submissions
if ($_POST['action'] ?? '' === 'report_lost') {
    $itemName = $_POST['item_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $location = $_POST['location'] ?? '';
    $dateLost = $_POST['date_lost'] ?? '';
    
    if (empty($itemName) || empty($location) || empty($dateLost)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    } else {
        // Handle image upload
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $fileUpload->uploadImage($_FILES['image'], 'lost');
            if ($uploadResult['success']) {
                $imagePath = $uploadResult['path'];
            } else {
                $message = $uploadResult['message'];
                $messageType = 'error';
            }
        }
        
        if ($messageType !== 'error') {
            $result = $itemManager->reportLostItem($user['id'], $itemName, $description, $category, $location, $dateLost, $imagePath);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';
        }
    }
}

if ($_POST['action'] ?? '' === 'report_found') {
    $itemName = $_POST['item_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $location = $_POST['location'] ?? '';
    $dateFound = $_POST['date_found'] ?? '';
    
    if (empty($itemName) || empty($location) || empty($dateFound)) {
        $message = 'Please fill in all required fields.';
        $messageType = 'error';
    } else {
        // Handle image upload
        $imagePath = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $fileUpload->uploadImage($_FILES['image'], 'found');
            if ($uploadResult['success']) {
                $imagePath = $uploadResult['path'];
            } else {
                $message = $uploadResult['message'];
                $messageType = 'error';
            }
        }
        
        if ($messageType !== 'error') {
            $result = $itemManager->reportFoundItem($user['id'], $itemName, $description, $category, $location, $dateFound, $imagePath);
            $message = $result['message'];
            $messageType = $result['success'] ? 'success' : 'error';
        }
    }
}

// Get user's items
$userLostItems = $itemManager->getLostItems('Approved', $user['id']);
$userFoundItems = $itemManager->getFoundItems('Approved', $user['id']);
?>

<div class="container">
    <div class="dashboard">
        <div class="dashboard-header">
            <h1><i class="fas fa-user"></i> Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
            <p>Manage your lost and found items</p>
        </div>
        
        <div class="dashboard-nav">
            <ul class="nav-list">
                <li class="nav-item">
                    <a href="report_lost.php" class="nav-link">
                        <i class="fas fa-exclamation-triangle"></i>
                        Report Lost Item
                    </a>
                </li>
                <li class="nav-item">
                    <a href="report_found.php" class="nav-link">
                        <i class="fas fa-hand-holding"></i>
                        Report Found Item
                    </a>
                </li>
                <li class="nav-item">
                    <a href="view_items.php" class="nav-link">
                        <i class="fas fa-search"></i>
                        View Items
                    </a>
                </li>
                <li class="nav-item">
                    <a href="search_items.php" class="nav-link">
                        <i class="fas fa-search"></i>
                        Search Items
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

            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($userLostItems); ?></div>
                    <div class="stat-label">Your Lost Items</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($userFoundItems); ?></div>
                    <div class="stat-label">Your Found Items</div>
                </div>
            </div>

            <div class="recent-items">
                <h2>Your Recent Items</h2>
                <div class="items-grid">
                    <?php foreach (array_slice($userLostItems, 0, 3) as $item): ?>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <p class="card-text">Lost on <?php echo $item['date_lost']; ?></p>
                                <span class="badge badge-lost">Lost</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <?php foreach (array_slice($userFoundItems, 0, 3) as $item): ?>
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                <p class="card-text">Found on <?php echo $item['date_found']; ?></p>
                                <span class="badge badge-found">Found</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../include/footer.php'; ?>