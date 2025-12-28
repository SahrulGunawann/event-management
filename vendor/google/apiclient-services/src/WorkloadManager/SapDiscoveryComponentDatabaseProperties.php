<?php


namespace Google\Service\WorkloadManager;

class SapDiscoveryComponentDatabaseProperties extends \Google\Model
{
  
  public const DATABASE_TYPE_DATABASE_TYPE_UNSPECIFIED = 'DATABASE_TYPE_UNSPECIFIED';
  
  public const DATABASE_TYPE_HANA = 'HANA';
  
  public const DATABASE_TYPE_MAX_DB = 'MAX_DB';
  
  public const DATABASE_TYPE_DB2 = 'DB2';
  
  public const DATABASE_TYPE_ORACLE = 'ORACLE';
  
  public const DATABASE_TYPE_SQLSERVER = 'SQLSERVER';
  
  public const DATABASE_TYPE_ASE = 'ASE';
  
  public $databaseSid;
  
  public $databaseType;
  
  public $databaseVersion;
  
  public $instanceNumber;
  
  public $landscapeId;
  
  public $primaryInstanceUri;
  
  public $sharedNfsUri;

  
  public function setDatabaseSid($databaseSid)
  {
    $this->databaseSid = $databaseSid;
  }
  
  public function getDatabaseSid()
  {
    return $this->databaseSid;
  }
  
  public function setDatabaseType($databaseType)
  {
    $this->databaseType = $databaseType;
  }
  
  public function getDatabaseType()
  {
    return $this->databaseType;
  }
  
  public function setDatabaseVersion($databaseVersion)
  {
    $this->databaseVersion = $databaseVersion;
  }
  
  public function getDatabaseVersion()
  {
    return $this->databaseVersion;
  }
  
  public function setInstanceNumber($instanceNumber)
  {
    $this->instanceNumber = $instanceNumber;
  }
  
  public function getInstanceNumber()
  {
    return $this->instanceNumber;
  }
  
  public function setLandscapeId($landscapeId)
  {
    $this->landscapeId = $landscapeId;
  }
  
  public function getLandscapeId()
  {
    return $this->landscapeId;
  }
  
  public function setPrimaryInstanceUri($primaryInstanceUri)
  {
    $this->primaryInstanceUri = $primaryInstanceUri;
  }
  
  public function getPrimaryInstanceUri()
  {
    return $this->primaryInstanceUri;
  }
  
  public function setSharedNfsUri($sharedNfsUri)
  {
    $this->sharedNfsUri = $sharedNfsUri;
  }
  
  public function getSharedNfsUri()
  {
    return $this->sharedNfsUri;
  }
}


class_alias(SapDiscoveryComponentDatabaseProperties::class, 'Google_Service_WorkloadManager_SapDiscoveryComponentDatabaseProperties');
