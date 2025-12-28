<?php


namespace Google\Service\Dataproc;

class GkeNodePoolTarget extends \Google\Collection
{
  protected $collection_key = 'roles';
  
  public $nodePool;
  protected $nodePoolConfigType = GkeNodePoolConfig::class;
  protected $nodePoolConfigDataType = '';
  
  public $roles;

  
  public function setNodePool($nodePool)
  {
    $this->nodePool = $nodePool;
  }
  
  public function getNodePool()
  {
    return $this->nodePool;
  }
  
  public function setNodePoolConfig(GkeNodePoolConfig $nodePoolConfig)
  {
    $this->nodePoolConfig = $nodePoolConfig;
  }
  
  public function getNodePoolConfig()
  {
    return $this->nodePoolConfig;
  }
  
  public function setRoles($roles)
  {
    $this->roles = $roles;
  }
  
  public function getRoles()
  {
    return $this->roles;
  }
}


class_alias(GkeNodePoolTarget::class, 'Google_Service_Dataproc_GkeNodePoolTarget');
