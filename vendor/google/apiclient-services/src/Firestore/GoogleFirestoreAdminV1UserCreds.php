<?php


namespace Google\Service\Firestore;

class GoogleFirestoreAdminV1UserCreds extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLED = 'ENABLED';
  
  public const STATE_DISABLED = 'DISABLED';
  
  public $createTime;
  
  public $name;
  protected $resourceIdentityType = GoogleFirestoreAdminV1ResourceIdentity::class;
  protected $resourceIdentityDataType = '';
  
  public $securePassword;
  
  public $state;
  
  public $updateTime;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceIdentity(GoogleFirestoreAdminV1ResourceIdentity $resourceIdentity)
  {
    $this->resourceIdentity = $resourceIdentity;
  }
  
  public function getResourceIdentity()
  {
    return $this->resourceIdentity;
  }
  
  public function setSecurePassword($securePassword)
  {
    $this->securePassword = $securePassword;
  }
  
  public function getSecurePassword()
  {
    return $this->securePassword;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleFirestoreAdminV1UserCreds::class, 'Google_Service_Firestore_GoogleFirestoreAdminV1UserCreds');
