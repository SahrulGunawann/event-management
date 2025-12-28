<?php


namespace Google\Service\WorkspaceEvents;

class TaskStatus extends \Google\Model
{
  public const STATE_TASK_STATE_UNSPECIFIED = 'TASK_STATE_UNSPECIFIED';
  
  public const STATE_TASK_STATE_SUBMITTED = 'TASK_STATE_SUBMITTED';
  
  public const STATE_TASK_STATE_WORKING = 'TASK_STATE_WORKING';
  
  public const STATE_TASK_STATE_COMPLETED = 'TASK_STATE_COMPLETED';
  
  public const STATE_TASK_STATE_FAILED = 'TASK_STATE_FAILED';
  
  public const STATE_TASK_STATE_CANCELLED = 'TASK_STATE_CANCELLED';
  
  public const STATE_TASK_STATE_INPUT_REQUIRED = 'TASK_STATE_INPUT_REQUIRED';
  
  public const STATE_TASK_STATE_REJECTED = 'TASK_STATE_REJECTED';
  
  public const STATE_TASK_STATE_AUTH_REQUIRED = 'TASK_STATE_AUTH_REQUIRED';
  protected $messageType = Message::class;
  protected $messageDataType = '';
  
  public $state;
  
  public $timestamp;

  
  public function setMessage(Message $message)
  {
    $this->message = $message;
  }
  
  public function getMessage()
  {
    return $this->message;
  }
  
  public function setState($state)
  {
    $this->state = $state;
  }
  
  public function getState()
  {
    return $this->state;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
}


class_alias(TaskStatus::class, 'Google_Service_WorkspaceEvents_TaskStatus');
