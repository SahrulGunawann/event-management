<?php


namespace Google\Service\Batch;

class StatusEvent extends \Google\Model
{
  
  public const TASK_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const TASK_STATE_PENDING = 'PENDING';
  
  public const TASK_STATE_ASSIGNED = 'ASSIGNED';
  
  public const TASK_STATE_RUNNING = 'RUNNING';
  
  public const TASK_STATE_FAILED = 'FAILED';
  
  public const TASK_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const TASK_STATE_UNEXECUTED = 'UNEXECUTED';
  
  public $description;
  
  public $eventTime;
  protected $taskExecutionType = TaskExecution::class;
  protected $taskExecutionDataType = '';
  
  public $taskState;
  
  public $type;

  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setEventTime($eventTime)
  {
    $this->eventTime = $eventTime;
  }
  
  public function getEventTime()
  {
    return $this->eventTime;
  }
  
  public function setTaskExecution(TaskExecution $taskExecution)
  {
    $this->taskExecution = $taskExecution;
  }
  
  public function getTaskExecution()
  {
    return $this->taskExecution;
  }
  
  public function setTaskState($taskState)
  {
    $this->taskState = $taskState;
  }
  
  public function getTaskState()
  {
    return $this->taskState;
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


class_alias(StatusEvent::class, 'Google_Service_Batch_StatusEvent');
