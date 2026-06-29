<?php
require "common.php";
if (isset($_SESSION['email'])) {
    // If user is already logged in, redirect them away from forgot password page
    header('location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Photo-Lab Store</title>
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
                <h2>Forgot Your Password?</h2>
                <p>Enter your email address below, and we'll send you a link to reset your password.</p>
                <form action="forgot_password_submit.php" method="POST">
                    <?php if (isset($_GET['error'])):
 ?>
                        <div class="alert alert-danger"><?php echo htmlspecialchars($_GET['error']); ?></div>
                    <?php endif; ?>
                    <?php if (isset($_GET['success'])):
 ?>
                        <div class="alert alert-success"><?php echo htmlspecialchars($_GET['success']); ?></div>
                    <?php endif; ?>
                    <div class="form-group">
                        <label for="email">Email address:</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Send Reset Link</button>
                </form>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
