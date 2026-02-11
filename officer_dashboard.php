<?php
require("includes/common.php");

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'officer') {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION['id'])) {
    $email = $_SESSION['email'];
    $user_res = mysqli_query($con, "SELECT id FROM users WHERE email = '$email'");
    $user_data = mysqli_fetch_assoc($user_res);
    $_SESSION['id'] = $user_data['id'];
}

$officer_id = $_SESSION['id'];

$total_res = mysqli_query($con, "SELECT COUNT(*) as total FROM cases WHERE officer_id = '$officer_id'");
$total_cases = mysqli_fetch_assoc($total_res)['total'];

$pending_res = mysqli_query($con, "SELECT COUNT(*) as total FROM cases WHERE officer_id = '$officer_id' AND (status = 'Pending' OR status = 'In Progress')");
$pending_cases = mysqli_fetch_assoc($pending_res)['total'];

$completed_res = mysqli_query($con, "SELECT COUNT(*) as total FROM cases WHERE officer_id = '$officer_id' AND status = 'Completed'");
$completed_cases = mysqli_fetch_assoc($completed_res)['total'];

$urgent_res = mysqli_query($con, "SELECT COUNT(*) as total FROM cases WHERE officer_id = '$officer_id' AND priority = 'High' AND status != 'Completed'");
$urgent_cases = mysqli_fetch_assoc($urgent_res)['total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Portal | Secure Case Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; color: #334155; }
        .navbar { background: #0f172a !important; padding: 0.8rem 0; border-bottom: 3px solid #3b82f6; }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; }
        .nav-link { font-weight: 500; margin: 0 5px; transition: 0.3s; }
        .nav-link:hover { color: #3b82f6 !important; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.02); }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: #0f172a; }
        .stat-label { font-size: 0.85rem; color: #64748b; text-transform: uppercase; letter-spacing: 1px; }
        .action-card { background: white; border: none; border-radius: 16px; transition: all 0.3s ease; cursor: pointer; border: 1px solid #e2e8f0; }
        .action-card:hover { transform: translateY(-8px); box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1); border-color: #3b82f6; }
        .icon-circle { width: 50px; height: 50px; background: #eff6ff; color: #3b82f6; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 15px; }
        .btn-manage { background: #f8fafc; border: 1px solid #e2e8f0; color: #0f172a; font-weight: 600; border-radius: 8px; width: 100%; }
        .action-card:hover .btn-manage { background: #3b82f6; color: white; border-color: #3b82f6; }
    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="officer_dashboard.php">🛡️ OFFICER DASHBOARD</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="officer_dashboard.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="my_cases.php">Cases</a></li>
                <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold m-0"><?php echo htmlspecialchars($_SESSION['name']); ?></h2>
            <p class="text-muted">Investigation Command Center</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-primary px-3 py-2">Officer Level 1</span>
        </div>
    </div>

    <div class="row g-3 mb-5 text-center">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Assigned</div>
                <div class="stat-value"><?php echo sprintf("%02d", $total_cases); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label text-warning">Pending</div>
                <div class="stat-value"><?php echo sprintf("%02d", $pending_cases); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label text-success">Completed</div>
                <div class="stat-value"><?php echo sprintf("%02d", $completed_cases); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label text-danger">Urgent</div>
                <div class="stat-value"><?php echo sprintf("%02d", $urgent_cases); ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="card h-100 action-card p-4">
                <div class="icon-circle">📁</div>
                <h5 class="fw-bold">Active Cases</h5>
                <p class="text-muted small">Monitor ongoing case files, suspects, and assigned deadlines.</p>
                <a href="my_cases.php" class="btn btn-manage mt-auto">Open Manager</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card h-100 action-card p-4">
                <div class="icon-circle">📂</div>
                <h5 class="fw-bold">Upload Evidence</h5>
                <p class="text-muted small">Securely store digital footprints, documents, and media proofs.</p>
                <a href="my_cases.php" class="btn btn-manage mt-auto">Secure Upload</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card h-100 action-card p-4">
                <div class="icon-circle">🏛️</div>
                <h5 class="fw-bold">Digital Files</h5>
                <p class="text-muted small">Access centralized forensic reports and archived materials.</p>
                <a href="view_files.php" class="btn btn-manage mt-auto">Browse Archive</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card h-100 action-card p-4">
                <div class="icon-circle">✒️</div>
                <h5 class="fw-bold">Daily Logs</h5>
                <p class="text-muted small">Update your investigation journal and daily witness reports.</p>
                <a href="add_notes.php" class="btn btn-manage mt-auto">Add Notes</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card h-100 action-card p-4">
                <div class="icon-circle">⚖️</div>
                <h5 class="fw-bold">Update Status</h5>
                <p class="text-muted small">Transition case status between 'Active', 'Review', and 'Closed'.</p>
                <a href="my_cases.php" class="btn btn-manage mt-auto">Update Progress</a>
            </div>
        </div>
    </div>
</div>

<footer class="mt-5 pb-5">
    <?php include("includes/footer.php"); ?>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>