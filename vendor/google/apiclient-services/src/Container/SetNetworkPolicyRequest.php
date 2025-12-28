<?php


namespace Google\Service\Container;

class SetNetworkPolicyRequest extends \Google\Model
{
  
  public $clusterId;
  
  public $name;
  protected $networkPolicyType = NetworkPolicy::class;
  protected $networkPolicyDataType = '';
  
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
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNetworkPolicy(NetworkPolicy $networkPolicy)
  {
    $this->networkPolicy = $networkPolicy;
  }
  
  public function getNetworkPolicy()
  {
    return $this->networkPolicy;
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


class_alias(SetNetworkPolicyRequest::class, 'Google_Service_Container_SetNetworkPolicyRequest');
