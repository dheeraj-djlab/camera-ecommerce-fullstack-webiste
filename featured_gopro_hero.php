<?php
require("common.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Featured: GoPro Hero Series - Camera Lab</title>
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
            <img src="pexels-kenzero14-20175319.jpg" alt="GoPro Hero Series">
            <h2 class="featured-product-title">GoPro Hero Series: Capture Every Adventure</h2>
            <p class="featured-product-text">
                Embrace the thrill of adventure with the legendary GoPro Hero series. Built tough and waterproof, these action cameras are ready for anything you throw at them. Capture stunningly smooth 5.3K video and crisp photos with industry-leading HyperSmooth image stabilization, ensuring your footage is always epic.
                <br><br>
                From mountain peaks to ocean depths, the GoPro Hero is your ultimate companion for documenting life's most exciting moments. Perfect for action sports, travel vlogging, and creating unforgettable memories with unparalleled ease and quality.
            </p>
            <p class="featured-product-price"><strong>FROM 30000</strong></p>
            <a href="index.php" class="btn btn-back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>
        </div>
    </div>

    <?php include 'footer.php'; ?>

    <script src="jquery.js"></script>
    <script src="bootstrap.min.js"></script>
</body>
</html>
