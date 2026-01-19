<?php
session_start();
session_unset();
session_destroy();

error_log("LOGOUT: User logged out");


header("Location: login-form.php?logout=success");
exit;
?>