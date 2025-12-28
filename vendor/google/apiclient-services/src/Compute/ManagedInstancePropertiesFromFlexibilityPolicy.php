<?php


namespace Google\Service\Compute;

class ManagedInstancePropertiesFromFlexibilityPolicy extends \Google\Model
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


class_alias(ManagedInstancePropertiesFromFlexibilityPolicy::class, 'Google_Service_Compute_ManagedInstancePropertiesFromFlexibilityPolicy');
