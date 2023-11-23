<head>
    <?php include "includes/head.inc.php"; ?>
    <link rel="stylesheet" href="css/cartAct.css">
    <title>Cart Activity</title>
</head>

<body>
    <?php include "includes/nav.inc.php"; ?>

    <?php
    session_start();

    if (!isset($_SESSION["loggedin"]) || !isset($_SESSION["user_type"]) || $_SESSION["loggedin"] !== true || $_SESSION["user_type"] !== "admin") {
        // user is not logged in or not logged in as an admin, show warning message
        include "forbiddenAccess.php";
        exit();
    }
    ?>

    <header class="mt-4">
        <h2>Users' Cart Activities Log</h2>
    </header>

    <div class="container mt-4">
        <table id="cartActivityTable" class="table table-bordered">
            <thead>
                <tr>
                    <th>Event Type</th>
                    <th>Email</th>
                    <th>Product ID</th>
                    <th>Product Name</th>
                    <th>Status</th>
                    <th>Event Timestamp</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Create database connection.
                $config = parse_ini_file('../../private/db-config.ini');
                $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

                // Check connection
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                // Fetch data from the joined tables
                $query = "SELECT al.event_type, al.email, al.product_id, p.pname, al.status, al.event_timestamp
                          FROM tdgo.audit_log al
                          JOIN tdgo.products p ON al.product_id = p.product_id";
                $result = $conn->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>{$row['event_type']}</td>";
                        echo "<td>{$row['email']}</td>";
                        echo "<td>{$row['product_id']}</td>";
                        echo "<td>{$row['pname']}</td>";
                        echo "<td>{$row['status']}</td>";
                        echo "<td>{$row['event_timestamp']}</td>";
                        echo "</tr>";
                    }
                } else {
                    echo '<tr><td colspan="6">No data available</td></tr>';
                }
                $conn->close();
                ?>
            </tbody>
        </table>
    </div>

    <?php include "includes/footer.inc.php"; ?>
</body>