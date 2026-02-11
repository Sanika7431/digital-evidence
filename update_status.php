<?php
require("includes/common.php");
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'officer') {
    header("Location: index.php"); exit;
}

$case_id = $_GET['case_id'] ?? '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $status = mysqli_real_escape_string($con, $_POST['status']);
    mysqli_query($con, "UPDATE cases SET status='$status' WHERE case_id='$case_id'");
    $msg = "Case status updated!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Update Status</title>
<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="css/main.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<div class="container mt-5">
<h2>Update Status for Case #<?php echo $case_id; ?></h2>
<?php if(isset($msg)) echo "<div class='alert alert-success'>$msg</div>"; ?>
<form method="POST">
    <div class="mb-3">
        <select name="status" class="form-control" required>
            <option value="">--Select Status--</option>
            <option value="Pending">Pending</option>
            <option value="Investigating">Investigating</option>
            <option value="Completed">Completed</option>
        </select>
    </div>
    <button class="btn btn-secondary">Update Status</button>
</form>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
