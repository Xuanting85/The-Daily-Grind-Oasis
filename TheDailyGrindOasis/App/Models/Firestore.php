<?php 

namespace App\Models;

use Google\Cloud\Firestore\FirestoreClient;
use Google\Cloud\Firestore\CollectionReference;
use Google\Cloud\Firestore\DocumentReference;

class Firestore {

    private FirestoreClient $firestore;

    public function __construct() 
    {
        $this->firestore = new FirestoreClient([
            "keyFilePath" => "keys/firebase_credentials.json"
        ]);
    }

    public function getReview(): array
    {
        return $this->firestore->collection(name:"reviews")->document(documentId:"IxMeJYMH2Pb4m9InQ6Sn")->snapshot()->data();
    }
}
