<?php
require("common.php"); // Includes session_start()

// Determine if this is a "forgot password" flow or a regular settings change
$is_forgot_password_flow = isset($_POST['forgot_password_flow']) && $_POST['forgot_password_flow'] == '1';

if ($is_forgot_password_flow) {
    // --- FORGOT PASSWORD FLOW ---
    if (!isset($_POST['email']) || empty(trim($_POST['email']))) {
        header('location: settings.php?error=Email address is required for password reset.');
        exit();
    }
    $email = mysqli_real_escape_string($con, trim($_POST['email']));

    // Check if email exists
    $query_check_email = "SELECT id FROM users WHERE email = ?";
    $stmt_check_email = mysqli_prepare($con, $query_check_email);
    mysqli_stmt_bind_param($stmt_check_email, "s", $email);
    mysqli_stmt_execute($stmt_check_email);
    mysqli_stmt_store_result($stmt_check_email);

    if (mysqli_stmt_num_rows($stmt_check_email) == 0) {
        mysqli_stmt_close($stmt_check_email);
        header('location: settings.php?error=No account found with that email address.');
        exit();
    }
    mysqli_stmt_close($stmt_check_email);

    $new_pass_input = $_POST['password'];
    $new_pass1_input = $_POST['password1'];

    if (empty($new_pass_input) || empty($new_pass1_input)) {
        header('location: settings.php?error=New password fields cannot be empty.');
        exit();
    }
    // Basic password policy (e.g., minimum length)
    if (strlen($new_pass_input) < 6) { 
         header('location: settings.php?error=New password must be at least 6 characters long.');
         exit();
    }
    if ($new_pass_input != $new_pass1_input) {
        header('location: settings.php?error=The two new passwords do not match.');
        exit();
    }

    $hashed_new_pass = MD5(mysqli_real_escape_string($con, $new_pass_input)); // Hash the new password

    // Update password for the given email
    $update_query = "UPDATE users SET password = ? WHERE email = ?";
    $stmt_update = mysqli_prepare($con, $update_query);
    mysqli_stmt_bind_param($stmt_update, "ss", $hashed_new_pass, $email);

    if (mysqli_stmt_execute($stmt_update)) {
        mysqli_stmt_close($stmt_update);
        header('location: login.php?login_success_message=Password reset successfully. Please login with your new password.');
        exit();
    } else {
        mysqli_stmt_close($stmt_update);
        $db_error = mysqli_error($con);
        header('location: settings.php?error=Failed to update password. Please try again. Details: ' . urlencode($db_error));
        exit();
    }

} else {
    // --- LOGGED-IN USER CHANGING PASSWORD (Modified Existing Logic) ---
    if (!isset($_SESSION['email'])) {
        // This should ideally not be reached if settings.php correctly shows the form only to logged-in users
        header('location: index.php?error=You must be logged in to change your password.'); 
        exit();
    }

    $old_pass_input = $_POST['old-password'];
    $new_pass_input = $_POST['password'];
    $new_pass1_input = $_POST['password1'];

    if (empty($old_pass_input) || empty($new_pass_input) || empty($new_pass1_input)) {
        header('location: settings.php?error=All password fields are required.');
        exit();
    }
    
    if (strlen($new_pass_input) < 6) { // Basic password policy
         header('location: settings.php?error=New password must be at least 6 characters long.');
         exit();
    }

    if ($new_pass_input != $new_pass1_input) {
        header('location: settings.php?error=The two new passwords do not match.');
        exit();
    }

    $current_user_email = $_SESSION['email'];

    // Fetch current password from DB
    $query_fetch_pass = "SELECT password FROM users WHERE email = ?";
    $stmt_fetch_pass = mysqli_prepare($con, $query_fetch_pass);
    mysqli_stmt_bind_param($stmt_fetch_pass, "s", $current_user_email);
    mysqli_stmt_execute($stmt_fetch_pass);
    $result_fetch_pass = mysqli_stmt_get_result($stmt_fetch_pass);
    $row_fetch_pass = mysqli_fetch_assoc($result_fetch_pass);
    mysqli_stmt_close($stmt_fetch_pass);

    if (!$row_fetch_pass) {
        header('location: settings.php?error=User not found. Please login again.');
        exit();
    }
    $current_db_password_hashed = $row_fetch_pass['password'];
    $old_pass_input_hashed = MD5(mysqli_real_escape_string($con, $old_pass_input));

    if ($old_pass_input_hashed == $current_db_password_hashed) {
        $new_pass_hashed = MD5(mysqli_real_escape_string($con, $new_pass_input));
        
        $update_query_loggedin = "UPDATE users SET password = ? WHERE email = ?";
        $stmt_update_loggedin = mysqli_prepare($con, $update_query_loggedin);
        mysqli_stmt_bind_param($stmt_update_loggedin, "ss", $new_pass_hashed, $current_user_email);

        if (mysqli_stmt_execute($stmt_update_loggedin)) {
            mysqli_stmt_close($stmt_update_loggedin);
            header('location: settings.php?success=Password updated successfully.');
            exit();
        } else {
            mysqli_stmt_close($stmt_update_loggedin);
            $db_error = mysqli_error($con);
            header('location: settings.php?error=Failed to update password. Please try again. Details: ' . urlencode($db_error));
            exit();
        }
    } else {
        header('location: settings.php?error=Incorrect old password.');
        exit();
    }
}
?>