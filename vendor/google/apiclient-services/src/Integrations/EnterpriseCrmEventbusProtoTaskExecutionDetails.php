<?php


namespace Google\Service\Integrations;

class EnterpriseCrmEventbusProtoTaskExecutionDetails extends \Google\Collection
{
  public const TASK_EXECUTION_STATE_UNSPECIFIED = 'UNSPECIFIED';
  
  public const TASK_EXECUTION_STATE_PENDING_EXECUTION = 'PENDING_EXECUTION';
  
  public const TASK_EXECUTION_STATE_IN_PROCESS = 'IN_PROCESS';
  
  public const TASK_EXECUTION_STATE_SUCCEED = 'SUCCEED';
  
  public const TASK_EXECUTION_STATE_FAILED = 'FAILED';
  
  public const TASK_EXECUTION_STATE_FATAL = 'FATAL';
  
  public const TASK_EXECUTION_STATE_RETRY_ON_HOLD = 'RETRY_ON_HOLD';
  
  public const TASK_EXECUTION_STATE_SKIPPED = 'SKIPPED';
  
  public const TASK_EXECUTION_STATE_CANCELED = 'CANCELED';
  
  public const TASK_EXECUTION_STATE_PENDING_ROLLBACK = 'PENDING_ROLLBACK';
  
  public const TASK_EXECUTION_STATE_ROLLBACK_IN_PROCESS = 'ROLLBACK_IN_PROCESS';
  
  public const TASK_EXECUTION_STATE_ROLLEDBACK = 'ROLLEDBACK';
  
  public const TASK_EXECUTION_STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'taskAttemptStats';
  
  public $skippedOnFailure;
  protected $taskAttemptStatsType = EnterpriseCrmEventbusProtoTaskExecutionDetailsTaskAttemptStats::class;
  protected $taskAttemptStatsDataType = 'array';
  
  public $taskExecutionState;
  
  public $taskNumber;

  
  public function setSkippedOnFailure($skippedOnFailure)
  {
    $this->skippedOnFailure = $skippedOnFailure;
  }
  
  public function getSkippedOnFailure()
  {
    return $this->skippedOnFailure;
  }
  
  public function setTaskAttemptStats($taskAttemptStats)
  {
    $this->taskAttemptStats = $taskAttemptStats;
  }
  
  public function getTaskAttemptStats()
  {
    return $this->taskAttemptStats;
  }
  
  public function setTaskExecutionState($taskExecutionState)
  {
    $this->taskExecutionState = $taskExecutionState;
  }
  
  public function getTaskExecutionState()
  {
    return $this->taskExecutionState;
  }
  
  public function setTaskNumber($taskNumber)
  {
    $this->taskNumber = $taskNumber;
  }
  
  public function getTaskNumber()
  {
    return $this->taskNumber;
  }
}


class_alias(EnterpriseCrmEventbusProtoTaskExecutionDetails::class, 'Google_Service_Integrations_EnterpriseCrmEventbusProtoTaskExecutionDetails');
