<?php


namespace Google\Service\Container;

class CreateNodePoolRequest extends \Google\Model
{
  
  public $clusterId;
  protected $nodePoolType = NodePool::class;
  protected $nodePoolDataType = '';
  
  public $parent;
  
  public $projectId;
  
  public $zone;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setNodePool(NodePool $nodePool)
  {
    $this->nodePool = $nodePool;
  }
  
  public function getNodePool()
  {
    return $this->nodePool;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(CreateNodePoolRequest::class, 'Google_Service_Container_CreateNodePoolRequest');
