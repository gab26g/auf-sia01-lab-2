<?php
require 'db.php';

$response = ['success' => false, 'message' => ''];

$fullname = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($fullname) || empty($email) || empty($username) || empty($password)) {
    $response['message'] = "All fields are required.";
    echo json_encode($response);
    exit;
}


$checkUser = mysqli_prepare($conn, "SELECT id FROM users WHERE username = ?");
mysqli_stmt_bind_param($checkUser, "s", $username);
mysqli_stmt_execute($checkUser);
mysqli_stmt_store_result($checkUser);

if (mysqli_stmt_num_rows($checkUser) > 0) {
    $response['message'] = "This username is already taken.";
    echo json_encode($response);
    exit;
}


$checkEmail = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
mysqli_stmt_bind_param($checkEmail, "s", $email);
mysqli_stmt_execute($checkEmail);
mysqli_stmt_store_result($checkEmail);

if (mysqli_stmt_num_rows($checkEmail) > 0) {
    $response['message'] = "This email is already registered.";
    echo json_encode($response);
    exit;
}


$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$insert = "INSERT INTO users (fullname, email, username, passwd) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $insert);
mysqli_stmt_bind_param($stmt, "ssss", $fullname, $email, $username, $hashedPassword);

if (mysqli_stmt_execute($stmt)) {
    $response['success'] = true;
    $response['message'] = "Account created! Redirecting...";
} else {
    $response['message'] = "Database error. Please try again.";
}

echo json_encode($response);