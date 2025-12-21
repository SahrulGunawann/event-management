<?php


namespace Google\Service\Container;

class SetNodePoolManagementRequest extends \Google\Model
{
  
  public $clusterId;
  protected $managementType = NodeManagement::class;
  protected $managementDataType = '';
  
  public $name;
  
  public $nodePoolId;
  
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
  
  public function setManagement(NodeManagement $management)
  {
    $this->management = $management;
  }
  
  public function getManagement()
  {
    return $this->management;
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
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(SetNodePoolManagementRequest::class, 'Google_Service_Container_SetNodePoolManagementRequest');
