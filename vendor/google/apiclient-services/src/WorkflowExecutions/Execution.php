<?php


namespace Google\Service\WorkflowExecutions;

class Execution extends \Google\Model
{
  
  public const CALL_LOG_LEVEL_CALL_LOG_LEVEL_UNSPECIFIED = 'CALL_LOG_LEVEL_UNSPECIFIED';
  
  public const CALL_LOG_LEVEL_LOG_ALL_CALLS = 'LOG_ALL_CALLS';
  
  public const CALL_LOG_LEVEL_LOG_ERRORS_ONLY = 'LOG_ERRORS_ONLY';
  
  public const CALL_LOG_LEVEL_LOG_NONE = 'LOG_NONE';
  
  public const EXECUTION_HISTORY_LEVEL_EXECUTION_HISTORY_LEVEL_UNSPECIFIED = 'EXECUTION_HISTORY_LEVEL_UNSPECIFIED';
  
  public const EXECUTION_HISTORY_LEVEL_EXECUTION_HISTORY_BASIC = 'EXECUTION_HISTORY_BASIC';
  
  public const EXECUTION_HISTORY_LEVEL_EXECUTION_HISTORY_DETAILED = 'EXECUTION_HISTORY_DETAILED';
  
  public const STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const STATE_ACTIVE = 'ACTIVE';
  
  public const STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const STATE_FAILED = 'FAILED';
  
  public const STATE_CANCELLED = 'CANCELLED';
  
  public const STATE_UNAVAILABLE = 'UNAVAILABLE';
  
  public const STATE_QUEUED = 'QUEUED';
  
  public $argument;
  
  public $callLogLevel;
  
  public $createTime;
  
  public $disableConcurrencyQuotaOverflowBuffering;
  
  public $duration;
  
  public $endTime;
  protected $errorType = Error::class;
  protected $errorDataType = '';
  
  public $executionHistoryLevel;
  
  public $labels;
  
  public $name;
  
  public $result;
  
  public $startTime;
  
  public $state;
  protected $stateErrorType = StateError::class;
  protected $stateErrorDataType = '';
  protected $statusType = Status::class;
  protected $statusDataType = '';
  
  public $workflowRevisionId;

  
  public function setArgument($argument)
  {
    $this->argument = $argument;
  }
  
  public function getArgument()
  {
    return $this->argument;
  }
  
  public function setCallLogLevel($callLogLevel)
  {
    $this->callLogLevel = $callLogLevel;
  }
  
  public function getCallLogLevel()
  {
    return $this->callLogLevel;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setDisableConcurrencyQuotaOverflowBuffering($disableConcurrencyQuotaOverflowBuffering)
  {
    $this->disableConcurrencyQuotaOverflowBuffering = $disableConcurrencyQuotaOverflowBuffering;
  }
  
  public function getDisableConcurrencyQuotaOverflowBuffering()
  {
    return $this->disableConcurrencyQuotaOverflowBuffering;
  }
  
  public function setDuration($duration)
  {
    $this->duration = $duration;
  }
  
  public function getDuration()
  {
    return $this->duration;
  }
  
  public function setEndTime($endTime)
  {
    $this->endTime = $endTime;
  }
  
  public function getEndTime()
  {
    return $this->endTime;
  }
  
  public function setError(Error $error)
  {
    $this->error = $error;
  }
  
  public function getError()
  {
    return $this->error;
  }
  
  public function setExecutionHistoryLevel($executionHistoryLevel)
  {
    $this->executionHistoryLevel = $executionHistoryLevel;
  }
  
  public function getExecutionHistoryLevel()
  {
    return $this->executionHistoryLevel;
  }
  
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  
  public function getLabels()
  {
    return $this->labels;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setResult($result)
  {
    $this->result = $result;
  }
  
  public function getResult()
  {
    return $this->result;
  }
  
  public function setStartTime($startTime)
  {
    $this->startTime = $startTime;
  }
  
  public function getStartTime()
  {
    return $this->startTime;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setStateError(StateError $stateError)
  {
    $this->stateError = $stateError;
  }
  
  public function getStateError()
  {
    return $this->stateError;
  }
  
  public function setStatus(Status $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setWorkflowRevisionId($workflowRevisionId)
  {
    $this->workflowRevisionId = $workflowRevisionId;
  }
  
  public function getWorkflowRevisionId()
  {
    return $this->workflowRevisionId;
  }
}


class_alias(Execution::class, 'Google_Service_WorkflowExecutions_Execution');
