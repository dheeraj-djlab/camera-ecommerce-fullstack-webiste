<?php
require("common.php");
if (isset($_SESSION['email'])) {
    header('location: products.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup for User</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="jquery.js"></script>
    <script src="bootstrap.min.js"></script>
    <style>
        /* Minimal styles to ensure content is visible and somewhat centered if premium-dark-theme-body isn't enough */
        .form-container-custom {
            padding-top: 50px; /* Adjust as needed */
            padding-bottom: 50px; /* Adjust as needed */
        }
        /* .form-column-custom can be removed if no specific styles are needed beyond what Bootstrap and premium-dark-theme-body provide */
        .form-column-custom h2 {
            color: #ffffff; /* White title */
            font-weight: bold;
        }
        .form-column-custom h2 .fas {
            margin-right: 10px;
            color: #007bff; /* Accent color for icon, if needed directly on h2 */
        }
    </style>
</head>
<body class="premium-dark-theme-body">
    <?php include 'header.php'; ?>

    <div class="container form-container-custom">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6 form-column-custom">
                <h2 class="text-center mb-4"><i class="fas fa-user-plus"></i> Create Account</h2>
                <form action="signup_script.php" method="POST">
                    <div class="form-group mb-3">
                        <label for="name" class="premium-form-label-dark"><i class="fas fa-user"></i> Name</label>
                        <input type="text" class="form-control premium-form-control-dark" id="name" placeholder="Enter your full name" name="name" required pattern="^[A-Za-z\s]{1,}[\.]{0,1}[A-Za-z\s]{0,}$">
                    </div>
                    <div class="form-group mb-3">
                        <label for="email" class="premium-form-label-dark"><i class="fas fa-envelope"></i> Email</label>
                        <input type="email" class="form-control premium-form-control-dark" id="email" placeholder="Enter a valid email" name="e-mail" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,3}$">
                        <?php if(isset($_GET['m1'])) { echo '<small class="form-text text-danger premium-form-error-dark">' . htmlspecialchars($_GET['m1']) . '</small>'; } ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="password" class="premium-form-label-dark"><i class="fas fa-lock"></i> Password</label>
                        <input type="password" class="form-control premium-form-control-dark" id="password" placeholder="Create a strong password" name="password" required pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Password must be at least 8 characters, including 1 uppercase letter, 1 lowercase letter, and 1 numeric digit.">
                    </div>
                    <div class="form-group mb-3">
                        <label for="contact" class="premium-form-label-dark"><i class="fas fa-phone"></i> Contact</label>
                        <input type="text" class="form-control premium-form-control-dark" id="contact" placeholder="e.g., 8444844863" name="contact" required maxlength="10" size="10">
                        <?php if(isset($_GET['m2'])) { echo '<small class="form-text text-danger premium-form-error-dark">' . htmlspecialchars($_GET['m2']) . '</small>'; } ?>
                    </div>
                    <div class="form-group mb-3">
                        <label for="city" class="premium-form-label-dark"><i class="fas fa-city"></i> City</label>
                        <input type="text" class="form-control premium-form-control-dark" id="city" placeholder="Enter your city" name="city" required>
                    </div>
                    <div class="form-group mb-4">
                        <label for="address" class="premium-form-label-dark"><i class="fas fa-map-marker-alt"></i> Address</label>
                        <input type="text" class="form-control premium-form-control-dark" id="address" placeholder="Enter your full address" name="address" required>
                    </div>
                    <button type="submit" name="submit" class="btn btn-primary btn-block premium-btn-primary-dark"><i class="fas fa-user-plus"></i> Sign Up</button>
                </form>
                <p class="text-center mt-3 premium-form-text-dark">Already have an account? <a href="login.php" class="premium-form-link-dark">Login here</a></p>
            </div>
        </div>
    </div>

    <?php include "footer.php"; ?>
</body>
</html>