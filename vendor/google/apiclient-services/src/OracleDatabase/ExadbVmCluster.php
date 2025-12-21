<?php


namespace Google\Service\OracleDatabase;

class ExadbVmCluster extends \Google\Model
{
  
  public $backupOdbSubnet;
  
  public $createTime;
  
  public $displayName;
  
  public $entitlementId;
  
  public $gcpOracleZone;
  
  public $labels;
  
  public $name;
  
  public $odbNetwork;
  
  public $odbSubnet;
  protected $propertiesType = ExadbVmClusterProperties::class;
  protected $propertiesDataType = '';

  
  public function setBackupOdbSubnet($backupOdbSubnet)
  {
    $this->backupOdbSubnet = $backupOdbSubnet;
  }
  
  public function getBackupOdbSubnet()
  {
    return $this->backupOdbSubnet;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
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
  
  public function setGcpOracleZone($gcpOracleZone)
  {
    $this->gcpOracleZone = $gcpOracleZone;
  }
  
  public function getGcpOracleZone()
  {
    return $this->gcpOracleZone;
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
  
  public function setProperties(ExadbVmClusterProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(ExadbVmCluster::class, 'Google_Service_OracleDatabase_ExadbVmCluster');
