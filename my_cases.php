<?php
require("includes/common.php");

// Session Check
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'officer') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// --- Status Update Logic ---
if(isset($_POST['update_status'])) {
    $case_id = mysqli_real_escape_string($con, $_POST['case_id']);
    $new_status = mysqli_real_escape_string($con, $_POST['status']);
    mysqli_query($con, "UPDATE cases SET status='$new_status' WHERE id='$case_id' AND officer_id='$user_id'");
    
    $redir_filter = isset($_GET['filter']) ? $_GET['filter'] : 'all';
    header("Location: my_cases.php?filter=" . $redir_filter);
    exit;
}

// --- Search and Redirect Logic for Navbar Report ---
if(isset($_GET['report_search'])) {
    $r_search = mysqli_real_escape_string($con, $_GET['report_search']);
    $find_query = "SELECT id FROM cases WHERE officer_id = '$user_id' AND (id = '$r_search' OR case_title LIKE '%$r_search%') LIMIT 1";
    $find_res = mysqli_query($con, $find_query);
    if($row = mysqli_fetch_assoc($find_res)) {
        header("Location: update_case.php?case_id=" . $row['id']);
        exit;
    } else {
        echo "<script>alert('Case not found!'); window.location.href='my_cases.php';</script>";
        exit;
    }
}

// --- Dynamic Counts Logic ---
$counts_query = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'In Progress' THEN 1 ELSE 0 END) as in_progress,
    SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) as completed,
    SUM(CASE WHEN priority = 'High' AND status != 'Completed' THEN 1 ELSE 0 END) as urgent
    FROM cases WHERE officer_id = '$user_id'";
$counts = mysqli_fetch_assoc(mysqli_query($con, $counts_query));

// --- Filter & Search Logic ---
$search = isset($_GET['search']) ? mysqli_real_escape_string($con, $_GET['search']) : '';
$filter = isset($_GET['filter']) ? mysqli_real_escape_string($con, $_GET['filter']) : 'all';

$where = "WHERE officer_id = '$user_id'";

if($filter == 'pending') {
    $where .= " AND status = 'Pending'";
} elseif($filter == 'in_progress') {
    $where .= " AND status = 'In Progress'";
} elseif($filter == 'completed') {
    $where .= " AND status = 'Completed'";
} elseif($filter == 'urgent') {
    $where .= " AND priority = 'High' AND status != 'Completed'";
}

if($search) {
    $where .= " AND (case_title LIKE '%$search%' OR id LIKE '%$search%' OR case_type LIKE '%$search%')";
}

