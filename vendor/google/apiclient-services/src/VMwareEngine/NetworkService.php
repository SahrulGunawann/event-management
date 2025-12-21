<?php


namespace Google\Service\VMwareEngine;

class NetworkService extends \Google\Model
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_UNPROVISIONED = 'UNPROVISIONED';
  
  public const STATE_RECONCILING = 'RECONCILING';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public $enabled;
  
  public $state;

  
  public function setEnabled($enabled)
  {
    $this->enabled = $enabled;
  }
  
  public function getEnabled()
  {
    return $this->enabled;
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


class_alias(NetworkService::class, 'Google_Service_VMwareEngine_NetworkService');
