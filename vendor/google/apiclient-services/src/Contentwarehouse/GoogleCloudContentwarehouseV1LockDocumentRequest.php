<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1LockDocumentRequest extends \Google\Model
{
  
  public $collectionId;
  protected $lockingUserType = GoogleCloudContentwarehouseV1UserInfo::class;
  protected $lockingUserDataType = '';

  
  public function setCollectionId($collectionId)
  {
    $this->collectionId = $collectionId;
  }
  
  public function getCollectionId()
  {
    return $this->collectionId;
  }
  
  public function setLockingUser(GoogleCloudContentwarehouseV1UserInfo $lockingUser)
  {
    $this->lockingUser = $lockingUser;
  }
  
  public function getLockingUser()
  {
    return $this->lockingUser;
  }
}


class_alias(GoogleCloudContentwarehouseV1LockDocumentRequest::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1LockDocumentRequest');
