<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinition extends \Google\Collection
{
  
  public const ACTION_TYPE_ACTION_TYPE_UNSPECIFIED = 'ACTION_TYPE_UNSPECIFIED';
  
  public const ACTION_TYPE_ALLOW = 'ALLOW';
  
  public const ACTION_TYPE_DENY = 'DENY';
  protected $collection_key = 'resourceTypes';
  
  public $actionType;
  
  public $condition;
  
  public $methodTypes;
  protected $parametersType = GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinitionParameter::class;
  protected $parametersDataType = 'map';
  
  public $resourceTypes;

  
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
  
  public function setMethodTypes($methodTypes)
  {
    $this->methodTypes = $methodTypes;
  }
  
  public function getMethodTypes()
  {
    return $this->methodTypes;
  }
  
  public function setParameters($parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
}


class_alias(GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinition::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ConstraintCustomConstraintDefinition');
