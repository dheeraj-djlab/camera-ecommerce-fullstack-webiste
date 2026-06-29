<?php
require_once("common.php");

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

// 2. Get and validate product_id
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid product specified.";
    header('location: products.php'); // Or a more general error page
    exit();
}
$item_id = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Additional check: Verify user_id from session actually exists in users table
$check_user_stmt = mysqli_prepare($con, "SELECT id FROM users WHERE id = ?");
mysqli_stmt_bind_param($check_user_stmt, "i", $user_id);
mysqli_stmt_execute($check_user_stmt);
$check_user_result = mysqli_stmt_get_result($check_user_stmt);
if (mysqli_num_rows($check_user_result) == 0) {
    mysqli_stmt_close($check_user_stmt);
    // User ID from session does not exist in users table.
    $_SESSION['error_message'] = "Your session is invalid or your account may no longer exist. Please log in again.";
    // Unset potentially problematic session variables
    unset($_SESSION['user_id']);
    unset($_SESSION['email']);
    // Add any other user-specific session variables that should be cleared
    // unset($_SESSION['name']); 
    // unset($_SESSION['is_admin']); // if you have this and it's tied to the user session
    header('location: login.php');
    exit();
}
mysqli_stmt_close($check_user_stmt);

// Start transaction
mysqli_begin_transaction($con);

try {
    // 3. Fetch product details (price and quantity)
    $stmt_item = mysqli_prepare($con, "SELECT name, price, stock_quantity FROM items WHERE id = ? FOR UPDATE"); // FOR UPDATE locks the row
    mysqli_stmt_bind_param($stmt_item, "i", $item_id);
    mysqli_stmt_execute($stmt_item);
    $result_item = mysqli_stmt_get_result($stmt_item);
    $product = mysqli_fetch_assoc($result_item);
    mysqli_stmt_close($stmt_item);

    if (!$product) {
        throw new Exception("Product not found.");
    }

    // 4. Check if product is in stock
    if ($product['stock_quantity'] <= 0) {
        throw new Exception("Sorry, '" . htmlspecialchars($product['name']) . "' is out of stock.");
    }

    // 5. If in stock, proceed with order
    $price_at_purchase = $product['price'];
    $quantity_ordered = 1; // Direct buy implies quantity of 1 for this item
    $status = 'Processing';
    $order_date = date('Y-m-d H:i:s');
    $tracking_number = "PHLAB" . $user_id . "I" . $item_id . "T" . substr(microtime(true) * 10000, -4);
    $estimated_delivery_date = date('Y-m-d', strtotime('+7 days'));

    // Insert into user_item table
    $stmt_insert_order = mysqli_prepare($con, "INSERT INTO user_item (user_id, item_id, status, price_at_purchase, quantity_ordered, order_date, tracking_number, estimated_delivery_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt_insert_order, "iisdisss", $user_id, $item_id, $status, $price_at_purchase, $quantity_ordered, $order_date, $tracking_number, $estimated_delivery_date);
    if (!mysqli_stmt_execute($stmt_insert_order)) {
        throw new Exception("Error placing order: " . mysqli_stmt_error($stmt_insert_order));
    }
    $order_id = mysqli_insert_id($con); // Get the ID of the newly inserted order
    mysqli_stmt_close($stmt_insert_order);

    // Decrement product quantity in items table
    $stmt_update_stock = mysqli_prepare($con, "UPDATE items SET stock_quantity = stock_quantity - ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt_update_stock, "ii", $quantity_ordered, $item_id);
    if (!mysqli_stmt_execute($stmt_update_stock)) {
        throw new Exception("Error updating stock: " . mysqli_stmt_error($stmt_update_stock));
    }
    mysqli_stmt_close($stmt_update_stock);

    // Commit transaction
    mysqli_commit($con);

    // 6. Redirect to success page
    // Pass the actual order_id or the item_id as 'itemsid' for success.php
    // success.php seems to expect 'itemsid' as a comma-separated list of item_ids.
    $_SESSION['success_message'] = "YAY!! Your order for '" . htmlspecialchars($product['name']) . "' is confirmed and being processed. Thank you for shopping with us.";
    header('location: success.php?itemsid=' . $item_id . '&direct_buy=true'); // Added direct_buy flag for clarity if needed by success.php
    exit();

} catch (Exception $e) {
    // Rollback transaction on error
    mysqli_rollback($con);
    $_SESSION['error_message'] = $e->getMessage();
    header('location: product_detail.php?id=' . $item_id);
    exit();
}

?>
