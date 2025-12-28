<?php


namespace Google\Service\Firebasestorage;

class GoogleFirebaseStorageControlplaneV1alphaMigrateLocationDestructivelyMetadata extends \Google\Model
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


class_alias(GoogleFirebaseStorageControlplaneV1alphaMigrateLocationDestructivelyMetadata::class, 'Google_Service_Firebasestorage_GoogleFirebaseStorageControlplaneV1alphaMigrateLocationDestructivelyMetadata');
