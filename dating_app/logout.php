<?php
include 'config.php';

// Destroy session
session_destroy();

// Redirect to login
$_SESSION['message'] = "You have been logged out successfully.";
header('Location: login.php');
exit();
?>