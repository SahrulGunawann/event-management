<?php


namespace Google\Service\NetworkSecurity;

class InterceptDeploymentGroup extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  protected $collection_key = 'nestedDeployments';
  protected $connectedEndpointGroupsType = InterceptDeploymentGroupConnectedEndpointGroup::class;
  protected $connectedEndpointGroupsDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $labels;
  protected $locationsType = InterceptLocation::class;
  protected $locationsDataType = 'array';
  
  public $name;
  protected $nestedDeploymentsType = InterceptDeploymentGroupDeployment::class;
  protected $nestedDeploymentsDataType = 'array';
  
  public $network;
  
  public $reconciling;
  
  public $state;
  
  public $updateTime;

  
  public function setConnectedEndpointGroups($connectedEndpointGroups)
  {
    $this->connectedEndpointGroups = $connectedEndpointGroups;
  }
  
  public function getConnectedEndpointGroups()
  {
    return $this->connectedEndpointGroups;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setLocations($locations)
  {
    $this->locations = $locations;
  }
  
  public function getLocations()
  {
    return $this->locations;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNestedDeployments($nestedDeployments)
  {
    $this->nestedDeployments = $nestedDeployments;
  }
  
  public function getNestedDeployments()
  {
    return $this->nestedDeployments;
  }
  
  public function setNetwork($network)
  {
    $this->network = $network;
  }
  
  public function getNetwork()
  {
    return $this->network;
  }
  
  public function setReconciling($reconciling)
  {
    $this->reconciling = $reconciling;
  }
  
  public function getReconciling()
  {
    return $this->reconciling;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(InterceptDeploymentGroup::class, 'Google_Service_NetworkSecurity_InterceptDeploymentGroup');
