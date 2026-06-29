<?php

require("common.php");
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit(); 
}
$user_id = $_SESSION['user_id'];

$order_items_group = []; // To store multiple items for a group order
$single_order_details = null; // For single item scenario (old or specific direct buy)
$delivery_details_common = null; // To store common delivery info for a group
$error_message = null;
$grand_total = 0;
$is_group_order = false;
$page_title_product_name = "your order"; // Default for success message

if (isset($_GET['order_group_id'])) {
    $order_group_id = htmlspecialchars(trim($_GET['order_group_id']));
    $is_group_order = true;

    $query_group = "SELECT ui.*, i.name AS item_name, i.image_path AS item_image 
                    FROM user_item ui 
                    JOIN items i ON ui.item_id = i.id 
                    WHERE ui.order_group_id = ? AND ui.user_id = ?
                    ORDER BY ui.id ASC";
    $stmt_group = mysqli_prepare($con, $query_group);
    mysqli_stmt_bind_param($stmt_group, "si", $order_group_id, $user_id);
    mysqli_stmt_execute($stmt_group);
    $result_group = mysqli_stmt_get_result($stmt_group);
    
    while ($row = mysqli_fetch_assoc($result_group)) {
        $order_items_group[] = $row;
        if (!$delivery_details_common) { // Capture common details from the first item
            $delivery_details_common = $row; 
        }
        $grand_total += $row['price_at_purchase'] * $row['quantity_ordered'];
    }
    mysqli_stmt_close($stmt_group);

    if (empty($order_items_group)) {
        $error_message = "Order group not found or does not belong to you (Group ID: " . htmlspecialchars($order_group_id) . "). Please check your Order History.";
        $is_group_order = false; // Reset flag
    } else {
        if (count($order_items_group) == 1) {
            $page_title_product_name = htmlspecialchars($order_items_group[0]['item_name']);
        } else {
            $page_title_product_name = "your items";
        }
    }

} elseif (isset($_GET['order_id']) && filter_var($_GET['order_id'], FILTER_VALIDATE_INT)) {
    $order_id = (int)$_GET['order_id'];
    $query_single = "SELECT ui.*, i.name AS item_name, i.image_path AS item_image 
                     FROM user_item ui 
                     JOIN items i ON ui.item_id = i.id 
                     WHERE ui.id = ? AND ui.user_id = ?";
    $stmt_single = mysqli_prepare($con, $query_single);
    mysqli_stmt_bind_param($stmt_single, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt_single);
    $result_single = mysqli_stmt_get_result($stmt_single);
    
    if ($row = mysqli_fetch_assoc($result_single)) {
        $single_order_details = $row;
        $grand_total = $single_order_details['price_at_purchase'] * $single_order_details['quantity_ordered'];
        $page_title_product_name = htmlspecialchars($single_order_details['item_name']);
        // Treat as a group of one for display consistency, or adapt display logic
        // For simplicity, we can populate $delivery_details_common from $single_order_details too
        $delivery_details_common = $single_order_details;
    } else {
        $error_message = "Order not found or does not belong to you (Order ID: " . $order_id . "). Please check your Order History.";
    }
    mysqli_stmt_close($stmt_single);
}

// Use success message from session if set by place_order.php, otherwise a default.
$display_success_message = isset($_SESSION['success_message']) 
                            ? $_SESSION['success_message'] 
                            : "YAY!! Your order for " . $page_title_product_name . " is confirmed and being processed.";
if(isset($_SESSION['success_message'])) { unset($_SESSION['success_message']); } // Clear it after use

