<?php
require("common.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Featured: NIKON Z7 - Camera Lab</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .featured-product-page-body {
            background-color: #121212;
            color: #e0e0e0;
            padding-top: 70px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .featured-product-content {
            flex-grow: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .featured-product-card {
            background-color: #1e1e1e;
            border: 1px solid #2c2c2c;
            border-radius: 8px;
            padding: 30px;
            max-width: 700px;
            width: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            text-align: center;
        }
        .featured-product-card img {
            max-width: 100%;
            height: auto;
            max-height: 400px;
            object-fit: contain;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .featured-product-title {
            font-size: 2.5rem;
            color: #ffffff;
            margin-bottom: 15px;
        }
        .featured-product-text {
            font-size: 1.1rem;
            color: #c0c0c0;
            margin-bottom: 20px;
        }
        .featured-product-price {
            font-size: 1.5rem;
            color: #00aaff;
            font-weight: bold;
            margin-bottom: 25px;
        }
        .btn-back-home {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }
        .btn-back-home:hover {
            background-color: #0056b3;
            color: white;
        }
    </style>
</head>
<body class="featured-product-page-body">
    <?php include 'header.php'; ?>

    <div class="container featured-product-content">
        <div class="featured-product-card">
            <img src="close-up-reporter-preparing-interview.jpg" alt="NIKON Z7">
            <h2 class="featured-product-title">Nikon Z7: Full-Frame Mirrorless Powerhouse</h2>
            <p class="featured-product-text">
                Step into the world of professional mirrorless photography with the Nikon Z7. This powerhouse boasts a high-resolution 45.7MP full-frame sensor, delivering stunning image quality with exceptional detail and dynamic range. Whether you're shooting breathtaking landscapes or intricate portraits, the Z7 excels.
                <br><br>
                Experience its robust build quality, advanced autofocus system for tack-sharp images, and impressive 4K UHD video capabilities. Ideal for professional photographers and serious enthusiasts who demand top-tier performance and versatility in a compact form factor.
            </p>
            <p class="featured-product-price"><strong>FROM 100000</strong></p>
            <a href="index.php" class="btn btn-back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="jquery.js"></script>
    <script src="bootstrap.min.js"></script>
</body>
</html>
