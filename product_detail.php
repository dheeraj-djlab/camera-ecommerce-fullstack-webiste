<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details | Photo-Lab Store</title>
    <!-- Bootstrap Core CSS -->
    <link href="bootstrap.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="bootstrap.min.js"></script>
</head>
<body class="dark-theme">
<?php
require("common.php"); // Handles DB connection ($con) and session_start()
// It's good practice to also include check-if-added.php if its functions are directly used here
// However, if check_if_added_to_cart() is loaded via common.php or another include in header.php, this might be okay.
// For now, let's assume check_if_added is available.

$product = null;
$reviews = [];
$product_id = null;

// Check if product ID is set and is numeric
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $product_id = intval($_GET['id']);

    // Fetch product details from the database
    $stmt = mysqli_prepare($con, "SELECT id, name, price, image_path, description, specs, stock_quantity FROM items WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $product_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        $product = $row;
        // Rename 'image_filename' to 'image' to match existing template expectations if needed, or update template.
        // For now, let's assume the template will be updated or can use $product['image_filename']
        // $product['image'] = $product['image_filename']; // Example if template uses 'image'

        // Fetch approved reviews for this product
        $review_stmt = mysqli_prepare($con, "SELECT reviewer_name, rating, review_text, review_date FROM product_reviews WHERE item_id = ? AND status = 'approved' ORDER BY review_date DESC");
        mysqli_stmt_bind_param($review_stmt, "i", $product_id);
        mysqli_stmt_execute($review_stmt);
        $review_result = mysqli_stmt_get_result($review_stmt);
        while ($review_row = mysqli_fetch_assoc($review_result)) {
            $reviews[] = $review_row;
        }
        mysqli_stmt_close($review_stmt);
    } else {
        // Product not found
        $product = null; // Ensure product is null if not found
    }
    mysqli_stmt_close($stmt);
} else {
    // No ID or invalid ID, prepare to redirect or show error
    // This will be handled further down if $product remains null
}

// If product is not found after DB check, redirect or show error
if (!$product) {
    header('location: products.php'); // Or a 404 page
    exit;
}

// The hardcoded $products_data array should be removed or commented out later.
// For now, the script will prioritize DB data.

/*
    // Placeholder product data - In a real application, fetch this from your database
    $products_data = [
        1 => ['name' => 'Cannon EOS', 'price' => '36000.00', 'image' => '2.jpg', 'description' => 'High-quality DSLR for stunning photography.', 'specs' => '24.1MP APS-C CMOS Sensor, DIGIC 8 Image Processor, 4K Video Recording.', 'reviews' => [['user' => 'Amit S.', 'rating' => 5, 'comment' => 'Amazing camera, great value!'], ['user' => 'Priya K.', 'rating' => 4, 'comment' => 'Good features, a bit bulky.']]],
        // ... other hardcoded products ...
        12 => ['name' => 'Holy Stone HS720E', 'price' => '130000.00', 'image' => 'shirt.jpg', 'description' => 'GPS drone with 4K EIS camera for adults.', 'specs' => '4K EIS Anti-Shake Camera, GPS Auto Return, Brushless Motors.', 'reviews' => []]
    ];

    if (array_key_exists($product_id, $products_data)) {
        $product_details_from_array = $products_data[$product_id]; // Keep separate from $product from DB
        // If reviews are also in this array and you want to merge or use them as fallback:
        // $reviews_from_array = $product_details_from_array['reviews'];
    } else {
        // Product not found in array, this case is handled by DB check now
    }
*/

