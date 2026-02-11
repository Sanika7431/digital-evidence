<?php
require("includes/common.php");

// Session Check
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'officer') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$case_id = isset($_GET['case_id']) ? mysqli_real_escape_string($con, $_GET['case_id']) : '';

// --- Check if case belongs to this officer ---
$check_query = "SELECT * FROM cases WHERE id='$case_id' AND officer_id='$user_id'";
$check_res = mysqli_query($con, $check_query);
if (mysqli_num_rows($check_res) == 0) {
    header("Location: my_cases.php");
    exit;
}
$case_data = mysqli_fetch_assoc($check_res);

// --- Handle Form Submission ---
if (isset($_POST['submit_update'])) {
    $notes = mysqli_real_escape_string($con, $_POST['notes']);
    $new_status = mysqli_real_escape_string($con, $_POST['status']);
    
    // --- Multiple File Upload Logic ---
    if (isset($_FILES['case_files']) && !empty($_FILES['case_files']['name'][0])) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
        
        // Loop through each selected file
        foreach ($_FILES['case_files']['name'] as $key => $val) {
            if ($_FILES['case_files']['error'][$key] == 0) {
                $file_name = time() . "_" . $key . "_" . basename($_FILES["case_files"]["name"][$key]);
                $target_file = $target_dir . $file_name;

                if (move_uploaded_file($_FILES["case_files"]["tmp_name"][$key], $target_file)) {
                    // Entry for each file in case_files table
                    $file_sql = "INSERT INTO case_files (case_id, file_path, uploaded_at) VALUES ('$case_id', '$target_file', NOW())";
                    mysqli_query($con, $file_sql);
                }
            }
        }
    }

    // Update Status and Notes in main cases table
    $update_sql = "UPDATE cases SET status='$new_status', description = CONCAT(description, '\n\nUpdate: ', '$notes') WHERE id='$case_id'";
    if (mysqli_query($con, $update_sql)) {
        header("Location: my_cases.php?msg=Case Updated Successfully");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Case | Officer Portal</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .main-header { background-color: #0d1b3e !important; border: none; border-radius: 0; margin-bottom: 0; }
        .navbar-brand { display: flex; align-items: center; color: #fff !important; font-weight: 700; letter-spacing: 1px; }
        .header-logo { height: 35px; margin-right: 12px; }
        .sub-nav { background: #1a237e; border-bottom: 4px solid #ffca28; }
        .sub-nav-link { color: #fff; padding: 15px 20px; display: inline-block; text-decoration: none !important; font-weight: 600; transition: 0.3s; }
        .sub-nav-link:hover { background: rgba(255,255,255,0.1); color: #ffca28; }
        .sub-nav-link.active { background: rgba(255,255,255,0.15); color: #ffca28; }
        .form-wrapper { background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); padding: 30px; margin-top: 30px; margin-bottom: 50px; }
        .case-details-mini { background: #f8f9ff; padding: 15px; border-radius: 8px; border-left: 5px solid #1a237e; margin-bottom: 25px; }
        .main-footer { background-color: #0d1b3e; color: #d1d1d1; padding: 25px 0; text-align: center; border-top: 4px solid #ffca28; position: fixed; bottom: 0; width: 100%; }
        .btn-update { background: #0d1b3e; color: white; font-weight: bold; border: none; padding: 10px 20px; }
        .btn-update:hover { background: #1a237e; color: #ffca28; }
    </style>
</head>
<body>

<div class="content-wrapper">
    <nav class="navbar navbar-inverse main-header">
        <div class="container">
            <div class="navbar-header">
                <a class="navbar-brand" href="my_cases.php">
                    <img src="img/logo.png" alt="Logo" class="header-logo" onerror="this.style.display='none'">
                    <span>CRIME INVESTIGATION SYSTEM</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="sub-nav">
        <div class="container text-right">
            <a href="officer_dashboard.php?filter=all" class="sub-nav-link">DASHBOARD</a>
            <a href="my_cases.php" class="sub-nav-link">HOME</a>
            <a href="update_case.php" class="sub-nav-link active">REPORTS</a>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="form-wrapper">
                    <h2 style="font-weight: 700; color: #0d1b3e; margin-top: 0;">Update Case Evidence</h2>
                    <hr>

                    <div class="case-details-mini">
                        <p><strong>Case ID:</strong> #<?php echo $case_data['id']; ?></p>
                        <p><strong>Title:</strong> <?php echo $case_data['case_title']; ?></p>
                        <p><strong>Type:</strong> <?php echo $case_data['case_type']; ?></p>
                    </div>

                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="form-group">
                            <label>Current Status</label>
                            <select name="status" class="form-control">
                                <option value="Pending" <?php if($case_data['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                <option value="In Progress" <?php if($case_data['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
                                <option value="Completed" <?php if($case_data['status']=='Completed') echo 'selected'; ?>>Completed</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Investigation Notes</label>
                            <textarea name="notes" class="form-control" rows="5" placeholder="Write progress details here..." required></textarea>
                        </div>

                        <div class="form-group">
                            <label>Upload Evidence / Report (Multiple Files Allowed)</label>
                            <input type="file" name="case_files[]" class="form-control" multiple>
                            <p class="help-block">Select multiple documents or images (use Ctrl/Shift).</p>
                        </div>

                        <div style="margin-top: 30px;">
                            <button type="submit" name="submit_update" class="btn btn-update">SUBMIT REPORT</button>
                            <a href="my_cases.php" class="btn btn-default" style="padding: 10px 20px;">CANCEL</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="main-footer">
    <div class="container">
        <p>&copy; <?php echo date("Y"); ?> Crime Investigation System | Confidential</p>
    </div>
</footer>

</body>
</html>