<?php 
include 'config.php';

// VULNERABILITY: No authorization check - any logged in user can access!
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error'] = "Please login first!";
    header('Location: login.php');
    exit();
}

// Handle user deletion
if (isset($_GET['delete_user'])) {
    $user_id_to_delete = $_GET['delete_user'];
    
    // VULNERABILITY: No authorization check - anyone can delete any user!
    // VULNERABILITY: No confirmation - direct deletion!
    
    // Delete user's profile first (due to foreign key constraint)
    $delete_profile_sql = "DELETE FROM profiles WHERE user_id = $user_id_to_delete";
    $conn->query($delete_profile_sql);
    
    // Then delete the user
    $delete_user_sql = "DELETE FROM users WHERE id = $user_id_to_delete";
    
    if ($conn->query($delete_user_sql)) {
        $_SESSION['message'] = "User deleted successfully!";
    } else {
        $_SESSION['error'] = "Failed to delete user: " . $conn->error;
    }
    
    // Redirect back to admin page
    header('Location: admin.php');
    exit();
}

// VULNERABILITY: Exposing ALL user data including passwords!
$sql = "SELECT id, username, password, email, role, created_at FROM users";
$result = $conn->query($sql);
$all_users = $result->fetch_all(MYSQLI_ASSOC);
?>

<?php include 'header.php'; ?>

<h2>Admin Panel</h2>
<p class="warning">⚠️ BROKEN ACCESS CONTROL: This page should be admin-only, but any user can access it!</p>
<p class="warning">⚠️ INSECURE DIRECT OBJECT REFERENCE: Any user can delete any other user!</p>

<div class="admin-stats">
    <h3>All Users (Including Passwords!)</h3>
    
    <?php if (count($all_users) > 0): ?>
        <table class="users-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Password (Plain Text!)</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($all_users as $user): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td>
                            <?php echo $user['username']; ?>
                            <?php if ($user['id'] == $_SESSION['user_id']): ?>
                                <span class="current-user">(You)</span>
                            <?php endif; ?>
                        </td>
                        <td class="password-exposed"><?php echo $user['password']; ?> 🔓</td>
                        <td><?php echo $user['email']; ?></td>
                        <td><?php echo $user['role']; ?></td>
                        <td><?php echo $user['created_at']; ?></td>
                        <td class="actions">
                            <!-- VULNERABILITY: No confirmation, no CSRF protection, no authorization check -->
                            <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="admin.php?delete_user=<?php echo $user['id']; ?>" 
                                   class="btn-delete" 
                                   onclick="return confirm('Are you sure?')">Delete</a>
                            <?php else: ?>
                                <span class="text-muted">Current user</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>No users found.</p>
    <?php endif; ?>
</div>

<div class="admin-actions">
    <h3>Quick Actions</h3>
    <a href="register.php" class="btn">Add New User</a>
    <a href="browse.php" class="btn">Browse Users</a>
</div>

<?php include 'footer.php'; ?>