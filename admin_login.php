<?php
require("common.php");
// Redirect to admin dashboard if already logged in as admin
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('location: admin/index.php');
    exit;
}
// Redirect to home if logged in as a regular user to prevent confusion
if (isset($_SESSION['email']) && !(isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) ){
    // header('location: index.php'); // Optional: redirect regular users away
    // For now, allow access but the form won't log them into admin
}
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Admin Login | Photo-Lab Store</title>
        <link href="bootstrap.css" rel="stylesheet">
        <link href="style.css" rel="stylesheet">
        <script src="jquery.js"></script>
        <script src="bootstrap.js"></script>
        <?php /* Inline styles removed, will be added to style.css */ ?>
    </head>
    <body class="premium-dark-theme-body">
        <?php include 'header.php'; ?>
        <div class="container auth-container"> 
            <div class="row">
                <div class="col-xs-12 col-sm-8 col-sm-offset-2 col-md-6 col-md-offset-3 col-lg-4 col-lg-offset-4"> 
                    <div class="premium-auth-card admin-auth-card"> 
                        <div class="premium-card-header"> 
                            <h4>ADMIN LOGIN</h4>
                        </div>
                        <div class="premium-card-body"> 
                            <p class="text-warning text-center"><i>Login to manage the store</i></p>
                            <?php                            
                                if (isset($_GET['error'])) {
                                    echo "<div class='alert alert-danger premium-alert-danger-dark'>" . htmlspecialchars($_GET['error']) . "</div>";
                                }
                                if (isset($_GET['logout_message'])) {
                                    echo "<div class='alert alert-success premium-alert-success-dark'>" . htmlspecialchars($_GET['logout_message']) . "</div>";
                                }
                            ?>                            
                            <form action="admin_login_submit.php" method="POST">
                                <div class="form-group">
                                    <label for="admin-email" class="sr-only">Admin Email</label>
                                    <input type="email" class="form-control premium-form-control-dark" id="admin-email" placeholder="Admin Email" name="email" required="true" autofocus>
                                </div>
                                <div class="form-group">
                                    <label for="admin-password" class="sr-only">Admin Password</label>
                                    <input type="password" class="form-control premium-form-control-dark" id="admin-password" placeholder="Admin Password" name="password" required="true">
                                </div>
                                <button type="submit" name="submit" class="btn btn-primary btn-block premium-btn-primary-dark">Login</button>
                            </form>
                        </div>
                        <div class="premium-card-footer text-center"> 
                            <p>Access restricted to authorized personnel.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include 'footer.php'; ?>
    </body>
</html>