?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width = device-width, initial-scale = 1">
        <title>Order Confirmed | Photo-Lab Store</title>
        <link href="bootstrap.css" rel="stylesheet">
        <link href="style.css" rel="stylesheet">
        <script src="jquery.js"></script>
        <script src="bootstrap.js"></script>
        <style>
            .order-details-summary {
                background-color: #333; /* Darker background for details section */
                padding: 20px;
                border-radius: 5px;
                margin-top: 20px;
                color: #e0e0e0;
            }
            .order-details-summary h4 {
                color:rgb(28, 28, 159); /* Accent color */
                border-bottom: 1px solid #444;
                padding-bottom: 8px;
                margin-bottom: 15px;
            }
            .order-details-summary p {
                margin-bottom: 8px;
                line-height: 1.6;
            }
            .order-details-summary strong {
                color: #ccc;
            }
            .product-image-success {
                max-width: 80px; 
                border-radius: 4px; 
                margin-right: 15px;
                border: 1px solid #444;
            }
        </style>
    </head>
    <body class="success-page-dark">
        <?php include 'header.php'; ?>

        <div class="container-fluid" id="content" style="margin-top: 80px; padding-bottom: 80px;">
            <div class="col-md-8 col-md-offset-2"> 
                <div class="jumbotron-premium-dark-success">
                  <img src="confirmorder.png" class="success-icon" style="max-width: 120px; margin-bottom: 20px;" alt="Order Confirmed">
                  <h3><?php echo htmlspecialchars($display_success_message); ?></h3>
                  <hr>

                  <?php if ($error_message): ?>
                    <div class="alert alert-danger premium-alert-dark" role="alert">
                        <?php echo htmlspecialchars($error_message); ?>
                    </div>
                  <?php elseif ($is_group_order && !empty($order_items_group)): ?>
                    <div class="order-details-summary text-left">
                        <h4>Order Summary (Transaction ID: <?php echo htmlspecialchars($_GET['order_group_id']); ?>)</h4>
                        <?php foreach ($order_items_group as $item_detail): ?>
                            <div class="order-item-entry" style="border-bottom: 1px solid #555; padding-bottom: 15px; margin-bottom: 15px;">
                                <div style="display: flex; align-items: flex-start; margin-bottom: 10px;">
                                    <div class="media-left">
                                        <?php if (!empty($item_detail['item_image'])): ?>
                                            <img src="img/<?php echo htmlspecialchars($item_detail['item_image']); ?>" alt="<?php echo htmlspecialchars($item_detail['item_name']); ?>" class="product-image-success">
                                        <?php endif; ?>
                                    </div>
                                    <div class="media-body">
                                        <p><strong>Product:</strong> <?php echo htmlspecialchars($item_detail['item_name']); ?></p>
                                        <p><strong>Quantity:</strong> <?php echo htmlspecialchars($item_detail['quantity_ordered']); ?></p>
                                        <p><strong>Item Total:</strong> ₹ <?php echo number_format($item_detail['price_at_purchase'] * $item_detail['quantity_ordered'], 2); ?></p>
                                        <?php if (!empty($item_detail['tracking_number'])): ?>
                                            <p><strong>Tracking:</strong> <?php echo htmlspecialchars($item_detail['tracking_number']); ?></p>
                                        <?php endif; ?>
                                        <?php if (!empty($item_detail['estimated_delivery_date'])): ?>
                                            <p><strong>Est. Delivery:</strong> <?php echo date('M j, Y', strtotime($item_detail['estimated_delivery_date'])); ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        <hr style="border-top: 1px solid #555;">
                        <h4 style="margin-top: 15px; text-align: right;">Grand Total: ₹ <?php echo number_format($grand_total, 2); ?></h4>
                        
                        <?php if ($delivery_details_common): // Display common delivery details ?>
                        <h4 style="margin-top: 25px; border-top: 1px solid #555; padding-top: 15px;">Delivery & Payment Details</h4>
                        <p><strong>Deliver To:</strong> <?php echo htmlspecialchars($delivery_details_common['delivery_name']); ?></p>
                        <p><strong>Contact:</strong> <?php echo htmlspecialchars($delivery_details_common['delivery_contact']); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($delivery_details_common['delivery_address_line1']); ?><br>
                           <?php if(!empty($delivery_details_common['delivery_address_line2'])) { echo htmlspecialchars($delivery_details_common['delivery_address_line2']) . "<br>"; } ?>
                           <?php echo htmlspecialchars($delivery_details_common['delivery_city']); ?>, <?php echo htmlspecialchars($delivery_details_common['delivery_state']); ?> - <?php echo htmlspecialchars($delivery_details_common['delivery_zip_code']); ?><br>
                           <?php echo htmlspecialchars($delivery_details_common['delivery_country']); ?>
                        </p>
                        <p><strong>Payment Mode:</strong> <?php echo htmlspecialchars($delivery_details_common['payment_method']); ?> (Status: <?php echo htmlspecialchars($delivery_details_common['payment_status']); ?>)</p>
                        <p><strong>Order Date:</strong> <?php echo date('M j, Y, g:i a', strtotime($delivery_details_common['order_date'])); ?></p>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <p>You can view your complete order history <a href="orderhistory.php">here</a>.</p>

                  <?php elseif ($single_order_details): // Fallback for single item display (e.g. direct buy if it still uses order_id) ?>
                    <div class="order-details-summary text-left">
                        <h4>Order Summary (ID: <?php echo htmlspecialchars($single_order_details['id']); ?>)</h4>
                        <div style="display: flex; align-items: center; margin-bottom: 15px;">
                            <div class="media-left">
                                <?php if (!empty($single_order_details['item_image'])):
                                 /* <img src="img/<?php echo htmlspecialchars($single_order_details['item_image']); ?>" alt="<?php echo htmlspecialchars($single_order_details['item_name']); ?>" class="product-image-success"> */
                                endif; ?>
                            </div>
                            <div class="media-body">
                                <p><strong>Product:</strong> <?php echo htmlspecialchars($single_order_details['item_name']); ?></p>
                                <p><strong>Quantity:</strong> <?php echo htmlspecialchars($single_order_details['quantity_ordered']); ?></p>
                                <p><strong>Total Price Paid:</strong> ₹ <?php echo number_format($single_order_details['price_at_purchase'] * $single_order_details['quantity_ordered'], 2); ?></p>
                            </div>
                        </div>
                        <?php if ($delivery_details_common): // Use $delivery_details_common which was populated from $single_order_details ?>
                        <h4 style="margin-top: 20px;">Delivery Details</h4>
                        <p><strong>Deliver To:</strong> <?php echo htmlspecialchars($delivery_details_common['delivery_name']); ?></p>
                        <p><strong>Contact:</strong> <?php echo htmlspecialchars($delivery_details_common['delivery_contact']); ?></p>
                        <p><strong>Address:</strong> <?php echo htmlspecialchars($delivery_details_common['delivery_address_line1']); ?><br>
                           <?php if(!empty($delivery_details_common['delivery_address_line2'])) { echo htmlspecialchars($delivery_details_common['delivery_address_line2']) . "<br>"; } ?>
                           <?php echo htmlspecialchars($delivery_details_common['delivery_city']); ?>, <?php echo htmlspecialchars($delivery_details_common['delivery_state']); ?> - <?php echo htmlspecialchars($delivery_details_common['delivery_zip_code']); ?><br>
                           <?php echo htmlspecialchars($delivery_details_common['delivery_country']); ?>
                        </p>
                        <p><strong>Payment Mode:</strong> <?php echo htmlspecialchars($delivery_details_common['payment_method']); ?> (Status: <?php echo htmlspecialchars($delivery_details_common['payment_status']); ?>)</p>
                        <p><strong>Order Date:</strong> <?php echo date('M j, Y, g:i a', strtotime($delivery_details_common['order_date'])); ?></p>
                        <?php if (!empty($delivery_details_common['tracking_number'])): ?>
                        <p><strong>Tracking Number:</strong> <?php echo htmlspecialchars($delivery_details_common['tracking_number']); ?></p>
                        <?php endif; ?>
                        <?php if (!empty($delivery_details_common['estimated_delivery_date'])): ?>
                        <p><strong>Estimated Delivery:</strong> <?php echo date('M j, Y', strtotime($delivery_details_common['estimated_delivery_date'])); ?></p>
                        <?php endif; ?>
                        <?php endif; ?>
                    </div>
                    <hr>
                    <p>You can view your complete order history <a href="orderhistory.php">here</a>.</p>
                  <?php else: ?>
                    <p>Your order has been placed, but we could not retrieve full details at this time. Please check your <a href="orderhistory.php">Order History</a> or contact support.</p>
                  <?php endif; ?>

                  <p style="margin-top: 20px;">Click <a href="products.php" class="btn-shop-more">here</a> to purchase any other item.</p>
                </div>
            </div>
        </div>
        <?php include("footer.php"); ?>
    </body>
</html>