<?php
require("common.php");

if (!isset($_POST['email']) || !isset($_POST['password'])) {
    header('location: admin_login.php?error=Please fill in all fields.');
    exit;
}

$email = $_POST['email'];
$password = $_POST['password']; // Plain text password from form

// Escape email to prevent SQL injection
$email_escaped = mysqli_real_escape_string($con, $email);

// IMPORTANT: In a real application, passwords stored in the database should be hashed.
// You would hash the submitted password and compare it with the hashed password from the DB.
// For this example, we are comparing plain text, which is insecure.
$query = "SELECT id, email, password FROM admin_login WHERE email='" . $email_escaped . "'";
$result = mysqli_query($con, $query) or die(mysqli_error($con));
$num = mysqli_num_rows($result);

if ($num == 0) {
    header('location: admin_login.php?error=Admin account not found. Please check your email.');
    exit;
} else {
    $row = mysqli_fetch_array($result);
    // Directly comparing plain text passwords - HIGHLY INSECURE for production
    if ($password === $row['password']) { // Direct comparison
        $_SESSION['admin_email'] = $row['email'];
        $_SESSION['admin_id'] = $row['id'];
        $_SESSION['admin_logged_in'] = true;
        
        // Unset regular user session variables if they exist to avoid conflicts
        unset($_SESSION['email']);
        unset($_SESSION['user_id']);
        unset($_SESSION['is_admin']); // This is now fully deprecated for admin login

        header('location: admin/index.php');
        exit;
    } else {
        header('location: admin_login.php?error=Incorrect password. Please try again.');
        exit;
    }
}
?>
