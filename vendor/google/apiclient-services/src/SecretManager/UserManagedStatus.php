<?php


namespace Google\Service\SecretManager;

class UserManagedStatus extends \Google\Collection
{
  protected $collection_key = 'replicas';
  protected $replicasType = ReplicaStatus::class;
  protected $replicasDataType = 'array';

  
  public function setReplicas($replicas)
  {
    $this->replicas = $replicas;
  }
  
  public function getReplicas()
  {
    return $this->replicas;
  }
}


class_alias(UserManagedStatus::class, 'Google_Service_SecretManager_UserManagedStatus');
