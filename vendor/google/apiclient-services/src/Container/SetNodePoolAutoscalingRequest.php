<?php


namespace Google\Service\Container;

class SetNodePoolAutoscalingRequest extends \Google\Model
{
  protected $autoscalingType = NodePoolAutoscaling::class;
  protected $autoscalingDataType = '';
  
  public $clusterId;
  
  public $name;
  
  public $nodePoolId;
  
  public $projectId;
  
  public $zone;

  
  public function setAutoscaling(NodePoolAutoscaling $autoscaling)
  {
    $this->autoscaling = $autoscaling;
  }
  
  public function getAutoscaling()
  {
    return $this->autoscaling;
  }
  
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
  
  public function setZone($zone)
  {
    $this->zone = $zone;
  }
  
  public function getZone()
  {
    return $this->zone;
  }
}


class_alias(SetNodePoolAutoscalingRequest::class, 'Google_Service_Container_SetNodePoolAutoscalingRequest');
