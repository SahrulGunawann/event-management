<?php


namespace Google\Service\OrgPolicyAPI;

class GoogleCloudOrgpolicyV2ConstraintGoogleDefinedCustomConstraint extends \Google\Collection
{
  protected $collection_key = 'resourceTypes';
  
  public $actionType;
  
  public $condition;
  
  public $methodTypes;
  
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
  
  public function setResourceTypes($resourceTypes)
  {
    $this->resourceTypes = $resourceTypes;
  }
  
  public function getResourceTypes()
  {
    return $this->resourceTypes;
  }
}


class_alias(GoogleCloudOrgpolicyV2ConstraintGoogleDefinedCustomConstraint::class, 'Google_Service_OrgPolicyAPI_GoogleCloudOrgpolicyV2ConstraintGoogleDefinedCustomConstraint');
