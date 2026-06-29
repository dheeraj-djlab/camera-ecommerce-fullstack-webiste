<?php
require "common.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['email'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: forgot_password.php?error=Invalid email format.");
        exit();
    }

    // Check if email exists
    $query_user = "SELECT id, email FROM users WHERE email = '$email' LIMIT 1";
    $result_user = mysqli_query($con, $query_user);

    if (mysqli_num_rows($result_user) > 0) {
        $user = mysqli_fetch_assoc($result_user);
        $user_id = $user['id'];

        // Generate a unique token
        $token = bin2hex(random_bytes(32)); // Generates a 64-character hex token
        $expires_at = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token expires in 1 hour

        // Store token and expiry in the database
        $query_update_token = "UPDATE users SET reset_token = '$token', reset_token_expires_at = '$expires_at' WHERE id = $user_id";
        
        if (mysqli_query($con, $query_update_token)) {
            // Construct reset link
            // IMPORTANT: Replace 'http://localhost/path/to/your/site/' with your actual site URL
            // For WAMP, it might be something like http://localhost/may24/camera%20site/
            // Best to make this configurable
            $reset_link_base = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']);
            if (substr($reset_link_base, -1) !== '/') {
                $reset_link_base .= '/';
            }
            $reset_link = $reset_link_base . "reset_password.php?token=" . $token;

            // Simulate email sending by displaying a message with the link (for development)
            // In production, you would use an email library (e.g., PHPMailer)
            // $email_body = "Please click on the following link to reset your password: $reset_link";
            // mail($email, "Password Reset Request - Photo-Lab Store", $email_body);
            // For now, we redirect and show the link in the success message for easy testing.
            
            $success_param = "If an account with that email address exists, a password reset link has been sent (or will be displayed for development purposes). Check your inbox or the message on the previous page. DEV_LINK: " . $reset_link;
            header("Location: forgot_password.php?success=" . urlencode($success_param));
            exit();

        } else {
            error_log("MySQL Error (update token): " . mysqli_error($con));
            header("Location: forgot_password.php?error=Could not process your request. Please try again later.");
            exit();
        }
    } else {
        // Email not found, but show a generic message to prevent email enumeration
        header("Location: forgot_password.php?success=" . urlencode("If an account with that email address exists, a password reset link has been sent."));
        exit();
    }

} else {
    header("Location: forgot_password.php");
    exit();
}
?>
