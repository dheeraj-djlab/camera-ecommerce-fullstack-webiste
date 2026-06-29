<?php
require("common.php"); // Includes session_start() and $con

header('Content-Type: application/json');

$response = [
    'success' => false,
    'message' => 'An unknown error occurred.',
    'updated_quantity_in_cart' => 0,
    'new_item_subtotal' => 0,
    'new_grand_total' => 0,
    'stock_available' => 0,
    'quantity_adjusted_due_to_stock' => false
];

if (!isset($_SESSION['user_id'])) {
    $response['message'] = 'User not logged in.';
    echo json_encode($response);
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['user_item_id']) || !isset($_POST['item_id']) || !isset($_POST['new_quantity'])) {
    $response['message'] = 'Invalid request.';
    echo json_encode($response);
    exit();
}

$user_item_id = filter_input(INPUT_POST, 'user_item_id', FILTER_VALIDATE_INT);
$item_id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
$new_quantity = filter_input(INPUT_POST, 'new_quantity', FILTER_VALIDATE_INT);

if (!$user_item_id || !$item_id || $new_quantity === false) { // new_quantity can be 0 if invalid, so check explicitly for false
    $response['message'] = 'Invalid input parameters.';
    echo json_encode($response);
    exit();
}

if ($new_quantity < 1) {
    // Or handle removal if new_quantity is 0, for now, enforce minimum 1
    // $response['message'] = 'Quantity cannot be less than 1. To remove an item, use the remove button.';
    // $new_quantity = 1; // Or fetch current quantity and don't change
    // For now, we will proceed with 1 if less than 1 is sent, but client-side should prevent this.
    $new_quantity = 1;
}

mysqli_begin_transaction($con);

try {
    // 1. Fetch item details and current stock
    $query_item = "SELECT price, stock_quantity FROM items WHERE id = ?";
    $stmt_item = mysqli_prepare($con, $query_item);
    mysqli_stmt_bind_param($stmt_item, "i", $item_id);
    mysqli_stmt_execute($stmt_item);
    $result_item = mysqli_stmt_get_result($stmt_item);
    $item_details = mysqli_fetch_assoc($result_item);
    mysqli_stmt_close($stmt_item);

    if (!$item_details) {
        throw new Exception('Item not found.');
    }

    $item_price = $item_details['price'];
    $current_stock = $item_details['stock_quantity'];
    $response['stock_available'] = $current_stock; // Send current stock back

    // 2. Check if requested quantity exceeds stock
    if ($new_quantity > $current_stock) {
        $new_quantity = $current_stock; // Adjust to max available stock
        $response['message'] = 'Quantity adjusted to available stock.';
        $response['quantity_adjusted_due_to_stock'] = true;
    }
    
    if ($new_quantity <= 0 && $current_stock <=0) { // If trying to set to 0 and stock is 0, keep it 0 or 1. Let's set to 0 if stock is 0.
        $new_quantity = 0; // Item is out of stock, effectively can't be in cart with positive quantity
        // This might lead to item removal logic if quantity becomes 0.
        // For now, if stock is 0, quantity in cart for this item will be 0.
        // The cart page might need to handle items with 0 quantity (e.g., show as 'Out of Stock' or offer removal)
    }


    // 3. Update quantity in user_item table
    // If new_quantity becomes 0 (e.g. stock ran out), we could delete the cart item.
    // For now, let's update to 0. The cart display logic might need to handle this.
    // Or, we enforce that quantity must be at least 1 if stock > 0.
    // If stock is 0, and user tries to set quantity, it will be set to 0.
    // If user reduces quantity to 0, it should ideally be removed. For now, we update to 0.
    
    $final_quantity_to_set = $new_quantity;
    if ($current_stock > 0 && $final_quantity_to_set == 0) {
        $final_quantity_to_set = 1; // If there's stock, don't let quantity be 0 from update, must be removed explicitly.
        if (!$response['quantity_adjusted_due_to_stock']) { // Avoid overwriting stock adjustment message
             $response['message'] = 'Quantity cannot be set to 0. Minimum is 1. Use remove button.';
        }
    } else if ($current_stock == 0) {
        $final_quantity_to_set = 0; // If no stock, cart quantity should be 0.
    }


    $query_update_cart = "UPDATE user_item SET quantity_ordered = ? WHERE id = ? AND user_id = ? AND item_id = ? AND status = 'In Cart'";
    $stmt_update_cart = mysqli_prepare($con, $query_update_cart);
    mysqli_stmt_bind_param($stmt_update_cart, "iiii", $final_quantity_to_set, $user_item_id, $user_id, $item_id);
    mysqli_stmt_execute($stmt_update_cart);
    $affected_rows = mysqli_stmt_affected_rows($stmt_update_cart);
    mysqli_stmt_close($stmt_update_cart);

    if ($affected_rows > 0) {
        $response['success'] = true;
        if (!$response['quantity_adjusted_due_to_stock'] && $response['message'] === 'An unknown error occurred.') {
            $response['message'] = 'Cart updated successfully.'; // Default success if no other message set
        }
        $response['updated_quantity_in_cart'] = $final_quantity_to_set;
        $response['new_item_subtotal'] = $item_price * $final_quantity_to_set;

        // 4. Recalculate grand total for the cart
        $query_grand_total = "SELECT SUM(i.price * ui.quantity_ordered) AS grand_total 
                              FROM user_item ui 
                              JOIN items i ON ui.item_id = i.id 
                              WHERE ui.user_id = ? AND ui.status = 'In Cart'";
        $stmt_grand_total = mysqli_prepare($con, $query_grand_total);
        mysqli_stmt_bind_param($stmt_grand_total, "i", $user_id);
        mysqli_stmt_execute($stmt_grand_total);
        $result_grand_total = mysqli_stmt_get_result($stmt_grand_total);
        $grand_total_row = mysqli_fetch_assoc($result_grand_total);
        mysqli_stmt_close($stmt_grand_total);
        
        $response['new_grand_total'] = $grand_total_row['grand_total'] ? $grand_total_row['grand_total'] : 0;
    } else {
        // Fetch current quantity if update failed to provide accurate feedback
        $query_current_qty = "SELECT quantity_ordered FROM user_item WHERE id = ? AND user_id = ?";
        $stmt_curr_qty = mysqli_prepare($con, $query_current_qty);
        mysqli_stmt_bind_param($stmt_curr_qty, "ii", $user_item_id, $user_id);
        mysqli_stmt_execute($stmt_curr_qty);
        $res_curr_qty = mysqli_stmt_get_result($stmt_curr_qty);
        $row_curr_qty = mysqli_fetch_assoc($res_curr_qty);
        mysqli_stmt_close($stmt_curr_qty);
        if ($row_curr_qty) {
            $response['updated_quantity_in_cart'] = $row_curr_qty['quantity_ordered'];
        } else {
             $response['updated_quantity_in_cart'] = $new_quantity; // Fallback
        }
        throw new Exception('Failed to update cart item or item not found in user cart.');
    }

    mysqli_commit($con);

} catch (Exception $e) {
    mysqli_rollback($con);
    $response['success'] = false;
    // If no specific message was set by stock adjustment, use exception message
    if ($response['message'] === 'An unknown error occurred.' || $response['message'] === 'Cart updated successfully.') {
        $response['message'] = $e->getMessage();
    }
    // Ensure updated_quantity_in_cart reflects actual if possible, or passed value as fallback
    if ($response['updated_quantity_in_cart'] == 0 && isset($new_quantity)) {
         $response['updated_quantity_in_cart'] = $new_quantity; // Fallback to what was attempted
    }
}

echo json_encode($response);
?>
