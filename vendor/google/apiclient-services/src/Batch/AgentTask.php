<?php


namespace Google\Service\Batch;

class AgentTask extends \Google\Model
{
  
  public const INTENDED_STATE_INTENDED_STATE_UNSPECIFIED = 'INTENDED_STATE_UNSPECIFIED';
  
  public const INTENDED_STATE_ASSIGNED = 'ASSIGNED';
  
  public const INTENDED_STATE_CANCELLED = 'CANCELLED';
  
  public const INTENDED_STATE_DELETED = 'DELETED';
  
  public const TASK_SOURCE_TASK_SOURCE_UNSPECIFIED = 'TASK_SOURCE_UNSPECIFIED';
  
  public const TASK_SOURCE_BATCH_INTERNAL = 'BATCH_INTERNAL';
  
  public const TASK_SOURCE_USER = 'USER';
  protected $agentTaskSpecType = AgentTaskSpec::class;
  protected $agentTaskSpecDataType = '';
  
  public $intendedState;
  
  public $reachedBarrier;
  protected $specType = TaskSpec::class;
  protected $specDataType = '';
  protected $statusType = TaskStatus::class;
  protected $statusDataType = '';
  
  public $task;
  
  public $taskSource;

  
  public function setAgentTaskSpec(AgentTaskSpec $agentTaskSpec)
  {
    $this->agentTaskSpec = $agentTaskSpec;
  }
  
  public function getAgentTaskSpec()
  {
    return $this->agentTaskSpec;
  }
  
  public function setIntendedState($intendedState)
  {
    $this->intendedState = $intendedState;
  }
  
  public function getIntendedState()
  {
    return $this->intendedState;
  }
  
  public function setReachedBarrier($reachedBarrier)
  {
    $this->reachedBarrier = $reachedBarrier;
  }
  
  public function getReachedBarrier()
  {
    return $this->reachedBarrier;
  }
  
  public function setSpec(TaskSpec $spec)
  {
    $this->spec = $spec;
  }
  
  public function getSpec()
  {
    return $this->spec;
  }
  
  public function setStatus(TaskStatus $status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
  
  public function setTask($task)
  {
    $this->task = $task;
  }
  
  public function getTask()
  {
    return $this->task;
  }
  
  public function setTaskSource($taskSource)
  {
    $this->taskSource = $taskSource;
  }
  
  public function getTaskSource()
  {
    return $this->taskSource;
  }
}


class_alias(AgentTask::class, 'Google_Service_Batch_AgentTask');
