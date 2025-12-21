<?php


namespace Google\Service\Compute;

class InterconnectDiagnosticsLinkOpticalPower extends \Google\Model
{
  
  public const STATE_HIGH_ALARM = 'HIGH_ALARM';
  
  public const STATE_HIGH_WARNING = 'HIGH_WARNING';
  
  public const STATE_LOW_ALARM = 'LOW_ALARM';
  
  public const STATE_LOW_WARNING = 'LOW_WARNING';
  
  public const STATE_OK = 'OK';
  
  public $state;
  
  public $value;

  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setValue($value)
  {
    $this->value = $value;
  }
  
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(InterconnectDiagnosticsLinkOpticalPower::class, 'Google_Service_Compute_InterconnectDiagnosticsLinkOpticalPower');
