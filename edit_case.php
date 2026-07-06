<?php
require("includes/common.php");

// Security: Only Admin can edit
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

// Check if ID is provided
if (!isset($_GET['id'])) {
    header("Location: all_cases.php");
    exit;
}

$case_id = mysqli_real_escape_string($con, $_GET['id']);

// 1. Handle Form Update
if (isset($_POST['update_case'])) {
    $case_title = mysqli_real_escape_string($con, $_POST['case_title']);
    $case_type = mysqli_real_escape_string($con, $_POST['case_type']);
    $complainant = mysqli_real_escape_string($con, $_POST['complainant_name']);
    $location = mysqli_real_escape_string($con, $_POST['crime_location']);
    $accused = mysqli_real_escape_string($con, $_POST['accused_name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $officer_id = mysqli_real_escape_string($con, $_POST['officer_id']);
    $priority = mysqli_real_escape_string($con, $_POST['priority']);
    $status = mysqli_real_escape_string($con, $_POST['status']);

    $update_query = "UPDATE cases SET 
                    case_title = '$case_title', 
                    case_type = '$case_type', 
                    complainant_name = '$complainant', 
                    crime_location = '$location', 
                    accused_name = '$accused', 
                    description = '$description', 
                    officer_id = '$officer_id', 
                    status = '$status', 
                    priority = '$priority' 
                    WHERE id = '$case_id'";

    if (mysqli_query($con, $update_query)) {
        $success = "Case updated successfully!";
    } else {
        $error = "Update failed: " . mysqli_error($con);
    }
}

// 2. Fetch existing data
$fetch_query = "SELECT * FROM cases WHERE id = '$case_id'";
$res = mysqli_query($con, $fetch_query);
$case_data = mysqli_fetch_assoc($res);

// 3. Fetch all officers
$officer_query = "SELECT id, name FROM users WHERE role = 'officer'";
$officer_result = mysqli_query($con, $officer_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Case #<?php echo $case_id; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .form-container { max-width: 850px; margin: 40px auto; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section-title { border-bottom: 2px solid #fbbf24; padding-bottom: 8px; margin-bottom: 20px; font-weight: 700; color: #1e293b; font-size: 0.9rem; text-transform: uppercase; }
        .form-label { font-weight: 600; color: #475569; font-size: 0.9rem; }
        .btn-back { background-color: #e2e8f0; color: #475569; font-weight: 600; margin-bottom: 20px; border: none; text-decoration: none; padding: 8px 15px; border-radius: 8px; display: inline-block; }
        .btn-back:hover { background-color: #cbd5e1; color: #1e293b; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="form-container">
        
        <a href="all_cases.php" class="btn-back">← Back to Directory</a>

        <div class="mb-4">
            <h3 class="fw-bold mb-0">🛠️ Update Case Records</h3>
        </div>

        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success'>$success <a href='all_cases.php' class='alert-link fw-bold'>View All Cases</a></div>"; ?>

        <form action="" method="POST">
            <h5 class="section-title">Case Information</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <label class="form-label">Case Title</label>
                    <input type="text" name="case_title" class="form-control" value="<?php echo $case_data['case_title']; ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Category</label>
                    <select name="case_type" class="form-select">
                        <option value="Cyber Crime" <?php if($case_data['case_type'] == 'Cyber Crime') echo 'selected'; ?>>Cyber Crime</option>
                        <option value="Financial Fraud" <?php if($case_data['case_type'] == 'Financial Fraud') echo 'selected'; ?>>Financial Fraud</option>
                        <option value="Narcotics" <?php if($case_data['case_type'] == 'Narcotics') echo 'selected'; ?>>Narcotics</option>
                        <option value="Theft" <?php if($case_data['case_type'] == 'Theft') echo 'selected'; ?>>Theft</option>
                        <option value="Violent" <?php if($case_data['case_type'] == 'Violent') echo 'selected'; ?>>Violent</option>
                        <option value="Drug" <?php if($case_data['case_type'] == 'Drug') echo 'selected'; ?>>Drug</option>
                        <option value="kidnapping" <?php if($case_data['case_type'] == 'Kidnapping') echo 'selected'; ?>>Kidnapping</option>
                        <option value="Sexual" <?php if($case_data['case_type'] == 'Sexual') echo 'selected'; ?>>Sexual</option>
                        <option value="Terrorism" <?php if($case_data['case_type'] == 'Terrorism') echo 'selected'; ?>>Terrorism</option>
                        <option value="Traffic" <?php if($case_data['case_type'] == 'Traffic') echo 'selected'; ?>>Traffic</option>
                        <option value="Corruption" <?php if($case_data['case_type'] == 'Curruption') echo 'selected'; ?>>Corruption</option>
                        <option value="Environmental" <?php if($case_data['case_type'] == 'Environmental') echo 'selected'; ?>>Environmental</option>
                        <option value="Weapons" <?php if($case_data['case_type'] == 'weapons') echo 'selected'; ?>>Weapons</option>
                    </select>
                </div>
            </div>

            <h5 class="section-title">Parties & Location</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">Complainant Name</label>
                    <input type="text" name="complainant_name" class="form-control" value="<?php echo $case_data['complainant_name']; ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Accused Name</label>
                    <input type="text" name="accused_name" class="form-control" value="<?php echo $case_data['accused_name']; ?>" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Incident Location</label>
                    <input type="text" name="crime_location" class="form-control" value="<?php echo $case_data['crime_location']; ?>" required>
                </div>
            </div>

            <h5 class="section-title">Investigation Status</h5>
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Assigned Officer</label>
                    <select name="officer_id" class="form-select">
                        <?php while($off = mysqli_fetch_assoc($officer_result)): ?>
                            <option value="<?php echo $off['id']; ?>" <?php if($case_data['officer_id'] == $off['id']) echo 'selected'; ?>>
                                <?php echo $off['name']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Case Status</label>
                    <select name="status" class="form-select">
                        <option value="Pending" <?php if($case_data['status'] == 'Pending') echo 'selected'; ?>>Pending</option>
                        <option value="In Progress" <?php if($case_data['status'] == 'In Progress') echo 'selected'; ?>>In Progress</option>
                        <option value="Completed" <?php if($case_data['status'] == 'Completed') echo 'selected'; ?>>Completed</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Priority</label>
                    <select name="priority" class="form-select">
                        <option value="Low" <?php if($case_data['priority'] == 'Low') echo 'selected'; ?>>Low</option>
                        <option value="Medium" <?php if($case_data['priority'] == 'Medium') echo 'selected'; ?>>Medium</option>
                        <option value="High" <?php if($case_data['priority'] == 'High') echo 'selected'; ?>>High</option>
                        <option value="Critical" <?php if($case_data['priority'] == 'Critical') echo 'selected'; ?>>Critical</option>
                    </select>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">Case Description</label>
                <textarea name="description" class="form-control" rows="4"><?php echo $case_data['description']; ?></textarea>
            </div>

            <button type="submit" name="update_case" class="btn btn-warning w-100 py-2 fw-bold shadow-sm">SAVE CHANGES</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>