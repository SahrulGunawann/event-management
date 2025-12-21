<?php


namespace Google\Service\Firebasestorage;

class GoogleFirebaseStorageControlplaneV1betaMigrateLocationDestructivelyMetadata extends \Google\Model
{
  
  public $createTime;
  
  public $lastUpdateTime;
  
  public $state;

  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setLastUpdateTime($lastUpdateTime)
  {
    $this->lastUpdateTime = $lastUpdateTime;
  }
  
  public function getLastUpdateTime()
  {
    return $this->lastUpdateTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(GoogleFirebaseStorageControlplaneV1betaMigrateLocationDestructivelyMetadata::class, 'Google_Service_Firebasestorage_GoogleFirebaseStorageControlplaneV1betaMigrateLocationDestructivelyMetadata');
