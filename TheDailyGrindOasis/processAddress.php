<?php
session_start();
//block_num, street_name, unit_num, building_name, country, postal_code, member_id
$block_num = $street_name = $unit_num = $building_name = $country = $postal_code = "";
$errorMsg = "";
//$success = true;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Debugging: Check if POST data is being received properly
    var_dump($_POST); // Check the received POST data

    $block_num = sanitize_input($_POST["block_num"]);
    $street_name = sanitize_input($_POST["street_name"]);
    $unit_num = sanitize_input($_POST["unit_num"]);
    $building_name = sanitize_input($_POST["building_name"]);
    $country = sanitize_input($_POST["country"]);
    $postal_code = sanitize_input($_POST["postal_code"]);

    //EXTRACT FORM DATA   
    //initialise block
    if (empty($_POST["block_num"])) {
        $errorMsg .= "<li>Block number is required.</li>";
        $success = false;
    } else {
        $block_num = sanitize_input($_POST["block_num"]);
    }
    
    //initialise street
    if (empty($_POST["street_name"])) {
        $errorMsg .= "<li>Street name is required.</li>";
        $success = false;
    } else {
        $street_name = sanitize_input($_POST["street_name"]);
    }

     //init unit_num 
    if (empty($_POST["unit_num"])) {
        $errorMsg .= "<li>Unit number is required.</li>";
        $success = false;
    } else {
        $unit_num = sanitize_input($_POST["unit_num"]);
    }

    //initialise building name, building name not so important 
    if (!empty($_POST["building_name"])) {
        $building_name = sanitize_input($_POST["building_name"]);
    }
    
    // initialise country
    if (empty($_POST["country"])) {
        $errorMsg .= "<li>Country is required.</li>";
        $success = false;
    } else {
        $country = sanitize_input($_POST["country"]);
    }

    //initiialise postal_code 
    if (empty($_POST["postal_code"])) {
        $errorMsg .= "<li>Postal code is required.</li>";
        $success = false;
    } else {
        $postal_code = sanitize_input($_POST["postal_code"]);
    }
    
    // Debugging: Display any errors detected
    if (!empty($errorMsg)) {
        $_SESSION['error_message'] = $errorMsg;
        header("Location: ./profile.php");
        exit;
    }
}
    
if($success){
    // Create database connection.
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'],
            $config['password'], $config['dbname']);
        
    // Check connection
    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
        $success = false;
    } else {
        $stmt = $conn->prepare("INSERT INTO tdgo.address (block_num, street_name, unit_num, building_name, country, postal_code, member_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE    
            block_num = VALUES(block_num), street_name = VALUES(street_name), unit_num = VALUES(unit_num), 
            building_name = VALUES(building_name), country = VALUES(country), postal_code = VALUES(postal_code)");


        // Bind parameters
        $stmt->bind_param("ssssssssssssss",
            //$block_num, $street_name, $unit_num, $building_name, $country, $postal_code, $_SESSION['user_id'],
            $block_num, $street_name, $unit_num, $building_name, $country, $postal_code, $_SESSION['user_id']
        );

        // Execute query
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Address details updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating address details: " . $conn->error;
        }

        $stmt->close();
        $conn->close();

        header("Location: ./profile.php");
        exit;
    }
}

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>