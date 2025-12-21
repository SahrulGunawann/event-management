<?php


namespace Google\Service\CloudFilestore;

class Replication extends \Google\Collection
{
  
  public const ROLE_ROLE_UNSPECIFIED = 'ROLE_UNSPECIFIED';
  
  public const ROLE_ACTIVE = 'ACTIVE';
  
  public const ROLE_STANDBY = 'STANDBY';
  protected $collection_key = 'replicas';
  protected $replicasType = ReplicaConfig::class;
  protected $replicasDataType = 'array';
  
  public $role;

  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
  
  public function setRole($role)
  {
    $this->role = $role;
  }
  
  public function getRole()
  {
    return $this->role;
  }
}


class_alias(Replication::class, 'Google_Service_CloudFilestore_Replication');
