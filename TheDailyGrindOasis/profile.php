<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/profile.css">
    <script src="address.js"></script>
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
    
    
    <!-- ADD / EDIT ADDRESS ACTION block_num, street_name, unit_num, building_name, country, postal_code,-->
    <div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModal" aria-hidden="true">
        <div class="modal-dialog" role="alert">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAddressModalLabel">Add / Edit Address</h5>
                </div>
                <div class="modal-body">
                    <form id="confirmAddressForm" action="processAddress.php" enctype="multipart/form-data" method="post">
                        <?php
                        $url = "http://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
                        $url_components = parse_url($url);
                        parse_str($url_components['query'], $params);
                        $error = $params["error"];

                        if ($error == "1") {
                            echo "<section class=\"error justify-content-center mb-5 pt-1\"><ul>";
                            echo $_SESSION["errorMsg"];
                            echo "</ul></section>";
                        }
                        ?>
                         <div class="form-group">
                            <label for="block_num">Block Number</label>
                            <input class="form-control" type="text" id="block_num" name="block_num" placeholder="Enter your Block Number (Eg. BLK 123)"> <!-- not required considering those dont live in blks-->
                        </div>
                        <div class="form-group">
                            <label for="street_name">Street Name</label>
                            <input class="form-control" type="text" id="street_name" name="street_name" placeholder="Enter your Street Name (Eg. Bedok Street 12)" required>
                        </div>
                        <div class="form-group">
                            <label for="unit_num">Unit No.</label>
                            <input class="form-control" type="text" id="unit_num" name="unit_num" placeholder="Enter your Unit Number (Eg. #05-123)" required>
                        </div>
                        <div class="form-group">
                            <label for="building_name">Building Name</label>
                            <input class="form-control" type="text" id="building_name" name="building_name" placeholder="Enter your Building Name (Eg. The Whitewater)"> <!--not required considering those dont live in condos/bungalws/-->
                        </div>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <input class="form-control" type="text" id="country" name="country" placeholder="Enter your Country" required>
                        </div>
                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <input class="form-control" type="text" id="postal_code" name="postal_code" placeholder="Enter your Postal Code (Eg. 510123)" required>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-lg" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-secondary rounded-lg" id="confirmAddressBtn">Confirm</button>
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
                        <?php echo "<textarea rows=4 readonly class=\"form-control-plaintext\" name=\"address\" id=\"address\">" . $address . "</textarea>"; ?>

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
                            $stmt = $conn->prepare("SELECT p.*,o.* FROM tdgo.products p "
                                . "INNER JOIN tdgo.orders o ON o.product_id = p.product_id "
                                . "INNER JOIN tdgo.oasis_members m ON m.member_id = o.member_id "
                                . "WHERE m.member_id = ? "
                                . "order by o.order_id desc limit 4;");
                            $stmt->bind_param("s", $_SESSION["user_id"]);
                            $stmt->execute();
                            $result = $stmt->get_result();
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<div class='card col mr-4 ml-4 pt-3' data-price='" . $row["price"] . "' data-rating='4.5'>";
                                    echo "<figure class=\"imgContainer\">";
                                    echo "<a href=\"product_details.php?productId=" . $row["product_id"] . "\">";
                                    echo "<img class=\"itemImg\" src=\"" . $row["image"] . "\" />";

                                    echo "</a></figure>";
                                    echo "<div class=\"card-body px-0 mt-0 d-flex flex-column\">";
                                    echo "<small class=\"itemBrand\">" . $row["developer"] . "</small>";
                                    echo "<h6 class=\"itemName\">" . $row["name"] . "</h6>";
                                    echo "<small class=\"itemRating\"><i class=\"fa fa-star\"></i> 4.5</small>";
                                    echo "<p class=\"itemPrice\"><i>SGD " . $row["price"] . "</i></p>";
                                    echo "<button type=\"button\" class=\"addBtn btn btn-secondary mt-auto\">Write Review</button></div></div>";
                                }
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