<?php
session_start();

/* ===== DATABASE CONNECTION ===== */
$servername = "localhost";
$username   = "root";
$password   = "";
$database   = "digital_evidence";
$port       = 3307;   //  MariaDB port

$con = mysqli_connect($servername, $username, $password, $database, $port);

if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
