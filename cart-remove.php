<?php

require("common.php");

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $user_item_id_to_remove = $_GET['id']; 
    
    if (!isset($_SESSION['user_id'])) {
        // Should not happen if cart.php requires login, but as a safeguard:
        $_SESSION['error_message'] = "Please login to modify your cart.";
        header('location: login.php');
        exit();
    }
    $user_id = $_SESSION['user_id'];
    
    // Delete the row from user_item table where id (user_item.id) and user_id match,
    // and status is 'In Cart'.
    $query = "DELETE FROM user_item WHERE id = ? AND user_id = ? AND status = 'In Cart'";
    $stmt = mysqli_prepare($con, $query);
    
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "ii", $user_item_id_to_remove, $user_id);
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $_SESSION['success_message'] = "Item removed from cart successfully.";
            } else {
                $_SESSION['info_message'] = "Item was not found in your cart or could not be removed.";
            }
        } else {
            error_log("Cart Remove Execute Error: " . mysqli_stmt_error($stmt) . " for user_item_id: " . $user_item_id_to_remove . ", user_id: " . $user_id);
            $_SESSION['error_message'] = "Failed to remove item from cart. Please try again.";
        }
        mysqli_stmt_close($stmt);
    } else {
        error_log("Cart Remove Prepare Error: " . mysqli_error($con));
        $_SESSION['error_message'] = "An error occurred. Please try again later.";
    }
    
    header("location: cart.php");
    exit();
} else {
    $_SESSION['error_message'] = "Invalid request to remove item.";
    header("location: cart.php");
    exit();
}
?>