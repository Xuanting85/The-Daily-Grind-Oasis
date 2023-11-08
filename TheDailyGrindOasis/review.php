<?php 

require_once "vendor/autoload.php";

use App\Models\Firestore;

$db = new Firestore();

$collection = $db->setCollectionName("reviews");

// // Add new review document
// $res = $collection->newDocument([
//     "description" => "test document add",
//     "member_id" => 7,
//     "product_id" => 5,
//     "rating" => 4,
// ]);

// print_r($res);

// // Delete review document
// $res = $collection->deleteDocument(name:"8406a3c0ee83493494cb");
// print_r($res);

// Update existing review document
$res = $collection->setDocumentName(name:"a5508f4df6ad47a88b55")->updateDocument("rating", 2);
print_r($res);

?>