<?php


namespace Google\Service\OracleDatabase;

class CloudVmCluster extends \Google\Model
{
  
  public $backupOdbSubnet;
  
  public $backupSubnetCidr;
  
  public $cidr;
  
  public $createTime;
  
  public $displayName;
  
  public $exadataInfrastructure;
  
  public $gcpOracleZone;
  protected $identityConnectorType = IdentityConnector::class;
  protected $identityConnectorDataType = '';
  
  public $labels;
  
  public $name;
  
  public $network;
  
  public $odbNetwork;
  
  public $odbSubnet;
  protected $propertiesType = CloudVmClusterProperties::class;
  protected $propertiesDataType = '';

  
  public function setBackupOdbSubnet($backupOdbSubnet)
  {
    $this->backupOdbSubnet = $backupOdbSubnet;
  }
  
  public function getBackupOdbSubnet()
  {
    return $this->backupOdbSubnet;
  }
  
  public function setBackupSubnetCidr($backupSubnetCidr)
  {
    $this->backupSubnetCidr = $backupSubnetCidr;
  }
  
  public function getBackupSubnetCidr()
  {
    return $this->backupSubnetCidr;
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
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setExadataInfrastructure($exadataInfrastructure)
  {
    $this->exadataInfrastructure = $exadataInfrastructure;
  }
  
  public function getExadataInfrastructure()
  {
    return $this->exadataInfrastructure;
  }
  
  public function setGcpOracleZone($gcpOracleZone)
  {
    $this->gcpOracleZone = $gcpOracleZone;
  }
  
  public function getGcpOracleZone()
  {
    return $this->gcpOracleZone;
  }
  
  public function setIdentityConnector(IdentityConnector $identityConnector)
  {
    $this->identityConnector = $identityConnector;
  }
  
  public function getIdentityConnector()
  {
    return $this->identityConnector;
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
  
  public function setProperties(CloudVmClusterProperties $properties)
  {
    $this->properties = $properties;
  }
  
  public function getProperties()
  {
    return $this->properties;
  }
}


class_alias(CloudVmCluster::class, 'Google_Service_OracleDatabase_CloudVmCluster');
