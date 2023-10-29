<!DOCTYPE html>
<html lang="en">

<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/register.css">
    <title>Account Details Confirmation</title>
</head>

<body>
    <?php include "includes/nav.inc.php" ?>

    <header class="mt-4">
        <img src="images/logo_coname.png" alt="The Daily Grind Oasis Logo">
        <h2><b>Confirmation</b></h2>
        <p>Confirm your particulars below</p>
    </header>

    <main class="container">
        <?php
        // Initialize variables
        $fname = $lname = $email = $contact = $pwd = $pwd_confirm = $errorMsg = "";
        $success = true;

        // First name
        if (!empty($_POST["fname"])) {
            $fname = sanitize_input($_POST["fname"]);
        }

        // Validate last name
        if (empty($_POST["lname"])) {
            $errorMsg .= "<li>Last name is required.</li>";
            $success = false;
        } else {
            $lname = sanitize_input($_POST["lname"]);
        }

        // Validate email
        if (empty($_POST["email"])) {
            $errorMsg .= "<li>Email is required.</li>";
            $success = false;
        } else {
            $email = sanitize_input($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorMsg .= "<li>Invalid email format.</li>";
                $success = false;
            }

            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "Connection failed: " . $conn->connect_error;
                $success = false;
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("SELECT * FROM oasis_members WHERE email=?");

                // Bind & execute the query statement:
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    $errorMsg .= "<li>Email must be unique</li>";
                    $success = false;
                }
                $stmt->close();
            }
            $conn->close();
        }

        // Validate contact
        if (empty($_POST["contact"])) {
            $errorMsg .= "<li>Contact is required.</li>";
            $success = false;
        } else {
            $contact = $_POST["contact"];
        }

        // Validate password
        if (empty($_POST["password"])) {
            $errorMsg .= "<li>Password is required.</li>";
            $success = false;
        } else {
            $pwd = $_POST["password"];
        }

        // Validate confirm password
        if (empty($_POST["password_cnfm"])) {
            $errorMsg .= "<li>Password Confirmation is required.</li>";
            $success = false;
        } else {
            $pwd_confirm = $_POST["password_cnfm"];
            if ($pwd != $pwd_confirm) {
                $errorMsg .= "<li>Passwords do not match.</li>";
                $success = false;
            } else {
                // assign hashed password to $pwd_hashed
                $pwd_hashed = password_hash($pwd, PASSWORD_DEFAULT);
            }
        }

        // Save member data into database
        saveMemberToDB();
        if ($success) {
            // Output confirmation details
            echo '<div class="row justify-content-center">
                <div>
                    <form class="mt-3" action="confirmRegister.php" method="POST"> 
                        <div class="form-group row">
                            <label for="staticFname" class="col-sm-4 col-form-label"><b>First Name</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticFname" value="' . $fname . '">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticLname" class="col-sm-4 col-form-label"><b>Last Name</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticLname" value="' . $lname . '">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticEmail" class="col-sm-4 col-form-label"><b>Email</b></label>
                            <div class="col-sm-8">
                                <input type="text" name="email" readonly class="form-control-plaintext" id="staticEmail" value="' . $email . '">
                            </div>
                        </div>
                        <div class="form-group row">
                            <label for="staticContact" class="col-sm-4 col-form-label"><b>Contact Number</b></label>
                            <div class="col-sm-8">
                                <input type="text" readonly class="form-control-plaintext" id="staticContact" value="' . $contact . '">
                            </div>
                        </div>
                        <div class="form-group row">
                            <button class="btn btn-secondary rounded-lg" style="margin: 10px;" type="submit">Submit</button>
                            <a class="btn btn-secondary rounded-lg" style="margin: 10px;" href="register.php">Back</a>
                        </div>
                    </form> 
                </div>
        </div>';
        } else {
            $_SESSION["errorMsg"] = $errorMsg;
            header("Location: ./register.php?error=1");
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
         * Helper function to write the member data to the DB
         */
        function saveMemberToDB()
        {
            global $fname, $lname, $email, $contact, $pwd_hashed, $errorMsg, $success;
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
                $stmt = $conn->prepare("INSERT INTO tdgo.oasis_members (fname, lname, email, contact_num, password, user_type) VALUES (?, ?, ?, ?, ?, ?)");

                // Bind & execute the query statement:
                $stmt->bind_param("ssssss", $fname, $lname, $email, $contact, $pwd_hashed, $user_type);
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