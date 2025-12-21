<?php


namespace Google\Service\Networkconnectivity;

class StateMetadata extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ADDING = 'ADDING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_SUSPENDING = 'SUSPENDING';
  
  public const STATE_SUSPENDED = 'SUSPENDED';
  
  public $effectiveTime;
  
  public $state;

  
  public function setEffectiveTime($effectiveTime)
  {
    $this->effectiveTime = $effectiveTime;
  }
  
  public function getEffectiveTime()
  {
    return $this->effectiveTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
}


class_alias(StateMetadata::class, 'Google_Service_Networkconnectivity_StateMetadata');
