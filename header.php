<?php
// Ensure session is started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include common.php to ensure $con is available for database queries
// and to ensure session is consistently managed.
// Check if common.php has already been included to avoid re-declaration issues.
if (!function_exists('check_if_added_to_cart')) { // A function from common.php or related include
    // Attempt to include common.php if it's not already causing issues.
    // This path might need adjustment based on your file structure if header.php is in a subdirectory.
    if (file_exists('common.php')) {
        require_once('common.php');
    } elseif (file_exists('../common.php')) { // If header.php is one level down (e.g., in 'includes' folder)
        require_once('../common.php');
    }
}

$cart_item_count = 0;
if (isset($_SESSION['user_id']) && isset($con)) { // Check if $con is set
    $user_id_header = $_SESSION['user_id'];

    // Query for cart item count
    // Ensure $con is valid before preparing statement
    if ($con) {
        $query_cart_count = "SELECT COUNT(*) as count FROM user_item WHERE user_id = ? AND status = 'In Cart'";
        $stmt_cart_count = mysqli_prepare($con, $query_cart_count);
        if ($stmt_cart_count) {
            mysqli_stmt_bind_param($stmt_cart_count, "i", $user_id_header);
            mysqli_stmt_execute($stmt_cart_count);
            $result_cart_count = mysqli_stmt_get_result($stmt_cart_count);
            $row_cart_count = mysqli_fetch_assoc($result_cart_count);
            $cart_item_count = $row_cart_count['count'] ?? 0;
            mysqli_stmt_close($stmt_cart_count);
        }
    }
}

?>
<!-- Font Awesome CDN Link -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />

<!-- this code is header navigation bar in website -->
<div class="navbar navbar-inverse navbar-fixed-top premium-dark-header">
    <div class="container">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#myNavbar">
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>
                <span class="icon-bar"></span>                        
            </button>
            <a class="navbar-brand" href="index.php" title="Home"><i class="fas fa-camera-retro"></i> <span class="nav-text">Photo-Lab Store</span></a>
        </div>
        
        <div class="collapse navbar-collapse" id="myNavbar">
            <ul class="nav navbar-nav"> <!-- Main navigation items on the left -->
                <li><a href="products.php" title="View Products"><i class="fas fa-th-large"></i> <span class="nav-text">Products</span></a></li>
                <!-- Search Form - Moved here for better flow -->
                <li class="navbar-form-container">
                    <form class="navbar-form" role="search" method="GET" action="search_results.php">
                        <div class="form-group">
                            <input type="text" class="form-control" name="query" placeholder="Search products...">
                        </div>
                        <button type="submit" class="btn btn-default" title="Search"><i class="fas fa-search"></i></button>
                    </form>
                </li>
            </ul>

            <ul class="nav navbar-nav navbar-right">
                <?php
                if (isset($_SESSION['email'])) { // Regular user logged in
                    ?>
                    <li><a href="cart.php" title="View Cart"><i class="fas fa-shopping-cart"></i> <span class="nav-text">Cart</span> <?php if ($cart_item_count > 0): ?><span class="badge cart-item-count-badge"><?php echo $cart_item_count; ?></span><?php endif; ?></a></li>
                    <li><a href="orderhistory.php" title="Order History"><i class="fas fa-history"></i> <span class="nav-text">Order History</span></a></li>
                    <li><a href="track_order.php" title="Track Your Order"><i class="fas fa-truck-loading"></i> <span class="nav-text">Track Order</span></a></li>
                    
                    <li><a href="logout_script.php" title="Logout"><i class="fas fa-sign-out-alt"></i> <span class="nav-text">Logout</span></a></li>
                    <?php
                } else if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) { // Admin user logged in
                    ?>
                    <li><a href="admin/index.php" title="Admin Dashboard"><i class="fas fa-user-shield"></i> <span class="nav-text">Admin Panel</span></a></li>
                    <li><a href="logout_script.php" title="Logout"><i class="fas fa-sign-out-alt"></i> <span class="nav-text">Logout</span></a></li>
                    <?php
                } else { // No one logged in
                    ?>
                    <li><a href="signup.php" title="Create an Account"><i class="fas fa-user-plus"></i> <span class="nav-text">Sign Up</span></a></li>
                    <li><a href="login.php" title="Login to Your Account"><i class="fas fa-sign-in-alt"></i> <span class="nav-text">Login</span></a></li>
                    <li><a href="admin_login.php" title="Admin Login"><i class="fas fa-users-cog"></i> <span class="nav-text">Admin Login</span></a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true" aria-expanded="false" title="More Options">
                            <i class="fas fa-ellipsis-h"></i> <span class="nav-text">More</span> <span class="caret"></span>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="aboutus.php" title="About Us"><i class="fas fa-info-circle"></i> <span class="nav-text">About Us</span></a></li>
                            <li><a href="contact.php" title="Contact Us"><i class="fas fa-envelope"></i> <span class="nav-text">Contact</span></a></li>
                            <li><a href="forgot_password.php" title="Forgot Password?"><i class="fas fa-key"></i> <span class="nav-text">Forgot Password?</span></a></li>
                        </ul>
                    </li>
                    <?php
                }
                ?>
            </ul>
        </div><!-- /.navbar-collapse -->
    </div><!-- /.container -->
</div><!-- /.navbar -->