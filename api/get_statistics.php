<?php
require_once '../includes/auth.php';
require_once '../includes/item_manager.php';

header('Content-Type: application/json');

$auth = new Auth();
$itemManager = new ItemManager();

// Check if user is logged in and is admin
if (!$auth->isLoggedIn() || !$auth->isAdmin()) {
    echo json_encode(['success' => false, 'message' => 'Access denied. Admin privileges required.']);
    exit;
}

try {
    $statistics = $itemManager->getStatistics();
    echo json_encode(['success' => true, 'stats' => $statistics]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to load statistics: ' . $e->getMessage()]);
}
?>