$result = mysqli_query($con, "SELECT * FROM cases $where ORDER BY (priority = 'High') DESC, created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Officer Portal | Case Management</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    
    <style>
        body { background-color: #f0f2f5; font-family: 'Segoe UI', sans-serif; }
        .main-header { background-color: #0d1b3e !important; border: none; border-radius: 0; margin-bottom: 0; }
        .navbar-brand { display: flex; align-items: center; color: #fff !important; font-weight: 700; letter-spacing: 1px; }
        .header-logo { height: 35px; margin-right: 12px; }
        .sub-nav { background: #1a237e; border-bottom: 4px solid #ffca28; }
        .sub-nav-link { color: #fff; padding: 15px 20px; display: inline-block; text-decoration: none !important; font-weight: 600; transition: 0.3s; cursor: pointer; }
        .sub-nav-link:hover { background: rgba(255,255,255,0.1); color: #ffca28; }
        .sub-nav-link.active { background: rgba(255,255,255,0.15); color: #ffca28; }
        .stats-container { display: flex; gap: 12px; margin: 25px 0; flex-wrap: wrap; }
        .card-box { 
            flex: 1; min-width: 150px; background: #fff; padding: 15px; 
            border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.07); 
            text-align: center; border-bottom: 4px solid #0d1b3e;
            text-decoration: none !important; color: inherit; transition: 0.3s;
        }
        .card-box:hover { transform: translateY(-5px); box-shadow: 0 6px 12px rgba(0,0,0,0.12); }
        .card-box.active-card { background: #f8f9ff; border-bottom-width: 6px; }
        .card-box p { font-size: 11px; color: #666; font-weight: bold; text-transform: uppercase; margin: 0; }
        .card-box h2 { margin: 5px 0; font-weight: 800; color: #222; }
        .table-wrapper { background: #fff; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); overflow: hidden; margin-bottom: 40px; }
        .badge-prio { padding: 5px 10px; border-radius: 5px; font-weight: bold; color: #fff; font-size: 10px; }
        .main-footer { background-color: #0d1b3e; color: #d1d1d1; padding: 25px 0; text-align: center; border-top: 4px solid #ffca28; }
        .btn-action { margin-bottom: 2px; }
    </style>

    <script>
        function openReportSearch() {
            var caseKey = prompt("Enter Case ID or Case Title to update:");
            if (caseKey != null && caseKey != "") {
                window.location.href = "my_cases.php?report_search=" + encodeURIComponent(caseKey);
            }
        }
    </script>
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
            <a onclick="openReportSearch()" class="sub-nav-link">UPDATE</a>
        </div>
    </div>

    <div class="container">
        <div class="row" style="margin-top: 20px;">
            <div class="col-md-6">
                <h2 style="font-weight: 700; color: #0d1b3e;">Investigation Records</h2>
                <p class="text-muted">Currently viewing: <b><?php echo strtoupper(str_replace('_', ' ', $filter)); ?></b></p>
            </div>
            <div class="col-md-6" style="margin-top: 15px;">
                <form action="" method="GET" class="input-group">
                    <input type="hidden" name="filter" value="<?php echo $filter; ?>">
                    <input type="text" name="search" class="form-control" placeholder="Search Case..." value="<?php echo htmlspecialchars($search); ?>">
                    <span class="input-group-btn">
                        <button class="btn btn-primary" style="background:#0d1b3e; border:none;">Search</button>
                    </span>
                </form>
            </div>
        </div>

        <div class="stats-container">
            <a href="my_cases.php?filter=all" class="card-box <?php if($filter=='all') echo 'active-card'; ?>">
                <p>Total Assigned</p>
                <h2><?php echo $counts['total'] ?? 0; ?></h2>
            </a>
            <a href="my_cases.php?filter=pending" class="card-box <?php if($filter=='pending') echo 'active-card'; ?>" style="border-color: #fbc02d;">
                <p>Pending</p>
                <h2 class="text-warning"><?php echo $counts['pending'] ?? 0; ?></h2>
            </a>
            <a href="my_cases.php?filter=in_progress" class="card-box <?php if($filter=='in_progress') echo 'active-card'; ?>" style="border-color: #0288d1;">
                <p>In Progress</p>
                <h2 style="color: #0288d1;"><?php echo $counts['in_progress'] ?? 0; ?></h2>
            </a>
            <a href="my_cases.php?filter=completed" class="card-box <?php if($filter=='completed') echo 'active-card'; ?>" style="border-color: #2e7d32;">
                <p>Completed</p>
                <h2 class="text-success"><?php echo $counts['completed'] ?? 0; ?></h2>
            </a>
            <a href="my_cases.php?filter=urgent" class="card-box <?php if($filter=='urgent') echo 'active-card'; ?>" style="border-color: #d32f2f;">
                <p>Urgent</p>
                <h2 class="text-danger"><?php echo $counts['urgent'] ?? 0; ?></h2>
            </a>
        </div>

        <div class="table-wrapper">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>CASE ID</th>
                            <th>DETAILS</th>
                            <th>PRIORITY</th>
                            <th width="180">STATUS</th>
                            <th class="text-center">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td><b style="color:#1a237e;">#<?php echo $row['id']; ?></b></td>
                                <td>
                                    <div style="font-weight:600;"><?php echo $row['case_title']; ?></div>
                                    <small class="text-muted"><?php echo $row['case_type']; ?></small>
                                </td>
                                <td>
                                    <span class="badge-prio <?php echo ($row['priority'] == 'High') ? 'label-danger' : 'label-info'; ?>">
                                        <?php echo strtoupper($row['priority']); ?>
                                    </span>
                                </td>
                                <td>
                                    <form method="POST" action="my_cases.php?filter=<?php echo $filter; ?>">
                                        <input type="hidden" name="case_id" value="<?php echo $row['id']; ?>">
                                        <select name="status" class="form-control input-sm" onchange="this.form.submit()">
                                            <option value="Pending" <?php if($row['status']=='Pending') echo 'selected'; ?>>Pending</option>
                                            <option value="In Progress" <?php if($row['status']=='In Progress') echo 'selected'; ?>>In Progress</option>
                                            <option value="Completed" <?php if($row['status']=='Completed') echo 'selected'; ?>>Completed</option>
                                        </select>
                                        <input type="hidden" name="update_status" value="1">
                                    </form>
                                </td>
                                <td class="text-center">
                                    <a href="update_case.php?case_id=<?php echo $row['id']; ?>" class="btn btn-xs btn-warning btn-action">UPLOAD</a>
                                    <a href="view_files.php?case_id=<?php echo $row['id']; ?>" class="btn btn-xs btn-default border btn-action">VIEW</a>
                                    <a href="add_notes.php?case_id=<?php echo $row['id']; ?>" class="btn btn-xs btn-primary btn-action">NOTE</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center" style="padding:20px;">No cases found in this category.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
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