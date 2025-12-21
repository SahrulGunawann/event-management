<?php


namespace Google\Service\GKEOnPrem;

class BareMetalAdminMachineDrainStatus extends \Google\Collection
{
  protected $collection_key = 'drainingMachines';
  protected $drainedMachinesType = BareMetalAdminDrainedMachine::class;
  protected $drainedMachinesDataType = 'array';
  protected $drainingMachinesType = BareMetalAdminDrainingMachine::class;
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


class_alias(BareMetalAdminMachineDrainStatus::class, 'Google_Service_GKEOnPrem_BareMetalAdminMachineDrainStatus');
