<?php


namespace Google\Service\AIPlatformNotebooks;

class SupportedValues extends \Google\Collection
{
  protected $collection_key = 'machineTypes';
  
  public $acceleratorTypes;
  
  public $machineTypes;

  
  public function setAcceleratorTypes($acceleratorTypes)
  {
    $this->acceleratorTypes = $acceleratorTypes;
  }
  
  public function getAcceleratorTypes()
  {
    return $this->acceleratorTypes;
  }
  
  public function setMachineTypes($machineTypes)
  {
    $this->machineTypes = $machineTypes;
  }
  
  public function getMachineTypes()
  {
    return $this->machineTypes;
  }
}


class_alias(SupportedValues::class, 'Google_Service_AIPlatformNotebooks_SupportedValues');
