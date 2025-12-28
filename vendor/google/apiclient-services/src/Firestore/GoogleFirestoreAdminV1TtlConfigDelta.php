<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1TtlConfigDelta extends \Google\Model
{
  
  public const CHANGE_TYPE_CHANGE_TYPE_UNSPECIFIED = 'CHANGE_TYPE_UNSPECIFIED';
  
  public const CHANGE_TYPE_ADD = 'ADD';
  
  public const CHANGE_TYPE_REMOVE = 'REMOVE';
  
  public $changeType;

  
  public function setChangeType($changeType)
  {
    $this->changeType = $changeType;
  }
  
  public function getChangeType()
  {
    return $this->changeType;
  }
}


class_alias(GoogleFirestoreAdminV1TtlConfigDelta::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1TtlConfigDelta');
