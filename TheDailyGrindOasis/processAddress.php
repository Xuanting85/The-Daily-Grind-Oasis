<?php
session_start();

$block_num = $street_name = $unit_num = $building_name = $country = $postal_code = "";
$errorMsg = "";
$success = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize data input
    if (!empty($_POST["block_num"])) {
        $block_num = sanitize_input($_POST["block_num"]);
    }

    if (empty($_POST["street_name"])) {
        $errorMsg .= "Street name is required.<br>";
        $success = false;
    } else {
        $street_name = sanitize_input($_POST["street_name"]);
    }

    if (empty($_POST["unit_num"])) {
        $errorMsg .= "Unit number is required.<br>";
        $success = false;
    } else {
        $unit_num = sanitize_input($_POST["unit_num"]);
    }

    $building_name = sanitize_input($_POST["building_name"]);

    if (empty($_POST["country"])) {
        $errorMsg .= "Country is required.<br>";
        $success = false;
    } else {
        $country = sanitize_input($_POST["country"]);
    }

    if (empty($_POST["postal_code"])) {
        $errorMsg .= "Postal code is required.<br>";
        $success = false;
    } else {
        $postal_code = sanitize_input($_POST["postal_code"]);
    }

    if ($success) {
        saveAddressToDB($block_num, $street_name, $unit_num, $building_name, $country, $postal_code);
    } else {
        $_SESSION['error_message'] = $errorMsg;
        header("Location: ./profile.php");
        exit;
    }
}

function saveAddressToDB($block_num, $street_name, $unit_num, $building_name, $country, $postal_code)
{
    // Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        $_SESSION['error_message'] = "Connection failed: " . $conn->connect_error;
        header("Location: ./profile.php");
        exit;
    }

    // Prepare Statement
    $stmt = $conn->prepare("INSERT INTO tdgo.address (block_num, street_name, unit_num, building_name, country, postal_code, member_id) "
        . "VALUES (?, ?, ?, ?, ?, ?, ?) "
        . "ON DUPLICATE KEY UPDATE block_num=?, street_name=?, unit_num=?, building_name=?, country=?, postal_code=?, member_id=?;");

    // Bind parameters
    $stmt->bind_param("issssiiissssii", $block_num, $street_name, $unit_num, $building_name, $country, $postal_code, $_SESSION['user_id'], $block_num, $street_name, $unit_num, $building_name, $country, $postal_code, $_SESSION['user_id']);

    // Execute query
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Address details updated successfully!";
    } else {
        $_SESSION['error_message'] = "Error updating address details: " . $stmt->error;
        // Add this line to see the actual error.
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();

    header("Location: ./profile.php");
    exit;
}

function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>