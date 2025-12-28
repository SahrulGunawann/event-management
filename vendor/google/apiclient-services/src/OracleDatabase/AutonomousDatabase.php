<?php


namespace Google\Service\OracleDatabase;

class AutonomousDatabase extends \Google\Collection
{
  protected $collection_key = 'peerAutonomousDatabases';
  
  public $adminPassword;
  
  public $cidr;
  
  public $createTime;
  
  public $database;
  
  public $disasterRecoverySupportedLocations;
  
  public $displayName;
  
  public $entitlementId;
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $odbNetwork;
  
  public $odbSubnet;
  
  public $peerAutonomousDatabases;
  protected $propertiesType = AutonomousDatabaseProperties::class;
  protected $propertiesDataType = '';
  protected $sourceConfigType = SourceConfig::class;
  protected $sourceConfigDataType = '';

  
  public function setAdminPassword($adminPassword)
  {
    $this->adminPassword = $adminPassword;
  }
  
  public function getAdminPassword()
  {
    return $this->adminPassword;
  }
  
  public function setCidr($cidr)
  {
    $this->cidr = $cidr;
  }
  
  public function getCidr()
  {
    return $this->cidr;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDatabase($database)
  {
    $this->database = $database;
  }
  
  public function getDatabase()
  {
    return $this->database;
  }
  
  public function setDisasterRecoverySupportedLocations($disasterRecoverySupportedLocations)
  {
    $this->disasterRecoverySupportedLocations = $disasterRecoverySupportedLocations;
  }
  
  public function getDisasterRecoverySupportedLocations()
  {
    return $this->disasterRecoverySupportedLocations;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setEntitlementId($entitlementId)
  {
    $this->entitlementId = $entitlementId;
  }
  
  public function getEntitlementId()
  {
    return $this->entitlementId;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setOdbNetwork($odbNetwork)
  {
    $this->odbNetwork = $odbNetwork;
  }
  
  public function getOdbNetwork()
  {
    return $this->odbNetwork;
  }
  
  public function setOdbSubnet($odbSubnet)
  {
    $this->odbSubnet = $odbSubnet;
  }
  
  public function getOdbSubnet()
  {
    return $this->odbSubnet;
  }
  
  public function setPeerAutonomousDatabases($peerAutonomousDatabases)
  {
    $this->peerAutonomousDatabases = $peerAutonomousDatabases;
  }
  
  public function getPeerAutonomousDatabases()
  {
    return $this->peerAutonomousDatabases;
  }
  
  public function setProperties(AutonomousDatabaseProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
  
  public function setSourceConfig(SourceConfig $sourceConfig)
  {
    $this->sourceConfig = $sourceConfig;
  }
  
  public function getSourceConfig()
  {
    return $this->sourceConfig;
  }
}


class_alias(AutonomousDatabase::class, 'Google_Service_OracleDatabase_AutonomousDatabase');
