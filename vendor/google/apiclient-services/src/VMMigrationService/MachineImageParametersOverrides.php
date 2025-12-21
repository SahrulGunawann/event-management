<?php


namespace Google\Service\VMMigrationService;

class MachineImageParametersOverrides extends \Google\Model
{
  
  public $machineType;

  
  public function setMachineType($machineType)
  {
    $this->machineType = $machineType;
  }
  
  public function getMachineType()
  {
    return $this->machineType;
  }
}


class_alias(MachineImageParametersOverrides::class, 'Google_Service_VMMigrationService_MachineImageParametersOverrides');
