<?php


namespace Google\Service\DatabaseMigrationService;

class SqlServerHomogeneousMigrationJobConfig extends \Google\Collection
{
  protected $collection_key = 'databaseBackups';
  
  public $backupFilePattern;
  protected $dagConfigType = SqlServerDagConfig::class;
  protected $dagConfigDataType = '';
  protected $databaseBackupsType = SqlServerDatabaseBackup::class;
  protected $databaseBackupsDataType = 'array';
  
  public $promoteWhenReady;
  
  public $useDiffBackup;

  
  public function setBackupFilePattern($backupFilePattern)
  {
    $this->backupFilePattern = $backupFilePattern;
  }
  
  public function getBackupFilePattern()
  {
    return $this->backupFilePattern;
  }
  
  public function setDagConfig(SqlServerDagConfig $dagConfig)
  {
    $this->dagConfig = $dagConfig;
  }
  
  public function getDagConfig()
  {
    return $this->dagConfig;
  }
  
  public function setDatabaseBackups($databaseBackups)
  {
    $this->databaseBackups = $databaseBackups;
  }
  
  public function getDatabaseBackups()
  {
    return $this->databaseBackups;
  }
  
  public function setPromoteWhenReady($promoteWhenReady)
  {
    $this->promoteWhenReady = $promoteWhenReady;
  }
  
  public function getPromoteWhenReady()
  {
    return $this->promoteWhenReady;
  }
  
  public function setUseDiffBackup($useDiffBackup)
  {
    $this->useDiffBackup = $useDiffBackup;
  }
  
  public function getUseDiffBackup()
  {
    return $this->useDiffBackup;
  }
}


class_alias(SqlServerHomogeneousMigrationJobConfig::class, 'Google_Service_DatabaseMigrationService_SqlServerHomogeneousMigrationJobConfig');
