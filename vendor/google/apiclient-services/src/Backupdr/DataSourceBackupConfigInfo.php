<?php


namespace Google\Service\Backupdr;

class DataSourceBackupConfigInfo extends \Google\Model
{
  
  public const LAST_BACKUP_STATE_LAST_BACKUP_STATE_UNSPECIFIED = 'LAST_BACKUP_STATE_UNSPECIFIED';
  
  public const LAST_BACKUP_STATE_FIRST_BACKUP_PENDING = 'FIRST_BACKUP_PENDING';
  
  public const LAST_BACKUP_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const LAST_BACKUP_STATE_FAILED = 'FAILED';
  
  public const LAST_BACKUP_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  
  public $lastBackupState;
  
  public $lastSuccessfulBackupConsistencyTime;

  
  public function setLastBackupState($lastBackupState)
  {
    $this->lastBackupState = $lastBackupState;
  }
  
  public function getLastBackupState()
  {
    return $this->lastBackupState;
  }
  
  public function setLastSuccessfulBackupConsistencyTime($lastSuccessfulBackupConsistencyTime)
  {
    $this->lastSuccessfulBackupConsistencyTime = $lastSuccessfulBackupConsistencyTime;
  }
  
  public function getLastSuccessfulBackupConsistencyTime()
  {
    return $this->lastSuccessfulBackupConsistencyTime;
  }
}


class_alias(DataSourceBackupConfigInfo::class, 'Google_Service_Backupdr_DataSourceBackupConfigInfo');
