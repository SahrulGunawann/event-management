<?php


namespace Google\Service\Analytics;

class UserDeletionRequest extends \Google\Model
{
  
  public $deletionRequestTime;
  
  public $firebaseProjectId;
  protected $idType = UserDeletionRequestId::class;
  protected $idDataType = '';
  
  public $kind;
  
  public $propertyId;
  
  public $webPropertyId;

  
  public function setDeletionRequestTime($deletionRequestTime)
  {
    $this->deletionRequestTime = $deletionRequestTime;
  }
  
  public function getDeletionRequestTime()
  {
    return $this->deletionRequestTime;
  }
  
  public function setFirebaseProjectId($firebaseProjectId)
  {
    $this->firebaseProjectId = $firebaseProjectId;
  }
  
  public function getFirebaseProjectId()
  {
    return $this->firebaseProjectId;
  }
  
  public function setId(UserDeletionRequestId $id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setPropertyId($propertyId)
  {
    $this->propertyId = $propertyId;
  }
  
  public function getPropertyId()
  {
    return $this->propertyId;
  }
  
  public function setWebPropertyId($webPropertyId)
  {
    $this->webPropertyId = $webPropertyId;
  }
  
  public function getWebPropertyId()
  {
    return $this->webPropertyId;
  }
}


class_alias(UserDeletionRequest::class, 'Google_Service_Analytics_UserDeletionRequest');
