    <!DOCTYPE html>
    <html lang="en">

    <head>
        <?php include "includes/head.inc.php"; ?>
        <link rel="stylesheet" href="css/profile.css">
        <title>Address Details</title>
    </head>

    <body>
        <?php include "includes/nav.inc.php" ?>

        <main class="container">
            <?php
            // Initialize variables
            $block_num = $street_name = $unit_num = $building_name = $country = $postal_code = $errorMsg = "";
            $success = true;

            // Validate block
            if (!empty($_POST["block_num"])) {
                $block_num = sanitize_input($_POST["block_num"]);
                $errorMsg .= "<li>Block is required.</li>";
                $success = false;
            }

            // Validate street name
            if (empty($_POST["street_name"])) {
                $errorMsg .= "<li>Street name is required.</li>";
                $success = false;
            } else {
                $street_name = sanitize_input($_POST["street_name"]);
            }

            // Validate unit_num
            if (empty($_POST["unit_num"])) {
                $errorMsg .= "<li>Unit number is required.</li>";
                $success = false;
            } else {
                $unit_num = sanitize_input($_POST["unit_num"]);
            }

            // Validate building_name, not required/compulsory to answer
            if (!empty($_POST["building_name"])) {
                $building_name = sanitize_input($_POST["building_name"]);
            }

            // Validate country
            if (empty($_POST["country"])) {
                $errorMsg .= "<li>Country is required.</li>";
                $success = false;
            } else {
                $country = sanitize_input($_POST["country"]);
            }

            // Validate postal_code
            if (empty($_POST["postal_code"])) {
                $errorMsg .= "<li>Postal code is required.</li>";
                $success = false;
            } else {
                $postal_code = sanitize_input($_POST["postal_code"]);
            }

            // Save member address into database
            saveAddressToDB();
            if ($success) {
                // Output confirmation details
                /*echo '<div class="row justify-content-center">
                     <div class="modal fade" id="editAddressModal" tabindex="-1" role="dialog" aria-labelledby="editAddressModal" aria-hidden="true">
        <div class="modal-dialog" role="alert">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editAddressModalLabel">Add / Edit Address</h5>
                </div>
                <div class="modal-body">
                    <form>
                        <div class="form-group">
                            <label for="country">Country</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"country\" placeholder=\"Enter your country\" value=\"" . $row["country"] . "\">" ?>
                        </div>
                        <div class="form-group">
                            <label for="street_name">Street Name</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"street_name\" placeholder=\"Enter your street name\" value=\"" . $row["street_name"] . "\">" ?>
                        </div>
                        <div class="form-group">
                            <label for="building_name">Building Name/Number</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"building_name\" placeholder=\"Enter your building name/number\" value=\"" . $row["building_name"] . "\">" ?>
                        </div>
                        <div class="form-group">
                            <label for="unit_num">Unit No.</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"unit_num\" placeholder=\"Enter your house/unit number\" value=\"" . $row["unit_num"] . "\">" ?>
                        </div>
                        <div class="form-group">
                            <label for="postal_code">Postal Code</label>
                            <?php echo "<input class=\"form-control addressInput\" type=\"text\" name=\"postal_code\" placeholder=\"Enter your Postal Code\" value=\"" . $row["postal_code"] . "\">" ?>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-lg" data-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-secondary rounded-lg" id="confirmAddressBtn">Confirm</button>
                </div>
            </div>
        </div>
    </div>*/
            } else {
                $_SESSION["errorMsg"] = $errorMsg;
                header("Location: ./profile.php?error=1");
                exit;
            }

            // Helper function to sanitize input
            function sanitize_input($data)
            {
                $data = trim($data);
                $data = stripslashes($data);
                $data = htmlspecialchars($data);
                return $data;
            }

            /*
            * Helper function to write the member address to the DB
            */
            function saveAddressToDB()
            {
                global $block_num, $street_name, $unit_num, $building_name, $country, $postal_code, $errorMsg, $success;
                $user_type = "member";

                // Create database connection.
                $config = parse_ini_file('../../private/db-config.ini');
                $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

                // Check connection
                if ($conn->connect_error) {
                    $errorMsg = "Connection failed: " . $conn->connect_error;
                    $success = false;
                } else {
                    // Prepare the statement:
                    $stmt = $conn->prepare("INSERT INTO tdgo.address (block_num, street_name, unit_num, building_name, country, postal_code, user_type) VALUES (?, ?, ?, ?, ?, ?)");

                    // Bind & execute the query statement:
                    $stmt->bind_param("ssssss", $block_num, $street_name, $unit_num, $building_name, $country, $postal_code, $user_type);
                    if (!$stmt->execute()) {
                        $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
                        $success = false;
                    }
                    $stmt->close();
                }
                $conn->close();
            }
            ?>
        </main>

        <?php include "includes/footer.inc.php"; ?>
    </body>

    </html>