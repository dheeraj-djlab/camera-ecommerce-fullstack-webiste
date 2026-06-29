<?php
require_once("common.php"); // Includes session_start() and $con

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $_SESSION['error_message'] = "You need to be logged in to place an order.";
    header('location: login.php');
    exit();
}

// 2. Check if the form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['error_message'] = "Invalid request method.";
    header('location: products.php');
    exit();
}

// 3. Get common submitted data
$user_id = $_SESSION['user_id'];
$delivery_name = trim(htmlspecialchars($_POST['delivery_name'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_contact = trim(htmlspecialchars($_POST['delivery_contact'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_address_line1 = trim(htmlspecialchars($_POST['delivery_address_line1'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_address_line2 = trim(htmlspecialchars($_POST['delivery_address_line2'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_city = trim(htmlspecialchars($_POST['delivery_city'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_state = trim(htmlspecialchars($_POST['delivery_state'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_zip_code = trim(htmlspecialchars($_POST['delivery_zip_code'] ?? '', ENT_QUOTES, 'UTF-8'));
$delivery_country = trim(htmlspecialchars($_POST['delivery_country'] ?? '', ENT_QUOTES, 'UTF-8'));
$payment_method = trim(htmlspecialchars($_POST['payment_method'] ?? '', ENT_QUOTES, 'UTF-8'));

// Detailed validation for common fields
$errors = [];
if (empty($delivery_name)) $errors[] = "Full Name";
if (empty($delivery_contact)) $errors[] = "Contact Number";
if (empty($delivery_address_line1)) $errors[] = "Address Line 1";
if (empty($delivery_city)) $errors[] = "City";
if (empty($delivery_state)) $errors[] = "State";
if (empty($delivery_zip_code)) $errors[] = "ZIP Code";
if (empty($delivery_country)) $errors[] = "Country";
if (empty($payment_method)) $errors[] = "Payment Method";

if (!empty($errors)) {
    $_SESSION['error_message'] = "Please fill out the following required fields: " . implode(', ', $errors) . ".";
    // Redirect back to checkout, trying to preserve context
    $redirect_url = 'checkout.php';
    if (isset($_POST['checkout_source']) && $_POST['checkout_source'] == 'cart') {
        $redirect_url .= '?source=cart';
    } elseif (isset($_POST['product_id'])) {
        $redirect_url .= '?id=' . intval($_POST['product_id']);
    }
    header('location: ' . $redirect_url);
    exit();
}

// Validate contact and zip (simple regex for now)
if (!preg_match('/^[0-9]{10}$/', $delivery_contact)) {
    $_SESSION['error_message'] = "Invalid contact number format. Please enter 10 digits.";
    header('location: checkout.php' . (isset($_POST['product_id']) ? '?id=' . $_POST['product_id'] : (isset($_POST['checkout_source']) && $_POST['checkout_source'] == 'cart' ? '?source=cart' : '')));
    exit();
}
if (!preg_match('/^[0-9]{6}$/', $delivery_zip_code)) {
    $_SESSION['error_message'] = "Invalid ZIP code format. Please enter 6 digits.";
    header('location: checkout.php' . (isset($_POST['product_id']) ? '?id=' . $_POST['product_id'] : (isset($_POST['checkout_source']) && $_POST['checkout_source'] == 'cart' ? '?source=cart' : '')));
    exit();
}

$checkout_source = $_POST['checkout_source'] ?? 'direct'; // Default to 'direct' if not set

mysqli_begin_transaction($con);

try {
    if ($checkout_source == 'cart') {
        // --- CART CHECKOUT LOGIC ---
        $stmt_cart_items = mysqli_prepare($con, "SELECT ui.id as user_item_id, ui.item_id, ui.quantity_ordered, i.price as current_item_price, i.stock_quantity as item_stock, i.name as item_name FROM user_item ui JOIN items i ON ui.item_id = i.id WHERE ui.user_id = ? AND ui.status = 'In Cart' FOR UPDATE");
        mysqli_stmt_bind_param($stmt_cart_items, "i", $user_id);
        mysqli_stmt_execute($stmt_cart_items);
        $result_cart_items = mysqli_stmt_get_result($stmt_cart_items);
        
        $cart_items_to_process = [];
        while ($item = mysqli_fetch_assoc($result_cart_items)) {
            $cart_items_to_process[] = $item;
        }
        mysqli_stmt_close($stmt_cart_items);

        if (empty($cart_items_to_process)) {
            throw new Exception("Your cart is empty or items are no longer available as 'In Cart'.");
        }

        $order_date = date('Y-m-d H:i:s');
        $payment_status = ($payment_method === 'COD') ? 'Pending' : 'Pending'; // Default for COD
        $order_group_id = uniqid('ORDGP_', true); // Generate a unique group ID for this transaction

        // $last_processed_user_item_id = null; // No longer needed for redirect

        foreach ($cart_items_to_process as $item) {
            // Stock check
            if ($item['item_stock'] < $item['quantity_ordered']) {
                throw new Exception("Sorry, '" . htmlspecialchars($item['item_name']) . "' does not have enough stock (Ordered: " . $item['quantity_ordered'] . ", Available: " . $item['item_stock'] . ").");
            }

            // Generate tracking and delivery info for each cart item
            $tracking_number_cart = strtoupper('PHLAB' . uniqid() . 'C' . $item['item_id']);
            $estimated_delivery_date_cart = date('Y-m-d', strtotime('+7 days'));

            // Update user_item record
            $stmt_update_cart_item = mysqli_prepare($con, "UPDATE user_item SET status = 'Confirmed', order_date = ?, price_at_purchase = ?, delivery_name = ?, delivery_contact = ?, delivery_address_line1 = ?, delivery_address_line2 = ?, delivery_city = ?, delivery_state = ?, delivery_zip_code = ?, delivery_country = ?, payment_method = ?, payment_status = ?, order_group_id = ?, tracking_number = ?, estimated_delivery_date = ? WHERE id = ? AND user_id = ? AND status = 'In Cart'");
            mysqli_stmt_bind_param($stmt_update_cart_item, "sdsssssssssssssii", 
                $order_date, $item['current_item_price'], $delivery_name, $delivery_contact, $delivery_address_line1, $delivery_address_line2, 
                $delivery_city, $delivery_state, $delivery_zip_code, $delivery_country, 
                $payment_method, $payment_status, $order_group_id, $tracking_number_cart, $estimated_delivery_date_cart,
                $item['user_item_id'], $user_id
            );
            if (!mysqli_stmt_execute($stmt_update_cart_item)) {
                throw new Exception("Error updating item '" . htmlspecialchars($item['item_name']) . "' in cart: " . mysqli_stmt_error($stmt_update_cart_item));
            }
            mysqli_stmt_close($stmt_update_cart_item);

            // Decrement stock
            $stmt_update_stock = mysqli_prepare($con, "UPDATE items SET stock_quantity = stock_quantity - ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt_update_stock, "ii", $item['quantity_ordered'], $item['item_id']);
            if (!mysqli_stmt_execute($stmt_update_stock)) {
                throw new Exception("Critical Error: Could not update stock for item '" . htmlspecialchars($item['item_name']) . "'. " . mysqli_stmt_error($stmt_update_stock));
            }
            mysqli_stmt_close($stmt_update_stock);
            // $last_processed_user_item_id = $item['user_item_id']; // No longer needed for redirect
        }

        mysqli_commit($con);
        $_SESSION['success_message'] = "YAY!! Your order has been placed successfully from your cart!";
        // Redirect to success.php, passing the order_group_id for cart checkouts
        if ($order_group_id) { // Check if order_group_id was generated (should always be if cart_items_to_process was not empty)
            header('location: success.php?order_group_id=' . $order_group_id . '&source=cart_checkout');
        } else {
            // Fallback if somehow no items were processed, though cart_items_to_process check should prevent this
            // Or if order_group_id failed to generate, which is unlikely with uniqid()
            $_SESSION['error_message'] = 'There was an issue finalizing your cart order. Please try again or contact support.';
            header('location: cart.php'); 
        }
        exit();

    } else {
        // --- DIRECT BUY (SINGLE ITEM) LOGIC (Existing logic slightly adapted) ---
        $product_id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $price_at_purchase = filter_input(INPUT_POST, 'price_at_purchase', FILTER_VALIDATE_FLOAT);
        $quantity_ordered_direct = filter_input(INPUT_POST, 'quantity_ordered', FILTER_VALIDATE_INT); // From checkout.php for direct buy

        if (!$product_id || !$price_at_purchase || !$quantity_ordered_direct) {
            throw new Exception("Missing product information for direct buy.");
        }
        if ($quantity_ordered_direct <=0) $quantity_ordered_direct = 1; // Ensure positive quantity

        // Fetch product details and lock row
        $stmt_item = mysqli_prepare($con, "SELECT name, price, stock_quantity FROM items WHERE id = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt_item, "i", $product_id);
        mysqli_stmt_execute($stmt_item);
        $result_item = mysqli_stmt_get_result($stmt_item);
        $product = mysqli_fetch_assoc($result_item);
        mysqli_stmt_close($stmt_item);

        if (!$product) {
            throw new Exception("Product not found.");
        }

        // Optional: Verify price_at_purchase against current price for direct buy
        if (abs(floatval($product['price']) - floatval($price_at_purchase)) > 0.01) { // Allow for small float discrepancies
            $price_at_purchase = floatval($product['price']); // Use current price if different
        }

        if ($product['stock_quantity'] < $quantity_ordered_direct) {
            throw new Exception("Sorry, '" . htmlspecialchars($product['name']) . "' is out of stock for the quantity requested.");
        }

        $status = 'Confirmed'; 
        $payment_status = ($payment_method === 'COD') ? 'Pending' : 'Pending';
        $order_date = date('Y-m-d H:i:s');
        $tracking_number = strtoupper('PHLAB' . uniqid() . 'D' . $product_id); // 'D' for Direct
        $estimated_delivery_date = date('Y-m-d', strtotime('+7 days'));

        $insert_query = "INSERT INTO user_item (
                            user_id, item_id, quantity_ordered, price_at_purchase, status, order_date, 
                            tracking_number, estimated_delivery_date, 
                            delivery_name, delivery_contact, delivery_address_line1, delivery_address_line2, 
                            delivery_city, delivery_state, delivery_zip_code, delivery_country, 
                            payment_method, payment_status
                        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt_insert_order = mysqli_prepare($con, $insert_query);
        mysqli_stmt_bind_param($stmt_insert_order, "iiidssssssssssssss", 
            $user_id, $product_id, $quantity_ordered_direct, $price_at_purchase, $status, $order_date,
            $tracking_number, $estimated_delivery_date,
            $delivery_name, $delivery_contact, $delivery_address_line1, $delivery_address_line2,
            $delivery_city, $delivery_state, $delivery_zip_code, $delivery_country,
            $payment_method, $payment_status
        );

        if (!mysqli_stmt_execute($stmt_insert_order)) {
            throw new Exception("Error placing direct order: " . mysqli_stmt_error($stmt_insert_order));
        }
        $new_order_id = mysqli_insert_id($con);
        // For direct buy, also set an order_group_id (can be based on the new_order_id itself or a new unique one)
        $direct_order_group_id = 'DIRECT_' . $new_order_id; // Example: Group ID for direct buy
        $stmt_update_direct_group = mysqli_prepare($con, "UPDATE user_item SET order_group_id = ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_update_direct_group, "si", $direct_order_group_id, $new_order_id);
        mysqli_stmt_execute($stmt_update_direct_group);
        mysqli_stmt_close($stmt_update_direct_group);

        mysqli_stmt_close($stmt_insert_order);

        $stmt_update_stock = mysqli_prepare($con, "UPDATE items SET stock_quantity = stock_quantity - ? WHERE id = ?");
        mysqli_stmt_bind_param($stmt_update_stock, "ii", $quantity_ordered_direct, $product_id);
        if (!mysqli_stmt_execute($stmt_update_stock)) {
            throw new Exception("Critical Error: Could not update stock for direct order. " . mysqli_stmt_error($stmt_update_stock));
        }
        mysqli_stmt_close($stmt_update_stock);

        mysqli_commit($con);
        $_SESSION['success_message'] = "YAY!! Your order for '" . htmlspecialchars($product['name']) . "' is confirmed!";
        // Redirect direct buy with its own order_group_id (or the single order_id if success.php is adapted for both)
        // For consistency, let's use order_group_id for direct buy as well.
        header('location: success.php?order_group_id=' . $direct_order_group_id . '&source=direct_buy'); // Added source for direct buy too
        exit();
    }

} catch (Exception $e) {
    mysqli_rollback($con);
    $_SESSION['error_message'] = "Order Placement Failed: " . $e->getMessage();
    
    $redirect_url = 'checkout.php'; // Default redirect
    if ($checkout_source == 'cart') {
        $redirect_url = 'cart.php'; // If cart error, go back to cart
    } elseif (isset($_POST['product_id'])) {
        $redirect_url = 'checkout.php?id=' . intval($_POST['product_id']);
        if (strpos($e->getMessage(), 'out of stock') !== false || strpos($e->getMessage(), 'Product not found') !== false) {
            $redirect_url = 'product_detail.php?id=' . intval($_POST['product_id']);
        }
    }
    header('location: ' . $redirect_url);
    exit();
}
?>
