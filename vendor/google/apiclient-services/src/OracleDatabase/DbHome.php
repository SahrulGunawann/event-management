<?php


namespace Google\Service\OracleDatabase;

class DbHome extends \Google\Model
{
  protected $databaseType = Database::class;
  protected $databaseDataType = '';
  
  public $dbVersion;
  
  public $displayName;
  
  public $isUnifiedAuditingEnabled;

  
  public function setDatabase(Database $database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDbVersion($dbVersion)
  {
    $this->dbVersion = $dbVersion;
  }
  
  public function getDbVersion()
  {
    return $this->dbVersion;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setIsUnifiedAuditingEnabled($isUnifiedAuditingEnabled)
  {
    $this->isUnifiedAuditingEnabled = $isUnifiedAuditingEnabled;
  }
  
  public function getIsUnifiedAuditingEnabled()
  {
    return $this->isUnifiedAuditingEnabled;
  }
}


class_alias(DbHome::class, 'Google_Service_OracleDatabase_DbHome');
