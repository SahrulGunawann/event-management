<?php


namespace Google\Service\CloudFilestore;

class ReplicaConfig extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_READY = 'READY';
  
  public const STATE_REMOVING = 'REMOVING';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_PROMOTING = 'PROMOTING';
  
  public const STATE_PAUSING = 'PAUSING';
  
  public const STATE_PAUSED = 'PAUSED';
  
  public const STATE_RESUMING = 'RESUMING';
  protected $collection_key = 'stateReasons';
  
  public $lastActiveSyncTime;
  
  public $peerInstance;
  
  public $state;
  
  public $stateReasons;
  
  public $stateUpdateTime;

  
  public function setLastActiveSyncTime($lastActiveSyncTime)
  {
    $this->lastActiveSyncTime = $lastActiveSyncTime;
  }
  
  public function getLastActiveSyncTime()
  {
    return $this->lastActiveSyncTime;
  }
  
  public function setPeerInstance($peerInstance)
  {
    $this->peerInstance = $peerInstance;
  }
  
  public function getPeerInstance()
  {
    return $this->peerInstance;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateReasons($stateReasons)
  {
    $this->stateReasons = $stateReasons;
  }
  
  public function getStateReasons()
  {
    return $this->stateReasons;
  }
  
  public function setStateUpdateTime($stateUpdateTime)
  {
    $this->stateUpdateTime = $stateUpdateTime;
  }
  
  public function getStateUpdateTime()
  {
    return $this->stateUpdateTime;
  }
}


class_alias(ReplicaConfig::class, 'Google_Service_CloudFilestore_ReplicaConfig');
