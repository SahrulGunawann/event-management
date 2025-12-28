<?php


namespace Google\Service\OracleDatabase;

class Database extends \Google\Model
{
  
  public const OPS_INSIGHTS_STATUS_OPERATIONS_INSIGHTS_STATUS_UNSPECIFIED = 'OPERATIONS_INSIGHTS_STATUS_UNSPECIFIED';
  
  public const OPS_INSIGHTS_STATUS_ENABLING = 'ENABLING';
  
  public const OPS_INSIGHTS_STATUS_ENABLED = 'ENABLED';
  
  public const OPS_INSIGHTS_STATUS_DISABLING = 'DISABLING';
  
  public const OPS_INSIGHTS_STATUS_NOT_ENABLED = 'NOT_ENABLED';
  
  public const OPS_INSIGHTS_STATUS_FAILED_ENABLING = 'FAILED_ENABLING';
  
  public const OPS_INSIGHTS_STATUS_FAILED_DISABLING = 'FAILED_DISABLING';
  
  public $adminPassword;
  
  public $characterSet;
  
  public $createTime;
  
  public $databaseId;
  
  public $dbHomeName;
  
  public $dbName;
  
  public $dbUniqueName;
  
  public $gcpOracleZone;
  
  public $name;
  
  public $ncharacterSet;
  
  public $ociUrl;
  
  public $opsInsightsStatus;
  protected $propertiesType = DatabaseProperties::class;
  protected $propertiesDataType = '';
  
  public $tdeWalletPassword;

  
  public function setAdminPassword($adminPassword)
  {
    $this->adminPassword = $adminPassword;
  }
  
  public function getAdminPassword()
  {
    return $this->adminPassword;
  }
  
  public function setCharacterSet($characterSet)
  {
    $this->characterSet = $characterSet;
  }
  
  public function getCharacterSet()
  {
    return $this->characterSet;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabaseId($databaseId)
  {
    $this->databaseId = $databaseId;
  }
  
  public function getDatabaseId()
  {
    return $this->databaseId;
  }
  
  public function setDbHomeName($dbHomeName)
  {
    $this->dbHomeName = $dbHomeName;
  }
  
  public function getDbHomeName()
  {
    return $this->dbHomeName;
  }
  
  public function setDbName($dbName)
  {
    $this->dbName = $dbName;
  }
  
  public function getDbName()
  {
    return $this->dbName;
  }
  
  public function setDbUniqueName($dbUniqueName)
  {
    $this->dbUniqueName = $dbUniqueName;
  }
  
  public function getDbUniqueName()
  {
    return $this->dbUniqueName;
  }
  
  public function setGcpOracleZone($gcpOracleZone)
  {
    $this->gcpOracleZone = $gcpOracleZone;
  }
  
  public function getGcpOracleZone()
  {
    return $this->gcpOracleZone;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNcharacterSet($ncharacterSet)
  {
    $this->ncharacterSet = $ncharacterSet;
  }
  
  public function getNcharacterSet()
  {
    return $this->ncharacterSet;
  }
  
  public function setOciUrl($ociUrl)
  {
    $this->ociUrl = $ociUrl;
  }
  
  public function getOciUrl()
  {
    return $this->ociUrl;
  }
  
  public function setOpsInsightsStatus($opsInsightsStatus)
  {
    $this->opsInsightsStatus = $opsInsightsStatus;
  }
  
  public function getOpsInsightsStatus()
  {
    return $this->opsInsightsStatus;
  }
  
  public function setProperties(DatabaseProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setTdeWalletPassword($tdeWalletPassword)
  {
    $this->tdeWalletPassword = $tdeWalletPassword;
  }
  
  public function getTdeWalletPassword()
  {
    return $this->tdeWalletPassword;
  }
}


class_alias(Database::class, 'Google_Service_OracleDatabase_Database');
