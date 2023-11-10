<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/product.css"> 
    <title>Product Detail</title>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>
    <div class="container mt-5">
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
            $query = "SELECT * FROM tdgo.products WHERE product_id = ?";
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
                        <img src="./<?php echo $product["pimage"]; ?>" class="img-fluid" alt="Product Image">
                    </div>
                    <div class="col-lg-6">
                        <h1><?php echo $product["pname"]; ?></h1>
                        <p>Description: <?php echo $product["pdescription"]; ?></p>
                        <p>Price: $<?php echo $product["pprice"]; ?></p>
                        <p>Country of Origin: <?php echo $product["country_origin"]; ?></p>
                        <!-- Add more details as needed -->

                        <!-- Button for leaving a review -->
                        <a href="leavereview.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary">Leave a Review</a>

                        <!-- Add a back button to return to the product catalog -->
                        <a href="products.php" class="btn btn-primary">Back to Product Catalog</a>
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
    </div>
</body>

</html>
