<?php
require_once '../config.php';
check_auth('customer');

$user_id = $_SESSION['id'];
$profile_message = '';
$password_message = '';

// --- SINGLE, EFFICIENT QUERY ---
$stmt = $pdo->prepare("SELECT name, email, password FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("Error: User not found.");
}

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    $sql = "UPDATE users SET name = ?, email = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);

    if($stmt->execute([$name, $email, $user_id])) {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $user['name'] = $name;
        $user['email'] = $email;
        $profile_message = '<div class="alert alert-success">Profile updated successfully!</div>';
    } else {
        $profile_message = '<div class="alert alert-danger">Failed to update profile.</div>';
    }
}

// Handle password change
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $current_password = trim($_POST['current_password']);
    $new_password = $_POST['new_password'];
    $confirm_new_password = $_POST['confirm_new_password'];

    if (password_verify($current_password, $user['password'])) {
        if (strlen($new_password) >= 8 && $new_password == $confirm_new_password) {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $sql = "UPDATE users SET password = ? WHERE id = ?";
            $pdo->prepare($sql)->execute([$hashed_password, $user_id]);
            $password_message = '<div class="alert alert-success">Password changed successfully!</div>';
        } else {
            $password_message = '<div class="alert alert-danger">New password must be at least 8 characters and must match the confirmation.</div>';
        }
    } else {
        $password_message = '<div class="alert alert-danger">Incorrect current password.</div>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include 'customer_header.php'; ?>
    <div class="container">
        <h1>My Profile</h1>
        
        <div class="form-wrapper">
            <h2>Update Information</h2>
            <?php echo $profile_message; ?>
            <form action="profile.php" method="POST">
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
                <button type="submit" name="update_profile" class="btn">Update Profile</button>
            </form>
        </div>

        <div class="form-wrapper">
            <h2>Change Password</h2>
            <?php echo $password_message; ?>
            <form action="profile.php" method="POST">
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" required>
                </div>
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="new_password" required>
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" name="confirm_new_password" required>
                </div>
                <button type="submit" name="change_password" class="btn">Change Password</button>
            </form>
        </div>
    </div>
</body>
</html>