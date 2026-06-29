<?php
require "common.php";

$token_valid = false;
$error_message = "";
$token = ""; // Initialize token variable

if (isset($_GET['token'])) {
    $token = mysqli_real_escape_string($con, $_GET['token']);

    if (empty($token)) {
        $error_message = "No reset token provided.";
    } else {
        // Check token validity
        $query_token = "SELECT id, email, reset_token_expires_at FROM users WHERE reset_token = '$token' LIMIT 1";
        $result_token = mysqli_query($con, $query_token);

        if (mysqli_num_rows($result_token) > 0) {
            $user_data = mysqli_fetch_assoc($result_token);
            $expiry_time = strtotime($user_data['reset_token_expires_at']);
            $current_time = time();

            if ($current_time > $expiry_time) {
                $error_message = "This password reset link has expired. Please request a new one.";
            } else {
                // Token is valid and not expired
                $token_valid = true;
                $_SESSION['reset_user_id'] = $user_data['id']; // Store user_id in session for the submit script
                $_SESSION['reset_token_value'] = $token; // Store token to verify on submit
            }
        } else {
            $error_message = "Invalid password reset link. It may have already been used or is incorrect.";
        }
    }
} else {
    $error_message = "No reset token provided. Please use the link sent to your email.";
}

// If a user is already logged in, they shouldn't be resetting passwords this way.
if (isset($_SESSION['email'])) {
    // Check if it's the same user trying to reset their own password while logged in - less likely scenario for forgot password
    // For simplicity, just redirect if any user is logged in.
    header('location: index.php');
    exit();
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Your Password - Photo-Lab Store</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="jquery.js"></script>
    <script src="bootstrap.js"></script>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container" style="margin-top: 80px; margin-bottom: 50px;">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <h2>Reset Your Password</h2>

                <?php if ($token_valid):
 ?>
                    <p>Please enter your new password below.</p>
                    <form action="reset_password_submit.php" method="POST">
                        <?php if (isset($_GET['error_form'])):
 ?>
                            <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error_form']); ?></div>
                        <?php endif; ?>
                        <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
                        <div class="form-group">
                            <label for="new_password">New Password:</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password:</label>
                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>
                        <button type="submit" class="btn btn-primary">Reset Password</button>
                    </form>
                <?php else:
 ?>
                    <div class="alert alert-danger">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                    <p><a href="forgot_password.php">Request a new password reset link.</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
