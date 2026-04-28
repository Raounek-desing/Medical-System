<?php
session_start();
// If user is not logged in, send them back to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

function checkRole($requiredRole) {
    if ($_SESSION['role'] !== $requiredRole) {
        echo "Access Denied. You do not have permission to view this page.";
        exit();
    }
}
?>