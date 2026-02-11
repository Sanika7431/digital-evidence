<?php
require("includes/common.php");

// Security Check
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

// --- DELETE LOGIC ---
if (isset($_GET['delete_id']) && $_SESSION['role'] == 'admin') {
    $id = mysqli_real_escape_string($con, $_GET['delete_id']);
    $delete_query = "DELETE FROM cases WHERE id = '$id'";
    if (mysqli_query($con, $delete_query)) {
        header("Location: all_cases.php?msg=Case Deleted Successfully");
        exit;
    }
}

$query = "SELECT cases.*, users.name AS officer_name 
          FROM cases 
          LEFT JOIN users ON cases.officer_id = users.id 
          ORDER BY cases.created_at DESC";

$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Case Directory | Digital Evidence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .case-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 30px; }
        .section-title { border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 20px; font-weight: 700; color: #1e293b; }
        
        /* Light Solid Badges */
        .badge-completed { background-color: #d1fae5; color: #065f46; font-weight: 600; }
        .badge-progress { background-color: #dbeafe; color: #1e40af; font-weight: 600; }
        .badge-pending { background-color: #fef3c7; color: #92400e; font-weight: 600; }
        
        /* Custom Light Buttons with Black Text */
        .btn-light-view { background-color: #e0f2fe; color: black !important; border: 1px solid #bae6fd; }
        .btn-light-edit { background-color: #fef3c7; color: black !important; border: 1px solid #fde68a; }
        .btn-light-delete { background-color: #fee2e2; color: black !important; border: 1px solid #fecaca; }
        
        .btn-action { 
            font-size: 0.75rem; 
            font-weight: 700; 
            padding: 5px 12px; 
            text-transform: uppercase;
            border-radius: 6px;
            transition: opacity 0.2s;
            text-decoration: none;
            display: inline-block;
        }
        .btn-action:hover { opacity: 0.8; color: black; }

        /* Priority Dot Colors */
        .dot-critical { color: #b91c1c; }
        .dot-high { color: #dc2626; }
        .dot-medium { color: #d97706; }
        .dot-low { color: #16a34a; }

        /* Dashboard Link Style */
        .btn-back { background-color: #e2e8f0; color: #475569; font-weight: 600; border: none; text-decoration: none; padding: 6px 15px; border-radius: 8px; font-size: 0.85rem; }
        .btn-back:hover { background-color: #cbd5e1; color: #1e293b; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container-fluid px-4 mb-5">
    <div class="case-container">
        <div class="mb-3">
            <a href="admin_dashboard.php" class="btn-back">🏠 Back to Dashboard</a>
        </div>

        <div class="d-flex justify-content-between align-items-center section-title">
            <h3>📂 Evidence Case Directory</h3>
            <?php if($_SESSION['role'] == 'admin'): ?>
                <a href="add_case.php" class="btn btn-primary btn-sm fw-bold">CREATE CASE</a>
            <?php endif; ?>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success border-0 shadow-sm py-2"><?php echo htmlspecialchars($_GET['msg']); ?></div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Case Info</th>
                        <th>Parties</th>
                        <th>Officer</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_array($result)): ?>
                            <tr>
                                <td class="text-muted small">#<?php echo $row['id']; ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo $row['case_title']; ?></div>
                                    <small class="text-muted" style="font-size: 0.7rem;"><?php echo $row['case_type']; ?></small>
                                </td>
                                <td>
                                    <div style="font-size: 0.85rem;"><strong>By:</strong> <?php echo $row['complainant_name'] ?: 'N/A'; ?></div>
                                    <div class="text-danger" style="font-size: 0.85rem;"><strong>Vs:</strong> <?php echo $row['accused_name'] ?: 'Unknown'; ?></div>
                                </td>
                                <td class="small fw-semibold"><?php echo $row['officer_name'] ?: 'Pending'; ?></td>
                                <td>
                                    <?php 
                                        $p = $row['priority'];
                                        $dot_class = match($p) {
                                            'Critical' => 'dot-critical',
                                            'High' => 'dot-high',
                                            'Medium' => 'dot-medium',
                                            default => 'dot-low',
                                        };
                                    ?>
                                    <span class="<?php echo $dot_class; ?> small fw-bold">● <?php echo $p; ?></span>
                                </td>
                                <td>
                                    <?php 
                                        $s = $row['status'];
                                        $status_class = match($s) {
                                            'Completed' => 'badge-completed',
                                            'In Progress' => 'badge-progress',
                                            default => 'badge-pending',
                                        };
                                    ?>
                                    <span class="badge <?php echo $status_class; ?>"><?php echo $s; ?></span>
                                </td>
                                <td class="text-center">
                                    <a href="view_case_details.php?id=<?php echo $row['id']; ?>" class="btn-action btn-light-view">View</a>
                                    
                                    <?php if($_SESSION['role'] == 'admin'): ?>
                                        <a href="edit_case.php?id=<?php echo $row['id']; ?>" class="btn-action btn-light-edit">Edit</a>
                                        <a href="all_cases.php?delete_id=<?php echo $row['id']; ?>" 
                                           class="btn-action btn-light-delete" 
                                           onclick="return confirm('Delete record?')">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="7" class="text-center py-5 text-muted">No investigation records found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>