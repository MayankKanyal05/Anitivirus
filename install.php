<?php
// Installation script for Lost & Found Management System

// Check PHP version
if (version_compare(PHP_VERSION, '7.4.0', '<')) {
    die('PHP 7.4 or higher is required. Current version: ' . PHP_VERSION);
}

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'gd', 'fileinfo'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
    }
}

if (!empty($missing_extensions)) {
    die('Missing required PHP extensions: ' . implode(', ', $missing_extensions));
}

// Check if uploads directory exists and is writable
$uploads_dir = 'uploads';
if (!file_exists($uploads_dir)) {
    if (!mkdir($uploads_dir, 0755, true)) {
        die('Cannot create uploads directory. Please create it manually with 755 permissions.');
    }
}

if (!is_writable($uploads_dir)) {
    die('Uploads directory is not writable. Please set 755 permissions.');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installation - Lost & Found System</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; }
        .success { color: green; }
        .error { color: red; }
        .info { color: blue; }
        .step { margin: 20px 0; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
        .btn { background: #007cba; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; display: inline-block; margin: 10px 0; }
    </style>
</head>
<body>
    <h1>Lost & Found Management System - Installation</h1>
    
    <div class="step">
        <h3>System Requirements Check</h3>
        <p class="success">✓ PHP Version: <?php echo PHP_VERSION; ?> (Required: 7.4+)</p>
        <p class="success">✓ Required Extensions: <?php echo implode(', ', $required_extensions); ?></p>
        <p class="success">✓ Uploads Directory: Created and writable</p>
    </div>
    
    <div class="step">
        <h3>Database Configuration</h3>
        <p>Please update the database configuration in <code>config/database.php</code> if needed:</p>
        <ul>
            <li>Database Host: localhost</li>
            <li>Database Name: lost_and_found</li>
            <li>Username: root</li>
            <li>Password: (empty)</li>
        </ul>
    </div>
    
    <div class="step">
        <h3>Next Steps</h3>
        <ol>
            <li>Make sure your MySQL server is running</li>
            <li>Create a database named 'lost_and_found' in MySQL</li>
            <li>Run the database setup script</li>
            <li>Access the system</li>
        </ol>
    </div>
    
    <div class="step">
        <h3>Quick Setup</h3>
        <p>Click the button below to automatically set up the database:</p>
        <a href="setup.php" class="btn">Setup Database</a>
        <p><small>This will create all necessary tables and insert the default admin user.</small></p>
    </div>
    
    <div class="step">
        <h3>Default Admin Credentials</h3>
        <p><strong>Email:</strong> admin@lostandfound.com</p>
        <p><strong>Password:</strong> admin123</p>
        <p><small>Please change these credentials after first login for security.</small></p>
    </div>
    
    <div class="step">
        <h3>File Permissions</h3>
        <p>Make sure the following directories have proper permissions:</p>
        <ul>
            <li><code>uploads/</code> - 755 (readable and writable by web server)</li>
            <li><code>config/</code> - 644 (readable by web server)</li>
            <li><code>includes/</code> - 644 (readable by web server)</li>
        </ul>
    </div>
    
    <div class="step">
        <h3>Security Notes</h3>
        <ul>
            <li>Change the default admin password immediately</li>
            <li>Use strong passwords for all user accounts</li>
            <li>Keep the system updated</li>
            <li>Regularly backup your database</li>
            <li>Monitor uploads directory for suspicious files</li>
        </ul>
    </div>
    
    <div class="step">
        <h3>Support</h3>
        <p>If you encounter any issues during installation, please check:</p>
        <ul>
            <li>PHP error logs</li>
            <li>Web server error logs</li>
            <li>Database connection settings</li>
            <li>File permissions</li>
        </ul>
    </div>
</body>
</html>