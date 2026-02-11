<?php
require("includes/common.php");

// Security: Only logged-in Admin can access this page
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

// Handle Delete Request
if (isset($_GET['delete_id'])) {
    $delete_id = mysqli_real_escape_string($con, $_GET['delete_id']);
    $delete_query = "DELETE FROM users WHERE id = '$delete_id' AND role = 'officer'";
    if (mysqli_query($con, $delete_query)) {
        header("Location: manage_officers.php?msg=Officer Deleted Successfully");
    }
}

// Fetch all officers
$query = "SELECT * FROM users WHERE role = 'officer' ORDER BY id DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Officers | Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .table-container { background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); margin-top: 30px; }
        .officer-img { width: 45px; height: 45px; border-radius: 50%; object-fit: cover; border: 2px solid #3b82f6; }
        .badge-dept { background-color: #e0e7ff; color: #4338ca; font-weight: 600; padding: 5px 10px; border-radius: 8px; font-size: 0.85rem; }
        .section-title { border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 20px; font-weight: 700; color: #1e293b; }
        .btn-add { background-color: #3b82f6; color: white; font-weight: 600; }
        .btn-add:hover { background-color: #2563eb; color: white; }
        .btn-nav-custom { background-color: #e2e8f0; color: #475569; font-weight: 600; border: none; text-decoration: none; padding: 8px 15px; border-radius: 8px; display: inline-block; font-size: 0.85rem; }
        .btn-nav-custom:hover { background-color: #cbd5e1; color: #1e293b; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="table-container">
        
        <div class="mb-3">
            <a href="admin_dashboard.php" class="btn-nav-custom">Back to Dashboard</a>
        </div>

        <div class="d-flex justify-content-between align-items-center section-title">
            <h3>👮 Registered Investigation Officers</h3>
            <a href="signup_officer.php" class="btn btn-add">+ Add New Officer</a>
        </div>

        <?php if(isset($_GET['msg'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo $_GET['msg']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Badge ID</th>
                        <th>Name</th>
                        <th>Department / Team</th>
                        <th>Contact</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(mysqli_num_rows($result) > 0): ?>
                        <?php while($row = mysqli_fetch_array($result)): ?>
                            <tr>
                                <td>
                                    <?php if(!empty($row['image'])): ?>
                                        <img src="<?php echo $row['image']; ?>" class="officer-img" alt="Profile">
                                    <?php else: ?>
                                        <img src="img/default_user.png" class="officer-img" alt="Default">
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold text-primary"><?php echo $row['officer_badge_id']; ?></td>
                                <td>
                                    <div class="fw-bold"><?php echo $row['name']; ?></div>
                                    <small class="text-muted"><?php echo $row['email']; ?></small>
                                </td>
                                <td>
                                    <span class="badge-dept"><?php echo $row['department']; ?></span><br>
                                    <small class="text-muted">Team: <?php echo $row['team']; ?></small>
                                </td>
                                <td><?php echo $row['contact']; ?></td>
                                <td>
                                    <a href="manage_officers.php?delete_id=<?php echo $row['id']; ?>" 
                                       class="btn btn-outline-danger btn-sm" 
                                       onclick="return confirm('Are you sure you want to remove this officer?')">
                                       Remove
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">No officers found in the records.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-4">
            <a href="dashboard.php" class="text-secondary small text-decoration-none">Go back to dashboard panel</a>
        </div>

    </div>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>