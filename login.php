<?php
require("common.php");
// Redirects the user to products page if logged in.
if (isset($_SESSION['email'])) {
    header('location: products.php');
    exit(); // Good practice to exit after redirect
}
// Redirects admin to admin panel if admin is logged in
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('location: admin/index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login for User</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="jquery.js"></script>
    <script src="bootstrap.min.js"></script>
    <style>
        .form-container-custom {
            padding-top: 50px; 
            padding-bottom: 50px; 
        }
        .form-column-custom h2 {
            color: #ffffff; 
            font-weight: bold;
        }
        .form-column-custom h2 .fas {
            margin-right: 10px;
            color: #007bff; 
        }
    </style>
</head>
<body class="premium-dark-theme-body">
    <?php include 'header.php'; ?>

    <div class="container form-container-custom">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 form-column-custom">
                <h2 class="text-center mb-4"><i class="fas fa-sign-in-alt"></i> User Login</h2>
                <?php 
                if (isset($_GET['error'])) {
                    echo '<div class="alert premium-alert-danger-dark alert-dismissible fade show" role="alert">' . htmlspecialchars($_GET['error']) . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
                }
                if (isset($_GET['login_success_message'])) {
                    echo '<div class="alert premium-alert-success-dark alert-dismissible fade show" role="alert">' . htmlspecialchars($_GET['login_success_message']) . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
                }
                if (isset($_SESSION['success_message'])) {
                    echo '<div class="alert premium-alert-success-dark alert-dismissible fade show" role="alert">' . htmlspecialchars($_SESSION['success_message']) . '<button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button></div>';
                    unset($_SESSION['success_message']); // Clear message after displaying
                }
                ?>
                <form role="form" action="login_submit.php" method="POST">
                    <div class="form-group mb-3">
                        <label for="email" class="premium-form-label-dark"><i class="fas fa-envelope"></i> Email address</label>
                        <input type="email" class="form-control premium-form-control-dark" id="email" placeholder="Enter your email" name="e-mail" required autofocus>
                    </div>
                    <div class="form-group mb-4">
                        <label for="password" class="premium-form-label-dark"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" class="form-control premium-form-control-dark" id="password" placeholder="Enter your password" name="password" required>

<?php 
if (isset($_GET['error']) && $_GET['error'] === 'invalid_password') {
    echo '<small class="form-text text-danger">Invalid password. Please try again.</small>';
}
?>

                    </div>
                    <button type="submit" name="submit" class="btn btn-primary btn-block premium-btn-primary-dark"><i class="fas fa-sign-in-alt"></i> Login</button>
                </form>
                <p class="text-center mt-3 premium-form-text-dark">Don't have an account? <a href="signup.php" class="premium-form-link-dark">Register here</a></p>
                <p class="text-center mt-2 premium-form-text-dark"><a href="settings.php" class="premium-form-link-dark">Forgot Password?</a></p>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>