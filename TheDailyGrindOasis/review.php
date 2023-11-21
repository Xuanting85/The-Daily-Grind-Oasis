<head>
    <?php include "includes/head.inc.php"; ?>
    <script type="module" defer src="https://www.gstatic.com/firebasejs/10.6.0/firebase-app.js"></script>
    <script type="module" defer src="https://www.gstatic.com/firebasejs/10.6.0/firebase-firestore.js"></script>
    <script type="module" defer src="js/firebase-config.js"></script>
    <script type="module" defer src="js/review.js"></script>
</head>

<body>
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

        <section class="col-sm">
            <h2>Reviews</h2>
            <br>
            <div id="reviewsSection"></div>
        </section>

        <section class="col-sm">
            <h2>Leave a Review</h2>
            <br>
            <form id="reviewForm">
                <input type="hidden" name="product_id" value="<?php echo $product_id; ?>">
                <div class="form-group text-left">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo $emailValue; ?>" <?php echo $emailRequired; ?> required>
                </div>
                <div class="form-group text-left">
                    <label for="rating">Rating</label>
                    <select class="form-control" id="rating" name="rating">
                        <option value="5">5 stars</option>
                        <option value="4">4 stars</option>
                        <option value="3">3 stars</option>
                        <option value="2">2 stars</option>
                        <option value="1">1 star</option>
                    </select>
                </div>
                <div class="form-group text-left">
                    <label for="review">Review</label>
                    <textarea class="form-control" id="review" rows="3" name="content" placeholder="Your comments to this product" required></textarea>
                </div>
                <button type="submit" class="btn btn-secondary" id="submitReviewButton">Submit Review</button>
            </form>
        </section>
        <?php
    } else {
        echo "Invalid product ID.";
    }
    ?>
</body>
