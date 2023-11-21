<head>
    <?php include "includes/head.inc.php"; ?>
    <title>Products</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>
    <div class="container mt-5">
        <h1 class="mb-4">Product Catalog</h1>

        <div class="row">
            <?php
            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);
            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            }
            // Retrieve product details from SQL
            $query = "SELECT * FROM tdgo.products";
            $result = mysqli_query($conn, $query);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <a href="productpage.php?product_id=<?php echo $row['product_id']; ?>" class="card-link">
                            <div class="card">
                                <img src="./<?php echo $row["pimage"] ?>" class="card-img-top mx-auto" alt="Product Image" style="width: 50%; margin-top: 10px;">
                                <div class="card-body" style="height: 150px; overflow-wrap: break-word;">
                                    <h5 class="card-title"><?php echo $row["pname"]; ?></h5>
                                    <p class="card-text">Price: $<?php echo $row["pprice"]; ?></p>
                                    <p class="card-text">Country of Origin: <?php echo $row["country_origin"]; ?></p>
                                </div>
                            </div>
                        </a>
                    </div>
                    <?php
                }
            } else {
                echo "No products found.";
            }
            ?>
        </div>
    </div>
    <?php include "includes/footer.inc.php"; ?>
</body>
