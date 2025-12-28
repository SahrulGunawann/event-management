<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1IndexConfigDelta extends \Google\Model
{
  
  public const CHANGE_TYPE_CHANGE_TYPE_UNSPECIFIED = 'CHANGE_TYPE_UNSPECIFIED';
  
  public const CHANGE_TYPE_ADD = 'ADD';
  
  public const CHANGE_TYPE_REMOVE = 'REMOVE';
  
  public $changeType;
  protected $indexType = GoogleFirestoreAdminV1Index::class;
  protected $indexDataType = '';

  
  public function setChangeType($changeType)
  {
    $this->changeType = $changeType;
  }
  
  public function getChangeType()
  {
    return $this->changeType;
  }
  
  public function setIndex(GoogleFirestoreAdminV1Index $index)
  {
    $this->index = $index;
  }
  
  public function getIndex()
  {
    return $this->index;
  }
}


class_alias(GoogleFirestoreAdminV1IndexConfigDelta::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1IndexConfigDelta');
