<?php
require("includes/common.php");

// Security: Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['email'];
    
    // Sanitize inputs
    $old_password = mysqli_real_escape_string($con, $_POST['old_password']);
    $old_password = md5($old_password);
    
    $new_password = mysqli_real_escape_string($con, $_POST['new_password']);
    $retype_password = mysqli_real_escape_string($con, $_POST['retype_password']);

    // 1. Verify Old Password
    $query = "SELECT id FROM users WHERE email = '$email' AND password = '$old_password'";
    $result = mysqli_query($con, $query);

    if (mysqli_num_rows($result) == 0) {
        $error = "Old password does not match!";
    } 
    // 2. Check if New Passwords match
    else if ($new_password != $retype_password) {
        $error = "New passwords do not match!";
    } 
    // 3. Check password length
    else if (strlen($new_password) < 6) {
        $error = "Password should be at least 6 characters long.";
    } 
    else {
        // 4. Update the password
        $new_password = md5($new_password);
        $update_query = "UPDATE users SET password = '$new_password' WHERE email = '$email'";
        
        if (mysqli_query($con, $update_query)) {
            $success = "Password updated successfully!";
        } else {
            $error = "Something went wrong while updating.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | Digital Evidence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .signup-container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section-title { border-bottom: 2px solid #3b82f6; padding-bottom: 5px; margin-bottom: 25px; font-weight: 600; color: #1e293b; }
        .form-label { font-weight: 600; color: #475569; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="signup-container">
        <h3 class="fw-bold text-center mb-1">⚙️ Settings</h3>
        <p class="text-center text-muted mb-4">Change your account password</p>

        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success text-center'>$success</div>"; ?>

        <form action="settings.php" method="POST">
            <h5 class="section-title">Security Update</h5>
            
            <div class="mb-3">
                <label class="form-label">Old Password</label>
                <input type="password" name="old_password" class="form-control" placeholder="Enter current password" required>
            </div>

            <div class="mb-3">
                <label class="form-label">New Password</label>
                <input type="password" name="new_password" class="form-control" placeholder="Enter new password" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Confirm New Password</label>
                <input type="password" name="retype_password" class="form-control" placeholder="Retype new password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">Update Password</button>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>