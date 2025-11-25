<?php
// header.php - Common header
?>
<!DOCTYPE html>
<html>
<head>
    <title>Vulnerable Dating App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="nav-container">
            <h2><a href="index.php">DatingApp</a></h2>
            <div class="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span>Hello, <?php echo $_SESSION['username']; ?>!</span>
                    <a href="profile.php">Profile</a>
                    <a href="browse.php">Browse</a>
                    <a href="admin.php">Admin</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert success"><?php echo $_SESSION['message']; unset($_SESSION['message']); ?></div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert error"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php endif; ?>