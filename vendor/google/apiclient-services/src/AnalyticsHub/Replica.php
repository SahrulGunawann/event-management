<?php


namespace Google\Service\AnalyticsHub;

class Replica extends \Google\Model
{
  
  public const PRIMARY_STATE_PRIMARY_STATE_UNSPECIFIED = 'PRIMARY_STATE_UNSPECIFIED';
  
  public const PRIMARY_STATE_PRIMARY_REPLICA = 'PRIMARY_REPLICA';
  
  public const REPLICA_STATE_REPLICA_STATE_UNSPECIFIED = 'REPLICA_STATE_UNSPECIFIED';
  
  public const REPLICA_STATE_READY_TO_USE = 'READY_TO_USE';
  
  public const REPLICA_STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public $location;
  
  public $primaryState;
  
  public $replicaState;

  
  public function setLocation($location)
  {
    $this->location = $location;
  }
  
  public function getLocation()
  {
    return $this->location;
  }
  
  public function setPrimaryState($primaryState)
  {
    $this->primaryState = $primaryState;
  }
  
  public function getPrimaryState()
  {
    return $this->primaryState;
  }
  
  public function setReplicaState($replicaState)
  {
    $this->replicaState = $replicaState;
  }
  
  public function getReplicaState()
  {
    return $this->replicaState;
  }
}


class_alias(Replica::class, 'Google_Service_AnalyticsHub_Replica');
