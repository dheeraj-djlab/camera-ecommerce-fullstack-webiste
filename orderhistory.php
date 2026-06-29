<?php
require("common.php");
// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit(); // Stop script execution after redirect
}
$user_id = (int)$_SESSION['user_id']; // Cast user_id to integer for security
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Order History | Camera Store</title> <!-- Updated title -->
        <link href="bootstrap.css" rel="stylesheet">
        <link href="style.css" rel="stylesheet">
        <!-- jQuery -->
        <script src="jquery.js"></script>
        <!-- Bootstrap Core JavaScript -->
        <script src="bootstrap.min.js"></script>
        <style>
            .order-history-container { 
                margin-top: 70px; /* Adjusted for header */
                margin-bottom: 50px; 
            }
            .table th, .table td {
                vertical-align: middle;
            }
            .table thead th {
                background-color: #f8f9fa; /* Light grey background for table headers */
            }
            .no-orders-message {
                margin-top: 30px;
            }
        </style>
    </head>
    <body>
        <?php include 'header.php'; ?>

        <div class="container order-history-container" id="content">
            <div class="row">
                <div class="col-md-12"> <!-- Use full width for the table -->
                    <h2 class="text-center" style="margin-bottom: 30px;">Your Order History</h2>
                    <?php
                    // Query to fetch order history including new fields
                    // Fetches items that are 'Confirmed' or in any post-confirmation state
                    $query = "SELECT 
                                items.price AS Price, 
                                items.id AS ItemId,    -- Alias item.id to avoid conflict if displaying user_item.id
                                items.name AS Name, 
                                user_item.id AS OrderId, 
                                user_item.status AS OrderStatus, 
                                user_item.order_date AS OrderDate, 
                                user_item.tracking_number AS TrackingNumber, 
                                user_item.estimated_delivery_date AS EstimatedDeliveryDate
                              FROM user_item 
                              JOIN items ON user_item.item_id = items.id 
                              WHERE user_item.user_id = $user_id  -- Use integer user_id directly
                              AND user_item.status IN ('Pending', 'Processing', 'Shipped', 'Out for Delivery', 'Delivered', 'Confirmed', 'Cancelled') 
                              ORDER BY user_item.order_date DESC"; // Show most recent orders first
                    
                    $result = mysqli_query($con, $query);

                    if (!$result) {
                        // Query failed - display an error message
                        echo "<div class='alert alert-danger text-center'>Error fetching order history: " . htmlspecialchars(mysqli_error($con)) . "</div>";
                    } elseif (mysqli_num_rows($result) > 0) {
                    ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th>Item Name</th>
                                        <th>Price</th>
                                        <th>Order Date & Time</th>
                                        <th>Status</th>
                                        <th>Tracking #</th>
                                        <th>Est. Delivery</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($result)) { // Use mysqli_fetch_assoc for named array keys
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row['Name']) . "</td>";
                                        echo "<td>Rs. " . htmlspecialchars(number_format($row['Price'], 2)) . "</td>"; // Format price
                                        // Format date and time
                                        $order_date_obj = new DateTime($row['OrderDate']);
                                        echo "<td>" . htmlspecialchars($order_date_obj->format('M j, Y, g:i a')) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['OrderStatus']) . "</td>";
                                        echo "<td>" . ($row['TrackingNumber'] ? htmlspecialchars($row['TrackingNumber']) : 'N/A') . "</td>";
                                        // Format estimated delivery date if available
                                        $est_delivery_date_formatted = 'N/A';
                                        if ($row['EstimatedDeliveryDate']) {
                                            $est_delivery_date = new DateTime($row['EstimatedDeliveryDate']);
                                            $est_delivery_date_formatted = $est_delivery_date->format('M j, Y');
                                        }
                                        echo "<td>" . htmlspecialchars($est_delivery_date_formatted) . "</td>";
                                        // Add Cancel Button based on status
                                        echo "<td>";
                                        if (in_array($row['OrderStatus'], ['Processing', 'Confirmed', 'Pending'])) {
                                            echo '<a href="cancel_order.php?order_id=' . $row['OrderId'] . '" class="btn btn-danger btn-xs" onclick="return confirm(\'Are you sure you want to cancel this order?\');">Cancel</a>';
                                        } else {
                                            echo '<span class="text-muted">N/A</span>'; // Or '-' or empty
                                        }
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    <?php
                    } else {
                        // No orders found
                        echo "<div class='alert alert-info text-center no-orders-message'>You have no past orders. <a href='products.php' class='alert-link'>Start shopping now!</a></div>";
                    }
                    ?>
                </div>
            </div>
        </div>

        <?php include("footer.php"); ?>
    </body>
</html>