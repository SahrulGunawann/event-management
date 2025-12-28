<?php


namespace Google\Service\Monitoring;

class InternalChecker extends \Google\Model
{
  
  public const STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_RUNNING = 'RUNNING';
  
  public $displayName;
  
  public $gcpZone;
  
  public $name;
  
  public $network;
  
  public $peerProjectId;
  
  public $state;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setGcpZone($gcpZone)
  {
    $this->gcpZone = $gcpZone;
  }
  
  public function getGcpZone()
  {
    return $this->gcpZone;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setPeerProjectId($peerProjectId)
  {
    $this->peerProjectId = $peerProjectId;
  }
  
  public function getPeerProjectId()
  {
    return $this->peerProjectId;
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


class_alias(InternalChecker::class, 'Google_Service_Monitoring_InternalChecker');
