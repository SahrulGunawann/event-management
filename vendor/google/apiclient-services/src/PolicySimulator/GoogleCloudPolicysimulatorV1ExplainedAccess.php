<?php


namespace Google\Service\PolicySimulator;

class GoogleCloudPolicysimulatorV1ExplainedAccess extends \Google\Collection
{
  
  public const ACCESS_STATE_ACCESS_STATE_UNSPECIFIED = 'ACCESS_STATE_UNSPECIFIED';
  
  public const ACCESS_STATE_GRANTED = 'GRANTED';
  
  public const ACCESS_STATE_NOT_GRANTED = 'NOT_GRANTED';
  
  public const ACCESS_STATE_UNKNOWN_CONDITIONAL = 'UNKNOWN_CONDITIONAL';
  
  public const ACCESS_STATE_UNKNOWN_INFO_DENIED = 'UNKNOWN_INFO_DENIED';
  protected $collection_key = 'policies';
  
  public $accessState;
  protected $errorsType = GoogleRpcStatus::class;
  protected $errorsDataType = 'array';
  protected $policiesType = GoogleCloudPolicysimulatorV1ExplainedPolicy::class;
  protected $policiesDataType = 'array';

  
  public function setAccessState($accessState)
  {
    $this->accessState = $accessState;
  }
  
  public function getAccessState()
  {
    return $this->accessState;
  }
  
  public function setErrors($errors)
  {
    $this->errors = $errors;
  }
  
  public function getErrors()
  {
    return $this->errors;
  }
  
  public function setPolicies($policies)
  {
    $this->policies = $policies;
  }
  
  public function getPolicies()
  {
    return $this->policies;
  }
}


class_alias(GoogleCloudPolicysimulatorV1ExplainedAccess::class, 'Google_Service_PolicySimulator_GoogleCloudPolicysimulatorV1ExplainedAccess');
