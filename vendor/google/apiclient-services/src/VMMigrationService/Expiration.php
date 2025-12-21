<?php


namespace Google\Service\VMMigrationService;

class Expiration extends \Google\Model
{
  
  public $expireTime;
  
  public $extendable;
  
  public $extensionCount;

  
  public function setExpireTime($expireTime)
  {
    $this->expireTime = $expireTime;
  }
  
  public function getExpireTime()
  {
    return $this->expireTime;
  }
  
  public function setExtendable($extendable)
  {
    $this->extendable = $extendable;
  }
  
  public function getExtendable()
  {
    return $this->extendable;
  }
  
  public function setExtensionCount($extensionCount)
  {
    $this->extensionCount = $extensionCount;
  }
  
  public function getExtensionCount()
  {
    return $this->extensionCount;
  }
}


class_alias(Expiration::class, 'Google_Service_VMMigrationService_Expiration');
