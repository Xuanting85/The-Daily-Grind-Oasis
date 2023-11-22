<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/productpage.css">
    <title>Product Details</title>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>

    <main class="container">
        <section class="mt-3 mx-3" id="pDetails">
            <?php
            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);
            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            }

            // Check if the product_id is set in the URL
            if (isset($_GET['product_id'])) {
                // Get the product_id from the URL
                $product_id = $_GET['product_id'];

                // Create a prepared statement to retrieve product details
                $query = "SELECT p.*, c.cname 
                          FROM tdgo.products p
                          JOIN tdgo.category c ON p.category_id = c.category_id
                          WHERE product_id = ?";
                $stmt = $conn->prepare($query);
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result();

                // Check if the product exists
                if ($result->num_rows > 0) {
                    $product = $result->fetch_assoc();
                    ?>
                    <div class="row">
                        <div class="col-lg-6">
                            <img src="./<?php echo $product["pimage"]; ?>" class="img-fluid" alt="Product Image" style="width: 50%; display: block; margin: auto; margin-top: 50px; margin-bottom: 50px;">
                        </div>
                        <div class="col-lg-6" style="margin-top: 50px; margin-bottom: 50px;">
                            <h1><strong><?php echo $product["pname"]; ?></strong></h1><br>
                            <p><strong>Description:</strong> <?php echo $product["pdescription"]; ?></p>
                            <p><strong>Price:</strong> $<?php echo $product["pprice"]; ?></p>
                            <p><strong>Country of Origin:</strong> <?php echo $product["country_origin"]; ?></p>
                            <p><strong>Acidity:</strong> <?php echo $product["acidity"]; ?></p>
                            <p><strong>Strength:</strong> <?php echo $product["strength"]; ?></p>
                            <p><strong>Roast:</strong> <?php echo $product["roast"]; ?></p>
                            <p><strong>Category:</strong> <?php echo $product["cname"]; ?></p>

                            <!-- Button for leaving a review -->
                            <form action="#reviewsSection" method="get" style="display: inline-block;">
                                <input type="hidden" name="product_id" value="<?php echo $product['product_id']; ?>">
                                <button type="submit" class="btn btn-primary">Leave a Review</button>
                            </form>

                            <form action="products.php" method="get" style="display: inline-block; margin-left: 10px;">
                                <button type="submit" class="btn btn-primary">Back to Product Catalog</button>
                            </form>

                            <br>

                            <!-- Form for adding to cart -->
                            <form action='cartFunctions.php' method='post'>
                                <input type='hidden' name='product_id' value='<?php echo $product_id ?>' />
                                <label for="quantity">Quantity:</label>
                                <input type='number' id="quantity" name='quantity' value='1' min='1' max='20' required />
                                <button type='submit' class="btn btn-primary">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                    <?php
                } else {
                    echo "Product not found.";
                }
            } else {
                echo "Invalid product ID.";
            }
            ?>
        </section>

        <div class="row text-center mt-2">
            <?php include "review.php"; ?>
        </div>
    </main>

    <?php include "includes/footer.inc.php"; ?>
</body>
