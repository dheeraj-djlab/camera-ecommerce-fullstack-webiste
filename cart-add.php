<?php
require("common.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $item_id = $_GET['id'];
    // Get quantity from GET parameter, default to 1 if not set or invalid
    $quantity_to_add = isset($_GET['quantity']) && is_numeric($_GET['quantity']) && $_GET['quantity'] > 0 ? (int)$_GET['quantity'] : 1;

    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error_message'] = "Please login to add items to your cart.";
        $redirect_url = 'products.php'; 
        if(isset($_SERVER['HTTP_REFERER'])) {
            $current_page_basename = basename($_SERVER['HTTP_REFERER']);
            if ($current_page_basename != 'login.php') {
                $redirect_url = $_SERVER['HTTP_REFERER'];
            } else {
                $redirect_url = 'products.php'; 
            }
        }
        header('location: login.php?redirect=' . urlencode($redirect_url));
        exit();
    }

    $user_id = $_SESSION['user_id'];

    // Defensive check: Ensure the user_id from session actually exists in the users table
    $check_user_stmt = mysqli_prepare($con, "SELECT id FROM users WHERE id = ?");
    mysqli_stmt_bind_param($check_user_stmt, "i", $user_id);
    mysqli_stmt_execute($check_user_stmt);
    mysqli_stmt_store_result($check_user_stmt);

    if (mysqli_stmt_num_rows($check_user_stmt) == 0) {
        mysqli_stmt_close($check_user_stmt);
        session_unset(); 
        session_destroy(); 
        if (session_status() == PHP_SESSION_NONE) { session_start(); }
        $_SESSION['error_message'] = "Your session was invalid or has expired. Please login again.";
        header('location: login.php');
        exit();
    }
    mysqli_stmt_close($check_user_stmt);

    // --- Stock Check --- 
    $stock_check_stmt = mysqli_prepare($con, "SELECT stock_quantity FROM items WHERE id = ?");
    mysqli_stmt_bind_param($stock_check_stmt, "i", $item_id);
    mysqli_stmt_execute($stock_check_stmt);
    $stock_result = mysqli_stmt_get_result($stock_check_stmt);
    $item_stock_data = mysqli_fetch_assoc($stock_result);
    mysqli_stmt_close($stock_check_stmt);

    if (!$item_stock_data) {
        $_SESSION['error_message'] = "Product not found.";
        header('location: products.php');
        exit();
    }

    if ($item_stock_data['stock_quantity'] < $quantity_to_add) {
        $_SESSION['error_message'] = "Not enough stock available. Requested: $quantity_to_add, Available: " . $item_stock_data['stock_quantity'] . ".";
        // Redirect back to the product page or products page
        $redirect_url = 'product_detail.php?id=' . $item_id; // Prefer product page
        if(isset($_SERVER['HTTP_REFERER'])) {
            $current_page_basename = basename($_SERVER['HTTP_REFERER']);
            // Only redirect to http_referer if it's the product detail page itself, otherwise to product page
            if (strpos($_SERVER['HTTP_REFERER'], 'product_detail.php?id=' . $item_id) !== false) {
                 $redirect_url = $_SERVER['HTTP_REFERER'];
            } 
        }
        header('location: ' . $redirect_url);
        exit();
    }
    // --- End Stock Check ---

    // Check if item is already in cart with status 'In Cart'
    $check_cart_stmt = mysqli_prepare($con, "SELECT id, quantity_ordered FROM user_item WHERE user_id = ? AND item_id = ? AND status = 'In Cart'"); 
    mysqli_stmt_bind_param($check_cart_stmt, "ii", $user_id, $item_id);
    mysqli_stmt_execute($check_cart_stmt);
    $cart_result = mysqli_stmt_get_result($check_cart_stmt);
    $existing_cart_item = mysqli_fetch_assoc($cart_result);
    mysqli_stmt_close($check_cart_stmt);

    if ($existing_cart_item) {
        // Item already in cart, update quantity if new total doesn't exceed stock
        $new_quantity = $existing_cart_item['quantity_ordered'] + $quantity_to_add;
        if ($new_quantity > $item_stock_data['stock_quantity']) {
            $_SESSION['error_message'] = "Cannot add $quantity_to_add more. Total quantity ($new_quantity) would exceed stock (" . $item_stock_data['stock_quantity'] . "). You have " . $existing_cart_item['quantity_ordered'] . " in cart.";
            $redirect_url = 'product_detail.php?id=' . $item_id;
            header('location: ' . $redirect_url);
            exit();
        }
        $update_stmt = mysqli_prepare($con, "UPDATE user_item SET quantity_ordered = ? WHERE id = ?");
        mysqli_stmt_bind_param($update_stmt, "ii", $new_quantity, $existing_cart_item['id']);
        if (mysqli_stmt_execute($update_stmt)) {
            $_SESSION['success_message'] = "Item quantity updated in your cart.";
        } else {
            $_SESSION['error_message'] = "Failed to update item quantity in cart: " . mysqli_error($con);
        }
        mysqli_stmt_close($update_stmt);
    } else {
        // Item not in cart, insert new record
        $insert_stmt = mysqli_prepare($con, "INSERT INTO `user_item`(`user_id`, `item_id`, `status`, `quantity_ordered`) VALUES(?, ?, 'In Cart', ?)"); 
        mysqli_stmt_bind_param($insert_stmt, "iis", $user_id, $item_id, $quantity_to_add);

        if (mysqli_stmt_execute($insert_stmt)) {
            $_SESSION['success_message'] = "Item successfully added to your cart!";
        } else {
            // Log error: mysqli_stmt_error($insert_stmt)
            $_SESSION['error_message'] = "Failed to add item to cart. Please try again. Error: " . mysqli_error($con); // Show generic error to user
        }
        mysqli_stmt_close($insert_stmt);
    }

    // Redirect back to the page the user came from, or products.php as a fallback
    $redirect_url = 'products.php'; // Default fallback
    if(isset($_SERVER['HTTP_REFERER'])){
        // Prevent redirect loops or unintended redirects
        $current_page_basename = basename($_SERVER['HTTP_REFERER']);
        if ($current_page_basename != 'cart-add.php' && $current_page_basename != 'login.php') {
            $redirect_url = $_SERVER['HTTP_REFERER'];
        }
    }
    header('location: ' . $redirect_url);
    exit();

} else {
    $_SESSION['error_message'] = "Invalid request.";
    header('location: products.php');
    exit();
}
?>