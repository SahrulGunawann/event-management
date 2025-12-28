<?php


namespace Google\Service\GKEHub;

class LifecycleState extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ENABLING = 'ENABLING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DISABLING = 'DISABLING';
  
  public const STATE_UPDATING = 'UPDATING';
  
  public const STATE_SERVICE_UPDATING = 'SERVICE_UPDATING';
  
  public $state;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(LifecycleState::class, 'Google_Service_GKEHub_LifecycleState');
