<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/cart.css">
    <title>My Cart</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>
    <section class="h-100 h-custom" style="background-color: #eee;">
        <div class="container py-5 h-100">
            <h1 class="mb-4">My Cart</h1>
            <div class="row d-flex justify-content-center h-100">
                <div class="col-lg-8">
                    <div class="card-body p-3">
                        <?php
                        global $email, $errorMsg, $success, $product_id, $cart_quantity;
                        $email = $product_id = $cart_quantity = $status = $last_cart_update = $errorMsg = "";
                        $success = true;
                        // Create database connection.
                        $config = parse_ini_file('../../private/db-config.ini');
                        $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);
                        // Check connection
                        if ($conn->connect_error) {
                            $errorMsg = "Connection failed: " . $conn->connect_error;
                            $success = false;
                        }

                        session_start();
                        $member_id = $_SESSION['user_id'];

                        // Retrieve the user's email from the oasis_member table
                        $stmt_email = $conn->prepare("SELECT email FROM tdgo.oasis_members WHERE member_id = ?");
                        $stmt_email->bind_param("s", $member_id);
                        $stmt_email->execute();
                        $stmt_email->bind_result($email);
                        $stmt_email->fetch();
                        $stmt_email->close();

                        $query = "SELECT c.cart_id, c.email, c.cart_quantity, c.status, p.pname, p.pdescription, p.pprice, p.pimage "
                                . "FROM tdgo.cart c "
                                . "JOIN tdgo.products p ON c.product_id = p.product_id "
                                . "WHERE c.email = ? "
                                . "AND c.status = 'Not Purchased'";
                        $stmt = $conn->prepare($query);
                        $stmt->bind_param("s", $email);

                        $stmt->execute();
                        $result = $stmt->get_result();

                        // Fetch the results and display in a card-based layout
                        if ($result->num_rows > 0) {
                            ?>
                            <div class="container">
                                <?php
                                while ($row = $result->fetch_assoc()) {
                                    $totalPrice = $row['pprice'] * $row['cart_quantity'];
                                    ?>
                                    <div class="card mb-3">
                                        <div class="row g-0">
                                            <div class="col-md-3">
                                                <img src="<?= $row['pimage'] ?>" alt="Product Image" class="img-fluid product-image">
                                            </div>
                                            <div class="col-md-9">
                                                <div class="card-body">
                                                    <h5 class="card-title"><?= $row['pname'] ?></h5>
                                                    <p class="card-text"><?= $row['pdescription'] ?></p>
                                                    <p class="card-text"><strong>Price:</strong> $<?= $row['pprice'] ?></p>
                                                    <div class="form-group">
                                                        <label for="quantity<?= $row['cart_id'] ?>"><strong>Quantity:</strong></label>
                                                        <input type="number" class="form-control" id="quantity<?= $row['cart_id'] ?>" name="quantity" value="<?= $row['cart_quantity'] ?>" min="1" onchange="updateTotal(<?= $row['cart_id'] ?>, <?= $row['pprice'] ?>)">
                                                    </div>
                                                    <p class="card-text"><strong>Total Price:</strong> $<span id="totalPrice<?= $row['cart_id'] ?>"><?= number_format($totalPrice, 2) ?></span></p>
                                                    <form method="post" action="processCart.php">
                                                        <input type="hidden" name="cart_id" value="<?php echo $row['cart_id'] ?>">
                                                        <button type="submit" name="remove" class="btn btn-danger">Remove</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="container">
                                <div class="col-lg-6 mt-4">
                                    <form method="post" action="processCart.php">
                                        <a href="products.php" class="btn btn-secondary ml-2">Add More Products</a>
                                        <button type="submit" name="checkout" class="btn btn-primary">Check Out</button>
                                    </form>
                                </div>
                            </div>
                            <script>
                                function updateTotal(cartId, price) {
                                    const quantity = document.getElementById(`quantity${cartId}`).value;
                                    const total = quantity * price;
                                    document.getElementById(`totalPrice${cartId}`).innerText = total.toFixed(2);
                                }
                            </script>
                            <?php
                        } else {
                            echo '<h4>Empty Cart</h4>';
                            ?>
                            <a href="products.php" class="btn btn-secondary ml-2">Add Products to Cart</a>
                            <a href="profile.php" class="btn btn-secondary">View Purchase History</a>
                            <?php
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php include "includes/footer.inc.php"; ?>
</body>
