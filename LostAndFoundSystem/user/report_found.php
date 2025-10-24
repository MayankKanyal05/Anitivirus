<?php
$page_title = "Report Found Item - Lost & Found System";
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

// Handle form submission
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
?>

<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-hand-holding"></i> Report Found Item</h1>
        <p>Help return found items to their owners by providing detailed information.</p>
    </div>

    <?php if ($message): ?>
        <div class="message <?php echo $messageType; ?>">
            <i class="fas fa-<?php echo $messageType === 'success' ? 'check-circle' : 'exclamation-circle'; ?>"></i>
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>

    <div class="form-container">
        <form method="POST" action="" enctype="multipart/form-data" id="foundForm">
            <input type="hidden" name="action" value="report_found">
            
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
                    <label for="location">Location Found *</label>
                    <input type="text" name="location" id="location" required placeholder="Where did you find it?">
                </div>
                <div class="form-group">
                    <label for="date_found">Date Found *</label>
                    <input type="date" name="date_found" id="date_found" required>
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
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Report Found Item
                </button>
                <a href="dashboard.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

<?php include '../include/footer.php'; ?>