// Include header
require("header.php"); // Corrected path
?>

    <div class="container product-detail-page" style="margin-top: 80px; margin-bottom: 50px;">
        <?php 
        // Display success or error messages from session
        if (isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success_message']) . '</div>';
            unset($_SESSION['success_message']); // Clear message after displaying
        }
        if (isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error_message']) . '</div>';
            unset($_SESSION['error_message']); // Clear message after displaying
        }
        ?>
        <div class="row">
            <div class="col-md-6 product-detail-image-container">
                <img src="<?php echo htmlspecialchars($product['image_path']); // Use image_path from DB ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="img-responsive product-detail-image">
            </div>
            <div class="col-md-6 product-detail-info">
                <h2 class="product-detail-title"><?php echo htmlspecialchars($product['name']); ?></h2>
                
                <div class="product-ratings">
                    <!-- Average rating display can be calculated from $reviews if needed -->
                    <!-- For now, let's display number of fetched reviews -->
                    <?php 
                    $total_rating = 0;
                    $num_reviews = count($reviews);
                    if ($num_reviews > 0) {
                        foreach ($reviews as $r) { $total_rating += $r['rating']; }
                        $average_rating = round($total_rating / $num_reviews);
                        for ($i = 0; $i < 5; $i++) {
                            echo '<span class="glyphicon ' . (($i < $average_rating) ? 'glyphicon-star' : 'glyphicon-star-empty') . '"></span>';
                        }
                    } else {
                        for ($i = 0; $i < 5; $i++) { echo '<span class="glyphicon glyphicon-star-empty"></span>'; }
                    }
                    ?>
                    <span>(<?php echo $num_reviews; ?> review<?php echo ($num_reviews !== 1 ? 's' : ''); ?>)</span>
                </div>

                <p class="product-detail-price">Price: Rs. <?php echo number_format($product['price'], 2); ?></p>
                
                <p class="product-detail-description"><?php echo htmlspecialchars($product['description']); ?></p>

                <!-- Stock Display -->
                <div class="product-stock-info mb-3">
                    <?php 
                    if ($product['stock_quantity'] > 0) {
                        echo '<p class="text-success font-weight-bold">In Stock: ' . $product['stock_quantity'] . ' units</p>';
                        if ($product['stock_quantity'] < 5) { // Optional: Low stock warning
                            echo '<p class="text-warning font-weight-bold">Low Stock!</p>';
                        }
                    } else {
                        echo '<p class="text-danger font-weight-bold">Out of Stock</p>';
                    }
                    ?>
                </div>

                <div class="product-actions">
                    <?php if (!isset($_SESSION['email'])) { ?>
                        <a href="login.php" role="button" class="btn btn-premium-action btn-lg">Login to Buy</a>
                        <?php if ($product['stock_quantity'] <= 0): ?>
                            <p class="text-danger font-weight-bold mt-2">This item is currently out of stock.</p>
                        <?php endif; ?>
                    <?php } else {
                        // User is logged in
                        if ($product['stock_quantity'] > 0) {
                            // Quantity Selector -->
                            ?><div class="form-group quantity-selector-group" style="margin-bottom: 15px; display: flex; align-items: center; max-width: 150px;">
                                <label for="quantity-<?php echo $product['id']; ?>" class="sr-only">Quantity:</label>
                                <button type="button" class="btn btn-default btn-sm quantity-minus" style="margin-right: 5px;" aria-label="Decrease quantity">
                                    <span class="glyphicon glyphicon-minus"></span>
                                </button>
                                <input type="number" id="quantity-<?php echo $product['id']; ?>" name="quantity" class="form-control text-center quantity-input" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" style="width: 60px; height: 34px;" readonly aria-live="polite">
                                <button type="button" class="btn btn-default btn-sm quantity-plus" style="margin-left: 5px;" aria-label="Increase quantity">
                                    <span class="glyphicon glyphicon-plus"></span>
                                </button>
                            </div><?php
                            // End Quantity Selector

                            // Ensure check_if_added_to_cart function is available
                            if (function_exists('check_if_added_to_cart') && check_if_added_to_cart($product['id'])) {
                                echo '<a href="#" class="btn btn-premium-added btn-lg mr-2" disabled>Added to Cart</a>';
                            } else {
                                echo '<a href="cart-add.php?id=' . $product['id'] . '&quantity=1" name="add" value="add" class="btn btn-premium-action btn-lg mr-2 add-to-cart-btn">Add to Cart</a>';
                            }
                            // Updated Buy Now button link with class and initial quantity
                            echo ' <a href="checkout.php?id=' . $product['id'] . '&quantity=1" name="buy" class="btn btn-success btn-lg btn-buy-now buy-now-btn">Buy Now</a>'; 
                        } else {
                            // Out of stock, disable buttons for logged-in user
                            echo '<a href="#" class="btn btn-premium-action btn-lg mr-2" disabled>Add to Cart</a>';
                            echo ' <a href="#" class="btn btn-success btn-lg btn-buy-now" disabled>Buy Now</a>';
                            // Message already shown by stock display, but can be repeated if desired
                        }
                    } ?>
                </div>
            </div>
        </div>

        <div class="row product-more-info">
            <div class="col-xs-12">
                <h3>Detailed Specifications</h3>
                <p><?php echo nl2br(htmlspecialchars($product['specs'])); ?></p>
            </div>
        </div>

        <div class="row product-reviews-section">
            <div class="col-xs-12">
                <h3>Customer Reviews</h3>
                <?php if (!empty($reviews)):
                    foreach ($reviews as $review):
                ?>
                        <div class="review" style="margin-bottom: 20px; padding-bottom: 10px; border-bottom: 1px solid #444;">
                            <strong><?php echo htmlspecialchars($review['reviewer_name']); ?></strong>
                            <span class="review-rating" style="margin-left: 10px; color: #f0ad4e;">
                                <?php for ($i = 0; $i < 5; $i++): ?>
                                    <span class="glyphicon <?php echo ($i < $review['rating']) ? 'glyphicon-star' : 'glyphicon-star-empty'; ?>"></span>
                                <?php endfor; ?>
                            </span>
                            <small class="text-muted" style="margin-left: 10px;"><?php echo date('M j, Y', strtotime($review['review_date'])); ?></small>
                            <p style="margin-top: 5px;"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                        </div>
                    <?php 
                    endforeach;
                else: 
                ?>
                    <p>No approved reviews yet for this product.</p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Review Submission Form - Placed after displaying reviews -->
        <div class="row product-review-submission-section" style="margin-top: 30px;">
            <div class="col-xs-12">
                <h3>Leave a Review</h3>
                <?php if (isset($_SESSION['email'])): ?>
                    <form action="submit_review.php" method="POST">
                        <input type="hidden" name="item_id" value="<?php echo $product_id; ?>">
                        <div class="form-group">
                            <label for="reviewer_name">Name:</label>
                            <input type="text" class="form-control" id="reviewer_name" name="reviewer_name" value="<?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : ''; ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating:</label>
                            <select class="form-control" id="rating" name="rating" required>
                                <option value="5">5 Stars (Excellent)</option>
                                <option value="4">4 Stars (Good)</option>
                                <option value="3">3 Stars (Average)</option>
                                <option value="2">2 Stars (Fair)</option>
                                <option value="1">1 Star (Poor)</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="review_text">Review:</label>
                            <textarea class="form-control" id="review_text" name="review_text" rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit Review</button>
                    </form>
                <?php else: ?>
                    <p>Please <a href="login.php?redirect=product_detail.php?id=<?php echo $product_id; ?>">login</a> to leave a review.</p>
                <?php endif; ?>
            </div>
        </div>

    </div> <!-- /container -->

