<?php
require("common.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Featured: DJI Mavic 3 Pro - Camera Lab</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link href="index.css" rel="stylesheet"> <!-- Assuming some styles might be reusable -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .featured-product-page-body {
            background-color: #121212; /* Dark background */
            color: #e0e0e0; /* Light text */
            padding-top: 70px; /* Account for fixed header */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .featured-product-content {
            flex-grow: 1;
            display: flex;
            align-items: center; /* Vertically center content */
            justify-content: center; /* Horizontally center content */
        }
        .featured-product-card {
            background-color: #1e1e1e; /* Slightly lighter card background */
            border: 1px solid #2c2c2c;
            border-radius: 8px;
            padding: 30px;
            max-width: 700px; /* Max width for the card */
            width: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            text-align: center;
        }
        .featured-product-card img {
            max-width: 100%;
            height: auto;
            max-height: 400px; /* Limit image height */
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
            color: #00aaff; /* Accent color for price */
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
            <img src="drone-hovering-up.jpg" alt="DJI MAVIC 3 PRO">
            <h2 class="featured-product-title">DJI Mavic 3 Pro: Triple-Camera Flagship</h2>
            <p class="featured-product-text">
                Unleash cinematic brilliance with the DJI Mavic 3 Pro, a flagship drone engineered for professional aerial photography and videography. Experience the power of its groundbreaking triple-camera system, featuring a legendary Hasselblad main camera for stunning 5.1K video and 20MP photos. Dual telephoto lenses offer incredible zoom capabilities, allowing you to capture distant subjects with breathtaking clarity. 
                <br><br>
                With an extended flight time of up to 43 minutes and advanced omnidirectional obstacle sensing, the Mavic 3 Pro provides a safe, reliable, and immersive flying experience. Perfect for filmmakers, content creators, and serious enthusiasts who demand uncompromising image quality and creative versatility.
            </p>
            <p class="featured-product-price"><strong>FROM 70000</strong></p>
            <a href="index.php" class="btn btn-back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="jquery.js"></script>
    <script src="bootstrap.min.js"></script>
</body>
</html>
