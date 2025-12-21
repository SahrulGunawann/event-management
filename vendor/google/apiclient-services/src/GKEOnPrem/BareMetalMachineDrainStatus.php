<?php


namespace Google\Service\GKEOnPrem;

class BareMetalMachineDrainStatus extends \Google\Collection
{
  protected $collection_key = 'drainingMachines';
  protected $drainedMachinesType = BareMetalDrainedMachine::class;
  protected $drainedMachinesDataType = 'array';
  protected $drainingMachinesType = BareMetalDrainingMachine::class;
  protected $drainingMachinesDataType = 'array';

  
  public function setDrainedMachines($drainedMachines)
  {
    $this->drainedMachines = $drainedMachines;
  }
  
  public function getDrainedMachines()
  {
    return $this->drainedMachines;
  }
  
  public function setDrainingMachines($drainingMachines)
  {
    $this->drainingMachines = $drainingMachines;
  }
  
  public function getDrainingMachines()
  {
    return $this->drainingMachines;
  }
}


class_alias(BareMetalMachineDrainStatus::class, 'Google_Service_GKEOnPrem_BareMetalMachineDrainStatus');
