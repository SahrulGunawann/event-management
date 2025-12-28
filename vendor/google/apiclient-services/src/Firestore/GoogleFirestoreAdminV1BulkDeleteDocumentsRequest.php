<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1BulkDeleteDocumentsRequest extends \Google\Collection
{
  protected $collection_key = 'namespaceIds';
  
  public $collectionIds;
  
  public $namespaceIds;

  
  public function setCollectionIds($collectionIds)
  {
    $this->collectionIds = $collectionIds;
  }
  
  public function getCollectionIds()
  {
    return $this->collectionIds;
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


class_alias(GoogleFirestoreAdminV1BulkDeleteDocumentsRequest::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1BulkDeleteDocumentsRequest');
