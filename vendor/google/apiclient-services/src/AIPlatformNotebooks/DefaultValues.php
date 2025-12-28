<?php


namespace Google\Service\AIPlatformNotebooks;

class DefaultValues extends \Google\Model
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


class_alias(DefaultValues::class, 'Google_Service_AIPlatformNotebooks_DefaultValues');
