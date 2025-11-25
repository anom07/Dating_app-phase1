<?php 
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];  // Storing plain text!
    $email = $_POST['email'];
    
    // VULNERABILITY: No input validation!
    
    // Check if user exists
    $check_sql = "SELECT id FROM users WHERE username = '$username' OR email = '$email'";
    $result = $conn->query($check_sql);
    
    if ($result && $result->num_rows > 0) {
        $_SESSION['error'] = "Username or email already exists!";
    } else {
        // VULNERABILITY: Direct insertion, no prepared statements
        $insert_sql = "INSERT INTO users (username, password, email) VALUES ('$username', '$password', '$email')";
        
        if ($conn->query($insert_sql)) {
            $_SESSION['message'] = "🎉 Registration successful! Welcome to LoveLink!";
            header('Location: login.php');
            exit();
        } else {
            $_SESSION['error'] = "Registration failed: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join LoveLink - Find Your Match</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav>
        <div class="nav-container">
            <a href="index.php" class="logo">Love<span>Link</span></a>
            <div class="nav-links">
                <a href="login.php">Login</a>
                <a href="register.php" class="btn btn-primary">Join Free</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="hero">
            <h1>Join LoveLink Today 💖</h1>
            <p>Create your free account and start your journey to find meaningful connections.</p>
        </div>

        <div class="security-warning">
            ⚠️ VULNERABILITY: This form has no input validation and stores passwords in plain text
        </div>

        <div class="auth-form" style="max-width: 500px; margin: 0 auto;">
            <h2>Create Your Account</h2>
            
            <form method="POST">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="Choose a username" required 
                           value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required 
                           value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Create a password" required>
                    <small style="color: #dc3545;">⚠️ Password will be stored in plain text</small>
                </div>
                
                <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                    Create My Account 🚀
                </button>
            </form>
            
            <p style="text-align: center; margin-top: 1rem;">
                Already have an account? <a href="login.php">Sign in here</a>
            </p>
        </div>
    </div>
</body>
</html>