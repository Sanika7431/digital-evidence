<?php
require("includes/common.php");

/* ===== FORM CHECK ===== */
if (!isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['role'])) {
    header("Location: failed.php");
    exit;
}

/* ===== GET DATA ===== */
$email    = mysqli_real_escape_string($con, $_POST['email']);
$password = mysqli_real_escape_string($con, $_POST['password']);
$role     = mysqli_real_escape_string($con, $_POST['role']);

/* ===== PASSWORD ENCRYPT ===== */
$password = md5($password);

/* ===== QUERY ===== */
$query = "SELECT id, name, email, role 
          FROM users 
          WHERE email='$email' 
          AND password='$password' 
          AND role='$role'";

$result = mysqli_query($con, $query);

if (!$result || mysqli_num_rows($result) == 0) {
    header("Location: failed.php");
    exit;
}

/* ===== LOGIN SUCCESS ===== */
$row = mysqli_fetch_assoc($result);

$_SESSION['email'] = $row['email'];
$_SESSION['name']  = $row['name'];
$_SESSION['role']  = $row['role'];
$_SESSION['user_id'] = $row['id'];

/* ===== ACCESS LOG ===== */
$value = rand(10000, 99999);
$_SESSION['value'] = $value;

$logQuery = "INSERT INTO accesslogs (ID, USER, LOGGEDIN)
             VALUES ('$value', '$email', NOW())";
mysqli_query($con, $logQuery);

/* ===== REDIRECT ===== */
header("Location: success.php");
exit;
?>
