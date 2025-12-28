<?php


namespace Google\Service\VMMigrationService;

class ReplicationSync extends \Google\Model
{
  
  public $lastSyncTime;

  
  public function setLastSyncTime($lastSyncTime)
  {
    $this->lastSyncTime = $lastSyncTime;
  }
  
  public function getLastSyncTime()
  {
    return $this->lastSyncTime;
  }
}


class_alias(ReplicationSync::class, 'Google_Service_VMMigrationService_ReplicationSync');
