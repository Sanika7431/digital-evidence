<?php
session_start();
require("includes/common.php");

if (isset($_SESSION['email'])) {
    $email = $_SESSION['email'];
    date_default_timezone_set('Asia/Kolkata');
    $current_time = date('Y-m-d H:i:s');

    
    $update_query = "UPDATE accesslogs SET LOGOUT_TIME = '$current_time' 
                     WHERE USER = '$email' AND LOGOUT_TIME IS NULL 
                     ORDER BY LOGGEDIN DESC LIMIT 1";
    
    mysqli_query($con, $update_query);
}

session_unset();
session_destroy();
header("Location: index.php");
exit;
?>