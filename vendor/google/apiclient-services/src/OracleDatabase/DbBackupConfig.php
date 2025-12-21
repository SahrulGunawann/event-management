<?php


namespace Google\Service\OracleDatabase;

class DbBackupConfig extends \Google\Collection
{
  
  public const AUTO_FULL_BACKUP_DAY_DAY_OF_WEEK_UNSPECIFIED = 'DAY_OF_WEEK_UNSPECIFIED';
  
  public const AUTO_FULL_BACKUP_DAY_MONDAY = 'MONDAY';
  
  public const AUTO_FULL_BACKUP_DAY_TUESDAY = 'TUESDAY';
  
  public const AUTO_FULL_BACKUP_DAY_WEDNESDAY = 'WEDNESDAY';
  
  public const AUTO_FULL_BACKUP_DAY_THURSDAY = 'THURSDAY';
  
  public const AUTO_FULL_BACKUP_DAY_FRIDAY = 'FRIDAY';
  
  public const AUTO_FULL_BACKUP_DAY_SATURDAY = 'SATURDAY';
  
  public const AUTO_FULL_BACKUP_DAY_SUNDAY = 'SUNDAY';
  
  public const AUTO_FULL_BACKUP_WINDOW_BACKUP_WINDOW_UNSPECIFIED = 'BACKUP_WINDOW_UNSPECIFIED';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_ONE = 'SLOT_ONE';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_TWO = 'SLOT_TWO';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_THREE = 'SLOT_THREE';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_FOUR = 'SLOT_FOUR';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_FIVE = 'SLOT_FIVE';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_SIX = 'SLOT_SIX';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_SEVEN = 'SLOT_SEVEN';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_EIGHT = 'SLOT_EIGHT';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_NINE = 'SLOT_NINE';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_TEN = 'SLOT_TEN';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_ELEVEN = 'SLOT_ELEVEN';
  
  public const AUTO_FULL_BACKUP_WINDOW_SLOT_TWELVE = 'SLOT_TWELVE';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_BACKUP_WINDOW_UNSPECIFIED = 'BACKUP_WINDOW_UNSPECIFIED';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_ONE = 'SLOT_ONE';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_TWO = 'SLOT_TWO';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_THREE = 'SLOT_THREE';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_FOUR = 'SLOT_FOUR';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_FIVE = 'SLOT_FIVE';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_SIX = 'SLOT_SIX';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_SEVEN = 'SLOT_SEVEN';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_EIGHT = 'SLOT_EIGHT';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_NINE = 'SLOT_NINE';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_TEN = 'SLOT_TEN';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_ELEVEN = 'SLOT_ELEVEN';
  
  public const AUTO_INCREMENTAL_BACKUP_WINDOW_SLOT_TWELVE = 'SLOT_TWELVE';
  
  public const BACKUP_DELETION_POLICY_BACKUP_DELETION_POLICY_UNSPECIFIED = 'BACKUP_DELETION_POLICY_UNSPECIFIED';
  
  public const BACKUP_DELETION_POLICY_DELETE_IMMEDIATELY = 'DELETE_IMMEDIATELY';
  
  public const BACKUP_DELETION_POLICY_DELETE_AFTER_RETENTION_PERIOD = 'DELETE_AFTER_RETENTION_PERIOD';
  protected $collection_key = 'backupDestinationDetails';
  
  public $autoBackupEnabled;
  
  public $autoFullBackupDay;
  
  public $autoFullBackupWindow;
  
  public $autoIncrementalBackupWindow;
  
  public $backupDeletionPolicy;
  protected $backupDestinationDetailsType = BackupDestinationDetails::class;
  protected $backupDestinationDetailsDataType = 'array';
  
  public $retentionPeriodDays;

  
  public function setAutoBackupEnabled($autoBackupEnabled)
  {
    $this->autoBackupEnabled = $autoBackupEnabled;
  }
  
  public function getAutoBackupEnabled()
  {
    return $this->autoBackupEnabled;
  }
  
  public function setAutoFullBackupDay($autoFullBackupDay)
  {
    $this->autoFullBackupDay = $autoFullBackupDay;
  }
  
  public function getAutoFullBackupDay()
  {
    return $this->autoFullBackupDay;
  }
  
  public function setAutoFullBackupWindow($autoFullBackupWindow)
  {
    $this->autoFullBackupWindow = $autoFullBackupWindow;
  }
  
  public function getAutoFullBackupWindow()
  {
    return $this->autoFullBackupWindow;
  }
  
  public function setAutoIncrementalBackupWindow($autoIncrementalBackupWindow)
  {
    $this->autoIncrementalBackupWindow = $autoIncrementalBackupWindow;
  }
  
  public function getAutoIncrementalBackupWindow()
  {
    return $this->autoIncrementalBackupWindow;
  }
  
  public function setBackupDeletionPolicy($backupDeletionPolicy)
  {
    $this->backupDeletionPolicy = $backupDeletionPolicy;
  }
  
  public function getBackupDeletionPolicy()
  {
    return $this->backupDeletionPolicy;
  }
  
  public function setBackupDestinationDetails($backupDestinationDetails)
  {
    $this->backupDestinationDetails = $backupDestinationDetails;
  }
  
  public function getBackupDestinationDetails()
  {
    return $this->backupDestinationDetails;
  }
  
  public function setRetentionPeriodDays($retentionPeriodDays)
  {
    $this->retentionPeriodDays = $retentionPeriodDays;
  }
  
  public function getRetentionPeriodDays()
  {
    return $this->retentionPeriodDays;
  }
}


class_alias(DbBackupConfig::class, 'Google_Service_OracleDatabase_DbBackupConfig');
