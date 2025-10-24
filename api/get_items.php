<?php
require_once '../includes/auth.php';
require_once '../includes/item_manager.php';

header('Content-Type: application/json');

$auth = new Auth();
$itemManager = new ItemManager();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please log in to view items.']);
    exit;
}

$type = $_GET['type'] ?? '';
$status = $_GET['status'] ?? 'Approved';

if (empty($type) || !in_array($type, ['lost', 'found'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid item type.']);
    exit;
}

try {
    if ($type === 'lost') {
        $items = $itemManager->getLostItems($status);
    } else {
        $items = $itemManager->getFoundItems($status);
    }
    
    echo json_encode(['success' => true, 'items' => $items]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to load items: ' . $e->getMessage()]);
}
?>