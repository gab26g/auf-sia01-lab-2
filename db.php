<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "sia01_lab2";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    error_log("DATABASE_CONNECTION_FAILED: " . mysqli_connect_error());
    die("Database connection failed. Please try again later.");
}
?>
