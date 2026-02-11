<?php
require("includes/common.php");
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'officer') {
    header("Location: index.php"); exit;
}

$case_id = $_GET['case_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $file_name = $_FILES['evidence']['name'];
    $file_tmp  = $_FILES['evidence']['tmp_name'];
    $destination = "uploads/".$file_name;

    if(move_uploaded_file($file_tmp, $destination)){
        $query = "INSERT INTO evidence(case_id, file_name, uploaded_by, uploaded_at)
                  VALUES('$case_id', '$file_name', '{$_SESSION['user_id']}', NOW())";
        mysqli_query($con, $query);
        $msg = "File uploaded successfully!";
    } else { $msg = "Failed to upload file."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Upload Evidence</title>
<link rel="stylesheet" href="css/bootstrap.css">
<link rel="stylesheet" href="css/main.css">
</head>
<body>
<?php include("includes/header.php"); ?>

<div class="container mt-5">
<h2>Upload Evidence</h2>
<?php if(isset($msg)) echo "<div class='alert alert-info'>$msg</div>"; ?>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label>Choose File</label>
        <input type="file" name="evidence" class="form-control" required>
    </div>
    <button class="btn btn-success">Upload</button>
</form>
<a href="dashboard.php" class="btn btn-secondary mt-3">Back to Dashboard</a>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
