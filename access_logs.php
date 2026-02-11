<?php
require("includes/common.php");


if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}


$query = "SELECT * FROM accesslogs ORDER BY LOGGEDIN DESC";
$result = mysqli_query($con, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Logs | Digital Evidence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .log-container { max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .table thead { background-color: #1e293b; color: white; }
        .status-active { color: #10b981; font-weight: bold; animation: blink 1.5s infinite; }
        @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0.4; } 100% { opacity: 1; } }
        .btn-nav { background-color: #e2e8f0; color: #475569; font-weight: 600; padding: 8px 15px; border-radius: 8px; text-decoration: none; font-size: 0.85rem; }
        .btn-nav:hover { background-color: #cbd5e1; color: #1e293b; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="log-container">
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <a href="admin_dashboard.php" class="btn-nav">🏠 Dashboard</a>
            </div>
            <h3 class="fw-bold m-0 text-dark">🛡️ Access Logs</h3>
        </div>

        <div class="table-responsive">
            <table class="table table-hover border align-middle">
                <thead>
                    <tr>
                        <th>Log ID</th>
                        <th>User Email</th>
                        <th>Check-in (Login)</th>
                        <th>Check-out (Logout)</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td class="text-muted small">#<?php echo $row['ID']; ?></td>
                        <td class="fw-semibold"><?php echo htmlspecialchars($row['USER']); ?></td>
                        <td>
                            <small class="text-primary fw-bold">
                                <?php echo date('d M Y, h:i A', strtotime($row['LOGGEDIN'])); ?>
                            </small>
                        </td>
                        <td>
                            <?php if(!empty($row['LOGOUT_TIME'])): ?>
                                <small class="text-danger fw-bold">
                                    <?php echo date('d M Y, h:i A', strtotime($row['LOGOUT_TIME'])); ?>
                                </small>
                            <?php else: ?>
                                <span class="text-muted small">--</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if(empty($row['LOGOUT_TIME'])): ?>
                                <span class="status-active">● Active Now</span>
                            <?php else: ?>
                                <span class="badge bg-light text-secondary border">Logged Out</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="text-center py-4 text-muted">No login activity found.</div>
        <?php endif; ?>

    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>