<?php


namespace Google\Service\Compute;

class InterconnectDiagnosticsLinkLACPStatus extends \Google\Model
{
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_DETACHED = 'DETACHED';
  
  public $googleSystemId;
  
  public $neighborSystemId;
  
  public $state;

  
  public function setGoogleSystemId($googleSystemId)
  {
    $this->googleSystemId = $googleSystemId;
  }
  
  public function getGoogleSystemId()
  {
    return $this->googleSystemId;
  }
  
  public function setNeighborSystemId($neighborSystemId)
  {
    $this->neighborSystemId = $neighborSystemId;
  }
  
  public function getNeighborSystemId()
  {
    return $this->neighborSystemId;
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


class_alias(InterconnectDiagnosticsLinkLACPStatus::class, 'Google_Service_Compute_InterconnectDiagnosticsLinkLACPStatus');
