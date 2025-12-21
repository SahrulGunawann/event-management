<?php


namespace Google\Service\CloudAlloyDBAdmin;

class MachineConfig extends \Google\Model
{
  
  public $cpuCount;
  
  public $machineType;

  
  public function setCpuCount($cpuCount)
  {
    $this->cpuCount = $cpuCount;
  }
  
  public function getCpuCount()
  {
    return $this->cpuCount;
  }
  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
}


class_alias(MachineConfig::class, 'Google_Service_CloudAlloyDBAdmin_MachineConfig');
