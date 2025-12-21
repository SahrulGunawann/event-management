<?php


namespace Google\Service\CloudRun;

class GoogleCloudRunV2Condition extends \Google\Model
{
  
  public const EXECUTION_REASON_EXECUTION_REASON_UNDEFINED = 'EXECUTION_REASON_UNDEFINED';
  
  public const EXECUTION_REASON_JOB_STATUS_SERVICE_POLLING_ERROR = 'JOB_STATUS_SERVICE_POLLING_ERROR';
  
  public const EXECUTION_REASON_NON_ZERO_EXIT_CODE = 'NON_ZERO_EXIT_CODE';
  
  public const EXECUTION_REASON_CANCELLED = 'CANCELLED';
  
  public const EXECUTION_REASON_CANCELLING = 'CANCELLING';
  
  public const EXECUTION_REASON_DELETED = 'DELETED';
  
  public const EXECUTION_REASON_DELAYED_START_PENDING = 'DELAYED_START_PENDING';
  
  public const REASON_COMMON_REASON_UNDEFINED = 'COMMON_REASON_UNDEFINED';
  
  public const REASON_UNKNOWN = 'UNKNOWN';
  
  public const REASON_REVISION_FAILED = 'REVISION_FAILED';
  
  public const REASON_PROGRESS_DEADLINE_EXCEEDED = 'PROGRESS_DEADLINE_EXCEEDED';
  
  public const REASON_CONTAINER_MISSING = 'CONTAINER_MISSING';
  
  public const REASON_CONTAINER_PERMISSION_DENIED = 'CONTAINER_PERMISSION_DENIED';
  
  public const REASON_CONTAINER_IMAGE_UNAUTHORIZED = 'CONTAINER_IMAGE_UNAUTHORIZED';
  
  public const REASON_CONTAINER_IMAGE_AUTHORIZATION_CHECK_FAILED = 'CONTAINER_IMAGE_AUTHORIZATION_CHECK_FAILED';
  
  public const REASON_ENCRYPTION_KEY_PERMISSION_DENIED = 'ENCRYPTION_KEY_PERMISSION_DENIED';
  
  public const REASON_ENCRYPTION_KEY_CHECK_FAILED = 'ENCRYPTION_KEY_CHECK_FAILED';
  
  public const REASON_SECRETS_ACCESS_CHECK_FAILED = 'SECRETS_ACCESS_CHECK_FAILED';
  
  public const REASON_WAITING_FOR_OPERATION = 'WAITING_FOR_OPERATION';
  
  public const REASON_IMMEDIATE_RETRY = 'IMMEDIATE_RETRY';
  
  public const REASON_POSTPONED_RETRY = 'POSTPONED_RETRY';
  
  public const REASON_INTERNAL = 'INTERNAL';
  
  public const REASON_VPC_NETWORK_NOT_FOUND = 'VPC_NETWORK_NOT_FOUND';
  
  public const REVISION_REASON_REVISION_REASON_UNDEFINED = 'REVISION_REASON_UNDEFINED';
  
  public const REVISION_REASON_PENDING = 'PENDING';
  
  public const REVISION_REASON_RESERVE = 'RESERVE';
  
  public const REVISION_REASON_RETIRED = 'RETIRED';
  
  public const REVISION_REASON_RETIRING = 'RETIRING';
  
  public const REVISION_REASON_RECREATING = 'RECREATING';
  
  public const REVISION_REASON_HEALTH_CHECK_CONTAINER_ERROR = 'HEALTH_CHECK_CONTAINER_ERROR';
  
  public const REVISION_REASON_CUSTOMIZED_PATH_RESPONSE_PENDING = 'CUSTOMIZED_PATH_RESPONSE_PENDING';
  
  public const REVISION_REASON_MIN_INSTANCES_NOT_PROVISIONED = 'MIN_INSTANCES_NOT_PROVISIONED';
  
  public const REVISION_REASON_ACTIVE_REVISION_LIMIT_REACHED = 'ACTIVE_REVISION_LIMIT_REACHED';
  
  public const REVISION_REASON_NO_DEPLOYMENT = 'NO_DEPLOYMENT';
  
  public const REVISION_REASON_HEALTH_CHECK_SKIPPED = 'HEALTH_CHECK_SKIPPED';
  
  public const REVISION_REASON_MIN_INSTANCES_WARMING = 'MIN_INSTANCES_WARMING';
  
  public const SEVERITY_SEVERITY_UNSPECIFIED = 'SEVERITY_UNSPECIFIED';
  
  public const SEVERITY_ERROR = 'ERROR';
  
  public const SEVERITY_WARNING = 'WARNING';
  
  public const SEVERITY_INFO = 'INFO';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_CONDITION_PENDING = 'CONDITION_PENDING';
  
  public const STATE_CONDITION_RECONCILING = 'CONDITION_RECONCILING';
  
  public const STATE_CONDITION_FAILED = 'CONDITION_FAILED';
  
  public const STATE_CONDITION_SUCCEEDED = 'CONDITION_SUCCEEDED';
  
  public $executionReason;
  
  public $lastTransitionTime;
  
  public $message;
  
  public $reason;
  
  public $revisionReason;
  
  public $severity;
  
  public $state;
  
  public $type;

  
  public function setExecutionReason($executionReason)
  {
    $this->executionReason = $executionReason;
  }
  
  public function getExecutionReason()
  {
    return $this->executionReason;
  }
  
  public function setLastTransitionTime($lastTransitionTime)
  {
    $this->lastTransitionTime = $lastTransitionTime;
  }
  
  public function getLastTransitionTime()
  {
    return $this->lastTransitionTime;
  }
  
  public function setMessage($message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setReason($reason)
  {
    $this->reason = $reason;
  }
  
  public function getReason()
  {
    return $this->reason;
  }
  
  public function setRevisionReason($revisionReason)
  {
    $this->revisionReason = $revisionReason;
  }
  
  public function getRevisionReason()
  {
    return $this->revisionReason;
  }
  
  public function setSeverity($severity)
  {
    $this->severity = $severity;
  }
  
  public function getSeverity()
  {
    return $this->severity;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(GoogleCloudRunV2Condition::class, 'Google_Service_CloudRun_GoogleCloudRunV2Condition');
