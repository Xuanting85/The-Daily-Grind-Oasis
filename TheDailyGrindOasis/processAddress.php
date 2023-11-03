<?php
    session_start();

    $fname = $lname = $email = $contact = $errorMsg = "";
    $country = $block_num = $street_name = $building_name = $unit_num = $postal_code = "";
    $success = true;
    
    // initialise country
    if (empty($_POST["country"])) {
        $errorMsg .= "Country is required.<br>";
        $success = false;
    } else {
        $country = sanitize_input($_POST["country"]);
    }
    
    //initialise block
    if (empty($_POST["block_num"])) {
        $errorMsg .= "Block number is required.<br>";
        $success = false;
    } else {
        $block_num = sanitize_input($_POST["block_num"]);
    }
    
    //initialise street
    if (empty($_POST["street_name"])) {
        $errorMsg .= "Street name is required.<br>";
        $success = false;
    } else {
        $street_name = sanitize_input($_POST["street_name"]);
    }

    //initialise building name, building name not so important 
    if (!empty($_POST["building_name"])) {
        $building_name = sanitize_input($_POST["building_name"]);
    }
    
    //init unit_num 
    if (empty($_POST["unit_num"])) {
        $errorMsg .= "Unit number is required.<br>";
        $success = false;
    } else {
        $street = sanitize_input($_POST["unit_num"]);
    }
    
    //initiialise postal_code 
    if (empty($_POST["postal_code"])) {
        $errorMsg .= "Postal code is required.<br>";
        $success = false;
    } else {
        $building = sanitize_input($_POST["postal_code"]);
    }
    
    
    if($success){
        // Create database connection.
        $config = parse_ini_file('../../private/db-config.ini');
        $conn = new mysqli($config['servername'], $config['username'],
                $config['password'], $config['dbname']);
        
        // Check connection
        if ($conn->connect_error) {
            echo "Connection failed";
        } else {
            /*Prepare the block_numment:
            $stmt = $conn->prepare("UPDATE tdgo.playpulse_members SET fname=?, lname=?, email=?, contact_no=?, profile_pic=? WHERE member_id=?;");

            // Bind & execute the query block_numment:
            $stmt->bind_param("ssssss", $fname, $lname, $email, $contact, $upload_path, $_SESSION['user_id']);
            $stmt->execute();*/
            if($country != ""){
                $stmt = $conn->prepare("INSERT INTO tdgo.address(country, block_num, street_name, building_name, unit_num, postal_code, member_id) "
                    . "VALUES (?, ?, ?, ?, ?, ?, ?, ?) "
                    . "ON DUPLICATE KEY UPDATE country=?, block_num=?, street_name=?, building_name=?, unit_num=?, postal_code=?, member_id=? ;");

                // Bind & execute the query block_numment:
                $stmt->bind_param("ssssssssssssssss", $country, $block_num, $street_name, $postal_code, $unit_num, $street, $building, $_SESSION['user_id'], $country, $block_num, $street_name, $building_name, $unit_num, $postal_code, $_SESSION['user_id']);
                $stmt->execute();
            }

            

            $stmt->close();
        }
        $conn->close();
    }
    
    $_SESSION['user'] = $fname." ".$lname;
    header("Location: ./profile.php");
    exit;

    function sanitize_input($data) {
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }
?>