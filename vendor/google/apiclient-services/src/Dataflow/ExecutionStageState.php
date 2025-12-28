<?php


namespace Google\Service\Dataflow;

class ExecutionStageState extends \Google\Model
{
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_UNKNOWN = 'JOB_STATE_UNKNOWN';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_STOPPED = 'JOB_STATE_STOPPED';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_RUNNING = 'JOB_STATE_RUNNING';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_DONE = 'JOB_STATE_DONE';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_FAILED = 'JOB_STATE_FAILED';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_CANCELLED = 'JOB_STATE_CANCELLED';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_UPDATED = 'JOB_STATE_UPDATED';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_DRAINING = 'JOB_STATE_DRAINING';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_DRAINED = 'JOB_STATE_DRAINED';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_PENDING = 'JOB_STATE_PENDING';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_CANCELLING = 'JOB_STATE_CANCELLING';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_QUEUED = 'JOB_STATE_QUEUED';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_RESOURCE_CLEANING_UP = 'JOB_STATE_RESOURCE_CLEANING_UP';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_PAUSING = 'JOB_STATE_PAUSING';
  
  public const EXECUTION_STAGE_STATE_JOB_STATE_PAUSED = 'JOB_STATE_PAUSED';
  
  public $currentStateTime;
  
  public $executionStageName;
  
  public $executionStageState;

  
  public function setCurrentStateTime($currentStateTime)
  {
    $this->currentStateTime = $currentStateTime;
  }
  
  public function getCurrentStateTime()
  {
    return $this->currentStateTime;
  }
  
  public function setExecutionStageName($executionStageName)
  {
    $this->executionStageName = $executionStageName;
  }
  
  public function getExecutionStageName()
  {
    return $this->executionStageName;
  }
  
  public function setExecutionStageState($executionStageState)
  {
    $this->executionStageState = $executionStageState;
  }
  
  public function getExecutionStageState()
  {
    return $this->executionStageState;
  }
}


class_alias(ExecutionStageState::class, 'Google_Service_Dataflow_ExecutionStageState');
