<?php


namespace Google\Service\DatabaseMigrationService;

class PrimaryInstanceSettings extends \Google\Collection
{
  protected $collection_key = 'outboundPublicIpAddresses';
  
  public $databaseFlags;
  
  public $id;
  protected $instanceNetworkConfigType = InstanceNetworkConfig::class;
  protected $instanceNetworkConfigDataType = '';
  
  public $labels;
  protected $machineConfigType = MachineConfig::class;
  protected $machineConfigDataType = '';
  
  public $outboundPublicIpAddresses;
  
  public $privateIp;

  
  public function setDatabaseFlags($databaseFlags)
  {
    $this->databaseFlags = $databaseFlags;
  }
  
  public function getDatabaseFlags()
  {
    return $this->databaseFlags;
  }
  
  public function setId($id)
  {
    $this->id = $id;
  }
  
  public function getId()
  {
    return $this->id;
  }
  
  public function setInstanceNetworkConfig(InstanceNetworkConfig $instanceNetworkConfig)
  {
    $this->instanceNetworkConfig = $instanceNetworkConfig;
  }
  
  public function getInstanceNetworkConfig()
  {
    return $this->instanceNetworkConfig;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setMachineConfig(MachineConfig $machineConfig)
  {
    $this->machineConfig = $machineConfig;
  }
  
  public function getMachineConfig()
  {
    return $this->machineConfig;
  }
  
  public function setOutboundPublicIpAddresses($outboundPublicIpAddresses)
  {
    $this->outboundPublicIpAddresses = $outboundPublicIpAddresses;
  }
  
  public function getOutboundPublicIpAddresses()
  {
    return $this->outboundPublicIpAddresses;
  }
  
  public function setPrivateIp($privateIp)
  {
    $this->privateIp = $privateIp;
  }
  
  public function getPrivateIp()
  {
    return $this->privateIp;
  }
}


class_alias(PrimaryInstanceSettings::class, 'Google_Service_DatabaseMigrationService_PrimaryInstanceSettings');
