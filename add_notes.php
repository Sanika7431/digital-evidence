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
$case_query = "SELECT case_title, description FROM cases WHERE id='$case_id' AND officer_id='$user_id'";
$case_res = mysqli_query($con, $case_query);

if (mysqli_num_rows($case_res) == 0) {
    header("Location: my_cases.php");
    exit;
}
$case_data = mysqli_fetch_assoc($case_res);

// --- Handle Note Submission ---
if (isset($_POST['submit_note'])) {
    $new_note = mysqli_real_escape_string($con, $_POST['note']);
    $timestamp = date("d-m-Y H:i");
    
    // Junya description madhe navin note add karne (with timestamp)
    $updated_description = $case_data['description'] . "\n\n--- Note added on $timestamp ---\n" . $new_note;
    
    $update_query = "UPDATE cases SET description = '$updated_description' WHERE id = '$case_id'";
    if (mysqli_query($con, $update_query)) {
        echo "<script>alert('Note added successfully!'); window.location.href='view_files.php?case_id=$case_id';</script>";
    } else {
        echo "<script>alert('Error updating notes.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Investigation Note | Officer Portal</title>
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
        
        .note-container { background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); padding: 30px; margin-top: 30px; border-top: 5px solid #1a237e; }
        .case-info-tag { background: #f8f9ff; padding: 10px 15px; border-radius: 5px; border-left: 4px solid #ffca28; margin-bottom: 20px; }
        .main-footer { background-color: #0d1b3e; color: #d1d1d1; padding: 25px 0; text-align: center; border-top: 4px solid #ffca28; position: fixed; bottom: 0; width: 100%; }
        .btn-submit { background: #1a237e; color: white; font-weight: 600; padding: 10px 25px; border: none; }
        .btn-submit:hover { background: #0d1b3e; color: #ffca28; }
    </style>
</head>
<body>

<div class="content-wrapper">
    <nav class="navbar navbar-inverse main-header">
        <div class="container">
            <div class="navbar-header">
                <a class="navbar-brand" href="officer_dashboard.php">
                    <img src="img/logo.png" alt="Logo" class="header-logo" onerror="this.style.display='none'">
                    <span>CRIME INVESTIGATION SYSTEM</span>
                </a>
            </div>
        </div>
    </nav>

    <div class="sub-nav">
        <div class="container text-right">
            <a href="officer_dashboard.php" class="sub-nav-link">DASHBOARD</a>
            <a href="my_cases.php" class="sub-nav-link active">HOME</a>
            <a href="#" class="sub-nav-link">REPORTS</a>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="note-container">
                    <h3 style="margin-top:0; color:#1a237e; font-weight:700;">Add Investigation Note</h3>
                    <div class="case-info-tag">
                        <strong>Case:</strong> #<?php echo $case_id; ?> - <?php echo $case_data['case_title']; ?>
                    </div>
                    
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="note">Enter your update or observation:</label>
                            <textarea name="note" id="note" class="form-control" rows="8" placeholder="Write the investigation progress here..." required></textarea>
                            <small class="text-muted">This note will be appended to the case description with a timestamp.</small>
                        </div>
                        
                        <div style="margin-top: 25px;">
                            <button type="submit" name="submit_note" class="btn btn-submit">
                                <span class="glyphicon glyphicon-plus"></span> SAVE NOTE
                            </button>
                            <a href="view_files.php?case_id=<?php echo $case_id; ?>" class="btn btn-default" style="padding: 10px 20px;">CANCEL</a>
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