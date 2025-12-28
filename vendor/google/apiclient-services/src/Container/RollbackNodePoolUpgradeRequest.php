<?php


namespace Google\Service\Container;

class RollbackNodePoolUpgradeRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $name;
  
  public $nodePoolId;
  
  public $projectId;
  
  public $respectPdb;
  
  public $zone;

  
  public function setClusterId($clusterId)
  {
    $this->clusterId = $clusterId;
  }
  
  public function getClusterId()
  {
    return $this->clusterId;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNodePoolId($nodePoolId)
  {
    $this->nodePoolId = $nodePoolId;
  }
  
  public function getNodePoolId()
  {
    return $this->nodePoolId;
  }
  
  public function setProjectId($projectId)
  {
    $this->projectId = $projectId;
  }
  
  public function getProjectId()
  {
    return $this->projectId;
  }
  
  public function setRespectPdb($respectPdb)
  {
    $this->respectPdb = $respectPdb;
  }
  
  public function getRespectPdb()
  {
    return $this->respectPdb;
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


class_alias(RollbackNodePoolUpgradeRequest::class, 'Google_Service_Container_RollbackNodePoolUpgradeRequest');
