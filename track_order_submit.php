<?php
require "common.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['tracking_no'])) {
    $tracking_no = mysqli_real_escape_string($con, $_POST['tracking_no']);

    if (empty($tracking_no)) {
        header("Location: track_order.php?error=Tracking number cannot be empty.");
        exit();
    }

    // Query to get order details along with item name and delivery information
    // We join user_item with items table to get the item name
    $query = "SELECT ui.id AS order_id, ui.user_id, ui.item_id, ui.status AS order_status, ui.order_date AS order_date,
                     ui.tracking_number, ui.estimated_delivery_date, i.name AS item_name, 
                     ui.price_at_purchase, ui.quantity_ordered, 
                     ui.delivery_name, ui.delivery_address_line1, ui.delivery_address_line2, 
                     ui.delivery_city, ui.delivery_state, ui.delivery_zip_code, ui.delivery_country
              FROM user_item ui
              JOIN items i ON ui.item_id = i.id
              WHERE ui.tracking_number = '$tracking_no'";

    $result = mysqli_query($con, $query);

    if (!$result) {
        // Query failed
        error_log("MySQL Error: " . mysqli_error($con));
        header("Location: track_order.php?error=An unexpected error occurred. Please try again later.");
        exit();
    }

    $order_details = [];
    if (mysqli_num_rows($result) > 0) {
        // Fetch all items associated with this tracking number (if a tracking number can be linked to multiple items in an order)
        // For simplicity, we're assuming one tracking number per item in user_item.
        // If one tracking number covers a whole order (multiple items), the schema/logic might need adjustment.
        // Based on current schema, user_item links one user to one item.
        $order_details = mysqli_fetch_assoc($result);
    }

} else {
    // If not a POST request or tracking_no is not set, redirect back
    header("Location: track_order.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Status - Photo-Lab Store</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script src="jquery.js"></script>
    <script src="bootstrap.js"></script>
</head>
<body class="track-order-page-body">
    <?php include 'header.php'; ?>
    <div class="container premium-track-order-container" style="margin-top: 80px; margin-bottom: 50px;">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <h2 class="page-title">Order Tracking Details</h2>
                <?php if (!empty($order_details)):
 ?>
                    <div class="premium-order-details-card">
                        <div class="premium-order-details-header">
                            Order #<?php echo htmlspecialchars($order_details['order_id']); ?>
                        </div>
                        <div class="premium-order-details-body">
                            <p><strong>Tracking Number:</strong> <?php echo htmlspecialchars($order_details['tracking_number']); ?></p>
                            <p><strong>Item:</strong> <?php echo htmlspecialchars($order_details['item_name']); ?></p>
                            <p><strong>Product Amount:</strong> ₹ <?php echo number_format($order_details['price_at_purchase'] * $order_details['quantity_ordered'], 2); ?></p>
                            <p><strong>Order Date:</strong> <?php echo date("F j, Y, g:i a", strtotime($order_details['order_date'])); ?></p>
                            <p><strong>Current Status:</strong> <span class="premium-status-label-dark"><?php echo htmlspecialchars(ucfirst($order_details['order_status'])); ?></span></p>
                            <?php if (!empty($order_details['estimated_delivery_date'])):
 ?>
                                <p><strong>Estimated Delivery Date:</strong> <?php echo date("F j, Y", strtotime($order_details['estimated_delivery_date'])); ?></p>
                            <?php else:
 ?>
                                <p><strong>Estimated Delivery Date:</strong> Not yet available.</p>
                            <?php endif; ?>

                            <hr>
                            <h4>Delivery Information</h4>
                            <p><strong>Deliver to:</strong> <?php echo htmlspecialchars($order_details['delivery_name']); ?></p>
                            <p><strong>Address:</strong><br>
                                <?php echo htmlspecialchars($order_details['delivery_address_line1']); ?><br>
                                <?php if (!empty($order_details['delivery_address_line2'])) { echo htmlspecialchars($order_details['delivery_address_line2']) . "<br>"; } ?>
                                <?php echo htmlspecialchars($order_details['delivery_city']); ?>, <?php echo htmlspecialchars($order_details['delivery_state']); ?> - <?php echo htmlspecialchars($order_details['delivery_zip_code']); ?><br>
                                <?php echo htmlspecialchars($order_details['delivery_country']); ?>
                            </p>
                        </div>
                    </div>
                    <p style="text-align: center;"><a href="track_order.php" class="btn btn-default">&laquo; Track Another Order</a></p>
                <?php elseif ($_SERVER['REQUEST_METHOD'] == 'POST'):
 ?>
                    <div class="alert premium-alert-warning-dark">
                        No order found with tracking number "<strong><?php echo htmlspecialchars($tracking_no); ?></strong>".
                        Please check the number and try again.
                    </div>
                    <p style="text-align: center;"><a href="track_order.php" class="btn btn-default">&laquo; Track Another Order</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
