<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1Stats extends \Google\Model
{
  
  public $documentCount;
  
  public $indexCount;
  
  public $sizeBytes;

  
  public function setDocumentCount($documentCount)
  {
    $this->documentCount = $documentCount;
  }
  
  public function getDocumentCount()
  {
    return $this->documentCount;
  }
  
  public function setIndexCount($indexCount)
  {
    $this->indexCount = $indexCount;
  }
  
  public function getIndexCount()
  {
    return $this->indexCount;
  }
  
  public function setSizeBytes($sizeBytes)
  {
    $this->sizeBytes = $sizeBytes;
  }
  
  public function getSizeBytes()
  {
    return $this->sizeBytes;
  }
}


class_alias(GoogleFirestoreAdminV1Stats::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1Stats');
