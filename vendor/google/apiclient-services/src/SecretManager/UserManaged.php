<?php


namespace Google\Service\SecretManager;

class UserManaged extends \Google\Collection
{
  protected $collection_key = 'replicas';
  protected $replicasType = Replica::class;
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


class_alias(UserManaged::class, 'Google_Service_SecretManager_UserManaged');
