<?php
session_start();
require 'db.php';

$response = ['success' => false, 'message' => ''];

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($username) || empty($password)) {
    $response['message'] = "Please enter both username and password.";
    echo json_encode($response);
    exit;
}

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['passwd'])) {

    $_SESSION['is_logged_in'] = true;
    $_SESSION['username'] = $user['username'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['fullname'] = $user['fullname'];
    $_SESSION['login_time'] = date("Y-m-d H:i:s");

    error_log("LOGIN_SUCCESS: User $username logged in successfully");

    $response['success'] = true;
    $response['message'] = "Login successful! Redirecting...";
} else {
    error_log("LOGIN_FAILED: Invalid login attempt for username $username");
    $response['message'] = "Invalid username or password.";
}

echo json_encode($response);


