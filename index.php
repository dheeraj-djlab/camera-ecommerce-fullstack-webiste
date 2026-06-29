<?php

//establish the connection to database, and start the session
require("common.php");

// Redirects the user to products page if he/she is logged in.
if (isset($_SESSION['email'])) {
  header('location: products.php');
  exit; // Good practice to exit after header redirect
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Camera Lab - Your Vision, Our Gear</title> 
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="jquery.js"></script>
    <script src="bootstrap.min.js"></script>
</head>
<body class="dark-theme" style="padding-top: 50px;">
    <?php include 'header.php'; ?>

    <!-- Hero Section -->
    <header id="banner_image"> 
        <video autoplay loop muted playsinline class="banner-video">
            <source src="1996374-hd_1920_1080_24fps.mp4" type="video/mp4"> 
            Your browser does not support the video tag.
        </video>
        <div class="container">
            <div id="banner_content" class="text-center"> 
                <h1>CAPTURE YOUR WORLD</h1>
                <p class="lead">HIGH-QUALITY CAMERAS AND ACCESSORIES AT UNBEATABLE PRICES. FLAT 40% OFF ON PREMIUM BRANDS!</p>
                <hr class="my-4"> 
                <a href="products.php" class="btn btn-primary btn-lg">
                    <i class="fas fa-shopping-cart"></i> Shop Now
                </a>
            </div>
        </div>
    </header>
    <!-- Hero Section End -->

    <div id="content" style="background-color: #333333;">
        <!-- Featured Products Section -->
        <div class="container marketing-section"> 
            <h2 class="text-center section-title">FEATURED PRODUCTS</h2>
            <p class="text-center section-subtitle">HAND PICKED FOR THE BEST VALUE AND MONEY.</p>
            <div class="row text-center">
                <div class="col-lg-4 col-md-6 mb-4"> 
                    <div class="card h-100 premium-product-card-dark"> 
                        <a href="featured_dji_mavic.php">
                            <img src="drone-hovering-up.jpg" class="card-img-top premium-product-image" alt="DJI MAVIC 3 PRO">
                        </a>
                        <div class="card-body">
                            <a href="featured_dji_mavic.php" style="text-decoration: none; color: inherit;">
                                <h4 class="premium-product-title">DJI MAVIC 3 PRO</h4>
                            </a>
                            <p class="card-text">EXPERIENCE THE PINNACLE OF the DJI MAVIC 3 PRO 4K/120FPS A FLAGSHIP DRONE ENGINEERED FOR PROFESSIONALS</p>
                            <p class="premium-product-price"><strong>FROM 70000</strong></p>
                        </div>
                        <div class="card-footer">
                            <a href="featured_dji_mavic.php" class="btn btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 premium-product-card-dark">
                        <a href="featured_nikon_z7.php">
                            <img src="close-up-reporter-preparing-interview.jpg" class="card-img-top premium-product-image" alt="NIKON Z7">
                        </a>
                        <div class="card-body">
                            <a href="featured_nikon_z7.php" style="text-decoration: none; color: inherit;">
                                <h4 class="premium-product-title">NIKON Z7</h4>
                            </a>
                            <p class="card-text">EXPERIENCE THE PINNACLE OF THE NIKON Z7 WITH THE LATEST TECHNOLOGY </p>
                             <p class="premium-product-price"><strong>FROM 100000</strong></p>
                        </div>
                        <div class="card-footer">
                            <a href="featured_nikon_z7.php" class="btn btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 premium-product-card-dark">
                        <a href="featured_gopro_hero.php">
                            <img src="pexels-kenzero14-20175319.jpg" class="card-img-top premium-product-image" alt="GoPro Hero">
                        </a>
                        <div class="card-body">
                            <a href="featured_gopro_hero.php" style="text-decoration: none; color: inherit;">
                                <h4 class="premium-product-title">GoPro Hero Series</h4>
                            </a>
                            <p class="card-text">CAPTURE YOUR ADVENTURES WITH THE LATEST GOPRO HERO. RUGGED AND POWERFUL.</p>
                            <p class="premium-product-price"><strong>FROM 30000</strong></p>
                        </div>
                        <div class="card-footer">
                            <a href="featured_gopro_hero.php" class="btn btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Featured Products Section End -->

        <!-- Item Categories Listing -->
        <div class="container marketing-section">
             <h2 class="text-center section-title">BROWSE BY CATEGORY</h2>
             <p class="text-center section-subtitle">FIND EXACTLY WHAT ARE YOU LOOKING FOR</p>
            <div class="row text-center" id="item_list">
                <div class="col-md-4 mb-4"> 
                    <a href="products.php#cameras">
                        <div class="thumbnail category-card"> 
                            <img src="new.jpg" alt="Cameras" class="category-image">
                            <div class="caption">
                                <h3>CAMERAS</h3>
                                <p>CHOOSE THE BEST AMONG THE WORLD.TO START YOUR JOURNEY</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="products.php#drones"> 
                        <div class="thumbnail category-card">
                            <img src="drone2.jpg" alt="Drones" class="category-image">
                            <div class="caption">
                                <h3>DRONES</h3>
                                <p>DICOVER THE BEST DROWN TO UNLEASH YOUR PERFORMANCE</p>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-md-4 mb-4">
                    <a href="products.php#gopro"> 
                        <div class="thumbnail category-card">
                            <img src="gopro3.jpg" alt="GoPro" class="category-image"> 
                            <div class="caption">
                                <h3>GO PRO</h3>
                                <p>OUR EXQUISITE COLLECTION OF GOPRO ACTION CAMERAS</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        <!-- Item Categories Listing End -->

    </div>

    <!-- Why Choose Us, Testimonials, Brands Section -->
    <div class="container more-info-section">
        <!-- Why Photo-Lab Store? -->
        <div class="row text-center why-choose-us">
            <div class="col-12">
                <h2 class="section-title">WHY PHOTO LAB STORE?</h2>
                <p class="section-subtitle">EXPERIENCE THE DIFFERENCE WITH OUR COMMITMENT TO QUALITY AND SERVIC.</p>
            </div>
            <div class="col-md-4 feature-item">
                <i class="fas fa-lightbulb fa-3x mb-3"></i>
                <h4>Smart Ideas</h4>
                <p>Innovative solutions and the latest tech for your photographic needs.</p>
            </div>
            <div class="col-md-4 feature-item">
                <i class="fas fa-headset fa-3x mb-3"></i>
                <h4>Outstanding Support</h4>
                <p>Our expert team is here to help you every step of the way.</p>
            </div>
            <div class="col-md-4 feature-item">
                <i class="fas fa-shield-alt fa-3x mb-3"></i>
                <h4>Secure Checkout</h4>
                <p>Shop with confidence with our safe and encrypted payment gateway.</p>
            </div>
        </div>

        <hr class="section-divider">

        <!-- Customer Experiences -->
        <div class="row customer-experiences">
            <div class="col-12 text-center">
                <h2 class="section-title">WHAT OUR CUSTOMER SAYS</h2>
            </div>
            <div class="col-md-6 testimonial-card">
                <p class="testimonial-text">"Amazing selection and fast shipping! Found exactly what I needed for my new camera. Highly recommend Photo-Lab Store!"</p>
                <p class="testimonial-author">- Priya S., Mumbai</p>
            </div>
            <div class="col-md-6 testimonial-card">
                <p class="testimonial-text">"The customer support was fantastic. They helped me choose the perfect lens. Will definitely shop here again."</p>
                <p class="testimonial-author">- Rohan K., Bangalore</p>
            </div>
            <div class="col-12 text-center mt-4">
                <a href="reviews.php" class="btn btn-outline-light btn-lg">Write a Review</a> <!-- Placeholder link -->
            </div>
        </div>

        <hr class="section-divider">

        <!-- Trusted Brands -->
        <div class="row trusted-brands">
            <div class="col-12 text-center">
                <h2 class="section-title">WE FEATURE TOP BRANDS</h2>
            </div>
            <div class="col-md-3 col-6 brand-logo">
                <img src="images/brands/images.png" alt="Canon Logo" class="img-fluid"> <!-- Placeholder -->
            </div>
            <div class="col-md-3 col-6 brand-logo">
                <img src="images/brands/images (2).png" alt="Nikon Logo" class="img-fluid"> <!-- Placeholder -->
            </div>
            <div class="col-md-3 col-6 brand-logo">
                <img src="images/brands/SONY LOGO.png" alt="Sony Logo" class="img-fluid"> <!-- Placeholder -->
            </div>
            <div class="col-md-3 col-6 brand-logo">
                <img src="images/brands/images (1).png" alt="GoPro Logo" class="img-fluid"> <!-- Placeholder -->
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
</body>
</html>