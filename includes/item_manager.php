<?php
require_once 'config/database.php';

class ItemManager {
    private $db;
    
    public function __construct() {
        $this->db = new Database();
    }
    
    // Lost Items Management
    public function reportLostItem($userId, $itemName, $description, $category, $location, $dateLost, $imagePath = null) {
        $this->db->query(
            "INSERT INTO lost_items (user_id, item_name, description, category, location, date_lost, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')",
            [$userId, $itemName, $description, $category, $location, $dateLost, $imagePath]
        );
        
        return ['success' => true, 'message' => 'Lost item reported successfully. Waiting for admin approval.'];
    }
    
    public function reportFoundItem($userId, $itemName, $description, $category, $location, $dateFound, $imagePath = null) {
        $this->db->query(
            "INSERT INTO found_items (user_id, item_name, description, category, location, date_found, image_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'Pending')",
            [$userId, $itemName, $description, $category, $location, $dateFound, $imagePath]
        );
        
        return ['success' => true, 'message' => 'Found item reported successfully. Waiting for admin approval.'];
    }
    
    public function getLostItems($status = 'Approved', $userId = null) {
        $sql = "SELECT li.*, u.name as user_name FROM lost_items li 
                JOIN users u ON li.user_id = u.id 
                WHERE li.status = ?";
        $params = [$status];
        
        if ($userId) {
            $sql .= " AND li.user_id = ?";
            $params[] = $userId;
        }
        
        $sql .= " ORDER BY li.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function getFoundItems($status = 'Approved', $userId = null) {
        $sql = "SELECT fi.*, u.name as user_name FROM found_items fi 
                JOIN users u ON fi.user_id = u.id 
                WHERE fi.status = ?";
        $params = [$status];
        
        if ($userId) {
            $sql .= " AND fi.user_id = ?";
            $params[] = $userId;
        }
        
        $sql .= " ORDER BY fi.created_at DESC";
        
        return $this->db->fetchAll($sql, $params);
    }
    
    public function searchItems($searchTerm, $status = 'Approved') {
        $sql = "SELECT 'lost' as item_type, li.id, li.item_name, li.description, li.category, 
                       li.location, li.date_lost as date, li.image_path, li.status, u.name as user_name
                FROM lost_items li 
                JOIN users u ON li.user_id = u.id 
                WHERE (li.item_name LIKE ? OR li.location LIKE ? OR li.description LIKE ?) 
                AND li.status = ?
                
                UNION ALL
                
                SELECT 'found' as item_type, fi.id, fi.item_name, fi.description, fi.category, 
                       fi.location, fi.date_found as date, fi.image_path, fi.status, u.name as user_name
                FROM found_items fi 
                JOIN users u ON fi.user_id = u.id 
                WHERE (fi.item_name LIKE ? OR fi.location LIKE ? OR fi.description LIKE ?) 
                AND fi.status = ?
                
                ORDER BY date DESC";
        
        $searchPattern = "%$searchTerm%";
        $params = [$searchPattern, $searchPattern, $searchPattern, $status, 
                  $searchPattern, $searchPattern, $searchPattern, $status];
        
        return $this->db->fetchAll($sql, $params);
    }
    
    // Admin Functions
    public function getPendingLostItems() {
        return $this->getLostItems('Pending');
    }
    
    public function getPendingFoundItems() {
        return $this->getFoundItems('Pending');
    }
    
    public function approveItem($itemType, $itemId) {
        $table = $itemType === 'lost' ? 'lost_items' : 'found_items';
        $this->db->query(
            "UPDATE $table SET status = 'Approved' WHERE id = ?",
            [$itemId]
        );
        
        return ['success' => true, 'message' => 'Item approved successfully!'];
    }
    
    public function rejectItem($itemType, $itemId) {
        $table = $itemType === 'lost' ? 'lost_items' : 'found_items';
        $this->db->query(
            "UPDATE $table SET status = 'Rejected' WHERE id = ?",
            [$itemId]
        );
        
        return ['success' => true, 'message' => 'Item rejected successfully!'];
    }
    
    public function matchItems() {
        $lostItems = $this->getLostItems('Approved');
        $foundItems = $this->getFoundItems('Approved');
        $matches = [];
        
        foreach ($lostItems as $lostItem) {
            foreach ($foundItems as $foundItem) {
                // Check for similarity in item name and location
                $nameSimilarity = $this->calculateSimilarity($lostItem['item_name'], $foundItem['item_name']);
                $locationSimilarity = $this->calculateSimilarity($lostItem['location'], $foundItem['location']);
                
                // If both name and location have good similarity, consider it a match
                if ($nameSimilarity > 0.6 && $locationSimilarity > 0.5) {
                    // Check if match already exists
                    $existingMatch = $this->db->fetchOne(
                        "SELECT id FROM matches WHERE lost_item_id = ? AND found_item_id = ?",
                        [$lostItem['id'], $foundItem['id']]
                    );
                    
                    if (!$existingMatch) {
                        $this->db->query(
                            "INSERT INTO matches (lost_item_id, found_item_id, match_status) VALUES (?, ?, 'Possible Match')",
                            [$lostItem['id'], $foundItem['id']]
                        );
                        
                        $matches[] = [
                            'lost_item' => $lostItem,
                            'found_item' => $foundItem,
                            'name_similarity' => $nameSimilarity,
                            'location_similarity' => $locationSimilarity
                        ];
                    }
                }
            }
        }
        
        return ['success' => true, 'matches' => $matches, 'count' => count($matches)];
    }
    
    public function getMatches() {
        return $this->db->fetchAll(
            "SELECT m.*, li.item_name as lost_item_name, li.location as lost_location,
                    fi.item_name as found_item_name, fi.location as found_location,
                    lu.name as lost_user_name, fu.name as found_user_name
             FROM matches m
             JOIN lost_items li ON m.lost_item_id = li.id
             JOIN found_items fi ON m.found_item_id = fi.id
             JOIN users lu ON li.user_id = lu.id
             JOIN users fu ON fi.user_id = fu.id
             ORDER BY m.created_at DESC"
        );
    }
    
    public function getStatistics() {
        $stats = [];
        
        // Total counts
        $stats['total_lost'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM lost_items")['count'];
        $stats['total_found'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM found_items")['count'];
        $stats['pending_lost'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM lost_items WHERE status = 'Pending'")['count'];
        $stats['pending_found'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM found_items WHERE status = 'Pending'")['count'];
        $stats['approved_lost'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM lost_items WHERE status = 'Approved'")['count'];
        $stats['approved_found'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM found_items WHERE status = 'Approved'")['count'];
        $stats['total_matches'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM matches")['count'];
        
        // Recent activity (last 7 days)
        $stats['recent_lost'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM lost_items WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")['count'];
        $stats['recent_found'] = $this->db->fetchOne("SELECT COUNT(*) as count FROM found_items WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)")['count'];
        
        return $stats;
    }
    
    private function calculateSimilarity($str1, $str2) {
        $str1 = strtolower(trim($str1));
        $str2 = strtolower(trim($str2));
        
        if ($str1 === $str2) return 1.0;
        
        $len1 = strlen($str1);
        $len2 = strlen($str2);
        
        if ($len1 === 0 || $len2 === 0) return 0.0;
        
        $maxLen = max($len1, $len2);
        $distance = levenshtein($str1, $str2);
        
        return 1 - ($distance / $maxLen);
    }
}
?>