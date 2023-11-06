<?php

// Initialize variables
$pname = $pimage = $pdescription = $price = $bean_species = $countryName = $acidity_rating = $roast = $strength_rating = $category_id = $errorMsg = "";
$success = true;
$allowed_extensions = array("jpg", "jpeg", "png");

include "includes/countrySelect.inc.php";

// Validate Product Name
if (empty($_POST["pname"])) {
    $errorMsg .= "Product name is required.<br>";
    $success = false;
} else {
    $pname = sanitize_input($_POST["pname"]);
}

// Check Product Image
$error = $_FILES["pimage"]["error"];
$filetype = $_FILES["pimage"]["type"];
$filename = $_FILES["pimage"]["name"];
$tmp_name = $_FILES["pimage"]["tmp_name"];
$filesize = $_FILES["pimage"]["size"];

if ($error !== 4) {
    if ($error === 0) {
        if ($filesize < 1000000) {
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            if (in_array(strtolower($extension), $allowed_extensions)) {
                $new_img_name = uniqid("cPack_", true) . "." . $extension;
                $upload_path = 'images/coffee/' . $new_img_name;
                move_uploaded_file($tmp_name, $upload_path);
            } else {
                $errorMsg .= "Please upload a valid file format (jpg, jpeg, png)<br>";
                $success = false;
            }
        } else {
            $errorMsg .= "File size must be less than 1MB.<br>";
            $success = false;
        }
    } else {
        $errorMsg .= "An error occurred while uploading the file.<br>";
        $success = false;
    }
}


// Validate Product Description
if (empty($_POST["pdescription"])) {
    $errorMsg .= "Product description is required.<br>";
    $success = false;
} else {
    $pdescription = sanitize_input($_POST["pdescription"]);
}

// Validate Price
if (empty($_POST["price"])) {
    $errorMsg .= "Product price is required.<br>";
    $success = false;
} else {
    $price = sanitize_input($_POST["price"]);
}

// Validate Bean Species
if (empty($_POST["bean_species"])) {
    $errorMsg .= "Bean species is required.<br>";
    $success = false;
} else {
    $bean_species = sanitize_input($_POST["bean_species"]);
}

// Validate Country
if (empty($_POST["country"])) {
    $errorMsg .= "Country is required.<br>";
    $success = false;
} else {
    $selectedCountries = $_POST["country"];
    $countryNames = array_map(function ($code) use ($countries) {
        return $countries[$code];
    }, $selectedCountries);
    $countryName = implode(', ', $countryNames);
}

// Validate Acidity Rating
if (empty($_POST["acidity_rating"])) {
    $errorMsg .= "Acidity rating is required.<br>";
    $success = false;
} else {
    $acidity_rating = sanitize_input($_POST["acidity_rating"]);
}

// Validate Coffee Roast
if (empty($_POST["roast"])) {
    $errorMsg .= "Coffee roast is required.<br>";
    $success = false;
} else {
    $roast = sanitize_input($_POST["roast"]);
}

// Validate Coffee Strength
if (empty($_POST["strength_rating"])) {
    $errorMsg .= "Coffee strength rating is required.<br>";
    $success = false;
} else {
    $strength_rating = sanitize_input($_POST["strength_rating"]);
}

// Validate Product Category
if (empty($_POST["category"])) {
    $errorMsg .= "Product category is required.<br>";
    $success = false;
} else {
    $category_id = sanitize_input($_POST["category"]);
}

// Save product data into database
saveProductToDB();
if ($success) {
    header("Location: ./admin.php");
    exit;
} else {
    echo "<h1>Error adding product</h1>";
    echo "<p>" . $errorMsg . "</p>";
}

// Helper function to sanitize input
function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Helper function to write product data to DB
function saveProductToDB()
{
    global $pname, $upload_path, $pdescription, $price, $bean_species, $countryName, $acidity_rating, $roast, $strength_rating, $category_id, $errorMsg, $success;

    // Create database connection
    $config = parse_ini_file('../../private/db-config.ini');
    $conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

    // Check connection
    if ($conn->connect_error) {
        $errorMsg = "Connection failed: " . $conn->connect_error;
        $success = false;
    } else {
        // Prepare the statement:
        $stmt = $conn->prepare("INSERT INTO tdgo.products(pname, pimage, pdescription, pprice, bean_species, country_origin, acidity, roast, strength, category_id) VALUES(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

        // Bind & execute the query statement
        $stmt->bind_param("sssdssdsdd", $pname, $upload_path, $pdescription, $price, $bean_species, $countryName, $acidity_rating, $roast, $strength_rating, $category_id);
        if (!$stmt->execute()) {
            $errorMsg = "Execute failed: (" . $stmt->errno . ") " . $stmt->error;
            $success = false;
        }
        $stmt->close();

        session_start();
        $_SESSION['success_msg'] = "Product $pname successfully added";
        header("Location: admin.php");
        exit();
    }
}

$conn->close();
