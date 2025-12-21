<?php


namespace Google\Service\GameServices;

class FleetConfig extends \Google\Model
{
  
  public $fleetSpec;
  
  public $name;

  
  public function setFleetSpec($fleetSpec)
  {
    $this->fleetSpec = $fleetSpec;
  }
  
  public function getFleetSpec()
  {
    return $this->fleetSpec;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(FleetConfig::class, 'Google_Service_GameServices_FleetConfig');
