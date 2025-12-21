<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusStatsDimensions extends \Google\Model
{
  public const ENUM_FILTER_TYPE_DEFAULT_INCLUSIVE = 'DEFAULT_INCLUSIVE';
  public const ENUM_FILTER_TYPE_EXCLUSIVE = 'EXCLUSIVE';
  public const RETRY_ATTEMPT_UNSPECIFIED = 'UNSPECIFIED';
  
  public const RETRY_ATTEMPT_FINAL = 'FINAL';
  
  public const RETRY_ATTEMPT_RETRYABLE = 'RETRYABLE';
  
  public const RETRY_ATTEMPT_CANCELED = 'CANCELED';
  
  public $clientId;
  
  public $enumFilterType;
  
  public $errorEnumString;
  
  public $retryAttempt;
  
  public $taskName;
  
  public $taskNumber;
  
  public $triggerId;
  
  public $warningEnumString;
  
  public $workflowId;
  
  public $workflowName;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setEnumFilterType($enumFilterType)
  {
    $this->enumFilterType = $enumFilterType;
  }
  
  public function getEnumFilterType()
  {
    return $this->enumFilterType;
  }
  
  public function setErrorEnumString($errorEnumString)
  {
    $this->errorEnumString = $errorEnumString;
  }
  
  public function getErrorEnumString()
  {
    return $this->errorEnumString;
  }
  
  public function setRetryAttempt($retryAttempt)
  {
    $this->retryAttempt = $retryAttempt;
  }
  
  public function getRetryAttempt()
  {
    return $this->retryAttempt;
  }
  
  public function setTaskName($taskName)
  {
    $this->taskName = $taskName;
  }
  
  public function getTaskName()
  {
    return $this->taskName;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setWarningEnumString($warningEnumString)
  {
    $this->warningEnumString = $warningEnumString;
  }
  
  public function getWarningEnumString()
  {
    return $this->warningEnumString;
  }
  
  public function setWorkflowId($workflowId)
  {
    $this->workflowId = $workflowId;
  }
  
  public function getWorkflowId()
  {
    return $this->workflowId;
  }
  
  public function setWorkflowName($workflowName)
  {
    $this->workflowName = $workflowName;
  }
  
  public function getWorkflowName()
  {
    return $this->workflowName;
  }
}


class_alias(EnterpriseCrmEventbusStatsDimensions::class, 'Google_Service_Integrations_EnterpriseCrmEventbusStatsDimensions');
