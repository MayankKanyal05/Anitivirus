<?php
$page_title = "Lost & Found Management System";
include 'include/header.php';
include 'include/navbar.php';
?>

<div class="container">
    <div class="hero-section">
        <div class="hero-content">
            <h1><i class="fas fa-search"></i> Lost & Found Management System</h1>
            <p>Find your lost items or help others find theirs</p>
            <div class="hero-buttons">
                <a href="login.php" class="btn btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Login
                </a>
                <a href="register.php" class="btn btn-secondary">
                    <i class="fas fa-user-plus"></i> Register
                </a>
            </div>
        </div>
    </div>

    <div class="features-section">
        <div class="container">
            <h2>Features</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h3>Report Lost Items</h3>
                    <p>Report your lost items with photos and detailed descriptions</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-hand-holding"></i>
                    <h3>Report Found Items</h3>
                    <p>Help others by reporting items you've found</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-search"></i>
                    <h3>Search Items</h3>
                    <p>Search through lost and found items to find matches</p>
                </div>
                
                <div class="feature-card">
                    <i class="fas fa-link"></i>
                    <h3>Smart Matching</h3>
                    <p>Automatic matching between lost and found items</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'include/footer.php'; ?>