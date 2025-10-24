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

$action = $_POST['action'] ?? '';

switch ($action) {
    case 'approve':
        $type = $_POST['type'] ?? '';
        $id = $_POST['id'] ?? '';
        
        if (empty($type) || empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
            exit;
        }
        
        $result = $itemManager->approveItem($type, $id);
        echo json_encode($result);
        break;
        
    case 'reject':
        $type = $_POST['type'] ?? '';
        $id = $_POST['id'] ?? '';
        
        if (empty($type) || empty($id)) {
            echo json_encode(['success' => false, 'message' => 'Missing required parameters.']);
            exit;
        }
        
        $result = $itemManager->rejectItem($type, $id);
        echo json_encode($result);
        break;
        
    case 'match':
        $result = $itemManager->matchItems();
        echo json_encode($result);
        break;
        
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action.']);
        break;
}
?>