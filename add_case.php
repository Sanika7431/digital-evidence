<?php
require("includes/common.php");

// Security: Only logged-in Admin can create a case
if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

// Fetch all officers for the dropdown menu
$officer_query = "SELECT id, name FROM users WHERE role = 'officer'";
$officer_result = mysqli_query($con, $officer_query);

if (isset($_POST['submit_case'])) {
    $case_title = mysqli_real_escape_string($con, $_POST['case_title']);
    $case_type = mysqli_real_escape_string($con, $_POST['case_type']);
    $complainant = mysqli_real_escape_string($con, $_POST['complainant_name']);
    $location = mysqli_real_escape_string($con, $_POST['crime_location']);
    $accused = mysqli_real_escape_string($con, $_POST['accused_name']);
    $description = mysqli_real_escape_string($con, $_POST['description']);
    $officer_id = mysqli_real_escape_string($con, $_POST['officer_id']);
    $priority = mysqli_real_escape_string($con, $_POST['priority']);
    $status = "Pending"; 

    $insert_query = "INSERT INTO cases (case_title, case_type, complainant_name, crime_location, accused_name, description, officer_id, status, priority, created_at) 
                     VALUES ('$case_title', '$case_type', '$complainant', '$location', '$accused', '$description', '$officer_id', '$status', '$priority', NOW())";

    if (mysqli_query($con, $insert_query)) {
        $success = "Case successfully registered!";
    } else {
        $error = "Database Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Case | Digital Evidence Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f9; font-family: 'Inter', sans-serif; }
        .form-container { max-width: 800px; margin: 40px auto; background: white; padding: 35px; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .section-title { border-bottom: 2px solid #3b82f6; padding-bottom: 10px; margin-bottom: 25px; font-weight: 700; color: #1e293b; font-size: 1rem; text-transform: uppercase; letter-spacing: 1px; }
        .form-label { font-weight: 600; color: #475569; }
        .btn-primary { background-color: #3b82f6; border: none; }
        .btn-primary:hover { background-color: #2563eb; }
    </style>
</head>
<body>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="form-container">
        <h3 class="fw-bold text-center mb-4">👮 Case Registration Form</h3>

        <?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
        <?php if($success) echo "<div class='alert alert-success text-center'>$success</div>"; ?>

        <form action="" method="POST">
            <h5 class="section-title text-primary">I. Case Identification</h5>
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label class="form-label">Case Title </label>
                    <input type="text" name="case_title" class="form-control" placeholder="e.g. Unauthorized Server Access" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label class="form-label">Case Type</label>
                    <select name="case_type" class="form-select" required>
                        <option value="Cyber Crime">Cyber Crime</option>
                        <option value="Financial Fraud">Financial Fraud</option>
                        <option value="Narcotics">Narcotics</option>
                        <option value="Theft/Robbery">Theft/Robbery</option>
                        <option value="Forensic Analysis">Forensic Analysis</option>
                    </select>
                </div>
            </div>

            <h5 class="section-title text-primary mt-4">II. Parties Involved & Location</h5>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Complainant Name</label>
                    <input type="text" name="complainant_name" class="form-control" placeholder="Person filing the complaint" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label text-danger"> Suspect Name</label>
                    <input type="text" name="accused_name" class="form-control" placeholder="Primary suspect " required>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Incident Location</label>
                    <input type="text" name="crime_location" class="form-control" placeholder="Full address or location coordinates" required>
                </div>
            </div>

            <h5 class="section-title text-primary mt-4">III. Investigation & Assignment</h5>
            <div class="mb-3">
                <label class="form-label">Incident Description and Evidence Summary</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Describe the nature of the case and initial evidence found..." required></textarea>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Assign to Investigating Officer</label>
                    <select name="officer_id" class="form-select" required>
                        <option value="" disabled selected>Choose an Officer</option>
                        <?php while($officer = mysqli_fetch_assoc($officer_result)): ?>
                            <option value="<?php echo $officer['id']; ?>">
                                <?php echo $officer['name']; ?> (ID: <?php echo $officer['id']; ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-4">
                    <label class="form-label">Priority Status</label>
                    <select name="priority" class="form-select" required>
                        <option value="Low">Low Priority</option>
                        <option value="Medium" selected>Medium Priority</option>
                        <option value="High">High Priority</option>
                        <option value="Critical">Critical / Immediate</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="submit_case" class="btn btn-primary w-100 py-3 fw-bold">REGISTER CASE </button>
            
            <div class="text-center mt-3">
                <a href="all_cases.php" class="btn btn-link text-decoration-none">← View Case Directory</a>
            </div>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

</body>
</html>