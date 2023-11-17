<!DOCTYPE html>
<html lang="en">

    <head>
        <?php include "includes/head.inc.php"; ?>
        <link rel="stylesheet" href="css/profile.css">
        <title>Purchase</title>
    </head>  

    <body>
        <?php include "includes/nav.inc.php"; ?>
        <?php
        $email = $member_email = $product_id = $cart_quantity = $status = $last_cart_update = $errorMsg = "";
        $success = true;
        global $email, $errorMsg, $success, $product_id, $cart_quantity;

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
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['checkout'])) {
            // Get the member's email (you can replace this with your actual logic to get the email)
            $member_email = $email;

            // Fetch cart information based on conditions
            $query = "SELECT product_id, cart_quantity FROM cart WHERE email = ? AND status = 'Not Purchased'";
            $stmt_cart = $conn->prepare($query);
            $stmt_cart->bind_param("s", $member_email);
            $stmt_cart->execute();
            $result_cart = $stmt_cart->get_result();

            // Process each item in the cart
            while ($row_cart = $result_cart->fetch_assoc()) {
                $cart_product_id = $row_cart['product_id'];
                $cart_quantity = $row_cart['cart_quantity'];

                // Update inventory quantity
                $stmt_update_inventory = $conn->prepare("UPDATE inventory SET inv_quantity = inv_quantity - ? WHERE product_id = ?");
                $stmt_update_inventory->bind_param("ii", $cart_quantity, $cart_product_id);
                $stmt_update_inventory->execute();
                $stmt_update_inventory->close();
            }


            // Prepare and execute the stored procedure
            $stmt = $conn->prepare("CALL process_purchase(?, @success)");
            $stmt->bind_param("s", $member_email);
            $stmt->execute();

            // Retrieve the output variable from the stored procedure
            $result = $conn->query("SELECT @success AS success");
            $row = $result->fetch_assoc();
            $success = $row['success'];

            // Check the success status
            if ($success) {
                echo "<h1>Added successful! View purchase history in profile page!</h1> \n";
                echo '<div class="form-group"><a class="btn btn-success" '
                . 'href="cart.php">Back'
                . '</a></div>';
            } else {
                echo '<h1>Oops!</h1>';
                echo "<h4>The following input errors were detected:</h4>";
                echo "<p>" . $errorMsg . "</p>";
                echo '<div class="form-group"><a class="btn btn-danger" '
                . 'href="cart.php">Return to Cart'
                . '</a></div>';
            }
        }


        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
            // Get the member's email
            $member_email = $email;
            $card_id = $_POST['card_id'];

            // Fetch cart information based on conditions
            $query_cart = "SELECT cart_id, product_id, cart_quantity FROM tdgo.cart WHERE email = ? AND status = 'Not Purchased'";
            $stmt_cart_items = $conn->prepare($query_cart);
            $stmt_cart_items->bind_param("s", $member_email);
            $stmt_cart_items->execute();
            $result_cart_items = $stmt_cart_items->get_result();

            // Process each item in the cart
            while ($row_cart_items = $result_cart_items->fetch_assoc()) {
                $cart_id = $row_cart_items['cart_id'];
                $cart_product_id = $row_cart_items['product_id'];
                $cart_quantity = $row_cart_items['cart_quantity'];

                // Remove the item from the cart
                $stmt_remove_cart_item = $conn->prepare("DELETE FROM cart WHERE cart_id = ?");
                $stmt_remove_cart_item->bind_param("i", $cart_id);
                $stmt_remove_cart_item->execute();
                $stmt_remove_cart_item->close();
            }

            // Redirect back to the cart page after removal
            header("Location: cart.php");
            exit();

            // Close the statement
            $stmt->close();
            $conn->close();
        }
        ?>
        <?php include "includes/footer.inc.php"; ?>
    </body>
</html>