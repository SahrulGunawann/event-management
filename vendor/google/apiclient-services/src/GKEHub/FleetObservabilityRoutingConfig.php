<?php


namespace Google\Service\GKEHub;

class FleetObservabilityRoutingConfig extends \Google\Model
{
  
  public $mode;

  
  public function setMode($mode)
  {
    $this->mode = $mode;
  }
  
  public function getMode()
  {
    return $this->mode;
  }
}


class_alias(FleetObservabilityRoutingConfig::class, 'Google_Service_GKEHub_FleetObservabilityRoutingConfig');
