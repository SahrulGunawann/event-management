<?php


namespace Google\Service\WorkloadManager;

class DatabaseProperties extends \Google\Model
{
  
  public const DATABASE_TYPE_DATABASE_TYPE_UNSPECIFIED = 'DATABASE_TYPE_UNSPECIFIED';
  
  public const DATABASE_TYPE_HANA = 'HANA';
  
  public const DATABASE_TYPE_MAX_DB = 'MAX_DB';
  
  public const DATABASE_TYPE_DB2 = 'DB2';
  
  public const DATABASE_TYPE_ORACLE = 'ORACLE';
  
  public const DATABASE_TYPE_SQLSERVER = 'SQLSERVER';
  
  public const DATABASE_TYPE_ASE = 'ASE';
  protected $backupPropertiesType = BackupProperties::class;
  protected $backupPropertiesDataType = '';
  
  public $databaseType;

  
  public function setBackupProperties(BackupProperties $backupProperties)
  {
    $this->backupProperties = $backupProperties;
  }
  
  public function getBackupProperties()
  {
    return $this->backupProperties;
  }
  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
}


class_alias(DatabaseProperties::class, 'Google_Service_WorkloadManager_DatabaseProperties');
