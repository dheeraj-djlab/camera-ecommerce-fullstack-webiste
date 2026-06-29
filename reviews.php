<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Your Review | Photo-Lab Store</title>
    <!-- Bootstrap Core CSS -->
    <link href="bootstrap.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="style.css" rel="stylesheet">
    <!-- jQuery -->
    <script src="jquery.js"></script>
    <!-- Bootstrap Core JavaScript -->
    <script src="bootstrap.min.js"></script>
    <style>
        /* Custom styles for the review form */
        .review-form-container {
            padding: 20px;
            background-color: #333; /* Darker background for the form area */
            border-radius: 8px;
            margin-top: 20px;
            margin-bottom: 20px; /* Added margin to push footer */
        }
        .review-form-container h1 {
            color: #fff;
            margin-bottom: 20px;
        }
        .form-group label {
            color: #ccc; /* Lighter text for labels on dark background */
        }
        .form-control {
            background-color: #444; /* Dark input fields */
            color: #fff;
            border: 1px solid #555;
        }
        .form-control:focus {
            background-color: #555;
            color: #fff;
            border-color: #00bfff; /* Accent color on focus */
            box-shadow: none;
        }
        .btn-submit-review {
            background-color: #00bfff; /* Accent color for submit button */
            border-color: #00bfff;
            color: #fff;
        }
        .btn-submit-review:hover {
            background-color: #009acd;
            border-color: #009acd;
            color: #fff;
        }
        #content{
            min-height: calc(100vh - 120px - 70px); /* Viewport height - header - footer approx heights */
        }
    </style>
</head>
<body class="dark-theme">

    <?php 
    require 'common.php'; // Includes session_start() and DB connection
    include 'header.php'; 
    ?>

    <div class="container" id="content">
        <?php
        // Fetch products for the dropdown
        $products = [];
        $product_query = "SELECT id, name FROM items ORDER BY name ASC";
        $product_result = mysqli_query($con, $product_query) or die(mysqli_error($con));
        while ($row = mysqli_fetch_assoc($product_result)) {
            $products[] = $row;
        }

        $submission_message = '';
        $form_values = ['item_id' => '', 'reviewer_name' => '', 'rating' => '', 'review_text' => ''];

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            // Get and sanitize inputs
            $item_id = isset($_POST['item_id']) ? mysqli_real_escape_string($con, $_POST['item_id']) : '';
            $reviewer_name = isset($_POST['reviewer_name']) ? mysqli_real_escape_string($con, trim($_POST['reviewer_name'])) : '';
            $rating = isset($_POST['rating']) ? mysqli_real_escape_string($con, $_POST['rating']) : '';
            $review_text = isset($_POST['review_text']) ? mysqli_real_escape_string($con, trim($_POST['review_text'])) : '';

            // Store submitted values to repopulate form on error
            $form_values = ['item_id' => $_POST['item_id'], 'reviewer_name' => $_POST['reviewer_name'], 'rating' => $_POST['rating'], 'review_text' => $_POST['review_text']];

            // Basic validation
            if (empty($item_id) || empty($reviewer_name) || empty($rating) || empty($review_text)) {
                $submission_message = "<div class='alert alert-danger'>All fields are required. Please fill out the entire form.</div>";
            } elseif (!filter_var($rating, FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 5]])) {
                $submission_message = "<div class='alert alert-danger'>Invalid rating. Please select a value between 1 and 5.</div>";
            } else {
                // Insert into database
                $insert_query = "INSERT INTO product_reviews (item_id, reviewer_name, rating, review_text, status) VALUES ('$item_id', '$reviewer_name', '$rating', '$review_text', 'pending')";
                if (mysqli_query($con, $insert_query)) {
                    $submission_message = "<div class='alert alert-success'>Thank you, ".htmlspecialchars($reviewer_name)."! Your review for the selected product has been submitted and is awaiting approval.</div>";
                    // Clear form values on success
                    $form_values = ['item_id' => '', 'reviewer_name' => '', 'rating' => '', 'review_text' => '']; 
                } else {
                    $submission_message = "<div class='alert alert-danger'>Error submitting review: " . mysqli_error($con) . "</div>";
                }
            }
        }
        ?>
        <div class="review-form-container">
            <h1>Submit Your Review</h1>
            <p class="lead" style="color: #ddd;">Share your thoughts on our products!</p>
            
            <?php if (!empty($submission_message)) echo $submission_message; ?>

            <form method="POST" action="reviews.php">
                <div class="form-group">
                    <label for="item_id">Select Product:</label>
                    <select class="form-control" id="item_id" name="item_id" required>
                        <option value="">-- Choose a Product --</option>
                        <?php foreach ($products as $product): ?>
                            <option value="<?php echo htmlspecialchars($product['id']); ?>"
                                <?php echo (isset($form_values['item_id']) && $form_values['item_id'] == $product['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($product['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="reviewer_name">Your Name:</label>
                    <input type="text" class="form-control" id="reviewer_name" name="reviewer_name" 
                           value="<?php echo htmlspecialchars($form_values['reviewer_name']); ?>" required>
                </div>

                <div class="form-group">
                    <label for="rating">Rating (1-5):</label>
                    <select class="form-control" id="rating" name="rating" required>
                        <option value="">-- Select a Rating --</option>
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <option value="<?php echo $i; ?>" 
                                <?php echo (isset($form_values['rating']) && $form_values['rating'] == $i) ? 'selected' : ''; ?>>
                                <?php echo $i; ?> Star<?php echo ($i > 1) ? 's' : ''; ?>
                            </option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="review_text">Your Review:</label>
                    <textarea class="form-control" id="review_text" name="review_text" rows="5" required><?php echo htmlspecialchars($form_values['review_text']); ?></textarea>
                </div>

                <button type="submit" class="btn btn-submit-review btn-lg">Submit Review</button>
            </form>
        </div>
    </div>

    <?php include 'footer.php'; ?>

</body>
</html>
