<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2LatestBackup extends \Google\Model
{
  
  public $backupId;
  
  public $duration;
  
  public $startTime;
  
  public $state;

  
  public function setBackupId($backupId)
  {
    $this->backupId = $backupId;
  }
  
  public function getBackupId()
  {
    return $this->backupId;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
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


class_alias(GoogleCloudMetastoreV2LatestBackup::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2LatestBackup');
