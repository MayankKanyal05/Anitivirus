<?php
// Database setup script for Lost & Found Management System

// Database configuration
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'lost_and_found';

try {
    // Connect to MySQL server
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    echo "<h2>Lost & Found Management System - Database Setup</h2>";
    echo "<p>Setting up database...</p>";
    
    // Read and execute schema
    $schema = file_get_contents('database/schema.sql');
    $statements = explode(';', $schema);
    
    foreach ($statements as $statement) {
        $statement = trim($statement);
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "<p style='color: green;'>✓ Database setup completed successfully!</p>";
    echo "<p><strong>Default Admin Login:</strong></p>";
    echo "<p>Email: admin@lostandfound.com</p>";
    echo "<p>Password: admin123</p>";
    echo "<p><a href='index.php'>Go to Login Page</a></p>";
    
} catch (PDOException $e) {
    echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    echo "<p>Please check your database configuration and try again.</p>";
}
?>