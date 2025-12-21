<?php


namespace Google\Service\Batch;

class Message extends \Google\Model
{
  
  public const NEW_JOB_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const NEW_JOB_STATE_QUEUED = 'QUEUED';
  
  public const NEW_JOB_STATE_SCHEDULED = 'SCHEDULED';
  
  public const NEW_JOB_STATE_RUNNING = 'RUNNING';
  
  public const NEW_JOB_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const NEW_JOB_STATE_FAILED = 'FAILED';
  
  public const NEW_JOB_STATE_DELETION_IN_PROGRESS = 'DELETION_IN_PROGRESS';
  
  public const NEW_JOB_STATE_CANCELLATION_IN_PROGRESS = 'CANCELLATION_IN_PROGRESS';
  
  public const NEW_JOB_STATE_CANCELLED = 'CANCELLED';
  
  public const NEW_TASK_STATE_STATE_UNSPECIFIED = 'STATE_UNSPECIFIED';
  
  public const NEW_TASK_STATE_PENDING = 'PENDING';
  
  public const NEW_TASK_STATE_ASSIGNED = 'ASSIGNED';
  
  public const NEW_TASK_STATE_RUNNING = 'RUNNING';
  
  public const NEW_TASK_STATE_FAILED = 'FAILED';
  
  public const NEW_TASK_STATE_SUCCEEDED = 'SUCCEEDED';
  
  public const NEW_TASK_STATE_UNEXECUTED = 'UNEXECUTED';
  
  public const TYPE_TYPE_UNSPECIFIED = 'TYPE_UNSPECIFIED';
  
  public const TYPE_JOB_STATE_CHANGED = 'JOB_STATE_CHANGED';
  
  public const TYPE_TASK_STATE_CHANGED = 'TASK_STATE_CHANGED';
  
  public $newJobState;
  
  public $newTaskState;
  
  public $type;

  
  public function setNewJobState($newJobState)
  {
    $this->newJobState = $newJobState;
  }
  
  public function getNewJobState()
  {
    return $this->newJobState;
  }
  
  public function setNewTaskState($newTaskState)
  {
    $this->newTaskState = $newTaskState;
  }
  
  public function getNewTaskState()
  {
    return $this->newTaskState;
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


class_alias(Message::class, 'Google_Service_Batch_Message');
