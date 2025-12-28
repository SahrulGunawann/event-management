<?php


namespace Google\Service\Integrations;

class GoogleInternalCloudCrmEventbusV3PostToQueueWithTriggerIdRequest extends \Google\Model
{
  
  public const PRIORITY_UNSPCIFIED = 'UNSPCIFIED';
  
  public const PRIORITY_SHEDDABLE = 'SHEDDABLE';
  
  public const PRIORITY_SHEDDABLE_PLUS = 'SHEDDABLE_PLUS';
  
  public const PRIORITY_CRITICAL = 'CRITICAL';
  
  public const PRIORITY_CRITICAL_PLUS = 'CRITICAL_PLUS';
  
  public $clientId;
  
  public $ignoreErrorIfNoActiveWorkflow;
  protected $parametersType = EnterpriseCrmEventbusProtoEventParameters::class;
  protected $parametersDataType = '';
  
  public $priority;
  
  public $quotaRetryCount;
  
  public $requestId;
  
  public $resourceName;
  
  public $scheduledTime;
  
  public $testMode;
  
  public $triggerId;
  
  public $userGeneratedExecutionId;
  
  public $workflowName;

  
  public function setClientId($clientId)
  {
    $this->clientId = $clientId;
  }
  
  public function getClientId()
  {
    return $this->clientId;
  }
  
  public function setIgnoreErrorIfNoActiveWorkflow($ignoreErrorIfNoActiveWorkflow)
  {
    $this->ignoreErrorIfNoActiveWorkflow = $ignoreErrorIfNoActiveWorkflow;
  }
  
  public function getIgnoreErrorIfNoActiveWorkflow()
  {
    return $this->ignoreErrorIfNoActiveWorkflow;
  }
  
  public function setParameters(EnterpriseCrmEventbusProtoEventParameters $parameters)
  {
    $this->parameters = $parameters;
  }
  
  public function getParameters()
  {
    return $this->parameters;
  }
  
  public function setPriority($priority)
  {
    $this->priority = $priority;
  }
  
  public function getPriority()
  {
    return $this->priority;
  }
  
  public function setQuotaRetryCount($quotaRetryCount)
  {
    $this->quotaRetryCount = $quotaRetryCount;
  }
  
  public function getQuotaRetryCount()
  {
    return $this->quotaRetryCount;
  }
  
  public function setRequestId($requestId)
  {
    $this->requestId = $requestId;
  }
  
  public function getRequestId()
  {
    return $this->requestId;
  }
  
  public function setResourceName($resourceName)
  {
    $this->resourceName = $resourceName;
  }
  
  public function getResourceName()
  {
    return $this->resourceName;
  }
  
  public function setScheduledTime($scheduledTime)
  {
    $this->scheduledTime = $scheduledTime;
  }
  
  public function getScheduledTime()
  {
    return $this->scheduledTime;
  }
  
  public function setTestMode($testMode)
  {
    $this->testMode = $testMode;
  }
  
  public function getTestMode()
  {
    return $this->testMode;
  }
  
  public function setTriggerId($triggerId)
  {
    $this->triggerId = $triggerId;
  }
  
  public function getTriggerId()
  {
    return $this->triggerId;
  }
  
  public function setUserGeneratedExecutionId($userGeneratedExecutionId)
  {
    $this->userGeneratedExecutionId = $userGeneratedExecutionId;
  }
  
  public function getUserGeneratedExecutionId()
  {
    return $this->userGeneratedExecutionId;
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


class_alias(GoogleInternalCloudCrmEventbusV3PostToQueueWithTriggerIdRequest::class, 'Google_Service_Integrations_GoogleInternalCloudCrmEventbusV3PostToQueueWithTriggerIdRequest');
