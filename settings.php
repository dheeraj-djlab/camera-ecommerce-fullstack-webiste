<?php
require_once("common.php");
// User no longer needs to be logged in to access this page for forgot password functionality
// if (!isset($_SESSION['email'])) {
//     header('location: index.php');
// }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Settings | Nikon Premium</title>
        <link href="bootstrap.css" rel="stylesheet">
        <link href="style.css" rel="stylesheet">
        <script src="jquery.js"></script>
        <script src="bootstrap.min.js"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    </head>
    <body class="premium-dark-theme-page settings-page-body">
        <?php include 'header.php'; ?>
        
        <!-- This div will grow to push the footer down and center its content -->
        <div class="settings-content-pusher">
            <div class="container premium-settings-container my-auto">
                <div class="row justify-content-center align-items-center">
                    <div class="col-md-8 col-lg-6">
                        <div class="card premium-settings-card-dark">
                            <div class="card-header">
                                <h4 class="mb-0"><i class="fas fa-cog mr-2"></i>Change Password</h4>
                            </div>
                            <div class="card-body">
                                <?php if (isset($_SESSION['email'])): ?>
                                <form action="settings_script.php" method="POST">
                                    <div class="form-group">
                                        <label for="old-password" class="premium-form-label-dark">Old Password</label>
                                        <input type="password" class="form-control premium-form-control-dark" id="old-password" name="old-password" placeholder="Enter Old Password" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password" class="premium-form-label-dark">New Password</label>
                                        <input type="password" class="form-control premium-form-control-dark" id="password" name="password" placeholder="Enter New Password" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password1" class="premium-form-label-dark">Re-type New Password</label>
                                        <input type="password" class="form-control premium-form-control-dark" id="password1" name="password1"  placeholder="Re-type New Password" required>
                                    </div>
                                    <button type="submit" class="btn btn-premium-action btn-block"><i class="fas fa-save mr-2"></i>Save Changes</button>
                                </form>
                                <?php else: ?>
                                <h5 class="mb-3 text-center premium-form-label-dark">Reset Your Password</h5>
                                <form action="settings_script.php" method="POST">
                                    <input type="hidden" name="forgot_password_flow" value="1">
                                    <div class="form-group">
                                        <label for="email" class="premium-form-label-dark">Email Address</label>
                                        <input type="email" class="form-control premium-form-control-dark" id="email" name="email" placeholder="Enter your Email" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password" class="premium-form-label-dark">New Password</label>
                                        <input type="password" class="form-control premium-form-control-dark" id="password" name="password" placeholder="Enter New Password" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password1" class="premium-form-label-dark">Re-type New Password</label>
                                        <input type="password" class="form-control premium-form-control-dark" id="password1" name="password1"  placeholder="Re-type New Password" required>
                                    </div>
                                    <button type="submit" class="btn btn-premium-action btn-block"><i class="fas fa-key mr-2"></i>Reset Password</button>
                                </form>
                                <?php endif; ?>
                                <?php 
                                // Common error/success display logic
                                if(isset($_GET['error'])) { 
                                    echo '<div class="alert alert-danger mt-3 premium-alert-dark" role="alert">' . htmlspecialchars($_GET['error']) . '</div>'; 
                                } elseif (isset($_GET['success'])) {
                                    echo '<div class="alert alert-success mt-3 premium-alert-dark" role="alert">' . htmlspecialchars($_GET['success']) . '</div>'; 
                                }
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include("footer.php"); ?>
    </body>
</html>