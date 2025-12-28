<?php


namespace Google\Service\OSConfig;

class GoogleCloudOsconfigV1OSPolicyAssignmentOperationMetadata extends \Google\Model
{
  
  public const API_METHOD_API_METHOD_UNSPECIFIED = 'API_METHOD_UNSPECIFIED';
  
  public const API_METHOD_CREATE = 'CREATE';
  
  public const API_METHOD_UPDATE = 'UPDATE';
  
  public const API_METHOD_DELETE = 'DELETE';
  
  public const ROLLOUT_STATE_ROLLOUT_STATE_UNSPECIFIED = 'ROLLOUT_STATE_UNSPECIFIED';
  
  public const ROLLOUT_STATE_IN_PROGRESS = 'IN_PROGRESS';
  
  public const ROLLOUT_STATE_CANCELLING = 'CANCELLING';
  
  public const ROLLOUT_STATE_CANCELLED = 'CANCELLED';
  
  public const ROLLOUT_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public $apiMethod;
  
  public $osPolicyAssignment;
  
  public $rolloutStartTime;
  
  public $rolloutState;
  
  public $rolloutUpdateTime;

  
  public function setApiMethod($apiMethod)
  {
    $this->apiMethod = $apiMethod;
  }
  
  public function getApiMethod()
  {
    return $this->apiMethod;
  }
  
  public function setOsPolicyAssignment($osPolicyAssignment)
  {
    $this->osPolicyAssignment = $osPolicyAssignment;
  }
  
  public function getOsPolicyAssignment()
  {
    return $this->osPolicyAssignment;
  }
  
  public function setRolloutStartTime($rolloutStartTime)
  {
    $this->rolloutStartTime = $rolloutStartTime;
  }
  
  public function getRolloutStartTime()
  {
    return $this->rolloutStartTime;
  }
  
  public function setRolloutState($rolloutState)
  {
    $this->rolloutState = $rolloutState;
  }
  
  public function getRolloutState()
  {
    return $this->rolloutState;
  }
  
  public function setRolloutUpdateTime($rolloutUpdateTime)
  {
    $this->rolloutUpdateTime = $rolloutUpdateTime;
  }
  
  public function getRolloutUpdateTime()
  {
    return $this->rolloutUpdateTime;
  }
}


class_alias(GoogleCloudOsconfigV1OSPolicyAssignmentOperationMetadata::class, 'Google_Service_OSConfig_GoogleCloudOsconfigV1OSPolicyAssignmentOperationMetadata');
