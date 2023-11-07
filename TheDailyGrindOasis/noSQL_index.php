<?php 

require_once "vendor/autoload.php";

use App\Models\Firestore;

$db = new Firestore();

print_r($db->getReview());

?>