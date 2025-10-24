<?php
require_once '../includes/auth.php';
require_once '../includes/item_manager.php';

header('Content-Type: application/json');

$auth = new Auth();
$itemManager = new ItemManager();

// Check if user is logged in
if (!$auth->isLoggedIn()) {
    echo json_encode(['success' => false, 'message' => 'Please log in to search items.']);
    exit;
}

$searchTerm = $_POST['search_term'] ?? '';

if (empty($searchTerm)) {
    echo json_encode(['success' => false, 'message' => 'Please enter a search term.']);
    exit;
}

try {
    $results = $itemManager->searchItems($searchTerm);
    echo json_encode(['success' => true, 'results' => $results]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Search failed: ' . $e->getMessage()]);
}
?>