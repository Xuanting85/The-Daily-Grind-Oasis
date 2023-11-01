<?php
// Connect to MongoDB
$mongoClient = new MongoDB\Client("mongodb://mongo:27017");

// Select the database and collection
$database = $mongoClient->selectDatabase('your_actual_database_name');
$collection = $database->selectCollection('your_actual_collection_name');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data (add validation/sanitization as needed)
    $fullName = $_POST['fullName'];
    $email = $_POST['email'];
    $category = $_POST['category'];
    $content = $_POST['content'];

    // Create a document to insert into the collection
    $document = [
        'fullName' => $fullName,
        'email' => $email,
        'category' => $category,
        'content' => $content,
        'timestamp' => new MongoDB\BSON\UTCDateTime(),
    ];

    // Insert the document into the collection
    $result = $collection->insertOne($document);

    if ($result->getInsertedCount() > 0) {
        // Data has been successfully inserted
        echo "Enquiry submitted successfully.";
    } else {
        // Failed to insert data
        echo "Error: Unable to submit the enquiry.";
    }
}
?>
