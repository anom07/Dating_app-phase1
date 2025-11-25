<?php 
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login first to browse matches!";
    header('Location: login.php');
    exit();
}

// VULNERABILITY: Exposing all user data including emails!
$sql = "SELECT u.id, u.username, u.email, u.role, p.bio, p.age, p.gender, p.interests 
        FROM users u 
        LEFT JOIN profiles p ON u.id = p.user_id 
        WHERE u.id != ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$users = $result->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Matches - LoveLink</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="logo">Love<span>Link</span></a>
            <div class="nav-links">
                <span class="user-greeting">Hi, <?php echo $_SESSION['username']; ?>! 💖</span>
                <a href="browse.php">Browse Matches</a>
                <a href="profile.php">My Profile</a>
                <a href="admin.php">Admin</a>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero">
            <h1>Find Your Perfect Match 💑</h1>
            <p>Browse through our community of amazing singles. Who knows? Your next great love might be right here!</p>
        </div>

        <div class="security-warning">
            ⚠️ VULNERABILITY: This page exposes private user data (emails) - Insecure Direct Object Reference
        </div>

        <div class="users-grid">
            <?php if (count($users) > 0): ?>
                <?php foreach ($users as $user): ?>
                    <div class="user-card">
                        <div class="user-card-header">
                            <div class="user-avatar">
                                <?php echo substr($user['username'], 0, 1); ?>
                            </div>
                        </div>
                        <div class="user-card-body">
                            <h3><?php echo $user['username']; ?></h3>
                            <p class="age"><?php echo $user['age'] ?? 'Age not specified'; ?> years</p>
                            <p class="gender"><?php echo $user['gender'] ?? 'Gender not specified'; ?></p>
                            
                            <p class="bio">"<?php echo $user['bio'] ?? 'No bio yet'; ?>"</p>
                            
                            <?php if ($user['interests']): ?>
                                <div class="interests">
                                    <?php 
                                    $interests = explode(',', $user['interests']);
                                    foreach ($interests as $interest): 
                                    ?>
                                        <span class="interest-tag"><?php echo trim($interest); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Exposed private data -->
                            <div style="margin-top: 1rem; padding: 0.5rem; background: #fff3cd; border-radius: 5px;">
                                <small><strong>⚠️ Exposed Data:</strong> <?php echo $user['email']; ?></small>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="auth-form" style="text-align: center;">
                    <h3>No other users found 😔</h3>
                    <p>Try registering more accounts to see matches!</p>
                    <a href="register.php" class="btn btn-primary">Register New Account</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>