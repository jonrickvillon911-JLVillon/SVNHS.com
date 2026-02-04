<?php
$host = "sql311.infinityfree.com"; // Replace with your actual host
$user = "if0_40187403"; // Replace with your InfinityFree username
$pass = "IuXfroEAkfET"; // Replace with your MySQL password
$db   = "if0_40187403_svnhs_budgetsystem"; // Replace with your database name

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
