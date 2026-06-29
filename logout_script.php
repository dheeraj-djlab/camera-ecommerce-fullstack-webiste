<?php
session_start();

$is_admin_logout = false;
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    $is_admin_logout = true;
}

// Unset regular user session variables
if (isset($_SESSION['email'])) {
    unset($_SESSION['email']);
}
if (isset($_SESSION['user_id'])) {
    unset($_SESSION['user_id']);
}
if (isset($_SESSION['is_admin'])) { // Though deprecated for admin access, clear if set
    unset($_SESSION['is_admin']);
}

// Unset admin session variables
if (isset($_SESSION['admin_email'])) {
    unset($_SESSION['admin_email']);
}
if (isset($_SESSION['admin_id'])) {
    unset($_SESSION['admin_id']);
}
if (isset($_SESSION['admin_logged_in'])) {
    unset($_SESSION['admin_logged_in']);
}

// Destroy the session data on disk
session_destroy();

// Redirect based on who logged out
if ($is_admin_logout) {
    // Redirect admin to admin login page with a message
    header("location: admin_login.php?logout_message=You have been successfully logged out.");
} else {
    // Redirect regular user to main login page
    header("location: login.php?logout_message=You have been successfully logged out.");
}
exit;
?>