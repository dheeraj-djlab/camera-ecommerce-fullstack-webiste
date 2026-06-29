<?php
require("common.php"); // Includes session_start() and $con

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) { // Check for user_id, more reliable than email
    $_SESSION['error_message'] = "Please login to view your cart.";
    header('location: login.php?redirect=cart.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$cart_items = [];
$total_sum = 0;

// 2. Fetch cart items for the user
$query_cart = "SELECT 
                    ui.id AS user_item_id, 
                    ui.quantity_ordered, 
                    i.id AS item_id, 
                    i.name AS item_name, 
                    i.price AS item_price, 
                    i.image_path AS item_image,
                    i.stock_quantity AS item_stock  -- Fetch stock quantity for max attribute
                FROM user_item ui 
                JOIN items i ON ui.item_id = i.id 
                WHERE ui.user_id = ? AND ui.status = 'In Cart' ORDER BY ui.id ASC";

$stmt_cart = mysqli_prepare($con, $query_cart);
if ($stmt_cart) {
    mysqli_stmt_bind_param($stmt_cart, "i", $user_id);
    mysqli_stmt_execute($stmt_cart);
    $result_cart = mysqli_stmt_get_result($stmt_cart);
    while ($row = mysqli_fetch_assoc($result_cart)) {
        $cart_items[] = $row;
        $total_sum += ($row['item_price'] * $row['quantity_ordered']);
    }
    mysqli_stmt_close($stmt_cart);
} else {
    // Log error, display generic message or redirect
    error_log("Failed to prepare cart query: " . mysqli_error($con));
    // For user, maybe show an error on page or redirect with error
    $_SESSION['error_message'] = "Could not retrieve cart items. Please try again later.";
    // Consider redirecting or just letting the page show 'empty cart' due to $cart_items being empty
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Your Shopping Cart | Photo-Lab Store</title>
    <link href="bootstrap.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <!-- Font Awesome for icons if not already in header -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="jquery.js"></script>
    <script src="bootstrap.js"></script> <?php // Changed from bootstrap.min.js to bootstrap.js for consistency with checkout.php ?>
    <style>
        body.dark-theme .cart-container {
            padding-top: 20px;
            padding-bottom: 20px;
        }
        body.dark-theme .table-cart-dark {
            background-color: #2a2a2a; /* Dark background for table */
            color: #e0e0e0; /* Light text */
            border-radius: 8px;
            overflow: hidden; /* Ensures border-radius clips content */
        }
        body.dark-theme .table-cart-dark th {
            background-color: #333333; /* Slightly darker header for table */
            color: #00bfff; /* Accent color for headers */
            border-bottom: 2px solid #444;
        }
        body.dark-theme .table-cart-dark td {
            border-top: 1px solid #444;
            vertical-align: middle;
        }
        body.dark-theme .remove_item_link {
            color: #ff4d4d; /* Reddish color for remove link */
        }
        body.dark-theme .remove_item_link:hover {
            color: #ff1a1a;
            text-decoration: none;
        }
        body.dark-theme .cart-empty-message {
            text-align: center;
            font-size: 1.5em;
            color: #ccc;
            padding: 50px 20px;
            background-color: #2a2a2a;
            border-radius: 8px;
            margin-top: 20px;
        }
        body.dark-theme .cart-total-row td {
            font-weight: bold;
            font-size: 1.2em;
        }
        body.dark-theme .btn-proceed-checkout {
            background-color: #00bfff; /* Premium blue */
            border-color: #00bfff;
            color: #fff;
        }
        body.dark-theme .btn-proceed-checkout:hover {
            background-color: #009acd;
            border-color: #009acd;
        }
        .quantity-selector-cart {
            display: flex;
            align-items: center;
            max-width: 120px; /* Adjust as needed */
        }
        .quantity-selector-cart .form-control {
            width: 50px; /* Adjust as needed */
            height: 30px; /* Adjust as needed */
            text-align: center;
            margin: 0 5px;
            padding: 5px;
            background-color: #3a3a3a; /* Darker input */
            color: #e0e0e0;
            border: 1px solid #555;
        }
        .quantity-selector-cart .btn {
            padding: 5px 8px; /* Smaller padding for buttons */
            font-size: 0.9em;
        }
    </style>
</head>
<body class="dark-theme">
    <?php include 'header.php'; ?>

    <div class="container cart-container">
        <div class="row">
            <div class="col-md-10 col-md-offset-1 col-sm-12">
                <h2 style="color: #e0e0e0; margin-bottom: 20px;"><i class="fas fa-shopping-cart"></i> Your Shopping Cart</h2>
                
                <?php if (isset($_SESSION['error_message'])): ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $_SESSION['error_message']; unset($_SESSION['error_message']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['success_message'])): ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
                    </div>
                <?php endif; ?>
                <?php if (isset($_SESSION['info_message'])): ?>
                    <div class="alert alert-info" role="alert">
                        <?php echo $_SESSION['info_message']; unset($_SESSION['info_message']); ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($cart_items)): ?>
                    <table class="table table-cart-dark table-hover">
                        <thead>
                            <tr>
                                <?php /* <th></th> <!-- For Image --> */ ?>
                                <th>Item Name</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cart_items as $item): ?>
                                <tr data-user-item-id="<?php echo $item['user_item_id']; ?>" data-item-id="<?php echo $item['item_id']; ?>">
                                    <td>
                                        <?php /* <img src="img/<?php echo htmlspecialchars($item['item_image']); ?>" alt="<?php echo htmlspecialchars($item['item_name']); ?>" class="cart-item-image"> */ ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($item['item_name']); ?></td>
                                    <td class="item-price">₹ <?php echo number_format($item['item_price'], 2); ?></td>
                                    <td>
                                        <div class="quantity-selector-cart">
                                            <button type="button" class="btn btn-default btn-sm quantity-minus-cart" aria-label="Decrease quantity">
                                                <span class="glyphicon glyphicon-minus"></span>
                                            </button>
                                            <input type="number" name="quantity" class="form-control quantity-input-cart"
                                                   value="<?php echo htmlspecialchars($item['quantity_ordered']); ?>" 
                                                   min="1" max="<?php echo htmlspecialchars($item['item_stock']); ?>" 
                                                   data-user-item-id="<?php echo $item['user_item_id']; ?>" 
                                                   data-item-id="<?php echo $item['item_id']; ?>" 
                                                   readonly>
                                            <button type="button" class="btn btn-default btn-sm quantity-plus-cart" aria-label="Increase quantity">
                                                <span class="glyphicon glyphicon-plus"></span>
                                            </button>
                                        </div>
                                    </td>
                                    <td class="item-subtotal">₹ <?php echo number_format($item['item_price'] * $item['quantity_ordered'], 2); ?></td>
                                    <td><a href="cart-remove.php?id=<?php echo $item['user_item_id']; ?>" class="remove_item_link" title="Remove item"><i class="fas fa-trash-alt"></i> Remove</a></td>
                                </tr>
                            <?php endforeach; ?>
                            <tr class="cart-total-row">
                                <td colspan="3" style="text-align: right;"><strong>Grand Total:</strong></td>
                                <td colspan="2" id="cart-grand-total"><strong>₹ <?php echo number_format($total_sum, 2); ?></strong></td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="text-align: right; margin-top: 20px; margin-bottom: 30px;">
                        <a href="products.php" class="btn btn-info"><i class="fas fa-shopping-bag"></i> Continue Shopping</a>
                        <a href="checkout.php?source=cart" class="btn btn-success btn-proceed-checkout btn-lg"><i class="fas fa-credit-card"></i> Proceed to Checkout</a>
                    </div>
                <?php else: ?>
                    <div class="cart-empty-message">
                        <i class="fas fa-cart-arrow-down fa-3x" style="margin-bottom:15px;"></i><br>
                        Your cart is currently empty.
                        <br><br>
                        <a href="products.php" class="btn btn-primary btn-lg">Browse Products</a>
                    </div>
                    <div class="col-lg-4 col-md-6 col-xs-12 cart-image-display" style="margin-top: 30px;">
                         <?php // Illustration can be kept or removed based on preference ?>
                         <img src="img/empty-cart.png" alt="Empty Cart Illustration" style="max-width: 100%; opacity: 0.5;">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include("footer.php"); ?>

