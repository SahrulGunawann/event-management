<?php


namespace Google\Service\NetworkSecurity;

class MirroringEndpointGroup extends \Google\Collection
{
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_CLOSED = 'CLOSED';
  
  public const STATE_CREATING = 'CREATING';
  
  public const STATE_DELETING = 'DELETING';
  
  public const STATE_OUT_OF_SYNC = 'OUT_OF_SYNC';
  
  public const STATE_DELETE_FAILED = 'DELETE_FAILED';
  protected $collection_key = 'connectedDeploymentGroups';
  protected $associationsType = MirroringEndpointGroupAssociationDetails::class;
  protected $associationsDataType = 'array';
  protected $connectedDeploymentGroupsType = MirroringEndpointGroupConnectedDeploymentGroup::class;
  protected $connectedDeploymentGroupsDataType = 'array';
  
  public $createTime;
  
  public $description;
  
  public $labels;
  
  public $mirroringDeploymentGroup;
  
  public $name;
  
  public $reconciling;
  
  public $state;
  
  public $updateTime;

  
  public function setAssociations($associations)
  {
    $this->associations = $associations;
  }
  
  public function getAssociations()
  {
    return $this->associations;
  }
  
  public function setConnectedDeploymentGroups($connectedDeploymentGroups)
  {
    $this->connectedDeploymentGroups = $connectedDeploymentGroups;
  }
  
  public function getConnectedDeploymentGroups()
  {
    return $this->connectedDeploymentGroups;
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
  
  public function setMirroringDeploymentGroup($mirroringDeploymentGroup)
  {
    $this->mirroringDeploymentGroup = $mirroringDeploymentGroup;
  }
  
  public function getMirroringDeploymentGroup()
  {
    return $this->mirroringDeploymentGroup;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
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


class_alias(MirroringEndpointGroup::class, 'Google_Service_NetworkSecurity_MirroringEndpointGroup');
