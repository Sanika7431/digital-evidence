<?php
require("includes/common.php");

// Security Check
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

// Get Case ID from URL
if (!isset($_GET['id'])) {
    header("Location: all_cases.php");
    exit;
}

$case_id = mysqli_real_escape_string($con, $_GET['id']);

// Fetch detailed case info with Officer name
$query = "SELECT cases.*, users.name AS officer_name, users.contact AS officer_contact 
          FROM cases 
          LEFT JOIN users ON cases.officer_id = users.id 
          WHERE cases.id = '$case_id'";

$result = mysqli_query($con, $query);
$case = mysqli_fetch_assoc($result);

if (!$case) {
    echo "Case not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Details | #<?php echo $case['id']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .details-card { background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; margin-top: 30px; }
        .case-header { background: #1e293b; color: white; padding: 25px; }
        .info-label { color: #64748b; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; }
        .info-value { color: #1e293b; font-weight: 600; font-size: 1.05rem; margin-bottom: 20px; }
        .description-box { background: #f8fafc; border-left: 4px solid #3b82f6; padding: 20px; border-radius: 8px; }
        .status-pill { padding: 6px 16px; border-radius: 20px; font-weight: 700; font-size: 0.85rem; }
        
        /* Light BG Styles */
        .bg-light-blue { background-color: #e0f2fe; color: #0369a1; }
        .bg-light-green { background-color: #dcfce7; color: #15803d; }
        .bg-light-yellow { background-color: #fef3c7; color: #92400e; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container mb-5">
    <div class="d-flex justify-content-between align-items-center mt-4">
        <a href="all_cases.php" class="btn btn-outline-secondary btn-sm fw-bold">← BACK TO LIST</a>
        <div>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="edit_case.php?id=<?php echo $case['id']; ?>" class="btn btn-warning btn-sm fw-bold px-3">UPDATE CASE</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="details-card">
        <div class="case-header d-flex justify-content-between align-items-center">
            <div>
                <span class="badge bg-primary mb-2"><?php echo $case['case_type']; ?></span>
                <h2 class="mb-0 fw-bold"><?php echo $case['case_title']; ?></h2>
                <small class="opacity-75">Registered on: <?php echo date('F j, Y, g:i a', strtotime($case['created_at'])); ?></small>
            </div>
            <div class="text-end">
                <div class="info-label text-white-50">Current Status</div>
                <span class="status-pill <?php echo ($case['status'] == 'Completed') ? 'bg-light-green' : 'bg-light-blue'; ?>">
                    <?php echo strtoupper($case['status']); ?>
                </span>
            </div>
        </div>

        <div class="p-4 p-md-5">
            <div class="row">
                <div class="col-md-6 border-end">
                    <h5 class="fw-bold mb-4 text-primary">Involved Parties</h5>
                    
                    <div class="info-label">Complainant </div>
                    <div class="info-value"><?php echo $case['complainant_name'] ?: 'Not Disclosed'; ?></div>

                    <div class="info-label">Suspect </div>
                    <div class="info-value text-danger"><?php echo $case['accused_name'] ?: 'Under Investigation'; ?></div>

                    <div class="info-label">Incident Location</div>
                    <div class="info-value"><i class="bi bi-geo-alt"></i> <?php echo $case['crime_location'] ?: 'Unknown'; ?></div>
                </div>

                <div class="col-md-6 ps-md-5">
                    <h5 class="fw-bold mb-4 text-primary">Investigation Team</h5>

                    <div class="info-label">Assigned Officer</div>
                    <div class="info-value"><?php echo $case['officer_name'] ?: 'Waiting for Assignment'; ?></div>

                    <div class="info-label">Officer Contact</div>
                    <div class="info-value"><?php echo $case['officer_contact'] ?: 'N/A'; ?></div>

                    <div class="info-label">Case Priority</div>
                    <div class="info-value">
                        <span class="text-<?php echo ($case['priority'] == 'Critical' || $case['priority'] == 'High') ? 'danger' : 'warning'; ?>">
                            ● <?php echo $case['priority']; ?>
                        </span>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <div class="row">
                <div class="col-12">
                    <h5 class="fw-bold mb-3 text-primary">Case Description & Evidence Summary</h5>
                    <div class="description-box">
                        <p class="mb-0 text-dark" style="line-height: 1.6; white-space: pre-line;">
                            <?php echo $case['description']; ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>