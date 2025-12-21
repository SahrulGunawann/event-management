<?php


namespace Google\Service\AIPlatformNotebooks;

class SetInstanceMachineTypeRequest extends \Google\Model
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


class_alias(SetInstanceMachineTypeRequest::class, 'Google_Service_AIPlatformNotebooks_SetInstanceMachineTypeRequest');
