<?php
require("common.php"); // Includes session_start() and $con for DB connection

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    $_SESSION['error_message'] = "You must be logged in to submit a review.";
    // Try to redirect back to the product page if item_id is available, otherwise to login
    if (isset($_POST['item_id'])) {
        header('location: product_detail.php?id=' . intval($_POST['item_id']));
    } else {
        header('location: login.php');
    }
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Sanitize and retrieve form data
    $item_id = isset($_POST['item_id']) ? intval($_POST['item_id']) : null;
    $reviewer_name = isset($_POST['reviewer_name']) ? mysqli_real_escape_string($con, trim($_POST['reviewer_name'])) : null;
    $rating = isset($_POST['rating']) ? intval($_POST['rating']) : null;
    $review_text = isset($_POST['review_text']) ? mysqli_real_escape_string($con, trim($_POST['review_text'])) : null;
    
    // Retrieve user_id from session if available (assuming it's stored as 'user_id')
    $user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

    // Basic validation
    if (empty($item_id) || empty($reviewer_name) || empty($rating) || empty($review_text)) {
        $_SESSION['error_message'] = "All fields are required to submit a review.";
        header('location: product_detail.php?id=' . $item_id);
        exit;
    }

    if ($rating < 1 || $rating > 5) {
        $_SESSION['error_message'] = "Invalid rating value.";
        header('location: product_detail.php?id=' . $item_id);
        exit;
    }

    // Check if product exists (optional, but good practice)
    $check_item_stmt = mysqli_prepare($con, "SELECT id FROM items WHERE id = ?");
    mysqli_stmt_bind_param($check_item_stmt, "i", $item_id);
    mysqli_stmt_execute($check_item_stmt);
    mysqli_stmt_store_result($check_item_stmt);
    if (mysqli_stmt_num_rows($check_item_stmt) == 0) {
        $_SESSION['error_message'] = "Product not found.";
        header('location: products.php'); // Redirect to products page if item is invalid
        exit;
    }
    mysqli_stmt_close($check_item_stmt);

    // Insert the review into the database with 'pending' status
    // The 'review_date' will be set automatically by the database (DEFAULT CURRENT_TIMESTAMP)
    $insert_stmt = mysqli_prepare($con, "INSERT INTO product_reviews (item_id, user_id, reviewer_name, rating, review_text, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    mysqli_stmt_bind_param($insert_stmt, "iisss", $item_id, $user_id, $reviewer_name, $rating, $review_text);

    if (mysqli_stmt_execute($insert_stmt)) {
        $_SESSION['success_message'] = "Your review has been submitted and is awaiting approval.";
    } else {
        // Log detailed error: error_log("Review submission failed: " . mysqli_stmt_error($insert_stmt));
        $_SESSION['error_message'] = "Failed to submit your review. Please try again. Error: " . mysqli_stmt_error($insert_stmt); // Potentially too much detail for user
        // $_SESSION['error_message'] = "Failed to submit your review. Please try again."; // Simpler message
    }
    mysqli_stmt_close($insert_stmt);

    // Redirect back to the product detail page
    header('location: product_detail.php?id=' . $item_id);
    exit;

} else {
    // Not a POST request, redirect to home or products page
    header('location: index.php');
    exit;
}

?>
