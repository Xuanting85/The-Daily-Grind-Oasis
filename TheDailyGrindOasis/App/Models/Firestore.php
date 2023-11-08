<?php

namespace App\Models;

use Google\Cloud\Firestore\FirestoreClient;
use Google\Cloud\Firestore\DocumentReference;
use Google\Cloud\Firestore\CollectionReference;

class Firestore
{

    private FirestoreClient $firestore;
    private string $collectionName;
    private string $documentName;

    public function __construct()
    {
        $this->firestore = new FirestoreClient([
            "keyFilePath" => "keys/firebase_credentials.json"
        ]);
    }

    public function setCollectionName(string $name): Firestore
    {
        $this->collectionName = $name;
        return $this;
    }

    public function setDocumentName(string $name): Firestore
    {
        !empty($this->collectionName) || die("Collection Name is required! Please use the setCollectionName() function.");
        $this->documentName = $name;
        return $this;
    }

    public function getDocument(): ?DocumentReference
    {
        !empty($this->documentName) || die("Document Name is required! Please use the setDocumentName() function.");
        $collection = $this->firestore->collection($this->collectionName);

        if (!$collection->documents()->isEmpty()) {
            return $collection->document($this->documentName);
        }
        return null;
    }

    public function getData(string $key = "")
    {
        if (!empty($key)) {
            return $this->getDocument()->snapshot()->get($key);
        } else {
            return $this->getDocument()->snapshot()->data();
        }
    }

    public function newDocument(array $data): string
    {
        !empty($this->collectionName) || die("Please provide the collection name with setCollectionName(name) function before deleting the document.");
        return $this->firestore->collection($this->collectionName)->add($data)->id();
    }

    public function deleteDocument(string $name): array
    {
        !empty($this->collectionName) || die("Please provide the collection name with setCollectionName(name) function before deleting the document.");
        return $this->firestore->collection($this->collectionName)->document($name)->delete();
    }

    public function updateDocument(string $key, $value)
    {
        !empty($this->collectionName) || die("Please provide the collection name with setCollectionName(name) function before updating the document.");
        $status = $this->firestore->collection($this->collectionName)->document($this->documentName)->update([
            [
                "path" => $key,
                "value" => $value,  // value can be string or array
            ]
        ], [
            "merge" => true,
        ]);

        return $status["updateTime"];
    }
}
