<?php
require "common.php";
// Redirect if user is not logged in - tracking might be public or require login,
// For now, let's assume it's public. If login is required, we'd check $_SESSION['email']
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Your Order - Photo-Lab Store</title>
    <!-- Bootstrap Core CSS -->
    <link href="bootstrap.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="bootstrap.js"></script>
    <style>
        body {
            background: linear-gradient(to right,rgb(0, 0, 0) 0%,rgb(3, 3, 3) 100%);
            color: #333; /* Default text color for better readability on light cards */
        }
        .tracking-card {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-top: 50px;
        }
        .tracking-card h2 {
            color: #333;
            text-align: center;
            margin-bottom: 10px;
        }
        .tracking-card h2 .glyphicon {
            margin-right: 10px;
            color: #007bff;
        }
        .tracking-card p.lead {
            text-align: center;
            color: #555;
            margin-bottom: 30px;
        }
        .form-control#tracking_no {
            height: 50px;
            border-radius: 5px;
            box-shadow: none;
            border: 1px solid #ced4da;
        }
        .form-control#tracking_no:focus {
            border-color: #007bff;
            box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
        }
        .btn-track-order {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            width: 100%;
            transition: background-color 0.3s ease;
        }
        .btn-track-order:hover {
            background-color: #0056b3;
            border-color: #0056b3;
            color: white;
        }
        .btn-track-order .glyphicon {
            margin-right: 8px;
        }
        .alert {
            margin-top: 20px;
            border-radius: 5px;
        }
        /* Override dark theme for this page if header/footer are dark */
        body.dark-theme .tracking-card {
            background-color: #f8f9fa; /* Light card on dark theme */
            color: #212529;
        }
        body.dark-theme .tracking-card h2,
        body.dark-theme .tracking-card p.lead {
            color: #212529;
        }
        body.dark-theme .form-control#tracking_no {
            background-color: #fff;
            color: #495057;
            border: 1px solid #ced4da;
        }
    </style>
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="tracking-card">
                    <h2><span class="glyphicon glyphicon-search"></span>Track Your Order</h2>
                    <p class="lead">Enter your tracking number below to see the status of your order.</p>
                    <form action="track_order_submit.php" method="POST">
                        <div class="form-group">
                            <label for="tracking_no" class="sr-only">Tracking Number:</label>
                            <input type="text" class="form-control" id="tracking_no" name="tracking_no" placeholder="Enter your tracking number (e.g., TN123456789)" required>
                        </div>
                        <button type="submit" class="btn btn-track-order"><span class="glyphicon glyphicon-send"></span>Track Order</button>
                    </form>
                    <?php
                    if (isset($_GET['error'])) {
                        echo '<div class="alert alert-danger">' . htmlspecialchars($_GET['error']) . '</div>';
                    }
                    if (isset($_GET['message'])) {
                        echo '<div class="alert alert-info">' . htmlspecialchars($_GET['message']) . '</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
