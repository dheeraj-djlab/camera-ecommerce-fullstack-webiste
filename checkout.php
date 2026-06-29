<?php
require_once("common.php"); // Includes session_start() and $con

// Initialize variables
$checkout_source = '';
$cart_items = [];
$single_product_details = null;
$total_cart_price = 0;
$user_id = $_SESSION['user_id'];
$requested_quantity = 1; // Default quantity

// 1. Check if user is logged in
if (!isset($user_id)) {
    $_SESSION['error_message'] = "You need to be logged in to proceed to checkout.";
    $redirect_url = 'login.php?redirect=checkout.php';
    if (isset($_GET['id'])) {
        $redirect_url .= '&id=' . $_GET['id'];
    } elseif (isset($_GET['source']) && $_GET['source'] == 'cart') {
        $redirect_url .= '&source=cart';
    }
    header('location: ' . $redirect_url);
    exit();
}

// 2. Determine checkout source (cart or direct buy)
if (isset($_GET['source']) && $_GET['source'] == 'cart') {
    $checkout_source = 'cart';
    // Fetch all items from user_item table for this user with status 'In Cart'
    // Include quantity_ordered from user_item
    $stmt_cart = mysqli_prepare($con, "SELECT ui.id as user_item_id, ui.quantity_ordered, i.id as item_id, i.name, i.price, i.image_path, i.stock_quantity 
                                    FROM user_item ui 
                                    JOIN items i ON ui.item_id = i.id 
                                    WHERE ui.user_id = ? AND ui.status = 'In Cart'");
    mysqli_stmt_bind_param($stmt_cart, "i", $user_id);
    mysqli_stmt_execute($stmt_cart);
    $result_cart = mysqli_stmt_get_result($stmt_cart);
    while ($row = mysqli_fetch_assoc($result_cart)) {
        if ($row['stock_quantity'] < $row['quantity_ordered']) {
            $_SESSION['warning_message'] = "Item '" . htmlspecialchars($row['name']) . "' has insufficient stock for the quantity in your cart (" . $row['quantity_ordered'] . "). Available: " . $row['stock_quantity'] . ". Please update your cart.";
            // Optionally, update cart quantity to max available or remove
            // For now, we'll prevent checkout if any item has this issue.
            header('location: cart.php');
            exit();
        }
        if ($row['stock_quantity'] <= 0 && $row['quantity_ordered'] > 0) { // Should ideally be caught by above, but as a fallback
            $_SESSION['warning_message'] = "Item '" . htmlspecialchars($row['name']) . "' is out of stock and was removed from checkout consideration.";
            continue; 
        }
        $cart_items[] = $row;
        $total_cart_price += ($row['price'] * $row['quantity_ordered']); // Factor in quantity
    }
    mysqli_stmt_close($stmt_cart);

    if (empty($cart_items)) {
        $_SESSION['error_message'] = "Your cart is empty or items are out of stock. Cannot proceed to checkout.";
        header('location: cart.php');
        exit();
    }
} elseif (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $checkout_source = 'direct';
    $product_id = intval($_GET['id']);
    // Get quantity for direct buy
    $requested_quantity = isset($_GET['quantity']) && is_numeric($_GET['quantity']) && $_GET['quantity'] > 0 ? (int)$_GET['quantity'] : 1;

    $stmt_item = mysqli_prepare($con, "SELECT id, name, price, image_path, stock_quantity FROM items WHERE id = ?");
    mysqli_stmt_bind_param($stmt_item, "i", $product_id);
    mysqli_stmt_execute($stmt_item);
    $result_item = mysqli_stmt_get_result($stmt_item);
    $single_product_details = mysqli_fetch_assoc($result_item);
    mysqli_stmt_close($stmt_item);

    if (!$single_product_details) {
        $_SESSION['error_message'] = "Product not found.";
        header('location: products.php');
        exit();
    }
    // Stock check for direct buy against requested_quantity
    if ($single_product_details['stock_quantity'] < $requested_quantity) {
        $_SESSION['error_message'] = "Sorry, only " . $single_product_details['stock_quantity'] . " units of '" . htmlspecialchars($single_product_details['name']) . "' are available. You requested " . $requested_quantity . ".";
        header('location: product_detail.php?id=' . $product_id);
        exit();
    }
    if ($single_product_details['stock_quantity'] <= 0) {
        $_SESSION['error_message'] = "Sorry, '" . htmlspecialchars($single_product_details['name']) . "' is currently out of stock.";
        header('location: product_detail.php?id=' . $product_id);
        exit();
    }
    $total_cart_price = $single_product_details['price'] * $requested_quantity; // For direct buy, total is item's price * quantity
} else {
    $_SESSION['error_message'] = "Invalid checkout request.";
    header('location: products.php');
    exit();
}

// Fetch user details (name and contact) for pre-filling the form
$user_name = isset($_SESSION['name']) ? $_SESSION['name'] : '';
$user_contact = '';
$stmt_user = mysqli_prepare($con, "SELECT name, contact FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt_user, "i", $user_id);
mysqli_stmt_execute($stmt_user);
$result_user = mysqli_stmt_get_result($stmt_user);
if ($user_details = mysqli_fetch_assoc($result_user)) {
    $user_name = $user_details['name'];
    $user_contact = $user_details['contact'];
}
mysqli_stmt_close($stmt_user);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Photo-Lab Store</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="jquery.js"></script>
    <script src="bootstrap.js"></script>
    <style>
        body.dark-theme .checkout-container { background-color: #2a2a2a; padding: 30px; border-radius: 8px; box-shadow: 0 5px 15px rgba(0,0,0,0.25); margin-top: 30px; margin-bottom: 30px; }
        body.dark-theme .checkout-container h2, body.dark-theme .checkout-container h3 { color: #e0e0e0; border-bottom: 1px solid #444; padding-bottom: 10px; margin-bottom: 20px; }
        body.dark-theme .product-summary-checkout { margin-bottom: 15px; padding-bottom:15px; border-bottom: 1px solid #444; }
        body.dark-theme .product-summary-checkout:last-child { border-bottom: none; }
        body.dark-theme .product-summary-checkout img { max-width: 80px; border-radius: 4px; border: 1px solid #444; margin-right: 15px; }
        body.dark-theme .product-summary-checkout .details h4 { color: #00bfff; margin-top: 0; font-size: 1.1em; }
        body.dark-theme .product-summary-checkout .details p { color: #ccc; margin-bottom: 3px; }
        body.dark-theme .form-control-dark-checkout { background-color: #333; color: #fff; border: 1px solid #555; }
        body.dark-theme .form-control-dark-checkout:focus { background-color: #444; border-color: #00bfff; box-shadow: none; }
        body.dark-theme .btn-confirm-order { background-color: #00bfff; border-color: #00bfff; color: #fff; padding: 10px 20px; font-size: 1.1em; }
        body.dark-theme .btn-confirm-order:hover { background-color: #009acd; border-color: #009acd; }
        body.dark-theme .payment-options label { color: #ccc; margin-left: 5px; }
        body.dark-theme .total-price-summary { font-size: 1.2em; color: #00bfff; text-align: right; margin-top:10px; padding-top:10px; border-top:1px solid #444;}
    </style>
</head>
<body class="dark-theme">
<?php require_once("header.php"); ?>

<div class="container dark-theme">
    <div class="row">
        <div class="col-md-8 col-md-offset-2">
            <div class="checkout-container">
                <h2>Checkout</h2>

                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger premium-alert-dark" role="alert"><?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?></div>
                <?php endif; ?>
                <?php if (isset($_SESSION['warning_message'])): ?>
                    <div class="alert alert-warning premium-alert-dark" role="alert"><?php echo $_SESSION['warning_message']; unset($_SESSION['warning_message']); ?></div>
                <?php endif; ?>

                <h3>1. Confirm Your Order</h3>
                <?php if ($checkout_source == 'cart' && !empty($cart_items)): ?>
                    <?php foreach ($cart_items as $item): ?>
                        <div class="product-summary-checkout media">
                        <div class="media-left">
                            <?php // Image removed as per user request ?>
                            <?php /* <img src="img/<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>"> */ ?>
                            </div>
                            
                            <div class="media-body details">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <p>Price: ₹ <?php echo number_format($item['price'], 2); ?></p>
                                <p>Quantity: <?php echo $item['quantity_ordered']; ?></p> 
                                <p>Subtotal: ₹ <?php echo number_format($item['price'] * $item['quantity_ordered'], 2); ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                     <div class="total-price-summary">Total: ₹ <?php echo number_format($total_cart_price, 2); ?></div>
                <?php elseif ($checkout_source == 'direct' && $single_product_details): ?>
                    <div class="product-summary-checkout media">
                        <div class="media-left">
                            <?php // Image removed as per user request ?>
                            <?php /* <img src="img/<?php echo htmlspecialchars($single_product_details['image_path']); ?>" alt="<?php echo htmlspecialchars($single_product_details['name']); ?>"> */ ?>
                        </div>
                        <div class="media-body details">
                            <h4><?php echo htmlspecialchars($single_product_details['name']); ?></h4>
                            <p>Price: ₹ <?php echo number_format($single_product_details['price'], 2); ?></p>
                            <p>Quantity: <?php echo $requested_quantity; ?></p>
                        </div>
                    </div>
                    <div class="total-price-summary">Total: ₹ <?php echo number_format($total_cart_price, 2); ?></div>
                <?php endif; ?>
                <hr>

                <form action="place_order.php" method="POST">
                    <input type="hidden" name="checkout_source" value="<?php echo htmlspecialchars($checkout_source); ?>">
                    <?php if ($checkout_source == 'direct' && $single_product_details): ?>
                        <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($single_product_details['id']); ?>">
                        <input type="hidden" name="price_at_purchase" value="<?php echo htmlspecialchars($single_product_details['price']); ?>">
                        <input type="hidden" name="quantity_ordered" value="<?php echo $requested_quantity; ?>">
                    <?php endif; ?>
                    <!-- For cart, product_id, price_at_purchase, quantity_ordered are handled in place_order.php by iterating through cart items -->

                    <h3>2. Delivery Address</h3>
                    <div class="form-group"><label for="delivery_name">Full Name:</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_name" name="delivery_name" value="<?php echo htmlspecialchars($user_name); ?>" required></div>
                    <div class="form-group"><label for="delivery_contact">Contact Number:</label><input type="tel" class="form-control form-control-dark-checkout" id="delivery_contact" name="delivery_contact" value="<?php echo htmlspecialchars($user_contact); ?>" pattern="[0-9]{10}" title="Please enter a 10-digit contact number" required></div>
                    <div class="form-group"><label for="delivery_address_line1">Address Line 1:</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_address_line1" name="delivery_address_line1" required></div>
                    <div class="form-group"><label for="delivery_address_line2">Address Line 2 (Optional):</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_address_line2" name="delivery_address_line2"></div>
                    <div class="row">
                        <div class="col-md-6"><div class="form-group"><label for="delivery_city">City:</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_city" name="delivery_city" required></div></div>
                        <div class="col-md-6"><div class="form-group"><label for="delivery_state">State:</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_state" name="delivery_state" required></div></div>
                    </div>
                    <div class="row">
                        <div class="col-md-6"><div class="form-group"><label for="delivery_zip_code">ZIP Code:</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_zip_code" name="delivery_zip_code" pattern="[0-9]{6}" title="Please enter a 6-digit ZIP code" required></div></div>
                        <div class="col-md-6"><div class="form-group"><label for="delivery_country">Country:</label><input type="text" class="form-control form-control-dark-checkout" id="delivery_country" name="delivery_country" value="India" required></div></div>
                    </div>
                    <hr>
                    <h3>3. Payment Method</h3>
                    <div class="payment-options">
                        <div class="radio"><label><input type="radio" name="payment_method" value="Credit Card" disabled> Credit Card (Unavailable)</label></div>
                        <div class="radio"><label><input type="radio" name="payment_method" value="Debit Card" disabled> Debit Card (Unavailable)</label></div>
                        <div class="radio"><label><input type="radio" name="payment_method" value="Net Banking" disabled> Net Banking (Unavailable)</label></div>
                        <div class="radio"><label><input type="radio" name="payment_method" value="Cash on Delivery" checked required> Cash on Delivery</label></div>
                        <div class="radio"><label><input type="radio" name="payment_method" value="UPI" disabled> UPI (Unavailable)</label></div>
                    </div>
                    <hr>
                    <button type="submit" class="btn btn-primary btn-block btn-confirm-order">Confirm Order & Place</button>
                </form>
            </div>
        </div>
    </div>
</div>
<br><br>
<?php require_once("footer.php"); ?>
</body>
</html>
