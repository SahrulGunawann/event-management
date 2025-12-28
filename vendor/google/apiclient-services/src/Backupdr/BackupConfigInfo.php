<?php


namespace Google\Service\Backupdr;

class BackupConfigInfo extends \Google\Model
{
  
  public const LAST_BACKUP_STATE_LAST_BACKUP_STATE_UNSPECIFIED = 'LAST_BACKUP_STATE_UNSPECIFIED';
  
  public const LAST_BACKUP_STATE_FIRST_BACKUP_PENDING = 'FIRST_BACKUP_PENDING';
  
  public const LAST_BACKUP_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const LAST_BACKUP_STATE_FAILED = 'FAILED';
  
  public const LAST_BACKUP_STATE_PERMISSION_DENIED = 'PERMISSION_DENIED';
  protected $backupApplianceBackupConfigType = BackupApplianceBackupConfig::class;
  protected $backupApplianceBackupConfigDataType = '';
  protected $gcpBackupConfigType = GcpBackupConfig::class;
  protected $gcpBackupConfigDataType = '';
  protected $lastBackupErrorType = Status::class;
  protected $lastBackupErrorDataType = '';
  
  public $lastBackupState;
  
  public $lastSuccessfulBackupConsistencyTime;

  
  public function setBackupApplianceBackupConfig(BackupApplianceBackupConfig $backupApplianceBackupConfig)
  {
    $this->backupApplianceBackupConfig = $backupApplianceBackupConfig;
  }
  
  public function getBackupApplianceBackupConfig()
  {
    return $this->backupApplianceBackupConfig;
  }
  
  public function setGcpBackupConfig(GcpBackupConfig $gcpBackupConfig)
  {
    $this->gcpBackupConfig = $gcpBackupConfig;
  }
  
  public function getGcpBackupConfig()
  {
    return $this->gcpBackupConfig;
  }
  
  public function setLastBackupError(Status $lastBackupError)
  {
    $this->lastBackupError = $lastBackupError;
  }
  
  public function getLastBackupError()
  {
    return $this->lastBackupError;
  }
  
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


class_alias(BackupConfigInfo::class, 'Google_Service_Backupdr_BackupConfigInfo');
