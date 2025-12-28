<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ImportDocumentsRequest extends \Google\Collection
{
  protected $collection_key = 'namespaceIds';
  
  public $collectionIds;
  
  public $inputUriPrefix;
  
  public $namespaceIds;

  
  public function setCollectionIds($collectionIds)
  {
    $this->collectionIds = $collectionIds;
  }
  
  public function getCollectionIds()
  {
    return $this->collectionIds;
  }
  
  public function setInputUriPrefix($inputUriPrefix)
  {
    $this->inputUriPrefix = $inputUriPrefix;
  }
  
  public function getInputUriPrefix()
  {
    return $this->inputUriPrefix;
  }
  
  public function setNamespaceIds($namespaceIds)
  {
    $this->namespaceIds = $namespaceIds;
  }
  
  public function getNamespaceIds()
  {
    return $this->namespaceIds;
  }
}


class_alias(GoogleFirestoreAdminV1ImportDocumentsRequest::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ImportDocumentsRequest');
