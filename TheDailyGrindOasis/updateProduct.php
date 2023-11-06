<?php
// Initialize variables
$uname = $uimg = $udescription = $uprice = $ubean_species = $countryName = $acidity_rating = $uroast = $strength_rating = $ucid = $errorMsg = "";
$success = true;

// Validate Product Name
if (empty($_POST["uname"])) {
    $errorMsg .= "Product name is required.<br>";
    $success = false;
} else {
    $uname = sanitize_input($_POST["uname"]);
}

// Validate Product Image
$allowed_extensions = array("jpg", "jpeg", "png");
$error = $_FILES["uimg"]["error"];
$filetype = $_FILES["uimg"]["type"];
$filename = $_FILES["uimg"]["name"];
$tmp_name = $_FILES["uimg"]["tmp_name"];
$filesize = $_FILES["uimg"]["size"];

if ($error !== 4) {
    if ($error === 0) {
        if ($filesize < 1000000) {
            $extension = pathinfo($filename, PATHINFO_EXTENSION);
            if (in_array(strtolower($extension), $allowed_extensions)) {
                $new_img_name = uniqid("cPack-", true) . "." . $extension;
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
if (empty($_POST["udescription"])) {
    $errorMsg .= "Product description is required.<br>";
    $success = false;
} else {
    $udescription = sanitize_input($_POST["udescription"]);
}

// Validate Product Price
if (empty($_POST["uprice"])) {
    $errorMsg .= "Product name is required.<br>";
    $success = false;
} else {
    $uprice = sanitize_input($_POST["uprice"]);
}

// Validate Bean Species
if (empty($_POST["ubean_species"])) {
    $errorMsg .= "Bean species is required.<br>";
    $success = false;
} else {
    $ubean_species = sanitize_input($_POST["ubean_species"]);
}

// Validate Country
if (empty($_POST["ucountry"])) {
    $errorMsg .= "Country is required.<br>";
    $success = false;
} else {
    $selectedCountries = $_POST["ucountry"];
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
if (empty($_POST["uroast"])) {
    $errorMsg .= "Coffee roast is required.<br>";
    $success = false;
} else {
    $uroast = sanitize_input($_POST["uroast"]);
}

// Validate Coffee Strength
if (empty($_POST["strength_rating"])) {
    $errorMsg .= "Coffee strength rating is required.<br>";
    $success = false;
} else {
    $strength_rating = sanitize_input($_POST["strength_rating"]);
}

// Validate Product Category
if (empty($_POST["ucid"])) {
    $errorMsg .= "Product category is required.<br>";
    $success = false;
} else {
    $ucid = sanitize_input($_POST["ucid"]);
}


// Create database connection
$config = parse_ini_file('../../private/db-config.ini');
$conn = new mysqli($config['servername'], $config['username'], $config['password'], $config['dbname']);

// Check connection
if ($conn->connect_error) {
    $errorMsg = "Connection failed: " . $conn->connect_error;
    $success = false;
} else {
    if (isset($_POST['updateData'])) {
        // get form data
        $id = $_POST['uid'];
        $uname = $_POST['uname'];
        $uimg = $upload_path;
        $udescription = $_POST['udescription'];
        $uprice = $_POST['uprice'];
        $ubean_species = $_POST['ubean_species'];
        $countryName = $_POST['ucountry'];
        $acidity_rating = $_POST['acidity_rating'];
        $uroast = $_POST['uroast'];
        $strength_rating = $_POST['strength_rating'];
        $ucid = $_POST['ucid'];

        // Prepare the statement
        $stmt = $conn->prepare(
            "UPDATE tdgo.products SET pname=?, pimage=?, pdescription=?, pprice=?, bean_species=?, country_origin=?, acidity=?, roast=?, strength=?, category_id=? 
            WHERE product_id=?"
        );

        // Bind & execute the query statement
        $stmt->bind_param("sssdssdsddi", $uname, $uimg, $udescription, $uprice, $ubean_species, $countryName, $acidity_rating, $uroast, $strength_rating, $ucid, $id);
        $stmt->execute();
        $stmt->close();

        // Set a session variable to display the alert message on products table page
        session_start();
        $_SESSION['success_msg'] = "Product $name successfully updated";

        // redirect back to the products table page
        header("Location: admin.php");
        exit();
    }
}
$conn->close();


// Helper function to sanitize input
function sanitize_input($data)
{
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}