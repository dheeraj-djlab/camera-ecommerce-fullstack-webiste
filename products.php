<?php
//establish the connection to database, and start the session
require("common.php");
?>

<!--Specifies document type is html-->
<!DOCTYPE html>
<!--Specifies the language as English-->
<html lang="en">
    <head>
        <!--instructs browser on how to control the page's dimensions and scaling-->
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <!--Title of products page-->
        <title>Products | camera store</title>
        <!-- Bootstrap Core CSS -->
        <link href="bootstrap.css" rel="stylesheet">
        <!-- Custom CSS -->
        <link href="style.css" rel="stylesheet">
        <!-- jQuery -->
        <script src="jquery.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="bootstrap.min.js"></script>
    </head>

    <body class="dark-theme">
        <?php
        include 'header.php';
        include 'check-if-added.php';
        ?>
        <div class="container" id="content">
            <!-- Video Hero Banner for Products Page -->
            <header id="products-hero-banner" class="home-spacer">
                <video autoplay loop muted playsinline class="banner-video">
                    <source src="6571651-hd_1920_1080_30fps.mp4" type="video/mp4"> <!-- USER: Replace with your video file/URL -->
                    Your browser does not support the video tag.
                </video>
                <div id="products-hero-content" class="text-center">
                    <h1>Explore Our Premium Collection</h1>
                    <p>Discover cutting-edge cameras, action gear, and drones from leading brands.</p>
                </div>
            </header>
            <hr>

            <div class="text-center">
                <h2 class="section-title-products">Cameras</h2> 
            </div>
            <div class="row text-center" id="cameras">
                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="5.jpg" alt="Cannon EOS" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">Cannon EOS </h3>
                            <p class="premium-product-price">Price: Rs. 36000.00 </p>
                            <a href="product_detail.php?id=1" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="2.jpg" alt="Nikon DSLR" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">Nikon DSLR </h3>
                            <p class="premium-product-price">Price: Rs. 40,000.00 </p>
                            <a href="product_detail.php?id=2" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="3.jpg" alt="Sony DSLR" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">Sony DSLR</h3>
                            <p class="premium-product-price">Price: Rs. 45000.00</p>
                            <a href="product_detail.php?id=3" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="4.jpg" alt="Olympus DSLR" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">Olympus DSLR</h3>
                            <p class="premium-product-price">Price: Rs. 50000.00</p>
                            <a href="product_detail.php?id=4" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <h2 class="section-title-products">GoPro</h2>
            </div>
            <div class="row text-center" id="gopro">
                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="gopro1.jpg" alt="GoPro MAX" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title"> GoPro MAX </h3>
                            <p class="premium-product-price">Price: Rs. 13000.00 </p>
                            <a href="product_detail.php?id=5" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="gopro2.jpg" alt="GO pro Hero" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">GO pro Hero</h3>
                            <p class="premium-product-price">Price: Rs. 30000.00 </p>
                            <a href="product_detail.php?id=6" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="gopro3.jpg" alt="Go pro action" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">Go pro action</h3>
                            <p class="premium-product-price">Price: Rs. 8000.00 </p>
                            <a href="product_detail.php?id=7" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="gopro44.jpg" alt="go pro Eos mark" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title"> go pro Eos mark </h3>
                            <p class="premium-product-price">Price: Rs. 18000.00 </p>
                            <a href="product_detail.php?id=8" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <h2 class="section-title-products">Drones</h2>
            </div>
            <div class="row text-center" id="drones">
                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="drone1.jpg" alt="DJI Mini 4 Pro" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">DJI Mini 4 Pro</h3>
                            <p class="premium-product-price">Price: Rs. 80000.00 </p>
                            <a href="product_detail.php?id=9" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="drone2.jpg" alt="DJI Air 3" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">DJI Air 3</h3>
                            <p class="premium-product-price">Price Rs. 100000.00</p>
                            <a href="product_detail.php?id=10" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="drone33.jpg" alt="DJI phantom 4 PRO" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">DJI phantom 4 PRO</h3>
                            <p class="premium-product-price">Price: Rs. 150000.00</p>
                            <a href="product_detail.php?id=11" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3 col-sm-6 home-feature">
                    <div class="thumbnail premium-product-card-dark">
                        <img src="drone44.jpg" alt="Holy Stone HS720E" class="premium-product-image">
                        <div class="caption">
                            <h3 class="premium-product-title">Holy Stone HS720E</h3>
                            <p class="premium-product-price">Price Rs. 130000.00</p>
                            <a href="product_detail.php?id=12" class="btn btn-block btn-premium-action">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            <hr>
        </div>

        <?php include("footer.php"); ?>
    </body>

</html>