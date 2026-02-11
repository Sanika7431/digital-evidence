<?php
require("includes/common.php");

/* SECURITY CHECK - Only Admin can access */
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// १. Total Cases across the system
$res1 = mysqli_query($con, "SELECT COUNT(*) AS total FROM cases");
$total_cases = mysqli_fetch_assoc($res1)['total'] ?? 0;

// २. Total Officers (Users with role 'officer')
$res2 = mysqli_query($con, "SELECT COUNT(*) AS total FROM users WHERE role = 'officer'");
$total_officers = mysqli_fetch_assoc($res2)['total'] ?? 0;

// ३. Total Evidence Files
$res3 = mysqli_query($con, "SELECT COUNT(*) AS total FROM case_files");
$total_files = mysqli_fetch_assoc($res3)['total'] ?? 0;

// ४. Total Pending Cases (System-wide)
$res4 = mysqli_query($con, "SELECT COUNT(*) AS total FROM cases WHERE status = 'Pending' OR status = 'In Progress'");
$system_pending = mysqli_fetch_assoc($res4)['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | System Overview</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f4f7f9; color: #334155; }
        .navbar { background: #1e293b !important; padding: 0.8rem 0; border-bottom: 3px solid #ef4444; }
        .navbar-brand { font-weight: 800; letter-spacing: 1px; }
        .nav-link { font-weight: 500; }
        .stat-card { background: white; border-radius: 12px; padding: 20px; border: 1px solid #e2e8f0; }
        .stat-value { font-size: 1.5rem; font-weight: 700; color: #1e293b; }
        .stat-label { font-size: 0.85rem; color: #64748b; text-transform: uppercase; }
        .action-card { background: white; border-radius: 16px; transition: 0.3s; border: 1px solid #e2e8f0; height: 100%; display: flex; flex-direction: column; }
        .action-card:hover { transform: translateY(-8px); border-color: #ef4444; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .icon-circle { width: 50px; height: 50px; background: #fef2f2; color: #ef4444; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 20px; margin-bottom: 15px; }
        .btn-manage { background: #f8fafc; border: 1px solid #e2e8f0; font-weight: 600; width: 100%; transition: 0.3s; }
        .action-card:hover .btn-manage { background: #ef4444; color: white; border-color: #ef4444; }
    </style>
</head>
<body>

<?php include('includes/header.php'); ?>

<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container">
        <a class="navbar-brand" href="admin_dashboard.php">🔒 ADMIN PANEL</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navContent">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link active" href="admin_dashboard.php">Home</a></li>
                <li class="nav-item"><a class="nav-link active" href="signup_officer.php"> Add Officer</a></li>
                <li class="nav-item"><a class="nav-link active" href="signup_admin.php"> Add Admin</a></li>
                <li class="nav-item"><a class="nav-link active" href="manage_officers.php">Officer</a></li>
                <li class="nav-item"><a class="nav-link active" href="settings.php">Settings</a></li>
                <li class="nav-item"><a class="nav-link text-danger fw-bold" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h2 class="fw-bold m-0">Admin: <?php echo htmlspecialchars($_SESSION['name'] ?? 'Admin'); ?></h2>
            <p class="text-muted">Global System Monitoring & Control Center</p>
        </div>
        <div class="col-md-4 text-md-end">
            <span class="badge bg-danger px-3 py-2">Super Admin Access</span>
        </div>
    </div>

    <div class="row g-3 mb-5 text-center">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Total Cases</div>
                <div class="stat-value"><?php echo sprintf("%02d", $total_cases); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label text-primary">Active Officers</div>
                <div class="stat-value"><?php echo sprintf("%02d", $total_officers); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label text-success">Evidence Files</div>
                <div class="stat-value"><?php echo sprintf("%02d", $total_files); ?></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label text-warning">Pending Actions</div>
                <div class="stat-value"><?php echo sprintf("%02d", $system_pending); ?></div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 col-md-6">
            <div class="card action-card p-4">
                <div class="icon-circle">👮</div>
                <h5 class="fw-bold">Register Officer</h5>
                <p class="text-muted small">Create credentials for a new investigation officer.</p>
                <a href="signup_officer.php" class="btn btn-manage mt-auto">Add Officer</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card action-card p-4">
                <div class="icon-circle">👤</div>
                <h5 class="fw-bold">Register Admin</h5>
                <p class="text-muted small">Create another administrator account with full system access.</p>
                <a href="signup_admin.php" class="btn btn-manage mt-auto">Add Admin</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card action-card p-4">
                <div class="icon-circle">🔑</div>
                <h5 class="fw-bold">Security Settings</h5>
                <p class="text-muted small">Change your password or update security protocols.</p>
                <a href="settings.php" class="btn btn-manage mt-auto">Change Password</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card action-card p-4">
                <div class="icon-circle">👥</div>
                <h5 class="fw-bold">Manage Users</h5>
                <p class="text-muted small">View, Edit, or Deactivate accounts of existing staff.</p>
                <a href="manage_officers.php" class="btn btn-manage mt-auto">User Directory</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card action-card p-4">
                <div class="icon-circle">📊</div>
                <h5 class="fw-bold">Case Reports</h5>
                <p class="text-muted small">View system-wide case activity and detailed statistics.</p>
                <a href="all_cases.php" class="btn btn-manage mt-auto">Global Reports</a>
            </div>
        </div>

        <div class="col-lg-4 col-md-6">
            <div class="card action-card p-4">
                <div class="icon-circle">🛠️</div>
                <h5 class="fw-bold">System Logs</h5>
                <p class="text-muted small">Monitor who accessed what information and when.</p>
                <a href="access_logs.php" class="btn btn-manage mt-auto">View Logs</a>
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