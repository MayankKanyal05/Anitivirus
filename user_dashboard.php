<?php
require_once 'includes/auth.php';
require_once 'includes/item_manager.php';
require_once 'includes/file_upload.php';

$auth = new Auth();
$itemManager = new ItemManager();
$fileUpload = new FileUpload();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    header('Location: index.php');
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

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - Lost & Found System</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="dashboard">
            <div class="dashboard-header">
                <h1><i class="fas fa-user"></i> Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Manage your lost and found items</p>
            </div>
            
            <div class="dashboard-nav">
                <ul class="nav-list">
                    <li class="nav-item">
                        <a href="#" class="nav-link active" onclick="showSection('report-lost')">
                            <i class="fas fa-exclamation-triangle"></i>
                            Report Lost Item
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('report-found')">
                            <i class="fas fa-hand-holding"></i>
                            Report Found Item
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('view-lost')">
                            <i class="fas fa-search"></i>
                            View Lost Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('view-found')">
                            <i class="fas fa-gift"></i>
                            View Found Items
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link" onclick="showSection('search')">
                            <i class="fas fa-search"></i>
                            Search Items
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

                <!-- Report Lost Item Section -->
                <div id="report-lost" class="section active">
                    <h2><i class="fas fa-exclamation-triangle"></i> Report Lost Item</h2>
                    <div class="form-container">
                        <form method="POST" action="" enctype="multipart/form-data" id="lostForm">
                            <input type="hidden" name="action" value="report_lost">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="item_name">Item Name *</label>
                                    <input type="text" name="item_name" id="item_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="category">Category</label>
                                    <select name="category" id="category">
                                        <option value="">Select Category</option>
                                        <option value="Electronics">Electronics</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Accessories">Accessories</option>
                                        <option value="Documents">Documents</option>
                                        <option value="Jewelry">Jewelry</option>
                                        <option value="Books">Books</option>
                                        <option value="Sports">Sports</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea name="description" id="description" placeholder="Describe the item in detail..."></textarea>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="location">Location Lost *</label>
                                    <input type="text" name="location" id="location" required placeholder="Where did you lose it?">
                                </div>
                                <div class="form-group">
                                    <label for="date_lost">Date Lost *</label>
                                    <input type="date" name="date_lost" id="date_lost" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="image">Item Image (Optional)</label>
                                <div class="file-upload">
                                    <input type="file" name="image" id="image" accept="image/*" data-preview="imagePreview">
                                    <i class="fas fa-upload"></i> Choose Image
                                </div>
                                <img id="imagePreview" style="display: none; max-width: 200px; margin-top: 10px; border-radius: 8px;">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Report Lost Item
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Report Found Item Section -->
                <div id="report-found" class="section">
                    <h2><i class="fas fa-hand-holding"></i> Report Found Item</h2>
                    <div class="form-container">
                        <form method="POST" action="" enctype="multipart/form-data" id="foundForm">
                            <input type="hidden" name="action" value="report_found">
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="item_name_found">Item Name *</label>
                                    <input type="text" name="item_name" id="item_name_found" required>
                                </div>
                                <div class="form-group">
                                    <label for="category_found">Category</label>
                                    <select name="category" id="category_found">
                                        <option value="">Select Category</option>
                                        <option value="Electronics">Electronics</option>
                                        <option value="Clothing">Clothing</option>
                                        <option value="Accessories">Accessories</option>
                                        <option value="Documents">Documents</option>
                                        <option value="Jewelry">Jewelry</option>
                                        <option value="Books">Books</option>
                                        <option value="Sports">Sports</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="description_found">Description</label>
                                <textarea name="description" id="description_found" placeholder="Describe the item in detail..."></textarea>
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="location_found">Location Found *</label>
                                    <input type="text" name="location" id="location_found" required placeholder="Where did you find it?">
                                </div>
                                <div class="form-group">
                                    <label for="date_found">Date Found *</label>
                                    <input type="date" name="date_found" id="date_found" required>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="image_found">Item Image (Optional)</label>
                                <div class="file-upload">
                                    <input type="file" name="image" id="image_found" accept="image/*" data-preview="imagePreviewFound">
                                    <i class="fas fa-upload"></i> Choose Image
                                </div>
                                <img id="imagePreviewFound" style="display: none; max-width: 200px; margin-top: 10px; border-radius: 8px;">
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> Report Found Item
                            </button>
                        </form>
                    </div>
                </div>

                <!-- View Lost Items Section -->
                <div id="view-lost" class="section">
                    <h2><i class="fas fa-search"></i> Lost Items</h2>
                    <div id="lostItems">
                        <?php if (empty($userLostItems)): ?>
                            <div class="empty-state">
                                <i class="fas fa-search"></i>
                                <h3>No lost items found</h3>
                                <p>No lost items have been reported yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($userLostItems as $item): ?>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                            <span class="badge badge-<?php echo strtolower($item['status']); ?>"><?php echo $item['status']; ?></span>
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
                                        </div>
                                        
                                        <?php if ($item['description']): ?>
                                            <p class="mt-3"><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- View Found Items Section -->
                <div id="view-found" class="section">
                    <h2><i class="fas fa-gift"></i> Found Items</h2>
                    <div id="foundItems">
                        <?php if (empty($userFoundItems)): ?>
                            <div class="empty-state">
                                <i class="fas fa-gift"></i>
                                <h3>No found items</h3>
                                <p>No found items have been reported yet.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($userFoundItems as $item): ?>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-start mb-3">
                                            <h5 class="card-title"><?php echo htmlspecialchars($item['item_name']); ?></h5>
                                            <span class="badge badge-<?php echo strtolower($item['status']); ?>"><?php echo $item['status']; ?></span>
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
                                        </div>
                                        
                                        <?php if ($item['description']): ?>
                                            <p class="mt-3"><strong>Description:</strong> <?php echo htmlspecialchars($item['description']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Search Items Section -->
                <div id="search" class="section">
                    <h2><i class="fas fa-search"></i> Search Items</h2>
                    <div class="search-container">
                        <div class="search-box">
                            <input type="text" id="searchInput" placeholder="Search by item name, location, or description...">
                            <button onclick="searchItems()">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                    <div id="searchResults">
                        <div class="empty-state">
                            <i class="fas fa-search"></i>
                            <h3>Search for items</h3>
                            <p>Enter a search term above to find lost or found items.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>