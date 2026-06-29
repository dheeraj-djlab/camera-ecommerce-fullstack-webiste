
<?php
// Establish the connection to the database and start the session
require("common.php"); // This should handle session_start() and DB connection ($con)
include 'check-if-added.php'; // Include for cart functionality

$search_query_raw = ''; // To store the user's original search term
$search_results_found = false;
$items_found = []; // To store the names of found items

if (isset($_GET['query']) && !empty(trim($_GET['query']))) {
    $search_query_raw = trim($_GET['query']);
    // Sanitize the search query to prevent SQL injection
    $search_query_safe = mysqli_real_escape_string($con, $search_query_raw);

    // Construct the SQL query - searching in 'name' and fetching necessary columns
    $query = "SELECT id, name, price, image_path FROM items WHERE name LIKE '%$search_query_safe%'";
    
    $result = mysqli_query($con, $query) or die(mysqli_error($con));
    
    if (mysqli_num_rows($result) > 0) {
        $search_results_found = true;
        while ($row = mysqli_fetch_assoc($result)) {
            $items_found[] = $row; // Store the whole row or just $row['name']
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results for "<?php echo htmlspecialchars($search_query_raw); ?>" | Photo-Lab Store</title>
    <!-- Bootstrap Core CSS -->
    <link href="bootstrap.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="bootstrap.min.js"></script>
    <style>
        .search-results-content {
            min-height: 60vh;
            padding: 20px 0;
        }
        /* Styles for product cards are in style.css (.premium-product-card-dark) */
        /* Old search item specific styles removed as they are superseded by product card styles */

        .row.text-center {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-start; /* Align items to the start */
        }
        .col-md-3.col-sm-6.home-feature {
            margin-bottom: 30px; /* Add some space between rows of cards */
            padding-left: 15px; /* Ensure consistent padding with products.php */
            padding-right: 15px; /* Ensure consistent padding with products.php */
        }
    </style>
</head>
<body class="dark-theme">

    <?php include 'header.php'; ?>

    <div class="container" id="content">
        <div class="search-results-content">
            <h1>Search Results</h1>

            <?php if (!empty($search_query_raw)): ?>
                <p class="lead">You searched for: <strong><?php echo htmlspecialchars($search_query_raw); ?></strong></p>
                <hr>
                <?php if ($search_results_found): ?>
                    <p>Items found:</p>
                    <div class="row text-center">
                        <?php foreach ($items_found as $item): ?>
                            <div class="col-md-3 col-sm-6 home-feature">
                                <div class="thumbnail premium-product-card-dark">
                                    <img src="<?php echo htmlspecialchars($item['image_path']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="premium-product-image">
                                    <div class="caption">
                                        <h3 class="premium-product-title"><?php echo htmlspecialchars($item['name']); ?></h3>
                                        <p class="premium-product-price">Price: Rs. <?php echo number_format($item['price'], 2); ?></p>
                                        <?php if (!isset($_SESSION['email'])) { ?>
                                            <p><a href="login.php" role="button" class="btn btn-premium-action btn-block">Buy Now</a></p>
                                        <?php } else { //We have a session ongoing
                                            // Check if this item is already in the cart
                                            if (check_if_added_to_cart($item['id'])) { //This is same as if(check_if_added_to_cart != 0)
                                                echo '<a href="#" class="btn btn-block btn-success" disabled>Added to cart</a>';
                                            } else {
                                                ?>
                                                <a href="cart-add.php?id=<?php echo $item['id']; ?>" name="add" value="add" class="btn btn-block btn-premium-action">Add to cart</a>
                                                <?php
                                            }
                                        }
                                        ?>
                                        <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="btn btn-block btn-default btn-premium-detail">View Details</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="alert alert-warning">No products found matching your search criteria "<strong><?php echo htmlspecialchars($search_query_raw); ?></strong>".</p>
                    <p>Please try a different search term or <a href="products.php">browse all products</a>.</p>
                <?php endif; ?>
            <?php else: ?>
                <p class="lead">Please enter a search term in the bar above to find products.</p>
            <?php endif; ?>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>