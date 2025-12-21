<?php


namespace Google\Service\Contentwarehouse;

class GoogleCloudContentwarehouseV1AccessControlAction extends \Google\Model
{
  
  public const OPERATION_TYPE_UNKNOWN = 'UNKNOWN';
  
  public const OPERATION_TYPE_ADD_POLICY_BINDING = 'ADD_POLICY_BINDING';
  
  public const OPERATION_TYPE_REMOVE_POLICY_BINDING = 'REMOVE_POLICY_BINDING';
  
  public const OPERATION_TYPE_REPLACE_POLICY_BINDING = 'REPLACE_POLICY_BINDING';
  
  public $operationType;
  protected $policyType = GoogleIamV1Policy::class;
  protected $policyDataType = '';

  
  public function setOperationType($operationType)
  {
    $this->operationType = $operationType;
  }
  
  public function getOperationType()
  {
    return $this->operationType;
  }
  
  public function setPolicy(GoogleIamV1Policy $policy)
  {
    $this->policy = $policy;
  }
  
  public function getPolicy()
  {
    return $this->policy;
  }
}


class_alias(GoogleCloudContentwarehouseV1AccessControlAction::class, 'Google_Service_Contentwarehouse_GoogleCloudContentwarehouseV1AccessControlAction');
