<!DOCTYPE html>
<html lang="en">

    <head>
        <?php include "includes/head.inc.php"; ?>
        <link rel="stylesheet" href="css/about.css">
        <title>My Cart</title>
    </head>

    <body>
        <?php include "includes/nav.inc.php" ?>
        <section class="h-100 h-custom" style="background-color: #eee;">
            <div class="container py-5 h-100">
                <h1 class="mb-4">My Cart</h1>
                <div class="row d-flex justify-content-center align-items-center h-100">
                    <div class="col-lg-6">
                        <div class="card-body p-4">
                            <div class="row">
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
                                        . "WHERE c.email = ?";
                                $stmt = $conn->prepare($query);
                                $stmt->bind_param("s", $email);

                                $stmt->execute();
                                $result = $stmt->get_result();

                                // Fetch the results and display in a table
                                if ($result->num_rows > 0) {
                                    echo "<table border='1'>";
                                    echo "<tr><th>Product</th><th>Email</th><th>Product Name</th><th>Product Description</th><th>Product Price</th><th>Cart Quantity</th></tr>";
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td><img src='" . $row['pimage'] . "' alt='Product Image' style='width: 70%; margin: auto'></td>";
                                        echo "<td>" . $row['email'] . "</td>";
                                        echo "<td>" . $row['pname'] . "</td>";
                                        echo "<td>" . $row['pdescription'] . "</td>";
                                        echo "<td>" . $row['pprice'] . "</td>";
                                        echo "<td>" . $row['cart_quantity'] . "</td>";
                                        echo "</tr>";
                                    }
                                    echo "</table>";
                                } else {
                                    echo "Your cart is empty";
                                }

                                $stmt->close();
                                $conn->close();
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php include "includes/footer.inc.php"; ?>
    </body>

</html>
