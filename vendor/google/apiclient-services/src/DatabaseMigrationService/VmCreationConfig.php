<?php


namespace Google\Service\DatabaseMigrationService;

class VmCreationConfig extends \Google\Model
{
  
  public $subnet;
  
  public $vmMachineType;
  
  public $vmZone;

  
  public function setSubnet($subnet)
  {
    $this->subnet = $subnet;
  }
  
  public function getSubnet()
  {
    return $this->subnet;
  }
  
  public function setVmMachineType($vmMachineType)
  {
    $this->vmMachineType = $vmMachineType;
  }
  
  public function getVmMachineType()
  {
    return $this->vmMachineType;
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


class_alias(VmCreationConfig::class, 'Google_Service_DatabaseMigrationService_VmCreationConfig');
