<?php


namespace Google\Service\DataprocMetastore;

class GoogleCloudMetastoreV2ScheduledBackup extends \Google\Model
{
  
  public $backupLocation;
  
  public $cronSchedule;
  
  public $enabled;
  protected $latestBackupType = GoogleCloudMetastoreV2LatestBackup::class;
  protected $latestBackupDataType = '';
  
  public $nextScheduledTime;
  
  public $timeZone;

  
  public function setBackupLocation($backupLocation)
  {
    $this->backupLocation = $backupLocation;
  }
  
  public function getBackupLocation()
  {
    return $this->backupLocation;
  }
  
  public function setCronSchedule($cronSchedule)
  {
    $this->cronSchedule = $cronSchedule;
  }
  
  public function getCronSchedule()
  {
    return $this->cronSchedule;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setLatestBackup(GoogleCloudMetastoreV2LatestBackup $latestBackup)
  {
    $this->latestBackup = $latestBackup;
  }
  
  public function getLatestBackup()
  {
    return $this->latestBackup;
  }
  
  public function setNextScheduledTime($nextScheduledTime)
  {
    $this->nextScheduledTime = $nextScheduledTime;
  }
  
  public function getNextScheduledTime()
  {
    return $this->nextScheduledTime;
  }
  
  public function setTimeZone($timeZone)
  {
    $this->timeZone = $timeZone;
  }
  
  public function getTimeZone()
  {
    return $this->timeZone;
  }
}


class_alias(GoogleCloudMetastoreV2ScheduledBackup::class, 'Google_Service_DataprocMetastore_GoogleCloudMetastoreV2ScheduledBackup');
