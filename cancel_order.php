<?php
require("common.php");

// Ensure user is logged in
if (!isset($_SESSION['email'])) {
    header('location: index.php');
    exit();
}
$user_id = (int)$_SESSION['user_id'];

// Check if order_id is provided and is an integer
if (!isset($_GET['order_id']) || !filter_var($_GET['order_id'], FILTER_VALIDATE_INT)) {
    $_SESSION['error_message'] = "Invalid order ID specified.";
    header('location: orderhistory.php');
    exit();
}
$order_id = (int)$_GET['order_id'];

// Start transaction
mysqli_begin_transaction($con);

try {
    // 1. Fetch the order to ensure it belongs to the user and is cancellable
    $query_select_order = "SELECT item_id, quantity_ordered, status FROM user_item WHERE id = ? AND user_id = ? FOR UPDATE";
    $stmt_select_order = mysqli_prepare($con, $query_select_order);
    mysqli_stmt_bind_param($stmt_select_order, "ii", $order_id, $user_id);
    mysqli_stmt_execute($stmt_select_order);
    $result_order = mysqli_stmt_get_result($stmt_select_order);
    $order = mysqli_fetch_assoc($result_order);

    if (!$order) {
        throw new Exception("Order not found or you do not have permission to cancel it.");
    }

    // Check if the order status allows cancellation
    $cancellable_statuses = ['Pending', 'Processing', 'Confirmed'];
    if (!in_array($order['status'], $cancellable_statuses)) {
        throw new Exception("This order cannot be cancelled as it is already " . htmlspecialchars($order['status']) . ".");
    }

    $item_id = (int)$order['item_id'];
    $quantity_ordered = (int)$order['quantity_ordered'];

    // 2. Update the order status to 'Cancelled'
    $query_update_status = "UPDATE user_item SET status = 'Cancelled' WHERE id = ? AND user_id = ?";
    $stmt_update_status = mysqli_prepare($con, $query_update_status);
    mysqli_stmt_bind_param($stmt_update_status, "ii", $order_id, $user_id);
    if (!mysqli_stmt_execute($stmt_update_status)) {
        throw new Exception("Failed to update order status: " . mysqli_stmt_error($stmt_update_status));
    }
    mysqli_stmt_close($stmt_update_status);

    // 3. Restock the item quantity
    $query_restock_item = "UPDATE items SET stock_quantity = stock_quantity + ? WHERE id = ?";
    $stmt_restock_item = mysqli_prepare($con, $query_restock_item);
    mysqli_stmt_bind_param($stmt_restock_item, "ii", $quantity_ordered, $item_id);
    if (!mysqli_stmt_execute($stmt_restock_item)) {
        throw new Exception("Failed to restock item: " . mysqli_stmt_error($stmt_restock_item));
    }
    mysqli_stmt_close($stmt_restock_item);

    // If all good, commit the transaction
    mysqli_commit($con);
    $_SESSION['success_message'] = "Order #" . $order_id . " has been successfully cancelled.";

} catch (Exception $e) {
    mysqli_rollback($con); // Rollback on any error
    $_SESSION['error_message'] = "Cancellation failed: " . $e->getMessage();
}

// Redirect back to order history
header('location: orderhistory.php');
exit();

?>
