<?php


namespace Google\Service\SecurityPosture;

class GoogleCloudSecuritypostureV1CustomConstraint extends \Google\Collection
{
  
  public const ACTION_TYPE_ACTION_TYPE_UNSPECIFIED = 'ACTION_TYPE_UNSPECIFIED';
  
  public const ACTION_TYPE_ALLOW = 'ALLOW';
  
  public const ACTION_TYPE_DENY = 'DENY';
  protected $collection_key = 'resourceTypes';
  
  public $actionType;
  
  public $condition;
  
  public $description;
  
  public $displayName;
  
  public $methodTypes;
  
  public $name;
  
  public $resourceTypes;
  
  public $updateTime;

  
  public function setActionType($actionType)
  {
    $this->actionType = $actionType;
  }
  
  public function getActionType()
  {
    return $this->actionType;
  }
  
  public function setCondition($condition)
  {
    $this->condition = $condition;
  }
  
  public function getCondition()
  {
    return $this->condition;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setMethodTypes($methodTypes)
  {
    $this->methodTypes = $methodTypes;
  }
  
  public function getMethodTypes()
  {
    return $this->methodTypes;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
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


class_alias(GoogleCloudSecuritypostureV1CustomConstraint::class, 'Google_Service_SecurityPosture_GoogleCloudSecuritypostureV1CustomConstraint');
