<?php


namespace Google\Service\Compute;

class RouterBgpPeerBfd extends \Google\Model
{
  public const SESSION_INITIALIZATION_MODE_ACTIVE = 'ACTIVE';
  public const SESSION_INITIALIZATION_MODE_DISABLED = 'DISABLED';
  public const SESSION_INITIALIZATION_MODE_PASSIVE = 'PASSIVE';
  
  public $minReceiveInterval;
  
  public $minTransmitInterval;
  
  public $multiplier;
  
  public $sessionInitializationMode;

  
  public function setMinReceiveInterval($minReceiveInterval)
  {
    $this->minReceiveInterval = $minReceiveInterval;
  }
  
  public function getMinReceiveInterval()
  {
    return $this->minReceiveInterval;
  }
  
  public function setMinTransmitInterval($minTransmitInterval)
  {
    $this->minTransmitInterval = $minTransmitInterval;
  }
  
  public function getMinTransmitInterval()
  {
    return $this->minTransmitInterval;
  }
  
  public function setMultiplier($multiplier)
  {
    $this->multiplier = $multiplier;
  }
  
  public function getMultiplier()
  {
    return $this->multiplier;
  }
  
  public function setSessionInitializationMode($sessionInitializationMode)
  {
    $this->sessionInitializationMode = $sessionInitializationMode;
  }
  
  public function getSessionInitializationMode()
  {
    return $this->sessionInitializationMode;
  }
}


class_alias(RouterBgpPeerBfd::class, 'Google_Service_Compute_RouterBgpPeerBfd');
