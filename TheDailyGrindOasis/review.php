<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/review.css">
    <script type="module" defer src="https://www.gstatic.com/firebasejs/10.6.0/firebase-app.js"></script>
    <script type="module" defer src="https://www.gstatic.com/firebasejs/10.6.0/firebase-database.js"></script>
    <script type="module" defer src="js/firebase-config.js"></script>
    <script type="module" defer src="js/review.js"></script>
</head>

<body>
    <div class="container mt-6">
        <?php
        // Check if the product_id is set in the URL
        if (isset($_GET['product_id'])) {
            // Get the product_id from the URL
            $product_id = $_GET['product_id'];

            // Check if the user is logged in
            session_start();
            $loggedIn = isset($_SESSION['email']);
            $emailValue = $loggedIn ? $_SESSION['email'] : '';
            $emailRequired = $loggedIn ? 'readonly' : 'required';
            ?>

            <div class="row text-center mt-2">
                <section class="col-sm">
                    <h2>Reviews</h2>
                    <br>
                    <div id="reviewsSection"></div>
                </section>

                <section class="col-sm">
                    <h2>Leave a Review</h2>
                    <br>
                    <form action="" id="reviewForm">
                        <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                        <div class="form-group">
                            <label for="email">Your Email:</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="<?php echo $emailValue; ?>" <?php echo $emailRequired; ?>
                                   placeholder="Enter your email address" required>
                        </div>
                        <div class="form-group">
                            <label for="rating">Rating:</label>
                            <select class="form-control" id="rating" name="rating" required>
                                <option value="5">5 stars</option>
                                <option value="4">4 stars</option>
                                <option value="3">3 stars</option>
                                <option value="2">2 stars</option>
                                <option value="1">1 star</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="review">Your Review:</label>
                            <textarea class="form-control" id="review" name="review" rows="4"
                                      placeholder="Your comments to the product" required></textarea>
                        </div>
                        <button type="button" class="btn btn-primary" id="submitReviewButton">Submit Review</button>
                    </form>
                </section>
            </div>
            <?php
        } else {
            echo "Invalid product ID.";
        }
        ?>
    </div>
</body>