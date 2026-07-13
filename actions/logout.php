<?php
session_start();

/* Remove all session data */
$_SESSION = [];

/* Destroy session */
if (session_status() === PHP_SESSION_ACTIVE) {
    session_destroy();
}

/* Start a fresh session for flash message */
session_start();
$_SESSION['flash'] = [
    "type" => "success",
    "message" => "You have been logged out successfully."
];

/* Redirect to login page */
header("Location: ../pages/login.php");
exit();
?>