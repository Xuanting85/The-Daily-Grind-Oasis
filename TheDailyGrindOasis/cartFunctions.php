<!DOCTYPE html>
<html lang="en">

    <head>
        <?php include "includes/head.inc.php"; ?>
        <link rel="stylesheet" href="css/profile.css">
        <title>Cart</title>
    </head>  

    <body>
        <?php include "includes/nav.inc.php"; ?>
        <?php
        $email = $product_id = $cart_quantity = $status = $last_cart_update = $errorMsg = "";
        $success = true;
        if ($success) {
            echo "<h1>Added successful! View and edit your cart on your cart page!</h1> \n";
            echo '<div class="form-group"><a class="btn btn-success" '
            . 'href="products.php">Back'
            . '</a></div>';
            saveToCart();
        } else {
            echo '<h1>Oops!</h1>';
            echo "<h4>The following input errors were detected:</h4>";
            echo "<p>" . $errorMsg . "</p>";
            echo '<div class="form-group"><a class="btn btn-danger" '
            . 'href="product.php">Return to Product'
            . '</a></div>';
        }

        function saveToCart() {
            global $email, $errorMsg, $success, $product_id, $cart_quantity;

            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            } else {
                session_start();
                // Assuming you have the user's user_id stored in a session variable
                $member_id = $_SESSION['user_id'];

                // Retrieve the user's email from the oasis_member table
                $stmt_email = $conn->prepare("SELECT email FROM tdgo.oasis_members WHERE member_id = ?");
                $stmt_email->bind_param("s", $member_id);
                $stmt_email->execute();
                $stmt_email->bind_result($email);
                $stmt_email->fetch();
                $stmt_email->close();
                
                // Assuming you have the product_id stored in a session variable
                $product_id = $_POST["product_id"];

                // Assuming you have a form input with the name "quantity"
                $cart_quantity = $_POST["quantity"];
                $stmt = $conn->prepare("INSERT INTO tdgo.cart (email, product_id, cart_quantity, status, last_cart_update) VALUES (?, ?, ?, 'Not Purchased', CURRENT_TIMESTAMP)");
                $stmt->bind_param("sii", $email, $product_id, $cart_quantity);
                if (!$stmt->execute()) {
                    $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                    $success = false;
                }
                $stmt->close();
            }
            $conn->close();
        }
        ?>
    <?php include "includes/footer.inc.php"; ?>
    </body>
</html>