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
                <div class="col">
                    <div class="card-body p-4">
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
                        if (isset($_SESSION['user_id'])) {
                            // User is logged in
                            $userId = $_SESSION['user_id'];
                            $email = $_SESSION['email'];
                        }
                        $query = "SELECT
                            cart.cart_id,
                            cart.cart_quantity
                            cart.product_id,
                            oasis_members.member_id,
                            oasis_members.email,
                            products.pname,
                            products.pprice,
                            products.pimage,
                            products.pdescription,
                            
                        FROM
                            tdgo.cart c
                        JOIN
                            tdgo.oasis_members m ON c.email = m.email
                        JOIN
                            tdgo.products p ON c.product_id = p.product_id
                        WHERE
                            m.member_id = :user_id;";
                        $result = mysqli_query($conn, $query);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                echo '<div class="card mb-3">
                                        <div class="card-body">
                                            <div class="d-flex justify-content-between">
                                                <div class="d-flex flex-row align-items-center">
                                                    <div>
                                                        <img src="' . $row['pimage'] . '" class="img-fluid rounded-3" alt="Shopping item" style="width: 65px;">
                                                    </div>
                                                    <div class="ms-3">
                                                        <h5>' . $row['pname'] . '</h5>
                                                        <p class="small mb-0">' . $row['pdescription'] . '</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex flex-row align-items-center">
                                                    <div style="width: 50px;">
                                                        <h5 class="fw-normal mb-0">' . $row['cart_quantity'] . '</h5>
                                                    </div>
                                                    <div style="width: 80px;">
                                                        <h5 class="mb-0">$' . $row['pprice'] . '</h5>
                                                    </div>
                                                    <a href="#!" style="color: #cecece;"><i class="fas fa-trash-alt"></i></a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>';
                            }
                        } else {
                            echo "<p>Your cart is empty.</p>";
                        }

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