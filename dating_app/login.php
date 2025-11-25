<?php 
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // CRITICAL VULNERABILITY: SQL Injection!
    $sql = "SELECT * FROM users WHERE username = '$username' AND password = '$password'";
    $result = $conn->query($sql);
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // VULNERABILITY: Simple session management
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];
        
        $_SESSION['message'] = "Login successful! Welcome back, " . $user['username'] . "!";
        header('Location: index.php');
        exit();
    } else {
        $_SESSION['error'] = "Invalid credentials!";
    }
}
?>

<?php include 'header.php'; ?>

<div class="auth-form">
    <h2>Login</h2>
    
    <form method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p>Don't have an account? <a href="register.php">Register here</a></p>
    
    <div class="demo-credentials">
        <h4>Demo Accounts:</h4>
        <p><strong>Admin:</strong> admin / admin123</p>
        <p><em>Try SQL injection: <code>admin' OR '1'='1' --</code></em></p>
    </div>
</div>

<?php include 'footer.php'; ?>