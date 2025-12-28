<?php


namespace Google\Service\OracleDatabase;

class DatabaseProperties extends \Google\Model
{
  
  public const STATE_DATABASE_LIFECYCLE_STATE_UNSPECIFIED = 'DATABASE_LIFECYCLE_STATE_UNSPECIFIED';
  
  public const STATE_PROVISIONING = 'PROVISIONING';
  
  public const STATE_AVAILABLE = 'AVAILABLE';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_BACKUP_IN_PROGRESS = 'BACKUP_IN_PROGRESS';
  
  public const STATE_UPGRADING = 'UPGRADING';
  
  public const STATE_CONVERTING = 'CONVERTING';
  
  public const STATE_TERMINATING = 'TERMINATING';
  
  public const STATE_TERMINATED = 'TERMINATED';
  
  public const STATE_RESTORE_FAILED = 'RESTORE_FAILED';
  
  public const STATE_FAILED = 'FAILED';
  protected $databaseManagementConfigType = DatabaseManagementConfig::class;
  protected $databaseManagementConfigDataType = '';
  protected $dbBackupConfigType = DbBackupConfig::class;
  protected $dbBackupConfigDataType = '';
  
  public $dbVersion;
  
  public $state;

  
  public function setDatabaseManagementConfig(DatabaseManagementConfig $databaseManagementConfig)
  {
    $this->databaseManagementConfig = $databaseManagementConfig;
  }
  
  public function getDatabaseManagementConfig()
  {
    return $this->databaseManagementConfig;
  }
  
  public function setDbBackupConfig(DbBackupConfig $dbBackupConfig)
  {
    $this->dbBackupConfig = $dbBackupConfig;
  }
  
  public function getDbBackupConfig()
  {
    return $this->dbBackupConfig;
  }
  
  public function setDbVersion($dbVersion)
  {
    $this->dbVersion = $dbVersion;
  }
  
  public function getDbVersion()
  {
    return $this->dbVersion;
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


class_alias(DatabaseProperties::class, 'Google_Service_OracleDatabase_DatabaseProperties');