<?php require("footer.php"); // Assuming footer.php is standard and does not close body itself ?>

<script>
$(document).ready(function() {
    const stockQuantity = parseInt("<?php echo isset($product['stock_quantity']) ? $product['stock_quantity'] : 0; ?>");
    const productId = "<?php echo isset($product['id']) ? $product['id'] : null; ?>";
    
    if (productId && stockQuantity > 0) {
        const quantityInput = $('#quantity-' + productId); // More specific selector
        // Selectors for buttons, assuming they are unique enough or within a specific context not defined here
        const addToCartBtn = $('a.add-to-cart-btn[href*="cart-add.php?id=' + productId + '"]');
        const buyNowBtn = $('a.buy-now-btn[href*="checkout.php?id=' + productId + '"]');

        function updateButtonLinks(quantity) {
            if (addToCartBtn.length && !addToCartBtn.is(':disabled')) {
                let cartHrefBase = "cart-add.php?id=" + productId;
                addToCartBtn.attr('href', cartHrefBase + '&quantity=' + quantity);
            }
            if (buyNowBtn.length && !buyNowBtn.is(':disabled')) {
                let buyNowHrefBase = "checkout.php?id=" + productId;
                buyNowBtn.attr('href', buyNowHrefBase + '&quantity=' + quantity);
            }
        }

        // Initialize links with default quantity from input (should be 1)
        if (quantityInput.length) {
             updateButtonLinks(parseInt(quantityInput.val()));
        }

        $('.quantity-plus').on('click', function() {
            let currentVal = parseInt(quantityInput.val());
            if (currentVal < stockQuantity) {
                quantityInput.val(currentVal + 1);
                updateButtonLinks(currentVal + 1);
            }
        });

        $('.quantity-minus').on('click', function() {
            let currentVal = parseInt(quantityInput.val());
            if (currentVal > 1) {
                quantityInput.val(currentVal - 1);
                updateButtonLinks(currentVal - 1);
            }
        });
    }
});
</script>

</body>
</html>
