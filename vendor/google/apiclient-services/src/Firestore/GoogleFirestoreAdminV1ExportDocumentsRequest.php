<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1ExportDocumentsRequest extends \Google\Collection
{
  protected $collection_key = 'namespaceIds';
  
  public $collectionIds;
  
  public $namespaceIds;
  
  public $outputUriPrefix;
  
  public $snapshotTime;

  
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
  
  public function setOutputUriPrefix($outputUriPrefix)
  {
    $this->outputUriPrefix = $outputUriPrefix;
  }
  
  public function getOutputUriPrefix()
  {
    return $this->outputUriPrefix;
  }
  
  public function setSnapshotTime($snapshotTime)
  {
    $this->snapshotTime = $snapshotTime;
  }
  
  public function getSnapshotTime()
  {
    return $this->snapshotTime;
  }
}


class_alias(GoogleFirestoreAdminV1ExportDocumentsRequest::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1ExportDocumentsRequest');
