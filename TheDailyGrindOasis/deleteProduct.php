<?php
if (isset($_POST['deleteData'])) {
    // Retrieve the product ID to be deleted
    $delId = $_POST['delId'];

    // Create database connection
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
        $success = false;
    } else {
        // Delete the product
        $stmt_delete = $conn->prepare("DELETE FROM tdgo.products WHERE product_id=?");
        $stmt_delete->bind_param("s", $delId);
        if ($stmt_delete->execute()) {
            $success = true;
            $errorMsg = "";
        } else {
            $errorMsg = "Execute failed: (" . $stmt_delete->errno . ") " . $stmt_delete->error;
            $success = false;
        }
        $stmt_delete->close();

        // Set a session variable to display the alert message on the products table page
        session_start();
        if ($success) {
            $_SESSION['success_msg'] = "Product ID: $delId successfully deleted";
        } else {
            $_SESSION['error_msg'] = "Failed to delete product: $errorMsg";
        }

        // Redirect back to the products table page
        header("Location: admin.php");
        exit();
    }
    $conn->close();
}
