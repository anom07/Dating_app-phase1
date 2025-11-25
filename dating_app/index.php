<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LoveLink - Find Your Perfect Match</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="logo">Love<span>Link</span></a>
            <div class="nav-links">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <span class="user-greeting">Hi, <?php echo $_SESSION['username']; ?>! 💖</span>
                    <a href="browse.php">Browse Matches</a>
                    <a href="profile.php">My Profile</a>
                    <a href="admin.php">Admin</a>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                    <a href="register.php" class="btn btn-primary">Join Free</a>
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

        <!-- Security Warning -->
        <div class="security-warning">
            ⚠️ DEMO APP: This application contains intentional security vulnerabilities for educational purposes
        </div>

        <!-- Hero Section -->
        <div class="hero">
            <h1>Find Your Perfect Match 💕</h1>
            <p>LoveLink is the only dating app that matches you on what truly matters. Join thousands of singles finding meaningful connections every day.</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <div class="auth-container">
                    <div class="auth-form">
                        <h2>New to LoveLink?</h2>
                        <p>Create your free account and start your journey to find love.</p>
                        <a href="register.php" class="btn btn-primary btn-large">Join Now - It's Free!</a>
                    </div>
                    
                    <div class="auth-form">
                        <h2>Already a Member?</h2>
                        <p>Welcome back! Continue your search for the perfect match.</p>
                        <a href="login.php" class="btn btn-secondary btn-large">Sign In</a>
                    </div>
                </div>
            <?php else: ?>
                <div class="dashboard">
                    <h2>Welcome back, <?php echo $_SESSION['username']; ?>! 🌟</h2>
                    <p>Ready to continue your search for love?</p>
                    <div style="margin-top: 2rem;">
                        <a href="browse.php" class="btn btn-primary btn-large">Browse Matches</a>
                        <a href="profile.php" class="btn btn-secondary btn-large">Edit Profile</a>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Features Section -->
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">💝</div>
                <h3>Smart Matching</h3>
                <p>Our advanced algorithm finds compatible partners based on your interests and personality.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🔒</div>
                <h3>Safe & Secure</h3>
                <p>Your privacy and security are our top priorities. Date with confidence.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🌎</div>
                <h3>Global Community</h3>
                <p>Connect with thousands of singles from around the world.</p>
            </div>
        </div>

        <!-- Demo Credentials -->
        <?php if (!isset($_SESSION['user_id'])): ?>
            <div class="demo-credentials">
                <h4>Demo Accounts (For Testing):</h4>
                <p><strong>Admin Account:</strong> admin / admin123</p>
                <p><strong>Try SQL Injection:</strong> Use <code>admin' OR '1'='1' --</code> as username</p>
                <p><strong>Security Testing:</strong> This app contains intentional vulnerabilities for educational purposes</p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>