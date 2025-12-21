<?php


namespace Google\Service\DatabaseMigrationService;

class GenerateTcpProxyScriptRequest extends \Google\Model
{
  
  public $vmMachineType;
  
  public $vmName;
  
  public $vmSubnet;
  
  public $vmZone;

  
  public function setVmMachineType($vmMachineType)
  {
    $this->vmMachineType = $vmMachineType;
  }
  
  public function getVmMachineType()
  {
    return $this->vmMachineType;
  }
  
  public function setVmName($vmName)
  {
    $this->vmName = $vmName;
  }
  
  public function getVmName()
  {
    return $this->vmName;
  }
  
  public function setVmSubnet($vmSubnet)
  {
    $this->vmSubnet = $vmSubnet;
  }
  
  public function getVmSubnet()
  {
    return $this->vmSubnet;
  }
  
  public function setVmZone($vmZone)
  {
    $this->vmZone = $vmZone;
  }
  
  public function getVmZone()
  {
    return $this->vmZone;
  }
}


class_alias(GenerateTcpProxyScriptRequest::class, 'Google_Service_DatabaseMigrationService_GenerateTcpProxyScriptRequest');
