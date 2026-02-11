<?php
require("includes/common.php");

// Session Check
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'officer') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$case_id = isset($_GET['case_id']) ? mysqli_real_escape_string($con, $_GET['case_id']) : '';

// --- Fetch Full Case Details ---
$case_query = "SELECT * FROM cases WHERE id='$case_id' AND officer_id='$user_id'";
$case_res = mysqli_query($con, $case_query);

if (mysqli_num_rows($case_res) == 0) {
    header("Location: my_cases.php");
    exit;
}
$case_data = mysqli_fetch_assoc($case_res);

// --- Fetch all files for this case ---
$files_query = "SELECT * FROM case_files WHERE case_id = '$case_id' ORDER BY uploaded_at DESC";
$files_result = mysqli_query($con, $files_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Case Details | Officer Portal</title>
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
        
        .details-wrapper { background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); padding: 25px; margin-top: 20px; border-top: 5px solid #1a237e; }
        .info-label { color: #888; font-size: 11px; text-transform: uppercase; font-weight: bold; margin-bottom: 2px; }
        .info-value { color: #222; font-size: 15px; font-weight: 600; margin-bottom: 15px; }
        
        .table-wrapper { background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); overflow: hidden; margin-top: 20px; margin-bottom: 60px; padding: 20px; }
        .main-footer { background-color: #0d1b3e; color: #d1d1d1; padding: 25px 0; text-align: center; border-top: 4px solid #ffca28; margin-top: 50px; }
        .btn-view { background: #1a237e; color: white; }
        .btn-view:hover { background: #0d1b3e; color: #ffca28; }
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
        <div class="details-wrapper">
            <h3 style="margin-top:0; color:#1a237e; font-weight:700;">Full Case Details: #<?php echo $case_data['id']; ?></h3>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <p class="info-label">Case Title</p>
                    <p class="info-value"><?php echo $case_data['case_title']; ?></p>
                    
                    <p class="info-label">Case Type</p>
                    <p class="info-value"><?php echo $case_data['case_type']; ?></p>
                </div>
                <div class="col-md-4">
                    <p class="info-label">Status</p>
                    <p class="info-value">
                        <span class="label <?php echo ($case_data['status']=='Completed') ? 'label-success' : 'label-warning'; ?>">
                            <?php echo strtoupper($case_data['status']); ?>
                        </span>
                    </p>
                    
                    <p class="info-label">Priority</p>
                    <p class="info-value">
                        <span class="text-<?php echo ($case_data['priority']=='High') ? 'danger' : 'info'; ?>">
                            <?php echo strtoupper($case_data['priority']); ?>
                        </span>
                    </p>
                </div>
                <div class="col-md-4">
                    <p class="info-label">Registered Date</p>
                    <p class="info-value"><?php echo date("d M Y", strtotime($case_data['created_at'])); ?></p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <p class="info-label">Investigation Description & Notes</p>
                    <div style="background:#f9f9f9; padding:15px; border-radius:8px; border:1px solid #eee; min-height:100px; white-space: pre-wrap;"><?php echo $case_data['description']; ?></div>
                </div>
            </div>
        </div>

        <div class="table-wrapper">
            <h4 style="font-weight: 700; color: #0d1b3e;"><span class="glyphicon glyphicon-paperclip"></span> Attached Evidence Files</h4>
            <hr>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr style="background: #f0f2f5;">
                            <th>FILE NAME</th>
                            <th>UPLOADED DATE</th>
                            <th class="text-right">ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($files_result) > 0): ?>
                            <?php while($file = mysqli_fetch_assoc($files_result)): 
                                $file_name = basename($file['file_path']);
                            ?>
                                <tr>
                                    <td style="vertical-align: middle;">
                                        <span class="glyphicon glyphicon-file"></span> &nbsp; <?php echo $file_name; ?>
                                    </td>
                                    <td style="vertical-align: middle;"><?php echo date("d M Y, h:i A", strtotime($file['uploaded_at'])); ?></td>
                                    <td class="text-right">
                                        <a href="<?php echo $file['file_path']; ?>" target="_blank" class="btn btn-sm btn-view">
                                            <span class="glyphicon glyphicon-eye-open"></span> VIEW FILE
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="3" class="text-center" style="padding: 30px;">
                                    <p class="text-muted">No evidence files uploaded yet for this case.</p>
                                    <a href="update_case.php?case_id=<?php echo $case_id; ?>" class="btn btn-warning btn-sm">Upload Evidence Now</a>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <div style="margin-top: 20px;">
                <a href="my_cases.php" class="btn btn-default"><span class="glyphicon glyphicon-arrow-left"></span> Back to Cases</a>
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