<!DOCTYPE html>
<html lang="en">

    <head>
        <?php include "includes/head.inc.php"; ?>
        <link rel="stylesheet" href="css/profile.css">
        <title>My Profile</title>
    </head>

    <body>
        <?php include "includes/nav.inc.php"; ?>

        <?php
        global $fname, $lname, $email, $contact;
        $address = "";

        // Create database connection.
        $config = parse_ini_file('../../private/db-config.ini');
        $conn = new mysqli(
                $config['servername'],
                $config['username'],
                $config['password'],
                $config['dbname']
        );

        // Check connection
        if ($conn->connect_error) {
            echo "Connection failed";
        } else {
            // Prepare the statement:
            $stmt = $conn->prepare("SELECT * FROM tdgo.oasis_members WHERE member_id=?;");

            // Bind & execute the query statement:
            $stmt->bind_param("s", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                // Note that email field is unique, so should only have one row in the result set.
                $row = $result->fetch_assoc();
                $fname = $row["fname"];
                $lname = $row["lname"];
                $email = $row["email"];
                $contact = $row["contact_num"];
            }

            $stmt = $conn->prepare("SELECT * FROM tdgo.address WHERE member_id=?;");

            //shows address of members that got address, if dont have adddress it will display --
            $stmt->bind_param("s", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $address .= strtoupper($row["block_num"]) . ", ";
                $address .= strtoupper($row["street_name"]) . ", ";
                $address .= strtoupper($row["unit_num"]) . ", ";
                $address .= strtoupper($row["building_name"]) . ", ";
                $address .= strtoupper($row["country"]) . ", ";
                $address .= strtoupper($row["postal_code"]);
            } else {
                $address = "--";
            }


            $stmt->close();
        }
        $conn->close();
        ?>

        <!-- ACCOUNT DELETION (tbc if wan use this)
        <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog" aria-labelledby="confirmationModal" aria-hidden="true">
            <div class="modal-dialog" role="alert">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="confirmationModalLabel">Confirm Account Deletion</h5>
                    </div>
                    <div class="modal-body">
                        Deletion of your account will erase all records in relation to
                        your account. This includes personal information, purchase history etc.<br><br><b>WARNING: This action is non-reversible</b><br><br>If you
                        would still like to proceed, press <b><i>Confirm</i></b>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light rounded-lg" data-dismiss="modal">Cancel</button>
                        <a href="removeUser.php" class="button">Confirm</a>
                    </div>
                </div>
            </div>
        </div>-->


        <!-- ADD / EDIT ADDRESS ACTION block_num, street_name, unit_num, building_name, country, postal_code -->
        <div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog" role="alert">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editAddressModalLabel" >Add / Edit Address</h5>
                    </div>
                    <div class="modal-body">
                        <!-- FORM TAG -->
                        <form action="processAddress.php" method="post">
                            <div class="form-group">
                                <label for="block_num">Block Number</label>
                                <input class="form-control" type="text" id="block_num" name="block_num" placeholder="Enter your Block Number (Eg. 123)"> <!-- not required considering those dont live in blks-->
                            </div>
                            <div class="form-group">
                                <label for="street_name">Street Name</label>
                                <input class="form-control" type="text" id="street_name" required name="street_name" placeholder="Enter your Street Name (Eg. Bedok Street 12)">
                            </div>
                            <div class="form-group">
                                <label for="unit_num">Unit No.</label>
                                <input class="form-control" type="text" id="unit_num" required name="unit_num" placeholder="Enter your Unit Number (Eg. #05-123)">
                            </div>
                            <div class="form-group">
                                <label for="building_name">Building Name</label>
                                <input class="form-control" type="text" id="building_name" name="building_name" placeholder="Enter your Building Name (Eg. The Whitewater)"> <!--not required considering those dont live in condos/bungalws/-->
                            </div>
                            <div class="form-group">
                                <label for="country">Country</label>
                                <input class="form-control" type="text" id="country" required name="country" placeholder="Enter your Country">
                            </div>
                            <div class="form-group">
                                <label for="postal_code">Postal Code</label>
                                <input class="form-control" type="number" id="postal_code" required name="postal_code" placeholder="Enter your Postal Code (Eg. 510123)">
                            </div>
                            <div class="modal-footer"> <!-- modal footer to form group-->
                                <button class="btn btn-light rounded-lg" data-dismiss="modal">Cancel</button>
                                <button class="btn btn-secondary rounded-lg" type="submit">Confirm</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- USER PROFILE INTERFACE -->
        <main class="container-fluid">
            <div class="row align-items-start">
                <div class="col-sm-3 profile-bg-color text-black text-center py-5">
                    <header>
                        <img src="images/user_avatar.png" alt="User Avatar" class="user-avatar">
                        <h1 class="profile-heading">My Profile</h1>
                    </header>

                    <!-- user profile details -->    
                    <div class="form-group editInput" id="usernameInputDiv">
                        <label for="username" class="col-form-label"><b>Name</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"username\" id=\"username\" value=\"" . $fname . " " . $lname . "\">" ?>
                    </div>
                    <div class="form-group editInput hiddenInput" id="firstNameInputDiv">
                        <label for="fname" class="col-form-label"><b>First Name</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"fname\" id=\"fname\" value=\"" . $fname . "\">" ?>
                    </div>
                    <div class="form-group editInput hiddenInput" id="lastNameInputDiv">
                        <label for="lname" class="col-form-label"><b>Last Name</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"lname\" id=\"lname\" value=\"" . $lname . "\" required>" ?>
                    </div>
                    <div class="form-group editInput" id="emailInputDiv">
                        <label for="email" class="col-form-label"><b>Email</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"email\" id=\"email\" value=\"" . $email . "\" required>" ?>
                    </div>
                    <div class="form-group editInput" id="contactInputDiv">
                        <label for="contact" class="col-form-label"><b>Contact No.</b></label>
                        <?php echo "<input type=\"text\" readonly class=\"form-control-plaintext editableInput\" name=\"contact\" id=\"contact\" value=\"" . $contact . "\" required>" ?>
                    </div>
                    <div class="form-group editInput">
                        <label for="address" class="col-form-label"><b>Address</b></label>
                    </div>
                    <div class="form-group editInput">
                        <?php
                        if (!empty($row["block_num"])) {
                            echo strtoupper($row["block_num"]) . ", ";
                        }

                        echo strtoupper($row["street_name"]) . ", ";
                        echo strtoupper($row["unit_num"]) . ", ";

                        if (!empty($row["building_name"])) {
                            echo strtoupper($row["building_name"]) . ", ";
                        }

                        echo strtoupper($row["country"]) . ", ";
                        echo strtoupper($row["postal_code"]);
                        ?>

                        <!--buttons-->    
                    </div>
                    <div class="justify-content-center text-center">
                        <button class="btn btn-medium btn-light rounded-pill" id="editAddressBtn" type="button" data-toggle="modal" data-target="#editAddressModal">Add/Edit Address</button>
                    </div>

                    <div class="justify-content-center pt-3">
                        <button class="btn btn-danger btn-lg rounded-pill ml-1 w-100" id="deleteUserBtn" type="button" data-toggle="modal" data-target="#confirmationModal">Delete Account</button>
                    </div>
                </div>

                <!--user purchase hist-->
                <div class="col-sm-9 text-center mt-5">
                    <section id="purchase-history">
                        <header>
                            <h2>Purchase History</h2>
                        </header>
                        <div class="row text-left justify-content-center mt-3" id="productContainer">
                            <?php
                            global $email, $errorMsg, $success, $product_id, $cart_quantity;
                            $email = $product_id = $cart_quantity = $status = $last_cart_update = $errorMsg = "";
                            $success = true;
                            // Create database connection.
                            $config = parse_ini_file('../../private/db-config.ini');
                            $conn = new mysqli(
                                    $config['servername'],
                                    $config['username'],
                                    $config['password'],
                                    $config['dbname']
                            );

                            // Check connection
                            if ($conn->connect_error) {
                                echo "Connection failed";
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

                                // Prepare the statement:
                                $stmt = $conn->prepare("SELECT c.cart_id, c.email, c.cart_quantity, c.status, p.pname, p.pdescription, p.pprice, p.pimage, p.product_id "
                                        . "FROM tdgo.cart c "
                                        . "JOIN tdgo.products p ON c.product_id = p.product_id "
                                        . "WHERE c.email = ? "
                                        . "AND c.status = 'Purchased'");
                                $stmt->bind_param("s", $email);
                                $stmt->execute();
                                $result = $stmt->get_result();
                                if ($result->num_rows > 0) {
                                    echo "<table class='styled-table'>";
                                    echo "<thead><tr><th>Product</th><th>Email</th><th>Product Name</th><th>Product Description</th><th>Product Price</th><th>Cart Quantity</th></tr></thead>";
                                    echo "<tbody>";
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr>";
                                        echo "<td><img src='" . $row['pimage'] . "' alt='Product Image' class='product-image' style='width: 45%;' style='margin: auto;'></td>";
                                        echo "<td>" . $row['email'] . "</td>";
                                        echo "<td>" . $row['pname'] . "</td>";
                                        echo "<td>" . $row['pdescription'] . "</td>";
                                        echo "<td>" . $row['pprice'] . "</td>";
                                        echo "<td>" . $row['cart_quantity'] . "</td>";
                                        echo "</tr>";
                                    }
                                    echo "</tbody>";
                                    echo "</table>";
                                } else {
                                    echo "<p>you have not made any purchase yet =)</p>";
                                    echo "<br>";
                                    echo "<p>click here to view products</p>";
                                    echo "<br>";
                                    echo "<button href=\"products.php\" type=\"button\" class=\"addBtn btn btn-secondary mt-auto\">view products</button>";
                                }
                                $stmt->close();
                            }
                            $conn->close();
                            ?>
                        </div>


                    </section>
                    <section id="news" class="news">
                        <header class="mt-8 text-center mb-8 text-white">
                            <h2>Reviews</h2>
                        </header>
                        <div class="container-fluid d-flex justify-content-center">
                            <div class="card mb-3 " style="min-height: 200px;">
                                <?php
                                // Create database connection.
                                $config = parse_ini_file('../../private/db-config.ini');
                                $conn = new mysqli(
                                        $config['servername'],
                                        $config['username'],
                                        $config['password'],
                                        $config['dbname']
                                );

                                // Check connection
                                if ($conn->connect_error) {
                                    echo "Connection failed";
                                } else {
                                    // Prepare the statement:
                                    $stmt = $conn->prepare("SELECT p.name, r.rating, r.review "
                                            . "FROM tdgo.products p "
                                            . "INNER JOIN tdgo.reviews r ON r.product_id = p.product_id "
                                            . "INNER JOIN tdgo.oasis_members m ON m.member_id = r.member_id "
                                            . "WHERE m.member_id = ?;");

                                    $stmt->bind_param("s", $_SESSION["user_id"]);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<div class=\"row g-0\">";
                                            echo "<div class=\"col-md-12\">";
                                            echo "<div class=\"card-body\">";

                                            echo "<button type=\"button\" class=\"btn btn-outline-secondary\" disabled>game :" . $row["name"] . "</button>";
                                            echo "<h5 class=\"card-title\">rating :" . $row["rating"] . "</h5>";
                                            echo "<p class=\"card-text\">review :" . $row["review"] . "</p>";

                                            echo "</div>";
                                            echo "</div>";

                                            echo "</div>";
                                        }
                                    } else {
                                        echo "<br>";
                                        echo "<p>you have not made any reviews yet =)</p>";
                                    }
                                    $stmt->close();
                                }
                                $conn->close();
                                ?>


                            </div>
                        </div>

                    </section>
                </div>
            </div>
        </main>

        <?php include "includes/footer.inc.php"; ?>

    </body>

</html>