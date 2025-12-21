<?php


namespace Google\Service\PolicyTroubleshooter;

class GoogleCloudPolicytroubleshooterV1TroubleshootIamPolicyResponse extends \Google\Collection
{
  
  public const ACCESS_ACCESS_STATE_UNSPECIFIED = 'ACCESS_STATE_UNSPECIFIED';
  
  public const ACCESS_GRANTED = 'GRANTED';
  
  public const ACCESS_NOT_GRANTED = 'NOT_GRANTED';
  
  public const ACCESS_UNKNOWN_CONDITIONAL = 'UNKNOWN_CONDITIONAL';
  
  public const ACCESS_UNKNOWN_INFO_DENIED = 'UNKNOWN_INFO_DENIED';
  protected $collection_key = 'explainedPolicies';
  
  public $access;
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  protected $explainedPoliciesType = GoogleCloudPolicytroubleshooterV1ExplainedPolicy::class;
  protected $explainedPoliciesDataType = 'array';

  
  public function setAccess($access)
  {
    $this->access = $access;
  }
  
  public function getAccess()
  {
    return $this->access;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setExplainedPolicies($explainedPolicies)
  {
    $this->explainedPolicies = $explainedPolicies;
  }
  
  public function getExplainedPolicies()
  {
    return $this->explainedPolicies;
  }
}


class_alias(GoogleCloudPolicytroubleshooterV1TroubleshootIamPolicyResponse::class, 'Google_Service_PolicyTroubleshooter_GoogleCloudPolicytroubleshooterV1TroubleshootIamPolicyResponse');
