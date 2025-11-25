<?php 
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login first!";
    header('Location: login.php');
    exit();
}

// Handle profile deletion
if (isset($_POST['delete_profile'])) {
    // VULNERABILITY: No confirmation on server-side
    $sql = "DELETE FROM profiles WHERE user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Profile deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete profile: " . $conn->error;
    }
    
    header('Location: profile.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_profile'])) {
    $bio = $_POST['bio'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $interests = $_POST['interests'];
    
    // VULNERABILITY: No input validation - XSS possible!
    $sql = "INSERT INTO profiles (user_id, bio, age, gender, interests) 
            VALUES (?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE 
            bio = VALUES(bio), age = VALUES(age), gender = VALUES(gender), interests = VALUES(interests)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isiss", $_SESSION['user_id'], $bio, $age, $gender, $interests);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Profile updated successfully!";
    } else {
        $_SESSION['error'] = "Failed to update profile: " . $conn->error;
    }
}

// Get current profile
$sql = "SELECT * FROM profiles WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$profile = $result->fetch_assoc();
?>

<?php include 'header.php'; ?>

<h2>Your Profile</h2>

<div class="profile-form">
    <form method="POST">
        <div class="form-group">
            <label>Bio:</label>
            <textarea name="bio" placeholder="Tell us about yourself..."><?php echo $profile['bio'] ?? ''; ?></textarea>
            <small>Try XSS: &lt;script&gt;alert('XSS')&lt;/script&gt;</small>
        </div>
        
        <div class="form-group">
            <label>Age:</label>
            <input type="number" name="age" value="<?php echo $profile['age'] ?? ''; ?>">
        </div>
        
        <div class="form-group">
            <label>Gender:</label>
            <select name="gender">
                <option value="">Select</option>
                <option value="Male" <?php echo (isset($profile['gender']) && $profile['gender'] === 'Male') ? 'selected' : ''; ?>>Male</option>
                <option value="Female" <?php echo (isset($profile['gender']) && $profile['gender'] === 'Female') ? 'selected' : ''; ?>>Female</option>
                <option value="Other" <?php echo (isset($profile['gender']) && $profile['gender'] === 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>
        </div>
        
        <div class="form-group">
            <label>Interests:</label>
            <input type="text" name="interests" placeholder="e.g., hiking, reading, coding" 
                   value="<?php echo $profile['interests'] ?? ''; ?>">
        </div>
        
        <div class="form-actions">
            <button type="submit" name="update_profile">Save Profile</button>
            
            <?php if (isset($profile['id'])): ?>
                <!-- VULNERABILITY: No CSRF protection for delete -->
                <button type="submit" name="delete_profile" class="btn-delete" 
                        onclick="return confirm('Are you sure you want to delete your profile?')">
                    Delete Profile
                </button>
            <?php endif; ?>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>