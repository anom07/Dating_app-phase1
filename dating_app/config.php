<?php
// config.php - Database configuration

// Start session only if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// VULNERABILITY: Hardcoded credentials
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');  // Default XAMPP has no password!
define('DB_NAME', 'dating_app');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$conn->query("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
$conn->select_db(DB_NAME);

// Create tables
$init_sql = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(100) NOT NULL,  -- Plain text storage!
    email VARCHAR(100) UNIQUE NOT NULL,
    role VARCHAR(20) DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    bio TEXT,
    age INT,
    gender VARCHAR(20),
    interests TEXT,
    profile_picture VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

INSERT IGNORE INTO users (username, password, email, role) 
VALUES ('admin', 'admin123', 'admin@datingapp.com', 'admin');
";

// Execute each statement separately
$statements = array_filter(explode(';', $init_sql));
foreach ($statements as $statement) {
    if (!empty(trim($statement))) {
        if (!$conn->query($statement)) {
            // Silently continue - tables might already exist
        }
    }
}
?>