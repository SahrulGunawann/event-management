<?php


namespace Google\Service\WorkloadManager;

class BackupProperties extends \Google\Model
{
  
  public const LATEST_BACKUP_STATUS_BACKUP_STATE_UNSPECIFIED = 'BACKUP_STATE_UNSPECIFIED';
  
  public const LATEST_BACKUP_STATUS_BACKUP_STATE_SUCCESS = 'BACKUP_STATE_SUCCESS';
  
  public const LATEST_BACKUP_STATUS_BACKUP_STATE_FAILURE = 'BACKUP_STATE_FAILURE';
  
  public $latestBackupStatus;
  
  public $latestBackupTime;

  
  public function setLatestBackupStatus($latestBackupStatus)
  {
    $this->latestBackupStatus = $latestBackupStatus;
  }
  
  public function getLatestBackupStatus()
  {
    return $this->latestBackupStatus;
  }
  
  public function setLatestBackupTime($latestBackupTime)
  {
    $this->latestBackupTime = $latestBackupTime;
  }
  
  public function getLatestBackupTime()
  {
    return $this->latestBackupTime;
  }
}


class_alias(BackupProperties::class, 'Google_Service_WorkloadManager_BackupProperties');
