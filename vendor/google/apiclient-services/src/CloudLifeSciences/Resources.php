<?php


namespace Google\Service\CloudLifeSciences;

class Resources extends \Google\Collection
{
  protected $collection_key = 'zones';
  
  public $regions;
  protected $virtualMachineType = VirtualMachine::class;
  protected $virtualMachineDataType = '';
  
  public $zones;

  
  public function setRegions($regions)
  {
    $this->regions = $regions;
  }
  
  public function getRegions()
  {
    return $this->regions;
  }
  
  public function setVirtualMachine(VirtualMachine $virtualMachine)
  {
    $this->virtualMachine = $virtualMachine;
  }
  
  public function getVirtualMachine()
  {
    return $this->virtualMachine;
  }
  
  public function setZones($zones)
  {
    $this->zones = $zones;
  }
  
  public function getZones()
  {
    return $this->zones;
  }
}


class_alias(Resources::class, 'Google_Service_CloudLifeSciences_Resources');
