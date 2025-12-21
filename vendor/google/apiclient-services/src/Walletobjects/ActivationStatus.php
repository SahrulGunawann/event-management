<?php


namespace Google\Service\Walletobjects;

class ActivationStatus extends \Google\Model
{
  public const STATE_UNKNOWN_STATE = 'UNKNOWN_STATE';
  
  public const STATE_NOT_ACTIVATED = 'NOT_ACTIVATED';
  
  public const STATE_not_activated = 'not_activated';
  
  public const STATE_ACTIVATED = 'ACTIVATED';
  
  public const STATE_activated = 'activated';
  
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


class_alias(ActivationStatus::class, 'Google_Service_Walletobjects_ActivationStatus');
