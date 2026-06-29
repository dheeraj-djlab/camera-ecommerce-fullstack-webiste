<?php
require "common.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' &&
    isset($_POST['new_password'], $_POST['confirm_password'], $_POST['token'])) {

    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];
    $token = mysqli_real_escape_string($con, $_POST['token']);

    // Basic validation
    if (empty($new_password) || empty($confirm_password)) {
        header("Location: reset_password.php?token=" . urlencode($token) . "&error_form=Passwords cannot be empty.");
        exit();
    }

    if (strlen($new_password) < 6) {
        header("Location: reset_password.php?token=" . urlencode($token) . "&error_form=Password must be at least 6 characters long.");
        exit();
    }

    if ($new_password !== $confirm_password) {
        header("Location: reset_password.php?token=" . urlencode($token) . "&error_form=Passwords do not match.");
        exit();
    }

    // Verify token and user_id from session (set in reset_password.php)
    if (!isset($_SESSION['reset_user_id']) || !isset($_SESSION['reset_token_value']) || $_SESSION['reset_token_value'] !== $token) {
        // This suggests tampering or session issue. Redirect to start the process over.
        header("Location: forgot_password.php?error=Invalid session or token mismatch. Please try again.");
        exit();
    }

    $user_id = $_SESSION['reset_user_id'];

    // Double check token validity in DB (in case of race conditions or direct access to this script)
    $query_check_token = "SELECT reset_token_expires_at FROM users WHERE id = " . (int)$user_id . " AND reset_token = '$token' LIMIT 1";
    $result_check_token = mysqli_query($con, $query_check_token);

    if (mysqli_num_rows($result_check_token) > 0) {
        $user_data = mysqli_fetch_assoc($result_check_token);
        if (strtotime($user_data['reset_token_expires_at']) < time()) {
            header("Location: forgot_password.php?error=Password reset link has expired. Please request a new one.");
            // Clear session vars
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['reset_token_value']);
            exit();
        }

        // Hash the new password (using MD5 as per existing user passwords in store.sql, though a stronger hash like bcrypt is recommended for new projects)
        $hashed_password = md5($new_password);

        // Update password and clear token fields
        $query_update_password = "UPDATE users SET 
                                    password = '" . mysqli_real_escape_string($con, $hashed_password) . "', 
                                    reset_token = NULL, 
                                    reset_token_expires_at = NULL 
                                  WHERE id = " . (int)$user_id;

        if (mysqli_query($con, $query_update_password)) {
            // Clear session variables
            unset($_SESSION['reset_user_id']);
            unset($_SESSION['reset_token_value']);

            header("Location: login.php?success=Password has been reset successfully. You can now login with your new password.");
            exit();
        } else {
            error_log("MySQL Error (update password): " . mysqli_error($con));
            header("Location: reset_password.php?token=" . urlencode($token) . "&error_form=Could not update password. Please try again later.");
            exit();
        }
    } else {
        // Token not found for user or already cleared - indicates an issue or direct access
        header("Location: forgot_password.php?error=Invalid or expired reset link. Please try the process again.");
        // Clear session vars
        unset($_SESSION['reset_user_id']);
        unset($_SESSION['reset_token_value']);
        exit();
    }

} else {
    // If not a POST request or data is missing, redirect
    header("Location: index.php");
    exit();
}
?>
