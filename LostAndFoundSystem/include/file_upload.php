<?php
class FileUpload {
    private $uploadDir = 'uploads/';
    private $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    private $maxFileSize = 5 * 1024 * 1024; // 5MB
    
    public function __construct() {
        // Create upload directory if it doesn't exist
        if (!file_exists($this->uploadDir)) {
            mkdir($this->uploadDir, 0777, true);
        }
    }
    
    public function uploadImage($file, $prefix = 'item') {
        if (!isset($file['error']) || is_array($file['error'])) {
            return ['success' => false, 'message' => 'Invalid file upload.'];
        }
        
        switch ($file['error']) {
            case UPLOAD_ERR_OK:
                break;
            case UPLOAD_ERR_NO_FILE:
                return ['success' => true, 'path' => null]; // No file uploaded, but that's okay
            case UPLOAD_ERR_INI_SIZE:
            case UPLOAD_ERR_FORM_SIZE:
                return ['success' => false, 'message' => 'File too large.'];
            default:
                return ['success' => false, 'message' => 'Unknown upload error.'];
        }
        
        if ($file['size'] > $this->maxFileSize) {
            return ['success' => false, 'message' => 'File too large. Maximum size is 5MB.'];
        }
        
        $fileExtension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExtension, $this->allowedTypes)) {
            return ['success' => false, 'message' => 'Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.'];
        }
        
        // Generate unique filename
        $filename = $prefix . '_' . uniqid() . '_' . time() . '.' . $fileExtension;
        $filepath = $this->uploadDir . $filename;
        
        if (!move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => false, 'message' => 'Failed to move uploaded file.'];
        }
        
        return ['success' => true, 'path' => $filepath];
    }
    
    public function deleteImage($filepath) {
        if ($filepath && file_exists($filepath)) {
            return unlink($filepath);
        }
        return true;
    }
    
    public function getImageUrl($filepath) {
        if (!$filepath) return null;
        return $filepath;
    }
}
?>