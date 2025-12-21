<?php


namespace Google\Service\SQLAdmin;

class BackupConfiguration extends \Google\Model
{
  
  public const BACKUP_TIER_BACKUP_TIER_UNSPECIFIED = 'BACKUP_TIER_UNSPECIFIED';
  
  public const BACKUP_TIER_STANDARD = 'STANDARD';
  
  public const BACKUP_TIER_ADVANCED = 'ADVANCED';
  
  public const BACKUP_TIER_ENHANCED = 'ENHANCED';
  
  public const TRANSACTIONAL_LOG_STORAGE_STATE_TRANSACTIONAL_LOG_STORAGE_STATE_UNSPECIFIED = 'TRANSACTIONAL_LOG_STORAGE_STATE_UNSPECIFIED';
  
  public const TRANSACTIONAL_LOG_STORAGE_STATE_DISK = 'DISK';
  
  public const TRANSACTIONAL_LOG_STORAGE_STATE_SWITCHING_TO_CLOUD_STORAGE = 'SWITCHING_TO_CLOUD_STORAGE';
  
  public const TRANSACTIONAL_LOG_STORAGE_STATE_SWITCHED_TO_CLOUD_STORAGE = 'SWITCHED_TO_CLOUD_STORAGE';
  
  public const TRANSACTIONAL_LOG_STORAGE_STATE_CLOUD_STORAGE = 'CLOUD_STORAGE';
  protected $backupRetentionSettingsType = BackupRetentionSettings::class;
  protected $backupRetentionSettingsDataType = '';
  
  public $backupTier;
  
  public $binaryLogEnabled;
  
  public $enabled;
  
  public $kind;
  
  public $location;
  
  public $pointInTimeRecoveryEnabled;
  
  public $replicationLogArchivingEnabled;
  
  public $startTime;
  
  public $transactionLogRetentionDays;
  
  public $transactionalLogStorageState;

  
  public function setBackupRetentionSettings(BackupRetentionSettings $backupRetentionSettings)
  {
    $this->backupRetentionSettings = $backupRetentionSettings;
  }
  
  public function getBackupRetentionSettings()
  {
    return $this->backupRetentionSettings;
  }
  
  public function setBackupTier($backupTier)
  {
    $this->backupTier = $backupTier;
  }
  
  public function getBackupTier()
  {
    return $this->backupTier;
  }
  
  public function setBinaryLogEnabled($binaryLogEnabled)
  {
    $this->binaryLogEnabled = $binaryLogEnabled;
  }
  
  public function getBinaryLogEnabled()
  {
    return $this->binaryLogEnabled;
  }
  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
  }
  
  public function setKind($kind)
  {
    $this->kind = $kind;
  }
  
  public function getKind()
  {
    return $this->kind;
  }
  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPointInTimeRecoveryEnabled($pointInTimeRecoveryEnabled)
  {
    $this->pointInTimeRecoveryEnabled = $pointInTimeRecoveryEnabled;
  }
  
  public function getPointInTimeRecoveryEnabled()
  {
    return $this->pointInTimeRecoveryEnabled;
  }
  
  public function setReplicationLogArchivingEnabled($replicationLogArchivingEnabled)
  {
    $this->replicationLogArchivingEnabled = $replicationLogArchivingEnabled;
  }
  
  public function getReplicationLogArchivingEnabled()
  {
    return $this->replicationLogArchivingEnabled;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setTransactionLogRetentionDays($transactionLogRetentionDays)
  {
    $this->transactionLogRetentionDays = $transactionLogRetentionDays;
  }
  
  public function getTransactionLogRetentionDays()
  {
    return $this->transactionLogRetentionDays;
  }
  
  public function setTransactionalLogStorageState($transactionalLogStorageState)
  {
    $this->transactionalLogStorageState = $transactionalLogStorageState;
  }
  
  public function getTransactionalLogStorageState()
  {
    return $this->transactionalLogStorageState;
  }
}


class_alias(BackupConfiguration::class, 'Google_Service_SQLAdmin_BackupConfiguration');
