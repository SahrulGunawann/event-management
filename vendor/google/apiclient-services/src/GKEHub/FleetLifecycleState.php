<?php


namespace Google\Service\GKEHub;

class FleetLifecycleState extends \Google\Model
{
  
  public $code;

  
  public function setCode($code)
  {
    $this->code = $code;
  }
  
  public function getCode()
  {
    return $this->code;
  }
}


class_alias(FleetLifecycleState::class, 'Google_Service_GKEHub_FleetLifecycleState');
