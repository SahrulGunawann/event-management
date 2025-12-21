<?php


namespace Google\Service\Integrations;

class GoogleCloudIntegrationsV1alphaTaskExecutionDetails extends \Google\Collection
{
  
  public const TASK_EXECUTION_STATE_TASK_EXECUTION_STATE_UNSPECIFIED = 'TASK_EXECUTION_STATE_UNSPECIFIED';
  
  public const TASK_EXECUTION_STATE_PENDING_EXECUTION = 'PENDING_EXECUTION';
  
  public const TASK_EXECUTION_STATE_IN_PROCESS = 'IN_PROCESS';
  
  public const TASK_EXECUTION_STATE_SUCCEED = 'SUCCEED';
  
  public const TASK_EXECUTION_STATE_FAILED = 'FAILED';
  
  public const TASK_EXECUTION_STATE_FATAL = 'FATAL';
  
  public const TASK_EXECUTION_STATE_RETRY_ON_HOLD = 'RETRY_ON_HOLD';
  
  public const TASK_EXECUTION_STATE_SKIPPED = 'SKIPPED';
  
  public const TASK_EXECUTION_STATE_CANCELLED = 'CANCELLED';
  
  public const TASK_EXECUTION_STATE_PENDING_ROLLBACK = 'PENDING_ROLLBACK';
  
  public const TASK_EXECUTION_STATE_ROLLBACK_IN_PROCESS = 'ROLLBACK_IN_PROCESS';
  
  public const TASK_EXECUTION_STATE_ROLLEDBACK = 'ROLLEDBACK';
  
  public const TASK_EXECUTION_STATE_SUSPENDED = 'SUSPENDED';
  protected $collection_key = 'taskAttemptStats';
  protected $taskAttemptStatsType = GoogleCloudIntegrationsV1alphaAttemptStats::class;
  protected $taskAttemptStatsDataType = 'array';
  
  public $taskExecutionState;
  
  public $taskNumber;

  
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


class_alias(GoogleCloudIntegrationsV1alphaTaskExecutionDetails::class, 'Google_Service_Integrations_GoogleCloudIntegrationsV1alphaTaskExecutionDetails');
