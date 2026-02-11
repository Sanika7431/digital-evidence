<?php
require("includes/common.php");

// Security: Only logged-in Admin can access this page
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";
$preview_photo = ""; 

// 1. Handle Photo Upload and Preview Logic
if (isset($_POST['upload_preview'])) {
    if (!empty($_FILES['officer_photo']['name'])) {
        $img_file = $_FILES['officer_photo']['name'];
        $tmp_dir = $_FILES['officer_photo']['tmp_name'];
        $upload_dir = "img/officers/temp/"; 
        
        if (!is_dir($upload_dir)) { 
            mkdir($upload_dir, 0777, true); 
        }

        $preview_photo = $upload_dir . time() . "_" . $img_file;
        move_uploaded_file($tmp_dir, $preview_photo);
    }
}

// 2. Handle Final Registration Logic
if (isset($_POST['final_register'])) {
    $name = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $password = md5(mysqli_real_escape_string($con, $_POST['password']));
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $department = mysqli_real_escape_string($con, $_POST['department']);
    $team_name = mysqli_real_escape_string($con, $_POST['team_name']);
    $officer_id_custom = mysqli_real_escape_string($con, $_POST['officer_id_custom']);
    $final_photo = mysqli_real_escape_string($con, $_POST['temp_photo_path']);

    $check_query = "SELECT id FROM users WHERE email = '$email'";
    $check_result = mysqli_query($con, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        $error = "This email address is already registered in the system!";
    } else {
        $query = "INSERT INTO users (name, email, password, contact, role, department, team, officer_badge_id, image) 
                  VALUES ('$name', '$email', '$password', '$contact', 'officer', '$department', '$team_name', '$officer_id_custom', '$final_photo')";
        
        if (mysqli_query($con, $query)) {
            $success = "Officer registered successfully!";
            $preview_photo = ""; 
        } else {
            $error = "Database Error: " . mysqli_error($con);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Officer | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .signup-container { max-width: 650px; margin: 30px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .officer-img-circle { width: 130px; height: 130px; border-radius: 50%; object-fit: cover; border: 4px solid #3b82f6; margin-bottom: 15px; }
        .section-title { border-bottom: 2px solid #3b82f6; padding-bottom: 5px; margin-bottom: 20px; font-weight: 600; color: #1e293b; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="signup-container">
        <h3 class="fw-bold text-center mb-4">👮 Register New Officer</h3>

        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success text-center'>$success</div>"; ?>

        <form action="" method="POST" enctype="multipart/form-data" class="mb-4">
            <h5 class="section-title"> Profile Photo</h5>
            <div class="text-center">
                <?php if($preview_photo): ?>
                    <img src="<?php echo $preview_photo; ?>" class="officer-img-circle">
                <?php else: ?>
                    <div class="mb-3 p-4 bg-light border rounded text-muted">No photo selected yet</div>
                <?php endif; ?>
                
                <div class="input-group">
                    <input type="file" name="officer_photo" class="form-control" required>
                    <button class="btn btn-secondary" type="submit" name="upload_preview">Preview</button>
                </div>
            </div>
        </form>

        <hr>

        <form action="" method="POST">
            <input type="hidden" name="temp_photo_path" value="<?php echo $preview_photo; ?>">
            
            <h5 class="section-title"> Personal Details</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Full Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Officer Badge ID</label>
                    <input type="text" name="officer_id_custom" class="form-control" placeholder="e.g. MH-POL-101" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Official Email</label>
                    <input type="email" name="email" class="form-control" placeholder="officer@dept.com" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Account Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Create password" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Department</label>
                    <select name="department" class="form-select" required>
                        <option value="" disabled selected>Select Department</option>
                        <option value="Cyber Crime Cell">Cyber Crime Cell</option>
                        <option value="Forensic Science Laboratory">Forensic Science Laboratory</option>
                        <option value="Narcotics Control Bureau">Narcotics Control Bureau</option>
                        <option value="Economic Offenses Wing">Economic Offenses Wing</option>
                        <option value="Anti-Terrorism Squad">Anti-Terrorism Squad</option>
                        <option value="Crime Investigation Dept (CID)">Crime Investigation Dept (CID)</option>
                        <option value="Intelligence Bureau">Intelligence Bureau</option>
                        <option value="Anti-Corruption Bureau">Anti-Corruption Bureau</option>
                        <option value="Special Investigation Team (SIT)">Special Investigation Team (SIT)</option>
                        <option value="Local Crime Branch">Local Crime Branch</option>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-bold">Team Name</label>
                    <input type="text" name="team_name" class="form-control" placeholder="e.g. Alpha-7" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-bold">Contact Number</label>
                <input type="text" name="contact" class="form-control" placeholder="10-digit mobile number" required>
            </div>

            <button type="submit" name="final_register" class="btn btn-primary w-100 py-2 fw-bold" <?php echo ($preview_photo == "") ? "disabled" : ""; ?>>
                Complete Registration
            </button>
            <a href="admin_dashboard.php" class="btn btn-outline-secondary w-100 mt-2">Back to Dashboard</a>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>