<script>
$(document).ready(function() {
    function updateCartQuantity(userItemId, itemId, newQuantity, quantityInputElem) {
        const row = quantityInputElem.closest('tr');
        const subtotalElem = row.find('.item-subtotal');
        const pricePerItem = parseFloat(row.find('.item-price').text().replace(/[^0-9.-]+/g,"")); // Extract price

        // Optimistic UI update for quantity input (can be reverted on error)
        // quantityInputElem.val(newQuantity);

        $.ajax({
            url: 'cart_update_quantity.php',
            type: 'POST',
            data: {
                user_item_id: userItemId,
                item_id: itemId,
                new_quantity: newQuantity
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    quantityInputElem.val(response.updated_quantity_in_cart); // Update with server confirmed quantity
                    quantityInputElem.attr('max', response.stock_available); // Update max stock
                    subtotalElem.text('₹ ' + parseFloat(response.new_item_subtotal).toFixed(2));
                    $('#cart-grand-total strong').text('₹ ' + parseFloat(response.new_grand_total).toFixed(2));
                    
                    // Display success message if any (optional)
                    if(response.message && response.message.length > 0 && response.quantity_adjusted_due_to_stock) {
                         // Simple alert, or integrate into a message div
                        alert(response.message); 
                    }
                } else {
                    // Revert quantity if server fails or disallows (e.g. if newQuantity was 0 and server didn't remove)
                    // For now, we rely on server sending back the actual current quantity
                    quantityInputElem.val(response.current_quantity_in_cart || quantityInputElem.val()); 
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                // Revert to original value on AJAX error or handle appropriately
                // For now, just an alert
                alert('An error occurred while updating the cart. Please try again. ' + error);
                // Potentially reload or re-fetch original quantity to be safe
            }
        });
    }

    $('.quantity-plus-cart').on('click', function() {
        const quantityInput = $(this).siblings('.quantity-input-cart');
        let currentVal = parseInt(quantityInput.val());
        const maxStock = parseInt(quantityInput.attr('max'));
        const userItemId = quantityInput.data('user-item-id');
        const itemId = quantityInput.data('item-id');

        if (currentVal < maxStock) {
            updateCartQuantity(userItemId, itemId, currentVal + 1, quantityInput);
        } else {
            alert('Cannot add more. Maximum stock reached.');
        }
    });

    $('.quantity-minus-cart').on('click', function() {
        const quantityInput = $(this).siblings('.quantity-input-cart');
        let currentVal = parseInt(quantityInput.val());
        const userItemId = quantityInput.data('user-item-id');
        const itemId = quantityInput.data('item-id');

        if (currentVal > 1) {
            updateCartQuantity(userItemId, itemId, currentVal - 1, quantityInput);
        } else {
            // Optionally, confirm before removing or setting to 1 if that's the absolute min
            // For now, just prevent going below 1 via AJAX call which should also enforce it
             updateCartQuantity(userItemId, itemId, 1, quantityInput); // Or do nothing / alert
        }
    });

    // Optional: Handle direct input if input is not readonly (currently it is)
    /*
    $('.quantity-input-cart').on('change', function() {
        const quantityInput = $(this);
        let newQuantity = parseInt(quantityInput.val());
        const minVal = parseInt(quantityInput.attr('min'));
        const maxVal = parseInt(quantityInput.attr('max'));
        const userItemId = quantityInput.data('user-item-id');
        const itemId = quantityInput.data('item-id');

        if (isNaN(newQuantity) || newQuantity < minVal) {
            newQuantity = minVal;
            // quantityInput.val(newQuantity); // Optimistic update, or wait for server
        } else if (newQuantity > maxVal) {
            newQuantity = maxVal;
            // quantityInput.val(newQuantity); // Optimistic update, or wait for server
        }
        updateCartQuantity(userItemId, itemId, newQuantity, quantityInput);
    });
    */
});
</script>

</body>
</html>