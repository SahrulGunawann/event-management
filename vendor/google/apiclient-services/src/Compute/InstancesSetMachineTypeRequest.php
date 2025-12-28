<?php


namespace Google\Service\Compute;

class InstancesSetMachineTypeRequest extends \Google\Model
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


class_alias(InstancesSetMachineTypeRequest::class, 'Google_Service_Compute_InstancesSetMachineTypeRequest');
