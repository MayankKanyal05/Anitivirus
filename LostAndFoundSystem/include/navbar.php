<?php
session_start();
require_once 'config/db.php';

$auth = new Auth();
$isLoggedIn = $auth->isLoggedIn();
$isAdmin = $auth->isAdmin();
$user = $auth->getCurrentUser();
?>

<nav class="navbar">
    <div class="nav-container">
        <div class="nav-brand">
            <a href="index.php">
                <i class="fas fa-search"></i>
                Lost & Found System
            </a>
        </div>
        
        <div class="nav-menu">
            <?php if ($isLoggedIn): ?>
                <div class="nav-user">
                    <span>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</span>
                    <?php if ($isAdmin): ?>
                        <a href="admin/dashboard.php" class="nav-link">
                            <i class="fas fa-crown"></i> Admin Panel
                        </a>
                    <?php else: ?>
                        <a href="user/dashboard.php" class="nav-link">
                            <i class="fas fa-user"></i> Dashboard
                        </a>
                    <?php endif; ?>
                    <a href="logout.php" class="nav-link">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </a>
                </div>
            <?php else: ?>
                <div class="nav-auth">
                    <a href="login.php" class="nav-link">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="register.php" class="nav-link">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</nav>