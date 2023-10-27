<head>
    <?php include "includes/head.inc.php"; ?>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>

    <main class="container">
        <?php

        // Initialize variables
        $id = $email = $pwd = $errorMsg = "";
        $success = true;

        // Validate email
        if (empty($_POST["email"])) {
            $errorMsg .= "<li>Email is required.<\li>";
            $success = false;
        } else {
            $email = sanitize_input($_POST["email"]);
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorMsg .= "<li>Invalid email format.<\li>";
                $success = false;
            }
        }

        // Validate password
        if (empty($_POST["password"])) {
            $errorMsg .= "<li>Password is required.<\li>";
            $success = false;
        } else {
            $pwd = $_POST["password"];
        }
        authenticateUser();

        if ($success) {
            if ($success) {
                // Login successful, display user info
                $_SESSION['loggedin'] = true;
                $_SESSION['user'] = $fname . " " . $lname;
                $_SESSION['user_id'] = $id;
                $_SESSION['email'] = $email;
                $_SESSION['user_type'] = $user_type;
                header("Location: ./index.php");

                exit;
            } else {
                $_SESSION["errorMsg"] = $errorMsg;
                header("Location: ./login.php?error=1");
                exit;
            }
        } else {
            $_SESSION["errorMsg"] = $errorMsg;
            header("Location: ./login.php?error=1");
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
         * Helper function to authenticate the login.
         */

        function authenticateUser()
        {
            global $id, $fname, $lname, $email, $pwd_hashed, $user_type, $errorMsg, $success;

            // Create database connection.
            $config = parse_ini_file('../../private/db-config.ini');
            $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

            // Check connection
            if ($conn->connect_error) {
                $errorMsg = "<li>Connection failed: " . $conn->connect_error . "</li>";
                $success = false;
            } else {
                // Prepare the statement:
                $stmt = $conn->prepare("SELECT * FROM oasis_members WHERE email=?");

                // Bind & execute the query statement:
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();
                if ($result->num_rows > 0) {
                    // Note that email field is unique, so should only have one row in the result set.
                    $row = $result->fetch_assoc();
                    $id = $row["member_id"];
                    $fname = $row["fname"];
                    $lname = $row["lname"];
                    $pwd_hashed = $row["password"];
                    $user_type = $row["user_type"];

                    // Check if the password matches:
                    if (!password_verify($_POST["password"], $pwd_hashed)) {
                        // Don't be too specific with the error message - hackers don't
                        // need to know which one they got right or wrong. :)
                        $errorMsg = "<li>Email or password is incorrect</li>";
                        $success = false;
                    }
                } else {
                    $errorMsg = "<li>Email or password is incorrect</li>";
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